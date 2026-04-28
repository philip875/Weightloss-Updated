/**
 * Account management functions for consultation form
 */

/**
 * Validate account creation form
 */
function validateAccount() {
    const accountForm = document.getElementById('step-account');
    const name = accountForm.querySelector('#name');
    const email = accountForm.querySelector('#email');
    const password = accountForm.querySelector('#password');
    const confirmPassword = accountForm.querySelector('#password_confirmation');
    let isValid = true;

    // Basic client-side validation
    if (!name.value || name.value.trim() === '') {
        name.classList.add('is-invalid');
        isValid = false;
    } else {
        name.classList.remove('is-invalid');
    }

    if (!email.value || !email.value.includes('@')) {
        email.classList.add('is-invalid');
        isValid = false;
    } else {
        email.classList.remove('is-invalid');
    }

    if (!password.value || password.value.length < 8) {
        password.classList.add('is-invalid');
        isValid = false;
    } else {
        password.classList.remove('is-invalid');
    }

    if (password.value !== confirmPassword.value) {
        confirmPassword.classList.add('is-invalid');
        isValid = false;
    } else {
        confirmPassword.classList.remove('is-invalid');
    }

    if (!isValid) {
        return;
    }

    // Show loading indicator
    const continueButton = accountForm.querySelector('button[onclick="validateAccount()"]');
    continueButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    continueButton.disabled = true;
    
    // Store user info in localStorage for later use
    const userInfo = {
        name: name.value,
        email: email.value
    };
    localStorage.setItem('consultationUserInfo', JSON.stringify(userInfo));
    
    // Process account creation with delay for UI feedback
    setTimeout(() => {
        nextStep('products');
        continueButton.innerHTML = 'Continue';
        continueButton.disabled = false;
    }, 1000);

    // Submit the form in the background
    submitAccountFormInBackground(name.value, email.value, password.value, confirmPassword.value);
}

/**
 * Submit account form data to the server in the background
 */
function submitAccountFormInBackground(name, email, password, passwordConfirmation) {
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfTokenMeta ? csrfTokenMeta.getAttribute('content') : null;
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        return;
    }
    
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('password', password);
    formData.append('password_confirmation', passwordConfirmation);

    fetch("/register", {
        method: "POST",
        body: formData,
        headers: {
            "X-CSRF-TOKEN": csrfToken,
            "Accept": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        },
        credentials: "same-origin"
    })
    .then(response => {
        console.log("Registration submitted");
    })
    .catch(error => {
        console.error("Error submitting registration:", error);
    });
}