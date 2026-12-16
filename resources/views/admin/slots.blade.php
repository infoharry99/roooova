@extends('admin.layout')

@section('title', 'Slot Manager — Rova Admin')

@section('content')
  <div>
    <h1 class="font-headline text-3xl">Appointment Slot Manager</h1>
    <p class="text-sm text-light-on-surface-variant">Only <strong>Available</strong> slots appear in the website booking modal. Booked slots are automatically hidden.</p>
  </div>

  <!-- Summary Cards -->
  <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Total Slots</span>
      <p class="font-headline text-2xl mt-1">{{ $summary['total'] }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-secondary uppercase">Remaining (Live)</span>
      <p class="font-headline text-2xl mt-1 text-light-secondary">{{ $summary['remaining'] }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-primary uppercase">Booked (Hidden)</span>
      <p class="font-headline text-2xl mt-1 text-light-primary">{{ $summary['booked'] }}</p>
    </div>
    <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
      <span class="font-mono text-xs text-light-on-surface-variant uppercase">Paused / Inactive</span>
      <p class="font-headline text-2xl mt-1">{{ $summary['inactive'] }}</p>
    </div>
  </section>

  <!-- Create Slot Form -->
  <section class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
    <h2 class="font-headline text-xl mb-3">Add New Appointment Slot</h2>
    <form method="POST" action="{{ route('admin.slots.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
      @csrf
      <div class="md:col-span-2">
        <label for="slot-label" class="block text-xs font-bold mb-1">Display Label *</label>
        <input id="slot-label" name="label" type="text" required placeholder="e.g. Wednesday · 11:30 AM" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-sm">
      </div>
      <div>
        <label for="slot-date" class="block text-xs font-bold mb-1">Date (Optional)</label>
        <input id="slot-date" name="slot_date" type="date" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-sm">
      </div>
      <div>
        <label for="slot-time" class="block text-xs font-bold mb-1">Time (Optional)</label>
        <input id="slot-time" name="slot_time" type="text" placeholder="11:30 AM" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-sm">
      </div>
      <div>
        <button type="submit" class="w-full px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-bold hover:bg-light-primary-container">
          + Add Slot
        </button>
      </div>
    </form>
  </section>

  <!-- Slots List -->
  <section class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
    <h2 class="font-headline text-xl">All Slots (Remaining &amp; Booked)</h2>

    <div class="flex flex-col gap-3">
      @forelse ($slots as $slot)
        <div class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
          <div class="flex flex-col gap-1">
            <div class="flex items-center gap-2.5">
              <span class="font-mono text-sm font-bold">{{ $slot->label }}</span>
              @if ($slot->is_booked)
                <span class="px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary text-xs font-bold">Booked (Hidden from site)</span>
              @elseif ($slot->is_active)
                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-xs font-bold">Available (Live)</span>
              @else
                <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant text-xs font-bold">Paused</span>
              @endif
            </div>

            @if ($slot->is_booked && $slot->booking)
              <p class="text-xs text-light-on-surface-variant">
                Booked by <strong>{{ $slot->booking->name }}</strong> ({{ $slot->booking->email }})
                @if ($slot->booking->plan) · Plan: {{ $slot->booking->plan }} @endif
                · IP: <span class="font-mono">{{ $slot->booking->ip_address ?? '—' }}</span>
              </p>
            @elseif ($slot->slot_date || $slot->slot_time)
              <p class="font-mono text-xs text-light-on-surface-variant">
                {{ $slot->slot_date?->format('d M Y') }} {{ $slot->slot_time }}
              </p>
            @endif
          </div>

          <div class="flex items-center gap-2">
            @if ($slot->is_booked)
              <form method="POST" action="{{ route('admin.slots.release', $slot) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-3 py-1.5 rounded bg-light-secondary text-white text-xs font-bold">Reopen Slot</button>
              </form>
            @else
              <form method="POST" action="{{ route('admin.slots.toggle', $slot) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-xs font-bold">
                  {{ $slot->is_active ? 'Pause' : 'Activate' }}
                </button>
              </form>
            @endif

            <form method="POST" action="{{ route('admin.slots.destroy', $slot) }}" onsubmit="return confirm('Delete this slot?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="px-3 py-1.5 rounded bg-light-error-container text-light-on-error-container text-xs font-bold">Delete</button>
            </form>
          </div>
        </div>
      @empty
        <p class="text-sm text-light-on-surface-variant">No slots configured yet.</p>
      @endforelse
    </div>
  </section>
@endsection
