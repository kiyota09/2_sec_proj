<?php
// app/Http/Controllers/It/EmailAccountsController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class EmailAccountsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/EmailAccounts', [
            'title' => 'IT Dashboard',
        ]);
    }
}