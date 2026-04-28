@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Health Reviews</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Health Reviews</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(request('order_id'))
        <!-- Review Form Section -->
        <div class="card radius-10 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="card-title mb-0">Submit Health Review</h5>
                    <button type="button" class="btn btn-outline-secondary" onclick="hideReviewForm()">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                </div>

                @php
                    $order = \App\Models\Order::find(request('order_id'));
                @endphp

                @if($order)
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Order #{{ $order->order_number }}</strong> -
                        Submitted on {{ $order->created_at->format('M d, Y') }}
                    </div>

                    <!-- Review Form -->
                    <div id="review-form-container">
                        @include('consultation.review', ['orderId' => $order->id])
                    </div>
                @else
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Order not found. Please try again.
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0">Health Review History</h5>
                <div class="d-flex gap-2">
                    @php
                        $userOrder = auth()->user()->orders()->latest()->first();
                    @endphp
                    @if($userOrder)
                        <a href="{{ route('consultation.review-form', $userOrder->id) }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Submit Review
                        </a>
                    @else
                        <a href="{{ route('customer.consultations.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Submit Review
                        </a>
                    @endif
                    <span class="badge bg-info">{{ $reviews->total() }} Total Reviews</span>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($reviews->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead style="background-color: #53C0CA; color: white;">
                            <tr>
                                <th>Review #</th>
                                <th>Order</th>
                                <th>Type</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $reviewSession)
                            @php
                                $order = \App\Models\Order::find($reviewSession->order_id);
                            @endphp
                            <tr>
                                <td>
                                    <span class="badge bg-primary">#{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <div>
                                        <strong>Order #{{ $order->order_number ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $order && $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                        Health Review
                                    </span>
                                </td>
                                <td>
                                    <div>
                                        {{ $reviewSession->consultation_date ? $reviewSession->consultation_date->format('M d, Y') : 'N/A' }}
                                        <br>
                                        <small class="text-muted">{{ $reviewSession->consultation_date ? $reviewSession->consultation_date->format('H:i') : 'N/A' }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success">Completed</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('consultation.review.show', $reviewSession->session_id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Review">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $reviews->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-clipboard-list text-muted" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="text-muted">No Health Reviews Yet</h5>
                    <p class="text-muted">You haven't submitted any health reviews yet. Start by submitting a review for one of your orders.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
