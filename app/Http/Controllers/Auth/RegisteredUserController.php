<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\GpDetail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {


        try {

$validated = $request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => [
        'required',
        'string',
        'lowercase',
        'email:rfc,dns',
        'max:255',
        'unique:users',
        'regex:/^[\w\.\-]+@([\w\-]+\.)+[a-zA-Z]{2,}$/',
    ],
    'password' => [
        'required',
        'confirmed',
        Password::min(8)
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols(),
    ],
    'phone' => ['nullable', 'string', 'max:20'],
    'referral_code' => ['nullable', 'string', 'max:50'],
    'email_offers' => ['boolean'],
    'text_offers' => ['boolean'],
    'gp_location_id' => ['required', 'exists:gp_locations,id'],
]);



            // Check if user already exists
            $existingUser = User::where('email', $validated['email'])->first();
            if ($existingUser) {
                return back()->withErrors(['email' => 'This email is already registered. Please login instead.'])->withInput();
            }
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'is_active' => 1,
                'is_eligible' => 0,
                'has_completed_survey' => 0,
                'has_paid' => 0,
            ]);

            // Save GP details
            if (!empty($validated['gp_location_id'])) {
                GpDetail::create([
                    'user_id' => $user->id,
                    'gp_location_id' => $validated['gp_location_id'],
                ]);
            }

       event(new Registered($user));
Auth::guard('web')->login($user);
$request->session()->regenerate();


            // Store user info in session
            session([
                'user_registered' => true,
                'user_name' => $user->name,
                'consultation_step' => 'consultation_verification'
            ]);

             // Check if this is a consultation registration
            if ($request->input('my_bmi') === 'my_bmi') {
                return redirect()->route('consultation.bmi')->with('success', 'Account created successfully! Please complete identity verification.');
            }

            // For new users, check if they need to complete consultation
            if ($this->needsConsultation($user)) {
                return redirect()->route('consultation.verification')->with('success', 'Welcome! Please complete your consultation to get started.');
            }

            // If user has completed consultation, go to dashboard
            return redirect()->route('dashboard')->with('success', 'Account created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage(), [
                'email' => $request->email,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withErrors(['email' => 'Registration failed. Please try again.'])->withInput();
        }
    }

    /**
     * Check if user needs to complete consultation
     */
    private function needsConsultation($user)
    {
        // Check if user has completed all required steps
        return !$user->id_front ||
               !$user->id_back ||
               !$user->front_body_photo ||
               !$user->side_body_photo ||
               !$user->bmi ||
               !$user->has_completed_survey;
    }
}
