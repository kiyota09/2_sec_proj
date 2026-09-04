<?php
// app/Http/Controllers/hrm/DepartmentController.php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\Department;
use App\Models\hrm\Position;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    /**
     * Generate a unique department code.
     */
    private function generateDepartmentCode(): string
    {
        // Get the latest department
        $latestDepartment = Department::orderBy('id', 'desc')->first();
        
        if (!$latestDepartment) {
            return 'DEP-001';
        }
        
        // Extract the number from the code (e.g., DEP-001 -> 001)
        $lastCode = $latestDepartment->code;
        $lastNumber = intval(substr($lastCode, 4));
        $newNumber = $lastNumber + 1;
        
        // Format with leading zeros (001, 002, etc.)
        return 'DEP-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Display a listing of departments.
     */
    public function index(Request $request): Response
    {
        $query = Department::with(['creator', 'head']);

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status (archived or active)
        if ($request->status === 'archived') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }

        $departments = $query->orderBy('name')->paginate(20);

        // Calculate metrics
        $activeDepartments = Department::whereNull('archived_at')->count();
        $totalEmployees = Department::whereNull('archived_at')->sum('employee_count');
        $totalOpenPositions = Department::whereNull('archived_at')->sum('open_positions');
        $totalProjects = Department::whereNull('archived_at')->sum('active_projects');
        $archivedCount = Department::whereNotNull('archived_at')->count();

        // Get all active positions for the head dropdown
        $positions = Position::whereNull('archived_at')
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        // Transform departments data
        $departmentsData = $departments->through(function ($department) {
            return [
                'id' => $department->id,
                'code' => $department->code,
                'name' => $department->name,
                'description' => $department->description,
                'head_id' => $department->head_id,
                'head_name' => $department->head?->name,
                'employee_count' => $department->employee_count,
                'open_positions' => $department->open_positions,
                'active_projects' => $department->active_projects,
                'status' => $department->status,
                'archived_at' => $department->archived_at,
                'created_by_name' => $department->creator?->name,
                'created_at' => $department->created_at?->format('M d, Y'),
                'updated_at' => $department->updated_at?->format('M d, Y'),
            ];
        });

        return Inertia::render('Dashboard/HRM/Department', [
            'departmentsData' => $departmentsData,
            'filters' => $request->only(['search', 'status']),
            'filterOptions' => [],
            'metrics' => [
                'active' => $activeDepartments,
                'totalEmployees' => $totalEmployees,
                'totalOpenPositions' => $totalOpenPositions,
                'totalProjects' => $totalProjects,
                'archived' => $archivedCount,
            ],
            'positions' => $positions, // Pass positions instead of users
        ]);
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'head_id' => 'nullable|exists:positions,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        // Auto-generate department code
        $validated['code'] = $this->generateDepartmentCode();
        $validated['created_by'] = Auth::id();
        $validated['employee_count'] = 0;
        $validated['open_positions'] = 0;
        $validated['active_projects'] = 0;
        $validated['status'] = $validated['status'] ?? 'active';

        $department = Department::create($validated);

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department created successfully. Code: ' . $department->code);
    }

    /**
     * Display the specified department.
     */
    public function show(Department $department)
    {
        $department->load(['creator', 'head', 'employees']);

        return Inertia::render('Dashboard/HRM/DepartmentShow', [
            'department' => $department,
        ]);
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'head_id' => 'nullable|exists:positions,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['updated_by'] = Auth::id();

        $department->update($validated);

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified department.
     */
    public function destroy(Department $department)
    {
        // Check if department has employees
        if ($department->employees()->count() > 0) {
            return redirect()
                ->route('hrm.workforce.departments.index')
                ->with('error', 'Cannot delete department with existing employees. Please reassign employees first.');
        }

        $department->delete();

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    /**
     * Archive the specified department.
     */
    public function archive(Department $department)
    {
        $department->archive();

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department archived successfully.');
    }

    /**
     * Reactivate the specified department.
     */
    public function reactivate(Department $department)
    {
        $department->reactivate();

        return redirect()
            ->route('hrm.workforce.departments.index')
            ->with('success', 'Department reactivated successfully.');
    }

    /**
     * Export departments data.
     */
    public function export(Request $request)
    {
        $departments = Department::with(['creator', 'head'])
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
            fputcsv($file, ['Code', 'Name', 'Description', 'Head Position', 'Employees', 'Open Positions', 'Status', 'Created By', 'Created At']);

            // Data
            foreach ($departments as $dept) {
                fputcsv($file, [
                    $dept->code,
                    $dept->name,
                    $dept->description,
                    $dept->head?->name ?? '',
                    $dept->employee_count,
                    $dept->open_positions,
                    $dept->archived_at ? 'Archived' : ($dept->status ?? 'Active'),
                    $dept->creator?->name ?? 'System',
                    $dept->created_at?->format('M d, Y'),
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
            'total_open_positions' => Department::sum('open_positions'),
            'departments_by_status' => Department::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get(),
        ];

        return response()->json($stats);
    }
}