/**
 * Initialize summary generator by mapping question IDs to text
 */
function initSummaryGenerator() {
    // Create a mapping of question IDs to their text
    window.questionTexts = {};

    // Get all question headers
    document.querySelectorAll('.form-step h4').forEach(header => {
        // Find the closest input container
        const container = header.closest('.form-step');
        if (!container) return;

        // Try to find hidden fields with question_text
        const hiddenFields = container.querySelectorAll('input[name^="question_text["]');

        hiddenFields.forEach(field => {
            const match = field.name.match(/question_text\[(\d+)\]/);
            if (match) {
                const questionId = match[1];
                window.questionTexts[questionId] = field.value || header.textContent.trim();
            }
        });

        // If no hidden fields, try to get inputs directly
        if (hiddenFields.length === 0) {
            const inputs = container.querySelectorAll('input[name^="answers["], textarea[name^="answers["], select[name^="answers["]');

            inputs.forEach(input => {
                const match = input.name.match(/answers\[([^\]]+)\]/);
                if (match) {
                    const questionId = match[1].replace(/\[\]$/, ''); // Remove trailing [] for arrays
                    if (!window.questionTexts[questionId]) {
                        window.questionTexts[questionId] = header.textContent.trim();
                    }
                }
            });
        }
    });

    console.log("Question texts mapped:", window.questionTexts);
}

/**
 * Generate summary of user answers
 */
function generateAnswersSummary() {
    const summaryContainer = document.getElementById('answers-summary');
    if (!summaryContainer) return;

    // Create an object to store answers grouped by question
    const answersMap = {};
    const processedQuestions = new Set();

    // STEP 1: Process all inputs and collect answers

    // Process RADIO buttons (critical fix - using correct name attribute pattern)
    document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
        if (!radio.name || !radio.name.includes('answers[')) return;
        if (radio.name === 'units') return; // Skip units selector

        // Extract question ID from name attribute
        const match = radio.name.match(/answers\[([^\]]+)\]/);
        if (!match) return;

        const questionId = match[1];
        processedQuestions.add(questionId);

        // Get question text
        let questionText = window.questionTexts[questionId] ||
                          radio.closest('.form-step')?.querySelector('h4')?.textContent.trim() ||
                          `Question ${questionId}`;

        // Get answer value
        let answerValue = radio.getAttribute('data-option-text') ||
                         radio.parentElement.querySelector('span')?.textContent.trim() ||
                         radio.value;

        answersMap[questionId] = {
            question: questionText,
            answers: [answerValue],
            type: 'radio',
            priority: parseInt(questionId) || 500 // For sorting
        };
    });

    // Process CHECKBOX inputs (multiple choice)
    const checkboxGroups = {};

    document.querySelectorAll('input[type="checkbox"]:checked').forEach(checkbox => {
        if (!checkbox.name || !checkbox.name.includes('answers[')) return;

        // Skip product checkboxes
        if (checkbox.name === 'products[]') return;

        const match = checkbox.name.match(/answers\[([^\]]+)\]/);
        if (!match) return;

        let questionId = match[1].replace(/\[\]$/, ''); // Remove trailing [] for arrays
        processedQuestions.add(questionId);

        // Get question text
        let questionText = window.questionTexts[questionId] ||
                          checkbox.closest('.form-step')?.querySelector('h4')?.textContent.trim() ||
                          `Question ${questionId}`;

        // Get answer value
        let answerValue = checkbox.getAttribute('data-option-text') ||
                         checkbox.parentElement.querySelector('span')?.textContent.trim() ||
                         checkbox.value;

        if (!checkboxGroups[questionId]) {
            checkboxGroups[questionId] = {
                question: questionText,
                answers: [],
                type: 'checkbox',
                priority: parseInt(questionId) || 500 // For sorting
            };
        }

        checkboxGroups[questionId].answers.push(answerValue);
    });

    // Add checkbox groups to answers map
    Object.keys(checkboxGroups).forEach(key => {
        answersMap[key] = checkboxGroups[key];
    });

    // Process TEXT INPUTS, TEXTAREAS, DATE and NUMBER inputs
    document.querySelectorAll('input[type="text"], input[type="number"], input[type="date"], textarea, select').forEach(input => {
        if (!input.name || !input.name.includes('answers[')) return;
        if (!input.value) return; // Skip empty inputs

        // Skip imperial inputs if metric is selected
        if (input.closest('#imperial-inputs') && document.getElementById('metric-units')?.checked) {
            return;
        }

        // Skip metric inputs if imperial is selected
        if (input.closest('#metric-inputs') && document.getElementById('imperial-units')?.checked) {
            return;
        }

        const match = input.name.match(/answers\[([^\]]+)\]/);
        if (!match) return;

        const questionId = match[1].replace(/\[\]$/, ''); // Remove trailing [] for arrays
        processedQuestions.add(questionId);

        // Skip if already processed (for radio and checkbox)
        if (answersMap[questionId]) return;

        // Get question text
        let questionText = window.questionTexts[questionId] ||
                          input.closest('.form-step')?.querySelector('h4')?.textContent.trim() ||
                          `Question ${questionId}`;

        // Format value with units if applicable
        let answerValue = input.value;

        if (questionId === '2') {
            answerValue += ' kg';
        } else if (questionId === '3') {
            answerValue += ' cm';
        }

        answersMap[questionId] = {
            question: questionText,
            answers: [answerValue],
            type: 'text',
            priority: parseInt(questionId) || 500, // For sorting
            isWeight: questionId === '2',
            isHeight: questionId === '3'
        };
    });

    // Process imperial inputs for weight and height
    if (document.getElementById('imperial-units')?.checked) {
        // Handle weight (stone & pounds)
        const weightSt = document.getElementById('weight-st')?.value;
        const weightLb = document.getElementById('weight-lb')?.value;

        if (weightSt || weightLb) {
            const stValue = weightSt || '0';
            const lbValue = weightLb || '0';
            const answerValue = `${stValue} st ${lbValue} lb`;

            answersMap['2'] = {
                question: 'Weight',
                answers: [answerValue],
                type: 'text',
                priority: 2,
                isWeight: true
            };
        }

        // Handle height (feet & inches)
        const heightFt = document.getElementById('height-ft')?.value;
        const heightIn = document.getElementById('height-in')?.value;

        if (heightFt || heightIn) {
            const ftValue = heightFt || '0';
            const inValue = heightIn || '0';
            const answerValue = `${ftValue} ft ${inValue} in`;

            answersMap['3'] = {
                question: 'Height',
                answers: [answerValue],
                type: 'text',
                priority: 3,
                isHeight: true
            };
        }
    }

    // STEP 2: Calculate BMI if weight and height are available
    let bmi = null;
    let bmiCategory = '';
    let weightKg = 0;
    let heightM = 0;

    // Get weight in kg and height in meters
    if (document.getElementById('metric-units')?.checked) {
        weightKg = parseFloat(document.getElementById('weight-kg')?.value || 0);
        heightM = parseFloat(document.getElementById('height-cm')?.value || 0) / 100; // cm to m
    } else if (document.getElementById('imperial-units')?.checked) {
        // Convert stone/pounds to kg
        const weightSt = parseFloat(document.getElementById('weight-st')?.value || 0);
        const weightLb = parseFloat(document.getElementById('weight-lb')?.value || 0);
        weightKg = (weightSt * 14 + weightLb) * 0.45359237;

        // Convert feet/inches to meters
        const heightFt = parseFloat(document.getElementById('height-ft')?.value || 0);
        const heightIn = parseFloat(document.getElementById('height-in')?.value || 0);
        heightM = (heightFt * 12 + heightIn) * 0.0254;
    }

    // Calculate BMI if we have valid values
    if (weightKg > 0 && heightM > 0) {
        bmi = weightKg / (heightM * heightM);

        // Update BMI display elements
        const bmiValue = document.getElementById('bmi-value');
        const bmiCategory = document.getElementById('bmi-category');
        const bmiHidden = document.getElementById('bmi-hidden');

        if (bmiValue) bmiValue.textContent = bmi.toFixed(1);
        if (bmiHidden) bmiHidden.value = bmi.toFixed(1);

        // Get BMI category
        let category = '';
        if (bmi < 18.5) {
            category = 'Underweight';
        } else if (bmi < 25) {
            category = 'Healthy Weight';
        } else if (bmi < 30) {
            category = 'Overweight';
        } else if (bmi < 35) {
            category = 'Obesity Class I';
        } else if (bmi < 40) {
            category = 'Obesity Class II';
        } else {
            category = 'Obesity Class III';
        }

        if (bmiCategory) bmiCategory.textContent = category;

        // Add to answers map
        answersMap['bmi'] = {
            question: 'Body Mass Index (BMI)',
            answers: [`${bmi.toFixed(1)} kg/m²`],
            type: 'calculated',
            priority: 4 // After weight and height
        };

        answersMap['bmi-category'] = {
            question: 'BMI Category',
            answers: [category],
            type: 'calculated',
            priority: 5 // After BMI
        };
    }

    // STEP 3: Generate HTML for summary
    let summaryHTML = '';

    // Sort the answers for better display
    const orderedKeys = Object.keys(answersMap).sort((a, b) => {
        // Special handling for weight, height, BMI
        const priorityA = answersMap[a].priority || 999;
        const priorityB = answersMap[b].priority || 999;
        return priorityA - priorityB;
    });

    // Generate HTML for each answer
    if (orderedKeys.length > 0) {
        orderedKeys.forEach(key => {
            const item = answersMap[key];
            summaryHTML += `<div class="summary-item">`;
            summaryHTML += `<div class="summary-label"><strong>${item.question}</strong></div>`;

            // Format answers based on type
            if (item.type === 'checkbox') {
                // Use bullet points for multiple selections
                summaryHTML += `<div class="summary-value"><ul class="mb-0 ps-3">`;
                item.answers.forEach(answer => {
                    summaryHTML += `<li>${answer}</li>`;
                });
                summaryHTML += `</ul></div>`;
            } else if (item.type === 'calculated') {
                // Highlight calculated values
                summaryHTML += `<div class="summary-value fw-bold text-primary">${item.answers.join('<br>')}</div>`;
            } else {
                // Regular display for other types
                summaryHTML += `<div class="summary-value">${item.answers.join('<br>')}</div>`;
            }

            summaryHTML += `</div>`;
        });
    } else {
        summaryHTML = '<p>No answers provided yet.</p>';
    }

    // Set the HTML
    summaryContainer.innerHTML = summaryHTML;

    // STEP 4: Store processed questions for form submission
    window.processedQuestions = Array.from(processedQuestions);
    console.log("Processed questions for submission:", window.processedQuestions);
}

/**
 * Prepare form data before submission
 * This ensures all answers are included in the form submission
 */
function prepareFormSubmission() {
    const form = document.getElementById('consultationForm');
    if (!form) return;

    // Function to add hidden fields to the form
    function addHiddenField(name, value) {
        if (value === undefined || value === null) return;

        let field = form.querySelector(`input[name="${name}"]`);
        if (!field) {
            field = document.createElement('input');
            field.type = 'hidden';
            field.name = name;
            form.appendChild(field);
        }
        field.value = value;
    }

    // Add BMI and BMI category
    const bmiValue = document.getElementById('bmi-value')?.textContent;
    const bmiCategory = document.getElementById('bmi-category')?.textContent;

    if (bmiValue && bmiValue !== '--') {
        addHiddenField('bmi', bmiValue);
    }

    if (bmiCategory && bmiCategory !== '--') {
        addHiddenField('bmi_category', bmiCategory.replace('Category: ', ''));
    }

    // Create a comprehensive data object for all form answers
    const formData = {};

    // 1. Process all radio buttons
    document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
        if (!radio.name || !radio.name.includes('answers[')) return;
        if (radio.name === 'units') return; // Skip units selector

        const match = radio.name.match(/answers\[([^\]]+)\]/);
        if (!match) return;

        const questionId = match[1];
        const value = radio.getAttribute('data-option-text') || radio.value;

        formData[questionId] = value;
    });

    // 2. Process all checkboxes (grouped by question)
    const checkboxGroups = {};
    document.querySelectorAll('input[type="checkbox"]:checked').forEach(checkbox => {
        if (!checkbox.name || !checkbox.name.includes('answers[')) return;
        if (checkbox.name === 'products[]') return; // Skip product checkboxes

        const match = checkbox.name.match(/answers\[([^\]]+)\]/);
        if (!match) return;

        const questionId = match[1].replace(/\[\]$/, ''); // Remove trailing []
        const value = checkbox.getAttribute('data-option-text') || checkbox.value;

        if (!checkboxGroups[questionId]) {
            checkboxGroups[questionId] = [];
        }

        checkboxGroups[questionId].push(value);
    });

    // Add checkbox groups to form data
    Object.keys(checkboxGroups).forEach(questionId => {
        formData[questionId] = checkboxGroups[questionId];
    });

    // 3. Process text inputs, number inputs, dates, textareas, selects
    document.querySelectorAll('input[type="text"], input[type="number"], input[type="date"], textarea, select').forEach(input => {
        if (!input.name || !input.name.includes('answers[') || !input.value) return;

        // Skip imperial inputs if metric is selected (and vice versa)
        if (input.closest('#imperial-inputs') && document.getElementById('metric-units')?.checked) return;
        if (input.closest('#metric-inputs') && document.getElementById('imperial-units')?.checked) return;

        const match = input.name.match(/answers\[([^\]]+)\]/);
        if (!match) return;

        const questionId = match[1].replace(/\[\]$/, ''); // Remove trailing []

        // Don't override radio or checkbox values
        if (formData[questionId]) return;

        formData[questionId] = input.value;
    });

    // 4. Special handling for imperial measurements
    if (document.getElementById('imperial-units')?.checked) {
        // Handle weight (stone & pounds)
        const weightSt = document.getElementById('weight-st')?.value;
        const weightLb = document.getElementById('weight-lb')?.value;

        if (weightSt || weightLb) {
            const stValue = weightSt || '0';
            const lbValue = weightLb || '0';
            formData['2'] = `${stValue} st ${lbValue} lb`;

            // Also store the kg equivalent for BMI calculation
            const weightKg = ((parseFloat(stValue) * 14) + parseFloat(lbValue)) * 0.45359237;
            formData['weight_kg'] = weightKg.toFixed(1);
        }

        // Handle height (feet & inches)
        const heightFt = document.getElementById('height-ft')?.value;
        const heightIn = document.getElementById('height-in')?.value;

        if (heightFt || heightIn) {
            const ftValue = heightFt || '0';
            const inValue = heightIn || '0';
            formData['3'] = `${ftValue} ft ${inValue} in`;

            // Also store the cm equivalent for BMI calculation
            const heightCm = ((parseFloat(ftValue) * 12) + parseFloat(inValue)) * 2.54;
            formData['height_cm'] = heightCm.toFixed(1);
        }
    }

    // 5. Add BMI data
    if (bmiValue && bmiValue !== '--') {
        formData['bmi'] = bmiValue;
    }

    if (bmiCategory && bmiCategory !== '--') {
        formData['bmi_category'] = bmiCategory.replace('Category: ', '');
    }

    // 6. Add products data
    const selectedProducts = [];
    document.querySelectorAll('input[name="products[]"]:checked').forEach((checkbox, index) => {
        const productId = checkbox.value;
        const productCard = checkbox.closest('.product-item');

        if (productId && productCard) {
            const title = productCard.getAttribute('data-title');
            const price = productCard.getAttribute('data-price');

            selectedProducts.push({
                id: productId,
                title: title,
                price: price
            });

            // Add individual hidden fields for backend processing
            addHiddenField(`products[${index}][id]`, productId);
            addHiddenField(`products[${index}][title]`, title);
            addHiddenField(`products[${index}][price]`, price);
        }
    });

    formData['products'] = selectedProducts;

    // 7. Add shipping method
    const shippingMethod = document.querySelector('input[name="shipping_method"]:checked')?.value;
    if (shippingMethod) {
        formData['shipping_method'] = shippingMethod;
    }

    // 8. Add discount code
    const discountCode = document.getElementById('discount-code')?.value;
    if (discountCode) {
        formData['discount_code'] = discountCode;
    }

    // Store the complete form data as JSON in a hidden field
    addHiddenField('complete_form_data', JSON.stringify(formData));

    console.log("Form data prepared for submission:", formData);
    return true;
}

/**
 * Function to call when moving to the Summary step
 * This ensures the summary is generated with the latest data
 */
function prepareSummaryStep() {
    // Generate the summary of all answers
    generateAnswersSummary();

    // Update the progress bar and step name
    updateProgress('summary');
}

/**
 * Function to validate form steps and move to next step
 */
function validateStep(currentStep, nextStep) {
    // Basic validation logic - can be expanded as needed
    let isValid = true;
    const currentStepElem = document.getElementById(`step${currentStep}`);

    if (!currentStepElem) return false;

    // Validate required fields in the current step
    const requiredInputs = currentStepElem.querySelectorAll('input[required], select[required], textarea[required]');
    requiredInputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    // Special validation for radio buttons and checkboxes
    if (currentStepElem.querySelectorAll('input[type="radio"]').length > 0) {
        const radioGroups = new Set();

        // Collect all radio groups
        currentStepElem.querySelectorAll('input[type="radio"]').forEach(radio => {
            if (radio.name) radioGroups.add(radio.name);
        });

        // Check if any group has a selection
        radioGroups.forEach(groupName => {
            if (!document.querySelector(`input[name="${groupName}"]:checked`)) {
                // Show error for this group
                const errorId = groupName.match(/answers\[(\d+)\]/) ?
                               `error-${groupName.match(/answers\[(\d+)\]/)[1]}` :
                               null;

                if (errorId) {
                    const errorElem = document.getElementById(errorId);
                    if (errorElem) {
                        errorElem.style.display = 'block';
                        isValid = false;
                    }
                }
            }
        });
    }

    // If moving to summary step, prepare the summary
    if (isValid && nextStep === 'summary') {
        prepareSummaryStep();
    }

    // If form is valid, move to next step
    if (isValid) {
        nextStep(nextStep);
    }

    return isValid;
}

/**
 * Function to handle form submission
 */
function handleFormSubmission(event) {
    // Prepare all form data
    if (!prepareFormSubmission()) {
        event.preventDefault();
        return false;
    }

    return true;
}

// Initialize on DOM load
document.addEventListener("DOMContentLoaded", function() {
    // Initialize the summary generator
    initSummaryGenerator();

    // Add submission handler to the form
    const form = document.getElementById('consultationForm');
    if (form) {
        form.addEventListener('submit', handleFormSubmission);
    }

    // Add event listener for the continue button on summary step
    const summaryBtn = document.querySelector('#step-summary .btn-primary');
    if (summaryBtn) {
        summaryBtn.addEventListener('click', function() {
            // Ensure we have all the data from the form
            prepareFormSubmission();
        });
    }
});
