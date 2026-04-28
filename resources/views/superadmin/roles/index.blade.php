@extends('superadmin.layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Roles & permissions</h2>
            <p class="text-muted mb-0">Control what each category of back-office staff can see and do.</p>
        </div>
    </div>

    @include('superadmin.partials.flash')

    {{-- Permission matrix at a glance --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Permission matrix</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Permission</th>
                            @foreach($roles as $role)
                                <th class="text-center">{{ $role->name }}<br>
                                    <small class="text-muted">{{ $role->users_count }} user{{ $role->users_count === 1 ? '' : 's' }}</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $group => $perms)
                            <tr class="table-secondary">
                                <td colspan="{{ count($roles) + 1 }}" class="fw-bold">{{ ucfirst($group) }}</td>
                            </tr>
                            @foreach($perms as $perm)
                                <tr>
                                    <td class="font-monospace small">{{ $perm->name }}</td>
                                    @foreach($roles as $role)
                                        <td class="text-center">
                                            @if($role->permissions->contains('id', $perm->id))
                                                <span class="text-success fs-5">✓</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Roles list --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Roles</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#newRoleForm">+ New role</button>
            </div>

            <div class="collapse mb-3" id="newRoleForm">
                <form method="POST" action="{{ route('super-admin.roles.store') }}" class="border rounded p-3 bg-light">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input name="name" class="form-control form-control-sm" placeholder="role-name (lowercase, dashes)" required pattern="^[a-z0-9-]+$">
                        </div>
                        <div class="col-md-6">
                            <select name="permissions[]" class="form-select form-select-sm" multiple>
                                @foreach($permissions->flatten(1) as $p)
                                    <option value="{{ $p->name }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-sm btn-success w-100">Create</button>
                        </div>
                    </div>
                </form>
            </div>

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Users</th>
                        <th>Permissions</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $r)
                        <tr>
                            <td><strong>{{ $r->name }}</strong></td>
                            <td>{{ $r->users_count }}</td>
                            <td><small class="text-muted">{{ $r->permissions->count() }} permission{{ $r->permissions->count() === 1 ? '' : 's' }}</small></td>
                            <td class="text-end">
                                <a href="{{ route('super-admin.roles.edit', $r) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                @if(!in_array($r->name, ['super-admin', 'admin']))
                                    <form method="POST" action="{{ route('super-admin.roles.destroy', $r) }}" class="d-inline"
                                          onsubmit="return confirm('Delete role {{ $r->name }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
