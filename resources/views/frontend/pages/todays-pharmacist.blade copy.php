@extends('layouts.ecommerce')
@section('content')
    <style>
        .header-banner {
            background-color: #e2f8fd;
            padding: 20px 0;
            border-bottom: 1px solid #d1e8f0;
        }

        .top-info-bar {
            background-color: #f8f9fa;
            padding: 5px 0;
            font-size: 14px;
            border-bottom: 1px solid #e9ecef;
        }

        .regulation-section {
            background-color: #e2f8fd;
            padding: 40px 0;
        }

        .pharmacist-section {
            padding: 40px 0;
            background-color: #ffffff;
        }

        .pharmacist-profile {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
        }

        .pharmacist-image {
            width: 200px;
            height: 200px;
            background-color: #e2f8fd;
            border-radius: 50%;
            margin: 0 auto;
            margin-top: 60px;
        }

        .btn-chemist {
            background-color: #e2f8fd;
            border-color: #e2f8fd;
            color: #103341;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            transition: all 0.3s;
        }

        .btn-chemist:hover {
            background-color: #d1e8f0;
            border-color: #d1e8f0;
        }

        .meet-team-btn {
            background-color: #ff3399;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: bold;
        }

        .meet-team-btn:hover {
            background-color: #e6007e;
            color: white;
        }

        .regulators-section {
            padding: 40px 0;
            background-color: #f8f9fa;
        }

        .treatment-section {
            background-color: #e2f8fd;
            padding: 40px 0;
        }

        .treatment-section h2,
        .about-company-section h2,
        .feedback-section h2 {
            color: #103341;
            margin-bottom: 30px;
        }

        .treatment-image {
            max-width: 100%;
            height: auto;
        }

        .about-company-section {
            padding: 40px 0;
            background-color: #fff;
        }

        .feedback-section {
            padding: 40px 0;
            background-color: #e2f8fd;
        }

        .contact-btn {
            background-color: #1a97d4;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            font-weight: bold;
        }

        .contact-btn:hover {
            background-color: #0c7db1;
            color: white;
        }

        button:hover {
            background: none;
            color: inherit;
            border: none;
            box-shadow: none;
            transform: none;
            cursor: default;
        }
    </style>
    <section class="regulation-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">How My Weight Loss Centre (MWLC) is Regulated?</h2>
                    <p>My Weight Loss Centre operates under United Healthcare 4U Ltd and is fully regulated by the General
                        Pharmaceutical Council (GPhC), the governing body responsible for setting and maintaining standards
                        in UK pharmacy practice.</p>
                    <p>We are registered with the GPhC under number 9012620, which ensures our clinical operations meet the
                        strict regulatory standards set by the council. This includes adhering to professional guidelines
                        for the prescribing and supply of medications, ensuring patient safety and care at every step.</p>
                    <p><strong>Our registered address is:</strong><br>
                        28 The Village, Maisies Way, South Normanton, Alfreton, Derbyshire, DE55 2DS, United Kingdom</p>
                    <p>Our clinical team includes GPhC-registered professionals, maintaining full compliance with UK
                        pharmaceutical laws and ethical standards. The GPhC also maintains a public register of licensed
                        pharmacists, technicians, and pharmacy premises, updated regularly to reflect current registration
                        statuses.</p>
                    <p>We are committed to maintaining the highest level of professional practice and delivering safe,
                        effective, and compliant healthcare services.</p>
                    <p class="fst-italic">Please note: We only serve patients within the United Kingdom and exclusively offer
                        prescription weight loss treatments.</p>
                    <div class="mt-4 text-center text-lg-start">
                        <h6 class="text-uppercase fw-bold">Verified Registration</h6>
                        <a href="https://www.pharmacyregulation.org/registers/pharmacy/registrationnumber/9012620"
                            target="_blank">
                            <img src="{{ asset('front-end/assets/imgs/page/registered-number.png') }}"
                                alt="Registered Company Logo" height="60">
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12 text-center">
                    <img src="{{ asset('front-end/assets/imgs/page/rule.png') }}" alt="Regulation Illustration"
                        class="img-fluid rounded shadow mb-3">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Pharmacists Section -->
    <section class="pharmacist-credentials py-5">
        <div class="container">
            <h2 class="text-center mb-4">Our Pharmacists</h2>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-light p-4 rounded">
                        <p>Our team of pharmacists is fully qualified, registered with the General Pharmaceutical Council
                            (GPhC), and brings extensive experience from both online and community pharmacy settings. They
                            oversee daily operations, ensuring the safe supply of over-the-counter medicines and the
                            accurate dispensing of prescriptions.</p>
                        <p>Several members of our team are also qualified independent prescribers, allowing us to offer a
                            broader range of treatments while maintaining full compliance with modern healthcare
                            regulations. We encourage you to explore their credentials and get to know the professionals
                            behind our trusted service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Today's Pharmacist Section -->
    <section class="pharmacist-section">
        <div class="container">
            <h2 class="text-center mb-5">Today's Pharmacist</h2>
            <div class="row justify-content-center">
                <div class="col-md-4 text-center">
                    <div class="pharmacist-image mb-3"></div>
                </div>
                <div class="col-md-6">
                    <div class="pharmacist-profile">
                        <h3 class="text-primary">Ali Awaad </h3>
                        <p><strong>GPhC Registration: 2484469</strong></p>
                        <h4>Pharmacist</h4>
                        <p><strong>Independent Prescribing Pharmacist (IPP) </strong></p>
                        <p>All day today, this pharmacy will be overseen by this pharmacist to ensure all NHS prescriptions
                            and medication sales are dispensed safely.</p>
                        <a href="{{ route('home') }}" target="_blank" class="btn btn-chemist">
                            Today's Responsible Pharmacist at My Weight Loss Centre
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Who Regulates Us Section (Slider) -->
    <section class="regulators-section">
        <div class="container">
            <h2 class="text-center mb-5">Who Regulates Us?</h2>
            <div id="regulatorsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <div class="col-md-10 mx-auto">
                                <div class="d-flex align-items-start mb-4">
                                    <div class="me-3" style="margin-top:45px">
                                        <img src="{{ asset('front-end/assets/imgs/page/pharmaceutical_logo.svg') }}"
                                            alt="Trustpilot Logo" class="img-fluid" style="max-width: 100px;">
                                    </div>
                                    <div>
                                        <p>When you make an order with us you'll be invited to leave us a Trustpilot review
                                            and add your voice to thousands of other customers that have our dedicated
                                            team's every day. These reviews help keep us accountable for our customer
                                            service standards. View more reviews here, and learn why how we can improve our
                                            service.</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row">
                            <div class="col-md-10 mx-auto">
                                <div class="d-flex align-items-start">
                                    <div class="me-3" style="margin-top:45px">
                                        <img src="{{ asset('front-end/assets/imgs/page/pharmaceutical_logo.svg') }}"
                                            alt="GPhC Logo" class="img-fluid" style="max-width: 100px;">
                                    </div>
                                    <div>
                                        <p>The General Pharmaceutical Council (GPhC) is the regulatory body for pharmacists
                                            and pharmacy staff in Great Britain. You can find our registration details on
                                            every page of our site, as well as the GPhC logo, which represents that we have
                                            met all of the standards and regulations that we are expected to follow. Click
                                            the link below to find out more about the standards expected by the GPhC and
                                            passed their regular inspections for professionalism, quality, and safety.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev custom-control-pharma" type="button"
                    data-bs-target="#regulatorsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next custom-control-pharma" type="button"
                    data-bs-target="#regulatorsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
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
                    <img src="{{ asset('front-end/assets/imgs/page/treatment-provide-1.png') }}" alt="Treatment Information"
                        class="treatment-image">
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
    <section class="about-company-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <h2>About Our Company</h2>
                    <p>myweightlosscentre is the online pharmacy brand and it's owned and operated by a company called
                        United Healthcare 4U Ltd. Trading Limited trades under the registration number 07269545.</p>
                    <p>Our team all operates out of our base in Skelmersdale, Lancashire, employing from the local pool of
                        talent and creating jobs for the community. We're proud of our connection and integration with our
                        local community, helping out where we can with initiatives like donating thousands of hand
                        sanitisers to local schools and care homes and organising a group of volunteers from our staff to go
                        litter picking.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Your Feedback Section -->
    <section class="feedback-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2>Your Feedback</h2>
                    <p>We love to hear feedback, both positive and negative! It helps steer us in the right direction, make
                        changes that will improve our systems, and keep up the good work where we get things right.</p>
                    <p>There are a few ways you can provide feedback to our team. For starters, you'll be sent an email
                        after you place an order asking for your feedback about your experience.</p>
                    <p>You can also make your voice heard on independent feedback platforms like Trustpilot and Google
                        Reviews, our team check up on them regularly to make sure we are maintaining our high standards.</p>
                    <p>And of course, you can always get in touch with our customer service team, we are happy to hear your
                        thoughts, and answer any questions you may have about our services.</p>
                    <a href="#" class="contact-btn mt-3">Contact Us</a>
                </div>
                <div class="col-lg-5">
                    <img src="{{ asset('front-end/assets/imgs/page/yourfeedback.png') }}" alt="Your Feedback"
                        class="img-fluid">
                </div>
            </div>
        </div>
    </section>
@endsection
