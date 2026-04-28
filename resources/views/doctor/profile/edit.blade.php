@extends('layouts.doctor')

@section('doctor-content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Profile</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('doctor.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
                </ol>
            </nav>
        </div>
    </div>
    <!--end breadcrumb-->

    <div class="container">
        <div class="main-body">
            @if (session('status') === 'profile-updated')
                <div class="alert border-0 border-start border-5 border-success alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="font-35 text-success"><i class="bx bxs-check-circle"></i></div>
                        <div class="ms-3">
                            <h6 class="mb-0 text-success">Success!</h6>
                            <div>Profile updated successfully</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('status') === 'password-updated')
                <div class="alert border-0 border-start border-5 border-success alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="font-35 text-success"><i class="bx bxs-check-circle"></i></div>
                        <div class="ms-3">
                            <h6 class="mb-0 text-success">Success!</h6>
                            <div>Password updated successfully</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-column align-items-center text-center">
                                @php
    $profilePhoto = Auth::guard('doctor')->user()->profilePhoto;
@endphp

<img
    src="{{ $profilePhoto ? $profilePhoto->url : asset('assets/images/avatars/logo.png') }}"
    alt="Doctor Profile Photo"
    class="rounded-circle p-1 bg-primary"
    width="110">

                                <div class="mt-3">
                                    <h4>{{ Auth::guard('doctor')->user()->name }}</h4>
                                    <p class="text-secondary mb-1">{{ Auth::guard('doctor')->user()->specialization }}</p>
                                    <p class="text-muted font-size-sm">{{ Auth::guard('doctor')->user()->email }}</p>
                                </div>
                            </div>
                            <hr class="my-4" />
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0"><i class="bx bx-user"></i> Account Created</h6>
                                    <span class="text-secondary">{{ Auth::guard('doctor')->user()->created_at->format('M d, Y') }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                    <h6 class="mb-0"><i class="bx bx-cog"></i> Last Updated</h6>
                                    <span class="text-secondary">{{ Auth::guard('doctor')->user()->updated_at->format('M d, Y') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
               <div class="card">
    <div class="card-body">
        <h5 class="d-flex align-items-center mb-3">Profile Information</h5>
        <hr>

        <form method="POST" action="{{ route('doctor.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('patch')

            {{-- Profile Photo Upload --}}
            <div class="row mb-3">
                <div class="col-sm-3">
                    <h6 class="mb-0">Profile Photo</h6>
                </div>
                <div class="col-sm-9 text-secondary">
                    @php
                        $profilePhoto = Auth::guard('doctor')->user()->profilePhoto;
                    @endphp
                    <div class="mb-2">
                        <img src="{{ $profilePhoto ? $profilePhoto->url : asset('assets/images/avatars/logo.png') }}"
                             alt="Profile Photo"
                             class="rounded-circle"
                             width="80" height="80">
                    </div>
                    <input type="file" name="profile_photo" class="form-control @error('profile_photo') is-invalid @enderror" accept="image/*" />
                    @error('profile_photo')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            {{-- Name --}}
            <div class="row mb-3">
                <div class="col-sm-3">
                    <h6 class="mb-0">Full Name</h6>
                </div>
                <div class="col-sm-9 text-secondary">
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', Auth::guard('doctor')->user()->name) }}" />
                    @error('name')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            {{-- Email --}}
            <div class="row mb-3">
                <div class="col-sm-3">
                    <h6 class="mb-0">Email</h6>
                </div>
                <div class="col-sm-9 text-secondary">
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', Auth::guard('doctor')->user()->email) }}" />
                    @error('email')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            {{-- Specialization --}}
            <div class="row mb-3">
                <div class="col-sm-3">
                    <h6 class="mb-0">Specialization</h6>
                </div>
                <div class="col-sm-9 text-secondary">
                    <input type="text" name="specialization" class="form-control @error('specialization') is-invalid @enderror"
                           value="{{ old('specialization', Auth::guard('doctor')->user()->specialization) }}" />
                    @error('specialization')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            {{-- Phone --}}
            <div class="row mb-3">
                <div class="col-sm-3">
                    <h6 class="mb-0">Phone</h6>
                </div>
                <div class="col-sm-9 text-secondary">
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', Auth::guard('doctor')->user()->phone) }}" />
                    @error('phone')
                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>
            </div>

            {{-- Submit --}}
            <div class="row">
                <div class="col-sm-3"></div>
                <div class="col-sm-9 text-secondary">
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>


                    <div class="card">
                        <div class="card-body">
                            <h5 class="d-flex align-items-center mb-3">Update Password</h5>
                            <hr>
                            <form method="POST" action="{{ route('doctor.password.update') }}">
                                @csrf
                                @method('put')

                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Current Password</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" />
                                        @error('current_password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">New Password</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" />
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Confirm Password</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="password" name="password_confirmation" class="form-control" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary">
                                        <button type="submit" class="btn btn-primary px-4">Update Password</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card d-none">
                        <div class="card-body">
                            <h5 class="d-flex align-items-center mb-3 text-danger">Delete Account</h5>
                            <hr>
                            <p class="text-muted">Once your account is deleted, all of its resources and data will be permanently deleted.</p>

                            <form method="POST" action="{{ route('doctor.profile.destroy') }}" id="delete-account-form">
                                @csrf
                                @method('delete')

                                <div class="row mb-3">
                                    <div class="col-sm-3">
                                        <h6 class="mb-0">Password</h6>
                                    </div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="password" name="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Enter your password to confirm" />
                                        @error('password', 'userDeletion')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary">
                                        <button type="button" class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">Delete Account</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Confirmation Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAccountModalLabel">Delete Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert border-0 border-start border-5 border-danger alert-dismissible fade show py-2">
                    <div class="d-flex align-items-center">
                        <div class="font-35 text-danger"><i class="bx bxs-message-square-x"></i></div>
                        <div class="ms-3">
                            <h6 class="mb-0 text-danger">Warning!</h6>
                            <div>This action cannot be undone. All your data will be permanently deleted.</div>
                        </div>
                    </div>
                </div>
                <p>Please confirm that you want to delete your account.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('delete-account-form').submit();">Delete Account</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endsection
