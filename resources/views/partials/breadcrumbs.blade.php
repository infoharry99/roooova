@props(['current'])

<nav aria-label="Breadcrumb" class="bg-light-surface-container-low border-b border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-2.5 flex items-center gap-2 font-mono text-mono-sm text-light-on-surface-variant">
    <a href="{{ route('home') }}" class="hover:text-light-primary transition-colors">Home</a>
    <span aria-hidden="true">/</span>
    <span class="text-light-primary font-semibold" aria-current="page">{{ $current }}</span>
  </div>
</nav>
