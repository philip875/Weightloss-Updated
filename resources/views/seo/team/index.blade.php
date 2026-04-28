@extends('layouts.seo')
@section('seo-content')
<link rel="stylesheet" href="{{ asset('assets/css/backend/category.css') }}" />
<div class="page-content">
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">SEO</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('seo.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Team Management</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            @can('seo invite members', auth('seo')->user())
                <a href="{{ route('seo.team.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus"></i> Add Team Member
                </a>
            @endcan
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['total'] }}</h4>
                            <p class="mb-0">Total Members</p>
                        </div>
                        <i class="bx bx-user fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['active'] }}</h4>
                            <p class="mb-0">Active Members</p>
                        </div>
                        <i class="bx bx-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['inactive'] }}</h4>
                            <p class="mb-0">Inactive Members</p>
                        </div>
                        <i class="bx bx-user-x fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-1">{{ $stats['permissions'] }}</h4>
                            <p class="mb-0">Total Permissions</p>
                        </div>
                        <i class="bx bx-shield fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <h5 class="card-title">Team Members</h5>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Member</th>
                            <th>Permissions</th>
                            {{-- <th>Status</th> --}}
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teamMembers as $member)
                        <tr>
                            <td>#{{ $member->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="ms-2">
                                        <h6 class="mb-1">{{ $member->name }}</h6>
                                        <p class="mb-0 text-muted small">{{ $member->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @php
                                        $permissions = $member->permissions->take(4);
                                        $remainingCount = $member->permissions->count() - 4;
                                    @endphp
                                    @foreach($permissions as $permission)
                                        <span class="badge bg-primary small">{{ $permission->name }}</span>
                                    @endforeach
                                    @if($remainingCount > 0)
                                        <span class="badge bg-info small">+{{ $remainingCount }} more</span>
                                    @endif
                                    @if($member->permissions->count() == 0)
                                        <span class="text-muted">No permissions</span>
                                    @endif
                                </div>
                            </td>
                            {{-- <td>
                                <label class="switch">
                                    <input type="checkbox" class="status-switch" {{ $member->email_verified_at ? 'checked' : '' }}
                                           onchange="updateStatus({{ $member->id }}, this.checked)">
                                    <span class="slider"></span>
                                </label>
                            </td> --}}
                            <td>
                                <span class="text-muted">{{ $member->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                <div>
                                    <button class="btn dropdown-toggle custom-dropdown-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-custom">
                                        @can('seo manage team', auth('seo')->user())
                                            <li><a class="dropdown-item" href="{{ route('seo.team.edit', $member) }}"><i class="bx bx-edit me-1"></i> Edit</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form method="POST" action="{{ route('seo.team.destroy', $member) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this team member?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bx bx-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                            </li>
                                        @endcan
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                        @if(count($teamMembers) == 0)
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="bx bx-user-plus display-4"></i>
                                    <p class="mt-2">No team members found.</p>
                                    @can('seo invite members', auth('seo')->user())
                                        <a href="{{ route('seo.team.create') }}" class="btn btn-primary">
                                            <i class="bx bx-plus"></i> Add Your First Team Member
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $teamMembers->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    // Function to update status via AJAX
    function updateStatus(id, status) {
        fetch(`{{ url('/seo/team') }}/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                status: status ? 'active' : 'inactive'
            })
        })
        .then(response => {
            if (response.ok) {
                showToast('Status updated successfully!', 'success');
            } else {
                showToast('Error updating status', 'error');
                // Revert checkbox state
                const checkbox = document.querySelector(`input[onchange*="${id}"]`);
                if (checkbox) checkbox.checked = !status;
            }
        })
        .catch(error => {
            showToast('Error updating status', 'error');
            console.error('Error:', error);
            // Revert checkbox state
            const checkbox = document.querySelector(`input[onchange*="${id}"]`);
            if (checkbox) checkbox.checked = !status;
        });
    }

    // Toast notification function
    function showToast(message, type) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
    }

    // Auto-dismiss success alerts
    setTimeout(() => {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.remove();
        }
    }, 5000);
</script>
@endsection
