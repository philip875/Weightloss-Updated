@extends('layouts.doctor')
@section('doctor-content')
<style>/* Dashboard Card Styles */
.card-h5-dashboard {
    font-weight: 600;
    font-size: 60px;
    margin: 0;
    text-align: right;
    color: white;
}

.card-text {
    width: 141px;
    height: 27px;
    color: rgba(255, 255, 255, 1);
    font-size: 18px;
    font-weight: 600;
}

/* Background Gradients for Cards */
.bg-gradient-blue {
    background: linear-gradient(98.86deg, #6BAAFC 0%, #305FEC 100%);
}

.bg-gradient-red {
    background: linear-gradient(98.86deg, #EF5E7A 0%, #D35385 100%);
}

.bg-gradient-purple {
    background: linear-gradient(98.86deg, #D623FE 0%, #A530F2 100%);
}

.bg-gradient-orange {
    background: linear-gradient(98.86deg, #FEA623 0%, #C97900 100%);
}

/* Card Icon (Shadow Background Image) */
.card-icon {
    font-weight: 900;
    font-size: 62px;
    position: absolute;
    left: -3px;
    top: 83px;
    transform: rotate(-30deg);
    color: rgba(255, 255, 255, 0.13);
}
</style>
<div class="page-content">
    {{-- On-shift / off-shift toggle. Controls whether this prescriber is
         eligible to receive new auto-assigned orders. --}}
    @php
        $myDoctor = auth('doctor')->user();
    @endphp
    @if($myDoctor)
        <div class="card radius-10 mb-3">
            <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h5 class="mb-1">Shift status</h5>
                    <p class="mb-0 small text-muted">
                        When on-shift, new orders are auto-assigned to you based on your current queue size.
                        When off-shift, your unreviewed orders are released back to the pool.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span id="shift-status-label" class="badge {{ $myDoctor->is_available ? 'bg-success' : 'bg-secondary' }} fs-6">
                        {{ $myDoctor->is_available ? 'On shift' : 'Off shift' }}
                    </span>
                    <div class="form-check form-switch m-0">
                        <input class="form-check-input" type="checkbox" role="switch"
                               id="shift-toggle" style="transform: scale(1.4);"
                               {{ $myDoctor->is_available ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
        </div>
        <script>
        (function () {
            const toggle = document.getElementById('shift-toggle');
            const label = document.getElementById('shift-status-label');
            if (!toggle) return;
            toggle.addEventListener('change', async function () {
                const desired = toggle.checked;
                toggle.disabled = true;
                try {
                    const res = await fetch('{{ route('doctor.availability.update') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'is_available=' + (desired ? 1 : 0),
                    });
                    const data = await res.json();
                    if (data.success) {
                        label.textContent = data.is_available ? 'On shift' : 'Off shift';
                        label.className = 'badge fs-6 ' + (data.is_available ? 'bg-success' : 'bg-secondary');
                        if (data.message) {
                            alert(data.message);
                        }
                    } else {
                        toggle.checked = !desired;
                        alert('Failed to update shift status.');
                    }
                } catch (e) {
                    toggle.checked = !desired;
                    alert('Network error.');
                } finally {
                    toggle.disabled = false;
                }
            });
        })();
        </script>
    @endif

    {{-- Personal KPIs, last 30 days. Sourced from order_audit_logs. --}}
    @if(!empty($myStats30d))
        <div class="card radius-10 mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h5 class="mb-0">My stats (last 30 days)</h5>
                    <small class="text-muted">Based on audit log</small>
                </div>
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-2">
                    <div class="col">
                        <div class="border rounded p-2 text-center h-100">
                            <small class="text-muted d-block">Rx Issued</small>
                            <strong class="fs-4">{{ $myStats30d['rx_issued'] }}</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border rounded p-2 text-center h-100">
                            <small class="text-muted d-block">Approved</small>
                            <strong class="fs-4">{{ $myStats30d['approved'] }}</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border rounded p-2 text-center h-100">
                            <small class="text-muted d-block">Rejected</small>
                            <strong class="fs-4">{{ $myStats30d['rejected'] }}</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border rounded p-2 text-center h-100">
                            <small class="text-muted d-block">Amendments</small>
                            <strong class="fs-4">{{ $myStats30d['amendments'] }}</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border rounded p-2 text-center h-100">
                            <small class="text-muted d-block">Info Reqs</small>
                            <strong class="fs-4">{{ $myStats30d['info_requests_raised'] }}</strong>
                        </div>
                    </div>
                    <div class="col">
                        <div class="border rounded p-2 text-center h-100">
                            <small class="text-muted d-block">Open queue</small>
                            <strong class="fs-4">{{ $myStats30d['open_queue_now'] }}</strong>
                        </div>
                    </div>
                </div>
                @if($myStats30d['avg_approve_to_rx_hr'] !== null)
                    <p class="small text-muted mb-0 mt-2">
                        Average time from approval to prescription:
                        <strong>{{ $myStats30d['avg_approve_to_rx_hr'] }} hours</strong>.
                    </p>
                @endif
            </div>
        </div>
    @endif

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
        <div class="col">
            <div class="card radius-10 bg-gradient-blue position-relative" style="padding: 0px !important">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (1).png') }}">
                    <p class="mb-1 card-text">All Patients</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $totalOrders }}</h5>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-purple position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (3).png') }}">
                    <p class="mb-1 card-text">Approved Patients</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $approvedCount }}</h5>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-red position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (2).png') }}">
                    <p class="mb-1 card-text">Awaiting Patients</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $pendingCount }}</h5>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-orange position-relative">
                <div class="text-center text-white card-body">
                    <img class="card-icon" src="{{ asset('assets/images/avatars/Vector (4).png') }}">
                    <p class="mb-1 card-text">Rejected Patients</p>
                    <h5 class="mb-0 card-h5-dashboard">{{ $rejectedCount }}</h5>
                </div>
            </div>
        </div>
    </div>


				<!--End Row-->
				<div class="card radius-10">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="mb-1 filter-col">
                <button class="btn filter-btn active" data-status="all">All</button>
<button class="btn filter-btn" data-status="pending">Awaiting</button>
                <button class="btn filter-btn" data-status="approved">Approved</button>
                <button class="btn filter-btn" data-status="rejected">Rejected</button>

            </div>

        </div>
        <hr>
        <div class="table-responsive">
            <table id="ordersTable" class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="orderth">Orders</th>
                        <th class="orderth">Date</th>
                        <th class="orderth">Prescriber</th>
                        <th class="orderth">Status</th>
                        <th class="orderth">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $paymentStatusClass = match($order->payment_status) {
                                'pending' => 'status-pending',
                                'paid' => 'status-paid',
                                'unpaid' => 'status-unpaid',
                                'refunded' => 'status-refunded',
                                default => 'status-unfulfilled'
                            };

                            $orderStatusClass = match($order->status) {
                                'pending' => 'status-pending',
                                'approved' => 'status-paid',
                                'completed' => 'status-shipped',
                                'cancelled' => 'status-refunded',
                                'shipped' => 'status-shipped',
                                'rejected' => 'status-rejected',
                                default => 'status-unfulfilled'
                            };
                        @endphp
                        <tr data-order-status="{{ $order->status }}">
                            <td>#{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td>{{ $order->doctor?->name ?? 'Not Assigned' }}</td>
                            {{-- <td>{{ $order->items->count() }} {{ Str::plural('Item', $order->items->count()) }}</td> --}}
                            <td>
                                <span class="badge order-status-span {{ $orderStatusClass }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('doctor.orders.show', $order->id) }}" class="btn view-btn">
                                    <img src="{{ asset('assets/images/icons/Eye.png') }}"> View
                                </a>
                                 <a href="{{ route('doctor.chat.index', ['order_id' => $order->id, 'user_id' => $order->user_id]) }}" class="btn view-btn">
                                    <img src="{{ asset('assets/images/icons/Eye.png') }}"> Chat
                                </a>

                            </td>
                        </tr>
                    @empty
                        <tr id="no-orders-row">
                            <td colspan="5" class="text-center">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>


    </div>

</div>

@endsection
