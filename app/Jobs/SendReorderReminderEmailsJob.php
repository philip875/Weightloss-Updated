<?php

namespace App\Jobs;

use App\Mail\ReorderDueSoonMail;
use App\Models\OrderAuditLog;
use App\Models\PrescriptionReorderReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Runs daily. Finds every pending reorder reminder whose remind_at is today
 * or earlier, emails the patient, and flips the status to 'sent'.
 */
class SendReorderReminderEmailsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;

    public function handle(): void
    {
        if (!config('reorder_reminders.enabled', true)) return;

        $due = PrescriptionReorderReminder::query()
            ->with(['user', 'order', 'prescriptionItem', 'product'])
            ->dueToSend()
            ->get();

        Log::info('reorder reminder sweep', ['count' => $due->count()]);

        foreach ($due as $reminder) {
            try {
                if (!$reminder->user?->email) {
                    $reminder->forceFill([
                        'status' => 'cancelled',
                        'updated_at' => now(),
                    ])->save();
                    continue;
                }

                Mail::to($reminder->user->email)
                    ->queue(new ReorderDueSoonMail($reminder));

                $reminder->markSent();

                OrderAuditLog::record(
                    $reminder->order_id,
                    'reorder_reminder.sent',
                    null, null,
                    [
                        'reminder_id' => $reminder->id,
                        'medication' => $reminder->medication_name,
                        'expected_runout_at' => $reminder->expected_runout_at?->toDateString(),
                    ]
                );
            } catch (\Throwable $e) {
                Log::error('reorder reminder email failed', [
                    'reminder_id' => $reminder->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
