function initWeightChart() {
    const ctx = document.getElementById('weightChart');

    if (!ctx) return;

    const labels = ['Jan 12', 'Jan 20', 'Jan 29', 'Feb 5', 'Feb 12'];
    const weights = [80, 75, 72.5, 71.5, 70]; // Decreasing weight

    const ctx2d = ctx.getContext('2d');
    const gradient = ctx2d.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(74, 192, 192, 0.7)');
    gradient.addColorStop(1, 'rgba(74, 192, 192, 0.05)');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Your Weight',
                data: weights,
                borderColor: '#4AC0C0',
                backgroundColor: gradient,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4AC0C0',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.raw} kg`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    min: 65, // Minimum weight at bottom
                    max: 85, // Maximum weight at top
                    ticks: {
                        stepSize: 5,
                        callback: function(value) {
                            return `${value} kg`;
                        }
                    },
                    grid: {
                        color: '#f0f0f0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Initialize the chart when the DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Tab switching functionality can go here
    
    // Initialize the weight chart
    initWeightChart();
});