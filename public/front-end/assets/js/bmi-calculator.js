/**
 * BMI Calculator and Weight Chart functions
 */

let weightChart = null;

/**
 * Calculate BMI from weight and height inputs
 */
function calculateBMI() {
    const weightInput = document.querySelector('input[name="answers[2]"]');
    const heightInput = document.querySelector('input[name="answers[3]"]');
    
    if (weightInput && heightInput && weightInput.value && heightInput.value) {
        const weight = parseFloat(weightInput.value);
        const height = parseFloat(heightInput.value) / 100; // Convert cm to meters
        
        if (weight > 0 && height > 0) {
            const bmi = weight / (height * height);
            return {
                bmi: bmi.toFixed(1),
                weight: weight,
                height: height
            };
        }
    }
    
    return {
        bmi: null,
        weight: 80, // Default weight
        height: 1.75 // Default height
    };
}

/**
 * Initialize the weight loss chart with data
 */
function initializeWeightLossChart() {
    // Get BMI data
    const bmiData = calculateBMI();
    const bmiValue = bmiData.bmi;
    const weight = bmiData.weight;
    
    // Update BMI display if elements exist
    const bmiValueElement = document.getElementById('bmi-value');
    const bmiCategoryElement = document.getElementById('bmi-category');
    const eligibilityMessageElement = document.getElementById('eligibility-message');
    
    if (bmiValue && bmiValueElement && bmiCategoryElement) {
        bmiValueElement.textContent = bmiValue;
        
        // Determine BMI category
        let category = '';
        let categoryClass = '';
        let eligibilityMessage = '';
        
        if (bmiValue < 18.5) {
            category = 'Underweight';
            categoryClass = 'text-info';
            eligibilityMessage = 'Based on your BMI, you may not be eligible for weight loss treatment.';
        } else if (bmiValue < 25) {
            category = 'Healthy Weight';
            categoryClass = 'text-success';
            eligibilityMessage = 'Your BMI is in the healthy range. You may not be eligible for weight loss treatment.';
        } else if (bmiValue < 30) {
            category = 'Overweight';
            categoryClass = 'text-warning';
            eligibilityMessage = 'Based on your BMI, you may be eligible for weight loss treatment.';
        } else {
            category = 'Obese';
            categoryClass = 'text-danger';
            eligibilityMessage = 'Based on your BMI, you are likely eligible for weight loss treatment.';
        }
        
        bmiCategoryElement.textContent = category;
        bmiCategoryElement.className = categoryClass;
        
        if (eligibilityMessageElement) {
            eligibilityMessageElement.textContent = eligibilityMessage;
            eligibilityMessageElement.className = 'mt-3 text-center fw-bold alert';
            
            // Add appropriate alert class based on eligibility
            if (bmiValue >= 30) {
                eligibilityMessageElement.classList.add('alert-success');
            } else if (bmiValue >= 25) {
                eligibilityMessageElement.classList.add('alert-warning');
            } else {
                eligibilityMessageElement.classList.add('alert-danger');
            }
        }
    }
    
    // Create weight loss projection
    const chartElement = document.getElementById('weightLossChart');
    if (!chartElement) return;
    
    // Calculate projected weight loss (1 kg per week)
    const weeks = 12; // 12 weeks projection
    const labels = [];
    const currentWeightData = [];
    const projectedWeightData = [];
    
    for (let i = 0; i <= weeks; i++) {
        labels.push(`Week ${i}`);
        currentWeightData.push(weight);
        
        // Calculate projected weight loss (about 0.5-1 kg per week)
        const projectedWeight = Math.max(weight - (i * 0.75), weight * 0.8); // Don't go below 80% of starting weight
        projectedWeightData.push(projectedWeight);
    }
    
    const data = {
        labels: labels,
        datasets: [
            {
                label: 'Current Weight',
                data: currentWeightData,
                borderColor: 'rgba(200, 200, 200, 1)',
                backgroundColor: 'rgba(200, 200, 200, 0.2)',
                fill: false,
                borderDash: [5, 5],
                tension: 0.1
            },
            {
                label: 'Projected Weight Loss',
                data: projectedWeightData,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true,
                tension: 0.1
            }
        ]
    };
    
    const config = {
        type: 'line',
        data: data,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${context.raw.toFixed(1)} kg`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    title: {
                        display: true,
                        text: 'Weight (kg)'
                    },
                    min: Math.floor(weight * 0.7), // Set the minimum to 70% of current weight for better visualization
                    max: Math.ceil(weight * 1.1)  // Set the maximum to 110% of current weight
                }
            }
        }
    };
    
    // Destroy previous chart instance if it exists
    if (weightChart) {
        weightChart.destroy();
    }
    
    // Create new chart
    weightChart = new Chart(chartElement, config);
}

// Add event listeners for weight and height inputs
document.addEventListener('DOMContentLoaded', function() {
    const weightInput = document.querySelector('input[name="answers[2]"]');
    const heightInput = document.querySelector('input[name="answers[3]"]');
    
    if (weightInput) {
        weightInput.addEventListener('input', function() {
            clearTimeout(window.weightUpdateTimer);
            window.weightUpdateTimer = setTimeout(initializeWeightLossChart, 300);
        });
    }
    
    if (heightInput) {
        heightInput.addEventListener('input', function() {
            clearTimeout(window.heightUpdateTimer);
            window.heightUpdateTimer = setTimeout(initializeWeightLossChart, 300);
        });
    }
    
    // Initialize chart if we're on the right step
    if (document.getElementById("weightLossChart")) {
        initializeWeightLossChart();
    }
});