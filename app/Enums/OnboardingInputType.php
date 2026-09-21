<?php
// ============================================
// FILE LOCATION: app/Enums/OnboardingInputType.php
// PURPOSE: All supported input types for onboarding items. The rendered
// UI and the submission handling differ per type.
// ============================================

namespace App\Enums;

enum OnboardingInputType: string
{
    case DocumentUpload = 'Document Upload';
    case Form = 'Form';
    case Text = 'Text';
    case Number = 'Number';
    case Date = 'Date';
    case Checkbox = 'Checkbox';
    case Acknowledgement = 'Acknowledgement';
    case Signature = 'Signature';
    case Task = 'Task';
    case Verification = 'Verification';

    public static function values(): array
    {
        return array_map(static fn (self $t): string => $t->value, self::cases());
    }

    public function isFileInput(): bool
    {
        return $this === self::DocumentUpload;
    }

    public function isTaskLike(): bool
    {
        return in_array($this, [self::Task, self::Verification], true);
    }
}