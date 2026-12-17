@extends('admin.layout')

@section('title', 'Visitor Analytics — Rova Admin')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="font-headline text-3xl">Visitor &amp; Traffic Analytics</h1>
      <p class="text-sm text-light-on-surface-variant">Real-time IP geolocation, traffic sources, top pages, and full visitor page-by-page journeys.</p>
    </div>

    <div class="flex items-center gap-2">
      @foreach (['today' => 'Today', '7d' => '7 Days', '30d' => '30 Days', 'all' => 'All Time'] as $key => $label)
        <a href="{{ route('admin.analytics', ['range' => $key]) }}" class="px-3.5 py-1.5 rounded-md text-xs font-bold border {{ $range === $key ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low' }}">
          {{ $label }}
        </a>
      @endforeach
    </div>
  </div>

  <!-- KPI Cards -->
  <section class="grid grid-cols-2 lg:grid-cols-5 gap-4">
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Page Views</span>
      <p class="font-headline text-3xl mt-1">{{ number_format($totalViews) }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Sessions</span>
      <p class="font-headline text-3xl mt-1 text-light-primary">{{ number_format($totalSessions) }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Unique IPs</span>
      <p class="font-headline text-3xl mt-1">{{ number_format($uniqueIps) }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-secondary uppercase">Active Now (30m)</span>
      <p class="font-headline text-3xl mt-1 text-light-secondary">{{ number_format($activeNow) }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant col-span-2 lg:col-span-1">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Pages / Session</span>
      <p class="font-headline text-3xl mt-1">{{ $avgPages }}</p>
    </div>
  </section>

  <!-- 14-Day Traffic Chart -->
  <section class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
    <div class="flex items-center justify-between mb-4">
      <h2 class="font-headline text-xl">Traffic Overview (Last 14 Days)</h2>
      <span class="font-mono text-xs text-light-on-surface-variant">Page Views vs Unique Sessions</span>
    </div>
    <div class="h-64">
      <canvas id="trafficChart"></canvas>
    </div>
  </section>

  <!-- Breakdown Grids -->
  <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Top Pages -->
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
      <h2 class="font-headline text-xl">Most Visited Pages</h2>
      <div class="flex flex-col gap-2">
        @forelse ($topPages as $page)
          <div class="p-2.5 rounded-lg bg-light-surface-container-low flex items-center justify-between text-xs">
            <span class="font-mono font-bold truncate">{{ $page->path }}</span>
            <span class="px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-mono font-bold">{{ $page->views }}</span>
          </div>
        @empty
          <p class="text-xs text-light-on-surface-variant">No page views recorded yet.</p>
        @endforelse
      </div>
    </div>

    <!-- Countries & Cities -->
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
      <h2 class="font-headline text-xl">Visitor Locations (IP Geo)</h2>
      <div class="flex flex-col gap-2">
        @forelse ($topCountries as $c)
          <div class="p-2.5 rounded-lg bg-light-surface-container-low flex items-center justify-between text-xs">
            <span class="font-bold">{{ $c->country }} @if($c->country_code) <span class="font-mono text-light-on-surface-variant">({{ $c->country_code }})</span> @endif</span>
            <span class="font-mono font-bold text-light-secondary">{{ $c->total }}</span>
          </div>
        @empty
          <p class="text-xs text-light-on-surface-variant">No location data yet.</p>
        @endforelse
      </div>
      @if ($topCities->isNotEmpty())
        <div class="pt-2 border-t border-light-outline-variant">
          <span class="font-mono text-[11px] text-light-on-surface-variant uppercase block mb-1.5">Top Cities</span>
          <div class="flex flex-wrap gap-1.5">
            @foreach ($topCities as $city)
              <span class="px-2 py-1 rounded bg-light-surface-container text-[11px] font-bold">{{ $city->city }} ({{ $city->total }})</span>
            @endforeach
          </div>
        </div>
      @endif
    </div>

    <!-- Channels, Devices & Browsers -->
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
      <div>
        <h2 class="font-headline text-xl mb-2">Traffic Channels</h2>
        <div class="flex flex-col gap-1.5">
          @forelse ($channels as $ch)
            <div class="p-2 rounded bg-light-surface-container-low flex items-center justify-between text-xs">
              <span class="font-bold">{{ $ch->traffic_channel }}</span>
              <span class="font-mono font-bold text-light-primary">{{ $ch->total }}</span>
            </div>
          @empty
            <p class="text-xs text-light-on-surface-variant">No channel data yet.</p>
          @endforelse
        </div>
      </div>

      <div class="pt-2 border-t border-light-outline-variant grid grid-cols-2 gap-3">
        <div>
          <span class="font-mono text-[11px] text-light-on-surface-variant uppercase block mb-1.5">Devices</span>
          @foreach ($devices as $d)
            <div class="flex justify-between text-xs py-0.5">
              <span>{{ $d->device_type }}</span>
              <span class="font-mono font-bold">{{ $d->total }}</span>
            </div>
          @endforeach
        </div>
        <div>
          <span class="font-mono text-[11px] text-light-on-surface-variant uppercase block mb-1.5">Browsers</span>
          @foreach ($browsers as $b)
            <div class="flex justify-between text-xs py-0.5">
              <span>{{ $b->browser }}</span>
              <span class="font-mono font-bold">{{ $b->total }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- Live User Journeys -->
  <section class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
    <div>
      <h2 class="font-headline text-2xl">Visitor Sessions &amp; Page Journeys ({{ $recentSessions->total() }})</h2>
      <p class="text-xs text-light-on-surface-variant">Shows every visitor's IP, location, traffic source, device, and exact sequence of pages visited.</p>
    </div>

    <div class="flex flex-col gap-3">
      @forelse ($recentSessions as $vs)
        <article class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2.5">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
              <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded bg-light-surface-container-lowest border border-light-outline-variant">{{ $vs->ip_address ?? '—' }}</span>
              <span class="text-xs font-bold">
                {{ $vs->city ? $vs->city . ', ' : '' }}{{ $vs->country ?? 'Unknown' }}
              </span>
              <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-[11px] font-bold">{{ $vs->traffic_channel }}</span>
              <span class="font-mono text-[11px] text-light-on-surface-variant">{{ $vs->device_type }} · {{ $vs->browser }} · {{ $vs->os }}</span>
            </div>
            <div class="font-mono text-[11px] text-light-on-surface-variant">
              {{ $vs->pages_count }} {{ $vs->pages_count === 1 ? 'page' : 'pages' }} · Last seen {{ $vs->last_seen_at?->diffForHumans() }}
            </div>
          </div>

          <div class="font-mono text-[11px] text-light-on-surface-variant flex flex-wrap gap-x-4 gap-y-1">
            <span><strong>Referrer:</strong> {{ $vs->referrer_host ?? 'Direct' }}</span>
            @if ($vs->utm_source || $vs->utm_campaign)
              <span><strong>UTM:</strong> {{ $vs->utm_source }} / {{ $vs->utm_medium }} / {{ $vs->utm_campaign }}</span>
            @endif
            @if ($vs->isp)
              <span><strong>ISP:</strong> {{ $vs->isp }}</span>
            @endif
          </div>

          <!-- Exact Page Journey -->
          <div class="p-2.5 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant flex flex-wrap items-center gap-1.5 font-mono text-[11px]">
            <span class="text-light-on-surface-variant font-bold mr-1">Journey:</span>
            @foreach ($vs->pageViews as $pv)
              <span class="px-2 py-0.5 rounded bg-light-surface-container text-light-on-surface">{{ $pv->path }} <span class="text-light-on-surface-variant">({{ $pv->viewed_at?->format('H:i') }})</span></span>
              @if (!$loop->last)
                <span class="text-light-primary">→</span>
              @endif
            @endforeach
          </div>
        </article>
      @empty
        <p class="text-sm text-light-on-surface-variant">No visitor sessions recorded yet. Browse the public pages to see live analytics populate.</p>
      @endforelse
    </div>

    <div>{{ $recentSessions->links() }}</div>
  </section>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
  <script>
    new Chart(document.getElementById('trafficChart'), {
      type: 'bar',
      data: {
        labels: @json($chartLabels),
        datasets: [
          {
            label: 'Page Views',
            data: @json($chartViews),
            backgroundColor: 'rgba(120, 31, 0, 0.85)',
            borderRadius: 4
          },
          {
            label: 'Unique Sessions',
            data: @json($chartSessions),
            backgroundColor: 'rgba(0, 106, 99, 0.8)',
            borderRadius: 4
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  </script>
@endsection
