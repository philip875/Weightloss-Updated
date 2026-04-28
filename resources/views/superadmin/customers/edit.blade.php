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
                    <li class="breadcrumb-item active" aria-current="page">Edit Customer</li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="card radius-10 p-4">
        <div class="card-body">
            <h5 class="card-title">Edit Customer: {{ $customer->name }}</h5>
            <hr>
            
            <!-- Validation Errors -->
            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            
            <form action="{{ route('super-admin.customers.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="card p-2 mb-3">
                    <!-- Profile Section -->
                    <div class="d-flex align-items-center mb-4">
                        <div id="profile-preview" class="rounded-circle bg-primary p-1" style="width: 100px; height: 100px; overflow: hidden;">
                            <img id="profile-image" 
                                 src="{{ $customer->profile_photo_path 
                                          ? asset('storage/'.$customer->profile_photo_path) 
                                          : asset('assets/images/errors-images/user-placeholder.png') }}" 
                                 class="w-100 h-100 object-fit-cover" 
                                 alt="Profile">
                        </div>
                        
                        <div class="ms-3">
                            <label for="profile_photo" class="btn profile-btn">Change Photo</label>
                            <input type="file" id="profile_photo" name="profile_photo" class="d-none" accept="image/*">
                            <br>
                            @if($customer->profile_photo_path)
                            <button type="button" class="btn mt-2 profile-delete-btn" onclick="document.getElementById('delete_photo').value = 1;">
                                <img style="margin-right: 10px;" src="{{ asset('assets/images/icons/delete.png') }}">Delete
                            </button>
                            <input type="hidden" id="delete_photo" name="delete_photo" value="0">
                            @endif
                        </div>
                    </div>
                    
                    <div class="row g-3 p-2">
                        <div class="col-md-6">
                            <label for="name" class="form-label" style="font-weight: 600; font-size: 14px;">Full Name:</label>
                            <div class="input-group">
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $customer->name) }}" required>
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label" style="font-weight: 600; font-size: 14px;">Email:</label>
                            <div class="input-group">
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}" required>
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label" style="font-weight: 600; font-size: 14px;">Phone No:</label>
                            <div class="input-group">
                                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="gender" class="form-label" style="font-weight: 600; font-size: 14px;">Gender:</label>
                            <select id="gender" name="gender" class="form-select">
                                <option value="male" {{ old('gender', $customer->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $customer->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $customer->gender) == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="password" class="form-label" style="font-weight: 600; font-size: 14px;">New Password:</label>
                            <div class="input-group">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label" style="font-weight: 600; font-size: 14px;">Confirm New Password:</label>
                            <div class="input-group">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Leave blank to keep current password">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Address Card -->
                <div class="card p-4 mb-3">
                    <h5>Address</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="address" class="form-label" style="font-weight: 600; font-size: 14px;">Address:</label>
                            <div class="input-group">
                                <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $customer->address) }}">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="city" class="form-label" style="font-weight: 600; font-size: 14px;">City:</label>
                            <div class="input-group">
                                <input type="text" id="city" name="city" class="form-control" value="{{ old('city', $customer->city) }}">
                                <span class="input-group-text"><i class="fas fa-city"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="state" class="form-label" style="font-weight: 600; font-size: 14px;">State:</label>
                            <div class="input-group">
                                <input type="text" id="state" name="state" class="form-control" value="{{ old('state', $customer->state) }}">
                                <span class="input-group-text"><i class="fas fa-map"></i></span>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="zip_code" class="form-label" style="font-weight: 600; font-size: 14px;">Postal Code:</label>
                            <div class="input-group">
                                <input type="text" id="zip_code" name="zip_code" class="form-control" value="{{ old('zip_code', $customer->zip_code) }}">
                                <span class="input-group-text"><i class="fas fa-mailbox"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="d-flex justify-content-end mt-3">
                    <button type="submit" class="btn btn-primary me-2">Update</button>
                    <a href="{{ route('super-admin.customers.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Profile image preview
    document.getElementById('profile_photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('profile-image').src = event.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
@endsection