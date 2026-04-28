# Migration Guide — Applying the Merged Patch

This patch adds Inertia.js + React 19 + TypeScript to your existing Laravel 11 application **without removing anything**. Your Livewire, Blade templates, admin/doctor/dispensary portals, and legacy `/consultation` flow all keep working. The new Weight Loss flow lives alongside them at `/weight-loss/*`.

---

## 0. Backup first

```bash
cd /path/to/Weightloss-Centre-main
git status                 # make sure you're on a clean branch
git checkout -b feature/inertia-wl-redesign
```

---

## 1. Copy the patch files

Unzip the deliverable and copy (or `rsync`) its contents over your project root. Existing files are overwritten; new files are added.

```bash
unzip weightlosscentre-merged-patch.zip -d /tmp/patch
rsync -av /tmp/patch/ /path/to/Weightloss-Centre-main/
```

**Files overwritten by the patch:**

| File | Reason |
|---|---|
| `composer.json` | Adds `inertiajs/inertia-laravel`, `tightenco/ziggy`, `spatie/laravel-sitemap` |
| `package.json` | Adds React, Inertia, Radix, Framer Motion, TypeScript |
| `vite.config.js` | Enables React + SSR bundling |
| `tailwind.config.js` | Brand tokens (teal/navy) + shadcn HSL tokens |
| `postcss.config.js` | Standard PostCSS pipeline |
| `resources/css/app.css` | Design tokens + reduced-motion rule |
| `public/robots.txt` | SEO-friendly rules |
| `app/Models/ConsultationQuestion.php` | Adds `flow`/`section`/`meta` fillables and casts |

**Files added (new):**

| File | Purpose |
|---|---|
| `tsconfig.json` | TypeScript strict config with `@/` alias |
| `resources/views/app.blade.php` | Inertia root template with pre-rendered SEO |
| `resources/js/app.tsx` | Inertia client entry |
| `resources/js/ssr.tsx` | Inertia SSR entry |
| `resources/js/bootstrap.ts` | Axios / CSRF bootstrap |
| `resources/js/Layouts/PublicLayout.tsx` | Shared public header/footer |
| `resources/js/Components/*` | SEO, ProgressBar, FormPrimitives |
| `resources/js/Pages/WeightLoss/*.tsx` | 7 flow pages |
| `resources/js/types/index.d.ts` | TS types |
| `resources/js/lib/utils.ts` | `cn`, `formatGBP`, `bmi` |
| `app/Http/Middleware/HandleInertiaRequests.php` | Shared Inertia data |
| `app/Http/Controllers/WeightLoss/*.php` | 7 flow controllers |
| `app/Http/Controllers/Website/SitemapController.php` | Dynamic `/sitemap.xml` |
| `app/Http/Requests/WeightLoss/*.php` | 5 form requests |
| `app/Services/SeoService.php` | SEO + schema.org helpers |
| `app/Services/WeightLossFlowService.php` | Flow orchestration |
| `config/seo.php` | SEO / sitemap config |
| `database/migrations/2026_04_24_000001_add_flow_and_section_to_consultation_questions.php` | Non-breaking schema add |
| `database/seeders/WeightLossConsultationSeeder.php` | 12 sections × ~40 questions |
| `routes/web.additions.php` | New routes + 301 redirects (manually merge into `routes/web.php`) |
| `bootstrap/app.php.snippet` | Exact bootstrap changes needed |

---

## 2. Merge `bootstrap/app.php`

Open `bootstrap/app.php.snippet` and copy the `$middleware->web(append: [...])` block into your real `bootstrap/app.php`. If you have other middleware in that callback, keep them — just add `HandleInertiaRequests::class` to the `web` group.

---

## 3. Merge `routes/web.php`

Append the contents of `routes/web.additions.php` to the end of your existing `routes/web.php`. Also add the new `use` statements at the top. The additions file is entirely additive — nothing you already have is touched.

---

## 4. Install dependencies

```bash
composer update
npm install
```

Publish the Inertia config and the Ziggy JS helper if you haven't before:

```bash
php artisan inertia:middleware   # skips if already registered
php artisan ziggy:generate        # optional — we read at runtime via shared props
```

---

## 5. Database migration + seed

```bash
php artisan migrate
php artisan db:seed --class=WeightLossConsultationSeeder
```

The migration is non-destructive — it only *adds* `flow`, `section`, `meta` columns and an index to `consultation_questions`. Existing rows get `flow = weight_loss` (the default), `section = null`. The seeder is **idempotent** — re-running it will not duplicate questions.

---

## 6. Environment variables

Add these to your `.env`:

```env
# Inertia SSR
VITE_APP_NAME="${APP_NAME}"

# Site SEO defaults (optional — sensible defaults are in config/seo.php)
SITE_PHONE="01623 572757"
SITE_EMAIL="info@myweightlosscentre.co.uk"

# Payment processor — keep your existing SuperCheckout / Stripe keys
# The new flow reads them from services.supercheckout.public_key or services.stripe.key
```

---

## 7. Build assets

**Dev:**

```bash
npm run dev              # client bundle with HMR
php artisan serve
```

**Production:**

```bash
npm run build            # builds both client AND SSR bundle
```

To actually run SSR in production (optional but recommended for SEO):

```bash
php artisan inertia:start-ssr
```

Or keep it running with Supervisor — sample config in `SEO_STRATEGY.md` §5.

---

## 8. Smoke test the new flow

Visit these URLs in order — you should see React pages render inside the public layout:

1. `/weight-loss/questionnaire` — section-based questionnaire
2. `/weight-loss/video-verification` — video gate
3. `/weight-loss/verify` — Yoti placeholder
4. `/weight-loss/upsell` — supplements picker
5. `/weight-loss/order-review` — summary
6. `/weight-loss/payment` — payment (stub card form until you wire Stripe Elements)
7. `/weight-loss/complete/{order}` — receipt

Check `/sitemap.xml` returns XML, `/robots.txt` serves correctly, and legacy `/consultation/index` 301-redirects to `/weight-loss/questionnaire`.

---

## 9. Wire the real payment processor

The payment page intentionally uses a stub token. Before going live:

1. Open `resources/js/Pages/WeightLoss/Payment.tsx`
2. Replace the placeholder card form block (marked with a dashed border and comment) with Stripe Elements or your SuperCheckout widget
3. After the processor returns a token, set `form.data.payment_token` and submit
4. Server-side, `PaymentController::store` calls `WeightLossFlowService::commit` which uses your existing `ConsultationService::processConsultationOrder` — no changes needed there

---

## 10. Rollback procedure

Because the patch is additive:

- Revert the routes additions → old `/consultation/*` flow is instantly the default again
- Revert the migration → `php artisan migrate:rollback --step=1`
- Remove the seeded WL questions → `ConsultationQuestion::where('flow', 'weight_loss')->whereNotNull('section')->delete()`
- Revert `bootstrap/app.php` middleware change → Inertia stops serving, no other impact

---

## 11. Troubleshooting

| Symptom | Fix |
|---|---|
| `Class "Inertia\Middleware" not found` | Run `composer update`; make sure `inertiajs/inertia-laravel` is in `composer.json` require |
| `route() is not defined` in React | Verify `HandleInertiaRequests::share()` returns `ziggy`, and `@routes` is in `app.blade.php` head |
| Tailwind classes missing | Check `tailwind.config.js` `content` array includes `./resources/js/**/*.{js,jsx,ts,tsx}` |
| Blank page, console error re: `Head` | Make sure `@viteReactRefresh` and `@vite([...])` come BEFORE `@inertiaHead` in `app.blade.php` |
| SSR build fails on `lucide-react` | Already handled in `vite.config.js` via `ssr.noExternal` |
| Legacy `/consultation` links broken | They're not overridden — the original routes still exist. The permanentRedirect lines only cover specific legacy paths |
