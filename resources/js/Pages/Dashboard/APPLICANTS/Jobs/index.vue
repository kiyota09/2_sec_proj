<script setup lang="ts">
// ============================================
// FILE LOCATION: resources/js/Pages/Dashboard/APPLICANTS/Jobs/index.vue
// PURPOSE: Job opportunities listing with application form modal including resume selection
// ============================================

import { ref, computed, watch, onMounted } from 'vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';
import { Briefcase, Clock, FileText, Calendar, GraduationCap, Monitor, ClipboardList } from 'lucide-vue-next';

// ============================================
// PROPS
// ============================================
const props = defineProps<{
    jobPostings: Array<{
        id: number;
        posting_id: string;
        title: string;
        department: string;
        employment_type: string;
        work_location: string;
        work_mode: string;
        salary_min: number | null;
        salary_max: number | null;
        salary_visibility: string;
        vacancies: number;
        filled_vacancies: number;
        closing_date: string | null;
        published_date: string | null;
        created_at: string;
        description?: string;
        responsibilities?: string;
        qualifications?: string;
        required_skills?: string;
        has_applied?: boolean;
        application_status?: string;
        application_id?: number;
        application_date?: string;
        is_withdrawn?: boolean;
    }>;
    filters: {
        departments: string[];
        employment_types: string[];
        work_locations: string[];
        work_modes: string[];
    };
    searchParams?: {
        q: string;
        department: string;
        employment_type: string;
        work_location: string;
        work_mode: string;
    };
    profileCompletion?: {
        percentage: number;
        is_complete: boolean;
        missing_fields: string[];
    };
    applicantResumes?: string[];
}>();

// ============================================
// STATE
// ============================================
const searchQuery = ref(props.searchParams?.q || '');
const selectedDepartment = ref(props.searchParams?.department || 'All');
const selectedType = ref(props.searchParams?.employment_type || 'All');
const selectedLocation = ref(props.searchParams?.work_location || 'All');
const selectedWorkMode = ref(props.searchParams?.work_mode || 'All');
const viewMode = ref<'grid' | 'list'>('grid');

// ============================================
// MODAL STATE
// ============================================
const showModal = ref(false);
const selectedJob = ref<any>(null);
const detailLoading = ref(false);

// ============================================
// APPLICATION FORM MODAL STATE
// ============================================
const showApplicationModal = ref(false);
const applyingJob = ref<any>(null);
const isSubmitting = ref(false);

// Resume upload state
const selectedResume = ref<string>('');
const newResumeFile = ref<File | null>(null);
const resumeUploading = ref(false);

// Application Form
const applicationForm = useForm({
    notice_period: '30_Days',
    availability_date: '',
    cover_letter: '',
    resume_path: '',
});

// Notice Period Options
const noticePeriodOptions = [
    { value: 'Immediate', label: 'Immediate' },
    { value: '15_Days', label: '15 Days' },
    { value: '30_Days', label: '30 Days' },
    { value: '60_Days', label: '60 Days' },
];

// ============================================
// PROFILE COMPLETION MODAL
// ============================================
const showProfileModal = ref(false);
const profileMessage = ref('');
const profileJobId = ref<number | null>(null);

// ============================================
// CONFIRMATION MODAL
// ============================================
const showConfirmModal = ref(false);
const confirmJob = ref<any>(null);
const isApplying = ref(false);

// ============================================
// SUCCESS MODAL
// ============================================
const showSuccessModal = ref(false);
const successJob = ref<any>(null);

// ============================================
// COMPUTED - Filtered Jobs
// ============================================
const filteredJobs = computed(() => {
    return props.jobPostings || [];
});

// ============================================
// METRICS
// ============================================
const metrics = computed(() => {
    const total = props.jobPostings?.length || 0;
    const urgent = props.jobPostings?.filter((j: any) => j.hiring_priority === 'Urgent').length || 0;
    const remote = props.jobPostings?.filter((j: any) => j.work_mode === 'Remote').length || 0;
    const fullTime = props.jobPostings?.filter((j: any) => j.employment_type === 'Full-time').length || 0;

    return [
        { label: 'Total Openings', value: total, subtext: 'Active positions', tone: 'navy' },
        { label: 'Urgent Hiring', value: urgent, subtext: 'Priority positions', tone: 'danger' },
        { label: 'Remote Available', value: remote, subtext: 'Work from home', tone: 'info' },
        { label: 'Full Time', value: fullTime, subtext: 'Permanent roles', tone: 'gold' },
    ];
});

// ============================================
// HELPER FUNCTIONS
// ============================================

function getRelativeTime(dateString: string | null): string {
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

function getEmploymentTypeColor(type: string): string {
    const colors: Record<string, string> = {
        'Full-time': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Part-time': 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'Contract': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Temporary': 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
        'Internship': 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
        'Freelance': 'bg-[#EAEFF8] text-[#2E4A8A] border-[#C7D3EE]',
    };
    return colors[type] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
}

function getEmploymentTypeIcon(type: string): any {
    const icons: Record<string, any> = {
        'Full-time': Briefcase,
        'Part-time': Clock,
        'Contract': FileText,
        'Temporary': Calendar,
        'Internship': GraduationCap,
        'Freelance': Monitor,
    };
    return icons[type] || ClipboardList;
}

function getWorkModeIcon(mode: string): string {
    const icons: Record<string, string> = {
        'On-site': '🏢',
        'Remote': '🏠',
        'Hybrid': '🔄',
    };
    return icons[mode] || '📍';
}

function formatSalary(min: number | null, max: number | null, visibility: string): string {
    if (visibility === 'Hide') return 'Confidential';
    if (visibility === 'Show on Application') return 'Disclosed upon application';
    if (min && max) return `₱${Number(min).toLocaleString()} - ₱${Number(max).toLocaleString()}`;
    if (min) return `From ₱${Number(min).toLocaleString()}`;
    if (max) return `Up to ₱${Number(max).toLocaleString()}`;
    return 'Negotiable';
}

function getAvailableVacancies(job: any): number {
    return (job.vacancies || 0) - (job.filled_vacancies || 0);
}

function getStatusBadge(job: any): string {
    const available = getAvailableVacancies(job);
    if (available <= 0) return 'Filled';
    if (job.closing_date && new Date(job.closing_date) < new Date()) return 'Expired';
    return 'Open';
}

function getStatusColor(job: any): string {
    const status = getStatusBadge(job);
    const colors: Record<string, string> = {
        'Open': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Filled': 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
        'Expired': 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
    };
    return colors[status] || 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]';
}

function getApplicationStatusBadge(status?: string): string {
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
    return colors[status || ''] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
}

// Get resume file name from path
function getResumeFileName(path: string): string {
    if (!path) return '';
    return path.split('/').pop() || '';
}

function viewJobDetails(job: any) {
    detailLoading.value = true;
    document.body.style.overflow = 'hidden';
    setTimeout(() => {
        selectedJob.value = job;
        showModal.value = true;
        detailLoading.value = false;
    }, 500);
}

function closeModal() {
    showModal.value = false;
    selectedJob.value = null;
    document.body.style.overflow = '';
}

function closeProfileModal() {
    showProfileModal.value = false;
    profileMessage.value = '';
    profileJobId.value = null;
}

function closeConfirmModal() {
    showConfirmModal.value = false;
    confirmJob.value = null;
    isApplying.value = false;
}

function closeSuccessModal() {
    showSuccessModal.value = false;
    successJob.value = null;
}

// ============================================
// APPLICATION FORM MODAL FUNCTIONS
// ============================================

function openApplicationModal(job: any) {
    applyingJob.value = job;
    // Reset form
    applicationForm.notice_period = '30_Days';
    applicationForm.availability_date = '';
    applicationForm.cover_letter = '';
    applicationForm.resume_path = '';
    selectedResume.value = '';
    newResumeFile.value = null;
    showApplicationModal.value = true;
    document.body.style.overflow = 'hidden';
}

function closeApplicationModal() {
    showApplicationModal.value = false;
    applyingJob.value = null;
    document.body.style.overflow = '';
    applicationForm.reset();
    selectedResume.value = '';
    newResumeFile.value = null;
}

// Handle resume selection from existing resumes
function selectExistingResume(event: Event) {
    const select = event.target as HTMLSelectElement;
    selectedResume.value = select.value;
    applicationForm.resume_path = select.value;
}

// Handle new resume file upload
function handleNewResumeUpload(event: Event) {
    const input = event.target as HTMLInputElement;
    if (input.files && input.files.length > 0) {
        const file = input.files[0];
        // Validate file type
        const validTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
        if (!validTypes.includes(file.type)) {
            toast.error('Please upload a PDF, DOC, or DOCX file.');
            input.value = '';
            return;
        }
        // Validate file size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
            toast.error('File size must be less than 5MB.');
            input.value = '';
            return;
        }
        newResumeFile.value = file;
        // Clear existing resume selection
        selectedResume.value = '';
        applicationForm.resume_path = '';
        toast.success(`"${file.name}" selected for upload.`);
    }
}

// Remove selected new resume
function removeNewResume() {
    newResumeFile.value = null;
    const input = document.getElementById('new_resume_input') as HTMLInputElement;
    if (input) input.value = '';
}

function submitApplication() {
    // Validate
    if (!applicationForm.availability_date) {
        toast.error('Please select your availability/start date.');
        return;
    }

    // Validate resume
    if (!selectedResume.value && !newResumeFile.value) {
        toast.error('Please select or upload a resume.');
        return;
    }

    // Show confirmation modal first
    showApplicationModal.value = false;
    document.body.style.overflow = '';
    
    // Set confirm job and show confirmation
    confirmJob.value = applyingJob.value;
    showConfirmModal.value = true;
    document.body.style.overflow = 'hidden';
}

// ============================================
// VIEW APPLICATION - Redirect to My Applications
// ============================================
function viewApplication(job: any) {
    router.visit(route('applicant.applications.index'));
}

// ============================================
// APPLY WITH PROFILE CHECK
// ============================================
function applyForJob(job: any) {
    // If withdrawn, open application form
    if (job.is_withdrawn) {
        openApplicationModal(job);
        return;
    }

    // Check if already applied (not withdrawn)
    if (job.has_applied) {
        viewApplication(job);
        return;
    }

    // Check if profile is complete
    if (!props.profileCompletion?.is_complete) {
        const missingFields = props.profileCompletion?.missing_fields || [];
        const fieldList = missingFields.join(', ');

        profileMessage.value = `Please complete your profile before applying. Missing: ${fieldList}`;
        profileJobId.value = job.id;
        showProfileModal.value = true;
        return;
    }

    // Open application form modal
    openApplicationModal(job);
}

// Confirm and submit application with form data
function confirmApply() {
    if (!confirmJob.value) return;

    isApplying.value = true;

    // Prepare form data
    const formData = new FormData();
    formData.append('notice_period', applicationForm.notice_period);
    formData.append('availability_date', applicationForm.availability_date);
    formData.append('cover_letter', applicationForm.cover_letter || '');
    
    // Handle resume - either selected existing or new upload
    if (newResumeFile.value) {
        formData.append('resume_file', newResumeFile.value);
    } else if (selectedResume.value) {
        formData.append('resume_path', selectedResume.value);
    }

    // Submit with form data
    router.post(route('applicant.jobs.storeApplication', confirmJob.value.id), formData, {
        preserveScroll: true,
        onSuccess: (response) => {
            isApplying.value = false;
            closeConfirmModal();
            closeModal();
            closeApplicationModal();

            successJob.value = confirmJob.value;
            const jobIndex = props.jobPostings.findIndex(j => j.id === confirmJob.value.id);
            if (jobIndex !== -1) {
                const updatedJob = { ...props.jobPostings[jobIndex] };
                updatedJob.has_applied = true;
                updatedJob.application_status = 'Submitted';
                updatedJob.application_date = new Date().toISOString();
                updatedJob.is_withdrawn = false;
                props.jobPostings[jobIndex] = updatedJob;
            }
            showSuccessModal.value = true;
            
            // Reset form after success
            applicationForm.reset();
            selectedResume.value = '';
            newResumeFile.value = null;
        },
        onError: (errors) => {
            isApplying.value = false;
            const errorMsg = Object.values(errors)[0] || 'Failed to submit application. Please try again.';
            toast.error(errorMsg);
        }
    });
}

function goToProfile() {
    closeProfileModal();
    router.visit('/applicant/profile');
}

// ============================================
// SEARCH FUNCTION
// ============================================
function performSearch() {
    const params: any = {};

    if (searchQuery.value) params.q = searchQuery.value;
    if (selectedDepartment.value && selectedDepartment.value !== 'All') params.department = selectedDepartment.value;
    if (selectedType.value && selectedType.value !== 'All') params.employment_type = selectedType.value;
    if (selectedLocation.value && selectedLocation.value !== 'All') params.work_location = selectedLocation.value;
    if (selectedWorkMode.value && selectedWorkMode.value !== 'All') params.work_mode = selectedWorkMode.value;

    router.get(route('applicant.jobs.search'), params, {
        preserveState: true,
        preserveScroll: true,
    });
}

function resetFilters() {
    searchQuery.value = '';
    selectedDepartment.value = 'All';
    selectedType.value = 'All';
    selectedLocation.value = 'All';
    selectedWorkMode.value = 'All';
    performSearch();
}

// Watch for filter changes with debounce
let searchTimeout: any = null;
watch([searchQuery, selectedDepartment, selectedType, selectedLocation, selectedWorkMode], () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch();
    }, 400);
});

// ============================================
// NOTICE PERIOD HELPER
// ============================================
function getNoticePeriodLabel(value: string): string {
    const map: Record<string, string> = {
        'Immediate': 'Immediate',
        '15_Days': '15 Days',
        '30_Days': '30 Days',
        '60_Days': '60 Days',
    };
    return map[value] || value;
}
</script>

<template>
    <Head title="Job Opportunities - Monti ERP" />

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
                                    <span class="text-[#F3E7C9] font-semibold">Job Opportunities</span>
                                </nav>
                                <h1 class="font-display text-2xl font-bold tracking-tight text-white">
                                    Job Opportunities
                                    <span class="block w-10 h-[3px] mt-1.5 rounded-full bg-[#C89A3D]"></span>
                                </h1>
                                <p class="text-xs text-[#B9C8DB] mt-2">Find a position that matches your skills and experience at Monti Corp.</p>
                            </div>

                            <!-- Quick Actions -->
                            <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                                <div v-if="!profileCompletion?.is_complete" class="flex items-center gap-2 px-3 py-1.5 bg-[#F3E7C9]/15 border border-[#E7C878]/40 rounded-lg backdrop-blur-sm">
                                    <svg class="w-3.5 h-3.5 text-[#F0D488]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                                    </svg>
                                    <span class="text-xs font-medium text-[#F3E7C9]">{{ profileCompletion?.percentage || 0 }}% Complete</span>
                                </div>
                                <button
                                    @click="resetFilters"
                                    class="flex items-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 border border-white/15 text-white rounded-lg text-xs font-medium transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                                    </svg>
                                    Reset Filters
                                </button>
                                <div class="flex items-center gap-1 bg-white/10 border border-white/15 rounded-lg p-0.5">
                                    <button
                                        @click="viewMode = 'grid'"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all duration-200 flex items-center gap-1.5"
                                        :class="viewMode === 'grid' ? 'bg-[#C89A3D] text-[#1C2126] shadow-sm' : 'text-[#CBD8E6] hover:bg-white/10'"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/>
                                        </svg>
                                        Grid
                                    </button>
                                    <button
                                        @click="viewMode = 'list'"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all duration-200 flex items-center gap-1.5"
                                        :class="viewMode === 'list' ? 'bg-[#C89A3D] text-[#1C2126] shadow-sm' : 'text-[#CBD8E6] hover:bg-white/10'"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"/>
                                        </svg>
                                        List
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- ============================================ -->
                <!-- KPI METRICS ROW — swatch cards                 -->
                <!-- ============================================ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3 shrink-0">
                    <div v-for="metric in metrics" :key="metric.label"
                         class="relative bg-white rounded-xl border border-[#E7E2D3] pl-4 pr-3 py-3 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
                    >
                        <span
                            class="absolute left-0 top-0 bottom-0 w-1"
                            :class="{
                                'bg-[#14304D]': metric.tone === 'navy',
                                'bg-[#9C3B2E]': metric.tone === 'danger',
                                'bg-[#1F4E79]': metric.tone === 'info',
                                'bg-[#C89A3D]': metric.tone === 'gold',
                            }"
                        ></span>
                        <div class="text-[10px] font-semibold text-[#8A8478] uppercase tracking-wider">{{ metric.label }}</div>
                        <div class="font-display text-2xl font-bold text-[#1C2126] mt-1">{{ metric.value }}</div>
                        <div class="text-[10px] text-[#A8A296] mt-0.5">{{ metric.subtext }}</div>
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
                                placeholder="Search jobs by title, department, or ID..."
                                class="w-full pl-8 pr-3 py-1.5 bg-white border border-[#E7E2D3] rounded-lg text-xs focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200"
                            />
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <select v-model="selectedDepartment" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="All">All Departments</option>
                                <option v-for="dept in filters.departments" :key="dept" :value="dept">{{ dept }}</option>
                            </select>
                            <select v-model="selectedType" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="All">All Types</option>
                                <option v-for="type in filters.employment_types" :key="type" :value="type">{{ type }}</option>
                            </select>
                            <select v-model="selectedLocation" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="All">All Locations</option>
                                <option v-for="loc in filters.work_locations" :key="loc" :value="loc">{{ loc }}</option>
                            </select>
                            <select v-model="selectedWorkMode" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="All">All Work Modes</option>
                                <option v-for="mode in filters.work_modes" :key="mode" :value="mode">{{ mode }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Job Count -->
                <div class="flex items-center justify-between mb-2 shrink-0">
                    <p class="text-xs text-[#7A7568]">
                        Showing <span class="font-semibold text-[#1C2126]">{{ filteredJobs.length }}</span>
                        job{{ filteredJobs.length !== 1 ? 's' : '' }} available
                    </p>
                    <p v-if="searchQuery || selectedDepartment !== 'All' || selectedType !== 'All' || selectedLocation !== 'All' || selectedWorkMode !== 'All'"
                       class="text-[10px] text-[#1F4E79] bg-[#EAF1F8] px-2 py-0.5 rounded-full border border-[#C6DAEC]">
                        Filters applied
                    </p>
                </div>

                <!-- ============================================ -->
                <!-- JOB LISTINGS                                   -->
                <!-- ============================================ -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden flex-1 flex flex-col min-h-0">
                    <div class="flex-1 overflow-auto p-4">
                        <!-- GRID VIEW -->
                        <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <div
                                v-for="job in filteredJobs"
                                :key="job.id"
                                class="relative bg-white rounded-xl border border-[#E7E2D3] hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 overflow-hidden group"
                                :class="job.has_applied && !job.is_withdrawn ? 'ring-1 ring-[#BFE0CB]' : job.is_withdrawn ? 'ring-1 ring-[#EFD9AA]' : 'cursor-pointer'"
                                @click="(!job.has_applied || job.is_withdrawn) ? viewJobDetails(job) : null"
                            >
                                <div class="p-4 border-b border-[#EFEBE0]">
                                    <div class="flex items-start justify-between mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#14304D] to-[#1C4066] flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm shadow-sm transition-transform duration-300 group-hover:scale-105">
                                                {{ job.title?.charAt(0) || 'J' }}
                                            </div>
                                            <div>
                                                <h3 class="font-display text-sm font-bold text-[#1C2126] group-hover:text-[#14304D] transition-colors">{{ job.title }}</h3>
                                                <span class="text-[9px] font-mono text-[#A8A296]">{{ job.posting_id }}</span>
                                            </div>
                                        </div>
                                        <span
                                            :class="[
                                                'tag-dash inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold',
                                                getStatusColor(job),
                                            ]"
                                        >{{ getStatusBadge(job) }}</span>
                                    </div>
                                    <p class="text-xs text-[#7A7568]">
                                        <span class="text-[#4B4739] font-medium">{{ job.department || 'N/A' }}</span>
                                    </p>
                                    <!-- Application Status Badge -->
                                    <div v-if="job.has_applied && !job.is_withdrawn" class="mt-2">
                                        <span
                                            :class="[
                                                'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold border',
                                                getApplicationStatusBadge(job.application_status)
                                            ]"
                                        >
                                            {{ job.application_status || 'Applied' }}
                                        </span>
                                        <span class="text-[9px] text-[#A8A296] ml-2">
                                            {{ job.application_date ? new Date(job.application_date).toLocaleDateString() : '' }}
                                        </span>
                                    </div>
                                    <!-- Withdrawn Badge -->
                                    <div v-if="job.is_withdrawn" class="mt-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold border bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]">
                                            Withdrawn
                                        </span>
                                        <span class="text-[9px] text-[#A8A296] ml-2">
                                            {{ job.application_date ? new Date(job.application_date).toLocaleDateString() : '' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="p-4 space-y-2.5">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-2 bg-[#FAF8F2] border border-[#EFEBE0] rounded-lg text-xs">
                                            <span class="text-[#A8A296]">Type</span>
                                            <p class="font-semibold text-[#3A362C] text-sm flex items-center gap-1">
                                                <span :class="getEmploymentTypeColor(job.employment_type)" class="px-1.5 py-0.5 rounded-full text-[8px] border inline-flex items-center gap-1">
                                                    <component :is="getEmploymentTypeIcon(job.employment_type)" class="w-3 h-3" /> {{ job.employment_type }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="p-2 bg-[#FAF8F2] border border-[#EFEBE0] rounded-lg text-xs">
                                            <span class="text-[#A8A296]">Salary</span>
                                            <p class="font-semibold text-[#3A362C] text-sm truncate">
                                                {{ formatSalary(job.salary_min, job.salary_max, job.salary_visibility) }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-xs">
                                        <div class="flex justify-between">
                                            <span class="text-[#A8A296]">Location</span>
                                            <span class="text-[#4B4739]">{{ job.work_location || 'On-site' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-[#A8A296]">Vacancies</span>
                                            <span class="text-[#4B4739]">{{ getAvailableVacancies(job) }} of {{ job.vacancies || 1 }} available</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-[#A8A296]">Posted</span>
                                            <span class="text-[#4B4739]">{{ getRelativeTime(job.published_date || job.created_at) }}</span>
                                        </div>
                                    </div>
                                    <div v-if="job.closing_date" class="flex items-center gap-1 text-[10px] text-[#8A6116] bg-[#FBF3E3] px-2 py-1 rounded-lg border border-[#EFD9AA]">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                        </svg>
                                        Closes {{ new Date(job.closing_date).toLocaleDateString() }}
                                    </div>
                                </div>

                                <!-- ACTION BUTTONS -->
                                <div class="px-4 py-2.5 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center gap-2">
                                    <button
                                        @click.stop="viewJobDetails(job)"
                                        class="flex-1 flex items-center justify-center gap-1 px-3 py-1.5 bg-white border border-[#E7E2D3] hover:border-[#14304D]/30 hover:bg-[#EAF1F8] text-[#4B4739] hover:text-[#14304D] rounded-lg text-[10px] font-semibold transition-all duration-200"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                        </svg>
                                        View Details
                                    </button>

                                    <!-- Case 1: Withdrawn - Show Re-Apply -->
                                    <button
                                        v-if="job.is_withdrawn"
                                        @click.stop="applyForJob(job)"
                                        class="flex-1 flex items-center justify-center gap-1 px-3 py-1.5 bg-[#8A6116] hover:bg-[#75500F] text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                                        </svg>
                                        Re-Apply
                                    </button>

                                    <!-- Case 2: Applied (not withdrawn) - Show View Application -->
                                    <button
                                        v-else-if="job.has_applied && !job.is_withdrawn"
                                        @click.stop="viewApplication(job)"
                                        class="flex-1 flex items-center justify-center gap-1 px-3 py-1.5 bg-[#2F6B45] hover:bg-[#265837] text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                        </svg>
                                        View Application
                                    </button>

                                    <!-- Case 3: Not Applied - Show Apply Now -->
                                    <button
                                        v-else
                                        @click.stop="applyForJob(job)"
                                        class="flex-1 flex items-center justify-center gap-1 px-3 py-1.5 bg-[#C89A3D] hover:bg-[#B68A2F] text-[#1C2126] rounded-lg text-[10px] font-bold transition-all duration-200 shadow-sm"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Apply Now
                                    </button>
                                </div>
                            </div>

                            <!-- Empty State -->
                            <div v-if="filteredJobs.length === 0" class="col-span-full">
                                <div class="text-center py-12 bg-white rounded-xl border border-[#E7E2D3]">
                                    <div class="w-16 h-16 rounded-2xl bg-[#FAF8F2] border border-[#EFEBE0] flex items-center justify-center mx-auto mb-3">
                                        <svg class="w-7 h-7 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                        </svg>
                                    </div>
                                    <h3 class="font-display text-base font-bold text-[#1C2126] mb-1">No Jobs Found</h3>
                                    <p class="text-xs text-[#7A7568] mb-4">{{ searchQuery ? 'Try adjusting your search or filters.' : 'No job openings available at the moment.' }}</p>
                                    <button
                                        v-if="searchQuery || selectedDepartment !== 'All' || selectedType !== 'All' || selectedLocation !== 'All' || selectedWorkMode !== 'All'"
                                        @click="resetFilters"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Clear Filters
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- LIST VIEW -->
                        <div v-else class="space-y-3">
                            <div
                                v-for="job in filteredJobs"
                                :key="job.id"
                                class="relative bg-white rounded-xl border border-[#E7E2D3] hover:shadow-md transition-all duration-300 overflow-hidden group"
                                :class="job.has_applied && !job.is_withdrawn ? 'ring-1 ring-[#BFE0CB]' : job.is_withdrawn ? 'ring-1 ring-[#EFD9AA]' : 'cursor-pointer'"
                                @click="(!job.has_applied || job.is_withdrawn) ? viewJobDetails(job) : null"
                            >
                                <div class="flex flex-wrap items-center justify-between p-4 gap-3">
                                    <div class="flex items-center gap-4 flex-1 min-w-[200px]">
                                        <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#14304D] to-[#1C4066] flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm shadow-sm transition-transform duration-300 group-hover:scale-105">
                                            {{ job.title?.charAt(0) || 'J' }}
                                        </div>
                                        <div>
                                            <h3 class="font-display text-sm font-bold text-[#1C2126] group-hover:text-[#14304D] transition-colors">{{ job.title }}</h3>
                                            <div class="flex flex-wrap items-center gap-2 text-xs text-[#7A7568]">
                                                <span>{{ job.department || 'N/A' }}</span>
                                                <span class="w-px h-3 bg-[#E1DCCF]"></span>
                                                <span class="inline-flex items-center gap-1"><component :is="getEmploymentTypeIcon(job.employment_type)" class="w-3 h-3" /> {{ job.employment_type }}</span>
                                                <span class="w-px h-3 bg-[#E1DCCF]"></span>
                                                <span>{{ job.work_location || 'On-site' }}</span>
                                            </div>
                                            <!-- Application Status Badge for List View -->
                                            <div v-if="job.has_applied && !job.is_withdrawn" class="mt-1">
                                                <span
                                                    :class="[
                                                        'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold border',
                                                        getApplicationStatusBadge(job.application_status)
                                                    ]"
                                                >
                                                    {{ job.application_status || 'Applied' }}
                                                </span>
                                            </div>
                                            <div v-if="job.is_withdrawn" class="mt-1">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold border bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]">
                                                    Withdrawn
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-3">
                                        <div class="text-right">
                                            <p class="text-xs font-medium text-[#4B4739]">{{ formatSalary(job.salary_min, job.salary_max, job.salary_visibility) }}</p>
                                            <p class="text-[10px] text-[#A8A296]">{{ getAvailableVacancies(job) }} positions available</p>
                                        </div>
                                        <span
                                            :class="[
                                                'tag-dash inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold',
                                                getStatusColor(job),
                                            ]"
                                        >{{ getStatusBadge(job) }}</span>
                                        <div class="flex items-center gap-1">
                                            <button
                                                @click.stop="viewJobDetails(job)"
                                                class="px-3 py-1.5 bg-white border border-[#E7E2D3] hover:bg-[#FAF8F2] text-[#4B4739] rounded-lg text-[10px] font-semibold transition-all duration-200"
                                            >
                                                View
                                            </button>
                                            <!-- Case 1: Withdrawn - Show Re-Apply -->
                                            <button
                                                v-if="job.is_withdrawn"
                                                @click.stop="applyForJob(job)"
                                                class="px-3 py-1.5 bg-[#8A6116] hover:bg-[#75500F] text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm"
                                            >
                                                Re-Apply
                                            </button>
                                            <!-- Case 2: Applied (not withdrawn) - Show View App -->
                                            <button
                                                v-else-if="job.has_applied && !job.is_withdrawn"
                                                @click.stop="viewApplication(job)"
                                                class="px-3 py-1.5 bg-[#2F6B45] hover:bg-[#265837] text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm"
                                            >
                                                View App
                                            </button>
                                            <!-- Case 3: Not Applied - Show Apply -->
                                            <button
                                                v-else
                                                @click.stop="applyForJob(job)"
                                                class="px-3 py-1.5 bg-[#C89A3D] hover:bg-[#B68A2F] text-[#1C2126] rounded-lg text-[10px] font-bold transition-all duration-200 shadow-sm"
                                            >
                                                Apply
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Empty State for List View -->
                            <div v-if="filteredJobs.length === 0" class="text-center py-12 bg-white rounded-xl border border-[#E7E2D3]">
                                <div class="w-16 h-16 rounded-2xl bg-[#FAF8F2] border border-[#EFEBE0] flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-7 h-7 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                                    </svg>
                                </div>
                                <h3 class="font-display text-base font-bold text-[#1C2126] mb-1">No Jobs Found</h3>
                                <p class="text-xs text-[#7A7568] mb-4">{{ searchQuery ? 'Try adjusting your search or filters.' : 'No job openings available at the moment.' }}</p>
                                <button
                                    v-if="searchQuery || selectedDepartment !== 'All' || selectedType !== 'All' || selectedLocation !== 'All' || selectedWorkMode !== 'All'"
                                    @click="resetFilters"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Clear Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer with record count -->
                <div class="mt-2 text-xs text-[#A8A296] shrink-0">
                    Showing {{ filteredJobs.length }} {{ filteredJobs.length === 1 ? 'job' : 'jobs' }}
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ JOB DETAIL MODAL - ADAPTIVE & SCROLLABLE   -->
        <!-- ============================================ -->
        <div
            v-if="showModal && selectedJob"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-4xl max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                <!-- Modal Header - Fixed -->
                <div class="relative p-6 bg-gradient-to-br from-[#0F233B] to-[#1C4066] flex items-start justify-between shrink-0 overflow-hidden">
                    <div class="absolute inset-0 weave-pattern pointer-events-none"></div>
                    <div class="relative flex items-center gap-4 min-w-0 flex-1">
                        <div class="swatch-avatar w-14 h-14 bg-white/10 border border-white/20 flex items-center justify-center text-[#F3E7C9] font-display font-bold text-xl shrink-0">
                            {{ selectedJob.title?.charAt(0) || 'J' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-display text-xl font-bold text-white truncate">{{ selectedJob.title }}</h3>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="text-xs text-[#B9C8DB]">{{ selectedJob.department || 'N/A' }}</span>
                                <span class="w-px h-3 bg-white/20"></span>
                                <span :class="getEmploymentTypeColor(selectedJob.employment_type)" class="px-2 py-0.5 rounded-full text-[10px] border font-medium inline-flex items-center gap-1">
                                    <component :is="getEmploymentTypeIcon(selectedJob.employment_type)" class="w-3 h-3" /> {{ selectedJob.employment_type }}
                                </span>
                                <span class="w-px h-3 bg-white/20"></span>
                                <span class="text-xs text-[#B9C8DB]">{{ selectedJob.work_location || 'On-site' }}</span>
                            </div>
                        </div>
                    </div>
                    <button
                        @click="closeModal"
                        class="relative p-2 hover:bg-white/10 rounded-xl text-[#B9C8DB] hover:text-white transition-all duration-200 shrink-0 ml-2"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body - Scrollable -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6">
                    <!-- Application Status (if applied) -->
                    <div v-if="selectedJob.has_applied && !selectedJob.is_withdrawn" class="flex items-center gap-3 p-3 bg-[#EAF4EE] border border-[#BFE0CB] rounded-xl">
                        <svg class="w-6 h-6 text-[#2F6B45] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-[#2F6B45]">Application Submitted</p>
                            <p class="text-xs text-[#3E7752]">Status: {{ selectedJob.application_status || 'Submitted' }} • Applied: {{ selectedJob.application_date ? new Date(selectedJob.application_date).toLocaleDateString() : 'Recently' }}</p>
                        </div>
                    </div>

                    <!-- Withdrawn Status -->
                    <div v-if="selectedJob.is_withdrawn" class="flex items-center gap-3 p-3 bg-[#FBF3E3] border border-[#EFD9AA] rounded-xl">
                        <svg class="w-6 h-6 text-[#8A6116] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-[#8A6116]">Application Withdrawn</p>
                            <p class="text-xs text-[#96701D]">You have withdrawn this application. You can re-apply if you wish.</p>
                        </div>
                    </div>

                    <!-- JOB DESCRIPTION -->
                    <div>
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                            </svg>
                            Job Description
                        </h4>
                        <div class="text-sm text-[#4B4739] leading-relaxed bg-[#FAF8F2] p-4 rounded-xl border border-[#EFEBE0] max-h-[200px] overflow-y-auto whitespace-pre-wrap">
                            {{ selectedJob.description || 'No description provided.' }}
                        </div>
                    </div>

                    <!-- KEY RESPONSIBILITIES -->
                    <div>
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                            </svg>
                            Key Responsibilities
                        </h4>
                        <div class="text-sm text-[#4B4739] leading-relaxed bg-[#FAF8F2] p-4 rounded-xl border border-[#EFEBE0] max-h-[200px] overflow-y-auto whitespace-pre-wrap">
                            {{ selectedJob.responsibilities || 'No responsibilities listed.' }}
                        </div>
                    </div>

                    <!-- QUALIFICATIONS -->
                    <div>
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                            </svg>
                            Qualifications
                        </h4>
                        <div class="text-sm text-[#4B4739] leading-relaxed bg-[#FAF8F2] p-4 rounded-xl border border-[#EFEBE0] max-h-[200px] overflow-y-auto whitespace-pre-wrap">
                            {{ selectedJob.qualifications || 'No qualifications listed.' }}
                        </div>
                    </div>

                    <!-- REQUIRED SKILLS -->
                    <div>
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                            </svg>
                            Required Skills
                        </h4>
                        <div class="text-sm text-[#4B4739] leading-relaxed bg-[#FAF8F2] p-4 rounded-xl border border-[#EFEBE0] max-h-[200px] overflow-y-auto whitespace-pre-wrap">
                            {{ selectedJob.required_skills || 'No specific skills listed.' }}
                        </div>
                    </div>

                    <!-- QUICK INFO GRID -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Salary</span>
                            <p class="text-sm font-bold text-[#3A362C] break-words">{{ formatSalary(selectedJob.salary_min, selectedJob.salary_max, selectedJob.salary_visibility) }}</p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Vacancies</span>
                            <p class="text-sm font-bold text-[#3A362C]">{{ getAvailableVacancies(selectedJob) }} of {{ selectedJob.vacancies || 1 }}</p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Posted</span>
                            <p class="text-sm font-bold text-[#3A362C]">{{ getRelativeTime(selectedJob.published_date || selectedJob.created_at) }}</p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Status</span>
                            <p class="text-sm font-bold">
                                <span :class="getStatusColor(selectedJob)" class="px-1.5 py-0.5 rounded border text-xs">{{ getStatusBadge(selectedJob) }}</span>
                            </p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Department</span>
                            <p class="text-sm font-bold text-[#3A362C] break-words">{{ selectedJob.department || 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Closing Date Alert -->
                    <div v-if="selectedJob.closing_date" class="flex items-center gap-3 p-3 bg-[#FBF3E3] border border-[#EFD9AA] rounded-xl">
                        <svg class="w-6 h-6 text-[#8A6116] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-[#8A6116]">Application Deadline</p>
                            <p class="text-xs text-[#96701D]">This position closes on {{ new Date(selectedJob.closing_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer - Fixed -->
                <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                    <button
                        @click="closeModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        Close
                    </button>

                    <!-- Withdrawn - Show Re-Apply -->
                    <button
                        v-if="selectedJob.is_withdrawn"
                        @click="applyForJob(selectedJob)"
                        class="px-5 py-2.5 bg-[#8A6116] hover:bg-[#75500F] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    >
                        Re-Apply
                    </button>

                    <!-- Applied (not withdrawn) - Show View Application -->
                    <button
                        v-else-if="selectedJob.has_applied && !selectedJob.is_withdrawn"
                        @click="viewApplication(selectedJob)"
                        class="px-5 py-2.5 bg-[#2F6B45] hover:bg-[#265837] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    >
                        View Application
                    </button>

                    <!-- Not Applied - Show Apply Now -->
                    <button
                        v-else
                        @click="applyForJob(selectedJob)"
                        class="px-5 py-2.5 bg-[#C89A3D] hover:bg-[#B68A2F] text-[#1C2126] rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    >
                        Apply Now
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ APPLICATION FORM MODAL - SCROLLABLE        -->
        <!-- ============================================ -->
        <div
            v-if="showApplicationModal && applyingJob"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeApplicationModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-lg max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                <!-- Modal Header -->
                <div class="relative p-6 bg-gradient-to-br from-[#0F233B] to-[#1C4066] shrink-0 overflow-hidden">
                    <div class="absolute inset-0 weave-pattern pointer-events-none"></div>
                    <div class="relative flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="swatch-avatar w-10 h-10 bg-white/10 border border-white/20 flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm">
                                {{ applyingJob.title?.charAt(0) || 'J' }}
                            </div>
                            <div>
                                <h3 class="font-display text-base font-bold text-white">Submit Application</h3>
                                <p class="text-xs text-[#B9C8DB]">{{ applyingJob.title }}</p>
                            </div>
                        </div>
                        <button
                            @click="closeApplicationModal"
                            class="p-1.5 hover:bg-white/10 rounded-lg text-[#B9C8DB] hover:text-white transition-all duration-200"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body - SCROLLABLE -->
                <div class="flex-1 overflow-y-auto p-6 space-y-5">
                    <!-- Notice Period -->
                    <div>
                        <label class="form-label">Notice Period</label>
                        <select
                            v-model="applicationForm.notice_period"
                            class="form-input"
                            :disabled="isSubmitting"
                        >
                            <option v-for="option in noticePeriodOptions" :key="option.value" :value="option.value">
                                {{ option.label }}
                            </option>
                        </select>
                    </div>

                    <!-- Availability / Start Date -->
                    <div>
                        <label class="form-label">Available / Start Date <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                                </svg>
                            </div>
                            <input
                                v-model="applicationForm.availability_date"
                                type="date"
                                class="form-input pl-10"
                                :disabled="isSubmitting"
                                :min="new Date().toISOString().split('T')[0]"
                            />
                        </div>
                        <p v-if="applicationForm.errors.availability_date" class="form-error">
                            {{ applicationForm.errors.availability_date }}
                        </p>
                    </div>

                    <!-- Cover Letter -->
                    <div>
                        <label class="form-label">Cover Letter <span class="text-[#A8A296] font-normal">(Optional)</span></label>
                        <textarea
                            v-model="applicationForm.cover_letter"
                            rows="4"
                            class="form-input resize-none"
                            :disabled="isSubmitting"
                            placeholder="Write your cover letter here... Tell us why you're the perfect fit for this position."
                        ></textarea>
                        <p class="text-[10px] text-[#A8A296] mt-1.5">
                            <span class="font-medium">Tip:</span> Highlight your relevant experience and skills that match this role.
                        </p>
                    </div>

                    <!-- RESUME SELECTION -->
                    <div>
                        <label class="form-label">Resume <span class="text-red-500">*</span></label>
                        
                        <!-- Option 1: Select from existing resumes -->
                        <div v-if="props.applicantResumes && props.applicantResumes.length > 0" class="mb-3">
                            <p class="text-xs text-[#7A7568] mb-1.5">Select from your uploaded resumes:</p>
                            <select
                                v-model="selectedResume"
                                @change="selectExistingResume"
                                class="form-input"
                                :disabled="isSubmitting || !!newResumeFile"
                            >
                                <option value="">Select a resume...</option>
                                <option v-for="resume in props.applicantResumes" :key="resume" :value="resume">
                                    {{ getResumeFileName(resume) }}
                                </option>
                            </select>
                            <p v-if="selectedResume" class="text-xs text-[#2F6B45] mt-1">
                                Selected: {{ getResumeFileName(selectedResume) }}
                            </p>
                        </div>

                        <!-- Divider -->
                        <div v-if="props.applicantResumes && props.applicantResumes.length > 0" class="relative my-4">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-[#E7E2D3]"></div>
                            </div>
                            <div class="relative flex justify-center text-xs">
                                <span class="bg-white px-2 text-[#A8A296]">OR</span>
                            </div>
                        </div>

                        <!-- Option 2: Upload new resume -->
                        <div>
                            <p class="text-xs text-[#7A7568] mb-1.5">Upload a new resume:</p>
                            <div class="flex items-center gap-3">
                                <label
                                    class="flex-1 cursor-pointer rounded-lg border-2 border-dashed border-[#E7E2D3] p-3 text-center transition-all duration-200 hover:border-[#14304D] hover:bg-[#EAF1F8]"
                                    :class="newResumeFile ? 'border-[#2F6B45] bg-[#EAF4EE]' : ''"
                                >
                                    <input
                                        id="new_resume_input"
                                        type="file"
                                        accept=".pdf,.doc,.docx"
                                        class="hidden"
                                        :disabled="isSubmitting || !!selectedResume"
                                        @change="handleNewResumeUpload"
                                    />
                                    <div v-if="!newResumeFile" class="flex items-center justify-center gap-2 text-xs text-[#7A7568]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                        Click to upload PDF, DOC, DOCX
                                    </div>
                                    <div v-else class="flex items-center justify-center gap-2 text-xs text-[#2F6B45]">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        {{ newResumeFile.name }} ({{ (newResumeFile.size / 1024).toFixed(0) }} KB)
                                    </div>
                                </label>
                                <button
                                    v-if="newResumeFile"
                                    type="button"
                                    @click="removeNewResume"
                                    class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                    :disabled="isSubmitting"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-[10px] text-[#A8A296] mt-1">Max 5MB • PDF, DOC, DOCX</p>
                        </div>

                        <!-- Resume selection indicator -->
                        <div v-if="selectedResume || newResumeFile" class="mt-2 p-2 bg-[#EAF4EE] rounded-lg border border-[#BFE0CB]">
                            <p class="text-xs text-[#2F6B45] flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                Resume selected:
                                <span class="font-semibold">
                                    {{ selectedResume ? getResumeFileName(selectedResume) : newResumeFile?.name }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <!-- Info Message -->
                    <div class="bg-[#EAF1F8] border border-[#C6DAEC] rounded-xl p-3 flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#1F4E79] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                        </svg>
                        <p class="text-xs text-[#1F4E79]">
                            Your profile information will be shared with the employer as part of your application.
                        </p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                    <button
                        @click="closeApplicationModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                        :disabled="isSubmitting"
                    >
                        Cancel
                    </button>
                    <button
                        @click="submitApplication"
                        class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                        :disabled="isSubmitting"
                    >
                        <span v-if="isSubmitting" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Submitting...
                        </span>
                        <span v-else>Submit Application</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ PROFILE INCOMPLETE MODAL                  -->
        <!-- ============================================ -->
        <div
            v-if="showProfileModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeProfileModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-md overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-[#EFEBE0] bg-[#FBF3E3]">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-[#F3E2B8] flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#8A6116]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display text-lg font-bold text-[#8A6116]">Profile Incomplete</h3>
                            <p class="text-xs text-[#96701D] mt-0.5">Complete your profile to apply for jobs</p>
                        </div>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between p-3 bg-[#FBF3E3] rounded-xl border border-[#EFD9AA]">
                        <span class="text-sm text-[#8A6116]">Profile Completion</span>
                        <span class="text-sm font-bold text-[#8A6116]">{{ profileCompletion?.percentage || 0 }}%</span>
                    </div>

                    <p class="text-sm text-[#4B4739] leading-relaxed">
                        {{ profileMessage || 'Please complete your profile before applying for jobs.' }}
                    </p>

                    <div class="bg-[#FAF8F2] rounded-xl p-4 border border-[#EFEBE0]">
                        <p class="text-xs font-semibold text-[#4B4739] mb-2 flex items-center gap-2">
                            Missing Fields:
                        </p>
                        <ul class="space-y-1">
                            <li v-for="field in profileCompletion?.missing_fields || []" :key="field" class="text-xs text-[#7A7568] flex items-center gap-2">
                                <span class="text-[#9C3B2E]">•</span>
                                {{ field.replace(/_/g, ' ') }}
                            </li>
                        </ul>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-2">
                        <div class="h-2 overflow-hidden rounded-full bg-[#EFEBE0]">
                            <div
                                class="h-full rounded-full bg-[#C89A3D] transition-all"
                                :style="{ width: (profileCompletion?.percentage || 0) + '%' }"
                            ></div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3">
                    <button
                        @click="closeProfileModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        Later
                    </button>
                    <button
                        @click="goToProfile"
                        class="px-5 py-2.5 bg-[#8A6116] hover:bg-[#75500F] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    >
                        Complete Profile
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ CONFIRMATION MODAL                        -->
        <!-- ============================================ -->
        <div
            v-if="showConfirmModal && confirmJob"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeConfirmModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-md overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-[#EFEBE0] bg-[#EAF1F8]">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-[#D3E3F3] flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display text-lg font-bold text-[#1F4E79]">Confirm Application</h3>
                            <p class="text-xs text-[#1F4E79]/80 mt-0.5">
                                {{ confirmJob.is_withdrawn ? 'You are re-applying for this position.' : 'Review your application details' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div class="flex items-center gap-3 p-3 bg-[#FAF8F2] rounded-xl border border-[#EFEBE0]">
                        <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#14304D] to-[#1C4066] flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm">
                            {{ confirmJob.title?.charAt(0) || 'J' }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#1C2126]">{{ confirmJob.title }}</p>
                            <p class="text-xs text-[#7A7568]">{{ confirmJob.department || 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Application Details Summary -->
                    <div class="bg-[#EAF1F8] border border-[#C6DAEC] rounded-xl p-3 space-y-1.5">
                        <div class="flex justify-between text-xs">
                            <span class="text-[#1F4E79]">Notice Period:</span>
                            <span class="font-medium text-[#1F4E79]">{{ getNoticePeriodLabel(applicationForm.notice_period) }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-[#1F4E79]">Availability Date:</span>
                            <span class="font-medium text-[#1F4E79]">{{ applicationForm.availability_date ? new Date(applicationForm.availability_date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) : 'Not specified' }}</span>
                        </div>
                        <div v-if="applicationForm.cover_letter" class="flex justify-between text-xs">
                            <span class="text-[#1F4E79]">Cover Letter:</span>
                            <span class="font-medium text-[#1F4E79] truncate max-w-[150px]">{{ applicationForm.cover_letter.substring(0, 50) }}{{ applicationForm.cover_letter.length > 50 ? '...' : '' }}</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-[#1F4E79]">Resume:</span>
                            <span class="font-medium text-[#1F4E79]">
                                {{ selectedResume ? getResumeFileName(selectedResume) : newResumeFile?.name || 'Not specified' }}
                            </span>
                        </div>
                    </div>

                    <div class="bg-[#FBF3E3] border border-[#EFD9AA] rounded-xl p-3 flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#8A6116] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                        </svg>
                        <p class="text-xs text-[#8A6116]">By confirming, you agree to share your profile information with the employer.</p>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3">
                    <button
                        @click="closeConfirmModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                        :disabled="isApplying"
                    >
                        Cancel
                    </button>
                    <button
                        @click="confirmApply"
                        class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                        :disabled="isApplying"
                    >
                        <span v-if="isApplying" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Submitting...
                        </span>
                        <span v-else>Confirm Application</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ SUCCESS MODAL                             -->
        <!-- ============================================ -->
        <div
            v-if="showSuccessModal && successJob"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeSuccessModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-md overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-[#EFEBE0] bg-[#EAF4EE]">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-[#CFE9D9] flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#2F6B45]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-display text-lg font-bold text-[#2F6B45]">Application Submitted!</h3>
                            <p class="text-xs text-[#3E7752] mt-0.5">
                                {{ successJob.is_withdrawn ? 'You have successfully re-applied!' : 'Your application was sent successfully' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div class="flex items-center gap-3 p-3 bg-[#EAF4EE] rounded-xl border border-[#BFE0CB]">
                        <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#2F6B45] to-[#265837] flex items-center justify-center text-white font-display font-bold text-sm">
                            {{ successJob.title?.charAt(0) || 'J' }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-[#1C2126]">{{ successJob.title }}</p>
                            <p class="text-xs text-[#7A7568]">{{ successJob.department || 'N/A' }}</p>
                        </div>
                    </div>

                    <div class="bg-[#EAF4EE] border border-[#BFE0CB] rounded-xl p-3 flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#2F6B45] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                        <div>
                            <p class="text-xs font-semibold text-[#2F6B45]">Application Status: Submitted</p>
                            <p class="text-xs text-[#3E7752]">Applied on {{ new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' }) }}</p>
                        </div>
                    </div>

                    <p class="text-sm text-[#4B4739] leading-relaxed">
                        Your application has been received. You can track the status of your application in the <strong>"My Applications"</strong> section.
                    </p>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3">
                    <button
                        @click="closeSuccessModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        Continue Browsing
                    </button>
                    <button
                        @click="viewApplication(successJob)"
                        class="px-5 py-2.5 bg-[#2F6B45] hover:bg-[#265837] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    >
                        View My Applications
                    </button>
                </div>
            </div>
        </div>

        <!-- DETAILS LOADING OVERLAY: simple blur while job details load -->
        <div
            v-if="detailLoading"
            class="fixed inset-0 z-[70] flex items-center justify-center bg-[#F7F5EF]/40 backdrop-blur-md"
            aria-live="polite"
        >
            <div class="flex flex-col items-center gap-3">
                <div class="w-10 h-10 rounded-full border-4 border-[#D9D2BE] border-t-[#1F4E79] animate-spin"></div>
                <p class="text-sm font-semibold text-[#4B4739]">Loading job details...</p>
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

/* Signature motif: a fine woven crosshatch, referencing Monti Corp's textile floor */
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

/* Swatch avatar: an asymmetric corner nods to a folded fabric sample card */
.swatch-avatar {
    border-radius: 10px 10px 10px 3px;
}

/* Status pill styled like a stitched swing-tag, with a small "punch hole" */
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

/* Form styles */
.form-label {
    display: block;
    margin-bottom: 0.4rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #4B4739;
}

.form-input {
    width: 100%;
    border-radius: 0.5rem;
    border: 1px solid #E7E2D3;
    background-color: white;
    padding: 0.6rem 0.75rem;
    font-size: 0.875rem;
    color: #1C2126;
    outline: none;
    transition: all 0.15s ease;
}

.form-input:focus {
    border-color: #C89A3D;
    box-shadow: 0 0 0 3px rgba(200, 154, 61, 0.2);
}

.form-input::placeholder {
    color: #A8A296;
}

.form-input:disabled {
    background-color: #FAF8F2;
    cursor: not-allowed;
}

.form-error {
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: #9C3B2E;
}

/* Backdrop and animations */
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
.hover\:-translate-y-1:hover {
    transform: translateY(-4px);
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

/* Adaptive Text Styles */
.whitespace-pre-wrap {
    white-space: pre-wrap;
    word-wrap: break-word;
}

.max-h-\[200px\] {
    max-height: 200px;
}

.break-words {
    word-wrap: break-word;
    overflow-wrap: break-word;
}

/* Custom Scrollbar for Content Areas */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}
.overflow-y-auto::-webkit-scrollbar-track {
    background: #F1EFEA;
    border-radius: 4px;
}
.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #C89A3D;
    border-radius: 4px;
}
.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #B68A2F;
}
</style>