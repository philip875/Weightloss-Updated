<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ConsultationPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'treatment_type',
        'dosage',
        'month_number',
        'package_name',
        'duration',
        'description',
        'features',
        'is_maintenance',
        'display_order',
    ];

    protected $casts = [
        'features' => 'array',
        'is_maintenance' => 'boolean',
        'month_number' => 'integer',
        'display_order' => 'integer',
    ];

    /**
     * Get the product that owns the consultation package
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope to get packages by treatment type
     */
    public function scopeByTreatment($query, $treatmentType)
    {
        return $query->where('treatment_type', $treatmentType);
    }

    /**
     * Scope to get maintenance packages
     */
    public function scopeMaintenance($query)
    {
        return $query->where('is_maintenance', true);
    }

    /**
     * Scope to get packages ordered by display order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order')->orderBy('month_number');
    }

    /**
     * Get formatted features as HTML list
     */
    public function getFormattedFeaturesAttribute()
    {
        if (!$this->features) {
            return '';
        }

        $features = collect($this->features)->map(function ($feature) {
            return "<li>{$feature}</li>";
        })->implode('');

        return "<ul>{$features}</ul>";
    }

    /**
     * Add a feature to the package
     */
    public function addFeature($feature)
    {
        $features = $this->features ?? [];
        $features[] = $feature;
        $this->features = $features;
        return $this;
    }

    /**
     * Remove a feature from the package
     */
    public function removeFeature($feature)
    {
        $features = collect($this->features ?? [])->reject(function ($item) use ($feature) {
            return $item === $feature;
        })->values()->toArray();

        $this->features = $features;
        return $this;
    }
}
