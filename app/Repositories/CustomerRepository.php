<?php
namespace App\Repositories;
use App\Models\User;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CustomerRepository implements CustomerRepositoryInterface
{
    protected $customer;
    const PROFILE_PHOTO_PATH = 'customer/profile';

    public function __construct(User $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Get all customers with optional filters.
     */
        public function getAllCustomers(array $filters = [])
{
    $query = $this->customer->newQuery();

    // Apply filters
    if (!empty($filters['name'])) {
        $query->where('name', 'like', '%' . $filters['name'] . '%');
    }

    if (!empty($filters['email'])) {
        $query->where('email', 'like', '%' . $filters['email'] . '%');
    }

    if (!empty($filters['city'])) {
        $query->where('city', 'like', '%' . $filters['city'] . '%');
    }

    if (isset($filters['status'])) {
        $query->where('is_active', $filters['status']);
    }

    $query->orderBy($filters['sort_by'] ?? 'created_at', $filters['sort_direction'] ?? 'desc');
    return $query->get();
}

    /**
     * Get a customer by ID.
     */
    public function getCustomerById($id)
    {
        return $this->customer->findOrFail($id);
    }

    /**
     * Create a new customer.
     */
    public function createCustomer(array $customerData)
    {
        return DB::transaction(function () use ($customerData) {
            // Extract profile photo before creating customer
            $profilePhoto = null;
            if (isset($customerData['profile_photo']) && $customerData['profile_photo']) {
                $profilePhoto = $customerData['profile_photo'];
                unset($customerData['profile_photo']);
            }

            // Hash password if provided
            if (isset($customerData['password'])) {
                $customerData['password'] = Hash::make($customerData['password']);
            }

            // If we have a profile photo, process it before creating the customer
            if ($profilePhoto) {
                $filePath = $profilePhoto->store(self::PROFILE_PHOTO_PATH, 'public');
                // Add the path to customer data before creation
                $customerData['profile_photo_path'] = $filePath;
            }

            // Create the customer with all data including profile photo path
            $customer = $this->customer->create($customerData);

            return $customer;
        });
    }

    /**
     * Update an existing customer.
     */
    public function updateCustomer($id, array $newDetails)
    {
        $customer = $this->getCustomerById($id);

        return DB::transaction(function () use ($customer, $newDetails) {
            // Handle password update
            if (!empty($newDetails['password'])) {
                $newDetails['password'] = Hash::make($newDetails['password']);
            } else {
                unset($newDetails['password']);
            }

            // Handle profile photo upload if it exists
            if (isset($newDetails['profile_photo']) && $newDetails['profile_photo']) {
                // Delete old profile photo if exists
                if ($customer->profile_photo_path) {
                    Storage::disk('public')->delete($customer->profile_photo_path);
                }

                $filePath = $newDetails['profile_photo']->store(self::PROFILE_PHOTO_PATH, 'public');
                $newDetails['profile_photo_path'] = $filePath;
                unset($newDetails['profile_photo']);
            }

            // Handle delete photo request if present
            if (isset($newDetails['delete_photo']) && $newDetails['delete_photo'] == 1) {
                // Delete old profile photo if exists
                if ($customer->profile_photo_path) {
                    Storage::disk('public')->delete($customer->profile_photo_path);
                }
                $newDetails['profile_photo_path'] = null;
                unset($newDetails['delete_photo']);
            }

            // Update customer details
            $customer->update($newDetails);

            return $customer->refresh();
        });
    }

    /**
     * Delete a customer.
     */
    public function deleteCustomer($id)
    {
        return DB::transaction(function () use ($id) {
            $customer = $this->getCustomerById($id);

            // Delete profile photo if exists
            if ($customer->profile_photo_path) {
                Storage::disk('public')->delete($customer->profile_photo_path);
            }

            return $customer->delete();
        });
    }

    /**
     * Toggle a customer's active status.
     */
    public function toggleCustomerStatus($id, bool $status)
    {
        $customer = $this->getCustomerById($id);
        $customer->is_active = $status;
        $customer->save();
        return $customer;
    }

    /**
     * Get active customers.
     */
    public function getActiveCustomers()
    {
        return $this->customer->where('is_active', true)->orderBy('name')->get();
    }
}
