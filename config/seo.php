<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Site-wide SEO settings
    |--------------------------------------------------------------------------
    |
    | Brand / contact details surfaced via Inertia shared props to all React
    | pages. Override in .env rather than editing here.
    */

    'phone' => env('SITE_PHONE', '01623 572757'),
    'email' => env('SITE_EMAIL', 'info@myweightlosscentre.co.uk'),

    /*
    |--------------------------------------------------------------------------
    | Sitemap
    |--------------------------------------------------------------------------
    */
    'sitemap' => [
        // Static marketing routes always in the sitemap.
        'static_routes' => [
            '/' => ['priority' => 1.0, 'changefreq' => 'weekly'],
            '/weight-loss' => ['priority' => 0.95, 'changefreq' => 'weekly'],
            '/weight-loss/mounjaro' => ['priority' => 0.9, 'changefreq' => 'weekly'],
            '/weight-loss/wegovy' => ['priority' => 0.9, 'changefreq' => 'weekly'],
            '/weight-loss/questionnaire' => ['priority' => 0.9, 'changefreq' => 'monthly'],
            '/blood-tests' => ['priority' => 0.85, 'changefreq' => 'weekly'],
            '/trt' => ['priority' => 0.85, 'changefreq' => 'weekly'],
            '/hrt' => ['priority' => 0.85, 'changefreq' => 'weekly'],
            '/mens-health' => ['priority' => 0.8, 'changefreq' => 'monthly'],
            '/womens-health' => ['priority' => 0.8, 'changefreq' => 'monthly'],
            '/pcos' => ['priority' => 0.8, 'changefreq' => 'monthly'],
            '/about' => ['priority' => 0.7, 'changefreq' => 'monthly'],
            '/contact' => ['priority' => 0.7, 'changefreq' => 'monthly'],
        ],

        // Include dynamic product routes in sitemap.
        'include_products' => true,
        'include_blog' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Open Graph defaults
    |--------------------------------------------------------------------------
    */
    'og' => [
        'default_image' => '/front-end/images/og-default.jpg',
        'twitter_handle' => '@myweightlosscentre',
    ],
];
