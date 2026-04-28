<?php

namespace App\Http\Controllers;

use App\Models\ConsultationUserAnswer;
use App\Models\ConsultationQuestion;
use App\Models\ConsultationQuestionOption;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ConsultationReviewController extends Controller
{
    /**
     * Display the consultation review form.
     */
    public function create($orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        return view('consultation.review', [
            'order' => $order,
            'latestReview' => null,
            'reviewNumber' => 1
        ]);
    }

    /**
     * Display the standalone consultation review form.
     */
    public function showForm($orderId)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($orderId);

        // Load all consultation questions from the database
        $questions = ConsultationQuestion::with('options')
            ->where('is_active', 1)
            ->orderBy('order', 'asc')
            ->get();

        return view('consultation.review-form', [
            'orderId' => $orderId,
            'order' => $order,
            'questions' => $questions
        ]);
    }

    /**
     * Store a new consultation review.
     */
    public function store(Request $request)
    {
        try {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'answers' => 'required|array'
        ]);

        $order = Order::where('user_id', Auth::id())->findOrFail($request->order_id);

            // Log the incoming data for debugging
            Log::info('Review submission data:', [
            'user_id' => Auth::id(),
            'order_id' => $request->order_id,
                'answers' => $request->answers
            ]);

            // Save answers to consultation_user_answers table with type 'review'
            $sessionId = 'health_review_' . Auth::id() . '_' . now()->timestamp;
            $consultationDate = now();
            $savedAnswers = [];

            foreach ($request->answers as $questionId => $answerValue) {
                // Get question details from database
                $question = ConsultationQuestion::find($questionId);
                if (!$question) {
                    Log::warning("Question not found: {$questionId}");
                    continue;
                }

                $answerData = [];

                // Check if answer data is already in the correct format (from JavaScript)
                if (is_array($answerValue) && isset($answerValue['type'])) {
                    // Answer data is already formatted from JavaScript
                    $answerData = $answerValue;
                    $answerData['consultation_type'] = 'review';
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
                                    'consultation_type' => 'review',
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
                                    'consultation_type' => 'review',
                                    'consultation_date' => $consultationDate->toDateTimeString()
                                ];
                            }
                            break;

                        case 'textarea':
                        case 'text':
                        case 'text_date':
                            $answerData = [
                                'type' => $question->type,
                                'value' => $answerValue,
                                'consultation_type' => 'review',
                                'consultation_date' => $consultationDate->toDateTimeString()
                            ];
                            break;

                        default:
                            $answerData = [
                                'type' => $question->type,
                                'value' => $answerValue,
                                'consultation_type' => 'review',
                                'consultation_date' => $consultationDate->toDateTimeString()
                            ];
                            break;
                    }
                }

                if (!empty($answerData)) {
                    // Create new consultation answer record
                    $savedAnswer = ConsultationUserAnswer::create([
                        'user_id' => Auth::id(),
                        'session_id' => $sessionId,
                        'order_id' => $request->order_id,
                        'consultation_type' => 'review',
                        'consultation_date' => $consultationDate,
                        'question_id' => $questionId,
                        'question_text' => $question->question,
                        'question_type' => $question->type,
                        'answer_data' => $answerData
                    ]);
                    $savedAnswers[] = $savedAnswer;
                }
            }

            Log::info('Health review submitted successfully', [
            'user_id' => Auth::id(),
            'order_id' => $request->order_id,
                'session_id' => $sessionId,
                'answers_count' => count($savedAnswers),
                'consultation_type' => 'review'
        ]);

        return response()->json([
            'success' => true,
                'message' => 'Health review submitted successfully',
                'answers_count' => count($savedAnswers)
            ]);

        } catch (\Exception $e) {
            Log::error('Health review submission failed:', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'order_id' => $request->order_id ?? 'unknown',
                'answers' => $request->answers ?? 'unknown'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit health review: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display consultation review history for a user.
     */
    public function index()
    {
        // Get review sessions from consultation_user_answers table
        $reviewSessions = ConsultationUserAnswer::where('user_id', Auth::id())
            ->where('consultation_type', 'review')
            ->select('session_id', 'consultation_date', 'order_id')
            ->groupBy('session_id', 'consultation_date', 'order_id')
            ->orderBy('consultation_date', 'desc')
            ->paginate(10);

        // Get recent orders for the review form
        $recentOrders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('consultation.review-history', [
            'reviews' => $reviewSessions,
            'recentOrders' => $recentOrders
        ]);
    }

    /**
     * Display a specific consultation review.
     */
    public function show($sessionId)
    {
        $reviewSession = ConsultationUserAnswer::where('user_id', Auth::id())
            ->where('session_id', $sessionId)
            ->where('consultation_type', 'review')
            ->first();

        if (!$reviewSession) {
            abort(404);
        }

        $reviewAnswers = ConsultationUserAnswer::where('session_id', $sessionId)
            ->where('consultation_type', 'review')
            ->orderBy('question_id')
            ->get();

        return view('consultation.review-detail', [
            'reviewSession' => $reviewSession,
            'reviewAnswers' => $reviewAnswers
        ]);
    }

}
