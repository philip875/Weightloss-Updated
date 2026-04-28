<div class="offcanvas offcanvas-start" tabindex="-1" id="patientInfoOffcanvas" aria-labelledby="patientInfoOffcanvasLabel">
 <div class="offcanvas-header position-absolute end-0">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body p-0">
        <!-- Doctor Information Section -->
        <div class="offcanvas-body p-0 pt-4"> <!-- Added pt-4 to account for close button -->
        <!-- Doctor Information Section -->
        <div class="doctor-info p-3 mb-3 bg-light">
            <div class="d-flex align-items-center">
                <div class="rounded-circle overflow-hidden me-2" style="width: 40px; height: 40px;">
                    @if(isset($orderDetails) && $orderDetails->doctor && $orderDetails->doctor->profile_photo_path)
                        <img src="{{ asset('storage/' . $orderDetails->doctor->profile_photo_path) }}" alt="Doctor" class="img-fluid">
                    @elseif(isset($doctor) && $doctor->profile_photo_path)
                        <img src="{{ asset('storage/' . $doctor->profile_photo_path) }}" alt="Doctor" class="img-fluid">
                    @else
                        <img src="{{ asset('assets/images/errors-images/image-paceholder.png') }}" alt="Doctor" class="img-fluid">
                    @endif
                </div>
                <div>
                    <h6 class="mb-0">
                        @if(isset($orderDetails) && $orderDetails->doctor)
                            Dr. {{ $orderDetails->doctor->name ?? 'Doctor Name' }}
                        @else
                            Dr. {{ $doctor->name ?? 'Doctor Name' }}
                        @endif
                    </h6>
                    <small class="text-muted">
                        @if(isset($orderDetails) && $orderDetails->doctor && $orderDetails->doctor->speciality)
                            {{ $orderDetails->doctor->speciality }}
                        @elseif(isset($doctor) && $doctor->speciality)
                            {{ $doctor->speciality }}
                        @else
                            General Practitioner
                        @endif
                    </small>
                </div>
            </div>

        @php
        // Initialize variables with default values for mobile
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
        @endphp

<style>
/* Mobile BMI Chart Styles */
.mobile-bmi-chart-container {
    background: #f8f9fa;
    border-radius: 6px;
    padding: 0.5rem;
    border: 1px solid #e9ecef;
}

.mobile-bmi-chart {
    display: flex;
    align-items: end;
    justify-content: space-between;
    height: 50px;
    margin-bottom: 0.5rem;
    position: relative;
}

.mobile-bmi-bar {
    flex: 1;
    background: linear-gradient(to top, #45A9B6, #6BC5D1);
    border-radius: 3px 3px 0 0;
    margin: 0 1px;
    position: relative;
    transition: all 0.3s ease;
    cursor: pointer;
    min-height: 3px;
}

.mobile-bmi-bar:hover {
    background: linear-gradient(to top, #3a8b96, #5bb5c1);
    transform: scaleY(1.05);
}

.mobile-bmi-bar.latest {
    background: linear-gradient(to top, #28a745, #34ce57);
    box-shadow: 0 0 6px rgba(40, 167, 69, 0.3);
}

.mobile-bmi-bar.latest:hover {
    background: linear-gradient(to top, #218838, #2db84d);
}

.mobile-bmi-value {
    position: absolute;
    top: -18px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 0.55rem;
    font-weight: 600;
    color: #45A9B6;
    white-space: nowrap;
    background: rgba(255, 255, 255, 0.9);
    padding: 1px 2px;
    border-radius: 2px;
    border: 1px solid #e9ecef;
}

.mobile-bmi-bar.latest .mobile-bmi-value {
    color: #28a745;
    font-weight: 700;
}

.mobile-bmi-labels {
    display: flex;
    justify-content: space-between;
    margin-top: 0.25rem;
}

.mobile-bmi-label {
    flex: 1;
    text-align: center;
    font-size: 0.5rem;
    color: #6c757d;
    margin: 0 1px;
}
</style>
            <div class="accordion" id="patientAccordion">
            <!-- Patient Information Section -->
            <div class="accordion-item border-0">
                <h5 class="accordion-header" id="headingOne">
                    <button class="accordion-button p-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <h5>Patient Information</h5>
                    </button>
                </h5>
                <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#patientAccordion">
                    <div class="accordion-body p-3">
                        <div class="mb-2">
                            <div class="fw-bold mb-1">Phone number:</div>
                            <div>
                                @if(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->phone)
                                    {{ $orderDetails->customer->phone }}
                                @elseif(isset($orderDetails) && $orderDetails->shippingDetails && $orderDetails->shippingDetails->phone_number)
                                    {{ $orderDetails->shippingDetails->phone_number }}
                                @elseif(isset($user) && $user->phone)
                                    {{ $user->phone }}
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="fw-bold mb-1">Email Address:</div>
                            <div>
                                @if(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->email)
                                    {{ $orderDetails->customer->email }}
                                @elseif(isset($user) && $user->email)
                                    {{ $user->email }}
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="fw-bold mb-1">Shipping Address:</div>
                            <div>
                                @if(isset($orderDetails) && $orderDetails->shippingDetails)
                                    {{ $orderDetails->shippingDetails->address_line1 }}
                                    @if($orderDetails->shippingDetails->address_line2)
                                        , {{ $orderDetails->shippingDetails->address_line2 }}
                                    @endif
                                    , {{ $orderDetails->shippingDetails->city }}
                                    , {{ $orderDetails->shippingDetails->state }}
                                    , {{ $orderDetails->shippingDetails->postal_code }}
                                    , {{ $orderDetails->shippingDetails->country }}
                                @elseif(isset($orderDetails) && $orderDetails->customer && $orderDetails->customer->address)
                                    {{ $orderDetails->customer->address }}
                                    @if($orderDetails->customer->city)
                                        , {{ $orderDetails->customer->city }}
                                    @endif
                                    @if($orderDetails->customer->state)
                                        , {{ $orderDetails->customer->state }}
                                    @endif
                                    @if($orderDetails->customer->zip_code)
                                        , {{ $orderDetails->customer->zip_code }}
                                    @endif
                                @elseif(isset($user) && $user->address)
                                    {{ $user->address }}
                                    @if($user->city)
                                        , {{ $user->city }}
                                    @endif
                                    @if($user->state)
                                        , {{ $user->state }}
                                    @endif
                                    @if($user->zip_code)
                                        , {{ $user->zip_code }}
                                    @endif
                                @else
                                    Not provided
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Patient Summary Section -->
            <div class="accordion-item border-0">
                <h2 class="accordion-header" id="headingSummary">
                    <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseSummary" aria-expanded="false" aria-controls="collapseSummary">
                        <h5><i class="fas fa-clipboard-list me-2"></i>Patient Summary</h5>
                    </button>
                </h2>
                <div id="collapseSummary" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                    <div class="accordion-body p-3">
                        <!-- Medications Section -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-pills me-2 text-primary"></i>
                                <h6 class="mb-0">Current Medications</h6>
                            </div>
                            @if($medications && $medications !== 'No record' && $medications !== 'None')
                                <div class="d-flex flex-wrap gap-1">
                                    @php
                                        $medicationArray = explode(', ', $medications);
                                    @endphp
                                    @foreach($medicationArray as $medication)
                                        <span class="badge bg-primary">{{ trim($medication) }}</span>
                                    @endforeach
                                </div>
                            @else
                                <small class="text-muted">No medications recorded</small>
                            @endif
                        </div>

                        <!-- Medical Conditions Section -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-heartbeat me-2 text-danger"></i>
                                <h6 class="mb-0">Medical Conditions</h6>
                            </div>
                            @if($conditions && $conditions !== 'No record' && $conditions !== 'None')
                                <div class="d-flex flex-wrap gap-1">
                                    @php
                                        $conditionArray = explode(', ', $conditions);
                                    @endphp
                                    @foreach($conditionArray as $condition)
                                        <span class="badge bg-danger">{{ trim($condition) }}</span>
                                    @endforeach
                                </div>
                            @else
                                <small class="text-muted">No medical conditions recorded</small>
                            @endif
                        </div>

                        <!-- BMI Progression Section -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-chart-line me-2 text-success"></i>
                                <h6 class="mb-0">BMI Progression</h6>
                            </div>
                            @if($startingBmi && $currentBmi && is_numeric($startingBmi) && is_numeric($currentBmi))
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <small class="text-muted d-block">Starting</small>
                                            <strong class="text-primary">{{ number_format($startingBmi, 1) }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <small class="text-muted d-block">Current</small>
                                            <strong class="{{ $currentBmi < $startingBmi ? 'text-success' : ($currentBmi > $startingBmi ? 'text-danger' : 'text-muted') }}">
                                                {{ number_format($currentBmi, 1) }}
                                            </strong>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded p-2">
                                            <small class="text-muted d-block">Change</small>
                                            @php
                                                $changeText = '';
                                                $changeClass = '';
                                                if ($bmiChange > 0) {
                                                    $changeText = '+' . number_format($bmiChange, 1);
                                                    $changeClass = 'text-danger';
                                                } elseif ($bmiChange < 0) {
                                                    $changeText = number_format($bmiChange, 1);
                                                    $changeClass = 'text-success';
                                                } else {
                                                    $changeText = 'No change';
                                                    $changeClass = 'text-muted';
                                                }
                                            @endphp
                                            <strong class="{{ $changeClass }}">{{ $changeText }}</strong>
                                        </div>
                                    </div>
                                </div>

                                <!-- BMI Tracking Chart for Mobile -->
                                @php
                                    $weightRecords = isset($user) ? App\Models\WeightRecord::where('user_id', $user->id)->orderBy('recorded_date', 'asc')->get() : collect();
                                @endphp
                                @if($weightRecords->count() > 1)
                                    <div class="mt-3">
                                        <small class="text-muted d-block mb-2">BMI Tracking</small>
                                        <div class="mobile-bmi-chart-container">
                                            <div class="mobile-bmi-chart">
                                                @php
                                                    $records = $weightRecords->take(6);
                                                    $minBmi = $records->min('bmi');
                                                    $maxBmi = $records->max('bmi');
                                                    $range = $maxBmi - $minBmi;
                                                    $chartHeight = 50;
                                                @endphp
                                                @foreach($records as $index => $record)
                                                    @php
                                                        $percentage = $range > 0 ? (($record->bmi - $minBmi) / $range) * 100 : 50;
                                                        $barHeight = ($percentage / 100) * $chartHeight;
                                                        $isLatest = $index === $records->count() - 1;
                                                    @endphp
                                                    <div class="mobile-bmi-bar {{ $isLatest ? 'latest' : '' }}"
                                                         style="height: {{ $barHeight }}px;"
                                                         title="{{ $record->recorded_date->format('M d') }}: {{ number_format($record->bmi, 1) }}">
                                                        <div class="mobile-bmi-value">{{ number_format($record->bmi, 1) }}</div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="mobile-bmi-labels">
                                                @foreach($records as $record)
                                                    <div class="mobile-bmi-label">{{ $record->recorded_date->format('M d') }}</div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                <small class="text-muted">BMI data not available</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

    <!-- Media Library Section -->
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <h5>Media Library</h5>
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body p-3">
                    @php
                        $imageColumns = [
                            'id_front' => 'user_verification',
                            'id_back' => 'user_verification',
                            'selfie_photo' => 'user_verification',
                            'side_body_photo' => 'user_body_photos',
                            'front_body_photo' => 'user_body_photos',
                            'scale_photo' => 'user_body_photos',
                        ];

                        $images = [];

                        if (isset($user)) {
                            foreach ($imageColumns as $column => $folder) {
                                if (!empty($user->$column)) {
                                    $filename = basename($user->$column);
                                    $imagePath = $folder . '/' . $filename;

                                    if (\Storage::disk('public')->exists($imagePath)) {
                                        $images[] = $imagePath;
                                    }
                                }
                            }
                        }
                    @endphp

                    @if (!empty($images))
                        <div class="row row-cols-2 row-cols-md-3 g-3">
                            @foreach ($images as $image)
                                <div class="col">
                                    <div class="media-item border p-2 rounded shadow-sm">
                                        <img src="{{ asset('storage/' . $image) }}" alt="User Image"
                                            class="img-fluid rounded cursor-pointer"
                                            onclick="showImagePreview('{{ asset('storage/' . $image) }}')">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data-message text-muted text-center">
                            <p>No images available for this user.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Order History Section -->
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingOrderHistory">
                <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseOrderHistory" aria-expanded="false" aria-controls="collapseOrderHistory">
                    <h5>Recent Order History</h5>
                </button>
            </h2>
            <div id="collapseOrderHistory" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body p-3">
                    @if(isset($user) && $user->orders && $user->orders->count() > 0)
                        <div class="order-history" style="max-height: 300px; overflow-y: auto;">
                            @foreach($user->orders->take(5) as $order)
                                <div class="p-2 mb-2 border rounded order-item d-flex justify-content-between align-items-center" style="background-color: rgba(83, 192, 202, 0.02);">
                                    <div>
                                        <strong style="font-size: 0.9rem; color: #53c0ca;">Order #{{ $order->order_number ?? $order->id }}</strong>
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">
                                            {{ $order->created_at->format('M d, Y') }}
                                        </small>
                                        <span class="badge badge-sm" style="background-color: {{ $order->status === 'pending' ? '#ffc107' : ($order->status === 'approved' ? '#28a745' : '#6c757d') }}; color: white; font-size: 0.6rem;">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <a href="{{ route('doctor.orders.show', $order->id) }}" class="btn btn-sm" style="background-color: #53c0ca; color: white; border: none; padding: 4px 8px; font-size: 0.7rem;">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data-message text-muted text-center">
                            <p>No order history available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Consultation Questions Section -->
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <h5>Consultation Questions</h5>
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body p-3">
                    @if(isset($responses) && $responses->count() > 0)
                        <div class="consultation-answers" style="max-height: 300px; overflow-y: auto;">
                            @foreach($responses as $response)
                                @php
                                    $rejectionStatus = $response->rejection_status;
                                    $rejectionReason = $response->rejection_reason;
                                    
                                    // Determine styling based on rejection status
                                    $borderColor = '#53c0ca'; // Default green
                                    $backgroundColor = 'rgba(83, 192, 202, 0.02)';
                                    $answerBorderColor = '#53c0ca';
                                    $statusIcon = '';
                                    $statusText = '';
                                    
                                    if ($rejectionStatus === 'auto_reject') {
                                        $borderColor = '#dc3545'; // Red
                                        $backgroundColor = 'rgba(220, 53, 69, 0.05)';
                                        $answerBorderColor = '#dc3545';
                                        $statusIcon = 'fas fa-times-circle text-danger';
                                        $statusText = 'AUTO REJECT';
                                    } elseif ($rejectionStatus === 'proposed_reject') {
                                        $borderColor = '#ffc107'; // Yellow
                                        $backgroundColor = 'rgba(255, 193, 7, 0.05)';
                                        $answerBorderColor = '#ffc107';
                                        $statusIcon = 'fas fa-exclamation-triangle text-warning';
                                        $statusText = 'REVIEW REQUIRED';
                                    } else {
                                        $statusIcon = 'fas fa-check-circle text-success';
                                        $statusText = 'APPROVED';
                                    }
                                @endphp
                                
                                <div class="p-2 mb-3 answer-item" style="border: 2px solid {{ $borderColor }}; border-radius: 6px; background-color: {{ $backgroundColor }}; position: relative;">
                                    <!-- Status Badge -->
                                    <div class="position-absolute top-0 end-0 p-1" style="transform: translate(25%, -25%);">
                                        <span class="badge {{ $rejectionStatus === 'auto_reject' ? 'bg-danger' : ($rejectionStatus === 'proposed_reject' ? 'bg-warning' : 'bg-success') }} text-white" style="font-size: 0.6rem; font-weight: bold;">
                                            <i class="{{ $statusIcon }}" style="font-size: 0.5rem;"></i> {{ $statusText }}
                                        </span>
                                    </div>
                                    
                                    <div class="mb-1 question-header">
                                        <h6 style="color: {{ $borderColor }}; font-weight: 600; margin-bottom: 3px; font-size: 0.9rem;">
                                            {{ $response->question_text }}
                                        </h6>
                                    </div>
                                    <div class="answer-content">
                                        <div class="p-2 answer-text" style="background-color: white; border-radius: 4px; border-left: 3px solid {{ $answerBorderColor }};">
                                            <strong>Answer:</strong> {{ $response->formatted_answer }}
                                        </div>
                                        
                                        <!-- Rejection Reason (if applicable) -->
                                        @if($rejectionReason)
                                            <div class="mt-2 p-2" style="background-color: {{ $rejectionStatus === 'auto_reject' ? 'rgba(220, 53, 69, 0.1)' : 'rgba(255, 193, 7, 0.1)' }}; border-radius: 4px; border-left: 3px solid {{ $answerBorderColor }};">
                                                <small class="text-muted">
                                                    <i class="{{ $statusIcon }}" style="font-size: 0.7rem;"></i>
                                                    <strong>Reason:</strong> {{ $rejectionReason }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data-message text-muted text-center">
                            <p>No consultation questions answered yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Weight Tracking Section -->
        <div class="accordion-item border-0">
            <h2 class="accordion-header" id="headingFour">
                <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    <h5>Weight Tracking</h5>
                </button>
            </h2>
            <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#patientAccordion">
                <div class="accordion-body p-3">
                    @if(isset($weightData) && !empty($weightData))
                        {{-- Weight Stats --}}
                        <div class="row mb-3">
                            <div class="col-6 mb-2">
                                <div class="stat-item text-center p-2" style="background-color: rgba(83, 192, 202, 0.1); border-radius: 6px;">
                                    <div class="stat-value" style="font-size: 1.2rem; font-weight: bold; color: #53c0ca;">{{ $weightData['currentWeight'] ?? 0 }} kg</div>
                                    <div class="stat-label" style="font-size: 0.8rem; color: #666;">Current</div>
                                </div>
                            </div>
                            <div class="col-6 mb-2">
                                <div class="stat-item text-center p-2" style="background-color: rgba(83, 192, 202, 0.1); border-radius: 6px;">
                                    <div class="stat-value" style="font-size: 1.2rem; font-weight: bold; color: #53c0ca;">{{ $weightData['totalRecords'] ?? 0 }}</div>
                                    <div class="stat-label" style="font-size: 0.8rem; color: #666;">Records</div>
                                </div>
                            </div>
                        </div>

                        {{-- Recent Records --}}
                        <div class="recent-records">
                            <h6 class="mb-2" style="color: #53c0ca; font-size: 0.9rem;">Recent Records</h6>
                            @if(isset($weightData['recentRecords']) && $weightData['recentRecords']->count() > 0)
                                @foreach($weightData['recentRecords']->take(3) as $record)
                                    <div class="p-2 mb-2 border rounded record-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong style="font-size: 0.9rem;">{{ $record->weight }} kg</strong>
                                            <small class="text-muted d-block" style="font-size: 0.7rem;">{{ $record->recorded_date->format('M d') }}</small>
                                        </div>
                                        <div class="text-end">
                                            <small class="{{ $record->weight_difference > 0 ? 'text-danger' : 'text-success' }}" style="font-weight: bold; font-size: 0.8rem;">
                                                {{ $record->weight_difference > 0 ? '+' : '' }}{{ $record->weight_difference }} kg
                                            </small>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center text-muted py-2">
                                    <p style="font-size: 0.8rem;">No weight records yet</p>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="no-data-message text-muted text-center">
                            <p>No weight tracking data available.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal for Image Preview -->
        <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Image Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="previewImage" src="" alt="Preview" class="img-fluid rounded">
                    </div>
                </div>
            </div>
        </div>

        <!-- JS for image preview -->
        <script>
            function showImagePreview(imageSrc) {
                const previewImage = document.getElementById('previewImage');
                previewImage.src = imageSrc;
                const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
                modal.show();
            }
        </script>

        <!-- Order History Styles -->
        <style>
        .order-history {
            scrollbar-width: thin;
            scrollbar-color: #53c0ca rgba(83, 192, 202, 0.1);
        }

        .order-history::-webkit-scrollbar {
            width: 6px;
        }

        .order-history::-webkit-scrollbar-track {
            background: rgba(83, 192, 202, 0.1);
            border-radius: 3px;
        }

        .order-history::-webkit-scrollbar-thumb {
            background: #53c0ca;
            border-radius: 3px;
        }

        .order-history::-webkit-scrollbar-thumb:hover {
            background: #45a8b0;
        }

        .order-item {
            transition: all 0.2s ease;
        }

        .order-item:hover {
            background-color: rgba(83, 192, 202, 0.05) !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(83, 192, 202, 0.1);
        }

        .order-item .btn:hover {
            background-color: #45a8b0 !important;
            transform: scale(1.05);
        }

        /* Mobile Scroll Container Styles */
        .mobile-scroll-container {
            max-height: calc(100vh - 200px); /* Adjust based on mobile header height */
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 8px;
            scrollbar-width: thin;
            scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
        }

        .mobile-scroll-container::-webkit-scrollbar {
            width: 6px;
        }

        .mobile-scroll-container::-webkit-scrollbar-track {
            background: rgba(69, 169, 182, 0.1);
            border-radius: 3px;
        }

        .mobile-scroll-container::-webkit-scrollbar-thumb {
            background: #45A9B6;
            border-radius: 3px;
            transition: background 0.3s ease;
        }

        .mobile-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #3a8a96;
        }

        .mobile-scroll-container {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar for Firefox */
        @supports (scrollbar-width: thin) {
            .mobile-scroll-container {
                scrollbar-width: thin;
                scrollbar-color: #45A9B6 rgba(69, 169, 182, 0.1);
            }
        }

        /* Auto-Rejection Highlighting Styles */
        .answer-item {
            transition: all 0.3s ease;
            position: relative;
        }

        .answer-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Auto-reject styling (red) */
        .answer-item.auto-reject {
            border-color: #dc3545 !important;
            background-color: rgba(220, 53, 69, 0.05) !important;
            box-shadow: 0 0 0 1px rgba(220, 53, 69, 0.2);
        }

        .answer-item.auto-reject .answer-text {
            border-left-color: #dc3545 !important;
        }

        /* Proposed reject styling (yellow) */
        .answer-item.proposed-reject {
            border-color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.05) !important;
            box-shadow: 0 0 0 1px rgba(255, 193, 7, 0.2);
        }

        .answer-item.proposed-reject .answer-text {
            border-left-color: #ffc107 !important;
        }

        /* Approved styling (green) */
        .answer-item.approved {
            border-color: #53c0ca !important;
            background-color: rgba(83, 192, 202, 0.02) !important;
        }

        .answer-item.approved .answer-text {
            border-left-color: #53c0ca !important;
        }

        /* Status badge animations */
        .badge {
            animation: fadeInScale 0.3s ease-in-out;
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Rejection reason styling */
        .rejection-reason {
            animation: slideDown 0.3s ease-in-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Consultation answers scrollbar */
        .consultation-answers {
            scrollbar-width: thin;
            scrollbar-color: #53c0ca rgba(83, 192, 202, 0.1);
        }

        .consultation-answers::-webkit-scrollbar {
            width: 6px;
        }

        .consultation-answers::-webkit-scrollbar-track {
            background: rgba(83, 192, 202, 0.1);
            border-radius: 3px;
        }

        .consultation-answers::-webkit-scrollbar-thumb {
            background: #53c0ca;
            border-radius: 3px;
        }

        .consultation-answers::-webkit-scrollbar-thumb:hover {
            background: #45a8b0;
        }
        </style>
        </div>
        </div> <!-- End of mobile-scroll-container -->
    </div>
</div>


