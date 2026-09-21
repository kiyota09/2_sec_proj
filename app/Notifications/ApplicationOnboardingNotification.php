<?php
// ============================================
// FILE LOCATION: app/Notifications/ApplicationOnboardingNotification.php
// PURPOSE: Notify applicant when they move into the Onboarding/Training stage (In-App Notification)
// ============================================

namespace App\Notifications;

use App\Models\applicant\ApplicantApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ApplicationOnboardingNotification extends Notification
{
    protected $application;

    public function __construct(ApplicantApplication $application)
    {
        $this->application = $application;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'onboarding',
            'title' => '🎉 Application Update - Onboarding',
            'message' => 'Congratulations! Your application for ' . ($this->application->jobPosting?->title ?? 'the position') . ' has been approved to move on to the onboarding / training stage.',
            'application_id' => $this->application->id,
            'position' => $this->application->jobPosting?->title ?? null,
            'status' => $this->application->status,
            'notified_at' => now()->toISOString(),
        ];
    }
}