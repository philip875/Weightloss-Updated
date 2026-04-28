@extends('layouts.ecommerce')
@section('page_title', 'Contact Us')
@section('content')
<!-- CSS Styles for Contact Page -->
<style>
    /* Contact Page Styles */
    .contact-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #53C0CA;
    }

    .contact-form .form-label {
        font-weight: 500;
        color: #53C0CA;
    }

    .contact-form .form-control,
    .contact-form .form-select {
        padding: 0.75rem 1rem;
        border-color: #e0e0e0;
        border-radius: 6px;
    }

    .contact-form .form-control:focus,
    .contact-form .form-select:focus {
        border-color: #53C0CA;
        box-shadow: 0 0 0 0.25rem rgba(24, 67, 99, 0.25);
    }

    .btn-primary {
        background-color: #53C0CA;
        border-color: #53C0CA;
    }

    .btn-primary:hover {
        background-color: #53C0CA;
        border-color: #53C0CA;
    }

    .contact-info-wrapper {
        background-color: #f8f9fa;
        border-radius: 8px;
        height: 100%;
    }

    .icon-wrapper {
        width: 40px;
        height: 40px;
        background-color: #e6eff2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #53C0CA;
    }

    .info-item h5 {
        font-weight: 600;
        color: #53C0CA;
    }

    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color:#53C0CA;
        border-radius: 50%;
        color: #fff;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background-color:#53C0CA;
        color: #fff;
        transform: translateY(-3px);
    }

    .map-container {
        width: 100%;
        height: 450px;
        overflow: hidden;
    }
 </style>

<!-- Contact Us Section -->
<section class="contact-section py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="contact-title mb-4">Get In Touch</h1>
                <p class="lead mb-4">Have questions about our treatments or want to schedule a consultation? Our team is here to help you on your weight loss journey.</p>

                <!-- Contact Form -->
                <form id="contactForm" class="contact-form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Your Name *</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Your Email *</label>
                            <input type="email" class="form-control" id="email" required>


                            <input type="email" class="form-control" id="email" required>
                       </div>
                       <div class="col-md-6 mb-3">
                           <label for="phone" class="form-label">Phone Number</label>
                           <input type="tel" class="form-control" id="phone">
                       </div>
                       <div class="col-md-6 mb-3">
                           <label for="subject" class="form-label">Subject *</label>
                           <select class="form-select" id="subject" required>
                               <option value="" selected disabled>Please Select</option>
                               <option value="General Enquiry">General Enquiry</option>
                               <option value="Treatment Information">Treatment Information</option>
                               <option value="Booking Request">Booking Request</option>
                               <option value="Pricing & Packages">Pricing & Packages</option>
                               <option value="Other">Other</option>
                           </select>
                       </div>
                       <div class="col-12 mb-3">
                           <label for="message" class="form-label">Your Message *</label>
                           <textarea class="form-control" id="message" rows="5" required></textarea>
                       </div>
                       <div class="col-12 mb-3">
                           <div class="form-check">
                               <input class="form-check-input" type="checkbox" id="privacyPolicy" required>
                               <label class="form-check-label" for="privacyPolicy">
                                   I agree to the <a href="#" class="pages-content">Privacy Policy</a> and consent to being contacted regarding my enquiry.
                               </label>
                           </div>
                       </div>
                       <div class="col-12">
                           <button type="submit" class="btn btn-primary px-4 py-2">Send Message</button>
                       </div>
                   </div>
               </form>
           </div>

           <div class="col-lg-6">
               <div class="contact-info-wrapper p-4 h-100">
                   <!-- Contact Info -->
                   <div class="contact-info mb-5">
                       <h3 class="mb-4">Contact Information</h3>
                       <div class="info-item d-flex mb-4">
                           <div class="icon-wrapper me-3">
                               <i class="fas fa-map-marker-alt"></i>
                           </div>
                           <div>
                               <h5 class="mb-1">Our Location</h5>
                               <p class="mb-0"> 28 Maisie’s Way, The Village, South Normanton,<br>
                                Derbyshire, DE55 2DS, United Kingdom</p>
                           </div>
                       </div>

                       <div class="info-item d-flex mb-4">
                           <div class="icon-wrapper me-3">
                               <i class="fas fa-phone-alt"></i>
                           </div>
                           <div>
                               <h5 class="mb-1">Phone Number</h5>
                               <p class="mb-0"><a href="tel:01623 572757">01623 572757</a></p>

                           </div>
                       </div>

                       <div class="info-item d-flex mb-4">
                           <div class="icon-wrapper me-3">
                               <i class="fas fa-envelope"></i>
                           </div>
                           <div>
                               <h5 class="mb-1">Email Address</h5>
                               <p class="mb-0">info@myweightlosscentre.co.uk</p>
                           </div>
                       </div>

                       <div class="info-item d-flex">
                           <div class="icon-wrapper me-3">
                               <i class="fas fa-clock"></i>
                           </div>
                           <div>
                               <h5 class="mb-1">Opening Hours</h5>
                               <p class="mb-1">Monday - Friday: 9:00 AM - 6:00 PM</p>
                               <p class="mb-0">Saturday: 9:00 AM - 2:00 PM</p>
                           </div>
                       </div>
                   </div>

                   <!-- Social Media -->
                   <div class="social-media">
                       <h3 class="mb-3">Follow Us</h3>
                       <div class="social-icons">
                           <a href="https://www.facebook.com/profile.php?id=61556213788091" class="social-icon me-3">
                               <i class="fab fa-facebook-f"></i>
                           </a>
                           <a href="#" class="social-icon me-3 d-none">
                               <i class="fab fa-twitter"></i>
                           </a>
                           <a href="https://www.instagram.com/official.weightloss_/" class="social-icon me-3">
                               <i class="fab fa-instagram"></i>
                           </a>
                           <a href="#" class="social-icon d-none">
                               <i class="fab fa-linkedin-in"></i>
                           </a>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
</section>

<!-- Map Section -->
<section class="map-section">
   <div class="container-fluid p-0">
       <div class="map-container">
        <iframe
        src="https://www.google.com/maps?q=28+Maisie's+Way,+The+Village,+South+Normanton,+DE55+2DS,+UK&output=embed"
        width="100%"
        height="450"
        style="border:0;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>

       </div>
   </div>
</section>
<!-- JavaScript for Form Validation -->
<script>
   document.addEventListener('DOMContentLoaded', function() {
       const contactForm = document.getElementById('contactForm');

       contactForm.addEventListener('submit', function(event) {
           event.preventDefault();

           // You can add form validation and submission logic here

           // Show a success alert (for demo purposes)
           alert('Thank you for your message! We will get back to you shortly.');
           contactForm.reset();
       });
   });
</script>

@endsection
