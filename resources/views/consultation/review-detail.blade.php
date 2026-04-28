@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Health Review</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('consultation.reviews') }}">Health Reviews</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Review Details</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <!-- Review Information -->
        <div class="col-md-4">
            <div class="card radius-10">
                <div class="card-body">
                    <h6 class="card-title">Review Information</h6>
                    <div class="mb-3">
                        <strong>Review Type:</strong>
                        <span class="badge bg-info ms-2">Health Review</span>
                    </div>
                    <div class="mb-3">
                        <strong>Order:</strong>
                        @php
                            $order = \App\Models\Order::find($reviewSession->order_id);
                        @endphp
                        <div>Order #{{ $order->order_number ?? 'N/A' }}</div>
                        <small class="text-muted">{{ $order && $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}</small>
                    </div>
                    <div class="mb-3">
                        <strong>Submitted:</strong>
                        <div>{{ $reviewSession->consultation_date ? $reviewSession->consultation_date->format('M d, Y H:i') : 'N/A' }}</div>
                    </div>
                    <div class="mb-3">
                        <strong>Session ID:</strong>
                        <div class="text-muted small">{{ $reviewSession->session_id }}</div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card radius-10 mt-3">
                <div class="card-body">
                    <h6 class="card-title">Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('consultation.reviews') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Back to Reviews
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Answers -->
        <div class="col-md-8">
            <div class="card radius-10">
                <div class="card-body">
                    <h6 class="card-title">Review Answers</h6>

                    @if($reviewAnswers && count($reviewAnswers) > 0)
                        <div class="accordion" id="reviewAccordion">
                            @foreach($reviewAnswers as $index => $answer)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{ $index }}">
                                    <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapse{{ $index }}"
                                            aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{ $index }}">
                                        <div class="d-flex justify-content-between w-100 me-3">
                                            <span>{{ $answer->question_text }}</span>
                                            <span class="badge bg-secondary ms-2">Q{{ $answer->question_id }}</span>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse{{ $index }}"
                                     class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                                     aria-labelledby="heading{{ $index }}"
                                     data-bs-parent="#reviewAccordion">
                                    <div class="accordion-body">
                                        <div class="answer-display">
                                            <strong>Answer:</strong>
                                            <div class="mt-2 p-3 bg-light rounded">
                                                {{ $answer->formatted_answer }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                            <h6 class="mt-3 text-muted">No Review Data Available</h6>
                            <p class="text-muted">This review doesn't contain any consultation data.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Health Review Detail page loaded');

    // Add any additional functionality here
    $('.accordion-button').on('click', function() {
        // Optional: Add any accordion-specific functionality
    });
});
</script>
@endpush
