@extends('layouts.staff-portal')

@use('App\Support\Money')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('staff-portal.bookings.index') }}" class="text-sm text-charcoal/60 hover:text-gold">&larr; Back to board</a>
        <h1 class="mt-1 text-2xl font-bold text-navy font-numeric">{{ $booking->reference }}</h1>
    </div>
    <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $booking->status->badgeClasses() }}">{{ $booking->status->label() }}</span>
</div>

@if(session('status'))
    <div role="status" class="mt-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
@endif
@if(session('error'))
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ session('error') }}</div>
@endif

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    {{-- Detail --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Customer &amp; vehicle</h2>
            <dl class="mt-3 grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <div><dt class="text-charcoal/60">Name</dt><dd class="font-medium">{{ $booking->customer_name }}</dd></div>
                <div><dt class="text-charcoal/60">Phone</dt><dd>{{ $booking->customer_phone_display }}</dd></div>
                <div><dt class="text-charcoal/60">Email</dt><dd>{{ $booking->customer_email ?: '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Vehicle</dt><dd>{{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} / {{ ucfirst($booking->vehicle_type) }}</dd></div>
                <div><dt class="text-charcoal/60">Registration</dt><dd>{{ $booking->vehicle_registration_display ?: '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Requested</dt><dd>{{ $booking->preferred_date?->format('j M Y') }} · {{ $booking->preferred_time_label }}</dd></div>
                <div><dt class="text-charcoal/60">Scheduled</dt><dd>{{ $booking->scheduled_for?->format('j M Y · g:i A') ?? '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Assigned</dt><dd>{{ $booking->assignedStaff?->name ?? '—' }}</dd></div>
            </dl>
            @if($booking->notes)
                <p class="mt-4 text-sm text-charcoal/80 border-t pt-3"><span class="text-charcoal/60">Customer notes:</span> {{ $booking->notes }}</p>
            @endif
            @if($booking->cancellation_reason)
                <p class="mt-2 text-sm text-accent-red">Cancellation reason: {{ $booking->cancellation_reason }}</p>
            @endif
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Services</h2>
            <ul class="mt-3 divide-y text-sm">
                @foreach($booking->items as $item)
                    <li class="flex justify-between py-2">
                        <span>{{ $item->name_snapshot }}</span>
                        <span class="text-charcoal/70">{{ $item->price_snapshot_minor !== null ? Money::of((int) $item->price_snapshot_minor, $item->currency_snapshot)->format() : $item->pricing_type_snapshot->label() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Status history</h2>
            <ol class="mt-3 space-y-3 text-sm">
                @forelse($booking->statusTransitions->sortByDesc('created_at') as $t)
                    <li class="flex gap-3">
                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $t->to_status->badgeClasses() }}">{{ $t->to_status->label() }}</span>
                        <span class="text-charcoal/70">
                            {{ $t->from_status?->label() ? $t->from_status->label().' → ' : '' }}{{ $t->to_status->label() }}
                            · {{ $t->created_at?->format('j M Y g:i A') }}
                            · {{ $t->changedBy?->name ?? 'System' }}
                            @if($t->reason)<span class="block text-charcoal/50">{{ $t->reason }}</span>@endif
                        </span>
                    </li>
                @empty
                    <li class="text-charcoal/60">No status changes yet.</li>
                @endforelse
            </ol>
        </div>
    </div>

    {{-- Actions --}}
    <div class="space-y-6">
        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Change status</h2>
            @if(count($nextStatuses) === 0 && ! $canRestore)
                <p class="mt-3 text-sm text-charcoal/60">This booking is closed.</p>
            @else
                <form method="POST" action="{{ route('staff-portal.bookings.transition', $booking) }}" class="mt-3 space-y-3">
                    @csrf @method('PATCH')
                    <select name="to_status" required class="w-full rounded border-gray-300 text-sm">
                        @foreach($nextStatuses as $next)
                            <option value="{{ $next->value }}">{{ $next->label() }}</option>
                        @endforeach
                        @if($canRestore)
                            <option value="requested">Restore to Requested (admin)</option>
                        @endif
                    </select>
                    <input type="text" name="reason" maxlength="255" placeholder="Reason (optional)" class="w-full rounded border-gray-300 text-sm">
                    <button type="submit" class="btn btn-primary w-full">Apply</button>
                </form>
            @endif
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Assign staff</h2>
            <form method="POST" action="{{ route('staff-portal.bookings.assign', $booking) }}" class="mt-3 flex gap-2">
                @csrf @method('PATCH')
                <select name="assigned_to" class="w-full rounded border-gray-300 text-sm">
                    <option value="">Unassigned</option>
                    @foreach($staff as $member)
                        <option value="{{ $member->id }}" @selected($booking->assigned_to === $member->id)>{{ $member->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-secondary shrink-0">Save</button>
            </form>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Schedule</h2>
            <form method="POST" action="{{ route('staff-portal.bookings.schedule', $booking) }}" class="mt-3 flex gap-2">
                @csrf @method('PATCH')
                <input type="datetime-local" name="scheduled_for"
                       value="{{ $booking->scheduled_for?->format('Y-m-d\TH:i') }}" class="w-full rounded border-gray-300 text-sm">
                <button type="submit" class="btn btn-secondary shrink-0">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
