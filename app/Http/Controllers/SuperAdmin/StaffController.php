<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StaffStoreRequest;
use App\Http\Requests\SuperAdmin\StaffUpdateRequest;
use App\Models\SuperAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Manage back-office staff (super_admins table) and their roles.
 *
 * Only super admins with 'staff.manage' permission can reach these actions.
 * A super-admin cannot delete themselves or demote themselves away from
 * super-admin — prevents accidental lockout.
 */
class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:staff.view')->only(['index', 'show']);
        $this->middleware('can:staff.manage')->only(['create', 'store', 'edit', 'update', 'destroy', 'toggleStatus']);
    }

    public function index(Request $request)
    {
        $query = SuperAdmin::query()->with('roles')->orderBy('name');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', fn ($q) => $q->where('name', $request->role));
        }

        $staff = $query->paginate(20)->withQueryString();
        $roles = Role::where('guard_name', 'super_admin')->pluck('name');

        return view('superadmin.staff.index', compact('staff', 'roles'));
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'super_admin')->get();
        return view('superadmin.staff.create', compact('roles'));
    }

    public function store(StaffStoreRequest $request)
    {
        $data = $request->validated();

        $staff = SuperAdmin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'phone_number' => $data['phone_number'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $staff->syncRoles([$data['role']]);

        return redirect()
            ->route('super-admin.staff.index')
            ->with('success', "Staff member {$staff->name} created and assigned the {$data['role']} role.");
    }

    public function edit(SuperAdmin $staff)
    {
        $roles = Role::where('guard_name', 'super_admin')->get();
        return view('superadmin.staff.edit', compact('staff', 'roles'));
    }

    public function update(StaffUpdateRequest $request, SuperAdmin $staff)
    {
        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'is_active' => $request->boolean('is_active', $staff->is_active),
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $staff->update($payload);

        // Safety: a user cannot demote themselves out of super-admin.
        if ($staff->id === $request->user('super_admin')->id && $data['role'] !== 'super-admin') {
            return back()->with('error', 'You cannot change your own role away from super-admin.');
        }

        $staff->syncRoles([$data['role']]);

        return redirect()
            ->route('super-admin.staff.index')
            ->with('success', "{$staff->name} updated.");
    }

    public function destroy(Request $request, SuperAdmin $staff)
    {
        if ($staff->id === $request->user('super_admin')->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting the last super-admin.
        if ($staff->hasRole('super-admin')) {
            $remaining = SuperAdmin::role('super-admin')->where('id', '!=', $staff->id)->count();
            if ($remaining === 0) {
                return back()->with('error', 'Cannot delete the last super-admin.');
            }
        }

        $staff->delete();
        return back()->with('success', 'Staff member deleted.');
    }

    public function toggleStatus(Request $request, SuperAdmin $staff)
    {
        if ($staff->id === $request->user('super_admin')->id) {
            return back()->with('error', 'You cannot suspend your own account.');
        }

        $staff->forceFill(['is_active' => !$staff->is_active])->save();

        return back()->with('success',
            "{$staff->name} " . ($staff->is_active ? 'activated' : 'suspended') . '.');
    }
}
