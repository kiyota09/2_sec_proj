<!-- @/Pages/Dashboard/IT/EmployeeAccounts.vue -->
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
                            <span class="text-slate-800 font-semibold">Employee Accounts</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Employee Accounts</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Manage employee IT account connections.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5 flex items-center gap-2">
                        <UserPlus class="w-4 h-4" /> Create Account
                    </button>
                </div>
            </header>

            <!-- Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm">
                    <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Employees</span>
                    <div class="text-2xl font-bold text-slate-900 mt-1">350</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm">
                    <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider">With Accounts</span>
                    <div class="text-2xl font-bold text-emerald-600 mt-1">320</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm">
                    <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider">No Account</span>
                    <div class="text-2xl font-bold text-amber-600 mt-1">25</div>
                </div>
                <div class="bg-white rounded-xl border border-slate-200/60 p-4 shadow-md backdrop-blur-sm">
                    <span class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Pending</span>
                    <div class="text-2xl font-bold text-rose-600 mt-1">5</div>
                </div>
            </div>

            <!-- Search -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-md p-3 mb-4">
                <div class="flex flex-col md:flex-row md:items-center gap-3">
                    <div class="flex-1 relative">
                        <Search class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                        <input type="text" placeholder="Search employees..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Employee</th>
                                <th class="py-3 px-4">Employee ID</th>
                                <th class="py-3 px-4">Position</th>
                                <th class="py-3 px-4">Department</th>
                                <th class="py-3 px-4">Account</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="emp in employees" :key="emp.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                                            <span class="text-xs font-bold text-blue-600">{{ emp.avatar }}</span>
                                        </div>
                                        <div class="text-sm font-semibold text-slate-900">{{ emp.name }}</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-sm text-slate-600 font-mono">{{ emp.employeeId }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ emp.position }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ emp.department }}</td>
                                <td class="py-3 px-4 text-sm font-semibold" :class="emp.accountStatus === 'Created' ? 'text-emerald-600' : 'text-slate-400'">{{ emp.accountStatus }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span :class="emp.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-50 text-slate-400 border-slate-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ emp.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <button v-if="emp.accountStatus === 'Not Created'" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium transition-colors">
                                        Create
                                    </button>
                                    <button v-else class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition-colors">
                                        View
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-sm text-slate-500">Showing 1-10 of 350 employees</span>
                    <div class="flex gap-1">
                        <button class="px-3 py-1 border border-slate-200 rounded-lg text-sm hover:bg-slate-50 transition-colors disabled:opacity-50">Previous</button>
                        <button class="px-3 py-1 bg-blue-600 text-white rounded-lg text-sm">1</button>
                        <button class="px-3 py-1 border border-slate-200 rounded-lg text-sm hover:bg-slate-50 transition-colors">2</button>
                        <button class="px-3 py-1 border border-slate-200 rounded-lg text-sm hover:bg-slate-50 transition-colors">3</button>
                        <button class="px-3 py-1 border border-slate-200 rounded-lg text-sm hover:bg-slate-50 transition-colors">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { UserPlus, Search } from 'lucide-vue-next';

const employees = ref([
    { id: 1, name: 'Juan Dela Cruz', employeeId: 'EMP-001', position: 'Developer', department: 'IT', accountStatus: 'Created', status: 'Active', avatar: 'JD' },
    { id: 2, name: 'Maria Santos', employeeId: 'EMP-002', position: 'HR Assistant', department: 'HR', accountStatus: 'Not Created', status: '—', avatar: 'MS' },
    { id: 3, name: 'Carlos Reyes', employeeId: 'EMP-003', position: 'Accountant', department: 'Finance', accountStatus: 'Created', status: 'Active', avatar: 'CR' },
    { id: 4, name: 'Ana Cruz', employeeId: 'EMP-004', position: 'Manager', department: 'IT', accountStatus: 'Pending', status: 'Pending', avatar: 'AC' },
]);
</script>