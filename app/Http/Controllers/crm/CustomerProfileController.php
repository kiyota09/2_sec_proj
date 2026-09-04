<?php

namespace App\Http\Controllers\crm;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CustomerProfileController extends CrmController
{
    public function index(Request $request)
    {
        return Inertia::render('Dashboard/CRM/CustomerProfilesList', [
            'clients' => collect([]),
            'permissions' => collect([]),
        ]);
    }

    public function show($id)
    {
        return Inertia::render('Dashboard/CRM/CustomerProfile', [
            'client'   => null,
            'meetings' => collect([]),
            'feedback' => collect([]),
            'permissions' => collect([]),
        ]);
    }
}