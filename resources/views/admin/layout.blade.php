<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Rova Admin — Lead & Slot Manager')</title>
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/favicon.svg') }}">
  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'light-primary': '#781F00',
            'light-on-primary': '#FFFFFF',
            'light-primary-container': '#9A3412',
            'light-secondary': '#006A63',
            'light-secondary-container': '#99EFE5',
            'light-on-secondary-container': '#006F67',
            'light-error': '#BA1A1A',
            'light-error-container': '#FFDAD6',
            'light-on-error-container': '#93000A',
            'light-surface': '#FCF9F4',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F6F3EE',
            'light-surface-container': '#F0EDE9',
            'light-on-surface': '#1C1C19',
            'light-surface-variant': '#FCDCD3',
            'light-on-surface-variant': '#57423C',
            'light-outline-variant': '#DEC0B7',
          },
          fontFamily: {
            'display': ['"Newsreader"', 'serif'],
            'headline': ['"Newsreader"', 'serif'],
            'body': ['"Lato"', 'sans-serif'],
            'label': ['"Lato"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600&family=Lato:wght@400;700;900&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined { display:inline-block; width:1em; height:1em; line-height:1!important; vertical-align:middle; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased min-h-screen flex flex-col">
  <header class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 lg:px-8 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 shrink-0">
          <span class="w-8 h-8 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center font-display text-lg font-bold">R</span>
          <div class="flex flex-col">
            <span class="font-headline text-lg leading-none">Rova Admin</span>
            <span class="font-mono text-xs text-light-on-surface-variant">Control Panel</span>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-5 text-sm font-bold">
          <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-light-primary border-b-2 border-light-primary pb-0.5' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">Dashboard</a>
          <a href="{{ route('admin.leads') }}" class="{{ request()->routeIs('admin.leads') ? 'text-light-primary border-b-2 border-light-primary pb-0.5' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">Leads &amp; Bookings</a>
          <a href="{{ route('admin.slots') }}" class="{{ request()->routeIs('admin.slots') ? 'text-light-primary border-b-2 border-light-primary pb-0.5' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">Slot Manager</a>
          <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'text-light-primary border-b-2 border-light-primary pb-0.5' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">Blogs</a>
          <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? 'text-light-primary border-b-2 border-light-primary pb-0.5' : 'text-light-on-surface-variant hover:text-light-on-surface' }}">Analytics</a>
        </nav>
      </div>

      <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" target="_blank" class="px-3 py-1.5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-xs font-bold hover:bg-light-surface-container-low">View Site ↗</a>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="px-3 py-1.5 rounded-md bg-light-primary text-light-on-primary text-xs font-bold hover:bg-light-primary-container">Logout</button>
        </form>
      </div>
    </div>
    <nav class="md:hidden px-4 py-2 bg-light-surface-container-low border-t border-light-outline-variant flex items-center gap-4 text-xs font-bold overflow-x-auto">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Dashboard</a>
      <a href="{{ route('admin.leads') }}" class="{{ request()->routeIs('admin.leads') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Leads &amp; Bookings</a>
      <a href="{{ route('admin.slots') }}" class="{{ request()->routeIs('admin.slots') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Slot Manager</a>
      <a href="{{ route('admin.blogs.index') }}" class="{{ request()->routeIs('admin.blogs.*') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Blogs</a>
      <a href="{{ route('admin.analytics') }}" class="{{ request()->routeIs('admin.analytics') ? 'text-light-primary' : 'text-light-on-surface-variant' }}">Analytics</a>
    </nav>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 lg:px-8 py-8 flex flex-col gap-6">
    @if (session('admin_success'))
      <div class="p-3.5 rounded-lg bg-light-secondary-container text-light-on-secondary-container text-sm font-bold" role="status">
        {{ session('admin_success') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="p-3.5 rounded-lg bg-light-error-container text-light-on-error-container text-sm" role="alert">
        <ul class="list-disc pl-5">
          @foreach ($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>
