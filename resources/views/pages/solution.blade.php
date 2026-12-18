@extends('layouts.app')

@section('title', 'Solution — Rova AI + Human Lead Generation Engine')

@section('meta_description', 'Explore Rova’s 4-module B2B lead generation suite: 5M+ ICP intelligence, 30-day outbound cadence, human-polished social & ads, and AEO/GEO/SEO.')
@section('meta_keywords', 'Rova solution suite, B2B prospect intelligence, outbound email, social ads, AEO GEO SEO')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
    { "@@type": "ListItem", "position": 2, "name": "Solution", "item": "{{ url()->current() }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Service",
  "name": "Rova 4-Module AI + Human Lead Generation Suite",
  "provider": { "@@id": "{{ url('/') }}#organization" },
  "serviceType": "B2B Lead Generation & Appointment Setting",
  "hasOfferCatalog": {
    "@@type": "OfferCatalog",
    "name": "Rova Solution Modules",
    "itemListElement": [
      { "@@type": "Offer", "itemOffered": { "@@type": "Service", "name": "5M+ B2B Prospect Intelligence" } },
      { "@@type": "Offer", "itemOffered": { "@@type": "Service", "name": "Track 1: CTA Landing Page & 30-Day Email Cadence" } },
      { "@@type": "Offer", "itemOffered": { "@@type": "Service", "name": "Track 2: Human-Polished Social & Winner Ads" } },
      { "@@type": "Offer", "itemOffered": { "@@type": "Service", "name": "Track 3: AEO, GEO & SEO Authority" } }
    ]
  }
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'Solution'])

      <!-- Solution Hero -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
          <div class="inline-flex items-center gap-gutter-sm px-3.5 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant w-fit">
            <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">Rova Solution Suite</span>
            <span class="text-light-on-surface-variant">·</span>
            <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">AI Scale + Human Craft</span>
          </div>
          <div class="max-w-3xl flex flex-col gap-gutter-sm">
            <h1 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
              One integrated lead engine. Four specialized modules working in lockstep.
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
              Instead of stitching together separate data brokers, email tools, social agencies, and SEO consultants, Rova unifies 5M+ data extraction, 3-track execution, human craftsmanship, and appointment booking.
            </p>
          </div>
        </div>
      </section>

      <!-- 4-Module Solution Grid -->
      <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">

          <!-- Module 1: 5M+ ICP Intelligence -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">CORE DATA · 5M+</span>
                <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">database</span>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">5 Million B2B Prospect Intelligence</h2>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                AI extracts exact buyer matches using your company profile—business type, location, job position, and company size—while human strategists validate list quality before outreach begins.
              </p>
            </div>
            <div class="pt-4 border-t border-light-outline-variant grid grid-cols-2 gap-3">
              <div class="p-3 rounded-lg bg-light-surface-container-low">
                <span class="font-mono text-mono-sm text-light-secondary block" data-design-text-token="mono-sm">AI Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">5M+ filtering &amp; enrichment</span>
              </div>
              <div class="p-3 rounded-lg bg-light-surface-variant">
                <span class="font-mono text-mono-sm text-light-primary block" data-design-text-token="mono-sm">Human Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">ICP fit &amp; angle approval</span>
              </div>
            </div>
          </article>

          <!-- Module 2: Track 1 Landing & Email -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">TRACK 01 · OUTBOUND</span>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">mail</span>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">CTA Landing Page &amp; 30-Day Follow-Up</h2>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Every campaign launches with a dedicated landing page and clear CTA, paired with automated email follow-ups at Day 3, 7, 15, and 30 crafted to earn replies.
              </p>
            </div>
            <div class="pt-4 border-t border-light-outline-variant grid grid-cols-2 gap-3">
              <div class="p-3 rounded-lg bg-light-surface-container-low">
                <span class="font-mono text-mono-sm text-light-secondary block" data-design-text-token="mono-sm">AI Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Page build &amp; 3/7/15/30d sends</span>
              </div>
              <div class="p-3 rounded-lg bg-light-surface-variant">
                <span class="font-mono text-mono-sm text-light-primary block" data-design-text-token="mono-sm">Human Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">CTA clarity &amp; peer-level tone</span>
              </div>
            </div>
          </article>

          <!-- Module 3: Track 2 Social + Paid Ads -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">TRACK 02 · SOCIAL + ADS</span>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">campaign</span>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Human-Polished Social &amp; Winner Ads</h2>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                AI drafts posts for Instagram, TikTok, and LinkedIn; human editors polish every word before publishing. Top-performing posts trigger paid ad prompts for maximum ROI.
              </p>
            </div>
            <div class="pt-4 border-t border-light-outline-variant grid grid-cols-2 gap-3">
              <div class="p-3 rounded-lg bg-light-surface-container-low">
                <span class="font-mono text-mono-sm text-light-secondary block" data-design-text-token="mono-sm">AI Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Drafting &amp; winner detection</span>
              </div>
              <div class="p-3 rounded-lg bg-light-surface-variant">
                <span class="font-mono text-mono-sm text-light-primary block" data-design-text-token="mono-sm">Human Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Pre-publish polish &amp; ad boost</span>
              </div>
            </div>
          </article>

          <!-- Module 4: Track 3 AEO/GEO/SEO + Booking -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
            <div class="flex flex-col gap-3">
              <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">TRACK 03 · AEO / GEO / SEO</span>
                <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">travel_explore</span>
              </div>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">AI Search Visibility &amp; Appointment Booking</h2>
              <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
                Structures your landing page so buyers discover you on Google, ChatGPT, and Claude—with integrated appointment booking embedded across every journey.
              </p>
            </div>
            <div class="pt-4 border-t border-light-outline-variant grid grid-cols-2 gap-3">
              <div class="p-3 rounded-lg bg-light-surface-container-low">
                <span class="font-mono text-mono-sm text-light-secondary block" data-design-text-token="mono-sm">AI Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Schema, entities &amp; calendar sync</span>
              </div>
              <div class="p-3 rounded-lg bg-light-surface-variant">
                <span class="font-mono text-mono-sm text-light-primary block" data-design-text-token="mono-sm">Human Role</span>
                <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Citation proof &amp; booking UX</span>
              </div>
            </div>
          </article>

        </div>
      </section>

      <!-- CTA Band -->
      <section class="py-section-mobile lg:py-section bg-light-surface">
        <div class="max-w-4xl mx-auto px-page-margin-mobile lg:px-page-margin text-center flex flex-col items-center gap-gutter-md">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
            See how Rova&#39;s 3-track solution maps to your buyer profile.
          </h2>
          <button type="button" onclick="openBookingModal()" class="inline-flex items-center gap-2 px-6 py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
            <span data-design-text-token="label-lg">Book a Solution Walkthrough</span>
          </button>
        </div>
      </section>

    </main>
@endsection
