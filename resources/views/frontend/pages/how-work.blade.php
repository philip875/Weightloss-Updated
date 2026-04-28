@extends('layouts.ecommerce')
@section('page_title', 'How It Works')
@section('content')
<div class="container-fluid py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h1 class="text-center mb-5">How Our Online Weight Loss Prescription Service Works</h1>
            <p class="lead text-center mb-5">Achieving your weight loss goals has never been more accessible. Our streamlined online service connects you with licensed UK prescribers to provide safe and effective weight loss medications—all from the comfort of your home.</p>

            <div class="row mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    {{-- <img src="{{ asset('images/consultation.jpg') }}" alt="Online Consultation" class="img-fluid rounded shadow"> --}}
                </div>
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <div class="process-step">
                        <h3><span class="badge pages-bg rounded-circle">1</span> Complete a Quick Online Consultation</h3>
                        <p>Fill out a brief online consultation. This process involves answering a few straightforward questions about your medical history and current health status. It's similar to what you'd discuss during a GP visit but can be completed in just a few minutes.</p>
                    </div>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0">
                    {{-- <img src="{{ asset('images/treatment.jpg') }}" alt="Select Treatment" class="img-fluid rounded shadow"> --}}
                </div>
                <div class="col-lg-6 order-lg-1 d-flex flex-column justify-content-center">
                    <div class="process-step">
                        <h3><span class="badge pages-bg rounded-circle">2</span> Select Your Treatment</h3>
                        <p>Begin by browsing our selection of clinically approved weight loss medications. Whether you're interested in options like Mounjaro (Tirzepatide), Wegovy (Semaglutide), or other effective treatments, select the one that aligns with your health objectives.</p>
                    </div>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    {{-- <img src="{{ asset('images/delivery.jpg') }}" alt="Home Delivery" class="img-fluid rounded shadow"> --}}
                </div>
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <div class="process-step">
                        <h3><span class="badge pages-bg rounded-circle">3</span> Receive Your Medication at Home</h3>
                        <p>Once approved, your prescription is issued and your medication is delivered discreetly to your door. Ensuring a fast, confidential, & hassle-free convenient service.</p>
                    </div>
                </div>
            </div>

            <div class="bg-light p-4 p-md-5 rounded shadow-sm mb-5 text-center">
                <h2 class="mb-4">No appointments, no waiting rooms—just expert care and clinically proven treatments delivered with convenience</h2>
                <a href="{{ route('consultation.index') }}" class="btn pages-bg btn-lg mt-3">Start Your Consultation Now</a>
            </div>

            <div class="row mb-5">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-shield-alt pages-content fa-3x mb-3"></i>
                            <h4>Licensed UK Prescribers</h4>
                            <p>Our treatments are prescribed by fully qualified and licensed medical professionals in the UK.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-clock pages-content fa-3x mb-3"></i>
                            <h4>Quick & Convenient</h4>
                            <p>Complete your consultation in minutes and receive your medication without leaving home.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-lock pages-content fa-3x mb-3"></i>
                            <h4>Discreet Service</h4>
                            <p>Your privacy matters - all medications are delivered in plain, unmarked packaging.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pages-bg text-white p-4 p-md-5 rounded">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3>Ready to start your weight loss journey?</h3>
                        <p class="mb-lg-0">Our online consultation takes just minutes to complete.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('consultation.index') }}" class="btn btn-light btn-lg">Begin Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
