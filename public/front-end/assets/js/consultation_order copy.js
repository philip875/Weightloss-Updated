// Unit conversion functions
function convertImperialToMetricWeight(stones, pounds) {
    // Convert stones and pounds to kg (1 stone = 14 pounds, 1 pound = 0.45359237 kg)
    const totalPounds = (stones * 14) + pounds;
    return totalPounds * 0.45359237;
}

function convertImperialToMetricHeight(feet, inches) {
    // Convert feet and inches to cm (1 foot = 12 inches, 1 inch = 2.54 cm)
    const totalInches = (feet * 12) + inches;
    return totalInches * 2.54;
}

// Enhanced BMI calculation with unit handling
function calculateBMI() {
    let weight = null;
    let height = null;

    // Check which unit system is active
    const isImperial = document.getElementById('imperial-units')?.checked;

    if (isImperial) {
        const weightSt = parseFloat(document.getElementById('weight-st').value) || 0;
        const weightLb = parseFloat(document.getElementById('weight-lb').value) || 0;
        const heightFt = parseFloat(document.getElementById('height-ft').value) || 0;
        const heightIn = parseFloat(document.getElementById('height-in').value) || 0;
        const element = document.querySelector("#step2 > h4:nth-child(6)");
        if (element) {
            element.style.display = "none";
        }
        // Convert to metric for BMI calculation
        if (weightSt > 0 || weightLb > 0) {
            weight = convertImperialToMetricWeight(weightSt, weightLb);
            // Update the hidden metric input for form submission
            const weightKgInput = document.getElementById('weight-kg');
            if (weightKgInput) {
                weightKgInput.value = weight.toFixed(1);
            }
        }

        if (heightFt > 0 || heightIn > 0) {
            height = convertImperialToMetricHeight(heightFt, heightIn) / 100; // convert cm to m
            // Update the hidden metric input for form submission
            const heightCmInput = document.getElementById('height-cm');
            if (heightCmInput) {
                heightCmInput.value = (height * 100).toFixed(0);
            }
        }
    } else {
        // Get metric values directly
        const weightKgInput = document.getElementById('weight-kg');
        const heightCmInput = document.getElementById('height-cm');

        if (weightKgInput && weightKgInput.value) {
            weight = parseFloat(weightKgInput.value);
        }

        if (heightCmInput && heightCmInput.value) {
            height = parseFloat(heightCmInput.value) / 100; // convert cm to m
        }
    }

    // Calculate BMI if we have both measurements
    if (weight > 0 && height > 0) {
        const bmi = weight / (height * height);
        return {
            bmi: bmi.toFixed(1),
            weight: weight,
            height: height * 100 // return height in cm
        };
    }

    // Default fallback values
    return {
        bmi: null,
        weight: 80, // Default weight in kg
        height: 175 // Default height in cm
    };
}

function toggleUnitSystem() {
    const metricInputs = document.getElementById('metric-inputs');
    const imperialInputs = document.getElementById('imperial-inputs');
    const isImperial = document.getElementById('imperial-units')?.checked;

    // Get the specific heading elements by their CSS selectors
    const metricWeightHeading = document.querySelector('#step2 > h4:nth-child(6)');
    const metricHeightDescription = document.querySelector('#step2 > p:nth-child(7)');

    if (isImperial) {
        // Update UI for imperial
        metricInputs.style.display = 'none';
        imperialInputs.style.display = 'block';

        // Hide metric-specific headings
        if (metricWeightHeading) metricWeightHeading.style.display = 'none';
        if (metricHeightDescription) metricHeightDescription.style.display = 'none';

        // Update required attributes
        document.querySelectorAll('#metric-inputs input[required]').forEach(input => {
            input.removeAttribute('required');
            input.dataset.wasRequired = 'true'; // Remember it was required
        });

        // Make imperial fields required
        const weightSt = document.getElementById('weight-st');
        const heightFt = document.getElementById('height-ft');
        if (weightSt) weightSt.setAttribute('required', '');
        if (heightFt) heightFt.setAttribute('required', '');

        // If metric values exist, convert them to imperial for the user
        const weightKg = parseFloat(document.getElementById('weight-kg').value);
        const heightCm = parseFloat(document.getElementById('height-cm').value);

        if (!isNaN(weightKg)) {
            // Convert kg to stones and pounds
            const totalPounds = weightKg / 0.45359237;
            const stones = Math.floor(totalPounds / 14);
            const pounds = Math.round(totalPounds % 14);

            document.getElementById('weight-st').value = stones;
            document.getElementById('weight-lb').value = pounds;
        }

        if (!isNaN(heightCm)) {
            // Convert cm to feet and inches
            const totalInches = heightCm / 2.54;
            const feet = Math.floor(totalInches / 12);
            const inches = Math.round(totalInches % 12);

            document.getElementById('height-ft').value = feet;
            document.getElementById('height-in').value = inches;
        }
    } else {
        // Update UI for metric
        metricInputs.style.display = 'block';
        imperialInputs.style.display = 'none';

        // Show metric-specific headings
        if (metricWeightHeading) metricWeightHeading.style.display = 'block';
        if (metricHeightDescription) metricHeightDescription.style.display = 'block';

        // Restore required attributes to metric inputs
        document.querySelectorAll('#metric-inputs input[data-was-required]').forEach(input => {
            input.setAttribute('required', '');
        });

        // Remove required from imperial fields
        document.querySelectorAll('#imperial-inputs input[required]').forEach(input => {
            input.removeAttribute('required');
        });

        // If imperial values exist, convert them to metric
        const weightSt = parseFloat(document.getElementById('weight-st').value) || 0;
        const weightLb = parseFloat(document.getElementById('weight-lb').value) || 0;
        const heightFt = parseFloat(document.getElementById('height-ft').value) || 0;
        const heightIn = parseFloat(document.getElementById('height-in').value) || 0;

        if (weightSt > 0 || weightLb > 0) {
            const weightKg = convertImperialToMetricWeight(weightSt, weightLb);
            document.getElementById('weight-kg').value = weightKg.toFixed(1);
        }

        if (heightFt > 0 || heightIn > 0) {
            const heightCm = convertImperialToMetricHeight(heightFt, heightIn);
            document.getElementById('height-cm').value = Math.round(heightCm);
        }
    }

    // Recalculate BMI
    if (document.getElementById("weightLossChart")) {
        setTimeout(initializeWeightLossChart, 100);
    }
}

// Function to get current step (placeholder - implement as needed)
function getCurrentStep() {
    // For example, you might parse it from URL or get it from a data attribute
    // This is a placeholder implementation
    return 3; // Assuming we're on step 3 for testing
}

// Initialize weight loss chart with both metric and imperial support
function initializeWeightLossChart() {
    const ctx = document.getElementById("weightLossChart");
    if (!ctx) return;

    // Calculate BMI using the enhanced function
    const bmiData = calculateBMI();
    let startWeight = bmiData.weight || 80;

    // Calculate projected weight loss (approximately 13.7% over 4 months)
    const targetWeight = startWeight * 0.863;

    // Destroy existing chart if it exists
    if (window.weightChart) {
        window.weightChart.destroy();
    }

    // Create new chart
    window.weightChart = new Chart(ctx, {
        type: "line",
        data: {
            labels: ["Start", "Month 1", "Month 2", "Month 3", "Month 4"],
            datasets: [{
                label: "Weight (kg)",
                data: [
                    startWeight,
                    startWeight * 0.95,
                    startWeight * 0.9,
                    startWeight * 0.88,
                    targetWeight
                ],
                fill: true,
                backgroundColor: "rgba(79, 192, 210, 0.2)",
                borderColor: "#4FC0D2",
                tension: 0.4,
                pointBackgroundColor: "#4FC0D2",
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    suggestedMin: targetWeight * 0.95,
                    suggestedMax: startWeight * 1.05,
                    ticks: {
                        callback: function(value) {
                            // Show weight in either kg or st/lb based on selected unit
                            const isImperial = document.getElementById('imperial-units')?.checked;
                            if (isImperial) {
                                // Convert kg to stones and pounds
                                const totalPounds = value / 0.45359237;
                                const stones = Math.floor(totalPounds / 14);
                                const pounds = Math.round(totalPounds % 14);
                                return `${stones}st ${pounds}lb`;
                            } else {
                                return `${value.toFixed(1)} kg`;
                            }
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            // Show weight in either kg or st/lb based on selected unit
                            const isImperial = document.getElementById('imperial-units')?.checked;
                            const value = context.raw;

                            if (isImperial) {
                                // Convert kg to stones and pounds
                                const totalPounds = value / 0.45359237;
                                const stones = Math.floor(totalPounds / 14);
                                const pounds = Math.round(totalPounds % 14);
                                return `Weight: ${stones}st ${pounds}lb`;
                            } else {
                                return `Weight: ${value.toFixed(1)} kg`;
                            }
                        }
                    }
                },
                legend: {
                    display: false
                }
            }
        }
    });

    // Update BMI information
    if (bmiData.bmi) {
        const bmiElement = document.getElementById('bmi-value');
        if (bmiElement) {
            bmiElement.textContent = bmiData.bmi;
            const bmiCategoryElement = document.getElementById('bmi-category');
            const bmiHiddenInput = document.getElementById('bmi-hidden');
            if (bmiHiddenInput) {
                bmiHiddenInput.value = bmiData.bmi;
            }

            if (bmiCategoryElement) {
                const bmi = parseFloat(bmiData.bmi);
                let category = '';
                let color = '';

                if (bmi < 18.5) {
                    category = 'Underweight';
                    color = '#17a2b8'; // Info blue
                } else if (bmi < 25) {
                    category = 'Healthy Weight';
                    color = '#28a745'; // Success green
                } else if (bmi < 30) {
                    category = 'Overweight';
                    color = '#ffc107'; // Warning yellow
                } else {
                    category = 'Obese';
                    color = '#dc3545'; // Danger red
                }

                bmiCategoryElement.textContent = category;
                bmiCategoryElement.style.color = color;

                // Step 3 specific BMI eligibility check
                checkStep3BMIEligibility(bmi);
            }
        }
    }
}
// BMI Calculation and Step Validation Script
document.addEventListener('DOMContentLoaded', function() {
    // Global variables to track steps and BMI
    let currentStep = 1;
    let calculatedBMI = 0;

    // Get critical DOM elements
    const continueBtn = document.getElementById('continue-btn');
    const eligibilityMessage = document.getElementById('eligibility-message');

    // Initialize units and BMI calculation event listeners
    initializeUnitSelectors();
    initializeBMICalculation();

    // Track the current active step
    // This function should be called when navigating between steps
    function updateCurrentStep(step) {
        currentStep = step;

        // If we're on step 3, check BMI eligibility
        if (currentStep === 3) {
            checkBMIEligibility();
        } else {
            // If we're not on step 3, make sure the continue button is visible
            if (continueBtn) {
                continueBtn.style.display = '';
                continueBtn.classList.remove('visually-hidden');
                continueBtn.disabled = false;
            }
        }
    }

    // Initialize unit selectors for metric/imperial
    function initializeUnitSelectors() {
        const metricRadio = document.getElementById('metric-units');
        const imperialRadio = document.getElementById('imperial-units');
        const metricInputs = document.getElementById('metric-inputs');
        const imperialInputs = document.getElementById('imperial-inputs');

        if (metricRadio && imperialRadio) {
            metricRadio.addEventListener('change', function() {
                metricInputs.style.display = 'block';
                imperialInputs.style.display = 'none';
                recalculateBMI();
            });

            imperialRadio.addEventListener('change', function() {
                metricInputs.style.display = 'none';
                imperialInputs.style.display = 'block';
                recalculateBMI();
            });
        }
    }

    // Initialize BMI calculation based on weight and height inputs
    function initializeBMICalculation() {
        // Metric inputs
        const weightKg = document.getElementById('weight-kg');
        const heightCm = document.getElementById('height-cm');

        // Imperial inputs
        const weightSt = document.getElementById('weight-st');
        const weightLb = document.getElementById('weight-lb');
        const heightFt = document.getElementById('height-ft');
        const heightIn = document.getElementById('height-in');

        // Add event listeners to all inputs to trigger BMI calculation
        if (weightKg && heightCm) {
            weightKg.addEventListener('input', recalculateBMI);
            heightCm.addEventListener('input', recalculateBMI);
        }

        if (weightSt && weightLb && heightFt && heightIn) {
            weightSt.addEventListener('input', recalculateBMI);
            weightLb.addEventListener('input', recalculateBMI);
            heightFt.addEventListener('input', recalculateBMI);
            heightIn.addEventListener('input', recalculateBMI);
        }
    }

    // Recalculate BMI based on current inputs
    function recalculateBMI() {
        const unitType = document.querySelector('input[name="units"]:checked').value;
        let weight, height, bmi;

        if (unitType === 'metric') {
            // Metric calculation
            weight = parseFloat(document.getElementById('weight-kg').value);
            height = parseFloat(document.getElementById('height-cm').value) / 100; // convert cm to m

            if (!isNaN(weight) && !isNaN(height) && height > 0) {
                bmi = weight / (height * height);
            }
        } else {
            // Imperial calculation
            const stones = parseFloat(document.getElementById('weight-st').value) || 0;
            const pounds = parseFloat(document.getElementById('weight-lb').value) || 0;
            const feet = parseFloat(document.getElementById('height-ft').value) || 0;
            const inches = parseFloat(document.getElementById('height-in').value) || 0;

            // Convert to consistent units (kg and m)
            weight = (stones * 14 + pounds) * 0.45359237; // convert to kg
            height = (feet * 12 + inches) * 0.0254; // convert to m

            if (weight > 0 && height > 0) {
                bmi = weight / (height * height);
            }
        }

        if (bmi) {
            // Round to 1 decimal place
            calculatedBMI = Math.round(bmi * 10) / 10;

            // Update BMI display
            const bmiValue = document.getElementById('bmi-value');
            const bmiHidden = document.getElementById('bmi-hidden');
            const bmiCategory = document.getElementById('bmi-category');

            if (bmiValue) bmiValue.textContent = calculatedBMI.toFixed(1);
            if (bmiHidden) bmiHidden.value = calculatedBMI.toFixed(1);

            // Update BMI category
            if (bmiCategory) {
                if (calculatedBMI < 18.5) {
                    bmiCategory.textContent = 'Underweight';
                } else if (calculatedBMI < 25) {
                    bmiCategory.textContent = 'Normal weight';
                } else if (calculatedBMI < 30) {
                    bmiCategory.textContent = 'Overweight';
                } else {
                    bmiCategory.textContent = 'Obesity';
                }
            }

            // Update chart if it exists
            updateWeightLossChart(calculatedBMI);

            // Check eligibility if we're on step 3
            if (currentStep === 3) {
                checkBMIEligibility();
            }

            // Save BMI to localStorage for persistence
            localStorage.setItem('bmi', calculatedBMI.toFixed(1));
        }
    }

    // Check if BMI makes user eligible for the program
    function checkBMIEligibility() {
        if (currentStep !== 3) return; // Only run on step 3

        // If we don't have a calculated BMI yet, try to get it from localStorage
        if (!calculatedBMI) {
            const storedBmi = localStorage.getItem('bmi');
            if (storedBmi) calculatedBMI = parseFloat(storedBmi);
        }

        // Make sure we have the DOM elements
        const continueBtn = document.getElementById('continue-btn');
        const eligibilityMessage = document.getElementById('eligibility-message');

        if (!continueBtn || !eligibilityMessage) return;

        if (calculatedBMI < 27) {
            // User is NOT eligible - Hide continue button and show warning message

            // First approach: CSS display property
            continueBtn.style.display = 'none';

            // Second approach: Bootstrap's visually-hidden class
            continueBtn.classList.add('visually-hidden');

            // Third approach: disable the button
            continueBtn.disabled = true;

            // Fourth approach: add a data attribute
            continueBtn.setAttribute('data-bmi-eligible', 'false');

            // Update the eligibility message
            eligibilityMessage.className = 'mt-3 text-center fw-bold alert alert-warning';
            eligibilityMessage.textContent = 'You are not eligible for our weight loss program.';

            // Add !important flag to display none (extra insurance)
            continueBtn.style.cssText = 'display: none !important';
        } else {
            // User IS eligible - Show continue button and success message

            // Remove all hiding methods
            continueBtn.style.display = '';
            continueBtn.style.cssText = '';
            continueBtn.classList.remove('visually-hidden');
            continueBtn.disabled = false;
            continueBtn.setAttribute('data-bmi-eligible', 'true');

            // Update the eligibility message
            eligibilityMessage.className = 'mt-3 text-center fw-bold alert alert-success';
            eligibilityMessage.textContent = 'You are eligible for our weight loss program.';
        }
    }

    // Update the weight loss chart (dummy implementation)
    function updateWeightLossChart(bmi) {
        const chartCanvas = document.getElementById('weightLossChart');

        if (!chartCanvas) return;

        // You can implement the actual chart drawing here using Chart.js or similar
        // This is just a placeholder
    }

    // Override the existing validateStep function to enforce BMI check
 // Form validation functions - Combined solution
function validateStep(currentStepNum, nextStepNum) {
    const currentStepElement = document.getElementById(`step${currentStepNum}`);
    if (!currentStepElement) {
        console.error(`Step element #step${currentStepNum} not found, skipping to next step`);
        nextStep(nextStepNum);
        return;
    }

    let isValid = true;

    // Special handling for step 3 - BMI eligibility check
    if (currentStepNum === 3) {
        // Check BMI eligibility first
        const continueBtn = document.getElementById('continue-btn');
        const isEligible = continueBtn &&
                          continueBtn.getAttribute('data-bmi-eligible') === 'true' &&
                          !continueBtn.classList.contains('visually-hidden');

        if (!isEligible) {
            // User is not eligible, do not proceed
            alert('You must have a BMI of 27 or higher to continue.');
            return false;
        }
    }

    // Special handling for step 2 (BMI inputs)
    if (currentStepNum === 2) {
        // Check which unit system is active
        const isImperial = document.getElementById('imperial-units')?.checked;

        if (isImperial) {
            isValid = validateImperialUnits();
        } else {
            // Validate metric inputs
            const weightInput = document.getElementById('weight-kg');
            const heightInput = document.getElementById('height-cm');

            if (weightInput && !weightInput.value) {
                weightInput.classList.add('is-invalid');
                isValid = false;
            } else if (weightInput) {
                weightInput.classList.remove('is-invalid');
            }

            if (heightInput && !heightInput.value) {
                heightInput.classList.add('is-invalid');
                isValid = false;
            } else if (heightInput) {
                heightInput.classList.remove('is-invalid');
            }
        }
    } else {
        // Regular validation for other steps
        // 1. Validate required fields
        isValid = validateRequiredFields(currentStepElement) && isValid;

        // 2. Validate radio button groups
        isValid = validateRadioGroups(currentStepElement) && isValid;

        // 3. Validate checkbox groups (if any are required)
        isValid = validateCheckboxGroups(currentStepElement) && isValid;
    }

    // If valid, proceed to next step
    if (isValid) {
        nextStep(nextStepNum);
    } else {
        // Scroll to the first error if not valid
        const firstError = currentStepElement.querySelector('.is-invalid, .error-message[style*="block"]');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    return isValid;
}

function validateRequiredFields(stepElement) {
    const requiredInputs = stepElement.querySelectorAll('input[required], select[required], textarea[required]');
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

            // Find the parent form-group and add error class if available
            const formGroup = input.closest('.mb-3');
            if (formGroup) {
                formGroup.classList.add('has-error');
            }
        } else {
            input.classList.remove('is-invalid');

            // Remove error class from parent
            const formGroup = input.closest('.mb-3');
            if (formGroup) {
                formGroup.classList.remove('has-error');
            }
        }
    });

    return isValid;
}

function validateRadioGroups(stepElement) {
    const radioGroups = stepElement.querySelectorAll('.options-container:not(.checkbox)');
    let isValid = true;

    radioGroups.forEach(group => {
        // Skip if the group is empty or doesn't contain radio buttons
        const radioInputs = group.querySelectorAll('input[type="radio"]');
        if (radioInputs.length === 0) return;

        // Try to get the question ID from the name attribute
        let questionId = null;
        const nameMatch = radioInputs[0].name.match(/\d+/);
        if (nameMatch) {
            questionId = nameMatch[0];
        }

        // Check if any radio in the group is checked
        const checked = group.querySelector('input[type="radio"]:checked');
        const errorElement = questionId ? document.getElementById(`error-${questionId}`) : null;

        if (!checked) {
            isValid = false;

            // Only manipulate the error element if it exists
            if (errorElement) {
                errorElement.style.display = 'block';
            }

            // Add visual indication to the group
            group.classList.add('error-highlight');
        } else {
            // Hide error message if any option is selected
            if (errorElement) {
                errorElement.style.display = 'none';
            }

            // Remove error highlight
            group.classList.remove('error-highlight');
        }
    });

    return isValid;
}

function validateCheckboxGroups(stepElement) {
    // Check if any checkbox group is required
    const checkboxGroups = stepElement.querySelectorAll('.options-container.checkbox');
    let isValid = true;

    checkboxGroups.forEach(group => {
        // Skip if the group is empty
        const checkboxInputs = group.querySelectorAll('input[type="checkbox"]');
        if (checkboxInputs.length === 0) return;

        // Try to get the question ID
        let questionId = null;
        const nameMatch = checkboxInputs[0].name.match(/\d+/);
        if (nameMatch) {
            questionId = nameMatch[0];
        }

        // Check if any checkbox in the group is checked
        const anyChecked = Array.from(checkboxInputs).some(input => input.checked);

        // Find or create an error element for this group
        let errorElement = questionId ? document.getElementById(`error-${questionId}`) : null;

        // If no error element exists but we need one, create it
        if (!errorElement && questionId) {
            errorElement = document.createElement('p');
            errorElement.id = `error-${questionId}`;
            errorElement.className = 'error-message';
            errorElement.textContent = 'Please select at least one option.';
            group.parentNode.appendChild(errorElement);
        }

        // If this is a required group and nothing is checked, show error
        // For simplicity, we'll assume all checkbox groups are required
        if (!anyChecked) {
            isValid = false;

            if (errorElement) {
                errorElement.style.display = 'block';
            }

            // Add visual indication to the group
            group.classList.add('error-highlight');
        } else {
            // Hide error message if any option is selected
            if (errorElement) {
                errorElement.style.display = 'none';
            }

            // Remove error highlight
            group.classList.remove('error-highlight');
        }
    });

    return isValid;
}

function validateImperialUnits() {
    // For imperial units, check if stone/pounds AND feet/inches are filled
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
        const weightKg = (weightSt * 6.35029) + (weightLb * 0.453592);
        const heightCm = (heightFt * 30.48) + (heightIn * 2.54);

        // Update the metric inputs for form submission
        const weightKgInput = document.getElementById('weight-kg');
        const heightCmInput = document.getElementById('height-cm');

        if (weightKgInput) {
            weightKgInput.value = weightKg.toFixed(1);
        }

        if (heightCmInput) {
            heightCmInput.value = Math.round(heightCm);
        }
    }

    return isValid;
}

// Make sure to define window.validateStep to avoid other scripts overriding
// This should be the last function defined in your file
window.validateStep = validateStep;

// Handle initialization when the DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    // Add validation override as late as possible to ensure it takes precedence
    setTimeout(() => {
        window.validateStep = validateStep;
    }, 500);
});

    // Override the existing nextStep function to update currentStep
    const originalNextStep = window.nextStep;
    window.nextStep = function(step) {
        if (originalNextStep) {
            originalNextStep(step);
        } else {
            // If originalNextStep doesn't exist, implement basic functionality
            const currentStepElement = document.querySelector('.form-step.active');
            const nextStepElement = document.getElementById(`step${step}`) || document.getElementById(`step-${step}`);

            if (currentStepElement && nextStepElement) {
                currentStepElement.classList.remove('active');
                nextStepElement.classList.add('active');
            }
        }

        // Update current step tracking
        if (typeof step === 'number') {
            updateCurrentStep(step);
        } else {
            // For named steps, you might want to map them to numbers
            const stepMap = {
                'summary': 4,
                'account': 5,
                'verification': 6,
                'products': 7,
                'address': 8,
                'payment-method': 9,
                'payment': 10,
                'success': 11
            };
            updateCurrentStep(stepMap[step] || currentStep);
        }
    };

    // Override the existing prevStep function to update currentStep
    const originalPrevStep = window.prevStep;
    window.prevStep = function(step) {
        // Call the original function if it exists
        if (originalPrevStep) {
            originalPrevStep(step);
        }

        // Update the current step after going back
        setTimeout(() => {
            // Find which step is now active
            const activeStep = document.querySelector('.form-step.active');
            if (activeStep) {
                const stepId = activeStep.id;
                if (stepId.startsWith('step')) {
                    // Extract the step number
                    const stepNum = parseInt(stepId.replace('step', ''));
                    if (!isNaN(stepNum)) {
                        updateCurrentStep(stepNum);
                    }
                }
            }
        }, 100);
    };

    // Initial check for BMI eligibility
    if (currentStep === 3) {
        checkBMIEligibility();
    }
});

// Add event listener to handle page reload and navigation
window.addEventListener('load', function() {
    // Check if we're on step 3 and validate BMI
    const activeStep = document.querySelector('.form-step.active');
    if (activeStep && activeStep.id === 'step3') {
        // Try to get BMI from localStorage
        const storedBmi = localStorage.getItem('bmi');
        if (storedBmi) {
            const bmi = parseFloat(storedBmi);
            if (!isNaN(bmi)) {
                checkStep3BMIEligibility(bmi);
            }
        }
    }
});

// Standalone function for BMI eligibility check (can be called from anywhere)
function checkStep3BMIEligibility(bmi) {
    // Save BMI to localStorage
    localStorage.removeItem('bmi');
    localStorage.setItem('bmi', bmi);

    // Get current step context
    const activeStep = document.querySelector('.form-step.active');
    const currentStep = activeStep && activeStep.id === 'step3' ? 3 :
                       (window.currentStep || parseInt(activeStep?.id?.replace('step', '') || 0));

    if (currentStep === 3) {
        const continueBtn = document.getElementById('continue-btn');
        const eligibilityMessage = document.getElementById('eligibility-message');

        if (bmi < 27) {
            // User is not eligible - Hide continue button and show message
            if (continueBtn) {
                // Use multiple methods to ensure the button stays hidden
                continueBtn.style.cssText = 'display: none !important';
                continueBtn.classList.add('visually-hidden');
                continueBtn.disabled = true;
                continueBtn.setAttribute('data-bmi-eligible', 'false');
            }

            if (eligibilityMessage) {
                eligibilityMessage.className = 'mt-3 text-center fw-bold alert alert-warning';
                eligibilityMessage.textContent = 'You are not eligible for our weight loss program.';
            }
        } else {
            // User is eligible - Show continue button and clear any message
            if (continueBtn) {
                continueBtn.style.cssText = '';
                continueBtn.classList.remove('visually-hidden');
                continueBtn.disabled = false;
                continueBtn.setAttribute('data-bmi-eligible', 'true');
            }

            if (eligibilityMessage) {
                eligibilityMessage.className = 'mt-3 text-center fw-bold alert alert-success';
                eligibilityMessage.textContent = 'You are eligible for our weight loss program.';
            }
        }
    }
}
// Add event listeners when the document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to radio buttons
    const metricRadio = document.getElementById('metric-units');
    const imperialRadio = document.getElementById('imperial-units');

    if (metricRadio) {
        metricRadio.addEventListener('change', toggleUnitSystem);
    }

    if (imperialRadio) {
        imperialRadio.addEventListener('change', toggleUnitSystem);
    }

    // Initialize BMI calculation if chart exists
    if (document.getElementById('weightLossChart')) {
        initializeWeightLossChart();
    }
});

// Add this at the end of your script so it's executed immediately
// This helps if the page has already loaded when the script runs
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupEventListeners);
} else {
    setupEventListeners();
}

function setupEventListeners() {
    const metricRadio = document.getElementById('metric-units');
    const imperialRadio = document.getElementById('imperial-units');

    if (metricRadio) {
        metricRadio.addEventListener('change', toggleUnitSystem);
    }

    if (imperialRadio) {
        imperialRadio.addEventListener('change', toggleUnitSystem);
    }
}
// Helper function to get current step
function getCurrentStep() {
    // Look for elements that indicate we're on step 3
    if (document.getElementById('weightLossChart')) {
        return 3;
    }

    // If there's a step value in the URL, parse it
    const urlParams = new URLSearchParams(window.location.search);
    const stepParam = urlParams.get('step');
    if (stepParam && !isNaN(stepParam)) {
        return parseInt(stepParam);
    }

    // If there's no clear indicator, check for Laravel backend variables
    try {
        // Check if there's a server-rendered step value
        const stepElement = document.querySelector('[data-current-step]');
        if (stepElement) {
            return parseInt(stepElement.getAttribute('data-current-step'));
        }
    } catch (e) {
        console.error('Error determining current step:', e);
    }

    return null; // Return null if we can't determine the step
}

