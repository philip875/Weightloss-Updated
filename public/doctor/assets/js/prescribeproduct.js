 
document.addEventListener('DOMContentLoaded', function() {
    const prescribeBtn = document.getElementById('prescribeBtn');
    const prescriptionModal = new bootstrap.Modal(document.getElementById('prescriptionModal'));
    
    if (prescribeBtn) {
        prescribeBtn.addEventListener('click', function() {
            prescriptionModal.show();
        });
    }
    document.querySelectorAll('.quantity-decrease').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            let value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
            }
        });
    });
    
    document.querySelectorAll('.quantity-increase').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.quantity-input');
            let value = parseInt(input.value);
            input.value = value + 1;
        });
    });
    const confirmBtn = document.getElementById('confirmPrescription');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            // Get all checked products and their quantities
            const selectedProducts = [];
            document.querySelectorAll('.form-check-input:checked').forEach(checkbox => {
                const productLabel = checkbox.closest('.form-check-label').querySelector('.product-info').textContent.trim();
                const quantity = checkbox.closest('.product-item').querySelector('.quantity-input').value;
                selectedProducts.push({ product: productLabel, quantity: quantity });
            });
             console.log('Selected products:', selectedProducts);
            prescriptionModal.hide();
            
            // You can add additional logic here, such as updating the UI or making an API call
            alert('Prescription confirmed!');
        });
    }
});
 