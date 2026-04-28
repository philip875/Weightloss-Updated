<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Super Payments Checkout Test</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; padding: 2rem; background: #f9f9f9; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        button { padding: 1rem 2rem; background-color: #28a745; color: white; border: none; border-radius: 5px; font-size: 1rem; cursor: pointer; }
        button:hover { background-color: #218838; }
        .status { margin-top: 1rem; font-weight: bold; }
        .order-summary { margin: 1.5rem 0; padding: 1rem; background: #f8f9fa; border-radius: 5px; }
        .order-summary .row { display: flex; justify-content: space-between; margin-bottom: 0.5rem; }
        .order-summary .total { font-weight: bold; margin-top: 0.5rem; border-top: 1px solid #dee2e6; padding-top: 0.5rem; }
    </style>
    <script src="https://cdn.superpayments.com/js/payment.js"></script>
</head>
<body>
    <div class="container">
        <h2>Super Payments Test Checkout</h2>
        <div class="order-summary">
            <h3>Order Summary</h3>
            <div class="row">
                <span>Product:</span>
                <span>Weight Loss Gummies</span>
            </div>
            <div class="row">
                <span>Price:</span>
                <span>£49.99</span>
            </div>
            <div class="row total">
                <span>Total:</span>
                <span>£49.99</span>
            </div>
        </div>
        @php
        $amount = intval(400.99 * 100);
    @endphp

    <super-checkout
        amount="{{ $amount }}"
        checkout-session-token="{{ $checkoutSessionToken }}"
        checkout-session-id="{{ $checkoutSessionId }}">
    </super-checkout>

        <button onclick="handlePlaceOrderClicked()">Place Order</button>
    </div>
    <script>
        async function handlePlaceOrderClicked() {
             const result = await window.superCheckout.submit();
             if (result.status === "FAILURE") {
                if (result.errorMessage) {
                    throw new Error(result.errorMessage);
                } else {
                    throw new Error("Something went wrong. No money has been taken from your account. Please refresh the page and try again.");
                }
            } else if (result.status === "SUCCESS") {
            }
        }
        </script>
</body>
</html>
