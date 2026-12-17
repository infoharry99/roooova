<footer class="bg-light-surface border-t border-light-outline-variant py-10">
  <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col md:flex-row items-start md:items-center justify-between gap-gutter-lg">
    <div class="flex flex-col gap-1">
      <a href="{{ route('home') }}" class="font-headline text-title-lg text-light-on-surface" data-design-text-token="title-lg">Rova</a>
      <span class="font-body text-body-sm text-light-on-surface-variant" data-design-text-token="body-sm">
        AI + Human Lead Generation Engine · <a href="tel:+447879175585" class="hover:text-light-primary">+44-7879 175585</a> · <a href="mailto:sales@thenexteck.com" class="hover:text-light-primary">sales@thenexteck.com</a>
      </span>
    </div>
    <nav aria-label="Footer Navigation" class="flex flex-wrap items-center gap-gutter-lg">
      <a href="{{ route('home') }}" class="font-label text-label-md {{ request()->routeIs('home') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Home</a>
      <a href="{{ route('how-it-works') }}" class="font-label text-label-md {{ request()->routeIs('how-it-works') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">How It Works</a>
      <a href="{{ route('solution') }}" class="font-label text-label-md {{ request()->routeIs('solution') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Solution</a>
      <a href="{{ route('case-study') }}" class="font-label text-label-md {{ request()->routeIs('case-study') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Case Study</a>
      <a href="{{ route('benefits') }}" class="font-label text-label-md {{ request()->routeIs('benefits') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Benefits for SMEs</a>
      <a href="{{ route('pricing') }}" class="font-label text-label-md {{ request()->routeIs('pricing') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Pricing</a>
      <a href="{{ route('blog.index') }}" class="font-label text-label-md {{ request()->routeIs('blog.*') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Blog</a>
      <a href="{{ route('contact') }}" class="font-label text-label-md {{ request()->routeIs('contact') ? 'text-light-primary' : 'text-light-on-surface-variant hover:text-light-on-surface' }}" data-design-text-token="label-md">Contact</a>
    </nav>
  </div>
</footer>
