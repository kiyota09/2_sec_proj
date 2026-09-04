<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/hrm/InterviewController.php
// PURPOSE: HRM - Manage candidate interviews
// ============================================

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Interview;
use App\Models\User;
use App\Notifications\InterviewScheduledNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class InterviewController extends Controller
{
    /**
     * Display a listing of all interviews.
     * GET /hrm/recruitment/interviews/list
     */
    public function index()
    {
        try {
            $interviews = Interview::with(['application', 'interviewer'])
                ->orderBy('date', 'desc')
                ->orderBy('start_time', 'desc')
                ->get();

            return response()->json($interviews);
        } catch (\Exception $e) {
            Log::error('Failed to fetch interviews: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to fetch interviews'
            ], 500);
        }
    }

    /**
     * Get upcoming interviews.
     * GET /hrm/recruitment/interviews/upcoming
     */
    public function upcoming()
    {
        try {
            $interviews = Interview::with(['application', 'interviewer'])
                ->upcoming()
                ->get();

            return response()->json($interviews);
        } catch (\Exception $e) {
            Log::error('Failed to fetch upcoming interviews: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to fetch upcoming interviews'
            ], 500);
        }
    }

    /**
     * Store a newly created interview.
     * POST /hrm/recruitment/interviews
     */
    public function store(Request $request)
    {
        try {
            Log::info('📥 Interview scheduling request received', [
                'all_data' => $request->all()
            ]);

            $validated = $request->validate([
                'application_id' => 'required|exists:applicant_applications,id',
                'candidate_name' => 'required|string|max:255',
                'position' => 'required|string|max:255',
                'type' => 'required|string|in:Initial Interview,Technical Interview,Final Interview',
                'method' => 'required|string|in:Online,Onsite',
                'location' => 'nullable|string|max:255|required_if:method,Onsite',
                'meeting_link' => 'nullable|url|required_if:method,Online',
                'date' => 'required|date|after_or_equal:today',
                'start_time' => 'required|string',
                'end_time' => 'required|string',
                'interviewer_id' => 'nullable|exists:users,id',
                'notes' => 'nullable|string|max:5000',
                'status' => 'nullable|string|in:Scheduled,Completed,Cancelled,No Show,Rescheduled',
            ]);

            // Validate that end time is after start time
            if ($validated['start_time'] >= $validated['end_time']) {
                return response()->json([
                    'message' => 'End time must be after start time.'
                ], 422);
            }

            DB::beginTransaction();

            // Create the interview record - FIX: Ensure all fields are included
            $interview = Interview::create([
                'application_id' => $validated['application_id'],
                'candidate_name' => $validated['candidate_name'],
                'position' => $validated['position'],
                'type' => $validated['type'],
                'method' => $validated['method'],
                'location' => $validated['location'] ?? ($validated['method'] === 'Onsite' ? 'HR Office' : null),
                'meeting_link' => $validated['meeting_link'] ?? null,
                'date' => $validated['date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'interviewer_id' => $validated['interviewer_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? 'Scheduled',
                'created_by' => Auth::id(),
            ]);

            Log::info('✅ Interview record created', ['interview_id' => $interview->id]);

            // Update the application status to "Interview Scheduled"
            $application = ApplicantApplication::with(['jobPosting'])->find($validated['application_id']);
            if ($application) {
                // FIX: Update status to "Interview Scheduled" instead of "Interview"
                $application->status = 'Interview Scheduled';
                $application->save();
                Log::info('✅ Application status updated to Interview Scheduled', [
                    'application_id' => $application->id
                ]);
            }

            // Send in-app notification to the applicant
            $notificationSent = false;
            if ($application && $application->applicant_account_id) {
                $applicant = \App\Models\hrm\ApplicantAccount::find($application->applicant_account_id);
                if ($applicant) {
                    try {
                        $applicant->notify(new InterviewScheduledNotification($interview, $application));
                        $notificationSent = true;
                        
                        Log::info('📧 In-app interview notification sent to applicant', [
                            'applicant_id' => $applicant->id,
                            'applicant_email' => $applicant->email,
                            'application_id' => $application->id,
                            'interview_id' => $interview->id
                        ]);
                    } catch (\Exception $e) {
                        Log::error('❌ Failed to send notification: ' . $e->getMessage(), [
                            'applicant_id' => $applicant->id,
                            'trace' => $e->getTraceAsString()
                        ]);
                    }
                } else {
                    Log::warning('⚠️ Applicant account not found for application', [
                        'application_id' => $application->id,
                        'applicant_account_id' => $application->applicant_account_id
                    ]);
                }
            } else {
                Log::warning('⚠️ No applicant account associated with application', [
                    'application_id' => $application->id,
                    'applicant_account_id' => $application->applicant_account_id ?? null
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Interview scheduled successfully.',
                'data' => $interview,
                'notification_sent' => $notificationSent
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ Validation failed: ' . json_encode($e->errors()));
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Failed to schedule interview: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'message' => 'Failed to schedule interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific interview
     * GET /hrm/recruitment/interviews/{id}
     */
    public function show($id)
    {
        try {
            $interview = Interview::with(['application', 'interviewer'])->findOrFail($id);
            return response()->json($interview);
        } catch (\Exception $e) {
            Log::error('Failed to fetch interview: ' . $e->getMessage());
            return response()->json([
                'message' => 'Interview not found'
            ], 404);
        }
    }

    /**
     * Update an interview
     * PUT /hrm/recruitment/interviews/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $interview = Interview::findOrFail($id);

            $validated = $request->validate([
                'type' => 'nullable|string|in:Initial Interview,Technical Interview,Final Interview',
                'method' => 'nullable|string|in:Online,Onsite',
                'location' => 'nullable|string|max:255',
                'meeting_link' => 'nullable|url',
                'date' => 'nullable|date|after_or_equal:today',
                'start_time' => 'nullable|string',
                'end_time' => 'nullable|string',
                'interviewer_id' => 'nullable|exists:users,id',
                'notes' => 'nullable|string|max:5000',
                'status' => 'nullable|string|in:Scheduled,Completed,Cancelled,No Show,Rescheduled',
                'result' => 'nullable|string|in:Passed,Failed,Pending',
                'evaluation' => 'nullable|string|max:5000',
            ]);

            DB::beginTransaction();

            // If status is changing to Completed, update application status
            if (isset($validated['status']) && $validated['status'] === 'Completed') {
                $application = $interview->application;
                if ($application) {
                    $application->status = 'Interviewed';
                    $application->save();
                    Log::info('✅ Application status updated to Interviewed', [
                        'application_id' => $application->id
                    ]);
                }
            }

            // If result is Passed, update application status to Selected
            if (isset($validated['result']) && $validated['result'] === 'Passed') {
                $application = $interview->application;
                if ($application) {
                    $application->status = 'Selected';
                    $application->save();
                    Log::info('✅ Application status updated to Selected', [
                        'application_id' => $application->id
                    ]);
                }
            }

            $interview->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Interview updated successfully.',
                'data' => $interview
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update interview: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Failed to update interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel an interview
     * POST /hrm/recruitment/interviews/{id}/cancel
     */
    public function cancel($id)
    {
        try {
            $interview = Interview::findOrFail($id);
            
            $interview->status = 'Cancelled';
            $interview->save();

            // Update application status back to Shortlisted
            if ($interview->application_id) {
                $application = ApplicantApplication::find($interview->application_id);
                if ($application && $application->status === 'Interview Scheduled') {
                    $application->status = 'Shortlisted';
                    $application->save();
                    Log::info('✅ Application status reverted to Shortlisted', [
                        'application_id' => $application->id
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Interview cancelled successfully.',
                'data' => $interview
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to cancel interview: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to cancel interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete an interview
     * POST /hrm/recruitment/interviews/{id}/complete
     */
    public function complete(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'result' => 'required|in:Passed,Failed',
                'evaluation' => 'nullable|string|max:5000',
            ]);

            $interview = Interview::findOrFail($id);
            
            $interview->status = 'Completed';
            $interview->result = $validated['result'];
            $interview->evaluation = $validated['evaluation'] ?? null;
            $interview->save();

            // Update application status
            $application = $interview->application;
            if ($application) {
                if ($validated['result'] === 'Passed') {
                    $application->status = 'Selected';
                } else {
                    $application->status = 'Rejected';
                }
                $application->save();
                Log::info('✅ Application status updated', [
                    'application_id' => $application->id,
                    'new_status' => $application->status
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Interview marked as completed.',
                'data' => $interview
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to complete interview: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to complete interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reschedule an interview
     * POST /hrm/recruitment/interviews/{id}/reschedule
     */
    public function reschedule(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'date' => 'required|date|after_or_equal:today',
                'start_time' => 'required|string',
                'end_time' => 'required|string',
                'notes' => 'nullable|string|max:5000',
            ]);

            $interview = Interview::findOrFail($id);
            
            $interview->date = $validated['date'];
            $interview->start_time = $validated['start_time'];
            $interview->end_time = $validated['end_time'];
            $interview->status = 'Rescheduled';
            if (isset($validated['notes'])) {
                $interview->notes = $validated['notes'];
            }
            $interview->save();

            // Update application status
            if ($interview->application_id) {
                $application = ApplicantApplication::find($interview->application_id);
                if ($application) {
                    $application->status = 'Interview Scheduled';
                    $application->save();
                    Log::info('✅ Application status updated to Interview Scheduled', [
                        'application_id' => $application->id
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Interview rescheduled successfully.',
                'data' => $interview
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to reschedule interview: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to reschedule interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available interviewers
     * GET /hrm/recruitment/interviewers
     */
    public function getInterviewers()
    {
        try {
            // Get users who can conduct interviews
            $interviewers = User::where('is_active', true)
                ->select('id', 'name', 'email')
                ->get();

            // If users don't have a 'name' field, use email or create a display name
            $interviewers = $interviewers->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name ?? $user->email ?? 'User ' . $user->id,
                    'email' => $user->email,
                ];
            });

            Log::info('✅ Interviewers fetched', ['count' => $interviewers->count()]);

            return response()->json($interviewers);
        } catch (\Exception $e) {
            Log::error('Failed to fetch interviewers: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to fetch interviewers'
            ], 500);
        }
    }
}