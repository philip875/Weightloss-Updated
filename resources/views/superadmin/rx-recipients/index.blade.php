@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0"><i class="bx bx-envelope me-2"></i>Prescription email recipients</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="alert alert-info">
        Every active address below receives a copy of every prescription PDF as soon as the
        prescriber issues it. Typical setup is a single address (e.g. the central dispensing
        pharmacy inbox). Toggle any address off to stop sending without losing the record.
    </div>

    {{-- Add new --}}
    <div class="card radius-10 mb-3">
        <div class="card-body">
            <h6 class="mb-3">Add a recipient</h6>
            <form method="POST" action="{{ route('super-admin.rx-recipients.store') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="pharmacy@yourdomain.co.uk" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Label <small class="text-muted">(optional)</small></label>
                    <input type="text" name="label" class="form-control" maxlength="100"
                           placeholder="e.g. Central dispensary">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bx bx-plus me-1"></i> Add recipient
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Existing list --}}
    <div class="card radius-10">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Email</th>
                            <th>Label</th>
                            <th>Status</th>
                            <th>Added</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recipients as $r)
                            <tr>
                                <td>
                                    <form method="POST" action="{{ route('super-admin.rx-recipients.update', $r->id) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="email" name="email" value="{{ $r->email }}" class="form-control form-control-sm" required>
                                        <input type="text" name="label" value="{{ $r->label }}" class="form-control form-control-sm" placeholder="Label">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                                    </form>
                                </td>
                                <td>{{ $r->label ?: '—' }}</td>
                                <td>
                                    @if($r->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Paused</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $r->created_at->format('d M Y') }}</small></td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('super-admin.rx-recipients.toggle', $r->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-{{ $r->is_active ? 'secondary' : 'success' }}">
                                            {{ $r->is_active ? 'Pause' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('super-admin.rx-recipients.destroy', $r->id) }}" class="d-inline"
                                          onsubmit="return confirm('Remove {{ $r->email }}? Prescriptions will no longer be sent there.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No recipients configured yet. Add one above and new prescriptions will start going to that address.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
