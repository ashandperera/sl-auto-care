@extends('layouts.staff-portal')

@section('content')
@php($isNew = ! $user->exists)
<a href="{{ route('staff-portal.users.index') }}" class="text-sm text-slate-500 hover:text-[var(--nav)]">&larr; Staff accounts</a>

@if($errors->any())
    <div role="alert" class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        <ul class="list-disc list-inside space-y-0.5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST"
      action="{{ $isNew ? route('staff-portal.users.store') : route('staff-portal.users.update', $user) }}"
      class="mt-5 max-w-2xl panel p-6 space-y-5">
    @csrf
    @unless($isNew)@method('PATCH')@endunless

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="name" class="block text-sm">Full name</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $user->name) }}" class="mt-1">
        </div>
        <div>
            <label for="email" class="block text-sm">Email</label>
            <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="mt-1">
        </div>
        <div>
            <label for="phone" class="block text-sm">Phone <span class="text-slate-400">(optional)</span></label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone_display) }}" class="mt-1" placeholder="07X XXX XXXX">
        </div>
        <div>
            <label for="role" class="block text-sm">Role</label>
            <select id="role" name="role" class="mt-1">
                @foreach($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', $user->role?->value) === $role->value)>{{ $role->label() }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @unless($isNew)
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="rounded border-slate-300 text-[var(--gold)] focus:ring-[var(--gold)]">
            Account is active (can sign in)
        </label>
    @endunless

    <div class="grid sm:grid-cols-2 gap-4 border-t border-[var(--line)] pt-5">
        <div>
            <label for="password" class="block text-sm">{{ $isNew ? 'Password' : 'New password' }} <span class="text-slate-400">{{ $isNew ? '(min 12 chars)' : '(leave blank to keep)' }}</span></label>
            <input id="password" name="password" type="password" autocomplete="new-password" class="mt-1" @if($isNew) required @endif>
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="mt-1">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="ax-btn ax-btn-primary">{{ $isNew ? 'Create account' : 'Save changes' }}</button>
        <a href="{{ route('staff-portal.users.index') }}" class="ax-btn ax-btn-ghost">Cancel</a>
    </div>
</form>
@endsection
