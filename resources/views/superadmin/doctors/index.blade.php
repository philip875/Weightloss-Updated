@extends('layouts.superadmin')
@section('content')
@include('loader.loader')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Health Care Professionals</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Health Care Professionals</li>
                </ol>
            </nav>
        </div>
        <div class="ms-auto">
            <a href="{{ route('super-admin.prescriber.create') }}" class="btn btn-primary">
                <i class="bx bx-plus"></i> Add New Prescriber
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
            <h5 class="card-title">Health Care Professionals</h5>
            <hr>

            <div>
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
                        @forelse($doctors as $key => $doctor)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                <div class="d-flex align-items-center">
                                    <div class="dispensary-image">
                                        @if($doctor->profilePhoto && $doctor->profilePhoto->filepath)
                                        <img src="{{ Storage::url($doctor->profilePhoto->filepath) }}"
                                            alt="{{ $doctor->name }}" class="rounded-circle" width="40" height="40">
                                        @else
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px">
                                            <i class="bx bx-building-house"></i>
                                        </div>
                                        @endif
                                    </div>

                                    <div class="ms-2">
                                        <h6 class="mb-0">{{ $doctor->name }}</h6>
                                    </div>
                                </div>
                            </td>
                                <td>{{ $doctor->email }}</td>
                                <td>{{ $doctor->address ?? 'N/A' }}{{ $doctor->city ? ', '.$doctor->city : '' }}</td>
                                <td>
                                    @if(isset($doctor->is_active) && $doctor->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <button class="btn dropdown-toggle custom-dropdown-btn" type="button" id="dropdownMenuButton{{ $doctor->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="dropdownMenuButton{{ $doctor->id }}">
                                            <li><a class="dropdown-item" href="{{ route('super-admin.prescriber.show', $doctor->id) }}">View</a></li>
                                            <li><a class="dropdown-item" href="{{ route('super-admin.prescriber.edit', $doctor->id) }}">Edit</a></li>
                                            @if(isset($doctor->is_active))
                                            <li>
                                                <form action="{{ route('super-admin.doctors.toggle-status', $doctor->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="dropdown-item {{ $doctor->is_active ? 'text-danger' : 'text-success' }}">
                                                        {{ $doctor->is_active ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </form>
                                            </li>
                                            @endif
                                            <li>
                                                <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $doctor->id }}">Delete</button>
                                            </li>
                                        </ul>
                                    </div>

                                    <!-- Delete Confirmation Modal -->
                                    <!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal{{ $doctor->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $doctor->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- Updated Header Color -->
            <div class="modal-header text-white" style="background-color: rgba(83, 192, 202, 1);">
                <h5 class="modal-title" id="deleteModalLabel{{ $doctor->id }}">Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center">
                <!-- Moved Icon Below Header -->
                <div class="mb-3">
                    <i class="bx bx-error-circle" style="font-size: 5rem; color: rgba(83, 192, 202, 1);"></i>
                </div>
                <p class="fs-5">Are you sure you want to delete this<br> healthcare professional?</p>
                <p class="fs-5 fw-bold text-danger">{{ $doctor->name }}</p>
                <p class="text-muted">This action cannot be undone, and all associated <br>data will be permanently removed.</p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('super-admin.prescriber.destroy', $doctor->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-4">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No healthcare professionals found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if(isset($doctors) && method_exists($doctors, 'links') && $doctors->hasPages())
                <div class="mt-3">
                    {{ $doctors->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
