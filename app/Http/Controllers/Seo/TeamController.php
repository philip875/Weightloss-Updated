<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Models\Seo\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TeamController extends Controller
{

    /**
     * Display a listing of team members.
     */
    public function index()
    {
        $teamMembers = Seo::with('permissions')
            ->where('id', '!=', auth('seo')->id()) // Exclude current user
            ->paginate(10);

        $stats = [
            'total' => Seo::count(),
            'active' => Seo::whereNotNull('email_verified_at')->count(),
            'inactive' => Seo::whereNull('email_verified_at')->count(),
            'permissions' => Permission::where('guard_name', 'seo')->count()
        ];

        return view('seo.team.index', compact('teamMembers', 'stats'));
    }

    /**
     * Show the form for creating a new team member.
     */
    public function create()
    {
        $permissions = Permission::where('guard_name', 'seo')->get();

        return view('seo.team.create', compact('permissions'));
    }
    /**
     * Store a newly created team member.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:seos,email',
            'password' => 'required|string|min:8|confirmed',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,name'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Create the team member
            $teamMember = Seo::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(), // Auto-verify team members
            ]);

            // Assign only the selected permissions (no roles)
            $teamMember->givePermissionTo($request->permissions);

            return redirect()->route('seo.team.index')
                ->with('success', 'Team member created successfully with ' . count($request->permissions) . ' permissions!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating team member: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing a team member.
     */
    public function edit(Seo $member)
    {
        $permissions = Permission::where('guard_name', 'seo')->get();
        $memberPermissions = $member->permissions->pluck('name')->toArray();

        return view('seo.team.edit', compact('member', 'permissions', 'memberPermissions'));
    }

    /**
     * Update the specified team member.
     */
    public function update(Request $request, Seo $member)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:seos,email,' . $member->id,
            'password' => 'nullable|string|min:8|confirmed',
            'permissions' => 'required|array|min:1',
            'permissions.*' => 'exists:permissions,name'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Update basic info
            $member->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Update password if provided
            if ($request->filled('password')) {
                $member->update([
                    'password' => Hash::make($request->password)
                ]);
            }

            // Sync permissions (remove all existing and add new ones)
            $member->syncPermissions($request->permissions);

            return redirect()->route('seo.team.index')
                ->with('success', 'Team member updated successfully with ' . count($request->permissions) . ' permissions!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating team member: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified team member.
     */
    public function destroy(Seo $member)
    {
        try {
            // Prevent deleting own account
            if ($member->id === auth('seo')->id()) {
                return redirect()->back()
                    ->with('error', 'You cannot delete your own account!');
            }

            $member->delete();

            return redirect()->route('seo.team.index')
                ->with('success', 'Team member deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting team member: ' . $e->getMessage());
        }
    }

    /**
     * Toggle team member status via AJAX
     */
    public function toggleStatus(Request $request, Seo $member)
    {
        try {
            $status = $request->input('status') === 'active' ? now() : null;
            $member->update(['email_verified_at' => $status]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
