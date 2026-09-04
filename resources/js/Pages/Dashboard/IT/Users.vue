<!-- @/Pages/Dashboard/IT/Users.vue -->
<template>
    <AuthenticatedLayout>
        <div class="relative">
            <!-- Header -->
            <header class="mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div>
                        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                            <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span class="text-slate-800 font-semibold">User Management</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">User Management</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Manage Monti ERP user accounts.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5 flex items-center gap-2">
                            <UserPlus class="w-4 h-4" /> Create User
                        </button>
                        <button class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 flex items-center gap-2">
                            <FileText class="w-4 h-4" /> Export
                        </button>
                    </div>
                </div>
            </header>

            <!-- Search & Filters -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-md p-4 mb-6">
                <div class="flex flex-col md:flex-row md:items-center gap-3">
                    <div class="flex-1 relative">
                        <Search class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                        <input type="text" placeholder="Search by name, email, employee ID..." class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <select class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                            <option>All Statuses</option>
                            <option>Active</option>
                            <option>Inactive</option>
                            <option>Locked</option>
                        </select>
                        <select class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                            <option>All Departments</option>
                            <option>HR</option>
                            <option>IT</option>
                            <option>Finance</option>
                        </select>
                        <select class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                            <option>All Roles</option>
                            <option>IT Manager</option>
                            <option>IT Support</option>
                            <option>HR Manager</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Users Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Employee</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Department</th>
                                <th class="py-3 px-4">Role</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4">Last Login</th>
                                <th class="py-3 px-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="user in users" :key="user.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                                            <span class="text-xs font-bold text-blue-600">{{ user.avatar }}</span>
                                        </div>
                                        <div class="text-sm font-semibold text-slate-900">{{ user.name }}</div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ user.email }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ user.department }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ user.role }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span :class="user.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200'" class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm">
                                        {{ user.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-sm text-slate-500">{{ user.lastLogin }}</td>
                                <td class="py-3 px-4 text-center">
                                    <button class="p-1.5 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-600 transition-colors">
                                        ⋮
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-sm text-slate-500">Showing 1-10 of 245 users</span>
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
import { UserPlus, FileText, Search } from 'lucide-vue-next';

const users = ref([
    { id: 1, name: 'Juan Dela Cruz', email: 'juan@monti.com', department: 'IT', role: 'IT Support', status: 'Active', lastLogin: 'Today', avatar: 'JD' },
    { id: 2, name: 'Maria Santos', email: 'maria@monti.com', department: 'HR', role: 'HR Staff', status: 'Active', lastLogin: 'Yesterday', avatar: 'MS' },
    { id: 3, name: 'Carlos Reyes', email: 'carlos@monti.com', department: 'Finance', role: 'Finance Manager', status: 'Inactive', lastLogin: '3 days ago', avatar: 'CR' },
    { id: 4, name: 'Ana Cruz', email: 'ana@monti.com', department: 'IT', role: 'IT Manager', status: 'Active', lastLogin: '2 hours ago', avatar: 'AC' },
]);
</script>