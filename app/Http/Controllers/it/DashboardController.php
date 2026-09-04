<?php
// app/Http/Controllers/It/DashboardController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/ITDashboard', [
            'title' => 'IT Dashboard',
        ]);
    }
}