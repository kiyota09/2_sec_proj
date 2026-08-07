<?php

namespace App\Http\Controllers\crm;

<<<<<<< HEAD
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\CrmMeeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Traits\HasPagePermissions;

class ApprovalController extends Controller
{
    use HasPagePermissions;

    public function index()
    {
        $pendingClients = Client::where('status', 'pending')->with('meetings')->get();

        $permissions = $this->getPagePermissionsForModule('CRM');

        return Inertia::render('Dashboard/CRM/Approval', [
            'pendingClients' => $pendingClients,
            'permissions' => $permissions,
=======
use Illuminate\Http\Request;
use Inertia\Inertia;

class ApprovalController extends CrmController
{
    public function index()
    {
        return Inertia::render('Dashboard/CRM/Approval', [
            'pendingClients' => collect([]),
            'permissions'    => collect([]),
>>>>>>> master
        ]);
    }

    public function addNote(Request $request, $id)
    {
        $request->validate(['note' => 'required|string']);
<<<<<<< HEAD

        $client = Client::findOrFail($id);
        $existing = $client->notes ? $client->notes . "\n" : '';
        $client->update(['notes' => $existing . $request->note]);

        return back()->with('message', 'Note added.');
=======
        return back()->with('message', 'Note added (demo).');
>>>>>>> master
    }

    public function scheduleMeeting(Request $request, $id)
    {
<<<<<<< HEAD
        $validated = $request->validate([
            'scheduled_at' => 'required|date',
            'meeting_type' => 'required|string',
            'location'     => 'nullable|string',
            'notes'        => 'nullable|string',
        ]);

        CrmMeeting::create([
            'client_id'    => $id,
            'scheduled_at' => $validated['scheduled_at'],
            'meeting_type' => $validated['meeting_type'],
            'location'     => $validated['location'],
            'notes'        => $validated['notes'],
            'created_by'   => Auth::id(),
            'status'       => 'scheduled',
        ]);

        return back()->with('message', 'Meeting scheduled.');
=======
        $request->validate([
            'scheduled_at' => 'required|date',
            'meeting_type' => 'required|string',
        ]);
        return back()->with('message', 'Meeting scheduled (demo).');
>>>>>>> master
    }

    public function updateMeetingStatus(Request $request, $meetingId)
    {
<<<<<<< HEAD
        $meeting = CrmMeeting::findOrFail($meetingId);
        $meeting->update(['status' => $request->status]);
        return back()->with('message', 'Meeting status updated.');
=======
        return back()->with('message', 'Meeting status updated (demo).');
>>>>>>> master
    }

    public function accept($id)
    {
<<<<<<< HEAD
        $client = Client::findOrFail($id);
        $client->update(['status' => 'active']);
        return back()->with('message', 'Client approved and now active.');
=======
        return back()->with('message', 'Client approved (demo).');
>>>>>>> master
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);
<<<<<<< HEAD
        $client = Client::findOrFail($id);
        $client->update(['status' => 'rejected', 'rejection_reason' => $request->reason]);
        return back()->with('message', 'Client rejected.');
=======
        return back()->with('message', 'Client rejected (demo).');
>>>>>>> master
    }
}