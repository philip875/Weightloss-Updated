<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\RoyalMailShippingRepository;
use Illuminate\Support\Facades\Log;
//import storage
use Illuminate\Support\Facades\Storage;
class RoyalMailShippingService
{
    protected $royalMailRepository;
    public function __construct(RoyalMailShippingRepository $royalMailRepository)
    {
        $this->royalMailRepository = $royalMailRepository;
    }
    /**
     * Process shipping for an order
     *
     * @param Order $order
     * @return mixed
     */
    public function processShipping(Order $order)
    {
        try {
            // Create shipping order with Royal Mail
            $result = $this->royalMailRepository->createShippingOrder($order);
            // dd($result);
            // Extract and store label information if available
            if (isset($result['items'][0]['label']['labelImage'])) {
                $labelData = $result['items'][0]['label']['labelImage'];

                // Store the label, you might want to save this to disk or to a database field
                $labelPath = 'shipping/labels/' . $order->order_number . '.pdf';
                \Storage::put($labelPath, base64_decode($labelData));

                // Update shipping details with label path
                $order->shippingDetails->update([
                    'label_path' => $labelPath
                ]);
            }

            return $result;
            dd($result->body());
        } catch (\Exception $e) {
            Log::error('Processing shipping failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);

            throw new \Exception("Processing shipping failed: " . $e->getMessage());
        }
    }

    /**
     * Get tracking information for a shipment
     *
     * @param string $trackingNumber
     * @return mixed
     */
    public function getTrackingInfo($trackingNumber)
    {
        return $this->royalMailRepository->trackShipment($trackingNumber);
    }

    /**
     * Cancel a shipping order
     *
     * @param Order $order
     * @return bool
     */
    public function cancelShipping(Order $order)
    {
        return $this->royalMailRepository->cancelShippingOrder($order->order_number);
    }
}
