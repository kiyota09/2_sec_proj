<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingItemStatus.php
// PURPOSE: All possible statuses for a snapshot onboarding item.
// The set spans both applicant-facing submissions AND internal HR tasks.
// ============================================

namespace App\Enums;

enum OnboardingItemStatus: string
{
    case Pending = 'Pending';
    case Submitted = 'Submitted';
    case UnderReview = 'Under Review';
    case Verified = 'Verified';
    case Rejected = 'Rejected';
    case Resubmitted = 'Resubmitted';
    case Completed = 'Completed';
    case InProgress = 'In Progress';
    case Blocked = 'Blocked';

    public static function values(): array
    {
        return array_map(static fn (self $s): string => $s->value, self::cases());
    }

    public function isApplicantStatus(): bool
    {
        return in_array($this, [
            self::Pending,
            self::Submitted,
            self::UnderReview,
            self::Verified,
            self::Rejected,
            self::Resubmitted,
            self::Completed,
        ], true);
    }

    public function isTaskStatus(): bool
    {
        return in_array($this, [self::Pending, self::InProgress, self::Completed, self::Blocked], true);
    }

    public function isDone(): bool
    {
        return in_array($this, [self::Verified, self::Completed], true);
    }
}