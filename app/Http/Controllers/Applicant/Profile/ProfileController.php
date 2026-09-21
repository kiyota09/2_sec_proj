<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Profile/ProfileController.php
// PURPOSE: Applicant Profile Management Controller with multiple resume uploads
// ============================================

namespace App\Http\Controllers\Applicant\Profile;

use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantProfile;
use App\Models\hrm\ApplicantAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display the applicant profile page.
     */
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            $profile = ApplicantProfile::create([
                'applicant_account_id' => $applicant->id,
                'email' => $applicant->email,
            ]);
        }

        // Get resumes list - ensure it's an array
        $resumes = $profile->resumes ?? [];
        if (is_string($resumes)) {
            $resumes = json_decode($resumes, true) ?? [];
        }

        // Get emergency contact - ensure it's an array
        $emergencyContact = $profile->emergencyContact;
        $emergencyContactData = $emergencyContact
            ? [
                'name' => $emergencyContact->name ?? '',
                'relationship' => $emergencyContact->relationship ?? '',
                'phone' => $emergencyContact->phone ?? '',
                'address' => $emergencyContact->address ?? '',
            ]
            : [
                'name' => '',
                'relationship' => '',
                'phone' => '',
                'address' => '',
            ];

        return inertia('Dashboard/APPLICANTS/Profile/index', [
            'applicant' => [
                'id' => $profile->id,
                'applicant_account_id' => $profile->applicant_account_id,
                'first_name' => $profile->first_name ?? '',
                'middle_name' => $profile->middle_name ?? '',
                'last_name' => $profile->last_name ?? '',
                'suffix' => $profile->suffix ?? '',
                'birth_date' => $profile->birth_date ?? '',
                'gender' => $profile->gender ?? '',
                'civil_status' => $profile->civil_status ?? '',
                'email' => $profile->email ?? $applicant->email ?? '',
                'phone' => $profile->phone ?? '',
                'street' => $profile->street ?? '',
                'barangay' => $profile->barangay ?? '',
                'city' => $profile->city ?? '',
                'province' => $profile->province ?? '',
                'zip_code' => $profile->zip_code ?? '',
                'highest_education' => $profile->highest_education ?? '',
                'school' => $profile->school ?? '',
                'course' => $profile->course ?? '',
                'graduation_year' => $profile->graduation_year ?? '',
                'elementary_school' => $profile->elementary_school ?? '',
                'elementary_year' => $profile->elementary_year ?? '',
                'high_school' => $profile->high_school ?? '',
                'high_year' => $profile->high_year ?? '',
                'college' => $profile->college ?? '',
                'college_year' => $profile->college_year ?? '',
                'vocational' => $profile->vocational ?? '',
                'vocational_year' => $profile->vocational_year ?? '',
                'special_skills' => $profile->special_skills ?? '',
                'skills' => $profile->skills ?? [],
                'work_experience' => $profile->work_experience ?? [],
                'resumes' => $resumes,
                'resume_path' => $profile->resume_path ?? null,
                'profile_photo_path' => $profile->profile_photo_path ?? null,
                'emergency_contact' => $emergencyContactData,
            ],
        ]);
    }

    /**
     * Update the applicant profile.
     */
    public function update(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            $profile = ApplicantProfile::create([
                'applicant_account_id' => $applicant->id,
                'email' => $applicant->email,
            ]);
        }

        // ============================================
        // VALIDATION RULES
        // ============================================
        $validated = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|string|in:Male,Female,Other',
            'civil_status' => 'nullable|string|in:Single,Married,Widowed,Separated',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'street' => 'nullable|string|max:255',
            'barangay' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'highest_education' => 'nullable|string|max:255',
            'school' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|string|max:4',
            'elementary_school' => 'nullable|string|max:255',
            'elementary_year' => 'nullable|string|max:4',
            'high_school' => 'nullable|string|max:255',
            'high_year' => 'nullable|string|max:4',
            'college' => 'nullable|string|max:255',
            'college_year' => 'nullable|string|max:4',
            'vocational' => 'nullable|string|max:255',
            'vocational_year' => 'nullable|string|max:4',
            'special_skills' => 'nullable|string|max:500',
            'skills' => 'nullable|array',
            'skills.*' => 'nullable|string|max:255',
            'work_experience' => 'nullable|array',
            'work_experience.*.company' => 'nullable|string|max:255',
            'work_experience.*.position' => 'nullable|string|max:255',
            'work_experience.*.start_date' => 'nullable|date',
            'work_experience.*.end_date' => 'nullable|date|after_or_equal:work_experience.*.start_date',
            'work_experience.*.responsibilities' => 'nullable|string',
            'profile_photo' => 'nullable|image|max:2048',
            'resumes' => 'nullable|array',
            'resumes.*' => 'nullable|file|max:5120|mimes:pdf,doc,docx',
            'emergency_contact' => 'nullable|array',
            'emergency_contact.name' => 'nullable|string|max:255',
            'emergency_contact.relationship' => 'nullable|string|max:255',
            'emergency_contact.phone' => 'nullable|string|max:20',
            'emergency_contact.address' => 'nullable|string|max:255',
        ]);

        // Emergency contact is stored in its own table, not on the profile itself
        $emergencyContact = $validated['emergency_contact'] ?? [];
        unset($validated['emergency_contact']);

        // ============================================
        // HANDLE PROFILE PHOTO
        // ============================================
        if ($request->hasFile('profile_photo')) {
            $photoPath = $this->uploadFile($request->file('profile_photo'), 'profile_photos');
            $validated['profile_photo_path'] = $photoPath;
            if ($profile->profile_photo_path) {
                $this->deleteFile($profile->profile_photo_path);
            }
        }

        // ============================================
        // HANDLE MULTIPLE RESUMES
        // ============================================
        // Get current resumes as array
        $currentResumes = $profile->resumes ?? [];
        if (is_string($currentResumes)) {
            $currentResumes = json_decode($currentResumes, true) ?? [];
        }

        // Handle resume deletions
        $toDelete = $request->input('resume_to_delete', []);
        if (!is_array($toDelete)) {
            $toDelete = [];
        }

        // Filter out deleted resumes
        $resumesToKeep = array_filter($currentResumes, function ($resume) use ($toDelete) {
            return !in_array($resume, $toDelete);
        });

        // Upload new resumes
        if ($request->hasFile('resumes')) {
            $uploadedResumes = [];
            foreach ($request->file('resumes') as $file) {
                if ($file && $file->isValid()) {
                    $path = $this->uploadFile($file, 'resumes');
                    $uploadedResumes[] = $path;
                }
            }
            // Merge with existing resumes
            $resumesToKeep = array_merge(array_values($resumesToKeep), $uploadedResumes);
        }

        // Delete files that were marked for deletion
        foreach ($toDelete as $deletePath) {
            $this->deleteFile($deletePath);
        }

        // Update resumes in validated data
        $validated['resumes'] = array_values($resumesToKeep);

        // ============================================
        // UPDATE PROFILE
        // ============================================
        $profile->update($validated);

        // ============================================
        // HANDLE EMERGENCY CONTACT (OPTIONAL - one-to-one)
        // ============================================
        $emergencyData = [
            'name' => $emergencyContact['name'] ?? null,
            'relationship' => $emergencyContact['relationship'] ?? null,
            'phone' => $emergencyContact['phone'] ?? null,
            'address' => $emergencyContact['address'] ?? null,
        ];

        $hasEmergencyData = collect($emergencyData)->contains(function ($value) {
            return $value !== null && trim((string) $value) !== '';
        });

        if (!$hasEmergencyData) {
            // No emergency contact provided - remove any existing record
            optional($profile->emergencyContact)->delete();
        } else {
            // Create or update (never duplicates thanks to the unique FK + updateOrCreate)
            $profile->emergencyContact()->updateOrCreate(
                ['applicant_profile_id' => $profile->id],
                $emergencyData
            );
        }

        // Sync email with applicant account if changed
        if (isset($validated['email']) && $validated['email'] !== $applicant->email) {
            $applicant->email = $validated['email'];
            $applicant->save();
        }

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Upload a file to storage.
     */
    protected function uploadFile($file, $directory): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $filename, 'public');
        return $path;
    }

    /**
     * Delete a file from storage.
     */
    protected function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Get the completion status of the profile.
     */
    public function completionStatus()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            return response()->json([
                'completion_percentage' => 0,
                'is_complete' => false,
            ]);
        }

        return response()->json([
            'completion_percentage' => $profile->getCompletionPercentage(),
            'is_complete' => $profile->isComplete(),
            'missing_fields' => $profile->getMissingFields(),
        ]);
    }

    /**
     * Get the education data of the applicant.
     */
    public function education()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        return response()->json($profile->getEducationData());
    }

    /**
     * Get the address data of the applicant.
     */
    public function address()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        return response()->json([
            'street' => $profile->street,
            'barangay' => $profile->barangay,
            'city' => $profile->city,
            'province' => $profile->province,
            'zip_code' => $profile->zip_code,
            'is_complete' => $profile->isAddressComplete(),
        ]);
    }

    /**
     * Get the skills data of the applicant.
     */
    public function skills()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        return response()->json([
            'skills' => $profile->getSkillsList(),
            'special_skills' => $profile->special_skills,
        ]);
    }

    /**
     * Get the work experience data of the applicant.
     */
    public function experience()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        return response()->json($profile->getWorkExperienceList());
    }

    /**
     * Get the personal information data of the applicant.
     */
    public function personal()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        return response()->json([
            'first_name' => $profile->first_name,
            'middle_name' => $profile->middle_name,
            'last_name' => $profile->last_name,
            'suffix' => $profile->suffix,
            'birth_date' => $profile->birth_date ? date('Y-m-d', strtotime($profile->birth_date)) : null,
            'gender' => $profile->gender,
            'civil_status' => $profile->civil_status,
            'citizenship' => $profile->citizenship,
            'religion' => $profile->religion,
        ]);
    }

    /**
     * Get the contact information data of the applicant.
     */
    public function contact()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        return response()->json([
            'email' => $profile->email ?? $applicant->email,
            'phone' => $profile->phone,
            'street' => $profile->street,
            'barangay' => $profile->barangay,
            'city' => $profile->city,
            'province' => $profile->province,
            'zip_code' => $profile->zip_code,
            'is_complete' => (bool) ($profile->email || $applicant->email) && $profile->phone && $profile->street && $profile->city && $profile->province && $profile->zip_code,
        ]);
    }

    /**
     * Get the resume(s) of the applicant.
     */
    public function resume()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        $resumes = $profile->resumes ?? [];
        if (is_string($resumes)) {
            $resumes = json_decode($resumes, true) ?? [];
        }

        return response()->json([
            'resumes' => $resumes,
            'primary_path' => $profile->resume_path,
        ]);
    }

    /**
     * Upload a new resume for the applicant.
     */
    public function uploadResume(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        if (!$profile) {
            $profile = ApplicantProfile::create([
                'applicant_account_id' => $applicant->id,
                'email' => $applicant->email,
            ]);
        }

        $path = $this->uploadFile($request->file('resume'), 'resumes');

        $resumes = $profile->resumes ?? [];
        if (is_string($resumes)) {
            $resumes = json_decode($resumes, true) ?? [];
        }
        $resumes[] = $path;

        $profile->update([
            'resumes' => array_values($resumes),
            'resume_path' => $profile->resume_path ?? $path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Resume uploaded successfully.',
            'resumes' => array_values($resumes),
            'primary_path' => $profile->resume_path,
        ]);
    }

    /**
     * Delete a resume of the applicant.
     */
    public function deleteResume(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->validate([
            'path' => 'required|string',
        ]);

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        if (!$profile) {
            return response()->json(['error' => 'Profile not found'], 404);
        }

        $resumes = $profile->resumes ?? [];
        if (is_string($resumes)) {
            $resumes = json_decode($resumes, true) ?? [];
        }

        $without = array_values(array_filter($resumes, fn ($r) => $r !== $request->path));

        if (count($without) === count($resumes)) {
            return response()->json(['error' => 'Resume not found in profile.'], 404);
        }

        $this->deleteFile($request->path);

        $profile->update([
            'resumes' => $without,
            'resume_path' => $profile->resume_path === $request->path ? ($without[0] ?? null) : $profile->resume_path,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Resume deleted successfully.',
            'resumes' => $without,
            'primary_path' => $profile->resume_path,
        ]);
    }
}