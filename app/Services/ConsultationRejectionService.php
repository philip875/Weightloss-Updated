<?php

namespace App\Services;

use App\Models\ConsultationUserAnswer;

class ConsultationRejectionService
{
    /**
     * Auto-rejection rules for consultation answers
     * Returns: 'auto_reject' (red), 'proposed_reject' (yellow), or 'approved' (green)
     */
    public function evaluateAnswer($questionId, $answerData, $questionType)
    {
        switch ($questionId) {
            case 1: // Gender
                return 'approved';

            case 2: // Medical history intro (info type)
                return 'approved';

            case 3: // Comprehensive medical conditions
                return $this->evaluateComprehensiveMedicalConditions($answerData);

            case 3.1: // Mental health conditions
            case '3.1':
                return $this->evaluateMentalHealthConditions($answerData);

            case 3.2: // Weight loss surgery
            case '3.2':
                return $this->evaluateWeightLossSurgery($answerData);

            case 4: // Date of birth
                return $this->evaluateAge($answerData);

            case 5: // Ethnic background
                return 'approved';

            case 6: // Pregnancy/Breastfeeding
                return $this->evaluatePregnancyStatus($answerData);

            case 6.1: // Contraception acknowledgment
            case '6.1':
                return $this->evaluateContraceptionAcknowledgment($answerData);

            case 7: // Severe conditions (cirrhosis, pancreatitis)
                return $this->evaluateSevereConditions($answerData);

            case 8: // Weight-related conditions
                return $this->evaluateWeightConditions($answerData);

            case 8.1: // Mental health stability
            case '8.1':
                return $this->evaluateMentalHealthStability($answerData);

            case 8.2: // Mental health agreement
            case '8.2':
                return $this->evaluateMentalHealthAgreement($answerData);

            case 9: // Thyroid cancer family history
                return $this->evaluateThyroidHistory($answerData);

            case 10: // Other conditions
                return $this->evaluateOtherConditions($answerData);

            case 11: // Current medications
                return $this->evaluateCurrentMedications($answerData);

            case 11.1: // Antidepressants reason
            case '11.1':
                return 'proposed_reject';

            case 11.2: // Mental health from medications
            case '11.2':
                return $this->evaluateMentalHealthStability($answerData);

            case 11.3: // Mental health agreement from meds
            case '11.3':
                return $this->evaluateMentalHealthAgreement($answerData);

            case 11.4: // Additional monitoring
            case '11.4':
                return $this->evaluateMonitoringAgreement($answerData);

            case 11.5: // HRT advice
            case '11.5':
                return $this->evaluateHRTAcknowledgment($answerData);

            case 12: // Previous weight loss medications
                return $this->evaluatePreviousMedications($answerData);

            case 13: // Allergies
                return $this->evaluateAllergies($answerData);

            case 14: // Medication preference
                return 'approved';

            case 15: // Eating behaviors
                return $this->evaluateEatingBehaviors($answerData);

            case 16: // Other medical conditions
                return $this->evaluateOtherMedicalConditions($answerData);

            case 16.1: // Details on other conditions
            case '16.1':
                return 'proposed_reject';

            default:
                return 'approved';
        }
    }

    /**
     * Evaluate age-based rejection
     */
    private function evaluateAge($answerData)
    {
        if (!isset($answerData['value'])) {
            return 'proposed_reject';
        }

        try {
            $dob = \Carbon\Carbon::createFromFormat('d/m/Y', $answerData['value']);
            $age = $dob->age;

            if ($age < 18) {
                return 'auto_reject'; // Under 18 - immediate rejection
            } elseif ($age > 80) {
                return 'proposed_reject'; // Over 80 - needs review
            }

            return 'approved';
        } catch (\Exception $e) {
            return 'proposed_reject'; // Invalid date format
        }
    }

    /**
     * Evaluate pregnancy status
     */
    private function evaluatePregnancyStatus($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        $pregnancyOptions = [
            'Pregnant',
            'Breastfeeding',
            'Actively trying for a baby',
            'Planning to conceive in the next 3 months'
        ];

        if (in_array($answerData['option_text'], $pregnancyOptions)) {
            return 'auto_reject'; // Immediate rejection for pregnancy/breastfeeding
        }

        return 'approved';
    }

    /**
     * Evaluate severe medical conditions
     */
    private function evaluateSevereConditions($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        $severeConditions = [
            'Severe liver disease (cirrhosis)',
            'Pancreatitis'
        ];

        foreach ($answerData['selected_options'] as $option) {
            if (in_array($option['option_text'], $severeConditions)) {
                return 'auto_reject'; // Immediate rejection for severe conditions
            }
        }

        return 'approved';
    }

    /**
     * Evaluate weight-related conditions
     */
    private function evaluateWeightConditions($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        $highRiskConditions = [
            'Stroke or TIA (mini-stroke)',
            'Heart disease, including angina or a heart attack',
            'Peripheral arterial/vascular disease'
        ];

        $moderateRiskConditions = [
            'Type 2 diabetes',
            'High blood pressure',
            'High cholesterol or high triglycerides',
            'Atrial fibrillation (AF)',
            'Obstructive sleep apnoea'
        ];

        foreach ($answerData['selected_options'] as $option) {
            if (in_array($option['option_text'], $highRiskConditions)) {
                return 'auto_reject'; // Immediate rejection for high-risk conditions
            }
            if (in_array($option['option_text'], $moderateRiskConditions)) {
                return 'proposed_reject'; // Needs review for moderate-risk conditions
            }
        }

        return 'approved';
    }

    /**
     * Evaluate thyroid cancer family history
     */
    private function evaluateThyroidHistory($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        // AUTO-REJECT if ANY family member has thyroid cancer
        $familyHistory = ['Child', 'Parent', 'Full sibling'];
        if (in_array($answerData['option_text'], $familyHistory)) {
            return 'auto_reject'; // Any first-degree relative with thyroid cancer = auto-reject
        }

        return 'approved';
    }

    /**
     * Evaluate other medical conditions
     */
    private function evaluateOtherConditions($answerData)
    {
        if (!isset($answerData['value']) || empty(trim($answerData['value']))) {
            return 'approved';
        }

        $text = strtolower($answerData['value']);
        
        // Keywords that suggest high-risk conditions
        $highRiskKeywords = [
            'cancer', 'tumor', 'malignancy', 'chemotherapy', 'radiation',
            'heart attack', 'stroke', 'seizure', 'epilepsy', 'kidney failure',
            'liver failure', 'cirrhosis', 'pancreatitis'
        ];

        foreach ($highRiskKeywords as $keyword) {
            if (strpos($text, $keyword) !== false) {
                return 'auto_reject';
            }
        }

        // Keywords that suggest moderate-risk conditions
        $moderateRiskKeywords = [
            'diabetes', 'hypertension', 'high blood pressure', 'cholesterol',
            'sleep apnea', 'depression', 'anxiety', 'thyroid'
        ];

        foreach ($moderateRiskKeywords as $keyword) {
            if (strpos($text, $keyword) !== false) {
                return 'proposed_reject';
            }
        }

        return 'approved';
    }

    /**
     * Evaluate current medications
     */
    private function evaluateCurrentMedications($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        $contraindicatedMedications = [
            'Insulin (e.g. Novorapid, Actrapid, Lantus, Humalog)',
            'Dulaglutide (Trulicity), semaglutide (Ozempic, Wegovy, Rybelsus)',
            'Sulfonylureas (e.g. gliclazide, glipizide, glimepiride, tolbutamide)',
            'Lithium tablets or capsules',
            'Digoxin',
            'Warfarin',
            'Methotrexate (only tablets - do not tick for injections)',
            'Ciclosporin',
            'Carbamazepine',
            'Phenytoin'
        ];

        foreach ($answerData['selected_options'] as $option) {
            if (in_array($option['option_text'], $contraindicatedMedications)) {
                return 'auto_reject'; // Immediate rejection for contraindicated medications
            }
        }

        return 'approved';
    }

    /**
     * Evaluate previous weight loss medications
     */
    private function evaluatePreviousMedications($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        $previousMedications = [
            'Wegovy / Ozempic (Semaglutide)',
            'Mounjaro (Tirzepatide)',
            'Saxenda / Victoza (Liraglutide)'
        ];

        if (in_array($answerData['option_text'], $previousMedications)) {
            return 'proposed_reject'; // Needs review for previous weight loss medications
        }

        return 'approved';
    }

    /**
     * Evaluate allergies
     */
    private function evaluateAllergies($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        // ALL allergies are AUTO-REJECT (except "I don't have any")
        $noAllergiesOption = "I don't have any of these allergies";

        foreach ($answerData['selected_options'] as $option) {
            // If they selected anything OTHER than "I don't have any", it's auto-reject
            if ($option['option_text'] !== $noAllergiesOption) {
                return 'auto_reject'; // ANY allergy is immediate rejection
            }
        }

        return 'approved';
    }

    /**
     * Get overall consultation status
     */
    public function getOverallStatus($answers)
    {
        $hasAutoReject = false;
        $hasProposedReject = false;

        foreach ($answers as $answer) {
            $status = $this->evaluateAnswer(
                $answer->question_id,
                $answer->answer_data,
                $answer->question_type
            );

            if ($status === 'auto_reject') {
                $hasAutoReject = true;
            } elseif ($status === 'proposed_reject') {
                $hasProposedReject = true;
            }
        }

        if ($hasAutoReject) {
            return 'auto_reject';
        } elseif ($hasProposedReject) {
            return 'proposed_reject';
        }

        return 'approved';
    }

    /**
     * Get rejection reason for an answer
     */
    public function getRejectionReason($questionId, $answerData, $questionType)
    {
        $status = $this->evaluateAnswer($questionId, $answerData, $questionType);

        switch ($status) {
            case 'auto_reject':
                return $this->getAutoRejectReason($questionId, $answerData);
            case 'proposed_reject':
                return $this->getProposedRejectReason($questionId, $answerData);
            default:
                return null;
        }
    }

    /**
     * Get auto-rejection reason
     */
    private function getAutoRejectReason($questionId, $answerData)
    {
        switch ($questionId) {
            case 3: // Comprehensive medical conditions
                return 'Patient has high-risk medical conditions (thyroid cancer, type 1 diabetes, or eating disorder)';
            case 3.1:
            case '3.1': // Mental health conditions
                return 'Patient has severe mental health conditions (schizophrenia, bipolar, or eating disorder)';
            case 4: // Age
                return 'Patient is under 18 years of age';
            case 6: // Pregnancy
                return 'Patient is pregnant, breastfeeding, or planning to conceive';
            case 6.1:
            case '6.1': // Contraception
                return 'Patient declined contraception requirements';
            case 7: // Severe conditions
                return 'Patient has severe liver disease or pancreatitis';
            case 8: // Weight conditions
                return 'Patient has high-risk cardiovascular conditions';
            case 9: // Thyroid cancer in child
                return 'Patient\'s child has thyroid cancer - high genetic risk';
            case 10: // Other conditions
                return 'Patient has high-risk medical conditions';
            case 11: // Medications
                return 'Patient is taking contraindicated medications';
            case 13: // Allergies
                return 'Patient has allergies to treatment components';
            case 15: // Eating behaviors
                return 'Patient has severe eating disorder behaviors (purging)';
            default:
                return 'Auto-rejection criteria met';
        }
    }

    /**
     * Get proposed rejection reason
     */
    private function getProposedRejectReason($questionId, $answerData)
    {
        switch ($questionId) {
            case 3: // Comprehensive medical conditions
                return 'Patient has conditions requiring medical review';
            case 3.1:
            case '3.1': // Mental health conditions
                return 'Patient has mental health conditions - requires review';
            case 3.2:
            case '3.2': // Weight loss surgery
                return 'Patient has had weight loss surgery - requires review';
            case 4: // Age
                return 'Patient is over 80 years of age - requires review';
            case 6.1:
            case '6.1': // Contraception
                return 'Patient declined contraception requirements';
            case 8: // Weight conditions
                return 'Patient has moderate-risk conditions - requires review';
            case 8.1:
            case '8.1': // Mental health stability
                return 'Patient mental health requires review';
            case 8.2:
            case '8.2': // Mental health agreement
                return 'Patient did not agree to mental health monitoring';
            case 9: // Thyroid history
                return 'Family history of thyroid cancer - requires review';
            case 10: // Other conditions
                return 'Patient has moderate-risk conditions - requires review';
            case 11: // Medications
                return 'Patient is taking medications that may interact - requires review';
            case 11.1:
            case '11.1': // Antidepressants
                return 'Antidepressant use requires review';
            case 11.2:
            case '11.2': // Mental health from meds
                return 'Patient mental health requires review';
            case 11.3:
            case '11.3': // Mental health agreement
                return 'Patient did not agree to mental health monitoring';
            case 11.4:
            case '11.4': // Monitoring agreement
                return 'Patient declined additional monitoring requirements';
            case 11.5:
            case '11.5': // HRT
                return 'HRT use requires discussion with prescriber';
            case 12: // Previous medications
                return 'Patient has previous weight loss medication experience - requires review';
            case 15: // Eating behaviors
                return 'Patient has eating disorder behaviors - requires review';
            case 16: // Other medical conditions
                return 'Patient has other medical conditions - requires review';
            case 16.1:
            case '16.1': // Details on other conditions
                return 'Additional medical conditions require review';
            default:
                return 'Requires prescriber review';
        }
    }

    /**
     * Evaluate comprehensive medical conditions (Q3) - NEW
     */
    private function evaluateComprehensiveMedicalConditions($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        // Auto-reject conditions (RED)
        $autoRejectConditions = [
            'Thyroid cancer',
            'Type 1 diabetes',
            'Anorexia or Bulimia'
        ];

        // Proposed reject conditions (YELLOW)
        $proposedRejectConditions = [
            'A mental health condition',
            'Gallstones',
            'Inflammatory bowel disease, including Crohn\'s or ulcerative colitis',
            'Chronic kidney disease with reduced function (eGFR less than 30ml/min)',
            'Fast heart rate (tachycardia)',
            'Diabetic retinopathy',
            'Heart failure with shortness of breath at rest',
            'Severe liver disease (cirrhosis)',
            'Multiple endocrine neoplasia type 2 (MEN 2)',
            'Weight-loss related surgery in the last 12 months',
            'Pancreatitis',
            'Gastroparesis',
            'Bowel obstruction or ileus'
        ];

        foreach ($answerData['selected_options'] as $option) {
            if (in_array($option['option_text'], $autoRejectConditions)) {
                return 'auto_reject';
            }
            if (in_array($option['option_text'], $proposedRejectConditions)) {
                return 'proposed_reject';
            }
        }

        return 'approved';
    }

    /**
     * Evaluate mental health conditions (Q3.1) - NEW
     */
    private function evaluateMentalHealthConditions($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        // Auto-reject conditions (RED)
        $autoRejectConditions = [
            'Schizophrenia',
            'Bipolar disorder',
            'Eating disorder (anorexia, bulimia, binge eating)'
        ];

        // Proposed reject conditions (YELLOW)
        $proposedRejectConditions = [
            'Depression',
            'Anxiety',
            'OCD (Obsessive Compulsive Disorder)',
            'PTSD (Post-Traumatic Stress Disorder)',
            'Other mental health condition'
        ];

        foreach ($answerData['selected_options'] as $option) {
            if (in_array($option['option_text'], $autoRejectConditions)) {
                return 'auto_reject';
            }
            if (in_array($option['option_text'], $proposedRejectConditions)) {
                return 'proposed_reject';
            }
        }

        return 'approved';
    }

    /**
     * Evaluate weight loss surgery (Q3.2) - NEW
     */
    private function evaluateWeightLossSurgery($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if (strpos($answerData['option_text'], 'Yes') !== false) {
            return 'proposed_reject'; // Any surgery needs review
        }

        return 'approved';
    }

    /**
     * Evaluate contraception acknowledgment (Q6.1) - NEW
     */
    private function evaluateContraceptionAcknowledgment($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if ($answerData['option_text'] === "I don't wish to continue") {
            return 'auto_reject';
        }

        return 'approved';
    }

    /**
     * Evaluate mental health stability (Q8.1, Q11.2) - NEW
     */
    private function evaluateMentalHealthStability($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if ($answerData['option_text'] === 'No') {
            return 'proposed_reject'; // Unstable mental health
        }

        return 'approved';
    }

    /**
     * Evaluate mental health agreement (Q8.2, Q11.3) - NEW
     */
    private function evaluateMentalHealthAgreement($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if ($answerData['option_text'] === "I don't agree") {
            return 'proposed_reject';
        }

        return 'approved';
    }

    /**
     * Evaluate monitoring agreement (Q11.4) - NEW
     */
    private function evaluateMonitoringAgreement($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if ($answerData['option_text'] === "I don't agree") {
            return 'proposed_reject';
        }

        return 'approved';
    }

    /**
     * Evaluate HRT acknowledgment (Q11.5) - NEW
     */
    private function evaluateHRTAcknowledgment($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if ($answerData['option_text'] === "I'd like to discuss this further") {
            return 'proposed_reject';
        }

        return 'approved';
    }

    /**
     * Evaluate eating behaviors (Q15) - NEW
     */
    private function evaluateEatingBehaviors($answerData)
    {
        if (!isset($answerData['selected_options'])) {
            return 'proposed_reject';
        }

        // Auto-reject behaviors (RED)
        $autoRejectBehaviors = [
            'After binge eating, I have been vomiting'
        ];

        // Proposed reject behaviors (YELLOW)
        $proposedRejectBehaviors = [
            'After binge eating, I have been taking laxatives or water tablets',
            'After binge eating, I have been fasting for extended periods',
            'After binge eating, I have been exercising excessively (more than 2 hours per day)'
        ];

        foreach ($answerData['selected_options'] as $option) {
            if (in_array($option['option_text'], $autoRejectBehaviors)) {
                return 'auto_reject';
            }
            if (in_array($option['option_text'], $proposedRejectBehaviors)) {
                return 'proposed_reject';
            }
        }

        return 'approved';
    }

    /**
     * Evaluate other medical conditions (Q16) - NEW
     */
    private function evaluateOtherMedicalConditions($answerData)
    {
        if (!isset($answerData['option_text'])) {
            return 'proposed_reject';
        }

        if ($answerData['option_text'] === 'Yes') {
            return 'proposed_reject';
        }

        return 'approved';
    }
}