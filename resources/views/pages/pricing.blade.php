@extends('layouts.app')

@section('title', 'Rova Pricing — Silver, Gold &amp; Platinum Packages')

@section('meta_description', 'Transparent monthly Rova plans with 40% New Year Discount till 1st Jan: Silver £299/mo, Gold £479/mo, and Platinum £779/mo.')
@section('meta_keywords', 'Rova pricing, Silver £299, Gold £479, Platinum £779, B2B lead generation packages UK')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
    { "@@type": "ListItem", "position": 2, "name": "Pricing", "item": "{{ url()->current() }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "OfferCatalog",
  "name": "Rova Monthly Lead Generation Packages (40% New Year Discount)",
  "itemListElement": [
    {
      "@@type": "Offer",
      "name": "Silver Package",
      "price": "299",
      "priceCurrency": "GBP",
      "availability": "https://schema.org/InStock",
      "priceValidUntil": "2027-01-01",
      "description": "1,000 verified contacts + 100 business mobile numbers, 4-axis ICP extraction, Tracks 1-3 + Appointment Booking."
    },
    {
      "@@type": "Offer",
      "name": "Gold Package",
      "price": "479",
      "priceCurrency": "GBP",
      "availability": "https://schema.org/InStock",
      "priceValidUntil": "2027-01-01",
      "description": "3,000 verified contacts + 200 business mobile numbers, priority human polish & weekly loop optimization."
    },
    {
      "@@type": "Offer",
      "name": "Platinum Package",
      "price": "779",
      "priceCurrency": "GBP",
      "availability": "https://schema.org/InStock",
      "priceValidUntil": "2027-01-01",
      "description": "5,000 verified contacts + 300 business mobile numbers, dedicated strategist & full AEO/GEO/SEO authority."
    }
  ]
}
</script>
@endpush

@section('content')
<main class="flex-1">

      <!-- Pricing Hero + New Year 40% Offer Banner -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col items-center text-center gap-gutter-lg">
          <div class="inline-flex flex-wrap items-center justify-center gap-2 px-4 py-2 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">celebration</span>
            <span>40% NEW YEAR DISCOUNT OFFER · OFFER VALID TILL 1ST JAN</span>
          </div>

          <div class="max-w-3xl flex flex-col items-center gap-gutter-md">
            <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-surface text-balance" data-design-text-token="display-lg">
              Transparent monthly plans built for predictable SME pipeline.
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-2xl text-pretty" data-design-text-token="body-lg">
              Every Rova package pairs 5M+ B2B data extraction with our 3-track AI + human execution engine—including verified business contacts, direct mobile numbers, and end-to-end appointment booking.
            </p>
          </div>

          <!-- New Year Offer Highlight Strip -->
          <div class="w-full p-5 rounded-xl bg-light-primary text-light-on-primary flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-left">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-headline-md" aria-hidden="true">local_offer</span>
              <div>
                <span class="font-mono text-mono-sm text-light-on-primary-container block" data-design-text-token="mono-sm">NEW YEAR LAUNCH RATE · VALID TILL 1ST JAN</span>
                <span class="font-title text-title-lg" data-design-text-token="title-lg">Save 40% on Silver, Gold, or Platinum when you start before 1st January.</span>
              </div>
            </div>
            <a href="#packages" class="px-5 py-2.5 rounded-md bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low shrink-0">
              <span data-design-text-token="label-lg">Compare Packages</span>
            </a>
          </div>
        </div>
      </section>

      <!-- Three Pricing Tiers -->
      <section id="packages" class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-3 gap-gutter-lg items-stretch">

          <!-- Silver Package -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-6">
            <div class="flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Silver Package</h2>
                <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">40% OFF</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="font-display text-display-md-mobile md:text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">£299</span>
                <div class="flex flex-col">
                  <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£499 / month</span>
                  <span class="font-mono text-mono-sm text-light-secondary">per month · till 1st Jan</span>
                </div>
              </div>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                For focused SMEs launching outbound, social polish, and AI search visibility in one core market.
              </p>

              <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1.5">
                <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Monthly Prospect Quota</span>
                <span class="font-title text-title-md text-light-on-surface tabular-nums">1,000 Verified Contacts</span>
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">+ 100 mobile numbers of the business of your customers</span>
              </div>

              <ul class="flex flex-col gap-2.5 pt-2 font-body text-body-sm text-light-on-surface">
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>4-axis ICP extraction from 5M+ database</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Track 1: CTA landing page + 3/7/15/30d email cadence</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Track 2: AI social drafts + human polish (IG, TikTok, LinkedIn)</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Track 3: Core AEO, GEO &amp; SEO page setup</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Integrated appointment booking calendar</span></li>
              </ul>
            </div>
            <button type="button" onclick="openBookingModal(&#39;Silver Package (£299/mo · 40% Off)&#39;)" class="w-full py-3 rounded-md bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors">
              <span data-design-text-token="label-lg">Select Silver · £299/mo</span>
            </button>
          </article>

          <!-- Gold Package -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border-2 border-light-primary flex flex-col justify-between gap-6">
            <div class="flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Gold Package</h2>
                <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-sm" data-design-text-token="mono-sm">POPULAR · 40% OFF</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="font-display text-display-md-mobile md:text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">£479</span>
                <div class="flex flex-col">
                  <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£799 / month</span>
                  <span class="font-mono text-mono-sm text-light-secondary">per month · till 1st Jan</span>
                </div>
              </div>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                For growing SMEs scaling multi-role outreach, winning-post paid amplification, and weekly optimization.
              </p>

              <div class="p-4 rounded-lg bg-light-surface-variant/60 border border-light-outline-variant flex flex-col gap-1.5">
                <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Monthly Prospect Quota</span>
                <span class="font-title text-title-md text-light-on-surface tabular-nums">3,000 Verified Contacts</span>
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">+ 200 mobile numbers of the business of your customers</span>
              </div>

              <ul class="flex flex-col gap-2.5 pt-2 font-body text-body-sm text-light-on-surface">
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Everything in Silver, with 3× prospect &amp; 2× mobile volume</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Multi-segment A/B testing across 3/7/15/30d sequences</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Priority human editorial polish + paid boost selection</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Ongoing AEO/GEO blog cadence for ChatGPT &amp; Claude</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Weekly compounding loop scorecard &amp; call prep briefs</span></li>
              </ul>
            </div>
            <button type="button" onclick="openBookingModal(&#39;Gold Package (£479/mo · 40% Off)&#39;)" class="w-full py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
              <span data-design-text-token="label-lg">Select Gold · £479/mo</span>
            </button>
          </article>

          <!-- Platinum Package -->
          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-6">
            <div class="flex flex-col gap-4">
              <div class="flex items-center justify-between">
                <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Platinum Package</h2>
                <span class="px-2.5 py-1 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm" data-design-text-token="mono-sm">40% OFF</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="font-display text-display-md-mobile md:text-display-md text-light-primary tabular-nums" data-design-text-token="display-md">£779</span>
                <div class="flex flex-col">
                  <span class="font-body text-body-sm text-light-on-surface-variant line-through tabular-nums">£1,299 / month</span>
                  <span class="font-mono text-mono-sm text-light-secondary">per month · till 1st Jan</span>
                </div>
              </div>
              <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
                For ambitious teams commanding full-volume extraction, dedicated strategist oversight, and LLM authority.
              </p>

              <div class="p-4 rounded-lg bg-light-surface-container-low border border-light-outline-variant flex flex-col gap-1.5">
                <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Monthly Prospect Quota</span>
                <span class="font-title text-title-md text-light-on-surface tabular-nums">5,000 Verified Contacts</span>
                <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">+ 300 mobile numbers of the business of your customers</span>
              </div>

              <ul class="flex flex-col gap-2.5 pt-2 font-body text-body-sm text-light-on-surface">
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Everything in Gold, scaled to 5,000 contacts + 300 mobiles</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Dedicated senior strategist (25+ yrs AI leadership)</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Multi-region &amp; multi-vertical landing page variants</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Full AEO/GEO/SEO schema &amp; monthly LLM citation audits</span></li>
                <li class="flex items-start gap-2"><span class="material-symbols-outlined text-light-secondary text-title-md shrink-0" aria-hidden="true">check_circle</span><span>Custom CRM &amp; calendar routing for sales teams</span></li>
              </ul>
            </div>
            <button type="button" onclick="openBookingModal(&#39;Platinum Package (£779/mo · 40% Off)&#39;)" class="w-full py-3 rounded-md bg-light-surface-container-low border border-light-outline-variant text-light-on-surface font-label text-label-lg hover:bg-light-surface-container transition-colors">
              <span data-design-text-token="label-lg">Select Platinum · £779/mo</span>
            </button>
          </article>

        </div>
      </section>

      <!-- Detailed Comparison Table -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
          <div>
            <span class="font-mono text-mono-sm text-light-secondary uppercase" data-design-text-token="mono-sm">Side-by-Side Breakdown</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface mt-1" data-design-text-token="headline-lg">
              Compare Silver, Gold &amp; Platinum deliverables
            </h2>
          </div>

          <div class="overflow-x-auto rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-light-surface-container-low border-b border-light-outline-variant font-title text-title-md text-light-on-surface">
                  <th class="p-4">Capability</th>
                  <th class="p-4">Silver (£299/mo · <span class="line-through text-light-on-surface-variant font-normal">£499</span>)</th>
                  <th class="p-4 text-light-primary">Gold (£479/mo · <span class="line-through text-light-on-surface-variant font-normal">£799</span>)</th>
                  <th class="p-4">Platinum (£779/mo · <span class="line-through text-light-on-surface-variant font-normal">£1,299</span>)</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-light-outline-variant font-body text-body-md">
                <tr>
                  <td class="p-4 font-bold text-light-on-surface">Verified Business Contacts</td>
                  <td class="p-4 tabular-nums">1,000 / month</td>
                  <td class="p-4 font-bold text-light-primary tabular-nums">3,000 / month</td>
                  <td class="p-4 tabular-nums">5,000 / month</td>
                </tr>
                <tr>
                  <td class="p-4 font-bold text-light-on-surface">Business Customer Mobile Numbers</td>
                  <td class="p-4 tabular-nums">100 / month</td>
                  <td class="p-4 font-bold text-light-primary tabular-nums">200 / month</td>
                  <td class="p-4 tabular-nums">300 / month</td>
                </tr>
                <tr>
                  <td class="p-4 font-bold text-light-on-surface">Track 1: CTA Page &amp; 3/7/15/30d Email</td>
                  <td class="p-4">1 CTA Page + 4-touch cadence</td>
                  <td class="p-4">A/B tested CTA + 4-touch cadence</td>
                  <td class="p-4">Multi-vertical CTAs + custom cadence</td>
                </tr>
                <tr>
                  <td class="p-4 font-bold text-light-on-surface">Track 2: Social + Human Polish</td>
                  <td class="p-4">IG, TikTok &amp; LinkedIn drafts + polish</td>
                  <td class="p-4">Priority polish + paid ad winner loop</td>
                  <td class="p-4">Full editorial calendar + ad scaling</td>
                </tr>
                <tr>
                  <td class="p-4 font-bold text-light-on-surface">Track 3: AEO, GEO &amp; SEO</td>
                  <td class="p-4">Schema + Google Search Console</td>
                  <td class="p-4">Daily Q&amp;A blog + ChatGPT/Claude checks</td>
                  <td class="p-4">Full LLM authority + citation audits</td>
                </tr>
                <tr>
                  <td class="p-4 font-bold text-light-on-surface">Appointment Booking &amp; Call Prep</td>
                  <td class="p-4">Integrated calendar + reminders</td>
                  <td class="p-4">Calendar + AI 5-min call brief</td>
                  <td class="p-4">Multi-rep routing + senior strategist</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- FAQ & Direct Contact -->
      <section class="py-section-mobile lg:py-section bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 md:grid-cols-3 gap-gutter-lg">
          <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">How does the 40% New Year discount work?</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
              Sign up before 1st January to lock in Silver at £299/mo (standard £499), Gold at £479/mo (standard £799), or Platinum at £779/mo (standard £1,299).
            </p>
          </div>
          <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">How are contacts &amp; mobiles verified?</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
              Rova extracts from our 5M+ database across business type, location, decision-maker position, and company size, then human QA filters before outreach.
            </p>
          </div>
          <div class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <h3 class="font-title text-title-lg text-light-on-surface" data-design-text-token="title-lg">Need a custom enterprise volume?</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
              Call us on +44-7879 175585 or email sales@thenexteck.com to tailor contact quotas, multi-region AEO/GEO, or dedicated strategist support.
            </p>
          </div>
        </div>
      </section>

    </main>
@endsection
