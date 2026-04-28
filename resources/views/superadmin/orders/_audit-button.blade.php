{{--
    Phase 2 — "View audit log" button
    ============================================================================
    Add this block to your existing superadmin order detail view
    (typically resources/views/superadmin/orders/show.blade.php) wherever
    the action buttons / header sits. It respects the 'audit.view'
    permission.

    Example placement inside your order header:

        <div class="d-flex gap-2">
            <a href="..." class="btn btn-primary">Edit</a>
            @include('superadmin.orders._audit-button', ['order' => $order])
        </div>

    Feel free to copy the markup inline instead of using this partial —
    it's a single link.
--}}

@can('audit.view')
    <a href="{{ route('super-admin.orders.audit', $order->id) }}"
       class="btn btn-outline-secondary"
       title="View full audit trail for this order">
        <span aria-hidden="true">📋</span>
        Audit log
    </a>
@endcan
