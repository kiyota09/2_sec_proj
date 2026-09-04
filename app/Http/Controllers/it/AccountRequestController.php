<?php
// app/Http/Controllers/It/AccountRequestController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class AccountRequestController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/AccountRequests', [
            'title' => 'IT Dashboard',
        ]);
    }
}