<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingResponsibleParty.php
// PURPOSE: Who is responsible for completing an onboarding item.
// ============================================

namespace App\Enums;

enum OnboardingResponsibleParty: string
{
    case Applicant = 'Applicant';
    case HR = 'HR';
    case Manager = 'Manager';
    case IT = 'IT';
    case Finance = 'Finance';
    case Admin = 'Admin';
    case Payroll = 'Payroll';
    case Security = 'Security';
    case Other = 'Other';

    public static function values(): array
    {
        return array_map(static fn (self $p): string => $p->value, self::cases());
    }
}