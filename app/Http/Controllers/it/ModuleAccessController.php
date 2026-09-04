<?php
// app/Http/Controllers/It/ModuleAccessController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ModuleAccessController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/ModuleAccess', [
            'title' => 'IT Dashboard',
        ]);
    }
}