@extends('layouts.customer')

@section('customer-content')
<div class="page-content">
    <!-- Breadcrumb -->
    <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
        <div class="breadcrumb-title pe-3">Health Review</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="p-0 mb-0 breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('customer.orders.show', $orderId) }}">Order #{{ $orderId }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Health Review</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0">Submit Health Review - Order #{{ $orderId }}</h5>
                <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </button>
            </div>

            <!-- Review Form -->
            <div id="review-form">

                <!-- Question Container -->
                <div id="question-container">
                    <!-- Questions will be loaded here -->
                </div>

                <!-- Navigation Buttons -->
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary" id="prev-question" onclick="previousQuestion()" style="display: none;">
                        <i class="fas fa-arrow-left me-1"></i>Previous
                    </button>
                    <div class="ms-auto">
                        <button type="button" class="btn btn-primary" id="next-question" onclick="nextQuestion()">
                            Next<i class="fas fa-arrow-right ms-1"></i>
                        </button>
                        <button type="button" class="btn btn-success" id="submit-review" onclick="submitReview()" style="display: none;">
                            <i class="fas fa-check me-1"></i>Submit Review
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
class ReviewForm {
    constructor() {
        this.orderId = {{ $orderId }};
        this.questions = [];
        this.currentQuestionIndex = 0;
        this.answers = {};
        this.userGender = '{{ Auth::user()->gender ?? "male" }}'; // Auto-detect gender from user profile
        console.log('User gender detected:', this.userGender);
        this.totalQuestions = 0;

        this.loadQuestions();
        this.setupEventListeners();
        this.displayCurrentQuestion();
    }

    loadQuestions() {
        // Load questions from database (passed from controller)
        const questionsFromDB = @json($questions ?? []);
        
        // Convert database questions to the format expected by the form
        this.allQuestions = questionsFromDB.map(q => {
            return {
                id: q.id,
                question: q.question,
                description: q.description || '',
                type: q.type,
                genderSpecific: q.gender_specific,
                conditional: q.conditional === 1,
                condition: q.condition ? JSON.parse(q.condition) : null,
                options: q.options ? q.options.map(opt => ({
                    id: opt.id,
                    text: opt.option_text
                })) : []
            };
        });
        
        // Fallback to hardcoded questions if database questions are not available
        if (this.allQuestions.length === 0) {
            this.allQuestions = [
            {
                id: 4,
                question: "What is your date of birth?",
                description: "Please ensure this matches your ID (Enter as DD/MM/YYYY)",
                type: "text_date",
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
                id: 2,
                question: "We will now ask you a few questions about your medical history.",
                description: "Please answer these questions carefully as they help us determine the safest treatment options for you.",
                type: "info",
                options: []
            },
            {
                id: 3,
                question: "Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?",
                description: "Please choose which conditions you've been diagnosed with, or experienced",
                type: "checkbox",
                options: [
                    { id: 91, text: "Type 2 diabetes" },
                    { id: 92, text: "Pre-diabetes" },
                    { id: 93, text: "High blood pressure" },
                    { id: 94, text: "High cholesterol" },
                    { id: 95, text: "Heart disease" },
                    { id: 96, text: "Stroke or TIA" },
                    { id: 97, text: "Thyroid disorders" },
                    { id: 98, text: "Kidney disease" },
                    { id: 99, text: "Liver disease" },
                    { id: 100, text: "Pancreatitis" },
                    { id: 101, text: "Gallbladder disease" },
                    { id: 102, text: "Eating disorders" },
                    { id: 103, text: "None of the above" }
                ]
            },
            {
                id: 3.1,
                question: "Which mental health condition(s) have you experienced? Please select all that apply from the list below.",
                description: "",
                type: "checkbox",
                conditional: true,
                condition: { questionId: 3, optionIds: [102] },
                options: [
                    { id: 104, text: "Depression" },
                    { id: 105, text: "Anxiety" },
                    { id: 106, text: "Bipolar disorder" },
                    { id: 107, text: "Schizophrenia" },
                    { id: 108, text: "OCD (Obsessive Compulsive Disorder)" },
                    { id: 109, text: "PTSD (Post-Traumatic Stress Disorder)" },
                    { id: 110, text: "Eating disorder (anorexia, bulimia, binge eating)" },
                    { id: 111, text: "Other mental health condition" },
                    { id: 112, text: "I prefer not to say" }
                ]
            },
            {
                id: 3.2,
                question: "Have you had surgery to remove your stomach or parts of your digestive system?",
                description: "This includes weight loss surgery like gastric bypass, gastric sleeve, or gastric band.",
                type: "radio",
                options: [
                    { id: 113, text: "Yes, gastric bypass" },
                    { id: 114, text: "Yes, gastric sleeve" },
                    { id: 115, text: "Yes, gastric band" },
                    { id: 116, text: "Yes, other stomach surgery" },
                    { id: 117, text: "No, I have not had any stomach surgery" }
                ]
            },
            {
                id: 6,
                question: "Are you pregnant, breastfeeding, or trying to conceive?",
                description: "Please note that our treatment programme is not suitable for use while breastfeeding, pregnant, or currently trying to conceive.",
                type: "radio",
                genderSpecific: "female",
                options: [
                    { id: 10, text: "Pregnant" },
                    { id: 11, text: "Breastfeeding" },
                    { id: 12, text: "Actively trying for a baby" },
                    { id: 13, text: "Planning to conceive in the next 3 months" },
                    { id: 14, text: "None of the above" }
                ]
            },
            {
                id: 6.1,
                question: "Pregnancy, breastfeeding and contraception. Please be aware:",
                description: "These medications are not suitable in pregnancy, breastfeeding or if you are trying to conceive. If you are sexually active and have not reached menopause, effective contraception is required at all times when taking weight loss medicines. You must contact us and stop treatment immediately if you become pregnant or think you might be.",
                type: "radio",
                conditional: true,
                condition: { questionId: 6, optionIds: [14] },
                genderSpecific: "female",
                options: [
                    { id: 42, text: "I understand" },
                    { id: 43, text: "I don't wish to continue" }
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
                description: "Choose all that apply. You will be asked for evidence of your condition during your consultation if this is required to be able to treat you.",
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
                    { id: 28, text: "Knee or hip arthritis" },
                    { id: 29, text: "Chronic back pain" },
                    { id: 30, text: "Depression" },
                    { id: 31, text: "Polycystic ovary syndrome (PCOS)" },
                    { id: 32, text: "Endometriosis" },
                    { id: 33, text: "Blood clots in veins" },
                    { id: 34, text: "Stroke or TIA (mini-stroke)" },
                    { id: 35, text: "Heart disease, including angina or a heart attack" },
                    { id: 36, text: "Peripheral arterial/vascular disease" },
                    { id: 37, text: "I don't have any of these" }
                ]
            },
            {
                id: 8.1,
                question: "Depression & Mental Health: Do you consider your mental health to be stable and do you have access to any mental health support that you need?",
                description: "Weight loss medicines are not associated with worsening mental health, but it's important that your mental health is stable and you have access to support if you need it.",
                type: "radio",
                conditional: true,
                condition: {
                    questionId: 8,
                    optionIds: [30],
                    additionalCondition: (answers) => {
                        const newMentalHealthAnswer = answers[3.1];
                        const hasMentalHealth = newMentalHealthAnswer &&
                            newMentalHealthAnswer.selected_options &&
                            newMentalHealthAnswer.selected_options.some(opt =>
                                ['104', '105', '106', '107', '108', '109', '110', '111'].includes(opt.option_id)
                            );
                        return !hasMentalHealth;
                    }
                },
                options: [
                    { id: 38, text: "Yes" },
                    { id: 39, text: "No" }
                ]
            },
            {
                id: 8.2,
                question: "Mental Health: Please read our medical guidance below and confirm that you agree.",
                description: "You have indicated that your mental health is stable. You must inform your GP or mental health specialist if anything changes, and notify us as well.",
                type: "radio",
                conditional: true,
                condition: { questionId: 8.1, optionIds: [38] },
                options: [
                    { id: 40, text: "I agree" },
                    { id: 41, text: "I don't agree" }
                ]
            },
            {
                id: 9,
                question: "Have any of your first-degree relatives ever been diagnosed with thyroid cancer?",
                description: "A first-degree relative means a parent, a child, or a full sibling",
                type: "radio",
                options: [
                    { id: 44, text: "Parent" },
                    { id: 45, text: "Child" },
                    { id: 46, text: "Full sibling" },
                    { id: 47, text: "None of the above" }
                ]
            },
            {
                id: 15,
                question: "About your eating behaviours: In the last 3 months, have you regularly experienced episodes of binge eating and responded by doing any of the following?",
                description: "Regularly means at least once a week. Select all that apply.",
                type: "checkbox",
                options: [
                    { id: 48, text: "After binge eating, I have been vomiting" },
                    { id: 49, text: "After binge eating, I have been taking laxatives or water tablets" },
                    { id: 50, text: "After binge eating, I have been fasting for extended periods" },
                    { id: 51, text: "After binge eating, I have been exercising excessively (more than 2 hours per day)" },
                    { id: 52, text: "No, this hasn't happened" }
                ]
            },
            {
                id: 16,
                question: "Do you have any other medical conditions you have not yet told us about?",
                description: "",
                type: "radio",
                options: [
                    { id: 53, text: "Yes" },
                    { id: 54, text: "No" }
                ]
            },
            {
                id: 16.1,
                question: "Please share more information about any other medical condition(s) you have.",
                description: "",
                type: "textarea",
                conditional: true,
                condition: { questionId: 16, optionIds: [53] }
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
                question: "Are you taking any of the following medicines?",
                description: "Choose all that apply",
                type: "checkbox",
                options: [
                    { id: 55, text: "Insulin (e.g. Novorapid, Actrapid)" },
                    { id: 56, text: "Sulfonylureas (e.g. gliclazide, glimepiride)" },
                    { id: 57, text: "Lithium tablets or capsules" },
                    { id: 58, text: "Digoxin" },
                    { id: 59, text: "Warfarin" },
                    { id: 60, text: "Methotrexate (only tablets - do not include injection)" },
                    { id: 61, text: "Ciclosporin" },
                    { id: 62, text: "Carbamazepine" },
                    { id: 63, text: "Phenytoin" },
                    { id: 64, text: "Levothyroxine" },
                    { id: 65, text: "Hormone Replacement Therapy (e.g. HRT, Femoston, Evorel)" },
                    { id: 66, text: "Antidepressants" },
                    { id: 67, text: "No, I'm not taking any of the above medications" }
                ]
            },
            {
                id: 11.1,
                question: "Please specify why this medication has been prescribed to you.",
                description: "",
                type: "textarea",
                conditional: true,
                condition: { questionId: 11, optionIds: [66] }
            },
            {
                id: 11.2,
                question: "Do you consider your mental health to be stable and do you have access to any mental health support that you need?",
                description: "Weight loss medicines are not associated with worsening mental health, but it's important that your mental health is stable and you have access to support if you need it.",
                type: "radio",
                conditional: true,
                condition: {
                    questionId: 11,
                    optionIds: [66],
                    additionalCondition: (answers) => {
                        const depressionAnswer = answers[8];
                        const newMentalHealthAnswer = answers[3.1];
                        const hasDepression = depressionAnswer &&
                            depressionAnswer.selected_options &&
                            depressionAnswer.selected_options.some(opt => opt.option_id === '30');
                        const hasMentalHealth = newMentalHealthAnswer &&
                            newMentalHealthAnswer.selected_options &&
                            newMentalHealthAnswer.selected_options.some(opt =>
                                ['104', '105', '106', '107', '108', '109', '110', '111'].includes(opt.option_id)
                            );
                        return !hasDepression && !hasMentalHealth;
                    }
                },
                options: [
                    { id: 68, text: "Yes" },
                    { id: 69, text: "No" }
                ]
            },
            {
                id: 11.3,
                question: "Mental Health: Please read our medical guidance below and confirm that you agree.",
                description: "You have indicated that your mental health is stable. You must inform your GP or mental health specialist if anything changes, and notify us as well.",
                type: "radio",
                conditional: true,
                condition: { questionId: 11.2, optionIds: [68] },
                options: [
                    { id: 70, text: "I agree" },
                    { id: 71, text: "I don't agree" }
                ]
            },
            {
                id: 11.4,
                question: "Additional monitoring: Please read our medical guidance below and confirm that you agree.",
                description: "For patients taking medicines that might need additional monitoring, like lithium, warfarin, methotrexate, ciclosporin, carbamazepine, phenytoin, levothyroxine (thyroxine): Mounjaro may affect how some oral medications are absorbed, including the one that you are taking. This usually isn't a problem, but you will need to contact your GP or whoever looks after this to ensure you get any additional monitoring needed when you first start taking Mounjaro and when your dose is increasing.",
                type: "radio",
                conditional: true,
                condition: { questionId: 11, optionIds: [57, 58, 59, 60, 61, 62, 63, 64] },
                options: [
                    { id: 72, text: "I agree" },
                    { id: 73, text: "I don't agree" }
                ]
            },
            {
                id: 11.5,
                question: "HRT: Please read our advice below",
                description: "You have indicated that you take Hormone Replacement Therapy (HRT). Hormone Replacement Therapy (e.g. HRT, Femoston, Evorel) is safe to use alongside GLP-1 treatments like Mounjaro or Wegovy. For women with a higher BMI, we strongly recommend using transdermal oestrogen (like patches or gels) rather than oral oestrogen. This is because: It carries a lower risk of blood clots, which can be more common in people with excess weight. GLP-1 medications like Mounjaro may affect how well oral hormones are absorbed, including HRT. If you're currently taking oral oestrogen or oral progestogen, we highly recommend speaking with your GP to: Consider switching to a non-oral option (e.g., a Mirena coil for progestogen), or If staying on oral progestogen, you may need to temporarily increase the dose for 4 weeks after starting or increasing weight loss medication. Just so you're aware, unscheduled bleeding can sometimes happen when starting weight loss treatment. If you do notice any changes, please speak to your GP to rule out anything that needs attention.",
                type: "radio",
                conditional: true,
                condition: { questionId: 11, optionIds: [65] },
                genderSpecific: "female",
                options: [
                    { id: 74, text: "I understand" },
                    { id: 75, text: "I'd like to discuss this further" }
                ]
            },
            {
                id: 12,
                question: "Have you ever taken the following weight loss medications?",
                description: "This may impact your starting dose.",
                type: "radio",
                options: [
                    { id: 76, text: "Wegovy / Ozempic (Semaglutide)" },
                    { id: 77, text: "Mounjaro (Tirzepatide)" },
                    { id: 78, text: "Saxenda / Victoza (Liraglutide)" },
                    { id: 79, text: "I have never taken any of these medications before" }
                ]
            },
            {
                id: 13,
                question: "Do you have any of the following allergies?",
                description: "Choose all that apply.",
                type: "checkbox",
                options: [
                    { id: 80, text: "Semaglutide (Wegovy®, Ozempic®)" },
                    { id: 81, text: "Propylene glycol" },
                    { id: 82, text: "Phenol" },
                    { id: 83, text: "Hydrochloric acid" },
                    { id: 84, text: "Sodium hydroxide" },
                    { id: 85, text: "Benzyl alcohol" },
                    { id: 86, text: "Glycerol (Glycerine)" },
                    { id: 87, text: "I don't have any of these allergies" }
                ]
            },
            {
                id: 14,
                question: "Do you have a medication preference?",
                description: "Your preference will be taken into account by your prescriber during your consultation.",
                type: "radio",
                options: [
                    { id: 88, text: "Mounjaro (Tirzepatide)" },
                    { id: 89, text: "Wegovy/Ozempic (Semaglutide)" },
                    { id: 90, text: "Not Sure" }
                ]
            }
        ];
        }

        // Filter questions based on gender and conditions
        this.questions = this.filterQuestions();
        this.totalQuestions = this.questions.length;
        
        console.log(`Loaded ${this.allQuestions.length} questions from database`);
        console.log(`After filtering: ${this.questions.length} questions`);
    }

    // Filter questions based on gender and conditions
    filterQuestions() {
        return this.allQuestions.filter(question => {
            // Skip gender-specific questions if gender not selected
            if (question.genderSpecific && !this.userGender) {
                return false;
            }

            // Filter by gender
            if (question.genderSpecific && question.genderSpecific !== this.userGender) {
                return false;
            }

            // Handle conditional questions
            if (question.conditional) {
                return this.shouldShowConditionalQuestion(question);
            }

            return true;
        });
    }

    // Check if conditional question should be shown
    shouldShowConditionalQuestion(question) {
        const condition = question.condition;
        const answer = this.answers[condition.questionId];

        if (!answer) return false;

        // Check if any of the required options are selected
        let hasRequiredOption = false;

        if (answer.type === 'checkbox' && answer.selected_options) {
            hasRequiredOption = answer.selected_options.some(option =>
                condition.optionIds.includes(parseInt(option.option_id))
            );
        } else if (answer.type === 'radio' && answer.option_id) {
            hasRequiredOption = condition.optionIds.includes(parseInt(answer.option_id));
        }

        // Check additional condition if provided
        if (hasRequiredOption && condition.additionalCondition) {
            return condition.additionalCondition(this.answers);
        }

        return hasRequiredOption;
    }

    // Clean up gender-specific answers when gender changes
    cleanupGenderSpecificAnswers() {
        if (!this.userGender) return;

        const genderSpecificQuestions = [6, 6.1, 11.5]; // Female-only questions

        // Remove answers for opposite gender questions
        genderSpecificQuestions.forEach(questionId => {
            if (this.answers[questionId]) {
                delete this.answers[questionId];
            }
        });
    }

    setupEventListeners() {
        // Add any additional event listeners here
    }

    displayCurrentQuestion() {
        if (this.currentQuestionIndex >= this.questions.length) {
            this.showSubmitButton();
            return;
        }

        const question = this.questions[this.currentQuestionIndex];
        const container = document.getElementById('question-container');

        let html = `
            <div class="question-card">
                <h5 class="question-title">${question.question}</h5>
                ${question.description ? `<p class="question-description text-muted">${question.description}</p>` : ''}
                <div class="question-options">
        `;

        if (question.type === 'info') {
            html += `
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This is an informational message. Click "Next" to continue.
                </div>
            `;
        } else if (question.type === 'radio') {
            question.options.forEach(option => {
                const isChecked = this.answers[question.id] && this.answers[question.id].option_id == option.id;
                html += `
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="question_${question.id}" id="option_${option.id}" value="${option.id}" ${isChecked ? 'checked' : ''}>
                        <label class="form-check-label" for="option_${option.id}">
                            ${option.text}
                        </label>
                    </div>
                `;
            });
        } else if (question.type === 'checkbox') {
            question.options.forEach(option => {
                const isChecked = this.answers[question.id] &&
                    this.answers[question.id].selected_options &&
                    this.answers[question.id].selected_options.some(opt => opt.option_id == option.id);
                html += `
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="question_${question.id}" id="option_${option.id}" value="${option.id}" ${isChecked ? 'checked' : ''}>
                        <label class="form-check-label" for="option_${option.id}">
                            ${option.text}
                        </label>
                    </div>
                `;
            });
        } else if (question.type === 'textarea') {
            const value = this.answers[question.id] ? this.answers[question.id].value : '';
            html += `
                <textarea class="form-control" name="question_${question.id}" rows="4" placeholder="Please provide your answer...">${value}</textarea>
            `;
        } else if (question.type === 'text_date') {
            const value = this.answers[question.id] ? this.answers[question.id].value : '';
            html += `
                <input type="text" class="form-control" name="question_${question.id}" value="${value}" placeholder="DD/MM/YYYY">
            `;
        }

        html += `
                </div>
            </div>
        `;

        container.innerHTML = html;
        this.updateNavigationButtons();
        this.setupQuestionListeners(question);
    }

    setupQuestionListeners(question) {
        if (question.type === 'info') {
            document.getElementById('next-question').disabled = false;
            return;
        }

        // Radio button listeners
        if (question.type === 'radio') {
            question.options.forEach(option => {
                const input = document.getElementById(`option_${option.id}`);
                if (input) {
                    input.addEventListener('change', () => {
                        if (input.checked) {
                            this.answers[question.id] = {
                                type: 'radio',
                                option_id: option.id.toString(),
                                option_text: option.text
                            };

                            // Gender is already set from user profile, no need to handle selection

                            this.updateNextButtonState(question);
                        }
                    });
                }
            });
        }

        // Checkbox listeners
        if (question.type === 'checkbox') {
            question.options.forEach(option => {
                const input = document.getElementById(`option_${option.id}`);
                if (input) {
                    input.addEventListener('change', () => {
                        if (!this.answers[question.id]) {
                            this.answers[question.id] = {
                                type: 'checkbox',
                                selected_options: []
                            };
                        }

                        if (input.checked) {
                            // Add option
                            this.answers[question.id].selected_options.push({
                                option_id: option.id.toString(),
                                option_text: option.text
                            });
                        } else {
                            // Remove option
                            this.answers[question.id].selected_options = this.answers[question.id].selected_options.filter(
                                opt => opt.option_id != option.id
                            );
                        }

                        this.updateNextButtonState(question);
                    });
                }
            });
        }

        // Text input listeners
        if (question.type === 'textarea' || question.type === 'text_date') {
            const input = document.querySelector(`[name="question_${question.id}"]`);
            if (input) {
                input.addEventListener('input', () => {
                    this.answers[question.id] = {
                        type: question.type,
                        value: input.value
                    };
                    this.updateNextButtonState(question);
                });
            }
        }
    }

    updateNextButtonState(question) {
        if (question.type === 'info') {
            document.getElementById('next-question').disabled = false;
            return;
        }

        let hasAnswer = false;

        if (question.type === 'radio') {
            hasAnswer = this.answers[question.id] && this.answers[question.id].option_id;
        } else if (question.type === 'checkbox') {
            hasAnswer = this.answers[question.id] &&
                this.answers[question.id].selected_options &&
                this.answers[question.id].selected_options.length > 0;
        } else if (question.type === 'textarea' || question.type === 'text_date') {
            hasAnswer = this.answers[question.id] && this.answers[question.id].value && this.answers[question.id].value.trim() !== '';
        }

        document.getElementById('next-question').disabled = !hasAnswer;
    }

    updateProgress() {
        // Progress bar removed as requested
    }

    updateNavigationButtons() {
        const prevButton = document.getElementById('prev-question');
        const nextButton = document.getElementById('next-question');
        const submitButton = document.getElementById('submit-review');

        prevButton.style.display = this.currentQuestionIndex > 0 ? 'block' : 'none';
        nextButton.style.display = this.currentQuestionIndex < this.questions.length - 1 ? 'block' : 'none';
        submitButton.style.display = this.currentQuestionIndex === this.questions.length - 1 ? 'block' : 'none';
    }

    showSubmitButton() {
        document.getElementById('next-question').style.display = 'none';
        document.getElementById('submit-review').style.display = 'block';
    }

    nextQuestion() {
        if (this.currentQuestionIndex < this.questions.length - 1) {
            this.currentQuestionIndex++;
            this.displayCurrentQuestion();
        }
    }

    previousQuestion() {
        if (this.currentQuestionIndex > 0) {
            this.currentQuestionIndex--;
            this.displayCurrentQuestion();
        }
    }

    async submitReview() {
        const submitButton = document.getElementById('submit-review');
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';

        try {
            const response = await fetch('/api/consultation/reviews', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    order_id: this.orderId,
                    answers: this.answers
                })
            });

            const result = await response.json();

            if (result.success) {
                alert('Health review submitted successfully!');
                window.location.href = '/consultation/reviews';
            } else {
                throw new Error(result.message || 'Failed to submit review');
            }
        } catch (error) {
            console.error('Error submitting review:', error);
            alert('Failed to submit review. Please try again.');
        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="fas fa-check me-1"></i>Submit Review';
        }
    }
}

// Global functions for button clicks
function nextQuestion() {
    if (window.reviewForm) {
        window.reviewForm.nextQuestion();
    }
}

function previousQuestion() {
    if (window.reviewForm) {
        window.reviewForm.previousQuestion();
    }
}

function submitReview() {
    if (window.reviewForm) {
        window.reviewForm.submitReview();
    }
}

// Initialize the review form when the page loads
document.addEventListener('DOMContentLoaded', function() {
    window.reviewForm = new ReviewForm();
});
</script>
@endpush
