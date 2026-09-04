<?php
// app/Http/Controllers/It/RolesController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class RolesController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/Roles', [
            'title' => 'IT Dashboard',
        ]);
    }
}