<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'filename',
        'filepath',
        'filetype',
        'filesize',
        'is_main',
        'fileable_id',
        'fileable_type',
        'meta_data'
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'meta_data' => 'array',
    ];

    /**
     * Get the parent fileable model (category, product, etc).
     */
    public function fileable()
    {
        return $this->morphTo();
    }

    /**
     * Get the url attribute.
     */
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->filepath);
    }

    /**
     * Get file size in human readable format.
     */
    public function getReadableSize()
    {
        $bytes = $this->filesize;
        $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Scope to get files by consultation type
     */
    public function scopeByConsultationType($query, $consultationType)
    {
        return $query->whereJsonContains('meta_data->consultation_type', $consultationType);
    }

    /**
     * Scope to get files by order
     */
    public function scopeByOrder($query, $orderId)
    {
        return $query->whereJsonContains('meta_data->order_id', $orderId);
    }

    /**
     * Scope to get consultation-tracked files only
     */
    public function scopeConsultationFiles($query)
    {
        return $query->whereNotNull('meta_data->consultation_type');
    }

    /**
     * Get consultation info from meta_data
     */
    public function getConsultationInfoAttribute()
    {
        return [
            'type' => $this->meta_data['consultation_type'] ?? null,
            'date' => $this->meta_data['consultation_date'] ?? null,
            'order_id' => $this->meta_data['order_id'] ?? null,
            'session_id' => $this->meta_data['consultation_session_id'] ?? null,
        ];
    }
}
