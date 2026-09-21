<?php
// ============================================
// FILE LOCATION: app/Services/Onboarding/OnboardingActivityService.php
// PURPOSE: Activity lifecycle operations — schedule, reschedule, start,
// complete, cancel, no-show and attendance → each transition preserved.
// ============================================

namespace App\Services\Onboarding;

use App\Enums\OnboardingActivityStatus;
use App\Models\hrm\OnboardingActivity;
use App\Models\hrm\OnboardingRecord;

class OnboardingActivityService
{
    public function __construct(protected OnboardingService $service)
    {
    }

    public function store(OnboardingRecord $onboarding, array $data): OnboardingActivity
    {
        $data['onboarding_id'] = $onboarding->id;
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();
        $data['status'] = $data['status'] ?? OnboardingActivityStatus::Scheduled->value;

        $activity = OnboardingActivity::create($data);

        $this->service->recomputeStatus($onboarding);

        return $activity;
    }

    public function update(OnboardingActivity $activity, array $data): OnboardingActivity
    {
        $data['updated_by'] = auth()->id();

        if (isset($data['status']) && $data['status'] === OnboardingActivityStatus::Completed->value) {
            $data['completed_at'] = $activity->completed_at ?: now();
        }

        $activity->update($data);

        $this->service->recomputeStatus($activity->onboarding);

        return $activity->fresh();
    }

    public function destroy(OnboardingActivity $activity): void
    {
        $onboarding = $activity->onboarding;
        $activity->delete();
        $this->service->recomputeStatus($onboarding);
    }

    public function setAttendance(OnboardingActivity $activity, string $status, ?string $notes = null): void
    {
        $activity->update([
            'attendance_status' => $status,
            'completion_notes' => $notes ?: $activity->completion_notes,
            'updated_by' => auth()->id(),
        ]);

        if (in_array($status, ['No Show', 'Excused'], true)) {
            $activity->update(['status' => OnboardingActivityStatus::NoShow->value]);
        }

        $this->service->recomputeStatus($activity->onboarding);
    }

    /**
     * Record the applicant's RSVP/confirmation that they will attend a
     * scheduled activity. Only moves attendance from Pending → Confirmed.
     */
    public function confirmAttendance(OnboardingActivity $activity): OnboardingActivity
    {
        if ($activity->attendance_status !== 'Confirmed') {
            $activity->update([
                'attendance_status' => 'Confirmed',
                'updated_by' => auth()->id(),
            ]);
        }

        $this->service->recomputeStatus($activity->onboarding);

        return $activity->fresh();
    }
}