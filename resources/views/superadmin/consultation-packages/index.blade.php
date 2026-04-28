
@extends('layouts.superadmin')
@section('content')
@section('title', 'All Consultation Packages')

@section('css')
<style>
    .treatment-badge {
        font-size: 12px;
        padding: 4px 8px;
        border-radius: 12px;
        font-weight: 600;
    }
    .treatment-mounjaro {
        background-color: #e3f2fd;
        color: #1976d2;
    }
    .treatment-wegovy {
        background-color: #f3e5f5;
        color: #7b1fa2;
    }
    .maintenance-badge {
        background-color: #fff3e0;
        color: #ef6c00;
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 8px;
        font-weight: 500;
    }
    .features-preview {
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .bulk-actions {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: none;
    }
    .select-all-checkbox {
        margin-right: 10px;
    }
</style>
@endsection
    <div class="page-content">
        <!-- Page Header -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Consultation Packages</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">All Consultation Packages</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('super-admin.consultation-packages.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus"></i> Add New Package
                </a>
            </div>
        </div>
        <!-- Packages Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>Package Name</th>
                                <th>Product</th>
                                <th>Treatment</th>
                                <th>Dosage</th>
                                <th>Month</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($packages as $package)
                            <tr>
                                <td>
                                    <strong>{{ $package->package_name }}</strong>
                                    @if($package->is_maintenance)
                                        <span class="maintenance-badge">Maintenance</span>
                                    @endif
                                </td>
                                <td>{{ $package->product->title ?? 'N/A' }}</td>
                                <td>
                                    <span class="treatment-badge treatment-{{ $package->treatment_type }}">
                                        {{ ucfirst($package->treatment_type) }}
                                    </span>
                                </td>
                                <td><strong>{{ $package->dosage }}</strong></td>
                                <td>
                                    <span class="badge bg-info">Month {{ $package->month_number }}</span>
                                </td>
                                <td>{{ $package->duration }}</td>
                                <td>
                                    <span class="badge bg-success">Active</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('super-admin.consultation-packages.show', $package) }}"
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bx bx-show"></i>
                                        </a>
                                        <a href="{{ route('super-admin.consultation-packages.edit', $package) }}"
                                           class="btn btn-sm btn-primary" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('super-admin.consultation-packages.destroy', $package) }}"
                                              class="d-inline" onsubmit="return confirm('Are you sure you want to delete this package?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="11" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bx bx-package" style="font-size: 48px;"></i>
                                        <p class="mt-2">No consultation packages found</p>
                                        <a href="{{ route('super-admin.consultation-packages.create') }}" class="btn btn-primary">
                                            Create Your First Package
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


            </div>
        </div>

    </div>
</div>
@endsection
