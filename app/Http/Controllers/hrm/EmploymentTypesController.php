<?php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\EmploymentType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Str;

class EmploymentTypesController extends Controller
{
    /**
     * Display the employment types management page
     */
    public function index(): Response
    {
        $employmentTypes = EmploymentType::withTrashed()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($type) {
                return [
                    'id' => $type->id,
                    'name' => $type->name,
                    'slug' => $type->slug,
                    'description' => $type->description,
                    'is_active' => $type->is_active,
                    'created_at' => $type->created_at?->format('M d, Y'),
                    'updated_at' => $type->updated_at?->format('M d, Y'),
                    'archived_at' => $type->deleted_at,
                ];
            });

        $archivedCount = EmploymentType::onlyTrashed()->count();
        $activeCount = EmploymentType::where('is_active', true)->count();
        $totalCount = EmploymentType::withTrashed()->count();

        return Inertia::render('Dashboard/HRM/EmploymentTypes', [
            'employmentTypes' => $employmentTypes,
            'archivedCount' => $archivedCount,
            'activeCount' => $activeCount,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Get all active employment types for dropdown/selection
     */
    public function getActive(): JsonResponse
    {
        $types = EmploymentType::where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description'])
            ->toArray();

        return response()->json($types);
    }

    /**
     * Store a new employment type
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:employment_types,name',
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $validated['is_active'] ?? true;

        $employmentType = EmploymentType::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employment type created successfully',
            'data' => $employmentType,
        ], 201);
    }

    /**
     * Update an employment type
     */
    public function update(Request $request, EmploymentType $employmentType): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:employment_types,name,' . $employmentType->id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $employmentType->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employment type updated successfully',
            'data' => $employmentType,
        ]);
    }

    /**
     * Soft delete (archive) an employment type
     */
    public function destroy(EmploymentType $employmentType): JsonResponse
    {
        $employmentType->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employment type archived successfully',
        ]);
    }

    /**
     * Restore (unarchive) an employment type
     */
    public function restore(EmploymentType $employmentType): JsonResponse
    {
        $employmentType->restore();

        return response()->json([
            'success' => true,
            'message' => 'Employment type restored successfully',
        ]);
    }
}

