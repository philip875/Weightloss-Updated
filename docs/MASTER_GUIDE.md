# Master Guide

The single source of truth for installing, verifying, rolling back, and troubleshooting the consolidated overlay.

---

## §1. Prerequisites

- PHP 8.2+
- Composer 2+
- Node 18+ (20 recommended) + npm
- MySQL 8+ (or MariaDB 10.11+)
- Redis (recommended for cache + queue — falls back to database driver without)
- A running queue worker + cron scheduler. Both are required.

---

## §2. Apply the overlay

```bash
cd /path/to/Weightloss-Centre-main
git checkout -b feature/consolidated-overlay
unzip weightlosscentre-final-patch.zip -d /tmp/final
rsync -av /tmp/final/final-patch/ ./
```

Then install dependencies. The patch adds `inertiajs/inertia-laravel`, `tightenco/ziggy`, `spatie/laravel-sitemap` on the Composer side, and React 19, Inertia, Radix UI, Framer Motion, Tailwind 3, TypeScript on the npm side.

```bash
composer update
npm install
npm run build
```

---

## §3. Merge the snippet files (5 files)

Snippets are partial code with instructions at the top. Do NOT drop them in as-is — open, read, paste the targeted additions into your existing files.

### 3.1 `bootstrap/app.php.snippet`

Adds to your `bootstrap/app.php`:
- `HandleInertiaRequests` middleware on the web group (Phase 1 — required for Inertia SSR + shared SEO data)
- `order.paid` alias (Phase 2 — paid-before-review gate)
- Spatie permission middleware aliases — `role`, `permission`, `role_or_permission`

### 3.2 `app/Providers/AppServiceProvider.php.snippet`

Adds two lines to your `AppServiceProvider::boot()`:

```php
\App\Models\RefundRequest::observe(\App\Observers\RefundRequestObserver::class);
\App\Models\Prescription::observe(\App\Observers\PrescriptionObserver::class);
```

Both observers drive automatic workflows (auto-approve amendment + partial-approval refunds, spawn + cancel reorder reminders on Rx lifecycle).

### 3.3 `app/Services/ConsultationService.php.snippet`

One new `use` import + one line inside `processConsultationOrder()`:

```php
use App\Jobs\GenerateConsultationSummaryJob;

// ... before DB::commit():
GenerateConsultationSummaryJob::dispatch($order->id)->delay(now()->addSeconds(2));
```

Queues the AI summary after every order commit. No-op if `AI_ENABLED=false`.

### 3.4 `app/Models/Order.php.snippet`

Additions to your existing `Order` model:
- Add these to `$fillable`: `parent_order_id`, `is_repeat`, `repeat_number`, `ai_summary`, `ai_summary_generated_at`, `ai_summary_provider`, `ai_summary_model`, `ai_summary_tokens`
- Add casts for the boolean / datetime / integer ones
- Paste the `parentOrder()`, `repeatOrders()`, `prescriptions()`, `activePrescription()` relationships
- Paste the `scopeRepeats()`, `scopeWithAiSummary()` scopes
- Paste the `hasActiveAiSummary()`, `prescriptionIsValid()` helpers

### 3.5 `app/Http/Controllers/Doctor/DoctorOrderController.php.snippet`

Adds to your existing `DoctorOrderController`:
- Two `use` imports: `PartiallyApproveOrderRequest`, `PartialApprovalService`
- One new method: `partiallyApprove()`

---

## §4. Merge the route files (6 files)

### 4.1 `routes/web.additions.php` — append to `routes/web.php`

Public Inertia routes for the new WL consultation flow, plus:
- Sitemap handler at `/sitemap.xml`
- 301 redirects from `/consultation/*` (legacy) to `/weight-loss/*` (new)

### 4.2 `routes/superadmin.additions.php` — append to `routes/superadmin.php`

Inside the existing `auth:super_admin` group:
- `/super-admin/staff/*` — staff CRUD
- `/super-admin/roles/*` — role + permission matrix
- `/super-admin/orders/{id}/audit` — audit log viewer
- `/super-admin/analytics/revenue` — finance-only revenue dashboard

### 4.3 `routes/doctor.additions.php` — append to `routes/doctor.php`

Inside the existing `auth:doctor` group:
- `/doctor/orders/{id}/ai-summary/regenerate` — AI summary regen
- `/doctor/orders/{id}/partially-approve` — partial approval (gated by `order.paid`)

### 4.4 `routes/doctor.modifications.php` — **modifies** existing routes

This is NOT a new file to include — it's instructions to modify existing route declarations. Find these 4 lines in your `routes/doctor.php` and add `->middleware('order.paid')`:

```php
Route::put('orders/{order}/approve', ...)              ->middleware('order.paid');
Route::put('orders/{order}/status', ...)               ->middleware('order.paid');
Route::post('/orders/{order}/prescribe', ...)          ->middleware('order.paid');
Route::post('/orders/{order}/amend', ...)              ->middleware('order.paid');
```

Read-only endpoints stay unchanged — support should be able to view unpaid orders for investigation.

### 4.5 `routes/customer.additions.php` — append to `routes/customer.php`

Inside the existing `auth:web` group:
- `/customer/reminders/reorder` — list
- `/customer/reminders/reorder/{id}/dismiss` — dismiss

### 4.6 `routes/console.additions.php` — append to `routes/console.php`

Two scheduled jobs:
- `SendAmendmentReminderJob` hourly — reminds customers to pay amendment top-ups at 24 / 48 / 72 h
- `SendReorderReminderEmailsJob` daily at 09:00 UK — reminds customers their prescription is running out

---

## §5. Environment

Append to your `.env`:

```env
# Phase 2 — refund policy
REFUND_ADMIN_FEE_GBP=10.00
REFUND_AUTO_APPROVE_AMENDMENTS=true

# Phase 3 — AI consultation summary
AI_ENABLED=true                     # false to use stub only
AI_PROVIDER=anthropic               # anthropic | openai | stub
ANTHROPIC_API_KEY=sk-ant-...
ANTHROPIC_MODEL=claude-opus-4-6
# OR for OpenAI:
# OPENAI_API_KEY=sk-...
# OPENAI_MODEL=gpt-4o
AI_JOB_TRIES=3

# Phase 4 — reorder reminders
REORDER_REMINDERS_ENABLED=true
REORDER_REMINDER_LEAD_DAYS=7        # remind 7 days before estimated run-out
REORDER_SHIPPING_LAG_DAYS=2         # fallback supply-start if no shipped_at
```

All fields have sensible defaults in their config files — the `.env` only needs entries you want to override.

---

## §6. Database

```bash
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder
```

Migrations (all additive, nullable, rollback-safe):

| Migration | Purpose |
|---|---|
| `2026_04_24_000001_add_flow_and_section_to_consultation_questions` | New Phase 1 WL flow metadata on questionnaire |
| `2026_04_25_000001_add_is_active_to_super_admins` | Staff suspension flag |
| `2026_04_25_000002_add_superseded_to_prescriptions_and_payment_due_to_orders` | Rx supersession chain + amendment payment timers |
| `2026_04_26_000001_add_repeat_and_ai_summary_to_orders` | Parent linkage + AI summary columns |
| `2026_04_27_000001_add_partial_approval_and_reorder_reminders` | Partial approval metadata + `prescription_reorder_reminders` table + `prescription_items.duration_days` |

The seeder creates 5 roles (super-admin / admin / finance / support / clinical-admin) with 20 permissions and auto-assigns `super-admin` to every existing `SuperAdmin` row so nobody gets locked out.

---

## §7. Queue worker + cron scheduler

Both are required — the system will silently stop generating AI summaries / sending reminders if either is missing.

### Queue worker (supervisor example):

```ini
[program:mwlc-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/mwlc/artisan queue:work --tries=3 --timeout=120
autostart=true
autorestart=true
numprocs=2
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/mwlc-queue.log
```

### Cron (root or www-data crontab):

```
* * * * * cd /var/www/mwlc && php artisan schedule:run >> /dev/null 2>&1
```

### What runs when:

| Job | Schedule | Purpose |
|---|---|---|
| `GenerateConsultationSummaryJob` | On-demand (queued) | Creates AI summary 2 s after order commit |
| `NotifyAmendmentChargeJob` | On-demand | Emails customer when an amendment charge is due |
| `SendAmendmentReminderJob` | Hourly | Sends 24/48/72h reminders for unpaid amendment charges |
| `SendReorderReminderEmailsJob` | Daily 09:00 UK | Emails customers with prescriptions running out in ~7 days |

---

## §8. Verify — end-to-end smoke tests

### 8.1 Core (Phase 1)

```bash
php artisan route:list | grep weight-loss
# should show /weight-loss/consultation/*, /weight-loss/verify, /weight-loss/payment, /weight-loss/complete

curl -I https://your-domain/sitemap.xml
# should return 200 with text/xml
```

Visit the new WL flow in a browser — Inertia + React should hydrate, JSON-LD should be in the page source.

### 8.2 RBAC (Phase 2)

1. Log in as your existing super admin → visit `/super-admin/staff` → yourself should be listed with `super-admin` role
2. Create a test staff member with role `support`
3. Log in as them → `/super-admin/analytics/revenue` returns 403. `/super-admin/prescribers/analytics` works.
4. The prescriber analytics has no £ figures visible.

### 8.3 Audit button

Open any order as a super admin → click "Audit log" → see humanised action trail. Expand any row's metadata drawer.

### 8.4 Paid-before-review

Create an order that's pending but unpaid (no payment record). As a prescriber, try to approve it → see "This order has not been paid by the customer yet" error.

### 8.5 Amendment → new Rx

Amend an order as a prescriber. Check:

```sql
SELECT id, prescription_number, order_id, superseded_by_id, superseded_at
FROM prescriptions WHERE order_id = <id> ORDER BY issued_at;
```

Two rows — original has `superseded_by_id` pointing at the newer; newer has `superseded_by_id = NULL`.

### 8.6 Amendment charge email

If you amended upward, customer receives the "Action needed — £X payment" email immediately. Force-run the reminder job:

```bash
php artisan tinker
> \App\Jobs\SendAmendmentReminderJob::dispatchSync();
```

### 8.7 Partial approval (Phase 4)

As a prescriber, open an order with multiple items. Click "Partial approval" → modal shows per-item checkboxes + editable quantities. Uncheck one item, submit with a reason. Check:
- `orders.status = 'partially_approved'`
- `orders.partial_approval_metadata` JSON populated
- `refund_requests` has `status='approved'` with reason starting "Partial approval"
- `payments` has a `partial_approval_refund` row
- `order_audit_logs` has `status:partially_approved` + `refund.auto_approved` entries

### 8.8 AI summary (Phase 3)

Complete a test consultation order. Watch the queue log — `GenerateConsultationSummaryJob` should run within 10 s. Open the order as a prescriber — teal AI Summary card appears with 4-section structured markdown. Click "Regenerate" to test on-demand regen.

### 8.9 Repeat prescription (Phase 3)

As a customer, visit an order that's `delivered` → click "Request repeat prescription" → Phase 3 flow → new order created with `is_repeat=1`, `parent_order_id` set, re-assigned to a fresh prescriber.

### 8.10 Reorder reminder (Phase 4)

Issue a prescription with a `duration_days` of 28. Check:

```sql
SELECT * FROM prescription_reorder_reminders
WHERE prescription_id = <new-rx-id>;
```

One row per item, `remind_at` = issue_date + 2 + 28 − 7 = 23 days out. Test the email by setting `remind_at = CURDATE()` and dispatching `SendReorderReminderEmailsJob::dispatchSync()`.

---

## §9. Rollback

Every phase is individually rollback-safe. To back out everything at once:

```bash
git reset --hard HEAD~N    # N = number of commits you made during install
php artisan migrate:rollback --step=5
```

Composer + npm dependencies can be rolled back with `git checkout` on `composer.lock` and `package-lock.json` then `composer install && npm ci`. Built assets in `public/build` can be regenerated with `npm run build`.

Data written to the new tables/columns is destroyed by the migration rollback. Everything in the original schema is untouched.

---

## §10. Troubleshooting

| Symptom | Fix |
|---|---|
| `Spatie\Permission\Exceptions\UnauthorizedException` immediately on super-admin login | Re-run `RolesAndPermissionsSeeder` — the super-admin record didn't get the role |
| `can:staff.manage` middleware always denies | Make sure `SuperAdmin::$guard_name = 'super_admin'` (set in the patched model). Permissions are created with `guard_name=super_admin` |
| AI summary stays on "generating…" forever | Queue worker not running. Check `failed_jobs` table |
| 401 errors from Anthropic in logs | `ANTHROPIC_API_KEY` missing / wrong. Run `php artisan config:clear` |
| Reorder reminders don't spawn | Observer not registered — add the `Prescription::observe(...)` line to `AppServiceProvider::boot()` |
| "No duration found" log spam | Prescription items missing `duration_days` AND free-text `duration`. Either set at issue, or add `default_duration_days` column on `Product` and populate Wegovy/Mounjaro rows with 28 |
| Amendment charge email not sending | Queue worker not running. Also check `AI_ENABLED` — unrelated but often both get turned off together |
| Repeat order is assigned to the original doctor | You kept the old `ReOrderService` — the patched one runs `OrderAssignmentService::assignNewOrder()` after creation |
| Partial approval button missing on order page | You didn't include the modal. Add `@include('doctor.components.model.partial-approval-modal')` to your doctor order view and make sure the triggering button has `class="partial-approve-btn" data-order-id="…"` |
| Inertia pages return plain JSON in browser | `HandleInertiaRequests` middleware not applied. Merge `bootstrap/app.php.snippet` |
| SSR not building | `npm run build:ssr` should succeed. Check `vite.config.js` was overwritten cleanly |
| `/sitemap.xml` 404 | Route not registered. `routes/web.additions.php` wasn't appended to `routes/web.php` |
| Unauthorized 403 when regenerating AI summary | Prescriber must be assigned to the order (or it's unassigned). Expected behaviour |

---

## §11. What's NOT in this patch and why

### 2FA for back-office staff
Laravel Fortify gives it in ~30 minutes. Should ship BEFORE inviting the first non-super-admin staff member. Not gated as blocking — your current super admin is the only user.

### SuperPayments off-session mandates
"Silently re-bill the saved card when the prescriber amends" is not legal under UK PSD2/SCA unless the card was captured as a mandate at first checkout. Full mandate integration with SuperPayments is ~3 dev-days. The current implementation is compliant — patient gets an email + 24/48/72h reminders + the dispensary can't dispatch until they pay.

### Dispensary-side updates
Your dispensary portal runs on Livewire and hasn't been touched in any phase. Nothing's broken but the dispensary UI doesn't surface:
- "This is a repeat of order #X" flag
- "Prior Rx was superseded" indicator
- Partial-approval metadata

Low priority — the dispensary only needs to pack what the Rx says. But a once-over before the next dispensing cycle would be worth a half-day.

### SMS reminders
Email-only for reorder reminders. Adding SMS (Twilio / Vonage) is ~1 day but consent + opt-out / STOP handling adds real friction. Not worth it unless email deliverability becomes an issue.

### AI-driven triage / auto-approval
Deliberately left out. LLM should never be a clinical decision-maker. The AI summary is strictly assistive — surface red flags for a human clinician to consider. Don't let future product sessions drift here.

### Mobile app / PWA
The Inertia + React front-end is fully responsive and PWA-ready. Adding a manifest + service worker is half a day whenever you want. No native app is in scope.

---

## §12. Next phases in priority order

1. **2FA via Fortify** — ship before onboarding the first non-super-admin staff
2. **SuperPayments mandates** — true silent re-billing on amendments
3. **Dispensary-side indicators** — repeat / supersession / partial-approval badges in the Livewire portal
4. **Prescriber capacity forecasting** — use reorder reminder data to predict next week's Rx review volume for rostering
5. **Quarterly audit archive** — `order_audit_logs` grows unbounded; add a simple archive job once it gets into 7+ figures of rows

Ping the implementer when ready to scope any of these.
