<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#781F00">
  <meta name="author" content="Rova">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
  <title>@yield('title', 'Rova — AI + Human Lead Generation Engine')</title>
  <meta name="description" content="@yield('meta_description', 'Rova turns your company profile into a 3-track B2B lead generation engine—extracting decision-makers from 5M+ records while senior strategists craft every message, post, and AEO/GEO/SEO page.')">
  <meta name="keywords" content="@yield('meta_keywords', 'Rova, B2B lead generation, AI lead generation, 5M prospect database, AEO, GEO, SEO, SXO, outbound email cadence, SME lead generation UK')">
  <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
  <meta name="bingbot" content="index, follow">
  <link rel="canonical" href="@yield('canonical', url()->current())">
  <link rel="alternate" hreflang="en-gb" href="@yield('canonical', url()->current())">
  <link rel="alternate" hreflang="x-default" href="@yield('canonical', url()->current())">
  <link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ route('llms.txt') }}">
  <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Open Graph / Social Meta -->
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:site_name" content="Rova">
  <meta property="og:locale" content="en_GB">
  <meta property="og:title" content="@yield('title', 'Rova — AI + Human Lead Generation Engine')">
  <meta property="og:description" content="@yield('meta_description', 'Rova turns your company profile into a 3-track B2B lead generation engine—extracting decision-makers from 5M+ records while senior strategists craft every message, post, and AEO/GEO/SEO page.')">
  <meta property="og:url" content="@yield('canonical', url()->current())">
  <meta property="og:image" content="@yield('og_image', asset('assets/og-share.jpg?v=2'))">
  <meta property="og:image:secure_url" content="@yield('og_image', asset('assets/og-share.jpg?v=2'))">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1024">
  <meta property="og:image:height" content="1024">
  <meta property="og:image:alt" content="Rova — AI Scale. Human Precision. Hybrid Lead Generation Engine">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', 'Rova — AI + Human Lead Generation Engine')">
  <meta name="twitter:description" content="@yield('meta_description', 'AI does the heavy lifting. Human craftsmanship brings the result. 5M+ B2B records + 3-Track Lead Engine.')">
  <meta name="twitter:image" content="@yield('og_image', asset('assets/og-share.jpg?v=2'))">
  <meta name="twitter:image:alt" content="Rova — AI Scale. Human Precision. Hybrid Lead Generation Engine">

  <!-- Global Organization & WebSite JSON-LD (GEO / AIO) -->
  <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "ProfessionalService",
          "@@id": "{{ url('/') }}#organization",
          "name": "Rova",
          "alternateName": "Rova AI + Human Lead Generation Engine",
          "url": "{{ url('/') }}",
          "logo": "{{ asset('assets/favicon.svg') }}",
          "image": "{{ asset('assets/hero-dashboard.png') }}",
          "telephone": "+44-7879-175585",
          "email": "sales@thenexteck.com",
          "priceRange": "£299 - £779/month",
          "sameAs": [
            "https://wa.me/447879175585"
          ],
          "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "+44-7879-175585",
            "email": "sales@thenexteck.com",
            "contactType": "sales",
            "areaServed": ["GB", "US", "EU"],
            "availableLanguage": ["English"]
          },
          "description": "AI + Human B2B Lead Generation Engine combining 5M+ prospect intelligence, 30-day outbound email cadences, human-polished social & winner ads, and AEO/GEO/SEO authority.",
          "areaServed": ["GB", "US", "EU", "Global"],
          "knowsAbout": [
            "B2B Lead Generation",
            "Answer Engine Optimization (AEO)",
            "Generative Engine Optimization (GEO)",
            "Search Engine Optimization (SEO)",
            "Search Experience Optimization (SXO)",
            "Outbound Email Automation"
          ]
        },
        {
          "@@type": "WebSite",
          "@@id": "{{ url('/') }}#website",
          "url": "{{ url('/') }}",
          "name": "Rova",
          "inLanguage": "en-GB",
          "publisher": { "@@id": "{{ url('/') }}#organization" }
        }
      ]
    }
  </script>
  @stack('schema')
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
  @include('partials.ai-chatbot')

  <!-- Floating WhatsApp Button -->
  <a href="https://wa.me/447879175585?text=Hi%20Rova%20team%2C%20I%27d%20like%20to%20learn%20more%20about%20the%203-Track%20Lead%20Engine." target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp (+44 7879 175585)" title="Chat on WhatsApp" class="fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-[#25D366] text-white shadow-lg hover:bg-[#1EBE5D] hover:scale-105 transition-all duration-200 flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#25D366]">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="w-7 h-7 fill-current" aria-hidden="true">
      <path d="M16.01 3.2C8.94 3.2 3.2 8.94 3.2 16.01c0 2.26.59 4.47 1.71 6.42L3.1 29l6.74-1.77a12.76 12.76 0 0 0 6.17 1.58h.01c7.06 0 12.8-5.74 12.8-12.81 0-3.42-1.33-6.64-3.75-9.05A12.73 12.73 0 0 0 16.01 3.2zm0 23.43h-.01a10.6 10.6 0 0 1-5.41-1.48l-.39-.23-4 1.05 1.07-3.9-.25-.4a10.58 10.58 0 0 1-1.62-5.66c0-5.85 4.76-10.61 10.61-10.61 2.83 0 5.5 1.1 7.5 3.11a10.54 10.54 0 0 1 3.1 7.5c0 5.86-4.76 10.62-10.6 10.62zm5.82-7.95c-.32-.16-1.89-.93-2.18-1.04-.29-.11-.5-.16-.71.16-.21.32-.82 1.04-1.01 1.25-.18.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.89-1.78-2.21-.18-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.18.21-.32.32-.53.11-.21.05-.4-.03-.56-.08-.16-.71-1.72-.98-2.36-.26-.62-.52-.54-.71-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.11 1.09-1.11 2.65 0 1.56 1.14 3.07 1.3 3.28.16.21 2.24 3.42 5.43 4.79.76.33 1.35.52 1.81.67.76.24 1.45.21 2 .13.61-.09 1.89-.77 2.15-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37z"/>
    </svg>
  </a>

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
        toggleRovaChat(false);
      }
    });

    function toggleRovaChat(forceState) {
      var panel = document.getElementById('rova-ai-panel');
      var btn = document.getElementById('rova-ai-toggle');
      if (!panel) return;
      var willOpen = typeof forceState === 'boolean' ? forceState : panel.hasAttribute('hidden');
      if (willOpen) {
        panel.removeAttribute('hidden');
        if (btn) btn.setAttribute('aria-expanded', 'true');
        var input = document.getElementById('rova-ai-input');
        if (input) input.focus();
      } else {
        panel.setAttribute('hidden', '');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      }
    }

    function formatBotText(text) {
      var escaped = text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
      return escaped
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\n/g, '<br>');
    }

    function appendRovaMessage(text, isUser, actions) {
      var box = document.getElementById('rova-ai-messages');
      if (!box) return;
      var wrap = document.createElement('div');
      wrap.className = isUser
        ? 'self-end max-w-[85%] p-3 rounded-lg bg-light-primary text-light-on-primary text-sm'
        : 'self-start max-w-[90%] p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant text-sm text-light-on-surface flex flex-col gap-2';

      var body = document.createElement('div');
      if (isUser) body.textContent = text;
      else body.innerHTML = formatBotText(text);
      wrap.appendChild(body);

      if (!isUser && Array.isArray(actions) && actions.length > 0) {
        var row = document.createElement('div');
        row.className = 'flex flex-wrap gap-1.5 pt-1';
        actions.forEach(function(act) {
          if (act.action === 'openBookingModal') {
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'px-2.5 py-1 rounded bg-light-primary text-light-on-primary text-xs font-bold hover:bg-light-primary-container';
            b.textContent = act.label;
            b.onclick = function() { toggleRovaChat(false); openBookingModal(); };
            row.appendChild(b);
          } else if (act.url) {
            var a = document.createElement('a');
            a.href = act.url;
            a.className = 'px-2.5 py-1 rounded bg-light-surface-container-lowest border border-light-outline-variant text-xs font-bold text-light-primary hover:border-light-primary';
            a.textContent = act.label;
            row.appendChild(a);
          }
        });
        wrap.appendChild(row);
      }

      box.appendChild(wrap);
      box.scrollTop = box.scrollHeight;
    }

    function sendRovaQuick(text) {
      var input = document.getElementById('rova-ai-input');
      if (input) input.value = text;
      submitRovaChat(new Event('submit'));
    }

    function submitRovaChat(e) {
      if (e) e.preventDefault();
      var input = document.getElementById('rova-ai-input');
      var sendBtn = document.getElementById('rova-ai-send');
      if (!input) return;
      var msg = input.value.trim();
      if (!msg) return;

      appendRovaMessage(msg, true);
      input.value = '';
      if (sendBtn) sendBtn.disabled = true;

      var tokenMeta = document.querySelector('meta[name="csrf-token"]');
      fetch("{{ route('ai.chat') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': tokenMeta ? tokenMeta.getAttribute('content') : ''
        },
        body: JSON.stringify({ message: msg })
      })
      .then(function(r) { return r.json(); })
      .then(function(data) {
        appendRovaMessage(data.reply || 'Please ask about Rova pricing, tracks, or slots.', false, data.actions || []);
      })
      .catch(function() {
        appendRovaMessage('Sorry, I could not reach the server. Please try again or contact sales@thenexteck.com.', false);
      })
      .finally(function() {
        if (sendBtn) sendBtn.disabled = false;
      });
    }
  </script>
  @stack('scripts')
</body>
</html>
