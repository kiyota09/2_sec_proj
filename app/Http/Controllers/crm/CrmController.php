<?php

namespace App\Http\Controllers\crm;

use App\Http\Controllers\Controller;
use App\Traits\HasPagePermissions;
use Illuminate\Support\Collection;

abstract class CrmController extends Controller
{
    use HasPagePermissions;

    /**
     * Override the trait method to avoid querying the non‑existent page_permissions table.
     * Return an empty collection – permissions will be handled by UI logic later.
     */
    protected function getPagePermissionsForModule(string $module): Collection
    {
        return collect([]);
    }
}