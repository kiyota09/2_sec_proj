<?php
// ============================================
// FILE LOCATION: app/Services/Onboarding/OnboardingItemService.php
// PURPOSE: Item-level operations — applicant submission (file or value),
// HR review (verify / reject / return), and HR task status updates.
// ============================================

namespace App\Services\Onboarding;

use App\Enums\OnboardingInputType;
use App\Enums\OnboardingItemStatus;
use App\Models\hrm\OnboardingItem;
use App\Models\hrm\OnboardingItemSubmission;

class OnboardingItemService
{
    public function __construct(protected OnboardingService $service)
    {
    }

    /**
     * Applicant-friendly statuses that should follow a fresh submission.
     */
    public const SUBMISSION_STATUS = OnboardingItemStatus::Submitted;

    public function pendingTaskForm(): array
    {
        return [
            'task_statuses' => [
                OnboardingItemStatus::Pending->value,
                OnboardingItemStatus::InProgress->value,
                OnboardingItemStatus::Completed->value,
                OnboardingItemStatus::Blocked->value,
            ],
        ];
    }

    /**
     * Applicant submits an item (file upload or value). Every submission
     * creates a NEW row for the full audit trail. Resubmission after a
     * rejection moves the item to Resubmitted.
     */
    public function submit(OnboardingItem $item, array $payload): OnboardingItemSubmission
    {
        $wasRejected = $item->status === OnboardingItemStatus::Rejected->value
            || $item->status === OnboardingItemStatus::Resubmitted->value;

        $submission = OnboardingItemSubmission::create([
            'item_id' => $item->id,
            'status' => OnboardingItemSubmission::STATUS_SUBMITTED,
            'file_path' => $payload['file_path'] ?? null,
            'original_name' => $payload['original_name'] ?? null,
            'value' => $payload['value'] ?? null,
            'notes' => $payload['notes'] ?? null,
            'applicant_id' => $payload['applicant_id'] ?? null,
            'submitted_at' => now(),
        ]);

        $item->update([
            'status' => $wasRejected ? OnboardingItemStatus::Resubmitted->value : OnboardingItemStatus::Submitted->value,
            'submitted_at' => now(),
            'rejection_reason' => null,
        ]);

        $this->service->recomputeStatus($item->onboarding);

        return $submission;
    }

    /**
     * HR reviews the latest applicant submission. Approve → Verified;
     * Reject → Rejected with mandatory reason; Pending → Under Review.
     */
    public function review(OnboardingItem $item, string $decision, ?string $reason = null): void
    {
        $submission = $item->latestSubmission;

        $status = match ($decision) {
            'approve' => OnboardingItemSubmission::STATUS_VERIFIED,
            'reject' => OnboardingItemSubmission::STATUS_REJECTED,
            default => OnboardingItemSubmission::STATUS_UNDER_REVIEW,
        };

        if ($submission) {
            $submission->update([
                'status' => $status,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'rejection_reason' => $status === OnboardingItemSubmission::STATUS_REJECTED
                    ? ($reason ?: 'No reason provided.')
                    : null,
            ]);
        }

        $item->update([
            'status' => match ($status) {
                OnboardingItemSubmission::STATUS_VERIFIED => OnboardingItemStatus::Verified->value,
                OnboardingItemSubmission::STATUS_REJECTED => OnboardingItemStatus::Rejected->value,
                default => OnboardingItemStatus::UnderReview->value,
            },
            'reviewed_at' => now(),
            'rejection_reason' => $status === OnboardingItemSubmission::STATUS_REJECTED
                ? ($reason ?: 'No reason provided.')
                : null,
            'completed_at' => $status === OnboardingItemSubmission::STATUS_VERIFIED ? now() : null,
            'completed_by' => $status === OnboardingItemSubmission::STATUS_VERIFIED ? auth()->id() : null,
        ]);

        $this->service->recomputeStatus($item->onboarding);
    }

    /**
     * HR / responsible party updates an internal TASK item status directly
     * (Pending / In Progress / Completed / Blocked). Applicant-facing items
     * go through submission + review instead.
     */
    public function updateTaskStatus(OnboardingItem $item, string $status): void
    {
        if (!$item->is_task) {
            throw new \InvalidArgumentException('Task status update is only valid for task-type items.');
        }

        $item->update([
            'status' => $status,
            'completed_at' => $status === OnboardingItemStatus::Completed->value ? now() : null,
            'completed_by' => $status === OnboardingItemStatus::Completed->value ? auth()->id() : null,
        ]);

        $this->service->recomputeStatus($item->onboarding);
    }
}