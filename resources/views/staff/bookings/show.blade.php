@extends('layouts.staff')

@section('content')
<a href="{{ route('staff.bookings.index') }}" class="text-sm text-navy hover:text-gold">← Back to bookings</a>

<div class="mt-3 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold text-navy font-numeric">{{ $booking->reference }}</h1>
    <div class="flex gap-2">
        @unless($booking->isContacted())
            <form method="POST" action="{{ route('staff.bookings.contacted', $booking->reference) }}">
                @csrf @method('PATCH')
                <button class="btn btn-primary !py-2 !px-4 text-sm">Mark contacted</button>
            </form>
        @else
            <span class="self-center text-sm text-green-700">Contacted {{ $booking->contacted_at?->timezone(config('business.timezone'))->format('j M Y, g:i A') }}</span>
        @endunless
        <form method="POST" action="{{ route('staff.bookings.archive', $booking->reference) }}">
            @csrf @method('PATCH')
            <button class="btn btn-outline !py-2 !px-4 text-sm">{{ $booking->isArchived() ? 'Unarchive' : 'Archive' }}</button>
        </form>
    </div>
</div>

<div class="mt-6 grid gap-6 md:grid-cols-2">
    <section class="bg-white border rounded-lg p-6">
        <h2 class="font-semibold text-navy">Customer &amp; vehicle</h2>
        <dl class="mt-3 space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Name</dt><dd>{{ $booking->customer_name }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Phone</dt><dd><a class="text-navy underline" href="tel:{{ $booking->customer_phone_normalised }}">{{ $booking->customer_phone_display }}</a></dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Email</dt><dd>{{ $booking->customer_email ?: '—' }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Vehicle</dt><dd>{{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} / {{ ucfirst($booking->vehicle_type) }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Registration</dt><dd>{{ $booking->vehicle_registration_display ?: '—' }}</dd></div>
        </dl>
    </section>

    <section class="bg-white border rounded-lg p-6">
        <h2 class="font-semibold text-navy">Request</h2>
        <dl class="mt-3 space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Preferred date</dt><dd>{{ $booking->preferred_date?->format('j M Y') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Preferred time</dt><dd>{{ $booking->preferred_time_label }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Submitted</dt><dd>{{ $booking->created_at?->timezone(config('business.timezone'))->format('j M Y, g:i A') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Privacy consent</dt><dd>{{ $booking->privacy_consent ? 'Yes' : 'No' }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Marketing consent</dt><dd>{{ $booking->marketing_consent ? 'Yes' : 'No' }}</dd></div>
        </dl>
    </section>
</div>

<section class="mt-6 bg-white border rounded-lg p-6">
    <h2 class="font-semibold text-navy">Services</h2>
    <ul class="mt-3 text-sm list-disc list-inside">
        @foreach($booking->items as $item)
            <li>{{ $item->name_snapshot }} — {{ $item->money()?->format() ?? 'Price on enquiry' }}</li>
        @endforeach
    </ul>
    @if($booking->notes)
        <h3 class="mt-4 font-semibold text-navy text-sm">Customer notes</h3>
        <p class="mt-1 text-sm text-charcoal/80">{{ $booking->notes }}</p>
    @endif
</section>

<section class="mt-6 bg-white border rounded-lg p-6">
    <h2 class="font-semibold text-navy">Internal note</h2>
    <form method="POST" action="{{ route('staff.bookings.note', $booking->reference) }}" class="mt-3">
        @csrf @method('PATCH')
        <label for="internal_note" class="sr-only">Internal note</label>
        <textarea id="internal_note" name="internal_note" rows="3" class="w-full rounded border-gray-300">{{ $booking->internal_note }}</textarea>
        <button class="btn btn-secondary mt-3 !py-2 !px-4 text-sm">Save note</button>
    </form>
</section>

@if($booking->mailLogs->isNotEmpty())
<section class="mt-6 bg-white border rounded-lg p-6">
    <h2 class="font-semibold text-navy">Notification log</h2>
    <ul class="mt-3 text-sm space-y-1">
        @foreach($booking->mailLogs as $log)
            <li>{{ $log->subject }} — <strong>{{ ucfirst($log->status) }}</strong>
                {{ $log->sent_at ? '· '.$log->sent_at->timezone(config('business.timezone'))->format('j M Y, g:i A') : '' }}</li>
        @endforeach
    </ul>
</section>
@endif
@endsection
