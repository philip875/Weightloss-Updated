@extends('layouts.ecommerce')
@section('content')
@include('frontend.product.component.offer')
   <section class="py-5 hero-weight-loss-section" style="background: linear-gradient(135deg,rgb(255, 255, 255) 0%,rgb(255, 255, 255) 100%); z-index: 1 !important; border-radius: 0 0 30px 30px; overflow: hidden;">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Column - Text Content -->
                <div class="mb-4 col-lg-6 col-md-12 mb-lg-0">
                    <div class="hero-content" style="background: #f8f9fa; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <h1 class="hero-title" style="color: #263238 !important; font-weight: 700; font-size: clamp(1.8rem, 3.5vw, 2.2rem); margin-bottom: 1rem; text-align: left; line-height: 1.3;">
                            Medically Approved Weight Loss Treatments Delivered to Your Door in 24 Hours
                        </h1>

                        <p  style="color: #666; font-size: clamp(1rem, 2vw, 18px); margin-bottom: 1.5rem; line-height: 1.5; text-align: left;">
                            Trusted by 10,000+ UK Patients
                        </p>

                        <div class="mb-4 star-rating d-flex align-items-center">
                            <div class="stars me-2">
                                <i class="fas fa-star" style="color: #53C0CA; font-size: 1.2rem;"></i>
                                <i class="fas fa-star" style="color: #53C0CA; font-size: 1.2rem;"></i>
                                <i class="fas fa-star" style="color: #53C0CA; font-size: 1.2rem;"></i>
                                <i class="fas fa-star" style="color: #53C0CA; font-size: 1.2rem;"></i>
                                <i class="fas fa-star-half-alt" style="color: #53C0CA; font-size: 1.2rem;"></i>
                            </div>
                            <span style="color: #666; font-size: 0.9rem; font-weight: 500;">4.5/5 Rating</span>
                        </div>

                        <div class="hero-features" style="margin-bottom: 2rem;">
                            <div class="mb-3 feature-item d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #53C0CA; font-size: 1.1rem;"></i>
                                <span style="color: #333; font-size: clamp(0.9rem, 2vw, 1rem);">Clinically backed treatments for up to 20% weight loss</span>
                            </div>
                            <div class="mb-3 feature-item d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #53C0CA; font-size: 1.1rem;"></i>
                                <span style="color: #333; font-size: clamp(0.9rem, 2vw, 1rem);">Keep the weight off with long-term strategies</span>
                            </div>
                            <div class="mb-3 feature-item d-flex align-items-center">
                                <i class="fas fa-check-circle me-3" style="color: #53C0CA; font-size: 1.1rem;"></i>
                                <span style="color: #333; font-size: clamp(0.9rem, 2vw, 1rem);">Peer-reviewed studies show significant results</span>
                            </div>
                        </div>

                       <div style="background: #53C0CA17; padding: 20px; border-radius: 15px; margin-bottom: 1rem; text-align: center;">
    <a href="{{ route('consultation.index') }}"
       class="btn btn-primary btn-lg consultation-cta-btn"
       style="background: #53C0CA; border: none; padding: 12px 53px; font-weight: 600; text-decoration: none; border-radius: 0px; font-size: clamp(1rem, 2.5vw, 1.1rem); transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(83, 192, 202, 0.3); color: white; display: inline-block;">
        Check your eligibility
    </a>
</div>


                        <div class="discount-offer" style="margin-top: 1.5rem; text-align: center;">
                            <p style="color: red; font-size: 0.9rem; font-weight: 500; margin: 0;">
                            <strong>Your Weight Loss Journey starts with a 100% Free Online Consultation / No Hidden Charge</strong>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Visual Elements -->
                <div class="col-lg-6 col-md-12">
                    <div class="hero-visual">
                        <!-- Main Image -->
                        <div class="mb-4 main-image-container" style="position: relative;">
    <img src="{{ asset('front-end/assets/imgs/page/weightloss p/prescriber.png') }}"
         alt="Weight Loss Consultation"
         class="img-fluid"
         style="width: 100%; height: auto; object-fit: cover; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
</div>


                      <!-- Bottom Images Row -->
<div class="p-2 row g-2">
    <div class="mb-2 col-6 col-md-6 col-sm-12 mb-md-0">
        <div class="bottom-image-container" >
            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Flow_21x-25fps.gif') }}"
                 alt="Medical Treatment"
                 class="img-fluid"
                 style="width: 100%; height: 100%; object-fit: fill; border-radius: 15px;">
        </div>
    </div>
    <div class="col-6 col-md-6 col-sm-12">
        <div class="bottom-image-container" >
            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weightloss image 2.png') }}"
                 alt="App Interface"
                 class="img-fluid"
                 style="width: 100%; height: 100%; object-fit: fill; border-radius: 15px;">
        </div>
    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
    </section>
<div class="container-fluid">

    <!-- Promotional Banner Section -->
    <section class="py-2 promotional-banner-section" style="background: linear-gradient(90deg, rgba(83, 192, 202, 0.228) 0%, rgba(83, 192, 202, 0.57) 100%);
 width: 100%; position: relative; z-index: 2;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="text-center col-lg-8 col-md-10 col-sm-12">
                    <!-- Main Heading -->
                    <h2
                        style="color: white !important; font-weight: 700; font-size: clamp(2rem, 4vw, 2.5rem); margin-bottom: 1rem; text-align: center;">
                       Save £30 Off Consultation on your First Order
                    </h2>

                    <!-- Promo Code Section -->
                    <div class="mb-2 promo-code-section"
                        style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 5px; margin-top:-10px;">
                        <span style="color: #333; font-size: clamp(1rem, 2.5vw, 1.2rem); font-weight: 500;">Use
                            Code</span>
                        <div
                            style="background: white; padding: 8px 20px; border-radius: 8px; display: inline-block; margin: 0 10px;">
                            <span
                                style="color: #53C0CA; font-weight: 700; font-size: clamp(1.1rem, 2.5vw, 1.3rem); font-family: 'Courier New', monospace;">MWLCN30</span>
                        </div>
                        <span style="color: #333; font-size: clamp(1rem, 2.5vw, 1.2rem); font-weight: 500;">at
                            checkout</span>
                    </div>

                    <!-- Call to Action Button -->
                    <div class="p-2 cta-section">
                        <a href="{{ route('consultation.index') }}"
                            style="background: #53C0CA; color: white; border: none; padding: 9px 50px; border-radius: 10px; font-size: clamp(1.1rem, 2.5vw, 1.3rem); font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(83, 192, 202, 0.3);">
                            Get Started Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Certification Badges Section -->
    <section class="py-4 certification-badges-section"
        style="background: #53C0CA; width: 100%; position: relative; z-index: 2;">
        <h2 style="color: #263238 !important;">Fully Regulated Service</h2>
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <!-- MHRA Certified Badge -->
                <div class="mb-3 col-lg-3 col-md-6 col-sm-12">
                    <div class="certification-badge"
                        style="background: white; border-radius: 15px; padding: 20px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 200px; display: flex; flex-direction: column; justify-content: center; transition: transform 0.3s ease;">
                        <div class="mb-2 badge-icon">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/image 77.png') }}"
                                alt="MHRA Logo"
                                style="width: 120px; height: 120px; object-fit: contain; margin: 0 auto;">
                        </div>
                        <div class="badge-subtitle" style="font-weight: 700; font-size: 1rem; color: #184363;">
                            MHRA Certified
                        </div>
                    </div>
                </div>

                <!-- GPhC Certified Badge -->
                <div class="mb-3 col-lg-3 col-md-6 col-sm-12">
                    <div class="certification-badge"
                        style="background: white; border-radius: 15px; padding: 20px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 200px; display: flex; flex-direction: column; justify-content: center; transition: transform 0.3s ease;">
                        <div class="mb-2 badge-icon">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/GPC.png') }}" alt="GPhC Logo"
                                style="width: 120px; height: 120px; object-fit: contain; margin: 0 auto;">
                        </div>
                        <div class="badge-subtitle" style="font-weight: 700; font-size: 1rem; color: #184363;">
                            GPhC Certified
                        </div>
                    </div>
                </div>

                <!-- DICE Healthcare Ltd Badge -->
                <div class="mb-3 col-lg-3 col-md-6 col-sm-12">
                    <div class="certification-badge"
                        style="background: white; border-radius: 15px; padding: 20px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 200px; display: flex; flex-direction: column; justify-content: center; transition: transform 0.3s ease;">
                        <div class="mb-2 badge-icon">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Dice.png') }}" alt="DICE Logo"
                                style="width: 120px; height: 120px; object-fit: contain; margin: 0 auto;">
                        </div>
                        <div class="badge-subtitle" style="font-weight: 700; font-size: 1rem; color: #184363;">
                            Premium Member of DICE
                        </div>
                    </div>
                </div>

                <!-- LegitScript Certified Badge -->
                <div class="mb-3 col-lg-3 col-md-6 col-sm-12">
                    <div class="certification-badge"
                        style="background: white; border-radius: 15px; padding: 20px; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.1); height: 200px; display: flex; flex-direction: column; justify-content: center; transition: transform 0.3s ease;">
                        <div class="mb-2 badge-icon">
                            <img  src="https://static.legitscript.com/seals/44548632.png"
                                alt="LegitScript Logo"
                                style="width: 120px; height: 120px; object-fit: contain; margin: 0 auto;">
                        </div>
                        <div class="badge-subtitle" style="font-weight: 700; font-size: 1rem; color: #184363;">
                            Certified by LegitScript
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- myweightlosscentre-Style Weight Loss Approach Section -->
    <section class="py-5 mt-5 weight-loss-approach-section"
        style="background:rgb(255, 255, 255); width: 100%; position: relative; z-index: 2;">
        <div class="container">
            <!-- Main Heading -->
            <div class="mb-5 row">
                <div class="text-center col-12">
                    <h1
                        style="color: #263238 !important; font-weight: 700; font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 1rem;">
                        Supporting Your Path to a Healthier You
                    </h1>
                    <p>
                        Weight Loss approach combines customized support with flexible lifestyle strategies to help
                        you<br> stay on track with your health goals for long-term success.

                    </p>
                </div>
            </div>

            <!-- Main Content Box -->
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="content-box"
                        style="background: #46AAB7; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                        <!-- Top Section: Lose weight with medication -->
                        <div class="mb-5 row align-items-center">
                            <div class="col-lg-8">
                                <h2
                                    style="color: #46AAB7; font-weight: 700; font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: 1rem;">
                                    Lose Weight with a Customized Plan
                                </h2>
                                <p style="color: #133F26; font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.5rem;">
                                    Our weight management programs follow a practical, experience-based approach that
                                    focuses on healthy, lasting changes designed to fit naturally into your daily life.
                                </p>
                                <ul style="list-style: none; padding: 0; margin-bottom: 1.5rem;">
                                    <li
                                        style="display: flex; align-items: center; margin-bottom: 0.75rem; color: #666; font-size: 1.1rem;">
                                        <span style="color: #133F26; font-weight: bold; margin-right: 10px;">✓</span>
                                        <p style="color: #133F26;">Plans that allow you to progress at your own pace</p>
                                    </li>
                                    <li
                                        style="display: flex; align-items: center; margin-bottom: 0.75rem; color: #666; font-size: 1.1rem;">
                                        <span style="color: #133F26; font-weight: bold; margin-right: 10px;">✓</span>
                                        <p style="color: #133F26;">Flexible options so you can adapt as needed</p>
                                    </li>
                                    <li
                                        style="display: flex; align-items: center; margin-bottom: 0.75rem; color: #666; font-size: 1.1rem;">
                                        <span style="color: #133F26; font-weight: bold; margin-right: 10px;">✓</span>
                                        <p style="color: #133F26;">Professional and private consultations</p>
                                    </li>
                                </ul>
                                <div class="dropdown-container" style="margin-bottom: 1.5rem; position: relative;">
                                    <div class="dropdown-header"
                                        style="background: #f5f5f5; border-radius: 10px; padding: 15px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; flex-wrap: wrap;"
                                        onclick="toggleDropdown()">

                                        <span
                                            style="color: #666; font-size: 1rem; flex: 1; min-width: 200px; white-space: normal;">
                                            Wondering what the treatments are called?
                                        </span>

                                        <span id="dropdown-arrow"
                                            style="color: #46AAB7; font-size: 1.2rem; transition: transform 0.3s ease; margin-left: 10px;">
                                            ▼
                                        </span>
                                    </div>

                                    <div id="dropdown-content" class="dropdown-content"
                                        style="display: none; background: white; border: 1px solid #e0e0e0; border-radius: 10px; margin-top: 5px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); position: absolute; top: 100%; left: 0; right: 0; z-index: 1000;">
                                        <h4
                                            style="color: #46AAB7; font-weight: 600; margin-bottom: 15px; font-size: 1.1rem;">
                                            Available Weight Loss Medications:</h4>
                                        <div class="medication-list">
                                            <div class="medication-item"
                                                style="display: flex; align-items: center; margin-bottom: 12px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                                <span
                                                    style="color: #46AAB7; font-weight: bold; margin-right: 10px;">•</span>
                                                <div>
                                                    <strong style="color: #333; font-size: 1rem;">Wegovy
                                                        (Semaglutide)</strong>
                                                    <p style="color: #666; font-size: 0.9rem; margin: 5px 0 0 0;">Weekly
                                                        injection for weight management</p>
                                                </div>
                                            </div>
                                            <div class="medication-item"
                                                style="display: flex; align-items: center; margin-bottom: 12px; padding: 10px; background: #f8f9fa; border-radius: 8px;">
                                                <span
                                                    style="color: #46AAB7; font-weight: bold; margin-right: 10px;">•</span>
                                                <div>
                                                    <strong style="color: #333; font-size: 1rem;">Mounjaro
                                                        (Tirzepatide)</strong>
                                                    <p style="color: #666; font-size: 0.9rem; margin: 5px 0 0 0;">Weekly
                                                        injection that can support weight loss</p>
                                                </div>
                                            </div>
                                        </div>
                                        <p
                                            style="color: #666; font-size: 0.9rem; margin-top: 15px; font-style: italic;">
                                            * All medications are prescribed by qualified healthcare professionals after
                                            a thorough assessment of your health and suitability.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center col-lg-4" style="padding: 0;">
                                <div
                                    style="background: #e8f5e8; border-radius: 15px; display: inline-block; width: 100%; height: 100%;">
                                    <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weightloss image 3.png') }}"
                                        alt="Weight Loss Medication"
                                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                                </div>
                            </div>

                        </div>

                        <!-- Divider -->
                        <hr style="border: 1px solid #e0e0e0; margin: 40px 0;">

                        <!-- Bottom Section: Keep it off with My Weightloss Centre -->
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h2
                                    style="color: #263238 !important; font-weight: 700; font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: 1rem;">
                                    Keep it Off with My Weight Loss Centre
                                </h2>
                                <p style="color: #133F26; font-size: 1.1rem; line-height: 1.6; margin-bottom: 1.5rem;">
                                    We combine the right balance of nutrition, movement, and guidance, personalizing
                                    your plan with ongoing one-to-one coaching.
                                </p>
                                <ul style="list-style: none; padding: 0; margin-bottom: 1.5rem;">
                                    <li
                                        style="display: flex; align-items: center; margin-bottom: 0.75rem; color: #133F26; font-size: 1.1rem;">
                                        <span style="color: #46AAB7; font-weight: bold; margin-right: 10px;">✓</span>
                                        Set achievable weekly targets and record your journey
                                    </li>
                                    <li
                                        style="display: flex; align-items: center; margin-bottom: 0.75rem; color: #133F26; font-size: 1.1rem;">
                                        <span style="color: #46AAB7; font-weight: bold; margin-right: 10px;">✓</span>
                                        Receive encouragement from a dedicated health coach
                                    </li>
                                    <li
                                        style="display: flex; align-items: center; margin-bottom: 0.75rem; color: #133F26; font-size: 1.1rem;">
                                        <span style="color: #46AAB7; font-weight: bold; margin-right: 10px;">✓</span>
                                        Programs designed by qualified nutritionists and fitness experts to help you
                                        stay on track
                                    </li>
                                </ul>
                            </div>
                            <div class="text-center col-lg-4" style="padding: 0;">
                                <div
                                    style="background: #f8f9fa; border-radius: 15px; display: inline-block; width: 100%; height: 100%;">
                                    <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weightloss image 4.png') }}"
                                        alt="Mobile App Interface"
                                        style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>

            <!-- Call to Action Button -->
            <div class="mt-5 row">
                <div class="text-center col-12">
                    <a href="{{ route('consultation.index') }}"
                        style="background: #53C0CA; color: white; border: none; padding: 15px 40px; border-radius: 10px; font-size: 1.2rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(83, 192, 202, 0.3);">
                        Check your eligibility
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Weight Loss Results & BMI Calculator Section -->
    <div class="p-0 container-fluid">
        <!-- Top Section: Two Columns -->
      <div class="row g-0 align-items-stretch weight-section">
    <!-- Left Column -->
    <div class="order-1 col-lg-6 position-relative weight-left">
        <div class="weight-text">
            <!-- Top Text -->
            <div class="mb-2 top-text d-flex justify-content-lg-start justify-content-center align-items-center mb-lg-3">
                <h4 class="promot-heading">
                    My Weight Loss patients lose <br> an average of
                </h4>
            </div>

            <!-- Arrow + Percentage -->
            <div class="mb-2 percentage d-flex justify-content-lg-start justify-content-center align-items-center mb-lg-3">
                <i class="fas fa-circle-arrow-down arrow-icon"></i>
                <span class="percentage-value">15% - 22%</span>
            </div>

            <!-- Subheading -->
            <div class="mb-2 subheading d-flex justify-content-lg-start justify-content-center align-items-center mb-lg-3">
                <h2>Body weight in 1 <br> year</h2>
            </div>

            <!-- Bottom Text -->
            <div class="gap-3 mb-2 bottom-text d-flex justify-content-lg-start justify-content-center align-items-center mb-lg-3">
                <p>through personalised support and healthy <br> lifestyle adjustments.</p>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="order-2 col-lg-6 d-flex align-items-center weight-right">
        <div class="weight-calculator w-100">
            <h3 class="calculator-title">
                Type below to input your start weight
            </h3>

            <div class="mb-3 current-weight-display">
                <span id="current-weight" class="weight-value">176</span>
                <span class="weight-unit">Ibs</span>
            </div>

            <div class="mb-4 weight-gauge">
                <div class="semi-circle-gauge">
                    <svg width="300" height="150">
                        <path d="M 50 150 A 100 100 0 0 1 250 150" class="gauge-bg" />
                        <path id="progress-arc" d="M 50 150 A 100 100 0 0 1 250 150" class="gauge-progress" />
                    </svg>

                    <div id="slider-handle" class="slider-handle"></div>

                    <div class="weight-input-box">
                        <input type="text" id="weight-input" placeholder="See results here.." class="weight-input">
                    </div>
                </div>
            </div>

            <div class="mb-4 result-display">
                <p class="result-text">
                    In one year patients at this start weight will be:
                </p>
                <div id="result-weight" class="result-weight">136 lbs</div>
            </div>

            <div class="discover-btn-wrapper">
                <a href="{{ route('consultation.index') }}" class="discover-btn">
                    Discover your options
                </a>
            </div>
        </div>
    </div>
</div>

    </div>

    <section style="padding: 50px 0; background: white;">
        <div class="container">
            <h2 style="text-align: center; font-weight: 700; color: #263238 !important; margin-bottom: 40px;">
                It’s Time for a New Approach to Weight
            </h2>

            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6">
                    <div class="approach-card">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Group 22.png') }}"
                            class="approach-icon" alt="icon">
                        <span class="discount-text">33.7% </span>
                        <p><strong>of people</strong> say they have<br> been simply advised to<br> <strong>“eat
                                less”</strong></p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-md-6">
                    <div class="approach-card">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Group 22.png') }}"
                            class="approach-icon" alt="icon">
                        <span class="discount-text">48.2% </span>
                        <p>of people report being told to <strong>“move more.”</strong></p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-md-6">
                    <div class="approach-card">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Group 22.png') }}"
                            class="approach-icon" alt="icon">
                        <span class="discount-text">56.4% </span>
                        <p>of people feel like they are<br> responsible for their health, but don't know how.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="col-md-6">
                    <div class="approach-card">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/Group 22.png') }}"
                            class="approach-icon" alt="icon">
                        <span class="discount-text">39.1% </span>
                        <p>of people have shared that<br> conversations about weight<br> left them feeling discouraged.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
 <!-- BMI Calculator Section -->
<div class="p-0 mt-4 container-fluid" style="background: #53C0CA; width: 100%; position: relative; z-index: 2; overflow: hidden; height: 70vh !important;" id="bmi-calculator">
    <div class="row g-0 h-100"> <!-- Added h-100 to fill container height -->

<!-- Left Column: BMI Calculator -->
<div class="col-md-8 col-12 h-100" style="background: #DDF2F4; padding: 15px; position: relative; z-index: 3; display: flex; align-items: center; justify-content: center; border-top-right-radius: 100px; border-bottom-right-radius: 100px; overflow: auto;">
    <div class="bmi-calculator" style="background: white; border-radius: 15px; padding: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); width: 90%; max-width: 500px; min-width: 300px; max-height: 90%; overflow: auto;">

        <h3 style="color: #333; font-weight: 600; margin-bottom: 1rem; font-size: 1.3rem;">
            Find out what your BMI indicates
        </h3>

        <!-- Unit Switch -->
        <div style="margin-bottom: 1rem;">
            <label style="font-weight: 600; margin-right: 10px;">Units:</label>
            <select id="unitSelect" style="padding: 6px 10px; border: 1px solid #ddd; border-radius: 6px;">
                <option value="metric">Metric (kg / cm)</option>
                <option value="imperial">Imperial (lbs / ft)</option>
            </select>
        </div>

        <!-- Single Input Fields (dynamic) -->
        <div class="mb-2">
            <label id="heightLabel" style="color: #666; font-weight: 500; margin-bottom: 0.3rem; display: block; font-size: 0.9rem;">
                Height (cm)
            </label>
            <input type="number" id="heightInput" placeholder="Enter height in cm" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
            <small id="heightExample" style="display: block; color: #999; font-size: 0.8rem;">Example: 175 cm or 5.9 ft</small>
        </div>

        <div class="mb-2">
            <label id="weightLabel" style="color: #666; font-weight: 500; margin-bottom: 0.3rem; display: block; font-size: 0.9rem;">
                Weight (kg)
            </label>
            <input type="number" id="weightInput" placeholder="Enter weight in kg" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; font-size: 0.9rem;">
            <small id="weightExample" style="display: block; color: #999; font-size: 0.8rem;">Example: 80 kg or 176 lbs</small>
        </div>

        <!-- Calculate Button -->
        <button id="calculateBtn" style="background: #53C0CA; color: white; border: none; padding: 10px 20px; border-radius: 25px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; width: 100%; margin-bottom: 10px;">
            Calculate
        </button>

        <!-- BMI Result Display -->
        <div id="resultContainer" style="display: none; background: #f8f9fa; border-radius: 10px; padding: 12px; margin-bottom: 15px; text-align: center;">
            <h4 id="bmiValue" style="color: #53C0CA; font-weight: 600; margin-bottom: 5px; font-size: 1.1rem;"></h4>
            <p id="bmiCategory" style="color: #666; margin: 0; font-size: 0.9rem;"></p>
        </div>

        <div style="text-align: center;">
            <p style="color: #666; font-size: 0.8rem; line-height: 1.4; margin: 0;">
                You can use your BMI to see what weight range you are currently in. Remember, BMI is just a measure and may not reflect your overall health. To have a more complete picture, consult with <strong>My WeightLoss expert</strong> today.
            </p>
        </div>
    </div>
</div>



 <!-- Right Column: Image -->
<div class="p-0 col-12 col-md-4 d-flex"
     style="background: linear-gradient(270deg, rgba(83, 192, 202, 0.4) 0%, #53C0CA 91.94%);
            position: relative; z-index: 1; overflow: hidden; margin-right: -1px; min-height: 250px;">
    <img src="{{ asset('front-end/assets/imgs/page/weightloss p/bmi-1.png') }}"
         alt="BMI Calculator"
         class="w-100"
         style="object-fit: cover; object-position: left center;">
</div>


    </div>
</div>

<!-- Clinical Results Section -->
<section class="py-5 clinical-results-section" style="background: white; width: 100%; position: relative; z-index: 2;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">
                <div class="clinical-card"
                    style="background: linear-gradient(135deg, #53C0CA 0%,rgb(255, 255, 255) 100%); border-radius: 20px; padding: 40px; color: white; position: relative; overflow: hidden; box-shadow: 0 15px 35px rgba(83, 192, 202, 0.2);">

                    <!-- Background Pattern -->
                    <div
                        style="position: absolute; top: 0; right: 0; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%; transform: translate(50%, -50%);">
                    </div>
                    <div
                        style="position: absolute; bottom: 0; left: 0; width: 150px; height: 150px; background: rgba(255,255,255,0.05); border-radius: 50%; transform: translate(-50%, 50%);">
                    </div>

                    <div class="row align-items-center">
                        <!-- Left Column: Text Content -->
                        <div class="mb-4 col-lg-6 col-md-12 mb-lg-0" style="position: relative; z-index: 2;">
                            <h2
                                style="color: white !important; font-weight: 700; font-size: clamp(1.5rem, 3.5vw, 2rem); margin-bottom: 1rem; line-height: 1.2; text-align: justify;">
                                Trusted medical guidance for healthier weight loss journeys
                            </h2>


                            <p
                                style="color: #333; font-size: clamp(1rem, 2vw, 1.1rem); margin-bottom: 2rem; line-height: 1.5;   padding: 15px; border-radius: 10px;">
                                Our approach combines medical guidance with lifestyle support, based on methods that
                                come from clinical research. Many members have experienced meaningful progress towards
                                their personal health goals.
                            </p>


                        </div>

                        <!-- Right Column: Weight Progress Image -->
                        <div class="text-center col-lg-6 col-md-12" style="position: relative; z-index: 2;">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/weight-progress.png') }}"
                                alt="Weight Progress Chart"
                                style="width: 100%; max-width: 400px; height: auto; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                        </div>

                        <div style="display: flex; justify-content: center; align-items: center; margin-top: 20px;">
                            <a href="{{ route('consultation.index') }}"
                                style="background: #53C0CA; color: white;  padding: 12px 30px; border-radius: 50px; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s ease; backdrop-filter: blur(10px);">
                                Get Started Now
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"
                                    style="margin-left: 8px;">
                                    <!-- Circle background -->
                                    <circle cx="12" cy="12" r="11" stroke="currentColor" stroke-width="2" fill="none" />

                                    <!-- Centered arrow -->
                                    <path d="M10 8l4 4-4 4" stroke="currentColor" stroke-width="2" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- myweightlosscentre Features Section -->
<div class="container-fluid" style="background: #53C0CA; padding: 30px 0; position: relative; overflow: hidden;">
    <!-- Background decorative elements -->
    <div
        style="position: absolute; top: -100px; left: -100px; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; opacity: 0.5;">
    </div>
    <div
        style="position: absolute; bottom: -150px; right: -150px; width: 400px; height: 400px; background: rgba(255,255,255,0.05); border-radius: 50%; opacity: 0.3;">
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <!-- Main Heading -->
                <div class="mb-3 text-center">
                    <h2
                        style="color: white !important; font-weight: 700; font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 1rem; line-height: 1.2;">
                        How the Weight Loss Centre programme supports the weight loss journey
                    </h2>
                </div>

                <!-- Features Grid -->
                <div class="mb-3 row justify-content-center">

                    <!-- Left Column Features -->
                    <div class="mb-2 col-lg-5 col-md-6">

                        <!-- Feature 1 -->
                        <div class="feature-item d-flex align-items-start" style="padding: 10px 0;">
                            <div class="feature-icon me-3"
                                style="background: rgba(255,255,255,0.2); border-radius: 50%; padding: 12px; min-width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                                    <path
                                        d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z" />
                                </svg>
                            </div>
                            <div>
                                <h4 style="color: white; font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                    A variety of treatment <span
                                        style="color: rgba(255,255,255,0.8); font-weight: 400;">methods in different
                                        strengths to suit your needs.</span>
                                </h4>
                            </div>
                        </div>

                        <!-- Feature 2 -->
                        <div class="feature-item d-flex align-items-start" style="padding: 10px 0;">
                            <div class="feature-icon me-3"
                                style="background: rgba(255,255,255,0.2); border-radius: 50%; padding: 12px; min-width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                                    <path
                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            </div>
                            <div>
                                <h4 style="color: white; font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                    Unlimited consultations <span
                                        style="color: rgba(255,255,255,0.8); font-weight: 400;"> with qualified health
                                        professionals to change your plan whenever necessary.</span>
                                </h4>
                            </div>
                        </div>

                        <!-- Feature 3 -->
                        <div class="feature-item d-flex align-items-start" style="padding: 10px 0;">
                            <div class="feature-icon me-3"
                                style="background: rgba(255,255,255,0.2); border-radius: 50%; padding: 12px; min-width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                                    <path
                                        d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm-1 16H9V7h9v14z" />
                                </svg>
                            </div>
                            <div>
                                <h4 style="color: white; font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                    Customized support <span
                                        style="color: rgba(255,255,255,0.8); font-weight: 400;">through your active
                                        dietitian for your daily food decisions.</span>
                                </h4>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column Features -->
                    <div class="mb-2 col-lg-5 col-md-6">

                        <!-- Feature 4 -->
                        <div class="feature-item d-flex align-items-start" style="padding: 10px 0;">
                            <div class="feature-icon me-3"
                                style="background: rgba(255,255,255,0.2); border-radius: 50%; padding: 12px; min-width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                </svg>
                            </div>
                            <div>
                                <h4 style="color: white; font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                    <span style="color: rgba(255,255,255,0.8); font-weight: 400;">Access to </span>
                                    lifestyle app <span style="color: rgba(255,255,255,0.8); font-weight: 400;">to
                                        monitor your progress, find nutritious recipes, and follow strength and
                                        nutrition programmes to assist you with preserving muscle.</span>
                                </h4>
                            </div>
                        </div>
                        <!-- Feature 5 -->
                        <div class="feature-item d-flex align-items-start" style="padding: 10px 0;">
                            <div class="feature-icon me-3"
                                style="background: rgba(255,255,255,0.2); border-radius: 50%; padding: 12px; min-width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="white">
                                    <path
                                        d="M21 10.12h-.64l-.14-.64c-.14-.64-.36-1.26-.64-1.86L19.14 7l.64-.64c.39-.39.39-1.02 0-1.41-.39-.39-1.02-.39-1.41 0L17.73 5.59c-.6-.28-1.22-.5-1.86-.64L15.73 4.36c-.08-.53-.56-.94-1.09-.94h-5.28c-.53 0-1.01.41-1.09.94l-.14.59c-.64.14-1.26.36-1.86.64L5.64 4.95c-.39-.39-1.02-.39-1.41 0-.39.39-.39 1.02 0 1.41l.64.64-.36.62c-.28.6-.5 1.22-.64 1.86l-.64.14c-.53.08-.94.56-.94 1.09v5.28c0 .53.41 1.01.94 1.09l.64.14c.14.64.36 1.26.64 1.86l.36.62-.64.64c-.39.39-.39 1.02 0 1.41.39.39 1.02.39 1.41 0l.64-.64c.6.28 1.22.5 1.86.64l.14.64c.08.53.56.94 1.09.94h5.28c.53 0 1.01-.41 1.09-.94l.14-.64c.64-.14 1.26-.36 1.86-.64l.62.36.64.64c.39.39 1.02.39 1.41 0 .39-.39.39-1.02 0-1.41l-.64-.64.36-.62c.28-.6.5-1.22.64-1.86l.64-.14c.53-.08.94-.56.94-1.09v-5.28c0-.53-.41-1.01-.94-1.09zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z" />
                                </svg>
                            </div>
                            <div>
                                <h4 style="color: white; font-weight: 600; font-size: 1.1rem; margin-bottom: 0.5rem;">
                                    Programmes developed <span
                                        style="color: rgba(255,255,255,0.8); font-weight: 400;">in collaboration with
                                        experienced physiotherapists and dietitians.</span>
                                </h4>
                            </div>
                        </div>



                    </div>
                </div>

                <!-- Call to Action Button -->
                <div class="mb-2 text-center">
                    <a href="{{ route('consultation.index') }}"
                        style="background: rgba(255,255,255,0.2); color: white; border: 2px solid white; padding: 15px 40px; border-radius: 50px; font-size: 1.1rem; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s ease; backdrop-filter: blur(10px);"
                        onmouseover="this.style.background='white'; this.style.color='#53C0CA';"
                        onmouseout="this.style.background='rgba(255,255,255,0.2)'; this.style.color='white';">
                        Check your eligibility
                    </a>
                </div>



            </div>
        </div>
    </div>
</div>

<!-- Timeline Results Section -->
<div class="container-fluid"
    style="background: linear-gradient(135deg, #E8F5F7 0%, #B8E6EA 100%); padding: 60px 0; position: relative; overflow: hidden;">
    <!-- Background decorative elements -->
    <div
        style="position: absolute; top: -50px; left: -50px; width: 200px; height: 200px; background: rgba(83, 192, 202, 0.1); border-radius: 50%; opacity: 0.6;">
    </div>
    <div
        style="position: absolute; bottom: -80px; right: -80px; width: 250px; height: 250px; background: rgba(83, 192, 202, 0.05); border-radius: 50%; opacity: 0.4;">
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <!-- Main Heading -->
                <div class="mb-5 text-center">
                    <h2
                        style="color: #263238 !important; font-weight: 700; font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 2rem; line-height: 1.2;">
                        How long until I see results?
                    </h2>
                </div>


                <!-- Timeline Cards -->
                <div class="mb-5 row justify-content-center">

                    <!-- Timeline 1 -->
                    <div class="mb-4 col-lg-4 col-md-6">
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
                    <div class="mb-4 col-lg-4 col-md-6">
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
                    <div class="mb-4 col-lg-4 col-md-6">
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
</div>

<!-- Customer Reviews Section -->
<div class="container-fluid" style="background: #f8f9fa; padding: 60px 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12">

                <!-- Main Heading -->
                <div class="mb-5 text-center">
                    <h2
                        style="color:#263238 !important; font-weight: 700; font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 2rem; line-height: 1.2;">
                        Customer Reviews
                    </h2>
                </div>

                <!-- Review 1 -->
                <div class="mb-4 row align-items-stretch">
                    <!-- Left Side: Image -->
                    <div class="p-0 col-lg-6 col-12">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/review-1.png') }}" alt="Francesca"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; border-top-left-radius: 20px; border-bottom-left-radius: 20px;">
                    </div>
                    <!-- Right Side: Text -->
                    <div class="p-4 col-lg-6 col-12"
                        style="background: #e8f4f8; border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px; flex-wrap: wrap;">
                            <h4
                                style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin: 0; margin-right: 15px;">
                                Francesca
                            </h4>
                            <span
                                style="background: #53C0CA; color: white; padding: 6px 12px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center;">
                                <i class="fas fa-arrow-down" style="margin-right: 5px; font-size: 0.7rem;"></i>
                                11kg
                            </span>
                        </div>
                        <p style="color: #2c3e50; font-size: 1rem; line-height: 1.6; font-style: italic;">
                            “Weight Loss Centre has helped me find motivation and empowered me to make new positive
                            lifestyle changes. Their professionals took the time to understand my needs, customized a
                            program specifically for me, and constantly offered support throughout.”
                        </p>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="mb-4 row align-items-stretch flex-lg-row-reverse">
                    <!-- Right Side: Image -->
                    <div class="p-0 col-lg-6 col-12">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/review-2.png') }}" alt="Amelia"
                            class="img-fluid w-100 h-100"
                            style="object-fit: cover; border-top-right-radius: 20px; border-bottom-right-radius: 20px;">
                    </div>
                    <!-- Left Side: Text -->
                    <div class="p-4 col-lg-6 col-12"
                        style="background: #e8f4f8; border-top-left-radius: 20px; border-bottom-left-radius: 20px;">
                        <div style="display: flex; align-items: center; margin-bottom: 15px; flex-wrap: wrap;">
                            <h4
                                style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin: 0; margin-right: 15px;">
                                Amelia
                            </h4>
                            <span
                                style="background: #53C0CA; color: white; padding: 6px 12px; border-radius: 15px; font-size: 0.8rem; font-weight: 600; display: flex; align-items: center;">
                                <i class="fas fa-arrow-down" style="margin-right: 5px; font-size: 0.7rem;"></i>
                                20kg
                            </span>
                        </div>
                        <p style="color: #2c3e50; font-size: 1rem; line-height: 1.6; font-style: italic;">
                            “I am really pleased with my results, team is really nice and friendly, and are always there
                            to answer my queries.”
                        </p>
                    </div>
                </div>

                <!-- Explore More Button -->
                <div class="text-center">
                    <a href="{{ route('review') }}"
                        style="background: #53C0CA; color: #ffffff; padding: 12px 46px; border-radius: 6px; font-size: 1rem; text-decoration: none; display: inline-block; transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.1);"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 15px rgba(0,0,0,0.1)';">
                        Explore more
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>


<!-- Business Partners Section -->
<div class="container-fluid" style="background: #f8f9fa; padding: 80px 0; position: relative;">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content Column -->
            <div class="mb-2 col-lg-5 col-md-12 mb-lg-0">
                <div style="padding-right: 40px;">
                     <h2 style="
    color: #1D1D1D !important;
    font-weight: 500;
    font-size: clamp(2rem, 4vw, 2.8rem);
    margin-bottom: 1.5rem;
    line-height: 1.2;
    white-space: nowrap;
">
     Business Partners
</h2>

                    <h2
                       style="color: #1D1D1D !important; font-weight: 500; font-size: clamp(2rem, 4vw, 2.8rem); margin-bottom: 1.5rem; line-height: 1.2; white-space: nowrap;">
                        Authorized Partners
                    </h2>
                </div>
            </div>

            <div class="col-lg-7 col-md-12">
                <div>

                    <!-- Partners Grid -->
                    <div class="row g-4">

                        <!-- Row 1 -->
                        <div class="col-6">
                            <div
                                style="text-align: center; padding: 20px; border-right: 1px solid #e0e0e0; height: 100px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset('front-end/assets/imgs/page/weightloss p/NHS.png') }}" alt="NHS"
                                    style="max-height: 60px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>
                        <div class="col-6">
                            <div
                                style="text-align: center; padding: 20px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset('front-end/assets/imgs/page/weightloss p/pharmacy-4u.png') }}"
                                    alt="PHARMACY-4U" style="max-height: 60px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>

                        <!-- Border Row -->
                        <div class="col-12">
                            <div style="border-top: 1px solid #e0e0e0; margin: 10px 0;"></div>
                        </div>

                        <!-- Row 2 -->
                        <div class="col-6">
                            <div
                                style="text-align: center; padding: 20px; border-right: 1px solid #e0e0e0; height: 100px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset('front-end/assets/imgs/page/weightloss p/mounjaro.png') }}"
                                    alt="mounjaro" style="max-height: 60px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>
                        <div class="col-6">
                            <div
                                style="text-align: center; padding: 20px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset('front-end/assets/imgs/page/weightloss p/wegovy.png') }}"
                                    alt="wegovy" style="max-height: 60px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>
                    </div>

                </div>
            </div>


        </div>
          <div class="row align-items-center">
            <!-- Left Content Column -->
            <div class="mb-2 col-lg-5 col-md-12 mb-lg-0">
                <div style="padding-right: 40px;">
                    <h2
                        style="color: #1D1D1D !important; font-weight: 500; font-size: clamp(2rem, 4vw, 2.8rem); margin-bottom: 1.5rem; line-height: 1.2; white-space: nowrap;">
                    Authorized Suppliers
                    </h2>

                </div>
            </div>

            <div class="col-lg-7 col-md-12" style="border-top: 1px solid #e0e0e0; margin: 10px 0;">
                <div>

                    <!-- Partners Grid -->
                    <div class="row g-4">

                        <!-- Row 1 -->
                        <div class="col-6">
                            <div
                                style="text-align: center; padding: 20px; border-right: 1px solid #e0e0e0; height: 100px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset('front-end/assets/imgs/page/weightloss p/NHS.png') }}" alt="NHS"
                                    style="max-height: 60px; max-width: 100%; object-fit: contain;">
                            </div>
                        </div>

                    </div>

                </div>
            </div>


        </div>
    </div>
</div>

<!-- Our Team Section -->
<div class="container-fluid"
    style="background: linear-gradient(135deg, #e8f4f8 0%, #d1e7dd 100%); padding: 80px 0; position: relative;">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <!-- Section Header -->
                <div class="mb-5" style="text-align: left; max-width: 600px;">
                    <h2
                        style="color: #233876 !important; font-weight: 700; font-size: clamp(2rem, 4vw, 2.8rem); margin-bottom: 1rem; line-height: 1.2; text-align: left !important;">
                        Our Team
                    </h2>

                    <p style="color: #6c757d; font-size: 1.1rem; line-height: 1.6; margin: 0;">
                        Meet the Experts Behind Your Transformation
                    </p>
                </div>



                <!-- Team Cards -->
                <div class="row justify-content-center">

                    <!-- Team Member 1 -->
                    <div class="mb-4 col-lg-3 col-md-6 d-none">
                        <div class="team-card" style="background: white; border-radius: 15px; overflow: hidden;">

                            <!-- Team Member Image (Full Portrait with BG) -->
                            <div
                                style="height: 250px; background: radial-gradient(circle at center, #b3e5fc, #53C0CA); display: flex; align-items: center; justify-content: center;">
                                <!-- <img src="{{ asset('front-end/assets/imgs/page/weightloss p/prescriber-1.png') }}"
                                    alt="Dr. Amelia Hart" style="height: 100%; width: auto; object-fit: contain;"> -->
                            </div>

                            <!-- Team Member Info -->
                            <div style="padding: 25px 20px;">
                                <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin-bottom: 5px;">
                                  Rebekah Parker
                                </h4>

                                <p style="color: #6c757d; font-size: 0.85rem; line-height: 1.5; margin-bottom: 20px;">
                                   With 5+ years in obesity medicine, Rebekah Parker designs personalized treatment plans that target the root causes of weight gain
                                </p>

                                <!-- Social Icons -->
                                <div style="display: flex; gap: 10px; display:none;">
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#3498db'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#1da1f2'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Team Member 2 -->
                    <div class="mb-4 col-lg-3 col-md-6">
                        <div class="team-card" style="background: white; border-radius: 15px; overflow: hidden;">

                            <!-- Team Member Image (Full Portrait with BG) -->
                            <div
                                style="height: 250px; background: radial-gradient(circle at center, #b3e5fc, #53C0CA); display: flex; align-items: center; justify-content: center;">
                                <!-- <img src="{{ asset('front-end/assets/imgs/page/weightloss p/prescriber-2.png') }}"
                                    alt="Dr. Amelia Hart" style="height: 100%; width: auto; object-fit: contain;"> -->
                            </div>

                            <!-- Team Member Info -->
                            <div style="padding: 25px 20px;">
                                <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin-bottom: 5px;">
                                    Ali Awwad
                                </h4>

                                <p style="color: #6c757d; font-size: 0.85rem; line-height: 1.5; margin-bottom: 20px;">
                                   Ali Awwad designs evidence-based nutrition programs that are realistic, sustainable, and
                                    tailored to each patient’s lifestyle and preferences.
                                </p>

                                <!-- Social Icons -->
                                <div style="display: flex; gap: 10px; display:none;">
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#3498db'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#1da1f2'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Team Member 3 -->
                    <div class="mb-4 col-lg-3 col-md-6">
                        <div class="team-card" style="background: white; border-radius: 15px; overflow: hidden;">

                            <!-- Team Member Image (Full Portrait with BG) -->
                            <div
                                style="height: 250px; background: radial-gradient(circle at center, #b3e5fc, #53C0CA); display: flex; align-items: center; justify-content: center;">
                                <!-- <img src="{{ asset('front-end/assets/imgs/page/weightloss p/prescriber-3.png') }}"
                                    alt="Dr. Amelia Hart" style="height: 100%; width: auto; object-fit: contain;"> -->
                            </div>

                            <!-- Team Member Info -->
                            <div style="padding: 25px 20px;">
                                <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin-bottom: 5px;">
                                   Amelia Hart
                                </h4>

                                <p style="color: #6c757d; font-size: 0.85rem; line-height: 1.5; margin-bottom: 20px;">
                                  Amelia Hart focuses on building healthy habits, addressing emotional eating, and providing
                                    the mindset tools needed for lasting change.</p>

                                <!-- Social Icons -->
                                <div style="display: flex; gap: 10px; display:none;">
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#3498db'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#1da1f2'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Team Member 4 -->
                    <div class="mb-4 col-lg-3 col-md-6">
                        <div class="team-card" style="background: white; border-radius: 15px; overflow: hidden;">

                            <!-- Team Member Image (Full Portrait with BG) -->
                            <div
                                style="height: 250px; background: radial-gradient(circle at center, #b3e5fc, #53C0CA); display: flex; align-items: center; justify-content: center;">
                                <!-- <img src="{{ asset('front-end/assets/imgs/page/weightloss p/prescriber-4.png') }}"
                                    alt="Dr. Amelia Hart" style="height: 100%; width: auto; object-fit: contain;"> -->
                            </div>

                            <!-- Team Member Info -->
                            <div style="padding: 25px 20px;">
                                <h4 style="color: #2c3e50; font-weight: 600; font-size: 1.3rem; margin-bottom: 5px;">
                                   Ethan Miles
                                </h4>

                                <p style="color: #6c757d; font-size: 0.85rem; line-height: 1.5; margin-bottom: 20px;">
                                   Ethan Miles  helps patients navigate hormonal and metabolic factors, offering advanced
                                    medical interventions when necessary.</p>

                                <!-- Social Icons -->
                                <div style="display: flex; gap: 10px; display:none;">
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#3498db'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" style="color: #6c757d; font-size: 1.2rem; transition: color 0.3s ease;"
                                        onmouseover="this.style.color='#1da1f2'"
                                        onmouseout="this.style.color='#6c757d'">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- Payment Methods Section -->
<div class="container-fluid"
    style="background: linear-gradient(135deg, #f9f9f9 0%, #eef3f7 100%); padding: 80px 0; position: relative;">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <!-- Section Header -->
                <div class="mb-5" style="text-align: center; max-width: 600px;">
                    <h2
                        style="color: #233876 !important; font-weight: 700; font-size: clamp(2rem, 4vw, 2.8rem); margin-bottom: 1rem; line-height: 1.2;">
                        We Accept Payments
                    </h2>

                    <p style="color: #6c757d; font-size: 1.1rem; line-height: 1.6; margin: 0;">
                        Secure and convenient payment options for you
                    </p>
                </div>

                <!-- Payment Logos -->
                <div class="text-center row justify-content-center">

                    <!-- Visa -->
                    <div class="mb-4 col-lg-2 col-md-3 col-4">
                        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/payments/visa.png') }}" alt="Visa"
                                 style="height: 80px; object-fit: contain;">
                        </div>
                    </div>

                    <!-- MasterCard -->
                    <div class="mb-4 col-lg-2 col-md-3 col-4">
                        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/payments/discover.png') }}" alt="Disvover "
                                 style="height: 80px; object-fit: contain;">
                        </div>
                    </div>

                    <!-- PayPal -->
                    <div class="mb-4 col-lg-2 col-md-3 col-4">
                        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                            <img  src="{{ asset('front-end/assets/imgs/page/weightloss p/payments/american-express.png') }}" alt="American express"
                                 style="height: 80px; object-fit: contain;">
                        </div>
                    </div>


                    <!-- Google Pay -->
                    <div class="mb-4 col-lg-2 col-md-3 col-4">
                        <div style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
                            <img src="{{ asset('front-end/assets/imgs/page/weightloss p/payments/master.png') }}" alt="master card.png"
                                 style="height: 80px; object-fit: contain;">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<!-- FAQ Section -->
<div class="container-fluid" style="background: #53C0CA; padding: 80px 0; position: relative;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <!-- Section Header -->
                <div class="mb-5 text-center">
                    <h2
                        style="color: white; font-weight: 700; font-size: clamp(2rem, 4vw, 2.8rem); margin-bottom: 2rem; line-height: 1.2;">
                        FAQs
                    </h2>
                </div>

                <!-- FAQ Accordion -->
                <div class="faq-accordion">

                    <!-- FAQ Item 1 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                What approach does the Weight Loss Centre use?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                We utilize a mixture of individualized support and flexible lifestyle changes that are
                                focused on healthy and sustainable change to assist you in accomplishing your health
                                goals for the long term.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                How are the weight loss plans structured?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                Our programs are grounded in practical and experiential areas designed to easily fit
                                into your daily life, along with flexible choices that will allow you to progress at
                                your own pace.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                Do you provide private consultations?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                Yes, we offer professional and private consultations with qualified health
                                professionals.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                How does the Weight Loss Centre sustain weight loss?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                We combine food, movement, and continuous one-on-one coaching, setting realistic weekly
                                goals, and supplying you with encouragement from a dedicated health coach.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                Who develops the weight loss programs?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                Our programs have been developed by qualified nutritionists, fitness professionals,
                                physiologists, and dietitians.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 6 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                What is BMI and how will it be useful?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                BMI (Body Mass Index) is a simple way to give an indication of your current weight
                                range. It is a general indication and doesn't give an indication of overall health. If
                                you are interested in a more thorough assessment, we can help with that!
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 7 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                How can I start on my weight loss journey with the Centre?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                A good first step is to check your BMI. Next, you should book a consultation with one of
                                our experts to discuss your needs in depth and receive personalized support going
                                forward.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 8 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                What kind of support will I receive throughout my program?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                You will receive unlimited consultations with qualified and experienced health care
                                professionals as well as personalized daily support from your dietitian.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 9 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                What about a tool to track progress?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                Yes! You will have access to a lifestyle app that enables you to track your progress and
                                search for healthy recipes, strength programs, and nutrition programs.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 10 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                How long does it typically take to see changes?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                Most members who receive personalized support typically see meaningful and lasting
                                changes in around a 1 month to 9 month period.
                            </p>
                        </div>
                    </div>

                    <!-- FAQ Item 11 -->
                    <div class="faq-item" style="margin-bottom: 15px;">
                        <div class="faq-question"
                            style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s ease; display: flex; justify-content: space-between; align-items: center;"
                            onclick="toggleFAQ(this)">
                            <span style="color: white; font-weight: 500; font-size: 1rem;">
                                What types of treatment methods do you use?
                            </span>
                            <span class="faq-icon"
                                style="color: white; font-size: 1.2rem; transition: transform 0.3s ease;">▼</span>
                        </div>
                        <div class="faq-answer"
                            style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-top: none; border-radius: 0 0 8px 8px; padding: 20px; display: none;">
                            <p style="color: rgba(255,255,255,0.9); font-size: 0.95rem; line-height: 1.6; margin: 0;">
                                We have a number of different treatment methods in various forms and strengths to meet
                                individual needs.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>




<div class="card-container " style="background-color: #FFFFFF">
    <img src="{{ asset('front-end/assets/imgs/page/image 71.png') }}" style="    position: absolute;
    left: -9%;
    top: -17%;
}
">
    <!-- Card 1 -->
    <div class="card custom-card card-1">
        <div class="card-body">
            <h5 class="card-title ">Can this programme help with obesity and other weight-related health problems?</h5>
            <p class="card-text">
                Yes, our programme supports those living with obesity and related health issues. We begin with a full
                health assessment to understand your needs, then create a plan focused on improving your health safely
                and steadily for long-term wellness.
            </p>
        </div>
    </div>
    <!-- Card 2 -->
    <div class="card custom-card card-2">
        <div class="card-body">
            <h5 class="card-title">What’s included in a personalised weight loss plan?</h5>
            <p class="card-text">
                Each plan is personalised based on your health, BMI, and lifestyle. It may include medical weight loss
                treatments. Our goal is to help you keep in shape with a plan that fits your routine and supports your
                well-being every step of the way.
            </p>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="card custom-card card-3">
        <div class="card-body">
            <h5 class="card-title">How do I know if this programme is right for me?</h5>
            <p class="card-text">
                We start with a comprehensive health check, including your BMI, medical history, lifestyle, and goals.
                Our expert team then assesses whether our non-surgical weight management programme is suitable for you.
                We recommend only safe, realistic plans designed to help you improve your health and feel more confident
                in your body.
            </p>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="card custom-card card-4">
        <div class="card-body">
            <h5 class="card-title">Are your treatments surgical?</h5>
            <p class="card-text">
                No, none of our treatments involve surgery. We provide non-surgical, medically supervised weight
                management solutions. After assessing your BMI and overall health, our trusted experts may suggest safe,
                approved medication as part of a personalised plan focused on sustainable weight loss without the risks
                or downtime of surgery.
            </p>
        </div>
    </div>

    <!-- Card 5 -->
    <div class="card custom-card card-5">
        <div class="card-body">
            <h5 class="card-title">Who will I be working with during the programme?</h5>
            <p class="card-text">
                You’ll be supported by qualified GPhC-registered healthcare professionals who specialise in weight
                management. All prescribed medication is dispensed by licensed UK or Northern Irish pharmacies. Our team
                is dedicated to providing you with trusted advice, real support, and personalised care throughout your
                journey to better health.
            </p>
        </div>
    </div>
</div>

<script>
    function toggleDropdown() {
            const dropdownContent = document.getElementById('dropdown-content');
            const dropdownArrow = document.getElementById('dropdown-arrow');

            if (dropdownContent.style.display === 'none' || dropdownContent.style.display === '') {
                dropdownContent.style.display = 'block';
                dropdownArrow.style.transform = 'rotate(180deg)';
            } else {
                dropdownContent.style.display = 'none';
                dropdownArrow.style.transform = 'rotate(0deg)';
            }
        }

        // Weight Calculator Slider Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sliderHandle = document.getElementById('slider-handle');
            const weightInput = document.getElementById('weight-input');
            const currentWeight = document.getElementById('current-weight');
            const resultWeight = document.getElementById('result-weight');
            const progressArc = document.getElementById('progress-arc');

            let isDragging = false;
            let startWeight = 176;
            let currentValue = startWeight;

            // Initialize
            updateDisplay();

            // Handle slider drag
            sliderHandle.addEventListener('mousedown', function(e) {
                isDragging = true;
                document.addEventListener('mousemove', handleMouseMove);
                document.addEventListener('mouseup', stopDragging);
            });

            // Handle input field changes
            weightInput.addEventListener('input', function(e) {
                const value = parseInt(e.target.value) || 0;
                if (value >= 100 && value <= 300) {
                    currentValue = value;
                    updateSliderPosition();
                    updateDisplay();
                }
            });

            // Handle input field blur (when user finishes typing)
            weightInput.addEventListener('blur', function(e) {
                const value = parseInt(e.target.value) || 176;
                if (value < 100) currentValue = 100;
                else if (value > 300) currentValue = 300;
                else currentValue = value;
                updateSliderPosition();
                updateDisplay();
            });

            function handleMouseMove(e) {
                if (!isDragging) return;

                const gauge = document.querySelector('.semi-circle-gauge');
                const rect = gauge.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height;

                // Calculate angle from center
                const deltaX = e.clientX - centerX;
                const deltaY = centerY - e.clientY;
                let angle = Math.atan2(deltaY, deltaX);

                // Constrain to semi-circle (0 to π radians)
                angle = Math.max(0, Math.min(Math.PI, angle));

                // Convert angle to weight value (100-300 lbs)
                const percentage = angle / Math.PI;
                currentValue = Math.round(100 + (percentage * 200));

                updateSliderPosition();
                updateDisplay();
            }

            function updateSliderPosition() {
                const percentage = (currentValue - 100) / 200;
                const angle = percentage * Math.PI;
                const radius = 100;
                const centerX = 150;
                const centerY = 150;

                const x = centerX + radius * Math.cos(angle);
                const y = centerY - radius * Math.sin(angle);

                sliderHandle.style.left = x + 'px';
                sliderHandle.style.top = y + 'px';

                // Update progress arc
                const arcEndAngle = angle;
                const endX = centerX + radius * Math.cos(arcEndAngle);
                const endY = centerY - radius * Math.sin(arcEndAngle);
                progressArc.setAttribute('d', `M 50 150 A 100 100 0 0 1 ${endX} ${endY}`);
            }

            function updateDisplay() {
                currentWeight.textContent = currentValue;
                weightInput.value = currentValue;

                // Calculate result weight (23% loss)
                const resultValue = Math.round(currentValue * 0.77);
                resultWeight.textContent = resultValue + ' lbs';
            }

            function stopDragging() {
                isDragging = false;
                document.removeEventListener('mousemove', handleMouseMove);
                document.removeEventListener('mouseup', stopDragging);
            }
        });
        document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll('.approach-card');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const card = entry.target;
        card.classList.add('visible');

        const icon = card.querySelector('.approach-icon');
        const discount = card.querySelector('.discount-text');

        // Rotate and fade in text smoothly
        setTimeout(() => {
          icon.style.transform = "rotate(180deg)";
          discount.style.opacity = "1";
          discount.style.transform = "translateY(-50%) scale(1)";
        }, 300);

        // Don't reset — stays rotated
        observer.unobserve(card);
      }
    });
  }, { threshold: 0.3 });

  cards.forEach(card => observer.observe(card));
});
</script>
<script>
document.getElementById('unitSelect').addEventListener('change', function () {
    if (this.value === 'metric') {
        // Metric labels
        document.getElementById('heightLabel').textContent = "Height (cm)";
        document.getElementById('heightInput').placeholder = "Enter height in cm";
        document.getElementById('heightExample').textContent = "Example: 175 cm or 5.9 ft";

        document.getElementById('weightLabel').textContent = "Weight (kg)";
        document.getElementById('weightInput').placeholder = "Enter weight in kg";
        document.getElementById('weightExample').textContent = "Example: 80 kg or 176 lbs";
    } else {
        // Imperial labels
        document.getElementById('heightLabel').textContent = "Height (ft)";
        document.getElementById('heightInput').placeholder = "Enter height in ft";
        document.getElementById('heightExample').textContent = "Example: 175 cm or 5.9 ft";

        document.getElementById('weightLabel').textContent = "Weight (lbs)";
        document.getElementById('weightInput').placeholder = "Enter weight in lbs";
        document.getElementById('weightExample').textContent = "Example: 80 kg or 176 lbs";
    }
});

document.getElementById('calculateBtn').addEventListener('click', function () {
    let weight = parseFloat(document.getElementById('weightInput').value);
    let height = parseFloat(document.getElementById('heightInput').value);
    const unit = document.getElementById('unitSelect').value;

    if (isNaN(weight) || isNaN(height) || height <= 0 || weight <= 0) {
        alert('Please enter valid weight and height values');
        return;
    }

    // Convert values depending on unit
    if (unit === 'metric') {
        height = height / 100; // cm → m
    } else {
        height = height * 0.3048; // feet → m
        weight = weight * 0.453592; // lbs → kg
    }

    const bmi = weight / (height * height);
    const roundedBMI = bmi.toFixed(1);

    document.getElementById('bmiValue').textContent = `Your BMI: ${roundedBMI}`;

    let category = '';
    let color = '';

    if (bmi < 18.5) {
        category = 'Underweight';
        color = '#3498db';
    } else if (bmi < 25) {
        category = 'Normal weight';
        color = '#2ecc71';
    } else if (bmi < 30) {
        category = 'Overweight';
        color = '#f39c12';
    } else {
        category = 'Obese';
        color = '#e74c3c';
    }

    document.getElementById('bmiCategory').textContent = category;
    document.getElementById('bmiCategory').style.color = color;
    document.getElementById('bmiValue').style.color = color;

    document.getElementById('resultContainer').style.display = 'block';
});

    function toggleFAQ(element) {
        const answer = element.nextElementSibling;
        const icon = element.querySelector('.faq-icon');

        // Close all other answers
        document.querySelectorAll('.faq-answer').forEach(el => {
            if (el !== answer) el.style.display = "none";
        });
        document.querySelectorAll('.faq-icon').forEach(el => {
            if (el !== icon) el.style.transform = "rotate(0deg)";
        });

        // Toggle selected FAQ
        if (answer.style.display === "block") {
            answer.style.display = "none";
            icon.style.transform = "rotate(0deg)";
        } else {
            answer.style.display = "block";
            icon.style.transform = "rotate(180deg)";
        }
    }

</script>


@endsection
