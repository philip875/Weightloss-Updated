<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\PrescriberStatsService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Clinical analytics — prescriber performance.
 *
 * Phase 2 change: now permission-gated by 'analytics.clinical'. Most roles
 * (super-admin, admin, finance, support, clinical-admin) have this — the
 * only staff category that explicitly doesn't is whichever ones you create
 * that are meant to be customer-facing only.
 *
 * No revenue figures in this view — those live in RevenueAnalyticsController
 * behind the separate 'analytics.revenue' permission.
 */
class PrescriberAnalyticsController extends Controller
{
    public function __construct(protected PrescriberStatsService $stats)
    {
        // ★ Phase 2: gate by clinical analytics permission.
        $this->middleware('can:analytics.clinical');
    }

    public function index(Request $request)
    {
        $from = $this->parseDate($request->input('from')) ?? now()->subDays(30)->startOfDay();
        $to = $this->parseDate($request->input('to')) ?? now()->endOfDay();

        $rows = $this->stats->forAllDoctors($from, $to);

        $totals = [
            'rx_issued' => $rows->sum('rx_issued'),
            'approved' => $rows->sum('approved'),
            'rejected' => $rows->sum('rejected'),
            'amendments' => $rows->sum('amendments'),
            'info_reqs' => $rows->sum('info_requests_raised'),
        ];

        return view('superadmin.prescribers.analytics', [
            'rows' => $rows,
            'totals' => $totals,
            'from' => $from,
            'to' => $to,
            // Hint to the Blade view to hide revenue columns if a finance-free
            // user lands here. Defensive — the data layer doesn't return them.
            'can_see_revenue' => auth('super_admin')->user()?->can('analytics.revenue') ?? false,
        ]);
    }

    protected function parseDate(?string $value): ?Carbon
    {
        if (!$value) return null;
        try {
            return Carbon::parse($value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
