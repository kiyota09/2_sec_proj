<?php
// app/Http/Controllers/It/PermissionController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class PermissionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/Permissions', [
            'title' => 'IT Dashboard',
        ]);
    }
}