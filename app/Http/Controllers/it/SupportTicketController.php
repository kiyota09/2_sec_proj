<?php
// app/Http/Controllers/It/SupportTicketController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class SupportTicketController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/SupportTickets', [
            'title' => 'IT Dashboard',
        ]);
    }
}