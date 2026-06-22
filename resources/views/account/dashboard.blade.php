@extends('layouts.account')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-navy">My bookings</h1>
    <a href="{{ route('booking.create') }}" class="btn btn-primary">New booking</a>
</div>

@if(!is_null($loyaltyBalance))
    <div class="mt-4 rounded-lg border bg-white p-4 flex items-center justify-between">
        <span class="text-sm text-charcoal/70">Loyalty points</span>
        <span class="font-numeric text-xl font-bold text-gradient-gold">{{ number_format($loyaltyBalance) }}</span>
    </div>
@endif

<div class="mt-6 space-y-3">
    @forelse($bookings as $booking)
        <a href="{{ route('account.bookings.show', $booking) }}" class="block rounded-lg border bg-white p-4 hover:border-gold transition">
            <div class="flex items-center justify-between">
                <span class="font-numeric font-semibold text-navy">{{ $booking->reference }}</span>
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
            </div>
            <p class="mt-1 text-sm text-charcoal/70">{{ $booking->items->pluck('name_snapshot')->implode(', ') }}</p>
            <p class="text-xs text-charcoal/50">{{ $booking->preferred_date?->format('j M Y') }} · {{ $booking->preferred_time_label }}</p>
        </a>
    @empty
        <div class="rounded-lg border bg-white p-10 text-center text-charcoal/60">
            <p>No bookings yet.</p>
            <a href="{{ route('booking.create') }}" class="btn btn-secondary mt-4">Book a service</a>
        </div>
    @endforelse
</div>

<div class="mt-6">{{ $bookings->links() }}</div>
@endsection
