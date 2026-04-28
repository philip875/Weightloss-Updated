@extends('layouts.ecommerce')
@section('page_title', 'Customer Reviews')
@section('content')

<!-- Hero Section with Reviews Overview -->
<section class="review-hero-section py-5" style="background: linear-gradient(135deg, #7fcdcd 0%, #7fcdcd 100%);">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-5"
                style="background-image: url('{{ asset('front-end/assets/imgs/page/weightloss p/weightlos-bg-image.png') }}');">
                <h1 class="display-4 fw-bold text-dark mb-4">MyWeight Loss Stories</h1>
                <p class="lead text-dark mb-4">
                    Every journey is unique, but the goal is the same—living healthier, happier, and
                    more confident lives. Discover real stories from people who turned their goals into lasting results.
                </p>
                <a href="#eligibility" class="btn btn-primary btn-lg px-4 py-3 mt-4 mb-2"
                    style="text-decoration: none;">
                    Check your eligibility
                </a>
                <div class="row g-4 p-5 mt-5">
                    <!-- Left Image -->
                    <div class="col-md-6">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weghtloss-avatar.png') }}"
                            alt="Left Image" class="img-fluid ">
                    </div>

                    <!-- Right Image -->
                    <div class="col-md-6">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Vector 37.png') }}"
                            alt="Right Image" class="img-fluid ">
                    </div>
                </div>

            </div>
            <div class="col-lg-7">
                <div class="row g-4">
                    <!-- Success Story Cards -->
                    <div class="col-md-6 position-relative" style="background-image: url('{{ asset('front-end/assets/imgs/page/weightloss p/Group 23.png') }}');
                    background-size: cover;
                    background-position: center;
                    min-height: 300px;
                    border-radius: 1rem;
                    overflow: hidden;">

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-transparent h-100">
                            <div class="card-body p-3 position-absolute" style="bottom: 10px; right: 10px;">
                                <span class="d-inline-flex align-items-center justify-content-center" style="background-color: #53C0CA;
                               color: #000;
                                font-size: 1.1rem;
                            min-width: 100px;
                               border-radius:7px;
                               padding: 10px 10px;
                               height: 45px;
                               cursor: default;
                               margin-right: -20px;
                               box-shadow: 0 4px 8px rgba(0,0,0,0.15);">
                                    <i class="fa-solid fa-angle-down"
                                        style="color:#fff; font-size:1.2rem; margin-right:5px;"></i>
                                    15kg in 4 months
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 position-relative" style="background-image: url('{{ asset('front-end/assets/imgs/page/weightloss p/Group 26.png') }}');
                    background-size: cover;
                    background-position: center;
                    min-height: 300px;
                    border-radius: 1rem;
                    overflow: hidden;">

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-transparent h-100">
                            <div class="card-body p-3 position-absolute" style="bottom: 10px; right: 10px;">
                                <span class="d-inline-flex align-items-center justify-content-center" style="background-color: #53C0CA;
                               color: #000;
                                font-size: 1.1rem;
                            min-width: 100px;
                               border-radius:7px;
                               padding: 10px 10px;
                               height: 45px;
                               cursor: default;
                               margin-right: -20px;
                               box-shadow: 0 4px 8px rgba(0,0,0,0.15);">
                                    <i class="fa-solid fa-angle-down"
                                        style="color:#fff; font-size:1.2rem; margin-right:5px;"></i>
                                   3kg in 4 months
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 position-relative" style="background-image: url('{{ asset('front-end/assets/imgs/page/weightloss p/Group 24.png') }}');
                    background-size: cover;
                    background-position: center;
                    min-height: 300px;
                    border-radius: 1rem;
                    overflow: hidden;">

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-transparent h-100">
                            <div class="card-body p-3 position-absolute" style="bottom: 10px; right: 10px;">
                                <span class="d-inline-flex align-items-center justify-content-center" style="background-color: #53C0CA;
                               color: #000;
                                font-size: 1.1rem;
                            min-width: 100px;
                               border-radius:7px;
                               padding: 10px 10px;
                               height: 45px;
                               cursor: default;
                               margin-right: -20px;
                               box-shadow: 0 4px 8px rgba(0,0,0,0.15);">
                                    <i class="fa-solid fa-angle-down"
                                        style="color:#fff; font-size:1.2rem; margin-right:5px;"></i>
                                   2kg in 2 months
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 position-relative" style="background-image: url('{{ asset('front-end/assets/imgs/page/weightloss p/Group 25.png') }}');
                    background-size: cover;
                    background-position: center;
                    min-height: 300px;
                    border-radius: 1rem;
                    overflow: hidden;">

                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-transparent h-100">
                            <div class="card-body p-3 position-absolute" style="bottom: 10px; right: 10px;">
                                <span class="d-inline-flex align-items-center justify-content-center" style="background-color: #53C0CA;
                               color: #000;
                                font-size: 1.1rem;
                            min-width: 100px;
                               border-radius:7px;
                               padding: 10px 10px;
                               height: 45px;
                               cursor: default;
                               margin-right: -20px;
                               box-shadow: 0 4px 8px rgba(0,0,0,0.15);">
                                    <i class="fa-solid fa-angle-down"
                                        style="color:#fff; font-size:1.2rem; margin-right:5px;"></i>
                                  4kg in 3 months
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Customer Reviews Section -->
<div class="container-fluid" style="background: #f8f9fa; padding: 60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <!-- Main Heading -->
                <div class="text-center mb-5">
                    <h2
                        style="color:#263238 !important; font-weight: 700; font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 2rem; line-height: 1.2;">
                        Losing weight is only the first step.
                    </h2>
                    <p>Get to know our patients</p>
                </div>

                <!-- Review 1 -->
                <div class="row mb-4 align-items-stretch">
                    <!-- Left Side: Image -->
                    <div class="col-lg-6 col-12 p-0">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/testimonials-1.png') }}" alt="Francesca"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; border-top-left-radius: 20px; border-bottom-left-radius: 20px;">
                    </div>
                    <!-- Right Side: Text -->
                    <div class="col-lg-6 col-12 p-4"
                        style="background: #F8F9FA; border-top-right-radius: 20px; border-bottom-right-radius: 20px;">

                        <div
                            style="display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 15px;">
                            <span style="
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 30px;
            line-height: 144%;
            letter-spacing: 0;
        ">
                                <i class="fas fa-circle-arrow-down" ></i>  4kg
                            </span>

                            <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin: 0;">
                               Freya
                            </h4>
                        </div>

                        <p style="color: #2c3e50; font-size: 1rem; line-height: 1.6; font-style: italic;">
                           "Weight Loss Centre kept me going and always cheered me on.They made a plan that was just right for me."
                        </p>

                        <!-- Read More Story link -->
                        <a href="#" style="color: #00000080; text-decoration: none; font-weight: 600; font-size: 1rem;">
                            Read More Story >
                        </a>
                    </div>

                </div>

                <!-- Review 2 -->
                <div class="row mb-4 align-items-stretch flex-lg-row-reverse">
                    <!-- Right Side: Image -->
                    <div class="col-lg-6 col-12 p-0">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/review-2.png') }}" alt="Amelia"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
                    </div>
                    <!-- Left Side: Text -->
                    <div class="col-lg-6 col-12 p-4"
                        style="background: #F8F9FA;  border-top-right-radius: 20px; border-bottom-right-radius: 20px;">

                        <div
                            style="display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 15px;">
                            <span style="
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 30px;
            line-height: 144%;
            letter-spacing: 0;
        ">
                                <i class="fas fa-circle-arrow-down" ></i>  15kg
                            </span>

                            <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin: 0;">
                                Amelia
                            </h4>
                        </div>

                        <p style="color: #2c3e50; font-size: 1rem; line-height: 1.6; font-style: italic;">
                           “I am really pleased with my results, team is really nice and friendly, and are always there to answer my queries.”
                        </p>

                        <!-- Read More Story link -->
                        <a href="#" style="color: #00000080; text-decoration: none; font-weight: 600; font-size: 1rem;">
                            Read More Story >
                        </a>
                    </div>
                </div>

            </div>
        </div>
        {{-- review row-2 --}}
           <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <!-- Review 1 -->
                <div class="row mb-4 align-items-stretch">
                    <!-- Left Side: Image -->
                    <div class="col-lg-6 col-12 p-0">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/testimonials-3.png') }}" alt="Francesca"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; border-top-left-radius: 20px; border-bottom-left-radius: 20px;">
                    </div>
                    <!-- Right Side: Text -->
                    <div class="col-lg-6 col-12 p-4"
                        style="background: #F8F9FA;  border-top-right-radius: 20px; border-bottom-right-radius: 20px;">

                        <div
                            style="display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 15px;">
                            <span style="
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 30px;
            line-height: 144%;
            letter-spacing: 0;
        ">
                                 <i class="fas fa-circle-arrow-down" ></i>  3kg
                            </span>

                            <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin: 0;">
                              Margaret
                            </h4>
                        </div>

                        <p style="color: #2c3e50; font-size: 1rem; line-height: 1.6; font-style: italic;">
                           “They made it easier for me to stay motivated and build better habits. They listened, created a plan for me, and were always there with support."
                        </p>

                        <!-- Read More Story link -->
                        <a href="#" style="color: #00000080; text-decoration: none; font-weight: 600; font-size: 1rem;">
                            Read More Story >
                        </a>
                    </div>

                </div>

                <!-- Review 2 -->
                <div class="row mb-4 align-items-stretch flex-lg-row-reverse">
                    <!-- Right Side: Image -->
                    <div class="col-lg-6 col-12 p-0">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/testimonials-4.png.png') }}" alt="Amelia"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
                    </div>
                    <!-- Left Side: Text -->
                    <div class="col-lg-6 col-12 p-4"
                        style="background:#F8F9FA; border-top-right-radius: 20px; border-bottom-right-radius: 20px;">

                        <div
                            style="display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 15px;">
                            <span style="
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 30px;
            line-height: 144%;
            letter-spacing: 0;
        ">
                                 <i class="fas fa-circle-arrow-down" ></i>  2kg
                            </span>

                            <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin: 0;">
                                Jessica
                            </h4>
                        </div>

                        <p style="color: #2c3e50; font-size: 1rem; line-height: 1.6; font-style: italic;">
                          “Weight Loss Centre has helped me find motivation and empowered me to make new positive lifestyle changes. Their professionals took the time to understand my needs, customized a program specifically for me, and constantly offered support throughout.”
                        </p>

                        <!-- Read More Story link -->
                        <a href="#" style="color: #00000080; text-decoration: none; font-weight: 600; font-size: 1rem;">
                            Read More Story >
                        </a>
                    </div>
                </div>
            </div>
                            <div style="  padding: 20px; border-radius: 15px; margin-bottom: 1rem; text-align: center;">
    <a href="{{ url('/') }}#bmi-calculator"
       class="btn btn-primary btn-lg consultation-cta-btn"
       style="background: #53C0CA; border: none; padding: 12px 53px; font-weight: 600; text-decoration: none; border-radius: 0px; font-size: clamp(1rem, 2.5vw, 1.1rem); transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(83, 192, 202, 0.3); color: white; display: inline-block;">
        Check your eligibility
    </a>
    <span style="display: block; margin-top: 10px; color: #133F26; font-size: 14px; font-weight: 500;">
 Lose weight in 25 days or get your money back</div>
        </div>
    </div>
</div>
  <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <!-- Main Heading -->
                <div class="text-center mb-5">
                    <h2
                        style="color: #53C0CA !important; !important; font-weight: 700; font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 2rem; line-height: 1.2;">
                        How long until I see results?
                    </h2>
                </div>


                <!-- Timeline Cards -->
                <div class="row justify-content-center mb-5">

                    <!-- Timeline 1 -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="timeline-card"
                            style="position: relative; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 300px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white;">

                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weightloss image 7 1.png') }}"
                                alt="Today - 1 Month" loading="lazy"
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;">

                            <div
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.3); z-index: 1;">
                            </div>
                            <div style="padding: 20px; z-index: 2;">
                                <h5 style="margin-bottom: 10px; color: white !important;">Today - 1 Month</h5>
                                <ul
                                    style="margin-top: 10px; padding-left: 18px; color: white; list-style-type: disc; font-size: 0.9rem; line-height: 1.4;">
                                    <li style="color: white;">Start to experience steady weight loss</li>
                                    <li style="color: white;">Over 92% of members see results in the first month</li>
                                    <li style="color: white;">25% of members notice results in the first week</li>
                                </ul>
                            </div>



                        </div>
                    </div>

                    <!-- Timeline 2 -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="timeline-card"
                            style="position: relative; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 300px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white;">

                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weightloss image 8 1.png') }}"
                                alt="Month 2 - 4" loading="lazy"
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;">

                            <div
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.3); z-index: 1;">
                            </div>
                            <div style="padding: 20px; z-index: 2;">
                                <h5 style="margin-bottom: 10px; font-weight: 600; color: white !important;">Month 5+
                                </h5>
                                <ul
                                    style="margin-top: 10px; padding-left: 18px; color: white; list-style-type: disc; font-size: 0.9rem; line-height: 1.4;">
                                    <li style="color: white;">Lose up to 10% of your body weight³</li>
                                    <li style="color: white;">90% of members feel positive about their weight loss
                                        journey</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                    <!-- Timeline 3 -->
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="timeline-card"
                            style="position: relative; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); height: 300px; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white;">

                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weightloss image 9 1.png') }}"
                                alt="Month 5+" loading="lazy"
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;">

                            <div
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.3); z-index: 1;">
                            </div>

                            <div style="padding: 20px; z-index: 2;">
                                <h5 style="margin-bottom: 10px; font-weight: 600; color: white !important;">Month 5+
                                </h5>
                                <ul
                                    style="margin-top: 10px; padding-left: 18px; color: white; list-style-type: disc; font-size: 0.9rem; line-height: 1.4;">
                                    <li style="color: white;">Lose up to 20% of your body weight</li>
                                    <li style="color: white;">Gain the tools to keep the weight off for good</li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>



                <!-- Call to Action Button -->
                <div class="text-center">
                    <a href="{{ route('consultation.index') }}"
                        style="background: #53C0CA; color: white; padding: 15px 35px; border-radius: 50px; font-size: 1.1rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(83, 192, 202, 0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 12px 35px rgba(83, 192, 202, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(83, 192, 202, 0.3)';">
                        Get Started Now
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="margin-left: 8px;">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none" />
                            <path d="M10 8l4 4-4 4" stroke="currentColor" stroke-width="2" fill="none"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

            </div>
        </div>
    </div>
<section class="cta-section my-5"
   >
    <div class="container"  style="background: linear-gradient(to right, #53C0CA, #B2E1E4); border-radius: 20px; overflow: hidden;"
>
        <div class="row align-items-stretch g-0" style="min-height: 200px;" >

            <!-- Left Side: Text -->
            <div class="col-md-6 p-5 d-flex flex-column justify-content-center">
                <h2 style="color: #fff !important; font-weight: 700; font-size: 2rem; line-height: 1.4;">
                    Ready to create your<br> own Weightloss story?
                </h2>
              <!-- Call to Action Button -->
                <div class="text-center">
                    <a href="{{ route('consultation.index') }}"
                        style="background: white; color: 53C0CA; padding: 15px 35px; border-radius: 50px; font-size: 1.1rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(83, 192, 202, 0.3);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 12px 35px rgba(83, 192, 202, 0.4)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(83, 192, 202, 0.3)';">
                        Get Started Now
                    </a>
                </div>
            </div>

            <!-- Right Side: Illustration -->
<div class="col-md-6 p-0 position-relative"
     style="
         background: url('{{ asset('front-end/assets/imgs/page/weightloss p/yoga.png') }}') center/contain no-repeat;
     ">

</div>


        </div>
    </div>
</section>


@endsection

@push('styles')
<style>
    .review-hero-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
    }

    .reviews-section .row:not(:last-child) {
        margin-bottom: 4rem;
    }

    .badge {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }

    @media (max-width: 768px) {
        .display-4 {
            font-size: 2.5rem;
        }

        .display-5 {
            font-size: 2rem;
        }

        .display-6 {
            font-size: 1.75rem;
        }

        .reviews-section .row:not(:last-child) {
            margin-bottom: 2rem;
        }

        .pe-lg-4,
        .ps-lg-4 {
            padding: 0 !important;
        }

        .order-lg-1,
        .order-lg-2 {
            order: unset !important;
        }

        .col-lg-6 img {
            margin-bottom: 2rem;
        }
    }

    @media (max-width: 576px) {
        .btn-lg {
            padding: 0.75rem 2rem;
            font-size: 1rem;
        }

        .px-5 {
            padding-left: 2rem !important;
            padding-right: 2rem !important;
        }

        .py-3 {
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all cards and sections
    document.querySelectorAll('.card, .reviews-section .row').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
</script>
@endpush
