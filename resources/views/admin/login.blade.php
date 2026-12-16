<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Rova</title>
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
            'light-error-container': '#FFDAD6',
            'light-on-error-container': '#93000A',
            'light-surface': '#FCF9F4',
            'light-surface-container-lowest': '#FFFFFF',
            'light-surface-container-low': '#F6F3EE',
            'light-on-surface': '#1C1C19',
            'light-on-surface-variant': '#57423C',
            'light-outline-variant': '#DEC0B7',
          },
          fontFamily: {
            'headline': ['"Newsreader"', 'serif'],
            'body': ['"Lato"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600&family=Lato:wght@400;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
</head>
<body class="bg-light-surface text-light-on-surface font-body min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-md rounded-xl bg-light-surface-container-lowest border border-light-outline-variant p-7 flex flex-col gap-5">
    <div class="flex items-center gap-3">
      <span class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center font-headline text-xl font-bold">R</span>
      <div>
        <h1 class="font-headline text-2xl">Rova Admin Login</h1>
        <p class="font-mono text-xs text-light-on-surface-variant">Manage slots, leads &amp; session analytics</p>
      </div>
    </div>

    @if ($errors->any())
      <div class="p-3 rounded-lg bg-light-error-container text-light-on-error-container text-sm">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}" class="flex flex-col gap-4">
      @csrf
      <div>
        <label for="email" class="block text-xs font-bold mb-1">Admin Email</label>
        <input id="email" name="email" type="email" required value="{{ old('email', 'admin@rova.nexteck.uk') }}" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-sm focus:border-light-primary focus:ring-0">
      </div>
      <div>
        <label for="password" class="block text-xs font-bold mb-1">Password</label>
        <input id="password" name="password" type="password" required placeholder="••••••••" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-low border border-light-outline-variant text-sm focus:border-light-primary focus:ring-0">
      </div>
      <label class="inline-flex items-center gap-2 text-xs text-light-on-surface-variant">
        <input type="checkbox" name="remember" class="rounded border-light-outline-variant text-light-primary focus:ring-0">
        <span>Keep me signed in</span>
      </label>
      <button type="submit" class="w-full py-2.5 rounded-md bg-light-primary text-light-on-primary font-bold text-sm hover:bg-light-primary-container transition-colors">
        Sign In to Admin Panel
      </button>
    </form>

    <div class="pt-3 border-t border-light-outline-variant flex items-center justify-between text-xs text-light-on-surface-variant">
      <a href="{{ route('home') }}" class="hover:text-light-primary">← Back to Rova Site</a>
      <span class="font-mono">admin@rova.nexteck.uk</span>
    </div>
  </div>
</body>
</html>
