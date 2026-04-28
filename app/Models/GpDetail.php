<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GpDetail extends Model
{
    protected $fillable = [
        'user_id',
        'gp_location_id',
        'gp_email',
        'gp_name',
        'gp_practice_name',
        'gp_phone',
        'gp_address',
        'gp_city',
        'gp_postcode',
    ];

    /**
     * Get the user that owns the GP details
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the GP location
     */
    public function gpLocation(): BelongsTo
    {
        return $this->belongsTo(GpLocation::class, 'gp_location_id');
    }

    /**
     * Get the effective GP email (from location or direct)
     */
    public function getEffectiveEmailAttribute(): ?string
    {
        // Priority: direct email > location email
        if ($this->gp_email) {
            return $this->gp_email;
        }

        if ($this->gpLocation && $this->gpLocation->gp_email) {
            return $this->gpLocation->gp_email;
        }

        return null;
    }

    /**
     * Get the effective GP name
     */
    public function getEffectiveNameAttribute(): ?string
    {
        if ($this->gp_name) {
            return $this->gp_name;
        }

        if ($this->gpLocation) {
            return $this->gpLocation->practice_name;
        }

        return null;
    }

    /**
     * Get the effective GP practice name
     */
    public function getEffectivePracticeNameAttribute(): ?string
    {
        if ($this->gp_practice_name) {
            return $this->gp_practice_name;
        }

        if ($this->gpLocation) {
            return $this->gpLocation->practice_name;
        }

        return null;
    }

    /**
     * Get the effective GP phone
     */
    public function getEffectivePhoneAttribute(): ?string
    {
        if ($this->gp_phone) {
            return $this->gp_phone;
        }

        if ($this->gpLocation) {
            return $this->gpLocation->phone;
        }

        return null;
    }

    /**
     * Get the effective GP address
     */
    public function getEffectiveAddressAttribute(): ?string
    {
        if ($this->gp_address) {
            return $this->gp_address;
        }

        if ($this->gpLocation) {
            return $this->gpLocation->full_address;
        }

        return null;
    }
}

