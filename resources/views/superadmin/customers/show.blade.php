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
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.customers.index') }}">Customers</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Customer Details</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <div class="btn-group">
                <a href="{{ route('super-admin.customers.edit', $customer->id) }}" class="btn btn-primary">Edit Customer</a>
                <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false"></button>
                <div class="dropdown-menu dropdown-menu-end">
                    <form action="{{ route('super-admin.customers.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this customer?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item text-danger">Delete Customer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Customer Profile Card -->
        <div class="col-12 col-lg-4">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="text-center">
                        <img src="{{ $customer->profile_photo_path ? asset('storage/'.$customer->profile_photo_path) : asset('assets/images/avatars/default.png') }}" 
                             alt="{{ $customer->name }}" class="rounded-circle p-1 bg-primary" width="110">
                        <h5 class="mt-3 mb-0">{{ $customer->name }}</h5>
                        <p class="text-secondary mb-1">{{ $customer->email }}</p>
                        <p class="text-muted font-size-sm">
                            {{ $customer->address ? $customer->address . ', ' : '' }}
                            {{ $customer->city ? $customer->city . ', ' : '' }}
                            {{ $customer->state ?? '' }}
                        </p>
                        <div class="d-flex justify-content-center align-items-center mt-4 gap-3">
                            <a href="mailto:{{ $customer->email }}" class="btn btn-primary px-4">
                                <i class="fas fa-envelope me-2"></i>Email
                            </a>
                            @if($customer->phone)
                            <a href="tel:{{ $customer->phone }}" class="btn btn-outline-primary px-4">
                                <i class="fas fa-phone me-2"></i>Call
                            </a>
                            @endif
                        </div>
                    </div>
                    <hr class="my-4">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <h6 class="mb-0">Status</h6>
                            <span class="badge {{ $customer->is_active ? 'bg-success' : 'bg-danger' }}">
                                {{ $customer->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <h6 class="mb-0">Gender</h6>
                            <span>{{ ucfirst($customer->gender ?? 'Not specified') }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                            <h6 class="mb-0">Phone</h6>
                            <span>{{ $customer->phone ?? 'Not specified' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Customer Details -->
        <div class="col-12 col-lg-8">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div>
                            <h5 class="mb-0">Customer Information</h5>
                        </div>
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                <tr>
                                    <th scope="row" style="width: 30%;">Full Name</th>
                                    <td>{{ $customer->name }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Email</th>
                                    <td>{{ $customer->email }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Phone</th>
                                    <td>{{ $customer->phone ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Gender</th>
                                    <td>{{ ucfirst($customer->gender ?? 'Not specified') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Address</th>
                                    <td>{{ $customer->address ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">City</th>
                                    <td>{{ $customer->city ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">State</th>
                                    <td>{{ $customer->state ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Postal Code</th>
                                    <td>{{ $customer->zip_code ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Status</th>
                                    <td>
                                        <span class="badge {{ $customer->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $customer->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">Created At</th>
                                    <td>{{ $customer->created_at->format('M d, Y h:i A') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">Last Updated</th>
                                    <td>{{ $customer->updated_at->format('M d, Y h:i A') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection