<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * Dynamic XML sitemap for SEO.
 *
 * Served at /sitemap.xml — cached for 6 hours to keep this cheap under crawl
 * load. The sitemap references static brand/service routes plus live product
 * slugs out of the database.
 */
class SitemapController extends Controller
{
    public function index(Request $request): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHours(6), function () {
            return $this->buildXml();
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    protected function buildXml(): string
    {
        $baseUrl = rtrim(config('app.url'), '/');
        $urls = [];

        // Static routes from config
        foreach (config('seo.sitemap.static_routes', []) as $path => $meta) {
            $urls[] = [
                'loc' => $baseUrl . $path,
                'lastmod' => now()->toAtomString(),
                'changefreq' => $meta['changefreq'] ?? 'monthly',
                'priority' => $meta['priority'] ?? 0.5,
            ];
        }

        // Dynamic product routes (if enabled and Product model supports slugs)
        if (config('seo.sitemap.include_products') && class_exists(Product::class)) {
            try {
                $products = Product::query()
                    ->where('status', 1)
                    ->when(\Schema::hasColumn('products', 'slug'), fn ($q) => $q->whereNotNull('slug'))
                    ->get();

                foreach ($products as $product) {
                    $slug = $product->slug ?? $product->id;
                    $urls[] = [
                        'loc' => "{$baseUrl}/products/{$slug}",
                        'lastmod' => ($product->updated_at ?? now())->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => 0.7,
                    ];
                }
            } catch (\Throwable $e) {
                // Fail gracefully — static sitemap still works if products table shape varies.
                report($e);
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $u) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1) . "</loc>\n";
            $xml .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            $xml .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $u['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }
}
