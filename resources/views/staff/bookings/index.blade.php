@extends('layouts.staff')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-navy">Bookings</h1>
    <span class="text-sm text-charcoal/60">{{ $bookings->total() }} total</span>
</div>

<form method="GET" action="{{ route('staff.bookings.index') }}" class="mt-4 bg-white border rounded-lg p-4 grid gap-3 md:grid-cols-5">
    <div class="md:col-span-2">
        <label for="q" class="block text-xs font-medium text-charcoal/60">Search (reference / name / phone)</label>
        <input id="q" name="q" type="text" value="{{ $filters['q'] ?? '' }}" class="mt-1 w-full rounded border-gray-300">
    </div>
    <div>
        <label for="status" class="block text-xs font-medium text-charcoal/60">Status</label>
        <select id="status" name="status" class="mt-1 w-full rounded border-gray-300">
            <option value="">Any</option>
            @foreach($statuses as $s)
                <option value="{{ $s->value }}" @selected(($filters['status'] ?? '') === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="preferred_date" class="block text-xs font-medium text-charcoal/60">Preferred date</label>
        <input id="preferred_date" name="preferred_date" type="date" value="{{ $filters['preferred_date'] ?? '' }}" class="mt-1 w-full rounded border-gray-300">
    </div>
    <div>
        <label for="submitted_date" class="block text-xs font-medium text-charcoal/60">Submitted date</label>
        <input id="submitted_date" name="submitted_date" type="date" value="{{ $filters['submitted_date'] ?? '' }}" class="mt-1 w-full rounded border-gray-300">
    </div>
    <div class="md:col-span-5 flex items-center gap-3">
        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="{{ route('staff.bookings.index') }}" class="text-sm text-charcoal/60 hover:text-navy">Reset</a>
        <label class="ml-auto text-sm flex items-center gap-2">
            <input type="checkbox" name="show_archived" value="1" @checked(! empty($filters['show_archived']))> Show archived
        </label>
    </div>
</form>

<div class="mt-4 overflow-x-auto bg-white border rounded-lg">
    <table class="w-full text-sm">
        <caption class="sr-only">Booking requests</caption>
        <thead class="bg-neutral-light text-left">
            <tr>
                <th scope="col" class="px-4 py-3">Reference</th>
                <th scope="col" class="px-4 py-3">Customer</th>
                <th scope="col" class="px-4 py-3">Preferred</th>
                <th scope="col" class="px-4 py-3">Status</th>
                <th scope="col" class="px-4 py-3">Contacted</th>
                <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr class="border-t">
                    <td class="px-4 py-3 font-numeric font-semibold">{{ $booking->reference }}</td>
                    <td class="px-4 py-3">
                        {{ $booking->customer_name }}<br>
                        <span class="text-charcoal/50">{{ $booking->customer_phone_display }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $booking->preferred_date?->format('j M Y') }}<br>
                        <span class="text-charcoal/50">{{ $booking->preferred_time_label }}</span></td>
                    <td class="px-4 py-3">{{ $booking->status->label() }}</td>
                    <td class="px-4 py-3">{{ $booking->isContacted() ? 'Yes' : '—' }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="text-navy underline" href="{{ route('staff.bookings.show', $booking->reference) }}">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-8 text-center text-charcoal/60">No bookings found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $bookings->links() }}</div>
@endsection
