<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SuperPaymentService
{
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.superpayments.api_key');
        $this->baseUrl = config('services.superpayments.base_url', 'https://api.superpayments.com/2025-02-01');
    }

    /**
     * Process a refund via Super Payments API
     */
    public function processRefund($transactionId, $amount, $currency = 'GBP', $externalReference = null, $brandId = null, $test = false)
    {
        try {
            $response = Http::withHeaders([
                'checkout-api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->post($this->baseUrl . '/refunds', [
                'transactionId' => $transactionId,
                'amount' => $amount, // Amount in minor units (pence)
                'currency' => $currency,
                'externalReference' => $externalReference,
                'brandId' => $brandId,
                'test' => $test
            ]);

            Log::info('Super Payments Refund Request', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'response_status' => $response->status(),
                'response_body' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'refund_id' => $response->json()['id'] ?? null
                ];
            }

            return [
                'success' => false,
                'error' => $response->json()['message'] ?? 'Refund processing failed',
                'status_code' => $response->status(),
                'response' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Super Payments Refund Error', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to connect to payment processor: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Validate API configuration
     */
    public function isConfigured()
    {
        return !empty($this->apiKey) && !empty($this->baseUrl);
    }
}
