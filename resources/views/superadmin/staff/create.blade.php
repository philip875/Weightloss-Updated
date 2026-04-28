@extends('superadmin.layouts.app')

@section('title', 'Add staff member')

@section('content')
<div class="container py-4" style="max-width:720px">
    <h2 class="mb-4">Add staff member</h2>

    @include('superadmin.partials.flash')

    <form method="POST" action="{{ route('super-admin.staff.store') }}" class="card shadow-sm">
        @csrf
        <div class="card-body">
            @include('superadmin.staff._form', ['staff' => null, 'roles' => $roles])
            <button type="submit" class="btn btn-primary">Create staff member</button>
            <a href="{{ route('super-admin.staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
