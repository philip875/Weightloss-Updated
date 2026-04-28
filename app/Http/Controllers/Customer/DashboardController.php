<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\CustomerNote;
use App\Models\InfoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::guard('web')->id();
        $user = Auth::user();

        // Get all orders for the authenticated user
        $orders = Order::with('payment')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Order statistics
        $totalOrders = Order::where('user_id', $userId)->count();
        $approvedCount = Order::where('user_id', $userId)->where('status', 'approved')->count();
        $pendingCount = Order::where('user_id', $userId)->where('status', 'pending')->count();
        $rejectedCount = Order::where('user_id', $userId)->where('status', 'rejected')->count();

        // Financial Summary Data
        $financialData = $this->getFinancialSummary($userId);

        // Recent Orders for Purchase History
        $recentOrders = Order::with(['items.product'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Internal Notes
        $internalNotes = CustomerNote::where('customer_id', $userId)
            ->with('createdBy')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Account Information Data
        $accountData = $this->getAccountInformation($user);

        // Open info requests from prescribers — surfaced as a banner so the
        // customer can't miss them and unblock their order.
        $openInfoRequests = InfoRequest::query()
            ->whereHas('order', fn($q) => $q->where('user_id', $userId))
            ->where('status', InfoRequest::STATUS_OPEN)
            ->with(['order', 'doctor'])
            ->orderBy('created_at')
            ->get();

        return view('customer.dashboard', compact(
            'orders',
            'totalOrders',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'financialData',
            'recentOrders',
            'internalNotes',
            'accountData',
            'openInfoRequests'
        ));
    }

    private function getFinancialSummary($userId)
    {
        $orders = Order::where('user_id', $userId)->where('status', '!=', 'cancelled');

        $totalSpent = $orders->sum('total') ?? 0;
        $totalOrders = $orders->count();
        $averageOrderValue = $totalOrders > 0 ? $totalSpent / $totalOrders : 0;

        // Calculate savings from discounts
        $totalSavings = $orders->sum('discount') ?? 0;

        // Pending payments
        $pendingPayments = Order::where('user_id', $userId)
            ->whereHas('payment', function($query) {
                $query->where('status', 'pending');
            })
            ->sum('total') ?? 0;

        // Mock loyalty points and credit balance (you can replace with actual logic)
        $loyaltyPoints = $totalSpent * 10; // 10 points per £1 spent
        $creditBalance = 50.00; // Mock credit balance

        return [
            'totalSpent' => $totalSpent,
            'averageOrderValue' => $averageOrderValue,
            'totalSavings' => $totalSavings,
            'pendingPayments' => $pendingPayments,
            'loyaltyPoints' => (int)$loyaltyPoints,
            'creditBalance' => $creditBalance
        ];
    }

    private function getAccountInformation($user)
    {
        return [
            'status' => $user->status ?? 'Active',
            'accountType' => $user->account_type ?? 'Premium Member',
            'twoFactorEnabled' => $user->two_factor_secret ? 'Enabled' : 'Disabled',
            'subscriptionPlan' => $user->subscription_plan ?? 'Basic Plan',
            'lastLogin' => $user->last_login_at ?? now()
        ];
    }

    public function addNote(Request $request)
    {
        $request->validate([
            'note' => 'required|string|max:1000'
        ]);

        $userId = Auth::id();

        CustomerNote::create([
            'customer_id' => $userId,
            'content' => $request->note,
            'created_by' => $userId,
            'note_type' => 'customer_added'
        ]);

        return redirect()->back()->with('success', 'Note added successfully!');
    }
}
