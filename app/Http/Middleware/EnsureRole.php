<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $sessionUser = session('smartedu_user');
        $sessionRole = is_array($sessionUser)
            ? strtolower((string) ($sessionUser['role'] ?? ''))
            : null;
        $authUser = $request->user();
        $authRole = $authUser?->role;

        $role = $sessionRole ?: ($authRole instanceof \BackedEnum ? $authRole->value : strtolower((string) $authRole));
        $allowedRoles = array_map(fn (string $allowed) => strtolower(str_replace(' ', '-', $allowed)), $roles);

        abort_if($role === '' || ($allowedRoles !== [] && ! in_array($role, $allowedRoles, true)), 403);

        return $next($request);
    }
}
