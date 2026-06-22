<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $metaTitle ?? 'Staff' }} — S&L Auto Care</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-neutral-light">
    <a href="#main-content" class="skip-link">Skip to main content</a>
    @auth
        @php($me = auth()->user())
        <header class="bg-navy text-white">
            <div class="mx-auto max-w-6xl px-4 h-14 flex items-center justify-between">
                <a href="{{ route('staff-portal.dashboard') }}" class="font-semibold text-gold">S&amp;L Auto Care — Staff</a>
                <nav class="flex items-center gap-4 text-sm" aria-label="Staff">
                    <a class="hover:text-gold" href="{{ route('staff-portal.dashboard') }}">Dashboard</a>
                    <span class="text-white/50">{{ $me->name }} · {{ $me->role->label() }}</span>
                    <form method="POST" action="{{ route('staff-portal.logout') }}">@csrf
                        <button type="submit" class="hover:text-gold">Sign out</button>
                    </form>
                </nav>
            </div>
        </header>
    @endauth

    <main id="main-content" tabindex="-1" class="mx-auto max-w-6xl px-4 py-8">
        @if(session('status'))
            <div role="status" class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('status') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
