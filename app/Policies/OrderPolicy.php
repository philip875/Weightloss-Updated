<?php
namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Dispensary;
use App\Models\SuperAdmin;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any orders.
     */
    public function viewAny($user)
    {
        // Super admins can view all orders
        if ($user instanceof SuperAdmin) {
            return true;
        }
        
        // Doctors and dispensaries can view their own orders
        return $user instanceof Doctor || $user instanceof Dispensary || $user instanceof User;
    }

    /**
     * Determine whether the user can view the order.
     */
    public function view($user, Order $order)
    {
        // Super admins can view any order
        if ($user instanceof SuperAdmin) {
            return true;
        }
        
        // Customers can view their own orders
        if ($user instanceof User) {
            return $order->user_id === $user->id;
        }
        
        // Doctors can view orders they created
        if ($user instanceof Doctor) {
            return $order->doctor_id === $user->id;
        }
        
        // Dispensaries can view orders assigned to them
        if ($user instanceof Dispensary) {
            return $order->dispensary_id === $user->id;
        }
        
        return false;
    }

    /**
     * Determine whether the user can create orders.
     */
    public function create($user)
    {
        // Only doctors can create orders
        return $user instanceof Doctor;
    }

    /**
     * Determine whether the user can update the order.
     */
    public function update($user, Order $order)
    {
        // Super admins can update any order
        if ($user instanceof SuperAdmin) {
            return true;
        }
        
        // Doctors can update orders they created and that aren't shipped or delivered
        if ($user instanceof Doctor) {
            return $order->doctor_id === $user->id && 
                   !in_array($order->status, ['shipped', 'delivered', 'cancelled', 'refunded']);
        }
        
        // Dispensaries can update orders assigned to them that aren't delivered yet
        if ($user instanceof Dispensary) {
            return $order->dispensary_id === $user->id && 
                   !in_array($order->status, ['delivered', 'cancelled', 'refunded']);
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the order.
     */
    public function delete($user, Order $order)
    {
        // Super admins can delete any order
        if ($user instanceof SuperAdmin) {
            return true;
        }
        
        // Doctors can only delete orders they created that are still pending
        if ($user instanceof Doctor) {
            return $order->doctor_id === $user->id && $order->status === 'pending';
        }
        
        return false;
    }

    /**
     * Determine whether the user can update the order status.
     */
    public function updateStatus($user, Order $order)
    {
        // Super admins can update any order status
        if ($user instanceof SuperAdmin) {
            return true;
        }
        
        // Doctors can update status for their orders that aren't shipped or delivered
        if ($user instanceof Doctor) {
            return $order->doctor_id === $user->id && 
                   !in_array($order->status, ['shipped', 'delivered', 'cancelled', 'refunded']);
        }
        
        // Dispensaries can update status for orders assigned to them
        if ($user instanceof Dispensary) {
            return $order->dispensary_id === $user->id && 
                   !in_array($order->status, ['cancelled', 'refunded']);
        }
        
        return false;
    }

    /**
     * Determine whether the user can mark the order as shipped.
     */
    public function ship($user, Order $order)
    {
        // Only dispensaries assigned to the order can mark it as shipped
        // and only if it's in processing or packed status
        if ($user instanceof Dispensary) {
            return $order->dispensary_id === $user->id && 
                   in_array($order->status, ['processing', 'packed']);
        }
        
        return false;
    }

    /**
     * Determine whether the user can mark the order as delivered.
     */
    public function deliver($user, Order $order)
    {
        // Only dispensaries assigned to the order can mark it as delivered
        // and only if it's already shipped
        if ($user instanceof Dispensary) {
            return $order->dispensary_id === $user->id && $order->status === 'shipped';
        }
        
        return false;
    }
}