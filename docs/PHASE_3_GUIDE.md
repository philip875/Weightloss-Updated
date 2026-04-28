# Phase 3 Migration Guide

Three features:

1. **Directions on prescription** — already in place ✅ (no work needed)
2. **Repeat prescription flow** — existing flow hardened with parent-order linking, auto-reassignment, audit trail
3. **AI summary of consultation answers** — new, pluggable Anthropic/OpenAI, shown to prescribers on every order

---

## 1. #1 already works

The prescribe modal at `resources/views/doctor/components/model/prescribe-model.blade.php` collects:

- **Overall directions (sig)** — free-text 10–2000 chars, patient-facing. Example placeholder: *"Inject 0.25 mg once weekly, subcutaneously. Rotate injection sites…"*
- **Per-item** — quantity, strength, dose, frequency, route, duration, notes

All of this flows into:
- `Prescription.directions` — the overall sig
- `PrescriptionItem.dose` / `frequency` / `route` / `duration` / `notes` — per-medicine structured fields
- The signed PDF (`resources/views/prescriptions/pdf.blade.php`)
- The dispensary label

Nothing to do. Confirmed working.

---

## 2. Apply the patch

```bash
cd /path/to/Weightloss-Centre-main
git checkout -b feature/phase-3-repeats-ai
unzip weightlosscentre-phase3-patch.zip -d /tmp/p3
rsync -av /tmp/p3/phase3-patch/ ./

composer update    # no new packages — stays on Laravel 11 stack
php artisan migrate
```

---

## 3. Hand-merge these files

| Patch file | How to apply |
|---|---|
| `app/Services/ReOrderService.php` | **Replaces** existing — diff manually if you've customised yours |
| `app/Services/ConsultationService.php.snippet` | Adds the `GenerateConsultationSummaryJob::dispatch()` line inside `processConsultationOrder()` — see snippet for exact placement |
| `app/Models/Order.php.snippet` | Additive — paste the relationships + fillables + casts into your existing Order model |
| `routes/doctor.additions.php` | Append inside the `auth:doctor` group |

Nothing else needs hand-merging — the rest are new files.

---

## 4. Environment — AI summary

Choose your provider and set API credentials:

```env
# Either:
AI_ENABLED=true
AI_PROVIDER=anthropic
ANTHROPIC_API_KEY=sk-ant-...
ANTHROPIC_MODEL=claude-opus-4-6

# Or:
AI_ENABLED=true
AI_PROVIDER=openai
OPENAI_API_KEY=sk-...
OPENAI_MODEL=gpt-4o

# Or keep disabled for dev (uses stub):
AI_ENABLED=false
```

The stub returns template text if no provider is configured — so the UI component still renders, useful for testing without burning API credits.

---

## 5. Queue worker

Everything queues. Ensure your queue worker is running (same one used by Phase 2's amendment notifications):

```bash
php artisan queue:work --tries=3 --timeout=120
```

The AI summary job takes 2–10 seconds typically, hence the `timeout=120` safety margin.

---

## 6. Verify

### 6.1 Prescription directions

Visit an order as a prescriber, click "Issue prescription" — confirm the modal still shows:
- Per-item dose / frequency / route / duration rows
- Overall "Directions to patient" textarea with the GLP-1 example placeholder

Issue the Rx. Check the generated PDF at `storage/prescriptions/RX-YYYYMM-XXXXXX.pdf` — both levels of directions should render.

### 6.2 Repeat prescription

As a customer:
1. Go to `/customer/prescribe/orders/{completed-order-id}` — click "Request repeat prescription"
2. Select items + dose (the existing reorder UI surfaces Wegovy/Mounjaro variants)
3. Complete checkout — payment captured upfront (uses your existing SuperPayments checkout)
4. Confirm the new order has `is_repeat = 1` in the DB, `parent_order_id` set, `repeat_number = 1`

As a prescriber:
- Open the new order — the "🔄 Repeat prescription #1" badge shows at top, linking back to the parent order
- Consultation answers are pre-filled from the parent order (read-only for that part)
- The `OrderAssignmentService` chose the least-loaded prescriber — might be YOU, might be someone else, based on who's online
- Workflow from here is identical to any new order: approve → prescribe → PDF

Check audit log:

```sql
SELECT * FROM order_audit_logs
WHERE order_id IN ({parent_id}, {new_id})
ORDER BY created_at DESC;
```

Should include `repeat.spawned` (parent) and `repeat.created` (child).

### 6.3 AI summary

1. Create a test consultation order via the new WL flow
2. Watch the queue: `php artisan queue:work --verbose`
3. After ~5 s you should see the `GenerateConsultationSummaryJob` complete
4. Open the order as a prescriber — the teal AI Summary card appears above the consultation answers
5. Content is structured (## Patient snapshot / ## Clinical picture / ## Flags to review / ## Suitability considerations)
6. Click "Regenerate" → watch a new job run → page reloads with fresh summary
7. Try clicking regenerate 6 times — the 6th should hit the rate limit (5/h/prescriber/order)

Check DB:

```sql
SELECT id, ai_summary_provider, ai_summary_model, ai_summary_tokens,
       ai_summary_generated_at, SUBSTRING(ai_summary, 1, 80) as preview
FROM orders WHERE id = <test-order-id>;
```

---

## 7. Dosage amendment on repeat — how it works

The existing reorder UI gives the patient a picker of Wegovy / Mounjaro / Semaglutide / Tirzepatide products. Each dose (0.25mg, 0.5mg, 1mg, 2mg, 5mg, etc.) is represented as a separate `Product` row in the catalogue. The patient swaps which product they want → the new order carries that product → the prescriber sees the requested dose via the order items and decides whether it's clinically appropriate.

If the prescriber thinks the dose is wrong they amend via the existing `AmendmentController` flow (Phase 2 fixed this to also issue a fresh Prescription). No extra code needed — repeats feed into the same amendment pipeline.

**What the patient cannot do:** type a free-text dose. This is deliberate — free-text dosing is unsafe and ungovernable. If a dose isn't in your Product catalogue, it doesn't exist on the platform.

---

## 8. Compliance notes

- **AI summary is assistive, not decisional.** The system prompt explicitly forbids the LLM from making clinical recommendations. The badge on the UI repeats this: "Assistive — prescriber remains responsible." Don't let this drift over time.
- **Patient data in AI API calls.** The consultation answers include identifiable info (name, DOB, GP surgery). For GDPR, the Anthropic / OpenAI API calls are treated as processing by a sub-processor. Add them to your Record of Processing Activities and your Privacy Notice. Anthropic has a DPA; OpenAI has one for API (not ChatGPT). Use them.
- **Cost.** At ~2k tokens per summary and ~300 orders/day, Anthropic Claude Opus 4.6 costs approximately $60/month. GPT-4o is roughly similar. Either is negligible vs. prescriber time saved.
- **Audit trail.** Every generation / regeneration / failure writes an `OrderAuditLog` entry — `ai_summary.generated`, `ai_summary.failed`. Regulators can see exactly when and with which model.
- **Retention.** The generated summary lives on the order forever alongside the raw answers. The API call itself is not persisted by us, and both Anthropic and OpenAI have configurable data-retention / zero-retention endpoints if needed.

---

## 9. Config reference

`config/ai.php`:

| Key | Default | Purpose |
|---|---|---|
| `enabled` | `false` | Master switch |
| `provider` | `stub` | `anthropic` \| `openai` \| `stub` |
| `anthropic.api_key` | env | Anthropic API key |
| `anthropic.model` | `claude-opus-4-6` | Claude model string |
| `openai.api_key` | env | OpenAI API key |
| `openai.model` | `gpt-4o` | OpenAI model string |
| `job_tries` | 3 | Retries on API failure |

---

## 10. Troubleshooting

| Symptom | Cause | Fix |
|---|---|---|
| AI Summary card doesn't render | `config('ai.enabled')` is false AND `order.ai_summary` is null | Set `AI_ENABLED=true` and re-queue |
| Summary stays on "generating…" forever | Queue worker not running | Start worker, check `failed_jobs` table |
| "401 Unauthorized" in logs | API key wrong or missing | Re-check `.env`, run `php artisan config:clear` |
| Summary always shows stub content | `AI_PROVIDER=stub` still set | Change to `anthropic` or `openai` |
| Repeat orders don't show "Repeat of #X" badge | You didn't merge Order.php snippet | Add the fillable + casts + relationships |
| Repeat is always assigned to the original doctor | You didn't apply the patched ReOrderService | Diff the replacement vs your in-flight version |
| AI summary exposes PII I don't want leaving the country | Anthropic EU endpoints / OpenAI UK data residency | Check both providers' docs — at the time of writing Anthropic has EU residency via AWS Bedrock, OpenAI via its EU data residency program. Update the `base_url` in the service accordingly |

---

## 11. What's NOT in this patch

- **No-provider fallback summary that parses answers locally.** If you're paranoid about sending PII to a third-party LLM, you could run a local Llama model via Ollama — that's a separate integration (swap `callAnthropic` with `callOllama`).
- **Multi-turn Q&A with the summary** — e.g., prescriber types "what meds is she on?" and LLM answers. The summary is currently one-shot. If you want a chat interface, that's ~1 more day of work.
- **Summary-driven auto-triage** (e.g. "flag orders where AI thinks there's a red flag") — dangerous; deliberately not built. Prescribers triage, not LLMs.
