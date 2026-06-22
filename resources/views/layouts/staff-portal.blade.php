@php
    use Illuminate\Support\Facades\Route as RouteFacade;
    $me = auth()->user();
    $can = fn (string ...$roles) => $me && $me->hasRole(...array_map(fn ($r) => \App\Enums\UserRole::from($r), $roles));

    // Icon paths (Heroicons outline, 24x24). Kept inline to avoid icon-set drift.
    $ic = [
        'grid' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 8.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25A2.25 2.25 0 0113.5 8.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'desk' => 'M3 13.5l1.5-9A1.5 1.5 0 016 3h12a1.5 1.5 0 011.5 1.5l1.5 9M3 13.5h18M3 13.5v4.5A1.5 1.5 0 004.5 19.5h15a1.5 1.5 0 001.5-1.5v-4.5M7.5 16.5h.008v.008H7.5V16.5z',
        'clipboard' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        'invoice' => 'M9 12h6m-6 4h6m-6-8h6M5 4.5A1.5 1.5 0 016.5 3h11A1.5 1.5 0 0119 4.5V21l-2.5-1.5L14 21l-2-1.5L10 21l-2.5-1.5L5 21V4.5z',
        'chart' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        'news' => 'M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5',
        'users' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'cog' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'pulse' => 'M3.75 12h3.75l1.5-6 3 12 1.5-6h3.75',
        'download' => 'M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3',
    ];

    $nav = [
        ['Overview', [
            ['Dashboard', 'staff-portal.dashboard', $ic['grid'], true],
            ['Cashier desk', 'staff-portal.cashier.dashboard', $ic['desk'], true],
            ['Booking board', 'staff-portal.bookings.index', $ic['clipboard'], $can('admin', 'super_admin')],
            ['Invoices', 'staff-portal.invoices.index', $ic['invoice'], config('features.invoices')],
            ['Statistics', 'staff-portal.statistics', $ic['chart'], $can('admin', 'super_admin')],
        ]],
        ['Content', [
            ['News & blog', 'staff-portal.content.posts.index', $ic['news'], config('features.content_management') && $can('admin', 'super_admin')],
            ['Gallery', 'staff-portal.content.gallery.index', $ic['grid'], config('features.content_management') && $can('admin', 'super_admin')],
            ['Reviews', 'staff-portal.content.reviews.index', $ic['news'], config('features.content_management') && $can('admin', 'super_admin')],
        ]],
        ['Administration', [
            ['Staff accounts', 'staff-portal.users.index', $ic['users'], $can('super_admin')],
            ['Business settings', 'staff-portal.settings.edit', $ic['cog'], $can('super_admin')],
            ['Export customers', 'staff-portal.customers.export', $ic['download'], $can('super_admin')],
            ['System health', 'staff-portal.system.health', $ic['pulse'], $can('super_admin')],
        ]],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $metaTitle ?? 'Staff' }} — S&L Auto Care</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .adminx{--nav:#0b1736;--nav2:#0f1f49;--gold:#d4a017;--ink:#0f172a;--muted:#64748b;--line:#e2e8f0;--bg:#f1f5f9;}
        .adminx{background:var(--bg);color:var(--ink);}
        /* Sidebar */
        .ax-side{background:linear-gradient(180deg,var(--nav),var(--nav2));}
        .ax-link{display:flex;align-items:center;gap:.7rem;padding:.6rem .8rem;border-radius:.6rem;color:#cbd5e1;font-size:.875rem;font-weight:500;transition:background .15s,color .15s;}
        .ax-link:hover{background:rgba(255,255,255,.07);color:#fff;}
        .ax-link.is-active{background:rgba(212,160,23,.15);color:#fff;box-shadow:inset 3px 0 0 var(--gold);}
        .ax-link svg{width:1.15rem;height:1.15rem;flex:none;}
        .ax-group{font-size:.66rem;letter-spacing:.12em;text-transform:uppercase;color:#5b6b8c;padding:0 .8rem;margin:1rem 0 .35rem;}
        /* Panels & cards */
        .adminx .panel{background:#fff;border:1px solid var(--line);border-radius:.9rem;box-shadow:0 1px 2px rgba(15,23,42,.04);}
        .adminx .stat{background:#fff;border:1px solid var(--line);border-radius:.9rem;padding:1.15rem 1.25rem;transition:box-shadow .2s,transform .2s;}
        .adminx .stat:hover{box-shadow:0 10px 30px -12px rgba(15,23,42,.25);}
        .adminx .stat .k{font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);}
        .adminx .stat .v{font-size:1.8rem;font-weight:800;color:var(--nav);line-height:1.1;margin-top:.25rem;font-variant-numeric:tabular-nums;}
        /* Form controls — upgrade every raw input across existing views */
        .ax-main input:not([type=checkbox]):not([type=radio]):not([type=file]),
        .ax-main select,
        .ax-main textarea{
            width:100%;background:#fff;border:1px solid #cbd5e1;border-radius:.6rem;
            padding:.55rem .75rem;font-size:.875rem;color:var(--ink);
            transition:border-color .15s,box-shadow .15s;
        }
        .ax-main textarea{line-height:1.6;}
        .ax-main input:focus,.ax-main select:focus,.ax-main textarea:focus{
            outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(212,160,23,.18);
        }
        .ax-main label{font-weight:500;color:#334155;}
        .ax-main input[type=file]{font-size:.825rem;color:var(--muted);}
        /* Tables */
        .adminx table{width:100%;border-collapse:collapse;}
        .adminx thead th{background:#f8fafc;text-align:left;font-size:.7rem;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);padding:.7rem 1rem;border-bottom:1px solid var(--line);}
        .adminx tbody td{padding:.8rem 1rem;border-bottom:1px solid #eef2f7;font-size:.9rem;}
        .adminx tbody tr:last-child td{border-bottom:0;}
        .adminx tbody tr{transition:background .12s;}
        .adminx tbody tr:hover{background:#f8fafc;}
        /* Buttons (additive helpers; brand .btn still works) */
        .ax-btn{display:inline-flex;align-items:center;gap:.45rem;font-weight:600;font-size:.875rem;border-radius:.6rem;padding:.55rem .95rem;cursor:pointer;transition:background .15s,box-shadow .15s,opacity .15s;border:1px solid transparent;}
        .ax-btn-primary{background:var(--gold);color:#1a1100;}
        .ax-btn-primary:hover{box-shadow:0 8px 20px -8px rgba(212,160,23,.6);}
        .ax-btn-ghost{background:#fff;border-color:var(--line);color:var(--nav);}
        .ax-btn-ghost:hover{background:#f8fafc;}
        .ax-btn-danger{background:#fee2e2;color:#b91c1c;}
        .ax-btn-danger:hover{background:#fecaca;}
        .ax-btn-sm{padding:.35rem .6rem;font-size:.8rem;}
        .btn-sm{padding:.35rem .65rem !important;font-size:.8rem !important;}
        /* Badges */
        .ax-badge{display:inline-flex;align-items:center;gap:.3rem;font-size:.72rem;font-weight:600;padding:.2rem .6rem;border-radius:999px;}
        [x-cloak]{display:none !important;}
        @media (prefers-reduced-motion: reduce){.adminx *{transition:none !important;}}
    </style>
</head>
<body class="adminx min-h-screen" x-data="{ sidebar: false }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:m-2 focus:rounded focus:bg-white focus:px-3 focus:py-2">Skip to main content</a>

    <div class="min-h-screen">
        {{-- Sidebar --}}
        <aside class="ax-side fixed inset-y-0 left-0 z-40 w-64 flex flex-col transition-transform md:translate-x-0"
               :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
            <div class="h-16 flex items-center gap-2 px-5 border-b border-white/10">
                <span class="inline-flex w-8 h-8 items-center justify-center rounded-lg bg-[var(--gold)] text-[#0b1736] font-extrabold">S</span>
                <span class="font-semibold text-white">S&amp;L <span class="text-[var(--gold)]">Auto Care</span></span>
            </div>
            <nav class="flex-1 overflow-y-auto px-3 py-3" aria-label="Staff navigation">
                @foreach($nav as [$group, $items])
                    @php($visible = array_filter($items, fn ($i) => $i[3]))
                    @if(count($visible))
                        <p class="ax-group">{{ $group }}</p>
                        @foreach($visible as [$label, $route, $icon, $show])
                            <a href="{{ route($route) }}" class="ax-link {{ request()->routeIs($route) || request()->routeIs($route.'.*') ? 'is-active' : '' }}">
                                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                                <span>{{ $label }}</span>
                            </a>
                        @endforeach
                    @endif
                @endforeach
            </nav>
            <div class="border-t border-white/10 p-3 text-xs text-slate-400">
                Signed in as<br><span class="text-white font-medium">{{ $me?->name }}</span> · {{ $me?->role->label() }}
            </div>
        </aside>

        {{-- Mobile overlay --}}
        <div x-show="sidebar" x-cloak @click="sidebar=false" class="fixed inset-0 z-30 bg-black/40 md:hidden"></div>

        {{-- Main column (block with margin offset; NOT a flex-1 child, so it
             never overflows under the fixed sidebar) --}}
        <div class="md:ml-64 flex min-h-screen flex-col min-w-0">
            <header class="sticky top-0 z-20 h-16 bg-white/90 backdrop-blur border-b border-[var(--line)] flex items-center gap-3 px-4 sm:px-6">
                <button type="button" class="md:hidden ax-btn ax-btn-ghost ax-btn-sm" @click="sidebar=true" aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/></svg>
                </button>
                <h1 class="text-lg font-bold text-[var(--nav)] truncate">{{ $metaTitle ?? 'Dashboard' }}</h1>
                <div class="ml-auto flex items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline text-sm text-[var(--muted)] hover:text-[var(--nav)]">View site ↗</a>
                    <form method="POST" action="{{ route('staff-portal.logout') }}">@csrf
                        <button type="submit" class="ax-btn ax-btn-ghost ax-btn-sm">Sign out</button>
                    </form>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="ax-main flex-1 p-4 sm:p-6 lg:p-8">
                @if(session('status'))
                    <div role="status" class="mb-5 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        <svg class="w-5 h-5 flex-none" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div role="alert" class="mb-5 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <svg class="w-5 h-5 flex-none" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
