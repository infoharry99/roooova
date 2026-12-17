<!-- Top Navigation -->
<header class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant">
  <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin h-16 sm:h-20 flex items-center justify-between gap-2 sm:gap-gutter-lg">
    <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0">
      <span class="w-9 h-9 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center font-display text-headline-sm">R</span>
      <div class="flex flex-col">
        <span class="font-headline text-title-lg text-light-on-surface leading-none" data-design-text-token="title-lg">Rova</span>
        <span class="hidden sm:block font-mono text-mono-sm text-light-on-surface-variant" data-design-text-token="mono-sm">AI + Human Engine</span>
      </div>
    </a>

    <nav aria-label="Primary Navigation" class="hidden lg:flex items-center gap-gutter-lg">
          <a href="{{ route('home') }}" class="font-label text-label-lg {{ request()->routeIs('home') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Home</a>
          <a href="{{ route('how-it-works') }}" class="font-label text-label-lg {{ request()->routeIs('how-it-works') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">How It Works</a>
          <a href="{{ route('solution') }}" class="font-label text-label-lg {{ request()->routeIs('solution') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Solution</a>
          <a href="{{ route('case-study') }}" class="font-label text-label-lg {{ request()->routeIs('case-study') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Case Study</a>
          <a href="{{ route('benefits') }}" class="font-label text-label-lg {{ request()->routeIs('benefits') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Benefits for SMEs</a>
          <a href="{{ route('pricing') }}" class="font-label text-label-lg {{ request()->routeIs('pricing') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Pricing</a>
          <a href="{{ route('blog.index') }}" class="font-label text-label-lg {{ request()->routeIs('blog.*') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Blog</a>
          <a href="{{ route('contact') }}" class="font-label text-label-lg {{ request()->routeIs('contact') ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' }}" data-design-text-token="label-lg">Contact</a>
    </nav>

    <div class="flex items-center gap-2 sm:gap-gutter-md shrink-0">
      <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="button" onclick="openBookingModal()" class="inline-flex items-center justify-center gap-2 px-3.5 sm:px-5 py-2 sm:py-2.5 rounded-md bg-light-primary text-light-on-primary font-label text-label-md sm:text-label-lg transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
        <span class="sm:hidden" data-design-text-token="label-md">Book Call</span><span class="hidden sm:inline" data-design-text-token="label-lg">Book Strategy Call</span>
      </button>
      <button data-component-id="button-icon" data-component-type="button" data-component-variant="icon" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-nav" onclick="toggleMobileNav()" class="lg:hidden shrink-0 inline-flex items-center justify-center w-10 h-10 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low transition-colors duration-state-change">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">menu</span>
      </button>
    </div>
  </div>

  <!-- Mobile Drawer Nav -->
  <nav id="mobile-nav" hidden aria-label="Mobile Navigation" class="lg:hidden px-page-margin-mobile py-4 bg-light-surface-container-low border-t border-light-outline-variant flex flex-col gap-3">
        <a href="{{ route('home') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('home') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Home</a>
        <a href="{{ route('how-it-works') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('how-it-works') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">How It Works</a>
        <a href="{{ route('solution') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('solution') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Solution</a>
        <a href="{{ route('case-study') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('case-study') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Case Study</a>
        <a href="{{ route('benefits') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('benefits') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Benefits for SMEs</a>
        <a href="{{ route('pricing') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('pricing') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Pricing</a>
        <a href="{{ route('blog.index') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('blog.*') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Blog</a>
        <a href="{{ route('contact') }}" onclick="toggleMobileNav(false)" class="font-label text-label-lg {{ request()->routeIs('contact') ? 'text-light-primary font-bold' : 'text-light-on-surface hover:text-light-primary transition-colors' }}" data-design-text-token="label-lg">Contact</a>
  </nav>
</header>
