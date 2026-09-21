<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Onboarding/OnboardingController.php
// PURPOSE: Applicant portal onboarding dashboard. Applicants only ever see
// their OWN applicant-visible items and activities — never HR-internal
// sections, review metadata or private notes.
// ============================================

namespace App\Http\Controllers\Applicant\Onboarding;

use App\Enums\ApplicationStatus;
use App\Enums\OnboardingInputType;
use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\OnboardingActivity;
use App\Models\hrm\OnboardingItem;
use App\Models\hrm\OnboardingRecord;
use App\Services\Onboarding\OnboardingActivityService;
use App\Services\Onboarding\OnboardingItemService;
use App\Services\Onboarding\OnboardingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    public function __construct(
        protected OnboardingService $service,
        protected OnboardingItemService $itemService,
        protected OnboardingActivityService $activityService,
    )
    {
    }

    public function index()
    {
        $applicant = auth('applicant')->user();

        $application = ApplicantApplication::with([
            'jobPosting.position.department',
            'applicantAccount.profile',
        ])->where('applicant_account_id', $applicant->id)
            ->whereIn('status', [ApplicationStatus::Onboarding->value, ApplicationStatus::Onboard->value])
            ->orderByDesc('created_at')
            ->first();

        if (!$application) {
            return Inertia::render('Dashboard/APPLICANTS/Onboarding/index', [
                'active' => false,
                'toast' => null,
            ]);
        }

        $onboarding = $this->service->ensureForApplication($application);

        return Inertia::render('Dashboard/APPLICANTS/Onboarding/index', [
            'active' => true,
            'onboarding' => $this->toPayload($application, $onboarding),
        ]);
    }

    /**
     * Applicant submits an onboarding item. Accepts a file (Document Upload)
     * or a value (Text/Number/Date/Checkbox/Acknowledgement/Signature/Form).
     * Every submission creates a NEW row preserving the full history.
     */
    public function submitItem(Request $request, OnboardingItem $item)
    {
        $applicant = auth('applicant')->user();
        $onboarding = $item->onboarding;
        $application = $onboarding->application;

        if ((int) $application->applicant_account_id !== (int) $applicant->id) {
            abort(403, 'You are not allowed to submit for this onboarding.');
        }

        if (!in_array($application->status, [ApplicationStatus::Onboarding->value, ApplicationStatus::Onboard->value], true)) {
            abort(422, 'This application is no longer in the onboarding stage.');
        }

        if (!$item->applicant_visible) {
            abort(403, 'This item is internal and cannot be submitted by the applicant.');
        }

        $payload = ['applicant_id' => $applicant->id, 'notes' => $request->input('notes')];

        $isFileInput = $item->input_type === OnboardingInputType::DocumentUpload->value;

        if ($isFileInput) {
            $validated = $request->validate([
                'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'notes' => 'nullable|string|max:1000',
            ]);

            $file = $request->file('file');
            $filename = 'item-' . $item->id . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('onboarding/items', $filename, 'public');

            $payload['file_path'] = $path;
            $payload['original_name'] = $file->getClientOriginalName();
            $payload['value'] = null;
        } else {
            $validated = $request->validate($this->valueRules($item));
            $payload['value'] = $validated['value'] ?? null;
            $payload['file_path'] = null;
            $payload['original_name'] = null;
        }

        $this->itemService->submit($item, $payload);

        return redirect()->back()->with('success', 'Submission saved. It will be reviewed by HR.');
    }

    protected function valueRules(OnboardingItem $item): array
    {
        return match ($item->input_type) {
            OnboardingInputType::Text->value, OnboardingInputType::Form->value => [
                'value' => 'required|string|max:5000',
            ],
            OnboardingInputType::Number->value => [
                'value' => 'required|numeric',
            ],
            OnboardingInputType::Date->value => [
                'value' => 'required|date',
            ],
            OnboardingInputType::Checkbox->value, OnboardingInputType::Acknowledgement->value, OnboardingInputType::Signature->value => [
                'value' => 'required|boolean',
            ],
            default => ['value' => 'required|string|max:5000'],
        };
    }

    // ============================================
    // HELPERS
    // ============================================

    /**
     * Applicant RSVPs that they will attend a scheduled, applicant-visible
     * activity. Records attendance_status = Confirmed.
     */
    public function confirmAttendance(Request $request, OnboardingActivity $activity)
    {
        $applicant = auth('applicant')->user();
        $onboarding = $activity->onboarding;
        $application = $onboarding->application;

        if ((int) $application->applicant_account_id !== (int) $applicant->id) {
            abort(403, 'You are not allowed to confirm attendance for this activity.');
        }

        if (!in_array($application->status, [ApplicationStatus::Onboarding->value, ApplicationStatus::Onboard->value], true)) {
            abort(422, 'This application is no longer in the onboarding stage.');
        }

        if (!$activity->applicant_visible) {
            abort(403, 'This activity is internal and not part of your schedule.');
        }

        if (in_array($activity->status, [
            OnboardingActivity::STATUS_COMPLETED,
            OnboardingActivity::STATUS_CANCELLED,
            OnboardingActivity::STATUS_NO_SHOW,
        ], true)) {
            abort(422, 'Attendance can no longer be confirmed for this activity.');
        }

        $this->activityService->confirmAttendance($activity);

        return redirect()->back()->with('success', 'Attendance confirmed. See you there!');
    }

    protected function toPayload(ApplicantApplication $application, OnboardingRecord $onboarding): array
    {
        $profile = $application->applicantAccount?->profile;
        $jobPosting = $application->jobPosting;
        $position = $jobPosting?->position;

        $visibleItems = $onboarding->items()
            ->with('latestSubmission')
            ->where('applicant_visible', true)
            ->orderBy('sort_order')
            ->get();

        $groups = [];
        foreach ($visibleItems as $item) {
            $groups[$item->category][] = $this->service->itemPayload($item);
        }

        $categoryOrder = ['Applicant Requirements' => 0, 'HR Processing' => 1, 'Company Preparation' => 2];
        uksort($groups, fn ($a, $b) => ($categoryOrder[$a] ?? 99) <=> ($categoryOrder[$b] ?? 99));

        $activities = $onboarding->activities()
            ->where('applicant_visible', true)
            ->orderBy('schedule_date')
            ->get()
            ->map(fn ($activity) => $this->service->activityPayload($activity));

        return [
            'id' => $onboarding->id,
            'application_id' => $application->id,
            'name' => trim(($profile?->first_name ?: $application->first_name) . ' ' . ($profile?->last_name ?: $application->last_name)),
            'position' => $jobPosting?->title ?: $position?->name,
            'department' => $jobPosting?->department ?: $position?->department?->name,
            'status' => $onboarding->status,
            'template' => $onboarding->template_label,
            'start_date' => $onboarding->start_date?->format('Y-m-d'),
            'expected_start_date' => $onboarding->expected_start_date?->format('Y-m-d'),
            'expected_completion_date' => $onboarding->expected_completion_date?->format('Y-m-d'),
            'work_location' => $onboarding->work_location ?: $jobPosting?->work_location,
            'work_schedule' => $onboarding->work_schedule ?: $jobPosting?->work_schedule,
            'assigned_manager' => $onboarding->assigned_manager ?: $jobPosting?->hiring_manager,
            'progress' => $this->service->progress($onboarding),
            'sections' => $groups,
            'activities' => $activities,
        ];
    }
}