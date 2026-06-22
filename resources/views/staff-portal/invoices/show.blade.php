@extends('layouts.staff-portal')

@use('App\Enums\InvoiceStatus')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="{{ route('staff-portal.invoices.index') }}" class="text-sm text-charcoal/60 hover:text-gold">&larr; All invoices</a>
        <h1 class="mt-1 text-2xl font-bold text-navy font-numeric">{{ $invoice->number }}</h1>
    </div>
    <span class="inline-flex rounded-full px-3 py-1 text-sm font-semibold {{ $invoice->status->badgeClasses() }}">{{ $invoice->status->label() }}</span>
</div>

@if(session('status'))
    <div role="status" class="mt-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
@endif
@if(session('error'))
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ session('error') }}</div>
@endif

<div class="mt-6 grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border rounded-lg p-6">
            <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
                <div><dt class="text-charcoal/60">Customer</dt><dd class="font-medium">{{ $invoice->customer_name }}</dd></div>
                <div><dt class="text-charcoal/60">Phone</dt><dd>{{ $invoice->customer_phone_display ?: '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Vehicle</dt><dd>{{ $invoice->vehicle_label ?: '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Booking</dt><dd class="font-numeric">{{ $invoice->booking?->reference ?? '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Issued</dt><dd>{{ $invoice->issued_at?->format('j M Y g:i A') ?? '—' }}</dd></div>
                <div><dt class="text-charcoal/60">Created by</dt><dd>{{ $invoice->createdBy?->name ?? '—' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy">Line items</h2>
            <table class="mt-3 min-w-full text-sm">
                <thead class="text-charcoal/60 text-left"><tr>
                    <th class="py-2 font-medium">Description</th>
                    <th class="py-2 font-medium text-right">Qty</th>
                    <th class="py-2 font-medium text-right">Unit</th>
                    <th class="py-2 font-medium text-right">Total</th>
                </tr></thead>
                <tbody class="divide-y">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="py-2">{{ $item->description }}</td>
                            <td class="py-2 text-right font-numeric">{{ $item->quantity }}</td>
                            <td class="py-2 text-right font-numeric">{{ $item->unitPrice()->format(false) }}</td>
                            <td class="py-2 text-right font-numeric">{{ $item->lineTotal()->format(false) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4 ml-auto w-full sm:w-64 space-y-1 text-sm">
                <div class="flex justify-between"><span class="text-charcoal/60">Subtotal</span><span class="font-numeric">{{ $invoice->subtotal()->format() }}</span></div>
                <div class="flex justify-between"><span class="text-charcoal/60">Discount</span><span class="font-numeric">{{ $invoice->discount()->format() }}</span></div>
                <div class="flex justify-between"><span class="text-charcoal/60">Tax</span><span class="font-numeric">{{ $invoice->tax()->format() }}</span></div>
                <div class="flex justify-between border-t pt-1 font-semibold text-navy"><span>Total</span><span class="font-numeric">{{ $invoice->total()->format() }}</span></div>
            </div>
        </div>
    </div>

    <div class="space-y-3">
        <div class="bg-white border rounded-lg p-6 space-y-3">
            <h2 class="font-semibold text-navy">Actions</h2>

            @can('issue', $invoice)
                <form method="POST" action="{{ route('staff-portal.invoices.issue', $invoice) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn btn-primary w-full">Issue &amp; generate PDF</button>
                </form>
            @endcan

            @if($invoice->hasPdf())
                <a href="{{ route('staff-portal.invoices.download', $invoice) }}" class="btn btn-secondary w-full">Download PDF</a>
            @endif

            @if($invoice->status === InvoiceStatus::Issued)
                <form method="POST" action="{{ route('staff-portal.invoices.paid', $invoice) }}">@csrf @method('PATCH')
                    <button type="submit" class="btn btn-secondary w-full">Mark paid</button>
                </form>
            @endif

            @can('void', $invoice)
                @if($invoice->status !== InvoiceStatus::Paid && $invoice->status !== InvoiceStatus::Void)
                    <form method="POST" action="{{ route('staff-portal.invoices.void', $invoice) }}">@csrf @method('PATCH')
                        <button type="submit" class="btn btn-outline w-full text-accent-red">Void</button>
                    </form>
                @endif
            @endcan
        </div>
    </div>
</div>
@endsection
