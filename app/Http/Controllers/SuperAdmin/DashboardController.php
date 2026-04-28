<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function index(Request $request)
    {
        try {
            $user = auth()->user();
            $orders = $this->orderRepository->getAllOrders([
                'per_page' => 5,
                'sort_by' => 'created_at',
                'sort_direction' => 'desc',
            ]);

            // Cache order counts for 5 minutes
            $orderCounts = Cache::remember('dashboard_order_counts', 300, function () {
                return [
                    'pending' => $this->orderRepository->getOrdersByStatus('pending')->count(),
                    'approved' => $this->orderRepository->getOrdersByStatus('approved')->count(),
                    'shipped' => $this->orderRepository->getOrdersByStatus('shipped')->count(),
                    'delivered' => $this->orderRepository->getOrdersByStatus('delivered')->count(),
                    'rejected' => $this->orderRepository->getOrdersByStatus('rejected')->count(),
                ];
            });
            $pendingCount = $orderCounts['pending'];
            $approvedCount = $orderCounts['approved'];
            $shippedCount = $orderCounts['shipped'];
            $deliveredCount = $orderCounts['delivered'];
            $rejectedCount = $orderCounts['rejected'];
            $totalOrders = $orders->total();
            $recentOrders = $this->orderRepository->getAllOrders(['per_page' => 10]);
            // Get sales chart data
            $salesChartData = $this->getSalesData();
            // Get sales analytics data
            $salesAnalyticsData = $this->getSalesAnalyticsData();
            // dd($salesAnalyticsData);
             return view('superadmin.dashboards', compact(
                'pendingCount',
                'approvedCount',
                'shippedCount',
                'deliveredCount',
                'totalOrders',
                'recentOrders',
                'rejectedCount',
                'orders',
                'salesChartData',
                'salesAnalyticsData'
            ));
        } catch (\Exception $e) {
            \Log::error('Dashboard Error: ' . $e->getMessage());

            // Return with empty data on error
            return view('superadmin.dashboards', [
                'pendingCount' => 0,
                'approvedCount' => 0,
                'shippedCount' => 0,
                'deliveredCount' => 0,
                'totalOrders' => 0,
                'recentOrders' => collect(),
                'orders' => collect(),
                'salesChartData' => ['months' => [], 'salesData' => [], 'returningCustomerData' => []],
                'salesAnalyticsData' => $this->getEmptyAnalyticsData()
            ])->with('error', 'Dashboard data could not be loaded. Please try refreshing the page.');
        }
    }

    /**
     * Get sales analytics data for the new chart.
     */
    protected function getSalesAnalyticsData()
    {
        return Cache::remember('sales_analytics_data', 600, function () {
            return [
                'week' => $this->getAnalyticsForPeriod('week'),
                'month' => $this->getAnalyticsForPeriod('month'),
                '3months' => $this->getAnalyticsForPeriod('3months'),
                'all' => $this->getAnalyticsForPeriod('all')
            ];
        });
    }

    /**
     * Get analytics data for a specific period.
     */
    protected function getAnalyticsForPeriod($period)
    {
        try {
            $startDate = $this->getStartDateForPeriod($period);
            $endDate = Carbon::now();

            // Generate date labels based on period
            $labels = $this->generateLabelsForPeriod($period, $startDate, $endDate);

            // Initialize data arrays
            $salesData = [];
            $orderData = [];

            // Use more efficient batch query for better performance
            if ($period === 'all') {
                // For all-time data, group by month
                $results = DB::table('orders')
                    ->select(
                        DB::raw('DATE_FORMAT(created_at, "%Y-%m") as period'),
                        DB::raw('SUM(total) as total_sales'),
                        DB::raw('COUNT(*) as order_count')
                    )
                    ->where('created_at', '>=', $startDate)
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get()
                    ->keyBy('period');

                foreach ($labels as $label) {
                    $period_key = Carbon::createFromFormat('M Y', $label)->format('Y-m');
                    $result = $results->get($period_key);

                    $salesData[] = $result ? round($result->total_sales, 2) : 0;
                    $orderData[] = $result ? $result->order_count : 0;
                }
            } else {
                // For daily data
                $results = DB::table('orders')
                    ->select(
                        DB::raw('DATE(created_at) as order_date'),
                        DB::raw('SUM(total) as total_sales'),
                        DB::raw('COUNT(*) as order_count')
                    )
                    ->where('created_at', '>=', $startDate)
                    ->where('created_at', '<=', $endDate)
                    ->groupBy('order_date')
                    ->get()
                    ->keyBy('order_date');

                foreach ($labels as $label) {
                    $date = $this->parseLabel($label, $period)->format('Y-m-d');
                    $result = $results->get($date);

                    $salesData[] = $result ? round($result->total_sales, 2) : 0;
                    $orderData[] = $result ? $result->order_count : 0;
                }
            }

            // Calculate metrics
            $totalSales = array_sum($salesData);
            $totalOrders = array_sum($orderData);
            $averageDaily = count($salesData) > 0 ? round($totalSales / count($salesData), 2) : 0;
            $peakSales = count($salesData) > 0 ? max($salesData) : 0;

            // Calculate growth (compare with previous period)
            $previousPeriodSales = $this->getPreviousPeriodSales($period);
            $growth = $previousPeriodSales > 0 ?
                round((($totalSales - $previousPeriodSales) / $previousPeriodSales) * 100, 2) : 0;

            return [
                'labels' => $labels,
                'salesData' => $salesData,
                'orderData' => $orderData,
                'metrics' => [
                    'totalSales' => $totalSales,
                    'averageDaily' => $averageDaily,
                    'peakSales' => $peakSales,
                    'growth' => $growth,
                    'totalOrders' => $totalOrders
                ]
            ];
        } catch (\Exception $e) {
            \Log::error('Analytics Period Error: ' . $e->getMessage());
            return $this->getEmptyPeriodData();
        }
    }

    /**
     * Get start date for different periods.
     */
    protected function getStartDateForPeriod($period)
    {
        switch ($period) {
            case 'week':
                return Carbon::now()->subDays(7);
            case 'month':
                return Carbon::now()->subDays(30);
            case '3months':
                return Carbon::now()->subDays(90);
            case 'all':
                $firstOrder = DB::table('orders')->min('created_at');
                return $firstOrder ? Carbon::parse($firstOrder) : Carbon::now()->subYear();
            default:
                return Carbon::now()->subDays(30);
        }
    }

    /**
     * Generate labels for different periods.
     */
    protected function generateLabelsForPeriod($period, $startDate, $endDate)
    {
        $labels = [];
        $current = $startDate->copy();

        switch ($period) {
            case 'week':
            case 'month':
            case '3months':
                while ($current <= $endDate) {
                    $labels[] = $current->format('j M');
                    $current->addDay();
                }
                break;
            case 'all':
                // For all time, use monthly labels
                $current = $current->startOfMonth();
                while ($current <= $endDate) {
                    $labels[] = $current->format('M Y');
                    $current->addMonth();
                }
                break;
        }

        return $labels;
    }

    /**
     * Parse label to get date object.
     */
    protected function parseLabel($label, $period)
    {
        try {
            if ($period === 'all') {
                // For monthly labels like "Jan 2024"
                return Carbon::createFromFormat('M Y', $label)->startOfMonth();
            } else {
                // For daily labels like "1 May"
                $year = Carbon::now()->year;
                $date = Carbon::createFromFormat('j M Y', $label . ' ' . $year);

                // Handle year boundary for daily labels
                if ($date > Carbon::now()) {
                    $date->subYear();
                }

                return $date;
            }
        } catch (\Exception $e) {
            \Log::error('Date parsing error for label: ' . $label);
            return Carbon::now();
        }
    }

    /**
     * Get previous period sales for growth calculation.
     */
    protected function getPreviousPeriodSales($period)
    {
        try {
            $daysBack = match($period) {
                'week' => 14,
                'month' => 60,
                '3months' => 180,
                'all' => 0
            };

            if ($daysBack === 0) return 0;

            $previousStart = Carbon::now()->subDays($daysBack);
            $previousEnd = Carbon::now()->subDays($daysBack / 2);

            return DB::table('orders')
                ->whereBetween('created_at', [$previousStart, $previousEnd])
                ->sum('total') ?: 0;
        } catch (\Exception $e) {
            \Log::error('Previous period sales calculation error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * AJAX endpoint for getting analytics data by period.
     */
    public function getAnalyticsData(Request $request)
    {
        try {
            $period = $request->get('period', 'month');

            // Validate period
            if (!in_array($period, ['week', 'month', '3months', 'all'])) {
                return response()->json(['error' => 'Invalid period'], 400);
            }

            // Try to get from cache first, if not available, calculate fresh
            $cacheKey = "analytics_data_{$period}";
            $data = Cache::remember($cacheKey, 300, function () use ($period) {
                return $this->getAnalyticsForPeriod($period);
            });

            return response()->json($data);
        } catch (\Exception $e) {
            \Log::error('Analytics AJAX Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load analytics data'], 500);
        }
    }

    /**
     * Get empty analytics data structure for error cases.
     */
    protected function getEmptyAnalyticsData()
    {
        $emptyPeriod = $this->getEmptyPeriodData();
        return [
            'week' => $emptyPeriod,
            'month' => $emptyPeriod,
            '3months' => $emptyPeriod,
            'all' => $emptyPeriod
        ];
    }

    /**
     * Get empty period data structure.
     */
    protected function getEmptyPeriodData()
    {
        return [
            'labels' => [],
            'salesData' => [],
            'orderData' => [],
            'metrics' => [
                'totalSales' => 0,
                'averageDaily' => 0,
                'peakSales' => 0,
                'growth' => 0,
                'totalOrders' => 0
            ]
        ];
    }

    /**
     * Get sales data for the existing chart.
     */
    protected function getSalesData()
    {
        return Cache::remember('monthly_sales_data', 600, function () {
            try {
                // Get the last 12 months of data
                $months = [];
                $salesData = [];
                $returningCustomerData = [];

                for ($i = 11; $i >= 0; $i--) {
                    $date = Carbon::now()->subMonths($i);
                    $months[] = $date->format('F');

                    // Get sales amount for the month
                    $monthlySales = DB::table('orders')
                        ->whereMonth('created_at', $date->month)
                        ->whereYear('created_at', $date->year)
                        ->sum('total') ?: 0;

                    $salesData[] = $monthlySales;

                    // Get returning customer orders (customers who ordered more than once)
                    $returningCustomers = DB::table('orders')
                        ->select('user_id', DB::raw('COUNT(*) as order_count'))
                        ->whereMonth('created_at', $date->month)
                        ->whereYear('created_at', $date->year)
                        ->groupBy('user_id')
                        ->having('order_count', '>', 1)
                        ->count();

                    $returningCustomerData[] = $returningCustomers;
                }

                return [
                    'months' => $months,
                    'salesData' => $salesData,
                    'returningCustomerData' => $returningCustomerData
                ];
            } catch (\Exception $e) {
                \Log::error('Monthly sales data error: ' . $e->getMessage());
                return [
                    'months' => [],
                    'salesData' => [],
                    'returningCustomerData' => []
                ];
            }
        });
    }

    /**
     * Clear dashboard cache (useful for Super Admin actions).
     */
    public function clearCache()
    {
        Cache::forget('dashboard_order_counts');
        Cache::forget('sales_analytics_data');
        Cache::forget('monthly_sales_data');

        // Clear individual period caches
        foreach (['week', 'month', '3months', 'all'] as $period) {
            Cache::forget("analytics_data_{$period}");
        }

        return response()->json(['success' => true, 'message' => 'Dashboard cache cleared']);
    }
}