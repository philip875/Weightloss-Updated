/**
 * Handles weight entries, chart display, and progress tracking
 */

class WeightTracking {
    constructor() {
        this.chart = null;
        this.initialWeight = parseFloat(document.querySelector('[data-initial-weight]')?.dataset.initialWeight || 0);
        this.targetWeight = parseFloat(document.querySelector('[data-target-weight]')?.dataset.targetWeight || 0);
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadInitialData();
    }

    setupEventListeners() {
        // Global functions for modal and chart
        window.openWeightModal = () => this.openModal();
        window.saveWeightEntry = () => this.saveEntry();
        window.initWeightChart = () => this.initChart();

        // Modal form handling
        const weightForm = document.getElementById('weightForm');
        if (weightForm) {
            weightForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.saveEntry();
            });
        }
    }

    loadInitialData() {
        this.loadWeightData();
    }

    openModal() {
        const modal = new bootstrap.Modal(document.getElementById('weightModal'));

        // Set today's date as default
        const dateInput = document.getElementById('weightDate');
        if (dateInput && !dateInput.value) {
            dateInput.value = new Date().toISOString().split('T')[0];
        }

        modal.show();
    }

    async saveEntry() {
        const form = document.getElementById('weightForm');
        const formData = new FormData(form);

        const submitBtn = document.querySelector('#weightModal .btn-primary');
        this.toggleButton(submitBtn, true, 'Saving...');

        try {
            const response = await fetch('/api/weight-tracking/add', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Weight entry saved successfully!', 'success');
                bootstrap.Modal.getInstance(document.getElementById('weightModal')).hide();
                form.reset();
                document.getElementById('weightDate').value = new Date().toISOString().split('T')[0];
                await this.loadWeightData();
                this.updateChart();
            } else {
                this.showNotification(data.message || 'Failed to save weight entry', 'error');
            }
        } catch (error) {
            console.error('Weight save error:', error);
            this.showNotification('Failed to save weight entry. Please try again.', 'error');
        } finally {
            this.toggleButton(submitBtn, false, 'Save Entry');
        }
    }

    async loadWeightData() {
        try {
            const response = await fetch('/api/weight-tracking/data', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                this.updateWeightDisplay(data.entries);
                this.displayWeightEntries(data.entries);
                return data.entries;
            }
        } catch (error) {
            console.error('Load weight data error:', error);
        }

        return [];
    }

    updateWeightDisplay(entries) {
        const currentWeightDisplay = document.getElementById('currentWeightDisplay');
        const progressBar = document.getElementById('progressBar');
        const progressPercentage = document.getElementById('progressPercentage');

        let currentWeight = this.initialWeight;

        if (entries && entries.length > 0) {
            const latestEntry = entries[entries.length - 1];
            currentWeight = parseFloat(latestEntry.weight);
            if (currentWeightDisplay) {
                currentWeightDisplay.textContent = currentWeight.toFixed(1);
            }
        }

        // Calculate and update progress
        if (this.initialWeight > 0 && this.targetWeight > 0 && this.initialWeight !== this.targetWeight) {
            const totalLoss = this.initialWeight - this.targetWeight;
            const currentLoss = this.initialWeight - currentWeight;
            let progressPercent = (currentLoss / totalLoss) * 100;
            progressPercent = Math.max(0, Math.min(100, progressPercent));

            if (progressBar) {
                progressBar.style.width = progressPercent + '%';
                progressBar.setAttribute('aria-valuenow', progressPercent);

                // Update progress bar color based on progress
                progressBar.className = 'progress-bar ' +
                    (progressPercent >= 75 ? 'bg-success' :
                     progressPercent >= 50 ? 'bg-info' :
                     progressPercent >= 25 ? 'bg-warning' : 'bg-danger');
            }

            if (progressPercentage) {
                progressPercentage.textContent = progressPercent.toFixed(1) + '%';
            }
        }
    }

    displayWeightEntries(entries) {
        const entriesList = document.getElementById('weightEntriesList');
        if (!entriesList) return;

        if (!entries || entries.length === 0) {
            entriesList.innerHTML = `
                <div class="list-group-item text-center text-muted">
                    <i class="fas fa-weight fa-2x mb-2"></i>
                    <p>No weight entries yet. Add your first entry to start tracking!</p>
                </div>
            `;
            return;
        }

        // Show recent 5 entries
        const recentEntries = entries.slice(-5).reverse();

        entriesList.innerHTML = recentEntries.map((entry, index) => {
            const date = new Date(entry.date).toLocaleDateString();
            const isLatest = index === 0;

            // Calculate weight change from previous entry
            let weightChange = '';
            if (index < recentEntries.length - 1) {
                const prevWeight = parseFloat(recentEntries[index + 1].weight);
                const currentWeight = parseFloat(entry.weight);
                const change = currentWeight - prevWeight;

                if (change !== 0) {
                    const changeClass = change < 0 ? 'text-success' : 'text-danger';
                    const changeIcon = change < 0 ? 'fa-arrow-down' : 'fa-arrow-up';
                    weightChange = `<small class="${changeClass}">
                        <i class="fas ${changeIcon}"></i> ${Math.abs(change).toFixed(1)}kg
                    </small>`;
                }
            }

            return `
                <div class="list-group-item d-flex justify-content-between align-items-center ${isLatest ? 'border-primary' : ''}">
                    <div>
                        <h6 class="mb-1">${entry.weight}kg ${isLatest ? '<span class="badge bg-primary ms-2">Latest</span>' : ''}</h6>
                        <small class="text-muted">${date}</small>
                        ${entry.notes ? `<br><small class="text-muted">${entry.notes}</small>` : ''}
                    </div>
                    <div class="text-end">
                        ${weightChange}
                        <div class="mt-1">
                            <button class="btn btn-sm btn-outline-danger" onclick="WeightTracking.deleteEntry(${entry.id || 'null'})" title="Delete entry">
                                <i class="fas fa-trash fa-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    async initChart() {
        const ctx = document.getElementById('weightChart');
        if (!ctx) return;

        // Destroy existing chart
        if (this.chart) {
            this.chart.destroy();
        }

        try {
            const entries = await this.loadWeightData();
            this.createChart(entries);
        } catch (error) {
            console.error('Chart initialization error:', error);
            this.createChart([]);
        }
    }

    createChart(entries) {
        const ctx = document.getElementById('weightChart').getContext('2d');

        let chartData = [];
        let labels = [];

        if (entries && entries.length > 0) {
            entries.forEach(entry => {
                labels.push(new Date(entry.date).toLocaleDateString('en-GB', {
                    month: 'short',
                    day: 'numeric'
                }));
                chartData.push(parseFloat(entry.weight));
            });
        } else {
            // Show initial weight if no entries
            labels = ['Start'];
            chartData = [this.initialWeight];
        }

        // Add target weight line
        const targetData = new Array(labels.length).fill(this.targetWeight);

        this.chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Weight (kg)',
                    data: chartData,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: false,
                    pointRadius: 5,
                    pointHoverRadius: 8
                }, {
                    label: 'Target Weight',
                    data: targetData,
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.1)',
                    borderDash: [5, 5],
                    fill: false,
                    pointRadius: 0,
                    pointHoverRadius: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Weight Progress Over Time'
                    },
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: Math.min(this.targetWeight - 5, Math.min(...chartData) - 2),
                        max: Math.max(this.initialWeight + 2, Math.max(...chartData) + 2),
                        title: {
                            display: true,
                            text: 'Weight (kg)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }

    updateChart() {
        if (this.chart) {
            this.chart.destroy();
        }
        this.initChart();
    }

    async deleteEntry(entryId) {
        if (!entryId || !confirm('Are you sure you want to delete this weight entry?')) {
            return;
        }

        try {
            const response = await fetch(`/api/weight-tracking/${entryId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': this.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (data.success) {
                this.showNotification('Weight entry deleted successfully!', 'success');
                await this.loadWeightData();
                this.updateChart();
            } else {
                this.showNotification(data.message || 'Failed to delete entry', 'error');
            }
        } catch (error) {
            console.error('Delete entry error:', error);
            this.showNotification('Failed to delete entry. Please try again.', 'error');
        }
    }

    toggleButton(button, loading, text = null) {
        if (!button) return;

        button.disabled = loading;
        if (text) {
            const icon = loading ? '<i class="fas fa-spinner fa-spin me-1"></i>' : '<i class="fas fa-save me-1"></i>';
            button.innerHTML = `${icon}${text}`;
        }
    }

    showNotification(message, type = 'info') {
        // Use existing toast system if available, otherwise fallback to alert
        if (window.showToast) {
            window.showToast(message, type);
        } else if (window.chatSystem && typeof window.chatSystem.showError === 'function') {
            if (type === 'error') {
                window.chatSystem.showError(message);
            } else {
                alert(message); // Fallback for success messages
            }
        } else {
            alert(message);
        }
    }

    // Static method for global access
    static deleteEntry(entryId) {
        if (window.WeightTracking) {
            window.WeightTracking.deleteEntry(entryId);
        }
    }
}

// Initialize weight tracking when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    // Only initialize if we're on a page with weight tracking elements
    if (document.getElementById('weightChart') || document.getElementById('weightModal')) {
        window.WeightTracking = new WeightTracking();
    }
});
