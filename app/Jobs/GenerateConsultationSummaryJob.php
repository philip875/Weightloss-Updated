<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\AiConsultationSummaryService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Runs off the queue — never blocks a customer's checkout or a prescriber's
 * page load. A failure here leaves ai_summary null; the prescriber still
 * sees the raw consultation answers.
 */
class GenerateConsultationSummaryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 90;

    public function __construct(public int $orderId) {}

    public function tries(): int
    {
        return (int) config('ai.job_tries', 3);
    }

    public function backoff(): array
    {
        return [10, 30, 60]; // seconds between retries
    }

    public function handle(AiConsultationSummaryService $ai): void
    {
        $order = Order::with(['items', 'customer'])->find($this->orderId);
        if (!$order) {
            Log::warning('ai summary job: order missing', ['order_id' => $this->orderId]);
            return;
        }

        $ai->generate($order);
    }
}
