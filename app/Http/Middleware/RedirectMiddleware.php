<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Seo\SeoRedirect;
use Illuminate\Support\Facades\DB;

class RedirectMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $currentPath = $request->getPathInfo();

        if ($currentPath !== '/' && str_ends_with($currentPath, '/')) {
            $currentPath = rtrim($currentPath, '/');
        }

        $redirect = SeoRedirect::where('from_url', $currentPath)
            ->where('status', 'active')
            ->first();

        if ($redirect) {
            $this->updateRedirectStats($redirect);

            $toUrl = $redirect->to_url;

            if (!filter_var($toUrl, FILTER_VALIDATE_URL)) {
                if (!str_starts_with($toUrl, '/')) {
                    $toUrl = '/' . $toUrl;
                }
                $toUrl = url($toUrl);
            }

            $response = redirect($toUrl, $redirect->status_code);

            if (app()->environment(['local', 'development'])) {
                $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
                $response->headers->set('Pragma', 'no-cache');
                $response->headers->set('Expires', '0');
            }

            return $response;
        }

        return $next($request);
    }

    private function updateRedirectStats(SeoRedirect $redirect)
    {
        DB::table('seo_redirects')
            ->where('id', $redirect->id)
            ->update([
                'hits' => DB::raw('hits + 1'),
                'last_hit' => now()
            ]);
    }
}
