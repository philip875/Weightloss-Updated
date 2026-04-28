# SEO Strategy — What the Patch Gives You

This merged codebase is built to be **SEO-first** across three axes: server-rendered HTML for bots, rich structured data for rich snippets, and Core Web Vitals compliance for ranking signals. Each is explained below, with the exact files doing the work.

---

## 1. Server-rendered HTML for every public page

### The problem

React SPAs return an empty `<div id="app"></div>` to bots that don't execute JavaScript. Google *does* render JS, but Bing, DuckDuckGo, LinkedIn, Facebook, Twitter, and half the long-tail crawlers don't. Without SSR, organic rankings die.

### The fix — Inertia SSR

- `resources/js/ssr.tsx` runs the React tree through `renderToString()` in Node
- `npm run build` produces both `public/build/` (client) and `bootstrap/ssr/` (SSR)
- `php artisan inertia:start-ssr` starts a Node process on localhost:13714
- Each request to Laravel calls the SSR service, which returns pre-rendered HTML
- Bots see real content; users hydrate the same HTML into an SPA seamlessly

### Supervisor config (production)

```ini
[program:inertia-ssr]
process_name=%(program_name)s
command=php /var/www/myweightlosscentre/artisan inertia:start-ssr
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/log/inertia-ssr.log
```

### Blade-level fallback

Even if SSR is temporarily down, `resources/views/app.blade.php` pre-renders all critical SEO meta tags directly from the Inertia shared props (via `HandleInertiaRequests::share()['seo']`). So `<title>`, `<meta description>`, OG, Twitter Card, JSON-LD all appear in the first-byte HTML regardless of SSR state.

---

## 2. Per-page meta, canonical, robots

Every controller can set its own SEO payload via `SeoService`:

```php
public function show(Request $request): Response
{
    $this->seo->set([
        'title' => 'Mounjaro (Tirzepatide) — Weight Loss Treatment',
        'description' => 'Prescription Mounjaro weight loss injections …',
        'canonical' => url('/weight-loss/mounjaro'),
        'og_image' => asset('front-end/images/mounjaro-og.jpg'),
    ]);
    return Inertia::render('WeightLoss/Mounjaro', [...]);
}
```

On the client, pages can *further* override or add schema using the `<SEO />` component:

```tsx
<SEO
    title="Mounjaro Weight Loss Treatment"
    description="..."
    jsonLd={productSchemaForMounjaro}
/>
```

Because Inertia's `Head` uses `head-key`, duplicate tags are automatically deduped — no memory leaks across page transitions.

### Privacy-sensitive pages auto-noindex

Every step of the new consultation flow (`/weight-loss/questionnaire` through `/payment`) sets `robots: noindex, nofollow` in the controller. Only the brochure/marketing pages are indexable. `public/robots.txt` reinforces this at the crawler level with `Disallow:` directives for the flow steps, admin portals, and API.

---

## 3. Structured data (JSON-LD)

`SeoService` has builders for every schema type Google cares about:

| Method | Schema | When to use |
|---|---|---|
| `organizationSchema()` | `MedicalOrganization` | Shared site-wide by default |
| `productSchema($data)` | `Product` + `Offer` | Medication + blood test product pages |
| `articleSchema($data)` | `Article` | Blog / educational content |
| `breadcrumbSchema($items)` | `BreadcrumbList` | Category → subcategory → product |
| `faqSchema($faqs)` | `FAQPage` | Service pages with FAQs → rich snippets in SERP |

Example — the Weight Loss brochure page controller:

```php
$this->seo->set([
    'title' => 'Weight Loss Medication — Mounjaro, Wegovy',
    'description' => '...',
    'json_ld' => [
        $this->seo->organizationSchema(),
        $this->seo->productSchema([
            'name' => 'Mounjaro (Tirzepatide)',
            'description' => 'GLP-1 weight loss injection',
            'image' => asset('front-end/images/mounjaro.jpg'),
            'price' => '149.00',
            'url' => url('/weight-loss/mounjaro'),
        ]),
        $this->seo->faqSchema([
            ['question' => 'How does Mounjaro work?', 'answer' => '...'],
            ['question' => 'Who is eligible?', 'answer' => '...'],
        ]),
    ],
]);
```

All three schemas appear in the `<head>` as a single `<script type="application/ld+json">` block. Google Search Console will pick them up within 24–48 hours of indexing.

### Test with

- Google Rich Results Test: https://search.google.com/test/rich-results
- Schema.org validator: https://validator.schema.org/
- Bing Webmaster Tools Markup Validator

---

## 4. Dynamic sitemap + robots.txt

### `/sitemap.xml`

- Served by `SitemapController`, cached for 6 hours via `Cache::remember`
- Static marketing routes defined in `config/seo.php`
- Dynamic product slugs loaded from the `products` table (gracefully handles schema variation)

When you add a new indexable route, update `config/seo.php`:

```php
'static_routes' => [
    '/' => ['priority' => 1.0, 'changefreq' => 'weekly'],
    '/weight-loss' => ['priority' => 0.95, 'changefreq' => 'weekly'],
    // ...your new page:
    '/glp-1-explained' => ['priority' => 0.7, 'changefreq' => 'monthly'],
],
```

Then warm the cache:

```bash
php artisan cache:forget sitemap.xml
curl https://myweightlosscentre.co.uk/sitemap.xml
```

Submit the sitemap in:

- Google Search Console → Sitemaps → `https://myweightlosscentre.co.uk/sitemap.xml`
- Bing Webmaster Tools → Sitemaps

### `/robots.txt`

- Allows all marketing pages
- Blocks admin/doctor/dispensary/customer back-office
- Blocks in-flight consultation steps (user-specific, not indexable)
- References the sitemap

---

## 5. Core Web Vitals

All three CWV metrics are addressed:

### LCP (Largest Contentful Paint) < 2.5s

- SSR means the largest text element / hero image renders in first-byte HTML, not after JS hydration
- Fonts preconnected in `app.blade.php`: `<link rel="preconnect" href="https://fonts.bunny.net">`
- Tailwind's JIT output is tiny — typical CSS bundle is 15–25kb gzipped
- Vite code-splits by Inertia page automatically, so `/weight-loss/questionnaire` only ships its own JS

### INP (Interaction to Next Paint) < 200ms

- React 19's automatic batching cuts re-render work
- Forms use `useForm()` which debounces updates
- Framer Motion animations use GPU-accelerated transforms (`translate`, `opacity`)

### CLS (Cumulative Layout Shift) < 0.1

- All images should include explicit `width` / `height` attributes (enforce in code review)
- Fonts declared with `font-display: swap` via Google Fonts API
- `prefers-reduced-motion` rule in `app.css` disables animations for users who opt out

### Measure

```bash
npx @unlighthouse/cli --site https://myweightlosscentre.co.uk
```

Or in production, enable the Chrome UX Report integration in Google Search Console.

---

## 6. 301 redirects — preserve existing SEO juice

The patch adds `Route::permanentRedirect()` from every legacy consultation URL to its new equivalent. This matters because:

1. Any existing backlinks pointing at `/consultation/questions` etc. pass 90–99% of their link equity through a 301
2. Google Search Console will update the indexed URL within a crawl cycle (usually 2–4 weeks)
3. Bookmarks and email links keep working

If you have other legacy URLs not in the list (check Google Search Console → Pages → Indexed), add them to `routes/web.php`:

```php
Route::permanentRedirect('/old-path', '/new-path');
```

---

## 7. Internationalisation (future)

The codebase is structured to accept `hreflang` tags later — `SeoService::defaults()` just needs an extra branch:

```php
'hreflang' => [
    'en-GB' => config('app.url') . $request->getRequestUri(),
    'en-US' => 'https://us.myweightlosscentre.co.uk' . $request->getRequestUri(),
],
```

Render in `app.blade.php`:

```blade
@foreach($page['props']['seo']['hreflang'] ?? [] as $lang => $url)
    <link rel="alternate" hreflang="{{ $lang }}" href="{{ $url }}">
@endforeach
```

Not needed for launch — flagged here so nobody paints themselves into a corner later.

---

## 8. Monitoring checklist post-launch

Day 1:
- [ ] Verify `/sitemap.xml` loads and contains real URLs
- [ ] Submit sitemap in Search Console + Bing Webmaster Tools
- [ ] Run Google Rich Results Test on `/weight-loss`, `/weight-loss/mounjaro`, `/blood-tests`
- [ ] Screaming Frog crawl of the whole site — check for 404s or missing meta

Week 1:
- [ ] Check Google Search Console → Performance → new consultation URLs appearing
- [ ] Check Core Web Vitals in Search Console → Experience
- [ ] Verify 301 redirects aren't chained (a → b → c loses link equity)

Ongoing:
- [ ] Watch for manual actions / coverage warnings in Search Console
- [ ] Track top 20 keywords monthly in a SERP tracker (Ahrefs / Semrush)
- [ ] Refresh the sitemap cache when you publish new content: `php artisan cache:forget sitemap.xml`
