@extends('layouts.staff-portal')

@section('content')
<h1 class="text-2xl font-bold text-navy">Statistics</h1>

<form method="GET" class="mt-4 flex flex-wrap items-end gap-3 bg-white border rounded-lg p-4">
    <div>
        <label for="from" class="block text-xs text-charcoal/60">From</label>
        <input id="from" type="date" name="from" value="{{ $summary['from'] }}" class="mt-1 rounded border-gray-300 text-sm">
    </div>
    <div>
        <label for="to" class="block text-xs text-charcoal/60">To</label>
        <input id="to" type="date" name="to" value="{{ $summary['to'] }}" class="mt-1 rounded border-gray-300 text-sm">
    </div>
    <button type="submit" class="btn btn-primary">Apply</button>
</form>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @php
        $cards = [
            ['Bookings', number_format($summary['bookings_total'])],
            ['Completed services', number_format($summary['completed_services'])],
            ['New customers', number_format($summary['new_customers'])],
            ['Revenue (paid)', $summary['revenue']->format()],
        ];
    @endphp
    @foreach($cards as [$label, $value])
        <div class="rounded-lg border bg-white p-5">
            <p class="text-xs uppercase tracking-wide text-charcoal/50">{{ $label }}</p>
            <p class="mt-1 text-2xl font-bold text-navy font-numeric">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 bg-white border rounded-lg p-6">
    <h2 class="font-semibold text-navy">Bookings by status</h2>
    <div class="mt-3 grid gap-2 sm:grid-cols-2">
        @foreach($statuses as $status)
            <div class="flex items-center justify-between rounded px-3 py-2 {{ $status->badgeClasses() }}">
                <span class="text-sm font-medium">{{ $status->label() }}</span>
                <span class="font-numeric font-bold">{{ number_format($summary['bookings_by_status'][$status->value] ?? 0) }}</span>
            </div>
        @endforeach
    </div>
    <p class="mt-4 text-xs text-charcoal/50">{{ $summary['invoices_paid'] }} paid invoice(s) in this period.</p>
</div>
@endsection
