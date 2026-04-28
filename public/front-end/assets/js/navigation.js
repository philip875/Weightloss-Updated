/**
 * Navigation controller for consultation multi-step form
 */

let currentStep = 1;
const questionSteps = document.querySelectorAll('[id^="step"]').length - 6; // Number of question steps
const additionalSteps = 6; // Summary, Account, Products, Address, Payment Method, Payment
const totalSteps = questionSteps + additionalSteps;

// Step Names for progress indicator
const stepNames = {
    "summary": "Review",
    "account": "Create Account",
    "products": "Product Selection",
    "address": "Shipping Address",
    "payment-method": "Payment Method",
    "payment": "Payment Information"
};
// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", function() {
    // Set step names for question steps
    for (let i = 1; i <= questionSteps; i++) {
        if (!stepNames[i]) {
            stepNames[i] = "Step " + i;
        }
    }
    
    // Update progress bar for initial step
    updateProgressBar();
});

/**
 * Navigate to next step
 */
function nextStep(step) {
    // Hide current step
    if (typeof currentStep === 'number') {
        document.getElementById(`step${currentStep}`).classList.remove('active');
    } else {
        document.getElementById(`step-${currentStep}`).classList.remove('active');
    }
    
    // Show next step
    currentStep = step;
    
    // If step is summary, generate the summary data
    if (step === 'summary') {
        generateAnswersSummary();
    }
    
    // Display the next step
    if (typeof step === 'number') {
        document.getElementById(`step${step}`).classList.add('active');
    } else {
        document.getElementById(`step-${step}`).classList.add('active');
    }
    
    // Update progress bar
    updateProgressBar();
    
    // Scroll to top
    window.scrollTo(0, 0);
    
    // Initialize chart if on step 3
    if (step === 3 && document.getElementById("weightLossChart")) {
        initializeWeightLossChart();
    }
}

/**
 * Navigate to previous step
 */
function prevStep(step) {
    switch(currentStep) {
        case 'summary':
            nextStep(questionSteps);
            break;
        case 'account':
            nextStep('summary');
            break;
        case 'products':
            nextStep('account');
            break;
        case 'address':
            nextStep('products');
            break;
        case 'payment-method':
            nextStep('address');
            break;
        case 'payment':
            nextStep('payment-method');
            break;
        default:
            // If we're on a numbered step, go to the previous numbered step
            if (currentStep > 1) {
                nextStep(currentStep - 1);
            }
    }
}

/**
 * Update progress bar based on current step
 */
function updateProgressBar() {
    // Calculate progress percentage based on current step
    let stepNumber;
    
    // Map string steps to numbers for progress bar
    if (typeof currentStep === 'number') {
        stepNumber = currentStep;
    } else {
        switch(currentStep) {
            case 'summary':
                stepNumber = questionSteps + 1;
                break;
            case 'account':
                stepNumber = questionSteps + 2;
                break;
            case 'products':
                stepNumber = questionSteps + 3;
                break;
            case 'address':
                stepNumber = questionSteps + 4;
                break;
            case 'payment-method':
                stepNumber = questionSteps + 5;
                break;
            case 'payment':
                stepNumber = questionSteps + 6;
                break;
            default:
                stepNumber = 1;
        }
    }
    
    const progressPercentage = (stepNumber / totalSteps) * 100;
    document.getElementById('progress-bar').style.width = `${progressPercentage}%`;
    
    // Update step text with correct total steps
    document.getElementById('current-step').textContent = `Step ${stepNumber} of ${totalSteps}`;
    
    // Update step name
    const stepName = stepNames[currentStep] || "Step " + currentStep;
    document.getElementById('step-name').textContent = stepName;
}