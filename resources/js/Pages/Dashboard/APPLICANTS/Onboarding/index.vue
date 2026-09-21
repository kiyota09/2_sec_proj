<template>
    <AuthenticatedLayout>
        <div class="h-full flex flex-col bg-[#F6F3ED] overflow-hidden -mx-4 -mt-4 px-4 pt-4 font-body">
            <!-- ============ ACTIVE ONBOARDING ============ -->
            <template v-if="active && onboarding">
                <!-- HEADER -->
                <header class="mb-4 relative shrink-0 rounded-2xl overflow-hidden shadow-lg">
                    <div class="relative bg-gradient-to-br from-[#0F233B] via-[#14304D] to-[#1C4066] px-5 py-5">
                        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(circle_at_top_right,white,transparent_55%)]"></div>
                        <nav class="flex items-center gap-2 text-[11px] font-medium text-[#9FB3CB] mb-2">
                            <span class="text-[#F3E7C9] font-semibold">My Onboarding</span>
                        </nav>
                        <div class="flex flex-col md:flex-row md:items-center gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-full bg-white/10 border border-white/20 flex items-center justify-center font-display font-bold text-lg text-[#F3E7C9]">
                                    {{ initials }}
                                </div>
                                <div>
                                    <h1 class="font-display text-2xl font-bold tracking-tight text-white">Welcome, {{ firstName }}!</h1>
                                    <p class="text-[11px] text-[#9FB3CB] mt-0.5">{{ onboarding.position }} · {{ onboarding.department }}</p>
                                </div>
                            </div>
                            <div class="md:ml-auto flex items-center gap-2 flex-wrap">
                                <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold border shadow-sm"
                                    :class="onboardingStatusBadge(onboarding.status)">
                                    {{ onboarding.status }}
                                </span>
                                <span class="inline-flex px-3 py-1.5 rounded-full text-[10px] font-semibold bg-white/10 border border-white/15 text-white">
                                    {{ onboarding.progress }}% complete
                                </span>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- PROGRESS BAR -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-4 mb-4 shrink-0">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-display text-sm font-bold text-[#1C4066]">Onboarding Progress</span>
                        <span class="font-display text-sm font-bold text-[#C89A3D]">{{ onboarding.progress }}%</span>
                    </div>
                    <div class="w-full h-3 bg-[#F1EFEA] rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-[#14304D] to-[#C89A3D] rounded-full transition-all duration-700" :style="{ width: onboarding.progress + '%' }"></div>
                    </div>
                    <p class="text-[10px] text-[#8A8478] mt-2">Complete your required items and wait for HR to verify each one. You will be notified when everything is done.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 flex-1 min-h-0">
                    <!-- LEFT: Employment details -->
                    <div class="space-y-4 overflow-y-auto pr-1">
                        <!-- EMPLOYMENT DETAILS -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden">
                            <div class="px-4 py-3 border-b border-[#EFEBE0] bg-[#FAF8F2]">
                                <h3 class="font-display text-sm font-bold text-[#14304D]">Employment Details</h3>
                            </div>
                            <div class="p-4 space-y-3">
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Position</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ onboarding.position }}</span>
                                </div>
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Department</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ onboarding.department }}</span>
                                </div>
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Onboarding Template</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ onboarding.template || '—' }}</span>
                                </div>
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Start Date</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ formatDate(onboarding.start_date) }}</span>
                                </div>
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Expected Start</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ formatDate(onboarding.expected_start_date) }}</span>
                                </div>
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Work Location</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ onboarding.work_location || '—' }}</span>
                                </div>
                                <div class="flex justify-between gap-3 border-b border-[#F1EEE4] pb-2">
                                    <span class="text-[11px] text-[#8A8478]">Schedule</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ onboarding.work_schedule || '—' }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-[11px] text-[#8A8478]">Assigned Manager</span>
                                    <span class="text-xs font-semibold text-[#1C2126] text-right">{{ onboarding.assigned_manager || 'To be assigned' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- ACTIVITIES -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden">
                            <div class="px-4 py-3 border-b border-[#EFEBE0] bg-[#FAF8F2]">
                                <h3 class="font-display text-sm font-bold text-[#14304D]">Orientation & Training</h3>
                            </div>
                            <div class="p-4">
                                <div v-if="onboarding.activities.length === 0" class="text-center py-4">
                                    <p class="text-xs text-[#8A8478]">No activities scheduled yet. HR will notify you once schedules are set.</p>
                                </div>
                                <div v-else class="space-y-2">
                                    <div v-for="activity in onboarding.activities" :key="activity.id"
                                        class="p-3 rounded-xl border border-[#F1EEE4] bg-white">
                                        <div class="flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-lg bg-[#EAF1F8] flex items-center justify-center shrink-0">
                                                <CalendarIcon class="w-4 h-4 text-[#1F4E79]" />
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="text-xs font-bold text-[#1C2126] flex items-center gap-2 flex-wrap">
                                                    {{ activity.title }}
                                                    <span v-if="activity.is_required" class="bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4] px-1.5 py-0.5 rounded text-[9px] font-bold border">REQUIRED</span>
                                                    <span :class="['px-2 py-0.5 rounded-full text-[9px] font-semibold border', activityStatusBadge(activity.status)]">
                                                        {{ activity.status }}
                                                    </span>
                                                </div>
                                                <div class="text-[10px] text-[#8A8478] mt-0.5">
                                                    {{ activity.type }}
                                                    <template v-if="activity.schedule_date"> · {{ formatDate(activity.schedule_date) }}
                                                        <template v-if="activity.start_time"> · {{ activity.start_time }}<template v-if="activity.end_time"> - {{ activity.end_time }}</template></template>
                                                    </template>
                                                    <template v-if="activity.method"> · {{ activity.method }}</template>
                                                    <template v-if="activity.location"> · {{ activity.location }}</template>
                                                    <template v-if="activity.meeting_link"> · <a :href="activity.meeting_link" target="_blank" class="text-[#1F4E79] font-semibold hover:underline">{{ activity.meeting_link }}</a></template>
                                                    <template v-if="activity.facilitator"> · Facilitator: {{ activity.facilitator }}</template>
                                                    <template v-if="activity.organizer"> · Organizer: {{ activity.organizer }}</template>
                                                </div>
                                                <!-- LOOK: Actual calendar event field -->
                                                <div v-if="activity.schedule_date" class="mt-1.5 inline-flex items-center gap-1 text-[9px] font-semibold px-2 py-0.5 rounded"
                                                    :class="activity.attendance_status === 'Confirmed' ? 'text-[#2F6B45] bg-[#EAF4EE]' : 'text-[#1F4E79] bg-[#EAF1F8]'">
                                                    <CheckIcon v-if="activity.attendance_status === 'Confirmed'" class="w-3 h-3" />
                                                    <BellIcon v-else class="w-3 h-3" />
                                                    <template v-if="activity.attendance_status === 'Confirmed'">Attendance confirmed</template>
                                                    <template v-else>
                                                        Will you attend?
                                                        <button @click="confirmAttendance(activity)" class="underline font-bold hover:text-[#14304D]">Confirm</button>
                                                    </template>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: Unified onboarding items -->
                    <div class="lg:col-span-2 space-y-4 overflow-y-auto pr-1">
                        <!-- ITEMS -->
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden">
                            <div class="px-4 py-3 border-b border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-between">
                                <div>
                                    <h3 class="font-display text-sm font-bold text-[#14304D]">My Onboarding Requirements</h3>
                                    <p class="text-[10px] text-[#8A8478] mt-0.5">Submit each requested item. You can resubmit anytime until everything is verified.</p>
                                </div>
                            </div>
                            <div class="p-4 space-y-5">
                                <div v-for="(items, section) in onboarding.sections" :key="section">
                                    <h4 class="text-[10px] font-bold text-[#8A6116] uppercase tracking-wider mb-2">{{ section }}</h4>
                                    <div class="space-y-2">
                                        <div v-for="item in items" :key="item.id"
                                            class="p-3 rounded-xl border border-[#F1EEE4] bg-white">
                                            <div class="flex items-start justify-between gap-3">
                                                <div class="flex-1 min-w-0">
                                                    <div class="text-xs font-semibold text-[#1C2126] flex items-center gap-2 flex-wrap">
                                                        {{ item.name }}
                                                        <span :class="item.is_required ? 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]' : 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]'" class="px-1.5 py-0.5 rounded text-[9px] font-bold border">
                                                            {{ item.is_required ? 'REQUIRED' : 'OPTIONAL' }}
                                                        </span>
                                                        <span class="px-1.5 py-0.5 rounded text-[9px] font-bold border bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]">{{ item.input_type }}</span>
                                                        <span :class="['px-2 py-0.5 rounded-full text-[9px] font-bold border', itemStatusBadge(item.status)]">
                                                            {{ itemStatusLabel(item.status) }}
                                                        </span>
                                                    </div>
                                                    <p v-if="item.description" class="text-[10px] text-[#8A8478] mt-1">{{ item.description }}</p>
                                                    <div v-if="item.due_date" class="text-[9px] text-[#8A6116] mt-0.5">
                                                        Due: {{ formatDate(item.due_date) }}
                                                        <span v-if="isOverdue(item)" class="font-bold text-[#9C3B2E]">(overdue)</span>
                                                    </div>

                                                    <!-- Latest submission -->
                                                    <div v-if="item.latest_submission" class="mt-2 flex flex-wrap items-center gap-2">
                                                        <a v-if="item.latest_submission.file_url" :href="item.latest_submission.file_url" target="_blank"
                                                            class="inline-flex items-center gap-1 text-[10px] font-semibold text-[#1F4E79] bg-[#EAF1F8] px-2 py-1 rounded-lg border border-[#C6DAEC]">
                                                            <DocumentTextIcon class="w-3 h-3" /> {{ item.latest_submission.original_name }}
                                                        </a>
                                                        <span v-if="item.latest_submission.value" class="inline-flex items-center text-[10px] text-[#4B4739] bg-[#FAF8F2] px-2 py-1 rounded-lg border border-[#E1DCCF]">
                                                            {{ displayValue(item.latest_submission.value) }}
                                                        </span>
                                                        <span v-if="item.latest_submission.submitted_at" class="text-[9px] text-[#8A8478]">Submitted {{ formatDateTime(item.latest_submission.submitted_at) }}</span>
                                                        <span v-if="item.status === 'Rejected' && item.latest_submission?.rejection_reason"
                                                            class="text-[9px] font-semibold text-[#9C3B2E]">Reason: {{ item.latest_submission.rejection_reason }}</span>
                                                    </div>

                                                    <!-- Verified lock -->
                                                    <div v-if="item.status === 'Verified' || item.status === 'Completed'" class="mt-2 inline-flex items-center gap-1 text-[10px] font-bold text-[#2F6B45] bg-[#EAF4EE] px-2 py-1 rounded-lg border border-[#BFE0CB]">
                                                        <CheckIcon class="w-3 h-3" /> Verified by HR
                                                    </div>
                                                    <div v-else-if="item.is_task" class="mt-2 text-[10px] text-[#8A8478] bg-[#F1EFEA] px-2 py-1.5 rounded-lg">
                                                        This item is completed by the {{ item.responsible_party || 'HR team' }}. No action needed from you.
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Submission input (per input type) -->
                                            <div v-if="canSubmit(item)" class="mt-3">
                                                <!-- Document upload -->
                                                <div v-if="item.input_type === 'Document Upload'" class="flex flex-col sm:flex-row sm:items-center gap-2">
                                                    <label class="flex-1 flex items-center gap-2 cursor-pointer">
                                                        <input type="file" accept=".pdf,.jpg,.jpeg,.png" @change="handleFileSelect(item, $event)" class="hidden" />
                                                        <span class="inline-flex items-center gap-1.5 px-3 py-2 bg-[#14304D] hover:bg-[#1C4066] text-white rounded-lg text-[10px] font-bold transition-all duration-200 shadow-sm">
                                                            <ArrowUpTrayIcon class="w-3.5 h-3.5" /> {{ item.status === 'Rejected' ? 'Resubmit Document' : 'Upload Document' }}
                                                        </span>
                                                    </label>
                                                    <input v-model="itemNotes[item.id]" type="text" placeholder="Optional note..." class="flex-1 px-3 py-2 bg-[#FAF8F2] border border-[#E7E2D3] rounded-lg text-[10px] focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200" />
                                                </div>

                                                <!-- Form / Text / Signature -->
                                                <div v-else-if="['Form', 'Text', 'Signature'].includes(item.input_type)" class="flex flex-col sm:flex-row gap-2">
                                                    <input
                                                        v-model="itemValues[item.id]"
                                                        :type="item.input_type === 'Signature' ? 'text' : 'text'"
                                                        :placeholder="item.input_type === 'Signature' ? 'Type your full name to sign' : (item.input_type === 'Text' ? 'Type your answer...' : 'Fill in the details...')"
                                                        class="flex-1 px-3 py-2 bg-[#FAF8F2] border border-[#E7E2D3] rounded-lg text-[10px] focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200"
                                                    />
                                                    <button @click="submitValue(item)"
                                                        class="inline-flex items-center justify-center gap-1 px-3 py-2 bg-[#14304D] hover:bg-[#1C4066] text-white rounded-lg text-[10px] font-bold transition-all duration-200 shadow-sm">
                                                        <PaperAirplaneIcon class="w-3.5 h-3.5" /> Submit
                                                    </button>
                                                </div>

                                                <!-- Number / Date -->
                                                <div v-else-if="['Number', 'Date'].includes(item.input_type)" class="flex flex-col sm:flex-row gap-2">
                                                    <input
                                                        v-model="itemValues[item.id]"
                                                        :type="item.input_type === 'Number' ? 'number' : 'date'"
                                                        :placeholder="item.input_type === 'Number' ? 'Enter a number' : ''"
                                                        class="flex-1 px-3 py-2 bg-[#FAF8F2] border border-[#E7E2D3] rounded-lg text-[10px] focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200"
                                                    />
                                                    <button @click="submitValue(item)"
                                                        class="inline-flex items-center justify-center gap-1 px-3 py-2 bg-[#14304D] hover:bg-[#1C4066] text-white rounded-lg text-[10px] font-bold transition-all duration-200 shadow-sm">
                                                        <PaperAirplaneIcon class="w-3.5 h-3.5" /> Submit
                                                    </button>
                                                </div>

                                                <!-- Checkbox / Acknowledgement -->
                                                <div v-else-if="['Checkbox', 'Acknowledgement'].includes(item.input_type)" class="flex flex-wrap items-center gap-3">
                                                    <button @click="submitValue(item, true)"
                                                        class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#14304D] hover:bg-[#1C4066] text-white rounded-lg text-[10px] font-bold transition-all duration-200 shadow-sm">
                                                        <CheckIcon class="w-3.5 h-3.5" /> {{ item.input_type === 'Acknowledgement' ? 'I Acknowledge' : 'Yes' }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- ============ NO ACTIVE ONBOARDING ============ -->
            <template v-else>
                <div class="flex-1 flex items-center justify-center p-8">
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] shadow-lg p-12 text-center max-w-md">
                        <div class="w-16 h-16 rounded-2xl bg-[#EAF1F8] flex items-center justify-center mx-auto mb-4">
                            <ClipboardDocumentCheckIcon class="w-7 h-7 text-[#1F4E79]" />
                        </div>
                        <h2 class="font-display text-xl font-bold text-[#14304D] mb-2">No Active Onboarding</h2>
                        <p class="text-xs text-[#8A8478] mb-6">You don't currently have any application in the onboarding stage. Once HR advances your application, you will be able to submit your requirements here.</p>
                        <a href="/applicant/applications" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-[#14304D] hover:bg-[#1C4066] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm">
                            View My Applications
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';
import {
    CheckIcon, ArrowUpTrayIcon, DocumentTextIcon, CalendarIcon, ClipboardDocumentCheckIcon,
    PaperAirplaneIcon, BellIcon,
} from '@heroicons/vue/24/outline';

const props = defineProps({
    active: { type: Boolean, default: false },
    onboarding: { type: Object, default: null },
});

const page = usePage();
const itemNotes = ref({});
const itemValues = ref({});

watch(() => page.props.flash, (flash) => {
    if (flash?.success) toast.success(flash.success);
    if (flash?.error) toast.error(flash.error);
}, { immediate: true });

watch(() => page.props.errors, (errors) => {
    if (Object.keys(errors).length > 0) {
        toast.error(String(Object.values(errors)[0]));
    }
}, { deep: true });

const initials = computed(() => {
    if (!props.onboarding) return 'A';
    const parts = props.onboarding.name.trim().split(/\s+/);
    const first = parts[0] ? parts[0][0] : '';
    const last = parts.length > 1 ? parts[parts.length - 1][0] : '';
    return (first + last).toUpperCase();
});

const firstName = computed(() => {
    if (!props.onboarding) return '';
    const parts = props.onboarding.name.trim().split(/\s+/);
    return parts[0] || '';
});

const canSubmit = (item) =>
    item.status !== 'Verified' && item.status !== 'Completed' && !item.is_task;

const isOverdue = (item) => {
    if (!item.due_date) return false;
    return new Date(item.due_date) < new Date(new Date().toISOString().slice(0, 10));
};

const handleFileSelect = (item, event) => {
    const file = event.target.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('file', file);
    if (itemNotes.value[item.id]) {
        formData.append('notes', itemNotes.value[item.id]);
    }

    router.post(
        route('applicant.onboarding.items.submit', { item: item.id }),
        formData,
        {
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Document uploaded. HR will review it soon.');
                itemNotes.value[item.id] = '';
                if (event.target) event.target.value = '';
            },
            onError: () => toast.error('Upload failed. Check the file format and size.'),
        },
    );
};

const submitValue = (item, value, notes = '') => {
    let payload;
    if (value !== undefined) {
        payload = { value };
    } else {
        const raw = itemValues.value[item.id];
        if (raw === undefined || raw === '') {
            toast.error('Please provide a value first.');
            return;
        }
        if (item.input_type === 'Number') {
            payload = { value: Number(raw) };
        } else {
            payload = { value: raw };
        }
    }

    router.post(
        route('applicant.onboarding.items.submit', { item: item.id }),
        payload,
        {
            preserveScroll: true,
            onSuccess: () => {
                toast.success('Submission saved. HR will review it soon.');
                itemValues.value[item.id] = '';
            },
            onError: () => toast.error('Failed to submit. Please try again.'),
        },
    );
};

const confirmAttendance = (activity) => {
    router.post(route('applicant.onboarding.activities.attend', { activity: activity.id }), {}, {
        preserveScroll: true,
        onSuccess: () => toast.success('Attendance confirmed. See you there!'),
        onError: () => toast.error('Failed to confirm attendance. Please try again.'),
    });
};

const displayValue = (value) => {
    if (value === true) return 'Yes';
    if (value === false) return 'No';
    return String(value);
};

const itemDone = (status) =>
    status === 'Verified' || status === 'Completed'
        ? 'bg-[#EAF4EE] text-[#2F6B45]'
        : status === 'Rejected'
            ? 'bg-[#FBEAE8] text-[#9C3B2E]'
            : 'bg-[#F1EFEA] text-[#8A8478]';

const itemStatusBadge = (status) =>
    ({
        Pending: 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
        Submitted: 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'Under Review': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'In Progress': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        Verified: 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        Completed: 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        Rejected: 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
        Resubmitted: 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        Blocked: 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
    })[status] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';

const itemStatusLabel = (status) =>
    ({ Pending: 'Not Submitted', Submitted: 'Awaiting Review', 'Under Review': 'Under Review', Rejected: 'Rejected', Verified: 'Verified', Resubmitted: 'Resubmitted', 'In Progress': 'In Progress', Blocked: 'Blocked' })[status] || status;

const activityStatusBadge = (status) =>
    ({
        Draft: 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
        Scheduled: 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'In Progress': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        Completed: 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        Cancelled: 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
        Rescheduled: 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
        'No Show': 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
    })[status] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';

const onboardingStatusBadge = (status) =>
    ({
        'In Progress': 'bg-[#EAF1F8] text-[#173A63] border-[#C7D8EE]',
        'Pending Requirements': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Ready to Hire': 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
        Completed: 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
    })[status] || 'bg-white/10 text-white border-white/15';

const formatDate = (value) => {
    if (!value) return '—';
    const d = new Date(value);
    if (isNaN(d)) return '—';
    return d.toLocaleDateString('en-PH', { month: 'short', day: 'numeric', year: 'numeric' });
};

const formatDateTime = (value) => {
    if (!value) return '—';
    const d = new Date(value);
    if (isNaN(d)) return '—';
    return d.toLocaleString('en-PH', { month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit' });
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.font-display {
    font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
}
.font-body {
    font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
}
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}
.overflow-y-auto::-webkit-scrollbar-track {
    background: transparent;
}
.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #e7e2d3;
    border-radius: 10px;
}
</style>