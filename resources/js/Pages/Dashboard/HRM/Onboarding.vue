<template>
    <AuthenticatedLayout>
        <div
            class="flex min-h-screen bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50"
        >
            <Hrsidebar />

            <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative">
                <!-- Subtle Background Pattern -->
                <div
                    class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"
                ></div>

                <!-- Professional Header -->
                <header class="mb-8 relative">
                    <div
                        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6"
                    >
                        <div>
                            <nav
                                class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3"
                            >
                                <span
                                    class="hover:text-slate-700 cursor-pointer transition-colors"
                                    >Dashboard</span
                                >
                                <svg
                                    class="w-3 h-3"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                                <span class="text-slate-800 font-semibold"
                                    >Employee Lifecycle</span
                                >
                            </nav>
                            <h1
                                class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent"
                            >
                                Onboarding
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Manage the integration of newly hired employees.
                                Track documents, tasks, and approvals for a
                                seamless start.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                @click="openModal('create')"
                                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
                            >
                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 4v16m8-8H4"
                                    />
                                </svg>
                                Create Onboarding
                            </button>
                            <button
                                @click="showArchived = !showArchived"
                                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                📦 {{ showArchived ? "Active" : "Archived" }}
                            </button>
                        </div>
                    </div>
                </header>

                <!-- KPI METRICS ROW - Floating Cards -->
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8"
                >
                    <div
                        v-for="metric in metrics"
                        :key="metric.label"
                        class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <span
                                class="text-xs font-semibold text-slate-500 uppercase tracking-wider"
                                >{{ metric.label }}</span
                            >
                            <div
                                class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner"
                            >
                                <span class="text-xl">{{ metric.icon }}</span>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">
                            {{ metric.value }}
                        </div>
                        <div
                            v-if="metric.subtext"
                            class="text-xs text-slate-400 mt-1"
                        >
                            {{ metric.subtext }}
                        </div>
                    </div>
                </div>

                <!-- ONBOARDING CARDS GRID -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8"
                >
                    <div
                        v-for="onboard in filteredOnboardings"
                        :key="onboard.id"
                        class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group"
                    >
                        <!-- Employee Info Card -->
                        <div
                            class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent"
                        >
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg transition-all duration-300 group-hover:scale-110',
                                            getStatusColor(onboard.status),
                                        ]"
                                    >
                                        {{ onboard.avatar }}
                                    </div>
                                    <div>
                                        <h3
                                            class="text-sm font-bold text-slate-900"
                                        >
                                            {{ onboard.employee_name }}
                                        </h3>
                                        <p class="text-[10px] text-slate-500">
                                            {{ onboard.position }} ·
                                            {{ onboard.department }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                                        getStatusBadge(onboard.status),
                                    ]"
                                >
                                    {{ onboard.status }}
                                </span>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="px-5 pt-4">
                            <div class="flex justify-between text-xs mb-2">
                                <span class="text-slate-500"
                                    >Overall Progress</span
                                >
                                <span class="font-semibold text-slate-700"
                                    >{{ onboard.progress }}%</span
                                >
                            </div>
                            <div
                                class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden shadow-inner"
                            >
                                <div
                                    class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full shadow-lg shadow-blue-500/20 transition-all duration-500"
                                    :style="{ width: onboard.progress + '%' }"
                                ></div>
                            </div>
                        </div>

                        <!-- Checklist -->
                        <div class="p-5 space-y-2">
                            <h4
                                class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2"
                            >
                                Checklist
                            </h4>
                            <div
                                v-for="item in onboard.checklist.slice(0, 5)"
                                :key="item.name"
                                class="flex items-center gap-2.5 text-xs p-1.5 rounded-lg hover:bg-slate-50 transition-colors"
                            >
                                <span
                                    :class="[
                                        'w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold',
                                        item.done
                                            ? 'bg-emerald-100 text-emerald-600'
                                            : 'bg-slate-100 text-slate-300',
                                    ]"
                                >
                                    {{ item.done ? "✓" : "○" }}
                                </span>
                                <span
                                    :class="
                                        item.done
                                            ? 'text-slate-700 font-medium'
                                            : 'text-slate-400'
                                    "
                                    >{{ item.name }}</span
                                >
                            </div>
                            <div
                                v-if="onboard.checklist.length > 5"
                                class="text-[10px] text-slate-400 pl-7"
                            >
                                +{{ onboard.checklist.length - 5 }} more items
                            </div>
                        </div>

                        <!-- Actions -->
                        <div
                            class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2"
                        >
                            <button
                                @click="openModal('edit', onboard)"
                                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                            >
                                ✏️ Edit
                            </button>
                            <button
                                v-if="onboard.status !== 'Completed'"
                                @click="advanceProgress(onboard)"
                                class="flex-1 px-3 py-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                            >
                                ▶️ Advance
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="filteredOnboardings.length === 0"
                        class="col-span-full"
                    >
                        <div
                            class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm"
                        >
                            <div
                                class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner"
                            >
                                <span class="text-4xl">🚀</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                No Onboarding Records Found
                            </h3>
                            <p class="text-sm text-slate-500 mb-6">
                                Create your first onboarding plan for new
                                employees.
                            </p>
                            <button
                                @click="openModal('create')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
                            >
                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 4v16m8-8H4"
                                    />
                                </svg>
                                Create Onboarding
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL -->
                <div
                    v-if="activeModal"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                >
                    <div
                        class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl overflow-hidden shadow-2xl"
                    >
                        <div
                            class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent"
                        >
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    Onboarding Details
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Configure employee onboarding checklist and
                                    timeline.
                                </p>
                            </div>
                            <button
                                @click="closeModal"
                                class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform"
                            >
                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Employee</label
                                    ><input
                                        v-model="form.employee_name"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Position</label
                                    ><input
                                        v-model="form.position"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Department</label
                                    ><input
                                        v-model="form.department"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Start Date</label
                                    ><input
                                        v-model="form.start_date"
                                        type="date"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                            </div>
                            <div class="border-t border-slate-100 pt-5">
                                <h4
                                    class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"
                                >
                                    <span
                                        class="w-1 h-4 bg-blue-500 rounded-full"
                                    ></span
                                    >Onboarding Checklist
                                </h4>
                                <div class="space-y-2">
                                    <label
                                        v-for="item in checklistItems"
                                        :key="item"
                                        class="flex items-center gap-3 p-3 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent rounded-xl cursor-pointer transition-all duration-200 border border-transparent hover:border-blue-100"
                                    >
                                        <input
                                            type="checkbox"
                                            class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer"
                                        />
                                        <span
                                            class="text-xs text-slate-700 font-medium"
                                            >{{ item }}</span
                                        >
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div
                            class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3"
                        >
                            <button
                                @click="closeModal"
                                class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                            >
                                Cancel
                            </button>
                            <button
                                @click="submitForm"
                                class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5"
                            >
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const showArchived = ref(false);
const activeModal = ref(null);
const searchQuery = ref("");
const filterStatus = ref("");

const onboardings = ref([
    {
        id: 1,
        employee_name: "John Smith",
        avatar: "JS",
        position: "Senior Software Engineer",
        department: "Engineering",
        start_date: "2026-08-01",
        status: "In Progress",
        progress: 65,
        checklist: [
            { name: "Submit Documents", done: true },
            { name: "Sign Contract", done: true },
            { name: "Medical Exam", done: true },
            { name: "Govt Requirements", done: false },
            { name: "NDA", done: true },
            { name: "Equipment Setup", done: false },
        ],
    },
    {
        id: 2,
        employee_name: "Maria Garcia",
        avatar: "MG",
        position: "Product Manager",
        department: "Engineering",
        start_date: "2026-08-15",
        status: "Pending",
        progress: 20,
        checklist: [
            { name: "Submit Documents", done: true },
            { name: "Sign Contract", done: false },
            { name: "Medical Exam", done: false },
            { name: "Orientation", done: false },
        ],
    },
    {
        id: 3,
        employee_name: "Alex Chen",
        avatar: "AC",
        position: "QA Engineer",
        department: "Engineering",
        start_date: "2026-07-20",
        status: "Completed",
        progress: 100,
        checklist: [
            { name: "Submit Documents", done: true },
            { name: "Sign Contract", done: true },
            { name: "Medical Exam", done: true },
            { name: "Equipment Setup", done: true },
            { name: "ERP Account", done: true },
        ],
    },
]);

const form = ref({
    employee_name: "",
    position: "",
    department: "",
    start_date: "",
});
const checklistItems = [
    "Submit Documents",
    "Sign Contract",
    "Medical Examination",
    "Government Requirements",
    "NDA",
    "Employee Handbook",
    "Equipment Assignment",
    "ERP Account Creation",
    "ID Card",
    "Orientation",
];

const metrics = computed(() => {
    const inProgress = onboardings.value.filter(
        (o) => o.status === "In Progress",
    ).length;
    const completed = onboardings.value.filter(
        (o) => o.status === "Completed",
    ).length;
    const pending = onboardings.value.filter(
        (o) => o.status === "Pending",
    ).length;
    return [
        {
            label: "Active Onboarding",
            value: inProgress + pending,
            icon: "🔄",
            subtext: "In progress",
        },
        {
            label: "Completed",
            value: completed,
            icon: "✅",
            subtext: "Fully onboarded",
        },
        {
            label: "Pending",
            value: pending,
            icon: "⏳",
            subtext: "Awaiting start",
        },
        {
            label: "Avg Progress",
            value:
                Math.round(
                    onboardings.value.reduce((a, o) => a + o.progress, 0) /
                        onboardings.value.length,
                ) + "%",
            icon: "📊",
            subtext: "Overall completion",
        },
    ];
});

const filteredOnboardings = computed(() =>
    onboardings.value.filter(
        (o) =>
            (!filterStatus.value || o.status === filterStatus.value) &&
            (!searchQuery.value ||
                o.employee_name
                    .toLowerCase()
                    .includes(searchQuery.value.toLowerCase())),
    ),
);

const getStatusColor = (s) =>
    ({
        Pending: "bg-gradient-to-br from-amber-400 to-amber-500",
        "In Progress": "bg-gradient-to-br from-blue-500 to-blue-600",
        Completed: "bg-gradient-to-br from-emerald-500 to-emerald-600",
        Cancelled: "bg-gradient-to-br from-rose-400 to-rose-500",
    })[s] || "bg-gradient-to-br from-slate-400 to-slate-500";
const getStatusBadge = (s) =>
    ({
        Pending: "bg-amber-50 text-amber-700 border-amber-200",
        "In Progress": "bg-blue-50 text-blue-700 border-blue-200",
        Completed: "bg-emerald-50 text-emerald-700 border-emerald-200",
        Cancelled: "bg-rose-50 text-rose-700 border-rose-200",
    })[s] || "";

const openModal = (type, data = null) => {
    activeModal.value = type;
    if (data) form.value = { ...data };
};
const closeModal = () => {
    activeModal.value = null;
};
const submitForm = () => {
    closeModal();
};
const advanceProgress = (o) => {
    if (o.progress < 100) o.progress = Math.min(o.progress + 20, 100);
    if (o.progress === 100) o.status = "Completed";
};
</script>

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
</style>
