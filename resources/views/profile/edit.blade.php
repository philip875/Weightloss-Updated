@extends('layouts.customer')
@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Profile</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href=""><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Profile</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="container">
        <div class="main-body">
        @if (session('status') === 'profile-updated')
    <div id="successMessage" class="alert alert-dismissible fade show py-2" style="background-color: rgba(83, 192, 202, 0.1);">
        <div class="d-flex align-items-center">
            <div class="font-35" style="color: #53C0CA;"><i class="bx bxs-check-circle"></i></div>
            <div class="ms-3">
                <h6 class="mb-0" style="color: #53C0CA;">Success!</h6>
                <div>Profile updated successfully</div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

            <div class="row">
                <!-- Profile Sidebar -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body text-center">
                            @if(Auth::user()->profilePhoto)
                                <img src="{{ Auth::user()->profilePhoto->url }}" alt="User" class="rounded-circle p-1 bg-primary" width="110" height="110" style="object-fit: cover;">
                            @else
                            <img id="imagePreview" src="{{ asset('assets/images/errors-images/image-paceholder.png') }}" 
                            class="img-fluid rounded shadow-sm" alt="Placeholder Image" style="max-height: 200px; width: auto;">                            @endif
                            <div class="mt-3">
                                <h4>{{ Auth::user()->name }}</h4>
                                <p class="text-secondary mb-1">Customer</p>
                                <p class="text-muted font-size-sm">{{ Auth::user()->email }}</p>
                            </div>
                            <hr />
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0"><i class="bx bx-calendar"></i> Account Created</h6>
                                    <span class="text-secondary">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Profile Information -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Profile Information</h5>
                            <hr>
                            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')

                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Profile Photo</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="file" name="profile_photo" class="form-control @error('profile_photo') is-invalid @enderror" accept="image/*" />
                                        <small class="text-muted">Recommended size: 300x300 pixels</small>
                                        @error('profile_photo') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Full Name</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                               value="{{ old('name', Auth::user()->name) }}" />
                                        @error('name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Email</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                               value="{{ old('email', Auth::user()->email) }}" />
                                        @error('email') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-9 text-secondary">
                                        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Update Password -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-3">Update Password</h5>
                            <hr>
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Current Password</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" />
                                        @error('current_password') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">New Password</h6></div>
                                    <div class="col-sm-9 text-secondary">
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" />
                                        @error('password') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-sm-3"><h6 class="mb-0">Confirm Password</h6></div>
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

                    <!-- Logout -->
                    <div class="card">
                        <div class="card-body text-center">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger px-4">
                                    <i class="bx bx-log-out-circle"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function () {
            let alertBox = document.getElementById("successMessage");
            if (alertBox) {
                alertBox.classList.remove("show"); // Bootstrap 'fade out'
                setTimeout(() => alertBox.remove(), 500); // Remove from DOM after animation
            }
        }, 5000); // 5000ms = 5 seconds
        });
        
        // Preview profile photo before upload
        const photoInput = document.querySelector('input[name="profile_photo"]');
        if (photoInput) {
            photoInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const profileImg = document.querySelector('.card-body.text-center img');
                        if (profileImg) {
                            profileImg.src = e.target.result;
                        }
                    }
                    reader.readAsDataURL(this.files[0]);
                }
            });
        }
    });
</script>
@endsection