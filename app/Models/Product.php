<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Product extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'title',
        'slug',
        'short_desc',
        'desc',
        'price',
        'stock',
        'low_limit',
        'stock_status',
        'weight',
        'product_type',
        'tags',
        'min_buy',
        'max_buy',
        'high_risk',
        'leaflet_link',
        'comb_variants',
        'SKU',
        'barcode',
        'cut_price',
        'category_id',
        'sub_category',
        'child_category',
        'product_template',
        'question_risk',
        'question_category',
        'meta_data',
        'additional_info',
        'ingredients',
        'usage_instructions',
        'status',
        'is_featured',
        'is_bestseller',
        'is_week_deal',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cut_price' => 'decimal:2',
        'tags' => 'array',
        'meta_data' => 'array',
        'additional_info' => 'array',
        'ingredients' => 'array',
        'usage_instructions' => 'array',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_week_deal' => 'boolean',

    ];

    // Boot method to handle events
    protected static function boot()
    {
        parent::boot();
         static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
            if (auth()->check()) {
                $product->created_by = auth()->id();
            }
        });
        static::updating(function ($product) {
            if (auth()->check()) {
                $product->updated_by = auth()->id();
            }
        });
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category');
    }
    public function childCategory()
    {
        return $this->belongsTo(Category::class, 'child_category');
    }
   public function creator()
   {
    return $this->belongsTo(SuperAdmin::class, 'created_by');
   }

public function updater()
{
    return $this->belongsTo(SuperAdmin::class, 'updated_by');
}
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }
     public function reviews()
     {
    return $this->hasMany(ProductReview::class)->where('is_approved', 1);
    }

    public function faqs()
    {
        return $this->hasMany(ProductFaq::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function relatedProducts()
    {
        return $this->belongsToMany(
            Product::class,
            'related_products',
            'product_id',
            'related_product_id'
        )->withPivot('relation_type', 'sort_order')->withTimestamps();
    }
    public function getMainImageAttribute()
    {
        return $this->files()->where('is_main', true)->first();
    }
    public function getGalleryImagesAttribute()
    {
        return $this->files()
            ->where('is_main', false)
             ->get();
    }
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_status', 'IN');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBestseller($query)
    {
        return $query->where('is_bestseller', true);
    }
    public function isInStock()
    {
        return $this->stock_status === 'IN' && ($this->stock === null || $this->stock > 0);
    }

    public function isLowStock()
    {
        if ($this->stock === null) {
            return false;
        }
        return (int)$this->stock <= (int)$this->low_limit;
    }

  public function getDiscountPercentAttribute()
{
    if (!$this->hasDiscount() || $this->price == 0) {
        return 0;
    }

    return round(100 - (($this->cut_price / $this->price) * 100));
}
    public function getCurrentPriceAttribute()
    {
        return $this->hasDiscount() ? $this->cut_price : $this->price;
    }

    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }
     public function updateStock($quantity, $variantId = null)
    {
        if ($variantId) {
            $variant = $this->variants()->findOrFail($variantId);
            $variant->stock = max(0, (int)$variant->stock - $quantity);
            $variant->stock_status = $variant->stock > 0 ? 'IN' : 'OUT';
            $variant->save();
        } else {
            if ($this->stock !== null) {
                $this->stock = max(0, (int)$this->stock - $quantity);
                $this->stock_status = $this->stock > 0 ? 'IN' : 'OUT';
                $this->save();
            }
        }
    }
public function discounts()
{
    return $this->belongsToMany(Discount::class, 'discount_product');
}

public function getActiveDiscountAttribute()
{
    $allApplicableDiscounts = collect();

    // Get product-specific discounts
    $productDiscounts = $this->relationLoaded('discounts')
        ? $this->discounts
        : $this->discounts()->get();

    $productDiscounts = $productDiscounts->where('active', true)
        ->filter(fn($discount) => is_null($discount->expires_at) || $discount->expires_at > now());

    $allApplicableDiscounts = $allApplicableDiscounts->merge($productDiscounts);

    // Get category discounts
    $categoryIds = array_filter([$this->category_id, $this->sub_category, $this->child_category]);
    $categoryDiscounts = Discount::whereHas('categories', fn($query) => $query->whereIn('category_id', $categoryIds))
        ->where('active', true)
        ->where(fn($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
        ->get();

    $allApplicableDiscounts = $allApplicableDiscounts->merge($categoryDiscounts);

    // Get global discounts (including first_order)
    $globalDiscounts = Discount::where('is_global', true)
        ->where('active', true)
        ->where(fn($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
        ->get();

    $allApplicableDiscounts = $allApplicableDiscounts->merge($globalDiscounts);

    if ($allApplicableDiscounts->isEmpty()) {
        return null;
    }

    // Filter out first_order discounts if user has previous orders
    if (auth()->check()) {
        $userId = auth()->id();
        $hasPreviousOrders = Order::where('user_id', $userId)->exists();

        if ($hasPreviousOrders) {
            $allApplicableDiscounts = $allApplicableDiscounts->reject(function ($discount) {
                return $discount->type === 'first_order';
            });
        }
    }

    $discountsWithValues = $allApplicableDiscounts->map(function ($discount) {
        $calculatedValue = 0;

        if ($discount->type === 'percentage' || $discount->type === 'first_order') {
            $calculatedValue = $this->price * ($discount->value / 100);
        } elseif ($discount->type === 'fixed_amount') {
            $calculatedValue = min($discount->value, $this->price);
        } elseif ($discount->type === 'product_specific' || $discount->type === 'category_specific') {
            $calculatedValue = $discount->value_type === 'percentage'
                ? $this->price * ($discount->value / 100)
                : min($discount->value, $this->price);
        }

        $discount->calculated_value = $calculatedValue;
        return $discount;
    });

    return $discountsWithValues->sortByDesc('calculated_value')->first();
}

public function getDiscountedPriceAttribute()
{
    $discount = $this->active_discount;

    if (!$discount) {
        return $this->price;
    }

    if ($discount->type === 'percentage' || $discount->type === 'first_order') {
        return round($this->price * (1 - ($discount->value / 100)), 2);
    } elseif ($discount->type === 'fixed_amount') {
        return round(max(0, $this->price - $discount->value), 2);
    } elseif ($discount->type === 'product_specific' || $discount->type === 'category_specific') {
        if (isset($discount->value_type) && $discount->value_type === 'percentage') {
            return round($this->price * (1 - ($discount->value / 100)), 2);
        } else {
            return round(max(0, $this->price - $discount->value), 2);
        }
    }

    return $this->price;
}

public function getDiscountPercentageAttribute()
{
    $discount = $this->active_discount;

    if (!$discount) {
        return null;
    }

    if ($discount->type === 'percentage' || $discount->type === 'first_order') {
        return $discount->value;
    }

    if ($discount->type === 'fixed_amount') {
        return round(($discount->value / $this->price) * 100);
    }

    return null;
}
public function hasDiscount(): bool
{
    $discount = $this->active_discount;

    return $discount !== null && $discount->deleted_at === null;
}

   public function sideProducts()
    {
        return $this->hasMany(SideProduct::class)->orderBy('sort_order');
    }

public function googleMerchantProduct()
{
    return $this->hasOne(\App\Models\Seo\GoogleMerchantProduct::class);
}

// Add these accessors to help with sync status
public function getSyncStatusAttribute()
{
    return $this->googleMerchantProduct ? $this->googleMerchantProduct->sync_status : 'not_synced';
}

public function getIsSyncedAttribute()
{
    return $this->googleMerchantProduct ? $this->googleMerchantProduct->is_synced : false;
}

public function getFormattedPriceAttribute()
{
    return '£' . number_format($this->price, 2);
}

public function getAvailabilityStatusAttribute()
{
    return $this->stock_status === 'IN' ? 'in stock' : 'out of stock';
}
public function getSyncStatusBadgeClassAttribute()
{
    return match($this->sync_status) {
        'synced' => 'bg-success',
        'error' => 'bg-danger',
        'pending' => 'bg-warning',
        'not_synced' => 'bg-secondary',
        default => 'bg-light'
    };
}
    public function consultationPackages(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ConsultationPackage::class)->ordered();
    }
    /**
     * Get consultation packages by treatment type
     */
    public function getPackagesByTreatment($treatmentType)
    {
        return $this->consultationPackages()
            ->byTreatment($treatmentType)
            ->get();
    }

    /**
     * Get maintenance packages for this product
     */
    public function getMaintenancePackages()
    {
        return $this->consultationPackages()
            ->maintenance()
            ->get();
    }
}
