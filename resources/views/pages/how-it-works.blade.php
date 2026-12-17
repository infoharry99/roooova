@extends('layouts.app')

@section('title', 'How It Works — Rova AI + Human Lead Generation Engine')

@section('meta_description', 'See how Rova extracts ideal buyers from 5M+ B2B records and converts them across 3 human-crafted tracks into booked calendar appointments.')
@section('meta_keywords', 'how Rova works, 5M ICP extraction, 30-day email cadence, AEO GEO SEO workflow')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
    { "@@type": "ListItem", "position": 2, "name": "How It Works", "item": "{{ url()->current() }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "HowTo",
  "name": "How Rova Turns 5M+ B2B Records into Booked Appointments",
  "step": [
    { "@@type": "HowToStep", "position": 1, "name": "4-Axis ICP Extraction", "text": "Filter 5M+ records by business type, location, job position, and company size." },
    { "@@type": "HowToStep", "position": 2, "name": "Track 1: Landing Page & 30-Day Email", "text": "Launch a dedicated CTA landing page with automated Day 3, 7, 15, and 30 follow-ups." },
    { "@@type": "HowToStep", "position": 3, "name": "Track 2: Human-Polished Social & Ads", "text": "Polish AI social drafts for IG, TikTok, and LinkedIn and boost proven organic winners." },
    { "@@type": "HowToStep", "position": 4, "name": "Track 3: AEO, GEO & SEO + Booking", "text": "Index authority for Google, ChatGPT, and Claude and book qualified calls directly." }
  ]
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'How It Works'])

      <!-- Page Header: AI Heavy Lifting + Human Craftsmanship -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <div class="inline-flex items-center gap-gutter-sm px-3.5 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant w-fit">
              <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">System Architecture</span>
              <span class="text-light-on-surface-variant">·</span>
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">AI + Human Workflow</span>
            </div>
            <!-- COMPONENT: typography-display -->
            <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-md" class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance">
              How Rova turns 5M+ records into booked appointments across 3 tracks.
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-lg">
              AI executes the data extraction, multi-channel drafting, and search indexing at scale. Senior human craftsmen refine the voice, approve every social post, and steer ad spend toward proven winners.
            </p>
          </div>

          <!-- Quick Legend Card -->
          <div class="lg:col-span-5 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-md">
            <span class="font-mono text-mono-sm text-light-on-surface-variant uppercase" data-design-text-token="mono-sm">Effort Allocation</span>
            <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-light-secondary mt-0.5" aria-hidden="true">smart_toy</span>
              <div>
                <h2 class="font-title text-title-md text-light-secondary" data-design-text-token="title-md">AI Does the Heavy Lifting</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">5M+ ICP filtering, landing page generation, 3/7/15/30d email scheduling, social drafting, and AEO/GEO/SEO structuring.</p>
              </div>
            </div>
            <div class="p-4 rounded-lg bg-light-surface-variant border border-light-outline-variant flex items-start gap-3">
              <span class="material-symbols-outlined text-light-primary mt-0.5" aria-hidden="true">edit_note</span>
              <div>
                <h2 class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Human Craftsmanship Brings Results</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Strategic messaging review, human-polished social posts before publishing, winning-post ad selection, and conversion tuning.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Step 1: Customer Profile & Graphical 5M+ Data Extraction Funnel -->
      <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-2">
              <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Phase 01 · Customer Intelligence &amp; 5M+ Extraction</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                Pinpoint your exact customer type before a single message is sent.
              </h2>
            </div>
            <span class="px-3.5 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm tabular-nums" data-design-text-token="mono-sm">5,000,000+ Records Indexed</span>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <!-- 4 ICP Parameters -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-3">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">1. Type of Business</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">domain</span>
                  </div>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                    AI maps NAICS/SIC verticals, tech stack, and buying signals; human strategists remove poor-fit sub-niches.
                  </p>
                </div>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">e.g. B2B SaaS · FinTech · Logistics</span>
              </div>

              <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-3">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">2. Target Location</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">location_on</span>
                  </div>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                    Geo-fenced by country, metro, or regional market so outreach and booking slots align with local time zones.
                  </p>
                </div>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">e.g. UK · North America · EU · APAC</span>
              </div>

              <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-3">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">3. People with Position</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">badge</span>
                  </div>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                    Targets verified decision-makers—Directors, Founders, VPs, and Offshore Tech Leads—with direct routing.
                  </p>
                </div>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">e.g. Director · CTO · Tech Lead</span>
              </div>

              <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-3">
                <div class="flex flex-col gap-2">
                  <div class="flex items-center justify-between">
                    <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">4. Company Size</span>
                    <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">groups</span>
                  </div>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                    Filters by headcount and revenue band so your team only meets buyers who fit your delivery capacity.
                  </p>
                </div>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">e.g. 10–50 · 50–250 · 250+ Staff</span>
              </div>
            </div>

            <!-- Graphical 5M+ Extraction Funnel -->
            <div class="lg:col-span-5 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
              <div class="flex items-center justify-between">
                <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Graphical 5M+ Funnel</span>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">Sample Run</span>
              </div>

              <div class="flex flex-col gap-3">
                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-on-surface">1. Rova Master Index</span>
                    <span class="text-light-secondary">5,000,000+</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden">
                    <div class="h-full w-full bg-light-secondary rounded-full"></div>
                  </div>
                </div>

                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-on-surface">2. Business Type + Geo Match</span>
                    <span class="text-light-secondary">184,000</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden">
                    <div class="h-full w-3/4 bg-light-secondary rounded-full"></div>
                  </div>
                </div>

                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-on-surface">3. Role + Company Size Filter</span>
                    <span class="text-light-secondary">14,200</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden">
                    <div class="h-full w-1/2 bg-light-secondary rounded-full"></div>
                  </div>
                </div>

                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-primary font-bold">4. Human-Verified ICP Cohort</span>
                    <span class="text-light-primary font-bold">1,850 Ready</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden">
                    <div class="h-full w-1/3 bg-light-primary rounded-full"></div>
                  </div>
                </div>
              </div>

              <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Auto-triggers Tracks 1, 2 &amp; 3</span>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_downward</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Phase 02: Graphical 3-Track Architecture + Detailed Breakdown -->
      <section id="tracks-detail" class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Phase 02 · Graphical 3-Track Architecture</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
              Three parallel tracks—each pairing AI automation with a human craftsmanship gate.
            </h2>
          </div>

          <!-- Unified Graphical Flow Map -->
          <div class="p-6 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">End-to-End Track Flow</span>
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">All 3 Tracks Converge → Appointment Booking</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
                <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">TRACK 01 · OUTBOUND</span>
                <div class="flex flex-wrap items-center gap-1.5 font-mono text-mono-sm text-light-on-surface">
                  <span class="px-2 py-0.5 rounded bg-light-surface-container">CTA Page</span>
                  <span>→</span>
                  <span class="px-2 py-0.5 rounded bg-light-surface-container">Email</span>
                  <span>→</span>
                  <span class="px-2 py-0.5 rounded bg-light-surface-variant text-light-primary">3/7/15/30d</span>
                </div>
              </div>
              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
                <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">TRACK 02 · SOCIAL</span>
                <div class="flex flex-wrap items-center gap-1.5 font-mono text-mono-sm text-light-on-surface">
                  <span class="px-2 py-0.5 rounded bg-light-surface-container">AI Draft</span>
                  <span>→</span>
                  <span class="px-2 py-0.5 rounded bg-light-surface-variant text-light-primary">Human Polish</span>
                  <span>→</span>
                  <span class="px-2 py-0.5 rounded bg-light-secondary-container text-light-on-secondary-container">Boost Winner</span>
                </div>
              </div>
              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
                <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">TRACK 03 · DISCOVERY</span>
                <div class="flex flex-wrap items-center gap-1.5 font-mono text-mono-sm text-light-on-surface">
                  <span class="px-2 py-0.5 rounded bg-light-surface-container">AEO/GEO/SEO</span>
                  <span>→</span>
                  <span class="px-2 py-0.5 rounded bg-light-secondary-container text-light-on-secondary-container">Google · GPT · Claude</span>
                </div>
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-gutter-lg">

            <!-- TRACK 1 -->
            <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
              <div class="lg:col-span-5 flex flex-col gap-3">
                <div class="flex items-center gap-2">
                  <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">TRACK 01</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Landing Page + Email Follow-Up</span>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">
                  Dedicated CTA Landing Page &amp; 30-Day Email Cadence
                </h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                  Rova creates a conversion-focused landing page with a clear CTA, emails every identified business, and runs disciplined follow-ups at Day 3, 7, 15, and 30.
                </p>
              </div>

              <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                  <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                    <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Generates landing page layout, personalizes outreach per ICP role, and automates 3/7/15/30-day triggers.</p>
                  </div>
                  <div class="p-4 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                    <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Sharpens CTA framing, refines subject lines, and calibrates follow-up tone so emails read like a senior peer.</p>
                  </div>
                </div>
                <!-- Cadence Timeline -->
                <div class="p-4 rounded-lg bg-light-surface-container border border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
                  <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Follow-Up Schedule:</span>
                  <div class="flex flex-wrap items-center gap-2 font-mono text-mono-sm tabular-nums">
                    <span class="px-2.5 py-1 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface">Day 0 Send</span>
                    <span class="text-light-on-surface-variant">→</span>
                    <span class="px-2.5 py-1 rounded bg-light-surface-variant text-light-primary">Day 3</span>
                    <span class="px-2.5 py-1 rounded bg-light-surface-variant text-light-primary">Day 7</span>
                    <span class="px-2.5 py-1 rounded bg-light-surface-variant text-light-primary">Day 15</span>
                    <span class="px-2.5 py-1 rounded bg-light-surface-variant text-light-primary">Day 30</span>
                  </div>
                </div>
              </div>
            </article>

            <!-- TRACK 2 -->
            <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
              <div class="lg:col-span-5 flex flex-col gap-3">
                <div class="flex items-center gap-2">
                  <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">TRACK 02</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Social + Paid Ad Winners</span>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">
                  Human-Polished Social Across IG, TikTok &amp; LinkedIn
                </h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                  AI drafts social content, human editors polish every post before publishing, and Rova prompts you to put paid ad budget only behind posts already winning organically.
                </p>
              </div>

              <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                  <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                    <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Drafts hooks, captions, and short-form scripts for Instagram, TikTok, and LinkedIn, then monitors engagement velocity.</p>
                  </div>
                  <div class="p-4 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                    <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Polishes every post before submission and confirms which top-performing posts merit paid ad spend for higher ROI.</p>
                  </div>
                </div>
                <div class="p-4 rounded-lg bg-light-surface-container border border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
                  <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Publishing &amp; Paid Gate:</span>
                  <div class="flex flex-wrap items-center gap-2 font-mono text-mono-sm">
                    <span class="px-2.5 py-1 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface">Instagram</span>
                    <span class="px-2.5 py-1 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface">TikTok</span>
                    <span class="px-2.5 py-1 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface">LinkedIn</span>
                    <span class="text-light-on-surface-variant">→</span>
                    <span class="px-2.5 py-1 rounded bg-light-secondary text-light-on-secondary">Boost Winner with Paid Ads</span>
                  </div>
                </div>
              </div>
            </article>

            <!-- TRACK 3 -->
            <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
              <div class="lg:col-span-5 flex flex-col gap-3">
                <div class="flex items-center gap-2">
                  <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">TRACK 03</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">AEO · GEO · SEO</span>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">
                  Discoverable on Google, ChatGPT, Claude &amp; AI Models
                </h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
                  Rova optimizes your landing page for Answer Engine Optimization (AEO), Generative Engine Optimization (GEO), and SEO so buyers find you wherever they search.
                </p>
              </div>

              <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                  <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                    <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Implements structured schema, entity relationships, and semantic Q&amp;A blocks tailored for LLM retrieval.</p>
                  </div>
                  <div class="p-4 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                    <p class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Verifies domain accuracy, proof points, and buyer-intent phrasing so AI assistants cite your brand with confidence.</p>
                  </div>
                </div>
                <div class="p-4 rounded-lg bg-light-surface-container border border-light-outline-variant flex flex-wrap items-center justify-between gap-3">
                  <span class="font-label text-label-md text-light-on-surface" data-design-text-token="label-md">Indexed Across:</span>
                  <div class="flex flex-wrap items-center gap-2 font-mono text-mono-sm">
                    <span class="px-2.5 py-1 rounded bg-light-secondary-container text-light-on-secondary-container">Google Search</span>
                    <span class="px-2.5 py-1 rounded bg-light-secondary-container text-light-on-secondary-container">ChatGPT</span>
                    <span class="px-2.5 py-1 rounded bg-light-secondary-container text-light-on-secondary-container">Claude</span>
                    <span class="px-2.5 py-1 rounded bg-light-secondary-container text-light-on-secondary-container">AI Models</span>
                  </div>
                </div>
              </div>
            </article>

          </div>
        </div>
      </section>

      <!-- Phase 03: Appointment Booking Throughout the Journey -->
      <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Phase 03 · Continuous Conversion</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
              Appointment booking woven into every touchpoint.
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Whether a prospect clicks your Day 7 email, taps a human-polished LinkedIn post, or discovers you through ChatGPT or Claude, Rova routes them straight into a frictionless appointment booking flow.
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
              <button type="button" onclick="openBookingModal()" class="inline-flex items-center gap-2 px-6 py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                <span data-design-text-token="label-lg">Test the Appointment Booking Flow</span>
              </button>
            </div>
          </div>

          <div class="lg:col-span-5 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
            <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Entry Points</span>
            <div class="p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
              <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Track 1 Landing Page CTA &amp; Emails</span>
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">→ Book</span>
            </div>
            <div class="p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
              <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Track 2 Social Bio &amp; Boosted Ads</span>
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">→ Book</span>
            </div>
            <div class="p-3 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex items-center justify-between">
              <span class="font-body text-body-sm text-light-on-surface" data-design-text-token="body-sm">Track 3 Google / ChatGPT / Claude</span>
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">→ Book</span>
            </div>
          </div>
        </div>
      </section>

    </main>
@endsection
