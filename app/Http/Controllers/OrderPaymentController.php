<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\PatientConsent;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class OrderPaymentController extends Controller
{
    protected $orderService;
    protected $paymentService;

    public function __construct(OrderService $orderService, PaymentService $paymentService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }

    /**
     * Step 5: Products page
     */
    public function products()
    {
        return view('consultation.product');
    }

    /**
     * Step 6: Checkout page
     */
         public function checkout()
    {
        $selectedProducts = Session::get('selected_products', []);
        $selectedPackage = Session::get('selected_package');

        // Normal checkout flow - no special handling for hostname
        // Google testing flow is identified by the 'google_testing_flow' session flag
        // which is set when users start from /Checkout-flow route

        if (empty($selectedProducts)) {
            return redirect()->route('consultation.products')
                ->with('error', 'Please select a treatment package before checkout.');
        }

        // For regular users (not Google testing) or Google testing users who completed the flow
        $isGoogleTestingComplete = Session::get('google_testing_flow') && !empty($selectedProducts);

        if ($isGoogleTestingComplete) {
            Log::info('Google testing flow completed - redirecting to no-payment checkout');
            return redirect()->route('consultation.checkout-no-payment');
        }

        // Create checkout session for Super Payments (regular flow)
        // Get the current order total to create session with correct amount
        $orderSummary = $this->orderService->getOrderSummary(
            $selectedProducts,
            'standard', // Default shipping for initial session
            false
        );

        $initialAmountInPence = $this->paymentService->convertToPence($orderSummary['total']);
        $checkoutData = $this->paymentService->createCheckoutSession($initialAmountInPence);
        // dd($checkoutData);
        if ($checkoutData['error']) {
            Log::error('Failed to create checkout session', ['error' => $checkoutData['error']]);
            // Continue anyway - payment form will show error
        }

        Session::put([
            'checkout_session_token' => $checkoutData['token'],
            'checkout_session_id' => $checkoutData['id'],
        ]);

        return view('consultation.checkout', [
            'checkoutSessionToken' => $checkoutData['token'],
            'checkoutSessionId' => $checkoutData['id'],
        ]);
    }

    /**
     * Step 6: No-Payment Checkout page (for Google testing)
     */
    public function checkoutNoPayment()
    {
        $selectedProducts = Session::get('selected_products', []);
        $selectedPackage = Session::get('selected_package');

        if (empty($selectedProducts)) {
            return redirect()->route('consultation.products')
                ->with('error', 'Please select a treatment package before checkout.');
        }

        Log::info('No-payment checkout accessed', [
            'selected_products' => $selectedProducts,
            'selected_package' => $selectedPackage
        ]);

        return view('consultation.checkout-no-payment');
    }

    /**
     * Step 7: Completion page
     */
    public function complete()
    {
        $orderId = Session::get('last_order_id');
        $order = null;

        if ($orderId) {
            $order = $this->orderService->getOrderWithItems($orderId);
        }

        return view('consultation.complete', [
            'order' => $order
        ]);
    }

    /**
     * Save selected products and packages
     */
    public function saveSelectedProducts(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'package' => 'required|string',
                'products' => 'required|array|min:1',
                'products.*.id' => 'required|exists:products,id',
                'products.*.quantity' => 'required|integer|min:1',
                'products.*.price' => 'required|numeric|min:0',
                'package_total' => 'required|numeric|min:0',
                'treatment_type' => 'required|in:mounjaro,wegovy'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            // Validate that the product exists and price matches
            $product = Product::find($request->products[0]['id']);
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected product not found'
                ], 404);
            }

            // Store session data
            Session::put([
                'selected_package' => $request->package,
                'selected_products' => $request->products,
                'package_total' => $request->package_total,
                'treatment_type' => $request->treatment_type,
                'consultation_step' => 'checkout'
            ]);

            Log::info('Package saved successfully', [
                'package' => $request->package,
                'product_id' => $request->products[0]['id'],
                'product_price' => $request->products[0]['price'],
                'treatment_type' => $request->treatment_type
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Package selected successfully',
                'next_step' => 'checkout',
                'google_testing_flow' => Session::get('google_testing_flow', false)
            ]);

        } catch (\Exception $e) {
            Log::error('Package save error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save package selection: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get order summary with shipping options
     */
    public function getOrderSummary(Request $request)
    {
        try {
            $selectedProducts = Session::get('selected_products', []);
            $selectedPackage = Session::get('selected_package');
            $treatmentType = Session::get('treatment_type');
            $shippingMethod = $request->input('shipping_method', 'standard');

            if (empty($selectedProducts)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No products selected'
                ], 400);
            }

            // Get order summary using service
            $orderSummary = $this->orderService->getOrderSummary(
                $selectedProducts,
                $shippingMethod,
                false // Remove consultation fee
            );

            // Add package information
            $orderSummary['package_name'] = $selectedPackage;
            $orderSummary['treatment_type'] = $treatmentType;

            // Update checkout session with new amount if available
            $checkoutSessionId = Session::get('checkout_session_id');
            if ($checkoutSessionId) {
                $amountInPence = $this->paymentService->convertToPence($orderSummary['total']);

                Log::info('Updating checkout session amount', [
                    'session_id' => $checkoutSessionId,
                    'total_pounds' => $orderSummary['total'],
                    'amount_pence' => $amountInPence,
                    'shipping_method' => $shippingMethod
                ]);

                $updateResult = $this->paymentService->updateCheckoutSession($checkoutSessionId, $amountInPence);

                if (!$updateResult) {
                    Log::warning('Failed to update checkout session amount', [
                        'session_id' => $checkoutSessionId,
                        'amount_pence' => $amountInPence
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'order_summary' => $orderSummary
            ]);

        } catch (\Exception $e) {
            Log::error('Order summary error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate order summary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process the final order
     */
    /**
 * Process the final order
 */
public function processOrder(Request $request)
{
    try {
    $validator = Validator::make($request->all(), [
    'shipping_method' => 'required|in:royal_mail_24,standard',
    'payment_data' => 'required|array',
    'payment_data.status' => 'required|string',
    'customer_info' => 'nullable|array',
    'order_total' => 'nullable|numeric',
    'subtotal' => 'nullable|numeric',
    'shipping_cost' => 'required|numeric|min:0',
    'shipping_method_display' => 'nullable|string',
    'shipping_address' => 'required|array',
    'billing_address' => 'nullable|array',
    // Patient must have ticked the medical consent — enforced server-side
    // so a tampered frontend can't place an order without it.
    'consent_agreed' => 'required|accepted',

    // Shipping address fields
    'shipping_address.address1' => 'required|string|max:255|min:5',
    'shipping_address.address2' => 'nullable|string|max:255',
    'shipping_address.city' => 'required|string|max:100|min:2',
    'shipping_address.postal_code' => [
        'required',
        'string',
        'regex:/^[A-Z]{1,2}\d[A-Z\d]?\s?\d[A-Z]{2}$/i'
    ],
    'shipping_address.phone' => [
        'required',
        'string',
        'regex:/^[\+]?[0-9\s\-\(\)]{10,15}$/'
    ],
    'shipping_address.country' => 'required|string|in:UK,United Kingdom',

], [

    'shipping_address.address1.required' => 'Shipping address line 1 is required.',
    'shipping_address.address1.min' => 'Please enter a complete address.',
    'shipping_address.city.required' => 'City is required.',
    'shipping_address.city.min' => 'Please enter a valid city name.',
    'shipping_address.postal_code.required' => 'Postal code is required.',
    'shipping_address.postal_code.regex' => 'Please enter a valid UK postal code (e.g., SW1A 1AA).',
    'shipping_address.phone.required' => 'Phone number is required for delivery.',
    'shipping_address.phone.regex' => 'Please enter a valid phone number.',
    'shipping_address.country.in' => 'We currently only ship to the UK.',
    'consent_agreed.required' => 'You must confirm the medical consent before placing this order.',
    'consent_agreed.accepted' => 'You must confirm the medical consent before placing this order.',
]);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        $isNoPaymentOrder = $request->input('no_payment', false);
        $isGoogleTesting = Session::get('google_testing_flow', false);

        if (!$isNoPaymentOrder && $request->input('payment_data.status') !== 'SUCCESS') {
            return response()->json([
                'success' => false,
                'message' => 'Payment was not successful. Status: ' . $request->input('payment_data.status')
            ], 400);
        }

        $selectedProducts = Session::get('selected_products', []);
        $selectedPackage = Session::get('selected_package');
        $treatmentType = Session::get('treatment_type');

        if (empty($selectedProducts) || !Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid order data or user not authenticated'
            ], 400);
        }

        $packageData = [
            'package_name'            => $selectedPackage,
            'treatment_type'          => $treatmentType,
            'shipping_method'         => $request->shipping_method,
            'shipping_method_display' => $request->shipping_method_display,
            'shipping_cost'           => $request->shipping_cost,
            'subtotal'                => $request->subtotal,
            'order_total'             => $request->order_total,
            'payment_data'            => $request->payment_data,
            'customer_info'           => $request->customer_info,
            'shipping_address'        => [
                'address1'    => $request->shipping_address['address1'] ?? '',
                'address2'    => $request->shipping_address['address2'] ?? '',
                'country'     => $request->shipping_address['country'] ?? '',
                'city'        => $request->shipping_address['city'] ?? '',
                'postal_code' => $request->shipping_address['postal_code'] ?? '',
                'phone'       => $request->shipping_address['phone'] ?? '',
            ],
            'discount_data' => [
                'code' => $request->discount_data['code'] ?? '',
                'value' => $request->discount_data['value'] ?? 0,
                'type' => $request->discount_data['type'] ?? '',
                'discount_amount' => $request->discount_data['discount_amount'] ?? 0,
            ],
            'billing_address'         => $request->billing_address,
            'payment_processed_at'    => $isNoPaymentOrder ? null : now()->toDateTimeString(),
            'payment_provider'        => $isNoPaymentOrder ? 'manual' : 'super_payments',
            'no_payment'              => $isNoPaymentOrder,
            'google_testing'          => $isGoogleTesting,
        ];

        if ($isNoPaymentOrder && $isGoogleTesting) {
            $order = (object) [
                'id' => 'TEST_' . time(),
                'order_number' => 'TEST-' . strtoupper(substr(md5(time()), 0, 8)),
                'status' => 'pending',
                'total' => $request->order_total,
                'user_id' => Auth::id(),
                'created_at' => now(),
                'google_testing' => true
            ];

            Session::put('mock_order', $order);

            $dataLayer = [
                'event' => 'purchase',
                'ecommerce' => [
                    'transaction_id' => $order->order_number,
                    'value' => $request->order_total,
                    'currency' => 'GBP',
                    'items' => array_map(function($product) use ($selectedPackage, $treatmentType) {
                        return [
                            'item_id' => $product['id'],
                            'item_name' => $selectedPackage,
                            'category' => $treatmentType,
                            'quantity' => $product['quantity'],
                            'price' => $product['price']
                        ];
                    }, $selectedProducts)
                ],
                'google_testing' => true
            ];

            Session::put('dataLayer', $dataLayer);

        } else {
            try {
                $order = $this->orderService->verifyPaymentAndCreateOrder(
                    Auth::id(),
                    $selectedProducts,
                    $request->shipping_method,
                    $packageData
                );

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create order: ' . $e->getMessage()
                ], 500);
            }
        }

        // Persist an immutable consent record against the freshly-created
        // order. Skipped for Google-testing mock orders (they have no real id).
        if (is_object($order) && !empty($order->id) && is_numeric($order->id)) {
            PatientConsent::create([
                'user_id'      => Auth::id(),
                'order_id'     => $order->id,
                'consent_type' => PatientConsent::TYPE_MEDICAL_TREATMENT_AND_GP,
                'agreed_text'  => config('consent.medical_treatment_and_gp'),
                'ip_address'   => $request->ip(),
                'user_agent'   => substr((string) $request->userAgent(), 0, 500),
                'agreed_at'    => now(),
            ]);
        }

        Auth::user()->update([
            'consultation_step' => 'complete',
            'has_completed_survey' => 1
        ]);

        Session::put([
            'last_order_id' => $order->id,
            'consultation_step' => 'complete'
        ]);

        Session::forget([
            'selected_products',
            'selected_package',
            'package_total',
            'treatment_type',
            'checkout_session_token',
            'checkout_session_id'
        ]);

        $redirectUrl = ($isNoPaymentOrder && $isGoogleTesting)
            ? route('consultation.thank-you')
            : route('consultation.complete');

        return response()->json([
            'success' => true,
            'message' => 'Order processed successfully',
            'order_id' => $order->id,
            'order_number' => $order->order_number ?? null,
            'order_status' => $order->status,
            'redirect_url' => $redirectUrl
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to process order: ' . $e->getMessage()
        ], 500);
    }
}
    /**
     * Clear Google testing session data
     */
    public function clearTestingSession()
    {
        Log::info('Clearing Google testing session data');

        Session::forget([
            'google_testing_flow',
            'mock_order',
            'dataLayer'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Testing session cleared'
        ]);
    }
}
