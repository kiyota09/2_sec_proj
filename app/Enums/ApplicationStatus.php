<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Submitted = 'Submitted';
    case Screening = 'Screening';
    case Shortlisted = 'Shortlisted';
    case InterviewScheduled = 'Interview Scheduled';
    case InitialInterview = 'Initial Interview';
    case FinalInterview = 'Final Interview';
    case Interviewed = 'Interviewed';
    case Selected = 'Selected';
    case JobOffer = 'Job Offer';
    case OfferAccepted = 'Offer Accepted';
    case PreEmployment = 'Pre-employment';
    case Onboarding = 'Onboarding';
    case Onboard = 'Onboard';
    case Hired = 'Hired';
    case Rejected = 'Rejected';
    case Withdrawn = 'Withdrawn';

    public static function values(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::cases()
        );
    }

    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Submitted => [self::Screening],
            self::Screening => [self::Shortlisted],
            self::Shortlisted => [self::InterviewScheduled, self::InitialInterview, self::FinalInterview],
            self::InterviewScheduled => [self::InitialInterview, self::FinalInterview, self::Interviewed],
            self::InitialInterview => [self::FinalInterview, self::Interviewed],
            self::FinalInterview => [self::Onboard, self::Onboarding, self::Interviewed],
            self::Onboard => [self::Hired],
            self::Onboarding => [self::Hired],
            default => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedTransitions(), true);
    }
}