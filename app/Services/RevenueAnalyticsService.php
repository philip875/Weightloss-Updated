<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\RefundRequest;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * KPI aggregation for the finance / super-admin revenue dashboard.
 *
 * Revenue = sum of paid original payments minus refunds actually disbursed
 * (approved + processed). Pending / cancelled payments are excluded so the
 * number matches what's actually hit the bank.
 *
 * All queries accept a date range. Heavy queries are simple aggregates —
 * no caching applied here because the dashboard is rarely hit and staleness
 * would be worse than 300ms. Add Redis caching if that changes.
 */
class RevenueAnalyticsService
{
    /**
     * Top-line metrics for a given window.
     */
    public function summary(Carbon $from, Carbon $to): array
    {
        $paid = Payment::query()
            ->where('status', 'paid')
            ->where('amount', '>', 0)
            ->whereIn('payment_type', ['original', null, 'amendment_additional'])
            ->whereBetween('created_at', [$from, $to])
            ->sum('amount');

        $refunded = RefundRequest::query()
            ->whereIn('status', ['approved', 'processed'])
            ->whereBetween('created_at', [$from, $to])
            ->sum('refund_amount');

        $orderCount = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $paidOrderCount = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->whereHas('allPayments', fn ($q) =>
                $q->where('status', 'paid')->whereIn('payment_type', ['original', null])
            )
            ->count();

        $rejectedOrders = Order::query()
            ->whereBetween('created_at', [$from, $to])
            ->where('status', 'rejected')
            ->count();

        $adminFeesRetained = RefundRequest::query()
            ->whereIn('status', ['approved', 'processed'])
            ->whereBetween('created_at', [$from, $to])
            ->where('reason', 'like', '%Admin fee retained%')
            ->count() * (float) config('refunds.admin_fee_gbp', 10.00);

        $grossRevenue = (float) $paid;
        $netRevenue = (float) ($paid - $refunded);
        $avgOrderValue = $paidOrderCount > 0 ? round($netRevenue / $paidOrderCount, 2) : 0;

        return [
            'window_from' => $from->toDateString(),
            'window_to' => $to->toDateString(),
            'gross_revenue' => round($grossRevenue, 2),
            'refunded' => round((float) $refunded, 2),
            'admin_fees_retained' => round($adminFeesRetained, 2),
            'net_revenue' => round($netRevenue, 2),
            'order_count' => $orderCount,
            'paid_order_count' => $paidOrderCount,
            'rejected_order_count' => $rejectedOrders,
            'avg_order_value' => $avgOrderValue,
            'rejection_rate_pct' => $orderCount > 0
                ? round(($rejectedOrders / $orderCount) * 100, 1)
                : 0,
        ];
    }

    /**
     * Revenue per day within the window — for the line chart.
     */
    public function dailyRevenue(Carbon $from, Carbon $to): Collection
    {
        return Payment::query()
            ->select(
                DB::raw('DATE(created_at) as day'),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'paid')
            ->where('amount', '>', 0)
            ->whereIn('payment_type', ['original', null, 'amendment_additional'])
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->map(fn ($row) => [
                'day' => $row->day,
                'total' => round((float) $row->total, 2),
            ]);
    }

    /**
     * Revenue per product within the window.
     */
    public function revenueByProduct(Carbon $from, Carbon $to, int $limit = 10): Collection
    {
        return DB::table('order_items')
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.price * order_items.quantity) as revenue'),
                DB::raw('SUM(order_items.quantity) as units_sold')
            )
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('order_items.created_at', [$from, $to])
            ->whereIn('orders.status', ['approved', 'prescribed', 'shipped', 'delivered', 'amended'])
            ->groupBy('order_items.product_name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get()
            ->map(fn ($r) => [
                'product' => $r->product_name,
                'revenue' => round((float) $r->revenue, 2),
                'units_sold' => (int) $r->units_sold,
            ]);
    }

    /**
     * Monthly totals for the last 12 months — always, regardless of window
     * selector, so the YoY chart is comparable.
     */
    public function last12Months(): Collection
    {
        $start = now()->subMonths(11)->startOfMonth();

        return Payment::query()
            ->select(
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('SUM(amount) as total')
            )
            ->where('status', 'paid')
            ->where('amount', '>', 0)
            ->whereIn('payment_type', ['original', null, 'amendment_additional'])
            ->where('created_at', '>=', $start)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(fn ($r) => [
                'month' => $r->month,
                'total' => round((float) $r->total, 2),
            ]);
    }

    /**
     * Breakdown of payments by status — gives finance a sense of how much
     * money is in flight (pending) vs settled (paid) vs returned (refund).
     */
    public function paymentStatusBreakdown(Carbon $from, Carbon $to): array
    {
        $rows = Payment::query()
            ->select('status', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('status')
            ->get();

        $total = $rows->sum('total');
        return $rows->map(fn ($r) => [
            'status' => $r->status,
            'total' => round((float) $r->total, 2),
            'count' => (int) $r->count,
            'pct' => $total > 0 ? round(($r->total / $total) * 100, 1) : 0,
        ])->toArray();
    }
}
