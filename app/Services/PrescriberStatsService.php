<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\InfoRequest;
use App\Models\Order;
use App\Models\OrderAuditLog;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * KPI computation for prescribers.
 *
 * Everything keys off order_audit_logs so we get an accurate count of
 * actions regardless of which controller performed them. Counts are scoped
 * by doctor (actor_type=doctor, actor_id=doctor->id) within a date range.
 *
 * Metrics:
 *   rx_issued            — count of status:prescribed transitions
 *   rejected             — count of status:rejected transitions
 *   amendments           — count of 'amended' action rows
 *   info_requests_raised — InfoRequest rows created by the doctor
 *   approved             — count of status:approved transitions
 *   avg_approve_to_rx_s  — mean seconds between approved and prescribed
 *                          for orders this doctor handled end-to-end in
 *                          the window
 *   open_queue_now       — live count of assigned orders still open
 */
class PrescriberStatsService
{
    public function forDoctor(Doctor $doctor, ?Carbon $from = null, ?Carbon $to = null): array
    {
        [$from, $to] = $this->normaliseRange($from, $to);

        $base = OrderAuditLog::query()
            ->where('actor_type', 'doctor')
            ->where('actor_id', $doctor->id)
            ->whereBetween('created_at', [$from, $to]);

        $actionCount = function (string $action) use ($base) {
            return (clone $base)->where('action', $action)->count();
        };

        $rxIssued   = $actionCount('status:prescribed');
        $rejected   = $actionCount('status:rejected');
        $approved   = $actionCount('status:approved');
        $amendments = $actionCount('amended');

        $infoRequests = InfoRequest::query()
            ->where('doctor_id', $doctor->id)
            ->whereBetween('created_at', [$from, $to])
            ->count();

        $avgApproveToRxSeconds = $this->avgApproveToPrescribeSeconds($doctor, $from, $to);

        $openQueueNow = Order::where('doctor_id', $doctor->id)
            ->whereIn('status', ['pending', 'awaiting_customer_info', 'approved'])
            ->count();

        return [
            'doctor_id'               => $doctor->id,
            'doctor_name'             => $doctor->name,
            'rx_issued'               => $rxIssued,
            'approved'                => $approved,
            'rejected'                => $rejected,
            'amendments'              => $amendments,
            'info_requests_raised'    => $infoRequests,
            'avg_approve_to_rx_sec'   => $avgApproveToRxSeconds,
            'avg_approve_to_rx_hr'    => $avgApproveToRxSeconds !== null
                ? round($avgApproveToRxSeconds / 3600, 2)
                : null,
            'open_queue_now'          => $openQueueNow,
            'approval_rate_pct'       => $this->percentage($approved, $approved + $rejected),
            'rejection_rate_pct'      => $this->percentage($rejected, $approved + $rejected),
            'window_from'             => $from->toDateTimeString(),
            'window_to'               => $to->toDateTimeString(),
        ];
    }

    /**
     * Rollup for every active doctor in the given window.
     */
    public function forAllDoctors(?Carbon $from = null, ?Carbon $to = null): Collection
    {
        return Doctor::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn(Doctor $d) => $this->forDoctor($d, $from, $to));
    }

    /**
     * Compute per-doctor average time between their most recent 'approved'
     * and matching 'prescribed' audit rows on the same order, scoped to the
     * window. Simple approximation — pairs by order_id, ignores amendments.
     */
    protected function avgApproveToPrescribeSeconds(Doctor $doctor, Carbon $from, Carbon $to): ?float
    {
        $rows = OrderAuditLog::query()
            ->select('order_id', 'action', 'created_at')
            ->where('actor_type', 'doctor')
            ->where('actor_id', $doctor->id)
            ->whereIn('action', ['status:approved', 'status:prescribed'])
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('order_id')
            ->orderBy('created_at')
            ->get()
            ->groupBy('order_id');

        $deltas = [];
        foreach ($rows as $orderRows) {
            $approved = $orderRows->firstWhere('action', 'status:approved');
            $prescribed = $orderRows->firstWhere('action', 'status:prescribed');
            if ($approved && $prescribed) {
                $deltas[] = $prescribed->created_at->diffInSeconds($approved->created_at);
            }
        }

        if (empty($deltas)) {
            return null;
        }

        return round(array_sum($deltas) / count($deltas), 1);
    }

    protected function percentage(int $part, int $whole): ?float
    {
        if ($whole <= 0) {
            return null;
        }
        return round(($part / $whole) * 100, 1);
    }

    protected function normaliseRange(?Carbon $from, ?Carbon $to): array
    {
        $to = $to ?: now();
        $from = $from ?: $to->copy()->subDays(30);
        return [$from, $to];
    }
}
