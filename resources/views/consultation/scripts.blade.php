// Enhanced Multi-Step Consultation with URL Tracking and Session Management
class ConsultationFlow {
    constructor() {
        this.currentStep = 1;
        this.totalSteps = 7; // Details, Verification, BMI, Questions, Products, Checkout, Complete
        this.currentQuestion = 0;
        this.totalQuestions = 0;
        this.sessionData = this.loadSessionData();
        this.baseUrl = '/consultation';

        this.steps = {
            1: { name: 'details', url: '/consultation/details', title: 'Your Details' },
            2: { name: 'bmi', url: '/consultation/bmi', title: 'BMI Calculator' },
            3: { name: 'verification', url: '/consultation/verification', title: 'Identity Verification' },
            4: { name: 'questions', url: '/consultation/questions', title: 'Health Questions' },
            5: { name: 'products', url: '/consultation/products', title: 'Treatment Selection' },
            6: { name: 'checkout', url: '/consultation/checkout', title: 'Checkout' },
            7: { name: 'complete', url: '/consultation/complete', title: 'Complete' }
        };

        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadQuestionsFromAPI();
        this.handleURLRouting();
        this.populateDateOptions();
        this.restoreFormData();
    }
    // Session Management
    loadSessionData() {
        const stored = sessionStorage.getItem('consultation_data');
        return stored ? JSON.parse(stored) : {
            user: {},
            verification: {},
            bmi: {},
            answers: {},
            selectedProducts: [],
            currentStep: 1,
            currentQuestion: 0
        };
    }

    saveSessionData() {
        sessionStorage.setItem('consultation_data', JSON.stringify(this.sessionData));
    }
    // URL Routing and Navigation
    handleURLRouting() {
        const currentPath = window.location.pathname;
        let stepFound = false;

        // Find current step from URL
        Object.entries(this.steps).forEach(([stepNum, stepData]) => {
            if (currentPath === stepData.url || currentPath.startsWith(stepData.url)) {
                this.currentStep = parseInt(stepNum);
                stepFound = true;
            }
        });

        // Handle question sub-routing
        if (currentPath.includes('/questions/')) {
            const questionMatch = currentPath.match(/\/questions\/(\d+)/);
            if (questionMatch) {
                this.currentQuestion = parseInt(questionMatch[1]) - 1;
            }
        }

        // Load appropriate step
        if (stepFound) {
            this.showStep(this.currentStep);
        } else {
            this.navigateToStep(1);
        }
    }

    navigateToStep(stepNumber, questionNumber = null) {
        this.currentStep = stepNumber;
        this.sessionData.currentStep = stepNumber;

        let url = this.steps[stepNumber].url;

        // Handle question sub-navigation
        if (stepNumber === 4 && questionNumber !== null) {
            url += `/${questionNumber + 1}`;
            this.currentQuestion = questionNumber;
            this.sessionData.currentQuestion = questionNumber;
        }

        // Update URL without page reload
        history.pushState({ step: stepNumber, question: questionNumber }, '', url);

        this.showStep(stepNumber);
        this.updateProgressIndicator();
        this.saveSessionData();
    }

    showStep(stepNumber) {
        // Hide all sections
        document.querySelectorAll('.page-section').forEach(section => {
            section.classList.remove('active');
        });

        // Show current section
        const sectionMap = {
            1: 'details-section',
            2: 'verification-section',
            3: 'bmi-section',
            4: 'consultation-section',
            5: 'treatment-section',
            6: 'checkout-section',
            7: 'complete-section'
        };

        const sectionId = sectionMap[stepNumber];
        const section = document.getElementById(sectionId);
        if (section) {
            section.classList.add('active');
        }

        // Load step-specific content
        switch(stepNumber) {
            case 4:
                this.loadCurrentQuestion();
                break;
            case 5:
                this.loadProducts();
                break;
            case 6:
                this.generateOrderSummary();
                break;
        }
    }

    updateProgressIndicator() {
        for (let i = 1; i <= this.totalSteps; i++) {
            const stepEl = document.getElementById(`step-${i}`);
            const lineEl = document.getElementById(`line-${i}`);

            if (!stepEl) continue;

            if (i < this.currentStep) {
                stepEl.classList.add('completed');
                stepEl.classList.remove('active');
                if (lineEl) lineEl.classList.add('active');
            } else if (i === this.currentStep) {
                stepEl.classList.add('active');
                stepEl.classList.remove('completed');
            } else {
                stepEl.classList.remove('active', 'completed');
                if (lineEl) lineEl.classList.remove('active');
            }
        }
    }

    // API Integration
    async loadQuestionsFromAPI() {
        try {
            const response = await fetch('/api/consultation/questions');
            const data = await response.json();

            if (data.success) {
                this.questions = data.questions;
                this.totalQuestions = data.questions.length;
                this.sessionData.questions = data.questions;
                this.saveSessionData();
            }
        } catch (error) {
            console.error('Failed to load questions:', error);
            // Fallback to sample questions
            this.questions = this.getSampleQuestions();
            this.totalQuestions = this.questions.length;
        }
    }

    async saveUserData(userData) {
        try {
            const response = await fetch('/api/consultation/save-user', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(userData)
            });

            return await response.json();
        } catch (error) {
            console.error('Failed to save user data:', error);
            return { success: false, message: 'Failed to save user data' };
        }
    }

    async saveAnswers(answers) {
        try {
            const response = await fetch('/api/consultation/save-answers', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ answers })
            });

            return await response.json();
        } catch (error) {
            console.error('Failed to save answers:', error);
            return { success: false, message: 'Failed to save answers' };
        }
    }

    // Form Handling
    setupEventListeners() {
        // User type toggle
        this.setupUserTypeToggle();

        // Form submissions
        this.setupFormSubmissions();

        // Navigation buttons
        this.setupNavigationButtons();

        // File uploads
        this.setupFileUploads();

        // BMI calculation
        this.setupBMICalculation();

        // Question navigation
        this.setupQuestionNavigation();

        // Product selection
        this.setupProductSelection();

        // Handle browser back/forward
        window.addEventListener('popstate', (event) => {
            if (event.state) {
                this.currentStep = event.state.step;
                if (event.state.question !== null) {
                    this.currentQuestion = event.state.question;
                }
                this.showStep(this.currentStep);
                this.updateProgressIndicator();
            }
        });
    }

    setupUserTypeToggle() {
        const newUserBtn = document.getElementById('new-user-btn');
        const existingUserBtn = document.getElementById('existing-user-btn');
        const registrationForm = document.getElementById('registration-form');
        const loginForm = document.getElementById('login-form');

        newUserBtn?.addEventListener('click', () => {
            this.toggleUserType('new');
        });

        existingUserBtn?.addEventListener('click', () => {
            this.toggleUserType('existing');
        });
    }

    toggleUserType(type) {
        const newUserBtn = document.getElementById('new-user-btn');
        const existingUserBtn = document.getElementById('existing-user-btn');
        const registrationForm = document.getElementById('registration-form');
        const loginForm = document.getElementById('login-form');

        if (type === 'new') {
            newUserBtn.classList.add('btn-primary');
            newUserBtn.classList.remove('btn-outline-primary');
            existingUserBtn.classList.add('btn-outline-primary');
            existingUserBtn.classList.remove('btn-primary');
            registrationForm.classList.remove('d-none');
            loginForm.classList.add('d-none');
        } else {
            existingUserBtn.classList.add('btn-primary');
            existingUserBtn.classList.remove('btn-outline-primary');
            newUserBtn.classList.add('btn-outline-primary');
            newUserBtn.classList.remove('btn-primary');
            loginForm.classList.remove('d-none');
            registrationForm.classList.add('d-none');
        }

        this.sessionData.userType = type;
        this.saveSessionData();
    }

    setupFormSubmissions() {
        // Registration form
        const continueBtn = document.getElementById('continue-to-verification');
        continueBtn?.addEventListener('click', async () => {
            if (await this.handleRegistration()) {
                this.navigateToStep(2);
            }
        });

        // Login form
        const loginBtn = document.getElementById('login-continue');
        loginBtn?.addEventListener('click', async () => {
            if (await this.handleLogin()) {
                this.navigateToStep(2);
            }
        });
    }

    async handleRegistration() {
        const form = document.getElementById('registration-form');
        const formData = new FormData(form);

        const userData = {
            action: 'register',
            email: formData.get('email') || form.querySelector('input[type="email"]').value,
            password: formData.get('password') || form.querySelector('input[type="password"]').value,
            first_name: formData.get('first_name') || form.querySelector('input[placeholder="First name"]').value,
            last_name: formData.get('last_name') || form.querySelector('input[placeholder="Last name"]').value,
            phone: formData.get('phone') || form.querySelector('input[type="tel"]').value,
            date_of_birth: this.getDateOfBirth()
        };

        if (!this.validateRegistrationForm(userData)) {
            return false;
        }

        const result = await this.saveUserData(userData);

        if (result.success) {
            this.sessionData.user = userData;
            this.saveSessionData();
            this.showSuccess('Account created successfully!');
            return true;
        } else {
            this.showError(result.message || 'Registration failed');
            return false;
        }
    }

    async handleLogin() {
        const form = document.getElementById('login-form');
        const email = form.querySelector('input[type="email"]').value;
        const password = form.querySelector('input[type="password"]').value;

        if (!email || !password) {
            this.showError('Please fill in all fields');
            return false;
        }

        const userData = {
            action: 'login',
            email: email,
            password: password
        };

        const result = await this.saveUserData(userData);

        if (result.success) {
            this.sessionData.user = result.user;
            this.saveSessionData();
            this.showSuccess('Login successful!');
            return true;
        } else {
            this.showError(result.message || 'Login failed');
            return false;
        }
    }

    // Question Management
    loadCurrentQuestion() {
        if (!this.questions || this.questions.length === 0) {
            this.showError('Questions not loaded yet. Please wait...');
            return;
        }

        if (this.currentQuestion >= this.questions.length) {
            // All questions completed, move to products
            this.navigateToStep(5);
            return;
        }

        const question = this.questions[this.currentQuestion];
        const container = document.getElementById('questions-container');
        const progress = ((this.currentQuestion + 1) / this.totalQuestions) * 100;

        container.innerHTML = `
            <div class="question-card fade-in">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Question ${this.currentQuestion + 1} of ${this.totalQuestions}</h4>
                    <div class="text-muted small">Step ${this.currentStep} of ${this.totalSteps}</div>
                </div>
                <h5 class="mb-4">${question.question}</h5>
                ${question.description ? `<p class="text-muted mb-4">${question.description}</p>` : ''}
                <div class="question-options">
                    ${question.options.map(option => `
                        <button type="button" class="option-btn" data-value="${option.id}" data-text="${option.text}">
                            ${option.text}
                        </button>
                    `).join('')}
                </div>
            </div>
        `;

        // Update progress bar
        document.getElementById('question-progress').style.width = progress + '%';

        // Add event listeners to options
        container.querySelectorAll('.option-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                container.querySelectorAll('.option-btn').forEach(b => b.classList.remove('selected'));
                btn.classList.add('selected');

                this.sessionData.answers[question.id] = {
                    question_id: question.id,
                    option_id: btn.dataset.value,
                    option_text: btn.dataset.text
                };

                this.saveSessionData();
                document.getElementById('next-question').disabled = false;
            });
        });

        // Restore previous answer if exists
        if (this.sessionData.answers[question.id]) {
            const selectedBtn = container.querySelector(`[data-value="${this.sessionData.answers[question.id].option_id}"]`);
            if (selectedBtn) {
                selectedBtn.classList.add('selected');
                document.getElementById('next-question').disabled = false;
            }
        }

        // Update navigation buttons
        document.getElementById('prev-question').classList.toggle('d-none', this.currentQuestion === 0);
        document.getElementById('next-question').disabled = !this.sessionData.answers[question.id];
    }

    setupQuestionNavigation() {
        const nextBtn = document.getElementById('next-question');
        const prevBtn = document.getElementById('prev-question');

        nextBtn?.addEventListener('click', () => {
            this.nextQuestion();
        });

        prevBtn?.addEventListener('click', () => {
            this.prevQuestion();
        });
    }

    async nextQuestion() {
        if (this.currentQuestion < this.totalQuestions - 1) {
            this.navigateToStep(4, this.currentQuestion + 1);
        } else {
            // Save all answers before moving to products
            const result = await this.saveAnswers(this.sessionData.answers);
            if (result.success) {
                this.navigateToStep(5);
            } else {
                this.showError('Failed to save answers. Please try again.');
            }
        }
    }

    prevQuestion() {
        if (this.currentQuestion > 0) {
            this.navigateToStep(4, this.currentQuestion - 1);
        }
    }

    // Utility Methods
    getDateOfBirth() {
        const day = document.querySelector('.row .col-4:first-child select').value;
        const month = document.querySelector('.row .col-4:nth-child(2) select').value;
        const year = document.querySelector('.row .col-4:last-child select').value;

        if (day && month && year) {
            const monthNumber = this.getMonthNumber(month);
            return `${year}-${String(monthNumber + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        }
        return null;
    }

    getMonthNumber(monthName) {
        const months = ['January', 'February', 'March', 'April', 'May', 'June',
                      'July', 'August', 'September', 'October', 'November', 'December'];
        return months.indexOf(monthName);
    }

    validateRegistrationForm(userData) {
        const required = ['email', 'password', 'first_name', 'last_name', 'date_of_birth'];

        for (const field of required) {
            if (!userData[field]) {
                this.showError(`Please fill in ${field.replace('_', ' ')}`);
                return false;
            }
        }

        if (!this.isValidEmail(userData.email)) {
            this.showError('Please enter a valid email address');
            return false;
        }

        if (!this.isValidPassword(userData.password)) {
            this.showError('Password does not meet requirements');
            return false;
        }

        return true;
    }

    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    isValidPassword(password) {
        return password.length >= 8;
    }

    showSuccess(message) {
        // You can implement a toast notification here
        console.log('Success:', message);
    }

    showError(message) {
        // You can implement a toast notification here
        console.error('Error:', message);
        alert(message); // Temporary alert, replace with proper notification
    }

    restoreFormData() {
        // Restore form data from session if available
        if (this.sessionData.user) {
            const user = this.sessionData.user;

            // Restore user type
            if (this.sessionData.userType) {
                this.toggleUserType(this.sessionData.userType);
            }

            // Restore form fields
            Object.entries(user).forEach(([key, value]) => {
                const input = document.querySelector(`input[name="${key}"]`);
                if (input) {
                    input.value = value;
                }
            });
        }
    }

    populateDateOptions() {
        // Populate day options
        const daySelect = document.querySelector('.row .col-4:first-child select');
        if (daySelect && daySelect.children.length <= 1) {
            for (let i = 1; i <= 31; i++) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = i;
                daySelect.appendChild(option);
            }
        }

        // Populate month options
        const monthSelect = document.querySelector('.row .col-4:nth-child(2) select');
        const months = ['January', 'February', 'March', 'April', 'May', 'June',
                      'July', 'August', 'September', 'October', 'November', 'December'];
        if (monthSelect && monthSelect.children.length <= 1) {
            months.forEach(month => {
                const option = document.createElement('option');
                option.value = month;
                option.textContent = month;
                monthSelect.appendChild(option);
            });
        }

        // Populate year options
        const yearSelect = document.querySelector('.row .col-4:last-child select');
        if (yearSelect && yearSelect.children.length <= 1) {
            const currentYear = new Date().getFullYear();
            for (let i = currentYear; i >= currentYear - 100; i--) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = i;
                yearSelect.appendChild(option);
            }
        }
    }

    getSampleQuestions() {
        return [
            {
                id: 1,
                question: "What is your main goal for weight loss?",
                description: "This helps us recommend the most suitable treatment for you.",
                type: "single_choice",
                options: [
                    { id: 1, text: "Lose 5-10 lbs" },
                    { id: 2, text: "Lose 10-20 lbs" },
                    { id: 3, text: "Lose 20-50 lbs" },
                    { id: 4, text: "Lose more than 50 lbs" }
                ]
            },
            {
                id: 2,
                question: "How would you describe your current activity level?",
                description: "Your activity level affects treatment recommendations.",
                type: "single_choice",
                options: [
                    { id: 5, text: "Sedentary (little to no exercise)" },
                    { id: 6, text: "Lightly active (light exercise 1-3 days/week)" },
                    { id: 7, text: "Moderately active (moderate exercise 3-5 days/week)" },
                    { id: 8, text: "Very active (hard exercise 6-7 days/week)" }
                ]
            }
        ];
    }

    // Additional methods for file uploads, BMI calculation, product selection, etc.
    setupFileUploads() {
        const uploadBtn = document.getElementById('upload-photos-btn');
        const fileInput = document.getElementById('photo-upload');

        uploadBtn?.addEventListener('click', () => {
            fileInput?.click();
        });

        fileInput?.addEventListener('change', (e) => {
            this.handleFileUpload(e.target.files);
        });
    }

    setupBMICalculation() {
        const calculateBtn = document.getElementById('calculate-bmi');
        const metricBtn = document.getElementById('metric-btn');
        const imperialBtn = document.getElementById('imperial-btn');

        calculateBtn?.addEventListener('click', () => {
            this.calculateBMI();
        });

        metricBtn?.addEventListener('click', () => {
            this.switchToMetric();
        });

        imperialBtn?.addEventListener('click', () => {
            this.switchToImperial();
        });
    }

    async calculateBMI() {
        const height = parseFloat(document.getElementById('height-input').value);
        const weight = parseFloat(document.getElementById('weight-input').value);
        const isMetric = document.getElementById('metric-btn').classList.contains('active');

        if (!height || !weight) {
            this.showError('Please enter both height and weight values.');
            return;
        }

        const bmiData = {
            height: height,
            weight: weight,
            height_unit: isMetric ? 'cm' : 'ft',
            weight_unit: isMetric ? 'kg' : 'lbs'
        };

        try {
            const response = await fetch('/api/consultation/calculate-bmi', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(bmiData)
            });

            const result = await response.json();

            if (result.success) {
                this.sessionData.bmi = result;
                this.saveSessionData();
                this.displayBMIResult(result);
            } else {
                this.showError(result.message || 'Failed to calculate BMI');
            }
        } catch (error) {
            console.error('BMI calculation error:', error);
            this.showError('Failed to calculate BMI. Please try again.');
        }
    }

    displayBMIResult(result) {
        document.getElementById('bmi-value').textContent = result.bmi;
        document.getElementById('bmi-result').classList.remove('d-none');
        this.updateBMIIndicator(result.bmi);
    }

    updateBMIIndicator(bmi) {
        const indicator = document.querySelector('.bmi-indicator');
        let position;

        if (bmi < 18.5) position = '10%';
        else if (bmi < 25) position = '30%';
        else if (bmi < 30) position = '60%';
        else position = '85%';

        if (indicator) {
            indicator.style.left = position;
        }
    }

    switchToMetric() {
        document.getElementById('metric-btn').classList.add('active');
        document.getElementById('imperial-btn').classList.remove('active');
        document.getElementById('height-unit').textContent = 'cm';
        document.getElementById('weight-unit').textContent = 'kg';
        document.getElementById('height-input').placeholder = 'Enter height in cm';
        document.getElementById('weight-input').placeholder = 'Enter weight in kg';
    }

    switchToImperial() {
        document.getElementById('imperial-btn').classList.add('active');
        document.getElementById('metric-btn').classList.remove('active');
        document.getElementById('height-unit').textContent = 'ft/in';
        document.getElementById('weight-unit').textContent = 'lbs';
        document.getElementById('height-input').placeholder = 'Enter height in inches';
        document.getElementById('weight-input').placeholder = 'Enter weight in lbs';
    }

    setupNavigationButtons() {
        // Back buttons
        document.getElementById('back-to-verification')?.addEventListener('click', () => {
            this.navigateToStep(2);
        });

        document.getElementById('back-to-bmi')?.addEventListener('click', () => {
            this.navigateToStep(3);
        });

        document.getElementById('back-to-consultation')?.addEventListener('click', () => {
            this.navigateToStep(4);
        });

        document.getElementById('back-to-treatment')?.addEventListener('click', () => {
            this.navigateToStep(5);
        });

        // Continue buttons
        document.getElementById('continue-to-bmi')?.addEventListener('click', () => {
            this.navigateToStep(3);
        });

        document.getElementById('start-consultation')?.addEventListener('click', () => {
            this.navigateToStep(4, 0);
        });

        document.getElementById('proceed-to-checkout')?.addEventListener('click', () => {
            this.navigateToStep(6);
        });
    }

    setupProductSelection() {
        // This will be called when products are loaded
        window.toggleProduct = (productId) => {
            this.toggleProduct(productId);
        };
    }

    async loadProducts() {
        try {
            const response = await fetch('/api/consultation/products');
            const result = await response.json();

            if (result.success) {
                this.renderProducts(result.products);
            } else {
                this.showError('Failed to load products');
            }
        } catch (error) {
            console.error('Failed to load products:', error);
            this.showError('Failed to load products');
        }
    }

    renderProducts(products) {
        const container = document.getElementById('products-container');

        container.innerHTML = `
            <div class="product-grid">
                ${products.map(product => `
                    <div class="product-item" data-product-id="${product.id}">
                        <div class="product-selector" onclick="toggleProduct(${product.id})">
                            <i class="fas fa-check" style="display: none;"></i>
                        </div>
                        <div class="product-image">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div class="product-title">${product.name}</div>
                        <div class="product-description">${product.description}</div>
                        <div class="product-price-section">
                            <div>
                                <div class="product-price">£${product.price}</div>
                                <div class="product-duration">${product.duration}</div>
                            </div>
                        </div>
                        <ul class="product-features">
                            ${product.features.map(feature => `
                                <li><i class="fas fa-check"></i>${feature}</li>
                            `).join('')}
                        </ul>
                    </div>
                `).join('')}
            </div>
        `;
    }

    toggleProduct(productId) {
        const productElement = document.querySelector(`[data-product-id="${productId}"]`);
        const selector = productElement.querySelector('.product-selector');
        const checkIcon = selector.querySelector('i');
        const isSelected = productElement.classList.contains('selected');

        if (isSelected) {
            productElement.classList.remove('selected');
            selector.classList.remove('selected');
            checkIcon.style.display = 'none';
            this.sessionData.selectedProducts = this.sessionData.selectedProducts.filter(p => p.id !== productId);
        } else {
            productElement.classList.add('selected');
            selector.classList.add('selected');
            checkIcon.style.display = 'block';
            this.sessionData.selectedProducts.push({ id: productId, quantity: 1 });
        }

        this.saveSessionData();
        this.updateSelectedSummary();
    }

    updateSelectedSummary() {
        const summarySection = document.getElementById('selected-summary');
        const countElement = document.getElementById('selected-count');
        const totalElement = document.getElementById('selected-total');
        const proceedBtn = document.getElementById('proceed-to-checkout');

        const count = this.sessionData.selectedProducts.length;

        if (count > 0) {
            summarySection.style.display = 'block';
            countElement.textContent = count;
            proceedBtn.disabled = false;
        } else {
            summarySection.style.display = 'none';
            proceedBtn.disabled = true;
        }
    }

    async generateOrderSummary() {
        try {
            const response = await fetch('/api/consultation/order-summary', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    products: this.sessionData.selectedProducts,
                    consultation_type: 'paid'
                })
            });

            const result = await response.json();

            if (result.success) {
                this.renderOrderSummary(result.order_summary);
            } else {
                this.showError('Failed to generate order summary');
            }
        } catch (error) {
            console.error('Failed to generate order summary:', error);
            this.showError('Failed to generate order summary');
        }
    }

    renderOrderSummary(orderSummary) {
        const container = document.getElementById('order-summary');
        const totalElement = document.getElementById('total-amount');

        const summaryHTML = orderSummary.items.map(item => `
            <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                <div>
                    <h6 class="mb-1">${item.name}</h6>
                    <small class="text-muted">${item.duration} - Qty: ${item.quantity}</small>
                </div>
                <div class="text-end">
                    <div class="fw-bold">£${item.subtotal.toFixed(2)}</div>
                </div>
            </div>
        `).join('');

        container.innerHTML = summaryHTML + `
            <div class="d-flex justify-content-between align-items-center py-2">
                <div>Subtotal:</div>
                <div>£${orderSummary.subtotal.toFixed(2)}</div>
            </div>
            <div class="d-flex justify-content-between align-items-center py-2">
                <div>Shipping:</div>
                <div>£${orderSummary.shipping_cost.toFixed(2)}</div>
            </div>
            ${orderSummary.consultation_fee > 0 ? `
            <div class="d-flex justify-content-between align-items-center py-2">
                <div>Consultation Fee:</div>
                <div>£${orderSummary.consultation_fee.toFixed(2)}</div>
            </div>
            ` : ''}
        `;

        totalElement.textContent = `£${orderSummary.total.toFixed(2)}`;
    }

    handleFileUpload(files) {
        const fileArray = Array.from(files);
        const previewContainer = document.getElementById('file-previews');
        const uploadedFilesSection = document.getElementById('uploaded-files');

        fileArray.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const filePreview = document.createElement('div');
                    filePreview.className = 'col-md-4';
                    filePreview.innerHTML = `
                        <div class="file-preview">
                            <img src="${e.target.result}" alt="Uploaded photo">
                            <button type="button" class="remove-file" onclick="consultation.removeFile(this)">
                                <i class="fas fa-times"></i>
                            </button>
                            <div class="file-type">
                                ${this.getFileType(index)}
                            </div>
                        </div>
                    `;
                    previewContainer.appendChild(filePreview);
                };
                reader.readAsDataURL(file);
            }
        });

        uploadedFilesSection.style.display = 'block';
        this.sessionData.verification.files = fileArray;
        this.saveSessionData();

        // Enable continue button if files are uploaded
        const continueBtn = document.getElementById('continue-to-bmi');
        if (files.length > 0 && continueBtn) {
            continueBtn.disabled = false;
        }
    }

    removeFile(button) {
        const filePreview = button.closest('.col-md-4');
        filePreview.remove();

        // Check if any files remain
        const remainingFiles = document.querySelectorAll('.file-preview').length;
        if (remainingFiles === 0) {
            document.getElementById('uploaded-files').style.display = 'none';
            const continueBtn = document.getElementById('continue-to-bmi');
            if (continueBtn) {
                continueBtn.disabled = true;
            }
        }
    }

    getFileType(index) {
        const types = ['Front Photo', 'Side Photo', 'ID Document'];
        return types[index] || `Photo ${index + 1}`;
    }
}

// Initialize the consultation flow when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.consultation = new ConsultationFlow();
});
