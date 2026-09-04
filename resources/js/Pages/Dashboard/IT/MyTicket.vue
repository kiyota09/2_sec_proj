<!-- @/Pages/Dashboard/IT/MyTickets.vue -->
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
                            <span class="text-slate-800 font-semibold">My Tickets</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">My Tickets</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Tickets assigned to you.</p>
                    </div>
                </div>
            </header>

            <!-- Filter Tabs -->
            <div class="flex flex-wrap gap-2 mb-4">
                <button v-for="tab in tabs" :key="tab" @click="activeTab = tab" class="px-4 py-1.5 rounded-lg text-sm font-medium transition-colors" :class="activeTab === tab ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'">
                    {{ tab }}
                </button>
            </div>

            <!-- Ticket Cards -->
            <div class="space-y-3">
                <div v-for="ticket in filteredTickets" :key="ticket.id" class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 p-4 backdrop-blur-sm cursor-pointer">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-blue-600 font-mono font-semibold">{{ ticket.id }}</span>
                                <span :class="ticket.priority === 'High' ? 'bg-rose-100 text-rose-700 border-rose-200' : 'bg-amber-100 text-amber-700 border-amber-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                    {{ ticket.priority }}
                                </span>
                                <span :class="ticket.status === 'In Progress' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-emerald-100 text-emerald-700 border-emerald-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                    {{ ticket.status }}
                                </span>
                            </div>
                            <h3 class="text-sm font-semibold text-slate-900 mt-1">{{ ticket.subject }}</h3>
                            <p class="text-xs text-slate-500">Requester: {{ ticket.requester }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-slate-500">{{ ticket.date }}</p>
                            <button class="mt-1 px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium transition-colors">
                                View
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const activeTab = ref('All');
const tabs = ['All', 'Open', 'In Progress', 'Resolved'];

const tickets = ref([
    { id: 'IT-001', subject: 'Wi-Fi Problem', requester: 'Juan Dela Cruz', priority: 'High', status: 'In Progress', date: 'Aug 11, 2026' },
    { id: 'IT-004', subject: 'Printer Offline', requester: 'Maria Santos', priority: 'Normal', status: 'Open', date: 'Aug 10, 2026' },
    { id: 'IT-005', subject: 'Software Installation', requester: 'Carlos Reyes', priority: 'Normal', status: 'Resolved', date: 'Aug 9, 2026' },
]);

const filteredTickets = computed(() => {
    if (activeTab.value === 'All') return tickets.value;
    return tickets.value.filter(t => t.status === activeTab.value);
});
</script>