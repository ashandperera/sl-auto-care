@extends('layouts.account')

@section('content')
<a href="{{ route('account.dashboard') }}" class="text-sm text-charcoal/60 hover:text-gold">&larr; My bookings</a>

<div class="mt-2 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-navy font-numeric">{{ $booking->reference }}</h1>
    <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <div class="bg-white border rounded-lg p-6">
        <h2 class="font-semibold text-navy">Details</h2>
        <dl class="mt-3 space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-charcoal/60">Vehicle</dt><dd>{{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} / {{ ucfirst($booking->vehicle_type) }}</dd></div>
            <div class="flex justify-between"><dt class="text-charcoal/60">Requested</dt><dd>{{ $booking->preferred_date?->format('j M Y') }} · {{ $booking->preferred_time_label }}</dd></div>
            @if($booking->scheduled_for)
                <div class="flex justify-between"><dt class="text-charcoal/60">Scheduled</dt><dd>{{ $booking->scheduled_for->format('j M Y · g:i A') }}</dd></div>
            @endif
        </dl>
    </div>

    <div class="bg-white border rounded-lg p-6">
        <h2 class="font-semibold text-navy">Services</h2>
        <ul class="mt-3 space-y-1 text-sm text-charcoal/80">
            @foreach($booking->items as $item)
                <li>{{ $item->name_snapshot }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
