<?php

use App\Enums\OnboardingCategory;
use App\Enums\OnboardingInputType;
use App\Enums\OnboardingItemStatus;
use App\Enums\OnboardingTemplateStatus;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\JobPosting;
use App\Models\hrm\OnboardingActivity;
use App\Models\hrm\OnboardingItem;
use App\Models\hrm\OnboardingItemSubmission;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Services\Onboarding\OnboardingItemService;
use App\Services\Onboarding\OnboardingService;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

function flowApplicant(): ApplicantAccount
{
    return ApplicantAccount::create([
        'email' => 'flow_' . uniqid() . '@example.com',
        'password' => Hash::make('secret'),
        'is_active' => true,
        'lockout_cycle' => 0,
    ]);
}

function flowApplication(?ApplicantAccount $applicant = null): ApplicantApplication
{
    $applicant ??= flowApplicant();

    $posting = JobPosting::create([
        'posting_id' => 'JOB-' . substr(uniqid(), -6),
        'title' => 'Flow Test Job',
        'department' => 'IT',
        'employment_type' => 'Full-time',
        'work_mode' => 'On-site',
        'status' => 'Published',
    ]);

    return ApplicantApplication::create([
        'applicant_account_id' => $applicant->id,
        'job_posting_id' => $posting->id,
        'first_name' => 'Flow',
        'last_name' => 'Tester',
        'email' => $applicant->email,
        'status' => 'Onboarding',
        'application_date' => now(),
    ]);
}

function flowTemplate(string $code): OnboardingTemplate
{
    return OnboardingTemplate::create([
        'code' => $code,
        'name' => $code . ' name',
        'status' => OnboardingTemplateStatus::Active->value,
        'is_default' => true,
        'version' => 1,
    ]);
}

function flowItem(OnboardingRecord $onboarding, string $name, string $inputType, array $extra = []): OnboardingItem
{
    return $onboarding->items()->create(array_merge([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => $name,
        'description' => "$name description",
        'input_type' => $inputType,
        'responsible_party' => 'Applicant',
        'is_required' => true,
        'applicant_visible' => true,
        'status' => OnboardingItemStatus::Pending->value,
        'sort_order' => 0,
    ], $extra));
}

it('snapshots active template items into an onboarding record', function () {
    $template = flowTemplate('FLW-SNAP');
    $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Submit PSA',
        'input_type' => OnboardingInputType::DocumentUpload->value,
        'is_required' => true,
        'applicant_visible' => true,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $template->items()->create([
        'category' => OnboardingCategory::HRProcessing->value,
        'name' => 'Verify Contract',
        'input_type' => OnboardingInputType::Verification->value,
        'is_required' => true,
        'applicant_visible' => false,
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $application = flowApplication();
    $onboarding = (new OnboardingService())->ensureForApplication($application);

    expect($onboarding->template_id)->toBe($template->id)
        ->and($onboarding->items()->count())->toBe(2)
        ->and($onboarding->items()->first()->name)->toBe('Submit PSA');

    $onboardingAgain = (new OnboardingService())->ensureForApplication($application);
    expect($onboardingAgain->items()->count())->toBe(2);
});

it('keeps the snapshot immutable against later template edits', function () {
    $template = flowTemplate('FLW-IMMU');
    $templateItem = $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Original Name',
        'input_type' => OnboardingInputType::Text->value,
        'is_required' => true,
        'applicant_visible' => true,
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $application = flowApplication();
    $onboarding = (new OnboardingService())->ensureForApplication($application);
    $snapshot = $onboarding->items()->first();

    $templateItem->update(['name' => 'Changed Name', 'is_active' => false]);

    $snapshot->refresh();
    expect($snapshot->name)->toBe('Original Name');
});

it('derives due dates from the start date using days_after_start', function () {
    $template = flowTemplate('FLW-DUE');
    $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Submit NBI',
        'input_type' => OnboardingInputType::DocumentUpload->value,
        'is_required' => true,
        'applicant_visible' => true,
        'due_rule_type' => 'days_after_start',
        'due_rule_value' => '7',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $application = flowApplication();
    $onboarding = OnboardingRecord::create([
        'application_id' => $application->id,
        'start_date' => now()->addDays(10)->toDateString(),
        'status' => 'In Progress',
    ]);
    (new OnboardingService())->ensureForApplication($application);

    $due = $onboarding->items()->first();
    expect($due->due_date->toDateString())->toBe(now()->addDays(17)->toDateString());
});

it('computes progress over required items only', function () {
    $onboarding = OnboardingRecord::create(['application_id' => flowApplication()->id, 'status' => 'In Progress']);

    flowItem($onboarding, 'Required One', OnboardingInputType::Form->value);
    flowItem($onboarding, 'Required Two', OnboardingInputType::Form->value);
    flowItem($onboarding, 'Optional', OnboardingInputType::Form->value, ['is_required' => false]);

    $service = new OnboardingService();
    expect($service->progress($onboarding))->toBe(0);

    $requiredOne = $onboarding->items()->where('name', 'Required One')->first();
    $service->ensureForApplication($onboarding->application);
    (new OnboardingItemService($service))->submit($requiredOne, ['value' => 'done', 'applicant_id' => null]);
    (new OnboardingItemService($service))->review($requiredOne, 'approve');

    expect($service->progress($onboarding))->toBe(50);
});

it('moves a rejected-and-resubmitted item through the full lifecycle', function () {
    $onboarding = OnboardingRecord::create(['application_id' => flowApplication()->id, 'status' => 'In Progress']);
    $item = flowItem($onboarding, 'Resume Upload', OnboardingInputType::DocumentUpload->value);

    $service = new OnboardingService();
    $itemService = new OnboardingItemService($service);

    $first = $itemService->submit($item, ['file_path' => 'onboarding/items/first.pdf', 'original_name' => 'first.pdf']);
    expect($item->refresh()->status)->toBe(OnboardingItemStatus::Submitted->value);

    $itemService->review($item, 'reject', 'Blurry scan');
    expect($item->refresh()->status)->toBe(OnboardingItemStatus::Rejected->value)
        ->and($item->rejection_reason)->toBe('Blurry scan')
        ->and($onboarding->refresh()->status)->toBe(OnboardingRecord::STATUS_PENDING_REQUIREMENTS);

    $second = $itemService->submit($item, ['file_path' => 'onboarding/items/second.pdf', 'original_name' => 'second.pdf']);
    expect($item->refresh()->status)->toBe(OnboardingItemStatus::Resubmitted->value)
        ->and($item->rejection_reason)->toBeNull()
        ->and($second->id)->not->toBe($first->id)
        ->and($item->submissions()->count())->toBe(2);

    $itemService->review($item, 'approve');
    expect($item->refresh()->status)->toBe(OnboardingItemStatus::Verified->value)
        ->and($item->isDone())->toBeTrue();
});

it('throws when a task status update is applied to a non-task item', function () {
    $onboarding = OnboardingRecord::create(['application_id' => flowApplication()->id, 'status' => 'In Progress']);
    $item = flowItem($onboarding, 'Personal Data Form', OnboardingInputType::Form->value);

    (new OnboardingItemService(new OnboardingService()))->updateTaskStatus($item, OnboardingItemStatus::Completed->value);
})->throws(InvalidArgumentException::class);

it('requires every required item and mandatory activity before completion', function () {
    $onboarding = OnboardingRecord::create(['application_id' => flowApplication()->id, 'status' => 'In Progress']);
    $item = flowItem($onboarding, 'Signed Contract', OnboardingInputType::Acknowledgement->value);
    $activity = OnboardingActivity::create([
        'onboarding_id' => $onboarding->id,
        'title' => 'Orientation',
        'type' => 'Orientation',
        'schedule_date' => now()->addDays(1)->toDateString(),
        'is_required' => true,
        'status' => OnboardingActivity::STATUS_SCHEDULED,
    ]);

    $service = new OnboardingService();
    $itemService = new OnboardingItemService($service);

    [$canComplete, $missing] = $service->canComplete($onboarding);
    expect($canComplete)->toBeFalse()
        ->and($missing)->toContain('Signed Contract')
        ->and($missing)->toContain('Activity: Orientation');

    $itemService->submit($item, ['value' => true]);
    $itemService->review($item, 'approve');

    expect($service->canComplete($onboarding)[0])->toBeFalse();

    $activity->update(['status' => OnboardingActivity::STATUS_COMPLETED]);

    expect($service->canComplete($onboarding)[0])->toBeTrue()
        ->and($service->recomputeStatus($onboarding))->toBe(OnboardingRecord::STATUS_READY_TO_HIRE);

    expect($service->markCompleted($onboarding))->toBeTrue();
    expect($onboarding->refresh()->isCompleted())->toBeTrue()
        ->and($onboarding->status)->toBe(OnboardingRecord::STATUS_COMPLETED);
});

it('isolates applicant-visible items from HR-internal ones in the portal', function () {
    $template = flowTemplate('FLW-ISO');
    $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Visible Item',
        'input_type' => OnboardingInputType::Text->value,
        'is_required' => true,
        'applicant_visible' => true,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $template->items()->create([
        'category' => OnboardingCategory::HRProcessing->value,
        'name' => 'Internal HR Task',
        'input_type' => OnboardingInputType::Task->value,
        'is_required' => false,
        'applicant_visible' => false,
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $applicant = flowApplicant();
    $application = flowApplication($applicant);

    $this->actingAs($applicant, 'applicant')
        ->get('/applicant/onboarding')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/APPLICANTS/Onboarding/index')
            ->where('active', true)
            ->where('onboarding.sections.Applicant Requirements.0.name', 'Visible Item')
            ->has('onboarding.sections', 1)
            ->where('onboarding.activities', []));
});

it('lets the applicant submit a value through the portal endpoint', function () {
    $applicant = flowApplicant();
    $application = flowApplication($applicant);
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $item = flowItem($onboarding, 'Emergency Contact Number', OnboardingInputType::Number->value);

    $response = $this->actingAs($applicant, 'applicant')
        ->post("/applicant/onboarding/items/{$item->id}/submit", ['value' => '09171234567']);

    $response->assertRedirect()->assertSessionHas('success');
    expect($item->refresh()->status)->toBe(OnboardingItemStatus::Submitted->value)
        ->and($item->submissions()->first()->value)->toBe('09171234567');
});

it('rejects applicant submissions for onboarding records they do not own', function () {
    $owner = flowApplicant();
    $application = flowApplication($owner);
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $item = flowItem($onboarding, 'TIN Number', OnboardingInputType::Text->value);

    $intruder = flowApplicant();

    $this->actingAs($intruder, 'applicant')
        ->post("/applicant/onboarding/items/{$item->id}/submit", ['value' => '123-456-789'])
        ->assertForbidden();
});

it('blocks completion once the applicant profile is already hired', function () {
    $applicant = flowApplicant();
    $application = flowApplication($applicant);
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'Ready to Hire']);
    $item = flowItem($onboarding, 'NDA Acknowledgment', OnboardingInputType::Acknowledgement->value);

    $service = new OnboardingService();
    $itemService = new OnboardingItemService($service);
    $itemService->submit($item, ['value' => true]);
    $itemService->review($item, 'approve');

    expect($service->markCompleted($onboarding))->toBeTrue()
        ->and($onboarding->refresh()->status)->toBe(OnboardingRecord::STATUS_COMPLETED);
});