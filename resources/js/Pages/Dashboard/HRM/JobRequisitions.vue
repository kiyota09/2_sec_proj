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
                                Job Requisitions
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Internal requests to hire for new or vacant
                                positions. Requisitions must be approved before
                                recruitment begins.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                @click="openModal('create')"
                                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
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
                                Create Requisition
                            </button>
                            <button
                                @click="showArchived = !showArchived"
                                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                📦
                                {{
                                    showArchived
                                        ? "Active"
                                        : "Archived (" + archivedCount + ")"
                                }}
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

                <!-- REQUISITION CARDS GRID -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8"
                >
                    <div
                        v-for="req in filteredRequisitions"
                        :key="req.id"
                        :class="[
                            'bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                            getStatusBorder(req.status),
                        ]"
                    >
                        <!-- Card Header -->
                        <div
                            class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent"
                        >
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        :class="[
                                            'w-12 h-12 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110 text-xl',
                                            getStatusBg(req.status),
                                        ]"
                                    >
                                        📋
                                    </div>
                                    <div>
                                        <h3
                                            class="text-sm font-bold text-slate-900"
                                        >
                                            {{ req.position }}
                                        </h3>
                                        <span
                                            class="text-[10px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded"
                                            >{{ req.code }}</span
                                        >
                                    </div>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                                        getStatusBadge(req.status),
                                    ]"
                                >
                                    <span
                                        :class="[
                                            'w-1.5 h-1.5 rounded-full',
                                            getStatusDot(req.status),
                                        ]"
                                    ></span>
                                    {{ req.status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">
                                {{ req.department }} · {{ req.branch }}
                            </p>
                        </div>

                        <!-- Card Details -->
                        <div class="p-5 space-y-3">
                            <div class="grid grid-cols-2 gap-3">
                                <div
                                    class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center shadow-sm hover:shadow-md transition-all duration-200"
                                >
                                    <span
                                        class="text-[9px] text-slate-400 uppercase block"
                                        >Vacancies</span
                                    >
                                    <span
                                        class="text-lg font-bold text-slate-800"
                                        >{{ req.vacancies }}</span
                                    >
                                </div>
                                <div
                                    class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center shadow-sm hover:shadow-md transition-all duration-200"
                                >
                                    <span
                                        class="text-[9px] text-slate-400 uppercase block"
                                        >Urgency</span
                                    >
                                    <span
                                        :class="[
                                            'text-xs font-bold',
                                            req.urgency === 'Critical'
                                                ? 'text-red-600'
                                                : req.urgency === 'High'
                                                  ? 'text-amber-600'
                                                  : 'text-slate-600',
                                        ]"
                                        >{{ req.urgency }}</span
                                    >
                                </div>
                            </div>
                            <div
                                class="space-y-2 pt-3 border-t border-slate-100"
                            >
                                <div class="flex justify-between text-xs">
                                    <span class="text-slate-500"
                                        >Hiring Manager</span
                                    ><span
                                        class="font-semibold text-slate-800"
                                        >{{ req.hiring_manager }}</span
                                    >
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-slate-500"
                                        >Salary Range</span
                                    ><span
                                        class="font-semibold text-slate-800"
                                        >{{ req.salary_range }}</span
                                    >
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-slate-500"
                                        >Cost Center</span
                                    ><span
                                        class="font-mono font-semibold text-amber-600"
                                        >{{ req.cost_center }}</span
                                    >
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                <span
                                    v-if="req.required_skills"
                                    v-for="skill in req.required_skills
                                        .split(',')
                                        .slice(0, 2)"
                                    :key="skill.trim()"
                                    class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 rounded-lg text-[9px] font-medium shadow-sm"
                                    >{{ skill.trim() }}</span
                                >
                            </div>
                        </div>

                        <!-- Approval Progress -->
                        <div class="px-5 pb-3">
                            <div class="flex items-center gap-2">
                                <div
                                    class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden shadow-inner"
                                >
                                    <div
                                        class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full shadow-lg shadow-blue-500/20 transition-all duration-500"
                                        :style="{
                                            width: getApprovalProgress(req),
                                        }"
                                    ></div>
                                </div>
                                <span
                                    class="text-[10px] font-semibold text-slate-500"
                                    >{{ getApprovalProgress(req) }}</span
                                >
                            </div>
                        </div>

                        <!-- Actions -->
                        <div
                            class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2"
                        >
                            <button
                                @click="openModal('edit', req)"
                                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                            >
                                ✏️ Edit
                            </button>
                            <button
                                v-if="req.status === 'Pending Approval'"
                                @click="approveReq(req.id)"
                                class="flex-1 px-3 py-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                            >
                                ✓ Approve
                            </button>
                            <button
                                v-if="req.status === 'Pending Approval'"
                                @click="rejectReq(req.id)"
                                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-rose-50 hover:to-rose-100 hover:text-rose-600 hover:border-rose-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                            >
                                ✕
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="filteredRequisitions.length === 0"
                        class="col-span-full"
                    >
                        <div
                            class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm"
                        >
                            <div
                                class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner"
                            >
                                <span class="text-4xl">📋</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                No Requisitions Found
                            </h3>
                            <p class="text-sm text-slate-500 mb-6">
                                Create your first job requisition to start the
                                hiring process.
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
                                Create Requisition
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
                                placeholder="Search requisitions..."
                                class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            />
                        </div>
                        <select
                            v-model="filterStatus"
                            class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                        >
                            <option value="">All Statuses</option>
                            <option>Pending Approval</option>
                            <option>Approved</option>
                            <option>Rejected</option>
                            <option>Filled</option>
                            <option>Closed</option>
                        </select>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500"
                                >
                                    <th class="py-3 px-5">Requisition</th>
                                    <th class="py-3 px-5">Position Details</th>
                                    <th class="py-3 px-5">Hiring Manager</th>
                                    <th class="py-3 px-5 text-center">
                                        Vacancies
                                    </th>
                                    <th class="py-3 px-5">Salary Range</th>
                                    <th class="py-3 px-5 text-center">
                                        Status
                                    </th>
                                    <th class="py-3 px-5 text-center">
                                        Approval
                                    </th>
                                    <th class="py-3 px-5 text-right">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="req in filteredRequisitions"
                                    :key="req.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                                >
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner"
                                            >
                                                <span class="text-sm">📋</span>
                                            </div>
                                            <div>
                                                <div
                                                    class="text-xs font-bold text-slate-900"
                                                >
                                                    {{ req.position }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-slate-400 font-mono"
                                                >
                                                    {{ req.code }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="text-xs text-slate-700">
                                            {{ req.department }}
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ req.branch }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span
                                            class="text-xs font-semibold text-slate-800"
                                            >{{ req.hiring_manager }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            class="text-xs font-bold text-slate-800"
                                            >{{ req.vacancies }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <span
                                            class="text-xs font-mono text-slate-700"
                                            >{{ req.salary_range }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            :class="[
                                                'inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                                                getStatusBadge(req.status),
                                            ]"
                                            >{{ req.status }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <div
                                            class="w-20 h-1.5 bg-slate-100 rounded-full overflow-hidden shadow-inner"
                                        >
                                            <div
                                                class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full"
                                                :style="{
                                                    width: getApprovalProgress(
                                                        req,
                                                    ),
                                                }"
                                            ></div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="flex justify-end gap-1">
                                            <button
                                                @click="openModal('edit', req)"
                                                class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all"
                                            >
                                                ✏️
                                            </button>
                                            <button
                                                v-if="
                                                    req.status ===
                                                    'Pending Approval'
                                                "
                                                @click="approveReq(req.id)"
                                                class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all"
                                            >
                                                ✓
                                            </button>
                                            <button
                                                v-if="
                                                    req.status ===
                                                    'Pending Approval'
                                                "
                                                @click="rejectReq(req.id)"
                                                class="p-1.5 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-600 transition-all"
                                            >
                                                ✕
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- REPORTS -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-8">
                    <button
                        v-for="report in reports"
                        :key="report.name"
                        @click="generateReport(report.name)"
                        class="p-5 bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm text-left group"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <div
                                class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner group-hover:from-blue-100 group-hover:to-blue-200 transition-all"
                            >
                                <span class="text-xl">{{ report.icon }}</span>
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
                            {{ report.name }}
                        </h4>
                        <p class="text-xs text-slate-500 mt-1">
                            {{ report.desc }}
                        </p>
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
                                            ? "Create Job Requisition"
                                            : "Edit Requisition"
                                    }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Define position, approval workflow, and
                                    hiring details.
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

                        <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
                            <div>
                                <h4
                                    class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"
                                >
                                    <span
                                        class="w-1 h-4 bg-blue-500 rounded-full"
                                    ></span
                                    >Position Information
                                </h4>
                                <div class="grid grid-cols-2 gap-4">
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
                                        ><select
                                            v-model="form.department"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                                        >
                                            <option>Engineering</option>
                                            <option>Sales</option>
                                            <option>HR</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Branch</label
                                        ><input
                                            v-model="form.branch"
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Business Unit</label
                                        ><input
                                            v-model="form.business_unit"
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Hiring Manager</label
                                        ><input
                                            v-model="form.hiring_manager"
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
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
                                            >Number of Vacancies</label
                                        ><input
                                            v-model="form.vacancies"
                                            type="number"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Salary Range</label
                                        ><input
                                            v-model="form.salary_range"
                                            type="text"
                                            placeholder="e.g., $60k - $85k"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Cost Center</label
                                        ><input
                                            v-model="form.cost_center"
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="border-t border-slate-100 pt-5">
                                <h4
                                    class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"
                                >
                                    <span
                                        class="w-1 h-4 bg-blue-500 rounded-full"
                                    ></span
                                    >Recruitment Details
                                </h4>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Hiring Reason</label
                                        ><input
                                            v-model="form.hiring_reason"
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Urgency</label
                                        ><select
                                            v-model="form.urgency"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                                        >
                                            <option>Normal</option>
                                            <option>High</option>
                                            <option>Critical</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Preferred Start Date</label
                                        ><input
                                            v-model="form.preferred_start_date"
                                            type="date"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Required Experience</label
                                        ><input
                                            v-model="form.required_experience"
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Required Skills</label
                                        ><input
                                            v-model="form.required_skills"
                                            type="text"
                                            placeholder="e.g., Python, AWS"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
                                    <div>
                                        <label
                                            class="block text-xs font-semibold text-slate-600 mb-1.5"
                                            >Required Certifications</label
                                        ><input
                                            v-model="
                                                form.required_certifications
                                            "
                                            type="text"
                                            class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200"
                                        />
                                    </div>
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
                                Save Requisition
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

const showArchived = ref(false);
const activeModal = ref(null);
const searchQuery = ref("");
const filterStatus = ref("");

const requisitions = ref([
    {
        id: 1,
        code: "REQ-2026-001",
        position: "Senior Software Engineer",
        department: "Engineering",
        branch: "HQ",
        business_unit: "Core Systems",
        hiring_manager: "Sarah Connor",
        employment_type: "Regular",
        vacancies: 2,
        salary_range: "$85,000 - $120,000",
        cost_center: "CC-401",
        hiring_reason: "New Project",
        urgency: "High",
        preferred_start_date: "2026-08-01",
        required_experience: "5+ years",
        required_skills: "Python, AWS, Docker",
        required_certifications: "AWS Solutions Architect",
        status: "Approved",
        approval_progress: 100,
    },
    {
        id: 2,
        code: "REQ-2026-002",
        position: "Product Manager",
        department: "Engineering",
        branch: "HQ",
        business_unit: "Core Systems",
        hiring_manager: "Mark Rivera",
        employment_type: "Regular",
        vacancies: 1,
        salary_range: "$95,000 - $135,000",
        cost_center: "CC-401",
        hiring_reason: "Expansion",
        urgency: "Critical",
        preferred_start_date: "2026-07-15",
        required_experience: "3+ years",
        required_skills: "Product Strategy, JIRA, SQL",
        required_certifications: "PMP",
        status: "Pending Approval",
        approval_progress: 60,
    },
    {
        id: 3,
        code: "REQ-2026-003",
        position: "Sales Manager",
        department: "Sales",
        branch: "Asia",
        business_unit: "Commercial",
        hiring_manager: "Vikram Patel",
        employment_type: "Regular",
        vacancies: 1,
        salary_range: "$90,000 - $130,000",
        cost_center: "CC-910",
        hiring_reason: "Replacement",
        urgency: "Normal",
        preferred_start_date: "2026-09-01",
        required_experience: "5+ years",
        required_skills: "Salesforce, CRM",
        required_certifications: "Certified Sales Professional",
        status: "Rejected",
        approval_progress: 30,
    },
    {
        id: 4,
        code: "REQ-2026-004",
        position: "QA Engineer",
        department: "Engineering",
        branch: "HQ",
        business_unit: "Core Systems",
        hiring_manager: "Alan Turing",
        employment_type: "Regular",
        vacancies: 3,
        salary_range: "$65,000 - $90,000",
        cost_center: "CC-402",
        hiring_reason: "Team Growth",
        urgency: "High",
        preferred_start_date: "2026-08-15",
        required_experience: "2+ years",
        required_skills: "Selenium, Cypress",
        required_certifications: "ISTQB",
        status: "Filled",
        approval_progress: 100,
    },
]);

const form = ref({
    id: null,
    position: "",
    department: "",
    branch: "HQ",
    business_unit: "",
    hiring_manager: "",
    employment_type: "Regular",
    vacancies: 1,
    salary_range: "",
    cost_center: "",
    hiring_reason: "",
    urgency: "Normal",
    preferred_start_date: "",
    required_experience: "",
    required_skills: "",
    required_certifications: "",
});

const metrics = computed(() => {
    const pending = requisitions.value.filter(
        (r) => r.status === "Pending Approval",
    ).length;
    const approved = requisitions.value.filter(
        (r) => r.status === "Approved",
    ).length;
    const totalVacancies = requisitions.value.reduce(
        (a, r) => a + r.vacancies,
        0,
    );
    return [
        {
            label: "Total Requisitions",
            value: requisitions.value.length,
            icon: "📋",
            subtext: "All requests",
        },
        {
            label: "Pending Approval",
            value: pending,
            icon: "⏳",
            subtext: "Awaiting review",
        },
        {
            label: "Approved",
            value: approved,
            icon: "✅",
            subtext: "Ready for recruitment",
        },
        {
            label: "Open Vacancies",
            value: totalVacancies,
            icon: "🎯",
            subtext: "Positions to fill",
        },
    ];
});

const archivedCount = computed(
    () => requisitions.value.filter((r) => r.status === "Closed").length,
);

const filteredRequisitions = computed(() => {
    return requisitions.value.filter((r) => {
        const matchesSearch =
            !searchQuery.value ||
            r.position
                .toLowerCase()
                .includes(searchQuery.value.toLowerCase()) ||
            r.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus =
            !filterStatus.value || r.status === filterStatus.value;
        const matchesArchive = showArchived.value
            ? r.status === "Closed"
            : r.status !== "Closed";
        return matchesSearch && matchesStatus && matchesArchive;
    });
});

const reports = [
    { name: "Open Requisitions", icon: "📋", desc: "View all active requests" },
    { name: "By Department", icon: "🏢", desc: "Hiring requests per unit" },
    { name: "Hiring Costs", icon: "💰", desc: "Budget analysis" },
    { name: "Approval Time", icon: "⏱️", desc: "Cycle time metrics" },
];

const getStatusBorder = (s) =>
    ({
        "Pending Approval": "border-amber-200/60",
        Approved: "border-emerald-200/60",
        Rejected: "border-rose-200/60",
        Filled: "border-blue-200/60",
        Closed: "border-slate-300/60",
    })[s] || "border-slate-200/60";
const getStatusBg = (s) =>
    ({
        "Pending Approval":
            "bg-gradient-to-br from-amber-50 to-amber-100 text-amber-600 shadow-amber-200/20",
        Approved:
            "bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-600 shadow-emerald-200/20",
        Rejected:
            "bg-gradient-to-br from-rose-50 to-rose-100 text-rose-600 shadow-rose-200/20",
        Filled: "bg-gradient-to-br from-blue-50 to-blue-100 text-blue-600 shadow-blue-200/20",
        Closed: "bg-gradient-to-br from-slate-100 to-slate-200 text-slate-500",
    })[s] || "bg-gradient-to-br from-slate-50 to-slate-100";
const getStatusBadge = (s) =>
    ({
        "Pending Approval": "bg-amber-50 text-amber-700 border-amber-200",
        Approved: "bg-emerald-50 text-emerald-700 border-emerald-200",
        Rejected: "bg-rose-50 text-rose-700 border-rose-200",
        Filled: "bg-blue-50 text-blue-700 border-blue-200",
        Closed: "bg-slate-100 text-slate-500 border-slate-200",
    })[s] || "";
const getStatusDot = (s) =>
    ({
        "Pending Approval":
            "bg-amber-500 animate-pulse shadow-lg shadow-amber-500/30",
        Approved: "bg-emerald-500 shadow-lg shadow-emerald-500/30",
        Rejected: "bg-rose-500",
        Filled: "bg-blue-500",
        Closed: "bg-slate-400",
    })[s] || "bg-slate-400";
const getApprovalProgress = (r) => r.approval_progress + "%";

const openModal = (type, data = null) => {
    activeModal.value = type;
    if (type === "edit" && data) form.value = { ...data };
    else if (type === "create")
        form.value = {
            id: null,
            position: "",
            department: "",
            branch: "HQ",
            business_unit: "",
            hiring_manager: "",
            employment_type: "Regular",
            vacancies: 1,
            salary_range: "",
            cost_center: "",
            hiring_reason: "",
            urgency: "Normal",
            preferred_start_date: "",
            required_experience: "",
            required_skills: "",
            required_certifications: "",
        };
};
const closeModal = () => {
    activeModal.value = null;
};
const submitForm = () => {
    if (activeModal.value === "create") {
        requisitions.value.push({
            ...form.value,
            id: requisitions.value.length + 1,
            code: "REQ-2026-00" + (requisitions.value.length + 1),
            status: "Pending Approval",
            approval_progress: 0,
        });
    }
    closeModal();
};
const approveReq = (id) => {
    const r = requisitions.value.find((r) => r.id === id);
    if (r) {
        r.status = "Approved";
        r.approval_progress = 100;
    }
};
const rejectReq = (id) => {
    const r = requisitions.value.find((r) => r.id === id);
    if (r) {
        r.status = "Rejected";
        r.approval_progress = 30;
    }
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
