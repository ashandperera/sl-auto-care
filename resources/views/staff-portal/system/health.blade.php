@extends('layouts.staff-portal')

@section('content')
<h1 class="text-2xl font-bold text-navy">System health</h1>

<div class="mt-6 grid gap-3 sm:grid-cols-2">
    @foreach($checks as $check)
        <div class="flex items-center justify-between rounded-lg border bg-white p-4">
            <span class="font-medium text-navy">{{ $check['label'] }}</span>
            <span class="inline-flex items-center gap-2 text-sm">
                <span class="inline-block w-2.5 h-2.5 rounded-full {{ $check['ok'] ? 'bg-green-500' : 'bg-accent-red' }}"></span>
                {{ $check['detail'] }}
            </span>
        </div>
    @endforeach
</div>

<div class="mt-6 bg-white border rounded-lg p-6">
    <h2 class="font-semibold text-navy">Runtime</h2>
    <dl class="mt-3 grid gap-x-6 gap-y-2 sm:grid-cols-2 text-sm">
        @foreach($info as $label => $value)
            <div class="flex justify-between border-b border-black/5 py-1">
                <dt class="text-charcoal/60">{{ $label }}</dt>
                <dd class="font-medium text-navy text-right">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</div>
@endsection
