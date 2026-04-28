# Phase 2 Migration Guide

This patch closes the 5 gaps from the audit, adds the order audit button, and ships a role-gated revenue analytics dashboard.

Everything here is additive — nothing existing gets removed or broken. It sits on top of the Phase 1 (Inertia + new WL flow) patch.

---

## 0. What's in this patch

| # | Feature | Files |
|---|---|---|
| 1 | Super admin / staff / roles + permissions | `StaffController`, `RoleController`, `StaffStore/UpdateRequest`, `RolesAndPermissionsSeeder`, Blade views |
| 2 | Amendment → new Prescription record | `OrderAmendmentService` (replaced), `Prescription` (replaced), supersede migration |
| 3 | Auto-notify + reminders for amendment charges | `AmendmentChargeDueMail`, `NotifyAmendmentChargeJob`, `SendAmendmentReminderJob`, email template |
| 4 | Auto-approve amendment refunds | `RefundRequestObserver`, updated `config/refunds.php` |
| 5 | Paid-before-review gate | `EnsureOrderIsPaid` middleware + routes wiring |
| 6 | Order audit log UI | `OrderAuditController`, `audit.blade.php`, `_audit-button.blade.php` |
| 7 | Revenue analytics (finance-only) | `RevenueAnalyticsService`, `RevenueAnalyticsController`, `revenue.blade.php` |
| 8 | Prescriber analytics gated by clinical permission | `PrescriberAnalyticsController` (replaced) |

---

## 1. Apply the patch

```bash
cd /path/to/Weightloss-Centre-main
git checkout -b feature/phase-2-rbac-amendments
unzip weightlosscentre-phase2-patch.zip -d /tmp/p2
rsync -av /tmp/p2/phase2-patch/ ./
```

---

## 2. Merge the snippets (these files overwrite targets, OR need manual append)

| File | Action |
|---|---|
| `bootstrap/app.php.snippet` | Merge into your real `bootstrap/app.php` — add the `order.paid` alias + Spatie aliases alongside the Phase 1 Inertia middleware |
| `app/Providers/AppServiceProvider.php.snippet` | Add one line to `boot()`: `RefundRequest::observe(RefundRequestObserver::class);` |
| `routes/superadmin.additions.php` | Append to your `routes/superadmin.php` inside the `auth:super_admin` group |
| `routes/doctor.modifications.php` | Read the instructions — add `->middleware('order.paid')` to 4 prescriber endpoints |
| `routes/console.additions.php` | Append to your `routes/console.php` |

---

## 3. Database

```bash
php artisan migrate
```

Two new migrations run:

- `2026_04_25_000001_add_is_active_to_super_admins` — lets you suspend back-office users
- `2026_04_25_000002_add_superseded_to_prescriptions_and_payment_due_to_orders` — regulatory supersede chain + reminder timer columns

Then seed the roles + permissions:

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

This creates the 5 default roles (super-admin, admin, finance, support, clinical-admin) plus ~20 permissions, and auto-assigns `super-admin` to every existing SuperAdmin row so you don't get locked out.

---

## 4. Environment

Add to `.env` (all optional — sensible defaults in configs):

```env
# Rejection admin fee (already in Phase 1, re-confirmed here)
REFUND_ADMIN_FEE_GBP=10.00

# Auto-approve amendment refunds on creation?
REFUND_AUTO_APPROVE_AMENDMENTS=true
```

---

## 5. Queue + scheduler

The new jobs (`NotifyAmendmentChargeJob`, `SendAmendmentReminderJob`) use Laravel's queue. Make sure your queue worker is running:

```bash
php artisan queue:work --tries=3 --timeout=60
```

And the scheduler, so the reminder sweep fires hourly. Add to your crontab on the server:

```bash
* * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
```

Or run with Supervisor:

```ini
[program:mwlc-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/mwlc/artisan queue:work --tries=3 --timeout=60
autostart=true
autorestart=true
numprocs=2
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/mwlc-queue.log
```

---

## 6. Verify

### 6.1 Staff management

1. Log in as your existing super admin
2. Visit `/super-admin/staff` — you should see yourself listed with the `super-admin` role
3. Click "+ Add staff member", create a test account, pick role = `support`
4. Log out, log in as the test account
5. Confirm you can see orders but cannot see `/super-admin/analytics/revenue` (403)
6. Cannot see the "Delete" or "Suspend" actions on staff list (hidden by `@can('staff.manage')`)

### 6.2 Role matrix

Visit `/super-admin/roles` — you should see the permission matrix. Try creating a custom role, assigning it a subset of permissions, and assigning it to a staff member.

### 6.3 Amendment writes new Rx

1. As a prescriber, approve then prescribe a test order
2. Confirm a Prescription PDF is generated and emailed to the configured RxRecipients
3. Now amend that order with a different item
4. Check the database:

```sql
SELECT id, prescription_number, order_id, superseded_by_id, superseded_at
FROM prescriptions WHERE order_id = <id>
ORDER BY issued_at;
```

You should see TWO rows — the original with `superseded_by_id` pointing at the newer one, and the newer one with `superseded_by_id = NULL`.

### 6.4 Amendment charge notification

After amending an order upward:
1. Check the `order_audit_logs` table for an `amendment.charge.notified` entry
2. The customer receives the "Action needed — £X payment" email
3. Their order page at `/customer/prescribe/orders/{id}` shows the pending charge

Wait 24h (or manually update `last_amendment_reminder_at` to 25h ago) and run:

```bash
php artisan schedule:run
```

The reminder job fires and sends email #2.

### 6.5 Auto-approved refund

Amend an order downward (cheaper item). Check:

```sql
SELECT id, status, refund_amount, reason, approved_at, approved_by
FROM refund_requests
ORDER BY id DESC LIMIT 1;
```

`status` should be `approved`, `approved_at` set, `approved_by` null (auto).

### 6.6 Paid-before-review gate

Create an unpaid order (status=pending, no payment record). Try to approve/prescribe it as a prescriber. You should get an error:

> "This order has not been paid by the customer yet. Clinician actions are blocked until payment is received."

### 6.7 Order audit button

Open any order in the super-admin panel. Click "Audit log" (the new button) → you should see the full chronological action list with actor, status transitions, and metadata.

### 6.8 Revenue dashboard

Log in as a user with `analytics.revenue` permission (super-admin or finance). Visit `/super-admin/analytics/revenue`:
- Gross/net revenue tiles
- Daily revenue line chart
- Last-12-months bar chart
- Payment status split doughnut
- Top products table

Log in as `support` user. Same URL should return 403. Visit `/super-admin/prescribers/analytics` — that works (clinical) but revenue tab does not.

---

## 7. Role → permission summary

| Permission | super-admin | admin | finance | support | clinical-admin |
|---|:-:|:-:|:-:|:-:|:-:|
| `staff.view` | ✓ | ✓ | | | |
| `staff.manage` | ✓ | | | | |
| `roles.manage` | ✓ | | | | |
| `orders.view` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `orders.update` | ✓ | ✓ | | ✓ | |
| `orders.reassign` | ✓ | ✓ | | | ✓ |
| `refunds.view` | ✓ | ✓ | ✓ | | |
| `refunds.approve` | ✓ | ✓ | ✓ | | |
| `audit.view` | ✓ | ✓ | ✓ | ✓ | ✓ |
| `analytics.clinical` | ✓ | ✓ | ✓ | ✓ | ✓ |
| **`analytics.revenue`** | ✓ | | ✓ | | |
| `products.view` | ✓ | ✓ | | ✓ | |
| `products.manage` | ✓ | ✓ | | | |
| `prescribers.view` | ✓ | ✓ | | | ✓ |
| `prescribers.manage` | ✓ | ✓ | | | ✓ |
| `prescribers.workload` | ✓ | ✓ | | | ✓ |
| `customers.view` | ✓ | ✓ | ✓ | ✓ | |
| `customers.manage` | ✓ | ✓ | | ✓ | |

Highlight: **only super-admin + finance see `analytics.revenue`.** Support + clinical-admin can see prescriber KPIs but not a single £ figure.

---

## 8. Rollback

Same pattern as Phase 1:

```bash
git reset --hard HEAD~1
php artisan migrate:rollback --step=2
```

The new tables / columns drop cleanly. Existing data is untouched — the `role` / `permission` tables remain (they were from Phase 1's existing Spatie migration) but empty if you haven't used them.

---

## 9. Known caveats

- **Email templating** — `amendment-charge-due.blade.php` uses `@component('mail::message')` Markdown mail. Requires Laravel's default mail themes published. If you've never run `php artisan vendor:publish --tag=laravel-mail`, do it once.
- **Queue worker MUST be running** for the amendment-charge email to send. Without it, the job stays in `jobs` table queued.
- **Existing orders** created before the migration have `payment_due_at = NULL` and `amendment_reminder_count = 0`. That's fine — the reminder job skips orders without a pending amendment charge.
- **The `prescribers.analytics` existing view** may show columns you no longer want visible to non-finance roles. If your Blade template references `$totals['revenue']` or similar, wrap those with `@if($can_see_revenue)` — the controller passes that flag in now.
- **SuperAdmin soft-delete** — if your app uses soft deletes on super admins elsewhere, the StaffController::destroy hard-deletes. Swap for `->delete()` → `->forceDelete()` or add SoftDeletes to the model as preferred.

---

## 10. Troubleshooting

| Symptom | Fix |
|---|---|
| `Spatie\Permission\Exceptions\UnauthorizedException` immediately on login | Re-run `RolesAndPermissionsSeeder` — super-admin account never got the role |
| `can:staff.manage` middleware always denies | Check guard — permissions are created with `guard_name=super_admin`. If Spatie falls back to `web`, permissions won't resolve. Make sure `SuperAdmin::$guard_name = 'super_admin'` (we set this) |
| Amendment doesn't issue new Rx | Check queue worker is running; also check storage log — `PrescriptionService::issue` may be throwing (PDF render issue) |
| Reminder emails never send | Check cron is running `schedule:run`; test: `php artisan schedule:test` and pick the `amendment-reminders` job |
| Revenue numbers look off | `RevenueAnalyticsService` filters by `payment_type in ('original', null, 'amendment_additional')`. If your app uses custom payment types, update the service |

---

## 11. What's explicitly NOT in this patch

- **Off-session card mandates** for true silent re-billing. UK law (PSD2/SCA) makes this a much bigger piece of work — you need SuperPayments' mandate product or Stripe SetupIntent + off-session confirmation flow. Raise as a separate phase if business requires.
- **Two-factor auth for super admins.** Worth doing before onboarding your first non-super-admin staff member. Laravel Fortify gives it in ~30 minutes.
- **Dispensary role-gating.** The Spatie system in place supports this trivially — but your existing `dispensary` guard isn't mapped to the same permission set. Add if needed.
- **Audit log retention policy.** `order_audit_logs` grows unbounded. Regulator-wise that's fine, but add a quarterly archive job if the table ever gets unwieldy.
