<script setup lang="ts">
// ============================================
// FILE LOCATION: resources/js/Pages/Dashboard/APPLICANTS/Account/index.vue
// PURPOSE: Account settings page with modern UI
// ============================================

import { ref, computed, watch } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { User, FileText, Calendar, CheckCircle2, AlertTriangle, BarChart3, Ban, LockKeyhole, KeyRound, Link2, Mail, Lightbulb, Briefcase, Bell } from 'lucide-vue-next';

// ============================================
// PROPS
// ============================================
const props = defineProps<{
    applicant?: {
        id: number;
        email: string;
        first_name: string;
        last_name: string;
        email_verified_at: string | null;
        created_at: string;
        updated_at: string;
    };
    stats?: {
        applications_count: number;
        interviews_count: number;
    };
}>();

// ============================================
// STATE
// ============================================
const showPasswordModal = ref(false);
const showVerificationModal = ref(false);
const isSubmitting = ref(false);

// ============================================
// PASSWORD FORM
// ============================================
const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

// ============================================
// METRICS
// ============================================
const metrics = computed(() => {
    return [
        { 
            label: 'Total Applications', 
            value: props.stats?.applications_count || 0, 
            icon: FileText, 
            subtext: 'Jobs applied' 
        },
        { 
            label: 'Interviews', 
            value: props.stats?.interviews_count || 0, 
            icon: Calendar, 
            subtext: 'Scheduled' 
        },
    ];
});

// ============================================
// ACCOUNT INFO
// ============================================
const accountInfo = computed(() => ({
    email: props.applicant?.email || 'Not set',
    fullName: `${props.applicant?.first_name || ''} ${props.applicant?.last_name || ''}`.trim() || 'Not set',
    emailVerified: props.applicant?.email_verified_at !== null,
    memberSince: props.applicant?.created_at ? new Date(props.applicant.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'N/A',
}));

// ============================================
// FUNCTIONS
// ============================================

function changePassword() {
    isSubmitting.value = true;
    
    passwordForm.post(route('applicant.account.password.update'), {
        preserveScroll: true,
        onSuccess: () => {
            isSubmitting.value = false;
            showPasswordModal.value = false;
            passwordForm.reset();
            alert('Password updated successfully!');
        },
        onError: (errors) => {
            isSubmitting.value = false;
            const errorMsg = Object.values(errors)[0] || 'Failed to update password. Please try again.';
            alert(errorMsg);
        }
    });
}

function sendVerification() {
    router.post(route('applicant.account.email.verify'), {}, {
        preserveScroll: true,
        onSuccess: () => {
            showVerificationModal.value = false;
            alert('Verification email sent! Please check your inbox.');
        },
        onError: (errors) => {
            const errorMsg = Object.values(errors)[0] || 'Failed to send verification email.';
            alert(errorMsg);
        }
    });
}

function deactivateAccount() {
    if (confirm('Are you sure you want to deactivate your account? This action can be reversed later.')) {
        router.post(route('applicant.account.deactivate'), {}, {
            preserveScroll: true,
            onSuccess: () => {
                alert('Account deactivated successfully.');
            },
            onError: (errors) => {
                const errorMsg = Object.values(errors)[0] || 'Failed to deactivate account.';
                alert(errorMsg);
            }
        });
    }
}

function closePasswordModal() {
    showPasswordModal.value = false;
    passwordForm.reset();
    passwordForm.clearErrors();
}

function closeVerificationModal() {
    showVerificationModal.value = false;
}
</script>

<template>
    <Head title="Account Settings - Monti ERP" />

    <AuthenticatedLayout>
        <div class="h-full flex flex-col bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50 overflow-hidden -mx-4 -mt-4 px-4 pt-4">
            <div class="flex-1 text-slate-900 font-sans relative flex flex-col overflow-hidden">
                
                <!-- Subtle Background Pattern -->
                <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"></div>
                
                <!-- Professional Header -->
                <header class="mb-4 relative shrink-0">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div>
                            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                                <span class="hover:text-slate-700 cursor-pointer transition-colors">Applicant Portal</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="text-slate-800 font-semibold">Account Settings</span>
                            </nav>
                            <h1 class="text-2xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Account Settings</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Manage your account and security settings.</p>
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                            <Link 
                                :href="route('applicant.profile.index')"
                                class="flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                <User class="w-4 h-4" /> Edit Profile
                            </Link>
                        </div>
                    </div>
                </header>

                <!-- KPI METRICS ROW -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3 shrink-0">
                    <div v-for="metric in metrics" :key="metric.label" 
                         class="group bg-white rounded-xl border border-slate-200/60 p-3 transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner">
                            <component :is="metric.icon" class="w-5 h-5" />
                        </div>
                        </div>
                        <div class="text-xl font-bold text-slate-900">{{ metric.value }}</div>
                        <div v-if="metric.subtext" class="text-[10px] text-slate-400 mt-0.5">{{ metric.subtext }}</div>
                    </div>
                </div>

                <!-- Account Settings Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 flex-1 min-h-0">
                    
                    <!-- LEFT COLUMN -->
                    <div class="space-y-4">
                        <!-- Account Information -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                            <div class="p-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                    <User class="w-5 h-5" /> Account Information
                                </h3>
                            </div>
                            <div class="p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Full Name</p>
                                        <p class="text-sm font-semibold text-slate-800">{{ accountInfo.fullName }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Email Address</p>
                                        <p class="text-sm font-semibold text-slate-800">{{ accountInfo.email }}</p>
                                    </div>
                                    <span 
                                        v-if="accountInfo.emailVerified"
                                        class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-semibold border border-emerald-200"
                                    >
                                        <CheckCircle2 class="w-4 h-4" /> Verified
                                    </span>
                                    <button 
                                        v-else
                                        @click="showVerificationModal = true"
                                        class="px-3 py-1 bg-amber-100 text-amber-700 rounded-lg text-[10px] font-semibold hover:bg-amber-200 transition inline-flex items-center gap-1"
                                    >
                                        <AlertTriangle class="w-4 h-4" /> Verify
                                    </button>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Member Since</p>
                                        <p class="text-sm font-semibold text-slate-800">{{ accountInfo.memberSince }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account Status -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                            <div class="p-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                    <BarChart3 class="w-5 h-5" /> Account Status
                                </h3>
                            </div>
                            <div class="p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Status</p>
                                        <p class="text-sm font-semibold text-slate-800">Active</p>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[10px] font-semibold border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Active
                                    </span>
                                </div>
                                <div class="pt-3 border-t border-slate-100">
                                    <button 
                                        @click="deactivateAccount"
                                        class="w-full px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-xs font-semibold transition-all border border-rose-200 flex items-center justify-center gap-1"
                                    >
                                        <Ban class="w-4 h-4" /> Deactivate Account
                                    </button>
                                    <p class="text-[8px] text-slate-400 mt-1 text-center">You can reactivate your account anytime</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="space-y-4">
                        <!-- Security -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                            <div class="p-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                    <LockKeyhole class="w-5 h-5" /> Security
                                </h3>
                            </div>
                            <div class="p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Password</p>
                                        <p class="text-sm font-semibold text-slate-800">••••••••••</p>
                                    </div>
                                    <button 
                                        @click="showPasswordModal = true"
                                        class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-[10px] font-semibold transition-all shadow-lg hover:shadow-blue-600/30"
                                    >
                                        <KeyRound class="w-4 h-4" /> Change
                                    </button>
                                </div>
                                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Two-Factor Authentication</p>
                                        <p class="text-sm font-semibold text-slate-800">Disabled</p>
                                    </div>
                                    <button class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-[10px] font-semibold transition-all shadow-sm hover:shadow-md">
                                        Enable
                                    </button>
                                </div>
                                <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                                    <div>
                                        <p class="text-[10px] text-slate-400 uppercase tracking-wider">Email Verification</p>
<p class="text-sm font-semibold text-slate-800 flex items-center gap-1.5">
                                        <CheckCircle2 v-if="accountInfo.emailVerified" class="w-4 h-4" />
                                        <AlertTriangle v-else class="w-4 h-4" />
                                        {{ accountInfo.emailVerified ? 'Verified' : 'Not Verified' }}
                                    </p>
                                    </div>
                                    <button 
                                        v-if="!accountInfo.emailVerified"
                                        @click="showVerificationModal = true"
                                        class="px-4 py-2 bg-amber-600 hover:bg-amber-500 text-white rounded-lg text-[10px] font-semibold transition-all shadow-lg hover:shadow-amber-600/30"
                                    >
                                        <Mail class="w-4 h-4" /> Verify
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                            <div class="p-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                                    <Link2 class="w-5 h-5" /> Quick Links
                                </h3>
                            </div>
                            <div class="p-4 space-y-2">
                                <Link 
                                    :href="route('applicant.profile.index')"
                                    class="flex items-center justify-between p-2.5 bg-slate-50 hover:bg-slate-100 rounded-lg transition-all group"
                                >
                                    <span class="text-xs font-medium text-slate-700"><User class="w-4 h-4 inline-block" /> Edit Profile</span>
                                    <span class="text-xs text-slate-400 group-hover:text-blue-600 transition">→</span>
                                </Link>
                                <Link 
                                    :href="route('applicant.applications.index')"
                                    class="flex items-center justify-between p-2.5 bg-slate-50 hover:bg-slate-100 rounded-lg transition-all group"
                                >
                                    <span class="text-xs font-medium text-slate-700"><FileText class="w-4 h-4 inline-block" /> My Applications</span>
                                    <span class="text-xs text-slate-400 group-hover:text-blue-600 transition">→</span>
                                </Link>
                                <Link 
                                    :href="route('applicant.jobs.index')"
                                    class="flex items-center justify-between p-2.5 bg-slate-50 hover:bg-slate-100 rounded-lg transition-all group"
                                >
                                    <span class="text-xs font-medium text-slate-700"><Briefcase class="w-4 h-4 inline-block" /> Browse Jobs</span>
                                    <span class="text-xs text-slate-400 group-hover:text-blue-600 transition">→</span>
                                </Link>
                                <Link 
                                    :href="route('applicant.notifications.index')"
                                    class="flex items-center justify-between p-2.5 bg-slate-50 hover:bg-slate-100 rounded-lg transition-all group"
                                >
                                    <span class="text-xs font-medium text-slate-700"><Bell class="w-4 h-4 inline-block" /> Notifications</span>
                                    <span class="text-xs text-slate-400 group-hover:text-blue-600 transition">→</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-2 text-xs text-slate-400 shrink-0">
                    © 2026 Monti Textile Manufacturing Corp. All rights reserved.
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ CHANGE PASSWORD MODAL                     -->
        <!-- ============================================ -->
        <div 
            v-if="showPasswordModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
            @click.self="closePasswordModal"
        >
            <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-blue-50 to-transparent">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <KeyRound class="w-6 h-6 text-blue-600" />
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-blue-700">Change Password</h3>
                            <p class="text-xs text-blue-600 mt-0.5">Update your account password</p>
                        </div>
                    </div>
                    <button 
                        @click="closePasswordModal"
                        class="absolute top-4 right-4 p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <form @submit.prevent="changePassword" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Current Password</label>
                        <input 
                            v-model="passwordForm.current_password"
                            type="password" 
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            placeholder="Enter current password"
                            required
                        />
                        <p v-if="passwordForm.errors.current_password" class="text-xs text-rose-600 mt-1">
                            {{ passwordForm.errors.current_password }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">New Password</label>
                        <input 
                            v-model="passwordForm.password"
                            type="password" 
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            placeholder="Enter new password"
                            required
                        />
                        <p v-if="passwordForm.errors.password" class="text-xs text-rose-600 mt-1">
                            {{ passwordForm.errors.password }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirm New Password</label>
                        <input 
                            v-model="passwordForm.password_confirmation"
                            type="password" 
                            class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            placeholder="Confirm new password"
                            required
                        />
                    </div>

                    <!-- Password Requirements -->
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <p class="text-[10px] font-semibold text-slate-600 mb-1.5">Password Requirements:</p>
                        <ul class="space-y-0.5 text-[10px] text-slate-500">
                            <li class="flex items-center gap-1.5">• At least 8 characters</li>
                            <li class="flex items-center gap-1.5">• Contains uppercase and lowercase letters</li>
                            <li class="flex items-center gap-1.5">• Contains at least one number</li>
                            <li class="flex items-center gap-1.5">• Contains at least one special character</li>
                        </ul>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
                        <button 
                            type="button"
                            @click="closePasswordModal"
                            class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                            :disabled="isSubmitting"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
                            :disabled="isSubmitting"
                        >
                            <span v-if="isSubmitting" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Updating...
                            </span>
                            <span v-else>Update Password</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ EMAIL VERIFICATION MODAL                  -->
        <!-- ============================================ -->
        <div 
            v-if="showVerificationModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
            @click.self="closeVerificationModal"
        >
            <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-transparent">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <Mail class="w-6 h-6 text-amber-700" />
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-amber-700">Verify Email</h3>
                            <p class="text-xs text-amber-600 mt-0.5">Confirm your email address</p>
                        </div>
                    </div>
                    <button 
                        @click="closeVerificationModal"
                        class="absolute top-4 right-4 p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div class="flex items-center gap-3 p-3 bg-amber-50 rounded-xl border border-amber-100">
                        <AlertTriangle class="w-6 h-6 text-amber-600" />
                        <p class="text-sm text-amber-700">Your email <strong>{{ accountInfo.email }}</strong> is not verified yet.</p>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        We'll send a verification link to your email address. Please click the link to verify your account.
                    </p>
                    <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                        <p class="text-xs text-slate-500 flex items-center gap-2">
                            <Lightbulb class="w-4 h-4 text-amber-500" /> Already verified? You can close this modal.
                        </p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
                    <button 
                        @click="closeVerificationModal"
                        class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                    >
                        Later
                    </button>
                    <button 
                        @click="sendVerification"
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-500 hover:to-amber-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-amber-500/25 hover:-translate-y-0.5 inline-flex items-center gap-2"
                    >
                        <Mail class="w-4 h-4" /> Send Verification
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.bg-grid-slate-100 {
    background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px);
    background-size: 24px 24px;
}
.bg-clip-text {
    -webkit-background-clip: text;
    background-clip: text;
}
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
.hover\:shadow-xl:hover {
    box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}
.hover\:-translate-y-0\.5:hover {
    transform: translateY(-2px);
}

/* Modal Animation */
.animate-modalIn {
    animation: modalIn 0.25s ease-out;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(15px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

/* Spinner Animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>