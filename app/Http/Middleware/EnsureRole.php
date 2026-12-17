<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'You do not have access to this area.');
        }

        // super_admin automatically satisfies any check that includes 'admin',
        // since it is a superset of admin's permissions.
        $effectiveRoles = $user->role === 'super_admin' && in_array('admin', $roles)
            ? array_merge($roles, ['super_admin'])
            : $roles;

        if (!in_array($user->role, $effectiveRoles)) {
            abort(403, 'You do not have access to this area.');
        }

        return $next($request);
    }
}