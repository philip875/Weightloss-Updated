  <!-- Professional Hero Slider Section - Kept Exactly As You Had It -->
    <section class="hero-slider">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            <!-- Carousel Indicators -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            </div>

            <!-- Carousel Items -->
            <div class="carousel-inner">
                <!-- Slide 1 - Your Weight Loss Banner -->
                <div class="carousel-item active">
                    <img src="{{ asset('front-end/assets/imgs/banner/My_Weight_Lose_Baner_1.png') }}" alt="Weight Loss Banner" class="d-block">
                </div>

                <!-- Slide 2 - Professional Business -->
                <div class="carousel-item">
                    <img src="front-end/assets/imgs/banner/My Weight Lose Baner 2.png" alt="Health Professional" class="d-block">
                </div>

                <!-- Slide 3 - Medical Consultation -->
                <div class="carousel-item">
                    <img src="front-end/assets/imgs/banner/My Weight Lose Baner 3..png" alt="Medical Consultation" class="d-block">
                </div>

                <!-- Slide 4 - Healthy Lifestyle -->
                <div class="carousel-item">
                    <img src="front-end/assets/imgs/banner/My Weight Lose Baner 3..png" alt="Healthy Lifestyle" class="d-block">
                </div>
            </div>

            <!-- Carousel Controls -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
                <span class="visually-hidden">Next</span>
            </button>

            <!-- Call to Action Button -->
            <div class="cta-container">
                <a href="{{ route('consultation.index') }}" class="cta-button">
                    <i class="fas fa-rocket me-2"></i>
                    Start Your Transformation
                </a>
            </div>
        </div>
    </section>
