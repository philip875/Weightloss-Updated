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

    .alert-info {
        background-color: #e7f3ff;
        border: 1px solid #b3d9ff;
        color: #004085;
        padding: 1rem;
        border-radius: 10px;
        margin-top: 1rem;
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

    /* Date text input styling */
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

    .date-text-input.error {
        border-color: #dc3545;
    }

    .date-text-input.error:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    /* Date input helper text */
    .date-helper-text {
        font-size: 0.875rem;
        color: #6c757d;
        margin-top: 0.5rem;
    }

    .date-error-text {
        font-size: 0.875rem;
        color: #dc3545;
        margin-top: 0.5rem;
        display: none;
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

    /* Female-only questions styling */
    .female-question-card {
        border-left: 5px solid #e91e63 !important;
        background: linear-gradient(135deg, #fce4ec 0%, #ffffff 100%);
        position: relative;
    }

    /* Medication follow-up questions styling */
    .medication-question-card {
        border-left: 5px solid #ff9800 !important;
        background: linear-gradient(135deg, #fff3e0 0%, #ffffff 100%);
        position: relative;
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

        .date-text-input {
            padding: 0.875rem;
            font-size: 16px; /* Prevents zoom on iOS */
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

        .date-text-input {
            padding: 0.75rem;
            font-size: 16px; /* Prevents zoom on iOS */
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
        // Define the dynamic question structure
        this.questionSets = {
            // ==================== FEMALE ONLY ==================== //
            "female_only": [
                {
                    id: "F1",
                    question: "Are you currently taking an oral contraceptive?",
                    description: "Some weight loss medicines can affect oral contraceptives and may need additional precautions.",
                    type: "radio",
                    options: [
                        { id: "yes", text: "Yes", next: "F1.1" },
                        { id: "no", text: "No" }
                    ]
                },
                {
                    id: "F1.1",
                    question: "Oral Contraceptives: Important advice",
                    description: "If you are prescribed Mounjaro, this can affect how well oral contraceptives work. You MUST use a non-oral contraception method for 4 weeks when starting Mounjaro and for 4 weeks after each dose increase.",
                    type: "radio",
                    options: [
                        { id: "understand", text: "I understand" },
                        { id: "reject", text: "I do not wish to continue", auto_reject: true }
                    ]
                }
            ],

            // ==================== GENERAL CONDITIONS ==================== //
            "conditions": [
                {
                    id: "C1",
                    question: "Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?",
                    type: "radio",
                    options: [
                        { id: "yes", text: "Yes", next: "C1.1" },
                        { id: "no", text: "No" }
                    ]
                },
                {
                    id: "C1.1",
                    question: "Please choose which conditions you've been diagnosed with, or experienced. Choose all that apply.",
                    type: "checkbox",
                    options: [
                        { id: "mental_health", text: "A mental health condition", next: "MH1" },
                        { id: "gallstones", text: "Gallstones", next: "GS1" },
                        { id: "ibd", text: "Inflammatory bowel disease (Crohn's or ulcerative colitis)", next: "IBD1" },
                        { id: "ckd", text: "Chronic kidney disease (eGFR < 30)", auto_reject: true },
                        { id: "tachycardia", text: "Fast heart rate (tachycardia)", next: "TACH1" },
                        { id: "retinopathy", text: "Diabetic retinopathy", auto_reject: true },
                        { id: "heart_failure", text: "Heart failure with shortness of breath at rest", auto_reject: true },
                        { id: "cirrhosis", text: "Severe liver disease (cirrhosis)", auto_reject: true },
                        { id: "thyroid_cancer", text: "Thyroid cancer", auto_reject: true },
                        { id: "men2", text: "Multiple endocrine neoplasia type 2 (MEN2)", auto_reject: true },
                        { id: "surgery", text: "Weight-loss related surgery in the last 12 months", next: "SURG1" },
                        { id: "pancreatitis", text: "Pancreatitis", auto_reject: true },
                        { id: "anorexia", text: "Anorexia or Bulimia", auto_reject: true },
                        { id: "t1d", text: "Type 1 diabetes", auto_reject: true },
                        { id: "gastroparesis", text: "Gastroparesis", auto_reject: true },
                        { id: "ileus", text: "Bowel obstruction or ileus", auto_reject: true },
                        { id: "none", text: "None of the above" }
                    ]
                }
            ],

            // ==================== CONDITION FOLLOW UPS ==================== //
            "gallstones": [
                {
                    id: "GS1",
                    question: "Have you had surgery to remove your gallbladder?",
                    type: "radio",
                    options: [
                        { id: "12w", text: "Yes, in the last 12 weeks", auto_reject: true },
                        { id: "past", text: "Yes, more than 12 weeks ago" },
                        { id: "no", text: "No" }
                    ]
                }
            ],

            "surgery": [
                {
                    id: "SURG1",
                    question: "Weight-loss surgery: Please read our guidance below and confirm that you agree.",
                    type: "radio",
                    options: [
                        { id: "agree", text: "I agree to share a letter of support if requested" },
                        { id: "reject", text: "I don't agree", auto_reject: true }
                    ]
                }
            ],

            "tachycardia": [
                {
                    id: "TACH1",
                    question: "Tachycardia (fast heart rate): Please read our medical guidance below and confirm that you agree.",
                    type: "radio",
                    options: [
                        { id: "agree", text: "I agree" },
                        { id: "reject", text: "I don't agree", auto_reject: true }
                    ]
                }
            ],

            "ibd": [
                {
                    id: "IBD1",
                    question: "Inflammatory Bowel Disease: Please confirm your condition is in remission and provide a letter from your specialist.",
                    type: "radio",
                    options: [
                        { id: "agree", text: "I agree, my condition is in remission" },
                        { id: "reject", text: "I don't agree", auto_reject: true }
                    ]
                }
            ],

            // ==================== MENTAL HEALTH ==================== //
            "mental_health": [
                {
                    id: "MH1",
                    question: "Which mental health condition(s) have you been diagnosed with or experienced?",
                    type: "checkbox",
                    options: [
                        { id: "depression", text: "Depression", next: "MH2" },
                        { id: "anxiety", text: "Anxiety" },
                        { id: "schizophrenia", text: "Schizophrenia", auto_reject: true },
                        { id: "bipolar", text: "Bipolar disorder" },
                        { id: "ocd", text: "OCD" },
                        { id: "suicidal", text: "Suicidal thoughts", auto_reject: true },
                        { id: "other", text: "Other (please specify)", next: "MH1.1" }
                    ]
                },
                {
                    id: "MH1.1",
                    question: "Please specify your mental health condition.",
                    type: "text"
                },
                {
                    id: "MH2",
                    question: "Do you consider your mental health to be stable and do you have access to any support you need?",
                    type: "radio",
                    options: [
                        { id: "yes", text: "Yes", next: "MH3" },
                        { id: "no", text: "No", auto_reject: true }
                    ]
                },
                {
                    id: "MH3",
                    question: "Mental Health: Please read our guidance below and confirm you agree.",
                    type: "radio",
                    options: [
                        { id: "agree", text: "I agree" },
                        { id: "reject", text: "I don't agree", auto_reject: true }
                    ]
                }
            ],

            // ==================== MEDICATION FOLLOW-UPS ==================== //
            "medication_follow_ups": [
                {
                    id: "M1",
                    question: "Please specify why this medication has been prescribed to you.",
                    description: "Please provide details about why antidepressants were prescribed.",
                    type: "textarea"
                },
                {
                    id: "M2",
                    question: "Do you consider your mental health to be stable and do you have access to any mental health support that you need?",
                    description: "Weight loss medicines are not associated with worsening mental health, but it's important that your mental health is stable and you have access to support if you need it.",
                    type: "radio",
                    options: [
                        { id: "yes", text: "Yes", next: "M3" },
                        { id: "no", text: "No", auto_reject: true }
                    ]
                },
                {
                    id: "M3",
                    question: "Mental Health: Please read our medical guidance below and confirm that you agree.",
                    description: "You have indicated that your mental health is stable. You must inform your GP or mental health specialist if anything changes, and notify us as well.",
                    type: "radio",
                    options: [
                        { id: "agree", text: "I agree" },
                        { id: "reject", text: "I don't agree", auto_reject: true }
                    ]
                },
                {
                    id: "M4",
                    question: "Additional monitoring: Please read our medical guidance below and confirm that you agree.",
                    description: "For patients taking medicines that might need additional monitoring, like lithium, warfarin, methotrexate, ciclosporin, carbamazepine, phenytoin, levothyroxine (thyroxine): Mounjaro may affect how some oral medications are absorbed, including the one that you are taking. This usually isn't a problem, but you will need to contact your GP or whoever looks after this to ensure you get any additional monitoring needed when you first start taking Mounjaro and when your dose is increasing.",
                    type: "radio",
                    options: [
                        { id: "agree", text: "I agree" },
                        { id: "disagree", text: "I don't agree" }
                    ]
                },
                {
                    id: "M5",
                    question: "HRT: Please read our advice below",
                    description: "You have indicated that you take Hormone Replacement Therapy (HRT). Hormone Replacement Therapy (e.g. HRT, Femoston, Evorel) is safe to use alongside GLP-1 treatments like Mounjaro or Wegovy. For women with a higher BMI, we strongly recommend using transdermal oestrogen (like patches or gels) rather than oral oestrogen. This is because: It carries a lower risk of blood clots, which can be more common in people with excess weight. GLP-1 medications like Mounjaro may affect how well oral hormones are absorbed, including HRT. If you're currently taking oral oestrogen or oral progestogen, we highly recommend speaking with your GP to: Consider switching to a non-oral option (e.g., a Mirena coil for progestogen), or If staying on oral progestogen, you may need to temporarily increase the dose for 4 weeks after starting or increasing weight loss medication. Just so you're aware, unscheduled bleeding can sometimes happen when starting weight loss treatment. If you do notice any changes, please speak to your GP to rule out anything that needs attention.",
                    type: "radio",
                    genderSpecific: "female",
                    options: [
                        { id: "understand", text: "I understand" },
                        { id: "discuss", text: "I'd like to discuss this further" }
                    ]
                },
                {
                    id: "M6",
                    question: "Please confirm here any other medications you are taking and why they have been prescribed to you.",
                    description: "Please list any other medications not mentioned in the previous question, including heart medications, blood pressure medications, and any other prescription or over-the-counter medications you are currently taking. Please also explain why each medication was prescribed to you.",
                    type: "textarea"
                }
            ]
        };

        // ALL questions with conditional logic and gender-specific filtering
        this.allQuestions = [
            {
                id: 1,
                question: "Select your Gender",
                description: "Select your gender",
                type: "radio",
                options: [
                    { id: 1, text: "Male" },
                    { id: 2, text: "Female", immediate_follow_up: "female_only" }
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
            // NEW: Medical history introduction
            {
                id: 2,
                question: "We will now ask you a few questions about your medical history.",
                description: "Please answer these questions carefully as they help us determine the safest treatment options for you.",
                type: "info",
                options: []
            },
            // NEW: Comprehensive medical conditions question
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
            // NEW: Mental health conditions follow-up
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
            // NEW: Weight loss surgery question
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
                        // Also check the new mental health question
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
        // MEDICATIONS SECTION - Updated with your specifications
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

    // Check URL for specific question
    const urlParams = new URLSearchParams(window.location.search);
    const questionNum = parseInt(urlParams.get('q')) || 1;
    this.currentQuestionIndex = Math.max(0, Math.min(questionNum - 1, this.totalQuestions - 1));
}

    // Filter questions based on gender and conditional logic
    filterQuestions() {
        const userGender = this.getUserGender();
        const filteredQuestions = [];

        for (const question of this.allQuestions) {
            // Skip gender-specific questions if they don't match user's gender
            if (question.genderSpecific) {
                // If user hasn't selected gender yet, skip gender-specific questions
                if (!userGender) {
                    continue;
                }
                // If user's gender doesn't match, skip the question
                if (userGender !== question.genderSpecific) {
                    continue;
                }
            }

            // Skip conditional questions if condition is not met
            if (question.conditional) {
                if (!this.shouldShowConditionalQuestion(question)) {
                    continue;
                }
            }

            filteredQuestions.push(question);
        }

        return filteredQuestions;
    }

    // Check if conditional question should be shown
    shouldShowConditionalQuestion(question) {
        const condition = question.condition;
        const parentAnswer = this.answers[condition.questionId];

        if (!parentAnswer) {
            return false;
        }

        // Check basic condition first
        let basicConditionMet = false;

        // For radio questions, check if the selected option matches
        if (parentAnswer.type === 'radio') {
            basicConditionMet = condition.optionIds.includes(parseInt(parentAnswer.option_id));
        }

        // For checkbox questions, check if any selected option matches
        if (parentAnswer.type === 'checkbox' && parentAnswer.selected_options) {
            basicConditionMet = parentAnswer.selected_options.some(opt =>
                condition.optionIds.includes(parseInt(opt.option_id))
            );
        }

        // If basic condition isn't met, return false
        if (!basicConditionMet) {
            return false;
        }

        // Check additional condition if present
        if (condition.additionalCondition && typeof condition.additionalCondition === 'function') {
            return condition.additionalCondition(this.answers);
        }

        return true;
    }

    // Get user's gender from answers
    getUserGender() {
        const genderAnswer = this.answers[1];
        if (!genderAnswer || !genderAnswer.option_id) {
            return null;
        }

        // 1 = Male, 2 = Female
        return genderAnswer.option_id === '1' ? 'male' : 'female';
    }

    // SCROLL TO TOP FUNCTION - The key improvement you requested
    scrollToTop() {
        // Multiple methods to ensure it works across different browsers and scenarios

        // Method 1: Smooth scroll to top of page
        window.scrollTo({
            top: 0,
            left: 0,
            behavior: 'smooth'
        });

        // Method 2: Alternative for browsers that don't support smooth scrolling
        if (window.pageYOffset > 0) {
            setTimeout(() => {
                window.scrollTo(0, 0);
            }, 100);
        }

        // Method 3: Also scroll the document body and html (for broader compatibility)
        document.documentElement.scrollTop = 0;
        document.body.scrollTop = 0;

        // Method 4: If there's a specific container for questions, scroll it too
        const questionsContainer = document.getElementById('questions-container');
        if (questionsContainer) {
            questionsContainer.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    // Date validation function
    validateDateFormat(dateString) {
        // Check if the format is DD/MM/YYYY
        const dateRegex = /^(\d{2})\/(\d{2})\/(\d{4})$/;
        const match = dateString.match(dateRegex);

        if (!match) {
            return { valid: false, message: "Please enter date in DD/MM/YYYY format" };
        }

        const day = parseInt(match[1], 10);
        const month = parseInt(match[2], 10);
        const year = parseInt(match[3], 10);

        // Check if it's a valid date
        const date = new Date(year, month - 1, day);
        if (date.getFullYear() !== year || date.getMonth() !== month - 1 || date.getDate() !== day) {
            return { valid: false, message: "Please enter a valid date" };
        }

        // Check if date is not in the future
        const today = new Date();
        if (date > today) {
            return { valid: false, message: "Date of birth cannot be in the future" };
        }

        // Check if date is not too far in the past (assuming max age of 120)
        const maxAge = 120;
        const minDate = new Date();
        minDate.setFullYear(minDate.getFullYear() - maxAge);
        if (date < minDate) {
            return { valid: false, message: "Please enter a valid date of birth" };
        }

        return { valid: true, date: date };
    }

    // Convert DD/MM/YYYY to Date object
    parseDate(dateString) {
        const parts = dateString.split('/');
        return new Date(parts[2], parts[1] - 1, parts[0]);
    }

    // Age calculation method
    calculateAge(dateString) {
        const today = new Date();
        const birth = this.parseDate(dateString);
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

        // Scroll to top when showing age restriction
        this.scrollToTop();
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
                // Clean up old question IDs
                this.cleanupOldQuestionIds();
                return;
            }
        } catch (error) {
            console.log('No saved answers found in database');
        }

        // Fallback to session storage
        const savedAnswers = getFromSession('consultation_answers');
        if (savedAnswers) {
            this.answers = savedAnswers;
            // Clean up old question IDs
            this.cleanupOldQuestionIds();
        }
    }

    // Clean up old question IDs that no longer exist
    cleanupOldQuestionIds() {
        const oldQuestionIds = ['11.1', '11.2', '11.3', '11.4', '11.5'];
        let cleaned = false;

        oldQuestionIds.forEach(questionId => {
            if (this.answers[questionId]) {
                delete this.answers[questionId];
                cleaned = true;
                console.log(`Removed old question ID: ${questionId}`);
            }
        });

        if (cleaned) {
            // Save the cleaned answers
            this.saveAnswers();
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

        // SCROLL TO TOP - This is the key addition you requested
        this.scrollToTop();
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
            case 'info':
                // Info type: just displays information, no input needed
                return `
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        This is an informational message. Click "Next" to continue.
                    </div>
                `;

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

            case 'text_date':
                return `
                    <div class="date-input-wrapper">
                        <input type="text"
                               class="date-text-input"
                               id="question_${question.id}"
                               name="question_${question.id}"
                               placeholder="DD/MM/YYYY"
                               maxlength="10">
                        <div class="date-helper-text">Enter your date of birth in DD/MM/YYYY format (e.g., 15/06/1990)</div>
                        <div class="date-error-text" id="date-error-${question.id}"></div>
                    </div>
                `;

            case 'textarea':
                return `<textarea class="form-textarea" id="question_${question.id}" name="question_${question.id}" placeholder="Please provide details..."></textarea>`;

            default:
                return '<p class="text-muted">Question type not supported</p>';
        }
    }

    setupQuestionListeners(question) {
        const container = document.getElementById('questions-container');

        switch (question.type) {
            case 'info':
                // Info type: just enable next button, DON'T save to answers
                // This is informational only, no need to store it
                document.getElementById('next-question').disabled = false;
                return; // Exit early to prevent updateNextButtonState from overriding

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

            case 'text_date':
                const dateInput = document.getElementById(`question_${question.id}`);
                const errorElement = document.getElementById(`date-error-${question.id}`);

                // Format input as user types
                dateInput.addEventListener('input', (e) => {
                    let value = e.target.value.replace(/\D/g, ''); // Remove non-digits

                    // Add slashes automatically
                    if (value.length >= 2) {
                        value = value.substring(0, 2) + '/' + value.substring(2);
                    }
                    if (value.length >= 5) {
                        value = value.substring(0, 5) + '/' + value.substring(5, 9);
                    }

                    e.target.value = value;

                    // Clear previous errors
                    dateInput.classList.remove('error');
                    errorElement.style.display = 'none';
                    errorElement.textContent = '';

                    // Validate when complete
                    if (value.length === 10) {
                        const validation = this.validateDateFormat(value);
                        if (validation.valid) {
                            const age = this.calculateAge(value);
                            if (age < 18) {
                                dateInput.classList.add('error');
                                errorElement.textContent = 'You must be 18 years or older to use our service';
                                errorElement.style.display = 'block';
                                delete this.answers[question.id];
                                this.saveAnswers();
                                document.getElementById('next-question').disabled = true;
                                return;
                            }
                            // Valid date and age
                            this.saveTextAnswer(question, value);
                        } else {
                            dateInput.classList.add('error');
                            errorElement.textContent = validation.message;
                            errorElement.style.display = 'block';
                            delete this.answers[question.id];
                            this.saveAnswers();
                            document.getElementById('next-question').disabled = true;
                        }
                    } else {
                        // Incomplete date
                        delete this.answers[question.id];
                        this.saveAnswers();
                        document.getElementById('next-question').disabled = true;
                    }
                });

                // Additional validation on blur
                dateInput.addEventListener('blur', () => {
                    const value = dateInput.value.trim();
                    if (value && value.length === 10) {
                        const validation = this.validateDateFormat(value);
                        if (!validation.valid) {
                            dateInput.classList.add('error');
                            errorElement.textContent = validation.message;
                            errorElement.style.display = 'block';
                        } else {
                            const age = this.calculateAge(value);
                            if (age < 18) {
                                dateInput.classList.add('error');
                                errorElement.textContent = 'You must be 18 years or older to use our service';
                                errorElement.style.display = 'block';
                            }
                        }
                    }
                });
                break;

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

        // Check for auto-reject options
        const selectedOption = question.options.find(opt => opt.id == optionId);
        if (selectedOption && selectedOption.auto_reject) {
            this.handleAutoReject(question, selectedOption);
            return;
        }

        // Handle immediate follow-up questions (like female-only questions)
        if (question.id === 1 && optionId === '2') { // Female selected
            this.handleImmediateFollowUp('female_only');
            // Immediately show the first female-only question
            this.displayFemaleOnlyQuestions();
        } else if (question.id === 1 && optionId === '1') { // Male selected
            // Remove any female-only questions that might be displayed
            this.removeFemaleOnlyQuestions();
        }

        // Handle conditional next questions
        if (selectedOption && selectedOption.next) {
            this.handleConditionalNext(selectedOption.next);
        }

        // If this is Question 1 (Gender), IMMEDIATELY re-filter and clean up
        if (question.id === 1) {
            this.cleanupGenderSpecificAnswers();
            // Re-filter questions immediately
            const oldTotal = this.totalQuestions;
            this.questions = this.filterQuestions();
            this.totalQuestions = this.questions.length;

            console.log(`Gender changed! Questions re-filtered: ${oldTotal} → ${this.totalQuestions}`);

            // Update progress bar
            const progress = ((this.currentQuestionIndex + 1) / this.totalQuestions) * 100;
            document.getElementById('question-counter').textContent =
                `Question ${this.currentQuestionIndex + 1} of ${this.totalQuestions}`;
            document.getElementById('question-progress').style.width = progress + '%';
        }

        this.saveAnswers();
        document.getElementById('next-question').disabled = false;
    }

    // Handle immediate follow-up questions (like female-only questions)
    handleImmediateFollowUp(questionSetName) {
        const followUpQuestions = this.questionSets[questionSetName];
        if (!followUpQuestions) return;

        // Insert follow-up questions after current question
        const currentIndex = this.currentQuestionIndex;

        // Add questions to the main questions array
        followUpQuestions.forEach((q, index) => {
            const insertIndex = currentIndex + 1 + index;
            this.questions.splice(insertIndex, 0, q);
        });

        // Update total questions count
        this.totalQuestions = this.questions.length;

        console.log(`Added ${followUpQuestions.length} immediate follow-up questions`);
    }

    // Display female-only questions immediately when Female is selected
    displayFemaleOnlyQuestions() {
        const femaleQuestions = this.questionSets['female_only'];
        if (!femaleQuestions || femaleQuestions.length === 0) return;

        // Get the first female-only question
        const firstFemaleQuestion = femaleQuestions[0];

        // Create a container for female-only questions
        const container = document.getElementById('questions-container');
        const currentQuestion = container.querySelector('.question-card');

        // Add female-only questions container after current question
        const femaleQuestionsHTML = `
            <div class="question-card female-question-card fade-in" style="margin-top: 2rem;">
                <h4 class="mb-3">${firstFemaleQuestion.question}</h4>
                ${firstFemaleQuestion.description ? `<p class="text-muted mb-4">${firstFemaleQuestion.description}</p>` : ''}
                <div class="question-options">
                    ${this.renderQuestionOptions(firstFemaleQuestion)}
                </div>
            </div>
        `;

        // Insert after current question
        currentQuestion.insertAdjacentHTML('afterend', femaleQuestionsHTML);

        // Setup event listeners for the female-only questions
        this.setupFemaleQuestionListeners(firstFemaleQuestion);

        // Update progress to include female questions
        const progress = ((this.currentQuestionIndex + 1) / this.totalQuestions) * 100;
        document.getElementById('question-progress').style.width = progress + '%';

        console.log('Female-only questions displayed immediately');
    }

    // Setup event listeners for female-only questions
    setupFemaleQuestionListeners(question) {
        const container = document.getElementById('questions-container');

        switch (question.type) {
            case 'radio':
                container.querySelectorAll('.option-radio').forEach(option => {
                    option.addEventListener('click', () => {
                        this.selectFemaleRadioOption(option, question);
                    });
                });
                break;
        }
    }

    // Handle female-only question selection
    selectFemaleRadioOption(option, question) {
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

        // Check for auto-reject options
        const selectedOption = question.options.find(opt => opt.id == optionId);
        if (selectedOption && selectedOption.auto_reject) {
            this.handleAutoReject(question, selectedOption);
            return;
        }

        // Handle conditional next questions (like F1.1 for oral contraceptives)
        if (selectedOption && selectedOption.next) {
            this.displayConditionalFemaleQuestion(selectedOption.next);
        }

        this.saveAnswers();
        console.log(`Female question answered: ${question.id} = ${option.textContent.trim()}`);
    }

    // Display conditional female questions (like F1.1)
    displayConditionalFemaleQuestion(nextQuestionId) {
        // Find the question in questionSets
        const femaleQuestions = this.questionSets['female_only'];
        const nextQuestion = femaleQuestions.find(q => q.id === nextQuestionId);

        if (!nextQuestion) return;

        // Check if already displayed
        const container = document.getElementById('questions-container');
        if (container.querySelector(`[data-question-id="${nextQuestionId}"]`)) {
            return; // Already displayed
        }

        // Create HTML for the next question
        const nextQuestionHTML = `
            <div class="question-card female-question-card fade-in" style="margin-top: 1rem;" data-question-id="${nextQuestionId}">
                <h4 class="mb-3">${nextQuestion.question}</h4>
                ${nextQuestion.description ? `<p class="text-muted mb-4">${nextQuestion.description}</p>` : ''}
                <div class="question-options">
                    ${this.renderQuestionOptions(nextQuestion)}
                </div>
            </div>
        `;

        // Insert at the end of questions container
        container.insertAdjacentHTML('beforeend', nextQuestionHTML);

        // Setup event listeners
        this.setupFemaleQuestionListeners(nextQuestion);

        console.log(`Conditional female question displayed: ${nextQuestionId}`);
    }

    // Remove female-only questions when Male is selected
    removeFemaleOnlyQuestions() {
        const container = document.getElementById('questions-container');

        // Remove all female-only questions (those with female-question-card class)
        const femaleQuestions = container.querySelectorAll('.female-question-card');
        femaleQuestions.forEach(question => {
            question.remove();
        });

        // Clean up answers for female-only questions
        const femaleQuestionIds = ['F1', 'F1.1'];
        femaleQuestionIds.forEach(questionId => {
            if (this.answers[questionId]) {
                delete this.answers[questionId];
            }
        });

        this.saveAnswers();
        console.log('Female-only questions removed');
    }

    // Handle medication follow-up questions
    handleMedicationFollowUps(selectedOptions, question) {
        const medicationFollowUps = this.questionSets['medication_follow_ups'];
        if (!medicationFollowUps) return;

        // Check if "No medications" is selected (option 67)
        const noMedicationsSelected = selectedOptions.some(selected => selected.option_id === '67');
        
        // If "No medications" selected, remove all medication follow-up questions and return
        if (noMedicationsSelected) {
            this.removeMedicationFollowUps();
            return;
        }

        // Define medication mappings
        const medicationMappings = {
            '66': ['M1', 'M2'], // Antidepressants - specify reason + mental health stability
            '57': ['M4'], // Lithium - additional monitoring
            '58': ['M4'], // Digoxin - additional monitoring
            '59': ['M4'], // Warfarin - additional monitoring
            '60': ['M4'], // Methotrexate - additional monitoring
            '61': ['M4'], // Ciclosporin - additional monitoring
            '62': ['M4'], // Carbamazepine - additional monitoring
            '63': ['M4'], // Phenytoin - additional monitoring
            '64': ['M4'], // Levothyroxine - additional monitoring
            '65': ['M5'] // HRT - advice (female only)
        };

        let hasSpecificFollowUps = false;

        // Check each selected medication
        selectedOptions.forEach(selected => {
            const followUpIds = medicationMappings[selected.option_id];
            if (followUpIds) {
                hasSpecificFollowUps = true;
                followUpIds.forEach(followUpId => {
                    const followUpQuestion = medicationFollowUps.find(q => q.id === followUpId);
                    if (followUpQuestion) {
                        // Check if this is gender-specific and user is female
                        if (followUpQuestion.genderSpecific === 'female' && this.getUserGender() !== 'female') {
                            return; // Skip HRT question for males
                        }

                        this.displayMedicationFollowUp(followUpQuestion);
                    }
                });
            }
        });

        // Always show the "other medications" question if any medications were selected
        const hasMedications = selectedOptions.some(selected => selected.option_id !== '67');
        if (hasMedications) {
            // Show M6 question after a short delay to ensure other questions are displayed first
            setTimeout(() => {
                const m6Question = medicationFollowUps.find(q => q.id === 'M6');
                if (m6Question) {
                    this.displayMedicationFollowUp(m6Question);
                }
            }, 100);
        }
    }

    // Remove medication follow-up questions
    removeMedicationFollowUps() {
        const container = document.getElementById('questions-container');
        
        // Remove all medication follow-up questions
        const medicationQuestions = container.querySelectorAll('.medication-question-card');
        medicationQuestions.forEach(question => {
            question.remove();
        });

        // Clean up answers for medication follow-up questions
        const medicationQuestionIds = ['M1', 'M2', 'M3', 'M4', 'M5', 'M6'];
        medicationQuestionIds.forEach(questionId => {
            if (this.answers[questionId]) {
                delete this.answers[questionId];
            }
        });

        this.saveAnswers();
        console.log('Medication follow-up questions removed');
    }

    // Display medication follow-up question
    displayMedicationFollowUp(followUpQuestion) {
        // Check if already displayed
        const container = document.getElementById('questions-container');
        if (container.querySelector(`[data-question-id="${followUpQuestion.id}"]`)) {
            return; // Already displayed
        }

        // Create HTML for the follow-up question
        const followUpHTML = `
            <div class="question-card medication-question-card fade-in" style="margin-top: 1rem;" data-question-id="${followUpQuestion.id}">
                <h4 class="mb-3">${followUpQuestion.question}</h4>
                ${followUpQuestion.description ? `<p class="text-muted mb-4">${followUpQuestion.description}</p>` : ''}
                <div class="question-options">
                    ${this.renderQuestionOptions(followUpQuestion)}
                </div>
            </div>
        `;

        // Insert at the end of questions container
        container.insertAdjacentHTML('beforeend', followUpHTML);

        // Setup event listeners
        this.setupMedicationQuestionListeners(followUpQuestion);

        console.log(`Medication follow-up question displayed: ${followUpQuestion.id}`);
    }

    // Setup event listeners for medication follow-up questions
    setupMedicationQuestionListeners(question) {
        const container = document.getElementById('questions-container');

        switch (question.type) {
            case 'radio':
                container.querySelectorAll('.option-radio').forEach(option => {
                    option.addEventListener('click', () => {
                        this.selectMedicationRadioOption(option, question);
                    });
                });
                break;

            case 'textarea':
                const textarea = document.getElementById(`question_${question.id}`);
                if (textarea) {
                    textarea.addEventListener('input', () => {
                        this.saveMedicationTextAnswer(question, textarea.value);
                    });
                }
                break;
        }
    }

    // Handle medication radio option selection
    selectMedicationRadioOption(option, question) {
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

        // Check for auto-reject options
        const selectedOption = question.options.find(opt => opt.id == optionId);
        if (selectedOption && selectedOption.auto_reject) {
            this.handleAutoReject(question, selectedOption);
            return;
        }

        // Handle conditional next questions
        if (selectedOption && selectedOption.next) {
            this.displayMedicationConditionalQuestion(selectedOption.next);
        }

        this.saveAnswers();
        console.log(`Medication question answered: ${question.id} = ${option.textContent.trim()}`);
    }

    // Save medication text answer
    saveMedicationTextAnswer(question, value) {
        if (value && value.trim()) {
            this.answers[question.id] = {
                type: 'textarea',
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

    // Display conditional medication question
    displayMedicationConditionalQuestion(nextQuestionId) {
        const medicationFollowUps = this.questionSets['medication_follow_ups'];
        const nextQuestion = medicationFollowUps.find(q => q.id === nextQuestionId);

        if (!nextQuestion) return;

        // Check if already displayed
        const container = document.getElementById('questions-container');
        if (container.querySelector(`[data-question-id="${nextQuestionId}"]`)) {
            return; // Already displayed
        }

        this.displayMedicationFollowUp(nextQuestion);
    }

    // Handle conditional next questions
    handleConditionalNext(nextQuestionId) {
        // Find the question set that contains the next question
        for (const [setName, questions] of Object.entries(this.questionSets)) {
            const nextQuestion = questions.find(q => q.id === nextQuestionId);
            if (nextQuestion) {
                // Check if this question is already in the flow
                const alreadyExists = this.questions.some(q => q.id === nextQuestionId);
                if (!alreadyExists) {
                    // Insert after current question
                    const currentIndex = this.currentQuestionIndex;
                    this.questions.splice(currentIndex + 1, 0, nextQuestion);
                    this.totalQuestions = this.questions.length;
                    console.log(`Added conditional question: ${nextQuestionId}`);
                }
                break;
            }
        }
    }

    // Handle auto-reject scenarios
    handleAutoReject(question, selectedOption) {
        console.log('Auto-reject triggered:', selectedOption.text);

        // Show rejection message
        this.showRejectionMessage(question, selectedOption);
    }

    // Show rejection message
    showRejectionMessage(question, selectedOption) {
        const container = document.getElementById('questions-container');

        container.innerHTML = `
            <div class="question-card age-restriction-message">
                <div class="text-center">
                    <div class="mb-4">
                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="mb-3 text-warning">Consultation Not Suitable</h4>
                    <p class="text-muted mb-4">
                        Based on your response "${selectedOption.text}", our consultation service may not be suitable for you at this time.
                    </p>
                    <p class="text-muted mb-4">
                        This is due to medical safety requirements for our treatments.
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
            showToast('Our consultation service may not be suitable based on your response.', 'warning');
        }

        // Scroll to top when showing rejection message
        this.scrollToTop();
    }

    // Clean up answers to gender-specific questions when gender changes
    cleanupGenderSpecificAnswers() {
        const genderSpecificQuestionIds = [6, 6.1]; // Female-only questions

        genderSpecificQuestionIds.forEach(questionId => {
            if (this.answers[questionId]) {
                delete this.answers[questionId];
            }
        });
    }

selectCheckboxOption(option, question) {
    const optionId = option.dataset.optionId;
    const optionText = option.textContent.trim();

    // Define mutually exclusive options (these should clear all others when selected)
    const mutuallyExclusiveOptions = {
        // Question 3: Comprehensive medical conditions
        103: 'None of the above',
        // Question 7: Severe conditions
        17: 'None of the above',
        // Question 8: Weight-related conditions
        37: "I don't have any of these",
        // Question 11: Medications
        67: "No, I'm not taking any of the above medications",
        // Question 13: Allergies
        87: "I don't have any of these allergies",
        // Question 15: Eating behaviors
        52: "No, this hasn't happened",
        // New dynamic questions
        "none": "None of the above"
    };

    const isMutuallyExclusive = mutuallyExclusiveOptions.hasOwnProperty(optionId);
    const questionContainer = option.closest('.question-options');
    const allOptions = questionContainer.querySelectorAll('.option-checkbox');

    if (isMutuallyExclusive) {
        // If clicking a mutually exclusive option
        if (option.classList.contains('selected')) {
            // If already selected, deselect it
            option.classList.remove('selected');
            const checkbox = option.querySelector('input[type="checkbox"]');
            if (checkbox) checkbox.checked = false;
        } else {
            // Clear all other selections first
            allOptions.forEach(opt => {
                opt.classList.remove('selected');
                const checkbox = opt.querySelector('input[type="checkbox"]');
                if (checkbox) checkbox.checked = false;
            });

            // Then select this mutually exclusive option
            option.classList.add('selected');
            const checkbox = option.querySelector('input[type="checkbox"]');
            if (checkbox) checkbox.checked = true;
        }
    } else {
        // Regular option - check if any mutually exclusive options are selected
        const mutuallyExclusiveSelected = Array.from(allOptions).find(opt => {
            const id = opt.dataset.optionId;
            return mutuallyExclusiveOptions.hasOwnProperty(id) && opt.classList.contains('selected');
        });

        if (mutuallyExclusiveSelected) {
            // Clear the mutually exclusive option first
            mutuallyExclusiveSelected.classList.remove('selected');
            const checkbox = mutuallyExclusiveSelected.querySelector('input[type="checkbox"]');
            if (checkbox) checkbox.checked = false;
        }

        // Toggle the current option
        option.classList.toggle('selected');
        const checkbox = option.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.checked = option.classList.contains('selected');
        }
    }

    // Check for auto-reject options in selected options
    const selectedOptions = [];
    allOptions.forEach(opt => {
        if (opt.classList.contains('selected')) {
            const optId = opt.dataset.optionId;
            const selectedOption = question.options.find(o => o.id == optId);

            // Check for auto-reject
            if (selectedOption && selectedOption.auto_reject) {
                this.handleAutoReject(question, selectedOption);
                return;
            }

            selectedOptions.push({
                option_id: optId,
                option_text: opt.textContent.trim()
            });
        }
    });

    // Handle conditional next questions for selected options
    selectedOptions.forEach(selected => {
        const selectedOption = question.options.find(o => o.id == selected.option_id);
        if (selectedOption && selectedOption.next) {
            this.handleConditionalNext(selectedOption.next);
        }
    });

    // Handle medication follow-up questions for question 11
    if (question.id === 11) {
        this.handleMedicationFollowUps(selectedOptions, question);
    }

    // Update answers and button state
    if (selectedOptions.length > 0) {
        this.answers[question.id] = {
            type: 'checkbox',
            selected_options: selectedOptions
        };
        this.saveAnswers();
        document.getElementById('next-question').disabled = false;
    } else {
        // No options selected - disable next button and remove answer
        delete this.answers[question.id];
        this.saveAnswers();
        document.getElementById('next-question').disabled = true;
    }
}

    saveTextAnswer(question, value) {
        if (value && value.trim()) {
            // Special handling for date of birth question (question id 4)
            if (question.id === 4) {
                const validation = this.validateDateFormat(value.trim());
                if (!validation.valid) {
                    delete this.answers[question.id];
                    this.saveAnswers();
                    document.getElementById('next-question').disabled = true;
                    return;
                }

                const age = this.calculateAge(value.trim());
                if (age < 18) {
                    delete this.answers[question.id];
                    this.saveAnswers();
                    document.getElementById('next-question').disabled = true;
                    return;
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

            case 'text_date':
                const dateInput = document.getElementById(`question_${question.id}`);
                if (dateInput && answer.value) {
                    dateInput.value = answer.value;
                    document.getElementById('next-question').disabled = false;
                }
                break;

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
        // For info-type questions, always enable the next button
        if (question.type === 'info') {
            document.getElementById('next-question').disabled = false;
            return;
        }

        const isAnswered = this.answers[question.id];
        document.getElementById('next-question').disabled = !isAnswered;
    }

    // Updated nextQuestion method with age validation, dynamic filtering, AND scroll to top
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

        // Re-filter questions if we just answered a question that triggers conditionals
        const shouldRefilter = currentQuestion.id === 1 || // Gender question
                               currentQuestion.id === 3 || // Medical conditions (triggers 3.1)
                               currentQuestion.id === 6 || // Pregnancy question
                               currentQuestion.id === 8 || // Depression in weight-related conditions
                               currentQuestion.id === 8.1 || // Mental health stability
                               currentQuestion.id === 11 || // Medications
                               currentQuestion.id === 16; // Other conditions

        if (shouldRefilter) {
            this.questions = this.filterQuestions();
            this.totalQuestions = this.questions.length;

            // Adjust current index if questions were filtered
            if (this.currentQuestionIndex >= this.totalQuestions) {
                this.currentQuestionIndex = this.totalQuestions - 1;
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

    // Updated prevQuestion method with scroll to top
    prevQuestion() {
        if (this.currentQuestionIndex > 0) {
            this.currentQuestionIndex--;
            this.displayCurrentQuestion();
        }
    }

    // Convert string question IDs to integers for database compatibility
    getNumericQuestionId(questionId) {
        // Map for string IDs to unique integers (starting from 1000 to avoid conflicts)
        const stringIdMap = {
            // Female-only questions
            'F1': 1001,
            'F1.1': 1002,
            
            // General conditions
            'C1': 1003,
            'C1.1': 1004,
            
            // Condition follow-ups
            'GS1': 1005,
            'SURG1': 1006,
            'TACH1': 1007,
            'IBD1': 1008,
            
            // Mental health
            'MH1': 1009,
            'MH1.1': 1010,
            'MH2': 1011,
            'MH3': 1012,
            
            // Medication follow-ups
            'M1': 1013,
            'M2': 1014,
            'M3': 1015,
            'M4': 1016,
            'M5': 1017,
            'M6': 1018
        };
        
        // If it's already numeric, return as is
        if (typeof questionId === 'number' || !isNaN(questionId)) {
            return parseInt(questionId);
        }
        
        // If it's a string, convert it
        return stringIdMap[questionId] || parseInt(questionId.replace(/\D/g, '')) || 9999;
    }

    // Format answers into the requested format
    formatAnswersForSubmission() {
        const formattedAnswers = [];

        // Get all questions including conditional ones that were answered
        const allQuestions = this.allQuestions;

        // Also include questions from questionSets that were answered
        const allAnsweredQuestions = [...allQuestions];

        // Add answered questions from questionSets
        for (const [setName, questions] of Object.entries(this.questionSets)) {
            for (const question of questions) {
                if (this.answers[question.id] && !allAnsweredQuestions.find(q => q.id === question.id)) {
                    allAnsweredQuestions.push(question);
                }
            }
        }

        for (const question of allAnsweredQuestions) {
            const answer = this.answers[question.id];
            if (!answer) continue;

            let answerText = '';

            switch (answer.type) {
                case 'radio':
                    answerText = answer.option_text || '';
                    break;

                case 'checkbox':
                    if (answer.selected_options && answer.selected_options.length > 0) {
                        answerText = answer.selected_options.map(opt => opt.option_text).join(', ');
                    }
                    break;

                case 'text_date':
                case 'textarea':
                case 'text':
                    answerText = answer.value || '';
                    break;

                case 'info':
                    // Skip info type questions as they don't have answers
                    continue;

                default:
                    answerText = answer.value || answer.option_text || '';
            }

            // Only include if we have a valid answer
            if (answerText.trim()) {
                // Use the question text from the question object
                const questionText = question.question || this.getQuestionTextById(question.id);
                
                // Convert question ID to numeric for database compatibility
                const numericQuestionId = this.getNumericQuestionId(question.id);
                
                formattedAnswers.push({
                    question_id: numericQuestionId,
                    question_text: questionText,
                    answer: answerText.trim()
                });
            }
        }

        return formattedAnswers;
    }

    // Helper method to get question text by ID for dynamic questions
    getQuestionTextById(questionId) {
        const questionTextMap = {
            // Female-only questions
            'F1': 'Are you currently taking an oral contraceptive?',
            'F1.1': 'Oral Contraceptives: Important advice',

            // General conditions
            'C1': 'Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?',
            'C1.1': 'Please choose which conditions you\'ve been diagnosed with, or experienced. Choose all that apply.',

            // Condition follow-ups
            'GS1': 'Have you had surgery to remove your gallbladder?',
            'SURG1': 'Weight-loss surgery: Please read our guidance below and confirm that you agree.',
            'TACH1': 'Tachycardia (fast heart rate): Please read our medical guidance below and confirm that you agree.',
            'IBD1': 'Inflammatory Bowel Disease: Please confirm your condition is in remission and provide a letter from your specialist.',

            // Mental health
            'MH1': 'Which mental health condition(s) have you been diagnosed with or experienced?',
            'MH1.1': 'Please specify your mental health condition.',
            'MH2': 'Do you consider your mental health to be stable and do you have access to any support you need?',
            'MH3': 'Mental Health: Please read our guidance below and confirm you agree.',

            // Medication follow-ups
            'M1': 'Please specify why this medication has been prescribed to you.',
            'M2': 'Do you consider your mental health to be stable and do you have access to any mental health support that you need?',
            'M3': 'Mental Health: Please read our medical guidance below and confirm that you agree.',
            'M4': 'Additional monitoring: Please read our medical guidance below and confirm that you agree.',
            'M5': 'HRT: Please read our advice below',
            'M6': 'Please confirm here any other medications you are taking and why they have been prescribed to you.'
        };

        return questionTextMap[questionId] || `Question ${questionId}`;
    }

    async completeQuestions() {
        setButtonLoading('next-question', true);

        try {
            // Format answers in the requested format
            const formattedAnswers = this.formatAnswersForSubmission();

            console.log('Formatted answers for submission:', formattedAnswers);

            // Call the actual API endpoint with both formats for backward compatibility
            const result = await apiCall('/api/consultation/save-answers', 'POST', {
                answers: this.answers, // Keep original format for existing functionality
                formatted_questions: formattedAnswers // New format as requested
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
