<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Append-only record of a patient accepting a specific block of consent text.
 * Never update or delete rows — if wording changes, capture a new row.
 */
class PatientConsent extends Model
{
    use HasFactory;

    const TYPE_MEDICAL_TREATMENT_AND_GP = 'medical_treatment_and_gp_notification';

    protected $fillable = [
        'user_id',
        'order_id',
        'consent_type',
        'agreed_text',
        'ip_address',
        'user_agent',
        'agreed_at',
    ];

    protected $casts = [
        'agreed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
