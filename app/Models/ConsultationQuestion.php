<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'description',
        'is_required',
        'type',
        'step',
        'flow',
        'section',
        'meta',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
        'step' => 'integer',
        'meta' => 'array',
    ];

    public function options()
    {
        return $this->hasMany(ConsultationQuestionOption::class, 'question_id');
    }

    /**
     * Scope to active questions of a given flow (weight_loss, trt, hrt).
     */
    public function scopeForFlow($query, string $flow)
    {
        return $query->where('flow', $flow)->where('is_active', true);
    }
}
