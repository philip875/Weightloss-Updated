<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Dispensary;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\ShippingDetail;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Get models needed for relationships
        $customers = User::all();
        $doctors = Doctor::all();
        $dispensaries = Dispensary::all();
        $products = Product::all();

        // If there are no products, customers, doctors, or dispensaries, we can't create orders
        if ($customers->isEmpty() || $doctors->isEmpty() || $dispensaries->isEmpty() || $products->isEmpty()) {
            $this->command->info('Cannot create orders: missing customers, doctors, dispensaries, or products.');
            return;
        }

        // Updated order statuses progression
        $orderStatuses = [
            'pending',
            'approved',
            'shipped',
            'delivered'
        ];

        // All possible statuses including cancelled and shipping failed
        $allStatuses = [
            'pending',
            'approved',
            'shipped',
            'delivered',
            'cancelled',
            'shipping_failed'
        ];

        // Create 50 orders
        $this->command->info('Creating 50 orders with items, status history, and shipping details...');
        for ($i = 0; $i < 50; $i++) {
            // Select random related models
            $customer = $customers->random();
            $doctor = $doctors->random();
            $dispensary = $dispensaries->random();

            // Determine how far along this order is in the process
            $currentStatusIndex = $faker->numberBetween(0, count($orderStatuses) - 1);
            $currentStatus = $orderStatuses[$currentStatusIndex];

            // Create dates for different stages with proper progression
            $orderDate = Carbon::now()->subDays($faker->numberBetween(1, 30));
            $dates = $this->generateProgressiveDates($orderDate, $currentStatusIndex);

            // Create the order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $customer->id,
                'doctor_id' => $doctor->id,
                'dispensary_id' => $dispensary->id,
                'subtotal' => 0, // Will calculate after adding items
                'tax' => 0,
                'shipping' => $faker->randomFloat(2, 5, 15),
                'discount' => $faker->randomElement([0, $faker->randomFloat(2, 5, 20)]),
                'total' => 0, // Will calculate after adding items
                'status' => $currentStatus,
                'notes' => $faker->boolean(30) ? $faker->sentence(10) : null,
                'created_at' => $orderDate,
                'updated_at' => $dates[$currentStatusIndex],
            ]);

            // Add 1-5 items to the order
            $itemCount = $faker->numberBetween(1, 5);
            $subtotal = 0;

            // Get random products without repetition
            $orderProducts = $products->random(min($itemCount, $products->count()));
             foreach ($orderProducts as $product) {
                $quantity = $faker->numberBetween(1, 3);
                $price = $product->price;
                $itemSubtotal = $price * $quantity;
                $subtotal += $itemSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name ?? "Product #{$product->id}", // Add fallback for product name
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }

            // Calculate and update order totals
            $tax = round($subtotal * 0.05, 2); // 5% tax rate
            $total = $subtotal + $tax + $order->shipping - $order->discount;

            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);

            // Create status history for each status up to current
            for ($s = 0; $s <= $currentStatusIndex; $s++) {
                $status = $orderStatuses[$s];
                $statusDate = $dates[$s];

                // Determine who updated the status
                $userType = $this->getUserTypeForStatus($status);
                $userId = $this->getUserIdForStatus($status, $customer, $doctor, $dispensary);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'user_id' => $userId,
                    'user_type' => $userType,
                    'status' => $status,
                    'comment' => $faker->sentence(),
                    'created_at' => $statusDate,
                    'updated_at' => $statusDate,
                ]);
            }

            // Create shipping details if order has progressed to at least "approved"
            if ($currentStatusIndex >= 1) {
                $shippingAddress = [
                    'recipient_name' => $customer->name,
                    'address_line1' => $faker->streetAddress(),
                    'address_line2' => $faker->boolean(30) ? $faker->secondaryAddress() : null,
                    'city' => $faker->city(),
                    'state' => $faker->state(),
                    'postal_code' => $faker->postcode(),
                    'country' => 'US',
                    'phone_number' => $faker->phoneNumber(),
                    'tracking_number' => $currentStatusIndex >= 2 ? 'TRK' . $faker->numerify('############') : null,
                    'shipping_carrier' => $currentStatusIndex >= 2 ? $faker->randomElement(['FedEx', 'UPS', 'USPS', 'DHL']) : null,
                    'shipped_at' => $currentStatusIndex >= 2 ? $dates[2] : null,
                    'delivered_at' => $currentStatusIndex >= 3 ? $dates[3] : null,
                    'delivery_notes' => $currentStatusIndex >= 3 && $faker->boolean(30) ? $faker->sentence() : null,
                    'created_at' => $dates[1], // Created at approved stage
                    'updated_at' => $dates[$currentStatusIndex],
                ];

                ShippingDetail::create(array_merge(['order_id' => $order->id], $shippingAddress));
            }
        }

        // Create some cancelled orders and shipping failed orders
        $this->command->info('Creating 5 cancelled orders and 3 shipping failed orders...');

        for ($i = 0; $i < 5; $i++) {
            // Select random related models
            $customer = $customers->random();
            $doctor = $doctors->random();
            $dispensary = $dispensaries->random();

            // Determine at which stage the order was cancelled
            $cancelledAtIndex = $faker->numberBetween(0, 1); // Can be cancelled during pending or approved

            // Create dates for different stages with proper progression
            $orderDate = Carbon::now()->subDays($faker->numberBetween(1, 30));
            $dates = $this->generateProgressiveDates($orderDate, $cancelledAtIndex);
            $cancelDate = $dates[$cancelledAtIndex]->addHours($faker->numberBetween(1, 24));

            // Create the order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $customer->id,
                'doctor_id' => $doctor->id,
                'dispensary_id' => $dispensary->id,
                'subtotal' => 0, // Will calculate after adding items
                'tax' => 0,
                'shipping' => $faker->randomFloat(2, 5, 15),
                'discount' => $faker->randomElement([0, $faker->randomFloat(2, 5, 20)]),
                'total' => 0, // Will calculate after adding items
                'status' => 'cancelled',
                'notes' => $faker->sentence(10),
                'created_at' => $orderDate,
                'updated_at' => $cancelDate,
            ]);

            // Add 1-5 items to the order
            $itemCount = $faker->numberBetween(1, 5);
            $subtotal = 0;

            // Get random products without repetition
            $orderProducts = $products->random(min($itemCount, $products->count()));

            foreach ($orderProducts as $product) {
                $quantity = $faker->numberBetween(1, 3);
                $price = $product->price;
                $itemSubtotal = $price * $quantity;
                $subtotal += $itemSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name ?? "Product #{$product->id}", // Add fallback for product name
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }

            // Calculate and update order totals
            $tax = round($subtotal * 0.05, 2); // 5% tax rate
            $total = $subtotal + $tax + $order->shipping - $order->discount;

            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);

            // Create status history for each status up to cancellation
            for ($s = 0; $s <= $cancelledAtIndex; $s++) {
                $status = $orderStatuses[$s];
                $statusDate = $dates[$s];

                // Determine who updated the status
                $userType = $this->getUserTypeForStatus($status);
                $userId = $this->getUserIdForStatus($status, $customer, $doctor, $dispensary);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'user_id' => $userId,
                    'user_type' => $userType,
                    'status' => $status,
                    'comment' => $faker->sentence(),
                    'created_at' => $statusDate,
                    'updated_at' => $statusDate,
                ]);
            }

            // Add cancellation status
            $cancellationReasons = [
                'Customer requested cancellation',
                'Item out of stock',
                'Duplicate order',
                'Prescription issue',
                'Payment failed',
            ];

            // Define who typically cancels orders
            $cancelledBy = $faker->boolean(70) ? 'doctor' : 'dispensary';

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => $cancelledBy === 'doctor' ? $doctor->id : $dispensary->id,
                'user_type' => $cancelledBy === 'doctor' ? 'App\\Models\\Doctor' : 'App\\Models\\Dispensary',
                'status' => 'cancelled',
                'comment' => $faker->randomElement($cancellationReasons),
                'created_at' => $cancelDate,
                'updated_at' => $cancelDate,
            ]);

            // Create shipping details if order was cancelled after approval
            if ($cancelledAtIndex >= 1) {
                $shippingAddress = [
                    'recipient_name' => $customer->name,
                    'address_line1' => $faker->streetAddress(),
                    'address_line2' => $faker->boolean(30) ? $faker->secondaryAddress() : null,
                    'city' => $faker->city(),
                    'state' => $faker->state(),
                    'postal_code' => $faker->postcode(),
                    'country' => 'US',
                    'phone_number' => $faker->phoneNumber(),
                    'created_at' => $dates[1], // Created at approved stage
                    'updated_at' => $cancelDate,
                ];

                ShippingDetail::create(array_merge(['order_id' => $order->id], $shippingAddress));
            }
        }

        // Create some shipping failed orders
        $this->command->info('Creating shipping failed orders...');

        for ($i = 0; $i < 3; $i++) {
            // Select random related models
            $customer = $customers->random();
            $doctor = $doctors->random();
            $dispensary = $dispensaries->random();

            // Order progressed to shipped but then failed
            $progressedToIndex = 2; // Shipped status

            // Create dates for different stages with proper progression
            $orderDate = Carbon::now()->subDays($faker->numberBetween(1, 30));
            $dates = $this->generateProgressiveDates($orderDate, $progressedToIndex);
            $failureDate = $dates[$progressedToIndex]->addHours($faker->numberBetween(1, 72));

            // Create the order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'user_id' => $customer->id,
                'doctor_id' => $doctor->id,
                'dispensary_id' => $dispensary->id,
                'subtotal' => 0, // Will calculate after adding items
                'tax' => 0,
                'shipping' => $faker->randomFloat(2, 5, 15),
                'discount' => $faker->randomElement([0, $faker->randomFloat(2, 5, 20)]),
                'total' => 0, // Will calculate after adding items
                'status' => 'shipping_failed',
                'notes' => $faker->sentence(10),
                'created_at' => $orderDate,
                'updated_at' => $failureDate,
            ]);

            // Add 1-5 items to the order
            $itemCount = $faker->numberBetween(1, 5);
            $subtotal = 0;

            // Get random products without repetition
            $orderProducts = $products->random(min($itemCount, $products->count()));

            foreach ($orderProducts as $product) {
                $quantity = $faker->numberBetween(1, 3);
                $price = $product->price;
                $itemSubtotal = $price * $quantity;
                $subtotal += $itemSubtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name ?? "Product #{$product->id}",
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $itemSubtotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }

            // Calculate and update order totals
            $tax = round($subtotal * 0.05, 2); // 5% tax rate
            $total = $subtotal + $tax + $order->shipping - $order->discount;

            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);

            // Create status history for each status up to shipping
            for ($s = 0; $s <= $progressedToIndex; $s++) {
                $status = $orderStatuses[$s];
                $statusDate = $dates[$s];

                // Determine who updated the status
                $userType = $this->getUserTypeForStatus($status);
                $userId = $this->getUserIdForStatus($status, $customer, $doctor, $dispensary);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'user_id' => $userId,
                    'user_type' => $userType,
                    'status' => $status,
                    'comment' => $faker->sentence(),
                    'created_at' => $statusDate,
                    'updated_at' => $statusDate,
                ]);
            }

            // Add shipping failure status
            $failureReasons = [
                'Address not found',
                'Delivery attempted but failed',
                'Weather conditions preventing delivery',
                'Package damaged in transit',
                'Lost by carrier'
            ];

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => $dispensary->id, // Always reported by dispensary
                'user_type' => 'App\\Models\\Dispensary',
                'status' => 'shipping_failed',
                'comment' => $faker->randomElement($failureReasons),
                'created_at' => $failureDate,
                'updated_at' => $failureDate,
            ]);

            // Create shipping details with tracking info
            $shippingAddress = [
                'recipient_name' => $customer->name,
                'address_line1' => $faker->streetAddress(),
                'address_line2' => $faker->boolean(30) ? $faker->secondaryAddress() : null,
                'city' => $faker->city(),
                'state' => $faker->state(),
                'postal_code' => $faker->postcode(),
                'country' => 'US',
                'phone_number' => $faker->phoneNumber(),
                'tracking_number' => 'TRK' . $faker->numerify('############'),
                'shipping_carrier' => $faker->randomElement(['FedEx', 'UPS', 'USPS', 'DHL']),
                'shipped_at' => $dates[2],
                'created_at' => $dates[1], // Created at approved stage
                'updated_at' => $failureDate,
            ];

            ShippingDetail::create(array_merge(['order_id' => $order->id], $shippingAddress));
        }

        $this->command->info('Orders seeded successfully!');
    }

    /**
     * Generate dates that progress forward in time for different order statuses.
     */
    private function generateProgressiveDates(Carbon $startDate, int $maxStage): array
    {
        $faker = Faker::create();
        $dates = [$startDate]; // Pending status date (order creation)

        $cumulativeHours = 0;
        for ($i = 1; $i <= $maxStage; $i++) {
            // Each stage takes 4-48 hours to progress
            $hoursToAdd = $faker->numberBetween(4, 48);
            $cumulativeHours += $hoursToAdd;
            $dates[] = $startDate->copy()->addHours($cumulativeHours);
        }

        return $dates;
    }

    /**
     * Determine which user type would update a specific status.
     */
    private function getUserTypeForStatus(string $status): string
    {
        switch ($status) {
            case 'pending':
                return 'App\\Models\\User'; // Customer creates the order
            case 'approved':
                return 'App\\Models\\Doctor'; // Doctor approves the order
            case 'shipped':
            case 'delivered':
            case 'shipping_failed':
                return 'App\\Models\\Dispensary'; // Dispensary handles shipping and delivery
            default:
                return 'App\\Models\\User';
        }
    }

    /**
     * Get the appropriate user ID based on status and available users.
     */
    private function getUserIdForStatus(string $status, User $customer, Doctor $doctor, Dispensary $dispensary): int
    {
        switch ($status) {
            case 'pending':
                return $customer->id; // Customer creates the order
            case 'approved':
                return $doctor->id; // Doctor approves the order
            case 'shipped':
            case 'delivered':
            case 'shipping_failed':
                return $dispensary->id; // Dispensary handles shipping and delivery
            default:
                return $customer->id;
        }
    }
}
