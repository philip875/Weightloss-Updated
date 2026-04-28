<?php

namespace App\Observers;

use App\Models\Prescription;
use App\Services\ReorderReminderSchedulingService;
use Illuminate\Support\Facades\Log;

/**
 * Automatically manages reorder reminders around prescription lifecycle.
 *
 *   on create → spawn reminders for every item
 *   on update → if superseded_by_id just got set, cancel any pending
 *               reminders for this (now outdated) Rx
 */
class PrescriptionObserver
{
    public function __construct(protected ReorderReminderSchedulingService $scheduler) {}

    public function created(Prescription $rx): void
    {
        try {
            $count = $this->scheduler->spawnForPrescription($rx);
            Log::info('reorder reminders spawned', [
                'prescription_id' => $rx->id,
                'count' => $count,
            ]);
        } catch (\Throwable $e) {
            Log::error('failed to spawn reorder reminders', [
                'prescription_id' => $rx->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function updated(Prescription $rx): void
    {
        // If this Rx just got superseded, cancel any pending reminders.
        if ($rx->wasChanged('superseded_by_id') && $rx->superseded_by_id) {
            try {
                $this->scheduler->cancelForPrescription($rx);
            } catch (\Throwable $e) {
                Log::error('failed to cancel reorder reminders', [
                    'prescription_id' => $rx->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
