<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $metaTitle ?? 'Staff sign in' }} — S&L Auto Care</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .ax-auth{min-height:100vh;display:grid;place-items:center;
            background:radial-gradient(1200px 600px at 50% -10%, #15294f, #0b1736);}
        .ax-auth input{width:100%;border:1px solid #cbd5e1;border-radius:.6rem;padding:.6rem .8rem;font-size:.9rem;transition:border-color .15s,box-shadow .15s;}
        .ax-auth input:focus{outline:none;border-color:#d4a017;box-shadow:0 0 0 3px rgba(212,160,23,.2);}
    </style>
</head>
<body class="ax-auth p-4">
    <main class="w-full max-w-md">
        <div class="mb-6 flex items-center justify-center gap-2 text-white">
            <span class="inline-flex w-9 h-9 items-center justify-center rounded-lg bg-[#d4a017] text-[#0b1736] font-extrabold">S</span>
            <span class="text-lg font-semibold">S&amp;L <span class="text-[#d4a017]">Auto Care</span></span>
        </div>
        <div class="rounded-2xl bg-white p-8 shadow-2xl">
            @if(session('status'))
                <div role="status" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
        <p class="mt-6 text-center text-xs text-white/40">Authorised staff only · activity is logged</p>
    </main>
</body>
</html>
