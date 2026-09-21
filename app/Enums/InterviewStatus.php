<?php

namespace App\Enums;

enum InterviewStatus: string
{
    case Scheduled = 'Scheduled';
    case Rescheduled = 'Rescheduled';
    case Completed = 'Completed';
    case Cancelled = 'Cancelled';
    case NoShow = 'No Show';
}