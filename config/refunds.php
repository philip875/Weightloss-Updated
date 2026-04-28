<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin fee retained on customer-cancel and prescriber-reject refunds.
    | Amendment refunds are NOT charged this fee — the patient is owed the
    | full difference.
    |--------------------------------------------------------------------------
    */
    'admin_fee_gbp' => (float) env('REFUND_ADMIN_FEE_GBP', 10.00),

    /*
    |--------------------------------------------------------------------------
    | Auto-approve amendment refunds the moment they're created.
    | Cancellation + rejection refunds still require manual approval via
    | SuperAdmin\RefundController::approve.
    |--------------------------------------------------------------------------
    */
    'auto_approve_amendments' => (bool) env('REFUND_AUTO_APPROVE_AMENDMENTS', true),
];
