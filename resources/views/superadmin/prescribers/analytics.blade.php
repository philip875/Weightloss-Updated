@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <h4 class="mb-0"><i class="bx bx-bar-chart-alt-2 me-2"></i>Prescriber KPIs</h4>
        <a href="{{ route('super-admin.prescribers.workload') }}" class="btn btn-outline-primary btn-sm">
            <i class="bx bx-group me-1"></i> Live workload
        </a>
    </div>

    {{-- Date range filter --}}
    <div class="card radius-10 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('super-admin.prescribers.analytics') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label mb-1">From</label>
                    <input type="date" name="from" class="form-control" value="{{ $from->toDateString() }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label mb-1">To</label>
                    <input type="date" name="to" class="form-control" value="{{ $to->toDateString() }}">
                </div>
                <div class="col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Apply</button>
                    <a href="{{ route('super-admin.prescribers.analytics', ['from' => now()->subDays(7)->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="btn btn-outline-secondary btn-sm">Last 7 days</a>
                    <a href="{{ route('super-admin.prescribers.analytics', ['from' => now()->subDays(30)->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="btn btn-outline-secondary btn-sm">Last 30 days</a>
                    <a href="{{ route('super-admin.prescribers.analytics', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString()]) }}"
                       class="btn btn-outline-secondary btn-sm">This month</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Summary tiles --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-5 mb-3 g-3">
        <div class="col">
            <div class="card radius-10 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Rx Issued</p>
                    <h3 class="mb-0">{{ number_format($totals['rx_issued']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Approved</p>
                    <h3 class="mb-0">{{ number_format($totals['approved']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Rejected</p>
                    <h3 class="mb-0">{{ number_format($totals['rejected']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Dose Amendments</p>
                    <h3 class="mb-0">{{ number_format($totals['amendments']) }}</h3>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1 small">Info Requests</p>
                    <h3 class="mb-0">{{ number_format($totals['info_reqs']) }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Per-prescriber table --}}
    <div class="card radius-10">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Prescriber</th>
                            <th class="text-end">Approved</th>
                            <th class="text-end">Rx Issued</th>
                            <th class="text-end">Rejected</th>
                            <th class="text-end">Amendments</th>
                            <th class="text-end">Info Reqs</th>
                            <th class="text-end">Approval %</th>
                            <th class="text-end">Avg approve&rarr;Rx</th>
                            <th class="text-end">Open queue now</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $r)
                            <tr>
                                <td><strong>{{ $r['doctor_name'] }}</strong></td>
                                <td class="text-end">{{ number_format($r['approved']) }}</td>
                                <td class="text-end">{{ number_format($r['rx_issued']) }}</td>
                                <td class="text-end">{{ number_format($r['rejected']) }}</td>
                                <td class="text-end">{{ number_format($r['amendments']) }}</td>
                                <td class="text-end">{{ number_format($r['info_requests_raised']) }}</td>
                                <td class="text-end">
                                    {{ $r['approval_rate_pct'] !== null ? $r['approval_rate_pct'] . '%' : '—' }}
                                </td>
                                <td class="text-end">
                                    {{ $r['avg_approve_to_rx_hr'] !== null ? $r['avg_approve_to_rx_hr'] . ' h' : '—' }}
                                </td>
                                <td class="text-end">{{ number_format($r['open_queue_now']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">No active prescribers in this window.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <p class="small text-muted mt-3">
        All counts are sourced from the immutable <code>order_audit_logs</code> table. Data reflects the
        window {{ $from->format('d M Y') }} — {{ $to->format('d M Y') }}.
    </p>
</div>
@endsection
