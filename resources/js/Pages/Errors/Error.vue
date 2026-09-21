<template>
    <AuthenticatedLayout>
        <div class="min-h-[70vh] flex items-center justify-center p-6">
            <div class="max-w-md w-full bg-[#0d1225] border border-[#1a2040] rounded-2xl p-8 text-center">
                <!-- Icon -->
                <div class="w-20 h-20 rounded-full" 
                     :class="[status === 403 ? 'bg-red-500/10' : 'bg-amber-500/10']"
                >
                    <div class="flex items-center justify-center h-full">
                        <Lock v-if="status === 403" class="w-8 h-8" />
                        <Search v-else-if="status === 404" class="w-8 h-8" />
                        <AlertTriangle v-else class="w-8 h-8" />
                    </div>
                </div>

                <!-- Error Code -->
                <div class="text-6xl font-bold mb-2" 
                     :class="[status === 403 ? 'text-red-400' : 'text-amber-400']"
                >
                    {{ status || 'Error' }}
                </div>
                
                <!-- Title -->
                <h1 class="text-xl font-bold text-white mb-2">{{ title }}</h1>
                
                <!-- Message -->
                <p class="text-slate-400 text-sm mb-6">{{ message }}</p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <button 
                        @click="goBack" 
                        class="px-6 py-2.5 bg-slate-700/50 hover:bg-slate-700 text-slate-300 rounded-lg text-sm font-medium transition-colors border border-slate-600/50"
                    >
                        ← Go Back
                    </button>
                    <Link 
                        :href="dashboardUrl" 
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-semibold transition-colors shadow-lg shadow-blue-600/20"
                    >
                        Go to Dashboard
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Lock, Search, AlertTriangle } from 'lucide-vue-next';

const props = defineProps({
    status: {
        type: Number,
        default: 404
    },
    title: {
        type: String,
        default: 'Page Not Found'
    },
    message: {
        type: String,
        default: 'The page you are looking for could not be found.'
    },
    dashboardUrl: {
        type: String,
        default: '/hrm/dashboards'
    }
});

const goBack = () => {
    window.history.back();
};
</script>