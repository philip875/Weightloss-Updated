<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Discount extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * times_used is intentionally excluded so it can't be mass-assigned
     * from request data and must be modified via incrementUsage().
     */
    protected $fillable = [
        'code',
        'type',
        'value',
        'is_global',
        'expires_at',
        'minimum_order_amount',
        'quantity',
        'active',
        'created_by',
        'updated_by',
    ];
   protected $casts = [
        'expires_at' => 'datetime',
        'value' => 'decimal:2',
        'minimum_order_amount' => 'decimal:2',
        'is_global' => 'boolean',
        'active' => 'boolean',
    ];
    public function products()
    {
        return $this->belongsToMany(Product::class, 'discount_product');
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'discount_category');
    }
    // Check if discount is active and not expired
    public function isValid()
    {
        return $this->active && ($this->expires_at === null || $this->expires_at > now());
    }
       public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to get non-expired discounts.
     */
    public function scopeNotExpired($query)
    {
        return $query->where(function($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }

    /**
     * Check if discount is expired.
     */
    public function isExpired()
    {
        return $this->expires_at && $this->expires_at < now();
    }

    /**
     * Check if discount usage limit is reached.
     */
    public function isUsageLimitReached()
    {
        return $this->quantity !== null && $this->times_used >= $this->quantity;
    }

    /**
     * Increment the usage count.
     */
    public function incrementUsage()
    {
        $this->increment('times_used');
    }
    public function orders()
    {
        return $this->hasMany(Order::class, 'discount_id');
    }
}
