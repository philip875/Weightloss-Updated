@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Health Care Professionals</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.prescriber.index') }}">Health Care Professionals</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $doctor->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">

            <a href="{{ route('super-admin.prescriber.index') }}" class="btn btn-primary ms-2">
                <i class="bx bx-arrow-back"></i> Back to List
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Doctor Information -->
        <div class="col-lg-4">
            <div class="card radius-10">
                <div class="card-body">
                <div class="text-center">
                    @if($doctor->profilePhoto && $doctor->profilePhoto->filepath)
    <img src="{{ Storage::url($doctor->profilePhoto->filepath) }}"
         alt="{{ $doctor->name }}"
         class="p-1 rounded-circle bg-primary" width="110">
@else
    <div class="mx-auto rounded-circle bg-primary d-flex align-items-center justify-content-center"
         style="width: 110px; height: 110px">
        <i class="text-white bx bx-building-house" style="font-size: 3rem;"></i>
    </div>
@endif
                        <h4 class="mt-3">{{ $doctor->name }}</h4>
                        <p class="mb-1 text-secondary">{{ $doctor->specialization ?? 'Healthcare Professional' }}</p>
                        <p class="mb-0">
                            @if(isset($doctor->is_active) && $doctor->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </p>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Registration #:</strong> {{ $doctor->registration_number ?? 'Not provided' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Email:</strong> {{ $doctor->email }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Phone:</strong> {{ $doctor->phone ?? 'Not provided' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Address:</strong> {{ $doctor->address ?? 'Not provided' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Location:</strong>
                            {{ $doctor->city ?? '' }}{{ $doctor->city && $doctor->state ? ', ' : '' }}{{ $doctor->state ?? '' }}{{ ($doctor->city || $doctor->state) && $doctor->zip_code ? ' ' : '' }}{{ $doctor->zip_code ?? '' }}
                            @if(!$doctor->city && !$doctor->state && !$doctor->zip_code) Not provided @endif
                        </p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Joined:</strong> {{ $doctor->created_at->format('F d, Y') }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="mb-0"><strong>Last Updated:</strong> {{ $doctor->updated_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Biography and Stats -->
        <div class="col-lg-8">
            <div class="mb-4 card radius-10">
                <div class="card-body">
                    <h5 class="card-title">Biography</h5>
                    <hr>
                    <div class="biography-content">
                        @if($doctor->bio)
                            {!! $doctor->bio !!}
                        @else
                            <p class="text-muted">No biography provided.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-sm-6">
                    <div class="card radius-10 bg-light-primary">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-2">
                                    <i class="bx bx-user-plus"></i>
                                </div>
                                <div class="ms-auto">
                                    <p class="mb-0">Active Patients</p>
                                    <h4 class="mb-0">{{ $doctor->patients_count ?? 0 }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="card radius-10 bg-light-success">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-2">
                                    <i class="bx bx-calendar-check"></i>
                                </div>
                                <div class="ms-auto">
                                    <p class="mb-0">Consultations</p>
                                    <h4 class="mb-0">{{ $doctor->consultations_count ?? 0 }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Statistics -->
                <div class="mt-3 col-sm-6">
                    <div class="card radius-10 bg-light-info">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-2">
                                    <i class="bx bx-shopping-bag"></i>
                                </div>
                                <div class="ms-auto">
                                    <p class="mb-0">Total Orders</p>
                                    <h4 class="mb-0">{{ $doctor->orders_count ?? 0 }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Authentication Information -->
                <div class="mt-3 col-sm-6">
                    <div class="card radius-10 bg-light-warning">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="fs-2">
                                    <i class="bx bx-time"></i>
                                </div>
                                <div class="ms-auto">
                                    <p class="mb-0">Last Activity</p>
                                    <h6 class="mb-0">{{ $doctor->last_login_at ? $doctor->last_login_at->diffForHumans() : 'Never logged in' }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Actions -->
                <div class="mt-3 col-12">
                    <div class="card radius-10">
                        <div class="card-body">
                            <h5 class="card-title">Account Management</h5>
                            <hr>
                            <div class="flex-wrap gap-2 d-flex">
                                <a href="{{ route('super-admin.prescriber.edit', $doctor->id) }}" class="btn btn-primary">
                                    <i class="bx bx-edit"></i> Edit Profile
                                </a>
                                @if(isset($doctor->is_active))
                                <a href="#" onclick="event.preventDefault(); document.getElementById('toggle-status-form2').submit();"
                                   class="btn {{ $doctor->is_active ? 'btn-danger' : 'btn-success' }}">
                                    @if($doctor->is_active)
                                        <i class="bx bx-power-off"></i> Deactivate Account
                                    @else
                                        <i class="bx bx-check-circle"></i> Activate Account
                                    @endif
                                </a>
                                <form id="toggle-status-form2" action="{{ route('super-admin.doctors.toggle-status', $doctor->id) }}" method="POST" class="d-none">
                                    @csrf
                                    @method('PUT')
                                </form>
                                @endif
                                <a href="#" class="btn btn-warning" onclick="event.preventDefault(); document.getElementById('reset-password-modal').style.display='block';">
                                    <i class="bx bx-key"></i> Reset Password
                                </a>
                                <a href="{{ route('super-admin.prescriber.index') }}" class="btn btn-secondary">
                                    <i class="bx bx-arrow-back"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Password Reset Modal (simplified, adjust based on your actual modal implementation) -->
<div id="reset-password-modal" class="modal" style="display: none;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" onclick="document.getElementById('reset-password-modal').style.display='none'"></button>
            </div>
            <form action="{{ route('super-admin.prescriber.edit', $doctor->id) }}" method="GET">
                <div class="modal-body">
                    <p>You will be redirected to the edit page where you can set a new password for {{ $doctor->name }}.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('reset-password-modal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Continue</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Close modal when clicking outside
    window.onclick = function(event) {
        var modal = document.getElementById('reset-password-modal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
@endpush
