@extends('layouts.ecommerce')
@section('page_title', 'What You Pay, and Why')
@section('content')
<section class="py-5 pricing-section">
    <div class="container">

        <!-- Page Intro -->
        <div class="mb-5 text-center">
            <h1 class="mb-3 page-heading">WHAT YOU PAY, AND WHY</h1>
            <div class="p-4 gradient-line-wrapper">
                <div class="mx-auto custom-gradient-line"></div>
            </div>
            <p class="lead">
               Transparent pricing for professional weight loss support. No hidden fees, no surprises—just clear, upfront costs for quality care

            </p>
        </div>
        <!-- Section 1: How Weight Loss Pricing Works -->
        <div class="mb-5 row">
            <div class="col-12">
                <div class="border-0 shadow card h-100">
                    <div class="p-4 card-body">
                        <div class="mb-3 d-flex align-items-center">
                            <div class="p-3 bg-primary rounded-circle me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="text-white fas fa-calculator fs-4"></i>
                            </div>
                            <h2 class="mb-0 text-uppercase fw-bold" style="color: var(--heading-color);">HOW WEIGHT LOSS PRICING WORKS</h2>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-3">
Our pricing is straightforward and based on the type of treatment you need. We do not charge a one-time consultation fee to assess your suitability once the order is accepted*, followed by the cost of your chosen treatment plan.
                                </p>
                                <p class="mb-3">
Unlike many services that lock you into long-term contracts, we offer flexible payment options. You can choose monthly supplies or longer treatment periods depending on what works best for your budget and goals.                                 </p>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded bg-light">
                                    <h5 class="mb-3 fw-bold" style="color: var(--text-dark);">Pricing Structure:</h5>
                                    <ul class="list-unstyled">
                                         <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Treatment cost (monthly or bulk)</li>
                                         <li class="mb-2"><i class="fas fa-check-circle text-primary me-2"></i>Ongoing support at no extra cost</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: What's Included in Price -->
        <div class="mb-5 row">
            <div class="col-12">
                <div class="border-0 shadow card h-100" style="background:#f4f5f8;">
                    <div class="p-4 text-white card-body">
                        <div class="mb-4 d-flex align-items-center">
                            <div class="p-3 bg-white rounded-circle me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-list-ul text-primary fs-4"></i>
                            </div>
                            <h2 class="mb-0 text-uppercase fw-bold">WHAT'S INCLUDED IN THE PRICE</h2>
                        </div>
                        <div class="row">
                            <div class="mb-4 col-md-6">
                                <div class="p-3 rounded bg-opacity-10 h-100">
                                    <h5 class="mb-3 fw-bold">Medical Consultation</h5>
                                    <ul class="text-white list-unstyled">
                                        <li class="mb-2"><i class="fas fa-user-md me-2"></i>Full health assessment</li>
                                        <li class="mb-2"><i class="fas fa-clipboard-check me-2"></i>BMI calculation and analysis</li>
                                        <li class="mb-2"><i class="fas fa-stethoscope me-2"></i>Medical history review</li>
                                        <li class="mb-2"><i class="fas fa-prescription me-2"></i>Prescription if suitable</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mb-4 col-md-6">
                                <div class="p-3 rounded bg-opacity-10 h-100">
                                    <h5 class="mb-3 fw-bold">Treatment Package</h5>
                                    <ul class="text-white list-unstyled">
                                        <li class="mb-2"><i class="fas fa-pills me-2"></i>MHRA-approved medications</li>
                                         <li class="mb-2"><i class="fas fa-shield-alt me-2"></i>Discreet packaging</li>
                                        <li class="mb-2"><i class="fas fa-clock me-2"></i>Next-day delivery option</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mb-4 col-md-6">
                                <div class="p-3 bg-white rounded bg-opacity-10 h-100">
                                    <h5 class="mb-3 fw-bold">Ongoing Support</h5>
                                    <ul class="text-white list-unstyled">
                                        <li class="mb-2"><i class="fas fa-headset me-2"></i>Customer support team</li>
                                        <li class="mb-2"><i class="fas fa-chart-line me-2"></i>Progress tracking tools</li>
                                        <li class="mb-2"><i class="fas fa-sync-alt me-2"></i>Treatment adjustments</li>
                                        <li class="mb-2"><i class="fas fa-phone me-2"></i>Pharmacist consultation</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mb-4 col-md-6">
                                <div class="p-3 rounded bg-opacity-10 h-100">
                                    <h5 class="mb-3 fw-bold">Additional Benefits</h5>
                                    <ul class="text-white list-unstyled">
                                        <li class="mb-2"><i class="fas fa-book me-2"></i>Nutritional guidance</li>
                                         <li class="mb-2"><i class="fas fa-certificate me-2"></i>Treatment certificates</li>
                                        <li class="mb-2"><i class="fas fa-undo me-2"></i>Money-back guarantee</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Why Pay Before Prescriber -->
        <div class="mb-5 row">
            <div class="col-12">
                <div class="border-0 shadow card h-100">
                    <div class="p-4 card-body">
                        <div class="mb-3 d-flex align-items-center">
                            <div class="p-3 bg-warning rounded-circle me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="text-white fas fa-question-circle fs-4"></i>
                            </div>
                            <h2 class="mb-0 text-uppercase fw-bold" style="color: var(--heading-color);">WHY DO I NEED TO PAY BEFORE SEEING A PRESCRIBER?</h2>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <p class="mb-3">
                                    We require payment before your consultation to ensure we can provide you with dedicated time and professional attention. This approach helps us maintain the quality of service you deserve.
                                </p>
                                <div class="row">
                                    <div class="mb-3 col-sm-6">
                                        <div class="d-flex align-items-start">
                                            <i class="mt-1 fas fa-shield-check text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-1 fw-bold">Genuine Commitment</h6>
                                                <p class="mb-0 small text-muted">Ensures you're serious about your weight loss journey</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-6">
                                        <div class="d-flex align-items-start">
                                            <i class="mt-1 fas fa-clock text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-1 fw-bold">Time Protection</h6>
                                                <p class="mb-0 small text-muted">Guarantees dedicated consultation time</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-6">
                                        <div class="d-flex align-items-start">
                                            <i class="mt-1 fas fa-user-md text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-1 fw-bold">Professional Service</h6>
                                                <p class="mb-0 small text-muted">Covers prescriber time and expertise</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-sm-6">
                                        <div class="d-flex align-items-start">
                                            <i class="mt-1 fas fa-fast-forward text-primary me-3"></i>
                                            <div>
                                                <h6 class="mb-1 fw-bold">Faster Process</h6>
                                                <p class="mb-0 small text-muted">Streamlines your treatment journey</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-4 text-center rounded bg-light">
                                    <i class="mb-3 fas fa-info-circle text-primary fs-1"></i>
                                    <h5 class="mb-2 fw-bold" style="color: var(--text-dark);">Important Note</h5>
                                    <p class="mb-0 small">
                                        Your payment is fully refundable if you're found to be ineligible for treatment during the consultation.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: What If I Change My Mind -->
        <div class="mb-5 row">
            <div class="col-12">
                <div class="border-0 shadow card h-100" style="border-left: 5px solid var(--primary-color) !important;">
                    <div class="p-4 card-body">
                        <div class="mb-3 d-flex align-items-center">
                            <div class="p-3 bg-danger rounded-circle me-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="text-white fas fa-exchange-alt fs-4"></i>
                            </div>
                            <h2 class="mb-0 text-uppercase fw-bold" style="color: var(--heading-color);">WHAT IF I CHANGE MY MIND OR AM INELIGIBLE?</h2>
                        </div>
                        <div class="row">
                            <div class="mb-4 col-md-6">
                                <div class="p-3 border border-opacity-25 rounded bg-success bg-opacity-10 h-100 border-success">
                                    <h5 class="mb-3 fw-bold text-success">
                                        <i class="fas fa-undo-alt me-2"></i>Change of Mind
                                    </h5>
                                    <p class="mb-3">
                                        If you decide during the consultation that you no longer want to proceed with treatment, we understand completely.
                                    </p>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Full refund within 24 hours</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>No questions asked policy</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>No cancellation fees</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Keep consultation advice</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="mb-4 col-md-6">
                                <div class="p-3 border border-opacity-25 rounded bg-info bg-opacity-10 h-100 border-info">
                                    <h5 class="mb-3 fw-bold text-info">
                                        <i class="fas fa-user-times me-2"></i>Ineligible for Treatment
                                    </h5>
                                    <p class="mb-3">
                                        If our prescriber determines you're not suitable for treatment based on medical grounds, don't worry.
                                    </p>
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>Immediate full refund</li>
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>Alternative recommendations</li>
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>Lifestyle advice provided</li>
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>Future eligibility guidance</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Refund Process -->
                        <div class="p-4 mt-4 rounded bg-primary bg-opacity-10">
                            <h5 class="mb-3 fw-bold" style="color: var(--primary-dark);">
                                <i class="fas fa-process me-2"></i>Our Refund Process
                            </h5>
                            <div class="row">
                                <div class="mb-3 text-center col-md-3">
                                    <div class="p-3 mx-auto mb-2 bg-white rounded-circle" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold fs-4" style="color: var(--primary-color);">1</span>
                                    </div>
                                    <p class="mb-0 small"><strong>Consultation</strong><br>Complete assessment</p>
                                </div>
                                <div class="mb-3 text-center col-md-3">
                                    <div class="p-3 mx-auto mb-2 bg-white rounded-circle" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold fs-4" style="color: var(--primary-color);">2</span>
                                    </div>
                                    <p class="mb-0 small"><strong>Decision</strong><br>Ineligible or changed mind</p>
                                </div>
                                <div class="mb-3 text-center col-md-3">
                                    <div class="p-3 mx-auto mb-2 bg-white rounded-circle" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold fs-4" style="color: var(--primary-color);">3</span>
                                    </div>
                                    <p class="mb-0 small"><strong>Process</strong><br>Automatic refund initiated</p>
                                </div>
                                <div class="mb-3 text-center col-md-3">
                                    <div class="p-3 mx-auto mb-2 bg-white rounded-circle" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold fs-4" style="color: var(--primary-color);">4</span>
                                    </div>
                                    <p class="mb-0 small"><strong>Refund</strong><br>Money back in 2-5 days</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center">
            <div class="p-4 rounded bg-light">
                <h4 class="mb-3 fw-bold" style="color: var(--heading-color);">Ready to Start Your Weight Loss Journey?</h4>
                <p class="mb-4">Transparent pricing, professional support, and no hidden costs. Take the first step today.</p>
                <a class="px-5 py-3 btn btn-primary btn-lg" href="{{ route('consultation.index') }}">
                    <i class="fas fa-play-circle me-2"></i>Start Your Consultation
                </a>
            </div>
        </div>

    </div>
</section>

<div class="p-4 gradient-line-wrapper" style="background-color: #FFFFFF;">
    <div class="mx-auto custom-gradient-line"></div>
</div>
@endsection
