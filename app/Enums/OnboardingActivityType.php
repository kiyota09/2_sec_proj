<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingActivityType.php
// PURPOSE: Canonical activity/session types a template can define as
// defaults. Actual onboarding activities inherit their type from these.
// ============================================

namespace App\Enums;

enum OnboardingActivityType: string
{
    case Orientation = 'Orientation';
    case HROrientation = 'HR Orientation';
    case DepartmentOrientation = 'Department Orientation';
    case Training = 'Training';
    case SafetyTraining = 'Safety Training';
    case EquipmentTraining = 'Equipment Training';
    case ERPTraining = 'ERP Training';
    case Meeting = 'Meeting';
    case MedicalExamination = 'Medical Examination';
    case Seminar = 'Seminar';
    case Other = 'Other';

    public static function values(): array
    {
        return array_map(static fn (self $t): string => $t->value, self::cases());
    }
}