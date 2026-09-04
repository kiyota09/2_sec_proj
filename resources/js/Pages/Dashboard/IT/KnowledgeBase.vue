<!-- @/Pages/Dashboard/IT/KnowledgeBase.vue -->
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
                            <span class="text-slate-800 font-semibold">Knowledge Base</span>
                        </nav>
                        <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Knowledge Base</h1>
                        <p class="text-sm text-slate-500 mt-0.5">Find and manage solutions to common IT problems.</p>
                    </div>
                    <button class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5 flex items-center gap-2">
                        <Plus class="w-4 h-4" /> Create Article
                    </button>
                </div>
            </header>

            <!-- Search -->
            <div class="relative mb-4">
                <Search class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" />
                <input type="text" placeholder='Search "Wi-Fi", "password", "printer"...' class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-sm bg-white text-slate-900 placeholder:text-slate-400 focus:ring-2 focus:ring-blue-500" />
            </div>

            <!-- Categories -->
            <div class="flex flex-wrap gap-2 mb-4">
                <button v-for="cat in categories" :key="cat" @click="activeCategory = cat" class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors" :class="activeCategory === cat ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'">
                    {{ cat }}
                </button>
            </div>

            <!-- Article Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div v-for="article in articles" :key="article.id" class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 p-4 backdrop-blur-sm cursor-pointer">
                    <h3 class="font-semibold text-slate-900 text-sm">{{ article.title }}</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-xs text-slate-500">{{ article.category }}</span>
                        <span class="text-xs text-slate-300">•</span>
                        <span class="text-xs text-slate-500">Updated {{ article.updated }}</span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Search, Plus } from 'lucide-vue-next';

const activeCategory = ref('All');
const categories = ['All', 'Accounts', 'Network', 'Hardware', 'Software', 'Email', 'Security', 'ERP'];

const articles = ref([
    { id: 1, title: 'How to connect to Monti Wi-Fi', category: 'Network', updated: 'Aug 10' },
    { id: 2, title: 'How to reset your ERP password', category: 'Accounts', updated: 'Aug 9' },
    { id: 3, title: 'How to configure company email', category: 'Email', updated: 'Aug 8' },
    { id: 4, title: 'Troubleshooting printer issues', category: 'Hardware', updated: 'Aug 7' },
]);
</script>