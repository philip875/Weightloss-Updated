@extends('layouts.superadmin')

@section('content')
<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Edit GP Location</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('super-admin.gp-locations.index') }}">GP Locations</a></li>
                                <li class="breadcrumb-item active">Edit</li>
                            </ol>
                        </div>
                    </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Practice Information Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-buildings me-2"></i>Practice Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Practice Code:</label>
                            <div class="col-sm-9">
                                <code class="fs-6">{{ $gpLocation->practice_code }}</code>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Practice Name:</label>
                            <div class="col-sm-9">
                                <p class="form-control-plaintext">{{ $gpLocation->practice_name }}</p>
                            </div>
                        </div>

                        @if($gpLocation->building_name)
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Building:</label>
                            <div class="col-sm-9">
                                <p class="form-control-plaintext">{{ $gpLocation->building_name }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Street:</label>
                            <div class="col-sm-9">
                                <p class="form-control-plaintext">{{ $gpLocation->street }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">City:</label>
                            <div class="col-sm-9">
                                <p class="form-control-plaintext">{{ $gpLocation->city }}</p>
                            </div>
                        </div>

                        @if($gpLocation->county)
                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">County:</label>
                            <div class="col-sm-9">
                                <p class="form-control-plaintext">{{ $gpLocation->county }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Postcode:</label>
                            <div class="col-sm-9">
                                <p class="form-control-plaintext"><strong>{{ $gpLocation->postcode }}</strong></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-3 col-form-label fw-bold">Status:</label>
                            <div class="col-sm-9">
                                @if($gpLocation->close_date)
                                    <span class="badge bg-danger">Closed ({{ $gpLocation->close_date }})</span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Editable Information Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-edit me-2"></i>Editable Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('super-admin.gp-locations.update', $gpLocation->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">Phone Number</label>
                                <div class="col-sm-9">
                                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                           value="{{ old('phone', $gpLocation->phone) }}"
                                           placeholder="Enter phone number">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label">
                                    GP Email Address
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-sm-9">
                                    <input type="email" name="gp_email" class="form-control @error('gp_email') is-invalid @enderror"
                                           value="{{ old('gp_email', $gpLocation->gp_email) }}"
                                           placeholder="Enter GP email address">
                                    <small class="form-text text-muted">
                                        This email will be used to send patient treatment notifications
                                    </small>
                                    @error('gp_email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-9 offset-sm-3">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bx bx-save me-2"></i>Update GP Location
                                    </button>
                                    <a href="{{ route('super-admin.gp-locations.index') }}" class="btn btn-secondary">
                                        <i class="bx bx-x me-2"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistics Sidebar -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-bar-chart me-2"></i>Statistics
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bx bx-user text-primary fs-4 me-2"></i>
                                <div>
                                    <p class="text-muted mb-0">Registered Patients</p>
                                    <h4 class="mb-0">{{ $gpLocation->gpDetails->count() }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bx bx-envelope text-success fs-4 me-2"></i>
                                <div>
                                    <p class="text-muted mb-0">Email Status</p>
                                    @if($gpLocation->hasEmail())
                                        <span class="badge bg-success">Email Available</span>
                                    @else
                                        <span class="badge bg-warning">No Email</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Full Address</h6>
                            <p class="mb-0">{{ $gpLocation->full_address }}</p>
                        </div>

                        @if($gpLocation->org_code)
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">Organization Code</h6>
                            <p class="mb-0"><code>{{ $gpLocation->org_code }}</code></p>
                        </div>
                        @endif

                        @if($gpLocation->ccg_code)
                        <div class="mb-3">
                            <h6 class="text-muted mb-2">CCG Code</h6>
                            <p class="mb-0"><code>{{ $gpLocation->ccg_code }}</code></p>
                        </div>
                        @endif

                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bx bx-time-five me-1"></i>
                                Last updated: {{ $gpLocation->updated_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

