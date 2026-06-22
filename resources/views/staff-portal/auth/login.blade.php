@extends('layouts.staff-auth')

@section('content')
<h1 class="text-2xl font-bold text-[#0b1736]">Staff sign in</h1>
<p class="mt-1 text-sm text-slate-500">Sign in to the workshop dashboard.</p>

@if($errors->any())
    <div role="alert" class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<form method="POST" action="{{ route('staff-portal.login.attempt') }}" class="mt-6 space-y-4">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
        <input id="email" name="email" type="email" required autocomplete="username" class="mt-1" value="{{ old('email') }}">
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1">
    </div>
    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#d4a017] focus:ring-[#d4a017]">
        Keep me signed in on this device
    </label>
    <button type="submit" class="w-full rounded-lg bg-[#d4a017] px-4 py-2.5 font-semibold text-[#1a1100] transition hover:shadow-lg hover:shadow-amber-500/30 cursor-pointer">
        Sign in
    </button>
</form>
@endsection
