<template>
    <AuthenticatedLayout>
        <div class="flex min-h-screen bg-[#F6F3ED]">
            <div class="flex-1 p-8 text-[#1C2126] font-body min-w-0 relative">
                <!-- Subtle Background Pattern -->
                <div class="absolute inset-0 weave-faint pointer-events-none"></div>

                <!-- Professional Header -->
                <header class="mb-8 relative">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div>
                            <nav class="flex items-center gap-2 text-xs font-medium text-[#7A7568] mb-3">
                                <span class="hover:text-[#1C2126] cursor-pointer transition-colors">Dashboard</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                <span class="text-[#1C2126] font-semibold">Recruitment</span>
                            </nav>
                            <h1 class="font-display text-4xl font-bold tracking-tight text-[#1C2126]">
                                Applications
                                <span class="block w-12 h-[3px] mt-2 rounded-full bg-[#C89A3D]"></span>
                            </h1>
                            <p class="text-sm text-[#7A7568] mt-1.5">
                                Manage all candidates who apply for open job vacancies. Track progress and build your talent database.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button 
                                @click="openModal('create')"
                                class="flex items-center gap-2 px-4 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Add Application
                            </button>
                            <button 
                                @click="exportCSV"
                                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#FAF8F2] text-[#4B4739] rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                </svg>
                                Export CSV
                            </button>
                        </div>
                    </div>
                </header>

                <!-- KPI METRICS ROW -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    <div 
                        v-for="metric in metricsData" 
                        :key="metric.label"
                        class="relative bg-white rounded-xl border border-[#E7E2D3] pl-4 pr-3 py-3 shadow-sm hover:shadow-md transition-all duration-300"
                    >
                        <span
                            class="absolute left-0 top-0 bottom-0 w-1"
                            :class="{
                                'bg-[#14304D]': metric.tone === 'navy',
                                'bg-[#C89A3D]': metric.tone === 'gold',
                                'bg-[#2F6B45]': metric.tone === 'success',
                                'bg-[#8A6116]': metric.tone === 'warning',
                            }"
                        ></span>
                        <div class="text-[10px] font-semibold text-[#8A8478] uppercase tracking-wider">{{ metric.label }}</div>
                        <div class="font-display text-2xl font-bold text-[#1C2126] mt-1">{{ metric.value }}</div>
                        <div class="text-[10px] text-[#A8A296] mt-0.5">{{ metric.subtext }}</div>
                    </div>
                </div>

                <!-- HIRING FUNNEL -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-6 mb-8">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-display text-sm font-bold text-[#1C2126]">📊 Hiring Funnel</h3>
                        <span class="text-xs text-[#A8A296] bg-[#FAF8F2] px-3 py-1.5 rounded-lg border border-[#EFEBE0]">
                            Total: {{ applications ? applications.length : 0 }} applicants
                        </span>
                    </div>
                    <div class="grid grid-cols-7 gap-2">
                        <div 
                            v-for="stage in funnelStages" 
                            :key="stage.name" 
                            class="text-center group cursor-pointer"
                        >
                            <div 
                                :class="[
                                    'rounded-xl p-3 transition-all duration-200 group-hover:shadow-lg group-hover:-translate-y-0.5',
                                    stage.color
                                ]"
                            >
                                <div class="font-display text-lg font-bold">{{ stage.count }}</div>
                                <div class="text-[9px] font-semibold uppercase mt-1">{{ stage.name }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEARCH & FILTERS -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-2.5 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="flex-1 relative">
                            <svg class="absolute inset-y-0 left-2.5 my-auto w-4 h-4 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                            <input 
                                v-model="searchQuery"
                                type="text" 
                                placeholder="Search applicants..." 
                                class="w-full pl-8 pr-3 py-1.5 bg-white border border-[#E7E2D3] rounded-lg text-xs focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200"
                            />
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-2">
                            <select v-model="filterStatus" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="">All Statuses</option>
                                <option v-for="status in statusOptions" :key="status" :value="status">{{ status }}</option>
                            </select>
                            <select v-model="filterPosition" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="">All Positions</option>
                                <option v-for="pos in positionOptions" :key="pos" :value="pos">{{ pos }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- APPLICATION CARDS GRID -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden">
                    <div class="p-6">
                        <div v-if="applications && applications.length > 0" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                            <div
                                v-for="app in filteredApplications"
                                :key="app.id"
                                class="bg-white rounded-xl border border-[#E7E2D3] hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 overflow-hidden group"
                            >
                                <div class="p-4 border-b border-[#EFEBE0] bg-gradient-to-r from-[#FAF8F2]/50 to-transparent">
                                    <div class="flex items-start justify-between mb-2">
                                        <div class="flex items-center gap-3">
                                            <div
                                                :class="[
                                                    'swatch-avatar w-10 h-10 flex items-center justify-center text-white font-bold text-sm shadow-sm transition-all duration-300 group-hover:scale-105',
                                                    getStatusColor(app.status)
                                                ]"
                                            >
                                                {{ getInitials(app.first_name, app.last_name) }}
                                            </div>
                                            <div>
                                                <h3 class="font-display text-sm font-bold text-[#1C2126]">{{ app.first_name }} {{ app.last_name }}</h3>
                                                <span class="text-[9px] font-mono text-[#A8A296]">#{{ app.id }}</span>
                                            </div>
                                        </div>
                                        <span
                                            :class="[
                                                'tag-dash inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold border',
                                                getStatusColor(app.status)
                                            ]"
                                        >
                                            {{ app.status || 'Submitted' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-[#7A7568]">
                                        Applied for: <strong class="text-[#1C2126]">{{ app.job_posting?.title || 'N/A' }}</strong>
                                    </p>
                                </div>

                                <div class="p-4 space-y-2.5">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-2 bg-[#FAF8F2] border border-[#EFEBE0] rounded-lg text-xs">
                                            <span class="text-[#A8A296]">Email</span>
                                            <p class="font-semibold text-[#3A362C] text-sm truncate">{{ app.email || 'N/A' }}</p>
                                        </div>
                                        <div class="p-2 bg-[#FAF8F2] border border-[#EFEBE0] rounded-lg text-xs">
                                            <span class="text-[#A8A296]">Phone</span>
                                            <p class="font-semibold text-[#3A362C] text-sm">{{ app.phone || 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-xs">
                                        <div class="flex justify-between">
                                            <span class="text-[#A8A296]">Applied</span>
                                            <span class="text-[#4B4739]">{{ getRelativeTime(app.application_date || app.created_at) }}</span>
                                        </div>
                                        <div v-if="app.notes" class="flex justify-between">
                                            <span class="text-[#A8A296]">Notes</span>
                                            <span class="text-[#4B4739] truncate max-w-[120px]">{{ app.notes }}</span>
                                        </div>
                                    </div>
                                    <div v-if="app.cover_letter" class="flex items-center gap-1">
                                        <span class="text-[#A8A296] text-[10px]">📄</span>
                                        <span class="text-[#A8A296] text-[10px] truncate">Cover letter attached</span>
                                    </div>
                                </div>

                                <!-- ACTION BUTTONS -->
                                <div class="px-4 py-2.5 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center gap-2">
                                    <button
                                        @click="viewApplicantProfile(app.id)"
                                        class="flex-1 px-3 py-1.5 bg-white border border-[#E7E2D3] hover:border-[#14304D]/30 hover:bg-[#EAF1F8] text-[#4B4739] hover:text-[#14304D] rounded-lg text-[10px] font-semibold transition-all duration-200 text-center"
                                        :disabled="isLoading"
                                    >
                                        <span v-if="isLoading && loadingId === app.id" class="inline-flex items-center gap-1">
                                            <svg class="animate-spin h-3 w-3" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Loading...
                                        </span>
                                        <span v-else>👁️ View</span>
                                    </button>

                                    <div v-if="app.status === 'Rejected' && app.rejection" class="flex-1 text-center">
                                        <span class="text-xs text-[#9C3B2E] font-medium">Rejected</span>
                                    </div>
                                    <div v-else-if="app.status === 'Shortlisted'" class="flex-1 text-center">
                                        <span class="text-xs text-[#C89A3D] font-medium">⭐ Shortlisted</span>
                                    </div>
                                    <div v-else-if="app.status === 'Screening'" class="flex-1 text-center">
                                        <span class="text-xs text-[#1F4E79] font-medium">🔍 Screening</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-else class="text-center py-16 bg-white rounded-xl border border-[#E7E2D3]">
                            <div class="w-20 h-20 rounded-2xl bg-[#FAF8F2] border border-[#EFEBE0] flex items-center justify-center mx-auto mb-4">
                                <svg class="w-10 h-10 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </div>
                            <h3 class="font-display text-lg font-bold text-[#1C2126] mb-2">No Applications Found</h3>
                            <p class="text-sm text-[#7A7568] mb-6">Start adding applicants to build your talent pipeline.</p>
                            <button
                                @click="openModal('create')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Add Application
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-4 text-xs text-[#A8A296]">
                    Showing {{ filteredApplications ? filteredApplications.length : 0 }} {{ filteredApplications && filteredApplications.length === 1 ? 'application' : 'applications' }}
                </div>

                <!-- ============================================ -->
                <!-- ✅ CONFIRMATION MODAL                          -->
                <!-- ============================================ -->
                <div v-if="showConfirmationModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm" @click.self="closeConfirmationModal">
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-md max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                        <div class="p-6 border-b border-[#EFEBE0] bg-gradient-to-r from-[#EAF4EE] to-transparent flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#EAF4EE] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-[#2F6B45]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-display text-lg font-bold text-[#1C2126]">{{ confirmationModalTitle }}</h3>
                                    <p class="text-xs text-[#7A7568] mt-0.5">{{ confirmationModalMessage }}</p>
                                </div>
                            </div>
                            <button @click="closeConfirmationModal" class="p-2 hover:bg-[#F1EEE4] rounded-xl text-[#A8A296] hover:text-[#1C2126] transition-all duration-200 hover:rotate-90 transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <div class="flex-1 overflow-y-auto p-6 space-y-4">
                            <p class="text-sm text-[#4B4739]">{{ confirmationModalDetail }}</p>
                        </div>
                        <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                            <button @click="closeConfirmationModal" class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200">Cancel</button>
                            <button @click="confirmAction" class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">Confirm</button>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- ✅ REJECTION MODAL                           -->
                <!-- ============================================ -->
                <div v-if="showRejectModal" class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm" @click.self="closeRejectModal">
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-md max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                        <div class="p-6 border-b border-[#EFEBE0] bg-gradient-to-r from-[#FBEAE8] to-transparent flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-[#F0CAC4] flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-[#9C3B2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-display text-lg font-bold text-[#9C3B2E]">Reject Application</h3>
                                    <p class="text-xs text-[#7A7568] mt-0.5">Provide feedback for the applicant</p>
                                </div>
                            </div>
                            <button @click="closeRejectModal" class="p-2 hover:bg-[#F1EEE4] rounded-xl text-[#A8A296] hover:text-[#1C2126] transition-all duration-200 hover:rotate-90 transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="flex-1 overflow-y-auto p-6 space-y-4">
                            <div class="flex items-center gap-3 p-3 bg-[#FAF8F2] rounded-xl border border-[#EFEBE0]">
                                <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#14304D] to-[#1C4066] flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm">
                                    {{ getInitials(rejectApplicantData?.first_name, rejectApplicantData?.last_name) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#1C2126]">{{ rejectApplicantData?.first_name }} {{ rejectApplicantData?.last_name }}</p>
                                    <p class="text-xs text-[#7A7568]">{{ rejectApplicantData?.job_posting?.title || 'Position not specified' }}</p>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Reason for Rejection <span class="text-[#9C3B2E]">*</span></label>
                                <select v-model="rejectForm.reason" class="form-input" :class="{ 'border-[#9C3B2E] ring-2 ring-[#F0CAC4]': rejectErrors.reason }">
                                    <option value="">Select a reason...</option>
                                    <option value="Not qualified">Not qualified for the position</option>
                                    <option value="Position filled">Position has been filled</option>
                                    <option value="Budget constraints">Budget constraints</option>
                                    <option value="Better candidate found">Better candidate found</option>
                                    <option value="Incomplete application">Incomplete application</option>
                                    <option value="Withdrawn by applicant">Withdrawn by applicant</option>
                                    <option value="Other">Other</option>
                                </select>
                                <p v-if="rejectErrors.reason" class="text-[10px] text-[#9C3B2E] mt-1">{{ rejectErrors.reason }}</p>
                            </div>

                            <div>
                                <label class="form-label">Feedback <span class="text-[#A8A296] font-normal">(Optional)</span></label>
                                <textarea v-model="rejectForm.feedback" rows="4" class="form-input resize-none" placeholder="Provide detailed feedback to help the applicant improve..."></textarea>
                            </div>
                        </div>

                        <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                            <button @click="closeRejectModal" class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200">Cancel</button>
                            <button @click="submitRejection" :disabled="rejectSubmitting" class="px-5 py-2.5 bg-[#9C3B2E] hover:bg-[#7A2E22] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5 disabled:opacity-50">
                                <span v-if="rejectSubmitting" class="flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Submitting...
                                </span>
                                <span v-else>Reject Application</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- ✅ VIEW MODAL - WIDE                          -->
                <!-- ============================================ -->
                <div v-if="showViewModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm" @click.self="closeViewModal">
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-7xl max-h-[95vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                        <!-- Modal Header -->
                        <div class="p-6 border-b border-[#EFEBE0] bg-gradient-to-r from-[#14304D] to-[#1C4066] flex items-start justify-between shrink-0">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <img
                                        v-if="viewData?.personal?.profile_photo_path"
                                        :src="viewData.personal.profile_photo_path"
                                        :alt="viewData?.personal?.first_name"
                                        class="swatch-avatar w-16 h-16 object-cover ring-4 ring-white/20 border border-white/30"
                                        @error="$event.target.src = ''"
                                    />
                                    <div
                                        v-else
                                        class="swatch-avatar w-16 h-16 bg-white/10 border border-white/30 flex items-center justify-center text-white font-display text-2xl font-bold"
                                    >
                                        {{ getViewInitials() }}
                                    </div>
                                    <span class="absolute -bottom-1 -right-1 px-2 py-0.5 bg-[#C89A3D] text-[#1C2126] text-[10px] font-semibold rounded-full">
                                        #{{ viewData?.application?.id }}
                                    </span>
                                </div>
                                <div class="text-white">
                                    <h2 class="font-display text-2xl font-bold">{{ getViewFullName() }}</h2>
                                    <p class="text-[#B9C8DB] text-sm">{{ viewData?.personal?.email || 'No email' }}</p>
                                    <div class="flex flex-wrap items-center gap-3 mt-1">
                                        <span 
                                            :class="[
                                                'inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold border',
                                                getStatusColor(viewData?.application?.status)
                                            ]"
                                        >
                                            {{ getStatusIcon(viewData?.application?.status) }} {{ viewData?.application?.status || 'Submitted' }}
                                        </span>
                                        <span class="text-xs text-[#B9C8DB]">
                                            Applied: {{ formatDate(viewData?.application?.application_date) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button @click="closeViewModal" class="p-2 hover:bg-white/10 rounded-xl text-[#B9C8DB] hover:text-white transition-all duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Body -->
                        <div class="flex-1 overflow-y-auto p-6">
                            <div v-if="isLoadingProfile" class="flex items-center justify-center py-12">
                                <svg class="animate-spin h-8 w-8 text-[#14304D]" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="ml-3 text-sm text-[#4B4739]">Loading applicant profile...</span>
                            </div>

                            <div v-else>
                                <!-- Quick Info Cards -->
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
                                    <div class="p-3 bg-[#FAF8F2] rounded-lg border border-[#EFEBE0]">
                                        <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Position</span>
                                        <p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.job_posting?.title || 'N/A' }}</p>
                                    </div>
                                    <div class="p-3 bg-[#FAF8F2] rounded-lg border border-[#EFEBE0]">
                                        <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Department</span>
                                        <p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.job_posting?.department || 'N/A' }}</p>
                                    </div>
                                    <div class="p-3 bg-[#FAF8F2] rounded-lg border border-[#EFEBE0]">
                                        <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Employment Type</span>
                                        <p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.job_posting?.employment_type || 'N/A' }}</p>
                                    </div>
                                    <div class="p-3 bg-[#FAF8F2] rounded-lg border border-[#EFEBE0]">
                                        <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Salary</span>
                                        <p class="text-sm font-semibold text-[#1C2126]">{{ formatSalary(viewData?.job_posting?.salary_min, viewData?.job_posting?.salary_max, viewData?.job_posting?.salary_visibility) }}</p>
                                    </div>
                                </div>

                                <!-- Tabs -->
                                <div class="flex flex-wrap gap-1 mb-4 bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-1">
                                    <button
                                        v-for="tab in viewTabs"
                                        :key="tab.id"
                                        @click="viewActiveTab = tab.id"
                                        class="px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-200"
                                        :class="viewActiveTab === tab.id 
                                            ? 'bg-[#14304D] text-white shadow-sm' 
                                            : 'text-[#6B6559] hover:bg-white'"
                                    >
                                        {{ tab.label }}
                                    </button>
                                </div>

                                <!-- Tab Content -->
                                <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-4">
                                    <!-- Personal Information -->
                                    <div v-if="viewActiveTab === 'personal'">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">First Name</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.first_name || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Middle Name</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.middle_name || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Last Name</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.last_name || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Suffix</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.suffix || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Email</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.email || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Phone</span><p class="text-sm font-semibold text-[#1C2126]">{{ formatPhone(viewData?.personal?.phone) }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Date of Birth</span><p class="text-sm font-semibold text-[#1C2126]">{{ formatDate(viewData?.personal?.birth_date) }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Place of Birth</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.place_of_birth || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Gender</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.gender || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Civil Status</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.civil_status || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Citizenship</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.citizenship || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Religion</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.religion || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Weight (kg)</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.weight || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Height (cm)</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.personal?.height || 'N/A' }}</p></div>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div v-if="viewActiveTab === 'address'">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Street</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.address?.street || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Barangay</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.address?.barangay || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">City</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.address?.city || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Province</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.address?.province || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">ZIP Code</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.address?.zip_code || 'N/A' }}</p></div>
                                        </div>
                                    </div>

                                    <!-- Education -->
                                    <div v-if="viewActiveTab === 'education'">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Highest Education</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.highest_education || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">School / University</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.school || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Course / Program</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.course || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Graduation Year</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.graduation_year || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Elementary School</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.elementary_school || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Elementary Year</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.elementary_year || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">High School</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.high_school || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">High School Year</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.high_year || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">College</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.college || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">College Year</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.college_year || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Vocational</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.vocational || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Vocational Year</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.vocational_year || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Special Skills</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.education?.special_skills || 'N/A' }}</p></div>
                                        </div>
                                    </div>

                                    <!-- Work Experience -->
                                    <div v-if="viewActiveTab === 'experience'">
                                        <div v-if="viewData?.employment?.work_experience && viewData.employment.work_experience.length > 0">
                                            <div v-for="(exp, idx) in viewData.employment.work_experience" :key="idx"
                                                class="border-b border-[#EFEBE0] pb-3 mb-3 last:border-0 last:pb-0">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                                    <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Company</span><p class="text-sm font-semibold text-[#1C2126]">{{ exp.company || 'N/A' }}</p></div>
                                                    <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Position</span><p class="text-sm font-semibold text-[#1C2126]">{{ exp.position || 'N/A' }}</p></div>
                                                    <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Start Date</span><p class="text-sm font-semibold text-[#1C2126]">{{ exp.start_date ? formatDate(exp.start_date) : 'N/A' }}</p></div>
                                                    <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">End Date</span><p class="text-sm font-semibold text-[#1C2126]">{{ exp.end_date ? formatDate(exp.end_date) : 'N/A' }}</p></div>
                                                </div>
                                                <div v-if="exp.responsibilities" class="mt-2">
                                                    <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Responsibilities</span>
                                                    <p class="text-sm text-[#4B4739] mt-1">{{ exp.responsibilities }}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else class="text-center py-8 text-sm text-[#A8A296]">No work experience records found.</div>
                                    </div>

                                    <!-- Notes -->
                                    <div v-if="viewActiveTab === 'notes'">
                                        <div class="space-y-3">
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Application Notes</span><p class="text-sm text-[#4B4739] mt-1">{{ viewData?.application?.notes || 'No notes added yet.' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Cover Letter</span><p class="text-sm text-[#4B4739] mt-1">{{ viewData?.application?.cover_letter || 'No cover letter provided.' }}</p></div>
                                            <div>
                                                <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Resume</span>
                                                <div v-if="viewData?.application?.resume_path" class="mt-1">
                                                    <a :href="getResumeUrl(viewData.application.resume_path)" target="_blank" class="inline-flex items-center gap-2 px-3 py-2 bg-[#EAF1F8] hover:bg-[#D3E3F3] rounded-lg text-sm font-semibold text-[#1F4E79] transition-colors">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                                        </svg>
                                                        {{ getResumeFileName(viewData.application.resume_path) }}
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                                <p v-else class="text-sm text-[#A8A296] mt-1">No resume uploaded</p>
                                            </div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Expected Salary</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.application?.expected_salary ? `₱${Number(viewData.application.expected_salary).toLocaleString()}` : 'Not specified' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Availability Date</span><p class="text-sm font-semibold text-[#1C2126]">{{ formatDate(viewData?.application?.availability_date) }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Notice Period</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.application?.notice_period || 'N/A' }}</p></div>
                                            <div v-if="viewData?.application?.rejection">
                                                <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Rejection Details</span>
                                                <div class="mt-1 p-3 bg-[#FBEAE8] rounded-lg border border-[#F0CAC4]">
                                                    <p class="text-sm font-semibold text-[#9C3B2E]">{{ viewData.application.rejection.reason || 'No reason provided' }}</p>
                                                    <p v-if="viewData.application.rejection.feedback" class="text-xs text-[#7A7568] mt-1">{{ viewData.application.rejection.feedback }}</p>
                                                    <p class="text-[10px] text-[#A8A296] mt-1">Rejected on {{ formatDate(viewData.application.rejection.rejected_at) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Emergency Contact -->
                                    <div v-if="viewActiveTab === 'emergency'">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Emergency Name</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.emergency?.name || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Relationship</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.emergency?.relationship || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Phone</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.emergency?.phone || 'N/A' }}</p></div>
                                            <div><span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Address</span><p class="text-sm font-semibold text-[#1C2126]">{{ viewData?.emergency?.address || 'N/A' }}</p></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-between shrink-0">
                            <div>
                                <span class="text-xs text-[#A8A296]">Last updated: {{ formatDate(viewData?.application?.updated_at) }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button @click="closeViewModal" class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200">Close</button>
                                <button 
                                    v-if="viewData?.application?.status === 'Submitted'"
                                    @click="openScreeningModal(viewData?.application?.id)"
                                    class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                                >
                                    🚀 Start Screening
                                </button>
                                <span v-if="viewData?.application?.status === 'Shortlisted'" class="px-4 py-2.5 bg-[#C89A3D] text-white rounded-xl text-sm font-bold">⭐ Shortlisted</span>
                                <span v-if="viewData?.application?.status === 'Rejected'" class="px-4 py-2.5 bg-[#9C3B2E] text-white rounded-xl text-sm font-bold">✕ Rejected</span>
                                <span v-if="viewData?.application?.status === 'Hired'" class="px-4 py-2.5 bg-[#2F6B45] text-white rounded-xl text-sm font-bold">🎉 Hired</span>
                                <span v-if="viewData?.application?.status === 'Withdrawn'" class="px-4 py-2.5 bg-[#6B6559] text-white rounded-xl text-sm font-bold">🚫 Withdrawn</span>
                                <span v-if="viewData?.application?.status === 'Screening'" class="px-4 py-2.5 bg-[#1F4E79] text-white rounded-xl text-sm font-bold">🔍 Screening</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- ✅ SCREENING MODAL - FULL APPLICANT INFO      -->
                <!-- ============================================ -->
                <div v-if="showScreeningModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm" @click.self="closeScreeningModal">
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-7xl max-h-[95vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                        <!-- Modal Header -->
                        <div class="p-6 border-b border-[#EFEBE0] bg-gradient-to-r from-[#14304D] to-[#1C4066] flex items-start justify-between shrink-0">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    <img
                                        v-if="screeningData?.personal?.profile_photo_path"
                                        :src="screeningData.personal.profile_photo_path"
                                        :alt="screeningData?.personal?.first_name"
                                        class="swatch-avatar w-14 h-14 object-cover ring-4 ring-white/20 border border-white/30"
                                        @error="$event.target.src = ''"
                                    />
                                    <div v-else class="swatch-avatar w-14 h-14 bg-white/10 border border-white/30 flex items-center justify-center text-white font-display text-xl font-bold">
                                        {{ screeningData?.personal?.first_name?.charAt(0) || '' }}{{ screeningData?.personal?.last_name?.charAt(0) || '' }}
                                    </div>
                                    <span class="absolute -bottom-1 -right-1 px-2 py-0.5 bg-[#C89A3D] text-[#1C2126] text-[10px] font-semibold rounded-full">
                                        #{{ screeningData?.application?.id }}
                                    </span>
                                </div>
                                <div class="text-white">
                                    <h2 class="font-display text-xl font-bold">{{ screeningData?.personal?.first_name || '' }} {{ screeningData?.personal?.middle_name || '' }} {{ screeningData?.personal?.last_name || '' }}</h2>
                                    <p class="text-[#B9C8DB] text-sm">{{ screeningData?.personal?.email || 'No email' }}</p>
                                    <div class="flex flex-wrap items-center gap-3 mt-1">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold border bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]">
                                            🔍 Screening
                                        </span>
                                        <span class="text-xs text-[#B9C8DB]">
                                            Applied: {{ formatDate(screeningData?.application?.application_date) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <button @click="closeScreeningModal" class="p-2 hover:bg-white/10 rounded-xl text-[#B9C8DB] hover:text-white transition-all duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Body - Three Columns -->
                        <div class="flex-1 overflow-hidden flex flex-col md:flex-row">
                            <!-- LEFT COLUMN: Full Applicant Information -->
                            <div class="w-full md:w-2/5 overflow-y-auto p-4 border-r border-[#EFEBE0]">
                                <div class="space-y-4">
                                    <!-- Personal Information -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                            </svg>
                                            Personal Information
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3 space-y-2">
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                <div><span class="text-[#7A7568]">Full Name</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.first_name || '' }} {{ screeningData?.personal?.middle_name || '' }} {{ screeningData?.personal?.last_name || '' }} {{ screeningData?.personal?.suffix || '' }}</div>
                                                <div><span class="text-[#7A7568]">Email</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.email || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Phone</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.phone || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Date of Birth</span></div>
                                                <div class="font-semibold">{{ formatDate(screeningData?.personal?.birth_date) }}</div>
                                                <div><span class="text-[#7A7568]">Place of Birth</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.place_of_birth || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Gender</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.gender || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Civil Status</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.civil_status || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Citizenship</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.citizenship || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Religion</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.religion || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Height (cm)</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.height || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Weight (kg)</span></div>
                                                <div class="font-semibold">{{ screeningData?.personal?.weight || 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                            </svg>
                                            Address
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3 space-y-2">
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                <div><span class="text-[#7A7568]">Street</span></div>
                                                <div class="font-semibold">{{ screeningData?.address?.street || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Barangay</span></div>
                                                <div class="font-semibold">{{ screeningData?.address?.barangay || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">City</span></div>
                                                <div class="font-semibold">{{ screeningData?.address?.city || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Province</span></div>
                                                <div class="font-semibold">{{ screeningData?.address?.province || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">ZIP Code</span></div>
                                                <div class="font-semibold">{{ screeningData?.address?.zip_code || 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Education -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.968 50.968 0 0112 17.606a50.968 50.968 0 01-7.74-7.459z"/>
                                            </svg>
                                            Education
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3 space-y-2">
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                <div><span class="text-[#7A7568]">Highest Education</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.highest_education || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">School/University</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.school || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Course/Program</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.course || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Graduation Year</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.graduation_year || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Elementary</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.elementary_school || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Elementary Year</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.elementary_year || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">High School</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.high_school || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">High School Year</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.high_year || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">College</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.college || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">College Year</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.college_year || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Vocational</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.vocational || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Vocational Year</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.vocational_year || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Special Skills</span></div>
                                                <div class="font-semibold">{{ screeningData?.education?.special_skills || 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Work Experience -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.114 48.114 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                                            </svg>
                                            Work Experience
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3">
                                            <div v-if="screeningData?.employment?.work_experience && screeningData.employment.work_experience.length > 0">
                                                <div v-for="(exp, idx) in screeningData.employment.work_experience" :key="idx"
                                                    class="border-b border-[#EFEBE0] pb-3 mb-3 last:border-0 last:pb-0 last:mb-0">
                                                    <div class="grid grid-cols-2 gap-2 text-sm">
                                                        <div><span class="text-[#7A7568]">Company</span></div>
                                                        <div class="font-semibold">{{ exp.company || 'N/A' }}</div>
                                                        <div><span class="text-[#7A7568]">Position</span></div>
                                                        <div class="font-semibold">{{ exp.position || 'N/A' }}</div>
                                                        <div><span class="text-[#7A7568]">Start Date</span></div>
                                                        <div class="font-semibold">{{ exp.start_date ? formatDate(exp.start_date) : 'N/A' }}</div>
                                                        <div><span class="text-[#7A7568]">End Date</span></div>
                                                        <div class="font-semibold">{{ exp.end_date ? formatDate(exp.end_date) : 'Present' }}</div>
                                                    </div>
                                                    <div v-if="exp.responsibilities" class="mt-2">
                                                        <span class="text-[#7A7568] text-xs">Responsibilities:</span>
                                                        <p class="text-xs text-[#4B4739] mt-0.5">{{ exp.responsibilities }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <p v-else class="text-sm text-[#A8A296] text-center py-2">No work experience records.</p>
                                        </div>
                                    </div>

                                    <!-- Emergency Contact -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                            </svg>
                                            Emergency Contact
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3 space-y-2">
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                <div><span class="text-[#7A7568]">Name</span></div>
                                                <div class="font-semibold">{{ screeningData?.emergency?.name || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Relationship</span></div>
                                                <div class="font-semibold">{{ screeningData?.emergency?.relationship || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Phone</span></div>
                                                <div class="font-semibold">{{ screeningData?.emergency?.phone || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Address</span></div>
                                                <div class="font-semibold">{{ screeningData?.emergency?.address || 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notes -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                            Notes
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3 space-y-2">
                                            <div class="text-sm">
                                                <div><span class="text-[#7A7568]">Application Notes</span></div>
                                                <p class="font-semibold mt-0.5">{{ screeningData?.application?.notes || 'No notes' }}</p>
                                            </div>
                                            <div class="text-sm">
                                                <div><span class="text-[#7A7568]">Cover Letter</span></div>
                                                <p class="font-semibold mt-0.5">{{ screeningData?.application?.cover_letter || 'No cover letter' }}</p>
                                            </div>
                                            <div class="text-sm">
                                                <div><span class="text-[#7A7568]">Expected Salary</span></div>
                                                <p class="font-semibold mt-0.5">{{ screeningData?.application?.expected_salary ? `₱${Number(screeningData.application.expected_salary).toLocaleString()}` : 'Not specified' }}</p>
                                            </div>
                                            <div class="text-sm">
                                                <div><span class="text-[#7A7568]">Availability</span></div>
                                                <p class="font-semibold mt-0.5">{{ formatDate(screeningData?.application?.availability_date) }}</p>
                                            </div>
                                            <div v-if="screeningData?.application?.resume_path" class="text-sm">
                                                <div><span class="text-[#7A7568]">Resume</span></div>
                                                <a :href="getResumeUrl(screeningData.application.resume_path)" target="_blank" class="inline-flex items-center gap-2 mt-1 px-3 py-1.5 bg-[#EAF1F8] hover:bg-[#D3E3F3] rounded-lg text-xs font-semibold text-[#1F4E79] transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                                    </svg>
                                                    View Resume
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Position Details -->
                                    <div>
                                        <h3 class="font-display text-xs font-semibold text-[#8A8478] uppercase tracking-wider mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0 0V2.25m0 5.25h4.5m0 0A2.625 2.625 0 1014.625 7.5H16.5m0 0H21m-3.75 0h3.75m0 0V4.5"/>
                                            </svg>
                                            Position Details
                                        </h3>
                                        <div class="bg-[#FAF8F2] rounded-lg border border-[#EFEBE0] p-3 space-y-2">
                                            <div class="grid grid-cols-2 gap-2 text-sm">
                                                <div><span class="text-[#7A7568]">Position</span></div>
                                                <div class="font-semibold">{{ screeningData?.job_posting?.title || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Department</span></div>
                                                <div class="font-semibold">{{ screeningData?.job_posting?.department || 'N/A' }}</div>
                                                <div><span class="text-[#7A7568]">Employment Type</span></div>
                                                <div class="font-semibold">{{ screeningData?.job_posting?.employment_type || 'N/A' }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- CENTER COLUMN: Position Requirements -->
                            <div class="w-full md:w-1/3 overflow-y-auto p-4 border-r border-[#EFEBE0]">
                                <h3 class="font-display text-sm font-bold text-[#1C2126] mb-3">📋 Position Qualifications</h3>
                                
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <h4 class="text-xs font-semibold text-[#8A8478] uppercase tracking-wider">Job Description</h4>
                                        <p class="text-[#4B4739] mt-1 whitespace-pre-wrap">{{ screeningData?.position?.description || 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-semibold text-[#8A8478] uppercase tracking-wider">Key Responsibilities</h4>
                                        <p class="text-[#4B4739] mt-1 whitespace-pre-wrap">{{ screeningData?.position?.responsibilities || 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-semibold text-[#8A8478] uppercase tracking-wider">Qualifications</h4>
                                        <p class="text-[#4B4739] mt-1 whitespace-pre-wrap">{{ screeningData?.position?.qualifications || 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-semibold text-[#8A8478] uppercase tracking-wider">Required Skills</h4>
                                        <p class="text-[#4B4739] mt-1 whitespace-pre-wrap">{{ screeningData?.position?.required_skills || 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- RIGHT COLUMN: Screening Checklist -->
                            <div class="w-full md:w-1/3 overflow-y-auto p-4">
                                <h3 class="font-display text-sm font-bold text-[#1C2126] mb-3">✅ Screening Checklist</h3>
                                
                                <div class="space-y-3">
                                    <div class="flex items-start gap-3 p-2 hover:bg-[#FAF8F2] rounded-lg transition-colors">
                                        <input type="checkbox" v-model="screeningChecks.resume_reviewed" class="mt-0.5 w-4 h-4 text-[#14304D] border-[#E7E2D3] rounded focus:ring-[#C89A3D]">
                                        <div>
                                            <label class="text-sm font-medium text-[#1C2126]">Resume reviewed</label>
                                            <p class="text-xs text-[#7A7568]">Verify the applicant's resume is complete and relevant</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 p-2 hover:bg-[#FAF8F2] rounded-lg transition-colors">
                                        <input type="checkbox" v-model="screeningChecks.education_verified" class="mt-0.5 w-4 h-4 text-[#14304D] border-[#E7E2D3] rounded focus:ring-[#C89A3D]">
                                        <div>
                                            <label class="text-sm font-medium text-[#1C2126]">Education verified</label>
                                            <p class="text-xs text-[#7A7568]">Confirm the applicant meets the education requirements</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 p-2 hover:bg-[#FAF8F2] rounded-lg transition-colors">
                                        <input type="checkbox" v-model="screeningChecks.work_experience_reviewed" class="mt-0.5 w-4 h-4 text-[#14304D] border-[#E7E2D3] rounded focus:ring-[#C89A3D]">
                                        <div>
                                            <label class="text-sm font-medium text-[#1C2126]">Work experience reviewed</label>
                                            <p class="text-xs text-[#7A7568]">Verify relevant work experience</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 p-2 hover:bg-[#FAF8F2] rounded-lg transition-colors">
                                        <input type="checkbox" v-model="screeningChecks.skills_reviewed" class="mt-0.5 w-4 h-4 text-[#14304D] border-[#E7E2D3] rounded focus:ring-[#C89A3D]">
                                        <div>
                                            <label class="text-sm font-medium text-[#1C2126]">Skills reviewed</label>
                                            <p class="text-xs text-[#7A7568]">Verify the applicant has required skills</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 p-2 hover:bg-[#FAF8F2] rounded-lg transition-colors">
                                        <input type="checkbox" v-model="screeningChecks.qualifications_met" class="mt-0.5 w-4 h-4 text-[#14304D] border-[#E7E2D3] rounded focus:ring-[#C89A3D]">
                                        <div>
                                            <label class="text-sm font-medium text-[#1C2126]">Qualifications meet job requirements</label>
                                            <p class="text-xs text-[#7A7568]">Overall qualifications match the position requirements</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3 p-2 hover:bg-[#FAF8F2] rounded-lg transition-colors">
                                        <input type="checkbox" v-model="screeningChecks.applicant_info_reviewed" class="mt-0.5 w-4 h-4 text-[#14304D] border-[#E7E2D3] rounded focus:ring-[#C89A3D]">
                                        <div>
                                            <label class="text-sm font-medium text-[#1C2126]">Applicant information reviewed</label>
                                            <p class="text-xs text-[#7A7568]">All applicant details have been verified</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Screening Notes -->
                                <div class="mt-4">
                                    <label class="form-label">Screening Notes</label>
                                    <textarea 
                                        v-model="screeningNotes"
                                        rows="3"
                                        class="form-input resize-none"
                                        placeholder="Enter internal screening notes..."
                                    ></textarea>
                                </div>

                                <!-- Decision -->
                                <div class="mt-4">
                                    <label class="form-label">Decision</label>
                                    <div class="flex gap-4 mt-2">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" value="passed" v-model="screeningDecision" class="w-4 h-4 text-[#2F6B45] border-[#E7E2D3] focus:ring-[#2F6B45]">
                                            <span class="text-sm font-medium text-[#2F6B45]">Pass</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" value="rejected" v-model="screeningDecision" class="w-4 h-4 text-[#9C3B2E] border-[#E7E2D3] focus:ring-[#9C3B2E]">
                                            <span class="text-sm font-medium text-[#9C3B2E]">Reject</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="mt-6">
                                    <button
                                        @click="submitScreening"
                                        :disabled="screeningSubmitting"
                                        class="w-full px-6 py-3 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 disabled:opacity-50"
                                    >
                                        <span v-if="screeningSubmitting" class="flex items-center justify-center gap-2">
                                            <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            Submitting...
                                        </span>
                                        <span v-else>Submit Screening</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CREATE/EDIT MODAL -->
                <div v-if="activeModal === 'create' || activeModal === 'edit'" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm">
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-2xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col animate-modalIn">
                        <div class="p-6 border-b border-[#EFEBE0] flex items-center justify-between bg-gradient-to-r from-[#FAF8F2] to-transparent shrink-0">
                            <div>
                                <h3 class="font-display text-sm font-bold text-[#1C2126]">{{ activeModal === 'create' ? 'Add Application' : 'Edit Application' }}</h3>
                                <p class="text-xs text-[#7A7568] mt-0.5">Manage applicant information and documents.</p>
                            </div>
                            <button @click="closeModal" class="p-2 hover:bg-[#F1EEE4] rounded-xl text-[#A8A296] hover:text-[#1C2126] transition-all duration-200 hover:rotate-90 transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <div class="flex-1 overflow-y-auto p-6 space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div><label class="form-label">First Name</label><input v-model="form.first_name" type="text" class="form-input" /></div>
                                <div><label class="form-label">Last Name</label><input v-model="form.last_name" type="text" class="form-input" /></div>
                                <div><label class="form-label">Email</label><input v-model="form.email" type="email" class="form-input" /></div>
                                <div><label class="form-label">Phone</label><input v-model="form.phone" type="text" class="form-input" /></div>
                                <div>
                                    <label class="form-label">Position</label>
                                    <select v-model="form.job_posting_id" class="form-input">
                                        <option value="">Select Position</option>
                                        <option v-for="job in jobOptions" :key="job.id" :value="job.id">{{ job.title }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Status</label>
                                    <select v-model="form.status" class="form-input">
                                        <option value="Submitted">Submitted</option>
                                        <option value="Screening">Screening</option>
                                        <option value="Shortlisted">Shortlisted</option>
                                        <option value="Interview">Interview</option>
                                        <option value="Selected">Selected</option>
                                        <option value="Job Offer">Job Offer</option>
                                        <option value="Offer Accepted">Offer Accepted</option>
                                        <option value="Pre-employment">Pre-employment</option>
                                        <option value="Onboarding">Onboarding</option>
                                        <option value="Hired">Hired</option>
                                        <option value="Rejected">Rejected</option>
                                        <option value="Withdrawn">Withdrawn</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="form-label">Notes</label>
                                <textarea v-model="form.notes" rows="3" class="form-input" placeholder="Add notes about this applicant..."></textarea>
                            </div>
                        </div>

                        <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                            <button @click="closeModal" class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200">Cancel</button>
                            <button @click="submitForm" class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">Save</button>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- ✅ SUCCESS TOAST / CONFIRMATION POPUP         -->
                <!-- ============================================ -->
                <div v-if="showSuccessToast" class="fixed bottom-6 right-6 z-[100] max-w-sm w-full bg-white rounded-xl border border-[#E7E2D3] shadow-2xl animate-slideUp overflow-hidden">
                    <div class="flex items-start gap-4 p-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-[#EAF4EE] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#2F6B45]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-display text-sm font-bold text-[#1C2126]">{{ successToastTitle }}</h4>
                            <p class="text-xs text-[#7A7568] mt-0.5">{{ successToastMessage }}</p>
                        </div>
                        <button @click="showSuccessToast = false" class="flex-shrink-0 p-1 hover:bg-[#F1EEE4] rounded-lg text-[#A8A296] hover:text-[#1C2126] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- ✅ ERROR TOAST                                -->
                <!-- ============================================ -->
                <div v-if="showErrorToast" class="fixed bottom-6 right-6 z-[100] max-w-sm w-full bg-white rounded-xl border border-[#F0CAC4] shadow-2xl animate-slideUp overflow-hidden">
                    <div class="flex items-start gap-4 p-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-[#FBEAE8] flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#9C3B2E]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-display text-sm font-bold text-[#9C3B2E]">{{ errorToastTitle }}</h4>
                            <p class="text-xs text-[#7A7568] mt-0.5">{{ errorToastMessage }}</p>
                        </div>
                        <button @click="showErrorToast = false" class="flex-shrink-0 p-1 hover:bg-[#F1EEE4] rounded-lg text-[#A8A296] hover:text-[#1C2126] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

// ============================================
// PROPS
// ============================================
const props = defineProps({
    applications: {
        type: Array,
        default: () => []
    },
    metrics: {
        type: Object,
        default: () => ({})
    },
    filters: {
        type: Object,
        default: () => ({})
    },
    filterOptions: {
        type: Object,
        default: () => ({})
    }
});

// ============================================
// STATE
// ============================================
const activeModal = ref(null);
const searchQuery = ref(props.filters?.search || "");
const filterStatus = ref(props.filters?.status || "");
const filterPosition = ref("");
const viewActiveTab = ref('personal');
const showViewModal = ref(false);
const showScreeningModal = ref(false);
const isLoading = ref(false);
const isLoadingProfile = ref(false);
const loadingId = ref(null);

// Toast State
const showSuccessToast = ref(false);
const showErrorToast = ref(false);
const successToastTitle = ref('');
const successToastMessage = ref('');
const errorToastTitle = ref('');
const errorToastMessage = ref('');

// Screening State
const screeningData = ref({
    application: {},
    personal: {},
    address: {},
    education: {},
    employment: {},
    emergency: {},
    position: {},
    job_posting: {},
});
const screeningChecks = ref({
    resume_reviewed: false,
    education_verified: false,
    work_experience_reviewed: false,
    skills_reviewed: false,
    qualifications_met: false,
    applicant_info_reviewed: false,
});
const screeningNotes = ref('');
const screeningDecision = ref('');
const screeningSubmitting = ref(false);
const screeningApplicationId = ref(null);

// Confirmation Modal State
const showConfirmationModal = ref(false);
const confirmationModalTitle = ref('');
const confirmationModalMessage = ref('');
const confirmationModalDetail = ref('');
const pendingAction = ref(null);
const pendingActionData = ref(null);

// Rejection Modal State
const showRejectModal = ref(false);
const rejectApplicantData = ref(null);
const rejectSubmitting = ref(false);
const rejectForm = ref({
    reason: '',
    feedback: '',
});
const rejectErrors = ref({
    reason: '',
});

// View Data
const viewData = ref({
    application: {},
    personal: {},
    address: {},
    education: {},
    employment: {},
    job_posting: {},
    emergency: {},
});

// Tabs
const viewTabs = [
    { id: 'personal', label: 'Personal Info' },
    { id: 'address', label: 'Address' },
    { id: 'education', label: 'Education' },
    { id: 'experience', label: 'Work Experience' },
    { id: 'emergency', label: 'Emergency Contact' },
    { id: 'notes', label: 'Notes' },
];

// ============================================
// DATA
// ============================================
const statusOptions = ['Submitted', 'Screening', 'Shortlisted', 'Interview', 'Selected', 'Job Offer', 'Offer Accepted', 'Pre-employment', 'Onboarding', 'Hired', 'Rejected', 'Withdrawn'];
const jobOptions = ref([]);

const positionOptions = computed(() => {
    const positions = new Set();
    if (props.applications) {
        props.applications.forEach(app => {
            if (app.job_posting?.title) {
                positions.add(app.job_posting.title);
            }
        });
    }
    return Array.from(positions);
});

const form = ref({
    id: null,
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    job_posting_id: "",
    status: "Submitted",
    notes: "",
});

// ============================================
// COMPUTED
// ============================================
const metricsData = computed(() => {
    const apps = props.applications || [];
    return [
        { label: "Total Applications", value: apps.length, tone: "navy", subtext: "All candidates" },
        { label: "Submitted", value: apps.filter(a => a.status === 'Submitted').length || 0, tone: "warning", subtext: "Awaiting screening" },
        { label: "Screening", value: apps.filter(a => a.status === 'Screening').length || 0, tone: "gold", subtext: "Under review" },
        { label: "Shortlisted", value: apps.filter(a => a.status === 'Shortlisted').length || 0, tone: "success", subtext: "Top candidates" },
    ];
});

const funnelStages = computed(() => {
    const apps = props.applications || [];
    return [
        { name: "Submitted", count: apps.filter(a => a.status === 'Submitted').length || 0, color: "bg-[#FBF3E3] text-[#8A6116]" },
        { name: "Screening", count: apps.filter(a => a.status === 'Screening').length || 0, color: "bg-[#EAF1F8] text-[#1F4E79]" },
        { name: "Shortlisted", count: apps.filter(a => a.status === 'Shortlisted').length || 0, color: "bg-[#F1EDF8] text-[#5B4590]" },
        { name: "Interview", count: apps.filter(a => a.status === 'Interview').length || 0, color: "bg-[#EAF0F8] text-[#173A63]" },
        { name: "Selected", count: apps.filter(a => a.status === 'Selected').length || 0, color: "bg-[#EAF4EE] text-[#2F6B45]" },
        { name: "Hired", count: apps.filter(a => a.status === 'Hired').length || 0, color: "bg-[#EAF4EE] text-[#2F6B45]" },
        { name: "Rejected", count: apps.filter(a => a.status === 'Rejected').length || 0, color: "bg-[#FBEAE8] text-[#9C3B2E]" },
    ];
});

const filteredApplications = computed(() => {
    let apps = props.applications || [];
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        apps = apps.filter(a =>
            (a.first_name?.toLowerCase().includes(query) || false) ||
            (a.last_name?.toLowerCase().includes(query) || false) ||
            (a.email?.toLowerCase().includes(query) || false) ||
            (a.job_posting?.title?.toLowerCase().includes(query) || false)
        );
    }
    if (filterStatus.value) apps = apps.filter(a => a.status === filterStatus.value);
    if (filterPosition.value) apps = apps.filter(a => a.job_posting?.title === filterPosition.value);
    return apps;
});

// ============================================
// TOAST HELPERS
// ============================================
const showToast = (type, title, message, duration = 5000) => {
    if (type === 'success') {
        successToastTitle.value = title;
        successToastMessage.value = message;
        showSuccessToast.value = true;
        setTimeout(() => { showSuccessToast.value = false; }, duration);
    } else if (type === 'error') {
        errorToastTitle.value = title;
        errorToastMessage.value = message;
        showErrorToast.value = true;
        setTimeout(() => { showErrorToast.value = false; }, duration);
    }
};

// ============================================
// HELPERS
// ============================================
const getInitials = (first, last) => {
    const f = first?.charAt(0) || '';
    const l = last?.charAt(0) || '';
    return (f + l).toUpperCase() || '?';
};

const getViewInitials = () => {
    const personal = viewData.value?.personal || {};
    const first = personal.first_name?.charAt(0) || '';
    const last = personal.last_name?.charAt(0) || '';
    return (first + last).toUpperCase() || '?';
};

const getViewFullName = () => {
    const personal = viewData.value?.personal || {};
    return `${personal.first_name || ''} ${personal.middle_name || ''} ${personal.last_name || ''}`.trim() || 'N/A';
};

const getStatusColor = (s) => {
    const colors = {
        'Submitted': 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
        'Screening': 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'Shortlisted': 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
        'Interview': 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
        'Selected': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Job Offer': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Offer Accepted': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Pre-employment': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Onboarding': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Hired': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Rejected': 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
        'Withdrawn': 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
    };
    return colors[s] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
};

const getStatusIcon = (status) => {
    const icons = {
        'Submitted': '📋',
        'Screening': '🔍',
        'Shortlisted': '⭐',
        'Interview': '📅',
        'Selected': '✅',
        'Job Offer': '📄',
        'Offer Accepted': '✅',
        'Pre-employment': '📋',
        'Onboarding': '🚀',
        'Hired': '🎉',
        'Rejected': '❌',
        'Withdrawn': '🚫',
    };
    return icons[status] || '📋';
};

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const formatSalary = (min, max, visibility) => {
    if (visibility === 'Hide') return 'Confidential';
    if (visibility === 'Show on Application') return 'Disclosed upon application';
    if (min && max) return `₱${Number(min).toLocaleString()} - ₱${Number(max).toLocaleString()}`;
    if (min) return `From ₱${Number(min).toLocaleString()}`;
    if (max) return `Up to ₱${Number(max).toLocaleString()}`;
    return 'Negotiable';
};

const formatPhone = (phone) => {
    if (!phone) return 'N/A';
    return phone.replace(/(\d{3})(\d{3})(\d{4})/, '($1) $2-$3');
};

const getRelativeTime = (dateString) => {
    if (!dateString) return 'Recently';
    try {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now.getTime() - date.getTime();
        if (diffMs < 0) return 'Just now';
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return diffMins + 'm ago';
        if (diffHours < 24) return diffHours + 'h ago';
        if (diffDays < 7) return diffDays + 'd ago';
        if (diffDays < 30) return Math.floor(diffDays / 7) + 'w ago';
        if (diffDays < 365) return Math.floor(diffDays / 30) + 'mo ago';
        return Math.floor(diffDays / 365) + 'y ago';
    } catch (e) { return 'Recently'; }
};

const getResumeFileName = (path) => {
    if (!path) return '';
    return path.split('/').pop() || '';
};

const getResumeUrl = (path) => {
    if (!path) return '';
    if (path.startsWith('http://') || path.startsWith('https://')) return path;
    if (path.startsWith('/storage/')) return path;
    return `/storage/${path}`;
};

// ============================================
// CONFIRMATION MODAL
// ============================================
const openConfirmationModal = (title, message, detail, action, data = null) => {
    confirmationModalTitle.value = title;
    confirmationModalMessage.value = message;
    confirmationModalDetail.value = detail;
    pendingAction.value = action;
    pendingActionData.value = data;
    showConfirmationModal.value = true;
    document.body.style.overflow = 'hidden';
};

const closeConfirmationModal = () => {
    showConfirmationModal.value = false;
    pendingAction.value = null;
    pendingActionData.value = null;
    document.body.style.overflow = '';
};

const confirmAction = () => {
    if (pendingAction.value) {
        pendingAction.value(pendingActionData.value);
    }
    closeConfirmationModal();
};

// ============================================
// SCREENING MODAL FUNCTIONS
// ============================================
const openScreeningModal = async (applicationId) => {
    screeningApplicationId.value = applicationId;
    screeningSubmitting.value = false;
    screeningChecks.value = {
        resume_reviewed: false,
        education_verified: false,
        work_experience_reviewed: false,
        skills_reviewed: false,
        qualifications_met: false,
        applicant_info_reviewed: false,
    };
    screeningNotes.value = '';
    screeningDecision.value = '';

    try {
        // Step 1: Start screening (updates status to "Screening" and creates screening record)
        const startResponse = await axios.post(`/hrm/recruitment/applications/${applicationId}/start-screening`);
        console.log('Start screening response:', startResponse.data);
        
        // Step 2: Fetch full applicant profile data
        const response = await axios.get(`/hrm/recruitment/applications/${applicationId}/profile`);
        screeningData.value = response.data;
        
        // Step 3: Update local application status
        const app = props.applications.find(a => a.id === applicationId);
        if (app) app.status = 'Screening';
        
        // Step 4: Open the screening modal
        showScreeningModal.value = true;
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Failed to start screening:', error);
        if (error.response) {
            showToast('error', 'Screening Error', error.response.data?.message || 'Failed to start screening. Please try again.');
        } else {
            showToast('error', 'Screening Error', 'Failed to start screening. Please check your connection.');
        }
    }
};

const closeScreeningModal = () => {
    showScreeningModal.value = false;
    screeningData.value = { application: {}, personal: {}, address: {}, education: {}, employment: {}, emergency: {}, position: {}, job_posting: {} };
    screeningApplicationId.value = null;
    document.body.style.overflow = '';
};

const submitScreening = async () => {
    // Validate decision
    if (!screeningDecision.value) {
        showToast('error', 'Validation Error', 'Please select a decision (Pass or Reject) before submitting.');
        return;
    }

    // Validate at least one checklist item is checked
    const anyChecked = Object.values(screeningChecks.value).some(v => v === true);
    if (!anyChecked) {
        showToast('error', 'Validation Error', 'Please review at least one checklist item before submitting.');
        return;
    }

    screeningSubmitting.value = true;

    try {
        // Prepare the payload
        const payload = {
            resume_reviewed: screeningChecks.value.resume_reviewed,
            education_verified: screeningChecks.value.education_verified,
            work_experience_reviewed: screeningChecks.value.work_experience_reviewed,
            skills_reviewed: screeningChecks.value.skills_reviewed,
            qualifications_met: screeningChecks.value.qualifications_met,
            applicant_info_reviewed: screeningChecks.value.applicant_info_reviewed,
            result: screeningDecision.value,
            notes: screeningNotes.value,
        };

        console.log('📤 Submitting screening data:', payload);
        console.log('📤 Application ID:', screeningApplicationId.value);

        // Submit screening data to the backend
        const response = await axios.post(
            `/hrm/recruitment/applications/${screeningApplicationId.value}/screening`,
            payload
        );

        console.log('✅ Screening response:', response.data);

        // Update local application status
        const app = props.applications.find(a => a.id === screeningApplicationId.value);
        if (app) {
            app.status = response.data.status;
        }

        // Close modals and show success toast
        closeScreeningModal();
        closeViewModal();
        
        const message = response.data.message || (screeningDecision.value === 'passed' 
            ? 'Applicant passed screening and has been shortlisted!' 
            : 'Applicant has been rejected.');
        
        showToast('success', 'Screening Submitted', message);

    } catch (error) {
        console.error('❌ Failed to submit screening:', error);
        
        if (error.response) {
            console.error('Response data:', error.response.data);
            console.error('Response status:', error.response.status);
            const errorMessage = error.response.data?.message || 'Unknown error';
            showToast('error', 'Screening Failed', errorMessage);
        } else if (error.request) {
            console.error('Request made but no response:', error.request);
            showToast('error', 'Screening Failed', 'No response from server. Please check your connection.');
        } else {
            console.error('Error message:', error.message);
            showToast('error', 'Screening Failed', error.message);
        }
    } finally {
        screeningSubmitting.value = false;
    }
};

// ============================================
// VIEW APPLICANT PROFILE
// ============================================
const viewApplicantProfile = async (applicationId) => {
    isLoading.value = true;
    loadingId.value = applicationId;
    
    try {
        const response = await axios.get(`/hrm/recruitment/applications/${applicationId}/profile`);
        viewData.value = response.data;
        showViewModal.value = true;
        viewActiveTab.value = 'personal';
        document.body.style.overflow = 'hidden';
    } catch (error) {
        console.error('Failed to load profile:', error);
        showToast('error', 'Profile Load Error', 'Failed to load applicant profile. Please try again.');
    } finally {
        isLoading.value = false;
        loadingId.value = null;
    }
};

const closeViewModal = () => {
    showViewModal.value = false;
    viewData.value = {
        application: {},
        personal: {},
        address: {},
        education: {},
        employment: {},
        job_posting: {},
        emergency: {},
    };
    document.body.style.overflow = '';
};

// ============================================
// REJECTION FUNCTIONS
// ============================================
const openRejectModal = (app) => {
    rejectApplicantData.value = app;
    rejectForm.value = { reason: '', feedback: '' };
    rejectErrors.value = { reason: '' };
    showRejectModal.value = true;
    document.body.style.overflow = 'hidden';
};

const closeRejectModal = () => {
    showRejectModal.value = false;
    rejectApplicantData.value = null;
    rejectForm.value = { reason: '', feedback: '' };
    rejectErrors.value = { reason: '' };
    document.body.style.overflow = '';
};

const submitRejection = () => {
    if (!rejectForm.value.reason) {
        rejectErrors.value.reason = 'Please select a reason for rejection.';
        return;
    }
    rejectErrors.value.reason = '';
    rejectSubmitting.value = true;
    const applicationId = rejectApplicantData.value.id;

    axios.post(`/hrm/recruitment/applications/${applicationId}/reject`, {
        reason: rejectForm.value.reason,
        feedback: rejectForm.value.feedback,
        stage: 'screening',
    })
    .then((response) => {
        rejectSubmitting.value = false;
        closeRejectModal();
        const app = props.applications.find(a => a.id === applicationId);
        if (app) {
            app.status = 'Rejected';
            app.rejection = {
                reason: rejectForm.value.reason,
                feedback: rejectForm.value.feedback,
                rejected_at: new Date().toISOString(),
            };
        }
        if (viewData.value?.application?.id === applicationId) {
            viewData.value.application.status = 'Rejected';
            viewData.value.application.rejection = {
                reason: rejectForm.value.reason,
                feedback: rejectForm.value.feedback,
                rejected_at: new Date().toISOString(),
            };
            closeViewModal();
        }
        showToast('success', 'Rejection Submitted', 'Application rejected successfully.');
    })
    .catch((error) => {
        rejectSubmitting.value = false;
        console.error('Failed to reject application:', error);
        const errorMessage = error.response?.data?.message || 'Please try again.';
        showToast('error', 'Rejection Failed', errorMessage);
    });
};

// ============================================
// MODAL FUNCTIONS
// ============================================
const openModal = (type, data = null) => {
    viewActiveTab.value = 'personal';
    if (type === 'create') {
        activeModal.value = 'create';
        form.value = {
            id: null,
            first_name: "",
            last_name: "",
            email: "",
            phone: "",
            job_posting_id: "",
            status: "Submitted",
            notes: "",
        };
    } else if (type === 'edit') {
        activeModal.value = 'edit';
        form.value = {
            id: data.id,
            first_name: data.first_name || "",
            last_name: data.last_name || "",
            email: data.email || "",
            phone: data.phone || "",
            job_posting_id: data.job_posting_id || "",
            status: data.status || "Submitted",
            notes: data.notes || "",
        };
    }
};

const closeModal = () => {
    activeModal.value = null;
    document.body.style.overflow = '';
};

const submitForm = () => {
    closeModal();
    showToast('success', 'Application Saved', 'The application has been saved successfully.');
};

// ============================================
// ACTION FUNCTIONS
// ============================================
const exportCSV = () => {
    console.log("Exporting applications to CSV...");
    showToast('success', 'Export Started', 'Your CSV export is being prepared.');
};

// ============================================
// LIFECYCLE
// ============================================
onMounted(() => {
    console.log('Applications mounted:', props.applications);
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.font-display { font-family: 'Sora', ui-sans-serif, system-ui, sans-serif; }
.font-body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }

.weave-faint {
    background-image:
        repeating-linear-gradient(45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px),
        repeating-linear-gradient(-45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px);
    -webkit-mask-image: linear-gradient(0deg, transparent, black, transparent);
    mask-image: linear-gradient(0deg, transparent, black, transparent);
}

.swatch-avatar { border-radius: 10px 10px 10px 3px; }

.tag-dash {
    position: relative;
    padding-left: 12px !important;
}
.tag-dash::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 4px;
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: currentColor;
    transform: translateY(-50%);
}

.form-label {
    display: block;
    margin-bottom: 0.4rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #4B4739;
}

.form-input {
    width: 100%;
    border-radius: 0.5rem;
    border: 1px solid #E7E2D3;
    background-color: white;
    padding: 0.6rem 0.75rem;
    font-size: 0.875rem;
    color: #1C2126;
    outline: none;
    transition: all 0.15s ease;
}
.form-input:focus {
    border-color: #C89A3D;
    box-shadow: 0 0 0 3px rgba(200, 154, 61, 0.2);
}

.backdrop-blur-sm { backdrop-filter: blur(8px); }
.transition-all { transition-property: all; transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1); transition-duration: 200ms; }
.hover\:shadow-md:hover { box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1); }
.hover\:-translate-y-0\.5:hover { transform: translateY(-2px); }

.animate-modalIn { animation: modalIn 0.25s ease-out; }
@keyframes modalIn {
    from { opacity: 0; transform: scale(0.95) translateY(15px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}

.animate-slideUp { animation: slideUp 0.3s ease-out; }
@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.95); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.animate-spin { animation: spin 1s linear infinite; }
@keyframes spin {
    to { transform: rotate(360deg); }
}

.whitespace-pre-wrap {
    white-space: pre-wrap;
    word-wrap: break-word;
}
</style>