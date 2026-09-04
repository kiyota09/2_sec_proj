<!-- @/Pages/Dashboard/IT/SupportTickets.vue -->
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
                            <span class="text-slate-800 font-semibold">Support Tickets</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Support Tickets</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Manage employee technical support requests.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5 flex items-center gap-2">
                        <Plus class="w-4 h-4" /> Create Ticket
                    </button>
                </div>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-slate-900">18</span>
                    <p class="text-xs text-slate-500 mt-0.5">Open</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-rose-600">3</span>
                    <p class="text-xs text-rose-500 mt-0.5">Urgent</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-amber-600">8</span>
                    <p class="text-xs text-amber-500 mt-0.5">In Progress</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-emerald-600">12</span>
                    <p class="text-xs text-emerald-500 mt-0.5">Resolved</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Ticket</th>
                                <th class="py-3 px-4">Subject</th>
                                <th class="py-3 px-4">Requester</th>
                                <th class="py-3 px-4">Priority</th>
                                <th class="py-3 px-4">Assigned To</th>
                                <th class="py-3 px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 cursor-pointer">
                                <td class="py-3 px-4 text-sm text-blue-600 font-mono font-semibold">{{ ticket.id }}</td>
                                <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ ticket.subject }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ ticket.requester }}</td>
                                <td class="py-3 px-4">
                                    <span :class="ticket.priority === 'High' ? 'bg-rose-100 text-rose-700 border-rose-200' : 'bg-amber-100 text-amber-700 border-amber-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ ticket.priority }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ ticket.assignedTo }}</td>
                                <td class="py-3 px-4">
                                    <span :class="ticket.status === 'In Progress' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ ticket.status }}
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
import { Plus } from 'lucide-vue-next';

const tickets = ref([
    { id: 'IT-001', subject: 'Wi-Fi Problem', requester: 'Juan Dela Cruz', priority: 'High', assignedTo: 'Mark Santos', status: 'In Progress' },
    { id: 'IT-002', subject: 'Email Issue', requester: 'Maria Santos', priority: 'Normal', assignedTo: 'John Reyes', status: 'Open' },
    { id: 'IT-003', subject: 'Printer Offline', requester: 'Carlos Reyes', priority: 'Normal', assignedTo: 'Ana Cruz', status: 'Open' },
]);
</script>