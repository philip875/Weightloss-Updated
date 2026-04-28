<?php

namespace App\Http\Controllers\Superadmin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    public function update(Request $request)
    {
        // Explicitly use super_admin guard when the route name matches
        if (str_contains($request->route()->getName(), 'super-admin')) {
            $guard = 'super_admin';
        } else {
            $guard = Auth::getDefaultDriver();
        }
        
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:'.$guard],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);
    
        $request->user($guard)->update([
            'password' => Hash::make($validated['password']),
        ]);
    
        return back()->with('status', 'password-updated');
    }
}