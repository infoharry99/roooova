@extends('admin.layout')

@section('title', 'Blog Manager — Rova Admin')

@section('content')
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="font-headline text-3xl">Blog Manager</h1>
      <p class="text-sm text-light-on-surface-variant">Create, edit, and publish SEO/AEO blog articles with featured images and rich text formatting.</p>
    </div>
    <a href="{{ route('admin.blogs.create') }}" class="px-4 py-2 rounded-md bg-light-primary text-light-on-primary text-sm font-bold hover:bg-light-primary-container">+ New Blog Post</a>
  </div>

  <section class="p-5 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-3">
    @forelse ($blogs as $blog)
      <article class="p-4 rounded-xl bg-light-surface-container-low border border-light-outline-variant flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0 flex-1">
          @if ($blog->image_path)
            <img src="{{ asset($blog->image_path) }}" alt="{{ $blog->title }}" class="w-20 h-14 object-cover rounded-lg border border-light-outline-variant shrink-0">
          @else
            <div class="w-20 h-14 rounded-lg bg-light-surface-container border border-light-outline-variant flex items-center justify-center font-mono text-xs text-light-on-surface-variant shrink-0">No Img</div>
          @endif

          <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <h2 class="font-bold text-base truncate">{{ $blog->title }}</h2>
              @if ($blog->is_published)
                <span class="px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container text-[11px] font-bold">Published</span>
              @else
                <span class="px-2 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant text-[11px] font-bold">Draft</span>
              @endif
            </div>
            <p class="font-mono text-xs text-light-on-surface-variant mt-0.5">/blog/{{ $blog->slug }} · {{ $blog->published_at?->format('d M Y') ?? 'Unpublished' }}</p>
            @if ($blog->excerpt)
              <p class="text-xs text-light-on-surface-variant mt-1 line-clamp-1">{{ $blog->excerpt }}</p>
            @endif
          </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
          @if ($blog->is_published)
            <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="px-3 py-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest text-xs font-bold">View ↗</a>
          @endif
          <a href="{{ route('admin.blogs.edit', $blog) }}" class="px-3 py-1.5 rounded bg-light-secondary text-white text-xs font-bold">Edit</a>
          <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" onsubmit="return confirm('Delete this blog post?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 rounded bg-light-error-container text-light-on-error-container text-xs font-bold">Delete</button>
          </form>
        </div>
      </article>
    @empty
      <p class="text-sm text-light-on-surface-variant">No blog posts yet. Click "+ New Blog Post" to publish your first article.</p>
    @endforelse

    <div>{{ $blogs->links() }}</div>
  </section>
@endsection
