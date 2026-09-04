<!-- @/Pages/Dashboard/IT/AccountRequests.vue -->
<template>
    <AuthenticatedLayout>
        <div class="relative">
            <header class="mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                            <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span class="text-slate-800 font-semibold">Account Requests</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Account Requests</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Review requests for new or modified employee accounts.</p>
                    </div>
                </div>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-amber-600">6</span>
                    <p class="text-xs text-slate-500 mt-0.5">Pending</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-emerald-600">12</span>
                    <p class="text-xs text-slate-500 mt-0.5">Approved</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-rose-600">2</span>
                    <p class="text-xs text-slate-500 mt-0.5">Rejected</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-blue-600">45</span>
                    <p class="text-xs text-slate-500 mt-0.5">Completed</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Employee</th>
                                <th class="py-3 px-4">Request</th>
                                <th class="py-3 px-4">Department</th>
                                <th class="py-3 px-4">Requested By</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="req in requests" :key="req.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200">
                                <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ req.employee }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ req.request }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ req.department }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ req.requestedBy }}</td>
                                <td class="py-3 px-4 text-sm text-slate-500">{{ req.date }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span :class="req.status === 'Pending' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ req.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium transition-colors">
                                        Review
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const requests = ref([
    { id: 1, employee: 'Juan Dela Cruz', request: 'New Account', department: 'IT', requestedBy: 'HR Manager', date: 'Aug 11, 2026', status: 'Pending' },
    { id: 2, employee: 'Maria Santos', request: 'Role Change', department: 'HR', requestedBy: 'HR Manager', date: 'Aug 10, 2026', status: 'Pending' },
    { id: 3, employee: 'Carlos Reyes', request: 'New Account', department: 'Finance', requestedBy: 'IT', date: 'Aug 9, 2026', status: 'Approved' },
]);
</script>