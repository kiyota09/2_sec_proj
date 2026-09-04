<!-- @/Pages/Dashboard/IT/Permissions.vue -->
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
                            <span class="text-slate-800 font-semibold">Permission Management</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Permission Management</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Manage individual system actions.</p>
                    </div>
                </div>
            </header>

            <!-- Filters -->
            <div class="flex flex-wrap gap-3 mb-4">
                <select class="px-3 py-1.5 border border-slate-200 dark:border-slate-700 rounded-lg text-sm bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                    <option>All Modules</option>
                    <option>IT</option>
                    <option>HR</option>
                    <option>Finance</option>
                </select>
                <div class="relative">
                    <Search class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                    <input type="text" placeholder="Search permission..." class="pl-9 pr-4 py-1.5 border border-slate-200 rounded-lg text-sm bg-white text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-500 w-64" />
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Module</th>
                                <th class="py-3 px-4">Permission</th>
                                <th class="py-3 px-4">Description</th>
                                <th class="py-3 px-4 text-center">Roles Using</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="perm in permissions" :key="perm.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200">
                                <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ perm.module }}</td>
                                <td class="py-3 px-4 text-sm text-blue-600 font-mono">{{ perm.permission }}</td>
                                <td class="py-3 px-4 text-sm text-slate-600">{{ perm.description }}</td>
                                <td class="py-3 px-4 text-center text-sm font-semibold text-slate-900">{{ perm.roles }}</td>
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
import { Search } from 'lucide-vue-next';

const permissions = ref([
    { id: 1, module: 'IT', permission: 'users.view', description: 'View users', roles: 4 },
    { id: 2, module: 'IT', permission: 'users.create', description: 'Create users', roles: 2 },
    { id: 3, module: 'IT', permission: 'users.edit', description: 'Edit users', roles: 2 },
    { id: 4, module: 'IT', permission: 'tickets.view', description: 'View tickets', roles: 5 },
    { id: 5, module: 'IT', permission: 'tickets.create', description: 'Create tickets', roles: 8 },
    { id: 6, module: 'IT', permission: 'tickets.assign', description: 'Assign tickets', roles: 3 },
]);
</script>