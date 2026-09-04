<script setup lang="ts">
// ============================================
// FILE LOCATION: resources/js/Pages/Dashboard/APPLICANTS/Offers/index.vue
// PURPOSE: List of job offers with modern UI
// ============================================

import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// ============================================
// PROPS
// ============================================
const props = defineProps<{
    offers: Array<{
        id: number;
        job_title: string;
        department: string;
        employment_type: string;
        status: string;
        start_date: string;
        salary_min: number | null;
        salary_max: number | null;
        salary_visibility: string;
        expires_at: string;
        created_at: string;
        offer_letter_url?: string;
    }>;
    stats?: {
        pending: number;
        accepted: number;
        declined: number;
        expired: number;
    };
}>();

// ============================================
// STATE
// ============================================
const filter = ref('All');
const searchQuery = ref('');
const showOfferModal = ref(false);
const selectedOffer = ref<any>(null);
const isProcessing = ref(false);

// ============================================
// FILTERS
// ============================================
const filters = ['All', 'Pending', 'Accepted', 'Declined', 'Expired'];

// ============================================
// COMPUTED
// ============================================
const filteredOffers = computed(() => {
    let offers = props.offers || [];

    // Filter by status
    if (filter.value !== 'All') {
        offers = offers.filter(offer => offer.status === filter.value);
    }

    // Search filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        offers = offers.filter(offer =>
            offer.job_title?.toLowerCase().includes(query) ||
            offer.department?.toLowerCase().includes(query)
        );
    }

    return offers;
});

// ============================================
// METRICS
// ============================================
const metrics = computed(() => {
    const total = props.offers?.length || 0;
    const pending = props.stats?.pending || props.offers?.filter((o: any) => o.status === 'Pending').length || 0;
    const accepted = props.stats?.accepted || props.offers?.filter((o: any) => o.status === 'Accepted').length || 0;
    const declined = props.stats?.declined || props.offers?.filter((o: any) => o.status === 'Declined').length || 0;
    
    return [
        { label: 'Total Offers', value: total, icon: '📨', subtext: 'All offers' },
        { label: 'Pending', value: pending, icon: '⏳', subtext: 'Awaiting response' },
        { label: 'Accepted', value: accepted, icon: '✅', subtext: 'You accepted' },
        { label: 'Declined', value: declined, icon: '❌', subtext: 'You declined' },
    ];
});

// ============================================
// HELPERS
// ============================================

function formatSalary(min: number | null, max: number | null, visibility: string): string {
    if (visibility === 'Hide') return 'Confidential';
    if (visibility === 'Show on Application') return 'Disclosed upon application';
    if (min && max) return `₱${Number(min).toLocaleString()} - ₱${Number(max).toLocaleString()}`;
    if (min) return `From ₱${Number(min).toLocaleString()}`;
    if (max) return `Up to ₱${Number(max).toLocaleString()}`;
    return 'Negotiable';
}

function getStatusColor(status: string): string {
    const colors: Record<string, string> = {
        'Pending': 'bg-amber-500/20 text-amber-400 border-amber-400/30',
        'Accepted': 'bg-emerald-500/20 text-emerald-400 border-emerald-400/30',
        'Declined': 'bg-rose-500/20 text-rose-400 border-rose-400/30',
        'Expired': 'bg-slate-500/20 text-slate-400 border-slate-400/30',
    };
    return colors[status] || 'bg-slate-500/20 text-slate-400 border-slate-400/30';
}

function getStatusIcon(status: string): string {
    const icons: Record<string, string> = {
        'Pending': '⏳',
        'Accepted': '✅',
        'Declined': '❌',
        'Expired': '⏰',
    };
    return icons[status] || '📋';
}

function getStatusBadge(status: string): string {
    const colors: Record<string, string> = {
        'Pending': 'bg-amber-50 text-amber-700 border-amber-200',
        'Accepted': 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Declined': 'bg-rose-50 text-rose-700 border-rose-200',
        'Expired': 'bg-slate-50 text-slate-500 border-slate-200',
    };
    return colors[status] || 'bg-slate-50 text-slate-500 border-slate-200';
}

function getRelativeTime(dateString: string): string {
    if (!dateString) return 'Recently';
    
    try {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now.getTime() - date.getTime();
        
        if (diffMs < 0) return 'Just now';
        
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        const diffMonths = Math.floor(diffDays / 30);
        const diffYears = Math.floor(diffDays / 365);
        
        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return diffMins + 'm ago';
        if (diffHours < 24) return diffHours + 'h ago';
        if (diffDays < 7) return diffDays + 'd ago';
        if (diffDays < 30) return Math.floor(diffDays / 7) + 'w ago';
        if (diffMonths < 12) return diffMonths + 'mo ago';
        return diffYears + 'y ago';
    } catch (e) {
        return 'Recently';
    }
}

function getDaysUntil(dateString: string): number {
    if (!dateString) return 0;
    const expireDate = new Date(dateString);
    const now = new Date();
    const diffMs = expireDate.getTime() - now.getTime();
    return Math.ceil(diffMs / (1000 * 60 * 60 * 24));
}

// ============================================
// ACTIONS
// ============================================

function viewOfferDetails(offer: any) {
    selectedOffer.value = offer;
    showOfferModal.value = true;
}

function closeOfferModal() {
    showOfferModal.value = false;
    selectedOffer.value = null;
}

function acceptOffer(offer: any) {
    if (!confirm(`Are you sure you want to accept the offer for "${offer.job_title}"?`)) return;
    
    isProcessing.value = true;
    router.post(route('applicant.offers.accept', offer.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            isProcessing.value = false;
            closeOfferModal();
            alert('Offer accepted successfully! 🎉');
        },
        onError: (errors) => {
            isProcessing.value = false;
            const errorMsg = Object.values(errors)[0] || 'Failed to accept offer.';
            alert(errorMsg);
        }
    });
}

function declineOffer(offer: any) {
    if (!confirm(`Are you sure you want to decline the offer for "${offer.job_title}"? This action cannot be undone.`)) return;
    
    isProcessing.value = true;
    router.post(route('applicant.offers.decline', offer.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            isProcessing.value = false;
            closeOfferModal();
            alert('Offer declined.');
        },
        onError: (errors) => {
            isProcessing.value = false;
            const errorMsg = Object.values(errors)[0] || 'Failed to decline offer.';
            alert(errorMsg);
        }
    });
}

function viewContract(offer: any) {
    if (offer.offer_letter_url) {
        window.open(offer.offer_letter_url, '_blank');
    } else {
        alert('Contract document not available yet.');
    }
}
</script>

<template>
    <Head title="Job Offers - Monti ERP" />

    <AuthenticatedLayout>
        <div class="h-full flex flex-col bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50 overflow-hidden -mx-4 -mt-4 px-4 pt-4">
            <div class="flex-1 text-slate-900 font-sans relative flex flex-col overflow-hidden">
                
                <!-- Subtle Background Pattern -->
                <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"></div>
                
                <!-- Professional Header -->
                <header class="mb-4 relative shrink-0">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div>
                            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-1">
                                <span class="hover:text-slate-700 cursor-pointer transition-colors">Applicant Portal</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="text-slate-800 font-semibold">Job Offers</span>
                            </nav>
                            <h1 class="text-2xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Job Offers</h1>
                            <p class="text-xs text-slate-500 mt-0.5">Review and manage your employment offers.</p>
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                            <Link 
                                :href="route('applicant.jobs.index')"
                                class="flex items-center gap-2 px-3 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
                            >
                                🔍 Browse Jobs
                            </Link>
                        </div>
                    </div>
                </header>

                <!-- KPI METRICS ROW -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3 shrink-0">
                    <div v-for="metric in metrics" :key="metric.label" 
                         class="group bg-white rounded-xl border border-slate-200/60 p-3 transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner">
                                <span class="text-base">{{ metric.icon }}</span>
                            </div>
                        </div>
                        <div class="text-xl font-bold text-slate-900">{{ metric.value }}</div>
                        <div v-if="metric.subtext" class="text-[10px] text-slate-400 mt-0.5">{{ metric.subtext }}</div>
                    </div>
                </div>

                <!-- SEARCH & FILTERS -->
                <div class="bg-white rounded-xl border border-slate-200/60 shadow-md backdrop-blur-sm p-2.5 mb-3 shrink-0">
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="flex-1 relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-2.5">🔍</span>
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Search offers by job title or department..." 
                                class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            />
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                v-for="f in filters"
                                :key="f"
                                @click="filter = f"
                                class="px-3 py-1.5 rounded-lg text-[10px] font-semibold transition-all duration-200"
                                :class="filter === f 
                                    ? 'bg-blue-600 text-white shadow-sm' 
                                    : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50'"
                            >
                                {{ f }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Offer Count -->
                <div class="flex items-center justify-between mb-2 shrink-0">
                    <p class="text-xs text-slate-500">
                        Showing <span class="font-semibold text-slate-700">{{ filteredOffers.length }}</span> 
                        offer{{ filteredOffers.length !== 1 ? 's' : '' }}
                    </p>
                    <p v-if="filter !== 'All' || searchQuery" 
                       class="text-[10px] text-blue-400 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-100">
                        Filters applied
                    </p>
                </div>

                <!-- OFFERS LIST -->
                <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden flex-1 flex flex-col min-h-0">
                    <div class="flex-1 overflow-auto p-4">
                        <!-- Offers Grid -->
                        <div v-if="filteredOffers.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            <div
                                v-for="offer in filteredOffers"
                                :key="offer.id"
                                class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group"
                            >
                                <div class="p-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow-lg transition-all duration-300 group-hover:scale-110">
                                                {{ offer.job_title?.charAt(0) || 'O' }}
                                            </div>
                                            <div>
                                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">
                                                    {{ offer.job_title || 'Position' }}
                                                </h3>
                                                <span class="text-[9px] font-mono text-slate-400">Offer #{{ offer.id }}</span>
                                            </div>
                                        </div>
                                        <span
                                            :class="[
                                                'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-semibold border shadow-sm',
                                                getStatusColor(offer.status)
                                            ]"
                                        >
                                            {{ getStatusIcon(offer.status) }} {{ offer.status }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1">
                                        <span class="text-slate-700 font-medium">{{ offer.department || 'N/A' }}</span>
                                    </p>
                                </div>

                                <div class="p-4 space-y-2.5">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-lg text-xs shadow-sm">
                                            <span class="text-slate-400">Salary</span>
                                            <p class="font-semibold text-slate-800 text-sm truncate">
                                                {{ formatSalary(offer.salary_min, offer.salary_max, offer.salary_visibility) }}
                                            </p>
                                        </div>
                                        <div class="p-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-lg text-xs shadow-sm">
                                            <span class="text-slate-400">Type</span>
                                            <p class="font-semibold text-slate-800 text-sm">{{ offer.employment_type || 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-xs">
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">📅 Start Date</span>
                                            <span class="text-slate-700">{{ offer.start_date ? new Date(offer.start_date).toLocaleDateString() : 'TBD' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-500">⏳ Expires</span>
                                            <span class="text-amber-600 font-medium">
                                                {{ offer.expires_at ? new Date(offer.expires_at).toLocaleDateString() : 'N/A' }}
                                                <span v-if="getDaysUntil(offer.expires_at) <= 7 && getDaysUntil(offer.expires_at) > 0" class="text-rose-500">
                                                    ({{ getDaysUntil(offer.expires_at) }} days left)
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <div v-if="offer.status === 'Pending'" class="flex items-center gap-1 text-[10px] text-amber-600 bg-amber-50 px-2 py-1 rounded-lg border border-amber-100">
                                        ⏳ Please respond to this offer before it expires
                                    </div>
                                </div>

                                <div class="px-4 py-2.5 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex flex-wrap items-center gap-2">
                                    <button
                                        @click="viewOfferDetails(offer)"
                                        class="flex-1 px-3 py-1.5 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                                    >
                                        👁️ View Details
                                    </button>
                                    <button
                                        v-if="offer.status === 'Pending'"
                                        @click="acceptOffer(offer)"
                                        class="flex-1 px-3 py-1.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                                        :disabled="isProcessing"
                                    >
                                        ✅ Accept
                                    </button>
                                    <button
                                        v-if="offer.status === 'Pending'"
                                        @click="declineOffer(offer)"
                                        class="px-3 py-1.5 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                                        :disabled="isProcessing"
                                    >
                                        ✕
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-else class="text-center py-12 bg-white rounded-xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-3 shadow-inner">
                                <span class="text-3xl">🎁</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mb-1">No Offers Found</h3>
                            <p class="text-xs text-slate-500 mb-4">
                                {{ searchQuery || filter !== 'All' ? 'Try adjusting your search or filters.' : 'You don\'t have any job offers at the moment.' }}
                            </p>
                            <Link
                                :href="route('applicant.jobs.index')"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
                            >
                                🔍 Browse Jobs
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-2 text-xs text-slate-400 shrink-0">
                    Showing {{ filteredOffers.length }} {{ filteredOffers.length === 1 ? 'offer' : 'offers' }}
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ OFFER DETAIL MODAL                        -->
        <!-- ============================================ -->
        <div 
            v-if="showOfferModal && selectedOffer"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
            @click.self="closeOfferModal"
        >
            <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn">
                <!-- Modal Header -->
                <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-emerald-50 to-transparent flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center text-white font-bold text-lg shadow-lg">
                                {{ selectedOffer.job_title?.charAt(0) || 'O' }}
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-900">{{ selectedOffer.job_title || 'Position' }}</h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-slate-500">{{ selectedOffer.department || 'N/A' }}</span>
                                    <span class="w-px h-3 bg-slate-300"></span>
                                    <span :class="getStatusColor(selectedOffer.status)" class="px-2 py-0.5 rounded-full text-[10px] border font-medium">
                                        {{ getStatusIcon(selectedOffer.status) }} {{ selectedOffer.status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button 
                        @click="closeOfferModal"
                        class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6 max-h-[calc(90vh-200px)]">
                    <!-- Quick Info Row -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider">Salary</span>
                            <p class="text-sm font-bold text-slate-800">{{ formatSalary(selectedOffer.salary_min, selectedOffer.salary_max, selectedOffer.salary_visibility) }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider">Employment Type</span>
                            <p class="text-sm font-bold text-slate-800">{{ selectedOffer.employment_type || 'N/A' }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider">Start Date</span>
                            <p class="text-sm font-bold text-slate-800">{{ selectedOffer.start_date ? new Date(selectedOffer.start_date).toLocaleDateString() : 'TBD' }}</p>
                        </div>
                        <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider">Expires</span>
                            <p class="text-sm font-bold text-slate-800">{{ selectedOffer.expires_at ? new Date(selectedOffer.expires_at).toLocaleDateString() : 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Expiry Warning -->
                    <div v-if="getDaysUntil(selectedOffer.expires_at) <= 7 && getDaysUntil(selectedOffer.expires_at) > 0" class="flex items-center gap-3 p-3 bg-amber-50 border border-amber-200 rounded-xl">
                        <span class="text-2xl">⚠️</span>
                        <div>
                            <p class="text-sm font-semibold text-amber-700">Offer Expiring Soon</p>
                            <p class="text-xs text-amber-600">This offer expires in {{ getDaysUntil(selectedOffer.expires_at) }} days. Please respond before it expires.</p>
                        </div>
                    </div>

                    <!-- Offer Details -->
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 mb-2 flex items-center gap-2">
                            📋 Offer Details
                        </h4>
                        <div class="text-sm text-slate-600 leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <p><strong>Position:</strong> {{ selectedOffer.job_title || 'N/A' }}</p>
                            <p><strong>Department:</strong> {{ selectedOffer.department || 'N/A' }}</p>
                            <p><strong>Employment Type:</strong> {{ selectedOffer.employment_type || 'N/A' }}</p>
                            <p><strong>Salary:</strong> {{ formatSalary(selectedOffer.salary_min, selectedOffer.salary_max, selectedOffer.salary_visibility) }}</p>
                            <p><strong>Start Date:</strong> {{ selectedOffer.start_date ? new Date(selectedOffer.start_date).toLocaleDateString() : 'TBD' }}</p>
                            <p><strong>Offer Expires:</strong> {{ selectedOffer.expires_at ? new Date(selectedOffer.expires_at).toLocaleDateString() : 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Contract -->
                    <div v-if="selectedOffer.offer_letter_url">
                        <button 
                            @click="viewContract(selectedOffer)"
                            class="w-full px-4 py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-sm font-semibold transition-all border border-blue-200"
                        >
                            📄 View Contract Document
                        </button>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
                    <button 
                        @click="closeOfferModal"
                        class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                        :disabled="isProcessing"
                    >
                        Close
                    </button>
                    <button 
                        v-if="selectedOffer.status === 'Pending'"
                        @click="declineOffer(selectedOffer)"
                        class="px-5 py-2.5 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                        :disabled="isProcessing"
                    >
                        Decline
                    </button>
                    <button 
                        v-if="selectedOffer.status === 'Pending'"
                        @click="acceptOffer(selectedOffer)"
                        class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 hover:-translate-y-0.5"
                        :disabled="isProcessing"
                    >
                        <span v-if="isProcessing" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        </span>
                        <span v-else>✅ Accept Offer</span>
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.bg-grid-slate-100 {
    background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px);
    background-size: 24px 24px;
}
.bg-clip-text {
    -webkit-background-clip: text;
    background-clip: text;
}
.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}
.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
.hover\:shadow-xl:hover {
    box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}
.hover\:-translate-y-1:hover {
    transform: translateY(-4px);
}
.hover\:-translate-y-0\.5:hover {
    transform: translateY(-2px);
}

/* Modal Animation */
.animate-modalIn {
    animation: modalIn 0.25s ease-out;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(15px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

/* Spinner Animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>