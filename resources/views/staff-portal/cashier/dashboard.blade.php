@extends('layouts.staff-portal')

@php
    use App\Enums\BookingStatus;
    $advance = [
        BookingStatus::Approved->value => [BookingStatus::CustomerArrived, 'Check in'],
        BookingStatus::CustomerArrived->value => [BookingStatus::InProgress, 'Start work'],
        BookingStatus::InProgress->value => [BookingStatus::CompletedReady, 'Mark ready'],
        BookingStatus::CompletedReady->value => [BookingStatus::CollectedClosed, 'Collected'],
    ];
@endphp

@section('content')
<h1 class="text-2xl font-bold text-navy">Cashier desk</h1>

@if(session('status'))
    <div role="status" class="mt-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
@endif
@if(session('error'))
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ session('error') }}</div>
@endif

<div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    @foreach($columns as $status)
        @php($group = $bookings[$status->value] ?? collect())
        <section class="rounded-lg border bg-white">
            <header class="flex items-center justify-between border-b px-4 py-3">
                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $status->badgeClasses() }}">{{ $status->label() }}</span>
                <span class="text-xs text-charcoal/50">{{ $group->count() }}</span>
            </header>
            <div class="space-y-3 p-3">
                @forelse($group as $booking)
                    <article class="rounded-lg border p-3">
                        <a href="{{ route('staff-portal.bookings.show', $booking) }}" class="font-numeric text-sm font-semibold text-navy hover:text-gold">{{ $booking->reference }}</a>
                        <p class="text-sm font-medium">{{ $booking->customer_name }}</p>
                        <p class="text-xs text-charcoal/60">{{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} · {{ $booking->scheduled_for?->format('g:i A') ?? $booking->preferred_time_label }}</p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @if(isset($advance[$status->value]))
                                @php([$next, $label] = $advance[$status->value])
                                <form method="POST" action="{{ route('staff-portal.cashier.transition', $booking) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="to_status" value="{{ $next->value }}">
                                    <button type="submit" class="btn btn-primary btn-sm">{{ $label }}</button>
                                </form>
                            @endif
                            @if($status === BookingStatus::CompletedReady && config('features.invoices'))
                                <form method="POST" action="{{ route('staff-portal.invoices.store', $booking) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">Invoice</button>
                                </form>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="px-1 py-6 text-center text-xs text-charcoal/40">Empty</p>
                @endforelse
            </div>
        </section>
    @endforeach
</div>
@endsection
