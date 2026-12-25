<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Models\AuditLog;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $query = User::query();

        // Search by name, username or email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if (in_array($request->role, ['investigator', 'administrator'], true)) {
            $query->where('role', $request->role);
        }

        // Filter by account status
        if (in_array($request->status, ['active', 'inactive'], true)) {
            $query->where('account_status', $request->status);
        }

        $investigators = $query->latest()->paginate(5)->withQueryString();

        return view('users.index', compact('investigators'));
    }

    // Display Create User form
    public function create(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('users.create');
    }

    // Save new investigator account
    // Save new investigator account
    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:administrator,investigator'],
        ]);

        // Create user account
        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'account_status' => 'active',
        ]);

        // Record audit activity
        AuditLog::create([
            'action_type' => 'Create User',
            'action_desc' => auth()->user()->name . ' created a new ' .
                $user->role . ' account for ' . $user->name . '.',
            'module' => 'User Management',
            'ip_address' => $request->ip(),
            'action_status' => 'Success',
            'created_at' => now(),
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Investigator account created successfully.');
    }


    // Display Edit User form
    public function edit(User $user): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('users.edit', compact('user'));
    }

    // Update user account
    // Update user account
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'max:50',
                'unique:users,username,' . $user->id,
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],

            'role' => [
                'required',
                'in:administrator,investigator',
            ],
        ]);

        // Capture previous user details
        $previousValues = [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
        ];

        // Update user account
        $user->update($validated);

        // Record audit activity
        AuditLog::create([
            'action_type' => 'Update User',
            'action_desc' => auth()->user()->name . ' updated the account of ' . $user->name . '.',
            'module' => 'User Management',
            'previous_value' => json_encode($previousValues),
            'new_value' => json_encode($validated),
            'ip_address' => $request->ip(),
            'action_status' => 'Success',
            'created_at' => now(),
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('users.index')
            ->with('success', 'User account updated successfully.');
    }


    // Activate or deactivate user account
    // Activate or deactivate user account
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        // Prevent changing your own account status
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'You cannot change your own account status.');
        }

        // Prevent deactivating the last active administrator
        if (
            $user->role === 'administrator' &&
            $user->account_status === 'active'
        ) {
            $activeAdministrators = User::where('role', 'administrator')
                ->where('account_status', 'active')
                ->count();

            if ($activeAdministrators <= 1) {
                return redirect()
                    ->route('users.index')
                    ->with('error', 'The last active administrator cannot be deactivated.');
            }
        }

        // Capture previous status
        $previousStatus = $user->account_status;

        // Change account status
        $newStatus = $previousStatus === 'active'
            ? 'inactive'
            : 'active';

        $user->update([
            'account_status' => $newStatus,
        ]);

        // Record audit activity
        $action = $newStatus === 'active' ? 'Activate User' : 'Deactivate User';

        AuditLog::create([
            'action_type' => $action,
            'action_desc' => auth()->user()->name . ' ' .
                ($newStatus === 'active' ? 'activated' : 'deactivated') .
                ' the account of ' . $user->name . '.',
            'module' => 'User Management',
            'previous_value' => json_encode([
                'account_status' => $previousStatus,
            ]),
            'new_value' => json_encode([
                'account_status' => $newStatus,
            ]),
            'ip_address' => $request->ip(),
            'action_status' => 'Success',
            'created_at' => now(),
            'user_id' => auth()->id(),
        ]);

        $message = $newStatus === 'active'
            ? 'User account activated successfully.'
            : 'User account deactivated successfully.';

        return redirect()
            ->route('users.index')
            ->with('success', $message);
    }
}
