@extends('layouts.account')

@section('content')
<h1 class="text-2xl font-bold text-navy">My profile</h1>

<div class="mt-6 max-w-lg bg-white border rounded-lg p-6">
    @if($errors->any())
        <div role="alert" class="mb-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('account.profile.update') }}" class="space-y-4">
        @csrf @method('PATCH')
        <div>
            <label for="name" class="block text-sm font-medium">Full name</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded border-gray-300">
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium">Mobile phone</label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone_display) }}" placeholder="07X XXX XXXX" class="mt-1 w-full rounded border-gray-300">
        </div>
        <div>
            <label class="block text-sm font-medium">Email</label>
            <input type="email" value="{{ $user->email }}" disabled class="mt-1 w-full rounded border-gray-200 bg-neutral-light text-charcoal/60">
            <p class="mt-1 text-xs text-charcoal/50">Your email is your sign-in identity and can't be changed here.</p>
        </div>
        <button type="submit" class="btn btn-primary">Save changes</button>
    </form>
</div>
@endsection
