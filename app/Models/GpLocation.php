<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GpLocation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'practice_code',
        'practice_name',
        'org_code',
        'sub_location_code',
        'building_name',
        'street',
        'city',
        'county',
        'postcode',
        'open_date',
        'close_date',
        'status_code',
        'org_sub_type_code',
        'parent_org_code',
        'join_parent_date',
        'left_parent_date',
        'phone',
        'prescribing_setting',
        'ccg_code',
        'type',
        'gp_email',
    ];

    /**
     * Get all patients registered with this GP
     */
    public function gpDetails(): HasMany
    {
        return $this->hasMany(GpDetail::class, 'gp_location_id');
    }

    /**
     * Get the full address
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->building_name,
            $this->street,
            $this->city,
            $this->county,
            $this->postcode,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get display name with postcode
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->practice_name . ' - ' . $this->postcode;
    }

    /**
     * Check if GP has email
     */
    public function hasEmail(): bool
    {
        return !empty($this->gp_email);
    }

    /**
     * Scope to filter by search term
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('practice_name', 'LIKE', "%{$search}%")
              ->orWhere('postcode', 'LIKE', "%{$search}%")
              ->orWhere('city', 'LIKE', "%{$search}%")
              ->orWhere('street', 'LIKE', "%{$search}%")
              ->orWhere('practice_code', 'LIKE', "%{$search}%");
        });
    }

    /**
     * Scope to filter by postcode
     */
    public function scopeByPostcode($query, $postcode)
    {
        return $query->where('postcode', 'LIKE', "%{$postcode}%");
    }

    /**
     * Scope to filter by city
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', 'LIKE', "%{$city}%");
    }

    /**
     * Scope to get GPs with email
     */
    public function scopeWithEmail($query)
    {
        return $query->whereNotNull('gp_email');
    }

    /**
     * Scope to get GPs without email
     */
    public function scopeWithoutEmail($query)
    {
        return $query->whereNull('gp_email');
    }

    /**
     * Scope to get active GPs (not closed)
     */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('close_date')
              ->orWhere('close_date', '');
        });
    }
}

