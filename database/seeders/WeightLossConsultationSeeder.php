<?php

namespace Database\Seeders;

use App\Models\ConsultationQuestion;
use App\Models\ConsultationQuestionOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds the 12 sections of the new Weight Loss consultation flow
 * (from redesign WLQuestionnaire.tsx) into consultation_questions.
 *
 * Idempotent — re-runs safely by keying on (flow, section, question).
 * Legacy rows (flow = weight_loss AND section IS NULL, coming from the
 * old Blade consultation) are left untouched so historic orders remain
 * readable.
 */
class WeightLossConsultationSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            /* 1 ─── Personal Details ─────────────────────────────── */
            'personal' => [
                ['q' => 'Full Name', 'type' => 'text', 'req' => true],
                ['q' => 'Date of Birth', 'type' => 'date', 'req' => true],
                ['q' => 'Sex Registered at Birth', 'type' => 'radio', 'req' => true,
                 'options' => ['Male', 'Female']],
                ['q' => 'Phone Number', 'type' => 'text', 'req' => true],
                ['q' => 'Email Address', 'type' => 'text', 'req' => true],
                ['q' => 'Home Address (inc. Postcode)', 'type' => 'textarea', 'req' => true],
                ['q' => 'GP Surgery', 'type' => 'text', 'req' => true,
                 'meta' => ['component' => 'gp-surgery-selector']],
            ],

            /* 2 ─── Body Measurements ────────────────────────────── */
            'body' => [
                ['q' => 'Height (cm)', 'type' => 'number', 'req' => true],
                ['q' => 'Current Weight (kg)', 'type' => 'number', 'req' => true],
                ['q' => 'Waist Circumference (cm)', 'type' => 'number', 'req' => false],
                ['q' => 'Target Weight (kg)', 'type' => 'number', 'req' => true],
            ],

            /* 3 ─── Ethnicity ────────────────────────────────────── */
            'ethnicity' => [
                ['q' => 'What is your ethnicity?', 'type' => 'radio', 'req' => true,
                 'options' => ['White', 'Pakistani', 'Indian', 'Bangladeshi', 'Chinese',
                               'Black African', 'Black Caribbean', 'Middle Eastern',
                               'Mixed', 'Other', 'Prefer not to say'],
                 'meta' => ['lower_bmi_threshold_values' => [
                     'Pakistani', 'Indian', 'Bangladeshi', 'Chinese',
                     'Black African', 'Black Caribbean',
                 ]]],
            ],

            /* 4 ─── Weight History & Lifestyle ───────────────────── */
            'lifestyle' => [
                ['q' => 'How long have you struggled with your weight?', 'type' => 'radio', 'req' => true,
                 'options' => ['Less than 1 year', '1–3 years', '3–5 years', 'More than 5 years']],
                ['q' => 'Which diets or programmes have you tried?', 'type' => 'checkbox', 'req' => false,
                 'options' => ['Calorie counting', 'Low-carb / Keto', 'Intermittent fasting',
                               'WeightWatchers / Slimming World', 'Personal trainer', 'GP referral',
                               'None of these', 'Other']],
                ['q' => 'How often do you exercise?', 'type' => 'radio', 'req' => true,
                 'options' => ['Never', '1–2 times/week', '3–4 times/week', '5+ times/week']],
                ['q' => 'How would you describe your diet?', 'type' => 'radio', 'req' => true,
                 'options' => ['Healthy and balanced', 'Mostly healthy', 'Mixed', 'Mostly unhealthy']],
                ['q' => 'Do you smoke?', 'type' => 'radio', 'req' => true,
                 'options' => ['Never', 'Ex-smoker', 'Occasionally', 'Daily']],
                ['q' => 'How many units of alcohol do you drink per week?', 'type' => 'number', 'req' => true],
            ],

            /* 5 ─── Current Medication Status ────────────────────── */
            'medication' => [
                ['q' => 'Are you currently taking GLP-1 medication (Mounjaro / Wegovy / Ozempic)?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No']],
                ['q' => 'Which GLP-1 are you on?', 'type' => 'radio', 'req' => false,
                 'options' => ['Mounjaro', 'Wegovy', 'Ozempic', 'Saxenda'],
                 'meta' => ['show_if' => ['question' => 'currentMed', 'equals' => 'Yes']]],
                ['q' => 'What is your current dose?', 'type' => 'text', 'req' => false,
                 'meta' => ['show_if' => ['question' => 'currentMed', 'equals' => 'Yes']]],
                ['q' => 'Date of your last dose', 'type' => 'date', 'req' => false,
                 'meta' => ['show_if' => ['question' => 'currentMed', 'equals' => 'Yes']]],
                ['q' => 'Have you experienced any side effects?', 'type' => 'radio', 'req' => false,
                 'options' => ['None', 'Mild', 'Moderate', 'Severe'],
                 'meta' => ['show_if' => ['question' => 'currentMed', 'equals' => 'Yes']]],
            ],

            /* 6 ─── Medical Conditions ───────────────────────────── */
            'medical' => [
                ['q' => 'Do you have any of the following medical conditions? (select all)',
                 'type' => 'checkbox', 'req' => false,
                 'options' => ['Type 2 diabetes', 'Type 1 diabetes', 'High blood pressure',
                               'High cholesterol', 'Thyroid disorder', 'Pancreatitis',
                               'Gallbladder disease', 'Kidney disease', 'Liver disease',
                               'Heart disease', 'Depression / anxiety', 'None of these']],
                ['q' => 'Have you ever had weight loss surgery (bariatric)?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No']],
                ['q' => 'Do you have a personal or family history of medullary thyroid cancer or MEN2?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No', 'Unsure']],
            ],

            /* 7 ─── Obesity Comorbidities ────────────────────────── */
            'comorbidities' => [
                ['q' => 'Do you have sleep apnoea?', 'type' => 'radio', 'req' => true,
                 'options' => ['Yes', 'No', 'Unsure']],
                ['q' => 'Do you have PCOS?', 'type' => 'radio', 'req' => false,
                 'options' => ['Yes', 'No', 'Unsure', 'Not applicable']],
                ['q' => 'Do you have joint pain or osteoarthritis caused by weight?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No']],
                ['q' => 'Do you have non-alcoholic fatty liver disease (NAFLD)?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No', 'Unsure']],
            ],

            /* 8 ─── Medications & Allergies ──────────────────────── */
            'meds_allergies' => [
                ['q' => 'List any prescription medications you are currently taking',
                 'type' => 'textarea', 'req' => false],
                ['q' => 'List any over-the-counter medications or supplements',
                 'type' => 'textarea', 'req' => false],
                ['q' => 'Do you have any drug allergies?', 'type' => 'radio', 'req' => true,
                 'options' => ['Yes', 'No']],
                ['q' => 'Please list your allergies', 'type' => 'textarea', 'req' => false,
                 'meta' => ['show_if' => ['question' => 'hasAllergies', 'equals' => 'Yes']]],
            ],

            /* 9 ─── Eating Behaviour ─────────────────────────────── */
            'eating' => [
                ['q' => 'Do you experience binge-eating episodes?', 'type' => 'radio', 'req' => true,
                 'options' => ['Never', 'Occasionally', 'Often', 'Frequently']],
                ['q' => 'Have you ever been diagnosed with an eating disorder?',
                 'type' => 'radio', 'req' => true,
                 'options' => ['No', 'Anorexia', 'Bulimia', 'Binge Eating Disorder', 'Other']],
                ['q' => 'How would you rate your relationship with food?', 'type' => 'radio', 'req' => true,
                 'options' => ['Healthy', 'Mostly healthy', 'Difficult', 'Very difficult']],
            ],

            /* 10 ─── Women's Health (conditional on sex = Female) ── */
            'womens_health' => [
                ['q' => 'Are you currently pregnant or breastfeeding?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No'],
                 'meta' => ['show_if' => ['question' => 'sex', 'equals' => 'Female'],
                           'disqualifying_answers' => ['Yes']]],
                ['q' => 'Are you planning to become pregnant in the next 12 months?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No', 'Unsure'],
                 'meta' => ['show_if' => ['question' => 'sex', 'equals' => 'Female']]],
                ['q' => 'Are you using contraception?', 'type' => 'radio', 'req' => false,
                 'options' => ['Yes', 'No', 'Not applicable'],
                 'meta' => ['show_if' => ['question' => 'sex', 'equals' => 'Female']]],
            ],

            /* 11 ─── Goals & Commitment ──────────────────────────── */
            'goals' => [
                ['q' => 'What is your primary reason for seeking weight loss medication? (select all)',
                 'type' => 'checkbox', 'req' => true,
                 'options' => ['Improve overall health', 'Reduce risk of diabetes or heart disease',
                               'Improve mobility and joint pain', 'Improve mental health and confidence',
                               'Fertility or pregnancy planning', 'Recommended by GP or specialist',
                               'Other']],
                ['q' => 'Are you willing to commit to at least 6 months of treatment alongside diet and exercise changes?',
                 'type' => 'radio', 'req' => true,
                 'options' => ['Yes', 'No', 'I need more information']],
                ['q' => 'Are you aware that this medication requires weekly injections?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No']],
                ['q' => 'Have you watched our information video about GLP-1 treatment?',
                 'type' => 'radio', 'req' => true, 'options' => ['Yes', 'No']],
                ['q' => 'Are you happy with the treatment selection you have made, or would you like a clinician consultation?',
                 'type' => 'radio', 'req' => true,
                 'options' => ['Happy with selection', 'Book £49 clinician consultation']],
            ],

            /* 12 ─── Consent & Declaration ───────────────────────── */
            'consent' => [
                ['q' => 'I confirm the information I have provided is accurate and truthful',
                 'type' => 'checkbox', 'req' => true, 'options' => ['I confirm']],
                ['q' => 'I consent to my GP being notified of this treatment',
                 'type' => 'checkbox', 'req' => true, 'options' => ['I consent']],
                ['q' => 'I understand the potential side effects of GLP-1 medication',
                 'type' => 'checkbox', 'req' => true, 'options' => ['I understand']],
                ['q' => 'I agree to the Terms of Service and Privacy Policy',
                 'type' => 'checkbox', 'req' => true, 'options' => ['I agree']],
            ],
        ];

        $order = 0;
        $step = 1;

        DB::transaction(function () use ($sections, &$order, &$step) {
            foreach ($sections as $sectionKey => $questions) {
                foreach ($questions as $q) {
                    $order++;

                    $question = ConsultationQuestion::updateOrCreate(
                        [
                            'flow' => 'weight_loss',
                            'section' => $sectionKey,
                            'question' => $q['q'],
                        ],
                        [
                            'type' => $q['type'],
                            'is_required' => $q['req'] ?? false,
                            'is_active' => true,
                            'step' => $step,
                            'order' => $order,
                            'meta' => $q['meta'] ?? null,
                        ]
                    );

                    // (Re)seed options for choice-type questions.
                    if (isset($q['options'])) {
                        ConsultationQuestionOption::where('question_id', $question->id)->delete();
                        foreach ($q['options'] as $optText) {
                            ConsultationQuestionOption::create([
                                'question_id' => $question->id,
                                'option_text' => $optText,
                            ]);
                        }
                    }
                }
                $step++;
            }
        });

        $this->command->info("Seeded {$order} Weight Loss consultation questions across 12 sections.");
    }
}
