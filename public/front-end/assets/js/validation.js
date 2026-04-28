// validation.js - Form validation functionality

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
    continueButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    continueButton.disabled = true;

    const userInfo = {
        name: name.value,
        email: email.value
    };
    localStorage.setItem('consultationUserInfo', JSON.stringify(userInfo));

    // Make sure verification step is recognized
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
}

function validateProducts() {
    const productsSelected = document.querySelectorAll('#step-products input[type="checkbox"]:checked');

    if (productsSelected.length === 0) {
        document.getElementById('products-error').style.display = 'block';
        return;
    }

    document.getElementById('products-error').style.display = 'none';
    nextStep('address');

    // Update order summary if we're moving to address
    if (typeof updateOrderSummary === 'function') {
        updateOrderSummary();
    }
}

function validateAddress() {
    const addressForm = document.getElementById('step-address');
    const requiredInputs = addressForm.querySelectorAll('input[required], select[required]');
    let isValid = true;

    // Check if all required fields are filled
    requiredInputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    // If valid, proceed to payment method
    if (isValid) {
        nextStep('payment-method');
    }
}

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

// Helper functions for unit conversion
function convertImperialToMetricWeight(stone, pounds) {
    // Convert from stone/pounds to kg
    const totalPounds = (stone * 14) + pounds;
    const kg = totalPounds * 0.45359237;
    return kg;
}

function convertImperialToMetricHeight(feet, inches) {
    // Convert from feet/inches to cm
    const totalInches = (feet * 12) + inches;
    const cm = totalInches * 2.54;
    return cm;
}

// Make functions globally available
window.validateStep = validateStep;
window.validateAccount = validateAccount;
window.validateProducts = validateProducts;
window.validateAddress = validateAddress;
window.validateIDVerification = validateIDVerification;
