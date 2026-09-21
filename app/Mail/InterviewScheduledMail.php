<?php

namespace App\Mail;

use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewScheduledMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Interview $interview,
        public ApplicantApplication $application,
        public bool $rescheduled = false,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->rescheduled
                ? 'Your Interview Has Been Rescheduled - Monti ERP'
                : 'Your Interview Has Been Scheduled - Monti ERP',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.applicant.interview-scheduled',
            with: [
                'interview' => $this->interview,
                'application' => $this->application,
                'rescheduled' => $this->rescheduled,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}