<?php

namespace App\Services;

use App\Models\ConsultationResponse;
use App\Models\Order;
use App\Models\OrderAuditLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Generates a concise clinical summary of a patient's consultation answers
 * to help the prescriber make a decision faster.
 *
 * PROVIDERS
 *   - anthropic  → Claude (recommended for medical summary quality + safety)
 *   - openai     → GPT-4 / GPT-4o
 *   - stub       → returns deterministic template text (useful for dev/tests
 *                  without burning API credits)
 *
 * The summary is stored on the order (ai_summary + ai_summary_generated_at
 * + ai_summary_provider + ai_summary_model + ai_summary_tokens) and surfaced
 * in the prescriber's order detail view.
 *
 * The prompt is clinical-assistant style — "surface red flags, don't make
 * clinical recommendations" — because the AI is assisting, not deciding.
 * The prescriber is the responsible clinician.
 *
 * Failures never block the order flow — if the summary can't be generated
 * we log it, record an audit entry, and leave ai_summary null. The
 * prescriber still sees the raw answers.
 */
class AiConsultationSummaryService
{
    public function generate(Order $order): ?array
    {
        if (!config('ai.enabled', false)) {
            return null;
        }

        $responses = ConsultationResponse::where('order_id', $order->id)
            ->get()
            ->map(fn ($r) => [
                'question' => $r->question_text,
                'answer' => $r->answer,
            ])->values()->toArray();

        if (empty($responses)) {
            return null;
        }

        $patient = $this->patientContext($order);
        $provider = config('ai.provider', 'stub');

        try {
            $result = match ($provider) {
                'anthropic' => $this->callAnthropic($patient, $responses),
                'openai' => $this->callOpenAI($patient, $responses),
                default => $this->stubSummary($patient, $responses),
            };

            $order->forceFill([
                'ai_summary' => $result['summary'],
                'ai_summary_generated_at' => now(),
                'ai_summary_provider' => $result['provider'],
                'ai_summary_model' => $result['model'],
                'ai_summary_tokens' => $result['tokens'] ?? null,
            ])->save();

            OrderAuditLog::record(
                $order->id,
                'ai_summary.generated',
                null, null,
                [
                    'provider' => $result['provider'],
                    'model' => $result['model'],
                    'tokens' => $result['tokens'] ?? null,
                ]
            );

            return $result;
        } catch (\Throwable $e) {
            Log::error('ai_summary generation failed', [
                'order_id' => $order->id,
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);
            OrderAuditLog::record(
                $order->id, 'ai_summary.failed',
                null, null,
                ['provider' => $provider, 'error' => $e->getMessage()]
            );
            return null;
        }
    }

    protected function patientContext(Order $order): array
    {
        $user = $order->customer;
        return [
            'order_id' => $order->id,
            'order_number' => $order->order_number ?? null,
            'patient_name' => $user->name ?? null,
            'patient_dob' => $user->date_of_birth ?? null,
            'is_repeat' => (bool) ($order->is_repeat ?? false),
            'repeat_number' => (int) ($order->repeat_number ?? 0),
            'items' => $order->items->map(fn ($i) => [
                'name' => $i->product_name,
                'quantity' => $i->quantity,
            ])->toArray(),
        ];
    }

    /* ─── System prompt — shared across providers ────────────── */
    protected function systemPrompt(): string
    {
        return <<<PROMPT
You are a clinical assistant summarising a UK patient's online weight-management consultation for a GPhC-registered prescriber.

YOUR JOB
Produce a concise summary (roughly 120–200 words) that helps the prescriber decide in under 60 seconds whether to approve, amend, reject, or ask for more information.

STRUCTURE (use these exact headings, markdown)

## Patient snapshot
One-line demographic + goal sentence.

## Clinical picture
Bullet points: BMI, relevant medical history, current medications, allergies.

## Flags to review
Bullet points of anything the prescriber should scrutinise — contraindications, interactions, uncommon conditions, inconsistent answers, eating-disorder indicators, pregnancy/breastfeeding, past bariatric surgery, etc. If nothing notable: say "No specific flags in the answers provided."

## Suitability considerations
Short paragraph — what arguments for and against treatment are visible in the answers. DO NOT make a recommendation. DO NOT say "approve" or "reject". The prescriber decides.

RULES
- Factual only. Quote the patient's own words where useful.
- No invented facts. If the patient didn't answer, say so.
- No clinical recommendations, no dosing guidance.
- British English.
- Don't repeat the raw Q&A — the prescriber has it on screen.
PROMPT;
    }

    protected function userPromptPayload(array $patient, array $responses): string
    {
        return
            "Patient order context: " . json_encode($patient, JSON_UNESCAPED_SLASHES) . "\n\n" .
            "Consultation answers (question → answer):\n" .
            collect($responses)->map(fn ($r) => "- Q: {$r['question']}\n  A: {$r['answer']}")->implode("\n");
    }

    /* ─── Anthropic Claude ───────────────────────────────────── */
    protected function callAnthropic(array $patient, array $responses): array
    {
        $apiKey = config('ai.anthropic.api_key');
        $model = config('ai.anthropic.model', 'claude-opus-4-6');
        if (!$apiKey) throw new \RuntimeException('Anthropic API key missing');

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])
            ->timeout(60)
            ->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
                'max_tokens' => 1200,
                'system' => $this->systemPrompt(),
                'messages' => [[
                    'role' => 'user',
                    'content' => $this->userPromptPayload($patient, $responses),
                ]],
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException('Anthropic error: ' . $response->status() . ' ' . $response->body());
        }

        $data = $response->json();
        $text = collect($data['content'] ?? [])
            ->where('type', 'text')
            ->pluck('text')
            ->implode("\n\n");

        return [
            'summary' => $text,
            'provider' => 'anthropic',
            'model' => $data['model'] ?? $model,
            'tokens' => ($data['usage']['input_tokens'] ?? 0) + ($data['usage']['output_tokens'] ?? 0),
        ];
    }

    /* ─── OpenAI ─────────────────────────────────────────────── */
    protected function callOpenAI(array $patient, array $responses): array
    {
        $apiKey = config('ai.openai.api_key');
        $model = config('ai.openai.model', 'gpt-4o');
        if (!$apiKey) throw new \RuntimeException('OpenAI API key missing');

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $model,
                'temperature' => 0.2,
                'max_tokens' => 1200,
                'messages' => [
                    ['role' => 'system', 'content' => $this->systemPrompt()],
                    ['role' => 'user', 'content' => $this->userPromptPayload($patient, $responses)],
                ],
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException('OpenAI error: ' . $response->status() . ' ' . $response->body());
        }

        $data = $response->json();
        return [
            'summary' => $data['choices'][0]['message']['content'] ?? '',
            'provider' => 'openai',
            'model' => $data['model'] ?? $model,
            'tokens' => $data['usage']['total_tokens'] ?? null,
        ];
    }

    /* ─── Stub fallback for dev/tests ────────────────────────── */
    protected function stubSummary(array $patient, array $responses): array
    {
        $count = count($responses);
        return [
            'summary' => "## Patient snapshot\nStub summary for order #" . ($patient['order_number'] ?? $patient['order_id']) . ".\n\n"
                . "## Clinical picture\n- {$count} questionnaire answers recorded.\n- No AI provider configured — using stub.\n\n"
                . "## Flags to review\n- AI summary is stubbed (no provider). Configure `AI_PROVIDER=anthropic` and `ANTHROPIC_API_KEY` to enable.\n\n"
                . "## Suitability considerations\nReview the raw answers in the questionnaire tab below. The prescriber is the responsible clinician — the AI summary is assistive only.",
            'provider' => 'stub',
            'model' => 'stub',
            'tokens' => null,
        ];
    }
}
