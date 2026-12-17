<?php

namespace App\Http\Middleware;

use App\Services\VisitorAnalyticsService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureVisitorSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && !$request->expectsJson() && !$request->is('admin*')) {
            if (!$request->session()->has('visitor_meta')) {
                $request->session()->put('visitor_meta', [
                    'landing_page' => mb_substr($request->fullUrl(), 0, 500),
                    'referrer' => mb_substr((string) $request->headers->get('referer', ''), 0, 500) ?: null,
                    'utm_source' => $request->query('utm_source'),
                    'utm_medium' => $request->query('utm_medium'),
                    'utm_campaign' => $request->query('utm_campaign'),
                    'first_seen_at' => now()->toIso8601String(),
                ]);
            }

            try {
                app(VisitorAnalyticsService::class)->recordPageView($request);
            } catch (\Throwable) {
                // Never block page rendering if analytics tables are not yet migrated
            }
        }

        return $next($request);
    }
}
