<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * Gate a route behind one of the keys in User::PERMISSIONS, e.g.
     * ->middleware('permission:manage_coupons'). super_admin always passes,
     * and a plain admin with permissions still null (legacy/default) also
     * passes — restriction only applies once a super_admin has explicitly
     * saved a permission set for that staff account.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user || !$user->hasPermission($permission)) {
            abort(403, 'You do not have permission to access this section.');
        }

        return $next($request);
    }
}
