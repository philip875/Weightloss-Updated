/**
 * Payment handling functions
 */

/**
 * Initialize payment form fields
 */
document.addEventListener('DOMContentLoaded', function() {
    // Format card number with spaces
    const cardNumberInput = document.getElementById('card_number');
    if (cardNumberInput) {
        cardNumberInput.addEventListener('input', function(e) {
            // Remove non-digit characters
            let cardNumber = this.value.replace(/\D/g, '');
            
            // Add spaces after every 4 digits
            cardNumber = cardNumber.replace(/(\d{4})(?=\d)/g, '$1 ');
            
            // Update the input value
            this.value = cardNumber;
        });
    }

    // Format expiry date with slash
    const expiryDateInput = document.getElementById('expiry_date');
    if (expiryDateInput) {
        expiryDateInput.addEventListener('input', function(e) {
            // Remove non-digit characters
            let expiryDate = this.value.replace(/\D/g, '');
            
            // Insert slash after 2 digits
            if (expiryDate.length > 2) {
                expiryDate = expiryDate.slice(0, 2) + '/' + expiryDate.slice(2, 4);
            }
            
            // Limit to MM/YY format
            expiryDate = expiryDate.slice(0, 5);
            
            // Update the input value
            this.value = expiryDate;
        });
    }

    // Limit CVV to 3-4 digits
    const cvvInput = document.getElementById('cvv');
    if (cvvInput) {
        cvvInput.addEventListener('input', function(e) {
            // Remove non-digit characters
            let cvv = this.value.replace(/\D/g, '');
            
            // Limit to 4 digits
            cvv = cvv.slice(0, 4);
            
            // Update the input value
            this.value = cvv;
        });
    }
});

/**
 * Select a payment method
 */
function selectPaymentMethod(element, method) {
    // Remove active class from all payment methods
    const paymentMethods = document.querySelectorAll('.payment-method-card');
    paymentMethods.forEach(method => {
        method.classList.remove('active');
        method.querySelector('input').checked = false;
    });
    
    // Add active class to selected method
    element.classList.add('active');
    element.querySelector('input').checked = true;
    
    // Update any UI based on selected payment method
    updatePaymentMethodUI(method);
}

/**
 * Update UI based on selected payment method
 */
function updatePaymentMethodUI(method) {
    const paymentForm = document.getElementById('step-payment');
    if (!paymentForm) return;
    
    const cardDetailsSection = paymentForm.querySelector('.card');
    
    if (method === 'paypal') {
        // Hide card details for PayPal
        if (cardDetailsSection) {
            cardDetailsSection.style.display = 'none';
        }
    } else {
        // Show card details for card payment
        if (cardDetailsSection) {
            cardDetailsSection.style.display = 'block';
        }
    }
}