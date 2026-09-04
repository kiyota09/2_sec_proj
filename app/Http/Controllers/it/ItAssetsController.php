<?php
// app/Http/Controllers/It/ItAssetsController.php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class ItAssetsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Dashboard/IT/ItAssets', [
            'title' => 'IT Dashboard',
        ]);
    }
}