<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationQuestionOption extends Model
{
    use HasFactory;

    protected $table = 'consultation_question_options';
    
    protected $fillable = [
        'question_id',
        'option_text',
    ];

    /**
     * Get the question that owns the option.
     */
    public function question()
    {
        return $this->belongsTo(ConsultationQuestion::class, 'question_id');
    }
}