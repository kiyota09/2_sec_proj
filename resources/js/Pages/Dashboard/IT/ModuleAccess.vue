<!-- @/Pages/Dashboard/IT/ModuleAccess.vue -->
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
                            <span class="text-slate-800 font-semibold">Module Access</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Module Access</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Control which ERP modules are available to each role.</p>
                    </div>
                </div>
            </header>

            <!-- Matrix -->
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-4">Role</th>
                                <th v-for="module in modules" :key="module" class="text-center py-3 px-4">{{ module }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="role in roleAccess" :key="role.name" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 cursor-pointer" @click="openModuleAccess(role)">
                                <td class="py-3 px-4 text-sm font-semibold text-slate-900">{{ role.name }}</td>
                                <td v-for="module in modules" :key="module" class="text-center py-3 px-4">
                                    <Check v-if="role.modules.includes(module)" class="w-4 h-4 text-emerald-500" />
                                    <span v-else class="text-slate-300">—</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Module Access Modal -->
            <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm" @click.self="showModal = false">
                <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl">
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">{{ selectedRole?.name }} - Module Access</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Select modules for this role</p>
                        </div>
                        <button @click="showModal = false" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="p-6 space-y-3">
                        <label v-for="module in modules" :key="module" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition-colors cursor-pointer">
                            <input type="checkbox" :checked="selectedRole?.modules.includes(module)" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                            <span class="text-sm text-slate-700">{{ module }}</span>
                        </label>
                    </div>
                    <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex justify-end">
                        <button class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                            Save Changes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Check } from 'lucide-vue-next';

const modules = ['HRM', 'IT', 'Finance', 'CRM', 'SCM', 'Inventory'];
const showModal = ref(false);
const selectedRole = ref(null);

const roleAccess = ref([
    { name: 'CEO', modules: ['HRM', 'IT', 'Finance', 'CRM', 'SCM', 'Inventory'] },
    { name: 'HR Manager', modules: ['HRM'] },
    { name: 'IT Manager', modules: ['IT'] },
    { name: 'IT Support', modules: ['IT'] },
    { name: 'Finance Manager', modules: ['Finance'] },
]);

const openModuleAccess = (role) => {
    selectedRole.value = role;
    showModal.value = true;
};
</script>