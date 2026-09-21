<?php

use App\Enums\OnboardingCategory;
use App\Enums\OnboardingInputType;
use App\Enums\OnboardingItemStatus;
use App\Enums\OnboardingTemplateStatus;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\Department;
use App\Models\hrm\EmploymentType;
use App\Models\hrm\JobPosting;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Models\hrm\OnboardingTemplateItem;
use App\Models\hrm\Position;
use App\Services\Onboarding\OnboardingService;
use App\Services\Onboarding\OnboardingTemplateService;
use Illuminate\Support\Facades\Hash;

function templateTestDepartment(): Department
{
    return Department::create(['code' => 'DEPT' . substr(uniqid(), -4), 'name' => 'Template Test Dept']);
}

function templateTestPosition(Department $department): Position
{
    return Position::create([
        'code' => 'POS' . substr(uniqid(), -4),
        'name' => 'Template Test Position',
        'department_id' => $department->id,
        'status' => 'active',
    ]);
}

function templateTestEmploymentType(): EmploymentType
{
    return EmploymentType::create([
        'name' => 'Full-time',
        'slug' => 'full-time-' . substr(uniqid(), -4),
        'is_active' => true,
    ]);
}

function templateTestTemplate(string $code, array $attributes = []): OnboardingTemplate
{
    return OnboardingTemplate::create(array_merge([
        'code' => $code,
        'name' => $code . ' name',
        'status' => OnboardingTemplateStatus::Active->value,
        'version' => 1,
    ], $attributes));
}

function templateTestApplication(?JobPosting $posting = null): ApplicantApplication
{
    $applicant = ApplicantAccount::create([
        'email' => 'template_' . uniqid() . '@example.com',
        'password' => Hash::make('secret'),
        'is_active' => true,
        'lockout_cycle' => 0,
    ]);

    if (!$posting) {
        $posting = JobPosting::create([
            'posting_id' => 'JOB-' . substr(uniqid(), -6),
            'title' => 'Template Test Job',
            'department' => 'IT',
            'status' => 'Published',
        ]);
    }

    return ApplicantApplication::create([
        'applicant_account_id' => $applicant->id,
        'job_posting_id' => $posting->id,
        'first_name' => 'Temp',
        'last_name' => 'Tester',
        'email' => $applicant->email,
        'status' => 'Onboarding',
        'application_date' => now(),
    ]);
}

it('stores a template with a generated code when none is provided', function () {
    $service = new OnboardingTemplateService();

    $template = $service->store([
        'name' => 'Generated Code Template',
        'status' => OnboardingTemplateStatus::Draft->value,
        'is_default' => false,
    ]);

    expect($template->code)->not->toBeNull()
        ->and($template->version)->toBe(1)
        ->and(OnboardingTemplate::where('code', $template->code)->exists())->toBeTrue();
});

it('duplicates a template copying active items and resetting lifecycle fields', function () {
    $service = new OnboardingTemplateService();
    $template = templateTestTemplate('TMP-DUP-' . substr(uniqid(), -4));

    $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Submit Resume',
        'input_type' => OnboardingInputType::DocumentUpload->value,
        'is_required' => true,
        'applicant_visible' => true,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $template->items()->create([
        'category' => OnboardingCategory::HRProcessing->value,
        'name' => 'Legacy item',
        'input_type' => OnboardingInputType::Task->value,
        'is_required' => false,
        'applicant_visible' => false,
        'sort_order' => 2,
        'is_active' => false,
    ]);

    $copy = $service->duplicate($template);

    expect($copy->id)->not->toBe($template->id)
        ->and($copy->code)->not->toBe($template->code)
        ->and($copy->name)->toContain('(Copy)')
        ->and($copy->status)->toBe(OnboardingTemplateStatus::Draft->value)
        ->and($copy->is_default)->toBeFalse()
        ->and($copy->items()->count())->toBe(1)
        ->and($copy->activeItems()->count())->toBe(1)
        ->and($copy->items()->first()->input_type)->toBe(OnboardingInputType::DocumentUpload->value);
});

it('reorders template items by sort order', function () {
    $template = templateTestTemplate('TMP-ORD-' . substr(uniqid(), -4));
    $a = $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'A',
        'input_type' => OnboardingInputType::Text->value,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $b = $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'B',
        'input_type' => OnboardingInputType::Text->value,
        'sort_order' => 2,
        'is_active' => true,
    ]);

    (new OnboardingTemplateService())->reorder($template, [$b->id, $a->id]);

    $orders = $template->activeItems()->pluck('sort_order', 'id');
    expect($orders[$b->id])->toBe(0)
        ->and($orders[$a->id])->toBe(1);
});

it('guards deletion when onboarding records exist', function () {
    $service = new OnboardingTemplateService();
    $template = templateTestTemplate('TMP-GRD-' . substr(uniqid(), -4));

    expect($service->canDelete($template))->toBeTrue();

    OnboardingRecord::create(['application_id' => templateTestApplication()->id, 'status' => 'In Progress']);

    expect($service->canDelete($template))->toBeTrue();

    $template->items()->create([
        'category' => OnboardingCategory::HRProcessing->value,
        'name' => 'Sign Contract',
        'input_type' => OnboardingInputType::Task->value,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    OnboardingRecord::first()->update(['template_id' => $template->id]);

    expect($service->canDelete($template))->toBeFalse();
});

it('resolves the most specific template across applicability rules', function () {
    $department = templateTestDepartment();
    $position = templateTestPosition($department);
    $employmentType = templateTestEmploymentType();

    $default = templateTestTemplate('TMP-DEF', ['is_default' => true]);
    templateTestTemplate('TMP-MODE', [
        'department_id' => $department->id,
        'employment_type_id' => $employmentType->id,
        'work_mode' => 'Hybrid',
    ]);
    $specific = templateTestTemplate('TMP-SPEC', [
        'position_id' => $position->id,
        'department_id' => $department->id,
        'employment_type_id' => $employmentType->id,
        'work_mode' => 'Hybrid',
    ]);

    $posting = JobPosting::create([
        'posting_id' => 'JOB-' . substr(uniqid(), -6),
        'title' => 'Specific Role',
        'department' => 'IT',
        'position_id' => $position->id,
        'employment_type_id' => $employmentType->id,
        'work_mode' => 'Hybrid',
        'status' => 'Published',
    ]);
    $application = templateTestApplication($posting);

    $resolved = (new OnboardingService())->resolveTemplate($application);

    expect($resolved->code)->toBe($specific->code);
});

it('falls back to the default template when nothing matches', function () {
    $default = templateTestTemplate('TMP-DEF2', ['is_default' => true]);
    templateTestTemplate('TMP-EMPLOY', [
        'employment_type_id' => EmploymentType::create([
            'name' => 'Contract',
            'slug' => 'contract-' . substr(uniqid(), -4),
            'is_active' => true,
        ])->id,
    ]);

    $posting = JobPosting::create([
        'posting_id' => 'JOB-' . substr(uniqid(), -6),
        'title' => 'Any Role',
        'department' => 'Ops',
        'work_mode' => 'On-site',
        'status' => 'Published',
    ]);
    $application = templateTestApplication($posting);

    $resolved = (new OnboardingService())->resolveTemplate($application);

    expect($resolved->code)->toBe($default->code);
});

it('never resolves a non-active template', function () {
    $default = templateTestTemplate('TMP-DEF3', ['is_default' => true]);
    templateTestTemplate('TMP-DRAFT', [
        'is_default' => false,
        'status' => OnboardingTemplateStatus::Draft->value,
    ]);

    $application = templateTestApplication();

    $resolved = (new OnboardingService())->resolveTemplate($application);

    expect($resolved->code)->toBe($default->code);
});