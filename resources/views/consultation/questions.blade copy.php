@extends('consultation.layout')

@section('title', 'Health Questions - myBMI Consultation')

@section('additional-styles')
<style>
    .question-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin: 1rem 0;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border-left: 5px solid var(--primary-color);
    }

    .question-options {
        margin-top: 1.5rem;
    }

    /* Radio button styling */
    .option-radio {
        display: block;
        width: 100%;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 1rem;
        margin: 0.5rem 0;
        text-align: left;
        transition: all 0.3s ease;
        cursor: pointer;
        font-size: 1rem;
        position: relative;
    }

    .option-radio:hover {
        background: rgba(83, 192, 202, 0.1);
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .option-radio.selected {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .option-radio input[type="radio"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    /* Checkbox styling */
    .option-checkbox {
        display: block;
        width: 100%;
        background: #f8f9fa;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 1rem;
        margin: 0.5rem 0;
        text-align: left;
        transition: all 0.3s ease;
        cursor: pointer;
        font-size: 1rem;
        position: relative;
    }

    .option-checkbox:hover {
        background: rgba(83, 192, 202, 0.1);
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .option-checkbox.selected {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .option-checkbox input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    /* Form input styling */
    .form-input {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        margin-top: 1rem;
    }

    .form-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(83, 192, 202, 0.25);
        outline: none;
    }

    .form-textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        margin-top: 1rem;
        min-height: 120px;
        resize: vertical;
    }

    .form-textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(83, 192, 202, 0.25);
        outline: none;
    }

    .question-progress-container {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .question-counter {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .progress {
        height: 8px;
        border-radius: 4px;
        background-color: #e9ecef;
    }

    .progress-bar {
        border-radius: 4px;
        transition: width 0.6s ease;
    }

    .navigation-buttons {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    /* Age restriction styling */
    .age-restriction-message {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .text-warning {
        color: #f39c12 !important;
    }

    /* Mobile Optimizations */
    @media (max-width: 768px) {
        .question-card {
            padding: 1.5rem;
            margin: 0.5rem 0;
        }

        .option-radio, .option-checkbox {
            padding: 0.75rem;
            font-size: 0.95rem;
        }

        .navigation-buttons {
            padding: 1rem;
        }

        .navigation-buttons .btn {
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
        }

        .question-progress-container {
            padding: 1rem;
        }

        .question-counter {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .question-card {
            padding: 1rem;
            margin: 0.25rem 0;
        }

        .option-radio, .option-checkbox {
            padding: 0.6rem;
            font-size: 0.9rem;
            margin: 0.25rem 0;
        }

        .navigation-buttons {
            padding: 0.75rem;
        }

        .navigation-buttons .btn {
            padding: 0.6rem 1.2rem;
            font-size: 0.85rem;
        }

        .navigation-buttons .d-flex {
            flex-direction: column;
            gap: 0.5rem;
        }

        .navigation-buttons .d-flex > div {
            display: none;
        }

        #prev-question {
            order: 2;
        }

        #next-question {
            order: 1;
        }
    }
</style>
@endsection

@section('content')
<?php $currentStep = 4; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Progress Container -->
        <div class="question-progress-container">
    <!-- Responsive Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3 text-center text-md-start">
        <!-- Heading -->
        <h3 class="mb-2 mb-md-0 h5 h3-md">Health Consultation</h3>

        <!-- Back Button -->
        <a href="{{ route('consultation.verification') }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to Verification
        </a>
    </div>

    <!-- Subtext -->
    <p class="text-muted mb-3 small">Please answer the following questions to help us recommend the best treatment for you.</p>

    <!-- Question Counter -->
    <div class="question-counter mb-3" id="question-counter">
        Loading questions...
    </div>

    <!-- Progress Bar -->
    <div class="progress">
        <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" id="question-progress"></div>
    </div>
</div>


        <!-- Questions Container -->
        <div id="questions-container">
            <!-- Questions will be loaded here dynamically -->
            <div class="question-card">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading your personalized health questions...</p>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="navigation-buttons">
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-outline-primary d-none" id="prev-question">
                    <i class="fas fa-arrow-left me-2"></i> Previous
                </button>
                <div></div> <!-- Spacer -->
                <button type="button" class="btn btn-primary" id="next-question" disabled>
                    Next <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
class QuestionFlow {
    constructor() {
        this.questions = [];
        this.currentQuestionIndex = 0;
        this.answers = {};
        this.totalQuestions = 0;

        this.init();
    }

    async init() {
        this.loadQuestions();
        this.setupEventListeners();
        await this.loadSavedAnswers();
        this.displayCurrentQuestion();
    }

    loadQuestions() {
        // Static questions from your seeder (cleaned up, removed BMI/projection)
        this.questions = [
            {
                id: 1,
                question: "Select your Gender",
                description: "Select your gender",
                type: "radio",
                options: [
                    { id: 1, text: "Male" },
                    { id: 2, text: "Female" }
                ]
            },
            {
                id: 4,
                question: "What is your date of birth?",
                description: "Please ensure this matches your ID",
                type: "date",
                options: []
            },
            {
                id: 5,
                question: "What is your ethnic background?",
                description: "Your ethnic background affects health risks related to weight",
                type: "radio",
                options: [
                    { id: 5, text: "White (Caucasian)" },
                    { id: 6, text: "Asian (including Indian subcontinent)" },
                    { id: 7, text: "Black African or African-Caribbean" },
                    { id: 8, text: "Latino/Hispanic" },
                    { id: 9, text: "Not Listed" }
                ]
            },
            {
                id: 6,
                question: "Are you pregnant, breastfeeding, or trying to conceive?",
                description: "Our treatment is not suitable during these periods",
                type: "radio",
                options: [
                    { id: 10, text: "Pregnant" },
                    { id: 11, text: "Breastfeeding" },
                    { id: 12, text: "Actively trying for a baby" },
                    { id: 13, text: "Planning to conceive in the next 3 months" },
                    { id: 14, text: "None of the above" }
                ]
            },
            {
                id: 7,
                question: "Have you been diagnosed with any of these conditions?",
                description: "Select all that apply",
                type: "checkbox",
                options: [
                    { id: 15, text: "Severe liver disease (cirrhosis)" },
                    { id: 16, text: "Pancreatitis" },
                    { id: 17, text: "None of the above" }
                ]
            },
            {
                id: 8,
                question: "Have you ever been diagnosed with any of the following conditions related to your weight?",
                description: "Choose all that apply",
                type: "checkbox",
                options: [
                    { id: 18, text: "Pre-diabetes" },
                    { id: 19, text: "Type 2 diabetes" },
                    { id: 20, text: "Fatty liver" },
                    { id: 21, text: "High blood pressure" },
                    { id: 22, text: "High cholesterol or high triglycerides" },
                    { id: 23, text: "Atrial fibrillation (AF)" },
                    { id: 24, text: "Asthma" },
                    { id: 25, text: "Chronic obstructive pulmonary Disease (COPD)" },
                    { id: 26, text: "Obstructive sleep apnoea" },
                    { id: 27, text: "Acid reflux" },
                    { id: 28, text: "Low vitamin D levels" },
                    { id: 29, text: "Knee or hip arthritis" },
                    { id: 30, text: "Chronic back pain" },
                    { id: 31, text: "Depression" },
                    { id: 32, text: "Polycystic ovary syndrome (PCOS)" },
                    { id: 33, text: "Endometriosis" },
                    { id: 34, text: "Difficulty getting or maintaining an erection" },
                    { id: 35, text: "Blood clots in veins" },
                    { id: 36, text: "Stroke or TIA (mini-stroke)" },
                    { id: 37, text: "Heart disease, including angina or a heart attack" },
                    { id: 38, text: "Peripheral arterial/vascular disease" },
                    { id: 39, text: "None of the above" }
                ]
            },
            {
                id: 9,
                question: "Is there a history of thyroid cancer in your family?",
                description: "",
                type: "radio",
                options: [
                    { id: 40, text: "Yes" },
                    { id: 41, text: "No" },
                    { id: 42, text: "Not sure" }
                ]
            },
            {
                id: 10,
                question: "Do you have any other conditions your practitioner should be aware of?",
                description: "Write any additional medical conditions or concerns",
                type: "textarea",
                options: []
            },
            {
                id: 11,
                question: "Are you currently taking any medications or supplements?",
                description: "Choose all that apply",
                type: "checkbox",
                options: [
                    { id: 43, text: "Oral contraception tablet (birth control pill)" },
                    { id: 44, text: "Insulin (e.g. Novorapid, Actrapid, Lantus, Humalog)" },
                    { id: 45, text: "Dulaglutide (Trulicity), semaglutide (Ozempic, Wegovy, Rybelsus)" },
                    { id: 46, text: "Sulfonylureas (e.g. gliclazide, glipizide, glimepiride, tolbutamide)" },
                    { id: 47, text: "Lithium tablets or capsules" },
                    { id: 48, text: "Digoxin" },
                    { id: 49, text: "Warfarin" },
                    { id: 50, text: "Methotrexate (only tablets - do not tick for injections)" },
                    { id: 51, text: "Ciclosporin" },
                    { id: 52, text: "Carbamazepine" },
                    { id: 53, text: "Phenytoin" },
                    { id: 54, text: "Other not listed" },
                    { id: 55, text: "I'm not taking any medications or supplements" }
                ]
            },
            {
                id: 12,
                question: "Have you ever taken the following weight loss medications?",
                description: "This may impact your starting dose.",
                type: "radio",
                options: [
                    { id: 56, text: "Wegovy / Ozempic (Semaglutide)" },
                    { id: 57, text: "Mounjaro (Tirzepatide)" },
                    { id: 58, text: "Saxenda / Victoza (Liraglutide)" },
                    { id: 60, text: "I have never taken any of these medications before" }
                ]
            },
            {
                id: 13,
                question: "Do you have any of the following allergies?",
                description: "Choose all that apply.",
                type: "checkbox",
                options: [
                     { id: 61, text: "Semaglutide (Wegovy®, Ozempic®)" },
        { id: 64, text: "Propylene glycol" },
        { id: 65, text: "Phenol" },
        { id: 66, text: "Hydrochloric acid" },
        { id: 67, text: "Sodium hydroxide" },
        { id: 68, text: "Benzyl alcohol" },
        { id: 69, text: "Glycerol (Glycerine)" },
        { id: 70, text: "I don't have any of these allergies" }
                ]
            },
            {
    id: 14,
    question: "Do you have a medication preference?",
    description: "Your preference will be taken into account by your prescriber during your consultation.",
    type: "radio",
    options: [
        { id: 71, text: "Mounjaro (Tirzepatide)" },
        { id: 72, text: "Wegovy/Ozempic (Semaglutide)" },
        { id: 73, text: "Not Sure" }
    ]
}

        ];

        this.totalQuestions = this.questions.length;

        // Check URL for specific question
        const urlParams = new URLSearchParams(window.location.search);
        const questionNum = parseInt(urlParams.get('q')) || 1;
        this.currentQuestionIndex = Math.max(0, Math.min(questionNum - 1, this.totalQuestions - 1));
    }

    // Age calculation method
    calculateAge(birthDate) {
        const today = new Date();
        const birth = new Date(birthDate);
        let age = today.getFullYear() - birth.getFullYear();
        const monthDifference = today.getMonth() - birth.getMonth();

        if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birth.getDate())) {
            age--;
        }

        return age;
    }

    // Show age restriction message
    showAgeRestrictionMessage() {
        const container = document.getElementById('questions-container');

        container.innerHTML = `
            <div class="question-card age-restriction-message">
                <div class="text-center">
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="mb-3 text-warning">Age Requirement Not Met</h4>
                    <p class="text-muted mb-4">
                        We're sorry, but our consultation service is only available for individuals
                        who are 18 years of age or older. This is due to medical and legal requirements
                        for our treatments.
                    </p>
                    <p class="text-muted mb-4">
                        If you believe this is an error, please check your date of birth and try again.
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-primary" onclick="window.questionFlow.displayCurrentQuestion()">
                            <i class="fas fa-arrow-left me-2"></i> Go Back
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i> Return Home
                        </a>
                    </div>
                </div>
            </div>
        `;

        // Disable navigation buttons
        document.getElementById('next-question').disabled = true;
        document.getElementById('prev-question').classList.remove('d-none');

        // Show toast message
        if (typeof showToast === 'function') {
            showToast('You must be 18 years or older to use our consultation service.', 'warning');
        }
    }

    setupEventListeners() {
        document.getElementById('next-question').addEventListener('click', () => {
            this.nextQuestion();
        });

        document.getElementById('prev-question').addEventListener('click', () => {
            this.prevQuestion();
        });

        // Handle browser back/forward
        window.addEventListener('popstate', (event) => {
            if (event.state && event.state.questionIndex !== undefined) {
                this.currentQuestionIndex = event.state.questionIndex;
                this.displayCurrentQuestion();
            }
        });
    }

    async loadSavedAnswers() {
        try {
            // Try to load from API first
            const result = await apiCall('/api/consultation/get-answers');
            if (result.success && result.answers) {
                this.answers = result.answers;
                return;
            }
        } catch (error) {
            console.log('No saved answers found in database');
        }

        // Fallback to session storage
        const savedAnswers = getFromSession('consultation_answers');
        if (savedAnswers) {
            this.answers = savedAnswers;
        }
    }

    saveAnswers() {
        // Save to session storage immediately
        saveToSession('consultation_answers', this.answers);
    }

    displayCurrentQuestion() {
        if (this.currentQuestionIndex >= this.totalQuestions) {
            this.completeQuestions();
            return;
        }

        const question = this.questions[this.currentQuestionIndex];
        const container = document.getElementById('questions-container');
        const progress = ((this.currentQuestionIndex + 1) / this.totalQuestions) * 100;

        // Update progress
        document.getElementById('question-counter').textContent =
            `Question ${this.currentQuestionIndex + 1} of ${this.totalQuestions}`;
        document.getElementById('question-progress').style.width = progress + '%';

        // Update URL
        const newUrl = `/consultation/questions?q=${this.currentQuestionIndex + 1}`;
        history.pushState(
            { questionIndex: this.currentQuestionIndex },
            '',
            newUrl
        );

        // Render question
        container.innerHTML = this.renderQuestion(question);

        // Setup question-specific event listeners
        this.setupQuestionListeners(question);

        // Update navigation buttons
        document.getElementById('prev-question').classList.toggle('d-none', this.currentQuestionIndex === 0);

        // Update next button text
        const nextBtn = document.getElementById('next-question');
        nextBtn.innerHTML = this.currentQuestionIndex === this.totalQuestions - 1
            ? 'Complete <i class="fas fa-check ms-2"></i>'
            : 'Next <i class="fas fa-arrow-right ms-2"></i>';

        // Check if question is answered
        this.updateNextButtonState(question);
    }

    renderQuestion(question) {
        const baseHTML = `
            <div class="question-card fade-in">
                <h4 class="mb-3">${question.question}</h4>
                ${question.description ? `<p class="text-muted mb-4">${question.description}</p>` : ''}
                <div class="question-options">
                    ${this.renderQuestionOptions(question)}
                </div>
            </div>
        `;

        return baseHTML;
    }

    renderQuestionOptions(question) {
        switch (question.type) {
            case 'radio':
                return question.options.map(option => `
                    <label class="option-radio" data-question-id="${question.id}" data-option-id="${option.id}">
                        <input type="radio" name="question_${question.id}" value="${option.id}">
                        ${option.text}
                    </label>
                `).join('');

            case 'checkbox':
                return question.options.map(option => `
                    <label class="option-checkbox" data-question-id="${question.id}" data-option-id="${option.id}">
                        <input type="checkbox" name="question_${question.id}" value="${option.id}">
                        ${option.text}
                    </label>
                `).join('');

            case 'date':
                return `<input type="date" class="form-input" id="question_${question.id}" name="question_${question.id}" max="${new Date().toISOString().split('T')[0]}">`;

            case 'textarea':
                return `<textarea class="form-textarea" id="question_${question.id}" name="question_${question.id}" placeholder="Please provide details..."></textarea>`;

            default:
                return '<p class="text-muted">Question type not supported</p>';
        }
    }

    setupQuestionListeners(question) {
        const container = document.getElementById('questions-container');

        switch (question.type) {
            case 'radio':
                container.querySelectorAll('.option-radio').forEach(option => {
                    option.addEventListener('click', () => {
                        this.selectRadioOption(option, question);
                    });
                });
                break;

            case 'checkbox':
                container.querySelectorAll('.option-checkbox').forEach(option => {
                    option.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.selectCheckboxOption(option, question);
                    });

                    const checkbox = option.querySelector('input[type="checkbox"]');
                    if (checkbox) {
                        checkbox.addEventListener('click', (e) => {
                            e.stopPropagation();
                            this.selectCheckboxOption(option, question);
                        });
                    }
                });
                break;

            case 'date':
            case 'textarea':
                const input = document.getElementById(`question_${question.id}`);
                input.addEventListener('input', () => {
                    this.saveTextAnswer(question, input.value);
                });
                break;
        }

        // Restore saved answers
        this.restoreAnswers(question);
    }

    selectRadioOption(option, question) {
        // Remove selection from other options
        option.closest('.question-options').querySelectorAll('.option-radio').forEach(opt => {
            opt.classList.remove('selected');
        });

        // Select current option
        option.classList.add('selected');

        // Save answer
        const optionId = option.dataset.optionId;
        this.answers[question.id] = {
            type: 'radio',
            option_id: optionId,
            option_text: option.textContent.trim()
        };

        this.saveAnswers();
        document.getElementById('next-question').disabled = false;
    }

    selectCheckboxOption(option, question) {
        // Toggle selection
        option.classList.toggle('selected');

        // Also toggle the actual checkbox input
        const checkbox = option.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.checked = option.classList.contains('selected');
        }

        // Get all selected options
        const selectedOptions = [];
        option.closest('.question-options').querySelectorAll('.option-checkbox.selected').forEach(opt => {
            selectedOptions.push({
                option_id: opt.dataset.optionId,
                option_text: opt.textContent.trim()
            });
        });

        // Save answer
        this.answers[question.id] = {
            type: 'checkbox',
            selected_options: selectedOptions
        };

        this.saveAnswers();
        document.getElementById('next-question').disabled = false;
    }

    // Updated saveTextAnswer method with age validation
    saveTextAnswer(question, value) {
        if (value.trim()) {
            // Special handling for date of birth question (question id 4)
            if (question.id === 4) {
                const age = this.calculateAge(value);

                if (age < 18) {
                    // Show age restriction message
                    this.showAgeRestrictionMessage();
                    return; // Don't save the answer or allow continuation
                }
            }

            this.answers[question.id] = {
                type: question.type,
                value: value.trim()
            };
            this.saveAnswers();
            document.getElementById('next-question').disabled = false;
        } else {
            delete this.answers[question.id];
            this.saveAnswers();
            document.getElementById('next-question').disabled = true;
        }
    }

    restoreAnswers(question) {
        if (!this.answers[question.id]) return;

        const answer = this.answers[question.id];

        switch (question.type) {
            case 'radio':
                const radioOption = document.querySelector(`[data-option-id="${answer.option_id}"]`);
                if (radioOption) {
                    radioOption.classList.add('selected');
                    document.getElementById('next-question').disabled = false;
                }
                break;

            case 'checkbox':
                if (answer.selected_options && answer.selected_options.length > 0) {
                    answer.selected_options.forEach(selected => {
                        const checkboxOption = document.querySelector(`[data-option-id="${selected.option_id}"]`);
                        if (checkboxOption) {
                            checkboxOption.classList.add('selected');
                            const checkbox = checkboxOption.querySelector('input[type="checkbox"]');
                            if (checkbox) {
                                checkbox.checked = true;
                            }
                        }
                    });
                    document.getElementById('next-question').disabled = false;
                }
                break;

            case 'date':
            case 'textarea':
                const input = document.getElementById(`question_${question.id}`);
                if (input && answer.value) {
                    input.value = answer.value;
                    document.getElementById('next-question').disabled = false;
                }
                break;
        }
    }

    updateNextButtonState(question) {
        const isAnswered = this.answers[question.id];
        document.getElementById('next-question').disabled = !isAnswered;
    }

    // Updated nextQuestion method with age validation
    async nextQuestion() {
        const currentQuestion = this.questions[this.currentQuestionIndex];

        // Double-check age validation before proceeding from date of birth question
        if (currentQuestion.id === 4 && this.answers[currentQuestion.id]) {
            const age = this.calculateAge(this.answers[currentQuestion.id].value);
            if (age < 18) {
                this.showAgeRestrictionMessage();
                return;
            }
        }

        if (this.currentQuestionIndex < this.totalQuestions - 1) {
            this.currentQuestionIndex++;
            this.displayCurrentQuestion();
        } else {
            // Complete all questions
            await this.completeQuestions();
        }
    }

    prevQuestion() {
        if (this.currentQuestionIndex > 0) {
            this.currentQuestionIndex--;
            this.displayCurrentQuestion();
        }
    }

    async completeQuestions() {
        setButtonLoading('next-question', true);

        try {
            // Call the actual API endpoint
            const result = await apiCall('/api/consultation/save-answers', 'POST', {
                answers: this.answers
            });

            if (result.success) {
                showToast('Health consultation completed successfully!', 'success');

                // Save completion status
                saveToSession('consultation_questions_completed', true);

                // Redirect to products page
                setTimeout(() => {
                    window.location.href = '/consultation/body-photos';
                }, 1500);
            } else {
                throw new Error(result.message || 'Failed to save answers');
            }
        } catch (error) {
            console.error('Error saving answers:', error);
            showToast('Failed to save answers. Please try again.', 'error');
        } finally {
            setButtonLoading('next-question', false);
        }
    }
}

// Initialize the question flow when the page loads
document.addEventListener('DOMContentLoaded', function() {
    window.questionFlow = new QuestionFlow();
});
</script>
@endsection
