<style>
/* Enhanced Doctor Patient Sidebar Styles */
.sidebar {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 12px;
    padding: 1rem;
    box-shadow: 0 4px 20px rgba(69, 169, 182, 0.1);
    border: 1px solid rgba(69, 169, 182, 0.1);
    max-width: 100%;
    overflow: hidden;
    box-sizing: border-box;
}

.patient-info {
    background: white;
    border-radius: 12px;
    padding: 1rem;
    box-shadow: 0 2px 10px rgba(69, 169, 182, 0.08);
    border: 1px solid rgba(69, 169, 182, 0.1);
    margin-bottom: 1rem;
    max-width: 100%;
    overflow: hidden;
    box-sizing: border-box;
}

.patient-info h5 {
    color: #45A9B6;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.patient-info .text-muted {
    color: #666 !important;
    font-size: 0.9rem;
}

.patient-info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(69, 169, 182, 0.1);
    min-height: 50px;
}

.patient-info-item:last-child {
    border-bottom: none;
}

.info-label {
    color: #666;
    font-size: 0.9rem;
    font-weight: 500;
}

.info-value {
    color: #45A9B6;
    font-weight: 600;
    font-size: 0.9rem;
}

.badge {
    background-color: #45A9B6 !important;
    color: white !important;
}

.accordion-item {
    border: none;
    margin-bottom: 0.75rem;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(69, 169, 182, 0.05);
}

.accordion-button {
    background: linear-gradient(135deg, #45A9B6 0%, #45A9B6 100%);
    color: white;
    border: none;
    padding: 1rem 1.25rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.accordion-button:hover {
    background: linear-gradient(135deg, #45A9B6 0%, #45A9B6 100%);
    color: white;
    opacity: 0.9;
}

.accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #45A9B6 0%, #45A9B6 100%);
    color: white;
}

.accordion-body {
    background: white;
    padding: 1.25rem;
    border-top: 1px solid rgba(69, 169, 182, 0.1);
}

.btn-outline-primary {
    border-color: #45A9B6;
    color: #45A9B6;
}

.btn-outline-primary:hover {
    background-color: #45A9B6;
    border-color: #45A9B6;
    color: white;
}

.media-item {
    transition: all 0.3s ease;
    border: 1px solid rgba(69, 169, 182, 0.1) !important;
}

.media-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6 !important;
}

.no-data-message {
    text-align: center;
    padding: 2rem;
    color: #666;
}

.no-data-message i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    color: #45A9B6;
}

.order-item {
    transition: all 0.3s ease;
    border: 1px solid rgba(69, 169, 182, 0.1);
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 0.75rem;
    min-height: 60px;
}

.order-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
}

.btn-primary {
    background-color: #45A9B6;
    border-color: #45A9B6;
}

.btn-primary:hover {
    background-color: #45A9B6;
    border-color: #45A9B6;
    opacity: 0.9;
}

/* Enhanced Patient Card Styles */
.patient-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(69, 169, 182, 0.08);
    border: 1px solid rgba(69, 169, 182, 0.1);
    margin-bottom: 1.5rem;
}

.patient-header {
    margin-bottom: 1.5rem;
}

.patient-avatar-section {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.patient-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #45A9B6;
    box-shadow: 0 4px 8px rgba(69, 169, 182, 0.2);
    flex-shrink: 0;
}

.patient-details {
    flex: 1;
}

.patient-name {
    color: #45A9B6;
    font-weight: 600;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.patient-id {
    color: #666;
    font-size: 0.9rem;
}

.health-stats-section {
    background: linear-gradient(135deg, rgba(69, 169, 182, 0.02) 0%, rgba(69, 169, 182, 0.05) 100%);
    border-radius: 8px;
    padding: 1rem;
    border-left: 4px solid #45A9B6;
}

.stats-grid {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.stat-item {
    background: white;
    border-radius: 6px;
    padding: 0.5rem;
    border: 1px solid rgba(69, 169, 182, 0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    min-height: 45px;
    width: 100%;
    box-sizing: border-box;
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
}

.stat-icon {
    width: 24px;
    height: 24px;
    background: #45A9B6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    flex-shrink: 0;
}

.stat-content {
    flex: 1;
}

.stat-label {
    color: #666;
    font-size: 0.7rem;
    margin-bottom: 0.1rem;
    line-height: 1.1;
}

.stat-value {
    color: #45A9B6;
    font-weight: 600;
    font-size: 0.75rem;
    line-height: 1.1;
}

.eligibility-badge {
    padding: 1px 6px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: 500;
}

.eligibility-badge.eligible {
    background-color: #45A9B6;
    color: white;
}

.eligibility-badge.pending {
    background-color: #ffc107;
    color: #45A9B6;
}

/* Order List Scroll Styles */
.order-list-container {
    padding: 0 !important;
}

.order-list-scroll {
    max-height: 300px;
    overflow-y: auto;
    padding: 1rem;
    scrollbar-width: thin;
    scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
}

.order-list-scroll::-webkit-scrollbar {
    width: 6px;
}

.order-list-scroll::-webkit-scrollbar-track {
    background: rgba(69, 169, 182, 0.1);
    border-radius: 3px;
}

.order-list-scroll::-webkit-scrollbar-thumb {
    background: #45A9B6;
    border-radius: 3px;
}

.order-list-scroll::-webkit-scrollbar-thumb:hover {
    background: #45A9B6;
    opacity: 0.9;
}

.order-item {
    padding: 0.75rem;
    margin-bottom: 0.5rem;
    border: 1px solid rgba(69, 169, 182, 0.1);
    border-radius: 8px;
    transition: all 0.3s ease;
    background: white;
}

.order-item:hover {
    box-shadow: 0 2px 8px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
    transform: translateY(-1px);
}

.order-item:last-child {
    margin-bottom: 0;
}

/* Patient Summary Section Styles */
.summary-section {
    background: white;
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid rgba(69, 169, 182, 0.1);
    transition: all 0.3s ease;
}

.summary-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(69, 169, 182, 0.15);
    border-color: #45A9B6;
}

.summary-item {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.summary-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.summary-icon {
    width: 32px;
    height: 32px;
    background: #45A9B6;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.summary-title {
    color: #45A9B6;
    font-weight: 600;
    font-size: 0.95rem;
}

.summary-content {
    padding-left: 2.5rem;
}

.medication-list, .condition-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.medication-tag, .condition-tag {
    background: linear-gradient(135deg, rgba(69, 169, 182, 0.1), rgba(69, 169, 182, 0.05));
    color: #45A9B6;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
    border: 1px solid rgba(69, 169, 182, 0.2);
    transition: all 0.3s ease;
}

.medication-tag:hover, .condition-tag:hover {
    background: #45A9B6;
    color: white;
    transform: translateY(-1px);
}

.bmi-progression {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.bmi-comparison {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.bmi-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
}

.bmi-label {
    color: #666;
    font-size: 0.8rem;
    margin-bottom: 0.25rem;
    font-weight: 500;
}

.bmi-value {
    font-size: 1.2rem;
    font-weight: 700;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    min-width: 60px;
    text-align: center;
}

.bmi-value.starting {
    background: rgba(69, 169, 182, 0.1);
    color: #45A9B6;
    border: 1px solid rgba(69, 169, 182, 0.2);
}

.bmi-value.current.improved {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border: 1px solid rgba(40, 167, 69, 0.2);
}

.bmi-value.current.increased {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
    border: 1px solid rgba(220, 53, 69, 0.2);
}

.bmi-value.current.same {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
    border: 1px solid rgba(108, 117, 125, 0.2);
}

.bmi-arrow {
    color: #45A9B6;
    font-size: 1rem;
    flex-shrink: 0;
}

.bmi-change {
    text-align: center;
    padding-top: 0.5rem;
    border-top: 1px solid rgba(69, 169, 182, 0.1);
}

.bmi-change-value {
    font-weight: 600;
    font-size: 0.9rem;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
}

.bmi-change-value.decrease {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.bmi-change-value.increase {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.bmi-change-value.same {
    background: rgba(108, 117, 125, 0.1);
    color: #6c757d;
}

.no-data-text {
    color: #666;
    font-style: italic;
    font-size: 0.9rem;
    text-align: center;
    padding: 0.5rem;
}

/* Sidebar Scroll Container Styles */
.sidebar-scroll-container {
    max-height: calc(100vh - 120px); /* Adjust based on your header height */
    overflow-y: auto;
    overflow-x: hidden;
    padding-right: 8px; /* Space for scrollbar */
    scrollbar-width: thin;
    scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
}

.sidebar-scroll-container::-webkit-scrollbar {
    width: 6px;
}

.sidebar-scroll-container::-webkit-scrollbar-track {
    background: rgba(69, 169, 182, 0.1);
    border-radius: 3px;
}

.sidebar-scroll-container::-webkit-scrollbar-thumb {
    background: #45A9B6;
    border-radius: 3px;
    transition: background 0.3s ease;
}

.sidebar-scroll-container::-webkit-scrollbar-thumb:hover {
    background: #3a8a96;
}

/* Smooth scrolling */
.sidebar-scroll-container {
    scroll-behavior: smooth;
}

/* Custom scrollbar for Firefox */
@supports (scrollbar-width: thin) {
    .sidebar-scroll-container {
        scrollbar-width: thin;
        scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
    }
}

/* Timeline Styles */
.timeline-item {
    transition: all 0.3s ease;
}

.timeline-item:hover {
    border-left-color: #45A9B6 !important;
}

.timeline-marker {
    box-shadow: 0 0 0 3px rgba(69, 169, 182, 0.1);
    transition: all 0.3s ease;
}

.timeline-item:hover .timeline-marker {
    transform: scale(1.2);
    box-shadow: 0 0 0 5px rgba(69, 169, 182, 0.2);
}

/* Horizontal Scroll Containers */
.verification-scroll-container,
.body-photos-scroll-container {
    scrollbar-width: thin;
    scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
}

.verification-scroll-container::-webkit-scrollbar,
.body-photos-scroll-container::-webkit-scrollbar {
    height: 6px;
}

.verification-scroll-container::-webkit-scrollbar-track,
.body-photos-scroll-container::-webkit-scrollbar-track {
    background: rgba(69, 169, 182, 0.1);
    border-radius: 3px;
}

.verification-scroll-container::-webkit-scrollbar-thumb,
.body-photos-scroll-container::-webkit-scrollbar-thumb {
    background: #45A9B6;
    border-radius: 3px;
}

.verification-scroll-container::-webkit-scrollbar-thumb:hover,
.body-photos-scroll-container::-webkit-scrollbar-thumb:hover {
    background: #3a8a96;
}

/* Media Card Hover Effects */
.verification-card .media-item,
.body-photo-card .media-item {
    transition: all 0.3s ease;
}

.verification-card .media-item:hover,
.body-photo-card .media-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(69, 169, 182, 0.25) !important;
    border-color: #45A9B6 !important;
}

.verification-card img,
.body-photo-card img {
    transition: all 0.3s ease;
}

.verification-card img:hover,
.body-photo-card img:hover {
    transform: scale(1.05);
}

/* BMI Tracking Chart Styles */
.bmi-tracking {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #e9ecef;
}

.bmi-tracking-title {
    font-size: 0.7rem;
    font-weight: 600;
    color: #45A9B6;
    margin-bottom: 0.5rem;
    text-align: center;
}

.bmi-chart-container {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 0.5rem;
    border: 1px solid #e9ecef;
}

.bmi-chart {
    display: flex;
    align-items: end;
    justify-content: space-between;
    height: 70px;
    margin-bottom: 0.5rem;
    position: relative;
}

.bmi-chart-bar {
    flex: 1;
    background: linear-gradient(to top, #45A9B6, #6BC5D1);
    border-radius: 3px 3px 0 0;
    margin: 0 1px;
    position: relative;
    transition: all 0.3s ease;
    cursor: pointer;
    min-height: 4px;
}

.bmi-chart-bar:hover {
    background: linear-gradient(to top, #3a8b96, #5bb5c1);
    transform: scaleY(1.05);
}

.bmi-chart-bar.latest {
    background: linear-gradient(to top, #28a745, #34ce57);
    box-shadow: 0 0 8px rgba(40, 167, 69, 0.3);
}

.bmi-chart-bar.latest:hover {
    background: linear-gradient(to top, #218838, #2db84d);
}

.bmi-bar-value {
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.6rem;
    font-weight: 600;
    color: #45A9B6;
    white-space: nowrap;
    background: rgba(255, 255, 255, 0.9);
    padding: 1px 3px;
    border-radius: 2px;
    border: 1px solid #e9ecef;
}

.bmi-chart-bar.latest .bmi-bar-value {
    color: #28a745;
    font-weight: 700;
}

.bmi-chart-labels {
    display: flex;
    justify-content: space-between;
    margin-top: 0.25rem;
}

.bmi-chart-label {
    flex: 1;
    text-align: center;
    font-size: 0.55rem;
    color: #6c757d;
    margin: 0 1px;
}

/* Responsive adjustments for smaller screens */
@media (max-width: 1200px) {
    .sidebar {
        padding: 0.75rem;
    }

    .patient-info {
        padding: 0.75rem;
    }

    .stat-item {
        padding: 0.4rem;
        min-height: 40px;
    }

    .stat-icon {
        width: 20px;
        height: 20px;
        font-size: 0.6rem;
    }

    .stat-label {
        font-size: 0.65rem;
    }

    .stat-value {
        font-size: 0.7rem;
    }
}

@media (max-width: 992px) {
    .sidebar {
        padding: 0.5rem;
    }

    .patient-info {
        padding: 0.5rem;
    }
}
</style>

        @php
        // Initialize variables with default values
        $gender = '-';
        $height = '-';
        $weight = '-';
        $bmi = '-';
        $dob = '-';
        $pregnancy = 'Nil';
        $conditions = 'No record';
        $medications = 'No record';
        $startingBmi = null;
        $currentBmi = null;

        // Extract information from responses
        if (isset($responses) && $responses->count() > 0) {
            foreach ($responses as $response) {
                // Decode JSON answer_data
                $answerData = is_string($response->answer_data)
                    ? json_decode($response->answer_data, true)
                    : $response->answer_data;
                $questionText = $response->question_text;
                $questionType = $response->question_type;
                $questionId = $response->question_id;

                // Map responses to patient info fields
                if ($questionText == "Let's create your body profile" || $questionId == 1) {
                    $gender = isset($answerData['option_text']) ? $answerData['option_text'] : '-';
                } elseif ($questionText == 'Height (cm)' || $questionId == 3) {
                    $height = isset($answerData['value']) ? $answerData['value'] . 'cm' : '-';
                } elseif ($questionText == 'Weight (kg)' || $questionId == 2) {
                    $weight = isset($answerData['value']) ? $answerData['value'] . 'kg' : '-';
                } elseif ($questionText == 'BMI' || $questionId == 5) {
                    $bmi = isset($answerData['value']) ? $answerData['value'] : '-';
                } elseif ($questionText == 'What is your date of birth?' || $questionId == 4) {
                    if (isset($answerData['value']) && !empty($answerData['value'])) {
                        try {
                            $dateValue = $answerData['value'];
                            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dateValue)) {
                                $dob = $dateValue;
                            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateValue)) {
                                $dob = \Carbon\Carbon::createFromFormat('Y-m-d', $dateValue)->format('d/m/Y');
                            } elseif (preg_match('/^\d{2}-\d{2}-\d{4}$/', $dateValue)) {
                                $dob = \Carbon\Carbon::createFromFormat('d-m-Y', $dateValue)->format('d/m/Y');
                            } else {
                                $dob = \Carbon\Carbon::parse($dateValue)->format('d/m/Y');
                            }
                        } catch (Exception $e) {
                            $dob = $answerData['value'];
                        }
                    } else {
                        $dob = '-';
                    }
                } elseif ($questionText == 'Are you pregnant, breastfeeding, or trying to conceive?') {
                    $pregnancy = isset($answerData['option_text']) ? $answerData['option_text'] : 'Nil';
                } elseif (stripos($questionText, 'diagnosed with any of these conditions') !== false || $questionId == 8) {
                    if (isset($answerData['selected_options']) && is_array($answerData['selected_options'])) {
                        $conditions = implode(', ', array_column($answerData['selected_options'], 'option_text'));
                    } else {
                        $conditions = 'None';
                    }
                } elseif ($questionText == 'Are you currently taking any medications or supplements?' || $questionId == 11) {
                    if (isset($answerData['selected_options']) && is_array($answerData['selected_options'])) {
                        $medications = implode(', ', array_column($answerData['selected_options'], 'option_text'));
                    } else {
                        $medications = 'None';
                    }
                }
            }
        }

        // Calculate BMI progression using weight data from controller
        $startingBmi = isset($weightData['initialBmi']) ? $weightData['initialBmi'] : null;
        $currentBmi = isset($weightData['currentBmi']) ? $weightData['currentBmi'] : null;
        $bmiChange = isset($weightData['bmiChange']) ? $weightData['bmiChange'] : null;

        // Fallback BMI calculation if controller data is not available
        if (!$startingBmi || !$currentBmi) {
            // Get weight records for the user
            $weightRecords = isset($user) ? App\Models\WeightRecord::where('user_id', $user->id)->orderBy('recorded_date', 'asc')->get() : collect();

            if ($weightRecords->count() > 0) {
                // Calculate starting BMI from initial weight
                if (isset($user) && $user->height && $user->initial_weight) {
                    $heightValue = null;
                    $weightValue = null;

                    // Parse height
                    if (is_numeric($user->height)) {
                        $heightValue = (float) $user->height;
                    } elseif (preg_match('/(\d+(?:\.\d+)?)/', $user->height, $matches)) {
                        $heightValue = (float) $matches[1];
                    }

                    // Parse weight
                    if (is_numeric($user->initial_weight)) {
                        $weightValue = (float) $user->initial_weight;
                    } elseif (preg_match('/(\d+(?:\.\d+)?)/', $user->initial_weight, $matches)) {
                        $weightValue = (float) $matches[1];
                    }

                    if ($heightValue && $heightValue > 0 && $weightValue && $weightValue > 0) {
                        $heightInMeters = $heightValue / 100;
                        $startingBmi = round($weightValue / ($heightInMeters * $heightInMeters), 2);
                    }
                }

                // Get current BMI from latest weight record
                $latestRecord = $weightRecords->last();
                if ($latestRecord && $latestRecord->bmi) {
                    $currentBmi = $latestRecord->bmi;
                }

                // Calculate BMI change
                if ($startingBmi && $currentBmi) {
                    $bmiChange = round($currentBmi - $startingBmi, 2);
                }
            }
        }

        // Debug information (remove in production)
        if(config('app.debug')) {
            echo "<!-- Debug BMI Data: ";
            echo "User ID: " . (isset($user) ? $user->id : 'null') . ", ";
            echo "User Height: " . (isset($user) ? $user->height : 'null') . ", ";
            echo "User Initial Weight: " . (isset($user) ? $user->initial_weight : 'null') . ", ";
            echo "Starting BMI: " . ($startingBmi ?? 'null') . ", ";
            echo "Current BMI: " . ($currentBmi ?? 'null') . ", ";
            echo "BMI Change: " . ($bmiChange ?? 'null') . ", ";
            echo "Weight Data Available: " . (isset($weightData) ? 'yes' : 'no') . " -->";
        }
        @endphp

<div class="col-lg-3 col-md-4 sidebar d-none d-md-block">
    <div class="sidebar-scroll-container">
        <!-- Enhanced Patient Card -->
        <div class="patient-info patient-card">
        <div class="patient-header">
            <div class="patient-avatar-section">
                <div class="patient-avatar">
                    @if (isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->profilePhoto)
                        <img src="{{ asset('storage/' . $orderDetails->customer->profilePhoto->filepath) }}" alt="Patient"
                            class="img-fluid w-100 h-100 object-fit-cover">
                    @elseif(isset($user) && $user->profilePhoto)
                        <img src="{{ asset('storage/' . $user->profilePhoto->filepath) }}" alt="Patient"
                            class="img-fluid w-100 h-100 object-fit-cover">
                    @elseif(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->profile_photo_path)
                        <img src="{{ asset('storage/' . $orderDetails->customer->profile_photo_path) }}" alt="Patient"
                            class="img-fluid w-100 h-100 object-fit-cover">
                    @else
                        <img src="{{ asset('assets/images/errors-images/image-paceholder.png') }}" alt="Placeholder Image"
                            class="img-fluid w-100 h-100 object-fit-cover">
                    @endif
        </div>
                <div class="patient-details">
                    <h5 class="patient-name">{{ $orderDetails->customer->name ?? $user->name ?? 'Patient Name' }}</h5>
                    <div class="patient-id">
                        <i class="fas fa-id-card me-1"></i>Patient ID: {{ $user->id ?? 'N/A' }}
        </div>
        </div>
        </div>
        </div>

        <!-- Health Stats Section -->
        <div class="health-stats-section">
            <div class="stats-header">
                <h6 style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                    <i class="fas fa-heartbeat me-2"></i>Health Information
                </h6>
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-venus-mars"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Gender</div>
                        <div class="stat-value">{{ $gender }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-weight"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Weight</div>
                        <div class="stat-value">{{ $user['initial_weight'] ?? $weight }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-ruler-vertical"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Height</div>
                        <div class="stat-value">{{ $user['height'] ?? $height }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">BMI</div>
                        <div class="stat-value">{{ $user['bmi'] ?? $bmi }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Date of Birth</div>
                        <div class="stat-value">{{ $dob }}</div>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Eligibility</div>
                        <div class="stat-value">
                            <span class="eligibility-badge {{ $user['is_eligible'] ? 'eligible' : 'pending' }}">
                    {{ $user['is_eligible'] ? 'Eligible' : 'Under Review' }}
                </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Patient Summary Section -->
    <div class="patient-info patient-card">
        <div class="patient-header">
            <h6 style="color: #45A9B6; font-weight: 600; margin-bottom: 1rem;">
                <i class="fas fa-clipboard-list me-2"></i>Patient Summary
            </h6>
        </div>

        <!-- Medications Section -->
        <div class="mb-3 summary-section">
            <div class="summary-item">
                <div class="summary-header">
                    <div class="summary-icon">
                        <i class="fas fa-pills"></i>
                    </div>
                    <div class="summary-title">Current Medications</div>
                </div>
                <div class="summary-content">
                    @if($medications && $medications !== 'No record' && $medications !== 'None')
                        <div class="medication-list">
                            @php
                                $medicationArray = explode(', ', $medications);
                            @endphp
                            @foreach($medicationArray as $medication)
                                <span class="medication-tag">{{ trim($medication) }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data-text">No medications recorded</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Medical Conditions Section -->
        <div class="mb-3 summary-section">
            <div class="summary-item">
                <div class="summary-header">
                    <div class="summary-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="summary-title">Medical Conditions</div>
                </div>
                <div class="summary-content">
                    @if($conditions && $conditions !== 'No record' && $conditions !== 'None')
                        <div class="condition-list">
                            @php
                                $conditionArray = explode(', ', $conditions);
                            @endphp
                            @foreach($conditionArray as $condition)
                                <span class="condition-tag">{{ trim($condition) }}</span>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data-text">No medical conditions recorded</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- BMI Progression Section -->
        <div class="summary-section">
            <div class="summary-item">
                <div class="summary-header">
                    <div class="summary-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="summary-title">BMI Progression</div>
                </div>
                <div class="summary-content">
                    @if($startingBmi && $currentBmi && is_numeric($startingBmi) && is_numeric($currentBmi))
                        <div class="bmi-progression">
                            <div class="bmi-comparison">
                                <div class="bmi-item">
                                    <div class="bmi-label">Starting BMI</div>
                                    <div class="bmi-value starting">{{ number_format($startingBmi, 1) }}</div>
                                </div>
                                <div class="bmi-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                <div class="bmi-item">
                                    <div class="bmi-label">Current BMI</div>
                                    <div class="bmi-value current {{ $currentBmi < $startingBmi ? 'improved' : ($currentBmi > $startingBmi ? 'increased' : 'same') }}">
                                        {{ number_format($currentBmi, 1) }}
                                    </div>
                                </div>
                            </div>
                            <div class="bmi-change">
                                @php
                                    $changeText = '';
                                    $changeClass = '';
                                    if ($bmiChange > 0) {
                                        $changeText = '+' . number_format($bmiChange, 1);
                                        $changeClass = 'increase';
                                    } elseif ($bmiChange < 0) {
                                        $changeText = number_format($bmiChange, 1);
                                        $changeClass = 'decrease';
                                    } else {
                                        $changeText = 'No change';
                                        $changeClass = 'same';
                                    }
                                @endphp
                                <span class="bmi-change-value {{ $changeClass }}">
                                    {{ $changeText }}
                                </span>
                            </div>

                            <!-- BMI Tracking Chart -->
                            @php
                                $weightRecords = isset($user) ? App\Models\WeightRecord::where('user_id', $user->id)->orderBy('recorded_date', 'asc')->get() : collect();
                            @endphp
                            @if($weightRecords->count() > 1)
                                <div class="bmi-tracking">
                                    <div class="bmi-tracking-title">BMI Tracking</div>
                                    <div class="bmi-chart-container">
                                        <div class="bmi-chart">
                                            @php
                                                $records = $weightRecords->take(6);
                                                $minBmi = $records->min('bmi');
                                                $maxBmi = $records->max('bmi');
                                                $range = $maxBmi - $minBmi;
                                                $chartHeight = 60;
                                            @endphp
                                            @foreach($records as $index => $record)
                                                @php
                                                    $percentage = $range > 0 ? (($record->bmi - $minBmi) / $range) * 100 : 50;
                                                    $barHeight = ($percentage / 100) * $chartHeight;
                                                    $isLatest = $index === $records->count() - 1;
                                                @endphp
                                                <div class="bmi-chart-bar {{ $isLatest ? 'latest' : '' }}"
                                                     style="height: {{ $barHeight }}px;"
                                                     title="{{ $record->recorded_date->format('M d') }}: {{ number_format($record->bmi, 1) }}">
                                                    <div class="bmi-bar-value">{{ number_format($record->bmi, 1) }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="bmi-chart-labels">
                                            @foreach($records as $record)
                                                <div class="bmi-chart-label">{{ $record->recorded_date->format('M d') }}</div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-data-text">BMI data not available</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="accordion" id="patientAccordion">
        <!-- Patient Information Section -->
        <div class="border-0 accordion-item">
            <h5 class="accordion-header" id="headingOne">
                <button class="p-3 accordion-button" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    <div class="accordion-title">
                        <i class="fas fa-user me-2"></i>
                        <span>Patient Information</span>
                    </div>
                </button>
            </h5>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#patientAccordion">
                <div class="p-3 accordion-body">
                    @if (isset($orderDetails) && $orderDetails->customer)
                        <div class="mb-2">
                            <div class="mb-1 fw-bold">Phone number:</div>
                            <div>
                                {{ $orderDetails->customer->phone ?? ($orderDetails->shippingDetails->phone_number ?? 'Not provided') }}
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="mb-1 fw-bold">Email Address:</div>
                            <div>{{ $orderDetails->customer->email ?? 'Not provided' }}</div>
                        </div>
                        <div class="mb-2">
                            <div class="mb-1 fw-bold">Shipping Address:</div>
                            <div>
                                @if ($orderDetails->shippingDetails)
                                    {{ $orderDetails->shippingDetails->address_line1 }}
                                    @if ($orderDetails->shippingDetails->address_line2)
                                        , {{ $orderDetails->shippingDetails->address_line2 }}
                                    @endif
                                    , {{ $orderDetails->shippingDetails->city }}
                                    , {{ $orderDetails->shippingDetails->state }}
                                    , {{ $orderDetails->shippingDetails->postal_code }}
                                    , {{ $orderDetails->shippingDetails->country }}
                                @else
                                    {{ $orderDetails->customer->address ?? 'No shipping address provided' }}
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info">No patient information available.</div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Patient Verification Images Section with Timeline -->
        <div class="border-0 accordion-item">
            <h2 class="accordion-header" id="headingTwo">
                <button class="p-3 accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <div class="accordion-title">
                        <i class="fas fa-id-card me-2"></i>
                        <span>Verification History</span>
                        @php
                            $verificationFiles = isset($user) ? $user->getVerificationFiles() : collect([]);
                            $existingVerificationFiles = $verificationFiles->filter(function($file) {
                                return \Storage::disk('public')->exists($file->filepath);
                            })->sortByDesc('created_at');
                        @endphp
                        <span class="badge ms-2" style="background: #45A9B6;">{{ $existingVerificationFiles->count() }}</span>
                    </div>
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="p-3 accordion-body">
                    @if (isset($user) && $existingVerificationFiles->count() > 0)
                        @php
                            // Group files by submission date (group by created_at date)
                            $verificationByDate = $existingVerificationFiles->groupBy(function ($file) {
                                return $file->created_at->format('Y-m-d H:i');
                            });
                        @endphp

                        <!-- Timeline View -->
                        <div class="verification-timeline">
                            @foreach($verificationByDate as $dateTime => $filesInSubmission)
                                @php
                                    $submissionDate = \Carbon\Carbon::parse($dateTime);
                                    $isLatest = $loop->first;
                                @endphp
                                
                                <div class="timeline-item mb-4" style="border-left: 3px solid {{ $isLatest ? '#45A9B6' : '#e9ecef' }}; padding-left: 1rem; position: relative;">
                                    <!-- Timeline marker -->
                                    <div class="timeline-marker" style="position: absolute; left: -8px; top: 0; width: 14px; height: 14px; border-radius: 50%; background: {{ $isLatest ? '#45A9B6' : '#ccc' }}; border: 3px solid white;"></div>
                                    
                                    <!-- Submission header -->
                                    <div class="mb-2">
                                        <h6 style="color: {{ $isLatest ? '#45A9B6' : '#666' }}; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.25rem;">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $submissionDate->format('M d, Y') }} at {{ $submissionDate->format('h:i A') }}
                                            @if($isLatest)
                                                <span class="badge" style="background: #45A9B6; font-size: 0.7rem; padding: 0.2rem 0.5rem;">Latest</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $submissionDate->diffForHumans() }}
                                        </small>
                                    </div>
                                    
                                    <!-- Horizontal scrollable images -->
                                    <div class="verification-scroll-container" style="overflow-x: auto; overflow-y: hidden; white-space: nowrap; padding: 0.5rem 0; margin-bottom: 1rem;">
                                        <div class="d-inline-flex gap-2">
                                            @foreach($filesInSubmission as $file)
                                                @php
                                                    $docType = $file->meta_data['document_type'] ?? 'document';
                                                @endphp
                                                <div class="verification-card" style="display: inline-block; width: 120px; vertical-align: top;">
                                                    <div class="p-2 border rounded shadow-sm position-relative media-item" style="border: 2px solid {{ $isLatest ? '#45A9B6' : '#e9ecef' }} !important;">
                                                        <img src="{{ asset('storage/' . $file->filepath) }}"
                                                             alt="{{ $docType }}"
                                                             class="rounded cursor-pointer img-fluid"
                                                             style="width: 100%; height: 100px; object-fit: cover;"
                                                             onclick="showImagePreview('{{ asset('storage/' . $file->filepath) }}', '{{ $docType }}', '{{ $file->filename }}', '{{ $file->created_at->format('M d, Y H:i') }}', {{ $file->id }})">
                                                        
                                                        <div class="mt-1 text-center">
                                                            <small class="badge" style="background: {{ $isLatest ? '#45A9B6' : '#6c757d' }}; color: white; font-size: 0.65rem; display: block; margin-bottom: 0.25rem;">
                                                                {{ str_replace('_', ' ', ucfirst($docType)) }}
                                                            </small>
                                                            <small class="text-muted" style="font-size: 0.7rem;">{{ $file->getReadableSize() }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    @else
                        <div class="text-center no-data-message text-muted">
                            <i class="mb-3 fas fa-id-card fa-3x" style="color: #45A9B6; opacity: 0.3;"></i>
                            <p>No verification documents available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Body Profile Images Section with Timeline -->
        <div class="border-0 accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="p-3 accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <div class="accordion-title">
                        <i class="fas fa-user-circle me-2"></i>
                        <span>Body Profile History</span>
                        @php
                            $bodyPhotos = isset($user) ? $user->getBodyPhotos() : collect([]);
                            $existingBodyPhotos = $bodyPhotos->filter(function($photo) {
                                return \Storage::disk('public')->exists($photo->filepath);
                            })->sortByDesc('created_at');
                        @endphp
                        <span class="badge ms-2" style="background: #45A9B6;">{{ $existingBodyPhotos->count() }}</span>
                    </div>
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="p-3 accordion-body">
                    @if (isset($user) && $existingBodyPhotos->count() > 0)
                        @php
                            // Group files by submission date (group by created_at date)
                            $bodyPhotosByDate = $existingBodyPhotos->groupBy(function ($file) {
                                return $file->created_at->format('Y-m-d H:i');
                            });
                        @endphp

                        <!-- Timeline View -->
                        <div class="body-photos-timeline">
                            @foreach($bodyPhotosByDate as $dateTime => $photosInSubmission)
                                @php
                                    $submissionDate = \Carbon\Carbon::parse($dateTime);
                                    $isLatest = $loop->first;
                                @endphp
                                
                                <div class="timeline-item mb-4" style="border-left: 3px solid {{ $isLatest ? '#45A9B6' : '#e9ecef' }}; padding-left: 1rem; position: relative;">
                                    <!-- Timeline marker -->
                                    <div class="timeline-marker" style="position: absolute; left: -8px; top: 0; width: 14px; height: 14px; border-radius: 50%; background: {{ $isLatest ? '#45A9B6' : '#ccc' }}; border: 3px solid white;"></div>
                                    
                                    <!-- Submission header -->
                                    <div class="mb-2">
                                        <h6 style="color: {{ $isLatest ? '#45A9B6' : '#666' }}; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.25rem;">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $submissionDate->format('M d, Y') }} at {{ $submissionDate->format('h:i A') }}
                                            @if($isLatest)
                                                <span class="badge" style="background: #45A9B6; font-size: 0.7rem; padding: 0.2rem 0.5rem;">Latest</span>
                                            @endif
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>{{ $submissionDate->diffForHumans() }}
                                        </small>
                                    </div>
                                    
                                    <!-- Horizontal scrollable images -->
                                    <div class="body-photos-scroll-container" style="overflow-x: auto; overflow-y: hidden; white-space: nowrap; padding: 0.5rem 0; margin-bottom: 1rem;">
                                        <div class="d-inline-flex gap-2">
                                            @foreach($photosInSubmission as $photo)
                                                @php
                                                    $photoType = $photo->meta_data['photo_type'] ?? 'photo';
                                                @endphp
                                                <div class="body-photo-card" style="display: inline-block; width: 120px; vertical-align: top;">
                                                    <div class="p-2 border rounded shadow-sm position-relative media-item" style="border: 2px solid {{ $isLatest ? '#45A9B6' : '#e9ecef' }} !important;">
                                                        <img src="{{ asset('storage/' . $photo->filepath) }}"
                                                             alt="{{ $photoType }}"
                                                             class="rounded cursor-pointer img-fluid"
                                                             style="width: 100%; height: 120px; object-fit: cover;"
                                                             onclick="showImagePreview('{{ asset('storage/' . $photo->filepath) }}', '{{ $photoType }}', '{{ $photo->filename }}', '{{ $photo->created_at->format('M d, Y H:i') }}', {{ $photo->id }})">
                                                        
                                                        <div class="mt-1 text-center">
                                                            <small class="badge" style="background: {{ $isLatest ? '#45A9B6' : '#6c757d' }}; color: white; font-size: 0.65rem; display: block; margin-bottom: 0.25rem;">
                                                                {{ str_replace('_', ' ', ucfirst($photoType)) }}
                                                            </small>
                                                            <small class="text-muted" style="font-size: 0.7rem;">{{ $photo->getReadableSize() }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    @else
                        <div class="text-center no-data-message text-muted">
                            <i class="mb-3 fas fa-user fa-3x" style="color: #45A9B6; opacity: 0.3;"></i>
                            <p>No body profile photos available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
<!-- Order list  -->
<div class="border-0 accordion-item">
    <h2 class="accordion-header" id="headingFour">
        <button class="p-3 accordion-button collapsed" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
            <div class="accordion-title">
                <i class="fas fa-shopping-cart me-2"></i>
                <span>Order List</span>
            </div>
        </button>
    </h2>
    <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
        <div class="p-3 accordion-body order-list-container">
            <div class="order-list-scroll">
            @forelse($orderlist as $order)
                    <div class="order-item d-flex justify-content-between align-items-center">
                    <!-- Order number -->
                        <div class="order-info">
                            <div class="order-number" style="color: #45A9B6; font-weight: 600; font-size: 0.95rem; margin-bottom: 0.25rem;">
                                Order #{{ $order->order_number }}
                            </div>
                            <div class="order-date" style="color: #666; font-size: 0.8rem;">
                                {{ $order->created_at ? $order->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                        </div>

                    <!-- Action button -->
                    <a href="{{ route('orders.view', $order->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye me-1"></i>View
                    </a>
                </div>
            @empty
                    <div class="py-4 text-center no-data-message">
                        <i class="fas fa-shopping-cart" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">No orders available at the moment.</p>
                </div>
            @endforelse
            </div>
        </div>
    </div>
</div>

    </div> <!-- End of sidebar-scroll-container -->
</div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Images</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="uploadType" name="upload_type" value="">

                        <div class="mb-3">
                            <label for="fileInput" class="form-label">Select Images</label>
                            <input type="file" class="form-control" id="fileInput" name="documents[]"
                                   multiple accept="image/*,.heic,.heif" required>
                            <div class="form-text">You can select multiple images. Supported formats: JPEG, PNG, WebP, HEIC</div>
                        </div>

                        <div class="mb-3">
                            <label for="imageType" class="form-label">Image Type</label>
                            <select class="form-select" id="imageType" name="image_type" required>
                                <!-- Options will be populated by JavaScript -->
                            </select>
                        </div>

                        <div id="filePreview" class="mb-3"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="uploadBtn" onclick="uploadImages()">
                        <i class="fas fa-upload me-1"></i>Upload
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="text-center modal-body">
                    <img id="previewImage" src="" alt="Preview" class="mb-3 rounded img-fluid">

                </div>

            </div>
        </div>
    </div>

    <script>
        let currentImageId = null;
        let currentImageType = null;

        function openUploadModal(type) {
            currentImageType = type;
            document.getElementById('uploadType').value = type;

            const imageTypeSelect = document.getElementById('imageType');
            imageTypeSelect.innerHTML = '';

            if (type === 'verification') {
                const options = [
                    { value: 'id_front', label: 'ID Front' },
                    { value: 'id_back', label: 'ID Back' },
                    { value: 'selfie_photo', label: 'Selfie Photo' },
                    { value: 'additional', label: 'Additional Document' }
                ];
                options.forEach(option => {
                    imageTypeSelect.innerHTML += `<option value="${option.value}">${option.label}</option>`;
                });
            } else if (type === 'body_photo') {
                const options = [
                    { value: 'side_body', label: 'Side Body' },
                    { value: 'front_body', label: 'Front Body' },
                    { value: 'scale_weight', label: 'Scale/Weight' },
                    { value: 'back_body', label: 'Back Body' },
                    { value: 'progress', label: 'Progress Photo' },
                    { value: 'additional', label: 'Additional Photo' }
                ];
                options.forEach(option => {
                    imageTypeSelect.innerHTML += `<option value="${option.value}">${option.label}</option>`;
                });
            }

            const modal = new bootstrap.Modal(document.getElementById('uploadModal'));
            modal.show();
        }

        function uploadImages() {
            const form = document.getElementById('uploadForm');
            const formData = new FormData(form);
            const uploadBtn = document.getElementById('uploadBtn');

            // Add the selected image types for each file
            const files = document.getElementById('fileInput').files;
            const selectedType = document.getElementById('imageType').value;

            for (let i = 0; i < files.length; i++) {
                if (currentImageType === 'verification') {
                    formData.append('document_types[]', selectedType);
                } else {
                    formData.append('photo_types[]', selectedType);
                }
            }

            uploadBtn.disabled = true;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Uploading...';

            const endpoint = currentImageType === 'verification'
                ? '/api/consultation/upload-verification'
                : '/api/consultation/upload-body-photos';

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Images uploaded successfully!', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
                    location.reload(); // Refresh to show new images
                } else {
                    showToast(data.message || 'Upload failed', 'error');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                showToast('Upload failed. Please try again.', 'error');
            })
            .finally(() => {
                uploadBtn.disabled = false;
                uploadBtn.innerHTML = '<i class="fas fa-upload me-1"></i>Upload';
            });
        }

        function deleteImage(imageId, type) {
            if (confirm('Are you sure you want to delete this image?')) {
                // For now, show a message that delete functionality needs backend implementation
                showToast('Delete functionality requires backend implementation', 'error');

                // Uncomment when routes are added:
                /*
                const endpoint = type === 'verification'
                    ? `/api/verification/documents/${imageId}`
                    : `/api/body-photos/${imageId}`;

                fetch(endpoint, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Image deleted successfully!', 'success');
                        location.reload();
                    } else {
                        showToast(data.message || 'Delete failed', 'error');
                    }
                })
                .catch(error => {
                    console.error('Delete error:', error);
                    showToast('Delete failed. Please try again.', 'error');
                });
                */
            }
        }

        function showImagePreview(imageSrc, type = '', filename = '', date = '', imageId = null) {
            const previewImage = document.getElementById('previewImage');
            const imageTypeSpan = document.getElementById('imageType');
            const imageFilename = document.getElementById('imageFilename');
            const imageDate = document.getElementById('imageDate');

            previewImage.src = imageSrc;
            imageTypeSpan.textContent = type ? type.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()) : '-';
            imageFilename.textContent = filename || 'Unknown';
            imageDate.textContent = date || 'Unknown';

            currentImageId = imageId;

            const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            modal.show();
        }

        function deleteCurrentImage() {
            if (currentImageId) {
                deleteImage(currentImageId, currentImageType);
                bootstrap.Modal.getInstance(document.getElementById('imagePreviewModal')).hide();
            }
        }

        function showToast(message, type) {
            const toastContainer = document.getElementById('toast-container') || createToastContainer();
            const toastId = 'toast-' + Date.now();
            const toastClass = type === 'success' ? 'bg-success' : 'bg-danger';
            const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle';

            const toastHTML = `
                <div id="${toastId}" class="toast ${toastClass} text-white" role="alert">
                    <div class="toast-body">
                        <i class="fas ${iconClass} me-2"></i>${message}
                    </div>
                </div>
            `;

            toastContainer.insertAdjacentHTML('beforeend', toastHTML);
            const toastElement = document.getElementById(toastId);
            const toast = new bootstrap.Toast(toastElement, { delay: 4000 });
            toast.show();

            toastElement.addEventListener('hidden.bs.toast', function() {
                toastElement.remove();
            });
        }

        function createToastContainer() {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container position-fixed top-0 end-0 p-3';
            container.style.zIndex = '9999';
            document.body.appendChild(container);
            return container;
        }

        // File input change handler for preview
        document.getElementById('fileInput').addEventListener('change', function(e) {
            const files = e.target.files;
            const preview = document.getElementById('filePreview');
            preview.innerHTML = '';

            if (files.length > 0) {
                preview.innerHTML = `<strong>Selected ${files.length} file(s):</strong><br>`;
                Array.from(files).forEach(file => {
                    preview.innerHTML += `<small class="text-muted">${file.name} (${(file.size/1024).toFixed(1)}KB)</small><br>`;
                });
            }
        });
    </script>
</div>
