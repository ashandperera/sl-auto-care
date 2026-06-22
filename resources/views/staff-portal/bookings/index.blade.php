@extends('layouts.staff-portal')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-navy">Booking board</h1>
    <span class="text-sm text-charcoal/60">{{ $bookings->total() }} booking(s)</span>
</div>

@if(session('error'))
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ session('error') }}</div>
@endif

<form method="GET" class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-5 bg-white border rounded-lg p-4">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Ref, name or phone"
           class="rounded border-gray-300 text-sm">
    <select name="status" class="rounded border-gray-300 text-sm">
        <option value="">All statuses</option>
        @foreach($statuses as $s)
            <option value="{{ $s->value }}" @selected(($filters['status'] ?? '') === $s->value)>{{ $s->label() }}</option>
        @endforeach
    </select>
    <select name="assigned" class="rounded border-gray-300 text-sm">
        <option value="">Anyone</option>
        @foreach($staff as $member)
            <option value="{{ $member->id }}" @selected((string)($filters['assigned'] ?? '') === (string)$member->id)>{{ $member->name }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="rounded border-gray-300 text-sm">
    <div class="flex gap-2">
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="rounded border-gray-300 text-sm w-full">
        <button type="submit" class="btn btn-primary shrink-0">Filter</button>
    </div>
</form>

<div class="mt-6 overflow-x-auto bg-white border rounded-lg">
    <table class="min-w-full text-sm">
        <thead class="bg-neutral-light text-charcoal/60 text-left">
            <tr>
                <th class="px-4 py-3 font-medium">Reference</th>
                <th class="px-4 py-3 font-medium">Customer</th>
                <th class="px-4 py-3 font-medium">Requested</th>
                <th class="px-4 py-3 font-medium">Assigned</th>
                <th class="px-4 py-3 font-medium">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($bookings as $booking)
                <tr class="hover:bg-neutral-light/50">
                    <td class="px-4 py-3">
                        <a href="{{ route('staff-portal.bookings.show', $booking) }}" class="font-numeric font-semibold text-navy hover:text-gold">{{ $booking->reference }}</a>
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-medium text-navy">{{ $booking->customer_name }}</span>
                        <span class="block text-xs text-charcoal/60">{{ $booking->customer_phone_display }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $booking->preferred_date?->format('j M Y') }} · {{ $booking->preferred_time_label }}</td>
                    <td class="px-4 py-3 text-charcoal/70">{{ $booking->assignedStaff?->name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-charcoal/60">No bookings match these filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $bookings->links() }}</div>
@endsection
