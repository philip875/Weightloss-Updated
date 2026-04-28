<?php

namespace App\Services;

/**
 * Single source of truth for how refund amounts are calculated.
 *
 * Reason drives whether the admin fee applies:
 *   - customer_cancel:  admin fee retained
 *   - doctor_reject:    admin fee retained
 *   - amendment:        full difference, no fee
 *   - other:            full amount, no fee (safe default)
 *
 * The fee is never more than the original amount — if the patient paid
 * less than the fee, we simply refund zero rather than try to take money
 * the customer doesn't owe.
 */
class RefundCalculator
{
    public const REASON_CUSTOMER_CANCEL = 'customer_cancel';
    public const REASON_DOCTOR_REJECT   = 'doctor_reject';
    public const REASON_AMENDMENT       = 'amendment';
    public const REASON_OTHER           = 'other';

    public function compute(float $originalAmount, string $reason): array
    {
        $originalAmount = max(0.0, round($originalAmount, 2));

        $feeApplies = in_array($reason, [self::REASON_CUSTOMER_CANCEL, self::REASON_DOCTOR_REJECT], true);
        $fee = $feeApplies ? (float) config('refunds.admin_fee_gbp', 10.00) : 0.0;
        $fee = min($fee, $originalAmount);

        $refund = round($originalAmount - $fee, 2);

        return [
            'original_amount' => $originalAmount,
            'admin_fee'       => round($fee, 2),
            'refund_amount'   => $refund,
            'reason'          => $reason,
        ];
    }
}
