<?php

namespace App\Http\Controllers\Dispensary\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\DispensaryLoginRequest;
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
        return view('dispensaries.auth.login');
    }
    /**
     * Handle an incoming authentication request.
     */
    public function store(DispensaryLoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        return redirect()->intended(route('dispensary.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('dispensary')->logout();

        $request->session()->regenerateToken();

        return redirect()->route('dispensary.login');
    }
}
