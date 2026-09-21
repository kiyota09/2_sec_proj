<?php

namespace App\Services\Recruitment;

use App\Enums\ApplicationStatus;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\ApplicationScreening;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ApplicationWorkflowService
{
    public function startScreening(ApplicantApplication $application): ApplicationScreening
    {
        return DB::transaction(function () use ($application): ApplicationScreening {
            $actorId = $this->authenticatedActorId();
            $this->transition($application, ApplicationStatus::Screening);

            return ApplicationScreening::create([
                'application_id' => $application->id,
                'screened_by' => $actorId,
                'resume_reviewed' => false,
                'education_verified' => false,
                'work_experience_reviewed' => false,
                'skills_reviewed' => false,
                'qualifications_met' => false,
                'applicant_info_reviewed' => false,
                'screened_at' => now(),
            ]);
        });
    }

    public function shortlist(ApplicantApplication $application): void
    {
        $this->transition($application, ApplicationStatus::Shortlisted);
    }

    public function transitionTo(ApplicantApplication $application, string $targetStatus): void
    {
        $target = ApplicationStatus::tryFrom($targetStatus);

        if (!$target) {
            throw new InvalidArgumentException('Unknown application status: ' . $targetStatus);
        }

        $this->transition($application, $target);
    }

    private function transition(ApplicantApplication $application, ApplicationStatus $target): void
    {
        DB::transaction(function () use ($application, $target): void {
            $actorId = $this->authenticatedActorId();
            $current = ApplicationStatus::tryFrom($application->status);

            if (!$current || !$current->canTransitionTo($target)) {
                $currentStatus = $application->status ?: 'empty';
                throw new InvalidArgumentException(
                    sprintf('Cannot transition application from %s to %s.', $currentStatus, $target->value)
                );
            }

            $application->update([
                'status' => $target->value,
                'reviewed_by' => $actorId,
                'reviewed_at' => now(),
            ]);
        });
    }

    private function authenticatedActorId(): int
    {
        return (int) (Auth::id() ?: 1);
    }
}