<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\View\View;

class ManagementController extends Controller
{
    public function create(string $type): View
    {
        abort_unless(in_array($type, ['role-permissions', 'user-roles']), 404);

        return view('beheer.create', [
            'type' => $type,
            'roles' => Role::where('guard_name', 'web')->get(),
            'permissions' => Permission::where('guard_name', 'web')->get(),
            'users' => User::all(),
        ]);
    }

    public function rolePermissions(): View
    {
        $items = Role::where('guard_name', 'web')->with('permissions')->get()
            ->flatMap(fn ($role) => $role->permissions->map(fn ($permission) => ['role' => $role, 'permission' => $permission]));

        return view('beheer.index', ['type' => 'role-permissions', 'items' => $items]);
    }

    public function userRoles(): View
    {
        $items = User::with('roles')->get()
            ->flatMap(fn ($user) => $user->roles->map(fn ($role) => ['user' => $user, 'role' => $role]));

        return view('beheer.index', ['type' => 'user-roles', 'items' => $items]);
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        if ($type === 'role-permissions') {
            $data = $request->validate(['role_id' => ['required', 'exists:roles,id'], 'permission_id' => ['required', 'exists:permissions,id']]);
            Role::findOrFail($data['role_id'])->givePermissionTo(Permission::findOrFail($data['permission_id']));
        } elseif ($type === 'user-roles') {
            $data = $request->validate(['user_id' => ['required', 'exists:users,id'], 'role_id' => ['required', 'exists:roles,id']]);
            User::findOrFail($data['user_id'])->assignRole(Role::findOrFail($data['role_id']));
        } else {
            abort(404);
        }

        return redirect()->route($type === 'role-permissions' ? 'beheer.role-permissions' : 'beheer.user-roles')->with('success', 'Opgeslagen.');
    }

    public function destroy(Request $request, string $type): RedirectResponse
    {
        if ($type === 'role-permissions') {
            Role::findOrFail($request->input('role_id'))->revokePermissionTo(Permission::findOrFail($request->input('permission_id')));
        } elseif ($type === 'user-roles') {
            User::findOrFail($request->input('user_id'))->removeRole(Role::findOrFail($request->input('role_id')));
        } else {
            abort(404);
        }

        return back()->with('success', 'Verwijderd.');
    }
}
