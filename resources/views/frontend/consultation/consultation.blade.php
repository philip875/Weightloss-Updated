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
    <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "ru5uodx62e");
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
            <form id="consultationForm" method="POST" action="{{ route('website.consultation.store') }}" enctype="multipart/form-data">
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
            <li>Use good lighting and avoid glare or shadows</li>
            <li>Hold your device steady when taking photos</li>
        </ul>
    </div>

    <!-- ID Upload Section -->
    <div class="id-upload-section">
        <h5 class="mb-3">Upload Your ID Documents</h5>

        <div class="row">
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
        </div>
    </div>

    <!-- Selfie Section -->
    <div class="selfie-section mt-4">
        <h5 class="mb-3"><i class="fas fa-user-circle me-2"></i>Take a Selfie</h5>

        <!-- Selfie Tips -->
        <div class="selfie-tips">
            <h6><i class="fas fa-lightbulb me-1"></i>Selfie Guidelines</h6>
            <ul class="text-start">
                <li>Look directly at the camera</li>
                <li>Ensure good lighting on your face</li>
                <li>Remove glasses, hats, or face coverings</li>
                <li>Keep a neutral expression</li>
                <li>Hold the camera steady</li>
            </ul>
        </div>

        <div class="selfie-camera-container">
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
        </div>

        <!-- Hidden input to store selfie data -->
        <input type="hidden" id="selfie-data" name="selfie_data" value="">

        <!-- Error message -->
        <div id="selfie-error" class="error-message mt-2" style="display: none;">
            <i class="fas fa-exclamation-triangle me-1"></i>
            Please take a selfie to verify your identity
        </div>
    </div>

    <div class="button-group mt-4">
        <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('verification')">Back</button>
        <button type="button" class="btn btn-primary btn-custom" onclick="validateIDVerification()">Continue</button>
    </div>
</div>
                <div class="form-step" id="step-body-photos">
    <h4>Upload Photos</h4>
    <p>Please upload the following photos to help us track your progress and ensure the best treatment plan</p>

    <!-- Photo Upload Tips -->
    <div class="verification-tips">
        <h5><i class="fas fa-info-circle"></i> Tips for good photos</h5>
        <ul>
            <li>Ensure good lighting and clear visibility</li>
            <li>Stand straight and relaxed for body photos</li>
            <li>Make sure the scale display is clearly readable</li>
            <li>Photos should be recent (taken within the last 7 days)</li>
            <li>Wear form-fitting clothes or underwear for accurate assessment</li>
        </ul>
    </div>

    <!-- Photo Upload Section -->
    <div class="photo-upload-section">
        <h5 class="mb-3">Upload Your Body Photos</h5>

        <div class="row">
            <!-- Side Body Photo -->
            <div class="col-md-4 mb-4">
                <div class="photo-upload-box">
                    <div class="photo-upload-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <label class="photo-upload-label">Side Body Photo</label>
                    <input type="file" id="side-body-photo" name="side_body_photo" class="photo-upload-input" accept="image/*">
                    <p class="file-name text-muted">No file selected</p>
                    <div class="upload-preview d-none"></div>
                </div>
                <p id="side-body-error" class="error-message">Please upload your side body photo</p>
            </div>

            <!-- Front Body Photo -->
            <div class="col-md-4 mb-4">
                <div class="photo-upload-box">
                    <div class="photo-upload-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <label class="photo-upload-label">Front Body Photo</label>
                    <input type="file" id="front-body-photo" name="front_body_photo" class="photo-upload-input" accept="image/*">
                    <p class="file-name text-muted">No file selected</p>
                    <div class="upload-preview d-none"></div>
                </div>
                <p id="front-body-error" class="error-message">Please upload your front body photo</p>
            </div>

            <!-- Scale Photo -->
            <div class="col-md-4 mb-4">
                <div class="photo-upload-box">
                    <div class="photo-upload-icon">
                        <i class="fas fa-weight"></i>
                    </div>
                    <label class="photo-upload-label">Scale Weight Photo</label>
                    <input type="file" id="scale-photo" name="scale_photo" class="photo-upload-input" accept="image/*">
                    <p class="file-name text-muted">No file selected</p>
                    <div class="upload-preview d-none"></div>
                </div>
                <p id="scale-photo-error" class="error-message">Please upload your scale photo</p>
            </div>
        </div>
    </div>

<!-- Reference Photos -->
<div class="reference-photo-section mb-4 text-center">
     <div class="row justify-content-center">
        <div class="col-12 col-sm-6 col-md-4 mb-3">
            <img src="{{ asset('front-end/assets/imgs/verification/fat side view.png') }}"
                 alt="Front Body Photo Reference"
                 class="img-fluid rounded border"
                 style="max-height: 400px;">
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
            <img src="{{ asset('front-end/assets/imgs/verification/fat_front_view.png') }}"
                 alt="Side Body Photo Reference"
                 class="img-fluid rounded border"
                 style="max-height: 400px;">
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
            <img src="{{ asset('front-end/assets/imgs/verification/machine.png') }}"
                 alt="Scale Photo Reference"
                 class="img-fluid rounded border"
                 style="max-height: 400px;">
        </div>
    </div>
</div>
    <!-- Privacy Notice -->
    <div class="privacy-notice mb-4 p-3 border rounded bg-light">
        <h6><i class="fas fa-shield-alt"></i> Privacy & Security</h6>
        <p class="mb-0 small text-muted">
            Your photos are securely stored and will only be viewed by qualified healthcare professionals for assessment purposes.
            They will not be shared with third parties and are protected under our privacy policy.
        </p>
    </div>

    <div class="button-group mt-4">
        <button type="button" class="btn btn-secondary btn-custom" onclick="prevStep('verification')">Back</button>
        <button type="button" class="btn btn-primary btn-custom" onclick="validateBodyPhotos()">Continue to Products</button>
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

    <div class="product-price-wrapper">
        @if($product->cut_price)
         <span class="old-price text-muted text-decoration-line-through">
                ${{ number_format($product->cut_price, 2) }}
            </span>
            <span class="current-price fw-bold">
                ${{ number_format($product->price, 2) }}
            </span>

        @else
            <span class="current-price fw-bold">
                ${{ number_format($product->price, 2) }}
            </span>
        @endif
    </div>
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
          <div class="col-md-6">
  <div class="shipping-option border rounded p-4">
    <div class="form-check">
      <input class="form-check-input" type="radio" name="shipping_method" id="free_shipping" value="free_shipping">
      <label class="form-check-label w-100" for="free_shipping">
       <div class="text-center mb-2">
  <i class="fas fa-truck-fast fa-2x text-primary mb-1"></i>
  <!-- <img src="{{ asset('front-end/assets/imgs/page/free-shipping.jpg') }}" alt="Free Shipping" class="img-fluid" style="max-height: 80px;"> -->
</div>
        <div class="shipping-details">
          <p class="fw-bold mb-1">Free Shipping (£0.00)</p>
          <p class="text-muted small mb-0">(5-7 working days)</p>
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
        <li>I consent to share information with GP and access SCR by a Healthcare professional.</li>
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
    <button type="submit" style="background-color: #198754; color: white; border-color: #198754;" class="btn btn-successs btn-lg" id="submitBtn" disabled>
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
 window.isUserLoggedIn = @json(auth()->check());
localStorage.setItem('user_logged_in', isUserLoggedIn ? 'true' : 'false');

let currentStep = 1;
let questionSteps = 0;
let additionalSteps = 7;
let totalSteps = 0;

const stepNames = {
    "summary": "Review",
    "account": "Create Account",
    "verification": "ID Verification",
    "body-photos": "Body Photos",
    "products": "Product Selection",
    "address": "Shipping Address",
    "payment": "Payment Information"
};

document.addEventListener("DOMContentLoaded", function() {
    const termsCheckbox = document.getElementById('terms');
    const submitBtn = document.getElementById('submitBtn');

    if (termsCheckbox && submitBtn) {
        termsCheckbox.addEventListener('change', function() {
            submitBtn.disabled = !this.checked;
        });
    }

    if (isUserLoggedIn) {
        const summaryNextButton = document.querySelector('#step-summary button.btn-primary');
        if (summaryNextButton) {
            summaryNextButton.setAttribute('onclick', "nextStep('verification')");
            summaryNextButton.textContent = 'Continue to Verification';
        }
        additionalSteps = 6;
    }

    if (typeof currentStep !== 'undefined' && currentStep === 3) {
        const storedBmi = parseFloat(localStorage.getItem('bmi'));
        if (!isNaN(storedBmi) && storedBmi < 27) {
            const continueButton = document.getElementById('continue-btn');
            if (continueButton) {
                continueButton.setAttribute('disabled', 'disabled');
                continueButton.classList.add('disabled');
                continueButton.style.display = 'none';
                continueButton.innerHTML = 'Continue (Disabled)';
            }

            const eligibilityMessage = document.getElementById('eligibility-message');
            if (eligibilityMessage) {
                eligibilityMessage.className = 'mt-3 text-center fw-bold alert alert-warning';
                eligibilityMessage.textContent = 'You are not eligible for our weight loss program.';
            }
        }
    }

    initializeFormSteps();
    initializeEventListeners();
    initializeBodyPhotosStep();

    if (document.getElementById("weightLossChart")) {
        initializeWeightLossChart();
    }

    initSummaryGenerator();

    @foreach($questionsByStep as $step => $questions)
        @if(isset($questions[0]))
            if (document.getElementById(`step{{ $step }}`)) {
                stepNames[{{ $step }}] = "{{ $questions[0]->step_name ?? 'Step ' . $step }}";
            }
        @endif
    @endforeach

    const form = document.getElementById('consultationForm');
    if (form) {
        form.addEventListener('submit', validateFormSubmission);
    }

    stepNames.verification = "ID Verification";
    stepNames['body-photos'] = "Body Photos";

    if (document.getElementById('step-verification')) {
        initializeIDVerification();
    }
});

function initializeFormSteps() {
    const formSteps = document.querySelectorAll('[id^="step"]:not([id^="step-"])');
    questionSteps = formSteps.length;
    totalSteps = questionSteps + additionalSteps;

    formSteps.forEach((step) => {
        const stepId = step.id;
        const stepNumber = parseInt(stepId.replace('step', ''));
        const stepLabel = step.querySelector('h4')?.textContent || `Step ${stepNumber}`;
        stepNames[stepNumber] = stepLabel;
    });

    const lastStepButton = document.querySelector(`#step${questionSteps} .btn-primary`);
    if (lastStepButton) {
        lastStepButton.setAttribute('onclick', `validateStep(${questionSteps}, 'summary')`);
    }
}

function initializeEventListeners() {
    const checkboxCards = document.querySelectorAll('.option-card.checkbox');
    checkboxCards.forEach(card => {
        card.addEventListener('click', handleCheckboxClick);
    });

    const radioCards = document.querySelectorAll('.option-card:not(.checkbox)');
    radioCards.forEach(card => {
        card.addEventListener('click', handleRadioClick);
    });

    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        card.addEventListener('click', handleProductClick);
    });

    const weightInput = document.querySelector('input[name="answers[2]"]');
    const heightInput = document.querySelector('input[name="answers[3]"]');

    if (weightInput) {
        weightInput.addEventListener('input', function() {
            clearTimeout(window.weightUpdateTimer);
            window.weightUpdateTimer = setTimeout(initializeWeightLossChart, 300);
        });
    }

    if (heightInput) {
        heightInput.addEventListener('input', function() {
            clearTimeout(window.heightUpdateTimer);
            window.heightUpdateTimer = setTimeout(initializeWeightLossChart, 300);
        });
    }

    setupPaymentInputs();
}

function handleCheckboxClick(event) {
    event.preventDefault();

    const input = this.querySelector('input[type="checkbox"]');
    if (!input) return;

    input.checked = !input.checked;

    if (input.checked) {
        this.classList.add('selected');
    } else {
        this.classList.remove('selected');
    }

    if (input.checked && (input.value.includes('None') || (input.id && input.id.includes('none')))) {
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
}

function handleRadioClick(event) {
    event.preventDefault();

    const input = this.querySelector('input[type="radio"]');
    if (!input) return;

    const container = this.closest('.options-container');
    if (container) {
        const otherOptions = container.querySelectorAll('.option-card:not(.checkbox)');
        otherOptions.forEach(option => {
            option.classList.remove('selected');
            const otherInput = option.querySelector('input[type="radio"]');
            if (otherInput) {
                otherInput.checked = false;
            }
        });
    }

    input.checked = true;
    this.classList.add('selected');
}

function handleProductClick(event) {
    event.preventDefault();

    const input = this.querySelector('input[type="checkbox"]');
    if (!input) return;

    input.checked = !input.checked;

    if (input.checked) {
        this.classList.add('selected');
    } else {
        this.classList.remove('selected');
    }
}

function setupPaymentInputs() {
    const cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            let cardNumber = this.value.replace(/\D/g, '');
            cardNumber = cardNumber.replace(/(\d{4})(?=\d)/g, '$1 ');
            this.value = cardNumber;
        });
    }

    const expiryDateInput = document.getElementById('expiry_date');
    if (expiryDateInput) {
        expiryDateInput.addEventListener('input', function(e) {
            let expiryDate = this.value.replace(/\D/g, '');
            if (expiryDate.length > 2) {
                expiryDate = expiryDate.slice(0, 2) + '/' + expiryDate.slice(2, 4);
            }
            expiryDate = expiryDate.slice(0, 5);
            this.value = expiryDate;
        });
    }

    const cvvInput = document.getElementById('cvv');
    if (cvvInput) {
        cvvInput.addEventListener('input', function(e) {
            let cvv = this.value.replace(/\D/g, '');
            cvv = cvv.slice(0, 4);
            this.value = cvv;
        });
    }
}

function initializeBodyPhotosStep() {
    const uploadBoxes = document.querySelectorAll('.photo-upload-box');

    uploadBoxes.forEach(box => {
        const input = box.querySelector('.photo-upload-input');
        const fileNameDisplay = box.querySelector('.file-name');
        const previewContainer = box.querySelector('.upload-preview');

        if (input) {
            input.addEventListener('change', function(e) {
                handleFileUpload(e.target.files[0], box, fileNameDisplay, previewContainer);
            });

            box.addEventListener('dragover', function(e) {
                e.preventDefault();
                box.classList.add('dragover');
            });

            box.addEventListener('dragleave', function(e) {
                e.preventDefault();
                box.classList.remove('dragover');
            });

            box.addEventListener('drop', function(e) {
                e.preventDefault();
                box.classList.remove('dragover');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    input.files = files;
                    handleFileUpload(files[0], box, fileNameDisplay, previewContainer);
                }
            });
        }
    });
}

function handleFileUpload(file, box, fileNameDisplay, previewContainer) {
    if (!file) return;

    if (!file.type.startsWith('image/')) {
        alert('Please upload only image files.');
        return;
    }

    if (file.size > 10 * 1024 * 1024) {
        alert('File size should be less than 10MB.');
        return;
    }

    fileNameDisplay.textContent = file.name;
    fileNameDisplay.classList.remove('text-muted');
    fileNameDisplay.classList.add('text-success');

    const reader = new FileReader();
    reader.onload = function(e) {
        previewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        previewContainer.classList.remove('d-none');
    };
    reader.readAsDataURL(file);

    box.style.borderColor = '#28a745';
    box.style.backgroundColor = '#f8fff8';
}

function nextStep(step) {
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

    currentStep = step;

    if (step === 'summary') {
        generateAnswersSummary();
    }

    let nextStepElement;
    if (typeof step === 'number') {
        nextStepElement = document.getElementById(`step${step}`);
        if (!nextStepElement) {
            const availableSteps = Array.from(document.querySelectorAll('[id^="step"]:not([id^="step-"])')).map(el => {
                const match = el.id.match(/step(\d+)/);
                return match ? parseInt(match[1]) : null;
            }).filter(num => num !== null).sort((a, b) => a - b);

            const nextAvailable = availableSteps.find(num => num > step);
            if (nextAvailable) {
                return nextStep(nextAvailable);
            } else if (availableSteps.length > 0) {
                return nextStep('summary');
            } else {
                 return;
            }
        }
    } else {
        nextStepElement = document.getElementById(`step-${step}`);
        if (!nextStepElement) {
             return;
        }
    }

    nextStepElement.classList.add('active');
    updateProgressBar();
    window.scrollTo(0, 0);

    if (step === 3 && document.getElementById("weightLossChart")) {
        initializeWeightLossChart();
    }
}

function prevStep(fromStep) {
    const numericSteps = Array.from(document.querySelectorAll('[id^="step"]:not([id^="step-"])')).map(el => {
        const match = el.id.match(/step(\d+)/);
        return match ? parseInt(match[1]) : null;
    }).filter(num => num !== null).sort((a, b) => a - b);

    const stringSteps = ['summary', 'account', 'verification', 'body-photos', 'products', 'address', 'payment'];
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
            prevStepValue = 'summary';
        }
    }

    nextStep(prevStepValue);
}

function updateProgressBar() {
    const formSteps = document.querySelectorAll('[id^="step"]:not([id^="step-"])');
    const actualQuestionSteps = formSteps.length;
    let stepNumber;

    if (typeof currentStep === 'number') {
        const availableSteps = Array.from(formSteps).map(el => {
            const match = el.id.match(/step(\d+)/);
            return match ? parseInt(match[1]) : null;
        }).filter(num => num !== null).sort((a, b) => a - b);

        const positionInAvailableSteps = availableSteps.indexOf(currentStep);
        if (positionInAvailableSteps !== -1) {
            stepNumber = positionInAvailableSteps + 1;
        } else {
            stepNumber = currentStep;
        }
    } else {
        switch(currentStep) {
            case 'summary': stepNumber = actualQuestionSteps + 1; break;
            case 'account': stepNumber = actualQuestionSteps + 2; break;
            case 'verification': stepNumber = actualQuestionSteps + 3; break;
            case 'body-photos': stepNumber = actualQuestionSteps + 4; break;
            case 'products': stepNumber = actualQuestionSteps + 5; break;
            case 'address': stepNumber = actualQuestionSteps + 6; break;
            case 'payment': stepNumber = actualQuestionSteps + 7; break;
            default: stepNumber = 1;
        }
    }

    const actualTotalSteps = actualQuestionSteps + additionalSteps;
    const progressPercentage = (stepNumber / actualTotalSteps) * 100;

    const progressBar = document.getElementById('progress-bar');
    if (progressBar) {
        progressBar.style.width = `${progressPercentage}%`;
    }

    const currentStepEl = document.getElementById('current-step');
    if (currentStepEl) {
        currentStepEl.textContent = `Step ${stepNumber} of ${actualTotalSteps}`;
    }

    const stepName = stepNames[currentStep] || "Step " + currentStep;
    const stepNameEl = document.getElementById('step-name');
    if (stepNameEl) {
        stepNameEl.textContent = stepName;
    }
}

function validateStep(currentStepNum, nextStepNum) {
    const currentStepElement = document.getElementById(`step${currentStepNum}`);
    if (!currentStepElement) {
         nextStep(nextStepNum);
        return;
    }

    if (currentStepNum === 2) {
        const isImperial = document.getElementById('imperial-units')?.checked;

        if (isImperial) {
            const weightSt = parseFloat(document.getElementById('weight-st').value) || 0;
            const weightLb = parseFloat(document.getElementById('weight-lb').value) || 0;
            const heightFt = parseFloat(document.getElementById('height-ft').value) || 0;
            const heightIn = parseFloat(document.getElementById('height-in').value) || 0;

            let isValid = true;

            if (weightSt === 0 && weightLb === 0) {
                document.getElementById('weight-st').classList.add('is-invalid');
                document.getElementById('weight-lb').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('weight-st').classList.remove('is-invalid');
                document.getElementById('weight-lb').classList.remove('is-invalid');
            }

            if (heightFt === 0 && heightIn === 0) {
                document.getElementById('height-ft').classList.add('is-invalid');
                document.getElementById('height-in').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('height-ft').classList.remove('is-invalid');
                document.getElementById('height-in').classList.remove('is-invalid');
            }

            if (isValid) {
                const weightKg = convertImperialToMetricWeight(weightSt, weightLb);
                const heightCm = convertImperialToMetricHeight(heightFt, heightIn);

                const weightKgInput = document.getElementById('weight-kg');
                const heightCmInput = document.getElementById('height-cm');

                if (weightKgInput) {
                    weightKgInput.value = weightKg.toFixed(1);
                }

                if (heightCmInput) {
                    heightCmInput.value = Math.round(heightCm);
                }

                nextStep(nextStepNum);
            }
            return;
        }
    }

    const requiredInputs = currentStepElement.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;

    requiredInputs.forEach(input => {
        if (input.closest('#imperial-inputs') && document.getElementById('metric-units')?.checked) {
            return;
        }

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

    const radioGroups = currentStepElement.querySelectorAll('.options-container:not(.checkbox)');
    radioGroups.forEach(group => {
        const inputElement = group.querySelector('input');
        if (!inputElement) return;

        let questionId = null;
        const nameMatch = inputElement.name.match(/\d+/);
        if (nameMatch) {
            questionId = nameMatch[0];
        }

        const checked = group.querySelector('input:checked');
        const errorElement = questionId ? document.getElementById(`error-${questionId}`) : null;

        if (!checked) {
            isValid = false;
            if (errorElement) {
                errorElement.style.display = 'block';
            }
        } else if (errorElement) {
            errorElement.style.display = 'none';
        }
    });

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

    const continueButton = accountForm.querySelector('button[onclick="validateAccount()"]');
    continueButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    continueButton.disabled = true;

    const userInfo = {
        name: name.value,
        email: email.value
    };
    localStorage.setItem('consultationUserInfo', JSON.stringify(userInfo));

    stepNames.verification = "ID Verification";
    additionalSteps = 7;

    setTimeout(() => {
        nextStep('verification');
        continueButton.innerHTML = 'Continue';
        continueButton.disabled = false;
    }, 1000);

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
     })
    .catch(error => {
     });
}

function validateIDVerification() {
    let isValid = true;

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

    if (isValid) {
        stepNames.verification = "ID Verification";
        stepNames['body-photos'] = "Body Photos";
        additionalSteps = 7;
        totalSteps = questionSteps + additionalSteps;

        nextStep('body-photos');
    }
}

function validateBodyPhotos() {
    const sideBodyInput = document.getElementById('side-body-photo');
    const frontBodyInput = document.getElementById('front-body-photo');
    const scaleInput = document.getElementById('scale-photo');

    let isValid = true;

    if (!sideBodyInput.files || sideBodyInput.files.length === 0) {
        document.getElementById('side-body-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('side-body-error').style.display = 'none';
    }

    if (!frontBodyInput.files || frontBodyInput.files.length === 0) {
        document.getElementById('front-body-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('front-body-error').style.display = 'none';
    }

    if (!scaleInput.files || scaleInput.files.length === 0) {
        document.getElementById('scale-photo-error').style.display = 'block';
        isValid = false;
    } else {
        document.getElementById('scale-photo-error').style.display = 'none';
    }

    if (isValid) {
        const continueButton = document.querySelector('#step-body-photos .btn-primary');
        continueButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        continueButton.disabled = true;

        setTimeout(() => {
            nextStep('products');
            continueButton.innerHTML = 'Continue to Products';
            continueButton.disabled = false;
        }, 1500);
    } else {
        const firstError = document.querySelector('.error-message[style*="block"]');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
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
        nextStep('payment');
        setTimeout(updateOrderSummary, 100);
    }

    return isValid;
}

function validateFormSubmission(e) {
    const termsInput = document.querySelector('input[name="terms"]');
    if (termsInput && !termsInput.checked) {
        e.preventDefault();
        alert('Please accept the Terms and Conditions to continue.');
        return;
    }

    const cardNumber = document.getElementById('card_number');
    const expiryDate = document.getElementById('expiry_date');
    const cvv = document.getElementById('cvv');
    let isValid = true;

    if (cardNumber) {
        if (!cardNumber.value || cardNumber.value.replace(/\D/g, '').length !== 16) {
            cardNumber.classList.add('is-invalid');
            isValid = false;
        } else {
            cardNumber.classList.remove('is-invalid');
        }
    }

    if (expiryDate) {
        if (!expiryDate.value || !expiryDate.value.match(/^\d{2}\/\d{2}$/)) {
            expiryDate.classList.add('is-invalid');
            isValid = false;
        } else {
            expiryDate.classList.remove('is-invalid');
        }
    }

    if (cvv) {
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
}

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

    const errorElements = container.parentElement.querySelectorAll('.error-message');
    errorElements.forEach(el => el.style.display = 'none');

    const questionId = input.name.match(/\d+/);
    if (questionId && (questionId[0] == 2 || questionId[0] == 3)) {
        if (document.getElementById("weightLossChart")) {
            setTimeout(initializeWeightLossChart, 100);
        }
    }

    // Check if this is step 12 (weight loss medications question)
    // Find the question ID for step 12 medication question
    if (questionId) {
        // Check if we're in step 12 by looking at the step container
        const currentStep = element.closest('.form-step');
        if (currentStep && currentStep.id === 'step12') {
            handleMedicationSelection(input);
        }
    }
}

function handleMedicationSelection(input) {
    const medicationValue = input.value;
    const medicationText = input.getAttribute('data-option-text');

    // Define which medications should trigger follow-up questions
    const medicationsRequiringFollowup = [
        'Wegovy / Ozempic (Semaglutide)',
        'Mounjaro (Tirzepatide)',
        'Saxenda / Victoza (Liraglutide)',
        'Alli /Xenical (Orlistat)'
    ];

    // Check if selected medication requires follow-up questions
    if (medicationsRequiringFollowup.includes(medicationValue) ||
        medicationsRequiringFollowup.includes(medicationText)) {
        showMedicationFollowupQuestions(medicationValue);
    } else {
        // Hide follow-up questions if "I have never taken any of these medications before" is selected
        hideMedicationFollowupQuestions();
    }
}

function showMedicationFollowupQuestions(selectedMedication) {
    // Remove existing follow-up questions if any
    hideMedicationFollowupQuestions();

    // Create follow-up questions container
    const followupContainer = document.createElement('div');
    followupContainer.id = 'medication-followup-questions';
    followupContainer.className = 'medication-followup mt-4 p-3 border rounded bg-light';

    followupContainer.innerHTML = `
        <h5 class="mb-3"><i class="fas fa-pills"></i> Additional Questions about ${selectedMedication}</h5>

        <!-- Current Dose Question -->
        <div class="mb-3">
            <label for="current-dose" class="form-label">Please state your current dose:</label>
            <input type="text"
                   id="current-dose"
                   name="medication_current_dose"
                   class="form-control"
                   placeholder="e.g., 2.4mg weekly, 15mg daily"
                   required>
            <div class="invalid-feedback">Please enter your current dose</div>
        </div>

        <!-- Last Medication Date Question -->
        <div class="mb-3">
            <label for="last-medication-date" class="form-label">Last time you had your medication:</label>
            <input type="date"
                   id="last-medication-date"
                   name="medication_last_date"
                   class="form-control"
                   required>
            <div class="invalid-feedback">Please select the date of your last medication</div>
        </div>

        <!-- Previous Provider Question -->
       <div class="mb-3">
    <label for="previous-provider" class="form-label">Who was your previous provider of this medication?</label>
    <input
        type="text"
        id="previous-provider"
        name="medication_previous_provider"
        class="form-control"
        required
        placeholder="Enter your previous provider">
    <div class="invalid-feedback">Please enter your previous provider</div>
</div>


        <!-- Other Provider Specification (hidden by default) -->
        <div class="mb-3" id="other-provider-container" style="display: none;">
            <label for="other-provider" class="form-label">Please specify other provider:</label>
            <input type="text"
                   id="other-provider"
                   name="medication_other_provider"
                   class="form-control"
                   placeholder="Enter provider name">
        </div>

        <!-- Hidden field to store selected medication -->
        <input type="hidden" name="selected_medication" value="${selectedMedication}">
    `;

    // Find the step 12 container and append follow-up questions
    const step12Container = document.querySelector('#step12');
    if (step12Container) {
        // Insert after the options container but before navigation buttons
        const buttonGroup = step12Container.querySelector('.button-group');
        if (buttonGroup) {
            buttonGroup.parentNode.insertBefore(followupContainer, buttonGroup);
        } else {
            step12Container.appendChild(followupContainer);
        }
    }

    // Add event listener for "Other" provider selection
    const providerSelect = document.getElementById('previous-provider');
    if (providerSelect) {
        providerSelect.addEventListener('change', function() {
            const otherContainer = document.getElementById('other-provider-container');
            const otherInput = document.getElementById('other-provider');

            if (this.value === 'Other') {
                otherContainer.style.display = 'block';
                otherInput.required = true;
            } else {
                otherContainer.style.display = 'none';
                otherInput.required = false;
                otherInput.value = '';
            }
        });
    }

    // Smooth scroll to the follow-up questions
    setTimeout(() => {
        followupContainer.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }, 100);
}

function hideMedicationFollowupQuestions() {
    const existingFollowup = document.getElementById('medication-followup-questions');
    if (existingFollowup) {
        existingFollowup.remove();
    }
}

// Enhanced validation function for step 12
function validateMedicationStep() {
    let isValid = true;
    const step12 = document.querySelector('#step12');

    // Validate main medication selection
    const medicationInputs = step12.querySelectorAll('input[type="radio"]');
    const medicationSelected = Array.from(medicationInputs).some(input => input.checked);

    if (!medicationSelected) {
        const errorElement = step12.querySelector('.error-message');
        if (errorElement) {
            errorElement.style.display = 'block';
            errorElement.textContent = 'Please select an option.';
        }
        isValid = false;
    }

    // Validate follow-up questions if they exist
    const followupContainer = document.getElementById('medication-followup-questions');
    if (followupContainer) {
        const requiredFields = followupContainer.querySelectorAll('input[required], select[required]');

        requiredFields.forEach(field => {
            const fieldContainer = field.closest('.mb-3');
            const invalidFeedback = fieldContainer?.querySelector('.invalid-feedback');

            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                if (invalidFeedback) {
                    invalidFeedback.style.display = 'block';
                }
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
                if (invalidFeedback) {
                    invalidFeedback.style.display = 'none';
                }
            }
        });
    }

    return isValid;
}

// Update your main validation function to include medication step validation
function validateStep(currentStep, nextStep) {
    // Your existing validation logic...

    // Special handling for medication step (step 12)
    if (currentStep === 12) {
        if (!validateMedicationStep()) {
            return false;
        }
    }

    // Continue with your existing validation and navigation logic...
    // If validation passes, proceed to next step
    if (nextStep !== 'summary') {
        nextStep(nextStep);
    } else {
        // Handle summary step
        showSummary();
    }
}

function selectCheckbox(element, exclusiveId = null) {
    const input = element.querySelector('input');
    if (!input) return;

    if (input.checked) {
        element.classList.add('selected');
    } else {
        element.classList.remove('selected');
    }

    if (exclusiveId) {
        const exclusiveInput = document.getElementById(exclusiveId);
        if (!exclusiveInput) return;

        const container = element.closest('.options-container');
        const options = container.querySelectorAll('.option-card input');

        if (input.id === exclusiveId && input.checked) {
            options.forEach(option => {
                if (option.id !== exclusiveId) {
                    option.checked = false;
                    option.closest('.option-card').classList.remove('selected');
                }
            });
        } else if (input.checked && exclusiveInput.checked) {
            exclusiveInput.checked = false;
            exclusiveInput.closest('.option-card').classList.remove('selected');
        }
    }
}

function initSummaryGenerator() {
    window.questionTexts = {};

    document.querySelectorAll('.form-step h4').forEach(header => {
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

function calculateBMI() {
    const weightInput = document.querySelector('input[name="answers[2]"]');
    const heightInput = document.querySelector('input[name="answers[3]"]');

    if (weightInput && heightInput && weightInput.value && heightInput.value) {
        const weight = parseFloat(weightInput.value);
        const height = parseFloat(heightInput.value) / 100;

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
        weight: 80,
        height: 1.75
    };
}

window.validateIDVerification = validateIDVerification;
window.validateBodyPhotos = validateBodyPhotos;
window.updateProgressBar = updateProgressBar;
window.prevStep = prevStep;
window.nextStep = nextStep;
window.validateStep = validateStep;
window.validateAccount = validateAccount;
window.validateProducts = validateProducts;
window.validateAddress = validateAddress;
window.selectOption = selectOption;
window.selectCheckbox = selectCheckbox;
window.togglePassword = togglePassword;
window.calculateBMI = calculateBMI;
</script>
