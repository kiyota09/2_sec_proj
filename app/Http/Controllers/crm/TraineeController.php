<?php

namespace App\Http\Controllers\crm;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TraineeController extends CrmController
{
    public function index()
    {
        return Inertia::render('Dashboard/CRM/Trainee', [
            'trainees' => collect([]),
            'permissions' => collect([]),
        ]);
    }

    public function grade(Request $request, $id)
    {
        $request->validate([
            'skills_performance' => 'required|integer|min:1|max:5',
            'behaviour' => 'required|integer|min:1|max:5',
            'technicals' => 'required|integer|min:1|max:5',
            'safety_awareness' => 'required|integer|min:1|max:5',
            'productivity' => 'required|integer|min:1|max:5',
        ]);
        return back()->with('message', 'Grade saved (demo).');
    }

    public function pass($id)
    {
        return back()->with('message', 'Trainee promoted (demo).');
    }

    public function fail(Request $request, $id)
    {
        $request->validate(['reason' => 'required|string']);
        return back()->with('message', 'Trainee failed (demo).');
    }
}