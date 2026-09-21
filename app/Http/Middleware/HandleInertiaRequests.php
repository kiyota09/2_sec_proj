<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;  // Note: It's Tighten\Ziggy\Ziggy, not Tightenco\Ziggy\Ziggy
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): string|null
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $permissions = [];

        // Only try to get permissions if user is logged in
        if ($user) {
            try {
                if (Schema::hasTable('page_permissions')) {
                    $permissions = DB::table('page_permissions')
                        ->where('user_id', $user->id)
                        ->select('module', 'page', 'permission_level')
                        ->get()
                        ->groupBy('module')
                        ->map(function ($items) {
                            return $items->pluck('permission_level', 'page');
                        })
                        ->toArray();
                }
            } catch (\Exception $e) {
                // Table doesn't exist
            }
        }

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ] : null,
                'applicant' => function () use ($request) {
                    $applicant = $request->user('applicant');

                    return $applicant ? [
                        'id' => $applicant->id,
                        'name' => $applicant->name ?? '',
                        'email' => $applicant->email,
                    ] : null;
                },
            ],
            'permissions' => $permissions,
            'ziggy' => function () use ($request) {
                return (new Ziggy)->toArray();
            },
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ]);
    }
}