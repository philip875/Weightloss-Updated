@extends('layouts.ecommerce')
@section('page_title', 'Regulated Complainse')
@section('content')
    <style>
        /* Section Styling */
        .section {
            padding: 80px 0;
        }

        .section-alt {
            background-color: var(--light-bg);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
            border-radius: 2px;
        }

        .section-subtitle {
            font-size: 1.125rem;
            color: var(--text-muted);
            margin-bottom: 3rem;
            max-width: 600px;
        }

        /* Cards */
        .modern-card {
            background: var(--white);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            height: 100%;
        }

        .modern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 60px rgba(83, 192, 202, 0.15);
        }

        /* Regulation Section */
        .regulation-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--white);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .regulation-badge i {
            margin-right: 0.5rem;
        }

        .verification-badge {
            background: var(--light-bg);
            border: 2px solid var(--primary-color);
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            margin-top: 2rem;
        }

        .verification-badge img {
            max-height: 80px;
            margin-bottom: 1rem;
        }

        /* Pharmacist Section */
        .pharmacist-card {
            background: linear-gradient(135deg, var(--white) 0%, var(--light-bg) 100%);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .pharmacist-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--primary-dark));
        }


        .pharmacist-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .pharmacist-role {
            color: var(--text-muted);
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .registration-info {
            background: var(--primary-color);
            color: var(--white);
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 1.5rem;
        }

        /* Modern Slider */
        .modern-slider {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .slider-item {
            background: var(--white);
            padding: 3rem;
            min-height: 300px;
            display: flex;
            align-items: center;
        }

        .slider-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: var(--white);
            margin-right: 2rem;
            flex-shrink: 0;
            box-shadow: 0 10px 30px var(--primary-shadow);
        }

        .slider-content h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .slider-content p {
            color: var(--text-muted);
            line-height: 1.7;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 1;
            transition: all 0.3s ease;
        }

        .carousel-control-prev {
            left: -25px;
        }

        .carousel-control-next {
            right: -25px;
        }

        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: var(--primary-dark);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-indicators {
            bottom: -50px;
        }

        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary-color);
            border: none;
            margin: 0 5px;
            opacity: 0.5;
            transition: all 0.3s ease;
        }

        .carousel-indicators button.active {
            opacity: 1;
            transform: scale(1.2);
        }

        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            color: var(--white);
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px var(--primary-shadow);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px var(--primary-shadow);
            color: var(--white);
        }

        .btn-outline-custom {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            background: transparent;
        }

        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* Stats Section */
        .stats-item {
            text-align: center;
            padding: 2rem 1rem;
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.875rem;
        }

        /* Image Styling */
        .feature-image {
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            height: auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .section {
                padding: 60px 0;
            }

            .section-title {
                font-size: 2rem;
            }

            .modern-card {
                padding: 2rem;
                margin-bottom: 2rem;
            }

            .slider-item {
                padding: 2rem;
                flex-direction: column;
                text-align: center;
            }

            .slider-icon {
                margin-right: 0;
                margin-bottom: 1.5rem;
            }

            .carousel-control-prev,
            .carousel-control-next {
                display: none;
            }

            .pharmacist-card {
                padding: 2rem;
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 60px 0 40px;
            }

            .hero-title {
                font-size: 2rem;
            }

            .section {
                padding: 40px 0;
            }

            .modern-card {
                padding: 1.5rem;
            }
        }

        /* Animation Classes */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>


    <!-- Regulation Section -->
    <section id="regulation" class="section" >
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="fade-in">
                        <div class="regulation-badge">
                            <i class="fas fa-shield-alt"></i>
                            Fully Regulated & Compliant
                        </div>
                        <h2 class="section-title">How My Weight Loss Centre (MWLC) is Regulated?</h2>
                        <p class="section-subtitle">Operating under the highest standards of pharmaceutical regulation and
                            patient safety.</p>

                        <div class="modern-card">
                            <p><strong>My Weight Loss Centre</strong> operates under United Healthcare 4U Ltd and is fully
                                regulated by the General Pharmaceutical Council (GPhC), the governing body responsible for
                                setting and maintaining standards in UK pharmacy practice.</p>

                            <p>We are registered with the GPhC under number <strong>9012620</strong>, which ensures our
                                clinical operations meet the strict regulatory standards set by the council. This includes
                                adhering to professional guidelines for the prescribing and supply of medications, ensuring
                                patient safety and care at every step.</p>

                            <div class="mt-4 p-3 bg-light rounded-3">
                                <h6 class="fw-bold mb-2"><i class="fas fa-map-marker-alt text-primary me-2"></i>Our
                                    Registered Address:</h6>
                                <p class="mb-0">28 The Village, Maisies Way, South Normanton, Alfreton, Derbyshire, DE55
                                    2DS, United Kingdom</p>
                            </div>

                            <p class="mt-3">Our clinical team includes GPhC-registered professionals, maintaining full
                                compliance with UK pharmaceutical laws and ethical standards. The GPhC also maintains a
                                public register of licensed pharmacists, technicians, and pharmacy premises, updated
                                regularly to reflect current registration statuses.</p>

                            <div class="alert alert-info mt-4">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Important:</strong> We only serve patients within the United Kingdom and exclusively
                                offer prescription weight loss treatments.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 mt-5">
                    <div class="text-center fade-in">
                        <img src="{{ asset('front-end/assets/imgs/page/registered-number.png') }}"
                            alt="Regulation Illustration" class="feature-image mb-4" style="width: 50% !important;">
                        <div class="verification-badge">
                             <img src="{{ asset('front-end/assets/imgs/page/GPC.svg') }}"
                            alt="Regulation Illustration" class="feature-image mb-4">
                            <h6 class="fw-bold text-uppercase mb-3">Verified Registration</h6>
                            <a href="https://www.pharmacyregulation.org/registers/pharmacy/registrationnumber/9012620"
                                target="_blank" class="btn-outline-custom">
                                <i class="fas fa-external-link-alt me-2"></i>View GPhC Registration
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Pharmacists Section -->
    <section class="section section-alt">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="section-title">Our Pharmacists</h2>
                <p class="section-subtitle mx-auto">Meet our qualified team of healthcare professionals committed to your
                    safety and wellbeing.</p>
            </div>

            <div class="row justify-content-center mb-5">
                <div class="col-lg-10">
                    <div class="modern-card fade-in">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-3 mb-md-0">
                                <i class="fas fa-user-md text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <div class="col-md-10">
                                <p>Our team of pharmacists is fully qualified, registered with the General Pharmaceutical
                                    Council (GPhC), and brings extensive experience from both online and community pharmacy
                                    settings. They oversee daily operations, ensuring the safe supply of over-the-counter
                                    medicines and the accurate dispensing of prescriptions.</p>
                                <p class="mb-0">Several members of our team are also qualified independent prescribers,
                                    allowing us to offer a broader range of treatments while maintaining full compliance
                                    with modern healthcare regulations.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Today's Pharmacist -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="pharmacist-card fade-in">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold registration-info mb-3">Today's Pharmacist</h3>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                <div class="pharmacist-avatar">
                                    <i class="fas fa-user-md"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h4 class="pharmacist-name">Ali Awaad</h4>
                                <p class="pharmacist-role">Independent Prescribing Pharmacist (IPP)</p>
                                <div class="registration-info">
                                    GPhC Registration: 2484469
                                </div>
                                <p class="mb-3">All day today, this pharmacy will be overseen by the pharmacist to ensure prescriptions and medication sales are dispensed safely.</p>
                                <a href="#" class="btn-primary-custom">
                                    <i class="fas fa-certificate me-2"></i>Today's Responsible Pharmacist
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br><br>
            {{-- Rbakah --}}
             <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="pharmacist-card fade-in">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold registration-info mb-3">Today’s Prescriber</h3>
                        </div>
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                <div class="pharmacist-avatar">
                                    <i class="fas fa-user-md"></i>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h4 class="pharmacist-name">Rebekah Parker</h4>
                                <p class="pharmacist-role">Nurse & Clinical - Independent Prescriber (IP)</p>
                                <div class="registration-info">
                                  NMC Registration:  02I1881S
                                </div>
                                <p class="mb-3">All day today, this pharmacy will be overseen by the pharmacist to ensure prescriptions and medication sales are dispensed safely.</p>
                                <a href="#" class="btn-primary-custom">
                                    <i class="fas fa-certificate me-2"></i>Today’s Responsible Prescriber
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Who Can We Provide Treatment To? Section -->
    <section class="treatment-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2>Who Can We Provide Treatment To?</h2>
                    <p>We can provide over the counter and of the shelf medications to patients aged 16 and over, and
                        prescription medications to patients aged 18 years and over.</p>
                    <p>We deliver throughout the UK, and this goes for products from our store, repeat prescriptions, and
                        prescription medications from our clinic.</p>
                    <p>When you want to obtain either an over the counter or prescription medication, you'll order this a
                        check questionnaire with our healthcare team, usually one of our pharmacists or prescribers.</p>
                    <p>You'll need to answer some quick questions which will help our professionals get a better idea about
                        the state of your health and any conditions you may be suffering from.</p>
                    <p>This process is completely private and confidential, just as it would be when you consult with your
                        own local GP. This helps our pharmacists ensure we only send out medications that are safe,
                        effective, and the best possible choices for you.</p>
                </div>
                <div class="col-lg-5">
                    <img src="{{ asset('front-end/assets/imgs/page/treatment-provide-1.png') }}"
                        alt="Treatment Information" class="treatment-image">
                </div>
            </div>

            <div class="mt-5">
                <p>If our team decide that the medication you would prefer is not suitable for you for any reason they will
                    let you know and suggest some alternative treatments that will be a better fit for you and may be more
                    effective in treating your condition.</p>
                <p>In some very rare cases, medications may be prescribed for patients who are under the age of 18 but have
                    parental consent, or in cases where their conditions will need prescribe medications that they don't
                    believe will be right for you.</p>
                <p>In order to get the right medication from our team they sometimes ask you to provide extra information,
                    such as a valid form of identification, before they'll finalise your order. Don't worry, this extra
                    information will be treated with the same care and confidentiality as the rest of your order.</p>
                <p>Due to the nature of our online business, we are unfortunately unable to provide assistance to patients
                    who are in need of immediate medical care. In these cases, our team may advise that you seek an
                    alternative form of healthcare, like visiting your GP or A&E department.</p>
                <p>If our team think you would benefit from in-person or urgent care, we will let you know what we believe
                    would be the best course of action for you.</p>
                <p>Sometimes, you can need a face to face consultation with a medical professional and our team are more
                    than happy to advise that you use your local service if you need to.</p>
            </div>
        </div>
    </section>

    <!-- About Our Company Section -->
    <section class="section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="fade-in">
                        <h2 class="section-title">About Our Company</h2>
                        <p class="section-subtitle">Learn more about United Healthcare 4U Ltd and our commitment to the
                            community.</p>

                        <div class="modern-card">
                            <div class="row align-items-center mb-4">
                                <div class="col-md-2 text-center">
                                    <div class="slider-icon" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                        <i class="fas fa-building"></i>
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <h5 class="fw-bold  mb-2">United Healthcare 4U Ltd</h5>
                                    <p class="mb-0">myweightlosscentre is the online pharmacy brand owned and operated by
                                        United Healthcare 4U Ltd, trading under registration number
                                        <strong>07269545</strong>.</p>
                                </div>
                            </div>

                            <p>Our team operates from our base in Skelmersdale, Lancashire, employing from the local pool of
                                talent and creating jobs for the community. We're proud of our connection and integration
                                with our local community.</p>

                            <div class="row mt-4">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-heart text-danger me-3 mt-1"></i>
                                        <div>
                                            <h6 class="fw-bold">Community Support</h6>
                                            <p class="mb-0">Donating thousands of hand sanitizers to local schools and
                                                care homes during challenging times.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-leaf text-success me-3 mt-1"></i>
                                        <div>
                                            <h6 class="fw-bold">Environmental Responsibility</h6>
                                            <p class="mb-0">Organizing volunteer groups from our staff for community
                                                litter picking initiatives.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-5">
                    <div class="text-center fade-in">
                        <img src="{{ asset('front-end/assets/imgs/page/weightloss p/own branding image.png') }}"
                            alt="Our Company" class="feature-image" style="margin-top:30px !important;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Your Feedback Section -->
    <section class="section section-alt">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-5 mb-lg-0">
                    <div class="fade-in">
                        <h2 class="section-title">Your Feedback</h2>
                        <p class="section-subtitle">We value your input and use it to continuously improve our services.
                        </p>

                        <div class="modern-card">
                            <p>We love to hear feedback, both positive and negative! It helps steer us in the right
                                direction, make changes that will improve our systems, and keep up the good work where we
                                get things right.</p>



                            <div class="mt-4">
                                <a href="{{ route('contact-us.index') }}" class="btn-primary-custom me-3">
                                    <i class="fas fa-phone me-2"></i>Contact Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="fade-in">
                        <img src="{{ asset('front-end/assets/imgs/page/yourfeedback.png') }}" alt="Your Feedback"
                            class="feature-image">

                        <!-- Customer Testimonial Card -->
                        <div class="modern-card mt-4 d-none"
                            style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white;">
                            <div class="text-center">
                                <i class="fas fa-quote-left mb-3" style="font-size: 2rem; opacity: 0.7;"></i>
                                <p class="mb-3">"Excellent service and professional approach. The consultation process
                                    was thorough and the delivery was prompt."</p>
                                <div class="d-flex justify-content-center align-items-center">
                                    <div class="me-3">
                                        <div
                                            style="width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-user"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Sarah M.</h6>
                                        <small style="opacity: 0.8;">Verified Customer</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section"
        style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%); color: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="fade-in">
                        <h2 class="mb-3" style="color: white;">Ready to Start Your Weight Loss Journey?</h2>
                        <p class="mb-0" style="color: rgba(255,255,255,0.9); font-size: 1.125rem;">Get started with a
                            consultation from our qualified healthcare professionals today.</p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="fade-in">
                        <a href="{{ route('consultation.index') }}" class="btn btn-light btn-lg px-4 py-3"
                            style="color: var(--primary-color); font-weight: 600; border-radius: 50px;">
                            <i class="fas fa-play-circle me-2"></i>Start Consultation
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fade in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        // Observe all fade-in elements
        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Initialize carousel with custom settings
        const carousel = new bootstrap.Carousel('#regulatorsCarousel', {
            interval: 5000,
            wrap: true,
            touch: true
        });

        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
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

        // Add loading animation for images
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });
            img.style.opacity = '0.7';
            img.style.transition = 'opacity 0.3s ease';
        });

        // Enhanced carousel controls for mobile
        let startY = 0;
        let endY = 0;

        document.getElementById('regulatorsCarousel').addEventListener('touchstart', e => {
            startY = e.touches[0].clientY;
        });

        document.getElementById('regulatorsCarousel').addEventListener('touchend', e => {
            endY = e.changedTouches[0].clientY;
            const diffY = Math.abs(startY - endY);

            if (diffY > 50) { // Swipe threshold
                if (startY > endY) {
                    carousel.next();
                } else {
                    carousel.prev();
                }
            }
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroSection = document.querySelector('.hero-section');
            if (heroSection) {
                heroSection.style.transform = `translateY(${scrolled * 0.5}px)`;
            }
        });
    </script>
@endsection
