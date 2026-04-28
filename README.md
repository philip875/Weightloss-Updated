# MyWeightLossCentre — Consolidated Overlay Patch

**Dev-team handoff package.** Drops on top of `Weightloss-Centre-main` (Laravel 11 + Livewire/Blade + MySQL).

---

## What's inside

A single consolidated patch combining 4 phases of work, with file conflicts pre-resolved:

| Phase | Theme | Highlights |
|---|---|---|
| 1 | SEO + Inertia redesign | Inertia.js + React 19 + SSR, new WL consultation flow, sitemap + JSON-LD, 301 redirects from legacy URLs |
| 2 | RBAC + audit + analytics | Super admin / staff / roles / permissions, revenue analytics (finance-only), order audit viewer, amendment → new Rx, amendment charge reminders, auto-approve amendment refunds, paid-before-review gate |
| 3 | Repeats + AI summary | Repeat prescription with parent linkage + re-assignment + audit, AI consultation summary (Anthropic / OpenAI / stub), regenerate endpoint |
| 4 | Partial approval + reorder reminders | Partial approval flow (modal + service + auto-refund), reorder reminder scheduler tied to prescription duration, customer reminder UI |

Everything is additive. Nothing in the existing codebase is removed or behaviourally changed except where explicitly called out in the guide.

---

## Start here

1. **Read `docs/MASTER_GUIDE.md`** — the single source of truth for installation, verification, and rollback.
2. Read `docs/CHANGELOG.md` for a phase-by-phase diff of what was added.
3. Phase-specific guides (`PHASE_2_GUIDE.md`, etc) remain as supplementary reference for deeper explanation of individual subsystems — useful if a feature ever needs debugging in isolation.

---

## Quick install cheat sheet

```bash
cd /path/to/Weightloss-Centre-main
git checkout -b feature/consolidated-overlay

# 1. Apply the overlay
unzip weightlosscentre-final-patch.zip -d /tmp/final
rsync -av /tmp/final/final-patch/ ./

# 2. Dependencies
composer update
npm install
npm run build

# 3. Merge 5 snippet files by hand (see MASTER_GUIDE §3)
# 4. Merge 6 route files (see MASTER_GUIDE §4)

# 5. Database
php artisan migrate
php artisan db:seed --class=RolesAndPermissionsSeeder

# 6. Environment — add to .env (see MASTER_GUIDE §5)

# 7. Queue + scheduler
php artisan queue:work --tries=3 --timeout=120 &
# + crontab: * * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1

# 8. Verify
php artisan route:list | grep -E 'staff|roles|audit|analytics|partially-approve|ai-summary|reminders'
```

---

## File layout

```
final-patch/
├── README.md                              ← you're here
├── docs/
│   ├── MASTER_GUIDE.md                    ← start here
│   ├── CHANGELOG.md                       ← phase-by-phase diff
│   ├── MIGRATION_GUIDE.md                 ← supplementary: Phase 1 details
│   ├── PHASE_2_GUIDE.md                   ← supplementary: RBAC + audit + analytics
│   ├── PHASE_3_GUIDE.md                   ← supplementary: repeat flow + AI summary
│   ├── PHASE_4_GUIDE.md                   ← supplementary: partial approval + reorder reminders
│   ├── SEO_STRATEGY.md                    ← reference: SEO rationale + targets
│   └── STAGED_ROADMAP.md                  ← reference: rollout sequencing
├── app/                                   ← controllers, services, models, middleware, jobs, mail, observers
├── bootstrap/app.php.snippet              ← merge into bootstrap/app.php
├── config/                                ← new config files (ai, refunds, reorder_reminders, seo)
├── database/
│   ├── migrations/                        ← 6 new migrations, all additive + nullable
│   └── seeders/
│       └── RolesAndPermissionsSeeder.php  ← run once after migrate
├── package.json                           ← adds React 19, Inertia, Radix, Tailwind, TS
├── composer.json                          ← adds inertiajs/inertia-laravel, spatie/laravel-sitemap, tightenco/ziggy
├── public/robots.txt
├── resources/
│   ├── css/app.css                        ← Tailwind 3 entry
│   ├── js/                                ← React + Inertia SSR bundle
│   └── views/                             ← Blade views for admin + customer + doctor + email
├── routes/                                ← 6 additions files
├── tailwind.config.js
├── tsconfig.json
└── vite.config.js                         ← Vite + SSR dual bundle
```

Every PHP file is lint-clean.

---

## Scope + non-goals

**In scope:**
- New patient-facing WL consultation flow (Inertia + React)
- Back-office RBAC with 5 default roles + permission matrix
- Revenue analytics (gated to finance + super-admin)
- Prescriber analytics (gated to clinical roles)
- Full audit viewer per order
- Amendment → new Rx with supersession chain
- Amendment charge reminders (24 / 48 / 72 h)
- Auto-approved amendment + partial-approval refunds
- Paid-before-review gate on prescriber actions
- Repeat prescription flow with parent linkage + re-assignment
- Partial approval (subset accept + auto-refund)
- AI consultation summary (async, pluggable provider)
- Reorder reminders tied to prescription duration
- SEO: sitemap, JSON-LD schemas, Core Web Vitals, 301 redirects

**NOT in scope (see MASTER_GUIDE §11 for rationale):**
- 2FA for back-office staff — should ship before the first non-super-admin logs in
- SuperPayments off-session mandates for silent amendment re-billing
- Dispensary-side updates for repeat / supersession indicators
- SMS reminders (email only)
- Anything that makes the AI summary a clinical *decision* rather than an *assist*

---

## Compliance highlights

- **AI summary is assistive, not decisional.** System prompt explicitly forbids clinical recommendations. UI shows an "Assistive — prescriber remains responsible" badge.
- **PII leaves your stack for the AI call.** Add Anthropic / OpenAI to your ROPA and privacy notice.
- **No silent re-billing.** Amendment top-ups go through customer-initiated repayment (PSD2 / SCA compliant). True off-session charging is a separate integration (~3 days).
- **Immutable audit trail.** Every state change writes `order_audit_logs` entries — never updated, never deleted.
- **Supersession chain.** When a prescription is amended, the old Rx row is marked `superseded_by_id` / `superseded_at` and a new Rx is issued. Full chain of clinical decisions is reconstructable at any timestamp.
