@extends('layouts.staff-portal')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-navy">Invoices</h1>
    <span class="text-sm text-charcoal/60">{{ $invoices->total() }} invoice(s)</span>
</div>

<div class="mt-6 overflow-x-auto bg-white border rounded-lg">
    <table class="min-w-full text-sm">
        <thead class="bg-neutral-light text-charcoal/60 text-left">
            <tr>
                <th class="px-4 py-3 font-medium">Number</th>
                <th class="px-4 py-3 font-medium">Customer</th>
                <th class="px-4 py-3 font-medium">Booking</th>
                <th class="px-4 py-3 font-medium">Total</th>
                <th class="px-4 py-3 font-medium">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($invoices as $invoice)
                <tr class="hover:bg-neutral-light/50">
                    <td class="px-4 py-3"><a href="{{ route('staff-portal.invoices.show', $invoice) }}" class="font-numeric font-semibold text-navy hover:text-gold">{{ $invoice->number }}</a></td>
                    <td class="px-4 py-3">{{ $invoice->customer_name }}</td>
                    <td class="px-4 py-3 font-numeric text-charcoal/70">{{ $invoice->booking?->reference ?? '—' }}</td>
                    <td class="px-4 py-3 font-numeric">{{ $invoice->total()->format() }}</td>
                    <td class="px-4 py-3"><span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-charcoal/60">No invoices yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $invoices->links() }}</div>
@endsection
