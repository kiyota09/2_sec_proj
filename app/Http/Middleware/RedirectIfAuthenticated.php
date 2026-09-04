<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // ✅ Redirect B2B Clients to their portal
                if ($guard === 'client') {
                    return redirect()->route('client.dashboard');
                }

                // ✅ Redirect Applicants to their dashboard
                if ($guard === 'applicant') {
                    return redirect()->route('applicant.dashboard');
                }

                // ✅ Redirect Employees (web guard) to their dashboard
                if ($guard === 'web') {
                    $user = Auth::guard($guard)->user();
                    if ($user && method_exists($user, 'dashboard_path')) {
                        return redirect($user->dashboard_path());
                    }
                    return redirect('/dashboard');
                }

                // Generic fallback
                $user = Auth::guard($guard)->user();
                if ($user && method_exists($user, 'dashboard_path')) {
                    return redirect($user->dashboard_path());
                }

                return redirect('/dashboard');
            }
        }

        return $next($request);
    }
}