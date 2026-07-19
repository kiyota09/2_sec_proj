<?php

namespace App\Http\Controllers\it;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SessionManagementController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/SessionManagement');
    }
}
