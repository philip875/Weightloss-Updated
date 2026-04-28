<?php

namespace App\Models\Seo;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class GoogleMerchantProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'google_product_id',
        'google_title',
        'google_sku',
        'google_link',
        'google_image_link',
        'availability',
        'condition',
        'sync_status',
        'sync_error_message',
        'last_synced_at',
        'google_errors',
        'google_warnings',
        'is_synced'
    ];

    protected $casts = [
        'google_errors' => 'array',
        'google_warnings' => 'array',
        'last_synced_at' => 'datetime',
        'is_synced' => 'boolean'
    ];

    // Constants
    const SYNC_STATUS_OPTIONS = [
        'pending' => 'Pending',
        'synced' => 'Synced',
        'error' => 'Error',
        'disabled' => 'Disabled'
    ];

    const AVAILABILITY_OPTIONS = [
        'in stock' => 'In Stock',
        'out of stock' => 'Out of Stock',
        'preorder' => 'Pre-order',
        'backorder' => 'Back Order'
    ];

    const CONDITION_OPTIONS = [
        'new' => 'New',
        'refurbished' => 'Refurbished',
        'used' => 'Used'
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Scopes
    public function scopeSynced($query)
    {
        return $query->where('sync_status', 'synced');
    }

    public function scopeErrors($query)
    {
        return $query->where('sync_status', 'error');
    }

    public function scopePending($query)
    {
        return $query->where('sync_status', 'pending');
    }

    // Accessors
    public function getHasErrorsAttribute()
    {
        return !empty($this->google_errors) || $this->sync_status === 'error';
    }

    public function getHasWarningsAttribute()
    {
        return !empty($this->google_warnings);
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->sync_status) {
            'synced' => 'bg-success',
            'error' => 'bg-danger',
            'pending' => 'bg-warning',
            'disabled' => 'bg-secondary',
            default => 'bg-light'
        };
    }

    // Methods
    public function needsSync()
    {
        if ($this->sync_status === 'disabled') {
            return false;
        }

        return $this->sync_status === 'pending' ||
               $this->sync_status === 'error' ||
               $this->last_synced_at === null ||
               $this->product->updated_at > $this->last_synced_at;
    }

    public function markAsSynced()
    {
        $this->update([
            'sync_status' => 'synced',
            'is_synced' => true,
            'last_synced_at' => now(),
            'sync_error_message' => null
        ]);
    }

    public function markAsError($errorMessage)
    {
        $this->update([
            'sync_status' => 'error',
            'is_synced' => false,
            'sync_error_message' => $errorMessage,
            'last_synced_at' => now()
        ]);
    }
}
