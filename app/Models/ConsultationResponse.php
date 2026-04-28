<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationResponse extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_id',
        'user_id',
        'question_id',
        'question_text',
        'answer',
        'consultation_data',
    ];
    protected $casts = [
        'consultation_data' => 'array'
    ];
    /**
     * Get the user that owns the response.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the question associated with this response.
     */
    public function question()
    {
        return $this->belongsTo(ConsultationQuestion::class, 'question_id');
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}