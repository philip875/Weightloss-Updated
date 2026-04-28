@extends('layouts.superadmin')

@section('additional-styles')
<style>
    /* Fix pagination button sizing */
    .pagination {
        margin-bottom: 2rem;
        justify-content: center;
    }

    .pagination .page-link {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        line-height: 1.5;
        color: #6c757d;
        background-color: #fff;
        border: 1px solid #dee2e6;
        text-decoration: none;
        display: inline-block;
        margin: 0 2px;
        border-radius: 0.25rem;
    }

    .pagination .page-link:hover {
        color: #0056b3;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }

    .pagination .page-item.active .page-link {
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
        border-color: #dee2e6;
        cursor: not-allowed;
    }

    /* Ensure pagination doesn't become too large */
    .pagination .page-link {
        min-width: auto !important;
        max-width: auto !important;
        width: auto !important;
        height: auto !important;
        font-size: 0.875rem !important;
        padding: 0.375rem 0.75rem !important;
    }

    /* Fix any large button issues */
    .pagination .btn {
        font-size: 0.875rem !important;
        padding: 0.375rem 0.75rem !important;
        line-height: 1.5 !important;
    }

    /* Ensure proper spacing */
    .pagination-wrapper {
        margin-top: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Fix any potential overflow issues */
    .pagination {
        flex-wrap: wrap;
        overflow: visible;
    }

    /* Ensure pagination info text is properly sized */
    .pagination-info {
        font-size: 0.875rem;
        color: #6c757d;
        margin-top: 0.5rem;
        text-align: center;
    }

    /* Additional pagination fixes */
    .pagination .page-item {
        margin: 0 1px;
    }

    .pagination .page-link {
        border-radius: 0.375rem;
        transition: all 0.15s ease-in-out;
    }

    .pagination .page-link:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Ensure consistent button heights */
    .pagination .page-link,
    .pagination .page-item span {
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    /* Fix any potential large text issues */
    .pagination {
        font-size: 0.875rem;
    }

    .pagination .page-link {
        font-weight: 500;
    }

    /* Ensure proper mobile responsiveness */
    @media (max-width: 768px) {
        .pagination-wrapper .d-flex {
            flex-direction: column;
            gap: 1rem;
        }

        .pagination-info {
            text-align: center;
        }

        .pagination {
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">GP Locations Management</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active">GP Locations</li>
                            </ol>
                        </div>
                    </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-sm">
                                    <span class="avatar-title bg-primary rounded-circle fs-3">
                                        <i class="bx bx-buildings"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1">Total GPs</p>
                                <h4 class="mb-0">{{ number_format($stats['total']) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-sm">
                                    <span class="avatar-title bg-success rounded-circle fs-3">
                                        <i class="bx bx-check-circle"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1">With Email</p>
                                <h4 class="mb-0">{{ number_format($stats['with_email']) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-sm">
                                    <span class="avatar-title bg-warning rounded-circle fs-3">
                                        <i class="bx bx-error-circle"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1">Without Email</p>
                                <h4 class="mb-0">{{ number_format($stats['without_email']) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-sm">
                                    <span class="avatar-title bg-info rounded-circle fs-3">
                                        <i class="bx bx-pulse"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1">Active</p>
                                <h4 class="mb-0">{{ number_format($stats['active']) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('super-admin.gp-locations.index') }}" method="GET" id="filterForm">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Search</label>
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Search by name, postcode, city..."
                                           value="{{ request('search') }}">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Email Status</label>
                                    <select name="email_status" class="form-select">
                                        <option value="">All</option>
                                        <option value="with_email" {{ request('email_status') == 'with_email' ? 'selected' : '' }}>
                                            With Email
                                        </option>
                                        <option value="without_email" {{ request('email_status') == 'without_email' ? 'selected' : '' }}>
                                            Without Email
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Sort By</label>
                                    <select name="sort_by" class="form-select">
                                        <option value="practice_name" {{ request('sort_by') == 'practice_name' ? 'selected' : '' }}>
                                            Practice Name
                                        </option>
                                        <option value="postcode" {{ request('sort_by') == 'postcode' ? 'selected' : '' }}>
                                            Postcode
                                        </option>
                                        <option value="city" {{ request('sort_by') == 'city' ? 'selected' : '' }}>
                                            City
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="bx bx-search"></i> Filter
                                        </button>
                                        <a href="{{ route('super-admin.gp-locations.index') }}" class="btn btn-secondary">
                                            <i class="bx bx-reset"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- GP Locations Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Practice Code</th>
                                        <th>Practice Name</th>
                                        <th>Address</th>
                                        <th>Postcode</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($gpLocations as $gp)
                                        <tr>
                                            <td><code>{{ $gp->practice_code }}</code></td>
                                            <td>
                                                <strong>{{ $gp->practice_name }}</strong>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ Str::limit($gp->full_address, 50) }}
                                                </small>
                                            </td>
                                            <td>{{ $gp->postcode }}</td>
                                            <td>{{ $gp->phone ?: '-' }}</td>
                                            <td>
                                                @if($gp->gp_email)
                                                    <span class="badge bg-success">
                                                        <i class="bx bx-check"></i> {{ $gp->gp_email }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning">
                                                        <i class="bx bx-x"></i> No Email
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('super-admin.gp-locations.edit', $gp->id) }}"
                                                   class="btn btn-sm btn-primary"
                                                   title="Edit">
                                                    <i class="bx bx-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="bx bx-info-circle fs-1"></i>
                                                    <p class="mt-2">No GP locations found</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="pagination-wrapper">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="pagination-info">
                                    Showing {{ $gpLocations->firstItem() }} to {{ $gpLocations->lastItem() }} of {{ $gpLocations->total() }} results
                                </div>
                                <div>
                                    {{ $gpLocations->links('custom-pagination') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


