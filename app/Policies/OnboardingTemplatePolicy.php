<?php
// ============================================
// FILE LOCATION: app/Policies/OnboardingTemplatePolicy.php
// PURPOSE: Authorization for onboarding template management. Mirrors the
// project's CheckRole conventions: CEO (and position "administrator")
// bypass all checks; HRM role users may manage templates; all others
// (and guests) are denied mutations with a 403 while viewing stays open
// because the app currently serves HRM routes without auth middleware.
// ============================================

namespace App\Policies;

use App\Models\User;
use App\Models\hrm\OnboardingTemplate;

class OnboardingTemplatePolicy
{
    public function before(?User $user, string $ability): ?bool
    {
        $mutations = ['create', 'update', 'delete', 'duplicate', 'setStatus'];

        if (!$user) {
            // Guests may only read. The app currently serves HRM routes
            // without auth middleware, so viewing stays open; mutations
            // are always denied.
            return in_array($ability, $mutations, true) ? false : null;
        }

        if ($user->role === 'CEO' || strtolower((string) $user->position) === 'administrator') {
            return true;
        }

        return null;
    }

    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, OnboardingTemplate $template): bool
    {
        return true;
    }

    public function create(?User $user): bool
    {
        return $this->isHRM($user);
    }

    public function update(?User $user, OnboardingTemplate $template): bool
    {
        return $this->isHRM($user);
    }

    public function delete(?User $user, OnboardingTemplate $template): bool
    {
        return $this->isHRM($user);
    }

    public function duplicate(?User $user, OnboardingTemplate $template): bool
    {
        return $this->isHRM($user);
    }

    public function setStatus(?User $user, OnboardingTemplate $template): bool
    {
        return $this->isHRM($user);
    }

    protected function isHRM(?User $user): bool
    {
        return $user && in_array($user->role, ['HRM'], true);
    }
}