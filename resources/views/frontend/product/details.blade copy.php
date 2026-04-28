@extends('layouts.ecommerce')
@section('content')
<main class="main" style="padding-top: 100px;">
    <div class="page-header breadcrumb-wrap">
        <!-- <div class="container">
                <div class="breadcrumb">
                    <a href="index.html" rel="nofollow"><i class="fi-rs-home mr-5"></i>Home</a>
                    <span></span> <a href="shop-grid-right.html">Vegetables & tubers</a> <span></span> Seeds of Change Organic
                </div>
            </div> -->
    </div>
    <div class="container mb-30">
        <h2 class="title-detail">Mounjaro Weight Loss Injection (Tirzepatide) KwikPen</h2>
        <hr>
        <div class="col-xl-10 col-lg-12 m-auto">
            <div class="product-detail accordion-detail">
                <div class="row mb-50 mt-30">
                    <div class="col-md-6 col-sm-12 col-xs-12 mb-md-0 mb-sm-5">
                        <div class="detail-gallery">
                            <div class="product-image-slider">
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-2.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-1.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-3.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-4.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-5.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-6.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-7.jpg') }}"
                                        alt="product image" />
                                </figure>
                            </div>

                            <!-- THUMBNAILS -->
                            <div class="slider-nav-thumbnails">
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-2.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-1.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-3.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-4.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-5.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-6.jpg') }}"
                                        alt="product image" />
                                </figure>
                                <figure class="border-radius-10">
                                    <img src="{{ asset('front-end/assets/imgs/shop/product-16-7.jpg') }}"
                                        alt="product image" />
                                </figure>
                            </div>
                        </div>
                        <!-- End Gallery -->
                    </div>
                    <div class="col-md-6 col-sm-12 col-xs-12">
                        <div class="detail-info pr-30 pl-30">
                            <div class="d-flex justify-content-between align-items-center w-100">
                                <!-- Price on the Left -->
                                <div class="product-price">
                                    <span class="current-price text-brand fw-bold">$180.00</span>
                                </div>

                                <!-- Reviews on the Right -->
                                <div class="product-detail-rating d-flex align-items-center">
                                    <div class="product-rate d-inline-block me-1">
                                        <div class="product-rating " style="width: 90%; height: 10px;"></div>
                                    </div>
                                    <span class="font-small text-muted">51 reviews</span>
                                </div>
                            </div>

                            <div class="short-desc mb-30">
                                <p class="font-lg">Mounjaro is an injectable medication that contains the active
                                    ingredient tirzepatide. It has recently been approved for weight loss and weight
                                    management in the UK by the Medicines and Health Products Regulation Agency
                                    (MHRA) and is available to buy from Online Pharmacy 4u..</p>
                            </div>
                            <!-- <div class="attr-detail attr-size mb-30">
                                        <strong class="mr-10">Size / Weight: </strong>
                                        <ul class="list-filter size-filter font-small">
                                            <li><a href="#">50g</a></li>
                                            <li class="active"><a href="#">60g</a></li>
                                            <li><a href="#">80g</a></li>
                                            <li><a href="#">100g</a></li>
                                            <li><a href="#">150g</a></li>
                                        </ul>
                                    </div> -->
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <!-- Quantity Selector -->
                                <div class="d-flex align-items-center rounded-pill"
                                    style="border: 1px solid #000 !important;">
                                    <a class="px-2" onclick="decreaseQty()">
                                        <i class="bi bi-dash" style="font-size: 30px; color: black;"></i>
                                    </a>
                                    <input type="text" class="form-control text-center border-0 qty-input" value="2"
                                        id="quantity" readonly style="width:100px !important">
                                    <a class="px-2" onclick="increaseQty()">
                                        <i class="bi bi-plus" style="font-size: 30px;color: black;"></i>
                                    </a>
                                </div>

                                <!-- Consultation Button -->
                                <a href="suvey-forms.html" class="btn btn-info text-white fw-bold">Consultation</a>
                            </div>

                            <!-- Product Table -->
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Package size</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="selected-row">
                                        <td class=" fw-bold">Weight Loss</td>
                                        <td class=" fw-bold"><a href="#" class="ancher">2.5Mg - Includes One Pen and
                                                Four
                                                Needles</a></td>
                                        <td class=" fw-bold">$188.00</td>
                                    </tr>
                                    <tr>
                                        <td class=" fw-bold">Weight Loss</td>
                                        <td class=" fw-bold"><a href="#" class="ancher">2.5Mg - Includes One Pen and
                                                Four
                                                Needles</a></td>
                                        <td class=" fw-bold">$188.00</td>
                                    </tr>
                                    <tr>
                                        <td class=" fw-bold">Weight Loss</td>
                                        <td class=" fw-bold"><a href="#" class="ancher">2.5Mg - Includes One Pen and
                                                Four
                                                Needles</a></td>
                                        <td class=" fw-bold">$188.00</td>
                                    </tr>
                                    <tr>
                                        <td class=" fw-bold">Weight Loss</td>
                                        <td class=" fw-bold"><a href="#" class="ancher">2.5Mg - Includes One Pen and
                                                Four
                                                Needles</a></td>
                                        <td class=" fw-bold">$188.00</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="social-delivery">
                                <div class="social-icons">
                                    <span>Share:</span>
                                    <a href="#"><img
                                            src="{{ asset('front-end/assets/icons/weight-loss-facebook.png') }}"></a>
                                    <a href="#"><img
                                            src="{{ asset('front-end/assets/icons/weight-loss-instagram.png') }}"></a>
                                    <a href="#"><img
                                            src="{{ asset('front-end/assets/icons/weight-loss-linkdin.png') }}"></a>
                                </div>
                                <div class="delivery-partner">
                                    <p>Delivery partner</p>
                                    <img src="{{ asset('front-end/assets/imgs/shop/Royal_Mail_(3) 1.png') }}"
                                        alt="Royal Mail">
                                </div>
                            </div>

                        </div>
                        <!-- Detail Info -->
                    </div>
                </div>
                <div class="product-info">
                    <div class="tab-style3">
                        <ul class="nav nav-tabs text-uppercase">
                            <li class="nav-item">
                                <a class="nav-link active" id="Description-tab" data-bs-toggle="tab" href="#Description"
                                    style="color: #000 !important;">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="Reviews-tab" data-bs-toggle="tab" href="#Reviews"
                                    style="color: #000 !important;">Reviews (3)</a>
                            </li>
                        </ul>
                        <div class="tab-content shop_info_tab entry-main-content">
                            <div class="tab-pane fade show active" id="Description">
                                <div class="">
                                    <p>Mounjaro is an injectable medication that contains the active ingredient
                                        tirzepatide. It has recently been approved for weight loss and weight
                                        management in the UK by the Medicines and Health Products Regulation Agency
                                        (MHRA) and is available to buy from Online Pharmacy 4u.
                                        To be eligible for Mounjaro for weight loss:
                                        You must have a body mass index (BMI) of 30 kg/m2 or more (obese), or of at
                                        least 27 kg/m2 (overweight) and have a risk factor or a health condition
                                        that is affected by weight. Taking Mounjaro alongside a diet and exercise
                                        plan has been proven to help people lose around 22.5% of their initial body
                                        weight by week 72 of treatment, at a maximum dose of 15 mg.
                                        It is appropriate for people who have a BMI of 30 or more, as well as those
                                        who have weight-related issues. To get the most out of Mounjaro, it should
                                        be used in conjunction with a nutritious diet and frequent exercise. See
                                        More...</p>

                                </div>
                            </div>
                            <div class="tab-pane fade" id="Reviews">
                                <!--Comments-->
                                <div class="comments-area">
                                    <div class="row">
                                        <div class="col-lg-8">
                                            <h4 class="mb-30">Customer questions & answers</h4>
                                            <div class="comment-list">
                                                <div class="single-comment justify-content-between d-flex mb-30">
                                                    <div class="user justify-content-between d-flex">
                                                        <div class="thumb text-center">
                                                            <img src="assets/imgs/blog/author-2.png" alt="" />
                                                            <a href="#" class="font-heading text-brand">Sienna</a>
                                                        </div>
                                                        <div class="desc">
                                                            <div class="d-flex justify-content-between mb-10">
                                                                <div class="d-flex align-items-center">
                                                                    <span class="font-xs text-muted">feb 4, 2025 at
                                                                        3:12 pm </span>
                                                                </div>
                                                                <div class="product-rate d-inline-block">
                                                                    <div class="product-rating" style="width: 100%">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="mb-10">Lorem ipsum dolor sit amet, consectetur
                                                                adipisicing elit. Delectus, suscipit exercitationem
                                                                accusantium obcaecati quos voluptate nesciunt
                                                                facilis itaque modi commodi dignissimos sequi
                                                                repudiandae minus ab deleniti totam officia id
                                                                incidunt? <a href="#" class="reply">Reply</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="single-comment justify-content-between d-flex mb-30 ml-30">
                                                    <div class="user justify-content-between d-flex">
                                                        <div class="thumb text-center">
                                                            <img src="assets/imgs/blog/author-3.png" alt="" />
                                                            <a href="#" class="font-heading text-brand">Brenna</a>
                                                        </div>
                                                        <div class="desc">
                                                            <div class="d-flex justify-content-between mb-10">
                                                                <div class="d-flex align-items-center">
                                                                    <span class="font-xs text-muted">Feb 4, 2025 at
                                                                        3:12 pm </span>
                                                                </div>
                                                                <div class="product-rate d-inline-block">
                                                                    <div class="product-rating" style="width: 80%">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="mb-10">Lorem ipsum dolor sit amet, consectetur
                                                                adipisicing elit. Delectus, suscipit exercitationem
                                                                accusantium obcaecati quos voluptate nesciunt
                                                                facilis itaque modi commodi dignissimos sequi
                                                                repudiandae minus ab deleniti totam officia id
                                                                incidunt? <a href="#" class="reply">Reply</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="single-comment justify-content-between d-flex">
                                                    <div class="user justify-content-between d-flex">
                                                        <div class="thumb text-center">
                                                            <img src="assets/imgs/blog/author-4.png" alt="" />
                                                            <a href="#" class="font-heading text-brand">Gemma</a>
                                                        </div>
                                                        <div class="desc">
                                                            <div class="d-flex justify-content-between mb-10">
                                                                <div class="d-flex align-items-center">
                                                                    <span class="font-xs text-muted"> Feb, 2025 at
                                                                        3:12 pm </span>
                                                                </div>
                                                                <div class="product-rate d-inline-block">
                                                                    <div class="product-rating" style="width: 80%">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="mb-10">Lorem ipsum dolor sit amet, consectetur
                                                                adipisicing elit. Delectus, suscipit exercitationem
                                                                accusantium obcaecati quos voluptate nesciunt
                                                                facilis itaque modi commodi dignissimos sequi
                                                                repudiandae minus ab deleniti totam officia id
                                                                incidunt? <a href="#" class="reply">Reply</a></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <h4 class="mb-30">Customer reviews</h4>
                                            <div class="d-flex mb-30">
                                                <div class="product-rate d-inline-block mr-15">
                                                    <div class="product-rating" style="width: 90%"></div>
                                                </div>
                                                <h6>4.8 out of 5</h6>
                                            </div>
                                            <div class="progress">
                                                <span>5 star</span>
                                                <div class="progress-bar" role="progressbar" style="width: 50%"
                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">50%
                                                </div>
                                            </div>
                                            <div class="progress">
                                                <span>4 star</span>
                                                <div class="progress-bar" role="progressbar" style="width: 25%"
                                                    aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">25%
                                                </div>
                                            </div>
                                            <div class="progress">
                                                <span>3 star</span>
                                                <div class="progress-bar" role="progressbar" style="width: 45%"
                                                    aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">45%
                                                </div>
                                            </div>
                                            <div class="progress">
                                                <span>2 star</span>
                                                <div class="progress-bar" role="progressbar" style="width: 65%"
                                                    aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">65%
                                                </div>
                                            </div>
                                            <div class="progress mb-30">
                                                <span>1 star</span>
                                                <div class="progress-bar" role="progressbar" style="width: 85%"
                                                    aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">85%
                                                </div>
                                            </div>
                                            <a href="#" class="font-xs text-muted">How are ratings calculated?</a>
                                        </div>
                                    </div>
                                </div>
                                <!--comment form-->
                                <div class="comment-form">
                                    <h4 class="mb-15">Add a review</h4>
                                    <div class="product-rate d-inline-block mb-30"></div>
                                    <div class="row">
                                        <div class="col-lg-8 col-md-12">
                                            <form class="form-contact comment_form" action="#" id="commentForm">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <textarea class="form-control w-100" name="comment"
                                                                id="comment" cols="30" rows="9"
                                                                placeholder="Write Comment"></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <input class="form-control" name="name" id="name"
                                                                type="text" placeholder="Name" />
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <input class="form-control" name="email" id="email"
                                                                type="email" placeholder="Email" />
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <input class="form-control" name="website" id="website"
                                                                type="text" placeholder="Website" />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <button type="submit" class="button button-contactForm">Submit
                                                        Review</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-60">
                    <div class="col-12">
                        <h2 class="section-title style-1 mb-30">Related products</h2>
                    </div>
                    <div class="col-12">
                        <div class="row related-products">
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap hover-up">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html" tabindex="0">
                                                <img class="default-img" src="{{ asset('front-end/assets/imgs/shop/product-1-1.png') }}
                                                    " alt="product-related-image" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a href="#" id="related-products">
                                                Learn More
                                            </a>

                                        </div>

                                    </div>
                                    <div class="product-content-wrap">
                                        <h4>Mounjaro Weight Loss Injection (Tirzepatide) KwikPen</h1>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap hover-up">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html" tabindex="0">
                                                <img class="default-img" src="{{ asset('front-end/assets/imgs/shop/product-1-1.png') }}
                                                " alt="product-related-image" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a href="#" id="related-products">
                                                Learn More
                                            </a>

                                        </div>

                                    </div>
                                    <div class="product-content-wrap">
                                        <h4>Mounjaro Weight Loss Injection (Tirzepatide) KwikPen</h1>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap hover-up">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html" tabindex="0">
                                                <img class="default-img" src="{{ asset('front-end/assets/imgs/shop/product-1-1.png') }}
                                                " alt="product-related-image" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a href="#" id="related-products">
                                                Learn More
                                            </a>

                                        </div>

                                    </div>
                                    <div class="product-content-wrap">
                                        <h4>Mounjaro Weight Loss Injection (Tirzepatide) KwikPen</h1>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap hover-up">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="shop-product-right.html" tabindex="0">
                                                <img class="default-img" src="{{ asset('front-end/assets/imgs/shop/product-1-1.png') }}
                                                " alt="product-related-image" />
                                            </a>
                                        </div>
                                        <div class="product-action-1">
                                            <a href="#" id="related-products">
                                                Learn More
                                            </a>

                                        </div>

                                    </div>
                                    <div class="product-content-wrap">
                                        <h4>Mounjaro Weight Loss Injection (Tirzepatide) KwikPen</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection