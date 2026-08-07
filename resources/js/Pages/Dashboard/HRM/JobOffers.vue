<template>
    <AuthenticatedLayout>
        <div
            class="flex min-h-screen bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50"
        >
            <Hrsidebar />

            <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative">
                <!-- Subtle Background Pattern -->
                <div
                    class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"
                ></div>

                <!-- Professional Header -->
                <header class="mb-8 relative">
                    <div
                        class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6"
                    >
                        <div>
                            <nav
                                class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3"
                            >
                                <span
                                    class="hover:text-slate-700 cursor-pointer transition-colors"
                                    >Dashboard</span
                                >
                                <svg
                                    class="w-3 h-3"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                                <span class="text-slate-800 font-semibold"
                                    >Recruitment</span
                                >
                            </nav>
                            <h1
                                class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent"
                            >
                                Job Offers
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Manage employment offers sent to successful
                                candidates. Standardize terms and track
                                acceptance.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                @click="openModal('create')"
                                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
                            >
                                <span>📄</span> Create Offer
                            </button>
                        </div>
                    </div>
                </header>

                <!-- KPI METRICS ROW - Floating Cards -->
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8"
                >
                    <div
                        v-for="metric in metrics"
                        :key="metric.label"
                        class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <span
                                class="text-xs font-semibold text-slate-500 uppercase tracking-wider"
                                >{{ metric.label }}</span
                            >
                            <div
                                class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner"
                            >
                                <span class="text-xl">{{ metric.icon }}</span>
                            </div>
                        </div>
                        <div class="text-2xl font-bold text-slate-900">
                            {{ metric.value }}
                        </div>
                        <div
                            v-if="metric.subtext"
                            class="text-xs text-slate-400 mt-1"
                        >
                            {{ metric.subtext }}
                        </div>
                    </div>
                </div>

                <!-- OFFER CARDS GRID -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8"
                >
                    <div
                        v-for="offer in filteredOffers"
                        :key="offer.id"
                        class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group"
                    >
                        <div
                            class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent"
                        >
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg transition-all duration-300 group-hover:scale-110',
                                            getStatusColor(offer.status),
                                        ]"
                                    >
                                        {{ offer.candidate_avatar }}
                                    </div>
                                    <div>
                                        <h3
                                            class="text-sm font-bold text-slate-900"
                                        >
                                            {{ offer.candidate_name }}
                                        </h3>
                                        <span class="text-[10px] text-slate-500"
                                            >{{ offer.position }} ·
                                            {{ offer.department }}</span
                                        >
                                    </div>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                                        getStatusBadge(offer.status),
                                    ]"
                                    >{{ offer.status }}</span
                                >
                            </div>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="grid grid-cols-2 gap-3">
                                <div
                                    class="p-3 bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-100 rounded-xl text-center shadow-sm"
                                >
                                    <span
                                        class="text-[9px] text-emerald-500 uppercase block font-semibold"
                                        >Salary</span
                                    >
                                    <span
                                        class="text-sm font-bold text-emerald-700"
                                        >{{ offer.salary }}</span
                                    >
                                </div>
                                <div
                                    class="p-3 bg-gradient-to-br from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl text-center shadow-sm"
                                >
                                    <span
                                        class="text-[9px] text-blue-500 uppercase block font-semibold"
                                        >Start Date</span
                                    >
                                    <span
                                        class="text-sm font-bold text-blue-700"
                                        >{{ offer.start_date }}</span
                                    >
                                </div>
                            </div>
                            <div
                                class="space-y-2 text-xs pt-2 border-t border-slate-100"
                            >
                                <div class="flex justify-between">
                                    <span class="text-slate-500"
                                        >Employment Type</span
                                    ><span
                                        class="font-semibold text-slate-800"
                                        >{{ offer.employment_type }}</span
                                    >
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Probation</span
                                    ><span
                                        class="font-semibold text-slate-800"
                                        >{{ offer.probation_period }}</span
                                    >
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500"
                                        >Reports To</span
                                    ><span
                                        class="font-semibold text-slate-800"
                                        >{{ offer.reporting_manager }}</span
                                    >
                                </div>
                            </div>
                            <div
                                v-if="offer.benefits"
                                class="flex flex-wrap gap-1"
                            >
                                <span
                                    v-for="benefit in offer.benefits
                                        .split(',')
                                        .slice(0, 3)"
                                    :key="benefit.trim()"
                                    class="px-2 py-0.5 bg-purple-50 text-purple-700 border border-purple-100 rounded-lg text-[9px] font-medium shadow-sm"
                                    >{{ benefit.trim() }}</span
                                >
                            </div>
                        </div>

                        <div
                            class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2"
                        >
                            <button
                                @click="openModal('edit', offer)"
                                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                            >
                                ✏️ Edit
                            </button>
                            <button
                                v-if="offer.status === 'Draft'"
                                @click="sendOffer(offer.id)"
                                class="flex-1 px-3 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 text-center"
                            >
                                📤 Send
                            </button>
                            <button
                                v-if="offer.status === 'Sent'"
                                @click="acceptOffer(offer.id)"
                                class="flex-1 px-3 py-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                            >
                                ✓ Accept
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="filteredOffers.length === 0"
                        class="col-span-full"
                    >
                        <div
                            class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm"
                        >
                            <div
                                class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner"
                            >
                                <span class="text-4xl">📄</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                No Offers Found
                            </h3>
                            <p class="text-sm text-slate-500 mb-6">
                                Create your first job offer for successful
                                candidates.
                            </p>
                            <button
                                @click="openModal('create')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
                            >
                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 4v16m8-8H4"
                                    />
                                </svg>
                                Create Offer
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TABLE VIEW -->
                <div
                    class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden"
                >
                    <div
                        class="p-4 border-b border-slate-100 flex items-center gap-3"
                    >
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3"
                                >🔍</span
                            >
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search offers..."
                                class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            />
                        </div>
                        <select
                            v-model="filterStatus"
                            class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                        >
                            <option value="">All Statuses</option>
                            <option>Draft</option>
                            <option>Sent</option>
                            <option>Viewed</option>
                            <option>Accepted</option>
                            <option>Declined</option>
                        </select>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500"
                                >
                                    <th class="py-3 px-5">Candidate</th>
                                    <th class="py-3 px-5">Position</th>
                                    <th class="py-3 px-5">Salary</th>
                                    <th class="py-3 px-5">Start Date</th>
                                    <th class="py-3 px-5 text-center">
                                        Status
                                    </th>
                                    <th class="py-3 px-5 text-right">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="offer in filteredOffers"
                                    :key="offer.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                                >
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                :class="[
                                                    'w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-md',
                                                    getStatusColor(
                                                        offer.status,
                                                    ),
                                                ]"
                                            >
                                                {{ offer.candidate_avatar }}
                                            </div>
                                            <div
                                                class="text-xs font-bold text-slate-900"
                                            >
                                                {{ offer.candidate_name }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs text-slate-700">{{
                                            offer.position
                                        }}</span>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span
                                            class="text-xs font-mono font-bold text-slate-800"
                                            >{{ offer.salary }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs text-slate-700">{{
                                            offer.start_date
                                        }}</span>
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            :class="[
                                                'inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                                                getStatusBadge(offer.status),
                                            ]"
                                            >{{ offer.status }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="flex justify-end gap-1">
                                            <button
                                                @click="
                                                    openModal('edit', offer)
                                                "
                                                class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all"
                                            >
                                                ✏️
                                            </button>
                                            <button
                                                v-if="offer.status === 'Draft'"
                                                @click="sendOffer(offer.id)"
                                                class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all"
                                            >
                                                📤
                                            </button>
                                            <button
                                                v-if="offer.status === 'Sent'"
                                                @click="acceptOffer(offer.id)"
                                                class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all"
                                            >
                                                ✓
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- REPORTS -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                    <button
                        v-for="r in reports"
                        :key="r.name"
                        @click="generateReport(r.name)"
                        class="p-5 bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm text-left group"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner group-hover:from-blue-100 group-hover:to-blue-200 transition-all"
                            >
                                <span class="text-xl">{{ r.icon }}</span>
                            </div>
                            <svg
                                class="w-4 h-4 text-slate-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5l7 7-7 7"
                                />
                            </svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-900">
                            {{ r.name }}
                        </h4>
                        <p class="text-xs text-slate-500 mt-1">{{ r.desc }}</p>
                    </button>
                </div>

                <!-- MODAL -->
                <div
                    v-if="activeModal"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                >
                    <div
                        class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl overflow-hidden shadow-2xl"
                    >
                        <div
                            class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent"
                        >
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">
                                    {{
                                        activeModal === "create"
                                            ? "Create Job Offer"
                                            : "Edit Offer"
                                    }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Define employment terms, compensation, and
                                    benefits package.
                                </p>
                            </div>
                            <button
                                @click="closeModal"
                                class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform"
                            >
                                <svg
                                    class="w-4 h-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"
                                    />
                                </svg>
                            </button>
                        </div>

                        <div class="p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Candidate Name</label
                                    ><input
                                        v-model="form.candidate_name"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Position</label
                                    ><input
                                        v-model="form.position"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Department</label
                                    ><input
                                        v-model="form.department"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Employment Type</label
                                    ><select
                                        v-model="form.employment_type"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                                    >
                                        <option>Regular</option>
                                        <option>Probationary</option>
                                        <option>Contractual</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Salary</label
                                    ><input
                                        v-model="form.salary"
                                        type="text"
                                        placeholder="$XX,XXX"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Start Date</label
                                    ><input
                                        v-model="form.start_date"
                                        type="date"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Probation Period</label
                                    ><input
                                        v-model="form.probation_period"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Reporting Manager</label
                                    ><input
                                        v-model="form.reporting_manager"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-slate-600 mb-1.5"
                                    >Benefits</label
                                ><input
                                    v-model="form.benefits"
                                    type="text"
                                    placeholder="e.g., Health Insurance, 401k, PTO"
                                    class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                />
                            </div>
                        </div>

                        <div
                            class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3"
                        >
                            <button
                                @click="closeModal"
                                class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                            >
                                Cancel
                            </button>
                            <button
                                @click="submitForm"
                                class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5"
                            >
                                Save Offer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const activeModal = ref(null);
const searchQuery = ref("");
const filterStatus = ref("");

const offers = ref([
    {
        id: 1,
        candidate_name: "John Smith",
        candidate_avatar: "JS",
        position: "Senior Software Engineer",
        department: "Engineering",
        employment_type: "Regular",
        salary: "$95,000",
        start_date: "2026-08-01",
        probation_period: "6 Months",
        reporting_manager: "Sarah Connor",
        benefits: "Health Insurance, 401k, PTO, Stock Options",
        status: "Sent",
        sent_date: "2026-07-10",
    },
    {
        id: 2,
        candidate_name: "Maria Garcia",
        candidate_avatar: "MG",
        position: "Product Manager",
        department: "Engineering",
        employment_type: "Regular",
        salary: "$110,000",
        start_date: "2026-08-15",
        probation_period: "6 Months",
        reporting_manager: "Mark Rivera",
        benefits: "Health Insurance, 401k, PTO",
        status: "Draft",
        sent_date: null,
    },
    {
        id: 3,
        candidate_name: "Alex Chen",
        candidate_avatar: "AC",
        position: "QA Engineer",
        department: "Engineering",
        employment_type: "Regular",
        salary: "$75,000",
        start_date: "2026-07-20",
        probation_period: "3 Months",
        reporting_manager: "Alan Turing",
        benefits: "Health Insurance, PTO",
        status: "Accepted",
        sent_date: "2026-07-05",
    },
    {
        id: 4,
        candidate_name: "Sarah Wilson",
        candidate_avatar: "SW",
        position: "Sales Manager",
        department: "Sales",
        employment_type: "Regular",
        salary: "$100,000",
        start_date: "2026-09-01",
        probation_period: "6 Months",
        reporting_manager: "Vikram Patel",
        benefits: "Health Insurance, 401k, PTO, Commission",
        status: "Declined",
        sent_date: "2026-07-08",
    },
]);

const form = ref({
    id: null,
    candidate_name: "",
    position: "",
    department: "",
    employment_type: "Regular",
    salary: "",
    start_date: "",
    probation_period: "6 Months",
    reporting_manager: "",
    benefits: "",
});

const metrics = computed(() => {
    const sent = offers.value.filter((o) => o.status === "Sent").length;
    const accepted = offers.value.filter((o) => o.status === "Accepted").length;
    const declined = offers.value.filter((o) => o.status === "Declined").length;
    const total = offers.value.length;
    const acceptanceTotal = accepted + declined;
    return [
        {
            label: "Total Offers",
            value: total,
            icon: "📄",
            subtext: "All offers",
        },
        {
            label: "Acceptance Rate",
            value: acceptanceTotal
                ? Math.round((accepted / acceptanceTotal) * 100) + "%"
                : "N/A",
            icon: "✅",
            subtext: "Success rate",
        },
        {
            label: "Avg Salary",
            value: "$95,000",
            icon: "💰",
            subtext: "Average offered",
        },
        {
            label: "Pending",
            value: sent,
            icon: "⏳",
            subtext: "Awaiting response",
        },
    ];
});

const reports = [
    { name: "Offer Acceptance Rate", icon: "📊", desc: "Success metrics" },
    { name: "Declined Offers", icon: "❌", desc: "Rejection analysis" },
    { name: "Average Salary Offered", icon: "💵", desc: "Compensation trends" },
];

const filteredOffers = computed(() => {
    return offers.value.filter((o) => {
        const matchesSearch =
            !searchQuery.value ||
            o.candidate_name
                .toLowerCase()
                .includes(searchQuery.value.toLowerCase());
        const matchesStatus =
            !filterStatus.value || o.status === filterStatus.value;
        return matchesSearch && matchesStatus;
    });
});

const getStatusColor = (s) =>
    ({
        Draft: "bg-gradient-to-br from-slate-400 to-slate-500",
        Sent: "bg-gradient-to-br from-blue-500 to-blue-600",
        Viewed: "bg-gradient-to-br from-indigo-500 to-indigo-600",
        Accepted: "bg-gradient-to-br from-emerald-500 to-emerald-600",
        Declined: "bg-gradient-to-br from-rose-400 to-rose-500",
        Expired: "bg-gradient-to-br from-amber-400 to-amber-500",
    })[s] || "bg-gradient-to-br from-slate-400 to-slate-500";
const getStatusBadge = (s) =>
    ({
        Draft: "bg-slate-50 text-slate-700 border-slate-200",
        Sent: "bg-blue-50 text-blue-700 border-blue-200",
        Viewed: "bg-indigo-50 text-indigo-700 border-indigo-200",
        Accepted: "bg-emerald-50 text-emerald-700 border-emerald-200",
        Declined: "bg-rose-50 text-rose-700 border-rose-200",
        Expired: "bg-amber-50 text-amber-700 border-amber-200",
    })[s] || "";

const openModal = (type, data = null) => {
    activeModal.value = type;
    if (type === "edit" && data) form.value = { ...data };
    else
        form.value = {
            id: null,
            candidate_name: "",
            position: "",
            department: "",
            employment_type: "Regular",
            salary: "",
            start_date: "",
            probation_period: "6 Months",
            reporting_manager: "",
            benefits: "",
        };
};
const closeModal = () => {
    activeModal.value = null;
};
const submitForm = () => {
    if (activeModal.value === "create") {
        offers.value.push({
            ...form.value,
            id: offers.value.length + 1,
            candidate_avatar: form.value.candidate_name
                .split(" ")
                .map((n) => n[0])
                .join("")
                .toUpperCase(),
            status: "Draft",
            sent_date: null,
        });
    } else {
        const idx = offers.value.findIndex((o) => o.id === form.value.id);
        if (idx !== -1)
            offers.value[idx] = { ...offers.value[idx], ...form.value };
    }
    closeModal();
};
const sendOffer = (id) => {
    const o = offers.value.find((o) => o.id === id);
    if (o) {
        o.status = "Sent";
        o.sent_date = new Date().toISOString().split("T")[0];
    }
};
const acceptOffer = (id) => {
    const o = offers.value.find((o) => o.id === id);
    if (o) o.status = "Accepted";
};
const generateReport = (name) => {
    alert("Generating " + name + " report...");
};
</script>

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
</style>
