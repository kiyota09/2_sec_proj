<?php
// app/Http/Controllers/It/KnowledgeBaseController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class KnowledgeBaseController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/KnowledgeBase', [
            'title' => 'IT Dashboard',
        ]);
    }
}