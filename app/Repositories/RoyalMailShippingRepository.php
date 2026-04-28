<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\ShippingDetail;
use App\Models\Product;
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

            // Validate that the shipping address is within the UK
            $countryCode = $this->getCountryCode($shippingDetails->country);
            if ($countryCode !== 'GB') {
                throw new \Exception('Royal Mail shipping is only available for UK addresses. Country provided: ' . $shippingDetails->country);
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
            // dd($result);
              if ($result['successCount'] > 0 && !empty($result['createdOrders'])) {
                $orderData = $result['createdOrders'][0];

                $shippingDetails->update([
                    'order_identifier'  => $orderData['orderIdentifier'],
                    'shipping_reference' => $orderData['orderReference'],
                    'shipped_at'         => now(),
                ]);
            }
            return $result;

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
        // Get order items and calculate weight from product table
        $orderItems = $order->items;
        $totalWeight = 0;
        $contents = [];

        foreach ($orderItems as $item) {
            // Get product weight from product table using product_id
            $product = Product::find($item->product_id);
            $itemWeight = $product ? ($product->weight ?? 100) : 100;
            $totalWeight += ($itemWeight * $item->quantity);

            $contents[] = [
                'name' => $item->product_name,
                'SKU' => $product ? ($product->sku ?? 'SKU-' . $item->product_id) : 'SKU-' . $item->product_id,
                'quantity' => $item->quantity,
                'unitValue' => number_format($item->price, 2, '.', ''),
                'unitWeightInGrams' => $itemWeight,
                'customsDescription' => 'Medicinal product',
                'originCountryCode' => 'GBR',
                'customsDeclarationCategory' => 'none'
            ];
        }

        // Ensure minimum weight if no items
        if ($totalWeight <= 0) {
            $totalWeight = 100; // Default 100g minimum
        }

        // Determine package format based on weight
        $packageFormatIdentifier = $this->getPackageFormatIdentifier($totalWeight);

        // Get shipping cost from the order
        $shippingCostCharged = $order->shipping;

        // Create the payload according to Royal Mail API format
        $payload = [
            'items' => [
                [
                    'orderReference' => $order->order_number,
                    'recipient' => [
                        'address' => [
                            'fullName'     => $shippingDetails->recipient_name,
                            'companyName'  => '',
                            'addressLine1' => $shippingDetails->address_line1,
                            'addressLine2' => $shippingDetails->address_line2 ?? '',
                            'addressLine3' => '',
                            'city'         => $shippingDetails->city,
                            'county'       => $shippingDetails->state ?? '',
                            'postcode'     => $shippingDetails->postal_code ?? '',
                            'countryCode'  => $this->getCountryCode($shippingDetails->country),
                        ],
                        'phoneNumber' => $shippingDetails->phone_number,
                        'emailAddress' => $customer->email,
                        'addressBookReference' => ''
                    ],
                    'sender' => [
                        'tradingName' => 'My Weightloss Centre',
                        'phoneNumber' => '01623 572757',
                        'emailAddress' => 'info@myweightlosscentre.co.uk'
                    ],
                    'billing' => [
                        'address' => [
                            'fullName' => 'My Weightloss Centre',
                            'companyName' => 'My Weightloss Centre',
                            'addressLine1' => '28 Maisie\'s Way, The Village, South Normanton',
                            'addressLine2' => 'Derbyshire',
                            'addressLine3' => '',
                            'city' => 'South Normanton',
                            'county' => 'Derbyshire',
                            'postcode' => 'DE55 2DS',
                            'countryCode' => 'GB'
                        ],
                        'phoneNumber' => '01623 572757',
                        'emailAddress' => 'info@myweightlosscentre.co.uk'
                    ],
                    'packages' => [
                        [
                            'weightInGrams' => $totalWeight,
                            'packageFormatIdentifier' => $packageFormatIdentifier,
                            'dimensions' => null,
                            'contents' => $contents
                        ]
                    ],

                    'orderDate' => $order->created_at->format('Y-m-d\TH:i:s\Z'),
                    'plannedDespatchDate' => '',
                    'specialInstructions' => $shippingDetails->delivery_notes ?? '',
                    'subtotal' => $order->subtotal,
                    'shippingCostCharged' => $shippingCostCharged,
                    'otherCosts' => null,
                    'customsDutyCosts' => null,
                    'total' => $order->total,
                    'currencyCode' => 'GBP',
                    // 'postageDetails' => [
                    //     'sendNotificationsTo' => 'recipient',
                    //     'serviceCode' => $this->getServiceCode($order, $totalWeight),
                    //     'serviceRegisterCode' => $this->getServiceRegisterCode($order),
                    //     'consequentialLoss' => null,
                    //     'receiveEmailNotification' => true,
                    //     'receiveSmsNotification' => true,
                    //     'guaranteedSaturdayDelivery' => false,
                    //     'requestSignatureUponDelivery' => $this->requiresSignature($order),
                    //     'isLocalCollect' => false,
                    //     'safePlace' => '',
                    //     'department' => '',
                    //     'AIRNumber' => '',
                    //     'IOSSNumber' => '',
                    //     'requiresExportLicense' => null,
                    //     'commercialInvoiceNumber' => '',
                    //     'commercialInvoiceDate' => ''
                    // ],
                    'tags' => null,
                    'label' => [
                        'includeLabelInResponse' => true,
                        'includeCN' => false,
                        'includeReturnsLabel' => false
                    ],
                    'orderTax' => $order->tax // Fixed typo from 'tex' to 'tax' and convert to pence
                ]
            ]
        ];

        return $payload;
    }

    /**
     * Determine package format based on weight
     * Royal Mail API has a maximum weight limit of 100g for Letter format
     *
     * @param int $weightInGrams
     * @return string
     */
    protected function getPackageFormatIdentifier($weightInGrams)
    {
        // Royal Mail API constraint: Letters can only be 1g to 100g
        // Items above 100g must be sent as Parcel
        return $weightInGrams <= 100 ? 'Letter' : 'Parcel';
    }

    /**
     * Check if the address is within the UK
     *
     * @param string $countryCode
     * @return bool
     */
    protected function isUKAddress($countryCode)
    {
        $ukCodes = ['GB', 'UK'];
        return in_array($countryCode, $ukCodes);
    }

    /**
     * Get the appropriate service code for UK domestic shipping
     *
     * @param Order $order
     * @param int $totalWeight
     * @return string
     */
    protected function getServiceCode($order, $totalWeight = 0)
    {
        $shippingMethod = $order->shipping_method ?? 'standard';
        $isLetter = $totalWeight <= 100; // Royal Mail API limit for Letter format
        switch (strtolower($shippingMethod)) {
            case 'express':
            case 'next_day':
            case 'tracked_24':
                return $isLetter ? 'TRN24' : 'TPN24'; // Royal Mail Tracked 24 LBT for letters, Tracked 24 for parcels
            case 'standard':
            case 'tracked_48':
            default:
                return $isLetter ? 'TRS48' : 'TPS48'; // Royal Mail Tracked 48 LBT for letters, Tracked 48 for parcels
        }
    }

    /**
     * Get the service register code for UK domestic shipping
     *
     * @param Order $order
     * @return string
     */
    protected function getServiceRegisterCode($order)
    {
        // All tracked services use service register code 01
        return '01';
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
        // Clean and normalize input
        $country = strtoupper(trim($country));

        // List of accepted UK identifiers
        $ukTerms = [
            'UNITED KINGDOM',
            'UK',
            'ENGLAND',
            'SCOTLAND',
            'WALES',
            'NORTHERN IRELAND',
            'GB',
            'GREAT BRITAIN'
        ];

        if (in_array($country, $ukTerms)) {
            return 'GB';
        }

        // For Royal Mail, we only accept UK addresses
        return 'GB'; // Default to GB for Royal Mail as it's UK only service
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
