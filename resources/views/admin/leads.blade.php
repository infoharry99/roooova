@extends('admin.layout')

@section('title', 'Leads & Bookings — Rova Admin')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="font-headline text-3xl">Leads, Bookings &amp; Session Details</h1>
      <p class="text-sm text-light-on-surface-variant">Update pipeline status, add notes, and inspect full visitor session metadata.</p>
    </div>

    <form method="GET" action="{{ route('admin.leads') }}" class="flex flex-wrap items-center gap-2">
      <input type="text" name="q" value="{{ $search }}" placeholder="Search name, email, company..." class="px-3 py-2 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-sm">
      <select name="status" class="px-3 py-2 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-sm">
        <option value="all" {{ $statusFilter === 'all' ? 'selected' : '' }}>All Statuses</option>
        @foreach (\App\Models\Lead::STATUSES as $key => $label)
          <option value="{{ $key }}" {{ $statusFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
      </select>
      <button type="submit" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-bold">Filter</button>
    </form>
  </div>

  <!-- Contact Leads Table -->
  <section class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
    <h2 class="font-headline text-2xl">Contact Inquiries ({{ $leads->total() }})</h2>

    <div class="flex flex-col gap-4">
      @forelse ($leads as $lead)
        <article class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <div class="flex items-center gap-2">
                <h3 class="font-bold text-base">{{ $lead->full_name }}</h3>
                <span class="font-mono text-xs text-light-on-surface-variant">{{ $lead->company_name }}</span>
                <span class="px-2 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-mono text-[11px] font-bold">{{ \App\Models\Lead::STATUSES[$lead->status] ?? $lead->status }}</span>
              </div>
              <p class="text-sm text-light-on-surface-variant mt-0.5">
                <a href="mailto:{{ $lead->work_email }}" class="underline">{{ $lead->work_email }}</a>
                @if ($lead->phone_number) · {{ $lead->phone_number }} @endif
                · Track: <span class="font-mono font-bold">{{ strtoupper($lead->track_focus) }}</span>
              </p>
              <p class="text-sm mt-1"><strong>ICP:</strong> {{ $lead->target_icp }}</p>
              @if ($lead->message)
                <p class="text-sm text-light-on-surface-variant mt-1"><strong>Goal:</strong> {{ $lead->message }}</p>
              @endif
            </div>

            <form method="POST" action="{{ route('admin.leads.update', $lead) }}" class="flex flex-wrap items-center gap-2">
              @csrf
              @method('PATCH')
              <select name="status" class="px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold">
                @foreach (\App\Models\Lead::STATUSES as $key => $label)
                  <option value="{{ $key }}" {{ $lead->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              <input type="text" name="admin_notes" value="{{ $lead->admin_notes }}" placeholder="Internal notes..." class="px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-xs w-48">
              <button type="submit" class="px-3 py-1.5 rounded bg-light-primary text-light-on-primary text-xs font-bold hover:bg-light-primary-container">Save</button>
            </form>
          </div>

          <!-- Session Detail Box -->
          <div class="p-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 md:grid-cols-3 gap-2 font-mono text-[11px] text-light-on-surface-variant">
            <div><strong>Session ID:</strong> {{ $lead->session_id ?? '—' }}</div>
            <div><strong>IP Address:</strong> {{ $lead->ip_address ?? '—' }}</div>
            <div><strong>Submitted:</strong> {{ $lead->created_at->format('d M Y, H:i') }}</div>
            <div class="truncate"><strong>Landing Page:</strong> {{ $lead->landing_page ?? '—' }}</div>
            <div class="truncate"><strong>Referrer:</strong> {{ $lead->referrer ?? 'Direct' }}</div>
            <div><strong>UTM:</strong> {{ $lead->utm_source ?: '—' }} / {{ $lead->utm_medium ?: '—' }} / {{ $lead->utm_campaign ?: '—' }}</div>
            <div class="md:col-span-3 truncate"><strong>User Agent:</strong> {{ $lead->user_agent ?? '—' }}</div>
          </div>
        </article>
      @empty
        <p class="text-sm text-light-on-surface-variant">No leads match this filter.</p>
      @endforelse
    </div>

    <div>{{ $leads->links() }}</div>
  </section>

  <!-- Strategy Call Bookings -->
  <section id="bookings" class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
    <h2 class="font-headline text-2xl">Strategy Call Bookings ({{ $bookings->total() }})</h2>

    <div class="flex flex-col gap-4">
      @forelse ($bookings as $booking)
        <article class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
          <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
              <div class="flex items-center gap-2">
                <h3 class="font-bold text-base">{{ $booking->name }}</h3>
                @if ($booking->company)
                  <span class="font-mono text-xs text-light-on-surface-variant">{{ $booking->company }}</span>
                @endif
                <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-[11px] font-bold">{{ $booking->slot_label }}</span>
              </div>
              <p class="text-sm text-light-on-surface-variant mt-0.5">
                <a href="mailto:{{ $booking->email }}" class="underline">{{ $booking->email }}</a>
                @if ($booking->phone) · {{ $booking->phone }} @endif
                @if ($booking->plan) · <strong>Plan:</strong> {{ $booking->plan }} @endif
              </p>
            </div>

            <form method="POST" action="{{ route('admin.bookings.update', $booking) }}" class="flex flex-wrap items-center gap-2">
              @csrf
              @method('PATCH')
              <select name="status" class="px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold">
                @foreach (\App\Models\Booking::STATUSES as $key => $label)
                  <option value="{{ $key }}" {{ $booking->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
              <input type="text" name="admin_notes" value="{{ $booking->admin_notes }}" placeholder="Call notes..." class="px-3 py-1.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-xs w-48">
              <button type="submit" class="px-3 py-1.5 rounded bg-light-primary text-light-on-primary text-xs font-bold hover:bg-light-primary-container">Save</button>
            </form>
          </div>

          <div class="p-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 md:grid-cols-3 gap-2 font-mono text-[11px] text-light-on-surface-variant">
            <div><strong>Session ID:</strong> {{ $booking->session_id ?? '—' }}</div>
            <div><strong>IP Address:</strong> {{ $booking->ip_address ?? '—' }}</div>
            <div><strong>Booked At:</strong> {{ $booking->created_at->format('d M Y, H:i') }}</div>
            <div class="truncate"><strong>Landing Page:</strong> {{ $booking->landing_page ?? '—' }}</div>
            <div class="truncate"><strong>Referrer:</strong> {{ $booking->referrer ?? 'Direct' }}</div>
            <div><strong>UTM:</strong> {{ $booking->utm_source ?: '—' }} / {{ $booking->utm_medium ?: '—' }} / {{ $booking->utm_campaign ?: '—' }}</div>
            <div class="md:col-span-3 truncate"><strong>User Agent:</strong> {{ $booking->user_agent ?? '—' }}</div>
          </div>
        </article>
      @empty
        <p class="text-sm text-light-on-surface-variant">No bookings recorded yet.</p>
      @endforelse
    </div>

    <div>{{ $bookings->links() }}</div>
  </section>
@endsection
