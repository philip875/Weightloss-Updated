<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

/**
 * Central SEO service.
 *
 * Every controller can inject and call ->for($page, $overrides) which returns
 * a full SEO payload. HandleInertiaRequests shares the current payload with
 * the Blade root so head tags are always complete — critical for crawlers that
 * don't execute JS.
 */
class SeoService
{
    /**
     * Runtime overrides set by controllers via ->set().
     */
    protected array $runtime = [];

    /**
     * Set page-specific SEO data (called from controllers).
     */
    public function set(array $seo): self
    {
        $this->runtime = array_merge($this->runtime, $seo);
        return $this;
    }

    /**
     * Build the defaults payload shared to the root Blade.
     */
    public function defaults(Request $request): array
    {
        $siteName = config('app.name', 'My Weight Loss Centre');
        $baseUrl = rtrim(config('app.url'), '/');
        $url = $baseUrl . $request->getRequestUri();

        $default = [
            'title' => $siteName,
            'description' => 'Regulated UK online pharmacy offering medically-supervised weight loss, hormone therapy, and blood testing. Prescribing governed by GPhC-registered clinicians.',
            'keywords' => 'weight loss, Mounjaro, Wegovy, GLP-1, online pharmacy UK, blood tests, HRT, TRT',
            'canonical' => $url,
            'robots' => app()->environment('production') ? 'index, follow' : 'noindex, nofollow',
            'og_image' => $baseUrl . '/front-end/images/og-default.jpg',
            'og_type' => 'website',
            'json_ld' => $this->organizationSchema(),
        ];

        return array_merge($default, $this->runtime);
    }

    /**
     * Schema.org Organization — appears site-wide.
     * Reference: https://schema.org/Organization
     */
    public function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'MedicalOrganization',
            'name' => config('app.name'),
            'url' => config('app.url'),
            'logo' => config('app.url') . '/front-end/images/logo.png',
            'description' => 'UK-regulated online pharmacy specialising in weight management and hormone health.',
            'medicalSpecialty' => ['Weight Management', 'Endocrinology', 'Pharmacy'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'GB',
                'addressLocality' => 'Nottinghamshire',
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+44-1623-572757',
                'contactType' => 'customer service',
                'availableLanguage' => ['en'],
            ],
        ];
    }

    /**
     * Product schema for a medication/service page.
     */
    public function productSchema(array $product): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product['name'] ?? null,
            'description' => $product['description'] ?? null,
            'image' => $product['image'] ?? null,
            'brand' => [
                '@type' => 'Brand',
                'name' => $product['brand'] ?? 'My Weight Loss Centre',
            ],
            'offers' => isset($product['price']) ? [
                '@type' => 'Offer',
                'url' => $product['url'] ?? config('app.url'),
                'priceCurrency' => 'GBP',
                'price' => $product['price'],
                'availability' => 'https://schema.org/InStock',
            ] : null,
        ]);
    }

    /**
     * Article/BlogPosting schema.
     */
    public function articleSchema(array $article): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article['title'] ?? null,
            'description' => $article['description'] ?? null,
            'image' => $article['image'] ?? null,
            'datePublished' => $article['published_at'] ?? null,
            'dateModified' => $article['updated_at'] ?? null,
            'author' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => config('app.url') . '/front-end/images/logo.png',
                ],
            ],
        ]);
    }

    /**
     * BreadcrumbList schema.
     *
     * @param array<int, array{name: string, url: string}> $items
     */
    public function breadcrumbSchema(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(
                fn ($item, $idx) => [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $item['name'],
                    'item' => $item['url'],
                ],
                $items,
                array_keys($items)
            ),
        ];
    }

    /**
     * FAQ schema — boosts rich snippets.
     *
     * @param array<int, array{question: string, answer: string}> $faqs
     */
    public function faqSchema(array $faqs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question',
                'name' => $f['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $f['answer'],
                ],
            ], $faqs),
        ];
    }
}
