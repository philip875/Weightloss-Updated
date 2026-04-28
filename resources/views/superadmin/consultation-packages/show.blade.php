@extends('layouts.superadmin')
@section('content')
@section('title', 'View Consultation Package')

 <style>
    .package-header {
        background: linear-gradient(135deg, #53C0CA 0%, #27a5b1 100%);
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 30px;
    }
    .info-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-left: 4px solid #53C0CA;
    }
    .info-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .info-value {
        font-size: 16px;
        color: #212529;
        margin-bottom: 15px;
    }
    .treatment-badge {
        display: inline-block;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .treatment-mounjaro {
        background: #e3f2fd;
        color: #53C0CA;
    }
    .treatment-wegovy {
        background: #f3e5f5;
        color: #7b1fa2;
    }
    .features-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .features-list li {
        padding: 8px 0;
        border-bottom: 1px solid #e9ecef;
        position: relative;
        padding-left: 25px;
    }
    .features-list li:last-child {
        border-bottom: none;
    }
    .features-list li:before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #28a745;
        font-weight: bold;
    }
    .maintenance-indicator {
        background: #fff3cd;
        color: #856404;
        padding: 10px 15px;
        border-radius: 8px;
        border: 1px solid #ffeaa7;
        text-align: center;
        font-weight: 600;
    }
    .action-buttons {
        position: sticky;
        top: 20px;
        z-index: 10;
    }
    .stat-card {
        text-align: center;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .stat-label {
        color: #6c757d;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>

@section('content')
    <div class="page-content">
        <!-- Page Header -->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Consultation Packages</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('super-admin.consultation-packages.index') }}">All Packages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">View Package</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Package Header -->
                <div class="package-header">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h2 class="mb-2">{{ $consultationPackage->package_name }}</h2>
                            <div class="d-flex align-items-center gap-3">
                                <span class="treatment-badge treatment-{{ $consultationPackage->treatment_type }}">
                                    {{ ucfirst($consultationPackage->treatment_type) }}
                                </span>
                                <span class="badge bg-light text-dark">{{ $consultationPackage->dosage }}</span>
                                <span class="badge bg-light text-dark">Month {{ $consultationPackage->month_number }}</span>
                            </div>
                        </div>
                        @if($consultationPackage->is_maintenance)
                            <div class="maintenance-indicator">
                                <i class="bx bx-star"></i> Maintenance Package
                            </div>
                        @endif
                    </div>

                    <div class="mt-3">
                        <p class="mb-0 opacity-90">{{ $consultationPackage->duration }}</p>
                    </div>
                </div>

                <!-- Package Details -->
                <div class="info-card">
                    <h5 class="mb-3">Package Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">Associated Product</div>
                            <div class="info-value">{{ $consultationPackage->product->name ?? 'N/A' }}</div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-label">Created</div>
                            <div class="info-value">{{ $consultationPackage->created_at->format('M d, Y H:i') }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-label">Last Updated</div>
                            <div class="info-value">{{ $consultationPackage->updated_at->format('M d, Y H:i') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                @if($consultationPackage->description)
                <div class="info-card">
                    <h5 class="mb-3">Description</h5>
                    <p class="mb-0">{{ $consultationPackage->description }}</p>
                </div>
                @endif

                <!-- Package Features -->
                @if($consultationPackage->features && count($consultationPackage->features) > 0)
                <div class="info-card">
                    <h5 class="mb-3">Package Features</h5>
                    <ul class="features-list">
                        @foreach($consultationPackage->features as $feature)
                            <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                </div>
                @else
                <div class="info-card">
                    <h5 class="mb-3">Package Features</h5>
                    <div class="text-center text-muted py-3">
                        <i class="bx bx-info-circle" style="font-size: 24px;"></i>
                        <p class="mb-0 mt-2">No features specified for this package</p>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-lg-4">
                <!-- Action Buttons -->
                <div class="action-buttons">


                    <!-- Quick Stats -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="card-title">Quick Stats</h6>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h5 class="text-primary">{{ \App\Models\ConsultationPackage::where('treatment_type', $consultationPackage->treatment_type)->count() }}</h5>
                                        <small class="text-muted">{{ ucfirst($consultationPackage->treatment_type) }} Packages</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h5 class="text-success">{{ \App\Models\ConsultationPackage::where('month_number', $consultationPackage->month_number)->count() }}</h5>
                                    <small class="text-muted">Month {{ $consultationPackage->month_number }} Packages</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Package Status -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="card-title">Package Status</h6>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Status:</span>
                                <span class="badge bg-success">Active</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>Type:</span>
                                <span class="badge bg-{{ $consultationPackage->is_maintenance ? 'warning' : 'info' }}">
                                    {{ $consultationPackage->is_maintenance ? 'Maintenance' : 'Regular' }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Features:</span>
                                <span class="badge bg-secondary">{{ $consultationPackage->features ? count($consultationPackage->features) : 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
