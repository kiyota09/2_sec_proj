<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingActivityMethod.php
// PURPOSE: Delivery methods for onboarding activities.
// ============================================

namespace App\Enums;

enum OnboardingActivityMethod: string
{
    case OnSite = 'On-site';
    case Online = 'Online';
    case Hybrid = 'Hybrid';

    public static function values(): array
    {
        return array_map(static fn (self $m): string => $m->value, self::cases());
    }
}