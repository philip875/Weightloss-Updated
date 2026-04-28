@extends('layouts.ecommerce')
@section('page_title', 'Weight Loss Eligibility Check')
@section('content')
<div class="container eligibility-container">
    <div class="eligibility-header">
        <h2>Weight Loss Eligibility Check</h2>
        <p class="text-muted">Complete this quick check to find the most appropriate products for your needs.</p>
    </div>

    <div class="progress-container">
        <div class="progress-steps">
            <div class="progress-completed" id="progress-bar"></div>
            <div class="progress-step active" id="step-progress-1">
                1
                <span class="progress-step-text ms-3">Age Verification</span>
            </div>
            <div class="progress-step" id="step-progress-2">
                2
                <span class="progress-step-text">BMI Calculator</span>
            </div>
            <div class="progress-step" id="step-progress-3">
                3
                <span class="progress-step-text">Consent</span>
            </div>
        </div>
    </div>

    <form id="eligibilityForm">
        <!-- Step 1: Age Verification -->
        <div class="eligibility-step active" id="step1">
            <div class="eligibility-step-header">
                <div class="step-number">1</div>
                <h3 class="step-title">Age Verification</h3>
            </div>
            <p>Please confirm that you are 18 years or older to proceed.</p>
            <div class="mb-3">
               <div class="form-check mb-3">
    <input class="form-check-input" type="radio" name="ageVerification" id="ageYes" value="yes">
    <label class="form-check-label" for="ageYes">Yes, I am 18 years or older</label>
</div>

<div class="form-check">
    <input class="form-check-input" type="radio" name="ageVerification" id="ageNo" value="no">
    <label class="form-check-label" for="ageNo">No, I am under 18 years</label>
</div>

            </div>
            <div class="alert alert-danger hidden" id="ageAlert">
                <i class="fas fa-exclamation-circle"></i> You must be 18+ to proceed with our weight loss products.
            </div>
            <div class="text-end">
                <button type="button" class="btn btn-primary" id="continueToStep2">Continue <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>

        <!-- Step 2: BMI Calculator -->
        <div class="eligibility-step" id="step2">
            <div class="eligibility-step-header">
                <div class="step-number">2</div>
                <h3 class="step-title">BMI Calculator</h3>
            </div>
            <p>Please enter your height and weight to calculate your Body Mass Index (BMI).</p>

            <div class="unit-toggle btn-group mb-3" role="group">
                <button type="button" class="btn btn-outline-primary active" id="metricToggle">Metric (cm/kg)</button>
                <button type="button" class="btn btn-outline-primary" id="imperialToggle">Imperial (ft/lbs)</button>
            </div>

            <div id="metricUnits">
                  <div class="mb-3">
                    <label for="weightKg" class="form-label">Weight (kg)</label>
                    <input type="number" class="form-control" id="weightKg" placeholder="Enter your weight in kilograms">
                </div>
                <div class="mb-3">
                    <label for="heightCm" class="form-label">Height (cm)</label>
                    <input type="number" class="form-control" id="heightCm" placeholder="Enter your height in centimeters">
                </div>

            </div>

            <div id="imperialUnits" class="hidden">
                <div class="row mb-3">
                    <div class="col">
                        <label for="heightFt" class="form-label">Height (ft)</label>
                        <input type="number" class="form-control" id="heightFt" placeholder="Feet">
                    </div>
                    <div class="col">
                        <label for="heightIn" class="form-label">Height (in)</label>
                        <input type="number" class="form-control" id="heightIn" placeholder="Inches">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="weightLbs" class="form-label">Weight (lbs)</label>
                    <input type="number" class="form-control" id="weightLbs" placeholder="Enter your weight in pounds">
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="button" class="btn btn-primary" id="calculateBmi">Calculate BMI</button>
            </div>

            <div class="result-box hidden" id="bmiResult">
                <p class="bmi-result">Your BMI is: <span id="bmiValue">0</span></p>
                <p id="bmiCategory" class="mt-2"></p>
            </div>

            <div class="alert alert-danger hidden" id="bmiAlert">
                <i class="fas fa-exclamation-circle"></i>Based on the information provided, our current products may not fully meet your needs. We encourage you to contact us by email to discuss your specific requirements and explore possible solutions.

Email: info@myweightlosscentre.co.uk
            </div>

            <div class="text-end mt-3">
                <button type="button" class="btn btn-outline-primary" id="backToStep1"><i class="fas fa-arrow-left"></i> Back</button>
                <button type="button" class="btn btn-primary hidden" id="continueToStep3">Continue <i class="fas fa-arrow-right"></i></button>
            </div>
        </div>

        <!-- Step 3: Consent -->
        <div class="eligibility-step" id="step3">
            <div class="eligibility-step-header">
                <div class="step-number">3</div>
                <h3 class="step-title">Consent</h3>
            </div>

            <div class="consent-box">
                <h5 class="consent-title">Important Information</h5>
                <p>Our weight loss products are designed for adults with a BMI of 24 or higher. By continuing, you confirm the following:</p>
                <ul>
                    <li>I am 18 years or older</li>
                    <li>My BMI is 24 or above</li>
                    <li>I understand this is not a substitute for medical advice</li>
                    <li>I consent to viewing product recommendations based on this information</li>
                </ul>
            </div>

           <!-- Consent Block -->
<div class="p-4 border border-danger rounded bg-light mb-4" style="border-left: 5px solid #dc3545;">
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="consentCheck">
        <label class="form-check-label" for="consentCheck">
            <strong class="text-danger fs-5">I Agree & Consent</strong><br>
            <small class="text-muted">By checking this box, you confirm that you understand and agree to the medical treatment terms.</small>
        </label>
    </div>
</div>

<!-- Consent Alert -->
<div class="alert alert-danger hidden" id="consentAlert">
    <i class="fas fa-exclamation-circle me-1"></i> You must agree to the terms to proceed.
</div>


            <div class="text-end">
                <button type="button" class="btn btn-outline-primary" id="backToStep2"><i class="fas fa-arrow-left"></i> Back</button>
<button type="button" class="btn btn-primary" id="continueToProducts" disabled
    style="background-color: #ccc; border-color: #ccc; color: #666; cursor: not-allowed; opacity: 0.7;">
    Continue to Products <i class="fas fa-arrow-right"></i>
</button>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Progress bar and step indicators
        const progressBar = document.getElementById('progress-bar');
        const stepProgress1 = document.getElementById('step-progress-1');
        const stepProgress2 = document.getElementById('step-progress-2');
        const stepProgress3 = document.getElementById('step-progress-3');

        // Step elements
        const step1 = document.getElementById('step1');
        const step2 = document.getElementById('step2');
        const step3 = document.getElementById('step3');

        // Navigation buttons
        const continueToStep2 = document.getElementById('continueToStep2');
        const backToStep1 = document.getElementById('backToStep1');
        const continueToStep3 = document.getElementById('continueToStep3');
        const backToStep2 = document.getElementById('backToStep2');
        const continueToProducts = document.getElementById('continueToProducts');

        // Set initial progress bar width
        progressBar.style.width = '0%';

        // Unit toggle functionality
        const metricToggle = document.getElementById('metricToggle');
        const imperialToggle = document.getElementById('imperialToggle');
        const metricUnits = document.getElementById('metricUnits');
        const imperialUnits = document.getElementById('imperialUnits');

        metricToggle.addEventListener('click', function() {
            metricToggle.classList.add('active');
            imperialToggle.classList.remove('active');
            metricUnits.classList.remove('hidden');
            imperialUnits.classList.add('hidden');
        });

        imperialToggle.addEventListener('click', function() {
            imperialToggle.classList.add('active');
            metricToggle.classList.remove('active');
            imperialUnits.classList.remove('hidden');
            metricUnits.classList.add('hidden');
        });

        // Step 1 navigation
        continueToStep2.addEventListener('click', function() {
            const selectedAge = document.querySelector('input[name="ageVerification"]:checked');
            const ageAlert = document.getElementById('ageAlert');

            if (!selectedAge) {
                ageAlert.textContent = 'Please select an option.';
                ageAlert.classList.remove('hidden');
                return;
            }

            if (selectedAge.value === 'no') {
                ageAlert.textContent = 'You must be 18+ to proceed with our weight loss products.';
                ageAlert.classList.remove('hidden');
                return;
            }

            // Hide alert and proceed to step 2
            ageAlert.classList.add('hidden');

            // Update UI
            step1.classList.remove('active');
            step2.classList.add('active');

            // Update progress indicators
            stepProgress1.classList.add('completed');
            stepProgress2.classList.add('active');
            progressBar.style.width = '50%';
        });

        backToStep1.addEventListener('click', function() {
            step2.classList.remove('active');
            step1.classList.add('active');

            // Update progress indicators
            stepProgress2.classList.remove('active');
            progressBar.style.width = '0%';
        });

        // BMI calculation functionality
        const calculateBmiBtn = document.getElementById('calculateBmi');
        const bmiResult = document.getElementById('bmiResult');
        const bmiValue = document.getElementById('bmiValue');
        const bmiCategory = document.getElementById('bmiCategory');
        const bmiAlert = document.getElementById('bmiAlert');

        calculateBmiBtn.addEventListener('click', function() {
            let bmi = 0;
            let isMetric = !metricUnits.classList.contains('hidden');

            if (isMetric) {
                const heightCm = parseFloat(document.getElementById('heightCm').value);
                const weightKg = parseFloat(document.getElementById('weightKg').value);

                if (!heightCm || !weightKg) {
                    alert('Please enter both height and weight.');
                    return;
                }

                // BMI formula: weight (kg) / [height (m)]²
                bmi = weightKg / Math.pow(heightCm/100, 2);
            } else {
                const heightFt = parseFloat(document.getElementById('heightFt').value) || 0;
                const heightIn = parseFloat(document.getElementById('heightIn').value) || 0;
                const weightLbs = parseFloat(document.getElementById('weightLbs').value);

                if (!weightLbs || (heightFt === 0 && heightIn === 0)) {
                    alert('Please enter both height and weight.');
                    return;
                }

                // Convert height to inches total
                const totalInches = (heightFt * 12) + heightIn;

                // BMI formula for imperial: (weight (lbs) / [height (inches)]²) × 703
                bmi = (weightLbs / Math.pow(totalInches, 2)) * 703;
            }

            // Display BMI result
            bmiValue.textContent = bmi.toFixed(1);
            bmiResult.classList.remove('hidden');

            // Determine BMI category and eligibility
            if (bmi < 24) {
                if (bmi < 18.5) {
                    category = 'Underweight';
                    bmiCategory.innerHTML = `Category: <span class="text-primary">${category}</span>`;
                } else if (bmi < 25) {
                    category = 'Normal weight';
                    bmiCategory.innerHTML = `Category: <span class="text-success">${category}</span>`;
                } else {
                    category = 'Overweight';
                    bmiCategory.innerHTML = `Category: <span class="text-warning">${category}</span>`;
                }

                bmiAlert.classList.remove('hidden');
                continueToStep3.classList.add('hidden');
            } else {
                if (bmi < 30) {
                    category = 'Overweight';
                    bmiCategory.innerHTML = `Category: <span class="text-warning">${category}</span>`;
                } else if (bmi < 35) {
                    category = 'Obesity Class I';
                    bmiCategory.innerHTML = `Category: <span class="text-danger">${category}</span>`;
                } else if (bmi < 40) {
                    category = 'Obesity Class II';
                    bmiCategory.innerHTML = `Category: <span class="text-danger">${category}</span>`;
                } else {
                    category = 'Obesity Class III';
                    bmiCategory.innerHTML = `Category: <span class="text-danger">${category}</span>`;
                }

                bmiAlert.classList.add('hidden');
                continueToStep3.classList.remove('hidden');
            }
        });

        // Step 2 to Step 3 navigation
        continueToStep3.addEventListener('click', function() {
            step2.classList.remove('active');
            step3.classList.add('active');

            // Update progress indicators
            stepProgress2.classList.add('completed');
            stepProgress3.classList.add('active');
            progressBar.style.width = '100%';
        });

        backToStep2.addEventListener('click', function() {
            step3.classList.remove('active');
            step2.classList.add('active');

            // Update progress indicators
            stepProgress3.classList.remove('active');
            progressBar.style.width = '50%';
        });

        // Consent checkbox functionality
        const consentCheck = document.getElementById('consentCheck');
        const consentAlert = document.getElementById('consentAlert');

      consentCheck.addEventListener('change', function () {
    if (this.checked) {
        continueToProducts.disabled = false;
        continueToProducts.style.backgroundColor = '#53C0CA'; // Bootstrap primary
        continueToProducts.style.borderColor = '#53C0CA';
        continueToProducts.style.color = '#fff';
        continueToProducts.style.cursor = 'pointer';
        continueToProducts.style.opacity = '1';
    } else {
        continueToProducts.disabled = true;
        continueToProducts.style.backgroundColor = '#ccc';
        continueToProducts.style.borderColor = '#ccc';
        continueToProducts.style.color = '#666';
        continueToProducts.style.cursor = 'not-allowed';
        continueToProducts.style.opacity = '0.7';
    }
});


        continueToProducts.addEventListener('click', function() {
            if (!consentCheck.checked) {
                consentAlert.classList.remove('hidden');
                return;
            }

            consentAlert.classList.add('hidden');
            // Submit the form or redirect to products page
            window.location.href = '/products/list';

        });
    });
</script>


@endsection
