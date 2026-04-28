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

        $user = Auth::user();

        // Store user info in session
        session([
            'user_logged_in' => true,
            'user_name' => $user->name,
            'consultation_step' => $user->consultation_step ?? 'verification'
        ]);

        // Check if this is a consultation login
        if ($request->input('redirect_to') === 'consultation_verification') {
            // Redirect based on user's consultation progress
            $consultationStep = $user->consultation_step ?? 'verification';

            switch ($consultationStep) {
                case 'verification':
                    return redirect()->route('consultation.verification')->with('success', 'Welcome back! Please complete identity verification.');
                case 'bmi':
                    return redirect()->route('consultation.bmi')->with('success', 'Welcome back! Please calculate your BMI.');
                case 'questions':
                    return redirect()->route('consultation.questions')->with('success', 'Welcome back! Please complete the health questions.');
                case 'products':
                    return redirect()->route('consultation.products')->with('success', 'Welcome back! Please select your treatment.');
                case 'checkout':
                    return redirect()->route('consultation.checkout')->with('success', 'Welcome back! Please complete your order.');
                case 'complete':
                    return redirect()->route('consultation.complete')->with('success', 'Welcome back! Your consultation is complete.');
                default:
                    return redirect()->route('consultation.verification')->with('success', 'Welcome back! Please complete identity verification.');
            }
        }

        // Default redirect for non-consultation login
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
    $request->session()->regenerate();

    return redirect('/');
}
}
