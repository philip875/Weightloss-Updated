<?php

namespace App\Http\Controllers\Dispensary;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function index()
    {
         $pendingCount = $this->orderRepository->getOrdersByStatus('pending')->count();
        $approvedCount = $this->orderRepository->getOrdersByStatus('approved')->count();
        $shippedCount = $this->orderRepository->getOrdersByStatus('shipped')->count();
        $deliveredCount = $this->orderRepository->getOrdersByStatus('delivered')->count();
        $totalOrders = $approvedCount + $shippedCount;
        $recentOrders = $this->orderRepository->getdispenaryDashboard(['per_page' => 10]);
        // dd($recentOrders);
        return view('dispensaries.dashboard', compact(
            'pendingCount',
            'approvedCount',
            'shippedCount',
            'deliveredCount',
            'totalOrders',
            'recentOrders'
        ));
    }
}