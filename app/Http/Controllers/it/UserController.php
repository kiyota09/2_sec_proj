<?php
// app/Http/Controllers/It/UsersController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/Users', [
            'title' => 'IT Dashboard',
        ]);
    }
}