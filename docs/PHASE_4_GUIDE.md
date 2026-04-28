# Phase 4 Migration Guide

Two features:

1. **Partial approval** — prescriber accepts a subset of basket items and the rest auto-refunds
2. **Reorder reminders** — auto-email patient ~1 week before their prescription runs out

Both build on Phase 2 + Phase 3 infrastructure. All additive.

---

## 1. Apply

```bash
cd /path/to/Weightloss-Centre-main
git checkout -b feature/phase-4-partial-approval-reminders
unzip weightlosscentre-phase4-patch.zip -d /tmp/p4
rsync -av /tmp/p4/phase4-patch/ ./
php artisan migrate
```

---

## 2. Hand-merge files

| Patch file | Action |
|---|---|
| `app/Http/Controllers/Doctor/DoctorOrderController.php.snippet` | Add the `use` imports + `partiallyApprove()` method to your existing DoctorOrderController |
| `app/Observers/RefundRequestObserver.php` | **Replaces** Phase 2 version — now recognises "Partial approval" prefix |
| `app/Providers/AppServiceProvider.php.snippet` | Add `Prescription::observe(PrescriptionObserver::class);` line |
| `routes/additions.php` | Contains three blocks — paste each into doctor.php, customer.php, console.php respectively |

---

## 3. Environment

Optional overrides for the reminder scheduler:

```env
# Reorder reminder settings — all have sensible defaults
REORDER_REMINDERS_ENABLED=true
REORDER_REMINDER_LEAD_DAYS=7     # remind 7 days before run-out
REORDER_SHIPPING_LAG_DAYS=2       # if no shipped_at, assume supply starts 2d after issue
```

---

## 4. Verify — partial approval

### Smoke test

1. As a customer, complete a consultation and add **multiple items** — e.g. 2× Wegovy + 1× supplement
2. Pay at checkout
3. As a prescriber, open the order
4. Click the new **"Partial approval"** button (next to Approve / Reject / Amend)
5. In the modal:
   - Untick the supplement (will be rejected + refunded)
   - Reduce Wegovy qty from 2 to 1
   - Enter a reason: *"Over-ordered — reducing to 1-month supply"*
6. The modal's live summary shows the refund amount
7. Submit

### Check

- `orders.status` = `partially_approved`
- `orders.partial_approval_metadata` contains the full snapshot
- `refund_requests` has a new row with `status='approved'` and `reason` starting with "Partial approval"
- `payments` has a new row with `payment_type='partial_approval_refund'`
- `order_audit_logs` has `status:partially_approved` and `refund.auto_approved` entries
- The order's item count is now correct — rejected items deleted

After partial approval the prescriber can proceed to **Prescribe** as normal on the remaining items, which generates the Rx + PDF + triggers the reorder reminders.

---

## 5. Verify — reorder reminders

### Smoke test

1. Issue a prescription with an item that has `duration: "4 weeks"` (or `duration_days: 28`)
2. Check the DB:

```sql
SELECT id, medication_name, duration_days, supply_started_at,
       expected_runout_at, remind_at, status
FROM prescription_reorder_reminders
WHERE prescription_id = <your-rx-id>;
```

Should be one row per prescription item with a `duration`, with:
- `supply_started_at` = the order's shipped/delivered date if available, else `issued_at + 2 days`
- `expected_runout_at` = `supply_started_at + duration_days`
- `remind_at` = `expected_runout_at - 7 days`
- `status` = `pending`

### Fire the email

To test without waiting 3+ weeks:

```sql
UPDATE prescription_reorder_reminders
SET remind_at = CURDATE()
WHERE id = <your-reminder-id>;
```

Then trigger the scheduler:

```bash
php artisan schedule:test       # pick reorder-reminders
# or to force it:
php artisan tinker
> \App\Jobs\SendReorderReminderEmailsJob::dispatchSync();
```

Customer receives the markdown email with a "Request repeat prescription" button → goes straight into the Phase 3 repeat flow.

### Customer UI

Visit `/customer/reminders/reorder` — shows:
- Upcoming reminders (colour-coded by urgency)
- Past dismissed / fulfilled reminders
- Dismiss buttons
- "Request repeat" CTA per reminder

---

## 6. How supply-start is estimated

The reminder has to guess when the patient ACTUALLY started taking the medication — we don't know for sure. Priority order:

1. **`orders.status_history` shows a `delivered` transition** — use that timestamp (ideal)
2. **`orders.status_history` shows a `shipped` transition** — use that timestamp
3. **Neither** — use `prescriptions.issued_at + REORDER_SHIPPING_LAG_DAYS` (default 2 days)

The 2-day fallback is conservative — better to remind slightly too early than too late and miss the window. You can tune that up to e.g. 3 days via `.env` if your dispatch is slower.

---

## 7. How dose duration is resolved

Each `prescription_item` can carry a duration. The scheduler resolves it in this order:

1. **`prescription_items.duration_days`** — integer, set explicitly (new in this patch). Fastest / most reliable.
2. **`products.default_duration_days`** — optional column on your Product model, if you choose to add it. Lets you say "every Mounjaro 5mg pen = 28 days of supply".
3. **Free-text `prescription_items.duration`** — parsed: `"4 weeks"` → 28, `"1 month"` → 30. See `config('reorder_reminders.duration_parsing')` for the map.

If none of these yields a duration, the item is simply skipped — no reminder spawned. The patient still gets the Phase 3 reorder button on their order page, they just don't get the auto-nudge.

**Recommendation:** add `default_duration_days` to your Product model via an `ALTER TABLE products ADD COLUMN default_duration_days SMALLINT` and populate Wegovy / Mounjaro rows with 28. That guarantees every GLP-1 prescription gets a clean reminder.

---

## 8. Audit trail

Every lifecycle event writes an `OrderAuditLog` entry:

| Action | When |
|---|---|
| `status:partially_approved` | Prescriber partially approves |
| `refund.auto_approved` | Phase 2 observer auto-approves the partial-approval refund |
| `reorder_reminders.spawned` | Prescription issued, reminders created |
| `reorder_reminders.cancelled` | Rx superseded by amendment — old reminders cancelled |
| `reorder_reminder.sent` | Daily scheduler sent the email |

Visible in the super-admin audit log view built in Phase 2 (`/super-admin/orders/{id}/audit`).

---

## 9. Interaction with earlier phases

- Partial approval refunds are **auto-approved** thanks to the updated Phase 2 `RefundRequestObserver` — no manual click needed
- Partial approval is **gated by `order.paid` middleware** — can't be performed on an unpaid order
- Partially-approved orders still need the **paid-before-review** check, already in place
- Reorder reminders tie into the **Phase 3 repeat flow** — the reminder's "Request repeat" button hits `/customer/consultation/reorder/{id}` which uses Phase 3's hardened ReOrderService
- Reminders for **superseded prescriptions** (from a Phase 2 amendment) are auto-cancelled by the PrescriptionObserver so the patient doesn't get a reminder about a dose that's been changed

---

## 10. Rollback

```bash
git reset --hard HEAD~1
php artisan migrate:rollback --step=1
```

The migration drops the `prescription_reorder_reminders` table and the two added columns — existing data untouched.

---

## 11. Troubleshooting

| Symptom | Cause | Fix |
|---|---|---|
| Partial approval button missing | You didn't include the modal partial | Add `@include('doctor.components.model.partial-approval-modal')` to the doctor order view |
| "Cannot partially approve — status is shipped" | Already past the prescriber queue | Expected — only usable on pending / awaiting_info orders |
| Reorder reminders not spawning | Observer not registered | Add the one-line `Prescription::observe(...)` to AppServiceProvider |
| "No duration found, skipping" log spam | Prescription items missing `duration_days` AND free-text `duration` | Either set `duration_days` when issuing, or populate `default_duration_days` on Product |
| Reminders fire on the wrong day | Clock on server wrong, or `remind_at` calculated from issue_at not delivery | Check `orders.status_history` — is there a `delivered` or `shipped` row? If not, reminders use the conservative fallback which fires slightly late |
| Customer got two reminders for the same med | Prescription was amended and both remained pending | Phase 4 observer auto-cancels on supersede — if you see this, check that your amendment flow sets `superseded_by_id` correctly (Phase 2 patched this) |

---

## 12. What's NOT in this patch

- **SMS reminders.** Email only. Adding SMS would be ~1 day (use Twilio, Vonage, etc.) but consent + STOP handling adds friction.
- **In-app push** for the patient portal. Worth building once you have a mobile app or PWA; skip for now.
- **Prescriber-side UI to see upcoming reorder volume.** Could be useful for capacity planning — not built, but the data is there if you want to add a widget on the clinical admin dashboard.
- **Auto-creating the repeat order** when the reminder fires. Deliberately left manual — patients might not need a refill (stopped treatment, moved GP, etc.). Let them decide.
