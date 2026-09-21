<!-- resources/js/Pages/Dashboard/APPLICANTS/Dashboard.vue -->
<script setup lang="ts">
// ============================================
// FILE LOCATION: resources/js/Pages/Dashboard/APPLICANTS/Dashboard.vue
// PURPOSE: Applicant Dashboard - Overview of recruitment activity
// ============================================

import { computed, ref, onMounted, onBeforeUnmount } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ChevronRightIcon } from '@heroicons/vue/24/outline';
import { Hand, Calendar, MapPin, Building2, Inbox, Search } from 'lucide-vue-next';

const page = usePage();

// ✅ FIX: Safe auth access - check both applicant and user
const user = computed(() => {
    const auth = page.props.auth as any;
    return auth?.applicant || auth?.user || null;
});

// ============================================
// PROPS - Real data from controller
// ============================================
const props = defineProps<{
    stats?: {
        applications_count: number;
        interviews_count: number;
        pending_applications: number;
    };
    recentApplications?: Array<{
        id: number;
        job_title: string;
        status: string;
        application_date: string;
    }>;
    upcomingInterviews?: Array<{
        id: number;
        job_title: string;
        interview_type: string;
        date: string;
        time: string;
        location: string;
    }>;
    recommendedJobs?: Array<{
        id: number;
        title: string;
        department: string;
        location: string;
        match: number;
    }>;
}>();

// ============================================
// STATE
// ============================================
const currentTime = ref(new Date());
let timeInterval: number | null = null;

onMounted(() => {
    timeInterval = window.setInterval(() => {
        currentTime.value = new Date();
    }, 60000);
});

onBeforeUnmount(() => {
    if (timeInterval) {
        clearInterval(timeInterval);
    }
});

// ============================================
// METRICS - Using real data
// ============================================
const stats = computed(() => [
    { 
        id: 'applications', 
        label: 'Applications', 
        value: props.stats?.applications_count || 0, 
        subtext: 'Total applications',
        tone: 'navy',
        route: '/applicant/applications'
    },
    { 
        id: 'interviews', 
        label: 'Interviews', 
        value: props.stats?.interviews_count || 0, 
        subtext: 'Scheduled interviews',
        tone: 'info',
        route: '/applicant/interviews'
    },
]);

// ============================================
// APPLICATION STATUS - Real data or fallback
// ============================================
const applicationStatus = computed(() => {
    const recent = props.recentApplications?.[0];
    if (recent) {
        return {
            title: recent.job_title || 'Your Application',
            status: recent.status || 'Pending',
            date: recent.application_date ? new Date(recent.application_date).toLocaleDateString() : 'Recently',
        };
    }
    return {
        title: 'No applications yet',
        status: 'Start applying',
        date: 'Browse jobs to get started',
    };
});

// ============================================
// UPCOMING INTERVIEW - Real data or fallback
// ============================================
const upcomingInterview = computed(() => {
    const interview = props.upcomingInterviews?.[0];
    if (interview) {
        return {
            position: interview.job_title || 'Interview',
            type: interview.interview_type || 'Interview',
            date: interview.date ? new Date(interview.date).toLocaleDateString() : 'TBD',
            time: interview.time || 'TBD',
            location: interview.location || 'TBD',
            company: 'Monti Textile',
        };
    }
    return {
        position: 'No upcoming interviews',
        type: 'Check back later',
        date: '—',
        time: '—',
        location: '—',
        company: 'Monti Textile',
    };
});

// ============================================
// RECOMMENDED JOBS
// ============================================
const recommendedJobs = computed(() => props.recommendedJobs || []);

// ============================================
// HELPER FUNCTIONS
// ============================================

function getStatusColor(status: string): string {
    const colors: Record<string, string> = {
        'Pending': 'text-[#8A6116]',
        'Submitted': 'text-[#8A6116]',
        'Screening': 'text-[#1F4E79]',
        'Shortlisted': 'text-[#5B4590]',
        'Interview Scheduled': 'text-[#173A63]',
        'Initial Interview': 'text-[#173A63]',
        'Final Interview': 'text-[#173A63]',
        'Interviewed': 'text-[#173A63]',
        'Interview': 'text-[#173A63]',
        'Selected': 'text-[#2F6B45]',
        'Job Offer': 'text-[#C89A3D]',
        'Offer Accepted': 'text-[#2F6B45]',
        'Pre-employment': 'text-[#2F6B45]',
        'Onboard': 'text-[#2F6B45]',
        'Onboarding': 'text-[#2F6B45]',
        'Hired': 'text-[#2F6B45]',
        'Rejected': 'text-[#9C3B2E]',
        'Withdrawn': 'text-[#6B6559]',
    };
    return colors[status] || 'text-[#6B6559]';
}

function getStatusBadge(status: string): string {
    const colors: Record<string, string> = {
        'Pending': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Submitted': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Screening': 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'Shortlisted': 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
        'Interview Scheduled': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Initial Interview': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Final Interview': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Interviewed': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Interview': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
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

function getMatchColor(match: number): string {
    if (match >= 85) return 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]';
    if (match >= 70) return 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]';
    return 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
}

function getProgressWidth(status: string): string {
    if (['Hired', 'Onboard', 'Onboarding', 'Pre-employment', 'Offer Accepted'].includes(status)) return '100%';
    if (['Selected', 'Job Offer'].includes(status)) return '90%';
    if (['Interview Scheduled', 'Initial Interview', 'Final Interview', 'Interviewed', 'Interview'].includes(status)) return '75%';
    if (status === 'Shortlisted') return '50%';
    if (status === 'Screening') return '35%';
    if (status === 'Submitted') return '20%';
    return '10%';
}

function getGreeting(): string {
    const hour = new Date().getHours();
    if (hour < 12) return 'Good Morning';
    if (hour < 17) return 'Good Afternoon';
    return 'Good Evening';
}

// ============================================
// NAVIGATION FUNCTIONS
// ============================================

function navigateTo(url: string) {
    router.visit(url);
}

function viewAllJobs() {
    router.visit('/applicant/jobs');
}

function viewApplication() {
    router.visit('/applicant/applications');
}

function viewInterview() {
    router.visit('/applicant/interviews');
}
</script>

<template>
    <Head title="Dashboard - Monti ERP" />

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
                                    <span class="text-[#F3E7C9] font-semibold">Dashboard</span>
                                </nav>
                                <h1 class="font-display text-2xl font-bold tracking-tight text-white">
                                    Dashboard
                                    <span class="block w-10 h-[3px] mt-1.5 rounded-full bg-[#C89A3D]"></span>
                                </h1>
                                <p class="text-xs text-[#B9C8DB] mt-2">Welcome back, {{ user?.email?.split('@')[0] || 'Applicant' }}!</p>
                            </div>

                            <!-- Quick Actions -->
                            <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                                <button 
                                    @click="viewAllJobs"
                                    class="flex items-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 border border-white/15 text-white rounded-lg text-xs font-medium transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                                    </svg>
                                    Browse Jobs
                                </button>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Welcome Banner -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-4 mb-3 shrink-0">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-display text-lg font-bold text-[#1C2126]">
                                {{ getGreeting() }}, {{ user?.email?.split('@')[0] || 'Applicant' }}! <Hand class="w-5 h-5 inline" />
                            </h2>
                            <p class="text-xs text-[#7A7568] mt-0.5">
                                {{ currentTime.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-[#A8A296]">Your journey starts here</span>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- KPI METRICS ROW — swatch cards                 -->
                <!-- ============================================ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3 shrink-0">
                    <div 
                        v-for="stat in stats" 
                        :key="stat.id"
                        class="relative bg-white rounded-xl border border-[#E7E2D3] pl-4 pr-3 py-3 shadow-sm hover:shadow-md transition-all duration-300 cursor-pointer"
                        @click="navigateTo(stat.route)"
                    >
                        <span
                            class="absolute left-0 top-0 bottom-0 w-1"
                            :class="{
                                'bg-[#14304D]': stat.tone === 'navy',
                                'bg-[#1F4E79]': stat.tone === 'info',
                            }"
                        ></span>
                        <div class="text-[10px] font-semibold text-[#8A8478] uppercase tracking-wider">{{ stat.label }}</div>
                        <div class="font-display text-2xl font-bold text-[#1C2126] mt-1">{{ stat.value }}</div>
                        <div class="text-[10px] text-[#A8A296] mt-0.5">{{ stat.subtext }}</div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- Main Content Grid                            -->
                <!-- ============================================ -->
                <div class="grid lg:grid-cols-2 gap-4 flex-1 min-h-0">
                    
                    <!-- LEFT COLUMN -->
                    <div class="space-y-4">
                        <!-- Application Status -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                            <div class="p-4 border-b border-[#EFEBE0] flex items-center justify-between">
                                <h3 class="font-display text-sm font-bold text-[#1C2126] flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                    Application Status
                                </h3>
                                <button 
                                    @click="viewApplication"
                                    class="text-xs text-[#1F4E79] hover:text-[#14304D] transition-colors flex items-center gap-0.5 font-medium"
                                >
                                    View All
                                    <ChevronRightIcon class="w-3 h-3" />
                                </button>
                            </div>
                            <div class="p-4">
                                <p class="font-display text-base font-bold text-[#1C2126] mb-3">{{ applicationStatus.title }}</p>
                                
                                <div class="flex items-center gap-3 p-3 bg-[#FAF8F2] rounded-xl border border-[#EFEBE0]">
                                    <div class="flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-[#7A7568]">Status</span>
                                            <span class="text-xs font-semibold" :class="getStatusColor(applicationStatus.status)">
                                                {{ applicationStatus.status }}
                                            </span>
                                        </div>
                                        <div class="mt-1 h-1.5 w-full rounded-full bg-[#EFEBE0] overflow-hidden">
                                            <div 
                                                class="h-full rounded-full bg-[#14304D] transition-all duration-500"
                                                :style="{ width: getProgressWidth(applicationStatus.status) }"
                                            ></div>
                                        </div>
                                        <p class="text-[10px] text-[#A8A296] mt-1">Applied: {{ applicationStatus.date }}</p>
                                    </div>
                                </div>

                                <button 
                                    @click="viewApplication"
                                    class="mt-3 w-full flex items-center justify-center gap-2 px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                >
                                    View Application
                                </button>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                            <div class="p-4 border-b border-[#EFEBE0]">
                                <h3 class="font-display text-sm font-bold text-[#1C2126] flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                                    </svg>
                                    Quick Stats
                                </h3>
                            </div>
                            <div class="p-4 grid grid-cols-3 gap-2">
                                <div class="p-3 bg-[#FAF8F2] rounded-xl border border-[#EFEBE0] text-center">
                                    <p class="font-display text-lg font-bold text-[#1C2126]">{{ props.stats?.applications_count || 0 }}</p>
                                    <p class="text-[10px] text-[#A8A296]">Applications</p>
                                </div>
                                <div class="p-3 bg-[#FAF8F2] rounded-xl border border-[#EFEBE0] text-center">
                                    <p class="font-display text-lg font-bold text-[#1C2126]">{{ props.stats?.interviews_count || 0 }}</p>
                                    <p class="text-[10px] text-[#A8A296]">Interviews</p>
                                </div>
                                <div class="p-3 bg-[#FAF8F2] rounded-xl border border-[#EFEBE0] text-center">
                                    <p class="font-display text-lg font-bold text-[#1C2126]">{{ props.stats?.pending_applications || 0 }}</p>
                                    <p class="text-[10px] text-[#A8A296]">Pending</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN -->
                    <div class="space-y-4">
                        <!-- Upcoming Interview -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                            <div class="p-4 border-b border-[#EFEBE0] flex items-center justify-between">
                                <h3 class="font-display text-sm font-bold text-[#1C2126] flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008z"/>
                                    </svg>
                                    Upcoming Interview
                                </h3>
                                <button 
                                    @click="viewInterview"
                                    class="text-xs text-[#1F4E79] hover:text-[#14304D] transition-colors flex items-center gap-0.5 font-medium"
                                >
                                    View All
                                    <ChevronRightIcon class="w-3 h-3" />
                                </button>
                            </div>
                            <div class="p-4">
                                <div v-if="upcomingInterview.position !== 'No upcoming interviews'" class="flex items-start gap-3">
                                    <div class="swatch-avatar w-10 h-10 bg-[#EAF1F8] border border-[#C6DAEC] flex items-center justify-center text-[#1F4E79] flex-shrink-0">
                                        <Calendar class="w-5 h-5" />
                                    </div>
                                    <div>
                                        <p class="font-display text-sm font-bold text-[#1C2126]">{{ upcomingInterview.position }}</p>
                                        <p class="text-xs text-[#1F4E79]">{{ upcomingInterview.type }}</p>
                                        <p class="text-xs text-[#7A7568] mt-1">
                                            {{ upcomingInterview.date }} • {{ upcomingInterview.time }}
                                        </p>
                                        <p class="text-xs text-[#A8A296]"><MapPin class="w-4 h-4 inline" /> {{ upcomingInterview.location }}</p>
                                        <p class="text-xs text-[#A8A296]"><Building2 class="w-4 h-4 inline" /> {{ upcomingInterview.company }}</p>
                                    </div>
                                </div>
                                <div v-else class="text-center py-4">
                                    <Inbox class="w-6 h-6 mx-auto" />
                                    <p class="text-sm text-[#7A7568] mt-2">No upcoming interviews</p>
                                </div>
                                <button 
                                    v-if="upcomingInterview.position !== 'No upcoming interviews'"
                                    @click="viewInterview"
                                    class="mt-3 w-full flex items-center justify-center gap-2 px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                >
                                    View Interview
                                </button>
                            </div>
                        </div>

                        <!-- Recommended Jobs -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden">
                            <div class="p-4 border-b border-[#EFEBE0] flex items-center justify-between">
                                <h3 class="font-display text-sm font-bold text-[#1C2126] flex items-center gap-2">
                                    <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                                    </svg>
                                    Recommended Jobs
                                </h3>
                                <button 
                                    @click="viewAllJobs"
                                    class="text-xs text-[#1F4E79] hover:text-[#14304D] transition-colors flex items-center gap-0.5 font-medium"
                                >
                                    View All
                                    <ChevronRightIcon class="w-3 h-3" />
                                </button>
                            </div>
                            <div class="p-4 space-y-2">
                                <div 
                                    v-for="job in recommendedJobs.slice(0, 3)" 
                                    :key="job.id" 
                                    class="flex items-center justify-between p-2.5 bg-[#FAF8F2] hover:bg-[#F1EEE4] rounded-xl border border-[#EFEBE0] transition-all cursor-pointer"
                                    @click="viewAllJobs"
                                >
                                    <div>
                                        <p class="text-xs font-semibold text-[#1C2126]">{{ job.title }}</p>
                                        <p class="text-[10px] text-[#7A7568]">{{ job.department }} • {{ job.location }}</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold border" :class="getMatchColor(job.match)">
                                            {{ job.match }}%
                                        </span>
                                        <ChevronRightIcon class="w-3 h-3 text-[#A8A296]" />
                                    </div>
                                </div>
                                <div v-if="recommendedJobs.length === 0" class="text-center py-4">
                                    <Search class="w-6 h-6 mx-auto" />
                                    <p class="text-sm text-[#7A7568] mt-2">Browse jobs to get recommendations</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-2 text-xs text-[#A8A296] shrink-0">
                    © 2026 Monti Textile Manufacturing Corp. All rights reserved.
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
    border: 1px dashed currentColor;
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
</style>