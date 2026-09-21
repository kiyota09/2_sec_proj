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
                                    >Time & Attendance</span
                                >
                            </nav>
                            <h1
                                class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent"
                            >
                                Leave Management
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Manage employee leave requests, balances, and
                                approvals.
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
                                Request Leave
                            </button>
                        </div>
                    </div>
                </header>

                <!-- LEAVE BALANCE CARDS - Floating -->
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                    <div
                        v-for="b in balances"
                        :key="b.name"
                        class="group bg-white rounded-2xl border border-slate-200/60 p-5 text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm"
                    >
                        <div
                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center mx-auto group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner"
                        >
                            <component :is="b.icon" class="w-6 h-6 text-blue-600" />
                        </div>
                        <div class="text-2xl font-bold text-slate-900 mt-3">
                            {{ b.remaining }}
                        </div>
                        <p
                            class="text-[10px] text-slate-500 uppercase tracking-wider mt-1 font-semibold"
                        >
                            {{ b.name }}
                        </p>
                        <div
                            class="w-full h-2 bg-slate-100 rounded-full mt-3 overflow-hidden shadow-inner"
                        >
                            <div
                                class="h-full rounded-full shadow-lg transition-all duration-500"
                                :class="b.color"
                                :style="{ width: b.percent + '%' }"
                            ></div>
                        </div>
                        <p
                            class="text-[10px] text-slate-400 mt-1.5 font-medium"
                        >
                            {{ b.used }} used
                        </p>
                    </div>
                </div>

                <!-- LEAVE REQUESTS TABLE -->
                <div
                    class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden"
                >
                    <div
                        class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent"
                    >
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900">
                                Pending Requests
                            </h3>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 text-amber-700 text-xs font-semibold rounded-xl border border-amber-200 shadow-sm"
                            >
                                <span
                                    class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"
                                ></span>
                                {{
                                    leaveRequests.filter(
                                        (l) => l.status === "Pending",
                                    ).length
                                }}
                                Pending
                            </span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500"
                                >
                                    <th class="py-3 px-5">Employee</th>
                                    <th class="py-3 px-5">Type</th>
                                    <th class="py-3 px-5">Dates</th>
                                    <th class="py-3 px-5">Days</th>
                                    <th class="py-3 px-5 text-center">
                                        Status
                                    </th>
                                    <th class="py-3 px-5 text-right">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="l in leaveRequests"
                                    :key="l.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs"
                                >
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-[10px] font-bold text-blue-600 shadow-inner"
                                            >
                                                {{
                                                    l.employee
                                                        .split(" ")
                                                        .map((n) => n[0])
                                                        .join("")
                                                }}
                                            </div>
                                            <span
                                                class="font-semibold text-slate-800"
                                                >{{ l.employee }}</span
                                            >
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span
                                            :class="[
                                                'px-2 py-0.5 rounded-lg text-[10px] font-semibold shadow-sm',
                                                l.type === 'Sick Leave'
                                                    ? 'bg-amber-50 text-amber-700 border border-amber-100'
                                                    : l.type === 'Vacation'
                                                      ? 'bg-blue-50 text-blue-700 border border-blue-100'
                                                      : 'bg-slate-50 text-slate-600 border border-slate-100',
                                            ]"
                                            >{{ l.type }}</span
                                        >
                                    </td>
                                    <td
                                        class="py-3 px-5 text-slate-500 font-medium"
                                    >
                                        {{ l.dates }}
                                    </td>
                                    <td
                                        class="py-3 px-5 font-semibold text-slate-800"
                                    >
                                        {{ l.days }} days
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            :class="[
                                                'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                                                l.status === 'Pending'
                                                    ? 'bg-amber-50 text-amber-700 border border-amber-200'
                                                    : 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                            ]"
                                        >
                                            <span
                                                :class="[
                                                    'w-1.5 h-1.5 rounded-full',
                                                    l.status === 'Pending'
                                                        ? 'bg-amber-500 animate-pulse'
                                                        : 'bg-emerald-500',
                                                ]"
                                            ></span>
                                            {{ l.status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="flex justify-end gap-1">
                                            <button
                                                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-600 hover:border-emerald-200 rounded-xl text-emerald-500 text-xs font-bold transition-all duration-200 shadow-sm hover:shadow-md inline-flex items-center gap-1"
                                            >
                                                <Check class="w-4 h-4" /> Approve
                                            </button>
                                            <button
                                                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-rose-50 hover:to-rose-100 hover:text-rose-600 hover:border-rose-200 rounded-xl text-rose-500 text-xs font-bold transition-all duration-200 shadow-sm hover:shadow-md inline-flex items-center gap-1"
                                            >
                                                <X class="w-4 h-4" /> Reject
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { TreePalm, Hospital, Siren, Baby, ClipboardList, Check, X } from 'lucide-vue-next';

const balances = [
    {
        name: "Vacation Leave",
        icon: TreePalm,
        remaining: "12",
        used: "3",
        percent: 80,
        color: "bg-gradient-to-r from-blue-500 to-blue-400 shadow-blue-500/20",
    },
    {
        name: "Sick Leave",
        icon: Hospital,
        remaining: "15",
        used: "0",
        percent: 100,
        color: "bg-gradient-to-r from-emerald-500 to-emerald-400 shadow-emerald-500/20",
    },
    {
        name: "Emergency",
        icon: Siren,
        remaining: "5",
        used: "0",
        percent: 100,
        color: "bg-gradient-to-r from-amber-500 to-amber-400 shadow-amber-500/20",
    },
    {
        name: "Maternity",
        icon: Baby,
        remaining: "60",
        used: "0",
        percent: 100,
        color: "bg-gradient-to-r from-pink-500 to-pink-400 shadow-pink-500/20",
    },
    {
        name: "Other",
        icon: ClipboardList,
        remaining: "5",
        used: "1",
        percent: 83,
        color: "bg-gradient-to-r from-purple-500 to-purple-400 shadow-purple-500/20",
    },
];

const leaveRequests = [
    {
        id: 1,
        employee: "Alex Tan",
        type: "Sick Leave",
        dates: "Jul 16 - Jul 17",
        days: 2,
        status: "Pending",
    },
    {
        id: 2,
        employee: "Maya Cruz",
        type: "Vacation",
        dates: "Jul 20 - Jul 24",
        days: 5,
        status: "Pending",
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
