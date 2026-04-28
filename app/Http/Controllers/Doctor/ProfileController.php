<?php

namespace App\Http\Controllers\Doctor;
use App\Http\Controllers\Controller;
use App\Http\Requests\DoctorProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
 use App\Models\ProfilePhoto;
use Illuminate\Support\Facades\Storage;
use App\Models\File;
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('doctor.profile.edit', [
            'user' => $request->user('doctor'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(DoctorProfileUpdateRequest $request): RedirectResponse
{
    $doctor = $request->user('doctor');

    // Update basic fields except the image
    $doctor->fill($request->except('profile_photo'));

    // Reset email verification if email changed
    if ($doctor->isDirty('email')) {
        $doctor->email_verified_at = null;
    }

    $doctor->save();

  if ($request->hasFile('profile_photo')) {
    $file = $request->file('profile_photo');
    $path = $file->store('profile_photos', 'public');
    if ($doctor->profilePhoto) {
        Storage::disk('public')->delete($doctor->profilePhoto->filepath);
        $doctor->profilePhoto->delete();
    }

    // Save new photo using File model
    $doctor->profilePhoto()->create([
        'filename' => $file->getClientOriginalName(),
        'filepath' => $path,
        'is_main' => true,
    ]);
}


    return Redirect::route('doctor.profile.edit')->with('status', 'profile-updated');
}

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // $request->validateWithBag('userDeletion', [
        //     'password' => ['required', 'current_password:doctor'],
        // ]);

        $user = $request->user('doctor');

        Auth::guard('doctor')->logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/doctor/login');
    }
}
