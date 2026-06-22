@extends('layouts.staff-portal')

@section('content')
<p class="text-sm text-slate-500">Welcome back, <span class="font-semibold text-[var(--nav)]">{{ $user->name }}</span> — here's today at a glance.</p>

{{-- Stat tiles --}}
<div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @php
        $tiles = [
            ['New requests', $stats['requested'], 'Awaiting approval', 'amber'],
            ['In progress', $stats['in_progress'], 'Currently being worked', 'violet'],
            ['Ready for collection', $stats['ready'], 'Completed, awaiting pickup', 'emerald'],
            ['Bookings today', $stats['today'], 'Created today', 'sky'],
        ];
        $ring = ['amber'=>'text-amber-600 bg-amber-50','violet'=>'text-violet-600 bg-violet-50','emerald'=>'text-emerald-600 bg-emerald-50','sky'=>'text-sky-600 bg-sky-50'];
    @endphp
    @foreach($tiles as [$label, $value, $sub, $tone])
        <div class="stat">
            <div class="flex items-start justify-between">
                <span class="k">{{ $label }}</span>
                <span class="inline-flex w-8 h-8 items-center justify-center rounded-lg {{ $ring[$tone] }}">
                    <span class="w-2 h-2 rounded-full bg-current"></span>
                </span>
            </div>
            <div class="v">{{ number_format($value) }}</div>
            <p class="mt-1 text-xs text-slate-400">{{ $sub }}</p>
        </div>
    @endforeach
</div>

@if($revenueMonth)
    <div class="mt-4 panel p-5 flex items-center justify-between">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Revenue this month (paid invoices)</p>
            <p class="mt-1 text-2xl font-extrabold text-[var(--nav)] tabular-nums">{{ $revenueMonth->format() }}</p>
        </div>
        <a href="{{ route('staff-portal.statistics') }}" class="ax-btn ax-btn-ghost">View statistics</a>
    </div>
@endif

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    {{-- Attention queue --}}
    <div class="lg:col-span-2 panel overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[var(--line)]">
            <h2 class="font-semibold text-[var(--nav)]">Needs attention</h2>
            @if($user->isAdmin())
                <a href="{{ route('staff-portal.bookings.index') }}" class="text-sm text-[var(--muted)] hover:text-[var(--nav)]">All bookings →</a>
            @else
                <a href="{{ route('staff-portal.cashier.dashboard') }}" class="text-sm text-[var(--muted)] hover:text-[var(--nav)]">Cashier desk →</a>
            @endif
        </div>
        @if($queue->isEmpty())
            <div class="px-5 py-12 text-center text-slate-400 text-sm">Nothing waiting — you're all caught up.</div>
        @else
            <table>
                <thead><tr><th>Reference</th><th>Customer</th><th>Requested</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($queue as $b)
                        <tr>
                            <td><a href="{{ $user->isAdmin() ? route('staff-portal.bookings.show', $b) : route('staff-portal.cashier.dashboard') }}" class="font-semibold text-[var(--nav)] hover:text-[var(--gold)] tabular-nums">{{ $b->reference }}</a></td>
                            <td>{{ $b->customer_name }}</td>
                            <td class="text-slate-500">{{ $b->preferred_date?->format('j M') }} · {{ $b->preferred_time_label }}</td>
                            <td><span class="ax-badge {{ $b->status->badgeClasses() }}">{{ $b->status->label() }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    {{-- Quick actions --}}
    <div class="panel p-5">
        <h2 class="font-semibold text-[var(--nav)]">Quick actions</h2>
        <div class="mt-4 grid gap-2">
            <a href="{{ route('staff-portal.cashier.dashboard') }}" class="ax-btn ax-btn-ghost justify-start">Open cashier desk</a>
            @if($user->isAdmin())
                <a href="{{ route('staff-portal.bookings.index') }}" class="ax-btn ax-btn-ghost justify-start">Booking board</a>
                <a href="{{ route('staff-portal.statistics') }}" class="ax-btn ax-btn-ghost justify-start">Statistics</a>
            @endif
            @if(config('features.invoices'))
                <a href="{{ route('staff-portal.invoices.index') }}" class="ax-btn ax-btn-ghost justify-start">Invoices</a>
            @endif
            @if($user->isSuperAdmin())
                <a href="{{ route('staff-portal.users.index') }}" class="ax-btn ax-btn-ghost justify-start">Manage staff</a>
                <a href="{{ route('staff-portal.settings.edit') }}" class="ax-btn ax-btn-ghost justify-start">Business settings</a>
            @endif
        </div>
    </div>
</div>
@endsection
