<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Immutable audit log for every state-changing action on an order.
 *
 * Always write via self::record(...) so the actor/IP capture is consistent.
 * Never update or delete rows — if a correction is needed, record a new one.
 */
class OrderAuditLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'actor_type',
        'actor_id',
        'action',
        'from_status',
        'to_status',
        'metadata',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Record an audit entry. Detects the actor from any of the auth guards
     * so callers don't have to pass it in.
     */
    public static function record(
        int $orderId,
        string $action,
        ?string $fromStatus = null,
        ?string $toStatus = null,
        array $metadata = []
    ): self {
        [$actorType, $actorId] = self::resolveActor();

        return self::create([
            'order_id'    => $orderId,
            'actor_type'  => $actorType,
            'actor_id'    => $actorId,
            'action'      => $action,
            'from_status' => $fromStatus,
            'to_status'   => $toStatus,
            'metadata'    => $metadata ?: null,
            'ip_address'  => Request::ip(),
            'created_at'  => now(),
        ]);
    }

    private static function resolveActor(): array
    {
        foreach (['doctor', 'dispensary', 'super_admin', 'seo', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                $map = ['web' => 'customer'];
                return [$map[$guard] ?? $guard, Auth::guard($guard)->id()];
            }
        }
        return ['system', null];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
