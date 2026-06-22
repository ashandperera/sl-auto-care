@extends('layouts.staff-portal')

@section('content')
<div class="mx-auto max-w-md mt-8">
    <div class="bg-white border rounded-lg p-8">
        <h1 class="text-2xl font-bold text-navy">Staff sign in</h1>
        <p class="mt-1 text-sm text-charcoal/60">Authorised staff only.</p>

        @if($errors->any())
            <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('staff-portal.login.attempt') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" required autocomplete="username"
                       class="mt-1 w-full rounded border-gray-300" value="{{ old('email') }}">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="mt-1 w-full rounded border-gray-300">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-gold focus:ring-gold">
                Keep me signed in on this device
            </label>
            <button type="submit" class="btn btn-primary w-full">Sign in</button>
        </form>
    </div>
</div>
@endsection
