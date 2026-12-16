@extends('admin.layout')

@section('title', 'Dashboard — Rova Admin')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="font-headline text-3xl">Operations Dashboard</h1>
      <p class="text-sm text-light-on-surface-variant">Live overview of leads, strategy call bookings, remaining slots, and visitor sessions.</p>
    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.slots') }}" class="px-4 py-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-sm font-bold hover:bg-light-surface-container-low">Manage Slots</a>
      <a href="{{ route('admin.leads') }}" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-bold hover:bg-light-primary-container">Manage Leads</a>
    </div>
  </div>

  <!-- KPI Grid -->
  <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Total Leads</span>
      <p class="font-headline text-3xl mt-1">{{ $stats['total_leads'] }}</p>
      <p class="text-xs text-light-secondary mt-1 font-bold">{{ $stats['new_leads'] }} new awaiting outreach</p>
    </div>
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Qualified / Converted</span>
      <p class="font-headline text-3xl mt-1">{{ $stats['qualified_leads'] }}</p>
      <p class="text-xs text-light-primary mt-1 font-bold">{{ $stats['converted_leads'] }} closed won</p>
    </div>
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Remaining Open Slots</span>
      <p class="font-headline text-3xl mt-1 text-light-secondary">{{ $stats['available_slots'] }}</p>
      <p class="text-xs text-light-on-surface-variant mt-1">Out of {{ $stats['total_slots'] }} configured</p>
    </div>
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Booked Strategy Calls</span>
      <p class="font-headline text-3xl mt-1 text-light-primary">{{ $stats['booked_slots'] }}</p>
      <p class="text-xs text-light-on-surface-variant mt-1">{{ $stats['total_bookings'] }} total call records</p>
    </div>
  </section>

  <!-- Pipeline Status + Remaining Slots -->
  <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-xl">Lead Pipeline Breakdown</h2>
        <a href="{{ route('admin.leads') }}" class="text-xs font-bold text-light-primary hover:underline">View All →</a>
      </div>
      <div class="grid grid-cols-2 gap-3">
        @foreach (\App\Models\Lead::STATUSES as $key => $label)
          <div class="p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
            <span class="text-xs font-bold">{{ $label }}</span>
            <span class="font-mono text-sm font-bold text-light-primary">{{ $leadStatusCounts[$key] ?? 0 }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <div class="lg:col-span-7 p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-xl">Remaining Live Slots ({{ $remainingSlots->count() }})</h2>
        <a href="{{ route('admin.slots') }}" class="text-xs font-bold text-light-primary hover:underline">Add / Edit Slots →</a>
      </div>
      @if ($remainingSlots->isEmpty())
        <p class="text-sm text-light-on-surface-variant p-4 rounded-lg bg-light-surface-container-low">No open slots remaining. Add new slots in Slot Manager.</p>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
          @foreach ($remainingSlots as $slot)
            <div class="p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
              <span class="font-mono text-xs font-bold">{{ $slot->label }}</span>
              <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-[11px] font-bold">Available</span>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  <!-- Recent Bookings & Recent Leads with Session Details -->
  <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-xl">Recent Strategy Call Bookings</h2>
        <a href="{{ route('admin.leads') }}#bookings" class="text-xs font-bold text-light-primary hover:underline">Manage →</a>
      </div>
      <div class="flex flex-col gap-3">
        @forelse ($recentBookings as $booking)
          <div class="p-3.5 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
            <div class="flex items-center justify-between gap-2">
              <span class="font-bold text-sm">{{ $booking->name }} <span class="font-normal text-light-on-surface-variant">({{ $booking->email }})</span></span>
              <span class="px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-mono text-[11px] font-bold">{{ \App\Models\Booking::STATUSES[$booking->status] ?? $booking->status }}</span>
            </div>
            <div class="font-mono text-xs text-light-secondary">{{ $booking->slot_label }} @if($booking->plan) · {{ $booking->plan }} @endif</div>
            <div class="font-mono text-[11px] text-light-on-surface-variant">
              IP: {{ $booking->ip_address ?? '—' }} · Session: {{ $booking->session_id ? substr($booking->session_id, 0, 10).'…' : '—' }} · {{ $booking->created_at->diffForHumans() }}
            </div>
          </div>
        @empty
          <p class="text-sm text-light-on-surface-variant">No strategy calls booked yet.</p>
        @endforelse
      </div>
    </div>

    <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-xl">Recent Contact Leads</h2>
        <a href="{{ route('admin.leads') }}" class="text-xs font-bold text-light-primary hover:underline">Manage →</a>
      </div>
      <div class="flex flex-col gap-3">
        @forelse ($recentLeads as $lead)
          <div class="p-3.5 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1">
            <div class="flex items-center justify-between gap-2">
              <span class="font-bold text-sm">{{ $lead->full_name }} · <span class="text-light-on-surface-variant">{{ $lead->company_name }}</span></span>
              <span class="px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-mono text-[11px] font-bold">{{ \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status }}</span>
            </div>
            <div class="text-xs text-light-on-surface-variant">{{ $lead->work_email }} · Track: {{ strtoupper($lead->track_focus) }}</div>
            <div class="font-mono text-[11px] text-light-on-surface-variant">
              IP: {{ $lead->ip_address ?? '—' }} · Source: {{ $lead->utm_source ?: ($lead->referrer ? parse_url($lead->referrer, PHP_URL_HOST) : 'Direct') }} · {{ $lead->created_at->diffForHumans() }}
            </div>
          </div>
        @empty
          <p class="text-sm text-light-on-surface-variant">No contact leads submitted yet.</p>
        @endforelse
      </div>
    </div>
  </section>
@endsection
