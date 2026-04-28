<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SuperPaymentsService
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
                'Authorization' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json'
            ])->post($this->baseUrl . '/refunds', [
                'transactionId' => $transactionId,
                'amount' => $amount,
                'currency' => $currency,
                'externalReference' => $externalReference,
                'brandId' => $brandId ?? "",
                'test' => $test
            ]);
             if ($response->successful()) {
                $responseData = $response->json();

                // Update Payment table
                $payment = \App\Models\Payment::where('payment_id', $transactionId)->first();
                if ($payment) {
                    $payment->status = 'refunded';
                    $payment->save();
                }
                // Update RefundRequest table
                $refundRequest = \App\Models\RefundRequest::where('transaction_id', $transactionId)->first();
                if ($refundRequest) {
                    // Basic fields that should exist
                    $refundRequest->status = 'processed';
                    $refundRequest->processed_at = now();

                    // Add refund transaction ID if column exists
                    if (Schema::hasColumn('refund_requests', 'refund_transaction_id')) {
                        $refundRequest->refund_transaction_id = $responseData['transactionId'] ?? null;
                    }

                    // Add refunded amount if column exists
                    if (Schema::hasColumn('refund_requests', 'refunded_amount')) {
                        $refundRequest->refunded_amount = $amount / 100; // Convert from pence to pounds
                    }

                    // Add processed_by if column exists
                    if (Schema::hasColumn('refund_requests', 'processed_by')) {
                        $refundRequest->processed_by = auth()->id();
                    }

                    $refundRequest->save();
                }

                return [
                    'success' => true,
                    'data' => $responseData,
                    'refund_id' => $responseData['transactionId'] ?? null,
                    'message' => 'Refund processed successfully'
                ];
            }

            return [
                'success' => false,
                'error' => $response->json()['message'] ?? 'Refund processing failed',
                'status_code' => $response->status(),
                'response' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Refund processing error', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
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
     * Get refund status
     */
    public function getRefundStatus($refundTransactionId)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
                'Accept' => 'application/json'
            ])->get($this->baseUrl . '/refunds/' . $refundTransactionId);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'error' => 'Failed to get refund status',
                'status_code' => $response->status()
            ];

        } catch (\Exception $e) {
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
