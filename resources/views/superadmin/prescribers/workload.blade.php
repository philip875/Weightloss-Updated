@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h4 class="mb-0"><i class="bx bx-group me-2"></i>Prescriber workload</h4>
        <a href="{{ route('super-admin.prescribers.analytics') }}" class="btn btn-outline-primary btn-sm">
            <i class="bx bx-bar-chart-alt-2 me-1"></i> View KPI analytics
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($unassignedCount > 0)
        <div class="alert alert-warning">
            <strong>{{ $unassignedCount }}</strong> order(s) are currently in the shared queue with no assigned prescriber.
            These will be picked up automatically as soon as a prescriber comes on-shift.
        </div>
    @endif

    <div class="card radius-10">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Prescriber</th>
                        <th>Status</th>
                        <th>Last seen</th>
                        <th class="text-end">Pending</th>
                        <th class="text-end">Awaiting info</th>
                        <th class="text-end">Prescribed</th>
                        <th class="text-end">Open queue</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $d)
                        <tr>
                            <td>
                                <strong>{{ $d->name }}</strong><br>
                                <small class="text-muted">{{ $d->email }}</small>
                            </td>
                            <td>
                                @if($d->online)
                                    <span class="badge bg-success">Online</span>
                                @elseif($d->is_available)
                                    <span class="badge bg-warning text-dark">On shift / idle</span>
                                @else
                                    <span class="badge bg-secondary">Off shift</span>
                                @endif
                            </td>
                            <td>
                                <small>
                                    {{ $d->last_seen_at ? $d->last_seen_at->diffForHumans() : 'never' }}
                                </small>
                            </td>
                            <td class="text-end">{{ $d->pending_count }}</td>
                            <td class="text-end">{{ $d->awaiting_info_count }}</td>
                            <td class="text-end">{{ $d->prescribed_count }}</td>
                            <td class="text-end"><strong>{{ $d->open_queue }}</strong></td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('super-admin.prescribers.set-availability', $d->id) }}"
                                      class="d-inline" onsubmit="return confirm('{{ $d->is_available ? "Set " . $d->name . " to off-shift? Their pending orders will be released." : "Set " . $d->name . " back to on-shift?" }}');">
                                    @csrf
                                    <input type="hidden" name="is_available" value="{{ $d->is_available ? 0 : 1 }}">
                                    <button type="submit" class="btn btn-sm btn-outline-{{ $d->is_available ? 'secondary' : 'success' }}">
                                        {{ $d->is_available ? 'Set off-shift' : 'Set on-shift' }}
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('super-admin.prescribers.reassign', $d->id) }}"
                                      class="d-inline" onsubmit="return confirm('Reassign all of {{ $d->name }}\'s open orders ({{ $d->open_queue }}) across other available prescribers?');">
                                    @csrf
                                    <input type="hidden" name="reason" value="admin_forced">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            @if($d->open_queue === 0) disabled @endif>
                                        Reassign queue
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No active prescribers.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
