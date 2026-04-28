<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Prescription issued by a doctor against a specific order.
 *
 * Rows are IMMUTABLE once written. When a prescriber amends an order we
 * issue a fresh Prescription row and point the old one at it via
 * `superseded_by_id`. This preserves the regulator-friendly chain of
 * clinical decisions — you can always reconstruct what was prescribed
 * at any given timestamp.
 */
class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_number',
        'order_id',
        'doctor_id',
        'patient_id',
        'directions',
        'doctor_name_snapshot',
        'doctor_title_snapshot',
        'doctor_license_snapshot',
        'doctor_signature_path_snapshot',
        'patient_name_snapshot',
        'patient_dob_snapshot',
        'patient_address_snapshot',
        'issued_at',
        'valid_until',
        'pdf_path',
        'superseded_by_id',
        'superseded_at',
        'supersede_reason',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'valid_until' => 'date',
        'patient_dob_snapshot' => 'date',
        'superseded_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    /**
     * The newer prescription that replaces this one.
     */
    public function supersededBy()
    {
        return $this->belongsTo(self::class, 'superseded_by_id');
    }

    /**
     * Older prescriptions that this one replaces.
     */
    public function supersedes()
    {
        return $this->hasMany(self::class, 'superseded_by_id');
    }

    /* ─── Scopes ─────────────────────────────────────────── */

    public function scopeActive($query)
    {
        return $query->whereNull('superseded_by_id');
    }

    public function scopeForOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId)->orderByDesc('issued_at');
    }

    /* ─── Helpers ────────────────────────────────────────── */

    public function isSuperseded(): bool
    {
        return $this->superseded_by_id !== null;
    }
}
