@extends('superadmin.layouts.app')

@section('title', 'Edit role')

@section('content')
<div class="container py-4" style="max-width:920px">
    <h2 class="mb-4">Edit role: <code>{{ $role->name }}</code></h2>

    @include('superadmin.partials.flash')

    @if($role->name === 'super-admin')
        <div class="alert alert-info">
            The <strong>super-admin</strong> role always has every permission.
            This page is read-only for that role.
        </div>
    @endif

    <form method="POST" action="{{ route('super-admin.roles.update', $role) }}" class="card shadow-sm">
        @csrf @method('PUT')
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Role name</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $role->name) }}" required pattern="^[a-z0-9-]+$"
                       @if($role->name === 'super-admin') readonly @endif>
                <small class="text-muted">lowercase letters, numbers, and dashes only</small>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <h5 class="mb-3">Permissions</h5>
            <div class="row g-3">
                @foreach($permissions as $group => $perms)
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <h6 class="text-muted text-uppercase small">{{ $group }}</h6>
                            @foreach($perms as $p)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="permissions[]"
                                           id="perm-{{ $p->id }}" value="{{ $p->name }}"
                                           @checked($role->permissions->contains('id', $p->id))
                                           @if($role->name === 'super-admin') disabled @endif>
                                    <label class="form-check-label font-monospace small" for="perm-{{ $p->id }}">
                                        {{ $p->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary" @if($role->name === 'super-admin') disabled @endif>
                    Save
                </button>
                <a href="{{ route('super-admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </div>
    </form>
</div>
@endsection
