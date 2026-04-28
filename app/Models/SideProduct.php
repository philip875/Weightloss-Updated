<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SideProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'price',
        'product_id',
        'description',
        'image',
        'selling_point',
     ];
      protected $casts = [
        'price' => 'decimal:2',
      ];
    /**
     * Get the main product that owns this side product.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
