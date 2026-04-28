/**
 * Consultation Re-Order JavaScript
 * Handles the entire re-order consultation flow
 * Version: 2.0
 */

// Global variables - will be initialized from blade template
let fixedShippingCost;
let orderItems;
let saveAnswersUrl;
let saveMediaUrl;
let currentTab = 'questions';
let consultationData = {
    answers: {},
    mediaFiles: [],
    selectedProducts: [],
    tabsCompleted: {
        questions: false,
        medication: false,
        media: false,
        products: false
    },
    medicationChoice: null,
    switchToMedication: null,
    currentMedication: null
};

// ========================================
// INITIALIZATION
// ========================================
function initializeConsultationReorder(config) {
    fixedShippingCost = config.fixedShippingCost;
    orderItems = config.orderItems;
    saveAnswersUrl = config.saveAnswersUrl;
    saveMediaUrl = config.saveMediaUrl;

    consultationData.currentMedication = detectCurrentMedication();

    initializeEventListeners();
    initializeHealthStatusConfirmation();
    initializeMedicationSelectionButtons();
    updateCurrentMedicationDisplay();
    updateBodyPhotosStatus();
}

// ========================================
// MEDICATION DETECTION
// ========================================
function detectCurrentMedication() {
    const originalItems = orderItems.filter(item => item.is_original === true);

    console.log('Detecting current medication from order items:', originalItems);

    for (let item of originalItems) {
        const productName = item.name.toLowerCase();

        // Check for Mounjaro
        if (productName.includes('mounjaro') || productName.includes('tirzepatide')) {
            const doseMatch = item.name.match(/(\d+\.?\d*)\s*mg/i);
            return {
                name: 'Mounjaro',
                fullName: item.name,
                dose: doseMatch ? doseMatch[1] + 'mg' : 'Unknown',
                duration: '4 weeks',
                lastPrescribed: 'Previous Order'
            };
        }

        // Check for Wegovy
        if (productName.includes('wegovy') || productName.includes('semaglutide')) {
            const doseMatch = item.name.match(/(\d+\.?\d*)\s*mg/i);
            return {
                name: 'Wegovy',
                fullName: item.name,
                dose: doseMatch ? doseMatch[1] + 'mg' : 'Unknown',
                duration: '4 weeks',
                lastPrescribed: 'Previous Order'
            };
        }
    }

    // Default if no medication found
    if (originalItems.length > 0) {
        return {
            name: 'Previous Order',
            fullName: originalItems[0].name,
            dose: '',
            duration: '',
            lastPrescribed: 'Previous Order'
        };
    }

    return {
        name: 'No medication',
        fullName: 'No previous medication found',
        dose: '',
        duration: '',
        lastPrescribed: ''
    };
}

// ========================================
// EVENT LISTENERS
// ========================================
function initializeEventListeners() {
    // Tab change events
    document.querySelectorAll('#consultationTabs button[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', function(event) {
            const targetTab = event.target.getAttribute('data-bs-target').replace('#', '');
            currentTab = targetTab;

            // When products tab is shown, apply medication filtering
            if (targetTab === 'products') {
                applyMedicationFiltering();
            }

            updateSummary();
        });
    });

    // Product selection events
    document.addEventListener('change', function(e) {
        if (e.target && e.target.classList.contains('item-checkbox')) {
            handleCheckboxChange(e.target);
        }
    });

    document.addEventListener('input', function(e) {
        if (e.target && e.target.classList.contains('quantity-input')) {
            validateQuantityInput(e.target);
            updateOrderSummary();
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.qty-minus')) {
            e.preventDefault();
            const btn = e.target.closest('.qty-minus');
            const itemId = btn.getAttribute('data-item-id');
            changeQuantity(itemId, -1);
        }

        if (e.target.closest('.qty-plus')) {
            e.preventDefault();
            const btn = e.target.closest('.qty-plus');
            const itemId = btn.getAttribute('data-item-id');
            changeQuantity(itemId, 1);
        }
    });

    // File upload events
    const bodyPhotosInput = document.getElementById('body-photos-input');
    if (bodyPhotosInput) {
        bodyPhotosInput.addEventListener('change', function(e) {
            handleFileUpload(e.target.files, 'body-photos');
        });
    }

    const verificationInput = document.getElementById('verification-input');
    if (verificationInput) {
        verificationInput.addEventListener('change', function(e) {
            handleFileUpload(e.target.files, 'verification');
        });
    }

    // Form submission
    const submitBtn = document.getElementById('submit-consultation-order');
    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            handleFormSubmission();
        });
    }

    // Initialize product filtering and selection
    initializeProductControls();

    // Update order summary on page load
    updateOrderSummary();
}

// ========================================
// MEDICATION DISPLAY
// ========================================
function updateCurrentMedicationDisplay() {
    const currentMed = consultationData.currentMedication;
    if (!currentMed) return;

    console.log('Current Medication:', currentMed);

    // Update display in main medication tab
    const displayMedNameFull = document.getElementById('display-current-medication-full');
    const displayDurationFull = document.getElementById('display-duration-full');

    if (displayMedNameFull) {
        displayMedNameFull.textContent = currentMed.fullName;
    }
    if (displayDurationFull) {
        displayDurationFull.textContent = currentMed.duration;
    }
}

// ========================================
// MEDICATION SELECTION BUTTONS
// ========================================
function initializeMedicationSelectionButtons() {
    const continueSameMedBtn = document.getElementById('continue-same-med-btn-main');
    const switchMedicationBtn = document.getElementById('switch-medication-btn-main');

    if (continueSameMedBtn) {
        continueSameMedBtn.addEventListener('click', function() {
            continueSameMedBtn.classList.add('active');
            switchMedicationBtn.classList.remove('active');

            consultationData.medicationChoice = 'continue';
            consultationData.tabsCompleted['medication'] = true;

            const medicationBadge = document.getElementById('medication-badge');
            if (medicationBadge) medicationBadge.classList.remove('d-none');

            const mediaTab = document.getElementById('media-tab');
            if (mediaTab) mediaTab.disabled = false;

            setTimeout(() => {
                goToTab('media');
                showSuccessMessage('Continuing with ' + consultationData.currentMedication.name);
            }, 500);
        });
    }

    if (switchMedicationBtn) {
        switchMedicationBtn.addEventListener('click', function() {
            switchMedicationBtn.classList.add('active');
            continueSameMedBtn.classList.remove('active');

            consultationData.medicationChoice = 'switch';

            // Determine target medication
            const currentMed = consultationData.currentMedication.name;
            let targetMedication;
            if (currentMed === 'Wegovy' || currentMed.includes('Wegovy')) {
                targetMedication = 'Mounjaro';
            } else if (currentMed === 'Mounjaro' || currentMed.includes('Mounjaro')) {
                targetMedication = 'Wegovy';
            } else {
                targetMedication = 'Wegovy';
            }

            consultationData.switchToMedication = targetMedication;
            consultationData.tabsCompleted['medication'] = true;

            const medicationBadge = document.getElementById('medication-badge');
            if (medicationBadge) medicationBadge.classList.remove('d-none');

            const mediaTab = document.getElementById('media-tab');
            if (mediaTab) mediaTab.disabled = false;

            setTimeout(() => {
                goToTab('media');
                showSuccessMessage('Switching to ' + targetMedication);
            }, 500);
        });
    }
}

// ========================================
// HEALTH STATUS CONFIRMATION
// ========================================
function initializeHealthStatusConfirmation() {
    const noBtn = document.getElementById('health-status-no');
    const yesBtn = document.getElementById('health-status-yes');
    const backToConfirmationBtn = document.getElementById('back-to-confirmation-btn');

    if (noBtn) {
        noBtn.addEventListener('click', function() {
            noBtn.classList.add('active');
            yesBtn.classList.remove('active');

            consultationData.answers['health_status'] = {
                type: 'radio',
                value: 'no',
                details: ''
            };

            setTimeout(() => {
                consultationData.tabsCompleted['questions'] = true;
                const questionsBadge = document.getElementById('questions-badge');
                if (questionsBadge) questionsBadge.classList.remove('d-none');

                const medicationTab = document.getElementById('medication-tab');
                if (medicationTab) medicationTab.disabled = false;

                goToTab('medication');
            }, 500);
        });
    }

    if (yesBtn) {
        yesBtn.addEventListener('click', function() {
            yesBtn.classList.add('active');
            noBtn.classList.remove('active');

            setTimeout(() => {
                document.getElementById('health-confirmation-view').style.display = 'none';
                document.getElementById('health-changes-input-view').style.display = 'block';
                document.getElementById('health-changes-details').focus();
            }, 500);
        });
    }

    if (backToConfirmationBtn) {
        backToConfirmationBtn.addEventListener('click', function() {
            document.getElementById('health-confirmation-view').style.display = 'block';
            document.getElementById('health-changes-input-view').style.display = 'none';

            if (noBtn) noBtn.classList.remove('active');
            if (yesBtn) yesBtn.classList.remove('active');
        });
    }

    // Health Changes Textarea
    const healthChangesTextarea = document.getElementById('health-changes-details');
    const charCount = document.getElementById('char-count');
    const healthChangesSaveBtn = document.getElementById('health-changes-save-btn');

    if (healthChangesTextarea && charCount && healthChangesSaveBtn) {
        healthChangesTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            healthChangesSaveBtn.disabled = length < 10;
        });

        healthChangesSaveBtn.addEventListener('click', function() {
            const healthChangesText = healthChangesTextarea.value.trim();

            if (healthChangesText.length < 10) {
                alert('Please provide more details about your health changes (at least 10 characters).');
                return;
            }

            healthChangesSaveBtn.disabled = true;
            const originalText = healthChangesSaveBtn.innerHTML;
            healthChangesSaveBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...';

            consultationData.answers['health_status'] = {
                type: 'textarea',
                value: 'yes',
                details: healthChangesText
            };

            // Save to database via AJAX
            fetch(saveAnswersUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    answers: {
                        'health_status': {
                            type: 'textarea',
                            value: 'yes',
                            details: healthChangesText
                        }
                    }
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccessMessage('Health changes saved successfully!');
                    consultationData.tabsCompleted['questions'] = true;

                    const questionsBadge = document.getElementById('questions-badge');
                    if (questionsBadge) questionsBadge.classList.remove('d-none');

                    const medicationTab = document.getElementById('medication-tab');
                    if (medicationTab) medicationTab.disabled = false;

                    setTimeout(() => goToTab('medication'), 300);
                } else {
                    alert('Failed to save health changes: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error saving health changes:', error);
                alert('Error saving health changes. Please try again.');
            })
            .finally(() => {
                healthChangesSaveBtn.disabled = false;
                healthChangesSaveBtn.innerHTML = originalText;
            });
        });
    }
}

// ========================================
// MEDICATION FILTERING
// ========================================
function applyMedicationFiltering() {
    const medicationChoice = consultationData.medicationChoice;
    const currentMed = consultationData.currentMedication;

    console.log('Applying medication filtering:', {
        choice: medicationChoice,
        currentMedication: currentMed?.name,
        switchToMedication: consultationData.switchToMedication
    });

    if (!medicationChoice) {
        console.log('No medication choice made yet');
        return;
    }

    const productItems = document.querySelectorAll('.product-item');

    if (medicationChoice === 'continue') {
        const medicationName = currentMed.name;

        productItems.forEach(item => {
            const productName = item.getAttribute('data-name').toLowerCase();

            if (productName.includes(medicationName.toLowerCase())) {
                item.style.display = 'block';
            }
            else if (productName.includes('wegovy') || productName.includes('mounjaro') || productName.includes('saxenda') || productName.includes('tirzepatide') || productName.includes('semaglutide')) {
                item.style.display = 'none';
            }
            else {
                item.style.display = 'block';
            }
        });

        console.log('Filtered products to show only:', medicationName);
        showContinueMedicationGuidance();

    } else if (medicationChoice === 'switch') {
        const targetMedication = consultationData.switchToMedication;

        productItems.forEach(item => {
            const productName = item.getAttribute('data-name').toLowerCase();

            if (productName.includes(targetMedication.toLowerCase())) {
                item.style.display = 'block';
            }
            else if (productName.includes('wegovy') || productName.includes('mounjaro') || productName.includes('saxenda') || productName.includes('tirzepatide') || productName.includes('semaglutide')) {
                item.style.display = 'none';
            }
            else {
                item.style.display = 'block';
            }
        });

        console.log('Filtered products to show only:', targetMedication);
        showSwitchMedicationFlow();
    }
}

// ========================================
// MEDICATION GUIDANCE
// ========================================
function showContinueMedicationGuidance() {
    const currentMed = consultationData.currentMedication;
    const progressionInfo = getDoseProgression(currentMed.name, currentMed.dose);

    filterProductsByMedicationType(currentMed.name);
    highlightRecommendedProducts(currentMed.name, progressionInfo.nextDose);

    // Show dose tracking table
    showDoseProgressionTracker(currentMed, progressionInfo);

    const guidanceHTML = `
        <div class="col-12">
            <div class="alert alert-primary border-primary mb-4" id="medication-guidance-alert">
                <div class="mb-3">
                    <h6 class="alert-heading mb-2">
                        <i class="bx bx-capsule"></i> <strong>Your Current Regimen: ${currentMed.fullName}</strong>
                    </h6>
                    <p class="mb-0 text-muted small">Last prescribed: ${currentMed.lastPrescribed}</p>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-7">
                        <h6 class="mb-3"><strong>Dose Selection Guidance:</strong></h6>
                        <div class="mb-3">
                            <strong><i class="bx bx-up-arrow-alt text-success"></i> Increase Dose:</strong>
                            <p class="mb-0 small">If you have tolerated your current dose well with minimal side effects and your weight loss has plateaued.</p>
                        </div>
                        <div class="mb-3">
                            <strong><i class="bx bx-minus text-info"></i> Stay on Same Dose:</strong>
                            <p class="mb-0 small">If you are still experiencing some side effects or continuing to lose weight steadily.</p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="dose-progression-guide">
                            <h6 class="mb-3"><strong>Standard Dose Progression:</strong></h6>
                            <div class="progression-table">
                                ${generateProgressionTable(currentMed.name, currentMed.dose, progressionInfo)}
                            </div>
                            ${progressionInfo.nextDose ? `
                                <div class="recommended-next-dose mt-3">
                                    <div class="text-center p-2 bg-success bg-opacity-10 rounded">
                                        <small class="text-success fw-bold">Recommended Next Dose:</small>
                                        <div class="fw-bold text-success">${progressionInfo.nextDose}</div>
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    const productsView = document.getElementById('products-selection-view');
    const firstChild = productsView?.querySelector('.row');
    if (firstChild) {
        const existingGuidance = document.getElementById('medication-guidance-alert');
        if (existingGuidance) {
            existingGuidance.closest('.col-12').remove();
        }
        firstChild.insertAdjacentHTML('afterbegin', guidanceHTML);
    }
}

function showSwitchMedicationFlow() {
    const currentMed = consultationData.currentMedication;

    let targetMedication;
    if (currentMed.name === 'Wegovy' || currentMed.name.includes('Wegovy')) {
        targetMedication = 'Mounjaro';
    } else if (currentMed.name === 'Mounjaro' || currentMed.name.includes('Mounjaro')) {
        targetMedication = 'Wegovy';
    } else {
        targetMedication = 'Wegovy';
    }

    // Show conversion tracking table
    showConversionTracker(currentMed, targetMedication);

    // Generate conversion table rows
    let conversionTableRows = '';

    if (targetMedication === 'Mounjaro') {
        const conversions = {
            '0.25mg': '2.5mg',
            '0.5mg': '2.5mg',
            '1mg': '5mg',
            '1.7mg': '7.5mg',
            '2.4mg': '10mg'
        };

        Object.entries(conversions).forEach(([wegovyDose, mounjaroDose]) => {
            const isCurrentDose = currentMed.dose === wegovyDose;
            const highlightClass = isCurrentDose ? 'table-success' : '';
            const star = isCurrentDose ? '<i class="bx bx-star text-warning"></i> ' : '';

            conversionTableRows += `
                <tr class="${highlightClass}">
                    <td class="fw-bold">${wegovyDose}${isCurrentDose ? ' <span class="badge bg-primary">Current</span>' : ''}</td>
                    <td class="fw-bold">${star}${mounjaroDose}${isCurrentDose ? ' <span class="badge bg-success">Recommended</span>' : ''}</td>
                </tr>
            `;
        });
    } else {
        const conversions = {
            '2.5mg': '0.5mg',
            '5mg': '1mg',
            '7.5mg': '1.7mg',
            '10mg': '2.4mg',
            '12.5mg': '2.4mg',
            '15mg': '2.4mg'
        };

        Object.entries(conversions).forEach(([mounjaroDose, wegovyDose]) => {
            const isCurrentDose = currentMed.dose === mounjaroDose;
            const highlightClass = isCurrentDose ? 'table-success' : '';
            const star = isCurrentDose ? '<i class="bx bx-star text-warning"></i> ' : '';

            conversionTableRows += `
                <tr class="${highlightClass}">
                    <td class="fw-bold">${mounjaroDose}${isCurrentDose ? ' <span class="badge bg-primary">Current</span>' : ''}</td>
                    <td class="fw-bold">${star}${wegovyDose}${isCurrentDose ? ' <span class="badge bg-success">Recommended</span>' : ''}</td>
                </tr>
            `;
        });
    }

    const recommendedDose = getRecommendedSwitchDose(currentMed.name, targetMedication, currentMed.dose);
    filterProductsByMedicationType(targetMedication);
    highlightRecommendedProducts(targetMedication, recommendedDose);

    const switchHTML = `
        <div class="col-12">
            <div class="alert alert-primary border-primary mb-4" id="medication-guidance-alert">
                <div class="mb-3">
                    <h6 class="alert-heading mb-2">
                        <i class="bx bx-transfer"></i> <strong>Switching from ${currentMed.name} to ${targetMedication}</strong>
                    </h6>
                    <p class="mb-0 text-muted small">You're currently on ${currentMed.fullName} from your previous order</p>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <h6 class="mb-3"><strong>Dose Conversion Guide:</strong></h6>
                        <div class="conversion-table-container">
                            <table class="conversion-table-small">
                                <thead>
                                    <tr>
                                        <th>Current ${currentMed.name} Dose</th>
                                        <th>Recommended ${targetMedication} Starting Dose</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${conversionTableRows}
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-2">
                            <p class="small text-muted mb-0">
                                <i class="bx bx-info-circle"></i>
                                ${currentMed.dose ? `Based on your current dose (${currentMed.dose}), the recommended starting dose for ${targetMedication} is <strong>${recommendedDose || 'shown above'}</strong>.` : `Recommended starting dose for ${targetMedication} is shown above.`}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

    const productsView = document.getElementById('products-selection-view');
    const firstChild = productsView?.querySelector('.row');
    if (firstChild) {
        const existingGuidance = document.getElementById('medication-guidance-alert');
        if (existingGuidance) {
            existingGuidance.closest('.col-12').remove();
        }
        firstChild.insertAdjacentHTML('afterbegin', switchHTML);
    }
}

// ========================================
// DOSE PROGRESSION
// ========================================
function getDoseProgression(medication, currentDose) {
    const progressions = {
        'Wegovy': ['0.25mg', '0.5mg', '1mg', '1.7mg', '2.4mg'],
        'Mounjaro': ['2.5mg', '5mg', '7.5mg', '10mg', '12.5mg', '15mg']
    };

    let actualMedication = medication;
    if (medication === 'Previous Order' || medication === 'No medication') {
        const currentMed = consultationData.currentMedication;
        if (currentMed.fullName.toLowerCase().includes('wegovy')) {
            actualMedication = 'Wegovy';
        } else if (currentMed.fullName.toLowerCase().includes('mounjaro')) {
            actualMedication = 'Mounjaro';
        } else {
            actualMedication = 'Wegovy';
        }
    }

    const doses = progressions[actualMedication] || progressions['Wegovy'];
    const currentIndex = doses.indexOf(currentDose);

    return {
        allDoses: doses,
        currentIndex: currentIndex,
        previousDose: currentIndex > 0 ? doses[currentIndex - 1] : null,
        nextDose: currentIndex >= 0 && currentIndex < doses.length - 1 ? doses[currentIndex + 1] : null,
        isMaxDose: currentIndex === doses.length - 1
    };
}

function generateProgressionTable(medication, currentDose, progressionInfo) {
    let html = '<div class="progression-steps">';

    if (!progressionInfo.allDoses || progressionInfo.allDoses.length === 0) {
        html += '<div class="text-muted text-center p-3">No progression data available</div>';
    } else {
        progressionInfo.allDoses.forEach((dose, index) => {
            const isCurrent = dose === currentDose;
            const isPrevious = progressionInfo.currentIndex !== -1 && index < progressionInfo.currentIndex;
            const isNext = dose === progressionInfo.nextDose;

            let stepClass = 'progression-step';
            let icon = '';
            let label = '';

            if (isCurrent) {
                stepClass += ' current';
                icon = '<i class="bx bx-check-circle text-success"></i>';
                label = '<small class="text-success fw-bold">Current</small>';
            } else if (isNext) {
                stepClass += ' next';
                icon = '<i class="bx bx-right-arrow-alt text-primary"></i>';
                label = '<small class="text-primary fw-bold">Recommended Next</small>';
            } else if (isPrevious) {
                stepClass += ' completed';
                icon = '<i class="bx bx-check text-muted"></i>';
                label = '<small class="text-muted">Completed</small>';
            }

            html += `
                <div class="${stepClass}">
                    <div class="step-number">${index + 1}</div>
                    <div class="step-dose fw-bold">${dose}</div>
                    ${label}
                    ${icon}
                </div>
            `;
        });
    }

    html += '</div>';
    return html;
}

function getRecommendedSwitchDose(fromMed, toMed, currentDose) {
    const conversions = {
        'Wegovy_to_Mounjaro': {
            '0.25mg': '2.5mg',
            '0.5mg': '2.5mg',
            '1mg': '5mg',
            '1.7mg': '7.5mg',
            '2.4mg': '10mg'
        },
        'Mounjaro_to_Wegovy': {
            '2.5mg': '0.5mg',
            '5mg': '1mg',
            '7.5mg': '1.7mg',
            '10mg': '2.4mg',
            '12.5mg': '2.4mg',
            '15mg': '2.4mg'
        }
    };

    const conversionKey = `${fromMed}_to_${toMed}`;
    return conversions[conversionKey]?.[currentDose] || null;
}

function highlightRecommendedProducts(medication, recommendedDose) {
    if (!recommendedDose) return;

    const productCards = document.querySelectorAll('.product-card-box');

    productCards.forEach(card => {
        const productId = card.getAttribute('data-product-id');
        const productItem = orderItems.find(item => item.id == productId);

        if (productItem) {
            const productName = productItem.name.toLowerCase();

            if (productName.includes(medication.toLowerCase()) && productName.includes(recommendedDose.toLowerCase())) {
                // Just add the recommended-product class for styling
                // Badge display removed as per user request
                card.classList.add('recommended-product');

                // Optional: Add a subtle border highlight instead of badge
                // card.style.borderColor = '#28a745';
                // card.style.boxShadow = '0 0 15px rgba(40, 167, 69, 0.3)';
            }
        }
    });
}

function filterProductsByMedicationType(medicationType) {
    const productItems = document.querySelectorAll('.product-item');

    productItems.forEach(item => {
        const productName = item.getAttribute('data-name').toLowerCase();

        if (productName.includes(medicationType.toLowerCase())) {
            item.style.display = 'block';
        }
        else if (productName.includes('wegovy') || productName.includes('mounjaro') || productName.includes('saxenda')) {
            item.style.display = 'none';
        }
        else {
            item.style.display = 'block';
        }
    });
}

// ========================================
// PRODUCT CONTROLS
// ========================================
function initializeProductControls() {
    // Product controls removed - products are automatically filtered by medication choice
    // All relevant products are shown without manual filtering
}

// ========================================
// FILE UPLOAD & MEDIA
// ========================================
async function handleFileUpload(files, type) {
    if (type === 'body-photos') {
        const currentBodyPhotos = consultationData.mediaFiles.filter(f => f.type === 'body-photos').length;
        if (currentBodyPhotos + files.length > 3) {
            alert(`You can only upload 3 body photos. You currently have ${currentBodyPhotos} photos uploaded.`);
            return;
        }
    }

    // Show compression progress
    const progressDiv = showCompressionProgress();

    try {
        const filesToProcess = Array.from(files).filter(file => {
            if (!file.type.startsWith('image/')) {
                alert(`File ${file.name} must be an image (JPG, PNG, etc.)`);
                return false;
            }
            return true;
        });

        // Compress images before adding to files
        const compressedFiles = await compressImages(
            filesToProcess,
            {
                maxWidth: 1920,
                maxHeight: 1920,
                quality: 0.8,
                maxSizeMB: 2
            },
            (progress) => {
                updateCompressionProgress(progressDiv, progress);
            }
        );

        compressedFiles.forEach(file => {
            const fileData = {
                file: file,
                type: type,
                preview: URL.createObjectURL(file),
                name: file.name
            };
            consultationData.mediaFiles.push(fileData);
            showFilePreview(fileData);
        });

        hideCompressionProgress(progressDiv);
        updateBodyPhotosStatus();
        updateSummary();

        const totalSizeKB = compressedFiles.reduce((sum, f) => sum + f.size, 0) / 1024;
        showSuccessMessage(`${compressedFiles.length} image(s) optimized (${totalSizeKB.toFixed(0)} KB total)`);

    } catch (error) {
        console.error('Error processing images:', error);
        hideCompressionProgress(progressDiv);
        alert('Error processing images. Please try again.');
    }
}

function updateBodyPhotosStatus() {
    const bodyPhotos = consultationData.mediaFiles.filter(f => f.type === 'body-photos');
    const bodyPhotosCount = bodyPhotos.length;
    const statusElement = document.getElementById('body-photos-status');
    const continueBtn = document.getElementById('media-continue-btn');

    if (statusElement) {
        if (bodyPhotosCount === 3) {
            statusElement.className = 'alert alert-success small py-2';
            statusElement.innerHTML = '<i class="bx bx-check-circle"></i> <strong>3/3</strong> required photos uploaded ✓';
        } else if (bodyPhotosCount > 0) {
            statusElement.className = 'alert alert-warning small py-2';
            statusElement.innerHTML = `<i class="bx bx-info-circle"></i> <strong>${bodyPhotosCount}/3</strong> required photos uploaded`;
        } else {
            statusElement.className = 'alert alert-warning small py-2';
            statusElement.innerHTML = '<i class="bx bx-info-circle"></i> <strong>0/3</strong> required photos uploaded';
        }
    }

    if (continueBtn) {
        continueBtn.disabled = bodyPhotosCount < 3;
    }
}

function showFilePreview(fileData) {
    const previewContainer = document.getElementById(fileData.type + '-preview');
    const fileIndex = consultationData.mediaFiles.length - 1;
    const previewDiv = document.createElement('div');
    previewDiv.className = 'file-preview mb-2';
    previewDiv.setAttribute('data-file-index', fileIndex);

    let photoLabel = '';
    if (fileData.type === 'body-photos') {
        const bodyPhotosCount = consultationData.mediaFiles.filter(f => f.type === 'body-photos').length;
        const photoLabels = ['Front Body', 'Side Body', 'Selfie'];
        photoLabel = photoLabels[bodyPhotosCount - 1] || `Photo ${bodyPhotosCount}`;
    }

    previewDiv.innerHTML = `
        <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded">
            <div class="d-flex align-items-center">
                ${fileData.type === 'body-photos' ?
                    `<img src="${fileData.preview}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" class="me-2">` :
                    `<i class="bx bx-file me-2 fs-4"></i>`
                }
                <div>
                    ${fileData.type === 'body-photos' ?
                        `<span class="badge bg-success me-2">${photoLabel}</span>` :
                        ''
                    }
                    <span class="small d-block">${fileData.name}</span>
                    <span class="text-muted" style="font-size: 0.75rem;">${formatFileSize(fileData.file.size)}</span>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile(${fileIndex})">
                <i class="bx bx-x"></i>
            </button>
        </div>
    `;
    previewContainer.appendChild(previewDiv);
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

function removeFile(fileIndex) {
    consultationData.mediaFiles.splice(fileIndex, 1);

    document.getElementById('body-photos-preview').innerHTML = '';
    document.getElementById('verification-preview').innerHTML = '';

    updateBodyPhotosStatus();

    consultationData.mediaFiles.forEach((fileData, index) => {
        const previewContainer = document.getElementById(fileData.type + '-preview');
        if (!previewContainer) return;

        const previewDiv = document.createElement('div');
        previewDiv.className = 'file-preview mb-2';
        previewDiv.setAttribute('data-file-index', index);

        let photoLabel = '';
        if (fileData.type === 'body-photos') {
            const bodyPhotosBeforeThis = consultationData.mediaFiles.filter((f, i) => f.type === 'body-photos' && i <= index).length;
            const photoLabels = ['Front Body', 'Side Body', 'Selfie'];
            photoLabel = photoLabels[bodyPhotosBeforeThis - 1] || `Photo ${bodyPhotosBeforeThis}`;
        }

        previewDiv.innerHTML = `
            <div class="d-flex align-items-center justify-content-between p-2 bg-light rounded">
                <div class="d-flex align-items-center">
                    ${fileData.type === 'body-photos' ?
                        `<img src="${fileData.preview}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" class="me-2">` :
                        `<i class="bx bx-file me-2 fs-4"></i>`
                    }
                    <div>
                        ${fileData.type === 'body-photos' ?
                            `<span class="badge bg-success me-2">${photoLabel}</span>` :
                            ''
                        }
                        <span class="small d-block">${fileData.name}</span>
                        <span class="text-muted" style="font-size: 0.75rem;">${formatFileSize(fileData.file.size)}</span>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile(${index})">
                    <i class="bx bx-x"></i>
                </button>
            </div>
        `;
        previewContainer.appendChild(previewDiv);
    });

    updateSummary();
}

// ========================================
// PRODUCT SELECTION
// ========================================
function handleCheckboxChange(checkbox) {
    const itemId = checkbox.value;
    const quantityControls = document.getElementById('qty-controls-' + itemId);
    const quantityInput = document.getElementById('qty-input-' + itemId);
    const productCard = document.querySelector(`[data-product-id="${itemId}"]`);

    if (checkbox.checked) {
        if (quantityControls) {
            quantityControls.style.display = 'block';
            quantityInput.disabled = false;
        }
        if (productCard) productCard.classList.add('selected');
    } else {
        if (quantityControls) {
            quantityControls.style.display = 'none';
            quantityInput.disabled = true;
        }
        if (productCard) productCard.classList.remove('selected');
    }

    updateOrderSummary();
    updateTabNavigation();
}

function changeQuantity(itemId, change) {
    const input = document.getElementById('qty-input-' + itemId);
    if (!input) return;

    const currentVal = parseInt(input.value) || 1;
    const min = parseInt(input.getAttribute('min')) || 1;
    const max = parseInt(input.getAttribute('max')) || 999;

    let newVal = currentVal + change;
    if (newVal < min) newVal = min;
    if (newVal > max) newVal = max;

    input.value = newVal;
    updateOrderSummary();
}

function validateQuantityInput(input) {
    const min = parseInt(input.getAttribute('min')) || 1;
    const max = parseInt(input.getAttribute('max')) || 999;
    let val = parseInt(input.value);

    if (isNaN(val) || val < min) val = min;
    if (val > max) {
        val = max;
        alert(`Maximum available quantity is ${max}`);
    }

    input.value = val;
}

// ========================================
// ORDER SUMMARY
// ========================================
function updateOrderSummary() {
    let selectedCount = 0;
    let subtotal = 0;
    let itemsList = '';

    const checkedBoxes = document.querySelectorAll('.item-checkbox:checked');

    checkedBoxes.forEach(function(checkbox) {
        const itemId = checkbox.value;
        const price = parseFloat(checkbox.getAttribute('data-price')) || 0;
        const name = checkbox.getAttribute('data-name') || 'Unknown Item';
        const quantityInput = document.getElementById('qty-input-' + itemId);

        if (quantityInput) {
            const quantity = parseInt(quantityInput.value) || 0;
            const itemTotal = price * quantity;

            selectedCount++;
            subtotal += itemTotal;

            itemsList += `
                <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-light rounded">
                    <div>
                        <strong>${name}</strong>
                        <small class="text-muted d-block">Quantity: ${quantity}</small>
                    </div>
                    <strong>£${itemTotal.toFixed(2)}</strong>
                </div>
            `;
        }
    });

    const shippingCost = selectedCount > 0 ? fixedShippingCost : 0;
    const total = subtotal + shippingCost;

    document.getElementById('selected-count').textContent = selectedCount;
    document.getElementById('subtotal').textContent = '£' + subtotal.toFixed(2);
    document.getElementById('total').textContent = '£' + total.toFixed(2);

    const selectedItemsList = document.getElementById('selected-items-list');
    if (selectedCount > 0) {
        selectedItemsList.innerHTML = itemsList;
    } else {
        selectedItemsList.innerHTML = '<p class="text-muted">No items selected</p>';
    }

    consultationData.selectedProducts = [];
    checkedBoxes.forEach(function(checkbox) {
        const itemId = checkbox.value;
        const quantityInput = document.getElementById('qty-input-' + itemId);
        if (quantityInput) {
            consultationData.selectedProducts.push({
                product_id: parseInt(itemId),
                quantity: parseInt(quantityInput.value) || 0
            });
        }
    });
}

// ========================================
// NAVIGATION
// ========================================
function updateTabNavigation() {
    const questionsAnswered = Object.keys(consultationData.answers).length > 0;
    const productsSelected = consultationData.selectedProducts.length > 0;

    const questionsSaveBtn = document.getElementById('questions-save-btn');
    const productsContinueBtn = document.getElementById('products-continue-btn');
    const submitBtn = document.getElementById('submit-consultation-order');

    if (questionsSaveBtn) questionsSaveBtn.disabled = !questionsAnswered;
    if (productsContinueBtn) productsContinueBtn.disabled = !productsSelected;
    if (submitBtn) submitBtn.disabled = !productsSelected;
}

function updateSummary() {
    const answersCount = Object.keys(consultationData.answers).length;
    document.getElementById('answers-count').textContent = answersCount;

    const mediaCount = consultationData.mediaFiles.length;
    document.getElementById('media-count').textContent = mediaCount;
}

function goToTab(tabName) {
    const tabElement = document.getElementById(tabName + '-tab');
    if (tabElement) {
        const tab = new bootstrap.Tab(tabElement);
        tab.show();
    }
}

function goToPreviousTab() {
    const tabs = ['questions', 'medication', 'media', 'products', 'checkout'];
    const currentIndex = tabs.indexOf(currentTab);

    if (currentIndex > 0) {
        goToTab(tabs[currentIndex - 1]);
    }
}

function proceedToNextTab(currentStep) {
    consultationData.tabsCompleted[currentStep] = true;

    const badge = document.getElementById(currentStep + '-badge');
    if (badge) badge.classList.remove('d-none');

    let nextTab;
    switch(currentStep) {
        case 'questions':
            nextTab = 'medication';
            break;
        case 'medication':
            nextTab = 'media';
            break;
        case 'media':
            nextTab = 'products';
            break;
        case 'products':
            nextTab = 'checkout';
            updateSummary();
            updateOrderSummary();
            break;
    }

    if (nextTab) {
        const nextTabButton = document.getElementById(nextTab + '-tab');
        if (nextTabButton) nextTabButton.disabled = false;
        goToTab(nextTab);
    }
}

function saveAndContinue(currentStep, skip = false) {
    if (currentStep === 'questions' && !skip) {
        saveQuestionsViaAjax()
            .then(() => proceedToNextTab(currentStep))
            .catch((error) => alert('Failed to save answers: ' + error.message));
    }
    else if (currentStep === 'media') {
        const bodyPhotos = consultationData.mediaFiles.filter(f => f.type === 'body-photos');
        if (bodyPhotos.length < 3) {
            alert('Please upload all 3 required body photos (Front, Side, Selfie) before continuing.');
            return;
        }

        saveMediaViaAjax()
            .then(() => proceedToNextTab(currentStep))
            .catch((error) => alert('Failed to upload files: ' + error.message));
    }
    else {
        proceedToNextTab(currentStep);
    }
}

function saveQuestionsViaAjax() {
    return new Promise((resolve, reject) => {
        const saveBtn = document.getElementById('questions-save-btn');
        const originalText = saveBtn.innerHTML;

        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...';

        fetch(saveAnswersUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                answers: consultationData.answers
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessMessage('Answers saved successfully!');
                resolve(data);
            } else {
                reject(new Error(data.message || 'Failed to save answers'));
            }
        })
        .catch(error => {
            console.error('Error saving answers:', error);
            reject(error);
        })
        .finally(() => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
        });
    });
}

function saveMediaViaAjax() {
    return new Promise((resolve, reject) => {
        if (consultationData.mediaFiles.length === 0) {
            showSuccessMessage('No files to upload - continuing to next step');
            resolve({ success: true, message: 'No files to upload' });
            return;
        }

        const continueBtn = document.getElementById('media-continue-btn');
        const btnText = document.getElementById('media-btn-text');
        const originalText = btnText.innerHTML;

        continueBtn.disabled = true;

        const formData = new FormData();

        const bodyPhotos = consultationData.mediaFiles.filter(f => f.type === 'body-photos');
        const verificationDocs = consultationData.mediaFiles.filter(f => f.type === 'verification');

        bodyPhotos.forEach((fileData) => formData.append('body_photos[]', fileData.file));
        verificationDocs.forEach((fileData) => formData.append('verification_documents[]', fileData.file));

        // Calculate total size
        const totalSizeMB = consultationData.mediaFiles.reduce((sum, f) => sum + f.file.size, 0) / (1024 * 1024);

        // Create upload progress tracker
        const progressTracker = createUploadProgressTracker(totalSizeMB);
        btnText.innerHTML = '';
        btnText.appendChild(progressTracker);

        // Use XMLHttpRequest for progress tracking
        const xhr = new XMLHttpRequest();

        // Track upload progress
        xhr.upload.addEventListener('progress', (e) => {
            if (e.lengthComputable) {
                const percentComplete = Math.round((e.loaded / e.total) * 100);
                updateUploadProgress(progressTracker, percentComplete, e.loaded, e.total);
            }
        });

        xhr.addEventListener('load', () => {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        showSuccessMessage(`${data.files_count} file(s) uploaded successfully!`);
                        consultationData.mediaFiles.forEach(file => file.uploaded = true);
                        resolve(data);
                    } else {
                        reject(new Error(data.message || 'Failed to upload files'));
                    }
                } catch (error) {
                    reject(new Error('Invalid server response'));
                }
            } else {
                reject(new Error(`Upload failed with status ${xhr.status}`));
            }
            continueBtn.disabled = false;
            btnText.innerHTML = originalText;
        });

        xhr.addEventListener('error', () => {
            reject(new Error('Network error during upload'));
            continueBtn.disabled = false;
            btnText.innerHTML = originalText;
        });

        xhr.addEventListener('timeout', () => {
            reject(new Error('Upload timeout - please try again'));
            continueBtn.disabled = false;
            btnText.innerHTML = originalText;
        });

        xhr.open('POST', saveMediaUrl);
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        xhr.timeout = 120000; // 2 minute timeout
        xhr.send(formData);
    });
}

// ========================================
// FORM SUBMISSION
// ========================================
function handleFormSubmission() {
    if (consultationData.selectedProducts.length === 0) {
        alert('Please select at least one product to order.');
        return;
    }

    if (Object.keys(consultationData.answers).length === 0) {
        alert('Please answer the health questions before submitting.');
        return;
    }

    document.getElementById('answers-data').value = JSON.stringify(consultationData.answers);
    document.getElementById('selected-products-data').value = JSON.stringify(consultationData.selectedProducts);

    const notUploadedFiles = consultationData.mediaFiles.filter(f => !f.uploaded);

    if (notUploadedFiles.length > 0) {
        const bodyPhotos = notUploadedFiles.filter(f => f.type === 'body-photos');
        const verificationDocs = notUploadedFiles.filter(f => f.type === 'verification');

        const bodyPhotosContainer = document.getElementById('body-photos-container');
        bodyPhotosContainer.innerHTML = '';

        bodyPhotos.forEach((fileData) => {
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'body_photos[]';
            fileInput.style.display = 'none';

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(fileData.file);
            fileInput.files = dataTransfer.files;

            bodyPhotosContainer.appendChild(fileInput);
        });

        const verificationContainer = document.getElementById('verification-documents-container');
        verificationContainer.innerHTML = '';

        verificationDocs.forEach((fileData) => {
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'verification_documents[]';
            fileInput.style.display = 'none';

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(fileData.file);
            fileInput.files = dataTransfer.files;

            verificationContainer.appendChild(fileInput);
        });
    }

    const submitBtn = document.getElementById('submit-consultation-order');
    const originalText = submitBtn.innerHTML;

    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing Order...';

    document.getElementById('consultation-reorder-form').submit();
}

// ========================================
// DOSE TRACKING VISUALIZATIONS
// ========================================

/**
 * Show Dose Progression Tracker for continuing same medication
 */
function showDoseProgressionTracker(currentMed, progressionInfo) {
    const container = document.getElementById('dose-tracking-container');
    if (!container) return;

    const trackingHTML = `
        <div class="card mb-4 border-primary shadow-sm">
            <div class="card-header bg-primary bg-gradient text-white">
                <h6 class="mb-0">
                    <i class="bx bx-line-chart"></i> ${currentMed.name} Dose Progression Tracker
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Your Progression Path:</h6>
                        <div class="dose-progression-tracker">
                            ${generateDoseProgressionTable(currentMed, progressionInfo)}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Selection Guidance:</h6>
                        <div class="guidance-box">
                            <div class="alert alert-success mb-3">
                                <strong><i class="bx bx-up-arrow-alt"></i> Increase Dose:</strong>
                                <p class="mb-0 small">If you've tolerated your current dose well with minimal side effects and weight loss has plateaued.</p>
                            </div>
                            <div class="alert alert-info mb-0">
                                <strong><i class="bx bx-minus"></i> Stay on Same Dose:</strong>
                                <p class="mb-0 small">If you're still experiencing side effects or continuing to lose weight steadily.</p>
                            </div>
                        </div>
                        ${progressionInfo.nextDose ? `
                            <div class="recommended-box mt-3 p-3 bg-success bg-opacity-10 border border-success rounded">
                                <div class="text-center">
                                    <i class="bx bx-star text-warning fs-3"></i>
                                    <p class="mb-1 fw-bold text-success">Recommended Next Dose:</p>
                                    <h5 class="text-success mb-0">${currentMed.name} ${progressionInfo.nextDose}</h5>
                                    <small class="text-muted">Based on standard progression</small>
                                </div>
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        </div>
    `;

    container.innerHTML = trackingHTML;
}

/**
 * Generate dose progression table with visual indicators
 */
function generateDoseProgressionTable(currentMed, progressionInfo) {
    if (!progressionInfo.allDoses || progressionInfo.allDoses.length === 0) {
        return '<div class="text-muted text-center p-3">No progression data available</div>';
    }

    let html = '<div class="progression-tracker-list">';

    progressionInfo.allDoses.forEach((dose, index) => {
        const isCurrent = dose === currentMed.dose;
        const isPrevious = progressionInfo.currentIndex !== -1 && index < progressionInfo.currentIndex;
        const isNext = dose === progressionInfo.nextDose;
        const isFuture = index > progressionInfo.currentIndex + 1;

        let rowClass = 'progression-row';
        let icon = '';
        let badge = '';
        let statusText = '';

        if (isCurrent) {
            rowClass += ' current-dose';
            icon = '<i class="bx bx-check-circle text-success fs-4"></i>';
            badge = '<span class="badge bg-success">YOUR CURRENT DOSE</span>';
            statusText = '<small class="text-success fw-bold">✓ Completed</small>';
        } else if (isNext) {
            rowClass += ' next-dose';
            icon = '<i class="bx bx-star text-warning fs-4"></i>';
            badge = '<span class="badge bg-warning text-dark">🎯 CHOOSE THIS NEXT</span>';
            statusText = '<small class="text-warning fw-bold">→ Recommended</small>';
        } else if (isPrevious) {
            rowClass += ' previous-dose';
            icon = '<i class="bx bx-check text-muted fs-4"></i>';
            statusText = '<small class="text-muted">✓ Previous</small>';
        } else if (isFuture) {
            rowClass += ' future-dose';
            icon = '<i class="bx bx-circle text-muted fs-4"></i>';
            statusText = '<small class="text-muted">○ Future Option</small>';
        }

        html += `
            <div class="${rowClass}">
                <div class="d-flex align-items-center gap-3">
                    <div class="progression-icon">
                        ${icon}
                    </div>
                    <div class="progression-info flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold fs-6">${currentMed.name} ${dose}</span>
                                ${badge ? `<div class="mt-1">${badge}</div>` : ''}
                            </div>
                            <div class="text-end">
                                ${statusText}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    html += '</div>';
    return html;
}

/**
 * Show Conversion Tracker for switching medications
 */
function showConversionTracker(currentMed, targetMedication) {
    const container = document.getElementById('dose-tracking-container');
    if (!container) return;

    const recommendedDose = getRecommendedSwitchDose(currentMed.name, targetMedication, currentMed.dose);
    const conversionMap = getConversionMapping(currentMed.name, targetMedication);

    const trackingHTML = `
        <div class="card mb-4 border-info shadow-sm">
            <div class="card-header bg-info bg-gradient text-white">
                <h6 class="mb-0">
                    <i class="bx bx-transfer"></i> Medication Conversion Tracker: ${currentMed.name} → ${targetMedication}
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="alert alert-info mb-3">
                            <i class="bx bx-info-circle"></i>
                            <strong>Switching Guidance:</strong> When switching medications, it's important to start at the equivalent dose to minimize side effects while maintaining effectiveness.
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="card bg-light h-100">
                            <div class="card-body">
                                <h6 class="text-center text-primary mb-3">
                                    <i class="bx bx-capsule"></i> Your Current ${currentMed.name}
                                </h6>
                                ${generateCurrentMedicationDisplay(currentMed, conversionMap)}
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <i class="bx bx-right-arrow-alt text-info" style="font-size: 3rem;"></i>
                            <p class="text-muted small mb-0">Switching to</p>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card bg-light h-100">
                            <div class="card-body">
                                <h6 class="text-center text-success mb-3">
                                    <i class="bx bx-capsule"></i> Available ${targetMedication} Options
                                </h6>
                                ${generateTargetMedicationDisplay(targetMedication, currentMed.dose, conversionMap, recommendedDose)}
                            </div>
                        </div>
                    </div>
                </div>
                ${recommendedDose ? `
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="recommended-box p-3 bg-success bg-opacity-10 border border-success rounded">
                                <div class="text-center">
                                    <i class="bx bx-star text-warning fs-3"></i>
                                    <p class="mb-1 fw-bold text-success">Recommended Starting Dose:</p>
                                    <h5 class="text-success mb-0">${targetMedication} ${recommendedDose}</h5>
                                    <small class="text-muted">Equivalent to your current ${currentMed.name} ${currentMed.dose}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                ` : ''}
            </div>
        </div>
    `;

    container.innerHTML = trackingHTML;
}

/**
 * Get conversion mapping between medications
 */
function getConversionMapping(fromMed, toMed) {
    const conversions = {
        'Wegovy_to_Mounjaro': {
            '0.25mg': '2.5mg',
            '0.5mg': '2.5mg',
            '1mg': '5mg',
            '1.7mg': '7.5mg',
            '2.4mg': '10mg'
        },
        'Mounjaro_to_Wegovy': {
            '2.5mg': '0.5mg',
            '5mg': '1mg',
            '7.5mg': '1.7mg',
            '10mg': '2.4mg',
            '12.5mg': '2.4mg',
            '15mg': '2.4mg'
        }
    };

    const conversionKey = `${fromMed}_to_${toMed}`;
    return conversions[conversionKey] || {};
}

/**
 * Generate current medication display
 */
function generateCurrentMedicationDisplay(currentMed, conversionMap) {
    const allDoses = Object.keys(conversionMap);

    let html = '<div class="current-med-tracker">';

    allDoses.forEach(dose => {
        const isCurrent = dose === currentMed.dose;
        let rowClass = isCurrent ? 'current-med-row active' : 'current-med-row';

        html += `
            <div class="${rowClass}">
                ${isCurrent ? '<i class="bx bx-check-circle text-success"></i>' : '<i class="bx bx-circle text-muted"></i>'}
                <span class="${isCurrent ? 'fw-bold text-success' : 'text-muted'}">${dose}</span>
                ${isCurrent ? '<span class="badge bg-success ms-2">CURRENT</span>' : ''}
            </div>
        `;
    });

    html += '</div>';
    return html;
}

/**
 * Generate target medication display with recommendations
 */
function generateTargetMedicationDisplay(targetMed, currentDose, conversionMap, recommendedDose) {
    const progressions = {
        'Wegovy': ['0.25mg', '0.5mg', '1mg', '1.7mg', '2.4mg'],
        'Mounjaro': ['2.5mg', '5mg', '7.5mg', '10mg', '12.5mg', '15mg']
    };

    const allDoses = progressions[targetMed] || Object.values(conversionMap);

    let html = '<div class="target-med-tracker">';

    allDoses.forEach(dose => {
        const isRecommended = dose === recommendedDose;
        let rowClass = isRecommended ? 'target-med-row recommended' : 'target-med-row';

        html += `
            <div class="${rowClass}">
                ${isRecommended ? '<i class="bx bx-star text-warning"></i>' : '<i class="bx bx-circle text-muted"></i>'}
                <span class="${isRecommended ? 'fw-bold text-success' : ''}">${dose}</span>
                ${isRecommended ? '<span class=" text-dark ms-2"></span>' : ''}
            </div>
        `;
    });

    html += '</div>';
    return html;
}

// ========================================
// COMPRESSION PROGRESS
// ========================================
function showCompressionProgress() {
    const progressDiv = document.createElement('div');
    progressDiv.className = 'compression-progress-overlay';
    progressDiv.innerHTML = `
        <div class="compression-progress-content">
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h6>Optimizing Images...</h6>
            <div class="progress mt-3" style="width: 300px; height: 25px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                     role="progressbar" style="width: 0%;" id="compression-progress-bar">0%</div>
            </div>
            <small class="text-muted mt-2 d-block" id="compression-status">Preparing...</small>
        </div>
    `;

    const style = document.createElement('style');
    style.textContent = `
        .compression-progress-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .compression-progress-content {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }
    `;
    document.head.appendChild(style);
    document.body.appendChild(progressDiv);

    return progressDiv;
}
function updateCompressionProgress(progressDiv, progress) {
    const bar = progressDiv.querySelector('#compression-progress-bar');
    const status = progressDiv.querySelector('#compression-status');

    if (bar) {
        bar.style.width = progress.percentage + '%';
        bar.textContent = progress.percentage + '%';
    }

    if (status) {
        status.textContent = `Processing ${progress.current} of ${progress.total}: ${progress.fileName}`;
    }
}

function hideCompressionProgress(progressDiv) {
    if (progressDiv && progressDiv.parentNode) {
        progressDiv.parentNode.removeChild(progressDiv);
    }
}

// ========================================
// UPLOAD PROGRESS
// ========================================
function createUploadProgressTracker(totalSizeMB) {
    const container = document.createElement('div');
    container.className = 'upload-progress-tracker';
    container.innerHTML = `
        <div class="d-flex align-items-center gap-2">
            <div class="spinner-border spinner-border-sm text-light" role="status">
                <span class="visually-hidden">Uploading...</span>
            </div>
            <div>
                <div><strong>Uploading...</strong></div>
                <small class="upload-progress-text">0% (0 KB / ${(totalSizeMB * 1024).toFixed(0)} KB)</small>
            </div>
        </div>
        <div class="progress mt-2" style="height: 6px;">
            <div class="progress-bar bg-light" role="progressbar" style="width: 0%"></div>
        </div>
    `;
    return container;
}

function updateUploadProgress(tracker, percentage, loaded, total) {
    const progressBar = tracker.querySelector('.progress-bar');
    const progressText = tracker.querySelector('.upload-progress-text');

    if (progressBar) {
        progressBar.style.width = percentage + '%';
    }

    if (progressText) {
        const loadedKB = (loaded / 1024).toFixed(0);
        const totalKB = (total / 1024).toFixed(0);
        progressText.textContent = `${percentage}% (${loadedKB} KB / ${totalKB} KB)`;
    }
}

// ========================================
// UTILITY FUNCTIONS
// ========================================
function showSuccessMessage(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    const pageContent = document.querySelector('.page-content');
    pageContent.insertBefore(alertDiv, pageContent.firstChild);

    setTimeout(() => alertDiv.remove(), 5000);
}

