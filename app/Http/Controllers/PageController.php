<?php
// app/Http/Controllers/PageController.php

namespace App\Http\Controllers;

use App\Models\hrm\JobPosting;
use Inertia\Inertia;
use Carbon\Carbon;

class PageController extends Controller
{
    public function welcome()
    {
        // Fetch active job postings for the careers page with full details
        $careerJobs = JobPosting::forCareers()
            ->with(['position', 'position.department'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($job) {
                // Get position data
                $position = $job->position;
                
                // FIX: Use published_date if available, otherwise use created_at
                $postedDate = $job->published_date ?? $job->created_at;
                
                return [
                    'id' => $job->id,
                    'posting_id' => $job->posting_id,
                    
                    // ============================================
                    // JOB POSTING MODULE DATA
                    // ============================================
                    'title' => $job->title,
                    'work_location' => $job->work_location,
                    'work_mode' => $job->work_mode,
                    'work_schedule' => $job->work_schedule,
                    'salary_visibility' => $job->salary_visibility,
                    'salary_min' => $job->salary_min,
                    'salary_max' => $job->salary_max,
                    'salary_range' => $job->salary_range,
                    'closing_date' => $job->closing_date?->format('M d, Y'),
                    'closing_date_raw' => $job->closing_date?->format('Y-m-d'),
                    'published_date' => $job->published_date?->format('M d, Y'),
                    'published_date_raw' => $job->published_date?->format('Y-m-d H:i:s'),
                    'posted' => $postedDate ? Carbon::parse($postedDate)->diffForHumans() : 'Recently',
                    'posted_timestamp' => $postedDate ? $postedDate->timestamp : null,
                    'created_at' => $job->created_at?->format('Y-m-d H:i:s'),
                    
                    // ============================================
                    // POSITION MODULE DATA
                    // ============================================
                    'position_name' => $position?->name ?? $job->title,
                    'position_code' => $position?->code,
                    'department' => $job->department ?? $position?->department?->name ?? 'Various',
                    'job_description' => $position?->description ?? $job->recruitment_notes ?? 'Join our team!',
                    'responsibilities' => $position?->responsibilities,
                    'qualifications' => $position?->qualifications,
                    'required_skills' => $position?->required_skills,
                    'employment_type' => $job->employment_type ?? 'Full-time',
                    'reports_to' => $job->reports_to ?? $position?->reportsTo?->name,
                    'management_level' => $position?->management_level,
                    
                    // ============================================
                    // VACANCY INFO
                    // ============================================
                    'vacancies' => $job->vacancies,
                    'filled_vacancies' => $job->filled_vacancies,
                    'available_vacancies' => $job->vacancies - $job->filled_vacancies,
                    
                    // ============================================
                    // STATUS
                    // ============================================
                    'status' => $job->status,
                    'hiring_priority' => $job->hiring_priority,
                    'is_urgent' => $job->hiring_priority === 'Urgent',
                ];
            });

        return Inertia::render('Welcome', [
            'canLogin' => true,
            'canRegister' => true,
            'laravelVersion' => app()->version(),
            'phpVersion' => phpversion(),
            'careerJobs' => $careerJobs,
        ]);
    }
}