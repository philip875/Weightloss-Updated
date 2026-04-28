@extends('layouts.ecommerce')
@section('page_title', 'About Us')
@section('content')
<section class="about-section py-5">
    <div class="container">

        <!-- About Intro -->
        <div class="text-center mb-5">
            <h1 class="mb-3 page-heading">ABOUT US</h1>
            <div class="gradient-line-wrapper p-4">
                <div class="custom-gradient-line mx-auto"></div>
              </div>
            <p>We’re a UK-based weight loss service, here to offer safe and reliable support for anyone looking to manage their weight properly. Our service is built around your BMI, using clinically approved treatments that are tailored to what your body needs. Everything’s done online and delivered to your address, with access to trusted medication prescribed by UK-registered professionals. It’s all about making weight management simple, private, and something you can feel confident about.
            </p>
        </div>
        <!-- Core Values Card -->
        <div class="bg-teal p-4 rounded-4 text-white">
            <h2 class="text-center mb-4">CORE VALUES</h2>

            <div class="row gy-4">
                <!-- Left Column -->
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-4">
                        <img src="{{ asset('front-end/assets/imgs/page/quality.png') }}" alt="Quality" class="me-3 icon-img">
                        <div>
                            <h5 class="fw-bold text-uppercase text-dark">QUALITY</h5>
                            <p>Our weight loss pharmacists work efficiently with the sole purpose of maintaining quality for every customer. We use clinically formulated supplements, dietitian-approved plans, and MHRA-compliant products to ensure that everything you get meets pharmaceutical-grade standards.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <img src="{{ asset('front-end/assets/imgs/page/performance.png') }}" alt="Performance" class="me-3 icon-img">
                        <div>
                            <h5 class="fw-bold text-uppercase text-dark">PERFORMANCE</h5>
                            <p> The programme and the solutions are clinically proven and compliant with medical and pharmaceutical standards. Our weight loss programmes are driven by evidence-based outcomes—real fat loss, lean muscle retention, and metabolic support using active, bioavailable ingredients                                .
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                    <div class="d-flex align-items-start mb-4">
                        <img src="{{ asset('front-end/assets/imgs/page/commitment.png') }}" alt="Commitment" class="me-3 icon-img">
                        <div>
                            <h5 class="fw-bold text-uppercase text-dark">COMMITMENT</h5>
                            <p>We assure you that we do the same whatever we say—no miscommunication or miscommitments. At every milestone, you’ll have ongoing support from qualified nutritionists and pharmacists, with one-to-one guidance, progress tracking, and personal adjustments.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <img src="{{ asset('front-end/assets/imgs/page/safety.png') }}" alt="Safety" class="me-3 icon-img">
                        <div>
                            <h5 class="fw-bold text-uppercase text-dark">SAFETY</h5>
                            <p>All the products and the medicines you get—we believe you receive with product safety ensured. We prioritise pharmacovigilance, proper dosing, and full transparency. No shady substances—just safe, regulated formulas monitored by registered healthcare professionals.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quote Box -->
            <div class="bg-white text-dark text-center p-4 rounded mt-5">
                <p class="mb-1 fw-medium">
                    “Take care of your body. It’s the only place you have to live.”
                </p>
                <p class="mb-0 fw-bold">– Jim Rohn, Entrepreneur</p>
            </div>
        </div>
    </div>
</section>
<div class="gradient-line-wrapper p-4" style="background-color: #FFFFFF;">
    <div class="custom-gradient-line mx-auto"></div>
  </div>
<!-- Vision & Mission Section -->
<section class="vision-mission-section ">
    <div class="container vission-mission-container">

        <!-- VISION Row -->
        <div class="row align-items-center mb-5 position-relative">
            <h1 class="vision-mission-title left">VISION</h1>
            <div class="col-12 d-flex justify-content-center justify-content-md-start">
                <div class="vision-mission-card card shadow w-100 w-md-auto" style="margin-right: 0;">
                    <div class="card-body d-flex align-items-center h-100">
                        <p class="mb-0">
                            Our vision is simple: a healthier future where people feel supported, informed, and confident in their choices. We want to change how weight management is done in the UK. No more confusion, no more one-size-fits-all advice—just straightforward, professional help that makes a real difference. We aim to be a trusted name in medical weight loss, known for doing things properly and putting people first.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- MISSION Row -->
        <div class="row align-items-center  position-relative">
            <h1 class="vision-mission-title right vision-heading " style="
    font-size: 8rem;">MISSION</h1>
            <div class="col-12 d-flex justify-content-center">
                <div class="vision-mission-card-left card shadow">
                    <div class="card-body d-flex align-items-center h-100">
                        <p class="mb-0">
                            In the UK, around 64% of adults are either overweight or living with obesity—and nearly a third fall into the obese category with a BMI of 30 or more. We know it’s not always easy to find safe, sensible support that works. That’s why we’re here.
                            Our mission is to offer real, clinically backed help with weight loss—no gimmicks, no guesswork at accessible and affordable prices. You can get all the weight loss medication on our website without any hassle and all that for less. Everything we do is focused on safety, quality, and support that fits around real life.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
