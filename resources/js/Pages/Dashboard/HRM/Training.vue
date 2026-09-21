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
                                    >Learning & Development</span
                                >
                            </nav>
                            <h1
                                class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent"
                            >
                                Training
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Manage employee learning, certifications, and
                                professional development.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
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
                                Create Course
                            </button>
                        </div>
                    </div>
                </header>

                <!-- METRICS - Floating Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div
                        v-for="m in metrics"
                        :key="m.label"
                        class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm"
                    >
                        <span
                            class="text-xs font-semibold text-slate-500 uppercase tracking-wider"
                            >{{ m.label }}</span
                        >
                        <div class="text-2xl font-bold text-slate-900 mt-2">
                            {{ m.value }}
                        </div>
                    </div>
                </div>

                <!-- TRAINING CARDS -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8"
                >
                    <div
                        v-for="t in trainings"
                        :key="t.id"
                        class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm p-5"
                    >
                        <div class="flex justify-between mb-3">
                            <span
                                :class="[
                                    'px-3 py-1 rounded-xl text-[10px] font-semibold shadow-sm',
                                    t.status === 'Completed'
                                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                        : 'bg-blue-50 text-blue-700 border border-blue-200',
                                ]"
                                >{{ t.status }}</span
                            >
                            <span
                                v-if="t.expiring"
                                class="inline-flex items-center gap-1 text-[10px] text-rose-600 font-bold bg-rose-50 px-2 py-0.5 rounded-lg border border-rose-200"
                                ><AlertTriangle class="w-3 h-3" />Expiring</span
                            >
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 mb-2">
                            {{ t.name }}
                        </h3>
                        <p class="text-xs text-slate-500 mb-4 leading-relaxed">
                            {{ t.description }}
                        </p>
                        <div
                            class="flex justify-between text-xs text-slate-500 pt-3 border-t border-slate-100"
                        >
                            <span class="flex items-center gap-1"
                                ><Users class="w-3.5 h-3.5" />
                                <strong>{{ t.enrolled }}</strong> enrolled</span
                            >
                            <span class="flex items-center gap-1"
                                ><Clock class="w-3.5 h-3.5" /> <strong>{{ t.duration }}</strong></span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { AlertTriangle, Users, Clock } from 'lucide-vue-next';

const metrics = [
    { label: "Active Courses", value: "12" },
    { label: "Completed", value: "85%" },
    { label: "In Progress", value: "45" },
    { label: "Certifications", value: "120" },
];

const trainings = [
    {
        id: 1,
        name: "Cyber Security",
        description: "Annual security awareness training for all employees.",
        status: "In Progress",
        enrolled: 98,
        duration: "4 hours",
        expiring: false,
    },
    {
        id: 2,
        name: "AWS Cloud Practitioner",
        description: "Cloud certification preparation course.",
        status: "Completed",
        enrolled: 45,
        duration: "40 hours",
        expiring: true,
    },
];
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
