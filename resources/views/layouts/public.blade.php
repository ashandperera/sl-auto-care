<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = $metaTitle ?? $settings->get('seo.default_title');
        $metaDescription = $metaDescription ?? $settings->get('seo.default_description');
        $canonical = $canonical ?? url()->current();
    @endphp

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">

    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg">
    <link rel="shortcut icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.jpg') }}">

    {{-- Private/staff pages opt out of indexing via $noindex --}}
    @if(!empty($noindex))
        <meta name="robots" content="noindex, nofollow">
    @endif

    {{-- Open Graph / Twitter --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $settings->get('business.name') }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta name="twitter:card" content="summary_large_image">

    @stack('structured-data')

    {{-- Brand fonts (Montserrat / Inter / Oswald) with system fallbacks in CSS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&family=Oswald:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="site-public min-h-screen flex flex-col">
    <div id="scroll-progress" aria-hidden="true"></div>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @include('partials.header')

    <main id="main-content" class="flex-1" tabindex="-1">
        @if(session('status'))
            <div role="status" class="mx-auto max-w-5xl px-4 py-3 text-sm text-green-800 bg-green-50 border border-green-200 rounded my-4">
                {{ session('status') }}
            </div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
