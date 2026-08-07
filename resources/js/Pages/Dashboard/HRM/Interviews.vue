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
                                Interviews
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Schedule, manage, and record candidate
                                interviews throughout the hiring process.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                @click="openModal('schedule')"
                                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
                            >
                                <span>📅</span> Schedule Interview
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

                <!-- INTERVIEW CARDS GRID -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8"
                >
                    <div
                        v-for="interview in filteredInterviews"
                        :key="interview.id"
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
                                            getTypeColor(interview.type),
                                        ]"
                                    >
                                        {{ interview.candidate_avatar }}
                                    </div>
                                    <div>
                                        <h3
                                            class="text-sm font-bold text-slate-900"
                                        >
                                            {{ interview.candidate_name }}
                                        </h3>
                                        <span
                                            class="text-[10px] text-slate-500"
                                            >{{ interview.position }}</span
                                        >
                                    </div>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                                        getStatusBadge(interview.status),
                                    ]"
                                    >{{ interview.status }}</span
                                >
                            </div>
                            <div class="flex gap-2 text-[10px]">
                                <span
                                    :class="[
                                        'px-2 py-0.5 rounded-lg font-semibold shadow-sm',
                                        getTypeBadge(interview.type),
                                    ]"
                                    >{{ interview.type }}</span
                                >
                            </div>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div
                                    class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm"
                                >
                                    <span class="text-slate-400 block"
                                        >📅 Date</span
                                    >
                                    <span
                                        class="font-semibold text-slate-800"
                                        >{{ interview.date }}</span
                                    >
                                </div>
                                <div
                                    class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm"
                                >
                                    <span class="text-slate-400 block"
                                        >⏰ Time</span
                                    >
                                    <span
                                        class="font-semibold text-slate-800"
                                        >{{ interview.time }}</span
                                    >
                                </div>
                            </div>
                            <div class="space-y-1.5 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-500"
                                        >📍 Location</span
                                    ><span class="text-slate-700">{{
                                        interview.location
                                    }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">👥 Panel</span
                                    ><span class="text-slate-700">{{
                                        interview.panel.join(", ")
                                    }}</span>
                                </div>
                            </div>
                            <div
                                v-if="interview.overall_rating"
                                class="flex items-center gap-1 pt-2 border-t border-slate-100"
                            >
                                <span class="text-xs text-slate-500"
                                    >Rating:</span
                                >
                                <span
                                    v-for="i in 5"
                                    :key="i"
                                    :class="
                                        i <= interview.overall_rating
                                            ? 'text-amber-400 drop-shadow-sm'
                                            : 'text-slate-200'
                                    "
                                    >★</span
                                >
                            </div>
                        </div>

                        <div
                            class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2"
                        >
                            <button
                                @click="openModal('edit', interview)"
                                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                            >
                                ✏️ Edit
                            </button>
                            <button
                                v-if="interview.status === 'Scheduled'"
                                @click="completeInterview(interview.id)"
                                class="flex-1 px-3 py-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                            >
                                ✓ Complete
                            </button>
                            <button
                                @click="cancelInterview(interview.id)"
                                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-rose-50 hover:to-rose-100 hover:text-rose-600 hover:border-rose-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                            >
                                ✕
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="filteredInterviews.length === 0"
                        class="col-span-full"
                    >
                        <div
                            class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm"
                        >
                            <div
                                class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner"
                            >
                                <span class="text-4xl">📅</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                No Interviews Found
                            </h3>
                            <p class="text-sm text-slate-500 mb-6">
                                Schedule your first candidate interview to get
                                started.
                            </p>
                            <button
                                @click="openModal('schedule')"
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
                            >
                                <span>📅</span> Schedule Interview
                            </button>
                        </div>
                    </div>
                </div>

                <!-- TABLE VIEW -->
                <div
                    class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden"
                >
                    <div class="p-4 border-b border-slate-100 flex gap-3">
                        <div class="relative">
                            <span
                                class="absolute inset-y-0 left-0 flex items-center pl-3"
                                >🔍</span
                            >
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search interviews..."
                                class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            />
                        </div>
                        <select
                            v-model="filterType"
                            class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                        >
                            <option value="">All Types</option>
                            <option>HR Interview</option>
                            <option>Technical Interview</option>
                            <option>Manager Interview</option>
                            <option>Final Interview</option>
                        </select>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500"
                                >
                                    <th class="py-3 px-5">Candidate</th>
                                    <th class="py-3 px-5">Type</th>
                                    <th class="py-3 px-5">Date & Time</th>
                                    <th class="py-3 px-5">Panel</th>
                                    <th class="py-3 px-5 text-center">
                                        Rating
                                    </th>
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
                                    v-for="i in filteredInterviews"
                                    :key="i.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                                >
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                :class="[
                                                    'w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-md',
                                                    getTypeColor(i.type),
                                                ]"
                                            >
                                                {{ i.candidate_avatar }}
                                            </div>
                                            <div>
                                                <div
                                                    class="text-xs font-bold text-slate-900"
                                                >
                                                    {{ i.candidate_name }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-slate-400"
                                                >
                                                    {{ i.position }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span
                                            :class="[
                                                'px-2 py-0.5 rounded-lg text-[10px] font-semibold shadow-sm',
                                                getTypeBadge(i.type),
                                            ]"
                                            >{{ i.type }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="text-xs text-slate-700">
                                            {{ i.date }}
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ i.time }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs text-slate-600">{{
                                            i.panel.join(", ")
                                        }}</span>
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            v-if="i.overall_rating"
                                            class="text-amber-400 drop-shadow-sm"
                                            >{{
                                                "★".repeat(i.overall_rating)
                                            }}</span
                                        ><span v-else class="text-slate-300"
                                            >—</span
                                        >
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            :class="[
                                                'inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                                                getStatusBadge(i.status),
                                            ]"
                                            >{{ i.status }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="flex justify-end gap-1">
                                            <button
                                                @click="openModal('edit', i)"
                                                class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all"
                                            >
                                                ✏️
                                            </button>
                                            <button
                                                v-if="i.status === 'Scheduled'"
                                                @click="completeInterview(i.id)"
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
                                        activeModal === "schedule"
                                            ? "Schedule Interview"
                                            : "Edit Interview"
                                    }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Configure interview details, panel, and
                                    evaluation criteria.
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
                                        >Candidate</label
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
                                        >Interview Type</label
                                    ><select
                                        v-model="form.type"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                                    >
                                        <option>HR Interview</option>
                                        <option>Technical</option>
                                        <option>Manager</option>
                                        <option>Final</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Date</label
                                    ><input
                                        v-model="form.date"
                                        type="date"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Time</label
                                    ><input
                                        v-model="form.time"
                                        type="time"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Location</label
                                    ><input
                                        v-model="form.location"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                    />
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-slate-600 mb-1.5"
                                    >Interview Panel</label
                                ><input
                                    v-model="form.panelStr"
                                    type="text"
                                    placeholder="e.g., Sarah, Mark, John"
                                    class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                />
                            </div>
                            <div
                                v-if="activeModal === 'edit'"
                                class="border-t border-slate-100 pt-5"
                            >
                                <h4
                                    class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"
                                >
                                    <span
                                        class="w-1 h-4 bg-blue-500 rounded-full"
                                    ></span
                                    >Evaluation
                                </h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs text-slate-600 mb-1.5"
                                            >Technical Score</label
                                        ><input
                                            v-model="form.technical_score"
                                            type="number"
                                            min="1"
                                            max="5"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs text-slate-600 mb-1.5"
                                            >Communication</label
                                        ><input
                                            v-model="form.communication_score"
                                            type="number"
                                            min="1"
                                            max="5"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs text-slate-600 mb-1.5"
                                            >Problem Solving</label
                                        ><input
                                            v-model="form.problem_solving"
                                            type="number"
                                            min="1"
                                            max="5"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs text-slate-600 mb-1.5"
                                            >Culture Fit</label
                                        ><input
                                            v-model="form.culture_fit"
                                            type="number"
                                            min="1"
                                            max="5"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <label
                                        class="block text-xs text-slate-600 mb-1.5"
                                        >Comments</label
                                    ><textarea
                                        v-model="form.comments"
                                        rows="2"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 resize-none"
                                    ></textarea>
                                </div>
                                <div class="mt-3">
                                    <label
                                        class="block text-xs text-slate-600 mb-1.5"
                                        >Decision</label
                                    ><select
                                        v-model="form.decision"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                                    >
                                        <option>Passed</option>
                                        <option>Failed</option>
                                        <option>Hold</option>
                                        <option>Proceed to Next Round</option>
                                    </select>
                                </div>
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
                                Save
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
const filterType = ref("");

const interviews = ref([
    {
        id: 1,
        candidate_name: "John Smith",
        candidate_avatar: "JS",
        position: "Senior Software Engineer",
        type: "Technical Interview",
        date: "2026-07-16",
        time: "10:00 AM",
        location: "Conference Room A",
        panel: ["Sarah Connor", "Alan Turing"],
        status: "Scheduled",
        overall_rating: null,
        technical_score: null,
        communication_score: null,
        problem_solving: null,
        culture_fit: null,
        comments: "",
        decision: "",
    },
    {
        id: 2,
        candidate_name: "Maria Garcia",
        candidate_avatar: "MG",
        position: "Product Manager",
        type: "Manager Interview",
        date: "2026-07-18",
        time: "2:00 PM",
        location: "Virtual - Zoom",
        panel: ["Mark Rivera"],
        status: "Scheduled",
        overall_rating: null,
    },
    {
        id: 3,
        candidate_name: "Alex Chen",
        candidate_avatar: "AC",
        position: "Senior Software Engineer",
        type: "HR Interview",
        date: "2026-07-14",
        time: "11:00 AM",
        location: "HR Office",
        panel: ["Emily Parker"],
        status: "Completed",
        overall_rating: 4,
        technical_score: 4,
        communication_score: 5,
        problem_solving: 4,
        culture_fit: 4,
        comments: "Strong candidate",
        decision: "Passed",
    },
]);

const form = ref({
    id: null,
    candidate_name: "",
    position: "",
    type: "HR Interview",
    date: "",
    time: "",
    location: "",
    panelStr: "",
    technical_score: null,
    communication_score: null,
    problem_solving: null,
    culture_fit: null,
    comments: "",
    decision: "",
});

const metrics = computed(() => {
    const scheduled = interviews.value.filter(
        (i) => i.status === "Scheduled",
    ).length;
    const completed = interviews.value.filter(
        (i) => i.status === "Completed",
    ).length;
    const passed = interviews.value.filter(
        (i) => i.decision === "Passed",
    ).length;
    return [
        {
            label: "Scheduled",
            value: scheduled,
            icon: "📅",
            subtext: "Upcoming interviews",
        },
        {
            label: "Completed",
            value: completed,
            icon: "✅",
            subtext: "Finished interviews",
        },
        {
            label: "Pass Rate",
            value: completed
                ? Math.round((passed / completed) * 100) + "%"
                : "N/A",
            icon: "📈",
            subtext: "Success rate",
        },
        {
            label: "Avg Rating",
            value: "4.2",
            icon: "⭐",
            subtext: "Average score",
        },
    ];
});

const filteredInterviews = computed(() => {
    return interviews.value.filter((i) => {
        const matchesSearch =
            !searchQuery.value ||
            i.candidate_name
                .toLowerCase()
                .includes(searchQuery.value.toLowerCase());
        const matchesType = !filterType.value || i.type === filterType.value;
        return matchesSearch && matchesType;
    });
});

const getTypeColor = (t) =>
    ({
        "HR Interview": "bg-gradient-to-br from-blue-500 to-blue-600",
        "Technical Interview":
            "bg-gradient-to-br from-purple-500 to-purple-600",
        "Manager Interview": "bg-gradient-to-br from-indigo-500 to-indigo-600",
        "Final Interview": "bg-gradient-to-br from-emerald-500 to-emerald-600",
    })[t] || "bg-gradient-to-br from-slate-400 to-slate-500";
const getTypeBadge = (t) =>
    ({
        "HR Interview": "bg-blue-50 text-blue-700 border-blue-100",
        "Technical Interview": "bg-purple-50 text-purple-700 border-purple-100",
        "Manager Interview": "bg-indigo-50 text-indigo-700 border-indigo-100",
        "Final Interview": "bg-emerald-50 text-emerald-700 border-emerald-100",
    })[t] || "";
const getStatusBadge = (s) =>
    ({
        Scheduled: "bg-amber-50 text-amber-700 border-amber-200",
        Completed: "bg-emerald-50 text-emerald-700 border-emerald-200",
        Cancelled: "bg-rose-50 text-rose-700 border-rose-200",
    })[s] || "";

const openModal = (type, data = null) => {
    activeModal.value = type;
    if (type === "edit" && data) {
        form.value = { ...data, panelStr: data.panel.join(", ") };
    } else {
        form.value = {
            id: null,
            candidate_name: "",
            position: "",
            type: "HR Interview",
            date: "",
            time: "",
            location: "",
            panelStr: "",
            technical_score: null,
            communication_score: null,
            problem_solving: null,
            culture_fit: null,
            comments: "",
            decision: "",
        };
    }
};
const closeModal = () => {
    activeModal.value = null;
};
const submitForm = () => {
    const panel = form.value.panelStr
        ? form.value.panelStr.split(",").map((s) => s.trim())
        : [];
    if (activeModal.value === "schedule") {
        interviews.value.push({
            ...form.value,
            id: interviews.value.length + 1,
            candidate_avatar: form.value.candidate_name
                .split(" ")
                .map((n) => n[0])
                .join("")
                .toUpperCase(),
            panel,
            status: "Scheduled",
        });
    } else {
        const idx = interviews.value.findIndex((i) => i.id === form.value.id);
        if (idx !== -1)
            interviews.value[idx] = {
                ...interviews.value[idx],
                ...form.value,
                panel,
            };
    }
    closeModal();
};
const completeInterview = (id) => {
    const i = interviews.value.find((i) => i.id === id);
    if (i) i.status = "Completed";
};
const cancelInterview = (id) => {
    const i = interviews.value.find((i) => i.id === id);
    if (i) i.status = "Cancelled";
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
