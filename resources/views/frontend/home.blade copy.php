@extends('layouts.ecommerce')
@section('content')
    <!-- Weight Loss Section -->
    <section class="weight-loss-section py-5">
        <div class="container">
            <h2 class="text-center pt-5 d-none">Featured Product</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 p-4" id="featuredProductsContainer">
                @foreach($featuredProducts as $product)
                    @php
                        $hasDiscount = !empty($product->discounts) && $product->discounts->isNotEmpty();
                        $originalPrice = $product->price;
                        $discountedPrice = $hasDiscount ?
                            $originalPrice - ($originalPrice * $product->discounts->first()->percentage / 100) :
                            $originalPrice;
                        $discountPercentage = $hasDiscount ? $product->discounts->first()->percentage : 0;
                        $category = $product->category->name ?? 'Supplements';
                        $productImage = $product->files->isNotEmpty() ?
                            asset('storage/' . ($product->files->where('is_main', true)->first()->filepath ??
                            $product->files->first()->filepath)) :
                            asset('images/default-product.jpg');
                    @endphp

                    <div class="col product-item"
                         data-name="{{ $product->title }}"
                         data-price="{{ $originalPrice }}"
                         data-date="{{ $product->created_at->format('Y-m-d') }}"
                         data-category="{{ strtolower($category) }}">
                        <div class="product-card">
                            <img src="{{ $productImage }}" alt="product-image" class="product-img">

                            <div class="product-details">
                                <div class="product-category">{{ $category }}</div>
                                <h3 class="product-title">{{ $product->title }}</h3>

                                <div class="product-price">
                                    @if($hasDiscount && $discountedPrice < $originalPrice)
                                        <span class="original-price text-muted" style="text-decoration: line-through;">
                                            £{{ number_format($originalPrice, 2) }}
                                        </span>
                                        <span class="discounted-price text-danger">
                                            £{{ number_format($discountedPrice, 2) }}
                                        </span>
                                    @else
                                        <span class="product-price">£{{ number_format($originalPrice, 2) }}</span>
                                    @endif
                                </div>

                                <!-- Discount Badge (Optional) -->
                                @if($hasDiscount && $discountPercentage)
                                    <span class="discount-badge">{{ $discountPercentage }}% OFF</span>
                                @endif

                                <a href="{{ route('products.show', $product->slug) }}" class="p-learn-more-btn secondary">Learn More</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row p-4 d-none">
                <!-- Column 1 -->
                <h2>Special Offers</h2>
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm d-flex align-items-start justify-content-end p-4"
                         style="height: 350px;
                                background-image: url('{{ asset('front-end/assets/imgs/page/special-offers1.png') }}');
                                background-size: cover;
                                background-repeat: no-repeat;
                                background-position: center;">
                        <a href="#" class="btn btn-learn-more">Learn More</a>
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="col-12 col-md-6">
                    <div class="card border-0 shadow-sm d-flex align-items-start justify-content-end p-4"
                         style="height: 350px;
                                background-image: url('{{ asset('front-end/assets/imgs/page/special-offers2.png') }}');
                                background-size: cover;
                                background-repeat: no-repeat;
                                background-position: center;">
                        <a href="#" class="btn btn-learn-more">Learn More</a>
                    </div>
                </div>
            </div>


        </div>
    </section>
   <!-- Journey Section -->
<div class="py-5" style="background-color: #53C0CA; border-top-left-radius: 100px;">
            <h2 class="text-center pt-5">From Start to Support</h2>
    <div class="container">
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-12 col-md-4 d-flex flex-column align-items-center text-center">
                <div class="jurney-card">
                    <div class="bg-white shadow-sm d-flex align-items-center justify-content-center"
                         style="width: 100%; height: 256px; border-radius: 10px;">
                        <img src="{{ asset('front-end/assets/imgs/page/Achievment-1.png') }}"
                             alt="Step .png"
                             class="img-fluid"
                             style="width:271px; height:202px;">
                    </div>
                    <div class="mt-3 text-start">
                        <h5 class="fw-bold text-light">Complete Your Online Assessment</h5>
                        <p class="mb-0 text-light">
Fill in our quick and confidential health questionnaire.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-12 col-md-4 d-flex flex-column align-items-center text-center">
                <div class="jurney-card">
                    <div class="bg-white shadow-sm d-flex align-items-center justify-content-center"
                         style="width: 100%; height: 256px; border-radius: 10px;">
                        <img src="{{ asset('front-end/assets/imgs/page/Achievment-2.png') }}"
                             alt="Step 2"
                             class="img-fluid"
                             style="width:271px; height:202px;">
                    </div>
                    <div class="mt-3 text-start">
                        <h5 class="fw-bold text-light">Assessment by Our Experts</h5>
                        <p class="mb-0 text-light">
                            Our licensed prescribers will carefully review your consultation and complete a full assessment to recommend the most suitable treatment plan for you.
                     </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-12 col-md-4 d-flex flex-column align-items-center text-center">
                <div clss="jurney-card">
                    <div class="bg-white shadow-sm d-flex align-items-center justify-content-center"
                         style="width: 100%; height: 256px; border-radius: 10px;">
                        <img src="{{ asset('front-end/assets/imgs/page/Achievment-3.png') }}"
                             alt="Step 3"
                             class="img-fluid"
                             style="width:271px; height:202px;">
                    </div>
                    <div class="mt-3 text-start">
                        <h5 class="fw-bold text-light">Personalised Treatment Plan</h5>
                        <p class="mb-0 text-light">
 Once approved by our prescribers, a personalised weight management plan will be provided.
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Button -->
        <div class="text-center mt-4">
            <a href="{{ route('consultation.index') }}" class="btn btn-light px-5 py-2 fw-semibold consultation-cta-btn" style="background-color:white !important; color:black !important; padding:14px !important; font-size:10px;">
              Start Your Weight Management Consultation Now
            </a>
        </div>
    </div>
</div>
<!-- Deal of the Week Section (Slider) -->
<section class="py-5 d-none">
    <div class="container">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="d-inline-block me-3 align-middle pt-5">Deal Of The Week</h2>
            <div class="d-inline-flex gap-2 align-items-center">
                <div class="bg-custom-time text-white px-3 py-1 rounded"><span id="days">00</span><br><small>Days</small></div>
                <div class="bg-custom-time text-white px-3 py-1 rounded"><span id="hours">08</span><br><small>Hours</small></div>
                <div class="bg-custom-time text-white px-3 py-1 rounded"><span id="minutes">00</span><br><small>Minutes</small></div>
                <div class="bg-custom-time text-white px-3 py-1 rounded"><span id="seconds">00</span><br><small>Seconds</small></div>
            </div>
        </div>
        <div id="dealOfWeekCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @php
                    $chunks = $weekDealProducts->chunk(2);
                @endphp

                @foreach($chunks as $key => $chunk)
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                        <div class="row g-4">
                            @foreach($chunk as $product)
                                <div class="col-md-6">
                                    <div class="border rounded shadow-sm">
                                        <div class="row">
                                            <div class="col-md-6 position-relative">
                                                <span class="badge sales-badge position-absolute top-0 start-0 p-2 mt-3 ms-4">Sale</span>
                                                @if($product->files->isNotEmpty())
                                                    <img style="width: 100%; height: 302px;"
                                                        src="{{ asset('storage/' . $product->files->where('is_main', true)->first()->filepath ?? $product->files->first()->filepath) }}"
                                                        alt="{{ $product->title }}" class="img-fluid">
                                                @else
                                                    <img style="width: 100%; height: 302px;"
                                                        src="{{ asset('front-end/assets/imgs/page/week-deal.png') }}"
                                                        alt="Product" class="img-fluid">
                                                @endif
                                            </div>
                                            <div class="col-md-6 p-4">
                                                <h5 class="fw-bold mb-1">{{ $product->title }}</h5>
                                                <h5 class="mb-2">
                                                    @if($product->discounts->isNotEmpty())
                                                        £{{ number_format($product->price - ($product->price * $product->discounts->first()->percentage / 100), 2) }}
                                                        <del class="text-muted">£{{ number_format($product->price, 2) }}</del>
                                                    @else
                                                        £{{ number_format($product->price, 2) }}
                                                    @endif
                                                </h5>
                                                <ul class="list-unstyled text-muted mb-2 pt-2">
                                                    @if(!empty($product->additional_info) && is_array($product->additional_info))
                                                        @foreach(array_slice($product->additional_info, 0, 3) as $info)
                                                            <li><i class="bi bi-chevron-right"></i> {{ $info['value'] }}</li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-primary btn-sm d-flex align-items-center mt-4 p-4" style="width: 180px; height: 40px;color: #184363; border-radius: 72px;background: #EDF4F6;border:none;font-size: 17px; font-weight: bold; text-decoration:none;">
                                                    <i class="bi bi-cart-fill me-2"></i> Learn More
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev custom-control-pharma" type="button" data-bs-target="#dealOfWeekCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next custom-control-pharma" type="button" data-bs-target="#dealOfWeekCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>
<!-- BMI Calculator Section -->
<section class="bmi-section" id="bmi-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="bmi-title"> Check Your BMI and Make Informed Decisions for Your Wellness
</h2>
                <p class="bmi-subtitle">Start by checking your BMI and exploring safe and suitable options, supported by GPhC-registered medical practitioners
</p>

                <div class="bmi-card">
                    <h3 class="bmi-form-title">Find out what your BMI indicates</h3>
                    <form id="bmiForm">
                        <div class="mb-3">
                            <label class="form-label">Select Unit</label>
                            <select id="unitSystem" class="form-select">
                                <option value="metric" selected>Metric (kg / cm)</option>
                                <option value="imperial">Imperial (st / ft)</option>
                            </select>
                        </div>

                        <!-- Metric Inputs -->
                        <div class="row" id="metricInputs">
                            <div class="col-md-6">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" id="weightMetric" class="form-control" placeholder="Enter your weight">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Height (cm)</label>
                                <input type="number" id="heightMetric" class="form-control" placeholder="Enter your height">
                            </div>
                        </div>

                        <!-- Imperial Inputs (initially hidden) -->
                        <div class="row" id="imperialInputs" style="display: none;">
                            <div class="col-md-6">
                                <label class="form-label">Weight</label>
                                <div class="d-flex gap-2">
                                    <input type="number" id="stone" class="form-control" placeholder="Stone">
                                    <input type="number" id="pound" class="form-control" placeholder="Pounds">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Height</label>
                                <div class="d-flex gap-2">
                                    <input type="number" id="feet" class="form-control" placeholder="Feet">
                                    <input type="number" id="inches" class="form-control" placeholder="Inches">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="calculate-btn mt-3">Calculate</button>
                    </form>


                    <!-- Results Section (Initially Hidden) -->
                    <div id="bmiResults" class="bmi-results mt-4" style="display: none;">
                        <div class="result-card">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h4 class="result-title">Your Current BMI</h4>
                                    <div class="bmi-value" id="currentBmi">--</div>
                                    <div class="bmi-category" id="bmiCategory">--</div>
                                </div>
                                <div class="col-md-6">
                                    <h4 class="result-title">With 15% Weight Loss</h4>
                                    <div class="target-weight" id="targetWeight">--</div>
                                    <div class="target-bmi" id="targetBmi">--</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="bmi-note mt-3">BMI is a helpful indicator of your weight range. For a deeper understanding of your weight and personalised medical solutions, start an online consultation with a <a href="#">My Weight Loss</a> expert today.</p>
                </div>
            </div>
            <div class="col-lg-6 bmi-image">
                <img src="{{ asset('front-end/assets/imgs/theme/Bmi-cal-image.png') }}" alt="Doctor and Patient" class="img-fluid rounded-3">
            </div>
        </div>
    </div>
</section>

<!-- Articles Section -->
<section class="articles-section" id="article-section">
    <div class="container">
        <h2 class="section-title">Recent Articles</h2>
        <div class="row">
            @foreach($recentArticles->take(3) as $article)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="article-card">
                        <span class="article-tag">{{ $article['category'] ?? 'MEDICAL THERAPY' }}</span>

                        @if(isset($article['featured_image']) && $article['featured_image'])
                            @if($article['is_dynamic'] ?? false)
                                {{-- Dynamic article from database --}}
                                <img src="{{ asset('storage/' . $article['featured_image']) }}"
                                     alt="{{ $article['title'] }}"
                                     class="article-img">
                            @else
                                {{-- Static article --}}
                                <img src="{{ asset($article['featured_image']) }}"
                                     alt="{{ $article['title'] }}"
                                     class="article-img">
                            @endif
                        @else
                            <img src="{{ asset('front-end/assets/imgs/blog/consultant 1.png') }}"
                                 alt="{{ $article['title'] }}"
                                 class="article-img">
                        @endif

                        <div class="article-body">
                            <h5 class="article-title">{{ $article['title'] }}</h5>

                            @if(isset($article['excerpt']) && $article['excerpt'])
                                <p class="article-excerpt">{{ Str::limit($article['excerpt'], 100) }}</p>
                            @endif

                            <div class="article-meta mb-3">
                                @if(isset($article['created_at']))
                                    <span class="text-muted small">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        @if(is_object($article['created_at']))
                                            {{ $article['created_at']->format('M d, Y') }}
                                        @else
                                            {{ date('M d, Y', strtotime($article['created_at'])) }}
                                        @endif
                                    </span>
                                @endif

                                @if(isset($article['reading_time']) && $article['reading_time'])
                                    <span class="text-muted small ms-3">
                                        <i class="far fa-clock me-1"></i>
                                        {{ $article['reading_time'] }} min read
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('blog.show', $article['slug']) }}" class="read-more">
                                READ MORE <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- View All Articles Button -->
        <div class="text-center mt-4 d-none">
            <a href="{{ url('/') }}#article-section" class="btn btn-outline-primary px-4 py-2">
                View All Articles <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<div class="card-container" style="background-color: #FFFFFF">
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
Yes, our programme supports those living with obesity and related health issues. We begin with a full health assessment to understand your needs, then create a plan focused on improving your health safely and steadily for long-term wellness.
            </p>
        </div>
    </div>
        <!-- Card 2 -->
        <div class="card custom-card card-2">
            <div class="card-body">
                <h5 class="card-title">What’s included in a personalised weight loss plan?</h5>
                <p class="card-text">
Each plan is personalised based on your health, BMI, and lifestyle. It may include medical weight loss treatments. Our goal is to help you keep in shape with a plan that fits your routine and supports your well-being every step of the way.
                </p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="card custom-card card-3">
            <div class="card-body">
                <h5 class="card-title">How do I know if this programme is right for me?</h5>
                 <p class="card-text">
We start with a comprehensive health check, including your BMI, medical history, lifestyle, and goals. Our expert team then assesses whether our non-surgical weight management programme is suitable for you. We recommend only safe, realistic plans designed to help you improve your health and feel more confident in your body.
                 </p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="card custom-card card-4">
            <div class="card-body">
                <h5 class="card-title">Are your treatments surgical?</h5>
                 <p class="card-text">
No, none of our treatments involve surgery. We provide non-surgical, medically supervised weight management solutions. After assessing your BMI and overall health, our trusted experts may suggest safe, approved medication as part of a personalised plan focused on sustainable weight loss without the risks or downtime of surgery.
                </p>
            </div>
        </div>

        <!-- Card 5 -->
        <div class="card custom-card card-5">
            <div class="card-body">
                <h5 class="card-title">Who will I be working with during the programme?</h5>
                 <p class="card-text">
You’ll be supported by qualified GPhC-registered healthcare professionals who specialise in weight management. All prescribed medication is dispensed by licensed UK or Northern Irish pharmacies. Our team is dedicated to providing you with trusted advice, real support, and personalised care throughout your journey to better health.
                  </p>
            </div>
        </div>
    </div>
<!-- Cookie Consent -->
<div class="cookie-consent">
    <p class="cookie-text">Website use cookies to enhance your experience. By continuing to visit this site you agree to our use of cookies. <a href="#">More Info</a></p>
    <button class="cookie-btn">Got It!</button>
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to calculate time remaining for 8-hour cycles
        function getTimeRemaining() {
            const now = new Date();

            // Get hours passed since midnight
            const hoursPassed = now.getHours() * 3600 + now.getMinutes() * 60 + now.getSeconds();

            // Calculate which 8-hour cycle we're in (0, 1, or 2)
            const currentCycle = Math.floor(hoursPassed / (8 * 3600));

            // Calculate when the next cycle starts
            const nextCycleStart = (currentCycle + 1) * 8 * 3600;

            // Calculate seconds remaining until next cycle
            let secondsRemaining = nextCycleStart - hoursPassed;

            // If we're in the last cycle of the day, we need to add time until midnight
            if (currentCycle === 2) {
                secondsRemaining = 24 * 3600 - hoursPassed;
            }

            // Calculate days, hours, minutes, seconds
            const days = 0; // We're using a 8-hour cycle, so days will always be 0
            const hours = Math.floor(secondsRemaining / 3600);
            const minutes = Math.floor((secondsRemaining % 3600) / 60);
            const seconds = Math.floor(secondsRemaining % 60);

            return {
                days: days,
                hours: hours,
                minutes: minutes,
                seconds: seconds
            };
        }

        // Function to update the countdown
        function updateCountdown() {
            const t = getTimeRemaining();

            document.getElementById('days').innerHTML = ('0' + t.days).slice(-2);
            document.getElementById('hours').innerHTML = ('0' + t.hours).slice(-2);
            document.getElementById('minutes').innerHTML = ('0' + t.minutes).slice(-2);
            document.getElementById('seconds').innerHTML = ('0' + t.seconds).slice(-2);

            // Update every second
            setTimeout(updateCountdown, 1000);
        }

        // Start the countdown
        updateCountdown();
    });
    </script>
