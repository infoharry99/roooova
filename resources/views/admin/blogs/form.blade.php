@extends('admin.layout')

@section('title', ($blog->exists ? 'Edit Blog' : 'New Blog') . ' — Rova Admin')

@section('content')
  <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

  <div class="flex items-center justify-between gap-4">
    <div>
      <h1 class="font-headline text-3xl">{{ $blog->exists ? 'Edit Blog Post' : 'Create New Blog Post' }}</h1>
      <p class="text-sm text-light-on-surface-variant">Add title, featured image, excerpt, and rich formatted description.</p>
    </div>
    <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-sm font-bold">← Back to Blogs</a>
  </div>

  <form id="blog-editor-form" method="POST" enctype="multipart/form-data" action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" class="p-6 rounded-xl bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
    @csrf
    @if ($blog->exists)
      @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label for="blog-title" class="block text-xs font-bold mb-1">Blog Title *</label>
        <input id="blog-title" name="title" type="text" required value="{{ old('title', $blog->title) }}" placeholder="e.g. How AI + Human Outreach Doubles B2B Demos" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-sm focus:border-light-primary focus:ring-0">
      </div>
      <div>
        <label for="blog-slug" class="block text-xs font-bold mb-1">URL Slug (auto-generated if blank)</label>
        <input id="blog-slug" name="slug" type="text" value="{{ old('slug', $blog->slug) }}" placeholder="how-ai-human-outreach-doubles-demos" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-sm font-mono focus:border-light-primary focus:ring-0">
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
      <div>
        <label for="blog-image" class="block text-xs font-bold mb-1">Featured Image (JPG, PNG, WEBP · Max 4MB)</label>
        <input id="blog-image" name="image" type="file" accept="image/*" class="w-full px-3 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-sm">
        @if ($blog->image_path)
          <img src="{{ asset($blog->image_path) }}" alt="Current featured image" class="mt-2 h-24 rounded-lg border border-light-outline-variant object-cover">
        @endif
      </div>
      <div>
        <label for="blog-author" class="block text-xs font-bold mb-1">Author Name</label>
        <input id="blog-author" name="author_name" type="text" value="{{ old('author_name', $blog->author_name) }}" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-sm focus:border-light-primary focus:ring-0">
      </div>
    </div>

    <div>
      <label for="blog-excerpt" class="block text-xs font-bold mb-1">Short Summary / Excerpt</label>
      <textarea id="blog-excerpt" name="excerpt" rows="2" placeholder="A concise 1-2 sentence summary shown on the blog listing card..." class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-sm focus:border-light-primary focus:ring-0">{{ old('excerpt', $blog->excerpt) }}</textarea>
    </div>

    <div>
      <label class="block text-xs font-bold mb-1">Blog Description / Content (Rich Text Editor) *</label>
      <div id="quill-editor" class="bg-white rounded-b-lg border border-light-outline-variant" style="min-height: 280px;">{!! old('content', $blog->content) !!}</div>
      <textarea id="blog-content-hidden" name="content" class="hidden">{{ old('content', $blog->content) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-light-outline-variant">
      <div>
        <label for="meta-title" class="block text-xs font-bold mb-1">SEO Meta Title (Optional)</label>
        <input id="meta-title" name="meta_title" type="text" value="{{ old('meta_title', $blog->meta_title) }}" class="w-full px-3.5 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-sm">
      </div>
      <div>
        <label for="meta-desc" class="block text-xs font-bold mb-1">SEO Meta Description (Optional)</label>
        <input id="meta-desc" name="meta_description" type="text" value="{{ old('meta_description', $blog->meta_description) }}" class="w-full px-3.5 py-2 rounded bg-light-surface-container-low border border-light-outline-variant text-sm">
      </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
      <label class="inline-flex items-center gap-2 text-sm font-bold">
        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }} class="rounded border-light-outline-variant text-light-primary focus:ring-0">
        <span>Publish immediately on website</span>
      </label>

      <button type="submit" class="px-6 py-2.5 rounded-md bg-light-primary text-light-on-primary text-sm font-bold hover:bg-light-primary-container">
        {{ $blog->exists ? 'Update Blog Post' : 'Publish Blog Post' }}
      </button>
    </div>
  </form>

  <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
  <script>
    var quill = new Quill('#quill-editor', {
      theme: 'snow',
      placeholder: 'Write your full blog article here...',
      modules: {
        toolbar: [
          [{ 'header': [2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ 'list': 'ordered' }, { 'list': 'bullet' }],
          ['blockquote', 'link', 'clean']
        ]
      }
    });

    document.getElementById('blog-editor-form').addEventListener('submit', function() {
      document.getElementById('blog-content-hidden').value = quill.root.innerHTML;
    });
  </script>
@endsection
