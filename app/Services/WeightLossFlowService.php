<?php

namespace App\Services;

use App\Models\ConsultationQuestion;
use App\Models\ConsultationResponse;
use App\Models\Order;
use App\Models\PatientConsent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Orchestrates the new Weight Loss consultation flow.
 *
 *   Step 1 questionnaire ─┐
 *   Step 2 video check    │
 *   Step 3 ID (Yoti)      ├─ All persisted in the session, only
 *   Step 4 upsell         │   materialised to DB on the final
 *   Step 5 order review   │   `commit()` call (payment success).
 *   Step 6 payment       ─┘
 *   Step 7 complete
 *
 * Wraps, rather than replaces, the existing ConsultationService so the
 * legacy /consultation flow keeps working while new traffic lands here.
 */
class WeightLossFlowService
{
    public const SESSION_KEY = 'wl_flow';

    public const STEP_QUESTIONNAIRE = 'questionnaire';
    public const STEP_VIDEO = 'video';
    public const STEP_VERIFY = 'verify';
    public const STEP_UPSELL = 'upsell';
    public const STEP_REVIEW = 'review';
    public const STEP_PAYMENT = 'payment';
    public const STEP_COMPLETE = 'complete';

    protected const STEP_ORDER = [
        self::STEP_QUESTIONNAIRE,
        self::STEP_VIDEO,
        self::STEP_VERIFY,
        self::STEP_UPSELL,
        self::STEP_REVIEW,
        self::STEP_PAYMENT,
        self::STEP_COMPLETE,
    ];

    public function __construct(
        protected ConsultationService $consultationService,
    ) {}

    /* ─────────── Section / question catalogue ─────────── */

    /**
     * All active Weight Loss questions, grouped by section key.
     */
    public function sections(): array
    {
        return ConsultationQuestion::query()
            ->where('flow', 'weight_loss')
            ->where('is_active', true)
            ->orderBy('step')
            ->orderBy('order')
            ->with('options')
            ->get()
            ->groupBy('section')
            ->map(fn ($questions) => $questions->map(fn ($q) => [
                'id' => $q->id,
                'question' => $q->question,
                'description' => $q->description,
                'type' => $q->type,
                'is_required' => (bool) $q->is_required,
                'meta' => $q->meta,
                'options' => $q->options->pluck('option_text')->values()->all(),
            ])->values()->all())
            ->toArray();
    }

    /* ─────────── Session state ─────────── */

    public function state(Request $request): array
    {
        return $request->session()->get(self::SESSION_KEY, $this->fresh());
    }

    public function save(Request $request, array $patch): array
    {
        $state = array_merge($this->state($request), $patch);
        $request->session()->put(self::SESSION_KEY, $state);
        return $state;
    }

    public function reset(Request $request): void
    {
        $request->session()->forget(self::SESSION_KEY);
    }

    public function fresh(): array
    {
        return [
            'current_step' => self::STEP_QUESTIONNAIRE,
            'answers' => [],             // ['question_id' => 123, 'answer' => '...']
            'bmi' => null,
            'eligible' => null,           // true | false | null
            'video' => null,
            'id_verified' => false,
            'yoti_reference' => null,
            'upsell_products' => [],      // [product_id => qty]
            'medication' => null,         // chosen product
            'consultation_fee' => 0,
            'shipping_address' => null,
            'consent' => false,
            'started_at' => now()->toIso8601String(),
        ];
    }

    /* ─────────── Step transitions ─────────── */

    public function advance(Request $request, string $fromStep): string
    {
        $idx = array_search($fromStep, self::STEP_ORDER, true);
        $next = self::STEP_ORDER[$idx + 1] ?? self::STEP_COMPLETE;
        $this->save($request, ['current_step' => $next]);
        return $next;
    }

    /* ─────────── Questionnaire ─────────── */

    /**
     * Persist questionnaire answers to the session (no DB write yet).
     * Runs eligibility rules: BMI 30+, or 27+ with a weight-related
     * comorbidity, or 27.5+ for specific ethnicities.
     */
    public function storeQuestionnaire(Request $request, array $data): array
    {
        $answers = $data['answers'] ?? [];
        $bmi = $this->calculateBmi(
            (float) ($data['height_cm'] ?? 0),
            (float) ($data['weight_kg'] ?? 0),
        );

        $eligible = $this->isEligible($bmi, $data);

        return $this->save($request, [
            'answers' => $answers,
            'bmi' => $bmi,
            'eligible' => $eligible,
            'height_cm' => $data['height_cm'] ?? null,
            'weight_kg' => $data['weight_kg'] ?? null,
            'target_weight_kg' => $data['target_weight_kg'] ?? null,
            'sex' => $data['sex'] ?? null,
            'ethnicity' => $data['ethnicity'] ?? null,
            'gp_surgery' => $data['gp_surgery'] ?? null,
            'personal' => $data['personal'] ?? null,
            'medication' => $data['medication'] ?? null,
            'consultation_fee' => ($data['happy_with_selection'] ?? '') === 'Book £49 clinician consultation' ? 4900 : 0,
        ]);
    }

    protected function calculateBmi(float $heightCm, float $weightKg): ?float
    {
        if ($heightCm <= 0 || $weightKg <= 0) return null;
        $heightM = $heightCm / 100;
        return round($weightKg / ($heightM * $heightM), 1);
    }

    protected function isEligible(?float $bmi, array $data): bool
    {
        if ($bmi === null) return false;

        $lowerThresholdEthnicities = [
            'Pakistani', 'Indian', 'Bangladeshi', 'Chinese',
            'Black African', 'Black Caribbean',
        ];

        if (in_array($data['ethnicity'] ?? '', $lowerThresholdEthnicities, true)) {
            if ($bmi >= 27.5) return true;
        }

        if ($bmi >= 30) return true;

        if ($bmi >= 27 && !empty($data['comorbidities'])) return true;

        return false;
    }

    /* ─────────── Upsell ─────────── */

    public function storeUpsell(Request $request, array $productIdQuantities): array
    {
        // Validate products exist & are active.
        $products = Product::whereIn('id', array_keys($productIdQuantities))
            ->where('status', 1)
            ->get()
            ->keyBy('id');

        $clean = [];
        foreach ($productIdQuantities as $id => $qty) {
            if (!$products->has($id)) continue;
            $clean[$id] = max(1, (int) $qty);
        }

        return $this->save($request, ['upsell_products' => $clean]);
    }

    /* ─────────── Cart summary (for Order Review & Payment) ─────────── */

    public function cartSummary(Request $request): array
    {
        $state = $this->state($request);
        $lines = [];
        $subtotal = 0;

        // Medication (chosen in questionnaire / medication detail page)
        if (!empty($state['medication'])) {
            $med = $state['medication'];
            $price = (int) ($med['price_pence'] ?? 0);
            $subtotal += $price;
            $lines[] = [
                'type' => 'medication',
                'product_id' => $med['product_id'] ?? null,
                'name' => $med['name'] ?? 'Medication',
                'variant' => $med['dose'] ?? null,
                'quantity' => 1,
                'unit_price' => $price,
                'total' => $price,
            ];
        }

        // Upsell supplements
        foreach ($state['upsell_products'] ?? [] as $productId => $qty) {
            $product = Product::find($productId);
            if (!$product) continue;
            $price = (int) ($product->price * 100);
            $lineTotal = $price * $qty;
            $subtotal += $lineTotal;
            $lines[] = [
                'type' => 'supplement',
                'product_id' => $product->id,
                'name' => $product->name ?? $product->title ?? 'Product',
                'variant' => null,
                'quantity' => $qty,
                'unit_price' => $price,
                'total' => $lineTotal,
            ];
        }

        $consultationFee = (int) ($state['consultation_fee'] ?? 0);
        $subtotal += $consultationFee;

        // Flat free shipping for UK — mirror existing ShippingDetail behaviour.
        $shipping = 0;
        $tax = 0;
        $discount = 0;
        $total = $subtotal + $shipping + $tax - $discount;

        return [
            'lines' => $lines,
            'consultation_fee' => $consultationFee,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'discount' => $discount,
            'total' => $total,
            'currency' => 'GBP',
        ];
    }

    /* ─────────── Commit — write to DB after payment success ─────────── */

    /**
     * Commit the in-session flow to a real Order + ConsultationResponse
     * rows + PatientConsent. Re-uses the existing ConsultationService
     * pipeline so assignment, notifications, and consent logic all stay
     * in one place.
     */
    public function commit(Request $request, array $paymentResult): Order
    {
        $state = $this->state($request);

        if (empty($state['consent'])) {
            throw new \InvalidArgumentException('Consent required before commit.');
        }
        if (empty($state['id_verified'])) {
            throw new \InvalidArgumentException('ID verification required before commit.');
        }

        $cart = $this->cartSummary($request);
        $personal = $state['personal'] ?? [];
        $address = $state['shipping_address'] ?? [];

        $processed = [];
        foreach (($state['answers'] ?? []) as $a) {
            if (empty($a['question_id']) || !isset($a['answer'])) continue;
            $processed[] = [
                'question_id' => $a['question_id'],
                'question' => $a['question'] ?? null,
                'answer' => is_array($a['answer']) ? implode(', ', $a['answer']) : (string) $a['answer'],
            ];
        }

        $payload = [
            'user' => [
                'id' => $request->user()?->id,
                'name' => $personal['full_name'] ?? $personal['name'] ?? 'Guest',
                'email' => $personal['email'] ?? $request->user()?->email,
                'password' => $personal['password'] ?? Str::random(24),
            ],
            'cart' => [
                'products' => array_map(fn ($l) => [
                    'id' => $l['product_id'],
                    'title' => $l['name'],
                    'quantity' => $l['quantity'],
                    'price' => $l['unit_price'] / 100,
                ], $cart['lines']),
                'summary' => [
                    'subtotal' => $cart['subtotal'] / 100,
                    'tax' => $cart['tax'] / 100,
                    'shipping' => $cart['shipping'] / 100,
                    'discount' => $cart['discount'] / 100,
                    'total' => $cart['total'] / 100,
                ],
            ],
            'address' => [
                'full_name' => $address['full_name'] ?? ($personal['full_name'] ?? 'Unknown'),
                'address_line1' => $address['line1'] ?? '',
                'address_line2' => $address['line2'] ?? null,
                'city' => $address['city'] ?? '',
                'state' => $address['state'] ?? $address['county'] ?? '',
                'zip' => $address['postcode'] ?? $address['zip'] ?? '',
                'country' => $address['country'] ?? 'United Kingdom',
                'phone' => $personal['phone'] ?? null,
            ],
            'consultation' => [
                'processed' => $processed,
                'bmi' => $state['bmi'] ?? null,
                'height_cm' => $state['height_cm'] ?? null,
                'weight_kg' => $state['weight_kg'] ?? null,
                'target_weight_kg' => $state['target_weight_kg'] ?? null,
                'ethnicity' => $state['ethnicity'] ?? null,
                'gp_surgery' => $state['gp_surgery'] ?? null,
                'yoti_reference' => $state['yoti_reference'] ?? null,
            ],
            'consent' => [
                'agreed' => true,
            ],
            'payment' => $paymentResult,
        ];

        $order = $this->consultationService->processConsultationOrder($payload);

        // Record that this came through the new flow (useful for analytics).
        try {
            $order->update([
                'notes' => ($order->notes ?? '') . ' [new WL flow]',
            ]);
        } catch (\Throwable $e) {
            report($e);
        }

        $this->reset($request);

        return $order;
    }
}
