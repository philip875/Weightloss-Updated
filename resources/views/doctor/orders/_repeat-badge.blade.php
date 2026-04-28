{{--
    Phase 3 — Repeat order indicator
    ============================================================================
    Include in the prescriber's order detail header and in the order list
    rows:

        @include('doctor.orders._repeat-badge', ['order' => $order])

    Shows nothing if the order isn't a repeat. Links to the parent order so
    the prescriber can jump straight to the last consultation.
--}}

@if($order->is_repeat)
    <div class="d-flex align-items-center gap-2 p-3 rounded border border-info bg-info-subtle mb-3">
        <span style="font-size:1.5rem">🔄</span>
        <div class="flex-grow-1">
            <div class="fw-bold">
                Repeat prescription #{{ $order->repeat_number }}
            </div>
            <small class="text-muted">
                Patient re-ordered from
                @if($order->parent_order_id)
                    <a href="{{ route('doctor.orders.show', $order->parent_order_id) }}" class="text-decoration-underline">
                        Order #{{ $order->parent_order_id }}
                    </a>
                @else
                    a previous order
                @endif
                — review the delta questionnaire if one was submitted. The prescription dose may have been requested differently.
            </small>
        </div>
    </div>
@endif
