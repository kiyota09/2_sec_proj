<?php
// app/Http/Controllers/It/AuthLogsController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class AuthLogsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/AuthLogs', [
            'title' => 'IT Dashboard',
        ]);
    }
}