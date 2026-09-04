<?php

namespace App\Http\Controllers\crm;

use Illuminate\Http\Request;
use Inertia\Inertia;

class InterviewController extends CrmController
{
    public function index()
    {
        return Inertia::render('Dashboard/CRM/Interview', [
            'applicants' => collect([]),
            'permissions' => collect([]),
        ]);
    }

    public function schedule(Request $request, $id)
    {
        $request->validate([
            'scheduled_at' => 'required|date',
            'interview_type' => 'required|string',
        ]);
        return back()->with('message', 'Interview scheduled (demo).');
    }

    public function pass(Request $request, $id)
    {
        return back()->with('message', 'Applicant passed (demo).');
    }

    public function fail(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);
        return back()->with('message', 'Applicant failed (demo).');
    }

    public function passToOtherModule(Request $request, $id)
    {
        $request->validate(['module' => 'required|in:HRM,ECO,SCM,MAN,PROJ,FIN,LOG,IT']);
        return back()->with('message', "Applicant passed to {$request->module} (demo).");
    }
}