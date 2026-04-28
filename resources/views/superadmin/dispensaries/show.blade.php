@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
     <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Dispensaries</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dispensaries.index') }}">Dispensaries</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $dispensary->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.dispensaries.index') }}" class="btn btn-primary ms-2">
                <i class="bx bx-arrow-back"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Dispensary Information -->
        <div class="col-lg-4">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="text-center">
                    @if($dispensary->profilePhoto && $dispensary->profilePhoto->filepath)
    <img src="{{ Storage::url($dispensary->profilePhoto->filepath) }}"
         alt="{{ $dispensary->name }}"
         class="p-1 rounded-circle bg-primary" width="110">
@else
    <div class="mx-auto rounded-circle bg-primary d-flex align-items-center justify-content-center"
         style="width: 110px; height: 110px">
        <i class="text-white bx bx-building-house" style="font-size: 3rem;"></i>
    </div>
@endif
                        <h4 class="mt-3">{{ $dispensary->name }}</h4>
                        <p class="mb-1 text-secondary">Dispensary</p>
                        <p class="mb-0">
                            @if($dispensary->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Email:</strong> {{ $dispensary->email }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Phone:</strong> {{ $dispensary->phone ?? 'Not provided' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Location:</strong> {{ $dispensary->city }}{{ $dispensary->state ? ', '.$dispensary->state : '' }}{{ $dispensary->zip_code ? ' '.$dispensary->zip_code : '' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Address:</strong> {{ $dispensary->address ?? 'Not provided' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Joined:</strong> {{ $dispensary->created_at->format('F d, Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Last Updated:</strong> {{ $dispensary->updated_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description and Stats -->
        <div class="col-lg-8">
            <div class="mb-4 card radius-10">
                <div class="card-body">
                    <h5 class="card-title">Description</h5>
                    <hr>
                    <div class="description-content">
                        @if($dispensary->description)
                            {!! $dispensary->description !!}
                        @else
                            <p class="text-muted">No description provided.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-sm-6">
                    <div class="card radius-10 bg-light-success">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-2">
                                    <i class="bx bx-package"></i>
                                </div>
                                <div class="ms-auto">
                                    <p class="mb-0">Total Products</p>
                                    <h4 class="mb-0">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card radius-10 bg-light-info">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-2">
                                    <i class="bx bx-cart"></i>
                                </div>
                                <div class="ms-auto">
                                    <p class="mb-0">Completed Orders</p>
                                    <h4 class="mb-0">0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Authentication Information -->
                <div class="mt-3 col-12">
                    <div class="card radius-10">
                        <div class="card-body">
                            <h5 class="card-title">Authentication Information</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Last Login:</strong> Not available</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Email Verified:</strong>
                                        @if($dispensary->email_verified_at)
                                            <span class="text-success">Yes</span> ({{ $dispensary->email_verified_at->format('F d, Y') }})
                                        @else
                                            <span class="text-danger">No</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('super-admin.dispensaries.edit', $dispensary->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bx bx-key"></i> Reset Password
                                </a>
                                <button type="button" class="btn btn-sm btn-warning" disabled>
                                    <i class="bx bx-mail-send"></i> Resend Verification Email
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
