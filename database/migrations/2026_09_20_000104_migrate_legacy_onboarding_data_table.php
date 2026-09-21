<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000104_migrate_legacy_onboarding_data_table.php
// PURPOSE: Backward-compatibility migration. Converts any EXISTING legacy
// onboarding checklist items + document requirements into the unified
// onboarding_items snapshot, and legacy requirement submissions into
// onboarding_item_submissions. No existing data is deleted.
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('onboarding_checklist_items')
            || !Schema::hasTable('onboarding_requirements')
            || !Schema::hasTable('onboarding_records')) {
            return;
        }

        $legacyChecklists = DB::table('onboarding_checklist_items')->orderBy('id')->get();

        foreach ($legacyChecklists as $legacy) {
            $inputType = $this->checklistInputType($legacy->name);
            $category = $this->checklistCategory($legacy->section);

            DB::table('onboarding_items')->insert([
                'onboarding_id' => $legacy->onboarding_id,
                'template_item_id' => null,
                'category' => $category,
                'name' => $legacy->name,
                'description' => $legacy->description,
                'input_type' => $inputType,
                'responsible_party' => $this->checklistParty($legacy->name),
                'is_required' => $legacy->is_required,
                'applicant_visible' => $this->checklistVisible($category, $legacy->name),
                'status' => $legacy->status ?? 'Pending',
                'due_date' => null,
                'submitted_at' => null,
                'reviewed_at' => $legacy->completed_at,
                'completed_at' => $legacy->completed_at,
                'completed_by' => null,
                'rejection_reason' => null,
                'sort_order' => 200 + ($legacy->order ?? 0),
                'created_at' => $legacy->created_at ?? now(),
                'updated_at' => $legacy->updated_at ?? now(),
            ]);
        }

        $legacyRequirements = DB::table('onboarding_requirements')->orderBy('id')->get();
        $requirementItemMap = [];

        foreach ($legacyRequirements as $legacy) {
            $itemId = DB::table('onboarding_items')->insertGetId([
                'onboarding_id' => $legacy->onboarding_id,
                'template_item_id' => null,
                'category' => 'Applicant Requirements',
                'name' => $legacy->name,
                'description' => $legacy->description,
                'input_type' => 'Document Upload',
                'responsible_party' => 'Applicant',
                'is_required' => $legacy->is_required,
                'applicant_visible' => true,
                'status' => 'Pending',
                'due_date' => null,
                'submitted_at' => null,
                'reviewed_at' => null,
                'completed_at' => null,
                'completed_by' => null,
                'rejection_reason' => null,
                'sort_order' => $legacy->order ?? 0,
                'created_at' => $legacy->created_at ?? now(),
                'updated_at' => $legacy->updated_at ?? now(),
            ]);

            $requirementItemMap[$legacy->id] = $itemId;
        }

        if (Schema::hasTable('onboarding_requirement_submissions')) {
            $legacySubmissions = DB::table('onboarding_requirement_submissions')->orderBy('id')->get();

            foreach ($legacySubmissions as $submission) {
                $itemId = $requirementItemMap[$submission->requirement_id] ?? null;
                if (!$itemId) {
                    continue;
                }

                DB::table('onboarding_item_submissions')->insert([
                    'item_id' => $itemId,
                    'status' => $submission->status,
                    'file_path' => $submission->file_path,
                    'original_name' => $submission->original_name,
                    'value' => null,
                    'notes' => $submission->notes,
                    'applicant_id' => $submission->applicant_id,
                    'reviewed_by' => $submission->reviewed_by,
                    'reviewed_at' => $submission->reviewed_at,
                    'rejection_reason' => $submission->rejection_reason,
                    'submitted_at' => $submission->submitted_at,
                    'created_at' => $submission->created_at ?? now(),
                    'updated_at' => $submission->updated_at ?? now(),
                ]);
            }
        }
    }

    public function down()
    {
        DB::table('onboarding_items')->whereNull('template_item_id')->delete();
    }

    protected function checklistInputType(string $name): string
    {
        $docUpload = ['primary government-issued', 'Medical examination', 'medical certificate'];
        foreach ($docUpload as $needle) {
            if (stripos($name, $needle) !== false) {
                return 'Document Upload';
            }
        }
        if (stripos($name, 'emergency contact') !== false) {
            return 'Form';
        }
        if (stripos($name, 'Acknowledge') !== false) {
            return 'Acknowledgement';
        }
        return 'Task';
    }

    protected function checklistCategory(string $section): string
    {
        return match ($section) {
            'Applicant Information' => 'Applicant Requirements',
            'Company Preparation' => 'Company Preparation',
            'HR Processing' => 'HR Processing',
            default => 'Applicant Requirements',
        };
    }

    protected function checklistParty(string $name): string
    {
        if (stripos($name, 'company email and ERP account') !== false) {
            return 'IT';
        }
        if (stripos($name, 'payroll and bank') !== false) {
            return 'Payroll';
        }
        if (stripos($name, 'equipment') !== false || stripos($name, 'workstation') !== false) {
            return 'Admin';
        }
        if (stripos($name, 'process government') !== false || stripos($name, 'beneficiary') !== false) {
            return 'HR';
        }
        if (stripos($name, 'Verify personal information') !== false) {
            return 'HR';
        }
        return 'Applicant';
    }

    protected function checklistVisible(string $category, string $name): bool
    {
        if (in_array($category, ['Company Preparation', 'HR Processing'], true)) {
            return false;
        }
        if (stripos($name, 'Verify personal information') !== false) {
            return false;
        }
        return true;
    }
};