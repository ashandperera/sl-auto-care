@extends('layouts.staff-portal')

@section('content')
<h1 class="text-2xl font-bold text-navy">Business settings</h1>
<p class="mt-1 text-sm text-charcoal/60">Owner-managed values used across the public site and booking flow.</p>

<form method="POST" action="{{ route('staff-portal.settings.update') }}" class="mt-6 space-y-8">
    @csrf @method('PATCH')

    @foreach($groups as $group => $definitions)
        <section class="bg-white border rounded-lg p-6">
            <h2 class="font-semibold text-navy capitalize">{{ $group }}</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                @foreach($definitions as $key => $def)
                    <div class="{{ $def['type'] === 'text' ? 'sm:col-span-2' : '' }}">
                        <label for="{{ $key }}" class="block text-sm font-medium">{{ $def['label'] }}</label>
                        @php($value = $values[$key])
                        @if($def['type'] === 'text')
                            <textarea id="{{ $key }}" name="settings[{{ $key }}]" rows="3"
                                      class="mt-1 w-full rounded border-gray-300 text-sm">{{ $value }}</textarea>
                        @elseif($def['type'] === 'bool')
                            <label class="mt-1 flex items-center gap-2 text-sm">
                                <input type="checkbox" name="settings[{{ $key }}]" value="1" @checked($value)
                                       class="rounded border-gray-300 text-gold focus:ring-gold"> Enabled
                            </label>
                        @else
                            <input id="{{ $key }}" name="settings[{{ $key }}]"
                                   type="{{ in_array($def['type'], ['email','url']) ? $def['type'] : 'text' }}"
                                   value="{{ $value }}" class="mt-1 w-full rounded border-gray-300 text-sm">
                        @endif
                        <span class="block text-xs text-charcoal/40">{{ $key }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    <button type="submit" class="btn btn-primary">Save settings</button>
</form>
@endsection
