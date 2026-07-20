<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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

        $user = $request->user();

        // I-check kung Admin ba ang ni-login
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard')); 
            // Pwede nimo ilisan ang 'admin.dashboard' kung unsay pangalan sa imong admin route
        }

        // I-check kung Staff ba ang ni-login
        if ($user->isStaff()) {
            return redirect()->intended(route('staff.dashboard'));
            // Pwede nimo ilisan kung unsay route sa staff/regular user
        }

        // Fallback redirect kung wala sa duha (Default Dashboard)
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
