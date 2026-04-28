@extends('superadmin.layouts.app')

@section('title', 'Edit staff member')

@section('content')
<div class="container py-4" style="max-width:720px">
    <h2 class="mb-4">Edit {{ $staff->name }}</h2>

    @include('superadmin.partials.flash')

    <form method="POST" action="{{ route('super-admin.staff.update', $staff) }}" class="card shadow-sm">
        @csrf @method('PUT')
        <div class="card-body">
            @include('superadmin.staff._form', ['staff' => $staff, 'roles' => $roles])
            <button type="submit" class="btn btn-primary">Save changes</button>
            <a href="{{ route('super-admin.staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
