@extends('layouts.ecommerce')
@section('title', $product->title)
    <style>
        :root {
            --primary-blue: #50B9C3;
            --accent-orange: #50B9C3;
            --success-green: #22c55e;
            --light-blue: #e0f2fe;
            --text-dark: #1f2937;
            --text-muted: #6b7280;
            --border-light: #e5e7eb;
        }


        /* Header */
        .header-section {
            background: white;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-light);
        }

        .breadcrumb-nav {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        .breadcrumb-nav a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .breadcrumb-nav a:hover {
            color: var(--primary-blue);
        }

        /* Hero Section */
        .hero-section {
            background: white;
            padding: 3rem 0;
        }

        .product-image {
            background: var(--light-blue);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .product-image img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .product-boxes {
            max-width: 400px;
            margin: 0 auto;
        }

        .product-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .rating-section {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .stars {
            color: #fbbf24;
        }

        .review-count {
            color: var(--primary-blue);
            text-decoration: underline;
            font-weight: 500;
        }

        .benefits-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
        }

        .benefits-list li {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .benefit-icon {
            background: var(--primary-blue);
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
        }

        .pricing-section {
            margin-bottom: 2rem;
        }

        .price-from {
            color: var(--primary-blue);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .price-current {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        .price-original {
            font-size: 1.2rem;
            color: var(--text-muted);
            text-decoration: line-through;
            margin-left: 0.5rem;
        }

        .save-price {
            font-size: 1rem;
            color: var(--accent-orange);
            margin-left: 0.5rem;
        }

        .cta-button {
            background: var(--accent-orange);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            margin-bottom: 1rem;
        }

        .cta-button:hover {
            background: #0c454b;
            color: white;
        }

        .consultation-note {
            background: #f8fafc;
            border-radius: 15px;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .doctor-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #ddd;
        }

        .consultation-text {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .doctor-name {
            font-style: italic;
            color: var(--primary-blue);
            font-size: 0.85rem;
        }

        /* Trust badges */
        .trust-badges {
            background: white;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-light);
        }

        .badge-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .trustpilot-section {
            background: white;
            padding: 2rem 0;
            text-align: center;
            border-bottom: 1px solid var(--border-light);
        }

        /* Effectiveness section */
        .effectiveness-section {
            background: var(--light-blue);
            padding: 4rem 0;
        }

        .effectiveness-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .comparison-chart {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .chart-treatment {
            background: var(--success-green);
            color: white;
            padding: 1.5rem;
            border-radius: 20px 20px 0 0;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .chart-diet {
            background: white;
            padding: 1.5rem;
            color: var(--primary-blue);
            font-size: 1.2rem;
            font-weight: 600;
        }

        .effectiveness-number {
            font-size: 4rem;
            font-weight: 700;
            color: #000000;
            opacity: 0.1;
            position: absolute;
            right: 2rem;
            top: 50%;
            transform: translateY(-85%);
        }

        /* How it works */
        .how-it-works {
            padding: 4rem 0;
            background: white;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-blue);
            text-align: center;
            margin-bottom: 3rem;
        }

        .step-card {
            background: #f1f5f9;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            position: relative;
            height: 100%;
        }

        .step-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .step-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .step-description {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .step-image {
            width: 200px;
            height: 150px;
            background: #ddd;
            border-radius: 10px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .plus-icon {
            position: absolute;
            right: -20px;
            top: 50%;
            transform: translateY(-50%);
            background: white;
            color: var(--primary-blue);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10;
        }

        /* Trust section */
        .trust-section {
            background: var(--light-blue);
            padding: 3rem 0;
        }

        .trust-item {
            text-align: center;
            padding: 1rem;
        }

        .trust-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-blue);
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
        }

        .trust-title {
            font-weight: 600;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        .trust-description {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* FAQ Section */
        .faq-section {
            padding: 4rem 0;
            background: white;
        }

        .accordion-item {
            border: 1px solid var(--border-light);
            border-radius: 10px !important;
            margin-bottom: 1rem;
        }

        .accordion-button {
            font-weight: 600;
            color: var(--primary-blue);
            background: white;
            border-radius: 10px !important;
        }

        .accordion-button:not(.collapsed) {
            background: var(--light-blue);
            color: var(--primary-blue);
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: var(--border-light);
        }

        /* Quantity control */
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            font-weight: bold;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .product-title {
                font-size: 2rem;
            }

            .effectiveness-title {
                font-size: 2rem;
            }

            .price-current {
                font-size: 2rem;
            }

            .plus-icon {
                display: none;
            }

            .effectiveness-number {
                display: none;
            }
        }
        .how-it-works {
        padding: 5rem 0;
        background: white;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-blue);
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .section-title:after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: var(--accent-orange);
        margin: 1rem auto 0;
    }

    .step-card {
        background: #fff;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        height: 100%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .step-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .step-number {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 1.5rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .step-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    .step-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .step-description {
        color: var(--text-muted);
        font-size: 1rem;
        line-height: 1.6;
    }

    .cta-button {
        background: var(--accent-orange);
        color: white;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .cta-button:hover {
        background: #53C0CA;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(24, 49, 56, 0.3);
    }

    @media (max-width: 768px) {
        .section-title {
            font-size: 2rem;
        }

        .step-title {
            font-size: 1.3rem;
        }

        .step-image {
            width: 100px;
            height: 100px;
            font-size: 2.5rem;
        }
    }
    </style>
@section('content')
    <!-- Header -->
    <div class="header-section">
        <div class="container">
            <div class="breadcrumb-nav">
                <a href="{{ route('home') }}" class="me-2">Home</a> > <span class="ms-2">{{ $product->title }}</span>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <div class="product-image">
                        <img src="{{ $product->getMainImageAttribute() ? asset('storage/' . $product->getMainImageAttribute()->filepath) : asset('front-end/assets/imgs/shop/default-product.jpg') }}"
                             alt="{{ $product->title }}" />
                    </div>
                </div>

                <div class="col-lg-7">
                    <h1 class="product-title" style="font-size:36px !important;">{{ $product->title }}</h1>

                    <div class="rating-section d-none">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <a href="#" class="review-count">45,000+ service reviews</a>
                    </div>

                    <ul class="benefits-list">

                        <li>
                            <div class="benefit-icon">
                                <i class="fas fa-check"></i>
                            </div>
                         Empower your wellness goals with a trusted and supportive solution

                        </li>
                        <li>
                            <div class="benefit-icon">
                                <i class="fas fa-check"></i>
                            </div>
                             Encourages a feeling of satisfaction to help maintain healthy habits

                        </li>
                        <li>
                            <div class="benefit-icon">
                                <i class="fas fa-check"></i>
                            </div>
                           A growing number of people are choosing this wellness support
                        </li>
                    </ul>
<strong>Consultation fees start from £148 (final cost depends on recommended plan).
</strong>
                    <div class="pricing-section">
                        <div class="price-from">from</div>
                        @if($product->hasDiscount())
                            <span class="price-current">£{{ number_format($product->discounted_price, 2) }}</span>
                            <span class="price-original">£{{ number_format($product->price, 2) }}</span>
                            <span class="save-price">{{ $product->discount_percentage }}% Off</span>
                        @else
                            <span class="price-current">£{{ number_format($product->price, 2) }}</span>
                        @endif
                    </div>

                    <div class="gap-3 mb-4 d-flex align-items-center">
                        <input type="hidden" id="productId" value="{{ $product->id }}">

                        <div class="quantity-control d-none">
                            <button class="quantity-btn" id="decreaseQuantity" onclick="changeQuantity(-1)">-</button>
                            <input type="text" value="1" class="quantity-input" id="quantity" onchange="updateQuantity()">
                            <button class="quantity-btn" id="increaseQuantity" onclick="changeQuantity(1)">+</button>
                        </div>

                        <button class="btn cta-button ">
                           Start Consultation<br>
                         </button>
                    </div>
<div class="consultation-note d-none">
    <div class="pharmacist-avatar">
        <i class="fas fa-user-md"></i>
    </div>
    <div>
        <div class="consultation-text">
            After answering some quick health questions, we'll recommend suitable treatments for you.
        </div>
        <div class="doctor-name">
            <strong>Ali Awaad,</strong> Independent Prescribing Pharmacist (IPP) <br>
            <strong>Rebekah Parker,</strong> Nurse & Clinical - Independent Prescriber (IP)
        </div>
    </div>
                </div>
            </div>
        </div>
    </section>
<!-- Why Choose Us Section -->
<section style="padding:40px 0; background:#f9f9f9;">
    <div class="container">
        <div style="text-align:center; margin-bottom:30px;">
            <h2 style="font-weight:700; font-size:28px; color:#333;">Why Choose Us?</h2>
        </div>

        <div class="row justify-content-center">
            <!-- Column 1 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div style="background:#fff; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); text-align:center; height:100%;">
                    <h4 style="font-size:18px; font-weight:600; margin-bottom:10px; color:#222;">
                        Qualified UK Wellness Experts
                    </h4>
                    <p style="font-size:16px; margin:0; color:#444;">
                        Your information is carefully reviewed by trained and certified professionals.
                    </p>
                </div>
            </div>

            <!-- Column 2 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div style="background:#fff; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); text-align:center; height:100%;">
                    <h4 style="font-size:18px; font-weight:600; margin-bottom:10px; color:#222;">
                        Reliable & Secure
                    </h4>
                    <p style="font-size:16px; margin:0; color:#444;">
                        All services follow strict quality and data protection guidelines.
                    </p>
                </div>
            </div>

            <!-- Column 3 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div style="background:#fff; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); text-align:center; height:100%;">
                    <h4 style="font-size:18px; font-weight:600; margin-bottom:10px; color:#222;">
                        Tailored Wellness Guidance
                    </h4>
                    <p style="font-size:16px; margin:0; color:#444;">
                        Recommendations are based on individual needs and personal goals.
                    </p>
                </div>
            </div>

            <!-- Column 4 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div style="background:#fff; padding:25px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.08); text-align:center; height:100%;">
                    <h4 style="font-size:18px; font-weight:600; margin-bottom:10px; color:#222;">
                        Convenient & Discreet
                    </h4>
                    <p style="font-size:16px; margin:0; color:#444;">
                        Everything is done online – no appointments, no waiting rooms.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>



   <!-- Certification Badges Section -->
    <section class="py-4 certification-badges-section"
        style="background: #53C0CA; width: 100%; position: relative; z-index: 2;">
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
                            <img src="https://static.legitscript.com/seals/44548632.png"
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
<!-- How it works -->
<section class="how-it-works">
    <div class="container">
        <h2 class="section-title">Our Simple 4-Step Process</h2>
        <div class="row justify-content-center">

            <!-- Step 1 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div class="step-card h-100">
                    <div class="step-number">Step 1</div>
                    <div class="step-image" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h4 class="step-title">Step 1 – Quick Online Questionnaire</h4>
                    <p class="step-description">
                        Fill out a secure health and lifestyle form from the comfort of your home.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div class="step-card h-100">
                    <div class="step-number">Step 2</div>
                    <div class="step-image" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h4 class="step-title">Step 2 – Professional Review</h4>
                    <p class="step-description">
                        A qualified UK wellness specialist reviews your information to confirm next steps.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div class="step-card h-100">
                    <div class="step-number">Step 3</div>
                    <div class="step-image" style="background: linear-gradient(135deg, #5fa2bc 0%, #1bacba 100%);">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h4 class="step-title">Step 3 – Personalised Wellness Plan</h4>
                    <p class="step-description">
                        If appropriate, you’ll receive a tailored wellness recommendation through a licensed UK provider.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="mb-4 col-lg-3 col-md-6">
                <div class="step-card h-100">
                    <div class="step-number">Step 4</div>
                    <div class="step-image" style="background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="step-title">Step 4 – Fast & Private Delivery</h4>
                    <p class="step-description">
                        Wellness solutions are typically delivered discreetly within 1–2 working days.
                    </p>
                </div>
            </div>

        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('consultation.index') }}" class="px-5 py-3 btn cta-button btn-lg">
                Start Your Consultation Now
            </a>
        </div>
    </div>
</section>

    <!-- Trust Section -->
    <section class="trust-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="trust-title">UK registered pharmacy</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="trust-title">UK licensed treatments</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="trust-item">
                        <div class="trust-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="trust-title">Trusted by 10k+ patients</div>
                    </div>
                </div>
            </div>

       <div class="mt-4 row justify-content-center">
    <div class="text-center col-md-10">
        <div class="flex-wrap gap-4 d-flex align-items-center justify-content-center">
            <!-- Registered Pharmacy Logo -->
            <a href="https://www.pharmacyregulation.org/registers/pharmacy/registrationnumber/9012620" target="_blank">
                <img src="{{ asset('front-end/assets/imgs/page/registered-number.png') }}"
                     alt="Registered Company Logo" height="60">
            </a>

            <!-- DICE Logo -->
            <a href="https://digitalclinicalexcellence.com/" target="_blank">
                <img src="{{ asset('front-end/assets/imgs/page/dice_2.webp') }}"
                     alt="Digital Clinical Excellence" height="60">
            </a>

            <!-- LegitScript Badge -->
            <a href="https://www.legitscript.com/websites/?checker_keywords=myweightlosscentre.co.uk"
               target="_blank"
               title="Verify LegitScript Approval for www.myweightlosscentre.co.uk">
                <img src="https://static.legitscript.com/seals/44548632.png"
                     alt="Verify Approval for www.myweightlosscentre.co.uk"
                     width="73" height="79"/>
            </a>

            <!-- DMCA Badge -->
            <a href="//www.dmca.com/Protection/Status.aspx?ID=e3ec7c7b-bec7-40c7-9a60-c5a5d0e3955b"
               title="DMCA.com Protection Status"
               class="dmca-badge">
                <img src="https://images.dmca.com/Badges/dmca-badge-w150-5x1-06.png?ID=e3ec7c7b-bec7-40c7-9a60-c5a5d0e3955b"
                     alt="DMCA.com Protection Status" />
            </a>
            <script src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"></script>
        </div>
    </div>
</div>
        </div>
    </section>
<!-- Trust & Safety Section -->
<section class="py-5 trust-safety-section">
    <div class="container">
        <h2 class="mb-4 text-center section-title">Your Safety Is Our Priority</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <ul class="list-unstyled fs-5">
                    <li>✔ Partnered with regulated UK wellness providers</li>
                    <li>✔ All wellness solutions are securely handled by trained professionals</li>
                    <li>✔ Your personal details are encrypted and managed with strict confidentiality</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Disclaimer Section -->
<section class="py-5 disclaimer-section bg-light">
    <div class="container">
        <h2 class="mb-4 text-center section-title">Important Notice</h2>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <p class="text-center fs-6 text-muted">
All solutions are offered following a professional review and are only made available if appropriate for your needs. We do not directly sell any regulated wellness items.
Our role is to connect you with licensed UK providers for safe and compliant service.
                </p>
            </div>
        </div>
    </div>
</section>

   <!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How effective are weight management programmes?
                            </button>
                        </h3>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Effectiveness varies for each individual. Your consultation helps determine if treatment is suitable for you.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Are there any side effects?
                            </button>
                        </h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Possible side effects depend on the treatment prescribed. Full details will be shared before you start.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How long does delivery take?
                            </button>
                        </h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                If approved, partner pharmacies usually dispatch within 1–2 working days.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Do I need to see a doctor in person?
                            </button>
                        </h3>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No, your online consultation is reviewed by licensed prescribers.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Is my information secure?
                            </button>
                        </h3>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes – we use encrypted technology to keep your data safe.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                What payment methods do you accept?
                            </button>
                        </h3>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Visa, Mastercard, Discover, and other secure online payments.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>

        // Smooth scroll for anchor links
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
    </script>
@endsection
