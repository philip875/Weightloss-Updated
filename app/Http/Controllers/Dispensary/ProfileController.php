<?php
namespace App\Http\Controllers\Dispensary;
use App\Http\Controllers\Controller;
use App\Http\Requests\DispensaryProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
         return view('dispensaries.profile.edit', [
            'user' => $request->user(),
        ]);
    }
    
    /**
     * Update the user's profile information.
     */
    public function update(DispensaryProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user('dispensary');
        
        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filepath = $file->storeAs('dispensary_photos', $filename, 'public'); // Store in storage/app/public/dispensary_photos
            
            // Delete Old Photo (If Exists)
            if ($user->profilePhoto) {
                Storage::disk('public')->delete($user->profilePhoto->filepath);
                $user->profilePhoto->delete();
            }
            
            // Store in File Model
            $user->profilePhoto()->create([
                'filename' => $filename,
                'filepath' => $filepath,
                'filetype' => $file->getClientMimeType(),
                'filesize' => $file->getSize(),
                'is_main' => true,
            ]);
        }
        
        // Get validated data and remove profile_photo field before filling the model
        $validatedData = $request->validated();
        if (isset($validatedData['profile_photo'])) {
            unset($validatedData['profile_photo']);
        }
        
        // Update other profile fields
        $user->fill($validatedData);
        
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        
        $user->save();
        
        return Redirect::route('dispensary.profile.edit')->with('status', 'profile-updated');
    }
    
    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);
        
        $user = $request->user();
        Auth::guard('dispensary')->logout();
        $user->delete();
        $request->session()->regenerateToken();
        
        return Redirect::to('/dispensary/login');
    }
}