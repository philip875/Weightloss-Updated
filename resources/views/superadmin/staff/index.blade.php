@extends('superadmin.layouts.app')

@section('title', 'Staff')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Staff</h2>
            <p class="text-muted mb-0">Back-office administrators and their roles.</p>
        </div>
        @can('staff.manage')
            <a href="{{ route('super-admin.staff.create') }}" class="btn btn-primary">+ Add staff member</a>
        @endcan
    </div>

    @include('superadmin.partials.flash')

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-2 mb-3">
                <div class="col-md-5">
                    <input type="search" name="search" class="form-control form-control-sm"
                           placeholder="Search name / email…" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select form-select-sm">
                        <option value="">All roles</option>
                        @foreach($roles as $r)
                            <option value="{{ $r }}" @selected(request('role') === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staff as $s)
                            <tr>
                                <td><strong>{{ $s->name }}</strong></td>
                                <td>{{ $s->email }}</td>
                                <td>
                                    @foreach($s->roles as $r)
                                        <span class="badge bg-primary-subtle text-primary">{{ $r->name }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($s->is_active)
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Suspended</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @can('staff.manage')
                                        <a href="{{ route('super-admin.staff.edit', $s) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                        <form method="POST" action="{{ route('super-admin.staff.toggle-status', $s) }}" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-outline-{{ $s->is_active ? 'warning' : 'success' }}">
                                                {{ $s->is_active ? 'Suspend' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('super-admin.staff.destroy', $s) }}" class="d-inline"
                                              onsubmit="return confirm('Delete {{ $s->name }}? This cannot be undone.')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No staff found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $staff->links() }}
        </div>
    </div>
</div>
@endsection
