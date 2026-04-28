<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\ReOrderService;
use App\Repositories\OrderRepository;
use App\Models\ConsultationQuestion;
use App\Models\ConsultationUserAnswer;
use App\Models\ConsultationQuestionOption;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ReOrderController extends Controller
{
    protected $reOrderService;
    protected $orderRepository;

    public function __construct(ReOrderService $reOrderService, OrderRepository $orderRepository)
    {
        $this->reOrderService = $reOrderService;
        $this->orderRepository = $orderRepository;
    }

    public function getOrderItems($orderId)
    {
        try {
            $orderData = $this->reOrderService->getOrderItems($orderId);
            return view('customer.reorder', [
                'orderData' => $orderData
            ]);
         } catch (\Exception $e) {

            return redirect()->route('customer.orders.index')->with('error', $e->getMessage());
        }
    }

    public function createReOrder(Request $request, $orderId)
    {

          $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping' => 'required|numeric|min:0'

        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data provided',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $result = $this->reOrderService->createReOrder($orderId, $request->items , $request->shipping);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Show consultation reorder form
     */
    public function showConsultationReorder($orderId)
    {
        try {
            $orderData = $this->reOrderService->getOrderItems($orderId);
            // Get user gender for filtering questions
            $user = Auth::user();
            $userGender = $user->gender ?? null;
            // Load MOST RECENT consultation answers for this user (latest answers for each question)
            $existingAnswers = ConsultationUserAnswer::latestConsultation(Auth::id())->get();

            Log::info('Loading consultation reorder page', [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'user_gender' => $userGender,
                'previous_answers_count' => $existingAnswers->count()
            ]);

            return view('consultation.consultation-reorder', [
                'orderData' => $orderData,
                'existingAnswers' => $existingAnswers,
                'userGender' => $userGender
            ]);
        } catch (\Exception $e) {
            return redirect()->route('customer.orders.index')->with('error', $e->getMessage());
        }
    }


    /**
     * Save consultation answers via AJAX (without submitting order)
     */
    public function saveConsultationAnswers(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $answers = $request->answers;

            // Save answers to the database
            $this->saveAnswersToDatabase($answers, $orderId);

            return response()->json([
                'success' => true,
                'message' => 'Answers saved successfully',
                'answers_count' => count($answers)
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to save consultation answers: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save answers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save media files via AJAX (body photos & verification documents)
     */
    public function saveMediaFiles(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'body_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'verification_documents.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            // Upload media files
            $uploadedFiles = $this->handleMediaFilesUpload([], $orderId);

            return response()->json([
                'success' => true,
                'message' => 'Media files uploaded successfully',
                'files_count' => count($uploadedFiles),
                'uploaded_files' => $uploadedFiles
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to upload media files: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload files: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit consultation reorder
     */
    public function submitConsultationReorder(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'answers' => 'required|string',
            'selected_products' => 'required|string',
            'shipping' => 'required|numeric|min:0',
            'original_order_id' => 'required|integer|exists:orders,id',
            'body_photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'verification_documents.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            // Parse JSON data
            $answers = json_decode($request->answers, true);
            $selectedProducts = json_decode($request->selected_products, true);

            // Validate parsed data
            if (!is_array($answers) || !is_array($selectedProducts)) {
                throw new \Exception('Invalid data format provided');
            }

            if (empty($selectedProducts)) {
                throw new \Exception('Please select at least one product');
            }

            // Store consultation data in session instead of saving to database
            session([
                'consultation_reorder_data' => [
                    'original_order_id' => $orderId,
                    'answers' => $answers,
                    'selected_products' => $selectedProducts,
                    'shipping' => $request->shipping,
                    'body_photos' => $request->file('body_photos', []),
                    'verification_documents' => $request->file('verification_documents', []),
                ]
            ]);

            // Create reorder WITHOUT consultation data (will be saved after payment)
            $result = $this->reOrderService->createConsultationReOrder(
                $orderId,
                $selectedProducts,
                $request->shipping,
                [], // Empty answers - will be saved after payment
                []  // Empty media files - will be saved after payment
            );

            if ($result['success']) {
                // Redirect to checkout page for payment processing
                return redirect()->route('checkout.show', $result['order_id'])
                    ->with('success', 'Your consultation reorder has been created successfully. Please proceed to checkout to complete your payment.');
            } else {
                throw new \Exception($result['message'] ?? 'Failed to submit consultation reorder');
            }

        } catch (\Exception $e) {
            Log::error('Consultation reorder submission failed: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);

            return redirect()->back()
                ->with('error', 'Failed to submit consultation reorder: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Save consultation answers to database (create new records - KEEPS HISTORY)
     */
    public function saveAnswersToDatabase($answers, $orderId)
    {
        $userId = Auth::id();
        $consultationDate = now();
        $sessionId = 'reorder_' . $orderId . '_' . $consultationDate->timestamp; // Unique session ID for this consultation

        Log::info('Saving NEW consultation answers (keeping history):', [
            'user_id' => $userId,
            'order_id' => $orderId,
            'session_id' => $sessionId,
            'consultation_type' => 'reorder',
            'consultation_date' => $consultationDate,
            'answers_count' => count($answers),
        ]);

        // DON'T delete previous answers - we want to keep consultation history
        // Each reorder creates a NEW consultation record

        foreach ($answers as $questionId => $answerValue) {
            $answerData = [];

            // Handle special question types that don't have a question ID in database
            if ($questionId === 'health_status') {
                // Health status is a special reorder-only answer
                if (is_array($answerValue) && isset($answerValue['type'])) {
                    $answerData = $answerValue;
                    $answerData['consultation_type'] = 'reorder';
                    $answerData['consultation_date'] = $consultationDate->toDateTimeString();

                    // Save the health status answer
                    ConsultationUserAnswer::create([
                        'user_id' => $userId,
                        'session_id' => $sessionId,
                        'order_id' => $orderId,
                        'consultation_type' => 'reorder',
                        'consultation_date' => $consultationDate,
                        'question_id' => 0, // Special ID for health status
                        'question_text' => 'Health Status Changes',
                        'question_type' => $answerData['type'],
                        'answer_data' => json_encode($answerData)
                    ]);

                    Log::info('Saved health status answer', [
                        'user_id' => $userId,
                        'order_id' => $orderId,
                        'has_changes' => $answerData['value'] === 'yes'
                    ]);
                }
                continue; // Skip to next answer
            }

            // Get question details for regular questions
            $question = ConsultationQuestion::find($questionId);
            if (!$question) {
                Log::warning("Question not found: {$questionId}");
                continue;
            }

            // Check if answer data is already in the correct format (from JavaScript)
            if (is_array($answerValue) && isset($answerValue['type'])) {
                // Answer data is already formatted from JavaScript
                $answerData = $answerValue;
                $answerData['consultation_type'] = 'reorder';
                $answerData['consultation_date'] = $consultationDate->toDateTimeString();
            } else {
                // Handle legacy format or simple values
                switch ($question->type) {
                    case 'radio':
                        $option = ConsultationQuestionOption::find($answerValue);
                        if ($option) {
                            $answerData = [
                                'type' => 'radio',
                                'option_id' => $option->id,
                                'option_text' => $option->option_text,
                                'consultation_type' => 'reorder',
                                'consultation_date' => $consultationDate->toDateTimeString()
                            ];
                        }
                        break;

                    case 'checkbox':
                        if (is_array($answerValue)) {
                            $selectedOptions = [];
                            foreach ($answerValue as $optionId) {
                                $option = ConsultationQuestionOption::find($optionId);
                                if ($option) {
                                    $selectedOptions[] = [
                                        'option_id' => $option->id,
                                        'option_text' => $option->option_text
                                    ];
                                }
                            }
                            $answerData = [
                                'type' => 'checkbox',
                                'selected_options' => $selectedOptions,
                                'consultation_type' => 'reorder',
                                'consultation_date' => $consultationDate->toDateTimeString()
                            ];
                        }
                        break;

                    case 'text_date':
                    case 'textarea':
                        $answerData = [
                            'type' => $question->type,
                            'value' => $answerValue,
                            'consultation_type' => 'reorder',
                            'consultation_date' => $consultationDate->toDateTimeString()
                        ];
                        break;

                    default:
                        $answerData = [
                            'type' => $question->type,
                            'value' => $answerValue,
                            'consultation_type' => 'reorder',
                            'consultation_date' => $consultationDate->toDateTimeString()
                        ];
                }
            }

            if (!empty($answerData)) {
                // Create new consultation answer record with full tracking
                $newAnswer = ConsultationUserAnswer::create([
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                    'order_id' => $orderId,
                    'consultation_type' => 'reorder',
                    'consultation_date' => $consultationDate,
                    'question_id' => $questionId,
                    'question_text' => $question->question,
                    'question_type' => $question->type,
                    'answer_data' => $answerData
                ]);

                Log::info("Created new consultation answer (history preserved)", [
                    'answer_id' => $newAnswer->id,
                    'order_id' => $orderId,
                    'consultation_type' => 'reorder',
                    'question_id' => $questionId
                ]);
            }
        }

        Log::info('✅ Consultation history saved successfully', [
            'user_id' => $userId,
            'order_id' => $orderId,
            'total_answers' => count($answers),
            'consultation_type' => 'reorder',
            'consultation_date' => $consultationDate
        ]);
    }

    /**
     * Handle media files upload for consultation (verification & body photos)
     */
    public function handleMediaFilesUpload($mediaFiles, $orderId)
    {
        $user = Auth::user();
        $userId = Auth::id();
        $consultationDate = now();
        $sessionId = 'reorder_' . $orderId . '_' . $consultationDate->timestamp;

        Log::info('Processing media files for consultation reorder', [
            'order_id' => $orderId,
            'user_id' => $userId,
            'files_count' => count($mediaFiles),
            'consultation_type' => 'reorder'
        ]);

        // Process media files from the request
        if ($request = request()) {
            $uploadedFiles = [];

            // Handle body photos
            if ($request->hasFile('body_photos')) {
                foreach ($request->file('body_photos') as $index => $photo) {
                    $uploadedFiles[] = $this->saveBodyPhoto($photo, $index, $orderId, $sessionId, $consultationDate);
                }
            }

            // Handle verification documents
            if ($request->hasFile('verification_documents')) {
                foreach ($request->file('verification_documents') as $index => $document) {
                    $uploadedFiles[] = $this->saveVerificationDocument($document, $index, $orderId, $sessionId, $consultationDate);
                }
            }

            Log::info('✅ Media files uploaded successfully', [
                'order_id' => $orderId,
                'total_uploaded' => count($uploadedFiles),
                'consultation_type' => 'reorder'
            ]);

            return $uploadedFiles;
        }

        return [];
    }

    /**
     * Save body photo with consultation tracking
     */
    private function saveBodyPhoto($photo, $index, $orderId, $sessionId, $consultationDate)
    {
        $user = Auth::user();

        // Determine photo type - CORRECT ORDER: front, side, scale
        $photoTypes = ['front_body', 'side_body', 'scale_weight', 'progress'];
        $photoType = $photoTypes[$index] ?? 'additional';

        // Generate unique filename
        $filename = 'body_photo_' . $user->id . '_' . $photoType . '_' . time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();

        // Store the photo in the SAME folder as initial consultations
        $path = $photo->storeAs('user_body_photos', $filename, 'public');
        $filesize = $photo->getSize();

        // Create meta data WITH consultation tracking
        $metaData = [
            'photo_type' => $photoType,
            'original_name' => $photo->getClientOriginalName(),
            'upload_date' => $consultationDate->toDateTimeString(),
            'order' => $index + 1,
            // Consultation tracking
            'consultation_session_id' => $sessionId,
            'consultation_type' => 'reorder',
            'consultation_date' => $consultationDate->toDateTimeString(),
            'order_id' => $orderId,
            'purpose' => 'progress_tracking' // To show before/after in doctor chat
        ];

        // Add file using the trait method
        $file = $user->addFile($filename, $path, 'body_photo', $filesize, false, $metaData);

        Log::info("Body photo saved with consultation tracking", [
            'file_id' => $file->id,
            'photo_type' => $photoType,
            'order_id' => $orderId,
            'consultation_type' => 'reorder'
        ]);

        return [
            'id' => $file->id,
            'type' => 'body_photo',
            'subtype' => $photoType,
            'url' => $file->url,
            'consultation_type' => 'reorder',
            'order_id' => $orderId
        ];
    }

    /**
     * Save verification document with consultation tracking
     */
    private function saveVerificationDocument($document, $index, $orderId, $sessionId, $consultationDate)
    {
        $user = Auth::user();

        // Determine document type
        $documentTypes = ['id_front', 'id_back', 'selfie_photo', 'additional'];
        $documentType = $documentTypes[$index] ?? 'additional';

        // Generate unique filename
        $filename = 'verification_' . $user->id . '_' . $documentType . '_' . time() . '_' . uniqid() . '.' . $document->getClientOriginalExtension();

        // Store the document in the SAME folder as initial consultations
        $path = $document->storeAs('user_verification', $filename, 'public');
        $filesize = $document->getSize();

        // Create meta data WITH consultation tracking
        $metaData = [
            'document_type' => $documentType,
            'original_name' => $document->getClientOriginalName(),
            'upload_date' => $consultationDate->toDateTimeString(),
            'order' => $index + 1,
            // Consultation tracking
            'consultation_session_id' => $sessionId,
            'consultation_type' => 'reorder',
            'consultation_date' => $consultationDate->toDateTimeString(),
            'order_id' => $orderId,
            'purpose' => 'verification' // For identification
        ];

        // Add file using the trait method
        $file = $user->addFile($filename, $path, 'verification', $filesize, false, $metaData);

        Log::info("Verification document saved with consultation tracking", [
            'file_id' => $file->id,
            'document_type' => $documentType,
            'order_id' => $orderId,
            'consultation_type' => 'reorder'
        ]);

        return [
            'id' => $file->id,
            'type' => 'verification',
            'subtype' => $documentType,
            'url' => $file->url,
            'consultation_type' => 'reorder',
            'order_id' => $orderId
        ];
    }
}
