<?php

namespace App\Http\Controllers\crm;

use App\Models\User;
use App\Models\PagePermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AccessController extends CrmController
{
    public function index()
    {
        $user = Auth::user();

        if (!in_array($user->role, ['CRM', 'CEO']) || ($user->role === 'CRM' && $user->position !== 'manager')) {
            abort(403, 'Only CRM managers or CEO can manage access.');
        }

        // DUMMY users list – no DB query
        $users = collect([]);

        // Pages array – matches your sidebar
        $pages = ['dashboard', 'leads', 'interviews', 'trainees', 'approvals', 'customer_profiles', 'investigation', 'access'];

        return Inertia::render('Dashboard/CRM/Access', [
            'users' => $users,
            'pages' => $pages,
            'permissions' => collect([]),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (!in_array($user->role, ['CRM', 'CEO']) || ($user->role === 'CRM' && $user->position !== 'manager')) {
            abort(403, 'Only CRM managers or CEO can manage access.');
        }

        // Only validate – no actual DB update
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'pages'   => 'required|array',
            'pages.*.page'       => 'required|string',
            'pages.*.permission' => 'required|in:view,edit',
        ]);

        return back()->with('message', 'Permissions updated successfully (demo mode).');
    }
}