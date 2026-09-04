<?php
// app/Notifications/ApplicationRejectedNotification.php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\applicant\ApplicantApplication;

class ApplicationRejectedNotification extends Notification
{
    use Queueable;

    protected $application;
    protected $reason;
    protected $feedback;

    public function __construct(ApplicantApplication $application, $reason, $feedback = null)
    {
        $this->application = $application;
        $this->reason = $reason;
        $this->feedback = $feedback;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Application Update',
            'message' => "Your application for {$this->application->jobPosting?->title} has been updated.",
            'status' => 'Rejected',
            'reason' => $this->reason,
            'feedback' => $this->feedback,
            'application_id' => $this->application->id,
            'job_title' => $this->application->jobPosting?->title,
            'type' => 'rejection',
            'rejected_at' => now()->toDateTimeString(),
        ];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('Application Status Update - Monti Textile')
            ->greeting("Dear {$this->application->first_name},")
            ->line("We regret to inform you that your application for the position of **{$this->application->jobPosting?->title}** has been rejected.")
            ->line("**Reason:** {$this->reason}");

        if ($this->feedback) {
            $mail->line("**Feedback:** {$this->feedback}");
        }

        return $mail
            ->line("We appreciate your interest in joining Monti Textile Manufacturing Corp.")
            ->line("We encourage you to apply for other positions that match your skills and experience.")
            ->action('View Other Jobs', route('applicant.jobs.index'))
            ->line('Thank you for your understanding.')
            ->salutation('Best regards,<br>Monti Textile HR Team');
    }
}