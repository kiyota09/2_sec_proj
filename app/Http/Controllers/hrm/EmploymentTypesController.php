<?php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EmploymentTypesController extends Controller 
{
        public function index(): Response
    {
        return Inertia::render('Dashboard/HRM/EmploymentTypes');
    }
}
