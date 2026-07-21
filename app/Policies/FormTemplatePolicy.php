<?php

namespace App\Policies;

use App\Models\FormTemplate;
use App\Models\User;

class FormTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view application forms') 
            || $user->hasPermissionTo('manage application forms');
    }

    public function view(User $user, FormTemplate $formTemplate): bool
    {
        return $user->hasPermissionTo('view application forms') 
            || $user->hasPermissionTo('manage application forms');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage application forms');
    }

    public function update(User $user, FormTemplate $formTemplate): bool
    {
        return $user->hasPermissionTo('manage application forms');
    }

    public function delete(User $user, FormTemplate $formTemplate): bool
    {
        return $user->hasPermissionTo('manage application forms');
    }
}