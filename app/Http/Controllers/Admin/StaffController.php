<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Lets a super_admin grant/restrict granular permissions for plain "admin"
 * (staff) accounts. super_admin accounts themselves always have full access
 * and are not listed here. Only reachable by super_admin — see routes/web.php.
 */
class StaffController extends Controller
{
    public function index(Request $request): View
    {
        if (!$request->user()->isSuperAdmin()) {
            abort(403, 'Only a super admin can manage staff permissions.');
        }

        $staff = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.staff.index', [
            'staff' => $staff,
            'permissionOptions' => User::PERMISSIONS,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (!$request->user()->isSuperAdmin()) {
            abort(403, 'Only a super admin can manage staff permissions.');
        }

        if ($user->role !== 'admin') {
            abort(404);
        }

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'in:'.implode(',', array_keys(User::PERMISSIONS))],
        ]);

        // Checkbox form always submits the field (even if empty), so an
        // explicit save here always produces a concrete array — from this
        // point on the account is restricted to exactly what's checked.
        $user->forceFill([
            'permissions' => $validated['permissions'] ?? [],
        ])->save();

        return back()->with('success', 'Permissions updated for '.$user->name.'.');
    }
}
