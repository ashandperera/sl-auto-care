<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use App\Support\PhoneNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Staff account management for super-admins (spec §27). Create and manage
 * cashier/admin/super_admin accounts from the panel — the UI counterpart to the
 * staff:create command. Guards against self-lockout (a super-admin cannot
 * demote or deactivate their own account). Customers are out of scope here.
 */
class UserManagementController extends Controller
{
    /** Roles manageable from this screen, in privilege order. */
    private const STAFF_ROLES = [UserRole::Cashier, UserRole::Admin, UserRole::SuperAdmin];

    public function index(): View
    {
        return view('staff-portal.users.index', [
            'metaTitle' => 'Staff accounts',
            'users' => User::whereIn('role', array_map(fn ($r) => $r->value, self::STAFF_ROLES))
                ->orderBy('name')->paginate(20),
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function create(): View
    {
        return view('staff-portal.users.form', [
            'metaTitle' => 'New staff account',
            'user' => new User(['role' => UserRole::Cashier, 'is_active' => true]),
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function store(Request $request, AuditLogger $audit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:32'],
            'role' => ['required', Rule::in($this->roleValues())],
            'password' => ['required', 'confirmed', Password::min(12)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_display' => ($validated['phone'] ?? null) ?: null,
            'phone_normalised' => ! empty($validated['phone']) ? PhoneNumber::normalise($validated['phone']) : null,
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $audit->record('staff.create', $request->user(), ['email' => $user->email, 'role' => $user->role->value], User::class, $user->id);

        return redirect()->route('staff-portal.users.index')->with('status', "Created {$user->role->label()} account for {$user->name}.");
    }

    public function edit(User $user): View
    {
        abort_unless($user->isStaff(), 404);

        return view('staff-portal.users.form', [
            'metaTitle' => 'Edit staff account',
            'user' => $user,
            'roles' => self::STAFF_ROLES,
        ]);
    }

    public function update(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        abort_unless($user->isStaff(), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:32'],
            'role' => ['required', Rule::in($this->roleValues())],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'confirmed', Password::min(12)],
        ]);

        $isSelf = $request->user()->id === $user->id;
        $active = $request->boolean('is_active');

        // Self-lockout guards: you cannot demote yourself out of super_admin or
        // deactivate your own account.
        if ($isSelf && ($validated['role'] !== UserRole::SuperAdmin->value || ! $active)) {
            return back()->withInput()->with('error', 'You cannot change your own role or deactivate your own account.');
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_display' => ($validated['phone'] ?? null) ?: null,
            'phone_normalised' => ! empty($validated['phone']) ? PhoneNumber::normalise($validated['phone']) : null,
            'role' => $validated['role'],
            'is_active' => $isSelf ? true : $active,
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $audit->record('staff.update', $request->user(), ['email' => $user->email, 'role' => $user->role->value, 'active' => $user->is_active], User::class, $user->id);

        return redirect()->route('staff-portal.users.index')->with('status', "Updated {$user->name}.");
    }

    public function destroy(Request $request, User $user, AuditLogger $audit): RedirectResponse
    {
        abort_unless($user->isStaff(), 404);

        if ($request->user()->id === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $audit->record('staff.delete', $request->user(), ['email' => $user->email], User::class, $user->id);
        $user->delete();

        return redirect()->route('staff-portal.users.index')->with('status', 'Account removed.');
    }

    /** @return array<int, string> */
    private function roleValues(): array
    {
        return array_map(fn (UserRole $r) => $r->value, self::STAFF_ROLES);
    }
}
