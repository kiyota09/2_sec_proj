<!-- @/Pages/Dashboard/IT/ITAssets.vue -->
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
                            <span class="text-slate-800 font-semibold">IT Assets</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">IT Assets</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Track and manage company technology equipment.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5 flex items-center gap-2">
                        <Plus class="w-4 h-4" /> Add Asset
                    </button>
                </div>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-slate-900">320</span>
                    <p class="text-xs text-slate-500 mt-0.5">Total Assets</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-emerald-600">287</span>
                    <p class="text-xs text-emerald-500 mt-0.5">Assigned</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-amber-600">21</span>
                    <p class="text-xs text-amber-500 mt-0.5">Available</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-rose-600">12</span>
                    <p class="text-xs text-rose-500 mt-0.5">Repair</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm text-center">
                    <span class="text-2xl font-bold text-slate-500">8</span>
                    <p class="text-xs text-slate-500 mt-0.5">Retired</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Asset ID</th>
                                <th class="py-3 px-4">Asset</th>
                                <th class="py-3 px-4">Employee</th>
                                <th class="py-3 px-4">Department</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Location</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="asset in assets" :key="asset.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 cursor-pointer">
                                <td class="py-3 px-4 text-sm text-blue-600 font-mono font-semibold">{{ asset.id }}</td>
                                <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ asset.name }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ asset.employee || '—' }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ asset.department || '—' }}</td>
                                <td class="py-3 px-4">
                                    <span :class="asset.status === 'Assigned' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : asset.status === 'Available' ? 'bg-amber-100 text-amber-700 border-amber-200' : 'bg-rose-100 text-rose-700 border-rose-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ asset.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ asset.location }}</td>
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

const assets = ref([
    { id: 'LAP-001', name: 'Laptop', employee: 'Juan Dela Cruz', department: 'IT', status: 'Assigned', location: 'Office' },
    { id: 'PC-002', name: 'Desktop', employee: 'Maria Santos', department: 'HR', status: 'Assigned', location: 'HR' },
    { id: 'PR-003', name: 'Printer', employee: null, department: null, status: 'Available', location: 'Storage' },
    { id: 'LAP-004', name: 'Laptop', employee: null, department: null, status: 'Repair', location: 'Service Center' },
]);
</script>