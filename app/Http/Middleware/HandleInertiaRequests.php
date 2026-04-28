<?php

namespace App\Http\Middleware;

use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Shared data that is available to all Inertia pages.
     */
    public function share(Request $request): array
    {
        $seo = app(SeoService::class);

        return array_merge(parent::share($request), [
            // Auth — minimal safe subset
            'auth' => [
                'user' => fn () => $request->user()
                    ? [
                        'id' => $request->user()->id,
                        'name' => $request->user()->name,
                        'email' => $request->user()->email,
                    ]
                    : null,
            ],

            // Flash messaging (success/error toasts)
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'info' => fn () => $request->session()->get('info'),
            ],

            // SEO defaults — overridden per-page from controllers via ->with('seo', [...])
            // or via the SeoService in each controller action. This guarantees
            // every Inertia response has a full SEO payload in the root Blade.
            'seo' => fn () => $seo->defaults($request),

            // Site-wide config for React (feature flags, urls, brand)
            'site' => [
                'name' => config('app.name'),
                'url' => config('app.url'),
                'phone' => config('seo.phone', '01623 572757'),
                'email' => config('seo.email', 'info@myweightlosscentre.co.uk'),
            ],

            // Ziggy routes for type-safe route() usage in React
            'ziggy' => fn () => [
                ...(new \Tighten\Ziggy\Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ]);
    }
}
