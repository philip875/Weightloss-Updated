<!-- consultation.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weight Loss Consultation</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
 <link rel="icon" href="{{ asset('assets/images/avatars/apple-touch-icon.png') }}" type="image/png">
<meta name="google-site-verification" content="nrKB4IF_xlFQCTdrXaaMfPmqdmOfksWKo3jF4-9S0tg" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- International Telephone Input -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">
    <link rel="stylesheet" href="{{ asset('front-end/assets/css/consultation.css') }}">
    <script src="https://cdn.superpayments.com/js/payment.js"></script>
    <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KXW3XCXP');</script>
    <!-- End Google Tag Manager -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MHSEJ3J7PZ"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-MHSEJ3J7PZ');
    </script>
 </head>
<body>
             <!-- Google Tag Manager (noscript) -->
             <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KXW3XCXP"
                height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
                <!-- End Google Tag Manager (noscript) -->
   <main class="main">
    <div class="container" style="max-width: 650px;">
        <div class="card">
            <div class="card-header text-center">
                <h3 class="mb-0">Your Weight Loss Journey</h3>
            </div>
            <div class="progress-container px-4 pt-4">
                <div class="progress">
                    <div class="progress-bar" id="progress-bar" role="progressbar" style="width: 5%;" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="step-text d-flex justify-content-between mb-2">
                    <span class="current-step" id="current-step">Step 1 of {{ count($questionsByStep) + 6 }}</span>
                    <span class="step-name" id="step-name">Basic Information</span>
                </div>
            </div>
            <form id="consultationForm" method="POST" action="{{ route('website.consultation.store') }}">
            @csrf
                <!-- Dynamic Form Steps -->
                @foreach($questionsByStep as $step => $stepQuestions)
                    <div class="form-step{{ $step == 1 ? ' active' : '' }}" id="step{{ $step }}">
                        @foreach($stepQuestions as $question)
                            <h4>{{ $question->question }}</h4>
                            @if($question->description)
                                <p>{{ $question->description }}</p>
                            @endif
                            @switch($question->type)
                                @case('radio')
                                    <div class="options-container">
                                        <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                        @if(isset($options[$question->id]) && count($options[$question->id]) > 0)
                                            @foreach($options[$question->id] as $option)
                                                <label class="option-card" onclick="selectOption(this)">
                                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option->option_text }}" data-option-text="{{ $option->option_text }}" {{ $question->is_required ? 'required' : '' }}>
                                                    <span>{{ $option->option_text }}</span>
                                                    <span class="checkmark"></span>
                                                </label>
                                            @endforeach
                                        @else
                                            <p class="text-danger">No options available for this question</p>
                                        @endif
                                    </div>
                                    <p id="error-{{ $question->id }}" class="error-message">Please select an option.</p>
                                    @break

                                @case('checkbox')
                                    <div class="options-container{{ count($options[$question->id] ?? []) > 6 ? ' scrollable' : '' }}">
                                        <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                        @if(isset($options[$question->id]) && count($options[$question->id]) > 0)
                                            @foreach($options[$question->id] as $option)
                                                <label class="option-card checkbox">
                                                    <input
                                                        type="checkbox"
                                                        name="answers[{{ $question->id }}][]"
                                                        value="{{ $option->option_text }}"
                                                        data-option-text="{{ $option->option_text }}"
                                                        {{ $option->option_text == 'None of the above' ? "id=none-" . $question->id : '' }}
                                                        onclick="selectCheckbox(this.parentElement{{ $option->option_text == 'None of the above' ? ", 'none-" . $question->id . "'" : '' }})"
                                                    >
                                                    <span>{{ $option->option_text }}</span>
                                                    <span class="checkmark"></span>
                                                </label>
                                            @endforeach
                                        @else
                                            <p class="text-danger">No options available for this question</p>
                                        @endif
                                    </div>
                                    @break

                                @case('number')
                                    @if ($question->step == 2)
                                         @once
                                         <div class="unit-selector mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Unit selector">
                                                <input type="radio" class="btn-check" name="units" id="metric-units" value="metric" checked autocomplete="off">
                                                <label class="btn" style="background-color:  #53C0CA;  border:none; margin-right:10px;"  for="metric-units">Metric (kg/cm)</label>

                                                <input type="radio" class="btn-check" name="units" id="imperial-units" value="imperial" autocomplete="off">
                                                <label class="btn"  style="background-color:  #53C0CA; border:none" for="imperial-units">Imperial (st/lb & ft/in)</label>
                                            </div>
                                        </div>

                                        <!-- Metric Inputs -->
                                        <div id="metric-inputs">
                                            <div class="mb-3">
                                                <input type="hidden" name="question_text[2]" value="Weight (kg)">
                                                <label for="weight-kg" class="form-label">Weight (kg)</label>
                                                <input type="number" id="weight-kg" name="answers[2]" class="form-control" placeholder="Enter your weight in kilograms" step="0.1" required>
                                            </div>

                                            <div class="mb-3">
                                                <input type="hidden" name="question_text[3]" value="Height (cm)">
                                                <label for="height-cm" class="form-label">Height (cm)</label>
                                                <input type="number" id="height-cm" name="answers[3]" class="form-control" placeholder="Enter your height in centimeters" required>
                                            </div>
                                        </div>

                                        <!-- Imperial Inputs (hidden by default) -->
                                        <div id="imperial-inputs" style="display: none;">
                                            <div class="mb-3">
                                                <label for="weight-st" class="form-label">Weight (stone & pounds)</label>
                                                <div class="input-group">
                                                    <input type="number" id="weight-st" class="form-control" placeholder="Stone" min="0">
                                                    <span class="input-group-text" style="height: 50px">st</span>
                                                    <input type="number" id="weight-lb" class="form-control" placeholder="Pounds" min="0" max="13">
                                                    <span class="input-group-text"  style="height: 50px">lb</span>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="height-ft" class="form-label">Height (feet & inches)</label>
                                                <div class="input-group">
                                                    <input type="number" id="height-ft" class="form-control" placeholder="Feet" min="0">
                                                    <span class="input-group-text"  style="height: 50px">ft</span>
                                                    <input type="number" id="height-in" class="form-control" placeholder="Inches" min="0" max="11">
                                                    <span class="input-group-text"  style="height: 50px">in</span>
                                                </div>
                                            </div>
                                        </div>
                                        @endonce
                                    @else
                                        {{-- Default number input --}}
                                        <div class="mb-3">
                                            <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                            <input type="number" name="answers[{{ $question->id }}]" class="form-control" placeholder="Enter {{ strtolower($question->question) }}" step="any" {{ $question->is_required ? 'required' : '' }}>
                                        </div>
                                    @endif
                                    @break

                                @case('date')
                                    <div class="mb-3">
                                        <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                        <input type="date" name="answers[{{ $question->id }}]" class="form-control" {{ $question->is_required ? 'required' : '' }}>
                                    </div>
                                    @break

                                @case('textarea')
                                    <div class="mb-3">
                                        <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                        <textarea name="answers[{{ $question->id }}]" class="form-control" rows="4" placeholder="{{ $question->description }}" {{ $question->is_required ? 'required' : '' }}></textarea>
                                    </div>
                                    @break

                                @case('text')
                                    <div class="mb-3">
                                        <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                        <input type="text" name="answers[{{ $question->id }}]" class="form-control" placeholder="{{ $question->description }}" {{ $question->is_required ? 'required' : '' }}>
                                    </div>
                                    @break

                                @default
                                    <div class="mb-3">
                                        <input type="hidden" name="question_text[{{ $question->id }}]" value="{{ $question->question }}">
                                        <input type="text" name="answers[{{ $question->id }}]" class="form-control" placeholder="{{ $question->description }}" {{ $question->is_required ? 'required' : '' }}>
                                    </div>
                            @endswitch
                        @endforeach

                        @if($step == 3)
                       <div class="chart-container mb-4">
                           <canvas id="weightLossChart" height="200"></canvas>
                       </div>

                       <!-- BMI Results Display -->
                       <div class="bmi-display text-center mb-3">
                           <div class="row justify-content-center">
                               <div class="col-md-6">
                                   <div class="card">
                                       <div class="card-body">
                                           <h5 class="card-title">Your BMI Result</h5>
                                           <div class="bmi-value-display">
                                               <span id="bmi-value" class="display-4">--</span>
                                               <span class="small text-muted">kg/m²</span>
                                               <input type="hidden" name="bmi" id="bmi-hidden">
                                           </div>
                                           <p class="mb-0">Category: <span id="bmi-category">--</span></p>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>

                       <!-- Eligibility Message - Will be updated based on BMI calculation -->
                       <div id="eligibility-message" class="mt-3 text-center fw-bold alert"></div>

                       @endif

                       <!-- Navigation Buttons -->
                       <div class="button-group mt-4">
                       @if($step > 1)
                           <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep({{ $step }})">Back</button>
                       @endif

                       <button type="button" id="continue-btn" class="btn btn-primary btn-custom" onclick="validateStep({{ $step }}, {{ $step < count($questionsByStep) ? $step + 1 : 'summary' }})" >
                           {{ $step < count($questionsByStep) ? 'Continue' : 'Review Answers' }}
                       </button>
                       </div>

                    </div>
                @endforeach

                <!-- Step: Summary of Answers -->
                <div class="form-step" id="step-summary">
                    <h4>Review Your Answers</h4>
                    <p>Please review your responses before continuing</p>

                    <div class="summary-container" id="answers-summary">
                        <!-- Will be populated dynamically by JavaScript -->
                    </div>

                    <div class="button-group">
                        <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('summary')">Back</button>
                        <button type="button" class="btn btn-primary btn-custom" onclick="nextStep('account')">Create Account</button>
                    </div>
                </div>

                <!-- Step: Create Account -->
                 <div class="form-step" id="step-account">
                    <h4>Create Your Account</h4>
                    <p>Set up your account to track your progress</p>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <div class="invalid-feedback">Please enter your name</div>
                    </div>
                    <div class="mb-3">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="Your email" required>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" required>
                            <button style="height: 50px" type="button" class="btn btn-outline-secondary toggle-password" onclick="togglePassword('password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3 position-relative">
                        <label for="password_confirmation">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                            <button style="height: 50px"  type="button" class="btn btn-outline-secondary toggle-password" onclick="togglePassword('password_confirmation', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('account')">Back</button>
                        <button type="button" class="btn btn-primary btn-custom" onclick="validateAccount()">Continue</button>
                    </div>
                </div>

                <!-- Step: ID Verification -->
                <div class="form-step" id="step-verification">
                    <h4>Identity Verification</h4>
                    <p>For your security and to comply with regulations, we need to verify your identity</p>

                    <!-- Verification Tips -->
                    <div class="verification-tips">
                        <h5><i class="fas fa-info-circle"></i> Tips for successful verification</h5>
                        <ul>
                            <li>Use a valid government-issued ID (passport, driving license, or national ID card)</li>
                            <li>Ensure all four corners of your ID are visible in the photo</li>
                            <li>Make sure the text on your ID is clearly readable</li>
                        </ul>
                    </div>

                    <!-- ID Upload Section -->
                    <div class="id-upload-section">
                        <h5 class="mb-3">Upload Your ID Documents</h5>

                        <div class="row">
                            <!-- Front of ID -->
                            <div class="col-md-6">
                                <div class="id-upload-box">
                                    <div class="id-upload-icon">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <label class="id-upload-label">Front of ID</label>
                                    <div class="id-upload-text">
                                        <p class="upload-instructions">Click or drag to upload the front of your ID</p>
                                    </div>
                                    <input type="file" id="id-front" name="id_front" class="id-upload-input" accept="image/*">
                                    <p class="file-name text-muted">No file selected</p>
                                    <div class="upload-preview d-none"></div>
                                </div>
                                <p id="id-front-error" class="error-message">Please upload the front of your ID</p>
                            </div>

                            <!-- Back of ID -->
                            <div class="col-md-6">
                                <div class="id-upload-box">
                                    <div class="id-upload-icon">
                                        <i class="fas fa-id-card"></i>
                                    </div>
                                    <label class="id-upload-label">Back of ID</label>
                                    <div class="id-upload-text">
                                        <p class="upload-instructions">Click or drag to upload the back of your ID</p>
                                    </div>
                                    <input type="file" id="id-back" name="id_back" class="id-upload-input" accept="image/*">
                                    <p class="file-name text-muted">No file selected</p>
                                    <div class="upload-preview d-none"></div>
                                </div>
                                <p id="id-back-error" class="error-message">Please upload the back of your ID</p>
                            </div>
                        </div>
                    </div>

            <!-- Selfie Section -->
          <div class="selfie-section d-none">
    <h5 class="mb-3"><i class="fas fa-camera me-2"></i>Take a Selfie</h5>

    <!-- Selfie Tips -->
    <div class="selfie-tips d-none">
        <h6><i class="fas fa-lightbulb me-1"></i>Selfie Guidelines</h6>
        <ul class="text-start">
            <li>Look directly at the camera</li>
            <li>Ensure good lighting on your face</li>
            <li>Remove glasses, hats, or face coverings</li>
            <li>Keep a neutral expression</li>
            <li>Hold the camera steady</li>
        </ul>
    </div>

    <div class="selfie-camera-container d-none">
        <!-- Webcam Video Element -->
        <video id="webcam-element" class="webcam-element d-none" autoplay playsinline muted style="width: 100%; max-width: 400px; border-radius: 8px; border: 2px solid #dee2e6;"></video>

        <!-- Selfie Preview -->
        <div id="selfie-preview" class="selfie-preview d-none" style="text-align: center; margin: 15px 0;"></div>

        <!-- Placeholder when no camera active -->
        <div id="camera-placeholder" class="text-center py-5" style="border: 2px dashed #dee2e6; border-radius: 8px; background-color: #f8f9fa;">
            <i class="fas fa-camera" style="font-size: 4rem; color: #6c757d; margin-bottom: 1rem;"></i>
            <p class="text-muted mb-2">Click "Start Camera" to take your selfie</p>
            <small class="text-muted">Make sure you have good lighting and look directly at the camera</small>
        </div>

        <!-- Camera Controls -->
        <div class="camera-controls text-center mt-3">
            <button type="button" id="start-webcam" class="btn btn-primary btn-custom me-2">
                <i class="fas fa-camera me-2"></i>Start Camera
            </button>
            <button type="button" id="capture-webcam" class="btn btn-success btn-custom me-2 d-none">
                <i class="fas fa-camera-retro me-2"></i>Capture Photo
            </button>
            <button type="button" id="retake-photo" class="btn btn-warning btn-custom d-none">
                <i class="fas fa-redo me-2"></i>Retake Photo
            </button>
        </div>

        <!-- Camera Status Indicator -->
        <div id="camera-status" class="text-center mt-2">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                <span id="status-text">Camera ready to start</span>
            </small>
        </div>
    </div>

    <!-- Hidden input to store selfie data (FIXED: removed space in ID) -->
    <input type="hidden" id="selfie-data" name="selfie_data" value="">

    <!-- Error message -->
    <div id="selfie-error" class="error-message mt-2" style="display: none;">
        <i class="fas fa-exclamation-triangle me-1"></i>
        Please take a selfie to verify your identity
    </div>
</div>

<!-- Submit Button (separate from selfie section) -->
<div class="form-actions mt-4">
    <button type="submit" class="btn btn-success btn-lg" id="submitBtn" disabled>
        <i class="fas fa-lock me-2"></i>Complete Order
    </button>
    <div id="submit-status" class="mt-2">
        <small class="text-muted">
            <i class="fas fa-info-circle me-1"></i>
            Complete ID verification to enable order submission
        </small>
    </div>
</div>

            <!-- Security Badge -->
            <div class="security-badge d-none">
                <i class="fas fa-shield-alt d-block"></i>
                <strong>Your data is protected</strong>
                <p class="mb-0 mt-2">We use bank-level encryption to keep your information secure</p>
            </div>
                    <div class="button-group mt-4">
                        <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('verification')">Back</button>
                        <button type="button" class="btn btn-primary btn-custom" onclick="validateIDVerification()">Continue</button>
                    </div>
                </div>

                                   <div class="form-step" id="step-products">
                        <h4 class="section-title">Select Products</h4>
                        <p class="section-description">Choose one or multiple products for your order</p>

                        <div class="info-tooltip mb-3">
                            <i class="bx bx-info-circle"></i>
                            <span>Click on a product to see additional information and related items</span>
                        </div>
                        <div class="selected-products-summary mb-3" style="display: none;">
                            <span class="badge bg-primary"><span id="selected-count">0</span> products selected</span>
                        </div>

                        <div class="product-grid-container mb-4">
                            <div class="row row-cols-1 row-cols-md-3 g-3" id="products-grid">
                                @foreach($products as $product)
                                    <div class="col product-item"
                                         data-id="{{ $product->id }}"
                                         data-title="{{ $product->title }}"
                                         data-price="{{ $product->hasDiscount() ? $product->discounted_price : $product->price }}"
                                         data-original-price="{{ $product->price }}"
                                         data-has-discount="{{ $product->hasDiscount() ? 'true' : 'false' }}"
                                         data-discount-percentage="{{ $product->discount_percentage ?? 0 }}"
                                         data-category="{{ $product->category_id }}">
                                        <label class="product-card h-100 d-flex flex-column">
                                            <input type="checkbox" name="products[]" value="{{ $product->id }}" class="product-checkbox" onchange="updateSelectedProducts()">
                                            <span class="checkmark">
                                                <i class="bx bx-check"></i>
                                            </span>

                                            <div class="product-img-container">
                                                @if($product->hasDiscount())
                                                    <span class="discount-badge">{{ $product->discount_percentage }}% OFF</span>
                                                @endif
                                                @if($product->getMainImageAttribute())
                                                    <img src="{{ asset('storage/' . $product->getMainImageAttribute()->filepath) }}"
                                                         alt="{{ $product->title }}"
                                                         class="product-img"
                                                         loading="lazy">
                                                @else
                                                    <div class="product-img-placeholder">
                                                        <i class="bx bx-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="product-info">
                                                <h5 class="product-name">{{ $product->title }}</h5>

                                                @if($product->hasDiscount())
                                                <div class="product-price-wrapper">
                                                    <span class="current-price">${{ number_format($product->discounted_price, 2) }}</span>
                                                    <span class="old-price">${{ number_format($product->price, 2) }}</span>
                                                </div>
                                                @else
                                                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Product Details Section (displays when product is clicked) -->
                        <div id="product-details-section" class="mb-4" style="display: none;">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center d-none">
                                    <h5 class="mb-0" id="selected-product-title">Product Details</h5>
                                    <button type="button" class="btn-close" onclick="closeProductDetails()"></button>
                                </div>
                                <div class="card-body">

                                </div>
                            </div>
                        </div>

                        <div id="selected-products-table" class="mb-3" style="display: none;">
                            <h6 class="mb-3">Your Selected Products</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th width="40"></th>
                                            <th>Product</th>
                                            <th class="text-end">Price</th>
                                            <th width="40"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="selected-products-list"></tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" class="text-end fw-bold">Total:</td>
                                            <td class="text-end fw-bold" id="products-total-price">$0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <p id="products-error" class="error-message">Please select at least one product.</p>

                        <!-- Hidden fields to store product data for form submission -->
                        <div id="product-data-container"></div>

                        <div class="button-group mt-4">
                            <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('products')">
                                <i class="bx bx-chevron-left"></i> Back
                            </button>
                            <button type="button" class="btn btn-primary btn-custom" onclick="validateProducts()">
                                Continue to Address <i class="bx bx-chevron-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Address Step -->
                    <div class="form-step" id="step-address">
                        <h4>Shipping Address</h4>
                        <p>Please provide your shipping details</p>

                        <div class="mb-3">
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name"a name="full_name" class="form-control" placeholder="Your full name" required>
                        </div>

                        <div class="mb-3">
                            <label for="address_line1">Address Line 1</label>
                            <input type="text" id="address_line1" name="address_line1" class="form-control" placeholder="Street address" required>
                        </div>

                        <div class="mb-3">
                            <label for="address_line2">Address Line 2 (Optional)</label>
                            <input type="text" id="address_line2" name="address_line2" class="form-control" placeholder="Apartment, suite, etc.">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" class="form-control" placeholder="City" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state">State/Province</label>
                                <input type="text" id="state" name="state" class="form-control" placeholder="State/Province" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="zip">Postal/Zip Code</label>
                                <input type="text" id="zip" name="zip" class="form-control" placeholder="Postal/Zip code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="country">Country</label>
                                <select id="country" name="country" class="form-control" required>
                                    <option value="">Select Country</option>
                                    <option value="UK">United Kingdom</option>
                                 </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="Phone number" required>
                        </div>

                        <div class="button-group">
                            <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('address')">Back</button>
                            <button type="button" class="btn btn-primary btn-custom" onclick="validateAddress()">Continue to Payment</button>
                        </div>
                    </div>
<!-- Payment Details -->
<div class="form-step" id="step-payment">
    <div class="shipping-method mb-4">
         <h5>Shipping Method</h5>
        <div class="row mt-3">
          <div class="col-md-6">
            <div class="shipping-option border rounded p-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="shipping_method" id="royal_mail_48" value="royal_mail_48" checked>
                <label class="form-check-label w-100" for="royal_mail_48">
                  <div class="text-center mb-2">
                    <img src="{{ asset('front-end/assets/imgs/page/48-hours.jpg') }}" alt="Royal Mail Tracked 48" class="img-fluid" style="max-height: 80px;">
                  </div>
                  <div class="shipping-details">
                    <p class="fw-bold mb-1">Royal Mail Tracked 48 (£3.95)</p>
                    <p class="text-muted small mb-0">(3-5 working days)</p>
                  </div>
                </label>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="shipping-option border rounded p-3">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="shipping_method" id="royal_mail_24" value="royal_mail_24">
                <label class="form-check-label w-100" for="royal_mail_24">
                  <div class="text-center mb-2">
                    <img src="{{ asset('front-end/assets/imgs/page/24-hours.jpg') }}" alt="Royal Mail Tracked 24" class="img-fluid" style="max-height: 80px;">
                  </div>
                  <div class="shipping-details">
                    <p class="fw-bold mb-1">Royal Mail Tracked 24 (£4.95)</p>
                    <p class="text-muted small mb-0">(1-2 working days)</p>
                  </div>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>
      <h4>Payment Information</h4>
      <p class="text-muted mb-4">Enter your payment details to complete your order</p>
    @php
    $initialAmount = 0;
@endphp

<super-checkout
    amount="{{ $initialAmount }}"
    data-amount-container="true"
    checkout-session-token="{{ $checkoutSessionToken }}"
    checkout-session-id="{{ $checkoutSessionId }}">
</super-checkout>
<!-- Discount Code Section -->
<div class="discount-code-section mb-4">
  <div class="card">
    <div class="card-body">
      <h6>Discount Code</h6>
      <div class="input-group">
        <input type="text" id="discount-code" class="form-control" placeholder="Enter discount code" aria-label="Discount code">
        <button class="btn btn-outline-secondary" type="button" id="apply-discount-btn" style="height: 51px;">Apply</button>
      </div>
      <div id="discount-message" class="mt-2"></div>
      <div id="discount-details" class="mt-2 d-none">
        <div class="d-flex justify-content-between">
          <span>Discount:</span>
          <span id="order-discount">-£0.00</span>
        </div>
      </div>
    </div>
  </div>
</div>
  <!-- Order Summary Section -->
  <div class="order-summary mb-4">
    <h5>Order Summary</h5>
    <div class="order-items" id="order-summary-items">
        <!-- Will be populated with selected products -->
    </div>
    <div class="order-totals mt-3 pt-3 border-top">
        <div class="d-flex justify-content-between">
            <span>Subtotal:</span>
            <span id="order-subtotal">£0.00</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Shipping:</span>
            <span id="order-shipping">£0.00</span>
        </div>
        <div class="d-flex justify-content-between">
            <span>Tax:</span>
            <span id="order-tax">£0.00</span>
        </div>
        <div class="d-flex justify-content-between fw-bold mt-2">
            <span>Total:</span>
            <span id="order-total">£0.00</span>
        </div>
    </div>
</div>


  <!-- User Consent Statement -->
<div class="mb-4 p-3 border rounded bg-light">
    <h5 class="fw-bold">User Consent Statement</h5>
    <ul class="mb-0">
        <li>Are 18 years of age or older and a resident of the United Kingdom.</li>
        <li>Understand that you are requesting a private telemedicine consultation with a licensed UK healthcare professional, who will assess your suitability for treatment based on the medical information you provide.</li>
        <li>Acknowledge that all information you submit in the medical questionnaire is true, complete, and accurate to the best of your knowledge.</li>
        <li>Understand that treatment (including any prescriptions) will only be issued if deemed clinically appropriate by the prescriber.</li>
        <li>Consent to your medical information being processed and stored in accordance with our Privacy Policy, in compliance with the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018.</li>
        <li>Understand the benefits, risks, and potential side effects of any treatments or medications offered, as explained on this website and/or by the prescribing clinician.</li>
        <li>Understand that our services are not a substitute for your regular GP and we encourage you to inform your GP of any treatment you receive through our platform.</li>
    <li>
    Have read and agreed to our
    <a href="{{ route('privacy-policy.index') }}" target="_blank">Terms and Conditions</a>,
    <a href="{{ route('privacy-policy.index') }}" target="_blank">Privacy Policy</a>, and
    <a href="{{ route('delivery-return.index') }}" target="_blank">Refund Policy</a>.
</li>

    </ul>
</div>

<!-- Terms Agreement -->
<div class="form-check mb-4">
    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
    <label class="form-check-label" for="terms">
      I have read and agree to the above consent terms.
    </label>
</div>

<!-- Buttons -->
<div class="button-group d-flex justify-content-between">
    <button type="button" class="btn btn-outline-secondary btn-lg" onclick="prevStep('payment')">
        <i class="fas fa-arrow-left me-2"></i>Back
    </button>
    <button type="submit" class="btn btn-success btn-lg" id="submitBtn" disabled>
        <i class="fas fa-lock me-2"></i>Complete Order
    </button>
</div>

            </form>
        </div>
    </div>
</main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('front-end/assets/js/product-selection.js') }}"></script>
    <script src="{{ asset('front-end/assets/js/verification.js') }}"></script>
    <script src="{{ asset('front-end/assets/js/consultation_order.js') }}"></script>
    <script src="{{ asset('front-end/assets/js/summary-generator.js') }}"></script>
    <script>
    function selectOption(label) {
        const input = label.querySelector('input[type="radio"]');
        const name = input.name;

        // Unselect other labels in the same group
        document.querySelectorAll(`input[name="${name}"]`).forEach(radio => {
            radio.closest('label').classList.remove('selected');
        });

        label.classList.add('selected');
        input.checked = true;

        // Gender-based conditional logic
        if (name === "answers[1]") {
            const selectedGender = input.value;
            const pregnancyQuestion = document.getElementById("pregnancy-question");
            if (selectedGender === "Female") {
                pregnancyQuestion.style.display = "block";
            } else {
                pregnancyQuestion.style.display = "none";

                // Uncheck any options if hiding
                pregnancyQuestion.querySelectorAll('input[type="radio"]').forEach(r => r.checked = false);
                pregnancyQuestion.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
            }
        }
    }
</script>

     <script>
            window.isUserLoggedIn = @json(auth()->check());
localStorage.setItem('user_logged_in', isUserLoggedIn ? 'true' : 'false');
document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('terms').addEventListener('change', function () {
        document.getElementById('submitBtn').disabled = !this.checked;
    });
    window.isUserLoggedIn = isUserLoggedIn;

    if (isUserLoggedIn) {
        // console.log("User is logged in - Account step will be skipped");
        const summaryNextButton = document.querySelector('#step-summary button.btn-primary');
        if (summaryNextButton) {
            summaryNextButton.setAttribute('onclick', "nextStep('verification')");
            summaryNextButton.textContent = 'Continue to Verification';
        }
        if (typeof window.additionalSteps !== 'undefined') {
            window.additionalSteps = 6;
        }
    } else {
        console.log("User is not logged in - Account step will be shown");
    }
});
 document.addEventListener("DOMContentLoaded", function () {
    // Only run this logic on step 3
    if (typeof currentStep !== 'undefined' && currentStep === 3) {
        const storedBmi = parseFloat(localStorage.getItem('bmi'));

        if (!isNaN(storedBmi) && storedBmi < 27) {
            const continueButton = document.getElementById('continue-btn');
            if (continueButton) {
                continueButton.setAttribute('disabled', 'disabled');
                continueButton.classList.add('disabled');
                continueButton.style.display = 'none'; // Optional: hide the button
                continueButton.innerHTML = 'Continue (Disabled)';
            }

            const eligibilityMessage = document.getElementById('eligibility-message');
            if (eligibilityMessage) {
                eligibilityMessage.className = 'mt-3 text-center fw-bold alert alert-warning';
                eligibilityMessage.textContent = 'You are not eligible for our weight loss program.';
            }
        }
    }
});

        function togglePassword(fieldId, toggleButton) {
            const input = document.getElementById(fieldId);
            const icon = toggleButton.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        let currentStep = 1;
        // Initialize these dynamically after DOM loads
        let questionSteps = 0;
        let additionalSteps = 6; // Summary, Account, Products, Address, Payment Method, Payment
        let totalSteps = 0;

        // Step Names for progress indicator
        let stepNames = {
            "summary": "Review",
            "account": "Create Account",
            "products": "Product Selection",
            "address": "Shipping Address",
            "payment-method": "Payment Method",
            "payment": "Payment Information"
        };

        // Initialize when DOM is loaded
        document.addEventListener("DOMContentLoaded", function() {
            // Get all form steps that actually exist in the DOM
            const formSteps = document.querySelectorAll('[id^="step"]:not([id^="step-"])');

            // Count the actual number of question steps
            questionSteps = formSteps.length;

            // Calculate total steps
            totalSteps = questionSteps + additionalSteps;

            // Update step names based on what's actually in the DOM
            formSteps.forEach((step) => {
                const stepId = step.id;
                const stepNumber = parseInt(stepId.replace('step', ''));
                const stepLabel = step.querySelector('h4')?.textContent || `Step ${stepNumber}`;
                stepNames[stepNumber] = stepLabel;
            });

            // Initialize weight loss chart if on step 3 and the chart exists
            if (document.getElementById("weightLossChart")) {
                initializeWeightLossChart();
            }

            // Initialize the summary data generation function
            initSummaryGenerator();

            // Update the step names with dynamic names if available
            @foreach($questionsByStep as $step => $questions)
                @if(isset($questions[0]))
                    if (document.getElementById(`step{{ $step }}`)) {
                        stepNames[{{ $step }}] = "{{ $questions[0]->step_name ?? 'Step ' . $step }}";
                    }
                @endif
            @endforeach

            // Fix the validate step buttons to pass string as strings
            const lastStepButton = document.querySelector(`#step${questionSteps} .btn-primary`);
            if (lastStepButton) {
                lastStepButton.setAttribute('onclick', `validateStep(${questionSteps}, 'summary')`);
            }

            // Fix checkbox selection
            const checkboxCards = document.querySelectorAll('.option-card.checkbox');
            checkboxCards.forEach(card => {
                card.addEventListener('click', function(event) {
                    // Prevent default behavior which might interfere
                    event.preventDefault();

                    // Get the checkbox input
                    const input = this.querySelector('input[type="checkbox"]');
                    if (!input) return;

                    // Toggle checked state
                    input.checked = !input.checked;

                    // Toggle selected class
                    if (input.checked) {
                        this.classList.add('selected');
                    } else {
                        this.classList.remove('selected');
                    }

                    // Handle "None of the above" logic
                    if (input.checked && input.value.includes('None') || input.id && input.id.includes('none')) {
                        // If "None" is selected, uncheck all other options in this group
                        const container = this.closest('.options-container');
                        if (container) {
                            const otherOptions = container.querySelectorAll('.option-card.checkbox');
                            otherOptions.forEach(option => {
                                const otherInput = option.querySelector('input[type="checkbox"]');
                                if (otherInput && otherInput !== input) {
                                    otherInput.checked = false;
                                    option.classList.remove('selected');
                                }
                            });
                        }
                    } else if (input.checked) {
                        // If any other option is checked, uncheck the "None" option
                        const container = this.closest('.options-container');
                        if (container) {
                            const noneOptions = container.querySelectorAll('input[type="checkbox"]');
                            noneOptions.forEach(option => {
                                if ((option.value.includes('None') || (option.id && option.id.includes('none'))) && option !== input) {
                                    option.checked = false;
                                    const noneCard = option.closest('.option-card');
                                    if (noneCard) {
                                        noneCard.classList.remove('selected');
                                    }
                                }
                            });
                        }
                    }
                });
            });

            // Fix radio button selection
            const radioCards = document.querySelectorAll('.option-card:not(.checkbox)');
            radioCards.forEach(card => {
                card.addEventListener('click', function(event) {
                    // Prevent default behavior
                    event.preventDefault();

                    // Get the radio input
                    const input = this.querySelector('input[type="radio"]');
                    if (!input) return;

                    // Uncheck all other options in this group
                    const name = input.name;
                    const container = this.closest('.options-container');
                    if (container) {
                        const otherOptions = container.querySelectorAll(`.option-card:not(.checkbox)`);
                        otherOptions.forEach(option => {
                            option.classList.remove('selected');
                            const otherInput = option.querySelector('input[type="radio"]');
                            if (otherInput) {
                                otherInput.checked = false;
                            }
                        });
                    }

                    // Check this option
                    input.checked = true;
                    this.classList.add('selected');
                });
            });

            // Fix product selection
            const productCards = document.querySelectorAll('.product-card');
            productCards.forEach(card => {
                card.addEventListener('click', function(event) {
                    // Prevent default behavior
                    event.preventDefault();

                    // Get the checkbox input
                    const input = this.querySelector('input[type="checkbox"]');
                    if (!input) return;

                    // Toggle checked state
                    input.checked = !input.checked;

                    // Toggle selected class
                    if (input.checked) {
                        this.classList.add('selected');
                    } else {
                        this.classList.remove('selected');
                    }
                });
            });

            // Add event listeners for weight and height inputs
            const weightInput = document.querySelector('input[name="answers[2]"]');
            const heightInput = document.querySelector('input[name="answers[3]"]');

            if (weightInput) {
                weightInput.addEventListener('input', function() {
                    // Update chart with delay to prevent too many updates
                    clearTimeout(window.weightUpdateTimer);
                    window.weightUpdateTimer = setTimeout(initializeWeightLossChart, 300);
                });
            }

            if (heightInput) {
                heightInput.addEventListener('input', function() {
                    // Update chart with delay to prevent too many updates
                    clearTimeout(window.heightUpdateTimer);
                    window.heightUpdateTimer = setTimeout(initializeWeightLossChart, 300);
                });
            }

            // Format card number with spaces
            const cardNumberInput = document.getElementById('card_number');
            if (cardNumberInput) {
                cardNumberInput.addEventListener('input', function(e) {
                    // Remove non-digit characters
                    let cardNumber = this.value.replace(/\D/g, '');

                    // Add spaces after every 4 digits
                    cardNumber = cardNumber.replace(/(\d{4})(?=\d)/g, '$1 ');

                    // Update the input value
                    this.value = cardNumber;
                });
            }

            // Format expiry date with slash
            const expiryDateInput = document.getElementById('expiry_date');
            if (expiryDateInput) {
                expiryDateInput.addEventListener('input', function(e) {
                    // Remove non-digit characters
                    let expiryDate = this.value.replace(/\D/g, '');

                    // Insert slash after 2 digits
                    if (expiryDate.length > 2) {
                        expiryDate = expiryDate.slice(0, 2) + '/' + expiryDate.slice(2, 4);
                    }

                    // Limit to MM/YY format
                    expiryDate = expiryDate.slice(0, 5);

                    // Update the input value
                    this.value = expiryDate;
                });
            }

            // Limit CVV to 3-4 digits
            const cvvInput = document.getElementById('cvv');
            if (cvvInput) {
                cvvInput.addEventListener('input', function(e) {
                    // Remove non-digit characters
                    let cvv = this.value.replace(/\D/g, '');

                    // Limit to 4 digits
                    cvv = cvv.slice(0, 4);

                    // Update the input value
                    this.value = cvv;
                });
            }
        });

        // Navigate to next step
        function nextStep(step) {
            // Hide current step
            if (typeof currentStep === 'number') {
                const currentStepElement = document.getElementById(`step${currentStep}`);
                if (currentStepElement) {
                    currentStepElement.classList.remove('active');
                }
            } else {
                const currentStepElement = document.getElementById(`step-${currentStep}`);
                if (currentStepElement) {
                    currentStepElement.classList.remove('active');
                }
            }

            // Show next step
            currentStep = step;

            // If step is summary, generate the summary data
            if (step === 'summary') {
                generateAnswersSummary();
            }

            // First check if the requested step exists
            let nextStepElement;
            if (typeof step === 'number') {
                nextStepElement = document.getElementById(`step${step}`);
                // If the numeric step doesn't exist, find the next available step
                if (!nextStepElement) {
                    // Find all available numeric steps
                    const availableSteps = Array.from(document.querySelectorAll('[id^="step"]:not([id^="step-"])')).map(el => {
                        const match = el.id.match(/step(\d+)/);
                        return match ? parseInt(match[1]) : null;
                    }).filter(num => num !== null).sort((a, b) => a - b);

                    // Find the next available step after the requested one
                    const nextAvailable = availableSteps.find(num => num > step);
                    if (nextAvailable) {
                        return nextStep(nextAvailable);
                    } else if (availableSteps.length > 0) {
                        // If no next step, go to summary
                        return nextStep('summary');
                    } else {
                        console.error("No numeric steps found in the document");
                        return;
                    }
                }
            } else {
                nextStepElement = document.getElementById(`step-${step}`);
                if (!nextStepElement) {
                    console.error(`Step element #step-${step} not found`);
                    return;
                }
            }

            // Display the next step
            nextStepElement.classList.add('active');

            // Update progress bar
            updateProgressBar();

            // Scroll to top
            window.scrollTo(0, 0);

            // Initialize chart if on step 3 and chart exists
            if (step === 3 && document.getElementById("weightLossChart")) {
                initializeWeightLossChart();
            }
        }

        // Navigate to previous step
        function prevStep() {
            // Get all available numeric steps
            const numericSteps = Array.from(document.querySelectorAll('[id^="step"]:not([id^="step-"])')).map(el => {
                const match = el.id.match(/step(\d+)/);
                return match ? parseInt(match[1]) : null;
            }).filter(num => num !== null).sort((a, b) => a - b);

            const stringSteps = ['summary', 'account', 'products', 'address', 'payment-method', 'payment'];
            let prevStepValue;

            if (typeof currentStep === 'number') {
                const prevIndex = numericSteps.indexOf(currentStep) - 1;
                if (prevIndex >= 0) {
                    prevStepValue = numericSteps[prevIndex];
                } else {
                    prevStepValue = currentStep;
                }
            } else {
                const currentIndex = stringSteps.indexOf(currentStep);

                if (currentIndex === 0) {
                    prevStepValue = numericSteps[numericSteps.length - 1];
                } else if (currentIndex > 0) {
                    prevStepValue = stringSteps[currentIndex - 1];
                } else {
                    // If current step not found in the sequence, default to summary
                    prevStepValue = 'summary';
                }
            }

            // Navigate to the previous step
            nextStep(prevStepValue);
        }

      function updateProgressBar() {
    // Get all form steps that actually exist in the DOM
    const formSteps = document.querySelectorAll('[id^="step"]:not([id^="step-"])');
    const actualQuestionSteps = formSteps.length;

    // Calculate step number for progress bar
    let stepNumber;

    // Map string steps to numbers for progress bar
    if (typeof currentStep === 'number') {
        // Find the position of current step in the available steps
        const availableSteps = Array.from(formSteps).map(el => {
            const match = el.id.match(/step(\d+)/);
            return match ? parseInt(match[1]) : null;
        }).filter(num => num !== null).sort((a, b) => a - b);

        const positionInAvailableSteps = availableSteps.indexOf(currentStep);
        if (positionInAvailableSteps !== -1) {
            stepNumber = positionInAvailableSteps + 1;
        } else {
            // Fall back to raw number if step not found
            stepNumber = currentStep;
        }
    } else {
        switch(currentStep) {
            case 'summary':
                stepNumber = actualQuestionSteps + 1;
                break;
            case 'account':
                stepNumber = actualQuestionSteps + 2;
                break;
            case 'products':
                stepNumber = actualQuestionSteps + 3;
                break;
            case 'address':
                stepNumber = actualQuestionSteps + 4;
                break;
            // Removed 'payment-method' step
            case 'payment':
                stepNumber = actualQuestionSteps + 5; // One less step now
                break;
            default:
                stepNumber = 1;
        }
    }

    // Recalculate total steps based on actual DOM elements (minus one for removed payment-method)
    const actualTotalSteps = actualQuestionSteps + additionalSteps - 1;

    const progressPercentage = (stepNumber / actualTotalSteps) * 100;
    const progressBar = document.getElementById('progress-bar');
    if (progressBar) {
        progressBar.style.width = `${progressPercentage}%`;
    }

    // Update step text with correct total steps
    const currentStepEl = document.getElementById('current-step');
    if (currentStepEl) {
        currentStepEl.textContent = `Step ${stepNumber} of ${actualTotalSteps}`;
    }

    // Update step name
    const stepName = stepNames[currentStep] || "Step " + currentStep;
    const stepNameEl = document.getElementById('step-name');
    if (stepNameEl) {
        stepNameEl.textContent = stepName;
    }
}

        // Form validation functions
        function validateStep(currentStepNum, nextStepNum) {
            const currentStepElement = document.getElementById(`step${currentStepNum}`);
            if (!currentStepElement) {
                console.error(`Step element #step${currentStepNum} not found, skipping to next step`);
                nextStep(nextStepNum);
                return;
            }

            // Special handling for step 2 (BMI inputs)
            if (currentStepNum === 2) {
                // Check which unit system is active
                const isImperial = document.getElementById('imperial-units')?.checked;

                if (isImperial) {
                    // For imperial units, check if stone/pounds OR feet/inches are filled
                    const weightSt = parseFloat(document.getElementById('weight-st').value) || 0;
                    const weightLb = parseFloat(document.getElementById('weight-lb').value) || 0;
                    const heightFt = parseFloat(document.getElementById('height-ft').value) || 0;
                    const heightIn = parseFloat(document.getElementById('height-in').value) || 0;

                    let isValid = true;

                    // Check weight (stone + pounds)
                    if (weightSt === 0 && weightLb === 0) {
                        document.getElementById('weight-st').classList.add('is-invalid');
                        document.getElementById('weight-lb').classList.add('is-invalid');
                        isValid = false;
                    } else {
                        document.getElementById('weight-st').classList.remove('is-invalid');
                        document.getElementById('weight-lb').classList.remove('is-invalid');
                    }

                    // Check height (feet + inches)
                    if (heightFt === 0 && heightIn === 0) {
                        document.getElementById('height-ft').classList.add('is-invalid');
                        document.getElementById('height-in').classList.add('is-invalid');
                        isValid = false;
                    } else {
                        document.getElementById('height-ft').classList.remove('is-invalid');
                        document.getElementById('height-in').classList.remove('is-invalid');
                    }

                    // If valid imperial inputs, convert to metric and update the hidden metric fields
                    if (isValid) {
                        // Convert to metric for BMI calculation
                        const weightKg = convertImperialToMetricWeight(weightSt, weightLb);
                        const heightCm = convertImperialToMetricHeight(heightFt, heightIn);

                        // Update the hidden metric inputs for form submission
                        const weightKgInput = document.getElementById('weight-kg');
                        const heightCmInput = document.getElementById('height-cm');

                        if (weightKgInput) {
                            weightKgInput.value = weightKg.toFixed(1);
                        }

                        if (heightCmInput) {
                            heightCmInput.value = Math.round(heightCm);
                        }

                        // Proceed to next step
                        nextStep(nextStepNum);
                    }

                    // Skip the regular validation for this step
                    return;
                }
            }

            // Regular validation for other steps
            const requiredInputs = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            // Check if all required fields are filled
            requiredInputs.forEach(input => {
                // Skip the validation for hidden imperial fields if we're using metric
                if (input.closest('#imperial-inputs') && document.getElementById('metric-units')?.checked) {
                    return;
                }

                // Skip the validation for hidden metric fields if we're using imperial
                if (input.closest('#metric-inputs') && document.getElementById('imperial-units')?.checked) {
                    return;
                }

                if (!input.value) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            // Check radio button groups
            const radioGroups = currentStepElement.querySelectorAll('.options-container:not(.checkbox)');
            radioGroups.forEach(group => {
                const inputElement = group.querySelector('input');
                if (!inputElement) return;

                // Try to get the question ID from the name attribute
                let questionId = null;
                const nameMatch = inputElement.name.match(/\d+/);
                if (nameMatch) {
                    questionId = nameMatch[0];
                }

                const checked = group.querySelector('input:checked');
                const errorElement = questionId ? document.getElementById(`error-${questionId}`) : null;

                if (!checked) {
                    isValid = false;
                    // Only manipulate the error element if it exists
                    if (errorElement) {
                        errorElement.style.display = 'block';
                    }
                } else if (errorElement) {
                    errorElement.style.display = 'none';
                }
            });

            // If valid, proceed to next step
            if (isValid) {
                nextStep(nextStepNum);
            }
        }

        function validateAccount() {
            const accountForm = document.getElementById('step-account');
            const name = accountForm.querySelector('#name');
            const email = accountForm.querySelector('#email');
            const password = accountForm.querySelector('#password');
            const confirmPassword = accountForm.querySelector('#password_confirmation');
            let isValid = true;

            // Basic client-side validation
            if (!name.value || name.value.trim() === '') {
                name.classList.add('is-invalid');
                isValid = false;
            } else {
                name.classList.remove('is-invalid');
            }

            if (!email.value || !email.value.includes('@')) {
                email.classList.add('is-invalid');
                isValid = false;
            } else {
                email.classList.remove('is-invalid');
            }

            if (!password.value || password.value.length < 8) {
                password.classList.add('is-invalid');
                isValid = false;
            } else {
                password.classList.remove('is-invalid');
            }

            if (password.value !== confirmPassword.value) {
                confirmPassword.classList.add('is-invalid');
                isValid = false;
            } else {
                confirmPassword.classList.remove('is-invalid');
            }

            if (!isValid) {
                return;
            }

            // Show loading indicator
            const continueButton = accountForm.querySelector('button[onclick="validateAccount()"]');
            continueButton.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing...';
            continueButton.disabled = true;
            const userInfo = {
                name: name.value,
                email: email.value
            };
            localStorage.setItem('consultationUserInfo', JSON.stringify(userInfo));
            setTimeout(() => {
                nextStep('products');
                continueButton.innerHTML = 'Continue';
                continueButton.disabled = false;
            }, 1000);

            // Submit the form in the background
            const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : null;

            const formData = new FormData();
            formData.append('name', name.value);
            formData.append('email', email.value);
            formData.append('password', password.value);
            formData.append('password_confirmation', confirmPassword.value);

            fetch("/register", {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                credentials: "same-origin"
            })
            .then(response => {
                console.log("Registration submitted");
            })
            .catch(error => {
                console.error("Error submitting registration:", error);
            });
        }

        function validateProducts() {
            const productsSelected = document.querySelectorAll('#step-products input[type="checkbox"]:checked');

            if (productsSelected.length === 0) {
                document.getElementById('products-error').style.display = 'block';
                return;
            }

            document.getElementById('products-error').style.display = 'none';
            nextStep('address');
        }

   function validateAddress() {
    const addressForm = document.getElementById('step-address');
    const requiredInputs = addressForm.querySelectorAll('input[required], select[required]');
    let isValid = true;

    requiredInputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    if (isValid) {
        document.dispatchEvent(new CustomEvent('validateAddress'));
        // Skip payment-method, go directly to payment
        nextStep('payment');
        setTimeout(updateOrderSummary, 100);
    }

    return isValid;
}

        function selectOption(element) {
            const container = element.closest('.options-container');
            const options = container.querySelectorAll('.option-card');
            const input = element.querySelector('input');

            options.forEach(option => {
                option.classList.remove('selected');
                option.querySelector('input').checked = false;
            });

            element.classList.add('selected');
            input.checked = true;

            // Hide any error messages
            const errorElements = container.parentElement.querySelectorAll('.error-message');
            errorElements.forEach(el => el.style.display = 'none');

            // If this is a weight or height input, update the chart
            const questionId = input.name.match(/\d+/);
            if (questionId && (questionId[0] == 2 || questionId[0] == 3)) {
                if (document.getElementById("weightLossChart")) {
                    setTimeout(initializeWeightLossChart, 100); // Update chart after a short delay
                }
            }
        }

        function selectCheckbox(element, exclusiveId = null) {
            const input = element.querySelector('input');

            // Ensure input exists
            if (!input) return;

            // Toggle selection
            if (input.checked) {
                element.classList.add('selected');
            } else {
                element.classList.remove('selected');
            }

            // Handle exclusive "None of the above" logic
            if (exclusiveId) {
                const exclusiveInput = document.getElementById(exclusiveId);
                if (!exclusiveInput) return;

                const container = element.closest('.options-container');
                const options = container.querySelectorAll('.option-card input');

                if (input.id === exclusiveId && input.checked) {
                    // If "None of the above" is selected, uncheck all others
                    options.forEach(option => {
                        if (option.id !== exclusiveId) {
                            option.checked = false;
                            option.closest('.option-card').classList.remove('selected');
                        }
                    });
                } else if (input.checked && exclusiveInput.checked) {
                    // If another option is selected, uncheck "None of the above"
                    exclusiveInput.checked = false;
                    exclusiveInput.closest('.option-card').classList.remove('selected');
                }
            }
        }

        function initSummaryGenerator() {
            // Create a mapping of question IDs to their text
            window.questionTexts = {};

            // Get all question headers
            document.querySelectorAll('.form-step h4').forEach(header => {
                // Find the closest input to get the question ID
                const input = header.parentElement.querySelector('input, textarea, select');
                if (input) {
                    const name = input.name;
                    if (name && name.includes('answers[')) {
                        const questionId = name.match(/\d+/)[0];
                        if (questionId) {
                            window.questionTexts[questionId] = header.textContent.trim();
                        }
                    }
                }
            });
        }




        // Improved BMI calculation
        function calculateBMI() {
            const weightInput = document.querySelector('input[name="answers[2]"]');
            const heightInput = document.querySelector('input[name="answers[3]"]');

            if (weightInput && heightInput && weightInput.value && heightInput.value) {
                const weight = parseFloat(weightInput.value);
                const height = parseFloat(heightInput.value) / 100; // Convert cm to meters

                if (weight > 0 && height > 0) {
                    const bmi = weight / (height * height);
                    return {
                        bmi: bmi.toFixed(1),
                        weight: weight,
                        height: height
                    };
                }
            }

            return {
                bmi: null,
                weight: 80, // Default weight
                height: 1.75 // Default height
            };
        }

        // Form submission with validation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('consultationForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Check if terms are accepted
                    const termsInput = document.querySelector('input[name="terms"]');
                    if (termsInput && !termsInput.checked) {
                        e.preventDefault();
                        alert('Please accept the Terms and Conditions to continue.');
                        return;
                    }

                    // Validate payment fields
                    const cardNumber = document.getElementById('card_number');
                    const expiryDate = document.getElementById('expiry_date');
                    const cvv = document.getElementById('cvv');
                    let isValid = true;

                    if (cardNumber) {
                        // Basic validation for card number (16 digits)
                        if (!cardNumber.value || cardNumber.value.replace(/\D/g, '').length !== 16) {
                            cardNumber.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            cardNumber.classList.remove('is-invalid');
                        }
                    }

                    if (expiryDate) {
                        // Basic validation for expiry date (MM/YY format)
                        if (!expiryDate.value || !expiryDate.value.match(/^\d{2}\/\d{2}$/)) {
                            expiryDate.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            expiryDate.classList.remove('is-invalid');
                        }
                    }

                    if (cvv) {
                        // Basic validation for CVV (3-4 digits)
                        if (!cvv.value || !cvv.value.match(/^\d{3,4}$/)) {
                            cvv.classList.add('is-invalid');
                            isValid = false;
                        } else {
                            cvv.classList.remove('is-invalid');
                        }
                    }

                    if (!isValid) {
                        e.preventDefault();
                        alert('Please check your payment information and try again.');
                    }
                });
            }
        });
        // Updated ID verification step code with fixes for progress and navigation

// Add verification step to the navigation flow
// This modifies the existing nextStep function behavior
const originalValidateAccount = validateAccount;
validateAccount = function() {
    const accountForm = document.getElementById('step-account');
    const name = accountForm.querySelector('#name');
    const email = accountForm.querySelector('#email');
    const password = accountForm.querySelector('#password');
    const confirmPassword = accountForm.querySelector('#password_confirmation');
    let isValid = true;

    // Basic client-side validation
    if (!name.value || name.value.trim() === '') {
        name.classList.add('is-invalid');
        isValid = false;
    } else {
        name.classList.remove('is-invalid');
    }

    if (!email.value || !email.value.includes('@')) {
        email.classList.add('is-invalid');
        isValid = false;
    } else {
        email.classList.remove('is-invalid');
    }

    if (!password.value || password.value.length < 8) {
        password.classList.add('is-invalid');
        isValid = false;
    } else {
        password.classList.remove('is-invalid');
    }

    if (password.value !== confirmPassword.value) {
        confirmPassword.classList.add('is-invalid');
        isValid = false;
    } else {
        confirmPassword.classList.remove('is-invalid');
    }

    if (!isValid) {
        return;
    }

    // Show loading indicator
    const continueButton = accountForm.querySelector('button[onclick="validateAccount()"]');
    continueButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    continueButton.disabled = true;

    const userInfo = {
        name: name.value,
        email: email.value
    };
    localStorage.setItem('consultationUserInfo', JSON.stringify(userInfo));

    // Make sure verification step is recognized before transition
    stepNames.verification = "ID Verification";
    additionalSteps = 7; // Update steps to include verification

    setTimeout(() => {
        // Go to verification step instead of products
        nextStep('verification');
        continueButton.innerHTML = 'Continue';
        continueButton.disabled = false;
    }, 1000);

    // Submit the form in the background
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : null;

    const formData = new FormData();
    formData.append('name', name.value);
    formData.append('email', email.value);
    formData.append('password', password.value);
    formData.append('password_confirmation', confirmPassword.value);

    fetch("/register", {
        method: "POST",
        body: formData,
        headers: {
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        },
        credentials: "same-origin"
    })
    .then(response => {
        console.log("Registration submitted");
    })
    .catch(error => {
        console.error("Error submitting registration:", error);
    });
};

// FIX 1: Update the progress bar calculation to include verification
function updateProgressBar() {
    // Get all form steps that actually exist in the DOM
    const formSteps = document.querySelectorAll('[id^="step"]:not([id^="step-"])');
    const actualQuestionSteps = formSteps.length;

    // Calculate step number for progress bar
    let stepNumber;

    // Map string steps to numbers for progress bar
    if (typeof currentStep === 'number') {
        // Find the position of current step in the available steps
        const availableSteps = Array.from(formSteps).map(el => {
            const match = el.id.match(/step(\d+)/);
            return match ? parseInt(match[1]) : null;
        }).filter(num => num !== null).sort((a, b) => a - b);

        const positionInAvailableSteps = availableSteps.indexOf(currentStep);
        if (positionInAvailableSteps !== -1) {
            stepNumber = positionInAvailableSteps + 1;
        } else {
            // Fall back to raw number if step not found
            stepNumber = currentStep;
        }
    } else {
        switch(currentStep) {
            case 'summary':
                stepNumber = actualQuestionSteps + 1;
                break;
            case 'account':
                stepNumber = actualQuestionSteps + 2;
                break;
            case 'verification': // FIXED: Add verification to the sequence
                stepNumber = actualQuestionSteps + 3;
                break;
            case 'products':
                stepNumber = actualQuestionSteps + 4;
                break;
            case 'address':
                stepNumber = actualQuestionSteps + 5;
                break;
            case 'payment-method':
                stepNumber = actualQuestionSteps + 6;
                break;
            case 'payment':
                stepNumber = actualQuestionSteps + 7;
                break;
            default:
                stepNumber = 1;
        }
    }

    // Recalculate total steps based on actual DOM elements
    const actualTotalSteps = actualQuestionSteps + additionalSteps;

    const progressPercentage = (stepNumber / actualTotalSteps) * 100;
    const progressBar = document.getElementById('progress-bar');
    if (progressBar) {
        progressBar.style.width = `${progressPercentage}%`;
    }

    // Update step text with correct total steps
    const currentStepEl = document.getElementById('current-step');
    if (currentStepEl) {
        currentStepEl.textContent = `Step ${stepNumber} of ${actualTotalSteps}`;
    }

    // Update step name
    const stepName = stepNames[currentStep] || "Step " + currentStep;
    const stepNameEl = document.getElementById('step-name');
    if (stepNameEl) {
        stepNameEl.textContent = stepName;
    }
}

// FIX 2: Override the back button to go to account
document.addEventListener("DOMContentLoaded", function() {
    // Add verification to stepNames
    stepNames.verification = "ID Verification";

    // Update additionalSteps to include verification
    additionalSteps = 7; // Summary, Account, Verification, Products, Address, Payment Method, Payment

    // Recalculate total steps
    const formSteps = document.querySelectorAll('[id^="step"]:not([id^="step-"])');
    questionSteps = formSteps.length;
    totalSteps = questionSteps + additionalSteps;

    // Initialize verification if the step exists
    if (document.getElementById('step-verification')) {
        initializeIDVerification();

        // FIXED: Override the back button in verification step
        const verificationBackButton = document.querySelector('#step-verification .btn-secondary');
        if (verificationBackButton) {
            verificationBackButton.onclick = function() {
                // Hide verification step
                const verificationStepElement = document.getElementById('step-verification');
                if (verificationStepElement) {
                    verificationStepElement.classList.remove('active');
                }

                // Show account step
                currentStep = 'account';
                const accountStepElement = document.getElementById('step-account');
                if (accountStepElement) {
                    accountStepElement.classList.add('active');
                }

                // Update progress bar
                updateProgressBar();

                // Scroll to top
                window.scrollTo(0, 0);

                // Prevent the default behavior
                return false;
            };
        }
    }
});

// FIX 3: Update string steps in the prevStep function
const originalPrevStep = prevStep;
 // Navigate to previous step
function prevStep(fromStep) {
    // Get all available numeric steps
    const numericSteps = Array.from(document.querySelectorAll('[id^="step"]:not([id^="step-"])')).map(el => {
        const match = el.id.match(/step(\d+)/);
        return match ? parseInt(match[1]) : null;
    }).filter(num => num !== null).sort((a, b) => a - b);

    // Modified step sequence - removed 'payment-method'
    const stringSteps = ['summary', 'account', 'products', 'address', 'payment'];

    // Figure out what the previous step should be
    let prevStepValue;

    // If we're coming from payment, go directly to address
    if (currentStep === 'payment') {
        prevStepValue = 'address';
    } else if (typeof currentStep === 'number') {
        // Find the previous available numeric step
        const prevIndex = numericSteps.indexOf(currentStep) - 1;
        if (prevIndex >= 0) {
            prevStepValue = numericSteps[prevIndex];
        } else {
            // If we're at the first numeric step, stay there
            prevStepValue = currentStep;
        }
    } else {
        // For string steps, go to previous in sequence
        const currentIndex = stringSteps.indexOf(currentStep);

        if (currentIndex === 0) {
            // If we're at 'summary', go to the last numeric step
            prevStepValue = numericSteps[numericSteps.length - 1];
        } else if (currentIndex > 0) {
            prevStepValue = stringSteps[currentIndex - 1];
        } else {
            // If current step not found in the sequence, default to summary
            prevStepValue = 'summary';
        }
    }

    // Navigate to the previous step
    nextStep(prevStepValue);
}

// Fix for validateIDVerification
function validateIDVerification() {
    const verificationForm = document.getElementById('step-verification');
    let isValid = true;

    // Validate ID upload
    const idFrontInput = document.getElementById('id-front');
    const idBackInput = document.getElementById('id-back');

    if (!idFrontInput.files || idFrontInput.files.length === 0) {
        document.getElementById('id-front-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('id-front-error').style.display = 'none';
    }

    if (!idBackInput.files || idBackInput.files.length === 0) {
        document.getElementById('id-back-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('id-back-error').style.display = 'none';
    }


    // If valid, proceed to products step
    if (isValid) {
        // Ensure verification is in step names
        stepNames.verification = "ID Verification";
        additionalSteps = 7; // Update total steps count
        totalSteps = questionSteps + additionalSteps;

        nextStep('products');
    }
}

// Make sure all necessary functions are exposed to the global scope
window.validateIDVerification = validateIDVerification;
window.updateProgressBar = updateProgressBar;
window.prevStep = prevStep;
        </script>


