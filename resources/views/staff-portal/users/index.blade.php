@extends('layouts.staff-portal')

@section('content')
<div class="flex items-center justify-between">
    <p class="text-sm text-slate-500">Create and manage cashier, admin and super-admin accounts.</p>
    <a href="{{ route('staff-portal.users.create') }}" class="ax-btn ax-btn-primary">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        New staff account
    </a>
</div>

<div class="mt-5 panel overflow-hidden">
    <table>
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last sign-in</th><th></th></tr></thead>
        <tbody>
            @forelse($users as $u)
                <tr>
                    <td class="font-medium text-[var(--nav)]">{{ $u->name }}</td>
                    <td class="text-slate-600">{{ $u->email }}</td>
                    <td>
                        <span class="ax-badge {{ $u->role->value === 'super_admin' ? 'bg-violet-100 text-violet-800' : ($u->role->value === 'admin' ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-700') }}">{{ $u->role->label() }}</span>
                    </td>
                    <td>
                        <span class="ax-badge {{ $u->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td class="text-slate-500">{{ $u->last_login_at?->diffForHumans() ?? '—' }}</td>
                    <td class="text-right whitespace-nowrap">
                        <a href="{{ route('staff-portal.users.edit', $u) }}" class="ax-btn ax-btn-ghost ax-btn-sm">Edit</a>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('staff-portal.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Remove {{ $u->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="ax-btn ax-btn-danger ax-btn-sm">Remove</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">No staff accounts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-5">{{ $users->links() }}</div>
@endsection
