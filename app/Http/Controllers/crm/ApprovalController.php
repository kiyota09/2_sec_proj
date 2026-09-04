<?php

namespace App\Http\Controllers\crm;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ApprovalController extends CrmController
{
    public function index()
    {
        return Inertia::render('Dashboard/CRM/Approval', [
            'pendingClients' => collect([]),
            'permissions'    => collect([]),
        ]);
    }

    public function addNote(Request $request, $id)
    {
        $request->validate(['note' => 'required|string']);
        return back()->with('message', 'Note added (demo).');
    }

    public function scheduleMeeting(Request $request, $id)
    {
        $request->validate([
            'scheduled_at' => 'required|date',
            'meeting_type' => 'required|string',
        ]);
        return back()->with('message', 'Meeting scheduled (demo).');
    }

    public function updateMeetingStatus(Request $request, $meetingId)
    {
        return back()->with('message', 'Meeting status updated (demo).');
    }

    public function accept($id)
    {
        return back()->with('message', 'Client approved (demo).');
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);
        return back()->with('message', 'Client rejected (demo).');
    }
}