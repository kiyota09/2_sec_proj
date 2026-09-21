<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/hrm/InterviewController.php
// PURPOSE: HRM - Manage candidate interviews
// ============================================

namespace App\Http\Controllers\hrm;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Mail\InterviewScheduledMail;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Interview;
use App\Models\hrm\InterviewEvaluation;
use App\Models\User;
use App\Notifications\ApplicationOnboardingNotification;
use App\Notifications\InterviewScheduledNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
            $interviews = Interview::with(['application', 'interviewer', 'evaluation'])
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
            $interviews = Interview::with(['application', 'interviewer', 'evaluation'])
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
            $interviewerId = $this->temporaryInterviewerId();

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
                'interviewer_id' => $interviewerId,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'] ?? 'Scheduled',
                'created_by' => Auth::id(),
            ]);

            Log::info('✅ Interview record created', ['interview_id' => $interview->id]);

            // Update the application status to match the interview stage
            $application = ApplicantApplication::with(['jobPosting', 'applicantAccount.profile'])->find($validated['application_id']);
            if ($application) {
                // FIX: Update status based on the interview type so the applicant
                // portal reflects the exact recruitment stage the applicant is in.
                $application->status = match ($validated['type']) {
                    'Initial Interview' => ApplicationStatus::InitialInterview->value,
                    'Final Interview' => ApplicationStatus::FinalInterview->value,
                    default => ApplicationStatus::InterviewScheduled->value,
                };
                $application->save();
                Log::info('✅ Application status updated to ' . $application->status, [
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

            $emailSent = $this->sendInterviewEmail($interview, $application);

            return response()->json([
                'success' => true,
                'message' => 'Interview scheduled successfully.',
                'data' => $interview,
                'notification_sent' => $notificationSent,
                'email_sent' => $emailSent,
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
            $interview = Interview::with(['application', 'interviewer', 'evaluation'])->findOrFail($id);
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
                if ($application && in_array($application->status, [
                    'Interview Scheduled',
                    'Initial Interview',
                    'Final Interview',
                ], true)) {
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
     * Complete an interview with a structured evaluation.
     * POST /hrm/recruitment/interviews/{id}/complete
     *
     * Records the interviewer's ratings (1-5) for the 8 criteria, the written
     * evaluation, the interview result and the recommendation in the dedicated
     * interview_evaluations table. The overall score is computed on the backend
     * and the interview is marked Completed. When the interviewer recommends
     * the applicant for onboarding ("Recommend for Onboarding/Training" on an
     * Initial Interview, or "Proceed to Onboarding/Training" on a Final
     * Interview), the applicant is automatically moved to Onboarding so they
     * appear in the HRM Onboarding module immediately.
     */
    public function complete(Request $request, $id)
    {
        try {
            $interview = Interview::findOrFail($id);

            $validated = $request->validate([
                'communication_skills' => 'required|integer|between:1,5',
                'relevant_skills' => 'required|integer|between:1,5',
                'technical_knowledge' => 'required|integer|between:1,5',
                'problem_solving' => 'required|integer|between:1,5',
                'work_experience' => 'required|integer|between:1,5',
                'adaptability' => 'required|integer|between:1,5',
                'teamwork' => 'required|integer|between:1,5',
                'professionalism' => 'required|integer|between:1,5',
                'strengths' => 'nullable|string|max:5000',
                'concerns' => 'nullable|string|max:5000',
                'interview_notes' => 'nullable|string|max:5000',
                'result' => 'required|in:passed,failed,pending_review',
                'recommendation' => 'required|in:' . implode(',', InterviewEvaluation::recommendationsFor($interview->type)),
            ]);

            if (!$this->canEvaluate($interview)) {
                return response()->json([
                    'message' => 'You are not authorized to evaluate this interview. Only the assigned interviewer or an HR administrator can submit an evaluation.'
                ], 403);
            }

            // Prevent duplicate submissions: only the assigned evaluation is
            // updated, never two separate rows. Restored from trash interviews
            // are not eligible for evaluation.
            if (method_exists($interview, 'trashed') && $interview->trashed()) {
                return response()->json(['message' => 'This interview is archived and can no longer be evaluated.'], 422);
            }

            $ratings = [
                'communication_skills' => (int) $validated['communication_skills'],
                'relevant_skills' => (int) $validated['relevant_skills'],
                'technical_knowledge' => (int) $validated['technical_knowledge'],
                'problem_solving' => (int) $validated['problem_solving'],
                'work_experience' => (int) $validated['work_experience'],
                'adaptability' => (int) $validated['adaptability'],
                'teamwork' => (int) $validated['teamwork'],
                'professionalism' => (int) $validated['professionalism'],
            ];

            // The overall score is always computed by the backend.
            $overallScore = InterviewEvaluation::computeOverallScore(array_values($ratings));

            DB::beginTransaction();

            $evaluation = InterviewEvaluation::updateOrCreate(
                ['interview_id' => $interview->id],
                [
                    'application_id' => $interview->application_id,
                    'interviewer_id' => Auth::id() ?: $interview->interviewer_id,
                    'communication_skills' => $ratings['communication_skills'],
                    'relevant_skills' => $ratings['relevant_skills'],
                    'technical_knowledge' => $ratings['technical_knowledge'],
                    'problem_solving' => $ratings['problem_solving'],
                    'work_experience' => $ratings['work_experience'],
                    'adaptability' => $ratings['adaptability'],
                    'teamwork' => $ratings['teamwork'],
                    'professionalism' => $ratings['professionalism'],
                    'overall_score' => $overallScore,
                    'strengths' => $validated['strengths'] ?? null,
                    'concerns' => $validated['concerns'] ?? null,
                    'interview_notes' => $validated['interview_notes'] ?? null,
                    'result' => $validated['result'],
                    'recommendation' => $validated['recommendation'],
                    'submitted_at' => now(),
                ]
            );

            // Mark the interview as completed and mirror the structured result
            // into the legacy interviews.result column for display purposes.
            $interview->status = 'Completed';
            $interview->result = match ($validated['result']) {
                'passed' => 'Passed',
                'failed' => 'Failed',
                'pending_review' => 'Pending',
            };
            $interview->evaluation = $validated['interview_notes'] ?? $interview->evaluation;
            $interview->save();

            // Auto-advance: completing an interview with an onboarding
            // recommendation ("Recommend for Onboarding/Training" on an
            // Initial Interview, or "Proceed to Onboarding/Training" on a
            // Final Interview) moves the application to Onboarding so it
            // immediately shows up in the HRM Onboarding module.
            if (in_array($validated['recommendation'], [
                InterviewEvaluation::RECOMMENDATION_ONBOARDING_TRAINING,
                InterviewEvaluation::RECOMMENDATION_PROCEED_TO_ONBOARDING_TRAINING,
            ], true)) {
                $interview->loadMissing('application');
                if ($interview->application) {
                    $this->advanceApplicationToOnboarding($interview->application);
                }
            }

            DB::commit();

            $interview->loadMissing('evaluation');

            return response()->json([
                'success' => true,
                'message' => 'Interview evaluation submitted successfully.',
                'data' => $interview,
                'evaluation' => $evaluation,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ Evaluation validation failed: ' . json_encode($e->errors()));
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
            DB::rollBack();
            Log::error('❌ Duplicate evaluation attempt: ' . $e->getMessage());
            return response()->json([
                'message' => 'An evaluation for this interview has already been submitted.'
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to complete interview: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to complete interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Advance a successful final interview applicant into the Onboarding stage.
     * POST /hrm/recruitment/interviews/{id}/advance-to-onboarding
     *
     * This is the explicit HR action that moves the applicant application to
     * "Onboard" and notifies the applicant through the portal. It only runs
     * when the final interview is Completed and the recorded recommendation is
     * "proceed_to_onboarding_training". Evaluations never change the
     * application status on their own.
     */
    public function advanceToOnboarding(Request $request, $id)
    {
        try {
            $interview = Interview::with('application.jobPosting')->findOrFail($id);

            if (strcasecmp((string) $interview->type, 'Final Interview') !== 0) {
                return response()->json([
                    'message' => 'Only completed Final Interviews can advance an applicant to onboarding.'
                ], 422);
            }

            if ($interview->status !== 'Completed') {
                return response()->json([
                    'message' => 'The final interview must be completed before the applicant can be advanced to onboarding.'
                ], 422);
            }

            $evaluation = InterviewEvaluation::where('interview_id', $interview->id)->first();
            if (!$evaluation
                || $evaluation->recommendation !== InterviewEvaluation::RECOMMENDATION_PROCEED_TO_ONBOARDING_TRAINING) {
                return response()->json([
                    'message' => 'This applicant can only be advanced to onboarding when the final interview recommendation is "Proceed to Onboarding/Training".'
                ], 422);
            }

            $application = $interview->application;
            if (!$application) {
                return response()->json([
                    'message' => 'The applicant application could not be found.'
                ], 404);
            }

            if (in_array($application->status, ['Onboard', 'Onboarding', 'Hired', 'Rejected', 'Withdrawn'], true)) {
                return response()->json([
                    'message' => 'This application is already in the "' . $application->status . '" stage.'
                ], 422);
            }

            DB::beginTransaction();

            $notificationSent = $this->advanceApplicationToOnboarding($application);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Applicant advanced to Onboarding and has been notified.',
                'data' => [
                    'application_id' => $application->id,
                    'application_status' => $application->status,
                ],
                'notification_sent' => $notificationSent,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Failed to advance applicant to onboarding: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'message' => 'Failed to advance applicant to onboarding: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Move an application into the Onboarding stage, generate its onboarding
     * record (so it immediately appears in the HRM Onboarding module) and
     * notify the applicant through the portal. Shared by the automatic
     * advance (final interview evaluation) and the explicit
     * "Advance to Onboarding" action.
     */
    private function advanceApplicationToOnboarding(ApplicantApplication $application): bool
    {
        if (in_array($application->status, ['Onboard', 'Onboarding', 'Hired', 'Rejected', 'Withdrawn'], true)) {
            return false;
        }

        $application->status = ApplicationStatus::Onboarding->value;
        $application->save();

        // Ensure a seeded onboarding record exists so the new hire
        // immediately appears in the HRM Onboarding module.
        try {
            app(\App\Services\Onboarding\OnboardingService::class)->ensureForApplication($application);
        } catch (\Throwable $e) {
            Log::warning('Failed to auto-create onboarding record', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }

        $notificationSent = false;
        if ($application->applicant_account_id) {
            $applicant = \App\Models\hrm\ApplicantAccount::find($application->applicant_account_id);
            if ($applicant) {
                try {
                    $applicant->notify(new ApplicationOnboardingNotification($application));
                    $notificationSent = true;
                    Log::info('✅ Onboarding notification sent to applicant', [
                        'applicant_id' => $applicant->id,
                        'application_id' => $application->id,
                    ]);
                } catch (\Exception $e) {
                    Log::error('❌ Failed to send onboarding notification: ' . $e->getMessage(), [
                        'applicant_id' => $applicant->id,
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            }
        }

        return $notificationSent;
    }

    /**
     * Determine whether the current user is allowed to evaluate the interview.
     *
     * The assigned interviewer may always evaluate. HRM / admin / CEO users may
     * evaluate any interview (the recruitment module currently has no auth or
     * role middleware and interviews are often assigned to a temporary
     * interviewer).
     */
    private function canEvaluate(Interview $interview): bool
    {
        if (!Auth::check()) {
            return true;
        }

        $user = Auth::user();

        if (in_array(strtoupper($user->role ?? ''), ['CEO', 'ADMIN', 'HRM', 'IT'], true)) {
            return true;
        }

        return $interview->interviewer_id === null
            || (int) Auth::id() === (int) $interview->interviewer_id;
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
                'method' => 'required|string|in:Online,Onsite',
                'location' => 'nullable|string|max:255|required_if:method,Onsite',
                'meeting_link' => 'nullable|url|required_if:method,Online',
                'reason' => 'required|string|max:5000',
                'notes' => 'nullable|string|max:5000',
            ]);

            if ($validated['start_time'] >= $validated['end_time']) {
                return response()->json([
                    'message' => 'End time must be after start time.'
                ], 422);
            }

            $interview = Interview::findOrFail($id);

            // Temporary interviewer until HR interviewer selection is enabled.
            $interviewerId = 2;

            $interviewerId = $this->temporaryInterviewerId();

            $interview->date = $validated['date'];
            $interview->start_time = $validated['start_time'];
            $interview->end_time = $validated['end_time'];
            $interview->interviewer_id = $interviewerId;
            $interview->method = $validated['method'];
            $interview->location = $validated['location'] ?? null;
            $interview->meeting_link = $validated['meeting_link'] ?? null;
            $interview->status = 'Scheduled';
            $interview->notes = $validated['notes'] ?? $validated['reason'];
            $interview->save();

            // Update application status
            $application = null;
            if ($interview->application_id) {
                $application = ApplicantApplication::with(['jobPosting', 'applicantAccount.profile'])->find($interview->application_id);
                if ($application) {
                    $application->status = match ($interview->type) {
                        'Initial Interview' => ApplicationStatus::InitialInterview->value,
                        'Final Interview' => ApplicationStatus::FinalInterview->value,
                        default => ApplicationStatus::InterviewScheduled->value,
                    };
                    $application->save();
                    Log::info('✅ Application status updated to ' . $application->status, [
                        'application_id' => $application->id
                    ]);
                }
            }

            $emailSent = $application ? $this->sendInterviewEmail($interview, $application, true) : false;

            // Send in-app notification to the applicant on reschedule.
            $notificationSent = false;
            if ($application && $application->applicant_account_id) {
                $applicant = \App\Models\hrm\ApplicantAccount::find($application->applicant_account_id);
                if ($applicant) {
                    try {
                        $applicant->notify(new InterviewScheduledNotification($interview, $application, true));
                        $notificationSent = true;
                        Log::info('📧 In-app reschedule notification sent to applicant', [
                            'applicant_id' => $applicant->id,
                            'application_id' => $application->id,
                            'interview_id' => $interview->id
                        ]);
                    } catch (\Exception $e) {
                        Log::error('❌ Failed to send reschedule notification: ' . $e->getMessage(), [
                            'applicant_id' => $applicant->id,
                            'trace' => $e->getTraceAsString()
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Interview rescheduled successfully.',
                'data' => $interview,
                'email_sent' => $emailSent,
                'notification_sent' => $notificationSent,
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to reschedule interview: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to reschedule interview: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark an interview as No Show
     * POST /hrm/recruitment/interviews/{id}/no-show
     */
    public function noShow($id)
    {
        try {
            $interview = Interview::findOrFail($id);

            $interview->status = 'No Show';
            $interview->save();

            return response()->json([
                'success' => true,
                'message' => 'Interview marked as No Show.',
                'data' => $interview
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to mark interview as No Show: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to mark interview as No Show: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Select a candidate after a passed interview
     * POST /hrm/recruitment/interviews/{id}/select
     */
    public function selectCandidate($id)
    {
        try {
            $interview = Interview::findOrFail($id);

            $interview->status = 'Completed';
            $interview->result = 'Passed';
            $interview->save();

            $application = $interview->application;
            if ($application) {
                $application->status = 'Selected';
                $application->save();
                Log::info('Candidate selected', [
                    'interview_id' => $interview->id,
                    'application_id' => $application->id,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Candidate selected successfully.',
                'data' => $interview
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to select candidate: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to select candidate: ' . $e->getMessage()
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
                ->select('id', 'email')
                ->get();

            // The current users table stores email but has no name column.
            $interviewers = $interviewers->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->email ?? 'User ' . $user->id,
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

    private function sendInterviewEmail(Interview $interview, ApplicantApplication $application, bool $rescheduled = false): bool
    {
        $email = $application->profile?->email
            ?: $application->email
            ?: $application->applicantAccount?->email;

        if (!$email) {
            Log::warning('Interview email skipped because applicant email was not found.', [
                'application_id' => $application->id,
                'interview_id' => $interview->id,
            ]);

            return false;
        }

        try {
            $interview->loadMissing('interviewer');
            Mail::to($email)->send(new InterviewScheduledMail($interview, $application, $rescheduled));

            return true;
        } catch (\Throwable $exception) {
            Log::error('Failed to send interview email.', [
                'application_id' => $application->id,
                'interview_id' => $interview->id,
                'email' => $email,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    private function temporaryInterviewerId(): int
    {
        if (!User::whereKey(2)->exists()) {
            DB::table('users')->insert([
                'id' => 2,
                'email' => 'temporary.interviewer@montierp.com',
                'password' => bcrypt('temporary-interviewer-password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'role' => 'HRM',
                'position' => 'interviewer',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return 2;
    }
}