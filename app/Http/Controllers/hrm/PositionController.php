<?php
// app/Http/Controllers/hrm/PositionController.php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\Position;
use App\Models\hrm\Department;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    /**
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

        // Filter by status (archived or active)
        if ($request->status === 'archived') {
            $query->whereNotNull('archived_at');
        } else {
            $query->whereNull('archived_at');
        }

        // Filter by status (active/inactive)
        if ($request->positionStatus) {
            $query->where('status', $request->positionStatus);
        }

        // Filter by rank
        if ($request->rank) {
            $query->where('rank', $request->rank);
        }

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
                'reports_to_id' => $position->reports_to_id,
                'reports_to_name' => $position->reports_to_name,
                'supervises_count' => $position->supervises_count,
                'management_level' => $position->management_level,
                'organization_level' => $position->organization_level,
                'responsibilities' => $position->responsibilities,
                'qualifications' => $position->qualifications,
                'required_skills' => $position->required_skills,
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
                'rank' => $position->rank,
                'archived_at' => $position->archived_at,
                'created_at' => $position->created_at?->format('M d, Y h:i A'),
                'updated_at' => $position->updated_at?->format('M d, Y h:i A'),
            ];
        });

        return Inertia::render('Dashboard/HRM/Position', [
            'positionsData' => $positionsData,
            'filters' => $request->only(['search', 'department', 'managementLevel', 'status', 'positionStatus', 'rank']),
            'filterOptions' => [
                'departments' => $departments,
                'managementLevels' => $managementLevels,
                'rankOptions' => $rankOptions,
            ],
            'metrics' => [
                'active' => $activePositions,
                'totalApproved' => $totalApproved,
                'totalFilled' => $totalFilled,
                'totalVacant' => $totalVacant,
                'archived' => $archivedCount,
            ],
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'allPositions' => Position::whereNull('archived_at')
                ->orderBy('name')
                ->get(['id', 'name', 'code']),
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
            'allPositions' => $positions,
        ]);
    }

    /**
     * Store a newly created position.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
            'reports_to_id' => 'nullable|exists:positions,id',
            'management_level' => 'nullable|string|in:Executive,Senior Management,Middle Management,Supervisory,Individual Contributor',
            'organization_level' => 'nullable|integer|min:1|max:10',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'required_skills' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'overtime_eligible' => 'nullable|boolean',
            'approved_headcount' => 'nullable|integer|min:1',
            'required_training' => 'nullable|string',
            'required_certifications' => 'nullable|string',
            'required_equipment' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive,draft',
            'rank' => 'nullable|integer|min:1|max:10',
        ]);

        $validated['code'] = $this->generatePositionCode();
        $validated['created_by'] = Auth::id();
        $validated['filled_positions'] = 0;
        $validated['vacant_positions'] = $validated['approved_headcount'] ?? 1;
        $validated['status'] = $validated['status'] ?? 'active';

        $position = Position::create($validated);

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position created successfully. Code: ' . $position->code);
    }

    /**
     * Display the specified position.
     */
    public function show(Position $position)
    {
        $position->load(['department', 'reportsTo', 'subordinates', 'employees']);

        return Inertia::render('Dashboard/HRM/PositionShow', [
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

        return Inertia::render('Dashboard/HRM/Position', [
            'position' => $position->load(['department', 'reportsTo']),
            'departments' => $departments,
            'allPositions' => $positions,
        ]);
    }

    /**
     * Update the specified position.
     */
    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'department_id' => 'required|exists:departments,id',
            'reports_to_id' => 'nullable|exists:positions,id',
            'management_level' => 'nullable|string|in:Executive,Senior Management,Middle Management,Supervisory,Individual Contributor',
            'organization_level' => 'nullable|integer|min:1|max:10',
            'responsibilities' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'required_skills' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'overtime_eligible' => 'nullable|boolean',
            'approved_headcount' => 'nullable|integer|min:1',
            'required_training' => 'nullable|string',
            'required_certifications' => 'nullable|string',
            'required_equipment' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive,draft',
            'rank' => 'nullable|integer|min:1|max:10',
        ]);

        $validated['updated_by'] = Auth::id();

        // Recalculate vacant positions if headcount changed
        if (isset($validated['approved_headcount'])) {
            $validated['vacant_positions'] = $validated['approved_headcount'] - $position->filled_positions;
        }

        $position->update($validated);

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position updated successfully.');
    }

    /**
     * Remove the specified position.
     */
    public function destroy(Position $position)
    {
        if ($position->filled_positions > 0) {
            return redirect()
                ->route('hrm.workforce.positions.index')
                ->with('error', 'Cannot delete position with active employees.');
        }

        $position->delete();

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position deleted successfully.');
    }

    /**
     * Archive the specified position.
     */
    public function archive(Position $position)
    {
        $position->archive();

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position archived successfully.');
    }

    /**
     * Reactivate the specified position.
     */
    public function reactivate(Position $position)
    {
        $position->reactivate();

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position reactivated successfully.');
    }

    /**
     * Duplicate the specified position.
     */
    public function duplicate(Position $position)
    {
        $clone = $position->replicate();
        $clone->code = $this->generatePositionCode();
        $clone->name = $position->name . ' (Copy)';
        $clone->status = 'draft';
        $clone->filled_positions = 0;
        $clone->vacant_positions = $clone->approved_headcount;
        $clone->created_by = Auth::id();
        $clone->updated_by = null;
        $clone->archived_at = null;
        $clone->save();

        return redirect()
            ->route('hrm.workforce.positions.index')
            ->with('success', 'Position duplicated successfully.');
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

        $filename = 'positions_export_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($positions) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Code', 'Name', 'Department', 'Management Level', 
                'Salary Min', 'Salary Max', 'Headcount', 'Filled', 'Vacant', 'Status', 'Rank']);
            
            foreach ($positions as $position) {
                fputcsv($file, [
                    $position->code,
                    $position->name,
                    $position->department_name,
                    $position->management_level,
                    $position->salary_min,
                    $position->salary_max,
                    $position->approved_headcount,
                    $position->filled_positions,
                    $position->vacant_positions,
                    $position->status,
                    $position->rank,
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

    /**
     * Get position statistics.
     */
    public function stats()
    {
        $stats = [
            'total' => Position::whereNull('archived_at')->count(),
            'active' => Position::whereNull('archived_at')->where('status', 'active')->count(),
            'inactive' => Position::whereNull('archived_at')->where('status', 'inactive')->count(),
            'draft' => Position::whereNull('archived_at')->where('status', 'draft')->count(),
            'archived' => Position::whereNotNull('archived_at')->count(),
            'total_headcount' => Position::whereNull('archived_at')->sum('approved_headcount'),
            'total_filled' => Position::whereNull('archived_at')->sum('filled_positions'),
            'total_vacant' => Position::whereNull('archived_at')->sum('vacant_positions'),
            'by_department' => Position::whereNull('archived_at')
                ->select('department_id', DB::raw('count(*) as count'))
                ->groupBy('department_id')
                ->with('department')
                ->get()
                ->map(function ($item) {
                    return [
                        'department_name' => $item->department?->name ?? 'Unknown',
                        'count' => $item->count,
                    ];
                }),
            'by_management_level' => Position::select('management_level', DB::raw('count(*) as count'))
                ->whereNull('archived_at')
                ->groupBy('management_level')
                ->get(),
        ];

        return response()->json($stats);
    }
}