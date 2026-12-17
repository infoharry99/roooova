@extends('layouts.app')

@section('title', 'Blog — Rova AI + Human Lead Generation Engine')
@section('meta_description', 'Insights on AI + human B2B lead generation, 5M+ prospect intelligence, outbound email cadences, and AEO/GEO/SEO growth strategies.')

@section('content')
<main id="top" class="flex-1">
  @include('partials.breadcrumbs', ['current' => 'Blog'])

  <section class="py-section-mobile lg:py-section bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-md">
      <div class="inline-flex items-center gap-gutter-sm px-3.5 py-1.5 rounded-full bg-light-surface-container-low border border-light-outline-variant w-fit">
        <span class="font-mono text-mono-sm text-light-secondary">Rova Insights</span>
        <span class="text-light-on-surface-variant">·</span>
        <span class="font-mono text-mono-sm text-light-primary">AI + Human Playbooks</span>
      </div>
      <h1 class="font-display text-display-md-mobile md:text-display-md text-light-on-surface max-w-3xl text-balance">
        Strategies for predictable B2B pipeline, AEO, and human-crafted outreach.
      </h1>
    </div>
  </section>

  <section class="py-section-mobile lg:py-section bg-light-surface-container-low">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
        @forelse ($blogs as $blog)
          <article class="rounded-xl bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden flex flex-col justify-between hover:border-light-primary transition-colors">
            <div>
              @if ($blog->image_path)
                <a href="{{ route('blog.show', $blog->slug) }}" class="block aspect-[16/9] overflow-hidden bg-light-surface-container">
                  <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
                </a>
              @else
                <a href="{{ route('blog.show', $blog->slug) }}" class="block aspect-[16/9] bg-light-surface-variant/50 flex items-center justify-center">
                  <span class="font-display text-headline-lg text-light-primary/40">Rova</span>
                </a>
              @endif
              <div class="p-6 flex flex-col gap-3">
                <div class="flex items-center justify-between font-mono text-mono-sm text-light-on-surface-variant">
                  <span>{{ $blog->author_name }}</span>
                  <span>{{ $blog->published_at?->format('d M Y') }}</span>
                </div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">
                  <a href="{{ route('blog.show', $blog->slug) }}" class="hover:text-light-primary transition-colors">{{ $blog->title }}</a>
                </h2>
                @if ($blog->excerpt)
                  <p class="font-body text-body-md text-light-on-surface-variant">{{ $blog->excerpt }}</p>
                @endif
              </div>
            </div>
            <div class="px-6 pb-6 pt-2">
              <a href="{{ route('blog.show', $blog->slug) }}" class="inline-flex items-center gap-1.5 font-label text-label-md text-light-primary hover:underline">
                <span>Read Article</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </article>
        @empty
          <div class="col-span-full p-8 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant text-center">
            <p class="font-body text-body-lg text-light-on-surface-variant">No articles published yet. Check back soon!</p>
          </div>
        @endforelse
      </div>

      <div class="mt-8">{{ $blogs->links() }}</div>
    </div>
  </section>
</main>
@endsection
