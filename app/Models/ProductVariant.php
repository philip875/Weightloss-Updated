<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductVariant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'product_id',
        'title',
        'SKU',
        'barcode',
        'price',
        'cut_price',
        'stock',
        'stock_status',
        'weight',
        'is_default',
        'is_active',
        'options',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cut_price' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'options' => 'array',
    ];

    /**
     * Get the product that owns the variant.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the files for the variant.
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * Get the main image for the variant.
     */
    public function getMainImageAttribute()
    {
        return $this->files()->where('is_main', true)->first();
    }

    /**
     * Check if the variant is in stock.
     */
    public function isInStock()
    {
        return $this->stock_status === 'IN' && ($this->stock === null || $this->stock > 0);
    }

    /**
     * Check if the variant has a discount.
     */
    public function hasDiscount()
    {
        return $this->cut_price !== null && $this->cut_price < $this->price;
    }
}