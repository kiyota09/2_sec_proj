<?php

namespace App\Http\Controllers\crm;

use Illuminate\Http\Request;
use Inertia\Inertia;

class InvestigationController extends CrmController
{
    public function index()
    {
        return Inertia::render('Dashboard/CRM/Investigation', [
            'clients' => collect([]),
            'staff'   => collect([]),
            'permissions' => collect([]),
        ]);
    }

    public function assignStaff(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'staff_id'  => 'required|exists:users,id',
        ]);
        return back()->with('message', 'Staff assigned (demo).');
    }

    public function storeFeedback(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'type'      => 'required|in:feedback,complaint',
            'subject'   => 'required|string|max:255',
            'message'   => 'required|string',
        ]);
        return back()->with('message', 'Feedback recorded (demo).');
    }

    public function updateFeedbackStatus(Request $request, $id)
    {
        return back()->with('message', 'Feedback status updated (demo).');
    }
}