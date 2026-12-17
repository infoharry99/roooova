@extends('layouts.app')

@section('title', ($blog->meta_title ?: $blog->title) . ' — Rova Blog')
@section('meta_description', $blog->meta_description ?: ($blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 155)))
@section('og_type', 'article')

@push('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BlogPosting",
  "headline": @json($blog->title),
  "description": @json($blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content), 155)),
  "image": "{{ $blog->image_path ? asset($blog->image_path) : asset('assets/hero-dashboard.png') }}",
  "author": { "@@type": "Person", "name": @json($blog->author_name) },
  "publisher": { "@@type": "Organization", "name": "Rova" },
  "datePublished": "{{ $blog->published_at?->toIso8601String() ?? $blog->created_at->toIso8601String() }}",
  "mainEntityOfPage": "{{ url()->current() }}"
}
</script>
@endpush

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'Blog'])

  <article class="py-section-mobile lg:py-section bg-light-surface">
    <div class="max-w-4xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-lg">
      <div class="flex flex-wrap items-center gap-3 font-mono text-mono-sm text-light-on-surface-variant">
        <span class="px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container">{{ $blog->author_name }}</span>
        <span>{{ $blog->published_at?->format('d M Y') ?? $blog->created_at->format('d M Y') }}</span>
      </div>

      <h1 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface text-balance">{{ $blog->title }}</h1>

      @if ($blog->excerpt)
        <p class="font-body text-body-lg text-light-on-surface-variant">{{ $blog->excerpt }}</p>
      @endif

      @if ($blog->image_path)
        <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container">
          <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" class="w-full max-h-[460px] object-cover">
        </div>
      @endif

      <div class="prose prose-stone max-w-none font-body text-body-lg text-light-on-surface leading-relaxed space-y-4 [&_h2]:font-headline [&_h2]:text-headline-md [&_h2]:mt-6 [&_h3]:font-headline [&_h3]:text-headline-sm [&_h3]:mt-5 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6 [&_a]:text-light-primary [&_a]:underline [&_blockquote]:border-l-4 [&_blockquote]:border-light-primary [&_blockquote]:pl-4 [&_blockquote]:italic">
        {!! $blog->content !!}
      </div>

      <!-- Bottom CTA -->
      <div class="mt-6 p-6 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="font-headline text-headline-sm text-light-on-surface">Want this 3-Track Engine built for your business?</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Book a 20-minute strategy call to preview your 5M+ ICP match count.</p>
        </div>
        <button type="button" onclick="openBookingModal()" class="px-5 py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">Book Strategy Call</button>
      </div>
    </div>
  </article>

  @if ($related->isNotEmpty())
    <section class="py-12 bg-light-surface-container-low border-t border-light-outline-variant">
      <div class="max-w-4xl mx-auto px-page-margin-mobile lg:px-page-margin">
        <h2 class="font-headline text-headline-md mb-4">More from Rova Blog</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          @foreach ($related as $item)
            <a href="{{ route('blog.show', $item->slug) }}" class="p-4 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary transition-colors">
              <span class="font-mono text-mono-sm text-light-secondary">{{ $item->published_at?->format('d M Y') }}</span>
              <h3 class="font-headline text-title-lg text-light-on-surface mt-1">{{ $item->title }}</h3>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif
</main>
@endsection
