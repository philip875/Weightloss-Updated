@extends('customer.layouts.app')

@section('title', 'Reorder reminders')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Your reorder reminders</h2>
    <p class="text-muted mb-4">
        We keep track of when your prescription is due to run out and send you a nudge
        about a week before — giving your prescriber time to review a repeat without a gap in your treatment.
    </p>

    {{-- Active ────────────────────────────────────── --}}
    <h5 class="mt-4 mb-3">Upcoming</h5>

    @if($active->isEmpty())
        <div class="alert alert-info">No upcoming reminders — we'll let you know when we spot one.</div>
    @else
        @foreach($active as $r)
            @php
                $days = $r->daysUntilRunout();
                $urgency = $days <= 0 ? 'danger' : ($days <= 7 ? 'warning' : 'success');
            @endphp
            <div class="card mb-3 border-{{ $urgency }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="card-title mb-1">{{ $r->medication_name }}</h6>
                            <p class="text-muted small mb-2">
                                From order #{{ $r->order->order_number ?? $r->order_id }}
                                @if($r->status === 'sent')
                                    &nbsp;•&nbsp; <span class="badge bg-secondary">Reminder sent {{ \Carbon\Carbon::parse($r->sent_at)->diffForHumans() }}</span>
                                @endif
                            </p>
                            <p class="small mb-2">
                                @if($days <= 0)
                                    <strong class="text-danger">Expected to have run out around {{ $r->expected_runout_at->format('j M Y') }}</strong>
                                @else
                                    Expected to run out in <strong>{{ $days }} day{{ $days === 1 ? '' : 's' }}</strong>
                                    ({{ $r->expected_runout_at->format('j M Y') }})
                                @endif
                            </p>
                        </div>
                        <div class="text-end">
                            <a href="{{ route('customer.consultation.reorder', $r->order_id) }}"
                               class="btn btn-sm btn-success">
                                Request repeat
                            </a>
                            <form method="POST" action="{{ route('customer.reminders.dismiss', $r->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Dismiss</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    {{-- Past ────────────────────────────────────────── --}}
    @if($past->isNotEmpty())
        <details class="mt-4">
            <summary class="mb-3 text-muted">Past reminders ({{ $past->count() }})</summary>
            <ul class="list-group">
                @foreach($past as $r)
                    <li class="list-group-item d-flex justify-content-between">
                        <div>
                            <strong>{{ $r->medication_name }}</strong>
                            <small class="text-muted d-block">
                                Order #{{ $r->order_id }} •
                                Status: {{ ucfirst($r->status) }} •
                                {{ \Carbon\Carbon::parse($r->updated_at)->diffForHumans() }}
                            </small>
                        </div>
                    </li>
                @endforeach
            </ul>
        </details>
    @endif
</div>
@endsection
