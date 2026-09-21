<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $rescheduled ? 'Interview Rescheduled' : 'Interview Scheduled' }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.6;">
    <h2>{{ $rescheduled ? 'Your interview has been rescheduled' : 'Your interview has been scheduled' }}</h2>

    <p>Hello {{ $application->profile?->first_name ?? $application->first_name ?? 'Applicant' }},</p>

    <p>
        Your {{ $interview->type }} for
        <strong>{{ $interview->position }}</strong>
        is {{ $rescheduled ? 'now scheduled for' : 'scheduled for' }}:
    </p>

    <ul>
        <li><strong>Date:</strong> {{ $interview->date?->format('F j, Y') }}</li>
        <li><strong>Time:</strong> {{ date('g:i A', strtotime($interview->start_time)) }} - {{ date('g:i A', strtotime($interview->end_time)) }}</li>
        <li><strong>Method:</strong> {{ $interview->method }}</li>
        @if ($interview->method === 'Online')
            <li><strong>Meeting link:</strong> <a href="{{ $interview->meeting_link }}">{{ $interview->meeting_link }}</a></li>
        @else
            <li><strong>Location:</strong> {{ $interview->location }}</li>
        @endif
        @if ($interview->interviewer)
            <li><strong>Interviewer:</strong> {{ $interview->interviewer->name }}</li>
        @endif
    </ul>

    @if ($rescheduled && $interview->notes)
        <p><strong>Rescheduling note:</strong> {{ $interview->notes }}</p>
    @endif

    <p>Please be available at the scheduled time.</p>
    <p>Regards,<br>Monti Textile HR</p>
</body>
</html>