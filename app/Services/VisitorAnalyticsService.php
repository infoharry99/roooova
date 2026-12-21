<?php

namespace App\Services;

use App\Models\PageView;
use App\Models\VisitorSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class VisitorAnalyticsService
{
    public function recordPageView(Request $request): void
    {
        if ($this->shouldSkip($request)) {
            return;
        }

        if (!Schema::hasTable('visitor_sessions') || !Schema::hasTable('page_views')) {
            return;
        }

        $sessionId = $request->session()->getId();
        $ip = $request->ip();
        $ua = (string) $request->userAgent();
        $referrer = mb_substr((string) $request->headers->get('referer', ''), 0, 500) ?: null;
        $refHost = $referrer ? (parse_url($referrer, PHP_URL_HOST) ?: null) : null;

        // Ignore self-referrals when classifying traffic channel
        $appHost = $request->getHost();
        if ($refHost && strcasecmp($refHost, $appHost) === 0) {
            $refHostForChannel = null;
        } else {
            $refHostForChannel = $refHost;
        }

        $utmSource = $request->query('utm_source');
        $utmMedium = $request->query('utm_medium');
        $utmCampaign = $request->query('utm_campaign');

        $session = VisitorSession::where('session_id', $sessionId)->first();

        if (!$session) {
            $geo = $this->lookupIp($ip);
            $parsedUa = $this->parseUserAgent($ua);

            $session = VisitorSession::create([
                'session_id' => $sessionId,
                'ip_address' => $ip,
                'country' => $geo['country'],
                'country_code' => $geo['countryCode'],
                'region' => $geo['regionName'],
                'city' => $geo['city'],
                'isp' => $geo['isp'],
                'device_type' => $parsedUa['device'],
                'browser' => $parsedUa['browser'],
                'os' => $parsedUa['os'],
                'referrer' => $referrer,
                'referrer_host' => $refHostForChannel,
                'traffic_channel' => $this->classifyChannel($refHostForChannel, $utmSource, $utmMedium),
                'utm_source' => $utmSource,
                'utm_medium' => $utmMedium,
                'utm_campaign' => $utmCampaign,
                'landing_page' => mb_substr($request->fullUrl(), 0, 500),
                'pages_count' => 0,
                'first_seen_at' => now(),
                'last_seen_at' => now(),
            ]);
        }

        $path = '/' . ltrim($request->path(), '/');

        PageView::create([
            'visitor_session_id' => $session->id,
            'session_id' => $sessionId,
            'ip_address' => $ip,
            'path' => mb_substr($path, 0, 300),
            'full_url' => mb_substr($request->fullUrl(), 0, 500),
            'route_name' => $request->route()?->getName(),
            'referrer' => $referrer,
            'viewed_at' => now(),
        ]);

        $session->increment('pages_count');
        $session->update(['last_seen_at' => now()]);
    }

    private function shouldSkip(Request $request): bool
    {
        if (!$request->isMethod('GET') || $request->expectsJson()) {
            return true;
        }

        if ($request->is('admin*', 'migrate*', 'up', 'slots', 'sitemap.xml', 'robots.txt', 'llms*')) {
            return true;
        }

        $ua = (string) $request->userAgent();
        if (preg_match('/(WhatsApp|facebookexternalhit|Twitterbot|LinkedInBot|Slackbot|TelegramBot|Discordbot)/i', $ua)) {
            return true;
        }

        return false;
    }

    private function lookupIp(?string $ip): array
    {
        $fallback = [
            'country' => 'Local / Private',
            'countryCode' => 'LOC',
            'regionName' => null,
            'city' => null,
            'isp' => null,
        ];

        if (!$ip || $ip === '127.0.0.1' || $ip === '::1' || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $fallback;
        }

        if (app()->runningUnitTests()) {
            return $fallback;
        }

        return Cache::remember("geo_ip_{$ip}", now()->addDays(7), function () use ($ip, $fallback) {
            try {
                $res = Http::timeout(2)->get("http://ip-api.com/json/{$ip}?fields=status,country,countryCode,regionName,city,isp");
                if ($res->successful() && $res->json('status') === 'success') {
                    return [
                        'country' => $res->json('country') ?: 'Unknown',
                        'countryCode' => $res->json('countryCode') ?: null,
                        'regionName' => $res->json('regionName') ?: null,
                        'city' => $res->json('city') ?: null,
                        'isp' => $res->json('isp') ?: null,
                    ];
                }
            } catch (\Throwable) {
                return $fallback;
            }

            return $fallback;
        });
    }

    private function parseUserAgent(string $ua): array
    {
        $device = 'Desktop';
        if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $ua)) {
            $device = 'Tablet';
        } elseif (preg_match('/(mobile|iphone|ipod|android.*mobile|blackberry|windows phone)/i', $ua)) {
            $device = 'Mobile';
        }

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') && !str_contains($ua, 'Chromium') => 'Chrome',
            str_contains($ua, 'Safari/') && !str_contains($ua, 'Chrome/') => 'Safari',
            str_contains($ua, 'Firefox/') => 'Firefox',
            default => 'Other',
        };

        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'Mac OS') || str_contains($ua, 'Macintosh') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Other',
        };

        return compact('device', 'browser', 'os');
    }

    private function classifyChannel(?string $refHost, ?string $utmSource, ?string $utmMedium): string
    {
        if ($utmSource || $utmMedium) {
            return 'Campaign';
        }

        if (!$refHost) {
            return 'Direct';
        }

        $h = mb_strtolower($refHost);
        if (preg_match('/(google\.|bing\.|yahoo\.|duckduckgo\.|ecosia\.|yandex\.)/', $h)) {
            return 'Organic Search';
        }
        if (preg_match('/(facebook\.|fb\.|instagram\.|linkedin\.|t\.co|twitter\.|x\.com|tiktok\.|youtube\.|whatsapp|wa\.me)/', $h)) {
            return 'Social';
        }

        return 'Referral';
    }
}
