<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Interviews/InterviewsController.php
// PURPOSE: Applicant interviews management
// ============================================

namespace App\Http\Controllers\Applicant\Interviews;

use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterviewsController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        $interviews = Interview::with('interviewer')
            ->whereIn('application_id', $applicationIds)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get()
            ->map(fn (Interview $interview) => [
                'id' => $interview->id,
                'application_id' => $interview->application_id,
                'position' => $interview->position,
                'type' => $interview->type,
                'date' => $interview->date?->toDateString(),
                'start_time' => $interview->start_time,
                'end_time' => $interview->end_time,
                'location' => $interview->location,
                'meeting_link' => $interview->meeting_link,
                'notes' => $interview->notes,
                'interviewer' => $interview->interviewer?->name,
                'interviewer_id' => $interview->interviewer_id,
                'status' => $interview->status,
                'created_at' => $interview->created_at?->toISOString(),
                'updated_at' => $interview->updated_at?->toISOString(),
            ])
            ->values();

        return inertia('Dashboard/APPLICANTS/Interviews/index', [
            'interviews' => $interviews,
            'metrics' => [
                'total' => $interviews->count(),
                'scheduled' => $interviews->where('status', 'Scheduled')->count(),
                'completed' => $interviews->where('status', 'Completed')->count(),
                'cancelled' => $interviews->where('status', 'Cancelled')->count(),
            ],
        ]);
    }

    public function upcoming()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        $interviews = Interview::with('interviewer')
            ->whereIn('application_id', $applicationIds)
            ->upcoming()
            ->get()
            ->map(fn (Interview $interview) => $this->serialize($interview))
            ->values();

        return inertia('Dashboard/APPLICANTS/Interviews/index', [
            'interviews' => $interviews,
            'metrics' => [
                'total' => $interviews->count(),
                'scheduled' => $interviews->where('status', 'Scheduled')->count(),
                'completed' => $interviews->where('status', 'Completed')->count(),
                'cancelled' => $interviews->where('status', 'Cancelled')->count(),
            ],
        ]);
    }

    public function previous()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        $interviews = Interview::with('interviewer')
            ->whereIn('application_id', $applicationIds)
            ->where(function ($q) {
                $q->where('status', 'Completed')
                    ->orWhere('status', 'Cancelled')
                    ->orWhere('date', '<', now()->toDateString());
            })
            ->orderBy('date', 'desc')
            ->get()
            ->map(fn (Interview $interview) => $this->serialize($interview))
            ->values();

        return inertia('Dashboard/APPLICANTS/Interviews/index', [
            'interviews' => $interviews,
            'metrics' => [
                'total' => $interviews->count(),
                'scheduled' => $interviews->where('status', 'Scheduled')->count(),
                'completed' => $interviews->where('status', 'Completed')->count(),
                'cancelled' => $interviews->where('status', 'Cancelled')->count(),
            ],
        ]);
    }

    public function show($id)
    {
        $applicant = Auth::guard('applicant')->user();

        $interview = $this->findOwnedInterview($id, $applicant);

        return inertia('Dashboard/APPLICANTS/Interviews/index', [
            'interviews' => [$this->serialize($interview)],
            'focusInterviewId' => $interview->id,
        ]);
    }

    public function details($id)
    {
        $applicant = Auth::guard('applicant')->user();

        $interview = $this->findOwnedInterview($id, $applicant);

        return response()->json($this->serialize($interview));
    }

    public function calendar()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        $interviews = Interview::with('interviewer')
            ->whereIn('application_id', $applicationIds)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->map(fn (Interview $interview) => [
                'id' => $interview->id,
                'title' => trim(($interview->position ?? 'Interview') . ' - ' . ($interview->type ?? 'Interview')),
                'position' => $interview->position,
                'type' => $interview->type,
                'date' => $interview->date?->toDateString(),
                'start_time' => $interview->start_time,
                'end_time' => $interview->end_time,
                'status' => $interview->status,
                'interviewer' => $interview->interviewer?->name,
                'meeting_link' => $interview->meeting_link,
                'location' => $interview->location,
            ])
            ->values();

        return response()->json([
            'interviews' => $interviews,
            'total' => $interviews->count(),
            'upcoming' => $interviews->where('status', 'Scheduled')->values(),
        ]);
    }

    public function confirm($id)
    {
        $applicant = Auth::guard('applicant')->user();

        $interview = $this->findOwnedInterview($id, $applicant);

        if (in_array($interview->status, ['Completed', 'Cancelled'])) {
            return back()->with('error', "This interview has already been {$interview->status}.");
        }

        $interview->update([
            'status' => 'Scheduled',
            'notes' => trim(($interview->notes ?? '') . ' [Applicant confirmed attendance]'),
        ]);

        return back()->with('success', 'Interview confirmed successfully.');
    }

    public function reschedule(Request $request, $id)
    {
        $applicant = Auth::guard('applicant')->user();

        $interview = $this->findOwnedInterview($id, $applicant);

        $validated = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string|max:1000',
        ]);

        $interview->update([
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'] ?? $interview->end_time,
            'status' => 'Scheduled',
            'notes' => trim(($interview->notes ?? '') . ' ' . ($validated['reason'] ?? '') . ' [Applicant requested reschedule]'),
        ]);

        return back()->with('success', 'Interview rescheduled successfully. Please wait for the HR confirmation.');
    }

    public function cancel(Request $request, $id)
    {
        $applicant = Auth::guard('applicant')->user();

        $interview = $this->findOwnedInterview($id, $applicant);

        $validated = $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        $interview->update([
            'status' => 'Cancelled',
            'notes' => trim(($interview->notes ?? '') . ' ' . ($validated['reason'] ?? '') . ' [Applicant cancelled]'),
        ]);

        return back()->with('success', 'Interview cancelled successfully.');
    }

    /**
     * Find an interview belonging to the authenticated applicant.
     */
    private function findOwnedInterview($id, $applicant)
    {
        if (!$applicant) {
            abort(401);
        }

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        $interview = Interview::with('interviewer')
            ->where('id', $id)
            ->whereIn('application_id', $applicationIds)
            ->first();

        if (!$interview) {
            abort(404, 'Interview not found.');
        }

        return $interview;
    }

    /**
     * Serialize an interview into the shape consumed by the index page.
     */
    private function serialize(Interview $interview): array
    {
        return [
            'id' => $interview->id,
            'application_id' => $interview->application_id,
            'position' => $interview->position,
            'type' => $interview->type,
            'date' => $interview->date?->toDateString(),
            'start_time' => $interview->start_time,
            'end_time' => $interview->end_time,
            'location' => $interview->location,
            'meeting_link' => $interview->meeting_link,
            'notes' => $interview->notes,
            'interviewer' => $interview->interviewer?->name,
            'interviewer_id' => $interview->interviewer_id,
            'status' => $interview->status,
            'created_at' => $interview->created_at?->toISOString(),
            'updated_at' => $interview->updated_at?->toISOString(),
        ];
    }
}