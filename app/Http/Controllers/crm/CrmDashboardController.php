<?php

namespace App\Http\Controllers\crm;

<<<<<<< HEAD
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\CrmLead;
use App\Models\CrmFeedback;
use App\Models\CrmMeeting;
use App\Models\CrmClientAssignment;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Traits\HasPagePermissions;

class CrmDashboardController extends Controller
{
    use HasPagePermissions;

=======
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CrmDashboardController extends CrmController
{
>>>>>>> master
    public function index()
    {
        $user = Auth::user();

<<<<<<< HEAD
        // Allow only CRM users (any position) and CEO
=======
>>>>>>> master
        if (!in_array($user->role, ['CRM', 'CEO'])) {
            abort(403, 'Unauthorized access.');
        }

        $stats = [
<<<<<<< HEAD
            'total_clients' => Client::where('status', 'active')->count(),
            'pending_clients' => Client::where('status', 'pending')->count(),
            'total_leads' => CrmLead::count(),
            'open_feedback' => CrmFeedback::where('status', 'open')->count(),
        ];

        // If user is staff and has assigned clients for investigation, show only those
        if ($user->position === 'staff') {
            $assignedClientIds = CrmClientAssignment::where('staff_id', $user->id)->pluck('client_id');
            $recentFeedback = CrmFeedback::whereIn('client_id', $assignedClientIds)->latest()->take(5)->get();
        } else {
            $recentFeedback = CrmFeedback::latest()->take(5)->get();
        }

        $permissions = $this->getPagePermissionsForModule('CRM');

        return Inertia::render('Dashboard/CRM/CRMDashboard', [
            'stats' => $stats,
            'recentFeedback' => $recentFeedback,
            'permissions' => $permissions,
=======
            'total_clients'   => 0,
            'pending_clients' => 0,
            'total_leads'     => 0,
            'open_feedback'   => 0,
        ];

        return Inertia::render('Dashboard/CRM/CRMDashboard', [
            'stats'          => $stats,
            'recentFeedback' => collect([]),
            'permissions'    => collect([]),
>>>>>>> master
        ]);
    }
}