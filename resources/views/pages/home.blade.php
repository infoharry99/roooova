@extends('layouts.app')

@section('title', 'Rova — AI + Human Lead Generation Engine')

@section('meta_description', 'Rova combines 5M+ B2B prospect intelligence and 3-track AI execution with 100% human craftsmanship to book qualified strategy calls on your calendar.')
@section('meta_keywords', 'Rova, AI lead generation, human craftsmanship, 5M B2B database, 3-track lead engine, AEO, GEO, SEO, SXO')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "How does Rova combine AI and human craftsmanship?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "AI handles 5M+ B2B prospect filtering, landing page builds, 3/7/15/30-day email cadences, social drafts, and AEO/GEO/SEO schema. Senior human strategists validate ICP fit, polish 100% of social posts and copy, and allocate paid ad spend only to proven organic winners."
      }
    },
    {
      "@@type": "Question",
      "name": "What is included in Rova's 3-Track Lead Engine?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "Track 1 builds a dedicated CTA landing page with 3/7/15/30-day email follow-ups. Track 2 publishes human-polished Instagram, TikTok, and LinkedIn content and boosts winning posts. Track 3 builds AEO, GEO, and SEO authority so buyers find you on Google, ChatGPT, and Claude."
      }
    },
    {
      "@@type": "Question",
      "name": "How much do Rova packages cost?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "With the 40% New Year Discount (valid till 1st Jan), Silver is £299/mo (1,000 contacts + 100 mobiles), Gold is £479/mo (3,000 contacts + 200 mobiles), and Platinum is £779/mo (5,000 contacts + 300 mobiles)."
      }
    }
  ]
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">

      <!-- Centered Editorial Hero + Interactive Blueprint -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col items-center text-center gap-gutter-xl">

          <!-- AI + Human Split Badge -->
          <div class="inline-flex flex-wrap items-center justify-center gap-gutter-sm px-4 py-2 rounded-full bg-light-surface-container-low border border-light-outline-variant">
            <span class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">smart_toy</span>
              AI Heavy Lifting (5M+ Data)
            </span>
            <span class="text-light-on-surface-variant">+</span>
            <span class="inline-flex items-center gap-1.5 font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_note</span>
              Human Craftsmanship
            </span>
          </div>

          <a href="#pricing" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm hover:opacity-90 transition-opacity" data-design-text-token="mono-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">celebration</span>
            <span>40% New Year Discount · Offer valid till 1st Jan →</span>
          </a>

          <div class="max-w-4xl flex flex-col items-center gap-gutter-md">
            <!-- COMPONENT: typography-display -->
            <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance">
              AI does the heavy lifting. Human craftsmanship brings the result.
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-lg">
              Rova turns your company profile into a 3-track lead engine—extracting decision-makers from 5M+ records while senior strategists refine every message, post, and search page until appointments land on your calendar.
            </p>
          </div>

          <div class="flex flex-wrap items-center justify-center gap-gutter-md">
            <!-- COMPONENT: button-with-icon -->
            <button data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" type="button" onclick="openBookingModal()" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
              <span data-design-text-token="label-lg">Book an Appointment</span>
            </button>

            <!-- COMPONENT: button-secondary -->
            <a href="#how-it-works" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary">
              <span data-design-text-token="label-lg">Inspect the 3-Track Blueprint</span>
            </a>
          </div>

          <!-- Hero Interactive Command Blueprint -->
          <div class="w-full mt-gutter-md p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-left">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
              <!-- AI vs Human Split Summary -->
              <div class="lg:col-span-4 flex flex-col gap-gutter-md pr-0 lg:pr-6 lg:border-r border-light-outline-variant">
                <div class="flex items-center justify-between">
                  <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Live Engine Balance</span>
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-md" data-design-text-token="label-md">Active</span>
                </div>
                <div class="flex flex-col gap-gutter-sm">
                  <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                    <div class="flex items-center justify-between mb-1">
                      <span class="font-title text-title-md text-light-secondary" data-design-text-token="title-md">AI Execution Layer</span>
                      <span class="font-mono text-mono-md text-light-secondary tabular-nums" data-design-text-token="mono-md">5M+</span>
                    </div>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                      ICP extraction, landing page build, 3/7/15/30d cadence, social drafts, AEO/GEO/SEO schema.
                    </p>
                  </div>
                  <div class="p-4 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                    <div class="flex items-center justify-between mb-1">
                      <span class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Human Craftsmanship</span>
                      <span class="font-mono text-mono-md text-light-primary tabular-nums" data-design-text-token="mono-md">100%</span>
                    </div>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                      Editorial polish on every social post, strategic ad-spend selection, and conversion copy review.
                    </p>
                  </div>
                </div>
              </div>

              <!-- 3-Track Command Snapshot -->
              <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                  <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">TRACK 01</span>
                    <span class="material-symbols-outlined text-light-primary" aria-hidden="true">mail</span>
                  </div>
                  <div>
                    <h2 class="font-title text-title-md text-light-on-surface mb-1" data-design-text-token="title-md">Landing Page &amp; Email</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Clear CTA page + automated follow-ups at Day 3, 7, 15 &amp; 30.</p>
                  </div>
                  <div class="flex items-center gap-1.5 font-mono text-mono-sm text-light-secondary tabular-nums" data-design-text-token="mono-sm">
                    <span>3d</span><span>→</span><span>7d</span><span>→</span><span>15d</span><span>→</span><span>30d</span>
                  </div>
                </div>

                <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                  <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">TRACK 02</span>
                    <span class="material-symbols-outlined text-light-primary" aria-hidden="true">campaign</span>
                  </div>
                  <div>
                    <h2 class="font-title text-title-md text-light-on-surface mb-1" data-design-text-token="title-md">Human-Polished Social</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">AI drafts, human refines for IG, TikTok &amp; LinkedIn. Boost winners.</p>
                  </div>
                  <div class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">
                    IG · TikTok · LinkedIn
                  </div>
                </div>

                <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                  <div class="flex items-center justify-between">
                    <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">TRACK 03</span>
                    <span class="material-symbols-outlined text-light-primary" aria-hidden="true">travel_explore</span>
                  </div>
                  <div>
                    <h2 class="font-title text-title-md text-light-on-surface mb-1" data-design-text-token="title-md">AEO, GEO &amp; SEO</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Indexed to surface in Google, ChatGPT, Claude &amp; AI answers.</p>
                  </div>
                  <div class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">
                    Google · ChatGPT · Claude
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <!-- Proof Strip: Real Clients -->
      <section class="py-8 bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-wrap items-center justify-between gap-gutter-lg">
          <span class="font-label text-label-md text-light-on-surface-variant uppercase" data-design-text-token="label-md">Trusted by growing enterprises</span>
          <div class="flex flex-wrap items-center gap-gutter-xl">
            <span class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Pearlcon</span>
            <span class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Hyst</span>
            <span class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">BizConn</span>
            <span class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Firmry AI Automation</span>
          </div>
          <span class="font-mono text-mono-sm text-light-primary tabular-nums" data-design-text-token="mono-sm">25+ Yrs Enterprise AI Heritage</span>
        </div>
      </section>

      <!-- How It Works: Customer Intelligence Funnel + Graphical 3-Track Flow -->
      <section id="how-it-works" class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-gutter-sm">
              <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Customer Intelligence &amp; 3-Track Engine</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                Start with your exact customer profile, then launch all three tracks automatically.
              </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty" data-design-text-token="body-md">
              Rova maps your ideal customer across four criteria in our 5M+ database, then triggers three coordinated AI + human tracks into one booking calendar.
            </p>
          </div>

          <!-- Graphical Business Flow Architecture Diagram -->
          <figure class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-3">
            <div class="flex items-center justify-between px-2">
              <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">How Rova Brings You Business · End-to-End Flow</span>
              <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">Profile → 3 Tracks → Booked Calls</span>
            </div>
            <img src="{{ asset('assets/hero-dashboard.png') }}" loading="eager" alt="Rova lead generation architecture diagram: Create Profile and Identify Customers flowing into Track 1 Landing Page and Email, Track 2 Human-Polished Social, and Track 3 AEO, GEO and SEO, all converging into Appointment Booking" class="w-full h-auto rounded-lg border border-light-outline-variant">
          </figure>

          <!-- Part A: Detailed Customer ICP + Graphical 5M+ Extraction Funnel -->
          <div class="p-6 rounded-xl bg-light-surface-container-low border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">1. Type of Business</span>
                  <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">domain</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  AI maps industry verticals and tech stack; humans exclude poor-fit sub-niches.
                </p>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">SaaS · FinTech · Logistics</span>
              </div>

              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">2. Target Location</span>
                  <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">location_on</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  Geo-fenced by country, city, or region so outreach matches local buyer hours.
                </p>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">UK · US · EU · APAC</span>
              </div>

              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">3. People with Position</span>
                  <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">badge</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  Extracts verified decision-makers—Directors, Founders, VPs, and Tech Leads.
                </p>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">Director · CTO · Tech Lead</span>
              </div>

              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-2">
                <div class="flex items-center justify-between">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">4. Company Size</span>
                  <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">groups</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  Headcount and revenue bands tuned to your SME or mid-market deal capacity.
                </p>
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">10–50 · 50–250 · 250+ Staff</span>
              </div>
            </div>

            <!-- Graphical 5M+ Extraction Funnel -->
            <div class="lg:col-span-5 p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-4">
              <div class="flex items-center justify-between">
                <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">5M+ Customer Extraction Funnel</span>
                <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">AI + Human QA</span>
              </div>

              <div class="flex flex-col gap-3">
                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-on-surface">Master B2B Index</span>
                    <span class="text-light-secondary">5,000,000+</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden"><div class="h-full w-full bg-light-secondary rounded-full"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-on-surface">Business Type + Geo Match</span>
                    <span class="text-light-secondary">184,000</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden"><div class="h-full w-3/4 bg-light-secondary rounded-full"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-on-surface">Role + Company Size Filter</span>
                    <span class="text-light-secondary">14,200</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden"><div class="h-full w-1/2 bg-light-secondary rounded-full"></div></div>
                </div>
                <div class="flex flex-col gap-1">
                  <div class="flex items-center justify-between font-mono text-mono-sm tabular-nums">
                    <span class="text-light-primary font-bold">Human-Verified ICP Cohort</span>
                    <span class="text-light-primary font-bold">1,850 Ready</span>
                  </div>
                  <div class="w-full h-3 rounded-full bg-light-surface-container overflow-hidden"><div class="h-full w-1/3 bg-light-primary rounded-full"></div></div>
                </div>
              </div>

              <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Automatically launches Tracks 1, 2 &amp; 3</span>
                <span class="material-symbols-outlined text-light-primary" aria-hidden="true">arrow_downward</span>
              </div>
            </div>
          </div>

          <!-- Part B: Three Ways In, One Place to Land (4x4 AI / Human / Tool Matrix) -->
          <div id="tracks" class="flex flex-col gap-gutter-md">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
              <div class="flex flex-col gap-1">
                <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Three Ways In, One Place to Land</span>
                <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Every step colour-coded by who does it</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  No track ends at a machine: each one hands over to human judgement before anything goes public or costs money.
                </p>
              </div>
              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">● AI drafts &amp; scores</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">◆ Human approves &amp; closes</span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-surface-container text-light-on-surface font-mono text-mono-sm" data-design-text-token="mono-sm">■ Tools: 5M+ DB &amp; booking</span>
              </div>
            </div>

            <div class="flex flex-col gap-3">
              <!-- Row 1: Track 1 -->
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch">
                <div class="lg:col-span-2 p-3 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-center">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Track 1</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Outbound</span>
                </div>
                <div class="lg:col-span-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div class="p-3.5 rounded-xl bg-light-secondary-container/40 border border-light-outline-variant border-l-4 border-l-light-secondary">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Define target &amp; offer</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">UK SMEs, one sector, free audit</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-container border border-light-outline-variant border-l-4 border-l-light-outline">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant block mb-1" data-design-text-token="mono-sm">TOOL</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Pull verified contacts</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">300+ matched from 5M+ database</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-secondary-container/40 border border-light-outline-variant border-l-4 border-l-light-secondary">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Score &amp; personalise</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Rank, dedupe, 3/7/15/30d touches</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-variant/60 border border-light-outline-variant border-l-4 border-l-light-primary">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Approve &amp; send</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Warmed-up domain, clear opt-out</span>
                  </div>
                </div>
              </div>

              <!-- Row 2: Track 2 -->
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch">
                <div class="lg:col-span-2 p-3 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-center">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Track 2</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Social + Ads</span>
                </div>
                <div class="lg:col-span-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div class="p-3.5 rounded-xl bg-light-secondary-container/40 border border-light-outline-variant border-l-4 border-l-light-secondary">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Draft weekly posts</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Built from real audit findings</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-variant/60 border border-light-outline-variant border-l-4 border-l-light-primary">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Polish &amp; publish</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Instagram, TikTok &amp; LinkedIn</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-secondary-container/40 border border-light-outline-variant border-l-4 border-l-light-secondary">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Pick the winner</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Compare saves, comments, clicks</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-variant/60 border border-light-outline-variant border-l-4 border-l-light-primary">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Approve boost spend</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Hard cap, proven winners only</span>
                  </div>
                </div>
              </div>

              <!-- Row 3: Track 3 -->
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch">
                <div class="lg:col-span-2 p-3 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-center">
                  <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Track 3</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">AEO / GEO / SEO</span>
                </div>
                <div class="lg:col-span-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div class="p-3.5 rounded-xl bg-light-surface-container border border-light-outline-variant border-l-4 border-l-light-outline">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant block mb-1" data-design-text-token="mono-sm">TOOL</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Fix site foundations</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Crawlable pages, sitemap, console</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-container border border-light-outline-variant border-l-4 border-l-light-outline">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant block mb-1" data-design-text-token="mono-sm">TOOL</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Make AI-readable</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Schema &amp; plain 40–60 word answers</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-secondary-container/40 border border-light-outline-variant border-l-4 border-l-light-secondary">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Draft daily content</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">One buyer question, answer first</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-variant/60 border border-light-outline-variant border-l-4 border-l-light-primary">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Fact-check &amp; publish</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Verify in Google, ChatGPT &amp; Claude</span>
                  </div>
                </div>
              </div>

              <!-- Row 4: Convert -->
              <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch">
                <div class="lg:col-span-2 p-3 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-center">
                  <span class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Convert</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">One landing page</span>
                </div>
                <div class="lg:col-span-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  <div class="p-3.5 rounded-xl bg-light-surface-container border border-light-outline-variant border-l-4 border-l-light-outline">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant block mb-1" data-design-text-token="mono-sm">TOOL</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Audit CTA form</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Name, email, size, bottleneck</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-container border border-light-outline-variant border-l-4 border-l-light-outline">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant block mb-1" data-design-text-token="mono-sm">TOOL</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Booking link</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">30-minute review &amp; reminders</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-secondary-container/40 border border-light-outline-variant border-l-4 border-l-light-secondary">
                    <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Prepare the call</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Summary, 5-min reply, ROI brief</span>
                  </div>
                  <div class="p-3.5 rounded-xl bg-light-surface-variant/60 border border-light-outline-variant border-l-4 border-l-light-primary">
                    <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block mb-0.5">Discovery call</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Fixed-price next step in 24 hrs</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Merge Bar + Continuous Booking -->
            <div class="p-5 rounded-xl bg-light-primary text-light-on-primary flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
              <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_available</span>
                <div>
                  <h3 class="font-title text-title-lg" data-design-text-token="title-lg">All three tracks point to your CTA landing page &amp; booking calendar</h3>
                  <p class="font-body text-body-sm text-light-on-primary-container" data-design-text-token="body-sm">
                    Form, then booking, then AI preps your call brief, then your human team closes.
                  </p>
                </div>
              </div>
              <button type="button" onclick="openBookingModal()" class="px-5 py-2.5 rounded-md bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low shrink-0">
                <span data-design-text-token="label-lg">Preview Booking Flow</span>
              </button>
            </div>
          </div>

          <!-- Part C: Why the Pair Beats Either One Alone + Formula -->
          <div class="flex flex-col gap-gutter-md">
            <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Why the pair beats either one alone</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
              <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-light-secondary">
                <span class="font-title text-title-lg text-light-secondary block mb-3" data-design-text-token="title-lg">AI is best at</span>
                <ul class="flex flex-col gap-2 font-body text-body-sm text-light-on-surface-variant list-disc pl-5">
                  <li>Writing the filter list, scoring rubric, and 3/7/15/30-day sequences in minutes</li>
                  <li>Personalising across hundreds of contacts without losing the thread</li>
                  <li>Ranking which post, email, or audience produced booked calls</li>
                  <li>Keeping a steady blog and posting rhythm that most owners drop</li>
                  <li>Preparing call notes and first replies within the five-minute window</li>
                </ul>
              </div>
              <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant border-t-4 border-t-light-primary">
                <span class="font-title text-title-lg text-light-primary block mb-3" data-design-text-token="title-lg">Human craftsmanship is best at</span>
                <ul class="flex flex-col gap-2 font-body text-body-sm text-light-on-surface-variant list-disc pl-5">
                  <li>Choosing the sector, the offer, and what you will never say</li>
                  <li>Approving sends, publishing, and spend so nothing goes out unchecked</li>
                  <li>Fact-checking every number, client name, and claim in a post</li>
                  <li>Reading a room on the discovery call and quantifying the problem</li>
                  <li>Earning the fixed-price next step with a one-page proposal</li>
                </ul>
              </div>
            </div>
            <div class="p-5 rounded-xl bg-light-inverse-surface text-light-inverse-on-surface font-headline text-headline-sm text-center">
              AI speed + human judgement = more conversations, fewer mistakes, and a reputation that holds up.
            </div>
          </div>

          <!-- Part D: 7-Stage Conversion Funnel + Weekly Compounding Loop -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
            <!-- 7-Stage Funnel -->
            <div class="lg:col-span-6 p-6 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col justify-between gap-4">
              <div>
                <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">The Funnel the Engine Feeds</span>
                <h3 class="font-headline text-headline-md text-light-on-surface mt-1" data-design-text-token="headline-md">Machine-heavy top, human-led close</h3>
              </div>
              <div class="flex flex-col gap-2.5 font-mono text-mono-sm">
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-on-surface">Reach</span>
                  <div class="col-span-8"><div class="w-full px-3 py-1.5 rounded bg-light-surface-container text-light-on-surface">100% · Emails, posts, search, AI</div></div>
                </div>
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-on-surface">Visit page</span>
                  <div class="col-span-8"><div class="w-4/5 px-3 py-1.5 rounded bg-light-secondary-container text-light-on-secondary-container">78% · Tracked by source</div></div>
                </div>
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-on-surface">Form filled</span>
                  <div class="col-span-8"><div class="w-3/5 px-3 py-1.5 rounded bg-light-surface-container text-light-on-surface">56% · One short form</div></div>
                </div>
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-on-surface">Book review</span>
                  <div class="col-span-8"><div class="w-1/2 px-3 py-1.5 rounded bg-light-surface-container text-light-on-surface">42% · Reply inside 5 min</div></div>
                </div>
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-primary font-bold">Call held</span>
                  <div class="col-span-8"><div class="w-2/5 px-3 py-1.5 rounded bg-light-surface-variant text-light-primary">32% · You run it</div></div>
                </div>
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-primary font-bold">Proposal</span>
                  <div class="col-span-8"><div class="w-5/12 min-w-fit px-3 py-1.5 rounded bg-light-surface-variant text-light-primary">22% · Within 24 hrs</div></div>
                </div>
                <div class="grid grid-cols-12 items-center gap-2">
                  <span class="col-span-4 text-light-primary font-bold">Won</span>
                  <div class="col-span-8"><div class="w-1/3 min-w-fit px-3 py-1.5 rounded bg-light-primary text-light-on-primary">14% · Paid build</div></div>
                </div>
              </div>
            </div>

            <!-- Weekly Compounding Loop + Scorecard -->
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
              <div class="p-6 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-4">
                <div>
                  <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">The Weekly Compounding Loop</span>
                  <h3 class="font-headline text-headline-md text-light-on-surface mt-1" data-design-text-token="headline-md">Tracks 1, 2 &amp; 3 get sharper every week</h3>
                </div>
                <div class="grid grid-cols-2 gap-3">
                  <div class="p-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-primary block" data-design-text-token="mono-sm">01 · HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block">Paste the numbers</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Emails, posts, boosts &amp; bookings.</span>
                  </div>
                  <div class="p-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-secondary block" data-design-text-token="mono-sm">02 · AI</span>
                    <b class="font-title text-title-md text-light-on-surface block">Rank the results</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Find which message booked calls.</span>
                  </div>
                  <div class="p-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-secondary block" data-design-text-token="mono-sm">03 · AI</span>
                    <b class="font-title text-title-md text-light-on-surface block">Rewrite weakest</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">New hooks, subjects &amp; blog topics.</span>
                  </div>
                  <div class="p-3 rounded-lg bg-light-surface-container-lowest border border-light-outline-variant">
                    <span class="font-mono text-mono-sm text-light-primary block" data-design-text-token="mono-sm">04 · HUMAN</span>
                    <b class="font-title text-title-md text-light-on-surface block">Approve next week</b>
                    <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Sends, posts &amp; spend caps locked.</span>
                  </div>
                </div>
              </div>

              <!-- What to Track Scorecard -->
              <div class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
                <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">What We Track Weekly</span>
                <div class="divide-y divide-light-outline-variant font-body text-body-sm">
                  <div class="py-1.5 flex justify-between gap-4"><strong class="text-light-on-surface shrink-0">Email</strong><span class="text-light-on-surface-variant text-right">Delivered, bounce &lt;3%, positive replies</span></div>
                  <div class="py-1.5 flex justify-between gap-4"><strong class="text-light-on-surface shrink-0">Posts &amp; Boost</strong><span class="text-light-on-surface-variant text-right">Saves, comments, CPC, forms completed</span></div>
                  <div class="py-1.5 flex justify-between gap-4"><strong class="text-light-on-surface shrink-0">Blog &amp; AI</strong><span class="text-light-on-surface-variant text-right">Search Console clicks, ChatGPT &amp; Claude citations</span></div>
                  <div class="py-1.5 flex justify-between gap-4"><strong class="text-light-on-surface shrink-0">Booking &amp; Sales</strong><span class="text-light-on-surface-variant text-right">Bookings per 10 forms, proposals, cost per win</span></div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <!-- AI + Human Craftsmanship & 25-Year Enterprise Founders -->
      <section id="sme-benefits" class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCc95sGFKhwrw6dSaSkMj7JFzFUZcZDYrYgZoS3JEMIvo3JeNgDyHbR7KSx_uhu6sCd81vYz4rBe818sQxT-3zr9k1qg_e6ZTXAbY_641p2DdqnZ9XX1agd0RfTyR7WM8Rp_ELPyaSxh4q_Kt--zugo4Qys2Vt0QWGy_HlJmP4HEyVir_cHn1U9LoGyz2iQEEPzllazf4Jtp6s7MmyMFMFJ_hPwfmWgyPwzt34CSRk2-3R6v3n9NDnr7zzTvepfL5s" alt="Senior strategist and AI engineer collaborating on Rova campaign craftsmanship" class="w-full h-96 object-cover rounded-xl border border-light-outline-variant">
          </div>
          <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">25 Years Enterprise AI Craftsmanship</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
              Enterprise-grade AI rigor, built for SMEs without enterprise overhead.
            </h2>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty" data-design-text-token="body-md">
              Rova is the brainchild of founders with 25 years of senior technical leadership delivering AI solutions for large enterprises. We bring that same discipline to SMEs: AI handles data extraction, drafting, and multi-channel execution, while human craftsmen protect your brand voice and conversion quality.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-2">
              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
                <span class="font-mono text-mono-md text-light-secondary tabular-nums block mb-1" data-design-text-token="mono-md">5,000,000+</span>
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Verified business &amp; decision-maker records filtered by role, size &amp; location.</span>
              </div>
              <div class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
                <span class="font-mono text-mono-md text-light-primary tabular-nums block mb-1" data-design-text-token="mono-md">3 Tracks + Booking</span>
                <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Email, Human-Polished Social, and AEO/GEO/SEO running in parallel.</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Case Studies & Leadership Testimonials -->
      <section id="case-studies" class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-gutter-sm">
              <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Proven Client Outcomes</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                Real teams booking qualified pipelines with Rova.
              </h2>
            </div>
            <button type="button" onclick="openBookingModal()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-light-secondary text-light-on-secondary font-label text-label-lg transition-colors duration-state-change hover:opacity-90 w-fit">
              <span data-design-text-token="label-lg">Start Your 3-Track Pilot</span>
            </button>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
            <!-- COMPONENT: card-action (Pearlcon) -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-6 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
              <div class="flex flex-col gap-3">
                <header class="flex items-center justify-between gap-2">
                  <div>
                    <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Pearlcon</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Prince Wani · Director, Pearlcon</p>
                  </div>
                  <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">Track 1 + 3</span>
                </header>
                <p class="font-body text-body-md text-light-on-surface text-pretty" data-design-text-token="body-md">
                  &#34;Rova&#39;s combination of targeted 5M data extraction and human-refined outreach gave Pearlcon a steady stream of qualified executive conversations without adding headcount.&#34;
                </p>
              </div>
              <footer class="pt-4 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">AI Outreach + Human Polish</span>
                <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Verified Partner</span>
              </footer>
            </article>

            <!-- Hyst -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-6 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
              <div class="flex flex-col gap-3">
                <header class="flex items-center justify-between gap-2">
                  <div>
                    <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Hyst</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Tarun · Offshore Tech Lead, Hyst</p>
                  </div>
                  <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">3-Track Full</span>
                </header>
                <p class="font-body text-body-md text-light-on-surface text-pretty" data-design-text-token="body-md">
                  &#34;Having AI run the 3, 7, 15, and 30-day follow-ups while human specialists polish our social and landing messaging transformed how Hyst converts technical buyers.&#34;
                </p>
              </div>
              <footer class="pt-4 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">30-Day Cadence + Social</span>
                <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Verified Partner</span>
              </footer>
            </article>

            <!-- BizConn -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-6 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
              <div class="flex flex-col gap-3">
                <header class="flex items-center justify-between gap-2">
                  <div>
                    <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">BizConn</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Navdeep · Offshore Tech Lead, BizConn</p>
                  </div>
                  <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">Track 2 + Booking</span>
                </header>
                <p class="font-body text-body-md text-light-on-surface text-pretty" data-design-text-token="body-md">
                  &#34;Rova&#39;s process lets us test social posts with human polish first and only put paid ad spend behind proven winners—lowering acquisition cost while keeping calendars full.&#34;
                </p>
              </div>
              <footer class="pt-4 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">Smart Paid Amplification</span>
                <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Verified Partner</span>
              </footer>
            </article>

            <!-- Firmry AI Automation -->
            <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="h-full flex flex-col justify-between gap-6 p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant">
              <div class="flex flex-col gap-3">
                <header class="flex items-center justify-between gap-2">
                  <div>
                    <h3 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Firmry AI Automation</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Mr. Azeem · Director, Firmry</p>
                  </div>
                  <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">AEO + GEO + SEO</span>
                </header>
                <p class="font-body text-body-md text-light-on-surface text-pretty" data-design-text-token="body-md">
                  &#34;Rova didn&#39;t just optimize us for Google—our landing pages now surface directly in ChatGPT and Claude buyer searches, bringing high-intent prospects straight to booking.&#34;
                </p>
              </div>
              <footer class="pt-4 border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">AI Search Visibility</span>
                <span class="font-label text-label-md text-light-primary" data-design-text-token="label-md">Verified Partner</span>
              </footer>
            </article>
          </div>
        </div>
      </section>

      <!-- Pricing & 40% New Year Offer -->
      <section id="pricing" class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
          <!-- New Year Offer Banner -->
          <div class="p-5 rounded-xl bg-light-primary text-light-on-primary flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">celebration</span>
              <div>
                <div class="flex flex-wrap items-center gap-2">
                  <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container-lowest text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">40% NEW YEAR DISCOUNT</span>
                  <span class="font-mono text-mono-sm text-light-on-primary-container" data-design-text-token="mono-sm">Offer valid till 1st Jan</span>
                </div>
                <h2 class="font-headline text-headline-md text-light-on-primary mt-1" data-design-text-token="headline-md">
                  Lock in 40% off any Rova monthly package before 1st January.
                </h2>
              </div>
            </div>
            <button type="button" onclick="openBookingModal()" class="px-5 py-2.5 rounded-md bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low shrink-0">
              <span data-design-text-token="label-lg">Claim 40% Offer</span>
            </button>
          </div>

          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="max-w-2xl flex flex-col gap-gutter-sm">
              <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Transparent Monthly Packages</span>
              <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
                Choose your monthly prospect volume.
              </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty" data-design-text-token="body-md">
              Every plan includes 5M+ ICP extraction, all 3 AI + human tracks, and integrated appointment booking.
            </p>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">
            <!-- Silver Package -->
            <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-6">
              <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                  <span class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Silver Package</span>
                  <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">40% OFF</span>
                </div>
                <div class="flex items-baseline gap-2.5">
                  <span class="font-display text-display-md-mobile md:text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">£299</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£499/mo</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant">/ month</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  Ideal for SMEs launching targeted outbound, social polish, and AI search visibility.
                </p>
                <ul class="flex flex-col gap-2.5 pt-4 border-t border-light-outline-variant font-body text-body-md text-light-on-surface">
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span><strong>1,000 contacts</strong> of your ideal customers</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span><strong>100 mobile numbers</strong> of the business of your customers</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span>Tracks 1, 2 &amp; 3 + Appointment Booking</span>
                  </li>
                </ul>
              </div>
              <button type="button" onclick="openBookingModal()" class="w-full py-3 rounded-md bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors">
                <span data-design-text-token="label-lg">Start Silver · £299/mo</span>
              </button>
            </article>

            <!-- Gold Package (Featured) -->
            <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border-2 border-light-primary flex flex-col justify-between gap-6">
              <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                  <span class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Gold Package</span>
                  <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">MOST POPULAR · 40% OFF</span>
                </div>
                <div class="flex items-baseline gap-2.5">
                  <span class="font-display text-display-md-mobile md:text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">£479</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£799/mo</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant">/ month</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  Built for growing teams scaling multi-channel outreach and paid social amplification.
                </p>
                <ul class="flex flex-col gap-2.5 pt-4 border-t border-light-outline-variant font-body text-body-md text-light-on-surface">
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span><strong>3,000 contacts</strong> of your ideal customers</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span><strong>200 mobile numbers</strong> of the business of your customers</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span>Priority human polish &amp; weekly loop optimization</span>
                  </li>
                </ul>
              </div>
              <button type="button" onclick="openBookingModal()" class="w-full py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                <span data-design-text-token="label-lg">Start Gold · £479/mo</span>
              </button>
            </article>

            <!-- Platinum Package -->
            <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-6">
              <div class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                  <span class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Platinum Package</span>
                  <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">40% OFF</span>
                </div>
                <div class="flex items-baseline gap-2.5">
                  <span class="font-display text-display-md-mobile md:text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">£779</span>
                  <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£1,299/mo</span>
                  <span class="font-mono text-mono-sm text-light-on-surface-variant">/ month</span>
                </div>
                <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                  Maximum pipeline velocity with dedicated senior strategist oversight across all 3 tracks.
                </p>
                <ul class="flex flex-col gap-2.5 pt-4 border-t border-light-outline-variant font-body text-body-md text-light-on-surface">
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span><strong>5,000 contacts</strong> of your ideal customers</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span><strong>300 mobile numbers</strong> of the business of your customers</span>
                  </li>
                  <li class="flex items-start gap-2">
                    <span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span>
                    <span>Dedicated strategist &amp; full AEO/GEO/SEO authority</span>
                  </li>
                </ul>
              </div>
              <button type="button" onclick="openBookingModal()" class="w-full py-3 rounded-md bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors">
                <span data-design-text-token="label-lg">Start Platinum · £779/mo</span>
              </button>
            </article>
          </div>
        </div>
      </section>

      <!-- Final Appointment Booking CTA Band -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-4xl mx-auto px-page-margin-mobile lg:px-page-margin text-center flex flex-col items-center gap-gutter-md">
          <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Ready to Launch</span>
          <h2 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
            Put 5M+ prospects and 3 human-crafted tracks to work.
          </h2>
          <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-lg">
            Schedule a 20-minute architecture walkthrough with our senior team to map your ICP and launch your Rova engine.
          </p>
          <button type="button" onclick="openBookingModal()" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
            <span data-design-text-token="label-lg">Book Your Strategy Appointment</span>
          </button>
        </div>
      </section>

    </main>
@endsection
