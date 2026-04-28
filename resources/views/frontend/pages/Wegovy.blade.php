@extends('layouts.ecommerce')
@section('page_title', 'Wegovy Weight Loss Treatment - Proven Results')
@section('content')

    <style>
      .pricing-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    padding: 2rem;
    margin: 1rem 0;
}

.accordion-item {
    border: none;
    margin-bottom: 1rem;
    border-radius: 15px !important;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.accordion-button {
    background: linear-gradient(45deg, #46AAB7 0%, #5BC0CE 100%);
    color: white;
    border: none;
    font-weight: 600;
    padding: 1.25rem 1.5rem;
    border-radius: 15px !important;
    box-shadow: none;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(45deg, #2E8B95 0%, #46AAB7 100%);
    color: white;
    box-shadow: none;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(70, 170, 183, 0.25);
    border: none;
}

.accordion-button::after {
    filter: brightness(0) invert(1);
}

.accordion-body {
    max-height: 300px;
    overflow-y: auto;
    background: white;
    padding: 1.5rem;
    line-height: 1.8;
}

.price-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.price-item:last-child {
    border-bottom: none;
}

.dose-info {
    font-weight: 600;
    color: #495057;
}

.price-info {
    font-size: 1.1rem;
    font-weight: bold;
    color: #46AAB7;
}

.doses-prices-section {
    background: white;
    border-radius: 15px;
    overflow: hidden;
}

.section-header {
    background: linear-gradient(45deg, #46AAB7 0%, #5BC0CE 100%);
    color: white;
    padding: 1.25rem 1.5rem;
    border-radius: 15px 15px 0 0;
}

.section-header h3 {
    margin: 0;
    font-weight: 600;
    font-size: 1.2rem;
}

.prices-content {
    padding: 1.5rem;
    max-height: 300px;
    overflow-y: auto;
}

/* Responsive */
@media (max-width: 768px) {
    .image-container {
        position: relative;
        top: auto;
        align-self: center;
        margin-bottom: 2rem;
    }
}

    </style>
    <!-- Hero Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 order-lg-1 order-2">
                    <h1 class="display-5 fw-bold mb-4">Wegovy injections for effective weight loss</h1>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3 d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Myweightloss Centre members achieve 3.8x greater weight loss success</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Average 15% weight loss in 68 weeks</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Available in 5 graduated dose strengths</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Starting from £124 per month</span>
                        </li>
                    </ul>
                    <a href="{{ route('consultation.index') }}" class="btn btn-lg px-4" style="background-color: #53C0CA; text-decoration:none;">Get Started</a>
                </div>
                <div class="col-lg-6 order-lg-2 order-1 text-center">
                    <img src="{{ asset('front-end/assets/imgs/page/weightloss p/own branding image.png') }}"
                        alt="Wegovy Weight Loss Injection" class="img-fluid rounded-3 shadow-lg" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>
     <div class="container my-5">
    <div class="row align-items-start"> <!-- Changed from align-items-center to align-items-start -->
        <!-- Left Side: Image -->
        <div class="col-md-5 text-center position-sticky" style="top: 20px;"> <!-- Added sticky positioning -->
            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/wegovy-pen.png') }}"
                 alt="Wegovy"
                 class="img-fluid rounded">
        </div>

        <div class="col-lg-7">
            <div class="pricing-card">
                <!-- Wegovy Doses & Prices - Always Visible -->
                <div class="doses-prices-section">
                    <div class="section-header">
                        <h3>Wegovy Doses & Prices</h3>
                    </div>
                    <div class="prices-content">
                        <div class="price-item">
                            <span class="dose-info">0.25mg</span>
                            <span class="price-info">£149</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">0.5mg</span>
                            <span class="price-info">£149</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">1mg</span>
                            <span class="price-info">£164</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">1.7mg</span>
                            <span class="price-info">£194</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">2.4mg</span>
                            <span class="price-info">£214</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <!-- What is Wegovy Section -->
    <section class="py-5 bg-white" id="learn-more">
        <div class="container py-lg-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">What is Wegovy?</h2>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                  </div>
            </div>
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <p class="lead fs-4">Wegovy is a revolutionary weight management medication that works through the targeted action of glucagon-like peptide-1 (GLP-1) receptor agonists to promote sustainable weight loss.</p>
                        <p class="fs-5">This powerful hormone mimics natural GLP-1 to control appetite, slow gastric emptying, and regulate blood glucose levels, creating optimal conditions for significant weight reduction.</p>
                        <p class="fs-5">The active ingredient in Wegovy is semaglutide, a proven GLP-1 receptor agonist that has demonstrated remarkable efficacy in clinical trials, with participants achieving an average of 15% body weight reduction over 68 weeks.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img  src="{{ asset('front-end/assets/imgs/page/weightloss p/wegovy schedule.png') }}"
                            alt="Wegovy Medication" class="img-fluid rounded-3 shadow-lg" style="max-height: 400px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How Wegovy Works Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <h2 class="display-5 fw-bold mb-4">How Wegovy works</h2>
                        <p class="lead fs-4">Our clinically validated Wegovy treatment works by mimicking natural hormones that regulate appetite and metabolism, delivering consistent weight loss results.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                     <div class="row g-4">
    <div class="col-md-6">
        <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <div class="mb-3 fs-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="background-color: #53C0CA; width: 60px; height: 60px;">
                    <i class="fas fa-clock text-white"></i>
                </span>
            </div>
            <h5 class="fw-bold">Delays gastric emptying</h5>
            <p>Slows the rate at which food leaves your stomach, promoting lasting satiety</p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <div class="mb-3 fs-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="background-color: #53C0CA; width: 60px; height: 60px;">
                    <i class="fas fa-heart text-white"></i>
                </span>
            </div>
            <h5 class="fw-bold">Suppresses appetite</h5>
            <p>Targets brain receptors to naturally reduce hunger and food cravings</p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <div class="mb-3 fs-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="background-color: #53C0CA; width: 60px; height: 60px;">
                    <i class="fas fa-leaf text-white"></i>
                </span>
            </div>
            <h5 class="fw-bold">Enhances insulin sensitivity</h5>
            <p>Improves how your body processes glucose and manages energy storage</p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="bg-white p-4 rounded-3 shadow-sm h-100">
            <div class="mb-3 fs-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                    style="background-color: #53C0CA; width: 60px; height: 60px;">
                    <i class="fas fa-chart-line text-white"></i>
                </span>
            </div>
            <h5 class="fw-bold">Stabilizes blood sugar</h5>
            <p>Maintains healthy glucose levels and reduces post-meal blood sugar spikes</p>
        </div>
    </div>
</div>

                </div>
            </div>
        </div>
    </section>

    <!-- Weight Loss Results Section -->
    <section class="py-5 bg-white">
        <div class="container py-lg-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">How much weight can I lose with Wegovy?</h2>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                 </div>
            </div>
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <p class="lead fs-4">Wegovy has demonstrated exceptional weight loss results in extensive clinical research studies.</p>
                        <p class="fs-5">The landmark STEP clinical trial program involving over 4,500 participants showed that individuals using Wegovy achieved an average of 15% body weight reduction after 68 weeks of treatment.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center bg-light p-3 rounded-3">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/gif charts/wegovy chart anim with pen.gif') }}"
                            alt="Wegovy Clinical Trial Results" class="img-fluid rounded-3" style="max-height: 300px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">Wegovy vs Mounjaro</h2>
                    <p class="lead fs-4">Compare the two leading weight management solutions</p>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                 </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center bg-white p-3 rounded-3 shadow-sm">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/caomparison image weightloss.png') }}"
                            alt="Comparison Image - Wegovy Weight Loss" class="img-fluid rounded-3" style="max-height: 500px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
  <section class="py-5 bg-white">
    <div class="container py-lg-4">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="display-5 fw-bold mb-3">Learn More About Wegovy</h2>
                <p class="lead fs-4">Watch our detailed guide to Wegovy weight loss treatment</p>
                <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
             </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="position-relative ratio ratio-16x9 rounded-3 shadow-lg overflow-hidden bg-light d-flex align-items-center justify-content-center">
                    <h3 class="text-muted">🎥 Coming Soon</h3>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- FAQ Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                 </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <!-- Using Wegovy FAQs -->
                        <h4 class="mb-4">Using Wegovy</h4>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne">
                                    How do I take Wegovy?
                                </button>
                            </h5>
                            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Wegovy is administered as a once-weekly subcutaneous injection. Your healthcare provider
                                        will train you on proper injection technique, typically administered in your thigh,
                                        abdomen, or upper arm area using the pre-filled pen.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">
                                    What are the typical side effects?
                                </button>
                            </h5>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Most common side effects include nausea, diarrhea, vomiting, constipation, and reduced appetite. These gastrointestinal effects usually diminish as your body adapts to the treatment over time.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">
                                    When will I notice weight loss results?
                                </button>
                            </h5>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Many patients experience initial weight loss within 2-4 weeks, with substantial
                                        results becoming apparent after 12-16 weeks of consistent treatment following the prescribed dosing schedule.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Mounjaro FAQs -->
                        <h4 class="mb-4 mt-5">Wegovy vs Mounjaro</h4>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour">
                                    How does Wegovy differ from Mounjaro?
                                </button>
                            </h5>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Wegovy contains semaglutide and specifically targets GLP-1 receptors, while Mounjaro contains
                                        tirzepatide and activates both GLP-1 and GIP receptors. Wegovy has a longer track record with proven long-term safety and efficacy data.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive">
                                    Can I transition from Mounjaro to Wegovy?
                                </button>
                            </h5>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Yes, switching between weight loss medications is possible under proper medical supervision. Your healthcare
                                        provider will create a safe transition plan and monitor your progress throughout the changeover period.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSix">
                                    How do I choose between Wegovy and Mounjaro?
                                </button>
                            </h5>
                            <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>The optimal choice between Wegovy and Mounjaro depends on your unique medical history,
                                        weight loss objectives, and individual response to treatment. Schedule a consultation with our medical team to
                                        determine which option aligns best with your needs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 text-white">
        <div class="container py-4">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="display-5 fw-bold mb-4">Ready to Begin Your Wegovy Weight Loss Journey?</h2>
                    <p class="lead mb-4">Take the first step towards lasting weight management with our proven Wegovy
                        treatment program.</p>
                    <a href="{{ route('consultation.index') }}" class="btn btn-light btn-lg px-4 me-2" style="background-color: #53C0CA; text-decoration:none;">Book Consultation</a>
                 </div>
            </div>
        </div>
    </section>

@endsection
