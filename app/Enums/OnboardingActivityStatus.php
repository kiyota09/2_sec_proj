<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingActivityStatus.php
// PURPOSE: Lifecycle states of an onboarding activity (event/session).
// ============================================

namespace App\Enums;

enum OnboardingActivityStatus: string
{
    case Draft = 'Draft';
    case Scheduled = 'Scheduled';
    case InProgress = 'In Progress';
    case Completed = 'Completed';
    case Cancelled = 'Cancelled';
    case Rescheduled = 'Rescheduled';
    case NoShow = 'No Show';

    public static function values(): array
    {
        return array_map(static fn (self $s): string => $s->value, self::cases());
    }

    public function isDone(): bool
    {
        return $this === self::Completed;
    }
}