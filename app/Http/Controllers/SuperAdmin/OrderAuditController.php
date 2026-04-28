<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderAuditLog;
use Illuminate\Http\Request;

/**
 * Reveals the full audit trail for an order. The underlying data is written
 * by OrderAuditLog::record() from every service that touches orders
 * (assignment, amendment, prescription issue, refund request, etc).
 *
 * Access controlled by 'audit.view' permission — super-admin / admin /
 * finance / support / clinical-admin all have it by default.
 */
class OrderAuditController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:audit.view');
    }

    /**
     * Full audit page for an order.
     */
    public function show(Order $order)
    {
        $entries = OrderAuditLog::query()
            ->where('order_id', $order->id)
            ->orderByDesc('created_at')
            ->get();

        return view('superadmin.orders.audit', [
            'order' => $order->load('items', 'customer', 'doctor'),
            'entries' => $entries->map(fn ($e) => $this->humanise($e)),
        ]);
    }

    /**
     * JSON feed — used by the audit modal on the order detail page.
     */
    public function feed(Request $request, Order $order)
    {
        $entries = OrderAuditLog::query()
            ->where('order_id', $order->id)
            ->orderByDesc('created_at')
            ->limit(200)
            ->get()
            ->map(fn ($e) => $this->humanise($e));

        return response()->json(['entries' => $entries]);
    }

    protected function humanise(OrderAuditLog $e): array
    {
        $actorLabel = match ($e->actor_type) {
            'doctor' => 'Prescriber',
            'super_admin' => 'Super Admin',
            'customer' => 'Customer',
            'dispensary' => 'Dispensary',
            'system' => 'System',
            default => ucfirst((string) $e->actor_type ?: 'Unknown'),
        };

        $actionLabel = match ($e->action) {
            'assigned' => 'Assigned to prescriber',
            'released' => 'Released from prescriber',
            'reassigned' => 'Reassigned to another prescriber',
            'status:approved' => 'Approved by prescriber',
            'status:rejected' => 'Rejected by prescriber',
            'status:prescribed' => 'Prescription issued',
            'amended' => 'Prescription amended',
            'prescription.issued' => 'Prescription written',
            'prescription.emailed' => 'Prescription PDF emailed',
            'prescription.superseded' => 'Prior Rx superseded by amendment',
            'prescription.supersede_failed' => 'Failed to supersede prior Rx',
            'amendment.charge.notified' => 'Customer notified of additional charge',
            'amendment.charge.reminded' => 'Reminder sent for additional charge',
            'amendment.charge.escalated' => 'Escalated for support review',
            'refund.requested' => 'Refund request created',
            'refund.auto_approved' => 'Refund auto-approved (amendment)',
            default => $e->action,
        };

        return [
            'id' => $e->id,
            'created_at' => $e->created_at?->toIso8601String(),
            'at_human' => $e->created_at?->diffForHumans(),
            'actor_type' => $actorLabel,
            'actor_id' => $e->actor_id,
            'action' => $e->action,
            'action_label' => $actionLabel,
            'from_status' => $e->from_status,
            'to_status' => $e->to_status,
            'metadata' => $e->metadata,
            'ip_address' => $e->ip_address,
        ];
    }
}
