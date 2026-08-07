<?php
// app/Http/Controllers/hrm/DepartmentController.php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\Department;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index(Request $request): Response
    {
        $query = Department::with(['parent', 'children']);

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by branch
        if ($request->branch) {
            $query->where('branch', $request->branch);
        }

        // Filter by business unit
        if ($request->businessUnit) {
            $query->where('business_unit', $request->businessUnit);
        }

        // Filter by status (archived or active)
        if ($request->status === 'archived') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }

        $departments = $query->orderBy('name')->paginate(20);

        // Get filter options
        $branches = Department::distinct()->pluck('branch');
        $businessUnits = Department::distinct()->pluck('business_unit');

        // Calculate metrics
        $activeDepartments = Department::whereNull('archived_at')->count();
        $totalEmployees = Department::whereNull('archived_at')->sum('employee_count');
        $totalOpenPositions = Department::whereNull('archived_at')->sum('open_positions');
        $totalBudget = Department::whereNull('archived_at')->sum('budget');
        $totalProjects = Department::whereNull('archived_at')->sum('active_projects');
        $archivedCount = Department::whereNotNull('archived_at')->count();

        // Transform departments data
        $departmentsData = $departments->through(function ($department) {
            return [
                'id' => $department->id,
                'code' => $department->code,
                'name' => $department->name,
                'description' => $department->description,
                'parent_id' => $department->parent_id,
                'parent_name' => $department->parent?->name,
                'company' => $department->company,
                'branch' => $department->branch,
                'business_unit' => $department->business_unit,
                'cost_center' => $department->cost_center,
                'head_name' => $department->head_name,
                'assistant_head_name' => $department->assistant_head_name,
                'employee_count' => $department->employee_count,
                'open_positions' => $department->open_positions,
                'budget' => $department->budget,
                'active_projects' => $department->active_projects,
                'status' => $department->status,
                'archived_at' => $department->archived_at,
                'created_at' => $department->created_at?->format('M d, Y'),
                'updated_at' => $department->updated_at?->format('M d, Y'),
            ];
        });

        // FIXED: Changed from 'HR/Departments/Index' to 'Dashboard/HRM/Department'
        return Inertia::render('Dashboard/HRM/Department', [
            'departmentsData' => $departmentsData,
            'filters' => $request->only(['search', 'branch', 'businessUnit', 'status']),
            'filterOptions' => [
                'branches' => $branches,
                'businessUnits' => $businessUnits,
            ],
            'metrics' => [
                'active' => $activeDepartments,
                'totalEmployees' => $totalEmployees,
                'totalOpenPositions' => $totalOpenPositions,
                'totalBudget' => $totalBudget,
                'totalProjects' => $totalProjects,
                'archived' => $archivedCount,
            ],
        ]);
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:departments,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:departments,id',
            'company' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:100',
            'business_unit' => 'nullable|string|max:255',
            'cost_center' => 'nullable|string|max:50',
            'head_name' => 'nullable|string|max:255',
            'assistant_head_name' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['employee_count'] = 0;
        $validated['open_positions'] = 0;
        $validated['active_projects'] = 0;

        $department = Department::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Department created successfully.',
                'department' => $department->load('parent'),
                'redirect' => route('hrm.workforce.departments.index'),
            ], 201);
        }

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified department.
     */
    public function show(Department $department)
    {
        $department->load(['parent', 'children', 'positions', 'employees']);

        return response()->json(['department' => $department]);
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:departments,code,' . $department->id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:departments,id',
            'company' => 'nullable|string|max:255',
            'branch' => 'nullable|string|max:100',
            'business_unit' => 'nullable|string|max:255',
            'cost_center' => 'nullable|string|max:50',
            'head_name' => 'nullable|string|max:255',
            'assistant_head_name' => 'nullable|string|max:255',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['updated_by'] = auth()->id();

        $department->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Department updated successfully.',
                'department' => $department->fresh()->load('parent'),
            ]);
        }

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        // Check if department has positions
        if ($department->positions()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete department with existing positions. Please reassign or archive positions first.',
            ], 422);
        }

        // Check if department has employees
        if ($department->employees()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete department with existing employees. Please reassign employees first.',
            ], 422);
        }

        $department->delete();

        return response()->json([
            'message' => 'Department deleted successfully.',
        ]);
    }

    /**
     * Archive the specified department.
     */
    public function archive(Department $department)
    {
        $department->archive();

        return response()->json([
            'message' => 'Department archived successfully.',
            'department' => $department,
        ]);
    }

    /**
     * Reactivate the specified department.
     */
    public function reactivate(Department $department)
    {
        $department->reactivate();

        return response()->json([
            'message' => 'Department reactivated successfully.',
            'department' => $department,
        ]);
    }

    /**
     * Merge two departments.
     */
    public function merge(Request $request)
    {
        $validated = $request->validate([
            'source_id' => 'required|exists:departments,id',
            'target_id' => 'required|exists:departments,id|different:source_id',
        ]);

        $source = Department::find($validated['source_id']);
        $target = Department::find($validated['target_id']);

        // Transfer employees
        $source->employees()->update(['department_id' => $target->id]);

        // Transfer positions
        $source->positions()->update(['department_id' => $target->id]);

        // Update metrics
        $target->employee_count += $source->employee_count;
        $target->budget += $source->budget;
        $target->active_projects += $source->active_projects;
        $target->open_positions += $source->open_positions;
        $target->save();

        // Archive source
        $source->archive();

        return response()->json([
            'message' => 'Departments merged successfully.',
            'source' => $source,
            'target' => $target->fresh(),
        ]);
    }

    /**
     * Split a department.
     */
    public function split(Request $request)
    {
        $validated = $request->validate([
            'source_id' => 'required|exists:departments,id',
            'new_code' => 'required|string|max:50|unique:departments,code',
            'new_name' => 'required|string|max:255',
        ]);

        $source = Department::find($validated['source_id']);

        $newDepartment = Department::create([
            'code' => $validated['new_code'],
            'name' => $validated['new_name'],
            'description' => "Spinoff from {$source->name}",
            'parent_id' => $source->parent_id,
            'company' => $source->company,
            'branch' => $source->branch,
            'business_unit' => $source->business_unit,
            'cost_center' => $source->cost_center,
            'head_name' => null,
            'assistant_head_name' => null,
            'employee_count' => 0,
            'open_positions' => 0,
            'budget' => $source->budget / 2,
            'active_projects' => 0,
            'created_by' => auth()->id(),
        ]);

        // Reduce source budget
        $source->budget = $source->budget / 2;
        $source->save();

        return response()->json([
            'message' => 'Department split successfully.',
            'source' => $source->fresh(),
            'new_department' => $newDepartment,
        ]);
    }

    /**
     * Export departments data.
     */
    public function export(Request $request)
    {
        $departments = Department::with('parent')
            ->when($request->status === 'archived', fn($q) => $q->whereNotNull('archived_at'))
            ->when($request->status !== 'archived', fn($q) => $q->whereNull('archived_at'))
            ->get();

        $filename = 'departments_export_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($departments) {
            $file = fopen('php://output', 'w');

            // Headers
            fputcsv($file, ['Code', 'Name', 'Description', 'Parent', 'Branch', 'Business Unit',
                'Head', 'Employees', 'Open Positions', 'Budget', 'Status']);

            // Data
            foreach ($departments as $dept) {
                fputcsv($file, [
                    $dept->code,
                    $dept->name,
                    $dept->description,
                    $dept->parent?->name ?? 'None',
                    $dept->branch,
                    $dept->business_unit,
                    $dept->head_name,
                    $dept->employee_count,
                    $dept->open_positions,
                    number_format($dept->budget, 2),
                    $dept->archived_at ? 'Archived' : 'Active',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get department stats for dashboard.
     */
    public function stats()
    {
        $stats = [
            'total_departments' => Department::count(),
            'active_departments' => Department::whereNull('archived_at')->count(),
            'archived_departments' => Department::whereNotNull('archived_at')->count(),
            'total_employees' => Department::sum('employee_count'),
            'total_budget' => Department::sum('budget'),
            'total_open_positions' => Department::sum('open_positions'),
            'departments_by_branch' => Department::whereNull('archived_at')
                ->select('branch', \DB::raw('count(*) as count'))
                ->groupBy('branch')
                ->get(),
        ];

        return response()->json($stats);
    }
}