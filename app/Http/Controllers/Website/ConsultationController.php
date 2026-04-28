<?php
namespace App\Http\Controllers\Website;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ConsultationQuestion;
use App\Models\ConsultationQuestionOption;
use App\Services\ConsultationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

    class ConsultationController extends Controller
    {
        protected $consultationService;
        public function __construct(ConsultationService $consultationService)
        {
            $this->consultationService = $consultationService;
        }
        public function index()
    {
         $questionsByStep = ConsultationQuestion::orderBy('step')->get()->groupBy('step');
        $filteredQuestionsByStep = $questionsByStep->filter(function ($questions) {
            return $questions->count() > 0;
        });
        $options = ConsultationQuestionOption::all()->groupBy('question_id');
        $products = Product::where('status', 1)->get();
        $totalSteps = $filteredQuestionsByStep->count();
        $additionalSteps = 6;
        $checkoutData = $this->createCheckoutSession();
        $checkoutSessionToken = $checkoutData['token'] ?? null;
        $checkoutSessionId = $checkoutData['id'] ?? null;
                // dd($checkoutSessionId, $checkoutSessionToken);

        // Store in session
        session([
            'checkout_session_token' => $checkoutSessionToken,
            'checkout_session_id' => $checkoutSessionId,
        ]);
        // get id session id from session
        $sessionId = session('checkout_session_id');
        // dd($sessionId);
        return view('frontend.consultation.consultation', compact(
            'questionsByStep',
            'filteredQuestionsByStep',
            'options',
            'products',
            'totalSteps',
            'additionalSteps',
            'checkoutSessionToken',
            'checkoutSessionId',
        ));
    }

    public function testindex(){

 $questionsByStep = ConsultationQuestion::orderBy('step')->get()->groupBy('step');
        $filteredQuestionsByStep = $questionsByStep->filter(function ($questions) {
            return $questions->count() > 0;
        });
        $options = ConsultationQuestionOption::all()->groupBy('question_id');
        $products = Product::where('status', 1)->get();
        $totalSteps = $filteredQuestionsByStep->count();
        $additionalSteps = 6;
        $checkoutData = $this->createCheckoutSession();
        $checkoutSessionToken = $checkoutData['token'] ?? null;
        $checkoutSessionId = $checkoutData['id'] ?? null;

        // Store in session
        session([
            'checkout_session_token' => $checkoutSessionToken,
            'checkout_session_id' => $checkoutSessionId,
        ]);
        return view('frontend.consultation.test', compact(
            'questionsByStep',
            'filteredQuestionsByStep',
            'options',
            'products',
            'totalSteps',
            'additionalSteps',
            'checkoutSessionToken',
            'checkoutSessionId',
        ));
    }
    private function createCheckoutSession()
    {
        try {
                $apiKey = env('SUPER_PAYMENTS_API_KEY');
            if (empty($apiKey)) {
                \Log::error('Super Payments API Key is not set in .env file');
                return ['token' => null, 'id' => null];
            }
            \Log::info('Using API Key starting with: ' . substr($apiKey, 0, 7));
            $response = Http::withHeaders([
                'Authorization' => $apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post('https://api.superpayments.com/v3/checkout-sessions');
                \Log::info('Super Payments API Response', [
                'status' => $response->status(),
                'body' => $response->json() ?: $response->body(),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // dd($data);
                    return [
                    'token' => $data['checkoutSessionToken'] ?? null,
                    'id' => $data['checkoutSessionId'] ?? null,
                ];
            } else {
                \Log::error('Super Payment API Error Response: ', [
                    'status' => $response->status(),
                    'body' => $response->json() ?: $response->body()
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('Super Payment Checkout Session Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }

        return [
            'token' => null,
            'id' => null,
        ];
    }

public function thanks()
{
    $order = session('order');
    $dataLayer = session('dataLayer');
    return view('frontend.consultation.success', compact('order', 'dataLayer'));
}
public function test(Request $request)
{
    $input = $request->all();

    $dataLayer = $this->generateDataLayer($input);

    // Flash success message and prepare data
    session()->flash('success', 'Order completed');

    return view('frontend.consultation.test-success', [
        'dataLayer' => $dataLayer,
        'order' => (object)[
            'order_number' => 'TEST-ORDER-123',
            'total' => $dataLayer['Order_Value'] ?? 0
        ],
        'success' => 'Order completed'
    ]);
}


    public function store(Request $request)
    {
        // dd($request->all());

          Log::info('Consultation form submitted', [
            'has_products' => $request->has('products') || $request->has('cart_products'),
            'has_address' => $request->has('full_name') && $request->has('address_line1')
        ]);
        try {
            $structuredData = $this->extractStructuredData($request);
    $structuredData['consultation']['processed'][] = [
    'question_id' => 1,
    'question' => 'BMI',
    'answer' => $request->bmi,
];
            // Don't hard-code doctor_id — OrderAssignmentService picks the
            // least-loaded online prescriber after order creation.
            $structuredData['dispensary_id'] = 1;
      $user = $this->prepareAndUpdateUser($request);
            $order = $this->consultationService->processConsultationOrder($structuredData);
$shipping = $order->shippingDetails;
$user = $order->customer;

$dataLayer = [
    'event' => 'purchase',
    'Transaction_ID' => $order->id,
    'Order_Value' => $order->total,
    'Name' => trim(($shipping->recipient_name) ?: $user->name),
    'email' => $user->email,
    'phone' => $shipping->phone_number ?? $user->phone,
    'address' => trim($shipping->address_line1 . ' ' . $shipping->address_line2),
    'city' => $shipping->city,
    'country' => $shipping->country,
    'postal_code' => $shipping->postal_code,
    'Region' => $shipping->state,
    'Currency' => 'GBP',
];
session()->flash('order', $order);
session()->flash('dataLayer', $dataLayer);
session()->flash('success', 'Your consultation has been submitted successfully!');
// if($order->status == 'failed'){
//             return redirect()->route('website.consultation.payment.failure');
// }
            return redirect()->route('website.consultation.order.success');
        } catch (\Exception $e) {
            Log::error('Error processing consultation: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            dd($e->getMessage());
         }
        }
public function thankYou()
{
    $order = session('order_id') ? Order::with(['items', 'customer', 'doctor', 'dispensary', 'shippingDetails'])->find(session('order_id')) : null;
    $dataLayer = session('dataLayer');
dd($order);
    return view('frontend.consultation.success', compact('order', 'dataLayer'));
}

        /**
         * Extract structured data from the request.
         */
    /**
 * Extract structured data from the request.
 */
// Update the payment array in the extractStructuredData method
protected function extractStructuredData(Request $request)
{
    // Start with empty data structure
    $structuredData = [
        'user' => [],
        'address' => [],
        'payment' => [],
        'cart' => [],
        'consultation' => [],
        'consent' => [
            // Patient consent — must be TRUE for processConsultationOrder()
            // to accept the submission. Wired to the "I confirm my medical
            // info is accurate..." checkbox on the final consultation step.
            'agreed' => $request->boolean('consent_agreed'),
        ],
    ];

    // If structured data is provided via JSON
    if ($request->filled('structured_user') &&
        $request->filled('structured_address') &&
        $request->filled('structured_payment') &&
        $request->filled('structured_cart')) {

        $consultation = $request->filled('structured_consultation')
            ? json_decode($request->structured_consultation, true)
            : $this->extractConsultationData($request);

        $structuredData = [
            'user' => json_decode($request->structured_user, true) ?: [],
            'address' => json_decode($request->structured_address, true) ?: [],
            'payment' => json_decode($request->structured_payment, true) ?: [],
            'cart' => json_decode($request->structured_cart, true) ?: [],
            'consultation' => array_merge(
                $consultation,
                ['processed' => $this->processConsultationData($consultation)]
            ),
            'consent' => [
                'agreed' => $request->boolean('consent_agreed'),
            ],
        ];
    } else {
        // Fallback to building data from form fields
        $consultation = $this->extractConsultationData($request);

        // Updated payment array to include status and amount
        $structuredData = [
            'user' => $this->extractUserData($request),
            'address' => $this->extractAddressData($request),
            'payment' => [
                'method' => $request->input('payment_method', 'Online'),
                'status' => $request->input('payment_status', ''),
                'amount' => $request->input('payment_amount', 0),
                'payment_id' => $request->input('payment_id', ''),
                'currency' => 'GBP', // Assuming GBP based on your £ symbol
                'timestamp' => now()->toIso8601String()
            ],
            'cart' => $this->extractCartData($request),
            'consultation' => array_merge(
                $consultation,
                ['processed' => $this->processConsultationData($consultation)]
            ),
            'consent' => [
                'agreed' => $request->boolean('consent_agreed'),
            ],
        ];
    }

    // Debugging info
    Log::debug('Structured consultation data extracted', [
        'has_user' => !empty($structuredData['user']),
        'has_address' => !empty($structuredData['address']),
        'has_cart' => !empty($structuredData['cart']['products']),
        'cart_products_count' => count($structuredData['cart']['products'] ?? []),
        'has_consultation' => !empty($structuredData['consultation']['answers']),
        'consultation_processed_count' => count($structuredData['consultation']['processed'] ?? []),
        'payment_status' => $structuredData['payment']['status'] ?? 'none'
    ]);

    return $structuredData;
}


/**
 * Extract cart data from the request.
 */
/**
 * Extract cart data from the request.
 *
 * @param \Illuminate\Http\Request $request
 * @return array
 */
protected function extractCartData(Request $request)
{
    // If cart_data JSON is available, use that
    if ($request->filled('cart_data')) {
        $cartData = json_decode($request->input('cart_data'), true);
        if (is_array($cartData) && isset($cartData['products']) && isset($cartData['summary'])) {
            return $cartData;
        }
    }

    // If product_data is available, build cart structure from that
    if ($request->has('product_data') && is_array($request->input('product_data'))) {
        $products = [];
        foreach ($request->input('product_data') as $product) {
            if (isset($product['id'], $product['title'], $product['price'])) {
                $products[] = [
                    'id' => $product['id'],
                    'title' => $product['title'],
                    'price' => (float) $product['price'],
                    'quantity' => $product['quantity'] ?? 1
                ];
            }
        }

        // Build the cart summary
        $subtotal = (float) $request->input('order_subtotal', 0);
        $shipping = (float) $request->input('order_shipping', 0);
        $tax = (float) $request->input('order_tax', 0);
        $total = (float) $request->input('order_total', 0);

        return [
            'products' => $products,
            'summary' => [
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'tax' => $tax,
                'total' => $total
            ]
        ];
    }

    // Default empty cart with payment amount as total if available
    return [
        'products' => [],
        'summary' => [
            'subtotal' => 0,
            'shipping' => 0,
            'tax' => 0,
            'total' => (float) $request->input('payment_amount', 0)
        ]
    ];
}

        protected function extractUserData(Request $request)
        {

            $userid=auth('web')->id();
            $userData = \App\Models\User::find($userid);
                $userData = [
                     'name'=> $userData->name,
                     'email'=> $userData->email,
                     'password'=> $userData->password,
                ];
             if (!empty($userData['email'])) {
                $existingUser = \App\Models\User::where('email', $userData['email'])->first();
                 if ($existingUser) {
                    // Include the user ID in the structured data
                    $userData['id'] = $existingUser->id;

                    // Log that we found an existing user
                    Log::info('Found existing user for consultation', [
                        'user_id' => $existingUser->id,
                        'email' => $existingUser->email
                    ]);
                }
            }

            return $userData;
        }

        /**
         * Extract address data from the request.
         */
        protected function extractAddressData(Request $request)
        {
            return [
                'full_name' => $request->input('full_name', ''),
                'address_line1' => $request->input('address_line1', ''),
                'address_line2' => $request->input('address_line2', ''),
                'city' => $request->input('city', ''),
                'state' => $request->input('state', ''),
                'zip' => $request->input('zip', ''),
                'country' => $request->input('country', ''),
                'phone' => $request->input('phone', '')
            ];
        }

 /**
 * Extract consultation data from the request.
 */
protected function extractConsultationData(Request $request)
{
    $consultationData = [
        'questions' => $request->input('question_text', []),
        'answers' => $request->input('answers', [])
    ];

    // Handle medication-related follow-up questions
    // Append medication details to question 13's answer
    if ($request->filled('selected_medication')) {
        $medicationDetails = [];

        // Collect all medication-related fields
        if ($request->filled('selected_medication')) {
            $medicationDetails[] = "Selected Medication: " . $request->input('selected_medication');
        }

        if ($request->filled('medication_current_dose')) {
            $medicationDetails[] = "Current Dose: " . $request->input('medication_current_dose');
        }

        if ($request->filled('medication_last_date')) {
            $medicationDetails[] = "Last Taken: " . $request->input('medication_last_date');
        }

        if ($request->filled('medication_previous_provider')) {
            $medicationDetails[] = "Previous Provider: " . $request->input('medication_previous_provider');
        }

        if ($request->filled('medication_other_provider')) {
            $medicationDetails[] = "Other Provider Details: " . $request->input('medication_other_provider');
        }

        // Find question 13 and append medication details to its answer
        if (!empty($medicationDetails)) {
            $questionId13 = 13;
            $medicationInfo = implode(' | ', $medicationDetails);

            // Check if question 13 already has an answer
            if (isset($consultationData['answers'][$questionId13])) {
                // Append to existing answer
                $consultationData['answers'][$questionId13] .= ' || Medication History: ' . $medicationInfo;
            } else {
                // Create new answer with medication details
                $consultationData['answers'][$questionId13] = 'Medication History: ' . $medicationInfo;

                // Ensure question text exists for question 13
                if (!isset($consultationData['questions'][$questionId13])) {
                    $consultationData['questions'][$questionId13] = 'Have you ever taken the following weight loss medications?';
                }
            }
        }
    }

    return $consultationData;
}

/**
 * Enhanced processConsultationData to handle the expanded question 13 answer
 */
protected function processConsultationData(array $consultation): array
{
    $processed = [];

    // Ensure questions and answers exist
    $questions = $consultation['questions'] ?? [];
    $answers = $consultation['answers'] ?? [];

    if (empty($questions) || empty($answers)) {
        return $processed;
    }

    foreach ($questions as $questionId => $questionText) {
        // Get the corresponding answer, if it exists
        $answer = $answers[$questionId] ?? null;

        // If answer is an array (e.g., multiple selections), join them into a string
        if (is_array($answer)) {
            $answer = implode(', ', $answer);
        }

        // Only add questions that have answers and are not empty
        if (!is_null($answer) && $answer !== '') {
            $processed[] = [
                'question_id' => $questionId,
                'question'    => $questionText,
                'answer'      => $answer,
            ];
        }
    }

    return $processed;
}

        /**
         * Display the success page.
         */


        public function handlePayment(Request $request)
        {
            return response()->json(['message' => 'Payment processed successfully']);
        }
        public function handleRefund(Request $request)
        {
            return response()->json(['message' => 'Refund processed successfully']);
        }

        public function generateDataLayer(array $input)
{
    return [
        'event'           => 'purchase',
        'Transaction_ID'  => $input['transaction_id'] ?? 'ORD-' . mt_rand(100000, 999999),
        'Order_Value'     => $input['order_total'] ?? 0.00,
        'Name'            => trim($input['full_name'] ?? $input['name'] ?? ''),
        'email'           => $input['email'] ?? '',
        'phone'           => $input['phone'] ?? '',
        'address'         => trim(($input['address_line1'] ?? '') . ' ' . ($input['address_line2'] ?? '')),
        'city'            => $input['city'] ?? '',
        'country'         => $input['country'] ?? '',
        'postal_code'     => $input['zip'] ?? '',
        'Region'          => $input['state'] ?? '',
        'Currency'        => 'GBP',
    ];
}
protected function prepareAndUpdateUser(Request $request): \App\Models\User
{
    $user = auth()->user();
$imageFields = [
    'id_front',
    'id_back',
    'side_body_photo',
    'front_body_photo',
    'scale_photo',
];

$imagePaths = [];

foreach ($imageFields as $field) {
    if ($request->hasFile($field)) {
        $imagePaths[$field] = $request->file($field)->store("user_verification", 'public');
    } elseif ($request->filled($field)) {
        $originalPath = 'temp_uploads/' . $request->input($field);
        $newPath = "user_verification" . $request->input($field);
        if (Storage::disk('public')->exists($originalPath)) {
            Storage::disk('public')->move($originalPath, $newPath);
            $imagePaths[$field] = $newPath;
        } else {
            $imagePaths[$field] = $request->input($field);
        }
    }
}
    $selfieImagePath = null;
    if ($request->has('selfie_data') && !empty($request->input('selfie_data'))) {
        $selfieImagePath = $this->saveBase64Image($request->input('selfie_data'));
    }
    $answers = $request->input('answers', []);
    $updateData = [
        'date_of_birth'        => data_get(json_decode($request->complete_form_data, true), '5'),
        'initial_weight'       => $request->input('answers.2'),
        'height'              => $request->input('answers.3'),
        'gender'              => strtolower(data_get(json_decode($request->complete_form_data, true), '1')) === 'female' ? 'female' : 'male',
        'bmi'                 => $request->bmi,
        'has_completed_survey' => true,
        'is_eligible'         => $request->bmi >= 27,
        'id_front'            => $imagePaths['id_front'],
        'id_back'             => $imagePaths['id_back'],
        'side_body_photo'     => $imagePaths['side_body_photo'],
        'front_body_photo'    => $imagePaths['front_body_photo'],
        'scale_photo'         => $imagePaths['scale_photo'],
    ];
    if ($selfieImagePath) {
        $updateData['selfie_photo'] = $selfieImagePath;
    }
    $user->update($updateData);
    if ($selfieImagePath) {
        session(['latest_selfie_path' => $selfieImagePath]);
    }
    return $user->refresh();
}
 private function saveBase64Image($base64Data, $directory = 'images/selfies')
{
    try {
        if (strpos($base64Data, 'data:image') === 0) {
            $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
        }
        $imageData = base64_decode($base64Data);

        if ($imageData === false) {
            throw new \Exception('Invalid base64 data');
        }
        $filename = 'selfie_' . time() . '_' . Str::random(8) . '.png';
        $filepath = $directory . '/' . $filename;
        $image = Image::read($imageData);
        $image->toPng();
        Storage::disk('public')->put($filepath, $image->encode());
        return $filepath;

    } catch (\Exception $e) {
        \Log::error('Failed to save base64 image: ' . $e->getMessage());
        return null;
    }
}
    }
