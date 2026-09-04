<!-- @/Pages/Dashboard/IT/AuthLogs.vue -->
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
                            <span class="text-slate-800 font-semibold">Authentication Logs</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Authentication Logs</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Monitor user login activity.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 flex items-center gap-2">
                        <FileText class="w-4 h-4" /> Export
                    </button>
                </div>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-slate-900">1,247</span>
                    <p class="text-xs text-slate-500 mt-0.5">Total Logins</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-emerald-600">89</span>
                    <p class="text-xs text-emerald-500 mt-0.5">Successful</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-rose-600">7</span>
                    <p class="text-xs text-rose-500 mt-0.5">Failed</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-amber-600">3</span>
                    <p class="text-xs text-amber-500 mt-0.5">Locked</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap gap-3 mb-4">
                <select class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm bg-white text-slate-900 focus:ring-2 focus:ring-blue-500">
                    <option>All Events</option>
                    <option>Login Success</option>
                    <option>Login Failed</option>
                    <option>Account Locked</option>
                </select>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">User</th>
                                <th class="py-3 px-4">Event</th>
                                <th class="py-3 px-4">IP Address</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="log in logs" :key="log.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200">
                                <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ log.user }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ log.event }}</td>
                                <td class="py-3 px-4 text-sm text-slate-500 font-mono">{{ log.ip }}</td>
                                <td class="py-3 px-4 text-sm text-slate-500">{{ log.date }}</td>
                                <td class="py-3 px-4">
                                    <span :class="log.status === 'Success' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ log.status }}
                                    </span>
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
import { FileText } from 'lucide-vue-next';

const logs = ref([
    { id: 1, user: 'Juan Dela Cruz', event: 'Login Success', ip: '192.168.1.1', date: 'Aug 11, 2026 08:45 AM', status: 'Success' },
    { id: 2, user: 'Maria Santos', event: 'Login Failed', ip: '192.168.1.5', date: 'Aug 11, 2026 07:30 AM', status: 'Failed' },
    { id: 3, user: 'Carlos Reyes', event: 'Login Success', ip: '192.168.1.10', date: 'Aug 10, 2026 09:15 PM', status: 'Success' },
    { id: 4, user: 'Ana Cruz', event: 'Account Locked', ip: '192.168.1.20', date: 'Aug 10, 2026 10:00 AM', status: 'Warning' },
]);
</script>