<!-- HTML for the improved footer -->
<footer class="footer">
    <div class="container">
        <div class="row align-items-start">
            <!-- Left Section - About -->
            <div class="col-lg-4 col-md-6 footer-about">
                <img style="
    width: 190px;
    height: 155px;
"
                    src="{{ asset('assets/images/avatars/weightloss-loss-footer-logo.png') }}" alt="Weight Loss Logo">
                <p>
                    Dedicated professionals in weight management, drawing from extensive obesity research.
                    We offer holistic support, prescription medicines, and a vibrant community for transformative
                    journeys. Prioritising patient care from pre-treatment to long-term management.
                </p>
            </div>

            <!-- Middle Section - Links -->
            <div class="col-lg-4 col-md-6 footer-links">
                <!-- Subscription Field -->
                <div class="subscription">
                    <div class="subscription-box">
                        <i class="bi bi-envelope subscription-icon"></i> <input type="email"
                            class="subscription-input" id="subscriberEmail" placeholder="Subscribe for our articles" />
                    </div>
                </div>

                <div class="row footer-links-container">
                    <!-- Left Column: Legal -->
                    <div class="col-6">
                        <h5>Legal</h5>
                        <ul>
                            <li><a href="{{ route('how-it-works.index') }}">How it works</a></li>
                            <li><a href="{{ route('terms-Condition.index') }}">Terms and Conditions</a></li>
                            <li><a href="{{ route('privacy-policy.index') }}">Privacy Policy</a></li>
                            <li><a href="{{ route('delivery-return.index') }}">Delivery and Returns</a></li>
                        </ul>
                    </div>

                    <!-- Right Column: Our Links -->
                    <div class="col-6">
                        <h5>Our Links</h5>
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ route('about-us.index') }}">About Us</a></li>
                            <li class="d-none"><a href="{{ route('eligibility_check') }}">Products</a></li>
                            <li><a href="{{ route('contact-us.index') }}">Contact</a></li>
                            <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Right Section - Contact Info -->
            <div class="col-lg-4 col-md-12 footer-contact-wrapper">
                <div class="footer-contact">
                    <h5>Contact Us</h5>
                    <p class="contact-intro">If you have any questions or need help, feel free to contact our team.</p>

                    <p class="contact-phone flex items-center gap-2">
                        <i class="fa-solid fa-phone" style="font-size:18px; color:#53C0CA;"></i>
                        <a href="tel:01623 572757">&nbsp;01623 572757</a>
                    </p>

                    <p class="contact-email flex items-center gap-3">
                        <i class="fa-solid fa-envelope" style="font-size:18px; color:#53C0CA;"></i>
                        <a href="mailto:info@myweightlosscentre.co.uk">&nbsp;&nbsp;info@myweightlosscentre.co.uk</a>
                    </p>

                    <p class="contact-address">
                        28 Maisie’s Way, The Village, South Normanton,<br>
                        Derbyshire, DE55 2DS, United Kingdom
                    </p>

                    <div class="social-icons flex space-x-4 text-xl mt-2">
                        <a href="https://www.facebook.com/people/My-Weightloss-Centre/61575954104429/" target="_blank">
                            <i class="fa-brands fa-facebook" style="font-size:30px; color:#53C0CA;"></i>
                        </a>
                        <a href="https://www.instagram.com/myweightlosscentre.co.uk/" target="_blank">
                            <i class="fa-brands fa-instagram" style="font-size:30px; color:#53C0CA;"></i>
                        </a>
                        <a href="https://www.tiktok.com/@myweightlosscentr" target="_blank">
                            <i class="fa-brands fa-tiktok" style="font-size:30px; color:#53C0CA;"></i>
                        </a>
                    </div>
                </div>

            </div>
            <!-- Payment Methods & Registered Company Info -->
            <div class="container mt-4">
                <div class="row justify-content-between align-items-center">

                    <!-- Payment Methods -->
                    <div class="col-md-6 mb-3 mb-md-0">
                        <h6>We Accept</h6>
                        <div class="d-flex align-items-center gap-3">
                    <a href="https://www.pharmacyregulation.org/registers/pharmacy/registrationnumber/9012620" target="_blank">
                            <img src="{{ asset('front-end/assets/imgs/page/payment-method.png') }}" alt="Visa"
                                height="50" style="border-radius:50px; width:100% !important;">
                    </a>
                        </div>
                    </div>

                    <!-- Registered Company Logo -->
                    <div class="col-md-6 text-md-end">

                        <h6 class="text-uppercase fw-bold ">Verified Registration</h6>
                        <a href="https://www.pharmacyregulation.org/registers/pharmacy/registrationnumber/9012620"
                            target="_blank">
                            <img src="{{ asset('front-end/assets/imgs/page/registered-number.png') }}"
                                alt="Registered Company Logo" height="60">

                        </a>
                        <a href="https://digitalclinicalexcellence.com/"  target="_blank" >
                            <img src="{{ asset('front-end/assets/imgs/page/dice_2.webp') }}"
                                alt="Registered Company Logo" height="60">

                        </a>
                                      <a href="https://www.legitscript.com/websites/?checker_keywords=myweightlosscentre.co.uk" target="_blank" title="Verify LegitScript Approval for www.myweightlosscentre.co.uk">
  <img src="https://static.legitscript.com/seals/44548632.png" alt="Verify Approval for www.myweightlosscentre.co.uk" width="73" height="79"/>
</a>
<a href="//www.dmca.com/Protection/Status.aspx?ID=e3ec7c7b-bec7-40c7-9a60-c5a5d0e3955b" title="DMCA.com Protection Status" class="dmca-badge"> <img src ="https://images.dmca.com/Badges/dmca-badge-w150-5x1-06.png?ID=e3ec7c7b-bec7-40c7-9a60-c5a5d0e3955b"  alt="DMCA.com Protection Status" /></a>  <script src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"> </script>

<a href="https://www.gov.uk/government/organisations/medicines-and-healthcare-products-regulatory-agency" target="_blank"> <img src="{{ asset('front-end/assets/imgs/page/weightloss p/image 77.png') }}"
                                alt="MHRA Logo"
                                height="60"></a>
  <a href="https://www.pharmacyregulation.org/" target="_blank">  <img src="{{ asset('front-end/assets/imgs/page/weightloss p/GPC.png') }}" alt="GPhC Logo"
                               ></a>
</div>
                </div>
            </div>
            <!-- Disclaimer and Chemist4U Info -->
            <div class="footer-disclaimer text-center py-4">
                <div class="container">
                    <p>
                        All consultation and prescribing is carried out by GPhC registered medical practitioners. All
                        dispensing and shipping of medicines is completed by a UK licensed, GPhC registered Pharmacy or
                        a Northern Irish PSNI registered pharmacy.
                    </p>
                    <p>
                        {{-- <strong>Online Pharmacy 4U</strong> is our partner pharmacy and prescribing service --}}
                    </p>
                    <a href="{{ route('pharmacist') }}" target="_blank" class="btn btn-success"
                        style="background-color: #e2f8fd; text-decoration:none; border-color: #e2f8fd; color: #103341;">
                        Today's Responsible Pharmacist at My Weight Loss Centre
                    </a>
                </div>
            </div>

        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>Copyright © 2025 My Weight Loss Centre. All Rights Reserved</p>
        </div>
    </div>
</footer>
