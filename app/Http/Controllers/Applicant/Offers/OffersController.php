<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Offers/OffersController.php
// PURPOSE: Applicant job offers management
// ============================================

namespace App\Http\Controllers\Applicant\Offers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OffersController extends Controller
{
    public function index()
    {
        return inertia('Dashboard/APPLICANTS/Offers/index');
    }

    public function pending()
    {
        return inertia('Dashboard/APPLICANTS/Offers/index', ['filter' => 'pending']);
    }

    public function accepted()
    {
        return inertia('Dashboard/APPLICANTS/Offers/index', ['filter' => 'accepted']);
    }

    public function declined()
    {
        return inertia('Dashboard/APPLICANTS/Offers/index', ['filter' => 'declined']);
    }

    public function show($id)
    {
        return inertia('Dashboard/APPLICANTS/Offers/show', ['offerId' => $id]);
    }

    public function details($id)
    {
        return inertia('Dashboard/APPLICANTS/Offers/show', ['offerId' => $id]);
    }

    public function accept($id)
    {
        return back()->with('success', 'Offer accepted successfully.');
    }

    public function decline($id)
    {
        return back()->with('success', 'Offer declined.');
    }
}