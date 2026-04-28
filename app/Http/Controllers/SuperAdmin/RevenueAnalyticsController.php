<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\RevenueAnalyticsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RevenueAnalyticsController extends Controller
{
    public function __construct(protected RevenueAnalyticsService $revenue)
    {
        // CRITICAL: only staff with explicit permission see revenue numbers.
        // Default roles: super-admin, finance. Support / clinical-admin do NOT.
        $this->middleware('can:analytics.revenue');
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->window($request);

        return view('superadmin.analytics.revenue', [
            'summary' => $this->revenue->summary($from, $to),
            'daily' => $this->revenue->dailyRevenue($from, $to),
            'topProducts' => $this->revenue->revenueByProduct($from, $to),
            'last12Months' => $this->revenue->last12Months(),
            'paymentBreakdown' => $this->revenue->paymentStatusBreakdown($from, $to),
            'from' => $from,
            'to' => $to,
        ]);
    }

    protected function window(Request $request): array
    {
        $from = $request->filled('from')
            ? Carbon::parse($request->input('from'))->startOfDay()
            : now()->subDays(30)->startOfDay();

        $to = $request->filled('to')
            ? Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfDay();

        return [$from, $to];
    }
}
