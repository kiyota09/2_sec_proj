<?php
// app/Http/Controllers/It/EmployeeAccountController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeAccountController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/EmployeeAccount', [
            'title' => 'IT Dashboard',
        ]);
    }
}