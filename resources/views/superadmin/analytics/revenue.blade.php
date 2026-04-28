@extends('superadmin.layouts.app')

@section('title', 'Revenue Analytics')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Revenue Analytics</h2>
            <p class="text-muted mb-0">Sales, refunds and KPIs — finance eyes only.</p>
        </div>

        {{-- Date-range filter --}}
        <form method="GET" class="d-flex gap-2">
            <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control form-control-sm">
            <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control form-control-sm">
            <button type="submit" class="btn btn-sm btn-primary">Apply</button>
        </form>
    </div>

    {{-- KPI tiles --}}
    <div class="row g-3 mb-4">
        @php
            $tiles = [
                ['label' => 'Gross revenue', 'value' => '£' . number_format($summary['gross_revenue'], 2), 'icon' => '💷', 'color' => 'primary'],
                ['label' => 'Refunded', 'value' => '£' . number_format($summary['refunded'], 2), 'icon' => '↩️', 'color' => 'danger'],
                ['label' => 'Admin fees retained', 'value' => '£' . number_format($summary['admin_fees_retained'], 2), 'icon' => '🏦', 'color' => 'warning'],
                ['label' => 'Net revenue', 'value' => '£' . number_format($summary['net_revenue'], 2), 'icon' => '✅', 'color' => 'success'],
                ['label' => 'Orders', 'value' => number_format($summary['order_count']), 'icon' => '📦', 'color' => 'info'],
                ['label' => 'Paid orders', 'value' => number_format($summary['paid_order_count']), 'icon' => '💳', 'color' => 'secondary'],
                ['label' => 'Avg order value', 'value' => '£' . number_format($summary['avg_order_value'], 2), 'icon' => '📈', 'color' => 'dark'],
                ['label' => 'Rejection rate', 'value' => $summary['rejection_rate_pct'] . '%', 'icon' => '⛔', 'color' => 'danger'],
            ];
        @endphp
        @foreach($tiles as $t)
            <div class="col-md-3 col-sm-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="display-6 me-3">{{ $t['icon'] }}</div>
                            <div>
                                <p class="text-muted small mb-1">{{ $t['label'] }}</p>
                                <h4 class="mb-0 text-{{ $t['color'] }}">{{ $t['value'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Daily revenue chart --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="mb-3">Daily revenue</h5>
                    <canvas id="dailyRevenueChart" height="90"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="mb-3">Payment status split</h5>
                    <canvas id="paymentSplitChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- 12-month trend --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Last 12 months</h5>
                    <canvas id="yearChart" height="60"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Top products --}}
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="mb-3">Top products by revenue</h5>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Units sold</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProducts as $p)
                                    <tr>
                                        <td>{{ $p['product'] }}</td>
                                        <td class="text-end">{{ number_format($p['units_sold']) }}</td>
                                        <td class="text-end fw-bold">£{{ number_format($p['revenue'], 2) }}</td>
                                    </tr>
                                @endforeach
                                @if($topProducts->isEmpty())
                                    <tr><td colspan="3" class="text-center text-muted py-3">No sales in this window.</td></tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(() => {
    const daily = @json($daily);
    const year = @json($last12Months);
    const split = @json($paymentBreakdown);

    // Daily revenue line
    new Chart(document.getElementById('dailyRevenueChart'), {
        type: 'line',
        data: {
            labels: daily.map(d => d.day),
            datasets: [{
                label: 'Revenue (£)',
                data: daily.map(d => d.total),
                borderColor: '#2EC4B6',
                backgroundColor: 'rgba(46,196,182,0.15)',
                fill: true,
                tension: 0.25,
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
        },
    });

    // 12-month bar
    new Chart(document.getElementById('yearChart'), {
        type: 'bar',
        data: {
            labels: year.map(m => m.month),
            datasets: [{
                label: 'Revenue (£)',
                data: year.map(m => m.total),
                backgroundColor: '#1B3A4B',
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
        },
    });

    // Payment split doughnut
    new Chart(document.getElementById('paymentSplitChart'), {
        type: 'doughnut',
        data: {
            labels: split.map(s => s.status),
            datasets: [{
                data: split.map(s => s.total),
                backgroundColor: ['#2EC4B6', '#1B3A4B', '#e0a800', '#dc3545', '#6c757d'],
            }],
        },
        options: { responsive: true },
    });
})();
</script>
@endsection
