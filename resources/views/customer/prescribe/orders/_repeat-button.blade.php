{{--
    Phase 3 — "Request repeat prescription" button
    ============================================================================
    Drop onto your existing customer order detail page
    (customer/prescribe/orders/show.blade.php or similar). Only appears for
    orders that are eligible for a repeat:

      - belong to the logged-in customer
      - status is delivered OR shipped (they've actually got the medication)
      - prescription is still within validity (6 months from issue)

    Usage:

        @include('customer.prescribe.orders._repeat-button', ['order' => $order])

    Hits the existing ReOrderController::showConsultationReorder route so
    the rest of the repeat UX is whatever you already built.
--}}

@php
    $eligible = in_array($order->status, ['delivered', 'shipped', 'prescribed'])
                && !$order->is_repeat_submitted_recently ?? true;
    $activeRx = $order->prescriptions()
        ?->whereNull('superseded_by_id')
        ->where('valid_until', '>=', now()->toDateString())
        ->first();
@endphp

@if($eligible)
    <div class="card border-success mb-3">
        <div class="card-body">
            <h5 class="card-title d-flex align-items-center gap-2">
                <span>🔄</span> Need another supply?
            </h5>
            <p class="text-muted small mb-3">
                @if($activeRx)
                    Your prescription is valid until <strong>{{ \Carbon\Carbon::parse($activeRx->valid_until)->format('j M Y') }}</strong>.
                    Click below to request a repeat — we'll copy your answers forward, ask if anything has changed, and
                    send it back to your prescriber for review.
                @else
                    Your prescription from this order has expired — we'll need your prescriber to review a fresh
                    consultation before we can dispatch more medication.
                @endif
            </p>
            <a href="{{ route('customer.consultation.reorder', $order->id) }}"
               class="btn btn-success">
                Request repeat prescription
            </a>
            <small class="text-muted d-block mt-2">
                You can amend your dose on the next step. Payment is taken up front — your prescriber will then review the repeat as a new order.
            </small>
        </div>
    </div>
@endif
