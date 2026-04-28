@extends('superadmin.layouts.app')

@section('title', 'Order Audit Log')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Audit log — Order #{{ $order->order_number ?? $order->id }}</h2>
            <p class="text-muted mb-0">
                Customer: <strong>{{ $order->customer->name ?? 'n/a' }}</strong>
                &nbsp;•&nbsp; Prescriber: <strong>{{ $order->doctor->name ?? 'Unassigned' }}</strong>
                &nbsp;•&nbsp; Status: <span class="badge bg-secondary">{{ $order->status }}</span>
            </p>
        </div>
        <a href="{{ route('super-admin.orders.show', $order->id) }}" class="btn btn-outline-secondary">
            ← Back to order
        </a>
    </div>

    @if($entries->isEmpty())
        <div class="alert alert-info">No audit entries yet.</div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:180px;">When</th>
                            <th style="width:160px;">Actor</th>
                            <th>Action</th>
                            <th style="width:120px;">Status change</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $entry)
                            <tr>
                                <td>
                                    <div class="small fw-semibold">{{ \Carbon\Carbon::parse($entry['created_at'])->format('d M Y H:i:s') }}</div>
                                    <div class="small text-muted">{{ $entry['at_human'] }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $entry['actor_type'] }}</span>
                                    @if($entry['actor_id'])
                                        <div class="small text-muted">#{{ $entry['actor_id'] }}</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $entry['action_label'] }}</strong>
                                    <div class="small text-muted font-monospace">{{ $entry['action'] }}</div>
                                </td>
                                <td>
                                    @if($entry['from_status'] || $entry['to_status'])
                                        <span class="small">
                                            {{ $entry['from_status'] ?? '—' }} → <strong>{{ $entry['to_status'] ?? '—' }}</strong>
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if(!empty($entry['metadata']))
                                        <details>
                                            <summary class="small text-primary" style="cursor:pointer">View metadata</summary>
                                            <pre class="small bg-light p-2 mt-2 mb-0" style="max-height:200px;overflow:auto">{{ json_encode($entry['metadata'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                                        </details>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                    @if($entry['ip_address'])
                                        <div class="small text-muted">IP {{ $entry['ip_address'] }}</div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
