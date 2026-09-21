<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingTemplateStatus.php
// PURPOSE: Lifecycle states of an onboarding template.
// ============================================

namespace App\Enums;

enum OnboardingTemplateStatus: string
{
    case Draft = 'Draft';
    case Active = 'Active';
    case Inactive = 'Inactive';
    case Archived = 'Archived';

    public static function values(): array
    {
        return array_map(static fn (self $s): string => $s->value, self::cases());
    }

    public function isUseable(): bool
    {
        return $this === self::Active;
    }
}