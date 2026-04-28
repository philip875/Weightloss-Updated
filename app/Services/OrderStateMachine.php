<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderAuditLog;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;

/**
 * Single source of truth for order status transitions.
 *
 * Enforces two things on every mutation:
 *   1. The transition is allowed from the current status.
 *   2. The authenticated actor's role is permitted to make that transition.
 *
 * Always write a matching row to order_audit_logs.
 *
 * The legacy Order::updateStatus() method still exists on the model but
 * should be considered internal — every controller touching order status
 * should route through this service instead.
 */
class OrderStateMachine
{
    /**
     * Allowed successor statuses from each current status.
     * Terminal statuses (delivered, cancelled, rejected) have no successors.
     */
    private const TRANSITIONS = [
        'pending' => ['approved', 'rejected', 'awaiting_customer_info', 'cancelled'],
        'awaiting_customer_info' => ['pending', 'rejected', 'cancelled'],
        'approved' => ['prescribed', 'rejected', 'cancelled', 'awaiting_customer_info'],
        'prescribed' => ['amended', 'shipped', 'cancelled'],
        'amended' => ['prescribed', 'shipped', 'cancelled'],
        'shipped' => ['delivered', 'shipping_failed'],
        'shipping_failed' => ['shipped', 'cancelled'],
        'processing' => ['approved', 'rejected', 'cancelled'],
        'delivered' => [],
        'cancelled' => [],
        'rejected' => [],
    ];

    /**
     * Which actor roles are permitted to set each status.
     * super_admin is implicitly allowed everywhere for emergency correction.
     */
    private const PERMITTED_ACTORS = [
        'approved' => ['doctor'],
        'prescribed' => ['doctor'],
        'amended' => ['doctor'],
        'awaiting_customer_info' => ['doctor'],
        'rejected' => ['doctor'],
        'shipped' => ['dispensary'],
        'shipping_failed' => ['dispensary'],
        'delivered' => ['dispensary'],
        // cancelled: customer before prescribed, super_admin any time
        'cancelled' => ['customer', 'super_admin'],
        'pending' => ['doctor', 'customer', 'system'],
        'processing' => ['doctor', 'system'],
    ];

    public function transition(Order $order, string $toStatus, array $metadata = []): Order
    {
        $fromStatus = $order->status;

        if ($fromStatus === $toStatus) {
            return $order;
        }

        $this->assertTransitionAllowed($fromStatus, $toStatus);
        $this->assertActorPermitted($toStatus, $fromStatus);

        $order->status = $toStatus;
        $order->save();

        OrderAuditLog::record(
            $order->id,
            "status:{$toStatus}",
            $fromStatus,
            $toStatus,
            $metadata
        );

        return $order;
    }

    public function canTransition(Order $order, string $toStatus): bool
    {
        try {
            $this->assertTransitionAllowed($order->status, $toStatus);
            $this->assertActorPermitted($toStatus, $order->status);
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function assertTransitionAllowed(string $from, string $to): void
    {
        $allowed = self::TRANSITIONS[$from] ?? null;
        if ($allowed === null) {
            throw new \DomainException("Unknown current status: {$from}");
        }
        if (!in_array($to, $allowed, true)) {
            throw new \DomainException(
                "Cannot transition order from '{$from}' to '{$to}'."
            );
        }
    }

    private function assertActorPermitted(string $toStatus, string $fromStatus): void
    {
        $permitted = self::PERMITTED_ACTORS[$toStatus] ?? [];
        $actor = $this->currentActorType();

        if ($actor === 'super_admin') {
            return; // super-admin escape hatch
        }

        // Extra guard: customer cancellations only allowed before prescribed.
        if ($toStatus === 'cancelled' && $actor === 'customer') {
            $lockedStates = ['prescribed', 'amended', 'shipped', 'delivered'];
            if (in_array($fromStatus, $lockedStates, true)) {
                throw new AuthorizationException(
                    'Order can no longer be cancelled by the customer once it is prescribed.'
                );
            }
        }

        if (!in_array($actor, $permitted, true)) {
            throw new AuthorizationException(
                "Actor '{$actor}' is not permitted to move an order to '{$toStatus}'."
            );
        }
    }

    private function currentActorType(): string
    {
        foreach (['doctor', 'dispensary', 'super_admin', 'web'] as $guard) {
            if (Auth::guard($guard)->check()) {
                return $guard === 'web' ? 'customer' : $guard;
            }
        }
        return 'system';
    }
}
