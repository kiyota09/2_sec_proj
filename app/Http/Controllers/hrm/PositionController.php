<?php
// app/Http/Controllers/hrm/PositionController.php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\Position;
use App\Models\hrm\Department;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
<<<<<<< HEAD
use Illuminate\Support\Facades\Auth;
=======
>>>>>>> master

class PositionController extends Controller
{
    /**
<<<<<<< HEAD
     * Generate a unique position code.
     */
    private function generatePositionCode(): string
    {
        $latestPosition = Position::orderBy('id', 'desc')->first();
        
        if (!$latestPosition) {
            return 'POS-001';
        }
        
        $lastCode = $latestPosition->code;
        $lastNumber = intval(substr($lastCode, 4));
        $newNumber = $lastNumber + 1;
        
        return 'POS-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
=======
>>>>>>> master
     * Display a listing of positions.
     */
    public function index(Request $request): Response
    {
        $query = Position::with(['department', 'reportsTo'])
            ->withCount('subordinates');

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by department
        if ($request->department) {
            $query->whereHas('department', function ($q) use ($request) {
                $q->where('name', $request->department);
            });
        }

        // Filter by management level
        if ($request->managementLevel) {
            $query->where('management_level', $request->managementLevel);
        }

<<<<<<< HEAD
        // Filter by status (archived or active)
=======
        // Filter by status
>>>>>>> master
        if ($request->status === 'archived') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }

<<<<<<< HEAD
        // Filter by status (active/inactive)
=======
        // Filter by status (active/inactive/draft)
>>>>>>> master
        if ($request->positionStatus) {
            $query->where('status', $request->positionStatus);
        }

<<<<<<< HEAD
        // Filter by rank
        if ($request->rank) {
            $query->where('rank', $request->rank);
        }

=======
>>>>>>> master
        $positions = $query->orderBy('name')->paginate(20);

        // Get filter options
        $departments = Department::orderBy('name')->pluck('name');
        
        $managementLevels = [
            'Executive',
            'Senior Management',
            'Middle Management',
            'Supervisory',
            'Individual Contributor'
        ];

<<<<<<< HEAD
        $rankOptions = [
            1 => '1 - Highest Priority',
            2 => '2 - Very High',
            3 => '3 - High',
            4 => '4 - High-Medium',
            5 => '5 - Medium',
            6 => '6 - Medium-Low',
            7 => '7 - Low',
            8 => '8 - Very Low',
            9 => '9 - Minimal',
            10 => '10 - Lowest Priority'
        ];

=======
>>>>>>> master
        // Calculate metrics
        $activePositions = Position::whereNull('archived_at')->where('status', 'active')->count();
        $totalApproved = Position::whereNull('archived_at')->sum('approved_headcount');
        $totalFilled = Position::whereNull('archived_at')->sum('filled_positions');
        $totalVacant = Position::whereNull('archived_at')->sum('vacant_positions');
        $archivedCount = Position::whereNotNull('archived_at')->count();

        // Transform positions data
        $positionsData = $positions->through(function ($position) {
            return [
                'id' => $position->id,
                'code' => $position->code,
                'name' => $position->name,
                'description' => $position->description,
                'department_id' => $position->department_id,
                'department_name' => $position->department_name,
<<<<<<< HEAD
=======
                'branch' => $position->branch,
                'business_unit' => $position->business_unit,
>>>>>>> master
                'reports_to_id' => $position->reports_to_id,
                'reports_to_name' => $position->reports_to_name,
                'supervises_count' => $position->supervises_count,
                'management_level' => $position->management_level,
                'organization_level' => $position->organization_level,
                'responsibilities' => $position->responsibilities,
                'qualifications' => $position->qualifications,
                'required_skills' => $position->required_skills,
<<<<<<< HEAD
=======
                'salary_grade' => $position->salary_grade,
>>>>>>> master
                'salary_min' => $position->salary_min,
                'salary_max' => $position->salary_max,
                'overtime_eligible' => $position->overtime_eligible,
                'approved_headcount' => $position->approved_headcount,
                'filled_positions' => $position->filled_positions,
                'vacant_positions' => $position->vacant_positions,
                'required_training' => $position->required_training,
                'required_certifications' => $position->required_certifications,
                'required_equipment' => $position->required_equipment,
                'status' => $position->status,
<<<<<<< HEAD
                'rank' => $position->rank,
                'archived_at' => $position->archived_at,
                'created_at' => $position->created_at?->format('M d, Y h:i A'),
                'updated_at' => $position->updated_at?->format('M d, Y h:i A'),
=======
                'archived_at' => $position->archived_at,
                'created_at' => $position->created_at?->format('M d, Y'),
                'updated_at' => $position->updated_at?->format('M d, Y'),
>>>>>>> master
            ];
        });

        return Inertia::render('Dashboard/HRM/Position', [
<<<<<<< HEAD
            'positionsData' => $positionsData,
            'filters' => $request->only(['search', 'department', 'managementLevel', 'status', 'positionStatus', 'rank']),
            'filterOptions' => [
                'departments' => $departments,
                'managementLevels' => $managementLevels,
                'rankOptions' => $rankOptions,
=======
            'positions' => $positionsData,
            'filters' => $request->only(['search', 'department', 'managementLevel', 'status', 'positionStatus']),
            'filterOptions' => [
                'departments' => $departments,
                'managementLevels' => $managementLevels,
>>>>>>> master
            ],
            'metrics' => [
                'active' => $activePositions,
                'totalApproved' => $totalApproved,
                'totalFilled' => $totalFilled,
                'totalVacant' => $totalVacant,
                'archived' => $archivedCount,
            ],
<<<<<<< HEAD
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'allPositions' => Position::whereNull('archived_at')
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
=======
>>>>>>> master
        ]);
    }

    /**
     * Show the form for creating a new position.
     */
    public function create(): Response
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $positions = Position::whereNull('archived_at')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return Inertia::render('Dashboard/HRM/Position', [
            'departments' => $departments,
<<<<<<< HEAD
            'allPositions' => $positions,
=======
            'positions' => $positions,
>>>>>>> master
        ]);
    }

    /**
     * Store a newly created position.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
<<<<<<< HEAD
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
=======
            'code' => 'required|string|max:50|unique:positions,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'branch' => 'nullable|string|max:100',
            'business_unit' => 'nullable|string|max:100',
>>>>>>> master
            'reports_to_id' => 'nullable|exists:positions,id',
            'management_level' => 'nullable|string',
            'organization_level' => 'nullable|integer',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'required_skills' => 'nullable|string',
<<<<<<< HEAD
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
=======
            'salary_grade' => 'nullable|string|max:20',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
>>>>>>> master
            'overtime_eligible' => 'boolean',
            'approved_headcount' => 'nullable|integer|min:0',
            'required_training' => 'nullable|string',
            'required_certifications' => 'nullable|string',
            'required_equipment' => 'nullable|string',
<<<<<<< HEAD
            'status' => 'nullable|string|in:active,inactive',
            'rank' => 'nullable|integer|min:1|max:10',
        ]);

        // Auto-generate position code
        $validated['code'] = $this->generatePositionCode();
        $validated['created_by'] = Auth::id();
        $validated['vacant_positions'] = $validated['approved_headcount'] ?? 1;
        $validated['filled_positions'] = 0;
        $validated['status'] = $validated['status'] ?? 'active';

        $position = Position::create($validated);

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position created successfully. Code: ' . $position->code);
=======
            'status' => 'nullable|string|in:active,inactive,draft',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['vacant_positions'] = $validated['approved_headcount'] ?? 0;
        $validated['filled_positions'] = 0;

        $position = Position::create($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Position created successfully.',
                'position' => $position->load(['department', 'reportsTo']),
                'redirect' => route('hrm.positions.index'),
            ], 201);
        }

        return redirect()
            ->route('hrm.positions.index')
            ->with('success', 'Position created successfully.');
>>>>>>> master
    }

    /**
     * Display the specified position.
     */
    public function show(Position $position)
    {
        $position->load(['department', 'reportsTo', 'subordinates', 'employees']);

<<<<<<< HEAD
        return Inertia::render('Dashboard/HRM/PositionShow', [
=======
        if (request()->wantsJson()) {
            return response()->json(['position' => $position]);
        }

        return Inertia::render('HR/Positions/Show', [
>>>>>>> master
            'position' => $position,
        ]);
    }

    /**
     * Show the form for editing the specified position.
     */
    public function edit(Position $position): Response
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $positions = Position::whereNull('archived_at')
            ->where('id', '!=', $position->id)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

<<<<<<< HEAD
        return Inertia::render('Dashboard/HRM/Position', [
            'position' => $position->load(['department', 'reportsTo']),
            'departments' => $departments,
            'allPositions' => $positions,
=======
        return Inertia::render('HR/Positions/Edit', [
            'position' => $position->load(['department', 'reportsTo']),
            'departments' => $departments,
            'positions' => $positions,
>>>>>>> master
        ]);
    }

    /**
     * Update the specified position.
     */
    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
<<<<<<< HEAD
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
=======
            'code' => 'sometimes|required|string|max:50|unique:positions,code,' . $position->id,
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'branch' => 'nullable|string|max:100',
            'business_unit' => 'nullable|string|max:100',
>>>>>>> master
            'reports_to_id' => 'nullable|exists:positions,id',
            'management_level' => 'nullable|string',
            'organization_level' => 'nullable|integer',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'required_skills' => 'nullable|string',
<<<<<<< HEAD
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
=======
            'salary_grade' => 'nullable|string|max:20',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0',
>>>>>>> master
            'overtime_eligible' => 'boolean',
            'approved_headcount' => 'nullable|integer|min:0',
            'required_training' => 'nullable|string',
            'required_certifications' => 'nullable|string',
            'required_equipment' => 'nullable|string',
<<<<<<< HEAD
            'status' => 'nullable|string|in:active,inactive',
            'rank' => 'nullable|integer|min:1|max:10',
        ]);

        $validated['updated_by'] = Auth::id();
=======
            'status' => 'nullable|string|in:active,inactive,draft',
        ]);

        $validated['updated_by'] = auth()->id();
>>>>>>> master

        // Recalculate vacant positions if headcount changed
        if (isset($validated['approved_headcount'])) {
            $validated['vacant_positions'] = $validated['approved_headcount'] - $position->filled_positions;
        }

        $position->update($validated);

<<<<<<< HEAD
        return redirect()
            ->route('hrm.workforce.positions.index')
=======
        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Position updated successfully.',
                'position' => $position->fresh()->load(['department', 'reportsTo']),
            ]);
        }

        return redirect()
            ->route('hrm.positions.index')
>>>>>>> master
            ->with('success', 'Position updated successfully.');
    }

    /**
     * Remove the specified position.
     */
    public function destroy(Position $position)
    {
<<<<<<< HEAD
        if ($position->filled_positions > 0) {
            return redirect()
                ->route('hrm.workforce.positions.index')
                ->with('error', 'Cannot delete position with active employees.');
=======
        // Check if position has employees
        if ($position->filled_positions > 0) {
            return response()->json([
                'message' => 'Cannot delete position with active employees.',
            ], 422);
>>>>>>> master
        }

        $position->delete();

<<<<<<< HEAD
        return redirect()
            ->route('hrm.workforce.positions.index')
=======
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Position deleted successfully.']);
        }

        return redirect()
            ->route('hrm.positions.index')
>>>>>>> master
            ->with('success', 'Position deleted successfully.');
    }

    /**
     * Archive the specified position.
     */
    public function archive(Position $position)
    {
        $position->archive();

<<<<<<< HEAD
        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position archived successfully.');
=======
        return response()->json([
            'message' => 'Position archived successfully.',
            'position' => $position,
        ]);
>>>>>>> master
    }

    /**
     * Reactivate the specified position.
     */
    public function reactivate(Position $position)
    {
        $position->reactivate();

<<<<<<< HEAD
        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position reactivated successfully.');
=======
        return response()->json([
            'message' => 'Position reactivated successfully.',
            'position' => $position,
        ]);
>>>>>>> master
    }

    /**
     * Duplicate the specified position.
     */
    public function duplicate(Position $position)
    {
        $clone = $position->replicate();
<<<<<<< HEAD
        $clone->code = $this->generatePositionCode();
=======
        $clone->code = $position->code . '-COPY-' . now()->timestamp;
>>>>>>> master
        $clone->name = $position->name . ' (Copy)';
        $clone->status = 'draft';
        $clone->filled_positions = 0;
        $clone->vacant_positions = $clone->approved_headcount;
<<<<<<< HEAD
        $clone->created_by = Auth::id();
=======
        $clone->created_by = auth()->id();
>>>>>>> master
        $clone->updated_by = null;
        $clone->archived_at = null;
        $clone->save();

<<<<<<< HEAD
        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position duplicated successfully.');
=======
        return response()->json([
            'message' => 'Position duplicated successfully.',
            'position' => $clone->load(['department', 'reportsTo']),
            'redirect' => route('hrm.positions.edit', $clone),
        ]);
>>>>>>> master
    }

    /**
     * Export positions data.
     */
    public function export(Request $request)
    {
        $positions = Position::with('department')
            ->when($request->status === 'archived', fn ($q) => $q->whereNotNull('archived_at'))
            ->when($request->status !== 'archived', fn ($q) => $q->whereNull('archived_at'))
            ->get();

<<<<<<< HEAD
=======
        // Generate CSV or Excel export
>>>>>>> master
        $filename = 'positions_export_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($positions) {
            $file = fopen('php://output', 'w');
            
<<<<<<< HEAD
            fputcsv($file, ['Code', 'Name', 'Department', 'Management Level', 
                'Salary Min', 'Salary Max', 'Headcount', 'Filled', 'Vacant', 'Status', 'Rank']);
            
=======
            // Headers
            fputcsv($file, ['Code', 'Name', 'Department', 'Branch', 'Management Level', 
                'Salary Grade', 'Salary Min', 'Salary Max', 'Headcount', 'Filled', 'Vacant', 'Status']);
            
            // Data
>>>>>>> master
            foreach ($positions as $position) {
                fputcsv($file, [
                    $position->code,
                    $position->name,
                    $position->department_name,
<<<<<<< HEAD
                    $position->management_level,
=======
                    $position->branch,
                    $position->management_level,
                    $position->salary_grade,
>>>>>>> master
                    $position->salary_min,
                    $position->salary_max,
                    $position->approved_headcount,
                    $position->filled_positions,
                    $position->vacant_positions,
                    $position->status,
<<<<<<< HEAD
                    $position->rank,
=======
>>>>>>> master
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get employees by position.
     */
    public function employees(Position $position)
    {
        $employees = $position->employees()
            ->with(['department', 'user'])
            ->paginate(20);

        return response()->json(['employees' => $employees]);
    }
}