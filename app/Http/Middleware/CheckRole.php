<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return Inertia::render('Errors/Error', [
                'status' => 403,
                'title' => 'Access Denied',
                'message' => 'Please log in to access this resource.',
                'dashboardUrl' => route('login'),
            ])->toResponse($request)->setStatusCode(403);
        }

        // CEO has unrestricted access to all modules
        if ($user->role === 'CEO') {
            return $next($request);
        }

        if (empty($roles)) {
            return $next($request);
        }

        $allowedRoles = array_map('strtoupper', $roles);

        if (in_array($user->position, ['secretary', 'general_manager'])) {
            if (in_array($user->role, $allowedRoles)) {
                return $next($request);
            }
        }

        if (in_array($user->role, $allowedRoles)) {
            return $next($request);
        }

        // ✅ 403 - Access Denied using Error component
        return Inertia::render('Errors/Error', [
            'status' => 403,
            'title' => 'Access Denied',
            'message' => 'You do not have permission to access this resource.',
            'dashboardUrl' => $user->dashboard_path ?? route('hrm.dashboard'),
        ])->toResponse($request)->setStatusCode(403);
    }
}