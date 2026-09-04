<?php

namespace App\Http\Controllers\crm;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CrmDashboardController extends CrmController
{
    public function index()
    {
        $user = Auth::user();

        if (!in_array($user->role, ['CRM', 'CEO'])) {
            abort(403, 'Unauthorized access.');
        }

        $stats = [
            'total_clients'   => 0,
            'pending_clients' => 0,
            'total_leads'     => 0,
            'open_feedback'   => 0,
        ];

        return Inertia::render('Dashboard/CRM/CRMDashboard', [
            'stats'          => $stats,
            'recentFeedback' => collect([]),
            'permissions'    => collect([]),
        ]);
    }
}