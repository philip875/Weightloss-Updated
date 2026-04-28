<?php

namespace App\Repositories\Interfaces;

interface CustomerRepositoryInterface
{
    /**
     * Get all customers with optional filters.
     */
    public function getAllCustomers(array $filters = []);

    /**
     * Get a customer by ID.
     */
    public function getCustomerById($id);

    /**
     * Create a new customer.
     */
    public function createCustomer(array $customerData);

    /**
     * Update an existing customer.
     */
    public function updateCustomer($id, array $newDetails);

    /**
     * Delete a customer.
     */
    public function deleteCustomer($id);

    /**
     * Toggle a customer's active status.
     */
    public function toggleCustomerStatus($id, bool $status);

    /**
     * Get active customers.
     */
    public function getActiveCustomers();
}