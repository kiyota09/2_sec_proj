<?php

// ============================================
// Coverage for the post-audit onboarding gaps:
//  1. Applicant attendance confirmation (portal endpoint)
//  2. Template version bumping on significant edits
//  3. Applicant withdrawal during the onboarding stage
//  4. Final-review readiness summary (backend)
// ============================================

use App\Enums\OnboardingCategory;
use App\Enums\OnboardingInputType;
use App\Enums\OnboardingItemStatus;
use App\Enums\OnboardingTemplateStatus;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\JobPosting;
use App\Models\hrm\OnboardingActivity;
use App\Models\hrm\OnboardingItem;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Models\User;
use App\Services\Onboarding\OnboardingItemService;
use App\Services\Onboarding\OnboardingService;
use App\Services\Onboarding\OnboardingTemplateService;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

function enhApplicant(): ApplicantAccount
{
    return ApplicantAccount::create([
        'email' => 'enh_' . uniqid() . '@example.com',
        'password' => Hash::make('secret'),
        'is_active' => true,
        'lockout_cycle' => 0,
    ]);
}

function enhApplication(?ApplicantAccount $applicant = null, string $status = 'Onboarding'): ApplicantApplication
{
    $applicant ??= enhApplicant();

    $posting = JobPosting::create([
        'posting_id' => 'JOB-' . substr(uniqid(), -6),
        'title' => 'Enhancement Test Job',
        'department' => 'IT',
        'employment_type' => 'Full-time',
        'work_mode' => 'On-site',
        'status' => 'Published',
    ]);

    return ApplicantApplication::create([
        'applicant_account_id' => $applicant->id,
        'job_posting_id' => $posting->id,
        'first_name' => 'Enhancement',
        'last_name' => 'Tester',
        'email' => $applicant->email,
        'status' => $status,
        'application_date' => now(),
    ]);
}

function enhActivity(OnboardingRecord $onboarding, array $extra = []): OnboardingActivity
{
    return OnboardingActivity::create(array_merge([
        'onboarding_id' => $onboarding->id,
        'title' => 'Orientation',
        'type' => 'Orientation',
        'schedule_date' => now()->addDays(1)->toDateString(),
        'status' => OnboardingActivity::STATUS_SCHEDULED,
        'applicant_visible' => true,
    ], $extra));
}

// ===================== APPLICANT ATTENDANCE =====================

it('records an applicant attendance confirmation through the portal', function () {
    $applicant = enhApplicant();
    $application = enhApplication($applicant);
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $activity = enhActivity($onboarding);

    $this->actingAs($applicant, 'applicant')
        ->post("/applicant/onboarding/activities/{$activity->id}/attend")
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($activity->refresh()->attendance_status)->toBe('Confirmed');
});

it('rejects attendance confirmation for another applicant activity', function () {
    $application = enhApplication();
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $activity = enhActivity($onboarding);

    $intruder = enhApplicant();

    $this->actingAs($intruder, 'applicant')
        ->post("/applicant/onboarding/activities/{$activity->id}/attend")
        ->assertForbidden();
});

it('rejects attendance confirmation for internal (non-visible) activities', function () {
    $applicant = enhApplicant();
    $application = enhApplication($applicant);
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $activity = enhActivity($onboarding, ['applicant_visible' => false]);

    $this->actingAs($applicant, 'applicant')
        ->post("/applicant/onboarding/activities/{$activity->id}/attend")
        ->assertForbidden();

    expect($activity->refresh()->attendance_status)->toBeNull();
});

it('rejects attendance confirmation once the activity is completed', function () {
    $applicant = enhApplicant();
    $application = enhApplication($applicant);
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $activity = enhActivity($onboarding, ['status' => OnboardingActivity::STATUS_COMPLETED]);

    $this->actingAs($applicant, 'applicant')
        ->post("/applicant/onboarding/activities/{$activity->id}/attend")
        ->assertStatus(422);
});

// ===================== TEMPLATE VERSIONING =====================

it('bumps the template version on any significant definition change', function () {
    $template = OnboardingTemplate::create([
        'code' => 'ENH-VER',
        'name' => 'Version Test',
        'status' => OnboardingTemplateStatus::Active->value,
        'is_default' => true,
        'version' => 1,
    ]);

    $service = new OnboardingTemplateService();

    $item = $service->addItem($template, [
        'category' => 'Applicant Requirements',
        'name' => 'First Item',
        'input_type' => 'Document Upload',
        'is_required' => true,
        'applicant_visible' => true,
    ]);
    expect($template->fresh()->version)->toBe(2);

    $service->update($template->fresh(), ['name' => 'Version Test Edited']);
    expect($template->fresh()->version)->toBe(3);

    $service->updateItem($item->fresh(), ['name' => 'First Item Renamed']);
    expect($template->fresh()->version)->toBe(4);

    $service->reorder($template->fresh(), [$item->id]);
    expect($template->fresh()->version)->toBe(5);

    $service->removeItem($item->fresh());
    expect($template->fresh()->version)->toBe(6);
});

it('does not bump the version on a no-op template update', function () {
    $template = OnboardingTemplate::create([
        'code' => 'ENH-NOOP',
        'name' => 'Stable Name',
        'status' => OnboardingTemplateStatus::Active->value,
        'is_default' => true,
        'version' => 1,
    ]);

    $service = new OnboardingTemplateService();
    $service->update($template, ['name' => 'Stable Name']);

    expect($template->fresh()->version)->toBe(1);
});

it('does not bump the version when only the status changes', function () {
    $template = OnboardingTemplate::create([
        'code' => 'ENH-STAT',
        'name' => 'Status Test',
        'status' => OnboardingTemplateStatus::Active->value,
        'is_default' => true,
        'version' => 4,
    ]);

    (new OnboardingTemplateService())->setStatus($template, OnboardingTemplateStatus::Inactive->value);

    expect($template->fresh()->version)->toBe(4);
});

// ===================== WITHDRAWAL DURING ONBOARDING =====================

it('allows an applicant to withdraw during the onboarding stage', function () {
    $applicant = enhApplicant();
    $application = enhApplication($applicant, 'Onboarding');

    $this->actingAs($applicant, 'applicant')
        ->post("/applicant/applications/{$application->id}/withdraw")
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($application->refresh()->status)->toBe('Withdrawn');
});

it('still blocks withdrawal once the applicant is hired', function () {
    $applicant = enhApplicant();
    $application = enhApplication($applicant, 'Hired');

    $this->actingAs($applicant, 'applicant')
        ->post("/applicant/applications/{$application->id}/withdraw")
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($application->refresh()->status)->toBe('Hired');
});

// ===================== FINAL-REVIEW READINESS =====================

it('summarises final-review readiness with required item and activity counts', function () {
    $onboarding = OnboardingRecord::create(['application_id' => enhApplication()->id, 'status' => 'In Progress']);

    $one = $onboarding->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Done Item',
        'input_type' => OnboardingInputType::Form->value,
        'responsible_party' => 'Applicant',
        'is_required' => true,
        'applicant_visible' => true,
        'status' => OnboardingItemStatus::Pending->value,
        'sort_order' => 0,
    ]);
    $two = $onboarding->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Pending Item',
        'input_type' => OnboardingInputType::Form->value,
        'responsible_party' => 'Applicant',
        'is_required' => true,
        'applicant_visible' => true,
        'status' => OnboardingItemStatus::Pending->value,
        'sort_order' => 1,
    ]);
    $onboarding->items()->create([
        'category' => OnboardingCategory::CompanyPreparation->value,
        'name' => 'Optional Item',
        'input_type' => OnboardingInputType::Task->value,
        'responsible_party' => 'HR',
        'is_required' => false,
        'applicant_visible' => false,
        'status' => OnboardingItemStatus::Pending->value,
        'sort_order' => 2,
    ]);

    $activity = enhActivity($onboarding, ['is_required' => true]);

    $service = new OnboardingService();
    $itemService = new OnboardingItemService($service);

    $itemService->submit($one, ['value' => 'done']);
    $itemService->review($one, 'approve');

    $readiness = $service->readiness($onboarding);
    expect($readiness['required_items_done'])->toBe(1)
        ->and($readiness['required_items_total'])->toBe(2)
        ->and($readiness['required_activities_done'])->toBe(0)
        ->and($readiness['required_activities_total'])->toBe(1)
        ->and($readiness['rejected_items'])->toBe(0)
        ->and($readiness['blocked_items'])->toBe(0)
        ->and($readiness['ready'])->toBeFalse();

    $itemService->submit($two, ['value' => 'done']);
    $itemService->review($two, 'approve');
    $activity->update(['status' => OnboardingActivity::STATUS_COMPLETED]);

    $ready = $service->readiness($onboarding);
    expect($ready['required_items_done'])->toBe(2)
        ->and($ready['required_activities_done'])->toBe(1)
        ->and($ready['ready'])->toBeTrue();
});

it('exposes the readiness summary to the HRM detail page', function () {
    $user = User::firstOrNew(['email' => 'enh_hrm@example.com']);
    $user->password = Hash::make('secret');
    $user->role = 'HRM';
    $user->position = 'staff';
    $user->email_verified_at = now();
    $user->is_active = true;
    $user->save();

    $application = enhApplication();
    $onboarding = OnboardingRecord::create(['application_id' => $application->id, 'status' => 'In Progress']);
    $onboarding->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Required Item',
        'input_type' => OnboardingInputType::Form->value,
        'responsible_party' => 'Applicant',
        'is_required' => true,
        'applicant_visible' => true,
        'status' => OnboardingItemStatus::Pending->value,
        'sort_order' => 0,
    ]);

    $this->actingAs($user)
        ->get(route('hrm.onboarding.show', $onboarding->id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/HRM/OnboardingDetail')
            ->where('readiness.required_items_total', 1)
            ->where('readiness.required_items_done', 0)
            ->where('canComplete', false));
});