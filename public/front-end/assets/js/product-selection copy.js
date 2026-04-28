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
        input.addEventListener('change', function() {
            let shippingCost = 0;
            if (this.value === 'royal_mail_48') {
                shippingCost = 3.95;
            } else if (this.value === 'royal_mail_24') {
                shippingCost = 4.95;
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

    fetchSideProducts(productId);

    if (productDetailsSection) {
        productDetailsSection.style.display = 'block';
        productDetailsSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
}
function fetchSideProducts(productId) {
    const sideProductsContainer = document.getElementById('side-products-container');
    if (!sideProductsContainer) return;

    sideProductsContainer.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

    fetch(`/products/${productId}/side-products`)
        .then(response => response.json())
        .then(data => {
            displaySideProducts(data, sideProductsContainer);
        })
        .catch(error => {
            console.error('Error fetching side products:', error);
            sideProductsContainer.innerHTML = '<div class="alert alert-danger">Failed to load side products. Please try again.</div>';
        });
}
function fetchSideProducts(productId) {
    const sideProductsContainer = document.getElementById('side-products-container');
    if (!sideProductsContainer) return;

    sideProductsContainer.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

    fetch(`/products/${productId}/side-products`)
        .then(response => response.json())
        .then(data => {
            displaySideProducts(data, sideProductsContainer);
        })
        .catch(error => {
            console.error('Error fetching side products:', error);
            sideProductsContainer.innerHTML = '<div class="alert alert-danger">Failed to load side products. Please try again.</div>';
        });
}

function displaySideProducts(sideProducts, container) {
    container.innerHTML = '';

    if (!sideProducts || sideProducts.length === 0) {
        container.innerHTML = '<p class="text-muted">No side products available for this item.</p>';
        return;
    }

    // Group side products by selling point
    const groupedProducts = {};

    sideProducts.forEach(sideProduct => {
        if (!groupedProducts[sideProduct.selling_point]) {
            groupedProducts[sideProduct.selling_point] = [];
        }

        groupedProducts[sideProduct.selling_point].push(sideProduct);
    });

    // Create UI for each group
    for (const sellingPoint in groupedProducts) {
        const products = groupedProducts[sellingPoint];

        const groupHeader = document.createElement('div');
        groupHeader.className = 'side-products-group mb-3';
        groupHeader.innerHTML = `<h6 class="selling-point mb-2">${sellingPoint}</h6>`;
        container.appendChild(groupHeader);

        const productList = document.createElement('div');
        productList.className = 'side-products-list';

        products.forEach(product => {
            const productItem = document.createElement('div');
            productItem.className = 'side-product-item';
            productItem.dataset.id = product.id;

            let imageHtml;
            if (product.image) {
                imageHtml = `<img src="/storage/${product.image}" alt="${product.name}" class="img-fluid">`;
            } else {
                imageHtml = `<div class="placeholder-img"><i class="bx bx-image"></i></div>`;
            }

            const price = parseFloat(product.price || 0).toFixed(2);

            productItem.innerHTML = `
                <div class="img-container">
                    ${imageHtml}
                </div>
                <div class="product-info">
                    <div class="name">${product.name}</div>
                    <div class="description">${product.description || ''}</div>
                    <div class="price">£${price}</div>
                </div>
                <button class="btn btn-sm btn-primary add-to-cart-btn">Add</button>
            `;

            const addButton = productItem.querySelector('.add-to-cart-btn');
            addButton.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                addSideProductToCart(product);
            });

            productList.appendChild(productItem);
        });

        container.appendChild(productList);
    }
}

function addSideProductToCart(product) {
    const existingProduct = selectedProducts.find(p => p.id === product.id);
    if (existingProduct) {
        showNotification(`${product.name} is already in your selection.`);
        return;
    }

    selectedProducts.push({
        id: product.id,
        title: product.name,
        price: parseFloat(product.price || 0),
        isSideProduct: true,
        mainProductId: currentProduct ? currentProduct.id : null
    });

    const form = document.querySelector('form');
    if (form) {
        // Create hidden input for side product
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'side_products[]';
        hiddenInput.value = product.id;
        hiddenInput.dataset.mainProduct = currentProduct ? currentProduct.id : '';
        hiddenInput.classList.add('side-product-input');
        form.appendChild(hiddenInput);
    }

    updateSelectedProducts();
    showNotification(`${product.name} added to your selection.`);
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

    fetch(`/products/${productId}/related-products`)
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
function updateSelectedProductsTable(totalPrice) {
    const tableElement = document.getElementById('selected-products-table');
    const tableBodyElement = document.getElementById('selected-products-list');
    const totalPriceElement = document.getElementById('products-total-price');

    if (!tableBodyElement) return;

    tableBodyElement.innerHTML = '';

    // Group products by main products and their side products
    const groupedProducts = {};
    const standaloneProducts = [];

    selectedProducts.forEach(product => {
        if (product.isSideProduct && product.mainProductId) {
            if (!groupedProducts[product.mainProductId]) {
                groupedProducts[product.mainProductId] = [];
            }
            groupedProducts[product.mainProductId].push(product);
        } else {
            standaloneProducts.push(product);
        }
    });

    // Add main products first
    standaloneProducts.forEach(product => {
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
                    <i class="bx bx-trash"></i>
                </button>
            </td>
        `;
        tableBodyElement.appendChild(row);

        // Add side products below their main product
        if (groupedProducts[product.id] && groupedProducts[product.id].length > 0) {
            groupedProducts[product.id].forEach(sideProduct => {
                const sideRow = document.createElement('tr');
                sideRow.className = 'side-product-row';
                sideRow.innerHTML = `
                    <td></td>
                    <td><span class="ms-3">+ ${sideProduct.title}</span></td>
                    <td class="text-end">£${parseFloat(sideProduct.price).toFixed(2)}</td>
                    <td>
                        <button type="button" class="btn-remove" onclick="removeProduct('${sideProduct.id}')">
                            <i class="bx bx-trash"></i>
                        </button>
                    </td>
                `;
                tableBodyElement.appendChild(sideRow);
            });
        }
    });

    if (totalPriceElement) {
        totalPriceElement.textContent = `£${totalPrice.toFixed(2)}`;
    }

    if (tableElement) {
        tableElement.style.display = selectedProducts.length > 0 ? 'block' : 'none';
    }
}

function removeProduct(productId) {
    // Check if it's a main product with side products
    const mainProductIndex = selectedProducts.findIndex(p => p.id === productId && !p.isSideProduct);

    if (mainProductIndex !== -1) {
        // Remove all associated side products
        selectedProducts = selectedProducts.filter(p =>
            !(p.isSideProduct && p.mainProductId === productId)
        );
    }

    // Remove the product itself
    selectedProducts = selectedProducts.filter(p => p.id !== productId);

    // Remove from DOM
    const checkbox = document.querySelector(`.product-item[data-id="${productId}"] .product-checkbox`);
    if (checkbox) {
        checkbox.checked = false;
        const productCard = checkbox.closest('.product-card');
        if (productCard) {
            productCard.classList.remove('selected');
        }
    }

    // Remove hidden side product inputs
    const sideProductInputs = document.querySelectorAll(`.side-product-input[value="${productId}"]`);
    sideProductInputs.forEach(input => input.remove());

    // If it was a main product, also remove its hidden inputs
    if (mainProductIndex !== -1) {
        const relatedSideProductInputs = document.querySelectorAll(`.side-product-input[data-main-product="${productId}"]`);
        relatedSideProductInputs.forEach(input => input.remove());
    }

    updateSelectedProducts();
}

// Add new CSS styles for side products
const sideProductStyles = `
<style>
    .side-products-list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .side-product-item {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: all 0.2s ease;
    }

    .side-product-item:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }

    .side-product-item .img-container {
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }

    .side-product-item .img-container img {
        max-height: 100%;
        object-fit: contain;
    }

    .side-product-item .placeholder-img {
        width: 100%;
        height: 100%;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .side-product-item .placeholder-img i {
        font-size: 40px;
        color: #ced4da;
    }

    .side-product-item .product-info {
        flex-grow: 1;
        margin-bottom: 10px;
    }

    .side-product-item .name {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .side-product-item .description {
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .side-product-item .price {
        font-weight: bold;
        color: #0d6efd;
        margin-bottom: 10px;
    }

    .side-product-row {
        background-color: #f8f9fa;
    }

    .selling-point {
        border-bottom: 1px solid #e0e0e0;
        padding-bottom: 5px;
        color: #495057;
    }

    /* Modified notification styles */
    #notification-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
    }

    #notification-container .alert {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        min-width: 250px;
        opacity: 0;
        transform: translateY(20px);
        animation: slideIn 0.3s forwards, fadeOut 0.5s 2.5s forwards;
    }

    @keyframes slideIn {
        0% { transform: translateY(20px); opacity: 0; }
        100% { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeOut {
        0% { opacity: 1; }
        100% { opacity: 0; transform: translateY(-20px); }
    }
</style>`;

// Add this style to the document
document.addEventListener('DOMContentLoaded', function() {
    document.head.insertAdjacentHTML('beforeend', sideProductStyles);
});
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
    const shippingCost = shippingMethod && shippingMethod.value === 'royal_mail_24' ? 4.95 : 3.95;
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
        const payButton = document.querySelector('button.btn-success');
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
        applyDiscountBtn.addEventListener('click', function() {
            applyDiscount(discountInput.value);
        });

        // Allow applying discount with Enter key
        discountInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyDiscount(discountInput.value);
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

    // Call API to validate discount code
    fetch('/validate-discount', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            code: code,
            products: selectedProducts.map(p => p.id)
        })
    })
    .then(response => response.json())
    .then(data => {
        applyBtn.innerHTML = originalBtnText;
        applyBtn.disabled = false;

        if (data.valid) {
            // Store the discount details
            currentDiscount = {
                code: code,
                type: data.type,
                value: parseFloat(data.value),
                applied: true
            };

            // Calculate discount amount
            const subtotal = calculateSubtotal();
            let discountAmount = 0;

            if (currentDiscount.type === 'percentage') {
                discountAmount = subtotal * (currentDiscount.value / 100);
            } else if (currentDiscount.type === 'fixed_amount') {
                discountAmount = Math.min(currentDiscount.value, subtotal);
            }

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

            // Store original click handler to avoid binding multiple handlers
            const currentHandler = applyBtn.onclick;

            // Update button event to remove discount
            applyBtn.onclick = function() {
                removeDiscount();
                // Restore the original handler after removing
                setTimeout(() => {
                    applyBtn.onclick = currentHandler;
                }, 100);
            };
        } else {
            // Show error message
            showDiscountMessage(data.error || 'Invalid discount code.', 'danger');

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

    // Update button event back to apply
    applyBtn.removeEventListener('click', removeDiscount);
    applyBtn.addEventListener('click', function() {
        applyDiscount(discountInput.value);
    });

    // Hide discount message and details
    showDiscountMessage('', '');
    document.getElementById('discount-details').classList.add('d-none');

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

function getDiscountDescription(discountData) {
    if (discountData.type === 'percentage') {
        return `${discountData.value}% off`;
    } else if (discountData.type === 'fixed_amount') {
        return `£${parseFloat(discountData.value).toFixed(2)} off`;
    }
    return '';
}

// Modify updateOrderSummary to include discount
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
    const shippingCost = shippingMethod && shippingMethod.value === 'royal_mail_24' ? 4.95 : 3.95;

    // Calculate discount amount
    let discountAmount = 0;
    if (currentDiscount.applied) {
        if (currentDiscount.type === 'percentage') {
            discountAmount = subtotal * (currentDiscount.value / 100);
        } else if (currentDiscount.type === 'fixed_amount') {
            discountAmount = Math.min(currentDiscount.value, subtotal); // Don't exceed subtotal
        }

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

    // Calculate tax on discounted subtotal
    const taxRate = 0; // 20% VAT
    const tax = discountedSubtotal * taxRate;

    // Calculate final total
    const total = discountedSubtotal + shippingCost;

    orderSubtotal.textContent = `£${subtotal.toFixed(2)}`;
    orderShipping.textContent = `£${shippingCost.toFixed(2)}`;
    orderTax.textContent = `£${tax.toFixed(2)}`;
    orderTotal.textContent = `£${total.toFixed(2)}`;

    updateOrderSummaryInputs(document.getElementById('consultationForm'), subtotal, discountAmount, shippingCost, tax, total, selectedProducts);
    updateSuperCheckoutAmount();
}

// Update the function to include discount
function updateOrderSummaryInputs(form, subtotal, discountAmount, shippingCost, tax, total, selectedProducts) {
    if (!form) return;

    let orderSubtotalInput = form.querySelector('input[name="order_subtotal"]');
    if (!orderSubtotalInput) {
        orderSubtotalInput = document.createElement('input');
        orderSubtotalInput.type = 'hidden';
        orderSubtotalInput.name = 'order_subtotal';
        form.appendChild(orderSubtotalInput);
    }
    orderSubtotalInput.value = subtotal.toFixed(2);

    // Add discount input
    let orderDiscountInput = form.querySelector('input[name="order_discount"]');
    if (!orderDiscountInput) {
        orderDiscountInput = document.createElement('input');
        orderDiscountInput.type = 'hidden';
        orderDiscountInput.name = 'order_discount';
        form.appendChild(orderDiscountInput);
    }
    orderDiscountInput.value = discountAmount.toFixed(2);

    // Add discount code input if applied
    if (currentDiscount.applied) {
        let discountCodeInput = form.querySelector('input[name="discount_code"]');
        if (!discountCodeInput) {
            discountCodeInput = document.createElement('input');
            discountCodeInput.type = 'hidden';
            discountCodeInput.name = 'discount_code';
            form.appendChild(discountCodeInput);
        }
        discountCodeInput.value = currentDiscount.code;
    }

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
            discount: discountAmount,
            discount_code: currentDiscount.applied ? currentDiscount.code : null,
            shipping: shippingCost,
            tax: tax,
            total: total
        }
    };

    cartDataInput.value = JSON.stringify(cartData);
}

// Update addProductDataToForm to include discount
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

    // Calculate discount
    let discountAmount = 0;
    if (currentDiscount.applied) {
        if (currentDiscount.type === 'percentage') {
            discountAmount = subtotal * (currentDiscount.value / 100);
        } else if (currentDiscount.type === 'fixed_amount') {
            discountAmount = Math.min(currentDiscount.value, subtotal);
        }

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
        }
    }

    const tax = discountedSubtotal * 0.20; // 20% tax
    const total = discountedSubtotal + shipping;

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

// Update addCartDataToForm to include discount
function addCartDataToForm(form) {
    const subtotal = parseFloat(document.getElementById('order-subtotal').textContent.replace('£', '')) || 0;

    // Get discount amount
    let discountAmount = 0;
    if (currentDiscount.applied) {
        discountAmount = parseFloat(document.getElementById('order-discount').textContent.replace('-£', '')) || 0;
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

    const cartDataField = document.createElement('input');
    cartDataField.type = 'hidden';
    cartDataField.name = 'cart_data';
    cartDataField.value = JSON.stringify(cartData);
    form.appendChild(cartDataField);
}
