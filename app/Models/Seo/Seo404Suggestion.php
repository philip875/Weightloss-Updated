<?php

namespace App\Models\Seo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seo404Suggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'referer',
        'ip_address',
        'user_agent',
        'status',
        'resolved_at',
        'resolved_by',
        'last_seen_at'
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function resolver()
    {
        return $this->belongsTo(Seo::class, 'resolved_by');
    }

    // Scope for pending suggestions
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope for resolved suggestions
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    // Scope for recent suggestions
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
