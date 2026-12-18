@extends('layouts.app')

@section('title', 'Case Studies — Rova AI + Human Lead Generation Engine')

@section('meta_description', 'Verified B2B lead generation results from Pearlcon, Hyst, BizConn, and Firmry AI Automation powered by Rova’s AI + human engine.')
@section('meta_keywords', 'Rova case studies, Pearlcon, Hyst, BizConn, Firmry AI Automation, B2B pipeline results')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
    { "@@type": "ListItem", "position": 2, "name": "Case Study", "item": "{{ url()->current() }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ItemList",
  "name": "Rova Verified Client Case Studies",
  "itemListElement": [
    {
      "@@type": "Review",
      "position": 1,
      "author": { "@@type": "Person", "name": "Prince Wani", "jobTitle": "Director, Pearlcon" },
      "itemReviewed": { "@@id": "{{ url('/') }}#organization" },
      "reviewBody": "Rova's combination of targeted 5M data extraction and human-refined outreach gave Pearlcon a steady stream of qualified executive conversations without adding internal sales headcount."
    },
    {
      "@@type": "Review",
      "position": 2,
      "author": { "@@type": "Person", "name": "Tarun", "jobTitle": "Offshore Tech Lead, Hyst" },
      "itemReviewed": { "@@id": "{{ url('/') }}#organization" },
      "reviewBody": "Having AI run the 3, 7, 15, and 30-day follow-ups while human specialists polish our social and landing messaging transformed how Hyst converts technical buyers."
    }
  ]
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'Case Study'])

      <!-- Case Study Hero -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-md">
          <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Verified Client Proof</span>
          <h1 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance max-w-3xl" data-design-text-token="display-md">
            How Pearlcon, Hyst, BizConn, and Firmry AI Automation turn AI + human craft into pipeline.
          </h1>
          <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-lg">
            Every client starts with a tailored ICP profile extracted from 5M+ records, then scales across Rova&#39;s three human-guided tracks.
          </p>
        </div>
      </section>

      <!-- 4 Detailed Case Studies -->
      <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">

          <!-- 1. Pearlcon -->
          <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-4 flex flex-col gap-2">
              <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm w-fit" data-design-text-token="mono-sm">CASE STUDY 01</span>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Pearlcon</h2>
              <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Prince Wani · Director, Pearlcon</p>
              <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Active: Track 1 + Track 3 + Booking</span>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
              <blockquote class="font-body text-body-lg text-light-on-surface text-pretty" data-design-text-token="body-lg">
                &#34;Rova&#39;s combination of targeted 5M data extraction and human-refined outreach gave Pearlcon a steady stream of qualified executive conversations without adding internal sales headcount.&#34;
              </blockquote>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div class="p-3.5 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Extracted regional enterprise directors and automated the 3/7/15/30-day email follow-ups.</p>
                </div>
                <div class="p-3.5 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Crafted executive landing page positioning and clear CTA leading straight to calendar booking.</p>
                </div>
              </div>
            </div>
          </article>

          <!-- 2. Hyst -->
          <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-4 flex flex-col gap-2">
              <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm w-fit" data-design-text-token="mono-sm">CASE STUDY 02</span>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Hyst</h2>
              <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Tarun · Offshore Tech Lead, Hyst</p>
              <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Active: Full 3-Track Engine</span>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
              <blockquote class="font-body text-body-lg text-light-on-surface text-pretty" data-design-text-token="body-lg">
                &#34;Having AI run the 3, 7, 15, and 30-day follow-ups while human specialists polish our social and landing messaging transformed how Hyst converts technical buyers.&#34;
              </blockquote>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div class="p-3.5 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Multi-channel outbound cadence + LinkedIn/TikTok drafting and AEO/GEO technical indexing.</p>
                </div>
                <div class="p-3.5 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Polished technical credibility across social posts so engineering leaders trust the message.</p>
                </div>
              </div>
            </div>
          </article>

          <!-- 3. BizConn -->
          <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-4 flex flex-col gap-2">
              <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm w-fit" data-design-text-token="mono-sm">CASE STUDY 03</span>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">BizConn</h2>
              <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Navdeep · Offshore Tech Lead, BizConn</p>
              <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Active: Track 2 Social + Paid Boost</span>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
              <blockquote class="font-body text-body-lg text-light-on-surface text-pretty" data-design-text-token="body-lg">
                &#34;Rova&#39;s process lets us test social posts with human polish first and only put paid ad spend behind proven winners—lowering acquisition cost while keeping calendars full.&#34;
              </blockquote>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div class="p-3.5 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Tracked engagement across Instagram, TikTok, and LinkedIn to flag top-performing organic posts.</p>
                </div>
                <div class="p-3.5 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Refined every post pre-publish and allocated lean ad budget exclusively to validated winners.</p>
                </div>
              </div>
            </div>
          </article>

          <!-- 4. Firmry AI Automation -->
          <article class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
            <div class="lg:col-span-4 flex flex-col gap-2">
              <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm w-fit" data-design-text-token="mono-sm">CASE STUDY 04</span>
              <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Firmry AI Automation</h2>
              <p class="font-title text-title-md text-light-primary" data-design-text-token="title-md">Mr. Azeem · Director, Firmry</p>
              <span class="font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">Active: Track 3 AEO/GEO/SEO + Booking</span>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4">
              <blockquote class="font-body text-body-lg text-light-on-surface text-pretty" data-design-text-token="body-lg">
                &#34;Rova didn&#39;t just optimize us for Google—our landing pages now surface directly in ChatGPT and Claude buyer searches, bringing high-intent prospects straight to booking.&#34;
              </blockquote>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div class="p-3.5 rounded-lg bg-light-surface-container-low border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-secondary block mb-1" data-design-text-token="mono-sm">AI Heavy Lifting</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Structured landing page entities for Google, ChatGPT, Claude, and AI answer engines.</p>
                </div>
                <div class="p-3.5 rounded-lg bg-light-surface-variant border border-light-outline-variant">
                  <span class="font-mono text-mono-sm text-light-primary block mb-1" data-design-text-token="mono-sm">Human Craftsmanship</span>
                  <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">Validated authoritative proof points and conversion flow into Firmry&#39;s booking calendar.</p>
                </div>
              </div>
            </div>
          </article>

        </div>
      </section>

    </main>
@endsection
