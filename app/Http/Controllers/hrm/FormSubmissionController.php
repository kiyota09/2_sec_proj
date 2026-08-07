<?php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\FormTemplate;
use App\Models\hrm\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class FormSubmissionController extends Controller
{
    /**
     * Display a listing of form submissions.
     */
    public function index(Request $request): Response
    {
        $submissions = FormSubmission::with(['template', 'applicant'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('template', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->template_id, function ($query, $templateId) {
                $query->where('form_template_id', $templateId);
            })
            ->latest()
            ->paginate(15);

        return Inertia::render('Dashboard/HRM/FormSubmissions', [
            'submissions' => $submissions,
            'filters' => $request->only(['search', 'status', 'template_id']),
            'templates' => FormTemplate::published()->get(['id', 'name']),
            'stats' => [
                'total' => FormSubmission::count(),
                'submitted' => FormSubmission::where('status', 'submitted')->count(),
                'reviewed' => FormSubmission::where('status', 'reviewed')->count(),
                'archived' => FormSubmission::where('status', 'archived')->count(),
            ],
        ]);
    }

    /**
     * Display the specified form submission.
     */
    public function show(FormSubmission $formSubmission): Response
    {
        $formSubmission->load(['template.sections.fields', 'applicant']);
        
        // Since you don't have FormSubmissionDetail, render the index or a simple view
        return Inertia::render('Dashboard/HRM/FormSubmissions', [
            'viewing' => $formSubmission,
        ]);
    }

    /**
     * Store a new form submission from the public form.
     */
    public function submit(Request $request, FormTemplate $formTemplate)
    {
        $validated = $request->validate([
            'submission_data' => 'required|array',
        ]);

        $template = $formTemplate->load('sections.fields');
        
        $errors = [];
        foreach ($template->sections as $section) {
            foreach ($section->fields as $field) {
                if ($field->is_required) {
                    $fieldKey = $field->id;
                    if (!isset($validated['submission_data'][$fieldKey]) || 
                        empty($validated['submission_data'][$fieldKey])) {
                        $errors[$fieldKey] = "The {$field->label} field is required.";
                    }
                }
            }
        }

        if (!empty($errors)) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $errors,
            ], 422);
        }

        $submission = FormSubmission::create([
            'form_template_id' => $formTemplate->id,
            'applicant_id' => Auth::id() ?? null,
            'submission_data' => $validated['submission_data'],
            'status' => 'submitted',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'submitted_at' => now(),
        ]);

        return response()->json([
            'message' => 'Form submitted successfully!',
            'submission' => $submission,
        ], 201);
    }

    /**
     * Update the status of a form submission.
     */
    public function update(Request $request, FormSubmission $formSubmission)
    {
        $validated = $request->validate([
            'status' => 'required|in:draft,submitted,reviewed,archived',
        ]);

        $formSubmission->update([
            'status' => $validated['status'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Submission status updated successfully.',
                'submission' => $formSubmission->fresh(),
            ]);
        }

        return redirect()
            ->route('hrm.form-submissions.index')
            ->with('success', 'Submission status updated successfully.');
    }

    /**
     * Delete a form submission.
     */
    public function destroy(FormSubmission $formSubmission)
    {
        $formSubmission->delete();

        if (request()->wantsJson()) {
            return response()->json([
                'message' => 'Form submission deleted successfully.',
            ]);
        }

        return redirect()
            ->route('hrm.form-submissions.index')
            ->with('success', 'Form submission deleted successfully.');
    }

    /**
     * Export submissions for a specific form template.
     */
    public function export(FormTemplate $formTemplate)
    {
        $submissions = FormSubmission::where('form_template_id', $formTemplate->id)
            ->with('applicant')
            ->get();

        $data = $submissions->map(function ($submission) {
            return [
                'id' => $submission->id,
                'submitted_at' => $submission->submitted_at,
                'status' => $submission->status,
                'applicant_name' => $submission->applicant?->name ?? 'Guest',
                'applicant_email' => $submission->applicant?->email ?? 'N/A',
                'data' => $submission->submission_data,
            ];
        });

        return response()->json([
            'template_name' => $formTemplate->name,
            'total_submissions' => $data->count(),
            'submissions' => $data,
        ], 200, [
            'Content-Disposition' => 'attachment; filename="' . 
                \Illuminate\Support\Str::slug($formTemplate->name) . '-submissions.json"',
        ]);
    }

    /**
     * Get statistics for a specific form template.
     */
    public function stats(FormTemplate $formTemplate)
    {
        $stats = [
            'total' => FormSubmission::where('form_template_id', $formTemplate->id)->count(),
            'submitted' => FormSubmission::where('form_template_id', $formTemplate->id)
                ->where('status', 'submitted')->count(),
            'reviewed' => FormSubmission::where('form_template_id', $formTemplate->id)
                ->where('status', 'reviewed')->count(),
            'archived' => FormSubmission::where('form_template_id', $formTemplate->id)
                ->where('status', 'archived')->count(),
            'today' => FormSubmission::where('form_template_id', $formTemplate->id)
                ->whereDate('created_at', today())->count(),
            'this_week' => FormSubmission::where('form_template_id', $formTemplate->id)
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => FormSubmission::where('form_template_id', $formTemplate->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        return response()->json($stats);
    }
}