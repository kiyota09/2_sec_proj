<!-- @/Pages/Dashboard/IT/Roles.vue -->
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
                            <span class="text-slate-800 font-semibold">Role Management</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Role Management</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Create and manage access roles.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5 flex items-center gap-2">
                        <Plus class="w-4 h-4" /> Create Role
                    </button>
                </div>
            </header>

            <!-- Role Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="role in roles" :key="role.id" class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 p-5 backdrop-blur-sm">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                                <Shield class="w-5 h-5 text-blue-600" />
                            </div>
                            <div>
                                <h3 class="font-semibold text-slate-900 text-sm">{{ role.name }}</h3>
                                <p class="text-xs text-slate-500">{{ role.users }} users</p>
                            </div>
                        </div>
                        <button class="p-1.5 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-600 transition-colors">
                            ⋮
                        </button>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-slate-500">
                        <span>Modules: {{ role.modules }}</span>
                        <span>•</span>
                        <span>Permissions: {{ role.permissions }}</span>
                    </div>
                    <div class="mt-3 flex flex-wrap gap-1">
                        <span v-for="module in role.modulesList" :key="module" class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded-full text-[10px]">{{ module }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Plus, Shield } from 'lucide-vue-next';

const roles = ref([
    { id: 1, name: 'IT Manager', users: 4, modules: 3, permissions: 25, modulesList: ['IT', 'Security', 'Assets'] },
    { id: 2, name: 'IT Support', users: 8, modules: 1, permissions: 15, modulesList: ['IT'] },
    { id: 3, name: 'HR Manager', users: 3, modules: 1, permissions: 30, modulesList: ['HR'] },
    { id: 4, name: 'Finance Manager', users: 2, modules: 1, permissions: 20, modulesList: ['Finance'] },
]);
</script>