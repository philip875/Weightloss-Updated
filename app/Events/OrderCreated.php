<?php

namespace App\Events;

use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Changed to ShouldBroadcastNow
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class OrderCreated implements ShouldBroadcastNow // This forces immediate broadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $notification;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order, OrderNotification $notification = null)
    {
        $this->order = $order;
        $this->notification = $notification;

        Log::info('OrderCreated event created for immediate broadcast', [
            'order_id' => $order->id,
            'notification_id' => $notification->id ?? 'null',
            'broadcast_driver' => config('broadcasting.default')
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('super-admin-notifications'), // Public channel
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'order.created';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        try {
            // Ensure relationships are loaded
            if (!$this->order->relationLoaded('customer')) {
                $this->order->load('customer');
            }

            $customerName = $this->order->customer->name ?? 'Guest Customer';
            $totalAmount = (float)($this->order->total ?? 0);
            $orderStatus = $this->order->status ?? 'pending';

            $broadcastData = [
                'notification' => [
                    'id' => $this->notification->id ?? null,
                    'order_id' => $this->order->id,
                    'message' => "New order #{$this->order->order_number} placed by {$customerName}",
                    'created_at' => $this->notification ? $this->notification->created_at->diffForHumans() : now()->diffForHumans(),
                    'is_read' => false,
                    'data' => [
                        'order_id' => $this->order->id,
                        'order_number' => $this->order->order_number,
                        'customer_name' => $customerName,
                        'total_amount' => $totalAmount,
                        'status' => $orderStatus,
                    ]
                ],
                'order' => [
                    'id' => $this->order->id,
                    'order_number' => $this->order->order_number,
                    'customer_name' => $customerName,
                    'total_amount' => $totalAmount,
                    'status' => $orderStatus,
                ]
            ];

            Log::info('OrderCreated broadcast data prepared for immediate send', [
                'order_id' => $this->order->id,
                'customer_name' => $customerName,
                'notification_id' => $this->notification->id ?? 'null',
                'channel' => 'super-admin-notifications',
                'event_name' => 'order.created'
            ]);

            return $broadcastData;

        } catch (\Exception $e) {
            Log::error('Error in OrderCreated broadcastWith', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return safe fallback data
            return [
                'notification' => [
                    'id' => $this->notification->id ?? null,
                    'order_id' => $this->order->id,
                    'message' => "New order #{$this->order->id} received",
                    'created_at' => now()->diffForHumans(),
                    'is_read' => false,
                ]
            ];
        }
    }

    /**
     * Determine if this event should broadcast.
     */
    public function broadcastWhen(): bool
    {
        $shouldBroadcast = config('broadcasting.default') !== 'null';
        
        Log::info('OrderCreated broadcast when check', [
            'order_id' => $this->order->id,
            'should_broadcast' => $shouldBroadcast,
            'driver' => config('broadcasting.default'),
            'using_immediate_broadcast' => true
        ]);

        return $shouldBroadcast;
    }

    /**
     * Handle broadcast failure
     */
    public function failed(\Exception $exception)
    {
        Log::error('OrderCreated immediate broadcast failed', [
            'order_id' => $this->order->id,
            'notification_id' => $this->notification->id ?? null,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}