<?php
namespace App\Repositories\Interfaces;

interface OrderRepositoryInterface
{
    /**
     * Get all orders with optional filtering.
     */
    public function getAllOrders(array $filters = []);

    /**
     * Get an order by ID.
     */
    public function getOrderById($id);

    /**
     * Get orders for a specific customer.
     */
    public function getOrdersByCustomerId($customerId);

    /**
     * Get orders for a specific doctor.
     */
    public function getOrdersByDoctorId($doctorId);

    /**
     * Get orders for a specific dispensary.
     */
    public function getOrdersByDispensaryId($dispensaryId);

    /**
     * Get orders with a specific status.
     */
    public function getOrdersByStatus($status);

    /**
     * Create a new order.
     */
    public function createOrder(array $orderData);

    /**
     * Update an existing order.
     */
    public function updateOrder($id, array $newDetails);

    /**
     * Delete an order.
     */
    public function deleteOrder($id);

    /**
     * Add an item to an order.
     */
    public function addOrderItem($orderId, array $itemData);

    /**
     * Update order status and create history record.
     */
    public function updateOrderStatus($orderId, $status, $comment = null);

    /**
     * Add or update shipping details for an order.
     */
    public function addShippingDetails($orderId, array $shippingData);

    /**
     * Mark an order as shipped.
     */
    public function markOrderAsShipped($orderId, $trackingNumber = null, $carrier = null);

    /**
     * Mark an order as delivered.
     */
    public function markOrderAsDelivered($orderId, $notes = null);

    /**
     * Get order status history.
     */
    public function getOrderStatusHistory($orderId);
    public function getCustomers();
    public function getProducts();
    public function getDoctors();
    public function getDispensaries();
    public function getdispenaryDashboard();
    public function getdespensaryAllOrders();


}