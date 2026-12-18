@extends('layouts.app')

@section('title', 'Benefits for SMEs — Rova AI + Human Lead Generation Engine')

@section('meta_description', 'Why SMEs choose Rova: zero unreviewed AI spam, lean ad spend on proven organic winners, AI search discovery, and 25-year enterprise AI leadership.')
@section('meta_keywords', 'Rova benefits for SMEs, brand safe AI marketing, lean ad spend, AI search visibility')
@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
    { "@@type": "ListItem", "position": 2, "name": "Benefits for SMEs", "item": "{{ url()->current() }}" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "FAQPage",
  "mainEntity": [
    {
      "@@type": "Question",
      "name": "How does Rova protect SME brand reputation from AI spam?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "AI handles 5M+ data extraction and drafting, while human craftsmen polish 100% of social posts, landing pages, and outreach sequences before anything is sent."
      }
    },
    {
      "@@type": "Question",
      "name": "How does Rova reduce wasted paid ad spend?",
      "acceptedAnswer": {
        "@@type": "Answer",
        "text": "In Track 2, Rova tests organic social content first on Instagram, TikTok, and LinkedIn, and only boosts posts that already resonate organically."
      }
    }
  ]
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'Benefits for SMEs'])

      <!-- SME Trust & Founders Heritage Hero -->
      <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-mono text-mono-sm text-light-primary uppercase" data-design-text-token="mono-sm">Built for SME Trust &amp; ROI</span>
            <h1 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance" data-design-text-token="display-md">
              25 years of enterprise AI leadership, engineered for SME growth.
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty" data-design-text-token="body-lg">
              Small and mid-sized enterprises deserve enterprise-grade pipeline execution without enterprise retainers—and without risking brand reputation on unreviewed AI spam.
            </p>
          </div>
          <div class="lg:col-span-5">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCc95sGFKhwrw6dSaSkMj7JFzFUZcZDYrYgZoS3JEMIvo3JeNgDyHbR7KSx_uhu6sCd81vYz4rBe818sQxT-3zr9k1qg_e6ZTXAbY_641p2DdqnZ9XX1agd0RfTyR7WM8Rp_ELPyaSxh4q_Kt--zugo4Qys2Vt0QWGy_HlJmP4HEyVir_cHn1U9LoGyz2iQEEPzllazf4Jtp6s7MmyMFMFJ_hPwfmWgyPwzt34CSRk2-3R6v3n9NDnr7zzTvepfL5s" alt="Senior founders and strategists reviewing Rova campaign quality" class="w-full h-72 object-cover rounded-xl border border-light-outline-variant">
          </div>
        </div>
      </section>

      <!-- 4 Pillars of SME Trust -->
      <section class="py-section-mobile lg:py-section bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">

          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">PILLAR 01 · BRAND SAFETY</span>
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">verified_user</span>
            </div>
            <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Zero Unreviewed AI Spam</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              AI does the heavy lifting on 5M+ data extraction and drafting, but human craftsmen polish every social post, landing page, and outreach sequence before it represents your company.
            </p>
          </article>

          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">PILLAR 02 · LEAN AD SPEND</span>
              <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">savings</span>
            </div>
            <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">More Return with Less Investment</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              In Track 2, Rova tests organic social first on Instagram, TikTok, and LinkedIn, and only prompts paid ads behind posts already proven to resonate—protecting SME budgets.
            </p>
          </article>

          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="font-mono text-mono-sm text-light-secondary" data-design-text-token="mono-sm">PILLAR 03 · AI DISCOVERY</span>
              <span class="material-symbols-outlined text-light-secondary" aria-hidden="true">travel_explore</span>
            </div>
            <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">Found on Google, ChatGPT &amp; Claude</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Track 3 builds AEO, GEO, and SEO authority directly into your landing page so modern buyers find and trust your business inside both search engines and AI assistants.
            </p>
          </article>

          <article class="h-full p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="font-mono text-mono-sm text-light-primary" data-design-text-token="mono-sm">PILLAR 04 · SENIOR PEDIGREE</span>
              <span class="material-symbols-outlined text-light-primary" aria-hidden="true">workspace_premium</span>
            </div>
            <h2 class="font-headline text-headline-md text-light-on-surface" data-design-text-token="headline-md">25-Year Enterprise AI Founders</h2>
            <p class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">
              Proven across Pearlcon, Hyst, BizConn, and Firmry AI Automation, Rova brings senior technical architecture and integrated appointment booking to every SME client.
            </p>
          </article>

        </div>
      </section>

      <!-- CTA Band -->
      <section class="py-section-mobile lg:py-section bg-light-surface">
        <div class="max-w-4xl mx-auto px-page-margin-mobile lg:px-page-margin text-center flex flex-col items-center gap-gutter-md">
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance" data-design-text-token="headline-lg">
            Ready for a predictable, human-crafted SME pipeline?
          </h2>
          <button type="button" onclick="openBookingModal()" class="inline-flex items-center gap-2 px-6 py-3 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
            <span data-design-text-token="label-lg">Book Your Strategy Appointment</span>
          </button>
        </div>
      </section>

    </main>
@endsection
