<?php

use App\Models\applicant\ApplicantEmergencyContact;
use App\Models\applicant\ApplicantProfile;
use App\Models\hrm\ApplicantAccount;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

function emergencyContactApplicant(): ApplicantAccount
{
    return ApplicantAccount::create([
        'email' => 'emergency_applicant_' . uniqid() . '@example.com',
        'password' => Hash::make('secret'),
        'is_active' => true,
        'lockout_cycle' => 0,
    ]);
}

function emergencyContactBasePayload(string $email = 'maria@example.com'): array
{
    return [
        'first_name' => 'Maria',
        'middle_name' => 'D',
        'last_name' => 'Santos',
        'birth_date' => '1990-01-01',
        'gender' => 'Female',
        'civil_status' => 'Single',
        'email' => $email,
        'phone' => '09171234567',
        'street' => '123 Rizal St',
        'barangay' => 'San Isidro',
        'city' => 'Makati',
        'province' => 'Metro Manila',
        'zip_code' => '1200',
        'resumes' => [],
    ];
}

it('saves a profile with no emergency contact without errors or a record', function () {
    $applicant = emergencyContactApplicant();

    $response = $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => ['name' => '', 'relationship' => '', 'phone' => '', 'address' => '']]
        ));

    $response->assertSessionHasNoErrors()->assertRedirect();

    $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

    expect($profile)->not->toBeNull();
    expect($profile->first_name)->toBe('Maria');
    expect(ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->count())->toBe(0);
});

it('saves a profile with an emergency contact and persists the record', function () {
    $applicant = emergencyContactApplicant();

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => [
                'name' => 'Ramon Santos',
                'relationship' => 'Spouse',
                'phone' => '09181112222',
                'address' => '456 Mabini St, Makati',
            ]]
        ))
        ->assertSessionHasNoErrors();

    $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
    $contact = ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->first();

    expect($contact)->not->toBeNull();
    expect($contact->name)->toBe('Ramon Santos');
    expect($contact->relationship)->toBe('Spouse');
    expect($contact->phone)->toBe('09181112222');
    expect($contact->address)->toBe('456 Mabini St, Makati');
});

it('edits an existing emergency contact without creating duplicates', function () {
    $applicant = emergencyContactApplicant();

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => ['name' => 'First Name', 'relationship' => 'Parent', 'phone' => '09180000001', 'address' => 'Address 1']]
        ));

    $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
    $originalId = ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->first()->id;

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => ['name' => 'Updated Name', 'relationship' => 'Sibling', 'phone' => '09180000002', 'address' => 'Address 2']]
        ))
        ->assertSessionHasNoErrors();

    expect(ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->count())->toBe(1);

    $contact = ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->first();
    expect($contact->id)->toBe($originalId);
    expect($contact->name)->toBe('Updated Name');
});

it('removes the emergency contact record when all fields are cleared', function () {
    $applicant = emergencyContactApplicant();

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => ['name' => 'Someone', 'relationship' => 'Friend', 'phone' => '09180000003', 'address' => 'Somewhere']]
        ));

    $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
    expect(ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->count())->toBe(1);

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => ['name' => '', 'relationship' => '', 'phone' => '', 'address' => '']]
        ))
        ->assertSessionHasNoErrors();

    expect(ApplicantEmergencyContact::where('applicant_profile_id', $profile->id)->count())->toBe(0);
});

it('displays the saved emergency contact when revisiting the profile', function () {
    $applicant = emergencyContactApplicant();

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => [
                'name' => 'Ramon Santos',
                'relationship' => 'Spouse',
                'phone' => '09181112222',
                'address' => '456 Mabini St, Makati',
            ]]
        ));

    $this->actingAs($applicant, 'applicant')
        ->get('/applicant/profile')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/APPLICANTS/Profile/index')
            ->where('applicant.emergency_contact.name', 'Ramon Santos')
            ->where('applicant.emergency_contact.relationship', 'Spouse')
            ->where('applicant.emergency_contact.phone', '09181112222')
            ->where('applicant.emergency_contact.address', '456 Mabini St, Makati'));
});

it('shows empty emergency contact fields when none exists', function () {
    $applicant = emergencyContactApplicant();

    $this->actingAs($applicant, 'applicant')
        ->get('/applicant/profile')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/APPLICANTS/Profile/index')
            ->where('applicant.emergency_contact.name', '')
            ->where('applicant.emergency_contact.address', ''));
});

it('does not make emergency contact required for profile completion or job applications', function () {
    $applicant = emergencyContactApplicant();

    $this->actingAs($applicant, 'applicant')
        ->post('/applicant/profile/update', array_merge(
            emergencyContactBasePayload($applicant->email),
            ['emergency_contact' => ['name' => '', 'relationship' => '', 'phone' => '', 'address' => '']]
        ));

    $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

    expect($profile->getRequiredFields())->not->toContain('emergency_contact');
    expect($profile->getRequiredFields())->not->toContain('emergency_contact.name');

    // A complete profile (without any emergency contact) satisfies the existing completion gate
    foreach ($profile->getRequiredFields() as $requiredField) {
        expect(!empty($profile->{$requiredField}))->toBeTrue(
            "Required field '{$requiredField}' should be filled for completion"
        );
    }

    expect($profile->isComplete())->toBeTrue();
});