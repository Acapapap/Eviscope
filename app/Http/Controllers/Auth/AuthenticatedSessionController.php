<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\AuditLog;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Redirect users according to their roles
        if (auth()->user()->isAdmin()) {
            return redirect()->route('dashboard');
        }

        if (auth()->user()->isInvestigator()) {
            return redirect()->route('investigator.dashboard');
        }

        abort(403);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Get the authenticated user before logging out
        $user = Auth::guard('web')->user();

        // Record logout activity
        if ($user) {
            AuditLog::create([
                'action_type' => 'Logout',
                'action_desc' => $user->name . ' logged out of EviScope.',
                'module' => 'Authentication',
                'ip_address' => $request->ip(),
                'action_status' => 'Success',
                'created_at' => now(),
                'user_id' => $user->id,
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
