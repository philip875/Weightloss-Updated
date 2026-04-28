@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Customer Management</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Customers</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto d-none">
            <a href="{{ route('super-admin.customers.create') }}" class="btn btn-primary px-4">Add New Customer</a>
        </div>
    </div>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    <!-- Filter Section (Commented out) -->
    {{--  Filter section code here --}}

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Customer List</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $index => $customer)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="recent-product-img" style="width: 60px; height: 60px !important; padding: 6px !important; border: none !important;">
                                        <img src="{{ $customer->profile_photo_path
                                                    ? asset('storage/'.$customer->profile_photo_path)
                                                    : asset('assets/images/errors-images/user-placeholder.png') }}"
                                             alt="{{ $customer->name }}"
                                             style="width: 60px; height: 60px !important; padding: 6px !important; border: none !important;">
                                    </div>
                                    <div class="ms-2">
                                        <h6 class="mb-1 font-14">{{ $customer->name }}</h6>
                                    </div>
                                </div>

                            </td>
                            <td>{{ $customer->email }}</td>
                            <td>
                                {{ $customer->address ? $customer->address . ', ' : '' }}
                                {{ $customer->city ? $customer->city . ', ' : '' }}
                                {{ $customer->state ?? '' }}
                            </td>
                            <td>
                                <form action="{{ route('super-admin.customers.toggle-status', $customer->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm {{ $customer->is_active ? 'btn-success' : 'btn-danger' }}">
                                        {{ $customer->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td>
    <div class="dropdown">
        <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            Select
        </button>
        <ul class="dropdown-menu">
            <li>
                <a href="{{ route('super-admin.customers.show', $customer->id) }}" class="dropdown-item">
                    <i class="fas fa-eye me-2"></i> View
                </a>
            </li>
            <li>
                <a href="{{ route('super-admin.customers.edit', $customer->id) }}" class="dropdown-item">
                    <i class="fas fa-edit me-2"></i> Edit
                </a>
            </li>
            <li>
                <form action="{{ route('super-admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-trash me-2"></i> Delete
                    </button>
                </form>
            </li>
        </ul>
    </div>
</td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No customers found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this customer?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush
@endsection
