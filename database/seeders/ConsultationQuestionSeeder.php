<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConsultationQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Temporarily disable foreign key constraints
        Schema::disableForeignKeyConstraints();

        // Clear existing data
        DB::table('consultation_user_answers')->truncate();
        DB::table('consultation_question_options')->truncate();
        DB::table('consultation_questions')->truncate();

        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();

        // Question 1: Gender
        $genderId = DB::table('consultation_questions')->insertGetId([
            'step' => 1,
            'question' => 'Select your Gender',
            'description' => 'Select your gender',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $genderId, 'option_text' => 'Male', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $genderId, 'option_text' => 'Female', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 4: Date of Birth
        $dobId = DB::table('consultation_questions')->insertGetId([
            'step' => 2,
            'question' => 'What is your date of birth?',
            'description' => 'Please ensure this matches your ID (Enter as DD/MM/YYYY)',
            'type' => 'text_date',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Question 5: Ethnic Background
        $ethnicityId = DB::table('consultation_questions')->insertGetId([
            'step' => 3,
            'question' => 'What is your ethnic background?',
            'description' => 'Your ethnic background affects health risks related to weight',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $ethnicityId, 'option_text' => 'White (Caucasian)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $ethnicityId, 'option_text' => 'Asian (including Indian subcontinent)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $ethnicityId, 'option_text' => 'Black African or African-Caribbean', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $ethnicityId, 'option_text' => 'Latino/Hispanic', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $ethnicityId, 'option_text' => 'Not Listed', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 2: Medical History Introduction (info type) - DISABLED FOR REORDER
        DB::table('consultation_questions')->insertGetId([
            'step' => 4,
            'question' => 'We will now ask you a few questions about your medical history.',
            'description' => 'Please answer these questions carefully as they help us determine the safest treatment options for you.',
            'type' => 'info',
            'is_required' => false,
            'order' => 1,
            'is_active' => false, // Disabled - not needed in reorder
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Question 3: Comprehensive Medical Conditions
        $medicalConditionsId = DB::table('consultation_questions')->insertGetId([
            'step' => 5,
            'question' => 'Please read this list carefully. Have you ever been diagnosed with, or experienced, any of these conditions?',
            'description' => 'Please choose which conditions you\'ve been diagnosed with, or experienced',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $medicalConditionsId, 'option_text' => 'Type 2 diabetes', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Pre-diabetes', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'High blood pressure', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'High cholesterol', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Heart disease', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Stroke or TIA', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Thyroid disorders', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Kidney disease', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Liver disease', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Pancreatitis', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Gallbladder disease', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'Eating disorders', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicalConditionsId, 'option_text' => 'None of the above', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 3.1: Mental Health Conditions Follow-up (conditional)
        $mentalHealthId = DB::table('consultation_questions')->insertGetId([
            'step' => 6,
            'question' => 'Which mental health condition(s) have you experienced? Please select all that apply from the list below.',
            'description' => '',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $mentalHealthId, 'option_text' => 'Depression', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'Anxiety', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'Bipolar disorder', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'Schizophrenia', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'OCD (Obsessive Compulsive Disorder)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'PTSD (Post-Traumatic Stress Disorder)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'Eating disorder (anorexia, bulimia, binge eating)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'Other mental health condition', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthId, 'option_text' => 'I prefer not to say', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 3.2: Weight Loss Surgery
        $surgeryId = DB::table('consultation_questions')->insertGetId([
            'step' => 7,
            'question' => 'Have you had surgery to remove your stomach or parts of your digestive system?',
            'description' => 'This includes weight loss surgery like gastric bypass, gastric sleeve, or gastric band.',
            'type' => 'radio',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $surgeryId, 'option_text' => 'Yes, gastric bypass', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $surgeryId, 'option_text' => 'Yes, gastric sleeve', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $surgeryId, 'option_text' => 'Yes, gastric band', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $surgeryId, 'option_text' => 'Yes, other stomach surgery', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $surgeryId, 'option_text' => 'No, I have not had any stomach surgery', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 6: Pregnancy Status (Female only)
        $pregnancyId = DB::table('consultation_questions')->insertGetId([
            'step' => 8,
            'question' => 'Are you pregnant, breastfeeding, or trying to conceive?',
            'description' => 'Please note that our treatment programme is not suitable for use while breastfeeding, pregnant, or currently trying to conceive.',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $pregnancyId, 'option_text' => 'Pregnant', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $pregnancyId, 'option_text' => 'Breastfeeding', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $pregnancyId, 'option_text' => 'Actively trying for a baby', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $pregnancyId, 'option_text' => 'Planning to conceive in the next 3 months', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $pregnancyId, 'option_text' => 'None of the above', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 6.1: Pregnancy Understanding (conditional, female only)
        $pregnancyUnderstandingId = DB::table('consultation_questions')->insertGetId([
            'step' => 9,
            'question' => 'Pregnancy, breastfeeding and contraception. Please be aware:',
            'description' => 'These medications are not suitable in pregnancy, breastfeeding or if you are trying to conceive. If you are sexually active and have not reached menopause, effective contraception is required at all times when taking weight loss medicines. You must contact us and stop treatment immediately if you become pregnant or think you might be.',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $pregnancyUnderstandingId, 'option_text' => 'I understand', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $pregnancyUnderstandingId, 'option_text' => 'I don\'t wish to continue', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 7: Severe Conditions
        $severeConditionsId = DB::table('consultation_questions')->insertGetId([
            'step' => 10,
            'question' => 'Have you been diagnosed with any of these conditions?',
            'description' => 'Select all that apply',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $severeConditionsId, 'option_text' => 'Severe liver disease (cirrhosis)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $severeConditionsId, 'option_text' => 'Pancreatitis', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $severeConditionsId, 'option_text' => 'None of the above', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 8: Weight-Related Conditions
        $weightConditionsId = DB::table('consultation_questions')->insertGetId([
            'step' => 11,
            'question' => 'Have you ever been diagnosed with any of the following conditions related to your weight?',
            'description' => 'Choose all that apply. You will be asked for evidence of your condition during your consultation if this is required to be able to treat you.',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $weightConditionsId, 'option_text' => 'Pre-diabetes', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Type 2 diabetes', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Fatty liver', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'High blood pressure', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'High cholesterol or high triglycerides', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Atrial fibrillation (AF)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Asthma', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Chronic obstructive pulmonary Disease (COPD)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Obstructive sleep apnoea', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Acid reflux', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Knee or hip arthritis', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Chronic back pain', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Depression', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Polycystic ovary syndrome (PCOS)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Endometriosis', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Blood clots in veins', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Stroke or TIA (mini-stroke)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Heart disease, including angina or a heart attack', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'Peripheral arterial/vascular disease', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $weightConditionsId, 'option_text' => 'I don\'t have any of these', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 8.1: Depression Mental Health Check (conditional)
        $depressionCheckId = DB::table('consultation_questions')->insertGetId([
            'step' => 12,
            'question' => 'Depression & Mental Health: Do you consider your mental health to be stable and do you have access to any mental health support that you need?',
            'description' => 'Weight loss medicines are not associated with worsening mental health, but it\'s important that your mental health is stable and you have access to support if you need it.',
            'type' => 'radio',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $depressionCheckId, 'option_text' => 'Yes', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $depressionCheckId, 'option_text' => 'No', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 8.2: Mental Health Agreement (conditional)
        $mentalHealthAgreementId = DB::table('consultation_questions')->insertGetId([
            'step' => 13,
            'question' => 'Mental Health: Please read our medical guidance below and confirm that you agree.',
            'description' => 'You have indicated that your mental health is stable. You must inform your GP or mental health specialist if anything changes, and notify us as well.',
            'type' => 'radio',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $mentalHealthAgreementId, 'option_text' => 'I agree', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $mentalHealthAgreementId, 'option_text' => 'I don\'t agree', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 9: Thyroid Cancer Family History
        $thyroidId = DB::table('consultation_questions')->insertGetId([
            'step' => 14,
            'question' => 'Have any of your first-degree relatives ever been diagnosed with thyroid cancer?',
            'description' => 'A first-degree relative means a parent, a child, or a full sibling',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $thyroidId, 'option_text' => 'Parent', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $thyroidId, 'option_text' => 'Child', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $thyroidId, 'option_text' => 'Full sibling', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $thyroidId, 'option_text' => 'None of the above', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 15: Eating Behaviors
        $eatingBehaviorsId = DB::table('consultation_questions')->insertGetId([
            'step' => 15,
            'question' => 'About your eating behaviours: In the last 3 months, have you regularly experienced episodes of binge eating and responded by doing any of the following?',
            'description' => 'Regularly means at least once a week. Select all that apply.',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $eatingBehaviorsId, 'option_text' => 'After binge eating, I have been vomiting', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $eatingBehaviorsId, 'option_text' => 'After binge eating, I have been taking laxatives or water tablets', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $eatingBehaviorsId, 'option_text' => 'After binge eating, I have been fasting for extended periods', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $eatingBehaviorsId, 'option_text' => 'After binge eating, I have been exercising excessively (more than 2 hours per day)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $eatingBehaviorsId, 'option_text' => 'No, this hasn\'t happened', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 16: Other Medical Conditions Check
        $otherConditionsCheckId = DB::table('consultation_questions')->insertGetId([
            'step' => 16,
            'question' => 'Do you have any other medical conditions you have not yet told us about?',
            'description' => '',
            'type' => 'radio',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $otherConditionsCheckId, 'option_text' => 'Yes', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $otherConditionsCheckId, 'option_text' => 'No', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 16.1: Other Medical Conditions Details (conditional)
        DB::table('consultation_questions')->insertGetId([
            'step' => 17,
            'question' => 'Please share more information about any other medical condition(s) you have.',
            'description' => '',
            'type' => 'textarea',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Question 10: Additional Conditions
        DB::table('consultation_questions')->insertGetId([
            'step' => 18,
            'question' => 'Do you have any other conditions your practitioner should be aware of?',
            'description' => 'Write any additional medical conditions or concerns',
            'type' => 'textarea',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Question 11: Current Medications
        $medicationsId = DB::table('consultation_questions')->insertGetId([
            'step' => 19,
            'question' => 'Are you taking any of the following medicines?',
            'description' => 'Choose all that apply',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $medicationsId, 'option_text' => 'Insulin (e.g. Novorapid, Actrapid)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Sulfonylureas (e.g. gliclazide, glimepiride)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Lithium tablets or capsules', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Digoxin', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Warfarin', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Methotrexate (only tablets - do not include injection)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Ciclosporin', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Carbamazepine', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Phenytoin', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Levothyroxine', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Hormone Replacement Therapy (e.g. HRT, Femoston, Evorel)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'Antidepressants', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationsId, 'option_text' => 'No, I\'m not taking any of the above medications', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 12: Previous Weight Loss Medications
        $prevWeightMedsId = DB::table('consultation_questions')->insertGetId([
            'step' => 20,
            'question' => 'Have you ever taken the following weight loss medications?',
            'description' => 'This may impact your starting dose.',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $prevWeightMedsId, 'option_text' => 'Wegovy / Ozempic (Semaglutide)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $prevWeightMedsId, 'option_text' => 'Mounjaro (Tirzepatide)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $prevWeightMedsId, 'option_text' => 'Saxenda / Victoza (Liraglutide)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $prevWeightMedsId, 'option_text' => 'I have never taken any of these medications before', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 13: Allergies
        $allergiesId = DB::table('consultation_questions')->insertGetId([
            'step' => 21,
            'question' => 'Do you have any of the following allergies?',
            'description' => 'Choose all that apply.',
            'type' => 'checkbox',
            'is_required' => false,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $allergiesId, 'option_text' => 'Semaglutide (Wegovy®, Ozempic®)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'Propylene glycol', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'Phenol', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'Hydrochloric acid', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'Sodium hydroxide', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'Benzyl alcohol', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'Glycerol (Glycerine)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $allergiesId, 'option_text' => 'I don\'t have any of these allergies', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Question 14: Medication Preference
        $medicationPrefId = DB::table('consultation_questions')->insertGetId([
            'step' => 22,
            'question' => 'Do you have a medication preference?',
            'description' => 'Your preference will be taken into account by your prescriber during your consultation.',
            'type' => 'radio',
            'is_required' => true,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('consultation_question_options')->insert([
            ['question_id' => $medicationPrefId, 'option_text' => 'Mounjaro (Tirzepatide)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationPrefId, 'option_text' => 'Wegovy/Ozempic (Semaglutide)', 'created_at' => now(), 'updated_at' => now()],
            ['question_id' => $medicationPrefId, 'option_text' => 'Not Sure', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✓ All consultation questions and options have been seeded successfully!');
    }
}
