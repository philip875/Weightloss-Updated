<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'is_active',
        'is_featured',
        'sort_order',
        'meta_data'
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'meta_data' => 'array',
    ];
    protected static function boot()
    {
        parent::boot();
         static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Morphable relationship with files
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    // Helper to get the main image
    public function getMainImageAttribute()
    {
        return $this->files()->where('is_main', true)->first();
    }

    // Recursive method to get all descendants
    public function getAllChildren()
    {
        $children = $this->children;

        foreach ($this->children as $child) {
            $children = $children->merge($child->getAllChildren());
        }
        return $children;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeParentOnly($query)
    {
        return $query->whereNull('parent_id');
    }
}
