<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:roles.manage');
    }

    public function index()
    {
        $roles = Role::where('guard_name', 'super_admin')
            ->with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $permissions = Permission::where('guard_name', 'super_admin')
            ->orderBy('name')
            ->get()
            ->groupBy(fn ($p) => explode('.', $p->name)[0]);

        return view('superadmin.roles.index', compact('roles', 'permissions'));
    }

    public function edit(Role $role)
    {
        abort_if($role->guard_name !== 'super_admin', 404);

        $permissions = Permission::where('guard_name', 'super_admin')
            ->orderBy('name')
            ->get()
            ->groupBy(fn ($p) => explode('.', $p->name)[0]);

        return view('superadmin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        abort_if($role->guard_name !== 'super_admin', 404);

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:64', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'super_admin')
                    ->ignore($role->id),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string', Rule::exists('permissions', 'name')
                ->where('guard_name', 'super_admin')],
        ]);

        // super-admin role cannot have permissions removed — it's the
        // master role and should always be full access.
        if ($role->name === 'super-admin') {
            $all = Permission::where('guard_name', 'super_admin')->pluck('name');
            $role->syncPermissions($all);
            return back()->with('info', 'The super-admin role always has all permissions.');
        }

        $role->update(['name' => $data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()
            ->route('super-admin.roles.index')
            ->with('success', "Role {$role->name} updated.");
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:64', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('roles', 'name')->where('guard_name', 'super_admin'),
            ],
            'permissions' => ['array'],
            'permissions.*' => ['string'],
        ]);

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'super_admin',
        ]);
        $role->syncPermissions($data['permissions'] ?? []);

        return redirect()
            ->route('super-admin.roles.index')
            ->with('success', "Role {$role->name} created.");
    }

    public function destroy(Role $role)
    {
        abort_if($role->guard_name !== 'super_admin', 404);

        if (in_array($role->name, ['super-admin', 'admin'], true)) {
            return back()->with('error', "Role {$role->name} cannot be deleted.");
        }

        if ($role->users()->exists()) {
            return back()->with('error', "Role {$role->name} is assigned to users — remove them first.");
        }

        $role->delete();
        return back()->with('success', "Role deleted.");
    }
}
