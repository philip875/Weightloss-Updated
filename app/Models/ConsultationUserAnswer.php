<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ConsultationUserAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'order_id',
        'consultation_type',
        'consultation_date',
        'question_id',
        'question_text',
        'question_type',
        'answer_data'
    ];

    protected $casts = [
        'answer_data' => 'array',
        'consultation_date' => 'datetime'
    ];

    /**
     * Get the user that owns the answer.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order associated with this consultation.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get formatted answer text for display
     */
    public function getFormattedAnswerAttribute()
    {
        // Handle case where answer_data might be a JSON string (reorder consultations)
        $answerData = $this->answer_data;
        if (is_string($answerData)) {
            try {
                $answerData = json_decode($answerData, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $answerData = $this->answer_data; // Fallback to original if decode fails
                }
            } catch (\Exception $e) {
                $answerData = $this->answer_data; // Fallback to original if decode fails
            }
        }

        switch ($this->question_type) {
            case 'radio':
                return $answerData['option_text'] ?? 'No answer selected';

            case 'checkbox':
                if (isset($answerData['selected_options']) && is_array($answerData['selected_options'])) {
                    return collect($answerData['selected_options'])
                        ->pluck('option_text')
                        ->join(', ');
                }
                return 'No options selected';

            case 'date':
            case 'text_date':
                // Handle reorder consultations where the answer might be in 'details' field
                if (isset($answerData['details']) && !empty($answerData['details'])) {
                    $value = $answerData['details'];
                } else {
                    $value = $answerData['value'] ?? 'No answer provided';
                }

                if ($value !== 'No answer provided' && !empty($value)) {
                    // Clean up escaped slashes and format date
                    $cleanValue = str_replace('\\/', '/', $value);
                    try {
                        // Try to parse and format the date
                        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $cleanValue)) {
                            return $cleanValue; // Already in correct format
                        } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $cleanValue)) {
                            return \Carbon\Carbon::createFromFormat('Y-m-d', $cleanValue)->format('d/m/Y');
                        } else {
                            return \Carbon\Carbon::parse($cleanValue)->format('d/m/Y');
                        }
                    } catch (\Exception $e) {
                        return $cleanValue; // Return cleaned value if parsing fails
                    }
                }
                return $value;
            case 'textarea':
                // Handle reorder consultations where the answer might be in 'details' field
                if (isset($answerData['details']) && !empty($answerData['details'])) {
                    return $answerData['details'];
                }
                return $answerData['value'] ?? 'No answer provided';

            case 'info':
                // Info type questions are informational only, no real answer
                return 'Informational message (no answer required)';

            default:
                // Fallback: check if there's a 'details' field (for reorder consultations)
                if (isset($answerData['details']) && !empty($answerData['details'])) {
                    return $answerData['details'];
                }
                // Check if there's a 'value' field
                if (isset($answerData['value']) && !empty($answerData['value'])) {
                    return $answerData['value'];
                }
                return 'No answer provided';
        }
    }

    /**
     * Get rejection status for this answer
     */
    public function getRejectionStatusAttribute()
    {
        $rejectionService = app(\App\Services\ConsultationRejectionService::class);
        return $rejectionService->evaluateAnswer(
            $this->question_id,
            $this->answer_data,
            $this->question_type
        );
    }

    /**
     * Get rejection reason for this answer
     */
    public function getRejectionReasonAttribute()
    {
        $rejectionService = app(\App\Services\ConsultationRejectionService::class);
        return $rejectionService->getRejectionReason(
            $this->question_id,
            $this->answer_data,
            $this->question_type
        );
    }

    /**
     * Check if this answer is auto-rejected
     */
    public function isAutoRejected()
    {
        return $this->rejection_status === 'auto_reject';
    }

    /**
     * Check if this answer is proposed for rejection
     */
    public function isProposedRejected()
    {
        return $this->rejection_status === 'proposed_reject';
    }

    /**
     * Check if this answer is approved
     */
    public function isApproved()
    {
        return $this->rejection_status === 'approved';
    }

    /**
     * Scope to get answers for a specific user or session
     */
    public function scopeForUserOrSession($query, $userId = null, $sessionId = null)
    {
        return $query->where(function ($q) use ($userId, $sessionId) {
            if ($userId) {
                $q->where('user_id', $userId);
            } else {
                $q->where('session_id', $sessionId);
            }
        });
    }

    /**
     * Scope to get answers by consultation type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('consultation_type', $type);
    }

    /**
     * Scope to get latest consultation for a user
     */
    public function scopeLatestConsultation($query, $userId)
    {
        return $query->where('user_id', $userId)
            ->whereIn('id', function($subQuery) use ($userId) {
                $subQuery->select(DB::raw('MAX(id)'))
                    ->from('consultation_user_answers')
                    ->where('user_id', $userId)
                    ->groupBy('question_id');
            });
    }

    /**
     * Scope to get all consultations for a user (grouped by session)
     */
    public function scopeAllConsultations($query, $userId)
    {
        return $query->where('user_id', $userId)
            ->orderBy('consultation_date', 'desc')
            ->orderBy('session_id', 'desc');
    }

    /**
     * Scope to get consultation by order
     */
    public function scopeByOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    /**
     * Get all unique consultations for a user (grouped by session_id)
     */
    public static function getConsultationHistory($userId)
    {
        return self::where('user_id', $userId)
            ->select('session_id', 'consultation_type', 'consultation_date', 'order_id', DB::raw('COUNT(*) as answer_count'))
            ->groupBy('session_id', 'consultation_type', 'consultation_date', 'order_id')
            ->orderBy('consultation_date', 'desc')
            ->get();
    }
}
