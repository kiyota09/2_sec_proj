<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingCategory.php
// PURPOSE: The three canonical onboarding categories.
// ============================================

namespace App\Enums;

enum OnboardingCategory: string
{
    case ApplicantRequirements = 'Applicant Requirements';
    case HRProcessing = 'HR Processing';
    case CompanyPreparation = 'Company Preparation';

    public static function values(): array
    {
        return array_map(static fn (self $c): string => $c->value, self::cases());
    }
}