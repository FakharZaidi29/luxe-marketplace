<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $actor = $request->user();

        // Only a super_admin can promote someone to admin/super_admin,
        // demote an existing admin/super_admin, or edit another admin's role.
        $allowedRoles = $actor->isSuperAdmin()
            ? ['super_admin', 'admin', 'seller', 'buyer']
            : ['seller', 'buyer'];

        if (!$actor->isSuperAdmin() && $user->isAdmin()) {
            abort(403, 'Only a super admin can change an admin\'s role.');
        }

        $request->validate(['role' => 'required|in:' . implode(',', $allowedRoles)]);

        $user->update(['role' => $request->role]);
        return back()->with('success', 'Role updated for '.$user->name);
    }
}