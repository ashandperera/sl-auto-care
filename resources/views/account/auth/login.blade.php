@extends('layouts.account')

@section('content')
<div class="mx-auto max-w-md mt-8">
    <div class="bg-white border rounded-lg p-8">
        <h1 class="text-2xl font-bold text-navy">Sign in</h1>
        <p class="mt-1 text-sm text-charcoal/60">We'll email you a 6-digit code — no password needed.</p>

        @if($errors->any())
            <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('account.login.request') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required autocomplete="email"
                       class="mt-1 w-full rounded border-gray-300" value="{{ old('email') }}">
            </div>
            <button type="submit" class="btn btn-primary w-full">Email me a code</button>
        </form>
    </div>
</div>
@endsection
