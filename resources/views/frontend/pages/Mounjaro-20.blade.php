@extends('layouts.ecommerce')
@section('page_title', 'Mounjaro Weight Loss Treatment - 20% Off')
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
                    <h1 class="display-5 fw-bold mb-4">GLP injections for weight loss</h1>
                    <ul class="list-unstyled mb-4">
                        <li class="mb-3 d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Myweightloss Centre members are 4.5x more likely to achieve significant
                                weight loss</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Average 20% weight loss in 12 months</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Available in 6 different strengths</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <span class="text-success me-2 fs-5">•</span>
                            <span class="fs-5">Starting from £148 per month</span>
                        </li>
                    </ul>
                    <a href="{{ route('consultation.index') }}" class="btn btn-lg px-4" style="background-color: #53C0CA; text-decoration:none;">Get Started</a>
                </div>
                <div class="col-lg-6 order-lg-2 order-1 text-center">
                    <img src="{{ asset('front-end/assets/imgs/page/weightloss p/own branding image.png') }}"
                        alt="Weight Loss Injection" class="img-fluid rounded-3 shadow-lg" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>

 <div class="container my-5">
    <div class="row align-items-start"> <!-- Changed from align-items-center to align-items-start -->
        <!-- Left Side: Image -->
        <div class="col-md-5 text-center position-sticky" style="top: 20px;"> <!-- Added sticky positioning -->
            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/mounjaro-pen.png') }}"
                 alt="Wegovy"
                 class="img-fluid rounded">
        </div>

        <div class="col-lg-7">
            <div class="pricing-card">
                <!-- Mounjaro Doses & Prices - Always Visible -->
                <div class="doses-prices-section">
                    <div class="section-header">
                        <h3>Mounjaro Doses & Prices</h3>
                    </div>
                    <div class="prices-content">
                        <div class="price-item">
                            <span class="dose-info">2.5mg</span>
                            <span class="price-info">£179.99</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">5mg</span>
                            <span class="price-info">£199.99</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">7.5mg</span>
                            <span class="price-info">£249.99</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">10mg</span>
                            <span class="price-info">£279.99</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">12.5mg</span>
                            <span class="price-info">£299.99</span>
                        </div>
                        <div class="price-item">
                            <span class="dose-info">15mg</span>
                            <span class="price-info">£309.99</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




    <!-- What is Mounjaro Section -->
    <section class="py-5 bg-white" id="learn-more">
        <div class="container py-lg-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">What is Mounjaro?</h2>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #46AAB7;"></div>
                </div>
            </div>
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <p class="lead fs-4">Mounjaro is a medication that encourages weight loss through the combined
                            action of the glucagon-like peptide-1 (GLP-1) and glucose-dependent insulinotropic polypeptide
                            (GIP) agonists.</p>
                        <p class="fs-5">These hormones work to reduce cravings, make you feel fuller for longer and
                            improve blood sugar levels while also aiding fat loss and preventing fat gain.</p>
                        <p class="fs-5">The active ingredient in Mounjaro, called tirzepatide, is the first dual GLP-1 and
                            GIP receptor agonist and, according to clinical trials, is the most effective weight loss
                            treatment currently available, with an average of 20.9% body weight loss.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/maounjaro.png') }}"
                            alt="Mounjaro Medication" class="img-fluid rounded-3 shadow-lg" style="max-height: 400px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How Mounjaro Works Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <h2 class="display-5 fw-bold mb-4">How Mounjaro works</h2>
                        <p class="lead fs-4">Our clinically proven treatment with Mounjaro targets the body's metabolic
                            patterns, helping patients lose weight and keep it off.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                                <div class="mb-3 fs-1">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                        style="background-color: #46AAB7; width: 60px; height: 60px;">
                                        <i class="fas fa-clock text-white"></i>
                                    </span>
                                </div>
                                <h5 class="fw-bold">Slows digestion</h5>
                                <p>Slows digestion and the time it takes to empty the stomach</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                                <div class="mb-3 fs-1">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                        style="background-color: #46AAB7; width: 60px; height: 60px;">
                                        <i class="fas fa-heart text-white"></i>
                                    </span>
                                </div>
                                <h5 class="fw-bold">Reduces appetite</h5>
                                <p>Reduces appetite and keeps you feeling fuller for longer</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                                <div class="mb-3 fs-1">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                        style="background-color: #46AAB7; width: 60px; height: 60px;">
                                        <i class="fas fa-leaf text-white"></i>
                                    </span>
                                </div>
                                <h5 class="fw-bold">Improves fat regulation</h5>
                                <p>Decreases sugar production in the liver, helping to improve fat regulation</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="bg-white p-4 rounded-3 shadow-sm h-100">
                                <div class="mb-3 fs-1">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                        style="background-color: #46AAB7; width: 60px; height: 60px;">
                                        <i class="fas fa-chart-line text-white"></i>
                                    </span>
                                </div>
                                <h5 class="fw-bold">Regulates blood sugar</h5>
                                <p>Regulates blood sugar levels and increases insulin efficiency</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What is Mounjaro Section -->
    <section class="py-5 bg-white" id="learn-more">
        <div class="container py-lg-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-5 fw-bold mb-3">What is Mounjaro?</h2>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                  </div>
            </div>
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <p class="lead fs-4">Mounjaro is a medication that encourages weight loss through the combined
                            action of the glucagon-like peptide-1 (GLP-1) and glucose-dependent insulinotropic polypeptide
                            (GIP) agonists.</p>
                        <p class="fs-5">These hormones work to reduce cravings, make you feel fuller for longer and
                            improve blood sugar levels while also aiding fat loss and preventing fat gain.</p>
                        <p class="fs-5">The active ingredient in Mounjaro, called tirzepatide, is the first dual GLP-1 and
                            GIP receptor agonist and, according to clinical trials, is the most effective weight loss
                            treatment currently available, with an average of 20.9% body weight loss.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/maounjaro.png') }}"
                            alt="Mounjaro Medication" class="img-fluid rounded-3 shadow-lg" style="max-height: 400px;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How Mounjaro Works Section -->
    <section class="py-5 bg-light">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <h2 class="display-5 fw-bold mb-4">How Mounjaro works</h2>
                        <p class="lead fs-4">Our clinically proven treatment with Mounjaro targets the body's metabolic
                            patterns, helping patients lose weight and keep it off.</p>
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
            <h5 class="fw-bold">Slows digestion</h5>
            <p>Slows digestion and the time it takes to empty the stomach</p>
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
            <h5 class="fw-bold">Reduces appetite</h5>
            <p>Reduces appetite and keeps you feeling fuller for longer</p>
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
            <h5 class="fw-bold">Improves fat regulation</h5>
            <p>Decreases sugar production in the liver, helping to improve fat regulation</p>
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
            <h5 class="fw-bold">Regulates blood sugar</h5>
            <p>Regulates blood sugar levels and increases insulin efficiency</p>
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
                    <h2 class="display-5 fw-bold mb-3">How much weight can I lose with Mounjaro?</h2>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                 </div>
            </div>
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div class="pe-lg-4">
                        <p class="lead fs-4">The weight loss outcomes experienced in clinical trials of Mounjaro are
                            impressive.</p>
                        <p class="fs-5">A 2022 study of over 2,500 people found that those using GLP-1/GIP treatment lost
                            up to 20.9% body weight after 72 weeks.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center bg-light p-3 rounded-3">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/gif charts/maunjaro chart anim.gif') }}"
                            alt="Mounjaro Clinical Trial Results" class="img-fluid rounded-3" style="max-height: 300px;">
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
                    <h2 class="display-5 fw-bold mb-3">Mounjaro vs Wegovy</h2>
                    <p class="lead fs-4">Compare the two leading weight loss treatments</p>
                    <div class="border-bottom border-3 mx-auto" style="width: 80px; border-color: #53C0CA;"></div>
                 </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="text-center bg-white p-3 rounded-3 shadow-sm">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/caomparison image weightloss.png') }}"
                            alt="Comparison Image - Weight Loss" class="img-fluid rounded-3" style="max-height: 500px;">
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
                <h2 class="display-5 fw-bold mb-3">Learn More About Mounjaro</h2>
                <p class="lead fs-4">Watch our comprehensive guide to weight loss treatment</p>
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
                        <!-- Using Mounjaro FAQs -->
                        <h4 class="mb-4">Using Mounjaro</h4>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne">
                                    How do I take Mounjaro?
                                </button>
                            </h5>
                            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Mounjaro is administered as a weekly subcutaneous injection. Your healthcare provider
                                        will show you how to properly inject the medication, typically in your thigh,
                                        abdomen, or upper arm.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">
                                    What are the common side effects?
                                </button>
                            </h5>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Common side effects include nausea, vomiting, diarrhea, and decreased appetite. These
                                        typically improve as your body adjusts to the medication.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">
                                    How long does it take to see results?
                                </button>
                            </h5>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Most patients begin to see weight loss within the first few weeks, with significant
                                        results typically visible after 3-6 months of consistent use.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Wegovy FAQs -->
                        <h4 class="mb-4 mt-5">Using Wegovy</h4>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour">
                                    How is Wegovy different from Mounjaro?
                                </button>
                            </h5>
                            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Wegovy contains semaglutide and targets only GLP-1 receptors, while Mounjaro contains
                                        tirzepatide and targets both GLP-1 and GIP receptors, potentially offering greater
                                        weight loss benefits.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive">
                                    Can I switch from Wegovy to Mounjaro?
                                </button>
                            </h5>
                            <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Yes, you can switch between medications under medical supervision. Your healthcare
                                        provider will guide you through the transition process and adjust dosing as needed.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-3 shadow-sm">
                            <h5 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed fs-5" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseSix">
                                    Which medication is right for me?
                                </button>
                            </h5>
                            <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>The choice between Mounjaro and Wegovy depends on your individual health profile,
                                        weight loss goals, and medical history. Consult with our healthcare team to
                                        determine the best option for you.</p>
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
                    <h2 class="display-5 fw-bold mb-4">Ready to Start Your Weight Loss Journey?</h2>
                    <p class="lead mb-4">Take the first step towards a healthier you with our proven weight loss
                        treatments.</p>
                    <a href="{{ route('consultation.index') }}" class="btn btn-light btn-lg px-4 me-2" style="background-color: #53C0CA; text-decoration:none;">Book Consultation</a>
                 </div>
            </div>
        </div>
    </section>

@endsection
