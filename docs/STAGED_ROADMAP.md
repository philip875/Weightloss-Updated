# Staged Roadmap — From Patch to Full Migration

This patch ships **Phase 1**: the new Weight Loss consultation flow, the Inertia + SEO foundation, and the infrastructure to migrate everything else page-by-page.

The redesign contains ~60 more pages. Rewriting them all in one go is the wrong move — you'd freeze feature work for months. Instead, migrate *one vertical at a time*, keeping the rest of the Laravel app untouched.

Each phase below is self-contained: you can ship Phase 2 without starting Phase 3, and so on.

---

## Phase 1 — Weight Loss consultation flow ✅ SHIPPED IN THIS PATCH

| Redesign file | → | Merged target |
|---|---|---|
| `WLQuestionnaire.tsx` (1,453 lines) | → | `resources/js/Pages/WeightLoss/Questionnaire.tsx` + `WeightLossConsultationSeeder` |
| `WLVideoVerification.tsx` | → | `resources/js/Pages/WeightLoss/VideoVerification.tsx` |
| `WLVerify.tsx` | → | `resources/js/Pages/WeightLoss/Verify.tsx` |
| `WLUpsell.tsx` | → | `resources/js/Pages/WeightLoss/Upsell.tsx` |
| `WLOrderReview.tsx` (1,109 lines) | → | `resources/js/Pages/WeightLoss/OrderReview.tsx` |
| `WLPayment.tsx` | → | `resources/js/Pages/WeightLoss/Payment.tsx` |
| new | → | `resources/js/Pages/WeightLoss/Complete.tsx` |

**Backend wiring:** 7 controllers, `WeightLossFlowService`, 5 form requests, new migration + seeder, 301 redirects from `/consultation/*`.

---

## Phase 2 — Public marketing pages (SEO critical) — 2–3 days

High-priority because these are the **indexable** pages that drive organic traffic. Should all be server-rendered via Inertia SSR, with full schema.org markup.

### Redesign → Laravel mapping

| Redesign file | Laravel route | New Inertia page | SEO schema |
|---|---|---|---|
| `Home.tsx` | `/` | `Pages/Home.tsx` | `Organization`, `WebSite`, `SiteNavigationElement` |
| `WeightLoss.tsx` (133 KB) | `/weight-loss` | `Pages/WeightLoss/Index.tsx` | `Service`, `FAQPage` |
| `MounjaroInfo.tsx` | `/weight-loss/mounjaro` | `Pages/WeightLoss/Mounjaro.tsx` | `Product` + `Offer` + `Drug` |
| `WegovyInfo.tsx` | `/weight-loss/wegovy` | `Pages/WeightLoss/Wegovy.tsx` | `Product` + `Offer` + `Drug` |
| `MensHealth.tsx` | `/mens-health` | `Pages/MensHealth.tsx` | `Service` |
| `WomensHealth.tsx` | `/womens-health` | `Pages/WomensHealth.tsx` | `Service` |
| `PCOS.tsx` | `/pcos` | `Pages/PCOS.tsx` | `MedicalCondition`, `Service` |
| `Packages.tsx` | `/packages` | `Pages/Packages.tsx` | `Product` list |

### Controller pattern (copy for each page)

Create `app/Http/Controllers/Website/MarketingController.php` with one action per page. Each action sets SEO via `SeoService`, then calls `Inertia::render()`.

### Estimated effort

~1 day per 2–3 pages — most of the work is translating the static TSX and wiring FAQ/product schema. No backend changes required.

---

## Phase 3 — Blood Tests vertical — 4–5 days

Needs backend — blood test catalogue, questionnaire, order flow.

### Backend

- Create `BloodTest` model + migration (you may already have this — check `app/Models/`)
- Create `BloodTestFlowService` — mirror the pattern of `WeightLossFlowService`
- Controllers: `BloodTestsController` (catalogue), `BloodTestQuestionnaireController`, `BloodTestPaymentController`
- Routes: `/blood-tests`, `/blood-tests/:slug`, `/blood-tests/questionnaire`, `/blood-tests/payment`

### Frontend

| Redesign file | → | Merged target |
|---|---|---|
| `BloodTests.tsx` (48 KB) | → | `Pages/BloodTests/Index.tsx` (indexable, full schema) |
| `BloodTestDetail.tsx` (38 KB) | → | `Pages/BloodTests/Show.tsx` (indexable) |
| `BloodTestCompare.tsx` | → | `Pages/BloodTests/Compare.tsx` |
| `BloodTestLogin.tsx` | → | `Pages/BloodTests/Login.tsx` |
| `BloodTestQuestionnaire.tsx` (35 KB) | → | `Pages/BloodTests/Questionnaire.tsx` |
| `BloodTestAddOns.tsx` | → | `Pages/BloodTests/AddOns.tsx` |
| `BloodTestPayment.tsx` | → | `Pages/BloodTests/Payment.tsx` |

### SEO note

The *marketing* pages (`Index`, `Show`, `Compare`) need full Product schema with health-specific structured data. Each blood test should have a canonical URL like `/blood-tests/full-male-hormone-panel` and a JSON-LD `MedicalTest` schema.

---

## Phase 4 — TRT (Testosterone Replacement) — 3–4 days

Mirror of the Weight Loss flow but for men's hormone treatment.

### Reuse pattern

- Run the `WeightLossConsultationSeeder` pattern for a new `TRTConsultationSeeder`
- Create `TRTFlowService` — ~95% of the logic is the same as `WeightLossFlowService`; consider refactoring both into an abstract `ConsultationFlowService` trait
- Routes: `/trt/*` (9 endpoints mirroring the WL flow)

### Frontend

| Redesign file | → | Merged target |
|---|---|---|
| `TRTService.tsx` | → | `Pages/TRT/Index.tsx` |
| `TRTTreatmentOptions.tsx` | → | `Pages/TRT/TreatmentOptions.tsx` |
| `TRTConsultationBooking.tsx` | → | `Pages/TRT/ConsultationBooking.tsx` |
| `TRTLogin.tsx` | → | `Pages/TRT/Login.tsx` |
| `TRTQuestionnaire.tsx` (55 KB) | → | `Pages/TRT/Questionnaire.tsx` |
| `TRTVerify.tsx` | → | `Pages/TRT/Verify.tsx` |
| `TRTRecommendations.tsx` | → | `Pages/TRT/Recommendations.tsx` |
| `TRTOrderReview.tsx` (43 KB) | → | `Pages/TRT/OrderReview.tsx` |
| `TRTPayment.tsx` | → | `Pages/TRT/Payment.tsx` |
| `TRTMedicationDetail.tsx` | → | `Pages/TRT/MedicationDetail.tsx` |
| `TRTBloodTestDetail.tsx` | → | `Pages/TRT/BloodTestDetail.tsx` |

### Refactoring opportunity

If you see the same section pattern, `ConsultationFlowService` logic, and progress bar UI appearing 3× (WL, TRT, HRT), that's a signal to extract:

- Abstract `ConsultationFlow` service class with `sections()`, `state()`, `advance()`, `commit()`
- `<QuestionnaireShell />` React component that takes `sections` + `flow` name as props
- Each service inherits/composes with its own eligibility rules

Defer this refactor until you've actually shipped 2 flows. Don't premature-abstract.

---

## Phase 5 — HRT (Hormone Replacement) — 3–4 days

Identical pattern to TRT. Same files, `HRT` prefix.

### Frontend

| Redesign file | → | Merged target |
|---|---|---|
| `HRTService.tsx` | → | `Pages/HRT/Index.tsx` |
| `HRTTreatmentOptions.tsx` (80 KB) | → | `Pages/HRT/TreatmentOptions.tsx` |
| `HRTConsultationBooking.tsx` | → | `Pages/HRT/ConsultationBooking.tsx` |
| `HRTLogin.tsx` | → | `Pages/HRT/Login.tsx` |
| `HRTQuestionnaire.tsx` (45 KB) | → | `Pages/HRT/Questionnaire.tsx` |
| `HRTVerify.tsx` | → | `Pages/HRT/Verify.tsx` |
| `HRTRecommendations.tsx` | → | `Pages/HRT/Recommendations.tsx` |
| `HRTOrderReview.tsx` (45 KB) | → | `Pages/HRT/OrderReview.tsx` |
| `HRTPayment.tsx` | → | `Pages/HRT/Payment.tsx` |
| `HRTMedicationDetail.tsx` | → | `Pages/HRT/MedicationDetail.tsx` |
| `HRTBloodTestDetail.tsx` | → | `Pages/HRT/BloodTestDetail.tsx` |

---

## Phase 6 — Combined Treatment Plan — 2–3 days

Only if this is a real business requirement — these pages let a patient buy WL + HRT together.

### Frontend

| Redesign file | → | Merged target |
|---|---|---|
| `CombinedTreatmentPlan.tsx` (100 KB!) | → | `Pages/Combined/Plan.tsx` |
| `CombinedQuestionnaire.tsx` (167 KB!) | → | `Pages/Combined/Questionnaire.tsx` |
| `CombinedTreatmentBuilder.tsx` | → | `Pages/Combined/Builder.tsx` |

⚠️ **The Combined files are enormous (167 KB, 100 KB).** Before porting, split them into smaller components. Start by extracting shared pieces (medication cards, progress indicators, summary tables) into `resources/js/Components/Combined/`. Expect this phase to take longer than the file count implies.

---

## Phase 7 — NAD+ / DNA testing — 3–4 days

| Redesign file | → | Merged target |
|---|---|---|
| `NADLife.tsx` (64 KB) | → | `Pages/NAD/Index.tsx` |
| `NADBloodTest.tsx` (39 KB) | → | `Pages/NAD/BloodTest.tsx` |
| `NADDNATest.tsx` (40 KB) | → | `Pages/NAD/DNATest.tsx` |
| `NADCheckout.tsx` (57 KB) | → | `Pages/NAD/Checkout.tsx` |

Plus the 331 KB `components/nad/` directory — audit what's actually used vs prototype noise before porting.

---

## Phase 8 — Shop / Supplements — 2–3 days

| Redesign file | → | Merged target |
|---|---|---|
| `Supplements.tsx` (26 KB) | → | `Pages/Shop/Supplements.tsx` |
| `SupplementDetail.tsx` | → | `Pages/Shop/SupplementShow.tsx` |
| `MedicalDevices.tsx` | → | `Pages/Shop/MedicalDevices.tsx` |
| `UpsellProducts.tsx` | → | (already handled in WL Upsell) |
| `Cart.tsx` | → | `Pages/Shop/Cart.tsx` |
| `Checkout.tsx` (28 KB) | → | `Pages/Shop/Checkout.tsx` |

### Backend

Use existing `Product`, `Category`, `OrderItem` models. Add `CartService` if you don't already have one (check `app/Services/`).

---

## Phase 9 — Patient dashboard — 5–7 days

The redesign's 584 KB `pages/dashboard/` directory is the authenticated patient area. This is the largest phase.

### Must port

- Overview, active treatments, weight tracking, blood test results viewer
- Orders history, reorder flow, payments
- Messages (chat with clinician)
- Calendar, reminders
- Profile, health declaration, medications, allergies

### Backend considerations

- Check what the existing Laravel `customer/*` routes already provide — you may already have most of this in Livewire
- Decide: port the Livewire portal to Inertia, or keep Livewire for dashboard + Inertia for public pages?
- If keeping both: document the split clearly in your codebase READMEs so new devs know which stack to use where

### Recommendation

**Don't** migrate the dashboard until the public site is on Inertia. The dashboard is logged-in — SEO doesn't matter, so Livewire works fine. Prioritise public + flow pages.

---

## Phase 10 — Back-office (admin / clinical / dispensary / prescriber) — DEFER INDEFINITELY

These have no SEO value and your existing implementation works. The redesign's admin/clinical/dispensary/prescriber directories are prototype UIs — don't migrate unless you're actively improving those workflows.

If you do eventually migrate:
- `pages/admin/` (1.1 MB)
- `pages/clinical/` (404 KB)
- `pages/dispensary/` (146 KB)
- `pages/prescriber/` (466 KB)

These can continue running on Livewire forever.

---

## Effort summary

| Phase | Scope | Days | Priority |
|---|---|---|---|
| 1 | WL consultation flow | DONE | ✅ |
| 2 | Public marketing (indexable) | 2–3 | HIGH — SEO |
| 3 | Blood tests | 4–5 | HIGH |
| 4 | TRT | 3–4 | MED |
| 5 | HRT | 3–4 | MED |
| 6 | Combined treatment | 2–3 | LOW |
| 7 | NAD+ / DNA | 3–4 | LOW |
| 8 | Shop | 2–3 | MED |
| 9 | Patient dashboard | 5–7 | MED |
| 10 | Back-office | DEFER | — |

**Total for public site (Phases 2–5, 8):** ~14–19 dev-days. Do in this order for SEO wins fastest.

---

## Refactoring checkpoints

After Phase 5 (you've shipped WL + TRT + HRT):

- Extract the shared consultation flow logic into `app/Services/ConsultationFlowService.php` (abstract base)
- Extract `<QuestionnaireShell />` React component
- Add Playwright E2E tests covering the full WL → payment path as a regression suite before you touch the service layer again

After Phase 9 (dashboard ported):

- Evaluate whether to deprecate Livewire entirely or keep it for back-office
- Lock in architectural decision in `docs/ARCHITECTURE.md`

---

## Don't forget

- Every new indexable route needs adding to `config/seo.php` → `static_routes`
- Every form in the new stack must ship with `@csrf` protection — Inertia + `useForm()` handles this automatically, just don't bypass it
- After each phase, run the full test suite: `php artisan test` + `npm run type-check`
- After each phase, purge the sitemap cache: `php artisan cache:forget sitemap.xml`
