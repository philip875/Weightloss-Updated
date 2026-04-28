@extends('consultation.layout')

@section('title', 'Health Review - myBMI Consultation')

@section('additional-styles')
<style>
    .review-header {
        background: linear-gradient(135deg, #53C0CA, #45A9B6);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
    }

    .review-info {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 2rem;
    }

    .question-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin: 1rem 0;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border-left: 5px solid var(--primary-color);
    }

    .alert-info {
        background-color: #e7f3ff;
        border: 1px solid #b3d9ff;
        color: #004085;
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
    }

    .option-radio, .option-checkbox {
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

    .option-radio:hover, .option-checkbox:hover {
        background: rgba(83, 192, 202, 0.1);
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .option-radio.selected, .option-checkbox.selected {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .form-input, .form-textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        margin-top: 1rem;
    }

    .form-input:focus, .form-textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(83, 192, 202, 0.25);
        outline: none;
    }

    .date-text-input {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        margin-top: 1rem;
        background: white;
        color: #333;
        font-family: inherit;
    }

    .date-text-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(83, 192, 202, 0.25);
        outline: none;
    }

    .navigation-buttons {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
</style>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Review Header -->
        <div class="review-header">
            <h3 class="mb-3">Health Review - Order #{{ $order->id }}</h3>
            <p class="mb-0">Please provide updated health information for your ongoing treatment.</p>
        </div>

        <!-- Review Info -->
        <div class="review-info">
            <div class="row">
                <div class="col-md-6">
                    <strong>Review Type:</strong> {{ ucfirst(str_replace('_', ' ', $reviewType ?? 'monthly_review')) }}
                </div>
                <div class="col-md-6">
                    <strong>Review Number:</strong> #{{ $reviewNumber }}
                </div>
            </div>
        </div>

        <!-- Progress Container -->
        <div class="question-progress-container">
            <div class="question-counter mb-3" id="question-counter">
                Loading questions...
            </div>
            <div class="progress">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" id="question-progress"></div>
            </div>
        </div>

        <!-- Questions Container -->
        <div id="questions-container">
            <div class="question-card">
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading your health review questions...</p>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="navigation-buttons">
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-outline-primary d-none" id="prev-question">
                    <i class="fas fa-arrow-left me-2"></i> Previous
                </button>
                <div></div>
                <button type="button" class="btn btn-primary" id="next-question" disabled>
                    Next <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for submission -->
<form id="review-form" style="display: none;">
    <input type="hidden" name="order_id" value="{{ $order->id }}">
    <input type="hidden" name="answers" id="answers-input">
</form>
@endsection

@section('scripts')
<script>
class ReviewFlow {
    constructor() {
        this.questions = [];
        this.currentQuestionIndex = 0;
        this.answers = {};
        this.totalQuestions = 0;
        this.orderId = {{ $order->id }};
        this.reviewType = '{{ $reviewType ?? "monthly_review" }}';
        this.latestReview = @json($latestReview);

        this.init();
    }

    async init() {
        this.loadQuestions();
        this.setupEventListeners();
        await this.loadPreviousAnswers();
        this.displayCurrentQuestion();
    }

    loadQuestions() {
        // ALL questions with conditional logic and gender-specific filtering (same as questions.blade.php)
        this.allQuestions = [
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

        // Filter questions based on gender and conditions
        this.questions = this.filterQuestions();
        this.totalQuestions = this.questions.length;
    }

    // Include all the same methods as in questions.blade.php
    // (filterQuestions, shouldShowConditionalQuestion, getUserGender, etc.)

    async loadPreviousAnswers() {
        if (this.latestReview && this.latestReview.consultation_data) {
            this.answers = this.latestReview.consultation_data;
        }
    }

    // Filter questions based on gender and conditions (same as questions.blade.php)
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

    // Check if conditional question should be shown (same as questions.blade.php)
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

    // Clean up gender-specific answers when gender changes (same as questions.blade.php)
    cleanupGenderSpecificAnswers() {
        if (!this.userGender) return;

        const genderSpecificQuestions = [6, 6.1, 11.5]; // Female-only questions
        const oppositeGender = this.userGender === 'male' ? 'female' : 'male';

        // Remove answers for opposite gender questions
        genderSpecificQuestions.forEach(questionId => {
            if (this.answers[questionId]) {
                delete this.answers[questionId];
            }
        });
    }

    async completeReview() {
        setButtonLoading('next-question', true);

        try {
            const result = await apiCall('/api/consultation-reviews', 'POST', {
                order_id: this.orderId,
                review_type: this.reviewType,
                answers: this.answers
            });

            if (result.success) {
                showToast('Health review submitted successfully!', 'success');
                setTimeout(() => {
                    // Close modal if in modal
                    const reviewModal = document.getElementById('reviewModal');
                    const reviewFormModal = document.getElementById('reviewFormModal');

                    if (reviewModal) {
                        const bsModal = bootstrap.Modal.getInstance(reviewModal);
                        if (bsModal) {
                            bsModal.hide();
                        }
                    }

                    if (reviewFormModal) {
                        const bsModal = bootstrap.Modal.getInstance(reviewFormModal);
                        if (bsModal) {
                            bsModal.hide();
                        }
                    }

                    // If not in modal, redirect to review history
                    if (!reviewModal && !reviewFormModal) {
                        window.location.href = '/consultation/reviews';
                    } else {
                        // If in modal, reload the page to show updated review history
                        window.location.reload();
                    }
                }, 1500);
            } else {
                throw new Error(result.message || 'Failed to submit review');
            }
        } catch (error) {
            console.error('Error submitting review:', error);
            showToast('Failed to submit review. Please try again.', 'error');
        } finally {
            setButtonLoading('next-question', false);
        }
    }
}

// Initialize the review flow when the page loads
document.addEventListener('DOMContentLoaded', function() {
    window.reviewFlow = new ReviewFlow();
});
</script>
@endsection
