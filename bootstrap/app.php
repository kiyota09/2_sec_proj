<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'position' => \App\Http\Middleware\CheckPosition::class,
            'geofence' => \App\Http\Middleware\GeofenceAccessMiddleware::class,
            'can.access.eco' => \App\Http\Middleware\CheckEcoAccess::class,
            'can.access.ord' => \App\Http\Middleware\CanAccessOrd::class,
            'can.access.warehouse' => \App\Http\Middleware\CanAccessWarehouse::class,
            'can.access.inventory' => \App\Http\Middleware\CanAccessInventory::class,
            'can.access.scm' => \App\Http\Middleware\CanAccessScm::class,
            'man.role' => \App\Http\Middleware\EnsureManufacturingRole::class,
            'can.access.procurement' => \App\Http\Middleware\CanAccessProcurement::class,
            'can.access.logistics' => \App\Http\Middleware\CheckLogisticsAccess::class,
            'module.access' => \App\Http\Middleware\CheckModuleAccess::class,
            'can.access.man.manager' => \App\Http\Middleware\CheckManufacturingManagerAccess::class,
            'page.permission' => \App\Http\Middleware\CheckPagePermission::class,
        ]);

        $middleware->redirectUsersTo(function () {
            if (Auth::guard('client')->check()) {
                return route('client.dashboard');
            }
            
            $user = Auth::user();
            if ($user && method_exists($user, 'dashboard_path')) {
                return $user->dashboard_path;
            }
            
            return route('hrm.dashboard');
        });

        $middleware->redirectGuestsTo(function ($request) {
            if ($request->is('partner/*') || $request->is('client/*')) {
                return route('client.login');
            }
            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // ✅ Handle 404 Not Found
        $exceptions->renderable(function (NotFoundHttpException $e, $request) {
            if ($request->inertia() || $request->wantsJson()) {
                $user = Auth::user();
                $dashboardUrl = $user ? ($user->dashboard_path ?? route('hrm.dashboard')) : route('login');
                
                return Inertia::render('Errors/Error', [
                    'status' => 404,
                    'title' => 'Page Not Found',
                    'message' => 'The page you are looking for could not be found.',
                    'dashboardUrl' => $dashboardUrl,
                ])->toResponse($request)->setStatusCode(404);
            }
        });

        // ✅ Handle 403 Forbidden (backup for any 403 not caught by middleware)
        $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 403 && ($request->inertia() || $request->wantsJson())) {
                $user = Auth::user();
                $dashboardUrl = $user ? ($user->dashboard_path ?? route('hrm.dashboard')) : route('login');
                
                return Inertia::render('Errors/Error', [
                    'status' => 403,
                    'title' => 'Access Denied',
                    'message' => $e->getMessage() ?: 'You do not have permission to access this resource.',
                    'dashboardUrl' => $dashboardUrl,
                ])->toResponse($request)->setStatusCode(403);
            }
        });
    })->create();