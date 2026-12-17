<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Models\VisitorSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $range = $request->query('range', '7d');
        $since = match ($range) {
            'today' => Carbon::today(),
            '30d' => Carbon::now()->subDays(30),
            'all' => null,
            default => Carbon::now()->subDays(7),
        };

        $sessionsQuery = VisitorSession::query();
        $viewsQuery = PageView::query();

        if ($since) {
            $sessionsQuery->where('last_seen_at', '>=', $since);
            $viewsQuery->where('viewed_at', '>=', $since);
        }

        $totalSessions = (clone $sessionsQuery)->count();
        $totalViews = (clone $viewsQuery)->count();
        $uniqueIps = (clone $sessionsQuery)->distinct('ip_address')->count('ip_address');
        $activeNow = VisitorSession::where('last_seen_at', '>=', now()->subMinutes(30))->count();
        $avgPages = $totalSessions > 0 ? round($totalViews / $totalSessions, 1) : 0;

        // 14-day daily chart data
        $chartLabels = [];
        $chartViews = [];
        $chartSessions = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $nextDay = (clone $day)->addDay();
            $chartLabels[] = $day->format('d M');
            $chartViews[] = PageView::whereBetween('viewed_at', [$day, $nextDay])->count();
            $chartSessions[] = VisitorSession::whereBetween('first_seen_at', [$day, $nextDay])->count();
        }

        $topPages = (clone $viewsQuery)
            ->selectRaw('path, COUNT(*) as views')
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        $topCountries = (clone $sessionsQuery)
            ->selectRaw('COALESCE(country, "Unknown") as country, COALESCE(country_code, "") as country_code, COUNT(*) as total')
            ->groupBy('country', 'country_code')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $topCities = (clone $sessionsQuery)
            ->whereNotNull('city')
            ->selectRaw('city, country, COUNT(*) as total')
            ->groupBy('city', 'country')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $channels = (clone $sessionsQuery)
            ->selectRaw('traffic_channel, COUNT(*) as total')
            ->groupBy('traffic_channel')
            ->orderByDesc('total')
            ->get();

        $devices = (clone $sessionsQuery)
            ->selectRaw('device_type, COUNT(*) as total')
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get();

        $browsers = (clone $sessionsQuery)
            ->selectRaw('browser, COUNT(*) as total')
            ->groupBy('browser')
            ->orderByDesc('total')
            ->get();

        $recentSessions = (clone $sessionsQuery)
            ->with('pageViews')
            ->orderByDesc('last_seen_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.analytics', compact(
            'range',
            'totalSessions',
            'totalViews',
            'uniqueIps',
            'activeNow',
            'avgPages',
            'chartLabels',
            'chartViews',
            'chartSessions',
            'topPages',
            'topCountries',
            'topCities',
            'channels',
            'devices',
            'browsers',
            'recentSessions'
        ));
    }
}
