<?php
// ============================================
// FILE LOCATION: database/seeders/OnboardingTemplateSeeder.php
// PURPOSE: Seed the default onboarding templates (Standard / Manufacturing /
// Office / Remote) with their item definition lists. Idempotent — safe to
// re-run. Templates are the source of truth; each new onboarding snapshots
// the active template items at creation time.
// ============================================

namespace Database\Seeders;

use App\Models\hrm\OnboardingTemplate;
use App\Models\hrm\OnboardingTemplateActivity;
use App\Models\hrm\OnboardingTemplateItem;
use Illuminate\Database\Seeder;

class OnboardingTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $this->seed('STD-001', [
            'name' => 'Standard Onboarding',
            'description' => 'Default onboarding flow for all new hires that do not match a more specific template.',
            'status' => 'Active',
            'is_default' => true,
            'items' => [
                // --- Applicant Requirements (§ Applicant Information) ---
                $this->item('Applicant Requirements', 'Personal Information Form', 'Fill in your updated personal and contact information.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Valid Government ID', 'Submit a clear scan of a valid government-issued ID.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'NBI Clearance', 'Submit a recent NBI clearance (not required to complete onboarding).', 'Document Upload', 'Applicant', false, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Medical Certificate', 'General company-prepaid medical certificate from an accredited clinic.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 3),
                $this->item('Applicant Requirements', 'Emergency Contact Details', 'Provide your designated emergency contact.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Company Policies Acknowledgement', 'Read and acknowledge the company handbook and code of conduct.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 3),

                // --- Company Preparation ---
                $this->item('Company Preparation', 'Prepare Employment Contract', 'Draft the employment contract based on the approved offer.', 'Task', 'HR', true, true, 'days_before_start', 7),
                $this->item('Company Preparation', 'Set Up Workstation & Email Account', 'Provision the workstation and company email account.', 'Task', 'IT', true, false, 'days_before_start', 2),
                $this->item('Company Preparation', 'Prepare Welcome Kit & PPE', 'Prepare the welcome kit and required PPE for the first day.', 'Task', 'Admin', false, false, 'days_before_start', 2),
                $this->item('Company Preparation', 'Assign Buddy / Mentor', 'Assign a buddy or mentor for the new hire.', 'Task', 'Manager', false, false, 'days_before_start', 3),

                // --- HR Processing ---
                $this->item('HR Processing', 'Sign Employment Contract', 'Review and sign your employment contract.', 'Signature', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed Contract', 'Verify the signed contract and file a copy in the 201 record.', 'Verification', 'HR', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'SSS Registration', 'Provide your SSS number or register as a new member.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'PhilHealth Registration', 'Provide your PhilHealth number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Pag-IBIG Registration', 'Provide your Pag-IBIG number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Bank Account Details', 'Provide your payroll bank account details.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Enroll in Payroll System', 'Enroll the new hire in the payroll system.', 'Task', 'Payroll', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'Verify Payroll Enrollment', 'Verify the payroll enrollment and bank details.', 'Verification', 'HR', true, false, 'days_after_start', 1),
                $this->item('HR Processing', 'NDA Acknowledgement', 'Read and sign the non-disclosure agreement.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed NDA', 'Verify the signed NDA and file it.', 'Verification', 'HR', true, false, 'days_after_start', 0),
            ],
        ]);

        $this->seed('MFT-001', [
            'name' => 'Manufacturing Onboarding',
            'description' => 'Onboarding flow for production, warehouse and quality-control hires.',
            'status' => 'Active',
            'is_default' => false,
            'items' => [
                $this->item('Applicant Requirements', 'Personal Information Form', 'Fill in your updated personal and contact information.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Valid Government ID', 'Submit a clear scan of a valid government-issued ID.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Medical Certificate', 'Company-prepaid medical certificate for plant floor fitness.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 3),
                $this->item('Applicant Requirements', 'Emergency Contact Details', 'Provide your designated emergency contact.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Certification Documents', 'Submit licenses or training certificates relevant to your role.', 'Document Upload', 'Applicant', false, true, 'days_before_start', 5),
                $this->item('Applicant Requirements', 'Plant Safety Policies Acknowledgement', 'Read and acknowledge the plant safety handbook.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 3),

                $this->item('Company Preparation', 'Prepare Employment Contract', 'Draft the employment contract based on the approved offer.', 'Task', 'HR', true, true, 'days_before_start', 7),
                $this->item('Company Preparation', 'Schedule Plant Safety Orientation', 'Schedule the plant safety and emergency-exit orientation.', 'Task', 'Manager', true, true, 'days_before_start', 3),
                $this->item('Company Preparation', 'Prepare PPE & Uniform', 'Prepare plant uniform, safety shoes and PPE.', 'Task', 'Admin', true, false, 'days_before_start', 2),
                $this->item('Company Preparation', 'Assign Production Buddy', 'Assign a production buddy for the first two weeks.', 'Task', 'Manager', true, false, 'days_before_start', 3),

                $this->item('HR Processing', 'Sign Employment Contract', 'Review and sign your employment contract.', 'Signature', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed Contract', 'Verify the signed contract and file a copy in the 201 record.', 'Verification', 'HR', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'SSS Registration', 'Provide your SSS number or register as a new member.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'PhilHealth Registration', 'Provide your PhilHealth number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Pag-IBIG Registration', 'Provide your Pag-IBIG number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Bank Account Details', 'Provide your payroll bank account details.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Enroll in Payroll System', 'Enroll the new hire in the payroll system.', 'Task', 'Payroll', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'Verify Payroll Enrollment', 'Verify the payroll enrollment and bank details.', 'Verification', 'HR', true, false, 'days_after_start', 1),
                $this->item('HR Processing', 'NDA Acknowledgement', 'Read and sign the non-disclosure agreement.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed NDA', 'Verify the signed NDA and file it.', 'Verification', 'HR', true, false, 'days_after_start', 0),
            ],
        ]);

        $this->seed('OFF-001', [
            'name' => 'Office Onboarding',
            'description' => 'Onboarding flow for office and support hires (HR, Finance, IT, CRM).',
            'status' => 'Active',
            'is_default' => false,
            'work_mode' => 'On-site',
            'items' => [
                $this->item('Applicant Requirements', 'Personal Information Form', 'Fill in your updated personal and contact information.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Valid Government ID', 'Submit a clear scan of a valid government-issued ID.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Medical Certificate', 'Company-prepaid medical certificate from an accredited clinic.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 3),
                $this->item('Applicant Requirements', 'Emergency Contact Details', 'Provide your designated emergency contact.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Company Policies Acknowledgement', 'Read and acknowledge the company handbook and code of conduct.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 3),

                $this->item('Company Preparation', 'Prepare Employment Contract', 'Draft the employment contract based on the approved offer.', 'Task', 'HR', true, true, 'days_before_start', 7),
                $this->item('Company Preparation', 'Set Up Workstation & Email Account', 'Provision the workstation, phone extension and email account.', 'Task', 'IT', true, false, 'days_before_start', 2),
                $this->item('Company Preparation', 'Prepare Welcome Kit', 'Prepare the welcome kit for the first day.', 'Task', 'Admin', false, false, 'days_before_start', 2),
                $this->item('Company Preparation', 'Assign Buddy / Mentor', 'Assign a buddy or mentor for the new hire.', 'Task', 'Manager', false, false, 'days_before_start', 3),

                $this->item('HR Processing', 'Sign Employment Contract', 'Review and sign your employment contract.', 'Signature', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed Contract', 'Verify the signed contract and file a copy in the 201 record.', 'Verification', 'HR', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'SSS Registration', 'Provide your SSS number or register as a new member.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'PhilHealth Registration', 'Provide your PhilHealth number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Pag-IBIG Registration', 'Provide your Pag-IBIG number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Bank Account Details', 'Provide your payroll bank account details.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Enroll in Payroll System', 'Enroll the new hire in the payroll system.', 'Task', 'Payroll', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'Verify Payroll Enrollment', 'Verify the payroll enrollment and bank details.', 'Verification', 'HR', true, false, 'days_after_start', 1),
                $this->item('HR Processing', 'NDA Acknowledgement', 'Read and sign the non-disclosure agreement.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed NDA', 'Verify the signed NDA and file it.', 'Verification', 'HR', true, false, 'days_after_start', 0),
            ],
        ]);

        $this->seed('RMT-001', [
            'name' => 'Remote Onboarding',
            'description' => 'Onboarding flow for remote hires, focused on remote setup and virtual orientation.',
            'status' => 'Active',
            'is_default' => false,
            'work_mode' => 'Remote',
            'items' => [
                $this->item('Applicant Requirements', 'Personal Information Form', 'Fill in your updated personal and contact information.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Valid Government ID', 'Submit a clear scan of a valid government-issued ID.', 'Document Upload', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Emergency Contact Details', 'Provide your designated emergency contact.', 'Form', 'Applicant', true, true, 'days_before_start', 7),
                $this->item('Applicant Requirements', 'Work-from-Home Addendum Acknowledgement', 'Read and acknowledge the remote work addendum.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 3),
                $this->item('Applicant Requirements', 'Remote Workspace Setup Details', 'Provide your home office setup details and internet speed result.', 'Form', 'Applicant', true, true, 'days_before_start', 5),

                $this->item('Company Preparation', 'Prepare Employment Contract', 'Draft the employment contract based on the approved offer.', 'Task', 'HR', true, true, 'days_before_start', 7),
                $this->item('Company Preparation', 'Deploy Laptop & Access', 'Configure, ship the laptop and provision VPN/SSO access.', 'Task', 'IT', true, false, 'days_before_start', 4),
                $this->item('Company Preparation', 'Schedule Virtual Orientation', 'Schedule the virtual company orientation and Slack walkthrough.', 'Task', 'HR', true, true, 'days_before_start', 2),
                $this->item('Company Preparation', 'Assign Remote Buddy', 'Assign a remote buddy for the first two weeks.', 'Task', 'Manager', false, false, 'days_before_start', 3),

                $this->item('HR Processing', 'Sign Employment Contract', 'Review and sign your employment contract.', 'Signature', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed Contract', 'Verify the signed contract and file a copy in the 201 record.', 'Verification', 'HR', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'SSS Registration', 'Provide your SSS number or register as a new member.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'PhilHealth Registration', 'Provide your PhilHealth number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Pag-IBIG Registration', 'Provide your Pag-IBIG number or submit the registration form.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Bank Account Details', 'Provide your payroll bank account details.', 'Form', 'Applicant', true, true, 'days_before_start', 5),
                $this->item('HR Processing', 'Enroll in Payroll System', 'Enroll the new hire in the payroll system.', 'Task', 'Payroll', true, false, 'days_after_start', 0),
                $this->item('HR Processing', 'Verify Payroll Enrollment', 'Verify the payroll enrollment and bank details.', 'Verification', 'HR', true, false, 'days_after_start', 1),
                $this->item('HR Processing', 'NDA Acknowledgement', 'Read and sign the non-disclosure agreement.', 'Acknowledgement', 'Applicant', true, true, 'days_before_start', 1),
                $this->item('HR Processing', 'Verify Signed NDA', 'Verify the signed NDA and file it.', 'Verification', 'HR', true, false, 'days_after_start', 0),
            ],
        ]);
    }

    protected function seed(string $code, array $data): void
    {
        $template = OnboardingTemplate::updateOrCreate(
            ['code' => $code],
            collect($data)->except('items')->toArray()
        );

        // Items: update by (template, category, name) so re-running the
        // seeder preserves existing IDs instead of deleting/recreating rows.
        $sort = 0;
        foreach ($data['items'] as $item) {
            OnboardingTemplateItem::updateOrCreate(
                ['template_id' => $template->id, 'category' => $item['category'], 'name' => $item['name']],
                array_merge(collect($item)->except(['category', 'name'])->toArray(), [
                    'is_active' => true,
                    'sort_order' => $sort,
                ])
            );
            $sort++;
        }

        // Inactive any previously-seeded items that are no longer defined.
        $expectedNames = collect($data['items'])->map(fn ($i) => $i['name'])->all();
        $template->items()
            ->whereNotIn('name', $expectedNames)
            ->update(['is_active' => false]);

        // Reusable activity definitions.
        $activitySort = 0;
        foreach ($this->activitiesFor($code) as $activity) {
            OnboardingTemplateActivity::updateOrCreate(
                ['template_id' => $template->id, 'title' => $activity['title']],
                array_merge(collect($activity)->except('title')->toArray(), [
                    'is_active' => true,
                    'sort_order' => $activitySort,
                ])
            );
            $activitySort++;
        }
    }

    protected function activitiesFor(string $code): array
    {
        $base = [
            $this->activity('General Orientation', 'Company overview, mission, policies and key introductions.', 'Orientation', 'On-site', 120, true, true, true, true),
            $this->activity('HR Orientation', 'Company policies walkthrough and 201-file formalities.', 'HR Orientation', 'On-site', 60, true, true, true, false),
            $this->activity('Department Orientation', 'Introduction to the team, role expectations and floor tour.', 'Department Orientation', 'On-site', 60, true, true, true, false),
        ];

        return match ($code) {
            'MFT-001' => array_merge($base, [
                $this->activity('Plant Safety Training', 'Plant safety, emergency exits and PPE usage briefing.', 'Safety Training', 'On-site', 90, true, true, true, true),
                $this->activity('Equipment / Machinery Training', 'Operation of the assigned machinery under supervision.', 'Equipment Training', 'On-site', 120, false, true, false, false),
            ]),
            'OFF-001' => array_merge($base, [
                $this->activity('IT Equipment & Systems Training', 'Modern workplace, fileserver and helpdesk walkthrough.', 'Equipment Training', 'On-site', 45, false, false, false, false),
            ]),
            'RMT-001' => array_merge($base, [
                $this->activity('Virtual Orientation', 'Remote onboarding walkthrough via video call.', 'Training', 'Online', 90, true, true, true, true),
                $this->activity('ERP / Tooling Training', 'Hands-on sessions for ERP, Slack and VPN tools.', 'ERP Training', 'Online', 120, false, true, false, false),
            ]),
            default => $base,
        };
    }

    protected function activity(
        string $title,
        string $description,
        string $type,
        string $method,
        int $durationMinutes,
        bool $isRequired,
        bool $applicantVisible,
        bool $attendanceRequired,
        bool $mustCompleteBeforeCompletion
    ): array {
        return [
            'title' => $title,
            'description' => $description,
            'type' => $type,
            'default_method' => $method,
            'default_duration_minutes' => $durationMinutes,
            'is_required' => $isRequired,
            'applicant_visible' => $applicantVisible,
            'attendance_required' => $attendanceRequired,
            'must_complete_before_onboarding_completion' => $mustCompleteBeforeCompletion,
        ];
    }

    protected function item(
        string $category,
        string $name,
        string $description,
        string $inputType,
        string $responsibleParty,
        bool $isRequired,
        bool $applicantVisible,
        string $dueRuleType = 'none',
        ?string $dueRuleValue = null
    ): array {
        return [
            'category' => $category,
            'name' => $name,
            'description' => $description,
            'input_type' => $inputType,
            'responsible_party' => $responsibleParty,
            'is_required' => $isRequired,
            'applicant_visible' => $applicantVisible,
            'due_rule_type' => $dueRuleType,
            'due_rule_value' => $dueRuleValue,
        ];
    }
}