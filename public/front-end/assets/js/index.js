function selectOption(element) {
    const container = element.closest('.options-container');
    const options = container.querySelectorAll('.option-card');
    const input = element.querySelector('input');
    console.log(input);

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
