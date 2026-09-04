<template>
    <AuthenticatedLayout>
        <div class="h-full flex flex-col bg-[#F6F3ED] overflow-hidden -mx-4 -mt-4 px-4 pt-4 font-body">
            <div class="flex-1 text-[#1C2126] relative flex flex-col overflow-hidden">

                <!-- Faint canvas texture -->
                <div class="absolute inset-0 weave-faint pointer-events-none"></div>

                <!-- ============================================ -->
                <!-- HEADER — navy panel                          -->
                <!-- ============================================ -->
                <header class="mb-4 relative shrink-0 rounded-2xl overflow-hidden shadow-lg">
                    <div class="relative bg-gradient-to-br from-[#0F233B] via-[#14304D] to-[#1C4066] px-5 py-4">
                        <div class="absolute inset-0 weave-pattern pointer-events-none"></div>
                        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                            <div>
                                <nav class="flex items-center gap-2 text-[11px] font-medium text-[#9FB3CB] mb-1.5">
                                    <span class="hover:text-[#E7C878] cursor-pointer transition-colors">Applicant Portal</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    <span class="text-[#F3E7C9] font-semibold">My Interviews</span>
                                </nav>
                                <h1 class="font-display text-2xl font-bold tracking-tight text-white">
                                    My Interviews
                                    <span class="block w-10 h-[3px] mt-1.5 rounded-full bg-[#C89A3D]"></span>
                                </h1>
                                <p class="text-xs text-[#B9C8DB] mt-2">View and manage your scheduled interviews.</p>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    @click="refreshInterviews"
                                    class="flex items-center gap-1.5 px-3 py-2 bg-white/10 hover:bg-white/20 border border-white/15 text-white rounded-lg text-xs font-medium transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                                    </svg>
                                    Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- ============================================ -->
                <!-- KPI METRICS ROW                              -->
                <!-- ============================================ -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3 shrink-0">
                    <div
                        v-for="metric in metrics"
                        :key="metric.label"
                        class="relative bg-white rounded-xl border border-[#E7E2D3] pl-4 pr-3 py-3 shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden"
                    >
                        <span
                            class="absolute left-0 top-0 bottom-0 w-1"
                            :class="{
                                'bg-[#14304D]': metric.tone === 'navy',
                                'bg-[#1F4E79]': metric.tone === 'info',
                                'bg-[#2F6B45]': metric.tone === 'success',
                                'bg-[#9C3B2E]': metric.tone === 'danger',
                            }"
                        ></span>
                        <div class="text-[10px] font-semibold text-[#8A8478] uppercase tracking-wider">{{ metric.label }}</div>
                        <div class="font-display text-2xl font-bold text-[#1C2126] mt-1">{{ metric.value }}</div>
                        <div class="text-[10px] text-[#A8A296] mt-0.5">{{ metric.subtext }}</div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- SEARCH & FILTERS                             -->
                <!-- ============================================ -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-2.5 mb-3 shrink-0">
                    <div class="flex flex-col md:flex-row md:items-center gap-2">
                        <div class="flex-1 relative">
                            <svg class="absolute inset-y-0 left-2.5 my-auto w-4 h-4 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                            </svg>
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search interviews..."
                                class="w-full pl-8 pr-3 py-1.5 bg-white border border-[#E7E2D3] rounded-lg text-xs focus:ring-2 focus:ring-[#C89A3D]/40 focus:border-[#C89A3D] transition-all duration-200"
                            />
                        </div>

                        <div class="flex flex-wrap items-center gap-2">
                            <select v-model="filterStatus" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="All">All Statuses</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Completed">Completed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                            <select v-model="filterType" class="bg-white border border-[#E7E2D3] rounded-lg px-2.5 py-1.5 text-xs text-[#4B4739] focus:ring-2 focus:ring-[#C89A3D]/40 transition-all duration-200 cursor-pointer">
                                <option value="All">All Types</option>
                                <option>Initial Interview</option>
                                <option>Technical Interview</option>
                                <option>Manager Interview</option>
                                <option>Final Interview</option>
                                <option>HR Interview</option>
                                <option>Panel Interview</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Interview Count -->
                <div class="flex items-center justify-between mb-2 shrink-0">
                    <p class="text-xs text-[#7A7568]">
                        Showing <span class="font-semibold text-[#1C2126]">{{ filteredInterviews.length }}</span>
                        interview{{ filteredInterviews.length !== 1 ? 's' : '' }}
                    </p>
                    <p v-if="searchQuery || filterStatus !== 'All' || filterType !== 'All'"
                       class="text-[10px] text-[#1F4E79] bg-[#EAF1F8] px-2 py-0.5 rounded-full border border-[#C6DAEC]">
                        Filters applied
                    </p>
                </div>

                <!-- ============================================ -->
                <!-- INTERVIEW CARDS                               -->
                <!-- ============================================ -->
                <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm overflow-hidden flex-1 flex flex-col min-h-0">
                    <div class="flex-1 overflow-auto p-4">
                        <div v-if="loading" class="flex items-center justify-center py-12">
                            <svg class="animate-spin h-8 w-8 text-[#14304D]" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="ml-3 text-sm text-[#4B4739]">Loading interviews...</span>
                        </div>

                        <div v-else-if="filteredInterviews.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div
                                v-for="interview in filteredInterviews"
                                :key="interview.id"
                                class="bg-white rounded-xl border border-[#E7E2D3] hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 overflow-hidden group"
                                @click="viewInterviewDetails(interview)"
                            >
                                <div class="p-4 border-b border-[#EFEBE0]">
                                    <div class="flex items-start justify-between mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="swatch-avatar w-10 h-10 bg-gradient-to-br from-[#14304D] to-[#1C4066] flex items-center justify-center text-[#F3E7C9] font-display font-bold text-sm shadow-sm">
                                                {{ getInitials(interview.position || 'I') }}
                                            </div>
                                            <div>
                                                <h3 class="font-display text-sm font-bold text-[#1C2126] group-hover:text-[#14304D] transition-colors">{{ interview.position || 'Position' }}</h3>
                                                <span class="text-[9px] font-mono text-[#A8A296]">#{{ interview.application_id || 'N/A' }}</span>
                                            </div>
                                        </div>
                                        <span
                                            :class="[
                                                'tag-dash inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold',
                                                getStatusBadgeClass(interview.status)
                                            ]"
                                        >{{ interview.status || 'Scheduled' }}</span>
                                    </div>
                                    <p class="text-xs text-[#7A7568]">
                                        <span class="text-[#4B4739] font-medium">{{ interview.type || 'Interview' }}</span>
                                    </p>
                                </div>

                                <div class="p-4 space-y-2.5">
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-2 bg-[#FAF8F2] border border-[#EFEBE0] rounded-lg text-xs">
                                            <span class="text-[#A8A296]">Date</span>
                                            <p class="font-semibold text-[#3A362C] text-sm">{{ formatDate(interview.date) }}</p>
                                        </div>
                                        <div class="p-2 bg-[#FAF8F2] border border-[#EFEBE0] rounded-lg text-xs">
                                            <span class="text-[#A8A296]">Time</span>
                                            <p class="font-semibold text-[#3A362C] text-sm">{{ formatTime(interview.start_time) }} - {{ formatTime(interview.end_time) }}</p>
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-xs">
                                        <div class="flex justify-between">
                                            <span class="text-[#A8A296]">Location</span>
                                            <span class="text-[#4B4739]">{{ interview.location || 'To be announced' }}</span>
                                        </div>
                                        <div v-if="interview.interviewer" class="flex justify-between">
                                            <span class="text-[#A8A296]">Interviewer</span>
                                            <span class="text-[#4B4739]">{{ interview.interviewer }}</span>
                                        </div>
                                    </div>
                                    <div v-if="interview.meeting_link" class="flex items-center gap-1 text-[10px] text-[#1F4E79] bg-[#EAF1F8] px-2 py-1 rounded-lg border border-[#C6DAEC]">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.357-1.357a4.5 4.5 0 0 0-6.364-6.364l-1.757 1.757"/>
                                        </svg>
                                        <a :href="interview.meeting_link" target="_blank" class="hover:underline">Join Meeting</a>
                                    </div>
                                    <div v-if="interview.notes" class="text-[10px] text-[#7A7568] bg-[#FAF8F2] px-2 py-1 rounded-lg border border-[#EFEBE0]">
                                        {{ interview.notes }}
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="px-4 py-2.5 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center gap-2">
                                    <button
                                        @click.stop="viewInterviewDetails(interview)"
                                        class="flex-1 flex items-center justify-center gap-1 px-3 py-1.5 bg-white border border-[#E7E2D3] hover:border-[#14304D]/30 hover:bg-[#EAF1F8] text-[#4B4739] hover:text-[#14304D] rounded-lg text-[10px] font-semibold transition-all duration-200"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                        </svg>
                                        View Details
                                    </button>
                                    <button
                                        v-if="interview.meeting_link && interview.status === 'Scheduled'"
                                        @click.stop="openMeeting(interview.meeting_link)"
                                        class="flex-1 flex items-center justify-center gap-1 px-3 py-1.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm"
                                    >
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.357-1.357a4.5 4.5 0 0 0-6.364-6.364l-1.757 1.757"/>
                                        </svg>
                                        Join Meeting
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div v-else class="text-center py-12">
                            <div class="w-16 h-16 rounded-2xl bg-[#FAF8F2] border border-[#EFEBE0] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-7 h-7 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                                </svg>
                            </div>
                            <h3 class="font-display text-base font-bold text-[#1C2126] mb-1">No Interviews</h3>
                            <p class="text-xs text-[#7A7568]">You don't have any interviews scheduled at the moment.</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-2 text-xs text-[#A8A296] shrink-0">
                    Showing {{ filteredInterviews.length }} {{ filteredInterviews.length === 1 ? 'interview' : 'interviews' }}
                </div>
            </div>
        </div>

        <!-- ============================================ -->
        <!-- ✅ INTERVIEW DETAIL MODAL                     -->
        <!-- ============================================ -->
        <div
            v-if="showDetailModal && selectedInterview"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeDetailModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-2xl max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                <!-- Modal Header -->
                <div class="relative p-6 bg-gradient-to-br from-[#0F233B] to-[#1C4066] shrink-0 overflow-hidden">
                    <div class="absolute inset-0 weave-pattern pointer-events-none"></div>
                    <div class="relative flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="swatch-avatar w-12 h-12 bg-white/10 border border-white/20 flex items-center justify-center text-[#F3E7C9] font-display font-bold text-lg">
                                {{ getInitials(selectedInterview.position || 'I') }}
                            </div>
                            <div>
                                <h3 class="font-display text-xl font-bold text-white">{{ selectedInterview.position || 'Interview' }}</h3>
                                <span
                                    :class="[
                                        'inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold border mt-1',
                                        getStatusBadgeClass(selectedInterview.status)
                                    ]"
                                >{{ selectedInterview.status || 'Scheduled' }}</span>
                            </div>
                        </div>
                        <button
                            @click="closeDetailModal"
                            class="p-2 hover:bg-white/10 rounded-xl text-[#B9C8DB] hover:text-white transition-all duration-200"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body - Scrollable -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6">
                    <!-- Quick Info -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Date</span>
                            <p class="text-sm font-bold text-[#1C2126]">{{ formatDate(selectedInterview.date) }}</p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Time</span>
                            <p class="text-sm font-bold text-[#1C2126]">{{ formatTime(selectedInterview.start_time) }} - {{ formatTime(selectedInterview.end_time) }}</p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Type</span>
                            <p class="text-sm font-bold text-[#1C2126]">{{ selectedInterview.type || 'N/A' }}</p>
                        </div>
                        <div class="p-3 bg-[#FAF8F2] border border-[#EFEBE0] rounded-xl">
                            <span class="text-[10px] text-[#A8A296] uppercase tracking-wider">Location</span>
                            <p class="text-sm font-bold text-[#1C2126]">{{ selectedInterview.location || 'To be announced' }}</p>
                        </div>
                    </div>

                    <!-- Interviewer -->
                    <div v-if="selectedInterview.interviewer">
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
                            </svg>
                            Interviewer
                        </h4>
                        <div class="text-sm text-[#4B4739] bg-[#FAF8F2] p-3 rounded-xl border border-[#EFEBE0]">
                            {{ selectedInterview.interviewer }}
                        </div>
                    </div>

                    <!-- Meeting Link -->
                    <div v-if="selectedInterview.meeting_link">
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.357-1.357a4.5 4.5 0 0 0-6.364-6.364l-1.757 1.757"/>
                            </svg>
                            Meeting Link
                        </h4>
                        <div class="bg-[#EAF1F8] p-3 rounded-xl border border-[#C6DAEC]">
                            <a :href="selectedInterview.meeting_link" target="_blank" class="text-sm text-[#1F4E79] hover:underline font-medium break-all">
                                {{ selectedInterview.meeting_link }}
                            </a>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div v-if="selectedInterview.notes">
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                            </svg>
                            Notes / Instructions
                        </h4>
                        <div class="text-sm text-[#4B4739] bg-[#FAF8F2] p-3 rounded-xl border border-[#EFEBE0] whitespace-pre-wrap">
                            {{ selectedInterview.notes || 'No notes provided.' }}
                        </div>
                    </div>

                    <!-- Status Timeline -->
                    <div>
                        <h4 class="font-display text-sm font-bold text-[#1C2126] mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#14304D]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                            </svg>
                            Status
                        </h4>
                        <div class="bg-[#FAF8F2] p-3 rounded-xl border border-[#EFEBE0]">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-3 h-3 rounded-full"
                                    :class="{
                                        'bg-[#C89A3D]': selectedInterview.status === 'Scheduled',
                                        'bg-[#2F6B45]': selectedInterview.status === 'Completed',
                                        'bg-[#9C3B2E]': selectedInterview.status === 'Cancelled',
                                    }"
                                ></div>
                                <span class="text-sm font-medium text-[#1C2126]">
                                    {{ selectedInterview.status || 'Scheduled' }}
                                    <span v-if="selectedInterview.status === 'Scheduled'" class="text-xs text-[#7A7568] font-normal">
                                        - Waiting for interview date
                                    </span>
                                    <span v-else-if="selectedInterview.status === 'Completed'" class="text-xs text-[#2F6B45] font-normal">
                                        - Interview completed
                                    </span>
                                    <span v-else-if="selectedInterview.status === 'Cancelled'" class="text-xs text-[#9C3B2E] font-normal">
                                        - Interview cancelled
                                    </span>
                                </span>
                            </div>
                            <div v-if="selectedInterview.created_at" class="mt-2 text-[10px] text-[#A8A296]">
                                Scheduled on {{ formatDateTime(selectedInterview.created_at) }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                    <button
                        @click="closeDetailModal"
                        class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        Close
                    </button>
                    <button
                        v-if="selectedInterview.meeting_link && selectedInterview.status === 'Scheduled'"
                        @click="openMeeting(selectedInterview.meeting_link)"
                        class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    >
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.357-1.357a4.5 4.5 0 0 0-6.364-6.364l-1.757 1.757"/>
                        </svg>
                        Join Meeting
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// ============================================
// PROPS
// ============================================
const props = defineProps<{
    interviews: Array<{
        id: number;
        application_id: number;
        position: string;
        type: string;
        date: string;
        start_time: string;
        end_time: string;
        location: string;
        meeting_link: string | null;
        notes: string | null;
        interviewer: string | null;
        interviewer_id: number | null;
        status: string;
        created_at: string;
        updated_at: string;
    }>;
    metrics: {
        total: number;
        scheduled: number;
        completed: number;
        cancelled: number;
    };
}>();

// ============================================
// STATE
// ============================================
const searchQuery = ref('');
const filterStatus = ref('All');
const filterType = ref('All');
const loading = ref(false);
const showDetailModal = ref(false);
const selectedInterview = ref<any>(null);

const interviews = ref(props.interviews || []);

// ============================================
// COMPUTED
// ============================================
const metrics = computed(() => {
    const total = interviews.value.length;
    const scheduled = interviews.value.filter(i => i.status === 'Scheduled').length;
    const completed = interviews.value.filter(i => i.status === 'Completed').length;
    const cancelled = interviews.value.filter(i => i.status === 'Cancelled').length;

    return [
        { label: 'Total', value: total, subtext: 'All interviews', tone: 'navy' },
        { label: 'Scheduled', value: scheduled, subtext: 'Upcoming interviews', tone: 'info' },
        { label: 'Completed', value: completed, subtext: 'Finished interviews', tone: 'success' },
        { label: 'Cancelled', value: cancelled, subtext: 'Cancelled interviews', tone: 'danger' },
    ];
});

const filteredInterviews = computed(() => {
    let filtered = interviews.value;

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(i =>
            i.position?.toLowerCase().includes(query) ||
            i.type?.toLowerCase().includes(query) ||
            i.location?.toLowerCase().includes(query)
        );
    }

    if (filterStatus.value !== 'All') {
        filtered = filtered.filter(i => i.status === filterStatus.value);
    }

    if (filterType.value !== 'All') {
        filtered = filtered.filter(i => i.type === filterType.value);
    }

    return filtered;
});

// ============================================
// METHODS
// ============================================
function getInitials(text: string): string {
    if (!text) return '?';
    return text.split(' ')
        .map(word => word.charAt(0))
        .join('')
        .toUpperCase()
        .substring(0, 2);
}

function formatDate(date: string | null): string {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

function formatTime(time: string | null): string {
    if (!time) return 'N/A';
    const [hours, minutes] = time.split(':');
    const h = parseInt(hours);
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12 = h % 12 || 12;
    return `${h12}:${minutes} ${ampm}`;
}

function formatDateTime(date: string | null): string {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function getStatusBadgeClass(status: string): string {
    const classes: Record<string, string> = {
        'Scheduled': 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
        'Completed': 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
        'Cancelled': 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
    };
    return classes[status] || 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
}

function viewInterviewDetails(interview: any) {
    selectedInterview.value = interview;
    showDetailModal.value = true;
    document.body.style.overflow = 'hidden';
}

function closeDetailModal() {
    showDetailModal.value = false;
    selectedInterview.value = null;
    document.body.style.overflow = '';
}

function openMeeting(link: string) {
    if (link) {
        window.open(link, '_blank');
    }
}

function refreshInterviews() {
    loading.value = true;
    axios.get('/applicant/interviews')
        .then(response => {
            interviews.value = response.data;
        })
        .catch(error => {
            console.error('Failed to refresh interviews:', error);
        })
        .finally(() => {
            loading.value = false;
        });
}

// ============================================
// LIFECYCLE
// ============================================
onMounted(() => {
    if (props.interviews && props.interviews.length > 0) {
        interviews.value = props.interviews;
    }
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.font-display {
    font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
}
.font-body {
    font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
}

/* Signature motif: a fine woven crosshatch */
.weave-pattern {
    background-image:
        repeating-linear-gradient(45deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 9px),
        repeating-linear-gradient(-45deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 9px);
}
.weave-faint {
    background-image:
        repeating-linear-gradient(45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px),
        repeating-linear-gradient(-45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px);
    -webkit-mask-image: linear-gradient(0deg, transparent, black, transparent);
    mask-image: linear-gradient(0deg, transparent, black, transparent);
}

/* Swatch avatar */
.swatch-avatar {
    border-radius: 10px 10px 10px 3px;
}

/* Status pill */
.tag-dash {
    position: relative;
    border: 1px dashed currentColor;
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

/* Backdrop and animations */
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

/* Custom Scrollbar for Content Areas */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}
.overflow-y-auto::-webkit-scrollbar-track {
    background: #F1EFEA;
    border-radius: 4px;
}
.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #C89A3D;
    border-radius: 4px;
}
.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #B68A2F;
}
</style>