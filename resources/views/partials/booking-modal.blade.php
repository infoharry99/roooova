<!-- Booking Modal -->
<div id="booking-modal" hidden role="dialog" aria-modal="true" aria-labelledby="modal-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/50 backdrop-blur-sm">
  <div class="w-full max-w-lg rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-6 flex flex-col gap-gutter-md shadow-xl">
    <div class="flex items-start justify-between gap-4">
      <div>
        <h3 id="modal-title" class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Book Strategy Appointment</h3>
        <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Choose an available slot to review your ICP criteria, 5M+ database match count, and 3-Track launch plan.</p>
        <p id="selected-plan-label" class="font-mono text-mono-sm text-light-primary mt-1" data-design-text-token="mono-sm"></p>
      </div>
      <button type="button" aria-label="Close modal" onclick="closeBookingModal()" class="w-9 h-9 rounded-md bg-light-surface-container-low flex items-center justify-center text-light-on-surface hover:bg-light-surface-container">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
      </button>
    </div>

    <div id="booking-slots-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
      @forelse ($availableSlots as $slot)
        <button type="button" data-slot-id="{{ $slot->id }}" data-slot-label="{{ $slot->label }}" onclick="selectBookingSlot({{ $slot->id }}, this)" class="booking-slot-btn p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant hover:border-light-primary text-left font-mono text-mono-md text-light-on-surface transition-colors">
          {{ $slot->label }}
        </button>
      @empty
        <p class="col-span-2 p-3 rounded-lg bg-light-surface-container-low font-body text-body-md text-light-on-surface-variant">All current slots are booked. Please submit an inquiry on our Contact page and we will open a custom slot for you.</p>
      @endforelse
    </div>

    <form id="booking-confirm-form" hidden onsubmit="submitBooking(event)" class="flex flex-col gap-3 pt-2 border-t border-light-outline-variant">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label for="booking-name" class="font-label text-label-md text-light-on-surface block mb-1">Full Name *</label>
          <input id="booking-name" type="text" required placeholder="Your name" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
        </div>
        <div>
          <label for="booking-email" class="font-label text-label-md text-light-on-surface block mb-1">Work Email *</label>
          <input id="booking-email" type="email" required placeholder="you@company.com" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
        </div>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
          <label for="booking-phone" class="font-label text-label-md text-light-on-surface block mb-1">Phone (Optional)</label>
          <input id="booking-phone" type="tel" placeholder="+44 7879 175585" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
        </div>
        <div>
          <label for="booking-company" class="font-label text-label-md text-light-on-surface block mb-1">Company (Optional)</label>
          <input id="booking-company" type="text" placeholder="Company Ltd" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
        </div>
      </div>
      <button id="booking-submit-btn" type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
        <span>Confirm Strategy Call</span>
      </button>
    </form>

    <div id="booking-status" hidden class="p-3 rounded-lg bg-light-secondary-container text-light-on-secondary-container font-body text-body-md" role="status"></div>
  </div>
</div>
