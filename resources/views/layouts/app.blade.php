<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
  <title>@yield('title', 'Rova — AI + Human Lead Generation Engine')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'light-primary': '#781F00',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#9A3412',
        'light-on-primary-container': '#FFBDA9',
        'light-secondary': '#006A63',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#99EFE5',
        'light-on-secondary-container': '#006F67',
        'light-tertiary': '#004172',
        'light-on-tertiary': '#FFFFFF',
        'light-tertiary-container': '#005999',
        'light-on-tertiary-container': '#ABCFFF',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FFDAD6',
        'light-on-error-container': '#93000A',
        'light-background': '#FCF9F4',
        'light-on-background': '#1C1C19',
        'light-surface': '#FCF9F4',
        'light-surface-dim': '#DCDAD5',
        'light-surface-bright': '#FCF9F4',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F6F3EE',
        'light-surface-container': '#F0EDE9',
        'light-surface-container-high': '#EBE8E3',
        'light-surface-container-highest': '#E5E2DD',
        'light-on-surface': '#1C1C19',
        'light-surface-variant': '#FCDCD3',
        'light-on-surface-variant': '#57423C',
        'light-outline': '#8B716A',
        'light-outline-variant': '#DEC0B7',
        'light-inverse-surface': '#31302D',
        'light-inverse-on-surface': '#F3F0EB',
        'light-inverse-primary': '#FFB59F',
        'dark-primary': '#FFB59F',
        'dark-on-primary': '#5F1600',
        'dark-primary-container': '#9A3412',
        'dark-on-primary-container': '#FFBDA9',
        'dark-secondary': '#80D5CB',
        'dark-on-secondary': '#003733',
        'dark-secondary-container': '#007068',
        'dark-on-secondary-container': '#9AF0E5',
        'dark-tertiary': '#A0CAFF',
        'dark-on-tertiary': '#003259',
        'dark-tertiary-container': '#005999',
        'dark-on-tertiary-container': '#ABCFFF',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#131411',
        'dark-on-background': '#E5E2DD',
        'dark-surface': '#131411',
        'dark-surface-dim': '#131411',
        'dark-surface-bright': '#3A3936',
        'dark-surface-container-lowest': '#0E0E0C',
        'dark-surface-container-low': '#1C1C19',
        'dark-surface-container': '#20201D',
        'dark-surface-container-high': '#2A2A27',
        'dark-surface-container-highest': '#353532',
        'dark-on-surface': '#E5E2DD',
        'dark-surface-variant': '#57423C',
        'dark-on-surface-variant': '#DEC0B7',
        'dark-outline': '#A68B83',
        'dark-outline-variant': '#57423C',
        'dark-inverse-surface': '#E5E2DD',
        'dark-inverse-on-surface': '#31302D',
        'dark-inverse-primary': '#A53C19',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '20px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'section-mobile': '48px',
        'page-margin': '32px',
        'page-margin-mobile': '16px',
      },
      fontFamily: {
        'display': ['"Newsreader"', 'sans-serif'],
        'headline': ['"Newsreader"', 'sans-serif'],
        'title': ['"Lato"', 'sans-serif'],
        'body': ['"Lato"', 'sans-serif'],
        'label': ['"Lato"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['56px', { lineHeight: '62px', letterSpacing: '-1.1px', fontWeight: '600' }],
        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '600' }],
        'display-md': ['44px', { lineHeight: '50px', letterSpacing: '-0.8px', fontWeight: '600' }],
        'display-md-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.4px', fontWeight: '600' }],
        'headline-lg': ['36px', { lineHeight: '42px', letterSpacing: '-0.5px', fontWeight: '600' }],
        'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '-0.3px', fontWeight: '600' }],
        'headline-md': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '600' }],
        'headline-sm': ['22px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '700' }],
        'title-lg': ['20px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '700' }],
        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '700' }],
        'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['15px', { lineHeight: '23px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '19px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '700' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.4px', fontWeight: '700' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.5px', fontWeight: '700' }],
        'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'surface-enter': '0ms',
        'surface-exit': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
        'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400..700;1,6..72,400..600&amp;family=Lato:wght@400;700;900&amp;family=Source+Code+Pro:wght@500;600&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
      display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
      box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
    }
    [hidden] { display: none !important; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased selection:bg-light-surface-variant selection:text-light-primary">
  <div class="min-h-screen flex flex-col">
    @include('partials.header')

    @yield('content')

    @include('partials.footer')
  </div>

  @include('partials.booking-modal')

  <script>
    var selectedBookingPlan = '';
    var selectedSlotId = null;

    function selectTrack(id) {
      var tabs = document.querySelectorAll('.track-tab');
      var panels = document.querySelectorAll('.track-panel');
      tabs.forEach(function(tab) {
        var active = tab.id === 'tab-' + id;
        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.setAttribute('tabindex', active ? '0' : '-1');
        if (active) {
          tab.classList.add('bg-light-primary', 'text-light-on-primary');
          tab.classList.remove('text-light-on-surface-variant');
        } else {
          tab.classList.remove('bg-light-primary', 'text-light-on-primary');
          tab.classList.add('text-light-on-surface-variant');
        }
      });
      panels.forEach(function(panel) {
        if (panel.id === 'panel-' + id) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', '');
        }
      });
    }

    function renderBookingSlots(slots) {
      var grid = document.getElementById('booking-slots-grid');
      if (!grid) return;
      grid.innerHTML = '';
      if (!slots || slots.length === 0) {
        var empty = document.createElement('p');
        empty.className = 'col-span-2 p-3 rounded-lg bg-light-surface-container-low font-body text-body-md text-light-on-surface-variant';
        empty.textContent = 'All current slots are booked. Please submit an inquiry on our Contact page and we will open a custom slot for you.';
        grid.appendChild(empty);
        return;
      }
      slots.forEach(function(slot) {
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('data-slot-id', slot.id);
        btn.setAttribute('data-slot-label', slot.label);
        btn.className = 'booking-slot-btn p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant hover:border-light-primary text-left font-mono text-mono-md text-light-on-surface transition-colors';
        btn.textContent = slot.label;
        btn.onclick = function() { selectBookingSlot(slot.id, btn); };
        grid.appendChild(btn);
      });
    }

    function openBookingModal(planName) {
      selectedBookingPlan = planName || '';
      selectedSlotId = null;
      var label = document.getElementById('selected-plan-label');
      if (label) {
        label.textContent = planName ? ('Selected: ' + planName) : '';
      }
      var form = document.getElementById('booking-confirm-form');
      if (form) form.setAttribute('hidden', '');
      var status = document.getElementById('booking-status');
      if (status) {
        status.setAttribute('hidden', '');
        status.textContent = '';
      }
      var modal = document.getElementById('booking-modal');
      if (modal) modal.removeAttribute('hidden');

      fetch("{{ route('slots.available') }}", { headers: { 'Accept': 'application/json' } })
        .then(function(r) { return r.json(); })
        .then(function(data) {
          if (data && Array.isArray(data.slots)) renderBookingSlots(data.slots);
        })
        .catch(function() {});
    }

    function selectBookingSlot(slotId, btnEl) {
      selectedSlotId = slotId;
      document.querySelectorAll('.booking-slot-btn').forEach(function(b) {
        b.classList.remove('border-light-primary', 'bg-light-surface-variant', 'text-light-primary');
        b.classList.add('border-light-outline-variant', 'bg-light-surface-container-low');
      });
      if (btnEl) {
        btnEl.classList.add('border-light-primary', 'bg-light-surface-variant', 'text-light-primary');
        btnEl.classList.remove('border-light-outline-variant', 'bg-light-surface-container-low');
      }
      var form = document.getElementById('booking-confirm-form');
      if (form) form.removeAttribute('hidden');
      var status = document.getElementById('booking-status');
      if (status) status.setAttribute('hidden', '');
    }

    function closeBookingModal() {
      var modal = document.getElementById('booking-modal');
      if (modal) modal.setAttribute('hidden', '');
    }

    function submitBooking(e) {
      e.preventDefault();
      if (!selectedSlotId) return;
      var el = document.getElementById('booking-status');
      var submitBtn = document.getElementById('booking-submit-btn');
      if (submitBtn) submitBtn.disabled = true;

      var tokenMeta = document.querySelector('meta[name="csrf-token"]');
      fetch("{{ route('booking.store') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : ''
        },
        body: JSON.stringify({
          slot_id: selectedSlotId,
          plan: selectedBookingPlan,
          name: document.getElementById('booking-name').value,
          email: document.getElementById('booking-email').value,
          phone: document.getElementById('booking-phone').value,
          company: document.getElementById('booking-company').value
        })
      })
      .then(function(r) { return r.json().then(function(data) { return { status: r.status, data: data }; }); })
      .then(function(res) {
        if (el) {
          el.textContent = res.data.message || 'Booking processed.';
          el.removeAttribute('hidden');
        }
        if (res.data && Array.isArray(res.data.slots)) {
          renderBookingSlots(res.data.slots);
        }
        if (res.status === 200 && res.data.ok) {
          var form = document.getElementById('booking-confirm-form');
          if (form) {
            form.reset();
            form.setAttribute('hidden', '');
          }
          selectedSlotId = null;
        }
      })
      .catch(function() {
        if (el) {
          el.textContent = 'Network error. Please try again.';
          el.removeAttribute('hidden');
        }
      })
      .finally(function() {
        if (submitBtn) submitBtn.disabled = false;
      });
    }

    function toggleMobileNav(forceState) {
      var nav = document.getElementById('mobile-nav');
      var btn = document.querySelector('[aria-controls="mobile-nav"]');
      if (!nav) return;
      var willOpen = typeof forceState === 'boolean' ? forceState : nav.hasAttribute('hidden');
      if (willOpen) {
        nav.removeAttribute('hidden');
        if (btn) btn.setAttribute('aria-expanded', 'true');
      } else {
        nav.setAttribute('hidden', '');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    }

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        toggleMobileNav(false);
        closeBookingModal();
      }
    });
  </script>
  @stack('scripts')
</body>
</html>
