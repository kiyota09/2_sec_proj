<?php

use App\Enums\OnboardingActivityStatus;
use App\Enums\OnboardingCategory;
use App\Enums\OnboardingInputType;
use App\Enums\OnboardingTemplateStatus;
use App\Models\User;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Models\hrm\OnboardingTemplateActivity;
use App\Policies\OnboardingTemplatePolicy;
use App\Services\Onboarding\OnboardingService;
use App\Services\Onboarding\OnboardingTemplateService;
use Illuminate\Support\Facades\Gate;

function activityTestTemplate(string $code): OnboardingTemplate
{
    return OnboardingTemplate::create([
        'code' => $code,
        'name' => $code . ' name',
        'status' => OnboardingTemplateStatus::Active->value,
        'version' => 1,
    ]);
}

function activityTestUser(string $role, string $position = ''): User
{
    $user = User::create([
        'email' => strtolower($role) . '-' . uniqid() . '@example.com',
        'password' => bcrypt('secret'),
        'email_verified_at' => now(),
        'is_active' => true,
    ]);
    $user->forceFill(['role' => $role, 'position' => $position])->save();

    return $user;
}

function activityTestOnboarding(?OnboardingTemplate $template = null): OnboardingRecord
{
    $application = \App\Models\applicant\ApplicantApplication::create([
        'applicant_account_id' => \App\Models\hrm\ApplicantAccount::create([
            'email' => 'act_' . uniqid() . '@example.com',
            'password' => bcrypt('secret'),
            'is_active' => true,
            'lockout_cycle' => 0,
        ])->id,
        'job_posting_id' => \App\Models\hrm\JobPosting::create([
            'posting_id' => 'JOB-' . substr(uniqid(), -6),
            'title' => 'Act Job',
            'department' => 'IT',
            'status' => 'Published',
        ])->id,
        'first_name' => 'Act',
        'last_name' => 'Tester',
        'email' => 'act_' . uniqid() . '@example.com',
        'status' => 'Onboarding',
        'application_date' => now(),
    ]);

    return OnboardingRecord::create([
        'application_id' => $application->id,
        'status' => OnboardingRecord::STATUS_IN_PROGRESS,
        'template_id' => $template?->id,
    ]);
}

it('adds a reusable activity definition and bumps the template version', function () {
    $service = new OnboardingTemplateService();
    $template = activityTestTemplate('TMP-ACT-' . substr(uniqid(), -4));

    $activity = $service->addActivity($template, [
        'type' => 'Orientation',
        'title' => 'General Orientation',
        'description' => 'Company overview.',
        'default_method' => 'On-site',
        'default_duration_minutes' => 120,
        'is_required' => true,
        'applicant_visible' => true,
        'attendance_required' => true,
    ]);

    expect($activity->template_id)->toBe($template->id)
        ->and($activity->sort_order)->toBe(0)
        ->and($template->fresh()->version)->toBe(2)
        ->and($template->activityDefinitions()->count())->toBe(1);
});

it('updates and removes activity definitions on a template', function () {
    $service = new OnboardingTemplateService();
    $template = activityTestTemplate('TMP-ACT2-' . substr(uniqid(), -4));

    $activity = $service->addActivity($template, [
        'type' => 'Training',
        'title' => 'ERP Training',
        'is_required' => false,
    ]);

    $updated = $service->updateActivity($activity, [
        'type' => 'ERP Training',
        'title' => 'Deep ERP Training',
        'is_required' => true,
        'applicant_visible' => false,
    ]);

    expect($updated->title)->toBe('Deep ERP Training')
        ->and($updated->is_required)->toBeTrue()
        ->and($updated->applicant_visible)->toBeFalse()
        ->and($template->fresh()->version)->toBe(3);

    $versionBeforeRemove = $template->fresh()->version;
    $service->removeActivity($activity->fresh());

    expect(OnboardingTemplateActivity::where('id', $activity->id)->exists())->toBeFalse()
        ->and($template->fresh()->version)->toBe($versionBeforeRemove + 1);
});

it('duplicates a template along with its active activity definitions', function () {
    $service = new OnboardingTemplateService();
    $template = activityTestTemplate('TMP-ACT3-' . substr(uniqid(), -4));

    $service->addActivity($template, ['type' => 'Orientation', 'title' => 'Gen Orientation', 'is_required' => true]);
    $service->addActivity($template, ['type' => 'Meeting', 'title' => 'Team Coffee', 'is_required' => false]);

    $copy = $service->duplicate($template);

    expect($copy->activityDefinitions()->count())->toBe(2)
        ->and($copy->activityDefinitions()->first()->title)->toBe('Gen Orientation')
        ->and($copy->activityDefinitions()->first()->template_id)->toBe($copy->id)
        ->and($copy->activityDefinitions()->where('title', 'Gen Orientation')->first()->is_required)->toBeTrue();
});

it('snapshots template activity definitions as Draft onboarding activities', function () {
    $service = new OnboardingService();
    $template = activityTestTemplate('TMP-ACT4-' . substr(uniqid(), -4));

    $template->items()->create([
        'category' => OnboardingCategory::ApplicantRequirements->value,
        'name' => 'Govt ID',
        'input_type' => OnboardingInputType::DocumentUpload->value,
        'is_required' => true,
        'applicant_visible' => true,
        'sort_order' => 0,
        'is_active' => true,
    ]);

    (new OnboardingTemplateService())->addActivity($template, [
        'type' => 'Safety Training',
        'title' => 'Plant Safety Training',
        'description' => 'Emergency exits + PPE.',
        'default_method' => 'On-site',
        'default_duration_minutes' => 90,
        'is_required' => true,
        'applicant_visible' => true,
        'attendance_required' => true,
        'must_complete_before_onboarding_completion' => true,
    ]);

    $onboarding = activityTestOnboarding($template);

    $service->snapshotTemplate($template, $onboarding);

    expect($onboarding->fresh()->template_code)->toBe($template->code)
        ->and($onboarding->items()->count())->toBe(1)
        ->and($onboarding->activities()->count())->toBe(1);

    $activity = $onboarding->activities()->first();
    expect($activity->title)->toBe('Plant Safety Training')
        ->and($activity->template_activity_id)->toBe($template->activityDefinitions()->first()->id)
        ->and($activity->status)->toBe(OnboardingActivityStatus::Draft->value)
        ->and($activity->type)->toBe('Safety Training')
        ->and($activity->method)->toBe('On-site')
        ->and($activity->is_required)->toBeTrue()
        ->and($activity->applicant_visible)->toBeTrue()
        ->and($activity->attendance_required)->toBeTrue()
        ->and($activity->must_complete_before_onboarding_completion)->toBeTrue()
        ->and($activity->attendance_status)->toBe('Pending');
});

it('keeps the activity snapshot immutable when the template changes later', function () {
    $service = new OnboardingService();
    $template = activityTestTemplate('TMP-ACT5-' . substr(uniqid(), -4));
    (new OnboardingTemplateService())->addActivity($template, [
        'type' => 'Orientation',
        'title' => 'Gen Orientation',
        'is_required' => true,
    ]);

    $onboarding = activityTestOnboarding($template);
    $service->snapshotTemplate($template, $onboarding);
    $snapshotId = $onboarding->activities()->first()->template_activity_id;

    (new OnboardingTemplateService())->updateActivity($template->activityDefinitions()->first(), [
        'type' => 'Orientation',
        'title' => 'Renamed Orientation',
        'is_required' => false,
    ]);

    $unit = $onboarding->activities()->first();
    expect($unit->title)->toBe('Gen Orientation')
        ->and($unit->is_required)->toBeTrue()
        ->and($unit->template_activity_id)->toBe($snapshotId)
        ->and($onboarding->template_version)->toBe(2);
});

it('allows HRM, CEO and administrator users to manage templates', function () {
    $template = activityTestTemplate('TMP-POL-' . substr(uniqid(), -4));

    $hrm = activityTestUser('HRM', 'manager');
    $ceo = activityTestUser('CEO');
    $admin = activityTestUser('IT', 'administrator');

    foreach ([$hrm, $ceo, $admin] as $user) {
        expect(Gate::forUser($user)->allows('create', OnboardingTemplate::class))->toBeTrue()
            ->and(Gate::forUser($user)->allows('update', $template))->toBeTrue()
            ->and(Gate::forUser($user)->allows('delete', $template))->toBeTrue()
            ->and(Gate::forUser($user)->allows('setStatus', $template))->toBeTrue();
    }
});

it('denies non-HRM users and guests from modifying templates', function () {
    $template = activityTestTemplate('TMP-POL2-' . substr(uniqid(), -4));

    $scm = activityTestUser('SCM', 'manager');

    expect(Gate::forUser($scm)->allows('create', OnboardingTemplate::class))->toBeFalse()
        ->and(Gate::forUser($scm)->allows('update', $template))->toBeFalse()
        ->and(Gate::forUser($scm)->allows('delete', $template))->toBeFalse()
        ->and(Gate::forUser($scm)->allows('duplicate', $template))->toBeFalse();

    $guest = activityTestUser('SCM');
    expect(Gate::forUser(null)->allows('update', $template))->toBeFalse();
});

it('still allows non-HRM users to view templates', function () {
    $template = activityTestTemplate('TMP-POL3-' . substr(uniqid(), -4));
    $policy = new OnboardingTemplatePolicy();

    $scm = activityTestUser('SCM');

    expect($policy->viewAny($scm))->toBeTrue()
        ->and($policy->view($scm, $template))->toBeTrue();
});

it('lets HR deactivate and reactivate a template through the status endpoint', function () {
    $hrm = activityTestUser('HRM', 'manager');
    $template = activityTestTemplate('TMP-STA-' . substr(uniqid(), -4));

    $this->actingAs($hrm)
        ->post(route('hrm.onboarding.templates.set-status', $template->id), ['status' => 'Inactive'])
        ->assertRedirect();

    expect($template->fresh()->status)->toBe('Inactive');

    $this->actingAs($hrm)
        ->post(route('hrm.onboarding.templates.set-status', $template->id), ['status' => 'Active'])
        ->assertRedirect();

    expect($template->fresh()->status)->toBe('Active');
});

it('clears the default flag when the default template is deactivated', function () {
    $hrm = activityTestUser('HRM', 'manager');
    $template = activityTestTemplate('TMP-DFT-' . substr(uniqid(), -4));
    $template->update(['is_default' => true]);

    $this->actingAs($hrm)
        ->post(route('hrm.onboarding.templates.set-status', $template->id), ['status' => 'Inactive'])
        ->assertRedirect();

    expect($template->fresh()->status)->toBe('Inactive')
        ->and($template->fresh()->is_default)->toBeFalse();
});