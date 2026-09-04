<?php
// ============================================
// FILE LOCATION: app/Notifications/InterviewScheduledNotification.php
// PURPOSE: Notify applicant when interview is scheduled (In-App Notification)
// ============================================

namespace App\Notifications;

use App\Models\hrm\Interview;
use App\Models\applicant\ApplicantApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InterviewScheduledNotification extends Notification
{
    protected $interview;
    protected $application;

    public function __construct(Interview $interview, ApplicantApplication $application)
    {
        $this->interview = $interview;
        $this->application = $application;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $date = $this->interview->date->format('l, F d, Y');
        $startTime = date('h:i A', strtotime($this->interview->start_time));
        $endTime = date('h:i A', strtotime($this->interview->end_time));

        return [
            'type' => 'interview',
            'title' => '📅 Interview Scheduled',
            'message' => 'Your interview for ' . ($this->application->jobPosting?->title ?? $this->interview->position) . ' has been scheduled for ' . $date . ' at ' . $startTime . ' - ' . $endTime,
            'interview_id' => $this->interview->id,
            'application_id' => $this->application->id,
            'position' => $this->interview->position,
            'interview_type' => $this->interview->type,
            'method' => $this->interview->method,
            'location' => $this->interview->location,
            'meeting_link' => $this->interview->meeting_link,
            'date' => $this->interview->date->format('Y-m-d'),
            'start_time' => $this->interview->start_time,
            'end_time' => $this->interview->end_time,
            'interviewer_name' => $this->interview->interviewer?->name ?? 'To be assigned',
            'notes' => $this->interview->notes,
            'status' => $this->interview->status,
            'scheduled_at' => now()->toISOString(),
        ];
    }
}