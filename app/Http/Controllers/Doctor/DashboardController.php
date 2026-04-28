<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Services\PrescriberStatsService;
use Illuminate\Support\Facades\Auth;
class DashboardController extends Controller
{
    protected $orderRepository;
    protected PrescriberStatsService $stats;

    public function __construct(OrderRepositoryInterface $orderRepository, PrescriberStatsService $stats)
    {
        $this->orderRepository = $orderRepository;
        $this->stats = $stats;
    }

    public function index(Request $request)
    {
        $pendingCount = $this->orderRepository->getOrdersByStatus('pending')->count();
        $approvedCount = $this->orderRepository->getOrdersByStatus('approved')->count();
        $rejectedCount = $this->orderRepository->getOrdersByStatus('rejected')->count();
        $deliveredCount = $this->orderRepository->getOrdersByStatus('delivered')->count();

        $user = auth()->user();
        $filters = $this->buildFilters($request);
        // dd($filters);
    $orders = $this->orderRepository->getdcAllOrders($filters);
    $totalOrders = $pendingCount+$approvedCount+$rejectedCount;

        $myStats30d = $user instanceof \App\Models\Doctor
            ? $this->stats->forDoctor($user, now()->subDays(30), now())
            : null;

// dd($orders->total());
        return view('doctor.dashboard', compact(
            'orders',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'deliveredCount',
            'totalOrders',
            'myStats30d'
        ));
    }
    private function buildFilters(Request $request)
    {
        $filters = [];
         // Always filter to these specific statuses
        $filters['status'] = ['pending', 'approved','rejected'];

        if ($request->has('date_from')) {
            $filters['date_from'] = $request->date_from;
        }

        if ($request->has('date_to')) {
            $filters['date_to'] = $request->date_to;
        }

        if ($request->has('sort_by')) {
            $filters['sort_by'] = $request->sort_by;
            $filters['sort_direction'] = $request->sort_direction ?? 'desc';
        }

        if ($request->has('per_page')) {
            $filters['per_page'] = $request->per_page;
        }

        return $filters;
    }

}