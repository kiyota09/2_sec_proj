<script setup lang="ts">
// ============================================
// FILE LOCATION: resources/js/Pages/Dashboard/APPLICANTS/Applications/index.vue
// PURPOSE: List of applicant's job applications with confirmation modals
// ============================================

import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { MapPin, Search } from 'lucide-vue-next';

// ============================================
// PROPS
// ============================================
const props = defineProps<{
    applications: Array<{
        id: number;
        job_posting_id: number;
        job_title: string;
        department: string;
        employment_type: string;
        work_location: string;
        status: string;
        application_date: string;
        created_at: string;
        updated_at: string;
        progress?: string[];
    }>;
}>();

// ============================================
// STATE
// ============================================
const filter = ref('All');
const searchQuery = ref('');

// ============================================
// MODAL STATE
// ============================================
const showModal = ref(false);
const modalType = ref(''); // 'withdraw', 'success', 'error', 'warning'
const modalTitle = ref('');
const modalMessage = ref('');
const modalConfirmText = ref('Confirm');
const modalCancelText = ref('Cancel');
const modalOnConfirm = ref<(() => void) | null>(null);
const selectedApp = ref<any>(null);
const isProcessing = ref(false);

// ============================================
// FILTERS
// ============================================
const filters = [
    'All',
    'Submitted',
    'Screening',
    'Shortlisted',
    'Interview Scheduled',
    'Initial Interview',
    'Final Interview',
    'Interviewed',
    'Selected',
    'Job Offer',
    'Offer Accepted',
    'Pre-employment',
    'Onboard',
    'Onboarding',
    'Hired',
    'Rejected',
    'Withdrawn',
];

// ============================================
// COMPUTED - Filtered Applications
// ============================================
const filteredApplications = computed(() => {
    let apps = props.applications || [];

    if (filter.value !== 'All') {
        apps = apps.filter(app => app.status === filter.value);
    }

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        apps = apps.filter(app =>
            app.job_title?.toLowerCase().includes(query) ||
            app.department?.toLowerCase().includes(query)
        );
    }

    return apps;
});

// ============================================
// METRICS
// ============================================
const metrics = computed(() => {
    const total = props.applications?.length || 0;
    const inProgress = props.applications?.filter((a: any) => a.status === 'Submitted' || a.status === 'Screening').length || 0;
    const shortlisted = props.applications?.filter((a: any) => a.status === 'Shortlisted').length || 0;
    const hired = props.applications?.filter((a: any) => a.status === 'Hired').length || 0;
    
    return [
        { label: 'Total Applications', value: total, tone: 'navy', subtext: 'All applications' },
        { label: 'In Progress', value: inProgress, tone: 'gold', subtext: 'Submitted & screening' },
        { label: 'Shortlisted', value: shortlisted, tone: 'info', subtext: 'Shortlisted candidates' },
        { label: 'Hired', value: hired, tone: 'success', subtext: 'Successful hires' },
    ];
});

// ============================================
// MODAL FUNCTIONS
// ============================================

function showModalDialog(options: {
    type: 'withdraw' | 'success' | 'error' | 'warning' | 'confirm';
    title: string;
    message: string;
    confirmText?: string;
    cancelText?: string;
    onConfirm?: () => void;
}) {
    modalType.value = options.type;
    modalTitle.value = options.title;
    modalMessage.value = options.message;
    modalConfirmText.value = options.confirmText || 'Confirm';
    modalCancelText.value = options.cancelText || 'Cancel';
    modalOnConfirm.value = options.onConfirm || null;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    modalOnConfirm.value = null;
    isProcessing.value = false;
}

function handleConfirm() {
    if (modalOnConfirm.value) {
        modalOnConfirm.value();
    }
}

// ============================================
// HELPER FUNCTIONS
// ============================================

function getStatusColor(status: string): string {
    const colors: Record<string, string> = {
        'Submitted': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Screening': 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'Shortlisted': 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
        'Interview Scheduled': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Initial Interview': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Final Interview': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Interviewed': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Selected': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Job Offer': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Offer Accepted': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Pre-employment': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Onboard': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Onboarding': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Hired': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Rejected': 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
        'Withdrawn': 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
    };
    return colors[status] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
}

function getStatusIcon(status: string): string {
    const icons: Record<string, string> = {
        'Submitted': '📋',
        'Screening': '🔍',
        'Shortlisted': '⭐',
        'Interview Scheduled': '📅',
        'Initial Interview': '📅',
        'Final Interview': '🎯',
        'Interviewed': '🎤',
        'Selected': '✅',
        'Job Offer': '💼',
        'Offer Accepted': '🤝',
        'Pre-employment': '📝',
        'Onboard': '🚀',
        'Onboarding': '🚀',
        'Hired': '🎉',
        'Rejected': '❌',
        'Withdrawn': '🚫',
    };
    return icons[status] || '📋';
}

function getProgressSteps(status: string): string[] {
    const steps = ['Application Submitted', 'Screening', 'Shortlisted', 'Interview', 'Hired'];
    const statusMap: Record<string, number> = {
        'Submitted': 0,
        'Screening': 1,
        'Shortlisted': 2,
        'Interview Scheduled': 3,
        'Initial Interview': 3,
        'Final Interview': 3,
        'Interviewed': 3,
        'Selected': 3,
        'Job Offer': 4,
        'Offer Accepted': 4,
        'Pre-employment': 4,
        'Onboard': 4,
        'Onboarding': 4,
        'Hired': 4,
        'Rejected': -1,
        'Withdrawn': -1,
    };
    
    const currentIndex = statusMap[status] ?? 0;

    const isTerminal = status === 'Hired';
    
    return steps.map((step, index) => {
        if (index < currentIndex && status !== 'Rejected' && status !== 'Withdrawn') {
            return `✓ ${step}`;
        } else if (index === currentIndex && status !== 'Rejected' && status !== 'Withdrawn') {
            return isTerminal && index === steps.length - 1 ? `✓ ${step}` : `● ${step}`;
        } else if (status === 'Rejected') {
            return index === 0 ? '✓ Submitted' : '✗ ' + step;
        } else if (status === 'Withdrawn') {
            return index === 0 ? '✓ Submitted' : '✗ ' + step;
        }
        return `○ ${step}`;
    });
}

function getRelativeTime(dateString: string): string {
    if (!dateString) return 'Recently';
    
    try {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now.getTime() - date.getTime();
        
        if (diffMs < 0) return 'Just now';
        
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        const diffMonths = Math.floor(diffDays / 30);
        const diffYears = Math.floor(diffDays / 365);
        
        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return diffMins + 'm ago';
        if (diffHours < 24) return diffHours + 'h ago';
        if (diffDays < 7) return diffDays + 'd ago';
        if (diffDays < 30) return Math.floor(diffDays / 7) + 'w ago';
        if (diffMonths < 12) return diffMonths + 'mo ago';
        return diffYears + 'y ago';
    } catch (e) {
        return 'Recently';
    }
}

function viewApplicationDetails(app: any) {
    router.visit(route('applicant.applications.show', app.id));
}

// ============================================
// ✅ WITHDRAW WITH CONFIRMATION MODAL
// ============================================
function withdrawApplication(app: any) {
    selectedApp.value = app;
    
    showModalDialog({
        type: 'withdraw',
        title: 'Withdraw Application?',
        message: `Are you sure you want to withdraw your application for "<strong>${app.job_title}</strong>"? This action cannot be undone.`,
        confirmText: 'Yes, Withdraw',
        cancelText: 'Cancel',
        onConfirm: confirmWithdraw
    });
}

function confirmWithdraw() {
    if (!selectedApp.value) return;
    
    isProcessing.value = true;
    
    router.post(route('applicant.applications.withdraw', selectedApp.value.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            isProcessing.value = false;
            closeModal();
            
            // Show success modal
            showModalDialog({
                type: 'success',
                title: 'Application Withdrawn',
                message: `Your application for "<strong>${selectedApp.value.job_title}</strong>" has been withdrawn successfully. You can now re-apply if you wish.`,
                confirmText: 'OK',
                cancelText: '',
                onConfirm: closeModal
            });
            
            // Update the application status in the list
            const appIndex = props.applications.findIndex(a => a.id === selectedApp.value.id);
            if (appIndex !== -1) {
                props.applications[appIndex].status = 'Withdrawn';
            }
        },
        onError: (errors) => {
            isProcessing.value = false;
            const errorMsg = Object.values(errors)[0] || 'Failed to withdraw application. Please try again.';
            
            closeModal();
            showModalDialog({
                type: 'error',
                title: 'Withdrawal Failed',
                message: errorMsg,
                confirmText: 'OK',
                cancelText: '',
                onConfirm: closeModal
            });
        }
    });
}
</script>

<template>
    <Head title="My Applications - Monti ERP" />

    <AuthenticatedLayout>
        <div class="h-full flex flex-col bg-[#F6F3ED] overflow-hidden -mx-4 -mt-4 px-4 pt-4 font-body">
            <div class="flex-1 text-[#1C2126] relative flex flex-col overflow-hidden">

                <!-- Faint canvas texture across the whole workspace -->
                <div class="absolute inset-0 weave-faint pointer-events-none"></div>

                <!-- ============================================ -->
                <!-- HEADER — navy panel with woven texture         -->
                <!-- ============================================ -->
                <header class="mb-4 relative shrink-0 rounded-2xl overflow-hidden shadow-lg">
                    <div class="relative bg-gradient-to-br from-[#0F233B] via-[#14304D] to-[#1C4066] px-5 py-4">
                        <div class="absolute inset-0 weave-pattern pointer-events-none"></div>
                        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                            <div>
                                <nav class="flex items-center gap-2 text-[11px] font-medium text-[#9FB3CB] mb-1.5">
                                    <span class="hover:text-[#E7C878] cursor-pointer transition-colors">Applicant Portal</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    <span class="text-[#F3E7C9] font-semibold">My Applications</span>
                                </nav>
                                <h1 class="font-display text-2xl font-bold tracking-tight text-white">
                                    My Applications
                                    <span class="block w-10 h-[3px] mt-1.5 rounded-full bg-[#C89A3D]"></span>
                                </h1>
                                <p class="text-xs text-[#B9C8DB] mt-2">Track the progress of your job applications.</p>
                            </div>

                            <!-- Quick Actions -->
                            <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                                <Link 
                                    :href="route('applicant.jobs.index')"
                                    class="flex items-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 border border-white/15 text-white rounded-lg text-xs font-medium transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                                    </svg>
                                    Browse Jobs
                                </Link>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- ============================================ -->
                <!-- KPI METRICS ROW — swatch cards                 -->
                <!-- ============================================ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3 shrink-0">
                    <div v-for="metric in metrics" :key="metric.label" 
                         class="relative bg-white rounded-xl border border-[#E7E2D3] pl-4 pr-3 py-3 shadow-sm hover:shadow-md transition-all duration-300">
                        <span
                            class="absolute left-0 top-0 bottom-0 w-1"
                            :class="{
                                'bg-[#14304D]': metric.tone === 'navy',
                                'bg-[#8A6116]': metric.tone === 'gold',
                                'bg-[#1F4E79]': metric.tone === 'info',
                                'bg-[#2F6B45]': metric.tone === 'success',
                            }"
                        ></span>
                        <div class="text-[10px] font-semibold text-[#8A8478] uppercase tracking-wider">{{ metric.label }}</div>
                        <div class="font-display text-2xl font-bold text-[#1C2126] mt-1">{{ metric.value }}</div>
                        <div v-if="metric.subtext" class="text-[10px] text-[#A8A296] mt-0.5">{{ metric.subtext }}</div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- SEARCH & FILTERS                               -->
                <!-- ============================================ -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-2.5 mb-3 shrink-0">
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="flex-1 relative">
                            <svg class="absolute inset-y-0 left-2.5 my-auto w-4 h-4 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Search applications by job title or department..." 
                                class="w-full pl-8 pr-3 py-1.5 bg-white border border-[#E7E2D3] rounded-lg text-xs focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200"
                            />
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                v-for="f in filters"
                                :key="f"
                                @click="filter = f"
                                class="px-3 py-1.5 rounded-lg text-[10px] font-semibold transition-all duration-200"
                                :class="filter === f 
                                    ? 'bg-[#14304D] text-white shadow-sm' 
                                    : 'bg-white border border-[#E7E2D3] text-[#4B4739] hover:bg-[#FAF8F2]'"
                            >
                                {{ f }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Application Count -->
                <div class="flex items-center justify-between mb-2 shrink-0">
                    <p class="text-xs text-[#7A7568]">
                        Showing <span class="font-semibold text-[#1C2126]">{{ filteredApplications.length }}</span> 
                        application{{ filteredApplications.length !== 1 ? 's' : '' }}
                    </p>
                    <p v-if="filter !== 'All' || searchQuery" 
                       class="text-[10px] text-[#1F4E79] bg-[#EAF1F8] px-2 py-0.5 rounded-full border border-[#C6DAEC]">
                        Filters applied
                    </p>
                </div>

                <!-- ============================================ -->
                <!-- APPLICATIONS LIST                             -->
                <!-- ============================================ -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden flex-1 flex flex-col min-h-0">
                    <div class="flex-1 overflow-auto p-4">
                        <div v-if="filteredApplications.length > 0" class="space-y-4">
                            <div
                                v-for="app in filteredApplications"
                                :key="app.id"
                                class="bg-white rounded-xl border border-[#E7E2D3] hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 overflow-hidden group"
                            >
                                <div class="p-4 border-b border-[#EFEBE0] bg-gradient-to-r from-[#FAF8F2]/50 to-transparent">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#14304D] to-[#1C4066] flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm shadow-sm transition-transform duration-300 group-hover:scale-105">
                                                {{ app.job_title?.charAt(0) || 'J' }}
                                            </div>
                                            <div>
                                                <h3 class="font-display text-sm font-bold text-[#1C2126] group-hover:text-[#14304D] transition-colors">
                                                    {{ app.job_title || 'Position' }}
                                                </h3>
                                                <div class="flex flex-wrap items-center gap-2 text-xs text-[#7A7568]">
                                                    <span>{{ app.department || 'N/A' }}</span>
                                                    <span class="w-px h-3 bg-[#E1DCCF]"></span>
                                                    <span>{{ app.employment_type || 'N/A' }}</span>
                                                    <span class="w-px h-3 bg-[#E1DCCF]"></span>
                                                    <span class="inline-flex items-center gap-1"><MapPin class="w-3.5 h-3.5" /> {{ app.work_location || 'On-site' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <span
                                            :class="[
                                                'tag-dash inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border',
                                                getStatusColor(app.status)
                                            ]"
                                        >
                                            {{ getStatusIcon(app.status) }} {{ app.status }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-[#A8A296] mt-1">
                                        Applied {{ getRelativeTime(app.application_date || app.created_at) }}
                                    </p>
                                </div>

                                <div class="p-4">
                                    <!-- Progress Steps -->
                                    <div class="mb-3">
                                        <div class="flex items-center justify-between text-[10px] text-[#A8A296] mb-1">
                                            <span>Application Progress</span>
                                            <span v-if="app.status === 'Rejected'" class="text-[#9C3B2E] font-semibold">Not Selected</span>
                                            <span v-else-if="app.status === 'Withdrawn'" class="text-[#6B6559] font-semibold">Withdrawn</span>
                                            <span v-else class="text-[#1F4E79] font-semibold">{{ app.status || 'In Progress' }}</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <div
                                                v-for="(step, index) in getProgressSteps(app.status)"
                                                :key="index"
                                                class="flex-1 flex items-center gap-1"
                                            >
                                                <div
                                                    class="h-1.5 flex-1 rounded-full transition-all duration-300"
                                                    :class="[
                                                        step.includes('✓') ? 'bg-[#2F6B45]' :
                                                        step.includes('●') ? 'bg-[#C89A3D] animate-pulse' :
                                                        app.status === 'Rejected' || app.status === 'Withdrawn' ? 'bg-[#E1DCCF]' :
                                                        'bg-[#EFEBE0]'
                                                    ]"
                                                ></div>
                                            </div>
                                        </div>
                                        <div class="flex justify-between text-[8px] text-[#A8A296] mt-0.5">
                                            <span>Submitted</span>
                                            <span>Screening</span>
                                            <span>Shortlisted</span>
                                            <span>Interview</span>
                                            <span>Hired</span>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-[#EFEBE0]">
                                        <button
                                            @click="viewApplicationDetails(app)"
                                            class="px-4 py-1.5 bg-white border border-[#E7E2D3] hover:bg-[#FAF8F2] hover:border-[#14304D]/30 text-[#4B4739] hover:text-[#14304D] rounded-lg text-[10px] font-semibold transition-all duration-200"
                                        >
                                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                            </svg>
                                            View Details
                                        </button>
                                        <!-- ✅ Withdraw Button with Confirmation -->
                                        <button
                                            v-if="['Submitted', 'Screening', 'Shortlisted', 'Interview Scheduled', 'Initial Interview', 'Final Interview', 'Interviewed'].includes(app.status)"
                                            @click="withdrawApplication(app)"
                                            class="px-4 py-1.5 bg-white border border-[#F0CAC4] hover:bg-[#FBEAE8] text-[#9C3B2E] rounded-lg text-[10px] font-semibold transition-all duration-200"
                                        >
                                            <svg class="w-3.5 h-3.5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Withdraw
                                        </button>
                                        <Link
                                            v-if="app.status === 'Rejected' || app.status === 'Withdrawn'"
                                            :href="route('applicant.jobs.index')"
                                            class="px-4 py-1.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm"
                                        >
                                            <Search class="w-3.5 h-3.5 inline mr-1" />Browse Jobs
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-else class="text-center py-12 bg-white rounded-xl border border-[#E7E2D3]">
                            <div class="w-16 h-16 rounded-2xl bg-[#FAF8F2] border border-[#EFEBE0] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-7 h-7 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                                </svg>
                            </div>
                            <h3 class="font-display text-base font-bold text-[#1C2126] mb-1">No Applications Found</h3>
                            <p class="text-xs text-[#7A7568] mb-4">
                                {{ searchQuery || filter !== 'All' ? 'Try adjusting your search or filters.' : 'You haven\'t applied to any jobs yet.' }}
                            </p>
                            <Link
                                :href="route('applicant.jobs.index')"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                            >
                                <Search class="w-4 h-4" />Browse Jobs
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Footer with record count -->
                <div class="mt-2 text-xs text-[#A8A296] shrink-0">
                    Showing {{ filteredApplications.length }} {{ filteredApplications.length === 1 ? 'application' : 'applications' }}
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ CUSTOM CONFIRMATION MODAL                  -->
        <!-- ============================================ -->
        <div
            v-if="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] max-w-md w-full overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-[#EFEBE0]" :class="{
                    'bg-[#EAF1F8]': modalType === 'confirm' || modalType === 'withdraw',
                    'bg-[#EAF4EE]': modalType === 'success',
                    'bg-[#FBEAE8]': modalType === 'error',
                    'bg-[#FBF3E3]': modalType === 'warning',
                }">
                    <div class="flex items-center gap-3">
                        <!-- Icon based on type -->
                        <div
                            v-if="modalType === 'confirm' || modalType === 'withdraw'"
                            class="w-10 h-10 rounded-full bg-[#D3E3F3] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#1F4E79]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div
                            v-if="modalType === 'success'"
                            class="w-10 h-10 rounded-full bg-[#CFE9D9] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#2F6B45]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div
                            v-if="modalType === 'error'"
                            class="w-10 h-10 rounded-full bg-[#F0CAC4] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#9C3B2E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div
                            v-if="modalType === 'warning'"
                            class="w-10 h-10 rounded-full bg-[#F3E2B8] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#8A6116]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <h3 class="font-display text-lg font-bold" :class="{
                            'text-[#1F4E79]': modalType === 'confirm' || modalType === 'withdraw',
                            'text-[#2F6B45]': modalType === 'success',
                            'text-[#9C3B2E]': modalType === 'error',
                            'text-[#8A6116]': modalType === 'warning',
                        }">{{ modalTitle }}</h3>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <p class="text-sm text-[#4B4739] leading-relaxed" v-html="modalMessage"></p>
                    
                    <!-- Loading spinner for withdraw action -->
                    <div v-if="isProcessing" class="mt-4 flex items-center justify-center">
                        <svg class="animate-spin h-6 w-6 text-[#14304D]" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="ml-3 text-sm text-[#4B4739]">Processing...</span>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-4 bg-[#FAF8F2] border-t border-[#EFEBE0] flex justify-end gap-3">
                    <button
                        v-if="modalCancelText"
                        @click="closeModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                        :disabled="isProcessing"
                    >
                        {{ modalCancelText }}
                    </button>
                    <button
                        @click="handleConfirm"
                        class="px-5 py-2.5 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                        :class="{
                            'bg-[#14304D] hover:bg-[#0F233B]': modalType === 'confirm' || modalType === 'withdraw',
                            'bg-[#2F6B45] hover:bg-[#265837]': modalType === 'success',
                            'bg-[#9C3B2E] hover:bg-[#7A2E22]': modalType === 'error',
                            'bg-[#8A6116] hover:bg-[#75500F]': modalType === 'warning',
                        }"
                        :disabled="isProcessing"
                    >
                        <span v-if="isProcessing" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                        <span v-else>{{ modalConfirmText }}</span>
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.font-display {
    font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
}
.font-body {
    font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
}

/* Signature motif: a fine woven crosshatch */
.weave-pattern {
    background-image:
        repeating-linear-gradient(45deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 9px),
        repeating-linear-gradient(-45deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 9px);
}
.weave-faint {
    background-image:
        repeating-linear-gradient(45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px),
        repeating-linear-gradient(-45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px);
    -webkit-mask-image: linear-gradient(0deg, transparent, black, transparent);
    mask-image: linear-gradient(0deg, transparent, black, transparent);
}

/* Swatch avatar: asymmetric corner nod to folded fabric sample card */
.swatch-avatar {
    border-radius: 10px 10px 10px 3px;
}

/* Status pill styled like stitched swing-tag with punch hole */
.tag-dash {
    position: relative;
    padding-left: 12px !important;
}
.tag-dash::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 4px;
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: currentColor;
    transform: translateY(-50%);
}

.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
.hover\:shadow-md:hover {
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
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

/* Pulse animation for in-progress steps */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}
.animate-pulse {
    animation: pulse 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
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