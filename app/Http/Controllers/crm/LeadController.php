<?php

namespace App\Http\Controllers\crm;

use Illuminate\Http\Request;
use Inertia\Inertia;

class LeadController extends CrmController
{
    public function index()
    {
        return Inertia::render('Dashboard/CRM/Lead', [
            'leads' => collect([]),
            'permissions' => collect([]),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'interest_fabric' => 'required|string',
            'estimated_value' => 'required|numeric|min:0',
        ]);
        return back()->with('message', 'New lead created (demo).');
    }

    public function updateStatus(Request $request, $id)
    {
        return back();
    }

    public function convertToClient(Request $request)
    {
        $request->validate([
            'lead_id' => 'required|exists:crm_leads,id',
            'company_name' => 'required|string|max:255',
            'business_type' => 'required|string',
            'tin_number' => 'required|string|unique:clients,tin_number',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'required|string',
            'company_address' => 'required|string',
            'password' => 'required|string|min:8',
        ]);
        return back()->with('message', 'Lead converted (demo).');
    }

    public function addNote(Request $request, $id)
    {
        $request->validate(['note' => 'required|string|max:2000']);
        return back()->with('message', 'Note added (demo).');
    }

    public function scheduleInterview(Request $request, $id)
    {
        $request->validate([
            'scheduled_at' => 'required|date',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);
        return back()->with('message', 'Interview scheduled (demo).');
    }

    public function uploadApprovalFile(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);
        return back()->with('message', 'File uploaded (demo).');
    }

    public function acceptLead($id)
    {
        return back()->with('message', 'Lead accepted (demo).');
    }

    public function rejectLead(Request $request, $id)
    {
        $request->validate(['reject_reason' => 'required|string|max:255']);
        return back()->with('message', 'Lead rejected (demo).');
    }
}