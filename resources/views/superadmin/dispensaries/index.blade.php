@extends('layouts.superadmin')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Dispensaries</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">All Dispensaries</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.dispensaries.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Add New Dispensary
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title mb-0">Dispensary List</h5>
                <div class="d-flex gap-2">
                    <!-- Search Form -->
                    <form class="d-flex" method="GET" action="{{ route('super-admin.dispensaries.index') }}">
                        <input class="form-control me-2" type="search" name="name" placeholder="Search by name..."
                               value="{{ request('name') }}" aria-label="Search">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bx bx-search"></i>
                        </button>
                    </form>
                </div>
            </div>
            <hr>

            <div class="table-responsive">
                @if($dispensaries->count() > 0)
                <table class="table align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dispensaries as $key => $dispensary)
                        <tr>
                            <td>{{ $dispensaries->firstItem() + $key }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($dispensary->profile_photo)
                                    <img src="{{ asset('storage/'.$dispensary->profile_photo) }}" class="rounded-circle me-2" width="40" height="40" alt="">
                                    @else
                                    <div class="avatar-initial rounded-circle bg-light text-dark me-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        {{ substr($dispensary->name, 0, 1) }}
                                    </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-0">{{ $dispensary->name }}</h6>

                                    </div>
                                </div>
                            </td>
                            <td>{{ $dispensary->email }}</td>
                            <td>{{ $dispensary->phone ?? 'N/A' }}</td>
                            <td>
                                @if($dispensary->city)
                                {{ $dispensary->city }}, {{ $dispensary->state }} {{ $dispensary->zip_code }}
                                @else
                                N/A
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill {{ $dispensary->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $dispensary->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $dispensary->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex order-actions gap-1">
                                    <a href="{{ route('super-admin.dispensaries.show', $dispensary->id) }}"
                                       class="text-primary" data-bs-toggle="tooltip"
                                       title="View Details">
                                        <i class="bx bx-show-alt"></i>
                                    </a>

                                    <a href="{{ route('super-admin.dispensaries.edit', $dispensary->id) }}"
                                       class="text-warning" data-bs-toggle="tooltip"
                                       title="Edit">
                                        <i class="bx bx-edit"></i>
                                    </a>

                                    {{-- <form action="{{ route('super-admin.dispensaries.toggle-status', $dispensary->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-link p-0 text-{{ $dispensary->is_active ? 'danger' : 'success' }}"
                                                data-bs-toggle="tooltip"
                                                title="{{ $dispensary->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="bx bx-power-off"></i>
                                        </button>
                                    </form> --}}

                                    <form action="{{ route('super-admin.dispensaries.destroy', $dispensary->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-link p-0 text-danger delete-btn"
                                                data-bs-toggle="tooltip" title="Delete">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $dispensaries->appends(request()->query())->links() }}
                </div>
                @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <i class="bx bx-package" style="font-size: 48px; color: #ccc;"></i>
                    <h5 class="mt-3 text-muted">No Dispensaries Found</h5>
                    <p class="text-muted">There are no dispensaries to display at the moment.</p>
                    <a href="{{ route('super-admin.dispensaries.create') }}" class="btn btn-primary mt-3">
                        <i class="bx bx-plus"></i> Add New Dispensary
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this dispensary?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Delete confirmation modal
    $('.delete-btn').on('click', function() {
        const form = $(this).closest('form');
        $('#deleteForm').attr('action', form.attr('action'));
        $('#deleteModal').modal('show');
    });

    // Auto-dismiss success alert
    if ($('#success-alert').length) {
        setTimeout(function() {
            $('#success-alert').alert('close');
        }, 5000);
    }
});
</script>
@endpush
