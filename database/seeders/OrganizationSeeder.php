<?php
// ============================================
// FILE LOCATION: database/seeders/OrganizationSeeder.php
// PURPOSE: Seed the HR organization structure - departments, positions and
// job postings for the recruitment module. Idempotent (updateOrCreate).
// ============================================

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\DepartmentCategory;
use App\Models\applicant\ApplicantApplication;
use App\Models\applicant\ApplicantProfile;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\Department;
use App\Models\hrm\EmploymentType;
use App\Models\hrm\Interview;
use App\Models\hrm\InterviewEvaluation;
use App\Models\hrm\JobPosting;
use App\Models\hrm\Position;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDepartmentsAndPositions();
        $this->seedJobPostings();
        $this->seedApplicants();
    }

    // ============================================
    // DEPARTMENTS + POSITIONS
    // ============================================

    protected function seedDepartmentsAndPositions(): void
    {
        $departments = [
            'CEO' => [
                'name' => 'Executive',
                'description' => 'Executive leadership and corporate strategy.',
                'employee_count' => 1,
                'open_positions' => 0,
                'active_projects' => 3,
                'positions' => [
                    [
                        'code' => 'CEO-001',
                        'name' => 'Chief Executive Officer',
                        'management_level' => 'Executive',
                        'organization_level' => 1,
                        'salary_min' => 150000,
                        'salary_max' => 250000,
                        'approved_headcount' => 1,
                        'rank' => 1,
                    ],
                ],
            ],
            'HRM' => [
                'name' => 'Human Resource',
                'description' => 'Recruitment, employee relations, and human resource management.',
                'employee_count' => 6,
                'open_positions' => 1,
                'active_projects' => 2,
                'positions' => [
                    [
                        'code' => 'HR-MGR',
                        'name' => 'HR Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 45000,
                        'salary_max' => 60000,
                        'approved_headcount' => 1,
                        'rank' => 2,
                    ],
                    [
                        'code' => 'HR-OFFICER',
                        'name' => 'HR Officer',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'HR-MGR',
                        'salary_min' => 25000,
                        'salary_max' => 32000,
                        'approved_headcount' => 2,
                        'rank' => 7,
                    ],
                    [
                        'code' => 'REC-SPEC',
                        'name' => 'Recruitment Specialist',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'HR-MGR',
                        'salary_min' => 22000,
                        'salary_max' => 30000,
                        'approved_headcount' => 1,
                        'rank' => 6,
                    ],
                ],
            ],
            'MAN' => [
                'name' => 'Manufacturing',
                'description' => 'Production planning and manufacturing operations.',
                'employee_count' => 120,
                'open_positions' => 2,
                'active_projects' => 5,
                'positions' => [
                    [
                        'code' => 'PROD-MGR',
                        'name' => 'Production Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 40000,
                        'salary_max' => 55000,
                        'approved_headcount' => 1,
                        'rank' => 3,
                    ],
                    [
                        'code' => 'PROD-SUP',
                        'name' => 'Production Supervisor',
                        'management_level' => 'Supervisory',
                        'organization_level' => 2,
                        'reports_to' => 'PROD-MGR',
                        'salary_min' => 28000,
                        'salary_max' => 38000,
                        'approved_headcount' => 3,
                        'rank' => 5,
                    ],
                    [
                        'code' => 'MACH-OP',
                        'name' => 'Machine Operator',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'PROD-SUP',
                        'salary_min' => 18000,
                        'salary_max' => 24000,
                        'overtime_eligible' => true,
                        'approved_headcount' => 60,
                        'rank' => 8,
                    ],
                    [
                        'code' => 'QC-INSPECTOR',
                        'name' => 'Quality Control Inspector',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'PROD-SUP',
                        'salary_min' => 19000,
                        'salary_max' => 25000,
                        'overtime_eligible' => true,
                        'approved_headcount' => 8,
                        'rank' => 7,
                    ],
                ],
            ],
            'SCM' => [
                'name' => 'Supply Chain',
                'description' => 'Procurement, supplier management, and supply planning.',
                'employee_count' => 12,
                'open_positions' => 0,
                'active_projects' => 3,
                'positions' => [
                    [
                        'code' => 'SCM-MGR',
                        'name' => 'Supply Chain Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 45000,
                        'salary_max' => 60000,
                        'approved_headcount' => 1,
                        'rank' => 4,
                    ],
                    [
                        'code' => 'PROC-OFFICER',
                        'name' => 'Procurement Officer',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'SCM-MGR',
                        'salary_min' => 24000,
                        'salary_max' => 32000,
                        'approved_headcount' => 2,
                        'rank' => 7,
                    ],
                ],
            ],
            'WAR' => [
                'name' => 'Warehouse',
                'description' => 'Warehouse operations, receiving, and dispatch.',
                'employee_count' => 35,
                'open_positions' => 1,
                'active_projects' => 2,
                'positions' => [
                    [
                        'code' => 'WAR-MGR',
                        'name' => 'Warehouse Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 35000,
                        'salary_max' => 45000,
                        'approved_headcount' => 1,
                        'rank' => 5,
                    ],
                    [
                        'code' => 'WAR-STAFF',
                        'name' => 'Warehouse Staff',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'WAR-MGR',
                        'salary_min' => 16000,
                        'salary_max' => 21000,
                        'overtime_eligible' => true,
                        'approved_headcount' => 20,
                        'rank' => 9,
                    ],
                ],
            ],
            'INV' => [
                'name' => 'Inventory',
                'description' => 'Inventory control, stock monitoring, and reconciliation.',
                'employee_count' => 10,
                'open_positions' => 0,
                'active_projects' => 2,
                'positions' => [
                    [
                        'code' => 'INV-MGR',
                        'name' => 'Inventory Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 35000,
                        'salary_max' => 45000,
                        'approved_headcount' => 1,
                        'rank' => 6,
                    ],
                    [
                        'code' => 'INV-CLERK',
                        'name' => 'Inventory Clerk',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'INV-MGR',
                        'salary_min' => 17000,
                        'salary_max' => 22000,
                        'overtime_eligible' => true,
                        'approved_headcount' => 4,
                        'rank' => 8,
                    ],
                ],
            ],
            'CRM' => [
                'name' => 'Customer Relationship',
                'description' => 'Sales, account management, and customer relations.',
                'employee_count' => 18,
                'open_positions' => 1,
                'active_projects' => 4,
                'positions' => [
                    [
                        'code' => 'CRM-MGR',
                        'name' => 'Account Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 35000,
                        'salary_max' => 50000,
                        'approved_headcount' => 2,
                        'rank' => 4,
                    ],
                    [
                        'code' => 'SALES-AGENT',
                        'name' => 'Sales Agent',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'CRM-MGR',
                        'salary_min' => 18000,
                        'salary_max' => 25000,
                        'approved_headcount' => 10,
                        'rank' => 8,
                    ],
                ],
            ],
            'FIN' => [
                'name' => 'Finance',
                'description' => 'Accounting, treasury, budgeting, and financial reporting.',
                'employee_count' => 9,
                'open_positions' => 1,
                'active_projects' => 3,
                'positions' => [
                    [
                        'code' => 'FIN-MGR',
                        'name' => 'Finance Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 50000,
                        'salary_max' => 70000,
                        'approved_headcount' => 1,
                        'rank' => 3,
                    ],
                    [
                        'code' => 'ACCOUNTANT',
                        'name' => 'Accountant',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'FIN-MGR',
                        'salary_min' => 28000,
                        'salary_max' => 40000,
                        'approved_headcount' => 3,
                        'rank' => 6,
                    ],
                ],
            ],
            'IT' => [
                'name' => 'IT & Systems',
                'description' => 'Information technology, systems support, and infrastructure.',
                'employee_count' => 7,
                'open_positions' => 1,
                'active_projects' => 5,
                'positions' => [
                    [
                        'code' => 'IT-MGR',
                        'name' => 'IT Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 50000,
                        'salary_max' => 70000,
                        'approved_headcount' => 1,
                        'rank' => 3,
                    ],
                    [
                        'code' => 'IT-SUPPORT',
                        'name' => 'IT Support Specialist',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'IT-MGR',
                        'salary_min' => 22000,
                        'salary_max' => 30000,
                        'approved_headcount' => 3,
                        'rank' => 7,
                    ],
                ],
            ],
            'LOG' => [
                'name' => 'Logistics',
                'description' => 'Transportation, deliveries, and logistics coordination.',
                'employee_count' => 15,
                'open_positions' => 0,
                'active_projects' => 2,
                'positions' => [
                    [
                        'code' => 'LOG-MGR',
                        'name' => 'Logistics Manager',
                        'management_level' => 'Middle Management',
                        'organization_level' => 2,
                        'salary_min' => 40000,
                        'salary_max' => 55000,
                        'approved_headcount' => 1,
                        'rank' => 5,
                    ],
                    [
                        'code' => 'LOG-COORD',
                        'name' => 'Logistics Coordinator',
                        'management_level' => 'Individual Contributor',
                        'organization_level' => 3,
                        'reports_to' => 'LOG-MGR',
                        'salary_min' => 20000,
                        'salary_max' => 28000,
                        'approved_headcount' => 4,
                        'rank' => 7,
                    ],
                ],
            ],
        ];

        foreach ($departments as $code => $data) {
            $department = Department::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $data['name'],
                    'category' => $data['category'] ?? DepartmentCategory::from($code),
                    'description' => $data['description'],
                    'employee_count' => $data['employee_count'],
                    'open_positions' => $data['open_positions'],
                    'active_projects' => $data['active_projects'],
                    'status' => 'active',
                ]
            );

            foreach ($data['positions'] as $position) {
                Position::updateOrCreate(
                    ['code' => $position['code']],
                    $this->positionAttributes($department, $position)
                );
            }
        }

        // Link reports_to relationships now that every position exists.
        foreach ($departments as $code => $data) {
            foreach ($data['positions'] as $position) {
                if (empty($position['reports_to'])) {
                    continue;
                }

                $parent = Position::where('code', $position['reports_to'])->first();
                if ($parent) {
                    Position::where('code', $position['code'])
                        ->update(['reports_to_id' => $parent->id]);
                }
            }
        }
    }

    protected function positionAttributes(Department $department, array $position): array
    {
        $departmentId = $department->id;

        return [
            'name' => $position['name'],
            'description' => $position['description'] ?? 'Actively supporting ' . $department->name . ' operations.',
            'department_id' => $departmentId,
            'management_level' => $position['management_level'],
            'organization_level' => $position['organization_level'],
            'responsibilities' => $position['responsibilities'] ?? $this->defaultResponsibilities($position['name']),
            'qualifications' => $position['qualifications'] ?? 'High school graduate or equivalent; relevant experience is an advantage.',
            'required_skills' => $position['required_skills'] ?? null,
            'salary_min' => $position['salary_min'],
            'salary_max' => $position['salary_max'],
            'overtime_eligible' => $position['overtime_eligible'] ?? false,
            'approved_headcount' => $position['approved_headcount'],
            'filled_positions' => 0,
            'vacant_positions' => $position['approved_headcount'],
            'status' => 'active',
            'rank' => $position['rank'] ?? null,
        ];
    }

    protected function defaultResponsibilities(string $positionName): string
    {
        return 'Carry out the day-to-day responsibilities of the ' . $positionName . ' role, follow company policies and procedures, and coordinate with the team to meet department goals.';
    }

    // ============================================
    // JOB POSTINGS
    // ============================================

    protected function seedJobPostings(): void
    {
        $postings = [
            [
                'posting_id' => 'JOB-MAN-001',
                'title' => 'Machine Operator',
                'position_code' => 'MACH-OP',
                'department_code' => 'MAN',
                'vacancies' => 5,
                'hiring_priority' => 'Urgent',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 18000,
                'salary_max' => 24000,
                'require_final_interview' => false,
                'expected_start_date' => now()->addWeeks(2)->toDateString(),
                'closing_date' => now()->addDays(60)->toDateString(),
                'notes' => 'Handle production machines in the textile manufacturing line. Shifting schedule with overtime opportunities.',
            ],
            [
                'posting_id' => 'JOB-MAN-002',
                'title' => 'Quality Control Inspector',
                'position_code' => 'QC-INSPECTOR',
                'department_code' => 'MAN',
                'vacancies' => 2,
                'hiring_priority' => 'Normal',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 19000,
                'salary_max' => 25000,
                'require_final_interview' => true,
                'expected_start_date' => now()->addWeeks(3)->toDateString(),
                'closing_date' => now()->addDays(45)->toDateString(),
                'notes' => 'Inspect finished fabrics against quality standards before packing.',
            ],
            [
                'posting_id' => 'JOB-WAR-001',
                'title' => 'Warehouse Staff',
                'position_code' => 'WAR-STAFF',
                'department_code' => 'WAR',
                'vacancies' => 3,
                'hiring_priority' => 'Normal',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 16000,
                'salary_max' => 21000,
                'require_final_interview' => false,
                'expected_start_date' => now()->addWeeks(2)->toDateString(),
                'closing_date' => now()->addDays(60)->toDateString(),
                'notes' => 'Support receiving, packing, and dispatch at the main facility.',
            ],
            [
                'posting_id' => 'JOB-CRM-001',
                'title' => 'Sales Agent',
                'position_code' => 'SALES-AGENT',
                'department_code' => 'CRM',
                'vacancies' => 3,
                'hiring_priority' => 'High',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 18000,
                'salary_max' => 25000,
                'require_final_interview' => true,
                'expected_start_date' => now()->addWeeks(2)->toDateString(),
                'closing_date' => now()->addDays(45)->toDateString(),
                'notes' => 'Manage client accounts and drive sales of fabric and textile products. Commission structure available.',
            ],
            [
                'posting_id' => 'JOB-FIN-001',
                'title' => 'Accountant',
                'position_code' => 'ACCOUNTANT',
                'department_code' => 'FIN',
                'vacancies' => 1,
                'hiring_priority' => 'Normal',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 28000,
                'salary_max' => 40000,
                'require_final_interview' => true,
                'expected_start_date' => now()->addWeeks(4)->toDateString(),
                'closing_date' => now()->addDays(40)->toDateString(),
                'notes' => 'Handle general accounting, payable/receivable, and monthly financial reports.',
            ],
            [
                'posting_id' => 'JOB-IT-001',
                'title' => 'IT Support Specialist',
                'position_code' => 'IT-SUPPORT',
                'department_code' => 'IT',
                'vacancies' => 1,
                'hiring_priority' => 'Normal',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 22000,
                'salary_max' => 30000,
                'require_final_interview' => true,
                'expected_start_date' => now()->addWeeks(3)->toDateString(),
                'closing_date' => now()->addDays(45)->toDateString(),
                'notes' => 'Provide end-user support for the ERP, network, and office systems.',
            ],
            [
                'posting_id' => 'JOB-HRM-001',
                'title' => 'Recruitment Specialist',
                'position_code' => 'REC-SPEC',
                'department_code' => 'HRM',
                'vacancies' => 1,
                'hiring_priority' => 'Normal',
                'employment_type' => 'full-time',
                'work_mode' => 'On-site',
                'salary_min' => 22000,
                'salary_max' => 30000,
                'require_final_interview' => true,
                'expected_start_date' => now()->addWeeks(3)->toDateString(),
                'closing_date' => now()->addDays(50)->toDateString(),
                'notes' => 'Support the end-to-end recruitment process from screening to onboarding.',
            ],
        ];

        foreach ($postings as $posting) {
            $position = Position::where('code', $posting['position_code'])->first();
            $department = Department::where('code', $posting['department_code'])->first();
            $employmentType = EmploymentType::where('slug', $posting['employment_type'])->first();

            $departmentName = $department?->name ?? $posting['department_code'];
            $employmentTypeName = $employmentType?->name ?? 'Full-time';

            JobPosting::updateOrCreate(
                ['posting_id' => $posting['posting_id']],
                [
                    'title' => $posting['title'],
                    'position_id' => $position?->id,
                    'department' => $departmentName,
                    'reports_to' => $position?->reportsTo?->name,
                    'salary_min' => $posting['salary_min'],
                    'salary_max' => $posting['salary_max'],
                    'vacancies' => $posting['vacancies'],
                    'filled_vacancies' => 0,
                    'hiring_priority' => $posting['hiring_priority'],
                    'status' => 'Published',
                    'recruiter' => 'HR Team',
                    'hiring_manager' => $position?->reportsTo?->name ?? $departmentName,
                    'work_location' => 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite',
                    'employment_type' => $employmentTypeName,
                    'employment_type_id' => $employmentType?->id,
                    'work_mode' => $posting['work_mode'],
                    'work_schedule' => 'Monday to Saturday',
                    'salary_visibility' => 'Show Range',
                    'recruitment_notes' => $posting['notes'],
                    'internal_notes' => $posting['notes'],
                    'require_initial_interview' => true,
                    'require_final_interview' => $posting['require_final_interview'],
                    'published_date' => now(),
                    'expected_start_date' => $posting['expected_start_date'],
                    'closing_date' => $posting['closing_date'],
                ]
            );
        }
    }

    // ============================================
    // APPLICANTS, APPLICATIONS & INTERVIEWS
    // ============================================

    protected function seedApplicants(): void
    {
        $interviewerId = \App\Models\User::query()->first()?->id;

        $applicants = [
            // ============ JOB-MAN-001 - Machine Operator ============
            [
                'email' => 'carlo.santos@example.com',
                'first_name' => 'Carlo',
                'middle_name' => 'Dela Cruz',
                'last_name' => 'Santos',
                'phone' => '0917 555 0101',
                'profile' => $this->profileFields([
                    'birth_date' => '1998-04-12',
                    'gender' => 'Male',
                    'highest_education' => 'College Graduate',
                    'course' => 'Industrial Technology',
                    'graduation_year' => '2019',
                    'skills' => ['Machine Operation', 'Quality Inspection', 'Basic Maintenance'],
                    'work_experience' => [
                        ['company' => 'ABC Garments Inc.', 'role' => 'Machine Operator', 'years' => '2020-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-MAN-001',
                    'status' => ApplicationStatus::Submitted->value,
                    'application_date' => now()->subDays(2),
                    'expected_salary' => 19000,
                    'notice_period' => 'Immediate',
                    'availability_date' => now()->addWeek()->toDateString(),
                    'cover_letter' => 'I am applying for the Machine Operator position. I have four years of experience operating textile machines and can work shifting schedules.',
                ],
            ],
            [
                'email' => 'daniel.ramos@example.com',
                'first_name' => 'Daniel',
                'last_name' => 'Ramos',
                'phone' => '0918 555 0202',
                'profile' => $this->profileFields([
                    'birth_date' => '1996-09-30',
                    'gender' => 'Male',
                    'highest_education' => 'College Level',
                    'course' => 'Mechanical Engineering',
                    'graduation_year' => '2018',
                    'skills' => ['Machine Operation', 'Preventive Maintenance'],
                    'work_experience' => [
                        ['company' => 'Rizal Steel Corp.', 'role' => 'Machinist', 'years' => '2018-2023'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-MAN-001',
                    'status' => ApplicationStatus::Screening->value,
                    'application_date' => now()->subDays(5),
                    'expected_salary' => 20000,
                    'notice_period' => '30_Days',
                    'availability_date' => now()->addWeeks(4)->toDateString(),
                    'reviewed_at' => now()->subDays(1),
                ],
            ],

            // ============ JOB-MAN-002 - Quality Control Inspector ============
            [
                'email' => 'miguel.torres@example.com',
                'first_name' => 'Miguel',
                'last_name' => 'Torres',
                'phone' => '0919 555 0303',
                'profile' => $this->profileFields([
                    'birth_date' => '1995-02-18',
                    'gender' => 'Male',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Industrial Engineering',
                    'graduation_year' => '2017',
                    'skills' => ['Quality Control', 'Fabric Inspection', '4-Point System'],
                    'work_experience' => [
                        ['company' => 'JM Fabric Mills', 'role' => 'QA Inspector', 'years' => '2017-2023'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-MAN-002',
                    'status' => ApplicationStatus::Interviewed->value,
                    'application_date' => now()->subDays(8),
                    'expected_salary' => 21000,
                    'notice_period' => '15_Days',
                    'availability_date' => now()->addWeeks(2)->toDateString(),
                    'reviewed_at' => now()->subDays(6),
                ],
                'interviews' => [
                    [
                        'type' => 'Initial Interview',
                        'method' => 'Onsite',
                        'location' => 'HR Office - Imus Facility',
                        'status' => 'Completed',
                        'result' => 'Passed',
                        'date' => now()->subDays(4)->toDateString(),
                        'start_time' => '10:00',
                        'end_time' => '10:45',
                        'notes' => 'Candidate has strong fabric inspection background. Recommended to proceed to final interview.',
                        'evaluation' => [
                            'communication_skills' => 4,
                            'relevant_skills' => 4,
                            'technical_knowledge' => 4,
                            'problem_solving' => 4,
                            'work_experience' => 4,
                            'adaptability' => 4,
                            'teamwork' => 5,
                            'professionalism' => 4,
                            'strengths' => 'Solid quality inspection experience; very familiar with textile standards.',
                            'concerns' => 'None significant.',
                            'interview_notes' => 'Well-prepared, answered technical questions with confidence.',
                            'result' => 'passed',
                            'recommendation' => 'proceed_to_final_interview',
                        ],
                    ],
                ],
            ],
            [
                'email' => 'luis.villanueva@example.com',
                'first_name' => 'Luis',
                'last_name' => 'Villanueva',
                'phone' => '0920 555 0404',
                'profile' => $this->profileFields([
                    'birth_date' => '1999-11-05',
                    'gender' => 'Male',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Information Technology',
                    'graduation_year' => '2021',
                    'skills' => ['Detail-oriented', 'Documentation', 'Reporting'],
                    'work_experience' => [
                        ['company' => 'FPJ Trading', 'role' => 'Inventory Staff', 'years' => '2021-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-MAN-002',
                    'status' => ApplicationStatus::Shortlisted->value,
                    'application_date' => now()->subDays(3),
                    'expected_salary' => 19500,
                    'notice_period' => 'Immediate',
                    'availability_date' => now()->addWeek()->toDateString(),
                    'reviewed_at' => now()->subDays(1),
                ],
            ],

            // ============ JOB-WAR-001 - Warehouse Staff ============
            [
                'email' => 'marco.reyes@example.com',
                'first_name' => 'Marco',
                'last_name' => 'Reyes',
                'phone' => '0921 555 0505',
                'profile' => $this->profileFields([
                    'birth_date' => '1997-06-23',
                    'gender' => 'Male',
                    'highest_education' => 'High School Graduate',
                    'school' => 'Imus National High School',
                    'course' => null,
                    'graduation_year' => '2015',
                    'skills' => ['Forklift Operation', 'Packing', 'Inventory'],
                    'work_experience' => [
                        ['company' => 'SM Warehouse', 'role' => 'Warehouse Assistant', 'years' => '2016-2023'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-WAR-001',
                    'status' => ApplicationStatus::InterviewScheduled->value,
                    'application_date' => now()->subDays(4),
                    'expected_salary' => 18000,
                    'notice_period' => '15_Days',
                    'availability_date' => now()->addWeeks(2)->toDateString(),
                    'reviewed_at' => now()->subDays(2),
                ],
                'interviews' => [
                    [
                        'type' => 'Initial Interview',
                        'method' => 'Onsite',
                        'location' => 'HR Office - Imus Facility',
                        'status' => 'Scheduled',
                        'result' => 'Pending',
                        'date' => now()->addDays(3)->toDateString(),
                        'start_time' => '09:00',
                        'end_time' => '09:30',
                        'notes' => 'Candidate has warehouse experience. Verify forklift certification during interview.',
                    ],
                ],
            ],

            // ============ JOB-CRM-001 - Sales Agent ============
            [
                'email' => 'alex.garcia@example.com',
                'first_name' => 'Alexandre',
                'middle_name' => 'Santos',
                'last_name' => 'Garcia',
                'phone' => '0919 555 0606',
                'profile' => $this->profileFields([
                    'birth_date' => '1994-01-27',
                    'gender' => 'Male',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Business Administration',
                    'graduation_year' => '2016',
                    'skills' => ['Sales', 'Account Management', 'Negotiation'],
                    'work_experience' => [
                        ['company' => 'Textile World PH', 'role' => 'Sales Representative', 'years' => '2018-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-CRM-001',
                    'status' => ApplicationStatus::Interviewed->value,
                    'application_date' => now()->subDays(9),
                    'expected_salary' => 22000,
                    'notice_period' => '30_Days',
                    'availability_date' => now()->addWeeks(4)->toDateString(),
                    'reviewed_at' => now()->subDays(7),
                ],
                'interviews' => [
                    [
                        'type' => 'Initial Interview',
                        'method' => 'Online',
                        'meeting_link' => 'https://meet.example.com/alex-garcia',
                        'status' => 'Completed',
                        'result' => 'Passed',
                        'date' => now()->subDays(5)->toDateString(),
                        'start_time' => '14:00',
                        'end_time' => '14:45',
                        'notes' => 'Excellent communication and strong sales track record. Recommend for final interview.',
                        'evaluation' => [
                            'communication_skills' => 5,
                            'relevant_skills' => 5,
                            'technical_knowledge' => 4,
                            'problem_solving' => 4,
                            'work_experience' => 5,
                            'adaptability' => 4,
                            'teamwork' => 4,
                            'professionalism' => 5,
                            'strengths' => 'Elite communication skills and a proven sales record in textiles.',
                            'concerns' => 'Notice period of 30 days is a bit long.',
                            'interview_notes' => 'Can start immediately after notice period. Salary expectations within range.',
                            'result' => 'passed',
                            'recommendation' => 'proceed_to_final_interview',
                        ],
                    ],
                ],
            ],
            [
                'email' => 'jenny.lim@example.com',
                'first_name' => 'Jenny',
                'last_name' => 'Lim',
                'phone' => '0917 555 0707',
                'profile' => $this->profileFields([
                    'birth_date' => '2000-03-15',
                    'gender' => 'Female',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Marketing',
                    'graduation_year' => '2022',
                    'skills' => ['Customer Service', 'Social Media Marketing', 'Closing'],
                    'work_experience' => [
                        ['company' => 'Fashion Retailers Inc.', 'role' => 'Sales Associate', 'years' => '2022-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-CRM-001',
                    'status' => ApplicationStatus::Submitted->value,
                    'application_date' => now()->subDays(1),
                    'expected_salary' => 19500,
                    'notice_period' => 'Immediate',
                    'availability_date' => now()->addDays(5)->toDateString(),
                    'cover_letter' => 'Fresh out of a sales associate role, I am eager to grow as a Sales Agent for Monti fabric products.',
                ],
            ],

            // ============ JOB-FIN-001 - Accountant ============
            [
                'email' => 'karen.tan@example.com',
                'first_name' => 'Karen',
                'middle_name' => 'Lim',
                'last_name' => 'Tan',
                'phone' => '0918 555 0808',
                'profile' => $this->profileFields([
                    'birth_date' => '1993-07-08',
                    'gender' => 'Female',
                    'highest_education' => 'Board Passer',
                    'course' => 'BS Accountancy',
                    'graduation_year' => '2015',
                    'skills' => ['Accounting', 'Payables/Receivables', 'BIR Compliance'],
                    'work_experience' => [
                        ['company' => 'Sikat Accounting Firm', 'role' => 'Junior Accountant', 'years' => '2016-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-FIN-001',
                    'status' => ApplicationStatus::Shortlisted->value,
                    'application_date' => now()->subDays(6),
                    'expected_salary' => 35000,
                    'notice_period' => '30_Days',
                    'availability_date' => now()->addWeeks(4)->toDateString(),
                    'reviewed_at' => now()->subDays(3),
                ],
            ],

            // ============ JOB-IT-001 - IT Support Specialist ============
            [
                'email' => 'paul.navarro@example.com',
                'first_name' => 'Paul',
                'last_name' => 'Navarro',
                'phone' => '0920 555 0909',
                'profile' => $this->profileFields([
                    'birth_date' => '1996-12-02',
                    'gender' => 'Male',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Information Technology',
                    'graduation_year' => '2018',
                    'skills' => ['Network Support', 'Troubleshooting', 'Windows Server'],
                    'work_experience' => [
                        ['company' => 'Nordic Tech Solutions', 'role' => 'IT Support', 'years' => '2019-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-IT-001',
                    'status' => ApplicationStatus::Interviewed->value,
                    'application_date' => now()->subDays(10),
                    'expected_salary' => 26000,
                    'notice_period' => '15_Days',
                    'availability_date' => now()->addWeeks(2)->toDateString(),
                    'reviewed_at' => now()->subDays(8),
                ],
                'interviews' => [
                    [
                        'type' => 'Initial Interview',
                        'method' => 'Onsite',
                        'location' => 'IT Office - Imus Facility',
                        'status' => 'Completed',
                        'result' => 'Passed',
                        'date' => now()->subDays(6)->toDateString(),
                        'start_time' => '11:00',
                        'end_time' => '11:50',
                        'notes' => 'Strong practical troubleshooting skills. Recommend proceeding to final interview.',
                        'evaluation' => [
                            'communication_skills' => 4,
                            'relevant_skills' => 5,
                            'technical_knowledge' => 4,
                            'problem_solving' => 5,
                            'work_experience' => 4,
                            'adaptability' => 4,
                            'teamwork' => 4,
                            'professionalism' => 4,
                            'strengths' => 'Hands-on IT support background with a calm approach to incidents.',
                            'concerns' => 'Limited ERP exposure, open to learning.',
                            'interview_notes' => 'Recommended to final interview; technical assessment passed.',
                            'result' => 'passed',
                            'recommendation' => 'proceed_to_final_interview',
                        ],
                    ],
                ],
            ],
            [
                'email' => 'grace.mendoza@example.com',
                'first_name' => 'Grace',
                'last_name' => 'Mendoza',
                'phone' => '0921 555 1010',
                'profile' => $this->profileFields([
                    'birth_date' => '1998-08-19',
                    'gender' => 'Female',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Computer Science',
                    'graduation_year' => '2020',
                    'skills' => ['Helpdesk', 'Hardware Repair', 'SQL Basics'],
                    'work_experience' => [
                        ['company' => 'ConnectTech PH', 'role' => 'Technical Support', 'years' => '2021-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-IT-001',
                    'status' => ApplicationStatus::Screening->value,
                    'application_date' => now()->subDays(4),
                    'expected_salary' => 23500,
                    'notice_period' => '15_Days',
                    'availability_date' => now()->addWeeks(2)->toDateString(),
                    'reviewed_at' => now()->subDays(2),
                ],
            ],

            // ============ JOB-HRM-001 - Recruitment Specialist ============
            [
                'email' => 'nina.cruz@example.com',
                'first_name' => 'Nina',
                'middle_name' => 'Reyes',
                'last_name' => 'Cruz',
                'phone' => '0917 555 1111',
                'profile' => $this->profileFields([
                    'birth_date' => '1997-05-14',
                    'gender' => 'Female',
                    'highest_education' => 'College Graduate',
                    'course' => 'BS Psychology',
                    'graduation_year' => '2019',
                    'skills' => ['Recruitment', 'Interviewing', 'Onboarding'],
                    'work_experience' => [
                        ['company' => 'Staffsource PH', 'role' => 'Recruitment Assistant', 'years' => '2020-2024'],
                    ],
                ]),
                'application' => [
                    'job' => 'JOB-HRM-001',
                    'status' => ApplicationStatus::Submitted->value,
                    'application_date' => now()->subDays(2),
                    'expected_salary' => 24000,
                    'notice_period' => '30_Days',
                    'availability_date' => now()->addWeeks(4)->toDateString(),
                    'cover_letter' => 'Passionate about end-to-end recruitment. I have supported hiring for manufacturing roles for the past four years.',
                ],
            ],
        ];

        foreach ($applicants as $applicant) {
            $account = ApplicantAccount::updateOrCreate(
                ['email' => $applicant['email']],
                [
                    'password' => $applicant['password'] ?? 'Password123!',
                    'email_verified_at' => now()->subDays(10),
                    'is_active' => true,
                    'last_login_at' => now()->subDay(),
                ]
            );

            $profile = $applicant['profile'];
            $profile['email'] = $applicant['email'];
            $profile['phone'] = $applicant['phone'];

            ApplicantProfile::updateOrCreate(
                ['applicant_account_id' => $account->id],
                $profile
            );

            $applicationData = $applicant['application'];
            $jobPosting = JobPosting::where('posting_id', $applicationData['job'])->first();

            $application = ApplicantApplication::updateOrCreate(
                [
                    'applicant_account_id' => $account->id,
                    'job_posting_id' => $jobPosting?->id,
                ],
                [
                    'first_name' => $applicant['first_name'],
                    'middle_name' => $applicant['middle_name'] ?? null,
                    'last_name' => $applicant['last_name'],
                    'email' => $applicant['email'],
                    'phone' => $applicant['phone'],
                    'cover_letter' => $applicationData['cover_letter'] ?? null,
                    'expected_salary' => $applicationData['expected_salary'] ?? null,
                    'availability_date' => $applicationData['availability_date'] ?? now()->addDays(30)->toDateString(),
                    'notice_period' => $applicationData['notice_period'] ?? '30_Days',
                    'status' => $applicationData['status'],
                    'application_date' => $applicationData['application_date'] ?? now(),
                    'reviewed_at' => $applicationData['reviewed_at'] ?? null,
                    'reviewed_by' => !empty($applicationData['reviewed_at']) ? $interviewerId : null,
                ]
            );

            foreach ($applicant['interviews'] ?? [] as $interview) {
                $evaluation = $interview['evaluation'] ?? null;
                unset($interview['evaluation']);

                $interviewRow = Interview::updateOrCreate(
                    [
                        'application_id' => $application->id,
                        'type' => $interview['type'],
                    ],
                    array_merge([
                        'interviewer_id' => $interviewerId,
                        'candidate_name' => trim($applicant['first_name'] . ' ' . $applicant['last_name']),
                        'position' => $jobPosting?->title ?? 'Position',
                        'created_by' => $interviewerId,
                        'updated_by' => $interviewerId,
                        'evaluation' => null,
                    ], $interview)
                );

                if ($evaluation) {
                    $ratingFields = [
                        'communication_skills',
                        'relevant_skills',
                        'technical_knowledge',
                        'problem_solving',
                        'work_experience',
                        'adaptability',
                        'teamwork',
                        'professionalism',
                    ];

                    $ratings = [];
                    foreach ($ratingFields as $field) {
                        $ratings[] = $evaluation[$field] ?? 0;
                    }

                    InterviewEvaluation::updateOrCreate(
                        ['interview_id' => $interviewRow->id],
                        array_merge([
                            'application_id' => $application->id,
                            'interviewer_id' => $interviewerId,
                            'overall_score' => InterviewEvaluation::computeOverallScore($ratings),
                            'submitted_at' => $interviewRow->date,
                        ], $evaluation)
                    );
                }
            }
        }
    }

    private function profileFields(array $overrides = []): array
    {
        return array_merge([
            'birth_date' => '1995-01-01',
            'gender' => 'Female',
            'civil_status' => 'Single',
            'street' => '123 Mabini St.',
            'barangay' => 'Bayan Luma',
            'city' => 'Imus',
            'province' => 'Cavite',
            'zip_code' => '4103',
            'highest_education' => 'College Graduate',
            'school' => 'Cavite State University',
            'course' => 'Business Administration',
            'graduation_year' => '2019',
            'skills' => ['Communication', 'Computer Literacy'],
            'work_experience' => [
                ['company' => 'Cavite Textile Mills', 'role' => 'Production Staff', 'years' => '2021-2024'],
            ],
        ], $overrides);
    }
}