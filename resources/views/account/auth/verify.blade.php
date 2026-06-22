@extends('layouts.account')

@section('content')
<div class="mx-auto max-w-md mt-8">
    <div class="bg-white border rounded-lg p-8">
        <h1 class="text-2xl font-bold text-navy">Enter your code</h1>
        <p class="mt-1 text-sm text-charcoal/60">Sent to <strong>{{ $email }}</strong>. It expires in {{ \App\Services\Otp\OtpService::TTL_MINUTES }} minutes.</p>

        @if($errors->any())
            <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('account.verify.attempt') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="code" class="block text-sm font-medium">6-digit code</label>
                <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                       maxlength="6" required class="mt-1 w-full rounded border-gray-300 tracking-[0.4em] text-center text-xl font-numeric">
            </div>
            <button type="submit" class="btn btn-primary w-full">Verify &amp; sign in</button>
        </form>

        <form method="POST" action="{{ route('account.login.request') }}" class="mt-4">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <button type="submit" class="text-sm text-navy underline">Resend code</button>
        </form>
    </div>
</div>
@endsection
