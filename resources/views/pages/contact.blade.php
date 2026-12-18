@extends('layouts.app')

@section('title', 'Contact — Rova AI + Human Lead Generation Engine')

@section('meta_description', 'Contact Rova senior AI + human strategists (+44-7879 175585, sales@thenexteck.com) to request your free 5M+ ICP match sample.')
@section('meta_keywords', 'contact Rova, Rova strategy call, 5M ICP sample, sales@thenexteck.com')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
    { "@@type": "ListItem", "position": 2, "name": "Contact", "item": "{{ url()->current() }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ContactPage",
  "name": "Contact Rova Senior AI + Human Strategists",
  "url": "{{ url()->current() }}",
  "mainEntity": { "@@id": "{{ url('/') }}#organization" }
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'Contact'])

      <!-- Contact Hero + Clear CTA + Form -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

          <!-- Left Column: Direct Contact & Clear CTA -->
          <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm">
              <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Talk to Senior AI + Human Strategists</span>
              <h1 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
                Start your 3-track lead engine today.
              </h1>
              <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
                Share your company profile and target customer criteria. Our team will run a live 5M+ record match check and map your AI + human launch plan.
              </p>
            </div>

            <!-- Direct Channels -->
            <div class="flex flex-col gap-3">
              <a href="tel:+447879175585" class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors duration-state-change flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-10 rounded-md bg-light-surface-variant text-light-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">call</span>
                  </span>
                  <div>
                    <span class="font-label text-label-md text-light-on-surface-variant block" data-design-text-token="label-md">Direct Phone</span>
                    <span class="font-mono text-mono-md text-light-on-surface tabular-nums" data-design-text-token="mono-md">+44-7879 175585</span>
                  </div>
                </div>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_outward</span>
              </a>

              <a href="mailto:sales@thenexteck.com" class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-secondary transition-colors duration-state-change flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                  <span class="w-10 h-10 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">mail</span>
                  </span>
                  <div>
                    <span class="font-label text-label-md text-light-on-surface-variant block" data-design-text-token="label-md">Sales &amp; Partnerships</span>
                    <span class="font-mono text-mono-md text-light-on-surface" data-design-text-token="mono-md">sales@thenexteck.com</span>
                  </div>
                </div>
                <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">arrow_outward</span>
              </a>
            </div>

            <!-- Trust Note -->
            <div class="p-5 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-2">
              <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">25 Years Enterprise AI Heritage</span>
              <p class="font-body text-body-sm text-light-on-surface-variant text-pretty" data-design-text-token="body-sm">
                Every inquiry is reviewed by senior strategists—never dumped into an automated bot queue. Trusted by Pearlcon, Hyst, BizConn, and Firmry AI Automation.
              </p>
            </div>
          </div>

          <!-- Right Column: Clear CTA Contact & ICP Form -->
          <div class="lg:col-span-7 p-8 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
            <div class="flex flex-col gap-1">
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Request Your 5M+ ICP Sample &amp; Consultation</h2>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                Tell us who you want to reach—we&#39;ll reply within one business day with matched prospect counts and a 3-track rollout plan.
              </p>
            </div>

            <form id="contact-form" method="POST" action="{{ route('contact.submit') }}" class="flex flex-col gap-4">
              @csrf
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                  <label for="full-name" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Full Name</label>
                  <input id="full-name" name="fullName" type="text" required value="{{ old('fullName') }}" placeholder="Your full name" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                </div>
                <div class="flex flex-col gap-1.5">
                  <label for="work-email" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Work Email</label>
                  <input id="work-email" name="workEmail" type="email" required value="{{ old('workEmail') }}" placeholder="name@company.com" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-1.5">
                  <label for="company-name" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Company Name</label>
                  <input id="company-name" name="companyName" type="text" required value="{{ old('companyName') }}" placeholder="Your company name" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                </div>
                <div class="flex flex-col gap-1.5">
                  <label for="phone-number" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Phone Number</label>
                  <input id="phone-number" name="phoneNumber" type="tel" value="{{ old('phoneNumber') }}" placeholder="+44 7700 900000" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                </div>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="target-icp" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Target Customer Profile (Business Type, Location, Role, Size)</label>
                <input id="target-icp" name="targetIcp" type="text" required value="{{ old('targetIcp') }}" placeholder="e.g., B2B SaaS &amp; Manufacturing Directors in UK, 50-250 employees" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="track-focus" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Primary Track Interest</label>
                <select id="track-focus" name="trackFocus" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">
                  <option value="all">Full 3-Track Engine + Appointment Booking</option>
                  <option value="track1">Track 1: Landing Page + 3/7/15/30-Day Email</option>
                  <option value="track2">Track 2: Human-Polished Social + Paid Ads</option>
                  <option value="track3">Track 3: AEO, GEO &amp; SEO (Google, ChatGPT, Claude)</option>
                </select>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="message" class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Project Goals (Optional)</label>
                <textarea id="message" name="message" rows="3" placeholder="Tell us about your current lead goals or timeline..." class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0">{{ old('message') }}</textarea>
              </div>

              <div class="pt-2 flex flex-wrap items-center justify-between gap-4">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">send</span>
                  <span data-design-text-token="label-lg">Send Inquiry &amp; Request ICP Sample</span>
                </button>
                <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Response within 24h</span>
              </div>

              @if ($errors->any())
              <div class="p-4 rounded-lg bg-light-error-container text-light-on-error-container font-body text-body-md" role="alert">
                <ul class="list-disc pl-5 space-y-1">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
              @endif

              @if (session('contact_success'))
              <div id="contact-success" class="p-4 rounded-lg bg-light-secondary-container text-light-on-secondary-container font-body text-body-md" role="status">
                {{ session('contact_success') }}
              </div>
              @endif
            </form>
          </div>

        </div>
      </section>

    </main>
@endsection
