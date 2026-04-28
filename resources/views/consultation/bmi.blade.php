@extends('consultation.layout')

@section('title', 'BMI Calculator - myBMI Consultation')

@section('additional-styles')
<style>
    .bmi-calculator {
        background: white;
        border-radius: 20px;
        padding: 3rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        margin: 2rem 0;
    }

    .bmi-toggle {
        display: flex;
        background: #f8f9fa;
        border-radius: 10px;
        padding: 0.5rem;
        margin: 2rem 0;
    }

    .bmi-toggle button {
        flex: 1;
        background: transparent;
        border: none;
        padding: 0.75rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .bmi-toggle button.active {
        background: var(--success-color);
        color: white;
    }

    .imperial-height {
        display: none;
    }

    .imperial-height.show {
        display: block;
    }

    .metric-height {
        display: block;
    }

    .metric-height.hide {
        display: none;
    }

    .bmi-result {
        text-align: center;
        margin: 3rem 0;
    }

    .bmi-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: var(--success-color);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        color: white;
        font-size: 2rem;
        font-weight: 700;
    }

    .bmi-scale {
        height: 20px;
        border-radius: 10px;
        background: linear-gradient(to right, var(--success-color) 0%, var(--primary-color) 50%, var(--danger-color) 100%);
        position: relative;
        margin: 2rem 0;
    }

    .bmi-indicator {
        position: absolute;
        top: -5px;
        left: 30%;
        width: 30px;
        height: 30px;
        background: white;
        border: 3px solid var(--primary-color);
        border-radius: 50%;
        transition: left 0.3s ease;
    }

    .bmi-category-display {
        font-size: 1.2rem;
        font-weight: 600;
        margin: 1rem 0;
        padding: 1rem;
        border-radius: 10px;
        background: rgba(83, 192, 202, 0.1);
        color: var(--primary-color);
    }

    @media (max-width: 768px) {
        .bmi-calculator {
            padding: 2rem 1rem;
        }
    }
</style>
@endsection

@section('content')
<?php $currentStep = 2; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="bmi-calculator fade-in">
            <div class="mb-4 text-center d-flex flex-column flex-md-row justify-content-between align-items-center text-md-start">
                <!-- Back Button -->
                <a href="{{ route('consultation.index') }}" class="mb-2 btn btn-outline-primary mb-md-0 d-none">
                    <i class="fas fa-arrow-left me-2"></i> Back to Details
                </a>

                <!-- Title -->
                <h4 class="mb-2 mb-md-0 fw-bold">Calculate your BMI</h4>

                <!-- Spacer on desktop only -->
                <div class="d-none d-md-block" style="width: 200px;"></div>
            </div>

            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                We need to calculate your BMI to ensure our treatments are suitable for you. A BMI of 24 or above is typically required for weight loss medications.
            </div>

            <div class="bmi-toggle">
                <button type="button" class="active" id="metric-btn" style="margin-right:9px !important;">Metric (cm/kg)</button>
                <button type="button" id="imperial-btn">Imperial (ft/lbs)</button>
            </div>

            <form id="bmi-form">
                <div class="mb-4 row">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Height</label>

                        <!-- Metric Height Input -->
                        <div class="metric-height" id="metric-height">
                            <div class="input-group">
                                <input type="number" class="form-control" id="height-input" placeholder="Enter height in cm" step="0.1" required>
                                <span class="input-group-text" id="height-unit">cm</span>
                            </div>
                            <small class="text-muted">Example: 175 cm</small>
                        </div>

                        <!-- Imperial Height Input (Feet and Inches) -->
                        <div class="imperial-height" id="imperial-height">
                            <div class="row">
                                <div class="col-6">
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="feet-input" placeholder="Feet" min="3" max="8" required>
                                        <span class="input-group-text">ft</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="inches-input" placeholder="Inches" min="0" max="11" step="0.1">
                                        <span class="input-group-text">in</span>
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">Example: 5 ft 11 in</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Weight</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="weight-input" placeholder="Enter weight" step="0.1" required>
                            <span class="input-group-text" id="weight-unit">kg</span>
                        </div>
                        <small class="text-muted" id="weight-example">Example: 80 kg</small>
                    </div>
                </div>

                <div class="text-center">
                    <button type="button" class="btn btn-success btn-lg" id="calculate-bmi">
                        <i class="fas fa-calculator me-2"></i> Calculate BMI
                    </button>
                </div>
            </form>

            <div id="bmi-result" class="bmi-result d-none">
                <h3>Your BMI Result</h3>
                <div class="bmi-circle">
                    <span id="bmi-value">-</span>
                </div>

                <div class="bmi-category-display" id="bmi-category">
                    <!-- Category will be displayed here -->
                </div>

                <div class="bmi-scale">
                    <div class="bmi-indicator"></div>
                </div>

                <div class="mb-4 d-flex justify-content-between small text-muted">
                    <span>Underweight<br>&lt;18.5</span>
                    <span>Normal<br>18.5-24.9</span>
                    <span>Overweight<br>25-29.9</span>
                    <span>Obese<br>≥30</span>
                </div>

                <div id="bmi-eligibility" class="mt-4">
                    <!-- Eligibility message will be displayed here -->
                </div>

                <div class="mt-4" id="continue-section" style="display: none;">
                    <button type="button" class="btn btn-primary btn-lg" id="start-consultation">
                        Continue to Verification <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const metricBtn = document.getElementById('metric-btn');
    const imperialBtn = document.getElementById('imperial-btn');
    const calculateBtn = document.getElementById('calculate-bmi');
    const startConsultationBtn = document.getElementById('start-consultation');

    // Input elements
    const heightInput = document.getElementById('height-input');
    const weightInput = document.getElementById('weight-input');
    const feetInput = document.getElementById('feet-input');
    const inchesInput = document.getElementById('inches-input');

    let currentBMI = 0;
    let isEligible = false;

    // Unit Switching
    metricBtn.addEventListener('click', switchToMetric);
    imperialBtn.addEventListener('click', switchToImperial);

    calculateBtn.addEventListener('click', handleCalculateBMI);
    startConsultationBtn.addEventListener('click', handleStartConsultation);

    loadSavedBMI();

    function switchToMetric() {
        // Clear all inputs when switching
        clearAllInputs();
        hideBMIResult();

        // Update button states
        metricBtn.classList.add('active');
        imperialBtn.classList.remove('active');

        // Show/hide appropriate inputs
        document.getElementById('metric-height').classList.remove('hide');
        document.getElementById('imperial-height').classList.remove('show');

        // Update labels and examples
        updateUnitLabels('cm', 'kg');

        showToast('Switched to Metric units. Please enter your measurements.', 'info');
    }

    function switchToImperial() {
        // Clear all inputs when switching
        clearAllInputs();
        hideBMIResult();

        // Update button states
        imperialBtn.classList.add('active');
        metricBtn.classList.remove('active');

        // Show/hide appropriate inputs
        document.getElementById('metric-height').classList.add('hide');
        document.getElementById('imperial-height').classList.add('show');

        // Update labels and examples
        updateUnitLabels('ft', 'lbs');

        showToast('Switched to Imperial units. Please enter your measurements.', 'info');
    }

    function clearAllInputs() {
        // Clear all inputs
        if (heightInput) heightInput.value = '';
        if (weightInput) weightInput.value = '';
        if (feetInput) feetInput.value = '';
        if (inchesInput) inchesInput.value = '';

        // Reset BMI variables
        currentBMI = 0;
        isEligible = false;
    }

    function hideBMIResult() {
        const bmiResult = document.getElementById('bmi-result');
        const continueSection = document.getElementById('continue-section');

        if (bmiResult) bmiResult.classList.add('d-none');
        if (continueSection) continueSection.style.display = 'none';
    }

    function handleCalculateBMI() {
        const isMetric = metricBtn.classList.contains('active');
        let heightData, weight;

        if (isMetric) {
            // Metric calculation
            heightData = parseFloat(heightInput.value);
            weight = parseFloat(weightInput.value);

            if (!heightData || !weight) {
                showToast('Please enter both height and weight.', 'error');
                return;
            }

            if (!validateMeasurements(heightData, weight, isMetric)) return;

            const bmiData = {
                height: heightData,
                weight: weight,
                height_unit: 'cm',
                weight_unit: 'kg'
            };

            sendBMIRequest(bmiData);

        } else {
            // Imperial calculation
            const feet = parseFloat(feetInput.value);
            const inches = parseFloat(inchesInput.value) || 0;
            weight = parseFloat(weightInput.value);

            if (!feet || !weight) {
                showToast('Please enter feet and weight. Inches are optional.', 'error');
                return;
            }

            // Convert to total feet for validation
            const totalFeet = feet + (inches / 12);
            if (!validateMeasurements(totalFeet, weight, isMetric)) return;

            // Send feet and inches separately to backend
            const bmiData = {
                feet: feet,
                inches: inches,
                weight: weight,
                height_unit: 'ft',
                weight_unit: 'lbs'
            };

            sendBMIRequest(bmiData);
        }
    }

    function sendBMIRequest(bmiData) {
        setButtonLoading('calculate-bmi', true);

        apiCall('/api/consultation/calculate-bmi', 'POST', bmiData)
            .then(result => {
                if (!result.success) throw new Error(result.message);

                currentBMI = result.bmi;
                isEligible = currentBMI >= 24;
                displayBMIResult(result.bmi, result.category);
                showToast('BMI calculated successfully.', 'success');
            })
            .catch(error => showToast(error.message || 'BMI calculation failed.', 'error'))
            .finally(() => setButtonLoading('calculate-bmi', false));
    }

    function handleStartConsultation() {
        if (!isEligible) return showToast('Your BMI does not meet the eligibility. Please consult first.', 'warning');
        window.location.href = '/consultation/verification';
    }

    function validateMeasurements(height, weight, isMetric) {
        if (isMetric) {
            if (height < 100 || height > 250) {
                showToast('Height must be between 100-250 cm.', 'error');
                return false;
            }
            if (weight < 30 || weight > 300) {
                showToast('Weight must be between 30-300 kg.', 'error');
                return false;
            }
        } else {
            if (height < 3 || height > 8) {
                showToast('Height must be between 3-8 feet.', 'error');
                return false;
            }
            if (weight < 66 || weight > 660) {
                showToast('Weight must be between 66-660 lbs.', 'error');
                return false;
            }
        }
        return true;
    }

    function updateUnitLabels(heightUnit, weightUnit) {
        const heightUnitEl = document.getElementById('height-unit');
        const weightUnitEl = document.getElementById('weight-unit');
        const weightExample = document.getElementById('weight-example');

        if (heightUnitEl) heightUnitEl.textContent = heightUnit;
        if (weightUnitEl) weightUnitEl.textContent = weightUnit;

        // Update placeholders and examples
        if (weightInput) {
            weightInput.placeholder = `Enter weight in ${weightUnit}`;
        }

        if (weightExample) {
            weightExample.textContent = heightUnit === 'cm' ? 'Example: 80 kg' : 'Example: 176 lbs';
        }
    }

    function displayBMIResult(bmi, category) {
        const bmiValue = document.getElementById('bmi-value');
        const bmiCategory = document.getElementById('bmi-category');
        const bmiResult = document.getElementById('bmi-result');

        if (bmiValue) bmiValue.textContent = bmi.toFixed(1);
        if (bmiCategory) bmiCategory.textContent = category;
        if (bmiResult) bmiResult.classList.remove('d-none');

        updateBMIIndicator(bmi);
        updateBMICircleColor(bmi);
        displayEligibilityMessage(bmi);
        scrollToBMIResult();
    }

    function updateBMIIndicator(bmi) {
        const indicator = document.querySelector('.bmi-indicator');
        if (!indicator) return;

        indicator.style.left = (bmi < 18.5) ? '10%' :
                               (bmi < 25) ? '35%' :
                               (bmi < 30) ? '65%' : '85%';
    }

    function updateBMICircleColor(bmi) {
        const circle = document.querySelector('.bmi-circle');
        if (!circle) return;

        circle.style.background = (bmi < 18.5) ? '#17a2b8' :
                                  (bmi < 25) ? '#28a745' :
                                  (bmi < 30) ? '#ffc107' : '#dc3545';
    }

    function displayEligibilityMessage(bmi) {
        const eligibilityDiv = document.getElementById('bmi-eligibility');
        if (!eligibilityDiv) return;

        const messages = {
            success: `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Eligible!</strong> You qualify for treatment. Start your consultation.
                </div>`,
            warning: `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Borderline:</strong> Consult our medical team. Treatments usually require BMI 24+.
                </div>`,
            info: `
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Info:</strong> Your BMI suggests treatments are unnecessary. Consult your doctor.
                </div>`
        };

        eligibilityDiv.innerHTML = (bmi >= 24) ? messages.success :
                                    (bmi >= 23) ? messages.warning :
                                    messages.info;
        isEligible = bmi >= 24;

        const continueSection = document.getElementById('continue-section');
        if (continueSection) {
            continueSection.style.display = isEligible ? 'block' : 'none';
        }
    }

    function scrollToBMIResult() {
        const bmiResult = document.getElementById('bmi-result');
        if (bmiResult) {
            bmiResult.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    function loadSavedBMI() {
        const saved = getFromSession('user_measurements');
        if (!saved || !saved.bmi) return;

        currentBMI = saved.bmi;
        isEligible = saved.eligible || false;
        displayBMIResult(saved.bmi, saved.category);
    }
});
</script>
@endsection
