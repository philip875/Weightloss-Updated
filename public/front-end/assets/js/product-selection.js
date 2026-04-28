// product-payment.js - Combined product selection and payment functions

let selectedProducts = [];
let currentProduct = null;
let currentDiscount = {
    code: '',
    type: '',
    value: 0,
    applied: false
};

document.addEventListener('DOMContentLoaded', function() {
    setupProductCards();
    initializeDiscountCode();
    const errorMessage = document.getElementById('products-error');
    if (errorMessage) {
        errorMessage.style.display = 'none';
    }

    document.addEventListener('validateAddress', function() {
        setTimeout(function() {
            updateOrderSummary();
        }, 100);
    });

    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.target.classList.contains('active') &&
                mutation.target.id === 'step-payment') {
                updateOrderSummary();
            }
        });
    });

    const paymentStep = document.getElementById('step-payment');
    if (paymentStep) {
        observer.observe(paymentStep, { attributes: true });
    }

    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            addProductDataToForm(form);
        });
    }

    setupShippingMethods();
    initializeSuperCheckout();
});

function setupProductCards() {
    const productCards = document.querySelectorAll('.product-card');
    productCards.forEach(card => {
        const checkbox = card.querySelector('.product-checkbox');

        checkbox.addEventListener('change', function() {
            if (this.checked) {
                card.classList.add('selected');
            } else {
                card.classList.remove('selected');
            }

            updateSelectedProducts();
        });

        card.addEventListener('click', function(e) {
            if (e.target !== checkbox && !e.target.closest('.checkmark')) {
                const productItem = card.closest('.product-item');
                showProductDetails(productItem);

                checkbox.checked = !checkbox.checked;
                if (checkbox.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }

                updateSelectedProducts();
                e.preventDefault();
            }
        });
    });
}

function setupShippingMethods() {
    document.querySelectorAll('input[name="shipping_method"]').forEach(input => {
        input.addEventListener('change', function () {
            let shippingCost = 0;
            if (this.value === 'royal_mail_48') {
                shippingCost = 3.95;
            } else if (this.value === 'royal_mail_24') {
                shippingCost = 4.95;
            } else if (this.value === 'free_shipping') {
                shippingCost = 0;
            }

            const shippingElement = document.getElementById('order-shipping');
            if (shippingElement) {
                shippingElement.textContent = `£${shippingCost.toFixed(2)}`;
            }

            updateOrderTotal();
            updateOrderSummary();
        });
    });
}


function initializeSuperCheckout() {
    setTimeout(updateSuperCheckoutAmount, 300);

    const paymentStep = document.getElementById('step-payment');
    if (paymentStep) {
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' &&
                    mutation.attributeName === 'class' &&
                    paymentStep.classList.contains('active')) {
                    setTimeout(updateSuperCheckoutAmount, 100);
                }
            });
        });

        observer.observe(paymentStep, { attributes: true });
    }

    const completeOrderButton = document.querySelector('button[type="submit"]');
    if (completeOrderButton) {
        completeOrderButton.addEventListener('click', function(e) {
            const superCheckout = document.querySelector('super-checkout');
            if (superCheckout) {
                e.preventDefault();
                handlePlaceOrderClicked();
            }
        });
    }
}

function updateSelectedProducts() {
    selectedProducts = [];

    const checkboxes = document.querySelectorAll('.product-checkbox:checked');
    checkboxes.forEach(checkbox => {
        const productItem = checkbox.closest('.product-item');
        const productId = productItem.dataset.id;
        const productTitle = productItem.dataset.title;
        const productPrice = parseFloat(productItem.dataset.price);

        selectedProducts.push({
            id: productId,
            title: productTitle,
            price: productPrice
        });
    });

    const selectedCount = document.getElementById('selected-count');
    if (selectedCount) {
        selectedCount.textContent = selectedProducts.length;
    }

    const selectedSummary = document.querySelector('.selected-products-summary');
    if (selectedSummary) {
        selectedSummary.style.display = selectedProducts.length > 0 ? 'block' : 'none';
    }

    const totalPrice = calculateSubtotal();
    updateSelectedProductsTable(totalPrice);
    updateHiddenProductInputs(checkboxes);

    const paymentStep = document.getElementById('step-payment');
    if (paymentStep && paymentStep.classList.contains('active')) {
        updateOrderSummary();
    }
}

function updateHiddenProductInputs(selectedProducts) {
    const container = document.getElementById('product-data-container');
    if (!container) return;

    container.innerHTML = '';

    selectedProducts.forEach((checkbox, index) => {
        const productCard = checkbox.closest('.product-item');
        if (!productCard) return;

        const productId = productCard.dataset.id;
        const productTitle = productCard.dataset.title;
        const productPrice = productCard.dataset.price;

        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = `product_data[${index}][id]`;
        idInput.value = productId;

        const titleInput = document.createElement('input');
        titleInput.type = 'hidden';
        titleInput.name = `product_data[${index}][title]`;
        titleInput.value = productTitle;

        const priceInput = document.createElement('input');
        priceInput.type = 'hidden';
        priceInput.name = `product_data[${index}][price]`;
        priceInput.value = productPrice;

        container.appendChild(idInput);
        container.appendChild(titleInput);
        container.appendChild(priceInput);
    });
}

function calculateSubtotal() {
    return selectedProducts.reduce((sum, product) => sum + parseFloat(product.price), 0);
}

function updateSelectedProductsTable(totalPrice) {
    const tableElement = document.getElementById('selected-products-table');
    const tableBodyElement = document.getElementById('selected-products-list');
    const totalPriceElement = document.getElementById('products-total-price');

    if (!tableBodyElement) return;

    tableBodyElement.innerHTML = '';
    selectedProducts.forEach(product => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" checked disabled>
                </div>
            </td>
            <td>${product.title}</td>
            <td class="text-end">£${parseFloat(product.price).toFixed(2)}</td>
            <td>
                <button type="button" class="btn-remove" onclick="removeProduct('${product.id}')">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;
        tableBodyElement.appendChild(row);
    });

    if (totalPriceElement) {
        totalPriceElement.textContent = `£${totalPrice.toFixed(2)}`;
    }

    if (tableElement) {
        tableElement.style.display = selectedProducts.length > 0 ? 'block' : 'none';
    }
}

function removeProduct(productId) {
    const checkbox = document.querySelector(`.product-item[data-id="${productId}"] .product-checkbox`);
    if (checkbox) {
        checkbox.checked = false;
        const productCard = checkbox.closest('.product-card');
        if (productCard) {
            productCard.classList.remove('selected');
        }
        updateSelectedProducts();
    }
}

function showProductDetails(productItem) {
    const productId = productItem.dataset.id;
    const productTitle = productItem.dataset.title;
    const productPrice = productItem.dataset.price;

    currentProduct = {
        id: productId,
        title: productTitle,
        price: productPrice
    };

    const productDetailsSection = document.getElementById('product-details-section');
    const productTitleElement = document.getElementById('selected-product-title');

    if (productTitleElement) {
        productTitleElement.textContent = productTitle;
    }

    fetchRelatedProducts(productId);

    if (productDetailsSection) {
        productDetailsSection.style.display = 'block';
        productDetailsSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}

function closeProductDetails() {
    const detailsSection = document.getElementById('product-details-section');
    if (detailsSection) {
        detailsSection.style.display = 'none';
    }
    currentProduct = null;
}

function fetchRelatedProducts(productId) {
    const relatedProductsContainer = document.getElementById('related-products');
    if (!relatedProductsContainer) return;

    relatedProductsContainer.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

    fetch(`/super-admin/api/products/${productId}/related-products`)
        .then(response => response.json())
        .then(data => {
            displayRelatedProducts(data, relatedProductsContainer);
        })
        .catch(error => {
            console.error('Error fetching related products:', error);
            relatedProductsContainer.innerHTML = '<div class="alert alert-danger">Failed to load related products. Please try again.</div>';
        });
}

function displayRelatedProducts(relatedProductsData, container) {
    container.innerHTML = '';

    if (!relatedProductsData || relatedProductsData.length === 0) {
        container.innerHTML = '<p class="text-muted">No related products available.</p>';
        return;
    }

    const groupedProducts = {};

    relatedProductsData.forEach(group => {
        if (!groupedProducts[group.selling_point]) {
            groupedProducts[group.selling_point] = [];
        }

        group.items.forEach(item => {
            if (item.related_product) {
                groupedProducts[group.selling_point].push(item.related_product);
            }
        });
    });

    for (const sellingPoint in groupedProducts) {
        const products = groupedProducts[sellingPoint];

        const groupHeader = document.createElement('div');
        groupHeader.className = 'related-products-group mb-3';
        groupHeader.innerHTML = `<h6 class="selling-point mb-2">${sellingPoint}</h6>`;
        container.appendChild(groupHeader);

        const productList = document.createElement('div');
        productList.className = 'related-products-list';

        products.forEach(product => {
            const productItem = document.createElement('div');
            productItem.className = 'related-product-item';
            productItem.dataset.id = product.id;

            let imageHtml;
            if (product.main_image) {
                imageHtml = `<img src="/storage/${product.main_image.filepath}" alt="${product.title}" class="img-fluid">`;
            } else {
                imageHtml = `<div class="placeholder-img"><i class="fas fa-image"></i></div>`;
            }

            const price = parseFloat(product.price).toFixed(2);

            productItem.innerHTML = `
                <div class="img-container">
                    ${imageHtml}
                </div>
                <div class="product-info">
                    <div class="name">${product.title}</div>
                    <div class="price">£${price}</div>
                </div>
                <button class="btn btn-sm btn-primary add-to-cart-btn">Add</button>
            `;

            const addButton = productItem.querySelector('.add-to-cart-btn');
            addButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                addRelatedProductToCart(product);
            });

            productList.appendChild(productItem);
        });

        container.appendChild(productList);
    }
}

function addRelatedProductToCart(product) {
    const existingProduct = selectedProducts.find(p => p.id === product.id);
    if (existingProduct) {
        showNotification(`${product.title} is already in your selection.`);
        return;
    }

    const checkbox = document.querySelector(`.product-item[data-id="${product.id}"] .product-checkbox`);
    if (checkbox) {
        checkbox.checked = true;
        checkbox.closest('.product-card').classList.add('selected');
    } else {
        selectedProducts.push({
            id: product.id,
            title: product.title,
            price: parseFloat(product.price)
        });

        const form = document.querySelector('form');
        if (form) {
            const hiddenCheckbox = document.createElement('input');
            hiddenCheckbox.type = 'checkbox';
            hiddenCheckbox.name = 'products[]';
            hiddenCheckbox.value = product.id;
            hiddenCheckbox.checked = true;
            hiddenCheckbox.style.display = 'none';
            hiddenCheckbox.classList.add('related-product-checkbox');
            form.appendChild(hiddenCheckbox);
        }
    }

    updateSelectedProducts();
    showNotification(`${product.title} added to your selection.`);
}

function showNotification(message) {
    let notificationContainer = document.getElementById('notification-container');
    if (!notificationContainer) {
        notificationContainer = document.createElement('div');
        notificationContainer.id = 'notification-container';
        notificationContainer.style.position = 'fixed';
        notificationContainer.style.bottom = '20px';
        notificationContainer.style.right = '20px';
        notificationContainer.style.zIndex = '9999';
        document.body.appendChild(notificationContainer);
    }

    const notification = document.createElement('div');
    notification.className = 'alert alert-success alert-dismissible fade show';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    notificationContainer.appendChild(notification);

    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 150);
    }, 3000);
}

function updateOrderSummary() {
    const orderSummaryItems = document.getElementById('order-summary-items');
    const orderSubtotal = document.getElementById('order-subtotal');
    const orderShipping = document.getElementById('order-shipping');
    const orderTax = document.getElementById('order-tax');
    const orderTotal = document.getElementById('order-total');

    if (!orderSummaryItems || !orderSubtotal || !orderShipping || !orderTax || !orderTotal) {
        return;
    }

    orderSummaryItems.innerHTML = '';

    let subtotal = calculateSubtotal();

    selectedProducts.forEach(product => {
        const itemElement = document.createElement('div');
        itemElement.className = 'd-flex justify-content-between mb-2';
        itemElement.innerHTML = `
            <span>${product.title}</span>
            <span>£${parseFloat(product.price).toFixed(2)}</span>
        `;

        orderSummaryItems.appendChild(itemElement);
    });

const shippingMethod = document.querySelector('input[name="shipping_method"]:checked');
let shippingCost = 0;
if (shippingMethod) {
    if (shippingMethod.value === 'royal_mail_24') {
        shippingCost = 4.95;
    } else if (shippingMethod.value === 'royal_mail_48') {
        shippingCost = 3.95;
    } else if (shippingMethod.value === 'free_shipping') {
        shippingCost = 0;
    }
}
    // const taxRate = 0.20;
    // const tax = subtotal * taxRate;
    const total = subtotal + shippingCost;

    orderSubtotal.textContent = `£${subtotal.toFixed(2)}`;
    orderShipping.textContent = `£${shippingCost.toFixed(2)}`;
    orderTax.textContent = `£${tax.toFixed(2)}`;
    orderTotal.textContent = `£${total.toFixed(2)}`;

    updateOrderSummaryInputs(document.getElementById('consultationForm'), subtotal, shippingCost, tax, total, selectedProducts);
    updateSuperCheckoutAmount();
}

function updateOrderTotal() {
    const subtotal = parseFloat(document.getElementById('order-subtotal').textContent.replace('£', '')) || 0;
    const shipping = parseFloat(document.getElementById('order-shipping').textContent.replace('£', '')) || 0;
    const tax = parseFloat(document.getElementById('order-tax').textContent.replace('£', '')) || 0;

    const total = subtotal + shipping;
    document.getElementById('order-total').textContent = `£${total.toFixed(2)}`;

    updateSuperCheckoutAmount();
}

function updateSuperCheckoutAmount() {
    const orderTotalElement = document.getElementById('order-total');
    if (!orderTotalElement) return;

    const totalText = orderTotalElement.textContent;
    const totalValue = parseFloat(totalText.replace('£', '')) || 0;

    const totalInPence = Math.round(totalValue * 100); // Convert pounds to pence

    const checkoutComponent = document.querySelector('super-checkout');
    if (checkoutComponent) {
        // Set amount in **pence**, as required by Super Payments
        checkoutComponent.setAttribute('amount', totalInPence.toString());
    }
}



function updateOrderSummaryInputs(form, subtotal, shippingCost, tax, total, selectedProducts) {
    if (!form) return;

    let orderSubtotalInput = form.querySelector('input[name="order_subtotal"]');
    if (!orderSubtotalInput) {
        orderSubtotalInput = document.createElement('input');
        orderSubtotalInput.type = 'hidden';
        orderSubtotalInput.name = 'order_subtotal';
        form.appendChild(orderSubtotalInput);
    }
    orderSubtotalInput.value = subtotal.toFixed(2);

    let orderShippingInput = form.querySelector('input[name="order_shipping"]');
    if (!orderShippingInput) {
        orderShippingInput = document.createElement('input');
        orderShippingInput.type = 'hidden';
        orderShippingInput.name = 'order_shipping';
        form.appendChild(orderShippingInput);
    }
    orderShippingInput.value = shippingCost.toFixed(2);

    let orderTaxInput = form.querySelector('input[name="order_tax"]');
    if (!orderTaxInput) {
        orderTaxInput = document.createElement('input');
        orderTaxInput.type = 'hidden';
        orderTaxInput.name = 'order_tax';
        form.appendChild(orderTaxInput);
    }
    orderTaxInput.value = tax.toFixed(2);

    let orderTotalInput = form.querySelector('input[name="order_total"]');
    if (!orderTotalInput) {
        orderTotalInput = document.createElement('input');
        orderTotalInput.type = 'hidden';
        orderTotalInput.name = 'order_total';
        form.appendChild(orderTotalInput);
    }
    orderTotalInput.value = total.toFixed(2);

    let cartDataInput = form.querySelector('input[name="cart_data"]');
    if (!cartDataInput) {
        cartDataInput = document.createElement('input');
        cartDataInput.type = 'hidden';
        cartDataInput.name = 'cart_data';
        form.appendChild(cartDataInput);
    }

    const cartData = {
        products: Array.from(selectedProducts).map(product => ({
            id: product.id,
            title: product.title,
            price: parseFloat(product.price),
            quantity: 1
        })),
        summary: {
            subtotal: subtotal,
            shipping: shippingCost,
            tax: tax,
            total: total
        }
    };

    cartDataInput.value = JSON.stringify(cartData);
}

function addProductDataToForm(form) {
    const existingFields = form.querySelectorAll('input[name^="product_data"]');
    existingFields.forEach(field => field.remove());

    selectedProducts.forEach((product, index) => {
        const idField = document.createElement('input');
        idField.type = 'hidden';
        idField.name = `product_data[${index}][id]`;
        idField.value = product.id;
        form.appendChild(idField);

        const titleField = document.createElement('input');
        titleField.type = 'hidden';
        titleField.name = `product_data[${index}][title]`;
        titleField.value = product.title;
        form.appendChild(titleField);

        const priceField = document.createElement('input');
        priceField.type = 'hidden';
        priceField.name = `product_data[${index}][price]`;
        priceField.value = product.price;
        form.appendChild(priceField);
    });

    const selectedShippingMethod = document.querySelector('input[name="shipping_method"]:checked').value;

    const shippingMethodField = document.createElement('input');
    shippingMethodField.type = 'hidden';
    shippingMethodField.name = 'shipping_method';
    shippingMethodField.value = selectedShippingMethod;
    form.appendChild(shippingMethodField);

    const subtotal = calculateSubtotal();
   let shipping = 0.00;

if (subtotal > 0) {
    if (selectedShippingMethod === 'royal_mail_48') {
        shipping = 3.95;
    } else if (selectedShippingMethod === 'royal_mail_24') {
        shipping = 4.95;
    } else if (selectedShippingMethod === 'free_shipping') {
        shipping = 0.00;
    }
}

    // const tax = subtotal * 0.20;
    const total = subtotal + shipping ;

    const subtotalField = document.createElement('input');
    subtotalField.type = 'hidden';
    subtotalField.name = 'order_subtotal';
    subtotalField.value = subtotal.toFixed(2);
    form.appendChild(subtotalField);

    const shippingField = document.createElement('input');
    shippingField.type = 'hidden';
    shippingField.name = 'order_shipping';
    shippingField.value = shipping.toFixed(2);
    form.appendChild(shippingField);

    const taxField = document.createElement('input');
    taxField.type = 'hidden';
    taxField.name = 'order_tax';
    taxField.value = tax.toFixed(2);
    form.appendChild(taxField);

    const totalField = document.createElement('input');
    totalField.type = 'hidden';
    totalField.name = 'order_total';
    totalField.value = total.toFixed(2);
    form.appendChild(totalField);

    addCartDataToForm(form);
}

function addCartDataToForm(form) {
    const subtotal = parseFloat(document.getElementById('order-subtotal').textContent.replace('£', '')) || 0;
    const shipping = parseFloat(document.getElementById('order-shipping').textContent.replace('£', '')) || 0;
    const tax = parseFloat(document.getElementById('order-tax').textContent.replace('£', '')) || 0;
    const total = parseFloat(document.getElementById('order-total').textContent.replace('£', '')) || 0;

    const cartData = {
        products: selectedProducts.map(product => ({
            id: product.id,
            title: product.title,
            price: parseFloat(product.price),
            quantity: 1
        })),
        summary: {
            subtotal: subtotal,
            shipping: shipping,
            tax: tax,
            total: total
        }
    };

    const cartDataField = document.createElement('input');
    cartDataField.type = 'hidden';
    cartDataField.name = 'cart_data';
    cartDataField.value = JSON.stringify(cartData);
    form.appendChild(cartDataField);
}

function selectPaymentMethod(element, method) {
    const paymentMethods = document.querySelectorAll('.payment-method-card');
    paymentMethods.forEach(card => card.classList.remove('active'));

    element.classList.add('active');

    const radio = element.querySelector('input[type="radio"]');
    if (radio) radio.checked = true;

    const cardDetails = document.getElementById('card-details');
    if (cardDetails) {
        cardDetails.style.display = method === 'card' ? 'block' : 'none';
    }

    updateOrderSummary();
}

async function handlePlaceOrderClicked() {
    try {
        const payButton = document.querySelector('button.btn-successs');
        if (payButton) {
            payButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            payButton.disabled = true;
        }

        updateSuperCheckoutAmount();

        const result = await window.superCheckout.submit();

        if (result.status === "FAILURE") {
            if (result.errorMessage) {
                alert(result.errorMessage);
            } else {
                alert("Payment failed. No money has been taken from your account. Please try again.");
            }

            if (payButton) {
                payButton.innerHTML = 'Complete Payment';
                payButton.disabled = false;
            }
        } else if (result.status === "SUCCESS") {
            const form = document.querySelector('form');
            if (form) {
                const paymentStatusField = document.createElement('input');
                paymentStatusField.type = 'hidden';
                paymentStatusField.name = 'payment_status';
                paymentStatusField.value = 'paid';
                form.appendChild(paymentStatusField);

                if (result.paymentId) {
                    const paymentIdField = document.createElement('input');
                    paymentIdField.type = 'hidden';
                    paymentIdField.name = 'payment_id';
                    paymentIdField.value = result.paymentId;
                    form.appendChild(paymentIdField);
                }

                const paymentAmountField = document.createElement('input');
                paymentAmountField.type = 'hidden';
                paymentAmountField.name = 'payment_amount';

                const orderTotal = document.getElementById('order-total');
                const totalValue = orderTotal ? parseFloat(orderTotal.textContent.replace('£', '')) : 0;
                paymentAmountField.value = totalValue.toFixed(2);
                form.appendChild(paymentAmountField);

                addCartDataToForm(form);

                form.submit();
            } else {
                window.location.href = '/checkout/success';
            }
        }
    } catch (error) {
        console.error('Payment error:', error);
        alert('An error occurred during payment processing. Please try again.');

        const payButton = document.querySelector('button.btn-success');
        if (payButton) {
            payButton.innerHTML = 'Complete Payment';
            payButton.disabled = false;
        }
    }
}

function validateProducts() {
    if (selectedProducts.length === 0) {
        const errorElement = document.getElementById('products-error');
        if (errorElement) {
            errorElement.style.display = 'block';
        }
        return false;
    }

    const errorElement = document.getElementById('products-error');
    if (errorElement) {
        errorElement.style.display = 'none';
    }

    nextStep('address');
    return true;
}

function validateAddress() {
    const addressForm = document.getElementById('step-address');
    const requiredInputs = addressForm.querySelectorAll('input[required], select[required]');
    let isValid = true;

    requiredInputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    if (isValid) {
        document.dispatchEvent(new CustomEvent('validateAddress'));
        nextStep('payment');
        setTimeout(updateOrderSummary, 100);
    }

    return isValid;
}
window.updateSelectedProducts = updateSelectedProducts;
window.updateHiddenProductInputs = updateHiddenProductInputs;
window.removeProduct = removeProduct;
window.openProductDetails = openProductDetails;
window.closeProductDetails = closeProductDetails;
window.addRelatedProductToCart = addRelatedProductToCart;
window.updateOrderSummary = updateOrderSummary;
window.selectPaymentMethod = selectPaymentMethod;
window.validateProducts = validateProducts;
window.validateAddress = validateAddress;
window.handlePlaceOrderClicked = handlePlaceOrderClicked;
function initializeDiscountCode() {
    const applyDiscountBtn = document.getElementById('apply-discount-btn');
    const discountInput = document.getElementById('discount-code');

    if (applyDiscountBtn && discountInput) {
        // Remove any existing event listeners
        applyDiscountBtn.replaceWith(applyDiscountBtn.cloneNode(true));
        const newApplyDiscountBtn = document.getElementById('apply-discount-btn');

        newApplyDiscountBtn.addEventListener('click', function() {
            const currentMode = this.getAttribute('data-mode') || 'apply';

            if (currentMode === 'apply') {
                applyDiscount(discountInput.value);
            } else if (currentMode === 'remove') {
                removeDiscount();
            }
        });

        // Allow applying discount with Enter key
        discountInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const currentMode = newApplyDiscountBtn.getAttribute('data-mode') || 'apply';

                if (currentMode === 'apply') {
                    applyDiscount(discountInput.value);
                }
            }
        });
    }
}

function applyDiscount(code) {
    if (!code) {
        showDiscountMessage('Please enter a discount code.', 'warning');
        return;
    }

    // Show loading state
    const applyBtn = document.getElementById('apply-discount-btn');
    const originalBtnText = applyBtn.innerHTML;
    applyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    applyBtn.disabled = true;

    // Get current order amount for validation
    const orderAmount = calculateSubtotal();

    // Call API to validate discount code
    fetch('/validate-discount', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            code: code,
            order_amount: orderAmount,
            products: selectedProducts.map(p => p.id)
        })
    })
    .then(response => response.json())
    .then(data => {
        applyBtn.innerHTML = originalBtnText;
        applyBtn.disabled = false;

        if (data.valid) {
            // Calculate discount amount based on type and value
            let discountAmount = 0;
            const subtotal = calculateSubtotal();

            if (data.type === 'percentage' || data.type === 'first_order') {
                // For percentage and first_order discounts, calculate percentage of subtotal
                const percentage = parseFloat(data.value);
                discountAmount = subtotal * (percentage / 100);
            } else if (data.type === 'fixed_amount') {
                // For fixed amount, use the value directly (but don't exceed subtotal)
                discountAmount = Math.min(parseFloat(data.value), subtotal);
            } else if (data.discount_amount && data.discount_amount > 0) {
                // Use server-calculated discount amount if provided
                discountAmount = parseFloat(data.discount_amount);
            }

            // Store the discount details
            currentDiscount = {
                code: code,
                type: data.type,
                value: parseFloat(data.value),
                discount_amount: discountAmount,
                applied: true
            };

            // Show success message
            showDiscountMessage(data.success || 'Discount applied successfully.', 'success');

            // Update discount amount display
            const discountAmountEl = document.getElementById('order-discount');
            if (discountAmountEl) {
                discountAmountEl.textContent = `-£${discountAmount.toFixed(2)}`;
            }

            // Show discount details
            const discountDetails = document.getElementById('discount-details');
            if (discountDetails) {
                discountDetails.classList.remove('d-none');
            }

            // Update the order summary
            updateOrderSummary();

            // Disable the input field
            document.getElementById('discount-code').disabled = true;

            // Change button to "Remove"
            applyBtn.innerHTML = 'Remove';
            applyBtn.classList.remove('btn-outline-secondary');
            applyBtn.classList.add('btn-outline-danger');
            applyBtn.setAttribute('data-mode', 'remove');

        } else {
            // Show error message
            showDiscountMessage(data.message || 'Invalid discount code.', 'danger');

            // Hide discount details
            const discountDetails = document.getElementById('discount-details');
            if (discountDetails) {
                discountDetails.classList.add('d-none');
            }
        }
    })
    .catch(error => {
        console.error('Error applying discount:', error);
        applyBtn.innerHTML = originalBtnText;
        applyBtn.disabled = false;
        showDiscountMessage('An error occurred. Please try again.', 'danger');
    });
}

function removeDiscount() {
    // Reset discount
    currentDiscount = {
        code: '',
        type: '',
        value: 0,
        discount_amount: 0,
        applied: false
    };

    // Update UI
    const discountInput = document.getElementById('discount-code');
    const applyBtn = document.getElementById('apply-discount-btn');

    discountInput.value = '';
    discountInput.disabled = false;

    applyBtn.innerHTML = 'Apply';
    applyBtn.classList.remove('btn-outline-danger');
    applyBtn.classList.add('btn-outline-secondary');
    applyBtn.setAttribute('data-mode', 'apply');

    // Hide discount message and details
    showDiscountMessage('', '');
    const discountDetails = document.getElementById('discount-details');
    if (discountDetails) {
        discountDetails.classList.add('d-none');
    }

    // Update order summary
    updateOrderSummary();
}

function showDiscountMessage(message, type) {
    const messageElement = document.getElementById('discount-message');
    if (!messageElement) return;

    if (!message) {
        messageElement.innerHTML = '';
        messageElement.className = 'mt-2';
        return;
    }

    messageElement.innerHTML = message;
    messageElement.className = `mt-2 text-${type}`;
}

// Updated updateOrderSummary function to properly handle discounts
function updateOrderSummary() {
    const orderSummaryItems = document.getElementById('order-summary-items');
    const orderSubtotal = document.getElementById('order-subtotal');
    const orderShipping = document.getElementById('order-shipping');
    const orderTax = document.getElementById('order-tax');
    const orderTotal = document.getElementById('order-total');
    const orderDiscount = document.getElementById('order-discount');
    const discountDetails = document.getElementById('discount-details');

    if (!orderSummaryItems || !orderSubtotal || !orderShipping || !orderTax || !orderTotal) {
        return;
    }

    orderSummaryItems.innerHTML = '';

    let subtotal = calculateSubtotal();

    selectedProducts.forEach(product => {
        const itemElement = document.createElement('div');
        itemElement.className = 'd-flex justify-content-between mb-2';
        itemElement.innerHTML = `
            <span>${product.title}</span>
            <span>£${parseFloat(product.price).toFixed(2)}</span>
        `;

        orderSummaryItems.appendChild(itemElement);
    });

const shippingMethod = document.querySelector('input[name="shipping_method"]:checked');
const shippingCost = shippingMethod
  ? shippingMethod.value === 'royal_mail_24'
    ? 4.95
    : shippingMethod.value === 'free_shipping'
      ? 0.00
      : 3.95
  : 0.00;

    // Calculate discount amount
    let discountAmount = 0;
    if (currentDiscount.applied) {
        discountAmount = currentDiscount.discount_amount || 0;

        // Show discount details
        if (orderDiscount) {
            orderDiscount.textContent = `-£${discountAmount.toFixed(2)}`;
        }
        if (discountDetails) {
            discountDetails.classList.remove('d-none');
        }
    } else {
        // Hide discount details
        if (discountDetails) {
            discountDetails.classList.add('d-none');
        }
    }

    // Apply discount to subtotal
    const discountedSubtotal = subtotal - discountAmount;

    // Calculate tax on discounted subtotal (0% tax rate as per your code)
    const taxRate = 0;
    const tax = discountedSubtotal * taxRate;

    // Calculate final total
    const total = discountedSubtotal + shippingCost + tax;

    orderSubtotal.textContent = `£${subtotal.toFixed(2)}`;
    orderShipping.textContent = `£${shippingCost.toFixed(2)}`;
    orderTax.textContent = `£${tax.toFixed(2)}`;
    orderTotal.textContent = `£${total.toFixed(2)}`;

    updateOrderSummaryInputs(document.getElementById('consultationForm'), subtotal, discountAmount, shippingCost, tax, total, selectedProducts);
    updateSuperCheckoutAmount();
}

// Updated function to include discount properly
function updateOrderSummaryInputs(form, subtotal, discountAmount, shippingCost, tax, total, selectedProducts) {
    if (!form) return;

    // Helper function to create or update hidden input
    function createOrUpdateHiddenInput(name, value) {
        let input = form.querySelector(`input[name="${name}"]`);
        if (!input) {
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            form.appendChild(input);
        }
        input.value = value;
    }

    createOrUpdateHiddenInput('order_subtotal', subtotal.toFixed(2));
    createOrUpdateHiddenInput('order_discount', discountAmount.toFixed(2));
    createOrUpdateHiddenInput('order_shipping', shippingCost.toFixed(2));
    createOrUpdateHiddenInput('order_tax', tax.toFixed(2));
    createOrUpdateHiddenInput('order_total', total.toFixed(2));

    // Add discount code input if applied
    if (currentDiscount.applied) {
        createOrUpdateHiddenInput('discount_code', currentDiscount.code);
    } else {
        // Remove discount code input if not applied
        const discountCodeInput = form.querySelector('input[name="discount_code"]');
        if (discountCodeInput) {
            discountCodeInput.remove();
        }
    }

    let cartDataInput = form.querySelector('input[name="cart_data"]');
    if (!cartDataInput) {
        cartDataInput = document.createElement('input');
        cartDataInput.type = 'hidden';
        cartDataInput.name = 'cart_data';
        form.appendChild(cartDataInput);
    }

    const cartData = {
        products: Array.from(selectedProducts).map(product => ({
            id: product.id,
            title: product.title,
            price: parseFloat(product.price),
            quantity: 1
        })),
        summary: {
            subtotal: subtotal,
            discount: discountAmount,
            discount_code: currentDiscount.applied ? currentDiscount.code : null,
            shipping: shippingCost,
            tax: tax,
            total: total
        }
    };

    cartDataInput.value = JSON.stringify(cartData);
}

// Updated addProductDataToForm function
function addProductDataToForm(form) {
    const existingFields = form.querySelectorAll('input[name^="product_data"]');
    existingFields.forEach(field => field.remove());

    selectedProducts.forEach((product, index) => {
        const idField = document.createElement('input');
        idField.type = 'hidden';
        idField.name = `product_data[${index}][id]`;
        idField.value = product.id;
        form.appendChild(idField);

        const titleField = document.createElement('input');
        titleField.type = 'hidden';
        titleField.name = `product_data[${index}][title]`;
        titleField.value = product.title;
        form.appendChild(titleField);

        const priceField = document.createElement('input');
        priceField.type = 'hidden';
        priceField.name = `product_data[${index}][price]`;
        priceField.value = product.price;
        form.appendChild(priceField);
    });

    const selectedShippingMethod = document.querySelector('input[name="shipping_method"]:checked');
    if (selectedShippingMethod) {
        const shippingMethodField = document.createElement('input');
        shippingMethodField.type = 'hidden';
        shippingMethodField.name = 'shipping_method';
        shippingMethodField.value = selectedShippingMethod.value;
        form.appendChild(shippingMethodField);
    }

    const subtotal = calculateSubtotal();

    // Calculate discount
    let discountAmount = 0;
    if (currentDiscount.applied) {
        discountAmount = currentDiscount.discount_amount || 0;

        // Add discount code to form
        const discountCodeField = document.createElement('input');
        discountCodeField.type = 'hidden';
        discountCodeField.name = 'discount_code';
        discountCodeField.value = currentDiscount.code;
        form.appendChild(discountCodeField);
    }

    const discountedSubtotal = subtotal - discountAmount;

let shipping = 0.00;

if (subtotal > 0) {
    if (selectedShippingMethod === 'royal_mail_48') {
        shipping = 3.95;
    } else if (selectedShippingMethod === 'royal_mail_24') {
        shipping = 4.95;
    } else if (selectedShippingMethod === 'free_shipping') {
        shipping = 0.00;
    }
}


    const tax = 0; // No tax as per your code
    const total = discountedSubtotal + shipping + tax;

    const subtotalField = document.createElement('input');
    subtotalField.type = 'hidden';
    subtotalField.name = 'order_subtotal';
    subtotalField.value = subtotal.toFixed(2);
    form.appendChild(subtotalField);

    const discountField = document.createElement('input');
    discountField.type = 'hidden';
    discountField.name = 'order_discount';
    discountField.value = discountAmount.toFixed(2);
    form.appendChild(discountField);

    const shippingField = document.createElement('input');
    shippingField.type = 'hidden';
    shippingField.name = 'order_shipping';
    shippingField.value = shipping.toFixed(2);
    form.appendChild(shippingField);

    const taxField = document.createElement('input');
    taxField.type = 'hidden';
    taxField.name = 'order_tax';
    taxField.value = tax.toFixed(2);
    form.appendChild(taxField);

    const totalField = document.createElement('input');
    totalField.type = 'hidden';
    totalField.name = 'order_total';
    totalField.value = total.toFixed(2);
    form.appendChild(totalField);

    addCartDataToForm(form);
}

// Updated addCartDataToForm function
function addCartDataToForm(form) {
    const subtotal = parseFloat(document.getElementById('order-subtotal').textContent.replace('£', '')) || 0;

    // Get discount amount
    let discountAmount = 0;
    if (currentDiscount.applied) {
        const discountElement = document.getElementById('order-discount');
        if (discountElement) {
            discountAmount = parseFloat(discountElement.textContent.replace('-£', '').replace('£', '')) || 0;
        }
    }

    const shipping = parseFloat(document.getElementById('order-shipping').textContent.replace('£', '')) || 0;
    const tax = parseFloat(document.getElementById('order-tax').textContent.replace('£', '')) || 0;
    const total = parseFloat(document.getElementById('order-total').textContent.replace('£', '')) || 0;

    const cartData = {
        products: selectedProducts.map(product => ({
            id: product.id,
            title: product.title,
            price: parseFloat(product.price),
            quantity: 1
        })),
        summary: {
            subtotal: subtotal,
            discount: discountAmount,
            discount_code: currentDiscount.applied ? currentDiscount.code : null,
            shipping: shipping,
            tax: tax,
            total: total
        }
    };

    // Remove existing cart data field
    const existingCartData = form.querySelector('input[name="cart_data"]');
    if (existingCartData) {
        existingCartData.remove();
    }

    const cartDataField = document.createElement('input');
    cartDataField.type = 'hidden';
    cartDataField.name = 'cart_data';
    cartDataField.value = JSON.stringify(cartData);
    form.appendChild(cartDataField);
}
