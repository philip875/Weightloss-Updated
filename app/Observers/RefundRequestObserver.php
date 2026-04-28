<?php

namespace App\Observers;

use App\Models\OrderAuditLog;
use App\Models\RefundRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Auto-approves refunds that carry a prescriber audit trail:
 *   - Amendment refunds (dose changed down)
 *   - Partial approval refunds (some items rejected)
 *
 * Cancellation + doctor-rejection refunds still go through manual approval
 * in SuperAdmin\RefundController — those are higher-risk and a super-admin
 * should eyeball them.
 *
 * Phase 4 change: added "Partial approval" to the allow-list.
 */
class RefundRequestObserver
{
    /** Phrase prefixes on `reason` that mark a refund as safe to auto-approve. */
    protected const AUTO_APPROVE_PREFIXES = [
        'Amendment',
        'Partial approval',
    ];

    public function created(RefundRequest $refund): void
    {
        if (!config('refunds.auto_approve_amendments', true)) {
            return;
        }
        if (!$this->matchesAllowList($refund->reason ?? '')) {
            return;
        }
        if ($refund->status !== 'pending') {
            return;
        }

        try {
            $refund->forceFill([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => null, // auto
            ])->save();

            OrderAuditLog::record(
                $refund->order_id,
                'refund.auto_approved',
                null, null,
                [
                    'refund_request_id' => $refund->id,
                    'amount' => $refund->refund_amount,
                    'reason' => $refund->reason,
                ]
            );

            Log::info('auto-approved refund', [
                'refund_request_id' => $refund->id,
                'amount' => $refund->refund_amount,
                'reason' => $refund->reason,
            ]);
        } catch (\Throwable $e) {
            Log::error('auto-approve failed', [
                'refund_request_id' => $refund->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    protected function matchesAllowList(string $reason): bool
    {
        foreach (self::AUTO_APPROVE_PREFIXES as $prefix) {
            if (Str::startsWith($reason, $prefix)) return true;
        }
        return false;
    }
}
