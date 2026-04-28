@error('permissions')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror                    <!-- Member Status -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Member Status</label>
                            <div class="d-flex align-items-center">
                                <span class="me-3">Inactive</span>
                                <label class="switch">
                                    <input type="checkbox" {{ $member->email_verified_at ? 'checked' : '' }} disabled>
                                    <span class="slider"></span>
                                </label>
                                <span class="ms-3">Active</span>
                            </div>
                            <small class="text-muted">Status can be changed from the team listing page</small>
                        </div>
                    </div>@extends('layouts.seo')
@section('seo-content')
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">SEO</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('seo.team.index') }}">Team Management</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Team Member</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('seo.team.index') }}" class="btn btn-secondary">
                <i class="bx bx-arrow-back"></i> Back to Team
            </a>
        </div>
    </div>

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Edit Team Member - {{ $member->name }}</h5>
            <hr>

            <form method="POST" action="{{ route('seo.team.update', $member) }}" id="teamMemberForm">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $member->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $member->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Fields (Optional for editing) -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password <small class="text-muted">(Leave blank to keep current password)</small></label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="bx bx-show"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror"
                                       id="password_confirmation" name="password_confirmation">
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="bx bx-show"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Current Permissions Display -->
                    <div class="col-12 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title">Current Permissions</h6>
                                <div class="row">
                                    <div class="col-12">
                                        <strong>Assigned Permissions:</strong>
                                        <div class="mt-2">
                                            @forelse($member->permissions as $permission)
                                                <span class="badge bg-primary me-1 mb-1">{{ $permission->name }}</span>
                                            @empty
                                                <span class="text-muted">No permissions assigned</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Permissions Section -->
                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Update Permissions <span class="text-danger">*</span></label>
                            <small class="text-muted d-block mb-2">Select the permissions this team member should have</small>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        @php
                                            $permissionGroups = [
                                                'General' => ['seo view dashboard', 'seo edit settings', 'seo manage team', 'seo view analytics', 'seo generate reports', 'seo manage keywords', 'seo optimize content', 'seo technical audit', 'seo manage backlinks', 'seo invite members', 'seo manage settings'],
                                                'Pages' => ['Create Pages', 'View Pages', 'Edit Pages', 'Delete Pages'],
                                                'Blogs' => ['Create Blogs', 'View Blogs', 'Edit Blogs', 'Delete Blogs'],
                                                'Collection' => ['Create Collection', 'View Collection', 'Edit Collection', 'Delete Collection'],
                                                'Schema Markup' => ['Create Schema Markup', 'View Schema Markup', 'Edit Schema Markup', 'Delete Schema Markup'],
                                                'Sitemap' => ['Create Sitemap', 'View Sitemap', 'Edit Sitemap', 'Delete Sitemap'],
                                                'Robots' => ['Create Robots', 'View Robots', 'Edit Robots', 'Delete Robots'],
                                                'Redirect Manager' => ['Create Redirect Manager', 'View Redirect Manager', 'Edit Redirect Manager', 'Delete Redirect Manager'],
                                                '404 Suggestions' => ['Create 404 Suggestion', 'View 404 Suggestion', 'Edit 404 Suggestion', 'Delete 404 Suggestion'],
                                                'Google Merchant' => ['View Google Merchant', 'Edit Google Merchant', 'Delete Google Merchant']
                                            ];
                                        @endphp
                                        @foreach($permissionGroups as $group => $groupPermissions)
                                            <div class="col-md-6 mb-3">
                                                <h6 class="mb-2">{{ $group }}</h6>
                                                @foreach($groupPermissions as $permissionName)
                                                    @php
                                                        $permission = $permissions->firstWhere('name', $permissionName);
                                                    @endphp
                                                    @if($permission)
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                   id="permission_{{ $permission->id }}"
                                                                   name="permissions[]"
                                                                   value="{{ $permission->name }}"
                                                                   {{ in_array($permission->name, old('permissions', $memberPermissions)) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                                {{ $permission->name }}
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="col-12">
                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('seo.team.index') }}" class="btn btn-secondary">
                                <i class="bx bx-arrow-back"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save"></i> Update Team Member
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
        }
    });

    // Toggle confirm password visibility
    document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password_confirmation');
        const icon = this.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('bx-show');
            icon.classList.add('bx-hide');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('bx-hide');
            icon.classList.add('bx-show');
        }
    });

    // Form validation
    document.getElementById('teamMemberForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;

        if (password && password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
    });

    // Select All/None for permissions
    function addPermissionControls() {
        const permissionGroups = document.querySelectorAll('.col-md-6');

        permissionGroups.forEach(group => {
            const groupTitle = group.querySelector('h6');
            if (groupTitle && groupTitle.textContent !== 'Current Permissions') {
                const selectAllBtn = document.createElement('button');
                selectAllBtn.type = 'button';
                selectAllBtn.className = 'btn btn-sm btn-outline-primary me-2';
                selectAllBtn.textContent = 'Toggle All';
                selectAllBtn.onclick = function() {
                    const checkboxes = group.querySelectorAll('input[type="checkbox"]');
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    checkboxes.forEach(cb => cb.checked = !allChecked);
                };

                groupTitle.appendChild(selectAllBtn);
            }
        });
    }

    // Initialize permission controls
    document.addEventListener('DOMContentLoaded', addPermissionControls);
</script>
@endsection
