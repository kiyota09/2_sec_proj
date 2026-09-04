<?php
// app/Http/Controllers/It/MyTicketController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class MyTicketController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/MyTicket', [
            'title' => 'IT Dashboard',
        ]);
    }
}