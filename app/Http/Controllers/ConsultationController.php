<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ConsultationQuestion;
use App\Models\ConsultationQuestionOption;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
 use Illuminate\Support\Facades\DB;
use App\Models\ConsultationUserAnswer;
use App\Models\ConsultationPackage;
class ConsultationController extends Controller
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Main consultation page - redirects to appropriate step
     */
 public function index()
{
   /** @var \Illuminate\Contracts\Auth\Guard $auth */
$auth = auth();

if (!$auth->check()) {
    return redirect()->route('consultation.details');
}
    $currentStep = Session::get('consultation_step', 'bmi'); // Default to BMI if no step saved

    switch ($currentStep) {
        case 'verification':
            return redirect()->route('consultation.verification');

        case 'bmi':
            return redirect()->route('consultation.bmi');

        case 'questions':
            return redirect()->route('consultation.questions');

        case 'body-photos':
            return redirect()->route('consultation.body-photos');

        case 'products':
            return redirect()->route('consultation.products');

        case 'checkout':
            return redirect()->route('consultation.checkout');

        case 'complete':
            return redirect()->route('consultation.details');

        default:
            return redirect()->route('consultation.bmi'); // Default for logged-in users
    }
}

public function details()
{
    $user = Auth::user();
    if (!$user) {
        return view('consultation.details');
    }
    if ($user->orders()->exists()) {
        return redirect()->route('consultation.products');
    }
    $checkoutData = $this->createCheckoutSession();

    Session::put([
        'checkout_session_token' => $checkoutData['token'],
        'checkout_session_id'    => $checkoutData['id'],
    ]);

    return view('consultation.Bmi', [
        'checkoutSessionToken' => $checkoutData['token'],
        'checkoutSessionId'    => $checkoutData['id'],
    ]);
}

    /**
     * Step 2: Identity verification page
     */
    public function verification()
    {
        return view('consultation.verification');
    }

    /**
     * Step 3: BMI calculation page
     */
    public function bmi()
    {
        return view('consultation.bmi');
    }

   public function questions()
{
    return view('consultation.questions', ['currentStep' => 4]);

 }

/**
 * Step 4: Individual question page
 */
public function questionDetail($questionNumber)
{
    $questions = $this->getStaticQuestions();

    $questionIndex = $questionNumber - 1;

    if ($questionIndex < 0 || $questionIndex >= count($questions)) {
        return redirect()->route('consultation.questions');
    }

    $currentQuestion = $questions[$questionIndex];
    $totalQuestions = count($questions);

    return view('consultation.question-detail', [
        'question' => $currentQuestion,
        'questionNumber' => $questionNumber,
        'totalQuestions' => $totalQuestions,
        'previousUrl' => $questionNumber > 1 ? route('consultation.question', $questionNumber - 1) : route('consultation.bmi'),
        'nextUrl' => $questionNumber < $totalQuestions ? route('consultation.question', $questionNumber + 1) : route('consultation.products')
    ]);
}

/**
 * Clean up gender-specific answers from submitted data
 * PREVENTS males from submitting answers to female-only questions
 */
private function cleanupGenderSpecificAnswers($answers)
{
    $gender = null;
    if (isset($answers[1]) && isset($answers[1]['option_id'])) {
        $gender = $answers[1]['option_id'] === '1' ? 'male' : 'female';
    }
    if (!$gender) {
        return $answers;
    }

    $femaleOnlyQuestions = [6, '6', 6.1, '6.1'];

    if ($gender === 'male') {
        foreach ($femaleOnlyQuestions as $questionId) {
            if (isset($answers[$questionId])) {
                // Log the removal (optional - you can remove this Log statement if not needed)
                Log::info('Removing female-only question for male user', [
                    'question_id' => $questionId,
                    'question_text' => $this->getQuestionText($questionId),
                    'user_id' => Auth::id()
                ]);

                unset($answers[$questionId]);
            }
        }
    }

    return $answers;
}
    private function cleanupOldQuestionIds($answers)
    {
        $oldQuestionIds = ['11.1', '11.2', '11.3', '11.4', '11.5'];

        foreach ($oldQuestionIds as $questionId) {
            if (isset($answers[$questionId])) {
                unset($answers[$questionId]);
            }
        }

        return $answers;
    }

/**
 * Remove info-type questions (they're just informational, no real answer)
 */
private function removeInfoTypeQuestions($answers)
{
    $infoQuestionIds = [2, '2']; // Question 2 is the medical history intro

    foreach ($infoQuestionIds as $questionId) {
        if (isset($answers[$questionId])) {
            unset($answers[$questionId]);
        }
    }

    return $answers;
}

    /**
     * Helper to get question text for logging and saving
     */
    private function getQuestionText($questionId, $question = null)
    {
        $dynamicQuestions = [
            'F1' => 'Are you currently taking an oral contraceptive?',
            'F1.1' => 'Oral Contraceptives: Important advice',
            'C1' => 'Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?',
            'C1.1' => 'Please choose which conditions you\'ve been diagnosed with, or experienced. Choose all that apply.',
            'GS1' => 'Have you had surgery to remove your gallbladder?',
            'SURG1' => 'Weight-loss surgery: Please read our guidance below and confirm that you agree.',
            'TACH1' => 'Tachycardia (fast heart rate): Please read our medical guidance below and confirm that you agree.',
            'IBD1' => 'Inflammatory Bowel Disease: Please confirm your condition is in remission and provide a letter from your specialist.',
            'MH1' => 'Which mental health condition(s) have you been diagnosed with or experienced?',
            'MH1.1' => 'Please specify your mental health condition.',
            'MH2' => 'Do you consider your mental health to be stable and do you have access to any support you need?',
            'MH3' => 'Mental Health: Please read our guidance below and confirm you agree.',
            'M1' => 'Please specify why this medication has been prescribed to you.',
            'M2' => 'Do you consider your mental health to be stable and do you have access to any mental health support that you need?',
            'M3' => 'Mental Health: Please read our medical guidance below and confirm that you agree.',
            'M4' => 'Additional monitoring: Please read our medical guidance below and confirm that you agree.',
            'M5' => 'HRT: Please read our advice below',
            'M6' => 'Please confirm here any other medications you are taking and why they have been prescribed to you.'
        ];
        if (isset($dynamicQuestions[$questionId])) {
            return $dynamicQuestions[$questionId];
        }
        if ($question && isset($question['question'])) {
            return $question['question'];
        }
        $questions = $this->getAllConsultationQuestions();
        foreach ($questions as $q) {
            if ($q['id'] == $questionId) {
                return $q['question'];
            }
        }
        return "Question {$questionId}";
    }

/**
 * Get ALL consultation questions including conditional and gender-specific ones
 */
private function getAllConsultationQuestions()
{
    return [
        ['id' => 1, 'question' => 'Select your Gender', 'type' => 'radio'],
        ['id' => 2, 'question' => 'We will now ask you a few questions about your medical history.', 'type' => 'info'],
        ['id' => 3, 'question' => 'Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?', 'type' => 'checkbox'],
        ['id' => 3.1, 'question' => 'Which mental health condition(s) have you experienced? Please select all that apply from the list below.', 'type' => 'checkbox'],
        ['id' => 3.2, 'question' => 'Have you had surgery to remove your stomach or parts of your digestive system?', 'type' => 'radio'],
        ['id' => 4, 'question' => 'What is your date of birth?', 'type' => 'text_date'],
        ['id' => 5, 'question' => 'What is your ethnic background?', 'type' => 'radio'],
        ['id' => 6, 'question' => 'Are you pregnant, breastfeeding, or trying to conceive?', 'type' => 'radio'],
        ['id' => 6.1, 'question' => 'Pregnancy, breastfeeding and contraception. Please be aware:', 'type' => 'radio'],
        ['id' => 7, 'question' => 'Have you been diagnosed with any of these conditions?', 'type' => 'checkbox'],
        ['id' => 8, 'question' => 'Have you ever been diagnosed with any of the following conditions related to your weight?', 'type' => 'checkbox'],
        ['id' => 8.1, 'question' => 'Depression & Mental Health: Do you consider your mental health to be stable and do you have access to any mental health support that you need?', 'type' => 'radio'],
        ['id' => 8.2, 'question' => 'Mental Health: Please read our medical guidance below and confirm that you agree.', 'type' => 'radio'],
        ['id' => 9, 'question' => 'Have any of your first-degree relatives ever been diagnosed with thyroid cancer?', 'type' => 'radio'],
        ['id' => 10, 'question' => 'Do you have any other conditions your practitioner should be aware of?', 'type' => 'textarea'],
        ['id' => 11, 'question' => 'Are you taking any of the following medicines?', 'type' => 'checkbox'],
        ['id' => 12, 'question' => 'Have you ever taken the following weight loss medications?', 'type' => 'radio'],
        ['id' => 13, 'question' => 'Do you have any of the following allergies?', 'type' => 'checkbox'],
        ['id' => 14, 'question' => 'Do you have a medication preference?', 'type' => 'radio'],
        ['id' => 15, 'question' => 'About your eating behaviours: In the last 3 months, have you regularly experienced episodes of binge eating and responded by doing any of the following?', 'type' => 'checkbox'],
        ['id' => 16, 'question' => 'Do you have any other medical conditions you have not yet told us about?', 'type' => 'radio'],
        ['id' => 16.1, 'question' => 'Please share more information about any other medical condition(s) you have.', 'type' => 'textarea'],
    ];
}

/**
 * Get static questions from seeder (DEPRECATED - keeping for backward compatibility)
 */
private function getStaticQuestions()
{
    return [
        [
            'id' => 1,
            'step' => 1,
            'question' => "Your Gender",
            'description' => "Select your gender",
            'type' => 'radio',
            'is_required' => true,
            'options' => [
                ['id' => 1, 'option_text' => 'Male'],
                ['id' => 2, 'option_text' => 'Female']
            ]
        ],
        [
            'id' => 2,
            'step' => 2,
            'question' => "Find out what your BMI indicates",
            'description' => "Enter your current weight and height",
            'type' => 'weight_height',
            'is_required' => true,
            'options' => []
        ],
        [
            'id' => 3,
            'step' => 3,
            'question' => "You could lose weight with our program",
            'description' => "Based on a study of our patients who lost an average of 13.7% body weight in 4 months",
            'type' => 'projection',
            'is_required' => false,
            'options' => []
        ],
        [
            'id' => 4,
            'step' => 4,
            'question' => "What is your date of birth?",
            'description' => "Please ensure this matches your ID",
            'type' => 'date',
            'is_required' => true,
            'options' => []
        ],
        [
            'id' => 5,
            'step' => 5,
            'question' => "What is your ethnic background?",
            'description' => "Your ethnic background affects health risks related to weight",
            'type' => 'radio',
            'is_required' => true,
            'options' => [
                ['id' => 5, 'option_text' => 'White (Caucasian)'],
                ['id' => 6, 'option_text' => 'Asian (including Indian subcontinent)'],
                ['id' => 7, 'option_text' => 'Black African or African-Caribbean'],
                ['id' => 8, 'option_text' => 'Latino/Hispanic'],
                ['id' => 9, 'option_text' => 'Not Listed']
            ]
        ],
        [
            'id' => 6,
            'step' => 6,
            'question' => "Are you pregnant, breastfeeding, or trying to conceive?",
            'description' => "Our treatment is not suitable during these periods",
            'type' => 'radio',
            'is_required' => true,
            'options' => [
                ['id' => 10, 'option_text' => 'Pregnant'],
                ['id' => 11, 'option_text' => 'Breastfeeding'],
                ['id' => 12, 'option_text' => 'Actively trying for a baby'],
                ['id' => 13, 'option_text' => 'Planning to conceive in the next 3 months'],
                ['id' => 14, 'option_text' => 'None of the above']
            ]
        ],
        [
            'id' => 7,
            'step' => 7,
            'question' => "Have you been diagnosed with any of these conditions?",
            'description' => "Select all that apply",
            'type' => 'checkbox',
            'is_required' => false,
            'options' => [
                ['id' => 15, 'option_text' => 'Severe liver disease (cirrhosis)'],
                ['id' => 16, 'option_text' => 'Pancreatitis'],
                ['id' => 17, 'option_text' => 'None of the above']
            ]
        ],
        [
            'id' => 8,
            'step' => 8,
            'question' => "Have you ever been diagnosed with any of the following conditions related to your weight?",
            'description' => "Choose all that apply",
            'type' => 'checkbox',
            'is_required' => false,
            'options' => [
                ['id' => 18, 'option_text' => 'Pre-diabetes'],
                ['id' => 19, 'option_text' => 'Type 2 diabetes'],
                ['id' => 20, 'option_text' => 'Fatty liver'],
                ['id' => 21, 'option_text' => 'High blood pressure'],
                ['id' => 22, 'option_text' => 'High cholesterol or high triglycerides'],
                ['id' => 23, 'option_text' => 'Atrial fibrillation (AF)'],
                ['id' => 24, 'option_text' => 'Asthma'],
                ['id' => 25, 'option_text' => 'Chronic obstructive pulmonary Disease (COPD)'],
                ['id' => 26, 'option_text' => 'Obstructive sleep apnoea'],
                ['id' => 27, 'option_text' => 'Acid reflux'],
                ['id' => 28, 'option_text' => 'Low vitamin D levels'],
                ['id' => 29, 'option_text' => 'Knee or hip arthritis'],
                ['id' => 30, 'option_text' => 'Chronic back pain'],
                ['id' => 31, 'option_text' => 'Depression'],
                ['id' => 32, 'option_text' => 'Polycystic ovary syndrome (PCOS)'],
                ['id' => 33, 'option_text' => 'Endometriosis'],
                ['id' => 34, 'option_text' => 'Difficulty getting or maintaining an erection'],
                ['id' => 35, 'option_text' => 'Blood clots in veins'],
                ['id' => 36, 'option_text' => 'Stroke or TIA (mini-stroke)'],
                ['id' => 37, 'option_text' => 'Heart disease, including angina or a heart attack'],
                ['id' => 38, 'option_text' => 'Peripheral arterial/vascular disease'],
                ['id' => 39, 'option_text' => 'None of the above']
            ]
        ],
        [
            'id' => 9,
            'step' => 9,
            'question' => "Is there a history of thyroid cancer in your family?",
            'description' => "",
            'type' => 'radio',
            'is_required' => true,
            'options' => [
                ['id' => 40, 'option_text' => 'Yes'],
                ['id' => 41, 'option_text' => 'No'],
                ['id' => 42, 'option_text' => 'Not sure']
            ]
        ],
        [
            'id' => 10,
            'step' => 10,
            'question' => "Do you have any other conditions your practitioner should be aware of?",
            'description' => "Write",
            'type' => 'textarea',
            'is_required' => false,
            'options' => []
        ],
        [
            'id' => 11,
            'step' => 11,
            'question' => "Are you currently taking any medications or supplements?",
            'description' => "Choose all that apply",
            'type' => 'checkbox',
            'is_required' => false,
            'options' => [
                ['id' => 43, 'option_text' => 'Oral contraception tablet (birth control pill)'],
                ['id' => 44, 'option_text' => 'Insulin (e.g. Novorapid, Actrapid, Lantus, Humalog)'],
                ['id' => 45, 'option_text' => 'Dulaglutide (Trulicity), semaglutide (Ozempic, Wegovy, Rybelsus)'],
                ['id' => 46, 'option_text' => 'Sulfonylureas (e.g. gliclazide, glipizide, glimepiride, tolbutamide)'],
                ['id' => 47, 'option_text' => 'Lithium tablets or capsules'],
                ['id' => 48, 'option_text' => 'Digoxin'],
                ['id' => 49, 'option_text' => 'Warfarin'],
                ['id' => 50, 'option_text' => 'Methotrexate (only tablets - do not tick for injections)'],
                ['id' => 51, 'option_text' => 'Ciclosporin'],
                ['id' => 52, 'option_text' => 'Carbamazepine'],
                ['id' => 53, 'option_text' => 'Phenytoin'],
                ['id' => 54, 'option_text' => 'Other not listed'],
                ['id' => 55, 'option_text' => "I'm not taking any medications or supplements"]
            ]
        ],
        [
            'id' => 12,
            'step' => 12,
            'question' => "Have you ever taken the following weight loss medications?",
            'description' => "This may impact your starting dose.",
            'type' => 'radio',
            'is_required' => true,
            'options' => [
                ['id' => 56, 'option_text' => 'Wegovy / Ozempic (Semaglutide)'],
                ['id' => 57, 'option_text' => 'Mounjaro (Tirzepatide)'],
                ['id' => 58, 'option_text' => 'Saxenda / Victoza (Liraglutide)'],
                ['id' => 59, 'option_text' => 'Alli /Xenical (Orlistat)'],
                ['id' => 60, 'option_text' => 'I have never taken any of these medications before']
            ]
        ],
        [
            'id' => 13,
            'step' => 13,
            'question' => "Do you have any of the following allergies?",
            'description' => "Choose all that apply.",
            'type' => 'checkbox',
            'is_required' => false,
            'options' => [
                ['id' => 61, 'option_text' => 'Semaglutide (Wegovy or Ozempic)'],
                ['id' => 62, 'option_text' => 'Tirzepatide (Mounjaro or Zapbound)'],
                ['id' => 63, 'option_text' => 'Disodium phosphate dihydrate'],
                ['id' => 64, 'option_text' => 'Propylene glycol'],
                ['id' => 65, 'option_text' => 'Phenol'],
                ['id' => 66, 'option_text' => 'Hydrochloric acid'],
                ['id' => 67, 'option_text' => 'Sodium hydroxide'],
                ['id' => 68, 'option_text' => 'Benzyl alcohol'],
                ['id' => 69, 'option_text' => 'Glycerol (glycerine)'],
                ['id' => 70, 'option_text' => "I don't have any of these allergies"]
            ]
        ],
        [
            'id' => 14,
            'step' => 14,
            'question' => "Do you have a medication preference?",
            'description' => "Your preference will be taken into account by your prescriber during your consultation.",
            'type' => 'radio',
            'is_required' => true,
            'options' => [
                ['id' => 71, 'option_text' => 'Mounjaro (Tirzepatide)'],
                ['id' => 72, 'option_text' => 'Wegovy/Ozempic (Semaglutide)'],
                ['id' => 73, 'option_text' => 'Alli/Xenical (Orlistat)'],
                ['id' => 74, 'option_text' => 'Not sure']
            ]
        ]
    ];
}
public function products()
{
    $products = Product::where('status', 1)
        ->where('stock_status', 'IN')
        ->with('files')
        ->get();
    $availableTreatmentTypes = ConsultationPackage::select('treatment_type')
        ->distinct()
        ->pluck('treatment_type')
        ->toArray();
    $consultationPackages = ConsultationPackage::with('product')
        ->ordered()
        ->get()
        ->groupBy('treatment_type');
    $packagesData = [];
    foreach ($availableTreatmentTypes as $treatmentType) {
        $packagesData[$treatmentType] = $consultationPackages->get($treatmentType, collect())->map(function($package) {
            return [
                'id' => $package->id,
                'product_id' => $package->product_id,
                'package_name' => $package->package_name,
                'dosage' => $package->dosage,
                'month_number' => $package->month_number,
                'duration' => $package->duration,
                'description' => $package->description,
                'features' => $package->features ?? [],
                'is_maintenance' => $package->is_maintenance,
                'display_order' => $package->display_order,
                'product_price' => $package->product->price ?? 0,
            ];
        });
    }
    $treatmentConfigs = [
        'mounjaro' => [
            'display_name' => 'Mounjaro (Tirzepatide)',
            'subtitle' => '20% Weight Loss Treatment',
            'info_title' => 'Mounjaro Treatment Plan',
            'info_description' => 'Progressive dosage plan: Start with 2.5mg, increase every 4 weeks to 5mg, 7.5mg, 10mg, 12.5mg, then maintain at 15mg. Select your current month below.',
        ],
        'wegovy' => [
            'display_name' => 'Wegovy (Semaglutide)',
            'subtitle' => '15% Weight Loss Treatment',
            'info_title' => 'Wegovy Treatment Plan',
            'info_description' => 'Progressive dosage plan: Start with 0.25mg, increase every 4 weeks to 0.5mg, 1mg, 1.7mg, then maintain at 2.4mg. Select your current month below.',
        ]
    ];
    foreach ($availableTreatmentTypes as $treatmentType) {
        if (!isset($treatmentConfigs[$treatmentType])) {
            $treatmentConfigs[$treatmentType] = [
                'display_name' => ucfirst($treatmentType),
                'subtitle' => 'Weight Loss Treatment',
                'info_title' => ucfirst($treatmentType) . ' Treatment Plan',
                'info_description' => 'Progressive treatment plan. Please consult with your healthcare provider for specific dosage instructions.',
            ];
        }
    }

    return view('consultation.product', [
        'products' => $products,
        'consultationPackages' => $packagesData,
        'treatmentTypes' => $availableTreatmentTypes,
        'treatmentConfigs' => $treatmentConfigs
    ]);
}

    /**
     * Step 6: Checkout page
     */
    public function checkout()
    {
        $selectedProducts = Session::get('selected_products', []);

        return view('consultation.checkout');
    }

    /**
     * Step 7: Completion page
     */
  public function complete()
{
    $orderId = Session::get('last_order_id');
    $order = null;
    $dataLayer = null;

    if (Session::get('google_testing_flow') && Session::has('mock_order')) {
        $order = Session::get('mock_order');
        $dataLayer = Session::get('dataLayer');
    } elseif ($orderId) {
        $order = Order::find($orderId);
    }

    return view('consultation.complete', [
        'order' => $order,
        'dataLayer' => $dataLayer
    ]);
}
   public function thankyou()
{
    $orderId = Session::get('last_order_id');
    $order = null;
    $dataLayer = null;

    if (Session::get('google_testing_flow') && Session::has('mock_order')) {
        $order = Session::get('mock_order');
        $dataLayer = Session::get('dataLayer');

        // Log mock order data (optional)
        Log::info('Loading mock order for thank you page', [
            'mock_order_id' => $order->id,
            'dataLayer' => $dataLayer
        ]);
    } elseif ($orderId) {
        $order = Order::find($orderId);
    }

    return view('consultation.complete', [
        'order' => $order,
        'dataLayer' => $dataLayer
    ]);
}
    /**
     * Save user data (registration or login)
     */
    public function saveUser(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'action' => 'required|in:register,login',
                'email' => 'required|email',
                'password' => 'required|min:8',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            if ($request->action === 'login') {
                return $this->handleLogin($request);
            } else {
                return $this->handleRegistration($request);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process user data'
            ], 500);
        }
    }

    /**
     * Handle user registration
     */
    private function handleRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'Email already exists. Please login instead.'
            ], 422);
        }
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'consultation_step' => 'verification'
        ]);

        Auth::login($user);
        Session::put('consultation_step', 'verification');

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully',
            'user' => $user->only(['id', 'email', 'first_name', 'last_name']),
            'next_step' => 'verification'
        ]);
    }

    /**
     * Handle user login
     */
    private function handleLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $nextStep = $user->consultation_step ?? 'verification';
            Session::put('consultation_step', $nextStep);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => $user->only(['id', 'email', 'first_name', 'last_name']),
                'next_step' => $nextStep
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
    }
public function calculateBMI(Request $request)
{
    try {
        $data = $request->all();
        if (isset($data['feet']) && isset($data['weight_unit']) && $data['weight_unit'] === 'lbs') {
            $feet = $data['feet'];
            $inches = $data['inches'] ?? 0;
            $weight = $data['weight'];
            $validator = Validator::make([
                'feet' => $feet,
                'inches' => $inches,
                'weight' => $weight,
            ], [
                'feet' => 'required|numeric|min:3|max:8',
                'inches' => 'numeric|min:0|max:11',
                'weight' => 'required|numeric|min:66|max:660',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }
            $totalInches = ($feet * 12) + $inches;
            $heightInCm = $totalInches * 2.54;
            $weightInKg = $weight * 0.453592;

        } else {
            $height = $data['height'];
            $weight = $data['weight'];
            $heightUnit = $data['height_unit'] ?? 'cm';
            $weightUnit = $data['weight_unit'] ?? 'kg';
            $heightInCm = $heightUnit === 'ft' ? ($height * 12 * 2.54) : $height;
            $weightInKg = $weightUnit === 'lbs' ? ($weight * 0.453592) : $weight;
            $validator = Validator::make([
                'height' => $heightInCm,
                'weight' => $weightInKg,
            ], [
                'height' => 'required|numeric|min:100|max:300',
                'weight' => 'required|numeric|min:30|max:300',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }
        }
        $heightInM = $heightInCm / 100;
        $bmi = round($weightInKg / ($heightInM * $heightInM), 1);
        if ($bmi < 18.5) {
            $category = 'Underweight';
        } elseif ($bmi < 25) {
            $category = 'Normal weight';
        } elseif ($bmi < 30) {
            $category = 'Overweight';
        } else {
            $category = 'Obese';
        }
        Session::put([
            'user_measurements' => [
                'height' => round($heightInCm),
                'weight' => round($weightInKg),
                'bmi' => $bmi,
                'category' => $category,
                'eligible' => $bmi >= 24
            ],
            'consultation_step' => 'questions'
        ]);
        if (Auth::check()) {
            Auth::user()->update([
                'height' => $heightInCm . ' cm',
                'initial_weight' => round($weightInKg) . ' kg',
                'bmi' => $bmi,
            ]);
        }

        return response()->json([
            'success' => true,
            'bmi' => $bmi,
            'category' => $category,
            'message' => 'BMI calculated successfully',
            'next_step' => 'questions',
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to calculate BMI',
        ], 500);
    }
}

    /**
     * Get consultation questions via API
     */
    public function getQuestions()
{
    try {
        $user = Auth::user();
        $userGender = $user ? $user->gender : null;
        $query = ConsultationQuestion::where('is_active', true)
            ->orderBy('step')
            ->orderBy('id')
            ->with(['options' => function($query) {
                $query->orderBy('id');
            }]);
        $allQuestions = $query->get();
        $filteredQuestions = $allQuestions->filter(function($question) use ($userGender) {
            if (stripos($question->question, 'Select your Gender') !== false ||
                stripos($question->question, 'Gender') !== false && $question->type === 'radio') {
                return false;
            }
            if ($userGender && strtolower(trim($userGender)) === 'male') {
                $questionText = strtolower($question->question);
                $descriptionText = strtolower($question->description ?? '');
                $combinedText = $questionText . ' ' . $descriptionText;
                if (str_contains($combinedText, 'pregnant') ||
                    str_contains($combinedText, 'breastfeeding') ||
                    str_contains($combinedText, 'conceive') ||
                    str_contains($combinedText, 'contraception') ||
                    str_contains($combinedText, 'pregnancy')) {
                    return false;
                }
            }

            return true;
        });
        $questions = $filteredQuestions->values()
            ->map(function($question) {
                return [
                    'id' => $question->id,
                    'question' => $question->question,
                    'description' => $question->description,
                    'type' => $question->type,
                    'step' => $question->step,
                    'is_required' => $question->is_required,
                    'options' => $question->options->map(function($option) {
                        return [
                            'id' => $option->id,
                            'option_text' => $option->option_text,
                        ];
                    })->toArray()
                ];
            })
            ->toArray();

        return response()->json([
            'success' => true,
            'questions' => $questions
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to load questions'
        ], 500);
    }
}

    /**
     * Save consultation answers
     */
   public function saveAnswers(Request $request)
{
    try {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $answers = $request->answers;
        $formattedQuestions = $request->input('formatted_questions', []);
        $userId = Auth::id();
        $sessionId = Session::getId();

        if (!empty($formattedQuestions)) {
            Session::put('formatted_consultation_questions', $formattedQuestions);
        }

        $answers = $this->cleanupGenderSpecificAnswers($answers);
        $answers = $this->removeInfoTypeQuestions($answers);
        $answers = $this->cleanupOldQuestionIds($answers);

        Session::put('consultation_answers', $answers);
        Session::put('consultation_step', 'products');

        $staticQuestions = $this->getAllConsultationQuestions();
        $questionMap = [];
        foreach ($staticQuestions as $q) {
            $questionMap[$q['id']] = $q;
            $questionMap[(string)$q['id']] = $q;
        }

        DB::transaction(function () use ($answers, $userId, $sessionId, $questionMap, $formattedQuestions) {
            $consultationDate = now();
            $existingAnswers = ConsultationUserAnswer::where('user_id', $userId)->first();
            $consultationType = $existingAnswers ? 'reorder' : 'initial';

            $savedCount = 0;
            foreach ($answers as $questionId => $answerData) {
                $numericQuestionId = $this->convertToNumericQuestionId($questionId);
                $question = $questionMap[$questionId] ?? $questionMap[(string)$questionId] ?? null;
                $questionText = $this->getQuestionText($questionId, $question);

                ConsultationUserAnswer::create([
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                    'order_id' => null,
                    'consultation_type' => $consultationType,
                    'consultation_date' => $consultationDate,
                    'question_id' => $numericQuestionId,
                    'question_text' => $questionText,
                    'question_type' => $answerData['type'] ?? 'unknown',
                    'answer_data' => $answerData,
                ]);

                $savedCount++;
            }

            if (isset($answers[4]) && $answers[4]['type'] === 'text_date' && !empty($answers[4]['value'])) {
                try {
                    $dob = \Carbon\Carbon::createFromFormat('d/m/Y', $answers[4]['value'])->format('Y-m-d');

                    if ($userId) {
                        User::where('id', $userId)->update([
                            'date_of_birth' => $dob
                        ]);
                    }
                } catch (\Exception $e) {
                    // Silently fail date of birth update
                }
            }
        });

        if (Auth::check()) {
            Auth::user()->update([
                'consultation_step' => 'products',
                'consultation_completed_at' => now()
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Consultation answers saved successfully',
            'next_step' => 'products'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to save answers: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Convert string question IDs to integers for database compatibility
     */
    private function convertToNumericQuestionId($questionId)
    {
        $stringIdMap = [
            'F1' => 1001,
            'F1.1' => 1002,
            'C1' => 1003,
            'C1.1' => 1004,
            'GS1' => 1005,
            'SURG1' => 1006,
            'TACH1' => 1007,
            'IBD1' => 1008,
            'MH1' => 1009,
            'MH1.1' => 1010,
            'MH2' => 1011,
            'MH3' => 1012,
            'M1' => 1013,
            'M2' => 1014,
            'M3' => 1015,
            'M4' => 1016,
            'M5' => 1017,
            'M6' => 1018
        ];
        if (is_numeric($questionId)) {
            return (int)$questionId;
        }
        return $stringIdMap[$questionId] ?? 9999;
    }

    /**
     * Get formatted consultation questions and answers
     */
    public function getFormattedQuestions()
    {
        try {
            $formattedQuestions = Session::get('formatted_consultation_questions', []);

            return response()->json([
                'success' => true,
                'questions' => $formattedQuestions
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve formatted questions'
            ], 500);
        }
    }

    public function getUserAnswers()
    {
        try {
            $userId = Auth::id();
            $sessionId = Session::getId();

            $answers = ConsultationUserAnswer::forUserOrSession($userId, $sessionId)->get();

            $formattedAnswers = [];
            foreach ($answers as $answer) {
                $formattedAnswers[$answer->question_id] = $answer->answer_data;
            }

            return response()->json([
                'success' => true,
                'answers' => $formattedAnswers
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve answers'
            ], 500);
        }
    }

    /**
     * Get recommended products
     */
    public function getProducts()
    {
        try {
            $products = Product::where('status', 1)
                ->where('stock_status', 'IN')
                ->with('files')
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->title,
                        'description' => $product->short_desc,
                        'price' => $product->discounted_price,
                        'original_price' => $product->price,
                        'duration' => $product->additional_info['duration'] ?? '4 weeks supply',
                        'features' => $this->extractFeatures($product),
                        'image' => $product->main_image ? $product->main_image->url : null,
                        'discount_percentage' => $product->discount_percentage
                    ];
                });

            return response()->json([
                'success' => true,
                'products' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load products'
            ], 500);
        }
    }

    /**
     * Save selected products
     */
    public function saveSelectedProducts(Request $request)
    {
         try {
            $validator = Validator::make($request->all(), [
                'products' => 'required|array',
                'products.*.id' => 'required|exists:products,id',
                'products.*.quantity' => 'integer|min:1',
                'consultation_type' => 'required|in:free,paid'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            Session::put([
                'selected_products' => $request->products,
                'consultation_type' => $request->consultation_type,
                'consultation_step' => 'checkout'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Selected products saved successfully',
                'next_step' => 'checkout'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save selected products: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get order summary with shipping options
     */
    public function getOrderSummary(Request $request)
    {
        try {
            $selectedProducts = Session::get('selected_products', []);
            $consultationType = Session::get('consultation_type', 'paid');
            $shippingMethod = $request->input('shipping_method', 'standard');

            if (empty($selectedProducts)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No products selected'
                ], 400);
            }
            $productIds = collect($selectedProducts)->pluck('id');
            $products = Product::whereIn('id', $productIds)->get();
            $orderItems = $products->map(function ($product) use ($selectedProducts) {
                $selectedProduct = collect($selectedProducts)->firstWhere('id', $product->id);
                $quantity = $selectedProduct['quantity'] ?? 1;

                return [
                    'id' => $product->id,
                    'name' => $product->title,
                    'price' => $product->discounted_price,
                    'quantity' => $quantity,
                    'subtotal' => $product->discounted_price * $quantity,
                    'duration' => $product->additional_info['duration'] ?? '4 weeks supply'
                ];
            });

            $subtotal = $orderItems->sum('subtotal');
            $shippingCost = $this->calculateShippingCost($shippingMethod, $consultationType);
            $consultationFee = $consultationType === 'free' ? 0 : 0; // Set consultation fee if needed

            $total = $subtotal + $shippingCost + $consultationFee;

            return response()->json([
                'success' => true,
                'order_summary' => [
                    'items' => $orderItems,
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'consultation_fee' => $consultationFee,
                    'total' => $total,
                    'consultation_type' => $consultationType,
                    'shipping_method' => $shippingMethod
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate order summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get session data
     */
    public function getSessionData()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'consultation_step' => Session::get('consultation_step', 'details'),
                'user_measurements' => Session::get('user_measurements'),
                'consultation_answers' => Session::get('consultation_answers'),
                'selected_products' => Session::get('selected_products'),
                'consultation_type' => Session::get('consultation_type'),
            ]
        ]);
    }

    /**
     * Save session data
     */
    public function saveSessionData(Request $request)
    {
        try {
            $data = $request->input('data', []);

            foreach ($data as $key => $value) {
                Session::put($key, $value);
            }

            return response()->json([
                'success' => true,
                'message' => 'Session data saved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save session data'
            ], 500);
        }
    }

    /**
     * Calculate shipping cost based on method and consultation type
     */
    private function calculateShippingCost($shippingMethod, $consultationType)
    {
        if ($consultationType === 'free') {
            return 0.00; // Free shipping for free consultation
        }

        switch ($shippingMethod) {
            case 'royal_mail_24':
                return 4.95;
            case 'free_shipping':
                return 0.00;
            case 'standard':
            default:
                return 3.95;
        }
    }

    /**
     * Extract product features
     */
    private function extractFeatures($product)
    {
        $defaultFeatures = [
            'UK regulated pharmacy',
            'Expert support included',
            'Fast delivery',
            'Clinically tested'
        ];

        if (isset($product->additional_info) && is_array($product->additional_info)) {
            $features = [];
            foreach ($product->additional_info as $info) {
                if (isset($info['key']) && $info['key'] === 'features' && isset($info['value'])) {
                    $features[] = $info['value'];
                }
            }
            return !empty($features) ? array_slice($features, 0, 4) : $defaultFeatures;
        }

        return $defaultFeatures;
    }

    /**
     * Get BMI category
     */
    private function getBMICategory($bmi)
    {
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25) return 'Normal weight';
        if ($bmi < 30) return 'Overweight';
        return 'Obese';
    }

    /**
     * Get document type based on index
     */
    private function getDocumentType($index)
    {
        $types = ['Front Photo', 'Side Photo', 'ID Document', 'Additional Document'];
        return $types[$index] ?? 'Document ' . ($index + 1);
    }

    /**
     * Create checkout session for Super Payments
     */
   private function createCheckoutSession()
{
    try {
        $apiKey = env('SUPER_PAYMENTS_API_KEY');

        if (empty($apiKey)) {
            return ['token' => null, 'id' => null];
        }

        $response = Http::withHeaders([
            'Authorization' => $apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://api.superpayments.com/v3/checkout-sessions');

        if ($response->successful()) {
            $data = $response->json();
            return [
                'token' => $data['checkoutSessionToken'] ?? null,
                'id' => $data['checkoutSessionId'] ?? null,
            ];
        }
    } catch (\Exception $e) {
        // Silently handle exception
    }

    return ['token' => null, 'id' => null];
}

    /**
     * Process the final order
     */
    public function processOrder(Request $request)
    {
         try {
            $validator = Validator::make($request->all(), [
                'shipping_method' => 'required|in:royal_mail_24,free_shipping,standard',
                'shipping_address' => 'required|array',
                'billing_address' => 'required|array',
                'payment_method_id' => 'required|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $selectedProducts = Session::get('selected_products', []);
            $consultationType = Session::get('consultation_type', 'paid');
            $consultationAnswers = Session::get('consultation_answers', []);

            if (empty($selectedProducts) || !Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid order data'
                ], 400);
            }
            $productIds = collect($selectedProducts)->pluck('id');
            $products = Product::whereIn('id', $productIds)->get();

            $subtotal = 0;
            foreach ($selectedProducts as $productData) {
                $product = $products->firstWhere('id', $productData['id']);
                $quantity = $productData['quantity'] ?? 1;
                $subtotal += $product->discounted_price * $quantity;
            }

            $shippingCost = $this->calculateShippingCost($request->shipping_method, $consultationType);
            $total = $subtotal + $shippingCost;
            $order = Order::create([
                'user_id' => Auth::id(),
                'consultation_type' => $consultationType,
                'consultation_answers' => $consultationAnswers,
                'shipping_method' => $request->shipping_method,
                'shipping_address' => $request->shipping_address,
                'billing_address' => $request->billing_address,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'status' => 'pending',
                'payment_method_id' => $request->payment_method_id
            ]);
            foreach ($selectedProducts as $productData) {
                $product = $products->firstWhere('id', $productData['id']);
                $quantity = $productData['quantity'] ?? 1;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->discounted_price,
                    'total' => $product->discounted_price * $quantity
                ]);
            }
            Auth::user()->update([
                'consultation_step' => 'complete',
                'last_order_id' => $order->id
            ]);
            Session::put([
                'last_order_id' => $order->id,
                'consultation_step' => 'complete'
            ]);
            Session::forget([
                'selected_products',
                'consultation_answers',
                'consultation_type',
                'user_measurements'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order processed successfully',
                'order_id' => $order->id,
                'redirect_url' => route('consultation.complete')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process order: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Google Testing Entry Point - loads details page with testing flag
     */
    public function testindex()
    {
        Session::put('google_testing_flow', true);
         return view('consultation.details');
    }
}
