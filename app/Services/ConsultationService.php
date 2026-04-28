<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PatientConsent;
use App\Models\ShippingDetail;
use App\Models\ConsultationAnswer;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Models\ConsultationResponse;

class ConsultationService
{
    protected $orderRepository;
    protected $notificationService;
    protected OrderAssignmentService $assignmentService;

    public function __construct(
        OrderRepository $orderRepository,
        NotificationService $notificationService,
        OrderAssignmentService $assignmentService
    ) {
        $this->orderRepository = $orderRepository;
        $this->notificationService = $notificationService;
        $this->assignmentService = $assignmentService;
    }

    public function processConsultationOrder(array $data)
    {
        // Regulator-audit evidence: the caller MUST prove the patient has
        // agreed to the medical-treatment-and-GP consent before we accept
        // the order. The frontend submits this as $data['consent']['agreed'].
        $consentAgreed = $data['consent']['agreed'] ?? false;
        if (!$consentAgreed) {
            throw new \InvalidArgumentException(
                'Patient consent is required before a consultation order can be submitted.'
            );
        }

        foreach ($data['consultation']['processed'] as &$question) {
            if (isset($question['question']) && $question['question'] === 'Height (cm)') {
                $question['question_id'] = 2;
                break;
            }
        }
        unset($question);

        try {
            DB::beginTransaction();

            $user = $this->getOrCreateUser($data['user']);
            $order = $this->createOrder($user, $data);

            if (!$order->shippingDetails) {
                $this->addShippingDetails($order, $data['address']);
            }

            if (isset($data['consultation']) && !empty($data['consultation'])) {
                $this->storeConsultationAnswers($order, $data['consultation']);
            }

            $this->recordConsent($user, $order);

            // Auto-assign to the least-loaded available prescriber. No-op if
            // the order was seeded with a hard-coded doctor_id by the
            // controller (legacy path) or if nobody is online right now —
            // in that case the order sits in the shared queue.
            if (empty($order->doctor_id)) {
                $this->assignmentService->assignNewOrder($order);
            }

            // Send notifications to both doctor and super admin if order is pending
            if ($order->status === 'pending') {
                $this->notificationService->sendOrderCreatedNotifications($order);
            }

            DB::commit();
            return $order;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Consultation order processing error: ' . $e->getMessage());
            throw new \Exception('Failed to process consultation order: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Persist an immutable record of the patient's consent against the user
     * and the order. Reads the live IP/user-agent directly from the request
     * so the caller can't spoof them.
     */
    protected function recordConsent(User $user, Order $order): void
    {
        PatientConsent::create([
            'user_id'      => $user->id,
            'order_id'     => $order->id,
            'consent_type' => PatientConsent::TYPE_MEDICAL_TREATMENT_AND_GP,
            'agreed_text'  => config(
                'consent.medical_treatment_and_gp',
                'I confirm my medical info is accurate and I consent to treatment and to notify my GP if required.'
            ),
            'ip_address'   => Request::ip(),
            'user_agent'   => substr((string) Request::userAgent(), 0, 500),
            'agreed_at'    => now(),
        ]);
    }

    protected function getOrCreateUser(array $userData)
    {
        if (empty($userData['email'])) {
            throw new \InvalidArgumentException('Email is required for user creation');
        }

        if (!empty($userData['id'])) {
            $user = User::find($userData['id']);
            if ($user && $user->email === $userData['email']) {
                return $user;
            }
        }

        $user = User::where('email', $userData['email'])->first();

        if (!$user) {
            if (empty($userData['password'])) {
                throw new \InvalidArgumentException('Password is required for new user');
            }

            $user = User::create([
                'name' => $userData['name'] ?? 'Guest User',
                'email' => $userData['email'],
                'password' => Hash::make($userData['password']),
            ]);
            // email_verified_at is not mass-assignable; set it after creation
            // so it can never be supplied from request input.
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $user;
    }

    protected function createOrder(User $user, array $data)
    {
        $cartData = $data['cart'] ?? [];

        if (empty($cartData) || empty($cartData['products']) || empty($cartData['summary'])) {
            throw new \InvalidArgumentException('Invalid cart data provided');
        }

        $orderData = [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email
            ],
            // doctor_id intentionally left null here — OrderAssignmentService
            // picks the least-loaded online prescriber after the order is
            // created. If caller supplied a specific doctor_id we honour it.
            'doctor_id' => $data['doctor_id'] ?? null,
            'dispensary_id' => $data['dispensary_id'] ?? 1,
            'subtotal' => $cartData['summary']['subtotal'] ?? 0,
            'tax' => $cartData['summary']['tax'] ?? 0,
            'shipping' => $cartData['summary']['shipping'] ?? 0,
            'discount' => $cartData['summary']['discount'] ?? 0,
            'total' => $cartData['summary']['total'] ?? 0,
            'status' => 'pending',
            'notes' => 'Created from consultation form',
            'items' => $this->formatOrderItems($cartData['products']),
            'shipping_details' => $data['address']
        ];

        if (!empty($data['payment'])) {
            $orderData['payment_details'] = $this->formatPaymentData($data, $cartData['summary']['total'] ?? 0);
        }

        $order = $this->orderRepository->createOrder($orderData);

        if (!$order || !($order instanceof Order)) {
            throw new \Exception('Order creation failed in repository');
        }

        return $order;
    }

    protected function formatPaymentData(array $data, float $total)
    {
        $paymentMethod = $data['payment']['method'] ?? 'card';
        $paymentStatus = $data['payment']['status'] ?? 'pending';
        $paymentAmount = isset($data['payment']['amount']) ? floatval($data['payment']['amount']) : $total;
        $paymentId = $data['payment']['payment_id'] ?? ('PAY-' . strtoupper(Str::random(10)));
        $currency = $data['payment']['currency'] ?? 'GBP';
        $timestamp = $data['payment']['timestamp'] ?? now()->toIso8601String();

        $paymentData = [
            'payment_method' => $paymentMethod,
            'amount' => $paymentAmount,
            'status' => 'pending',
            'payment_id' => $paymentId,
            'payment_details' => [
                'billing_name' => auth()->user()->name ?? 'Unknown',
                'payment_date' => now()->format('Y-m-d H:i:s'),
                'method_details' => $paymentMethod,
                'processor' => 'SuperCheckout',
                'currency' => $currency,
                'timestamp' => $timestamp
            ]
        ];

        if ($paymentMethod === 'card' && isset($data['payment']['card_name'])) {
            $paymentData['payment_details']['card'] = [
                'name' => $data['payment']['card_name'] ?? null,
                'last_four' => isset($data['payment']['card_number'])
                    ? substr(str_replace(' ', '', $data['payment']['card_number']), -4)
                    : null
            ];
        }

        return $paymentData;
    }

    protected function formatOrderItems(array $products)
    {
        $items = [];

        foreach ($products as $product) {
            if (empty($product['id'])) {
                continue;
            }

            $items[] = [
                'product_id' => $product['id'],
                'product_name' => $product['title'] ?? 'Unknown Product',
                'quantity' => $product['quantity'] ?? 1,
                'price' => $product['price'] ?? 0
            ];
        }

        return $items;
    }

    protected function addShippingDetails(Order $order, array $addressData)
    {
        $requiredFields = ['full_name', 'address_line1', 'city', 'state', 'zip', 'country'];
        foreach ($requiredFields as $field) {
            if (empty($addressData[$field])) {
                throw new \InvalidArgumentException("Missing required shipping field: {$field}");
            }
        }

        $shippingData = [
            'full_name' => $addressData['full_name'],
            'address_line1' => $addressData['address_line1'],
            'address_line2' => $addressData['address_line2'] ?? null,
            'city' => $addressData['city'],
            'state' => $addressData['state'],
            'zip' => $addressData['zip'],
            'country' => $addressData['country'],
            'phone' => $addressData['phone'] ?? null,
            'tracking_number' => null,
            'carrier' => null,
            'shipping_status' => 'pending'
        ];

        return $this->orderRepository->addShippingDetails($order->id, $shippingData);
    }

    protected function storeConsultationAnswers(Order $order, array $consultationData)
    {
        if (empty($consultationData['processed']) || !is_array($consultationData['processed'])) {
            return;
        }

        $currentTime = now();

        foreach ($consultationData['processed'] as $response) {
            if (empty($response['question_id']) || !isset($response['answer'])) {
                continue;
            }

            $existingResponse = ConsultationResponse::where('order_id', $order->id)
                ->where('question_id', $response['question_id'])
                ->first();

            $recentSubmission = ConsultationResponse::where('order_id', $order->id)
                ->where('question_id', $response['question_id'])
                ->where('updated_at', '>=', $currentTime->copy()->subSeconds(1))
                ->first();

            if ($recentSubmission) {
                continue;
            }

            if ($existingResponse) {
                $existingResponse->update([
                    'answer' => $response['answer'],
                    'question_text' => $response['question'] ?? $existingResponse->question_text,
                ]);
            } else {
                ConsultationResponse::create([
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'question_id' => $response['question_id'],
                    'question_text' => $response['question'] ?? 'Unknown Question',
                    'answer' => $response['answer']
                ]);
            }
        }
    }

    /**
     * Update order status and send notifications
     */
    public function updateOrderStatus(Order $order, string $newStatus, array $additionalData = [])
    {
        try {
            $oldStatus = $order->status;
            
            $order->update(['status' => $newStatus]);
            
            // Send status update notifications to both doctor and super admin
            $this->notificationService->sendOrderStatusUpdateNotifications($order, $oldStatus, $newStatus);
            
            return $order;
        } catch (\Exception $e) {
            Log::error('Failed to update order status: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update shipping information and send notifications
     */
    public function updateShippingInfo(Order $order, array $shippingData)
    {
        try {
            // Update shipping details
            $this->orderRepository->updateShippingDetails($order->id, $shippingData);
            
            // Send shipping update notifications
            $this->notificationService->sendShippingUpdateNotifications($order, $shippingData);
            
            return $order->fresh();
        } catch (\Exception $e) {
            Log::error('Failed to update shipping info: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Send custom notification for consultation-related events
     */
    public function sendCustomNotification(Order $order, string $message, string $userType = 'both')
    {
        $this->notificationService->sendCustomNotification($order, $message, $userType, 'consultation');
    }
}