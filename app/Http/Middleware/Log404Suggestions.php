<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Seo\Seo404Suggestion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class Log404Suggestions
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // DEBUG: Log ALL responses to see what's happening
        Log::info('Middleware Response Debug', [
            'url' => $request->fullUrl(),
            'path' => $request->path(),
            'status_code' => $response->getStatusCode(),
            'route_name' => $request->route() ? $request->route()->getName() : 'no-route',
            'route_action' => $request->route() ? $request->route()->getActionName() : 'no-action',
            'is_test_route' => $request->is('test-*'),
            'user_agent' => $request->userAgent(),
        ]);

        // Check for 404 OR if it's a fallback route returning 200 but should be 404
        if ($response->getStatusCode() === 404 || $this->isPotential404($request, $response)) {
            $this->log404Error($request, $response);
        }

        return $response;
    }

    private function isPotential404(Request $request, Response $response): bool
    {
        // Check if this might be a 404 that's being handled by a fallback route
        $route = $request->route();

        if (!$route) {
            return false;
        }

        // Common patterns for fallback routes
        $fallbackPatterns = [
            '{any}', '{slug}', '{path}', 'fallback', 'catch-all'
        ];

        $routeUri = $route->uri();
        foreach ($fallbackPatterns as $pattern) {
            if (Str::contains($routeUri, $pattern)) {
                Log::info('Potential 404 via fallback route detected', [
                    'url' => $request->fullUrl(),
                    'route_uri' => $routeUri,
                    'route_name' => $route->getName(),
                    'status_code' => $response->getStatusCode(),
                ]);
                return true;
            }
        }

        return false;
    }

    private function log404Error(Request $request, Response $response)
    {
        try {
            $url = $request->fullUrl();
            $userAgent = $request->userAgent() ?? '';
            $path = $request->path();

            Log::info('Processing 404 Error', [
                'url' => $url,
                'path' => $path,
                'status_code' => $response->getStatusCode(),
                'user_agent' => Str::limit($userAgent, 100),
                'ip' => $request->ip(),
                'referer' => $request->headers->get('referer'),
                'is_seo_authenticated' => Auth::guard('seo')->check(),
                'method' => $request->method(),
            ]);

            // Skip if authenticated SEO admin AND accessing admin/seo routes
            if (Auth::guard('seo')->check() && ($request->is('admin/*') || $request->is('seo/*'))) {
                Log::info('Skipping: SEO admin accessing admin routes');
                return;
            }

            // Skip static assets
            if (preg_match('/\.(js|css|png|jpe?g|svg|gif|ico|webp|woff2?|woff|ttf|eot|pdf|zip|rar|txt|xml|map|scss|less)$/i', $url)) {
                Log::info('Skipping: Static asset');
                return;
            }

            // Skip common system paths
            $skipPaths = [
                'wp-admin', 'wp-content', 'wp-includes', 'xmlrpc.php', 'wp-login.php',
                '.well-known', 'robots.txt', 'sitemap.xml', 'ads.txt',
                'apple-touch-icon', 'manifest.json', 'sw.js', 'favicon.ico'
            ];

            foreach ($skipPaths as $skipPath) {
                if (Str::contains($path, $skipPath)) {
                    Log::info('Skipping: System path', ['skip_path' => $skipPath]);
                    return;
                }
            }

            // Skip bots
            $botPatterns = [
                'bot', 'crawl', 'spider', 'scraper', 'curl', 'wget',
                'python', 'java', 'http', 'scanner', 'monitoring',
                'pingdom', 'newrelic', 'datadog', 'uptimerobot'
            ];

            foreach ($botPatterns as $pattern) {
                if (Str::contains(strtolower($userAgent), $pattern)) {
                    Log::info('Skipping: Bot detected', ['pattern' => $pattern]);
                    return;
                }
            }

            // Skip empty user agents
            if (empty($userAgent)) {
                Log::info('Skipping: Empty user agent');
                return;
            }

            // Skip very short paths
            if (strlen($path) < 2) {
                Log::info('Skipping: Very short path');
                return;
            }

            // Skip test routes
            if ($request->is('test-*')) {
                Log::info('Skipping: Test route');
                return;
            }

            Log::info('All checks passed - Creating 404 record');

            // Create or update the 404 suggestion
            $suggestion = Seo404Suggestion::updateOrCreate(
                ['url' => $url],
                [
                    'referer' => $request->headers->get('referer'),
                    'ip_address' => $request->ip(),
                    'user_agent' => $userAgent,
                    'status' => 'pending',
                    'last_seen_at' => now(),
                ]
            );

            Log::info('SUCCESS: 404 suggestion created/updated', [
                'id' => $suggestion->id,
                'url' => $suggestion->url,
                'was_recently_created' => $suggestion->wasRecentlyCreated,
            ]);

        } catch (\Exception $e) {
            Log::error('ERROR: Failed to create 404 suggestion', [
                'url' => $request->fullUrl(),
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);
        }
    }
}
