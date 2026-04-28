<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\ShippingDetail;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use App\Services\RoyalMailShippingService;

class RoyalMailShippingRepository
{
    protected $client;
    protected $apiEndpoint;
    protected $apiKey;

    public function __construct()
    {
        $this->client = new Client();
        $this->apiEndpoint = config('services.royal_mail.endpoint', 'https://api.parcel.royalmail.com/api/v1/orders');
        $this->apiKey = config('services.royal_mail.api_key');
    }

    /**
     * Create a shipping order with Royal Mail
     *
     * @param Order $order
     * @return array
     */
    public function createShippingOrder(Order $order)
    {
        try {
            // Get shipping details
            $shippingDetails = $order->shippingDetails;
            if (!$shippingDetails) {
                throw new \Exception('Shipping details are required to create a shipping order');
            }

            // Get customer details
            $customer = $order->customer;
            if (!$customer) {
                throw new \Exception('Customer details are required to create a shipping order');
            }

            // Prepare the request payload
            $payload = $this->preparePayload($order, $shippingDetails, $customer);

            // Make API request to Royal Mail
            $response = $this->client->post($this->apiEndpoint, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ],
                'json' => $payload,
            ]);

            $result = json_decode($response->getBody()->getContents(), true);
dd($result);
            if ($result['successCount'] > 0 && !empty($result['createdOrders'])) {
                $orderData = $result['createdOrders'][0];
                $shippingDetails->update([
                    'tracking_number' => $orderData['orderIdentifier'],
                    'shipping_carrier' => 'Royal Mail',
                    'shipping_reference' => $orderData['orderReference'],
                    'shipped_at' => now(),
                ]);
            }

            return $result;
        } catch (\Exception $e) {
            Log::error('Royal Mail shipping order creation failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception("Shipping order creation failed: " . $e->getMessage());
        }
    }

    /**
     * Prepare the payload for the Royal Mail API
     *
     * @param Order $order
     * @param ShippingDetail $shippingDetails
     * @param User $customer
     * @return array
     */
    protected function preparePayload($order, $shippingDetails, $customer)
    {
        // Get order items to calculate weight
        $orderItems = $order->items;
        $totalWeight = 0;

        $contents = [];
        foreach ($orderItems as $item) {
            // Assuming product has weight attribute, or use a default weight
            $itemWeight = $item->product->weight ?? 100; // Default 100g if not specified
            $totalWeight += ($itemWeight * $item->quantity);

            $contents[] = [
                'name' => $item->product_name,
                'SKU' => $item->product->sku ?? 'SKU-' . $item->product_id,
                'quantity' => $item->quantity,
                'unitValue' => number_format($item->price, 2, '.', ''),
                'unitWeightInGrams' => $itemWeight,
                'customsDescription' => 'Medicinal product',
                'originCountryCode' => 'GBR',
                'customsDeclarationCategory' => 'none'
            ];
        }

        // Get shipping cost from the order
        $shippingCostCharged = $order->shipping; // Convert to pence/cents

        // Create the payload according to Royal Mail API format
        $payload = [
            'items' => [
                [
                    'orderReference' => $order->order_number,
                    'recipient' => [
                        'address' => [
                            'fullName' => $shippingDetails->recipient_name,
                            'companyName' => '', // Add if available
                            'addressLine1' => $shippingDetails->address_line1,
                            'addressLine2' => $shippingDetails->address_line2 ?? '',
                            'addressLine3' => '', // Add if available
                            'city' => $shippingDetails->city,
                            'county' => $shippingDetails->state ?? '',
                            'postcode' => $shippingDetails->postal_code,
                            'countryCode' => $this->getCountryCode($shippingDetails->country)
                        ],
                        'phoneNumber' => $shippingDetails->phone_number,
                        'emailAddress' => $customer->email,
                        'addressBookReference' => ''
                    ],
                    'sender' => [
                        'tradingName' => 'My Weightloss Centre',
                        'phoneNumber' => config('services.royal_mail.sender_phone', '07123456789'),
                        'emailAddress' => config('services.royal_mail.sender_email', 'sender@myweightlosscentre.com')
                    ],
                    'billing' => [
                        'address' => [
                            'fullName' => config('services.royal_mail.billing_name', 'My Weightloss Centre'),
                            'companyName' => 'My Weightloss Centre',
                            'addressLine1' => config('services.royal_mail.billing_address1', '1 Business Road'),
                            'addressLine2' => config('services.royal_mail.billing_address2', ''),
                            'addressLine3' => '',
                            'city' => config('services.royal_mail.billing_city', 'London'),
                            'county' => config('services.royal_mail.billing_county', ''),
                            'postcode' => config('services.royal_mail.billing_postcode', 'SW1A 1AA'),
                            'countryCode' => 'GB'
                        ],
                        'phoneNumber' => config('services.royal_mail.billing_phone', '07123456789'),
                        'emailAddress' => config('services.royal_mail.billing_email', 'billing@myweightlosscentre.com')
                    ],
                    'packages' => [
                        [
                            'weightInGrams' => $totalWeight > 0 ? $totalWeight : 500,
                            'packageFormatIdentifier' => 'Parcel',
                            'dimensions' => null,
                            'contents' => $contents
                        ]
                    ],
                    'orderDate' => $order->created_at->format('Y-m-d\TH:i:s\Z'),
                    'plannedDespatchDate' => '',
                    'specialInstructions' => $shippingDetails->delivery_notes ?? '',
                    'subtotal' => (int)($order->subtotal * 100), // Convert to pence
                    'shippingCostCharged' => (int)($shippingCostCharged * 100), // Convert to pence
                    'otherCosts' => null,
                    'customsDutyCosts' => null,
                    'total' => (int)($order->total * 100), // Convert to pence
                    'currencyCode' => 'GBP',
                    // THIS IS THE CRITICAL MISSING SECTION
                    'postageDetails' => [
                        'sendNotificationsTo' => 'recipient',
                        'serviceCode' => $this->getServiceCode($order), // This determines the shipping service
                        'serviceRegisterCode' => 01,
                        'consequentialLoss' => null,
                        'receiveEmailNotification' => true,
                        'receiveSmsNotification' => true,
                        'guaranteedSaturdayDelivery' => false,
                        'requestSignatureUponDelivery' => $this->requiresSignature($order),
                        'isLocalCollect' => false,
                        'safePlace' => '',
                        'department' => '',
                        'AIRNumber' => '',
                        'IOSSNumber' => '',
                        'requiresExportLicense' => null,
                        'commercialInvoiceNumber' => '',
                        'commercialInvoiceDate' => ''
                    ],
                    'tags' => null,
                    'label' => [
                        'includeLabelInResponse' => true,
                        'includeCN' => false,
                        'includeReturnsLabel' => false
                    ],
                    'orderTax' => (int)(($order->total - $order->subtotal - $shippingCostCharged) * 100) // Convert to pence
                ]
            ]
        ];

        return $payload;
    }

    /**
     * Get the appropriate service code based on order requirements
     *
     * @param Order $order
     * @return string
     */
    protected function getServiceCode($order)
    {
        // You can customize this logic based on your business requirements
        // Common Royal Mail service codes:
        // TPN24 = Tracked 24
        // TPN48 = Tracked 48
        // TPS24 = Tracked 24 Signed
        // TPS48 = Tracked 48 Signed
        // SD1 = Special Delivery Guaranteed by 1pm
        // SD9 = Special Delivery Guaranteed by 9am

        $shippingMethod = $order->shipping_method ?? 'standard';

        switch (strtolower($shippingMethod)) {
            case 'express':
            case 'next_day':
                return 'TPN24'; // Tracked 24
            case 'signed':
                return 'TPN24'; // Tracked 24 Signed
            case 'special_delivery':
                return 'SD1'; // Special Delivery by 1pm
            default:
                return 'TPS48'; // Tracked 48 (default)
        }
    }

    /**
     * Get the service register code for tracking
     *
     * @param Order $order
     * @return string
     */
    protected function getServiceRegisterCode($order)
    {
        // Service register codes for different services:
        // 02 = Tracked services
        // 06 = Signed services
        // 01 = Special Delivery

        $serviceCode = $this->getServiceCode($order);

        if (strpos($serviceCode, 'TPS') === 0) {
            return '06'; // Signed services
        } elseif (strpos($serviceCode, 'SD') === 0) {
            return '01'; // Special Delivery
        } else {
            return '02'; // Tracked services
        }
    }

    /**
     * Determine if signature is required
     *
     * @param Order $order
     * @return bool
     */
    protected function requiresSignature($order)
    {
        // You can customize this logic based on order value, product type, etc.
        return $order->total > 50 || $order->requires_signature ?? false;
    }

    /**
     * Get proper country code format
     *
     * @param string $country
     * @return string
     */
    protected function getCountryCode($country)
    {
        // Ensure country code is in proper format
        $countryCode = strtoupper(substr($country, 0, 2));

        // Map common country names to codes if needed
        $countryMap = [
            'UNITED KINGDOM' => 'GB',
            'UK' => 'GB',
            'ENGLAND' => 'GB',
            'SCOTLAND' => 'GB',
            'WALES' => 'GB',
            'NORTHERN IRELAND' => 'GB',
        ];

        return $countryMap[strtoupper($country)] ?? $countryCode;
    }

    /**
     * Track a shipment
     *
     * @param string $trackingNumber
     * @return array
     */
    public function trackShipment($trackingNumber)
    {
        try {
            $response = $this->client->get(rtrim($this->apiEndpoint, 'orders') . 'tracking/' . $trackingNumber, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ],
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('Royal Mail tracking failed: ' . $e->getMessage(), [
                'tracking_number' => $trackingNumber,
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception("Tracking shipment failed: " . $e->getMessage());
        }
    }

    /**
     * Cancel a shipping order
     *
     * @param string $orderReference
     * @return bool
     */
    public function cancelShippingOrder($orderReference)
    {
        try {
            $response = $this->client->delete($this->apiEndpoint . '/' . $orderReference, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                ],
            ]);

            return $response->getStatusCode() === 200;
        } catch (\Exception $e) {
            Log::error('Royal Mail order cancellation failed: ' . $e->getMessage(), [
                'order_reference' => $orderReference,
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception("Cancelling shipping order failed: " . $e->getMessage());
        }
    }
}
