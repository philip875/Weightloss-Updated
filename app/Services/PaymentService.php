<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class PaymentService
{
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = env('SUPER_PAYMENTS_API_KEY');
         $this->baseUrl = env('superpayments.base_url');
//  dd($this->baseUrl);
    }

    /**
     * Create checkout session
     */
    public function createCheckoutSession($amount = null, $metadata = [])
    {
        try {
            if (empty($this->apiKey)) {
                Log::error('Super Payments API Key is not set in .env file');
                return ['token' => null, 'id' => null, 'error' => 'API key not configured'];
            }

            $payload = [];

            if ($amount) {
                $payload['amount'] = $amount; // Amount in pence
            }

            if (!empty($metadata)) {
                $payload['metadata'] = $metadata;
            }

            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/checkout-sessions', $payload);
// dd($response->body());
            Log::info('Super Payments checkout session request', [
                'status' => $response->status(),
                'payload' => $payload
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Super Payments checkout session created successfully', [
                    'session_id' => $data['checkoutSessionId'] ?? null
                ]);

                return [
                    'token' => $data['checkoutSessionToken'] ?? null,
                    'id' => $data['checkoutSessionId'] ?? null,
                    'error' => null
                ];
            } else {
                Log::error('Super Payments API Error Response', [
                    'status' => $response->status(),
                    'body' => $response->json() ?: $response->body()
                ]);

                return [
                    'token' => null,
                    'id' => null,
                    'error' => 'Failed to create checkout session'
                ];
            }
        } catch (\Exception $e) {
            Log::error('Super Payment Checkout Session Error: ' . $e->getMessage());

            return [
                'token' => null,
                'id' => null,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Process payment with checkout session - NEW METHOD
     */
    public function processPaymentWithCheckoutSession($orderId, $userId, $paymentAmount, $customerEmail = null, $customerPhone = null)
    {
        try {
            // Get checkout session ID from session
            $checkoutSessionId = Session::get('checkout_session_id');

            if (!$checkoutSessionId) {
                throw new \Exception('Checkout session ID not found in session');
            }

            if (empty($this->apiKey)) {
                throw new \Exception('Super Payments API Key is not configured');
            }
            // Convert amount to pence
            $paymentAmountInPence = (int) round($paymentAmount * 100);

            Log::info('Processing payment with amount', [
                'amount_pounds' => $paymentAmount,
                'amount_pence' => $paymentAmountInPence,
                'checkout_session_id' => $checkoutSessionId
            ]);

            $apiData = [
                'amount' => $paymentAmountInPence,
                'currency' => 'GBP',
                'successUrl' => 'https://myweightlosscentre.co.uk/consultation/thanks',
                'cancelUrl' => 'https://myweightlosscentre.co.uk/consultation/payment/failed',
                'failureUrl' => 'https://myweightlosscentre.co.uk/consultation/payment/failed',
                'externalReference' => "ORDER_{$orderId}",
                'metadata' => [
                    'order_id' => (string)$orderId,
                    'customer_id' => (string)$userId,
                    'email' => $customerEmail ?? '',
                 ]
            ];
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/checkout-sessions/{$checkoutSessionId}/proceed", $apiData);
// dd($response->body());
            Log::info('SuperPayments proceed response', [
                'status' => $response->status(),
                'successful' => $response->successful(),
                'amount_pence' => $paymentAmountInPence,
                'response_body' => $response->body()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $redirectUrl = $responseData['redirectUrl'] ?? null;
                $paymentIntentId = $responseData['paymentIntentId'] ?? null;

                // Determine payment status based on redirect URL
                if ($redirectUrl === 'https://myweightlosscentre.co.uk/consultation/thanks') {
                    $paymentStatus = 'paid';
                } else {
                    $paymentStatus = 'failed';
                }

                return [
                    'success' => true,
                    'status' => $paymentStatus,
                    'payment_intent_id' => $paymentIntentId,
                    'redirect_url' => $redirectUrl,
                    'super_payment_response' => $responseData,
                    'api_data_sent' => $apiData,
                    'checkout_session_id' => $checkoutSessionId
                ];
            } else {
                return [
                    'success' => false,
                    'status' => 'failed',
                    'message' => 'Payment API request failed: ' . $response->body(),
                    'api_data_sent' => $apiData,
                    'checkout_session_id' => $checkoutSessionId
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'status' => 'failed',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Update checkout session with new amount
     */
    public function updateCheckoutSession($sessionId, $amount, $metadata = [])
    {
        try {
            if (empty($this->apiKey) || empty($sessionId)) {
                return false;
            }

            $payload = [
                'amount' => $amount // Amount in pence
            ];

            if (!empty($metadata)) {
                $payload['metadata'] = $metadata;
            }

            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->patch($this->baseUrl . '/checkout-sessions/' . $sessionId, $payload);

            Log::info('Super Payments checkout session update', [
                'session_id' => $sessionId,
                'amount' => $amount,
                'status' => $response->status()
            ]);

            return $response->successful();

        } catch (\Exception $e) {
            Log::error('Super Payment Update Session Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Retrieve payment details
     */
    public function getPaymentDetails($paymentId)
    {
        try {
            if (empty($this->apiKey) || empty($paymentId)) {
                return null;
            }

            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
                'Accept' => 'application/json',
            ])->get($this->baseUrl . '/payments/' . $paymentId);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to retrieve payment details', [
                'payment_id' => $paymentId,
                'status' => $response->status()
            ]);

            return null;

        } catch (\Exception $e) {
            Log::error('Super Payment Get Details Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Process refund
     */
    public function processRefund($paymentId, $amount, $reason = null)
    {
        try {
            if (empty($this->apiKey) || empty($paymentId)) {
                return false;
            }

            $payload = [
                'amount' => $amount, // Amount in pence
                'reason' => $reason ?: 'Customer request'
            ];

            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($this->baseUrl . '/payments/' . $paymentId . '/refunds', $payload);

            Log::info('Super Payments refund request', [
                'payment_id' => $paymentId,
                'amount' => $amount,
                'status' => $response->status()
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return false;

        } catch (\Exception $e) {
            Log::error('Super Payment Refund Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhookSignature($payload, $signature, $secret = null)
    {
        try {
            $webhookSecret = $secret ?: env('SUPER_PAYMENTS_WEBHOOK_SECRET');

            if (empty($webhookSecret)) {
                Log::warning('Webhook secret not configured');
                return false;
            }

            $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);

            return hash_equals($expectedSignature, $signature);

        } catch (\Exception $e) {
            Log::error('Webhook signature verification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Convert amount to pence for Super Payments
     */
    public function convertToPence($amount)
    {
        return (int) round($amount * 100);
    }

    /**
     * Convert amount from pence to pounds
     */
    public function convertFromPence($amountInPence)
    {
        return $amountInPence / 100;
    }
}