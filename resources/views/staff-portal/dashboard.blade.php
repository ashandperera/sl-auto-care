@extends('layouts.staff-portal')

@section('content')
<div data-reveal>
    <h1 class="text-2xl font-bold text-navy">Welcome, {{ $user->name }}</h1>
    <p class="mt-1 text-sm text-charcoal/60">Signed in as {{ $user->role->label() }}.</p>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @if($user->isAdmin())
            <a href="{{ route('staff-portal.bookings.index') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                <h2 class="font-semibold text-navy">Booking board</h2>
                <p class="mt-1 text-sm text-charcoal/60">Approve, schedule and progress bookings.</p>
            </a>
        @endif
        <a href="{{ route('staff-portal.cashier.dashboard') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
            <h2 class="font-semibold text-navy">Cashier desk</h2>
            <p class="mt-1 text-sm text-charcoal/60">Check-in, invoicing and collection.</p>
        </a>
        @if(config('features.invoices'))
            <a href="{{ route('staff-portal.invoices.index') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                <h2 class="font-semibold text-navy">Invoices</h2>
                <p class="mt-1 text-sm text-charcoal/60">Issue, download and reconcile invoices.</p>
            </a>
        @endif
        @if($user->isAdmin())
            <a href="{{ route('staff-portal.statistics') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                <h2 class="font-semibold text-navy">Statistics</h2>
                <p class="mt-1 text-sm text-charcoal/60">Bookings, completed services and revenue.</p>
            </a>
            @if(config('features.content_management'))
                <a href="{{ route('staff-portal.content.posts.index') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                    <h2 class="font-semibold text-navy">Content</h2>
                    <p class="mt-1 text-sm text-charcoal/60">News, gallery and customer reviews.</p>
                </a>
            @endif
        @endif
        @if($user->isSuperAdmin())
            <a href="{{ route('staff-portal.settings.edit') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                <h2 class="font-semibold text-navy">Business settings</h2>
                <p class="mt-1 text-sm text-charcoal/60">Edit contact, hours, SEO and booking text.</p>
            </a>
            <a href="{{ route('staff-portal.customers.export') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                <h2 class="font-semibold text-navy">Export customers</h2>
                <p class="mt-1 text-sm text-charcoal/60">Download an audited customer CSV.</p>
            </a>
            <a href="{{ route('staff-portal.system.health') }}" class="block rounded-lg border bg-white p-6 hover:border-gold transition">
                <h2 class="font-semibold text-navy">System health</h2>
                <p class="mt-1 text-sm text-charcoal/60">Database, cache, storage, queue and versions.</p>
            </a>
        @endif
    </div>
</div>
@endsection
