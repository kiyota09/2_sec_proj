<?php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class Temp_ApplicationFormController extends Controller
{
    /**
     * Display the application form.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard/HRM/Temp_applicationForm');
    }

    /**
     * Store a newly created applicant from public form.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Personal Identity
            'first_name' => 'required|string|max:255|regex:/^[a-zA-Z\sñÑ-]+$/',
            'middle_name' => 'nullable|string|max:255|regex:/^[a-zA-Z\sñÑ-]+$/',
            'last_name' => 'required|string|max:255|regex:/^[a-zA-Z\sñÑ-]+$/',
            'email' => 'required|email|max:255|unique:applicants,email',
            'phone_country' => 'required|string|max:5',
            'phone_raw' => 'required|string|max:12|regex:/^\d{10,12}$/',
            'phone_number' => 'nullable|string|max:20',
            'position_applied' => 'required|string|max:255',
            'notice_period' => 'required|string|in:Immediate,15_Days,30_Days,60_Days',
            
            // Address
            'street_address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'state_province' => 'nullable|string|max:255',
            'postal_zip_code' => 'nullable|string|max:10',
            
            // Personal Details
            'image' => 'nullable|image|max:2048',
            'date_of_birth' => 'nullable|date',
            'place_of_birth' => 'nullable|string|max:255',
            'citizenship' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric|min:0|max:500',
            'height' => 'nullable|numeric|min:0|max:300',
            'civil_status' => 'nullable|string|in:Single,Married,Divorced,Widowed',
            'sex' => 'nullable|string|in:Male,Female',
            'religion' => 'nullable|string|max:255',
            
            // Government IDs
            'sss_number' => 'nullable|string|max:50',
            'philhealth_number' => 'nullable|string|max:50',
            'pagibig_number' => 'nullable|string|max:50',
            'sss_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'philhealth_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'pagibig_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            
            // Spouse Information
            'spouse_name' => 'nullable|string|max:255',
            'spouse_occupation' => 'nullable|string|max:255',
            'spouse_address' => 'nullable|string|max:500',
            
            // Children
            'number_of_children' => 'nullable|integer|min:0',
            'children' => 'nullable|array',
            'children.*.name' => 'nullable|string|max:255',
            'children.*.dob' => 'nullable|date',
            
            // Parents Information
            'mother_name' => 'nullable|string|max:255',
            'mother_address' => 'nullable|string|max:500',
            'father_name' => 'nullable|string|max:255',
            'father_address' => 'nullable|string|max:500',
            
            // Languages
            'languages' => 'nullable|string|max:500',
            
            // Emergency Contact
            'emergency_name' => 'nullable|string|max:255',
            'emergency_relationship' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'emergency_address' => 'nullable|string|max:500',
            
            // Educational Background
            'elementary_school' => 'nullable|string|max:255',
            'elementary_year' => 'nullable|string|max:10',
            'high_school' => 'nullable|string|max:255',
            'high_year' => 'nullable|string|max:10',
            'college' => 'nullable|string|max:255',
            'college_year' => 'nullable|string|max:10',
            'vocational' => 'nullable|string|max:255',
            'vocational_year' => 'nullable|string|max:10',
            'special_skills' => 'nullable|string|max:500',
            
            // Employment Records
            'has_employment_record' => 'nullable|boolean',
            'employment_records' => 'nullable|array',
            'employment_records.*.company' => 'nullable|string|max:255',
            'employment_records.*.years' => 'nullable|string|max:50',
            'employment_records.*.salary' => 'nullable|string|max:50',
            'employment_records.*.position' => 'nullable|string|max:255',
            'employment_records.*.reason' => 'nullable|string|max:500',
            
            // Machine Operation
            'machine_operation' => 'nullable|string|max:500',
            
            // Referral
            'referred_by' => 'nullable|string|max:255',
            'referred_by_address' => 'nullable|string|max:500',
            
            // Previous Employment
            'previous_employment_company' => 'nullable|string|in:yes,no',
            'previous_employment_when' => 'nullable|string|max:100',
            'previous_employment_position' => 'nullable|string|max:255',
            'previous_employment_department' => 'nullable|string|max:255',
            
            // Related Employees
            'related_employees' => 'nullable|string|max:500',
        ]);

        try {
            // Handle file uploads
            $filePaths = [];
            $fileFields = ['sss_file', 'philhealth_file', 'pagibig_file'];
            
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . Str::slug($validated['first_name'] . '_' . $validated['last_name']) . '_' . $field . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('applicants/files', $filename, 'public');
                    $filePaths[$field] = $path;
                }
            }

            // Handle profile photo
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . Str::slug($validated['first_name'] . '_' . $validated['last_name']) . '_profile.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('applicants/photos', $filename, 'public');
                $validated['profile_photo'] = $path;
            }

            // Merge file paths
            $validated = array_merge($validated, $filePaths);

            // Prepare data
            $data = [
                // Personal Identity
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'phone_country' => $validated['phone_country'],
                'phone_raw' => $validated['phone_raw'],
                'phone_number' => $validated['phone_number'] ?? $validated['phone_country'] . $validated['phone_raw'],
                'position_applied' => $validated['position_applied'],
                'notice_period' => $validated['notice_period'],
                
                // Address
                'street_address' => $validated['street_address'] ?? null,
                'city' => $validated['city'] ?? null,
                'state_province' => $validated['state_province'] ?? null,
                'postal_zip_code' => $validated['postal_zip_code'] ?? null,
                
                // Personal Details
                'profile_photo' => $validated['profile_photo'] ?? null,
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'place_of_birth' => $validated['place_of_birth'] ?? null,
                'citizenship' => $validated['citizenship'] ?? null,
                'weight' => $validated['weight'] ?? null,
                'height' => $validated['height'] ?? null,
                'civil_status' => $validated['civil_status'] ?? null,
                'sex' => $validated['sex'] ?? null,
                'religion' => $validated['religion'] ?? null,
                
                // Government IDs
                'sss_number' => $validated['sss_number'] ?? null,
                'philhealth_number' => $validated['philhealth_number'] ?? null,
                'pagibig_number' => $validated['pagibig_number'] ?? null,
                'sss_file' => $validated['sss_file'] ?? null,
                'philhealth_file' => $validated['philhealth_file'] ?? null,
                'pagibig_file' => $validated['pagibig_file'] ?? null,
                
                // Spouse
                'spouse_name' => $validated['spouse_name'] ?? null,
                'spouse_occupation' => $validated['spouse_occupation'] ?? null,
                'spouse_address' => $validated['spouse_address'] ?? null,
                
                // Children
                'number_of_children' => $validated['number_of_children'] ?? 0,
                'children' => $validated['children'] ?? [],
                
                // Parents
                'mother_name' => $validated['mother_name'] ?? null,
                'mother_address' => $validated['mother_address'] ?? null,
                'father_name' => $validated['father_name'] ?? null,
                'father_address' => $validated['father_address'] ?? null,
                
                // Languages
                'languages' => $validated['languages'] ?? null,
                
                // Emergency
                'emergency_name' => $validated['emergency_name'] ?? null,
                'emergency_relationship' => $validated['emergency_relationship'] ?? null,
                'emergency_phone' => $validated['emergency_phone'] ?? null,
                'emergency_address' => $validated['emergency_address'] ?? null,
                
                // Education
                'elementary_school' => $validated['elementary_school'] ?? null,
                'elementary_year' => $validated['elementary_year'] ?? null,
                'high_school' => $validated['high_school'] ?? null,
                'high_year' => $validated['high_year'] ?? null,
                'college' => $validated['college'] ?? null,
                'college_year' => $validated['college_year'] ?? null,
                'vocational' => $validated['vocational'] ?? null,
                'vocational_year' => $validated['vocational_year'] ?? null,
                'special_skills' => $validated['special_skills'] ?? null,
                
                // Employment
                'has_employment_record' => $validated['has_employment_record'] ?? false,
                'employment_records' => $validated['employment_records'] ?? [],
                
                // Machine Operation
                'machine_operation' => $validated['machine_operation'] ?? null,
                
                // Referral
                'referred_by' => $validated['referred_by'] ?? null,
                'referred_by_address' => $validated['referred_by_address'] ?? null,
                
                // Previous Employment
                'previous_employment_company' => $validated['previous_employment_company'] ?? null,
                'previous_employment_when' => $validated['previous_employment_when'] ?? null,
                'previous_employment_position' => $validated['previous_employment_position'] ?? null,
                'previous_employment_department' => $validated['previous_employment_department'] ?? null,
                
                // Related Employees
                'related_employees' => $validated['related_employees'] ?? null,
                
                // Status
                'status' => 'pending',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ];

            $applicant = Applicant::create($data);

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Application submitted successfully!',
                    'applicant' => $applicant,
                ], 201);
            }

            return redirect()
                ->route('hrm.application-forms.index')
                ->with('success', 'Application submitted successfully!');

        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Error submitting application: ' . $e->getMessage(),
                ], 500);
            }

            return redirect()
                ->back()
                ->with('error', 'Error submitting application: ' . $e->getMessage());
        }
    }

    /**
     * Get active positions for the dropdown.
     */
    public function getActivePositions()
    {
        // You can modify this to fetch from your Position model
        // For now, returning sample positions
        $positions = [
            ['id' => 1, 'position' => 'Software Engineer'],
            ['id' => 2, 'position' => 'HR Manager'],
            ['id' => 3, 'position' => 'Sales Representative'],
            ['id' => 4, 'position' => 'Marketing Specialist'],
            ['id' => 5, 'position' => 'Accountant'],
            ['id' => 6, 'position' => 'Production Supervisor'],
            ['id' => 7, 'position' => 'Quality Control Analyst'],
            ['id' => 8, 'position' => 'Maintenance Engineer'],
            ['id' => 9, 'position' => 'Supply Chain Coordinator'],
            ['id' => 10, 'position' => 'Customer Service Representative'],
        ];

        return response()->json($positions);
    }
}