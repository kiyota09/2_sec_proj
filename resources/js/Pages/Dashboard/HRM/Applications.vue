<template>
<<<<<<< HEAD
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
                <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-slate-800 font-semibold">Recruitment</span>
              </nav>
              <h1 class="text-2xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Applications</h1>
              <p class="text-xs text-slate-500 mt-0.5">Manage all candidates who apply for open job vacancies. Track progress and build your talent database.</p>
            </div>

            <!-- Quick Actions - Right Aligned -->
            <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-3 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Add Applicant
              </button>
              <button 
                @click="exportCSV"
                class="flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
              >
                📤 Export CSV
              </button>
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

        <!-- HIRING FUNNEL -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg p-3 mb-3 backdrop-blur-sm shrink-0">
          <div class="flex items-center justify-between mb-2">
            <h3 class="text-sm font-bold text-slate-900">📊 Hiring Funnel</h3>
            <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-1 rounded-lg">Total: {{ applications.length }} applicants</span>
          </div>
          <div class="grid grid-cols-8 gap-1.5">
            <div v-for="stage in funnelStages" :key="stage.name" class="text-center group cursor-pointer">
              <div :class="[
                'rounded-lg p-2 transition-all duration-200 group-hover:shadow-lg group-hover:-translate-y-0.5',
                stage.color
              ]">
                <div class="text-base font-bold">{{ stage.count }}</div>
                <div class="text-[8px] font-semibold uppercase mt-0.5">{{ stage.name }}</div>
              </div>
            </div>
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
                placeholder="Search applicants..." 
                class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
              />
            </div>
            
            <div class="flex flex-wrap items-center gap-2">
              <select v-model="filterStatus" class="bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Statuses</option>
                <option>New</option>
                <option>Screening</option>
                <option>Shortlisted</option>
                <option>Interview Scheduled</option>
                <option>Interviewed</option>
                <option>Offer Sent</option>
                <option>Hired</option>
                <option>Rejected</option>
              </select>
              <select v-model="filterPosition" class="bg-white border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Positions</option>
                <option>Senior Software Engineer</option>
                <option>Product Manager</option>
                <option>Sales Manager</option>
              </select>
            </div>
          </div>
        </div>

        <!-- APPLICATION CARDS GRID - FULL HEIGHT -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden flex-1 flex flex-col min-h-0">
          <div class="flex-1 overflow-auto p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
              <div
                v-for="app in filteredApplications"
                :key="app.id"
                class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group"
              >
                <div class="p-4 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                  <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-3">
                      <div
                        :class="[
                          'w-10 h-10 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg transition-all duration-300 group-hover:scale-110',
                          getStatusColor(app.status),
                        ]"
                      >
                        {{ app.avatar }}
                      </div>
                      <div>
                        <h3 class="text-sm font-bold text-slate-900">{{ app.name }}</h3>
                        <span class="text-[9px] font-mono text-slate-400">{{ app.applicant_id }}</span>
                      </div>
                    </div>
                    <span
                      :class="[
                        'inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold border shadow-sm',
                        getStatusBadge(app.status),
                      ]"
                    >{{ app.status }}</span>
                  </div>
                  <p class="text-xs text-slate-500">
                    Applied for: <strong class="text-slate-700">{{ app.position }}</strong>
                  </p>
                </div>

                <div class="p-4 space-y-2.5">
                  <div class="grid grid-cols-2 gap-2">
                    <div class="p-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-lg text-xs shadow-sm">
                      <span class="text-slate-400">Source</span>
                      <p class="font-semibold text-slate-800 text-sm">{{ app.source }}</p>
                    </div>
                    <div class="p-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-lg text-xs shadow-sm">
                      <span class="text-slate-400">Expected Salary</span>
                      <p class="font-semibold text-slate-800 text-sm">{{ app.expected_salary }}</p>
                    </div>
                  </div>
                  <div class="space-y-1 text-xs">
                    <div class="flex justify-between">
                      <span class="text-slate-500">📧</span>
                      <span class="text-slate-700">{{ app.email }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-slate-500">📱</span>
                      <span class="text-slate-700">{{ app.phone }}</span>
                    </div>
                    <div class="flex justify-between">
                      <span class="text-slate-500">🎓</span>
                      <span class="text-slate-700">{{ app.education }}</span>
                    </div>
                  </div>
                  <div class="flex flex-wrap gap-1">
                    <span
                      v-for="skill in app.skills.split(',').slice(0, 3)"
                      :key="skill.trim()"
                      class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 rounded-lg text-[8px] font-medium shadow-sm"
                    >{{ skill.trim() }}</span>
                  </div>
                </div>

                <div class="px-4 py-2.5 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
                  <button
                    @click="openModal('edit', app)"
                    class="flex-1 px-3 py-1.5 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                  >
                    👁️ View
                  </button>
                  <button
                    @click="advanceStage(app)"
                    class="flex-1 px-3 py-1.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-lg text-[10px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                  >
                    ➡️ Advance
                  </button>
                  <button
                    @click="rejectApplicant(app.id)"
                    class="p-1.5 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-rose-50 hover:to-rose-100 hover:text-rose-600 hover:border-rose-200 text-slate-600 rounded-lg transition-all duration-200 shadow-sm hover:shadow-md"
                  >
                    ✕
                  </button>
                </div>
              </div>

              <!-- Empty State -->
              <div v-if="filteredApplications.length === 0" class="col-span-full">
                <div class="text-center py-12 bg-white rounded-xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
                  <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-3 shadow-inner">
                    <span class="text-3xl">👤</span>
                  </div>
                  <h3 class="text-base font-bold text-slate-900 mb-1">No Applications Found</h3>
                  <p class="text-xs text-slate-500 mb-4">Start adding applicants to build your talent pipeline.</p>
                  <button
                    @click="openModal('create')"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Applicant
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer with record count -->
        <div class="mt-2 text-xs text-slate-400 shrink-0">
          Showing {{ filteredApplications.length }} {{ filteredApplications.length === 1 ? 'applicant' : 'applicants' }}
        </div>

        <!-- MODAL -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent shrink-0">
              <div>
                <h3 class="text-sm font-bold text-slate-900">
                  {{ activeModal === 'create' ? 'Add Applicant' : 'View Applicant' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Manage applicant information and documents.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>

            <div class="flex-1 overflow-y-auto p-5 space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Full Name</label>
                  <input v-model="form.name" type="text" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label>
                  <input v-model="form.email" type="email" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Phone</label>
                  <input v-model="form.phone" type="text" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Source</label>
                  <select v-model="form.source" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                    <option>LinkedIn</option>
                    <option>Job Board</option>
                    <option>Referral</option>
                    <option>Direct</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Position Applied</label>
                  <input v-model="form.position" type="text" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Expected Salary</label>
                  <input v-model="form.expected_salary" type="text" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Experience</label>
                  <input v-model="form.experience" type="text" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Education</label>
                  <input v-model="form.education" type="text" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Skills</label>
                <input v-model="form.skills" type="text" placeholder="e.g., Python, AWS, Leadership" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
              </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3 shrink-0">
              <button @click="closeModal" class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                Cancel
              </button>
              <button @click="submitForm" class="px-4 py-2 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5">
                Save
              </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
=======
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
                                Applications
                            </h1>
                            <p class="text-sm text-slate-500 mt-1.5">
                                Manage all candidates who apply for open job
                                vacancies. Track progress and build your talent
                                database.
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
                                Add Applicant
                            </button>
                            <button
                                @click="exportCSV"
                                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                📤 Export CSV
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

                <!-- HIRING FUNNEL -->
                <div
                    class="bg-white rounded-2xl border border-slate-200/60 shadow-lg p-6 mb-8 backdrop-blur-sm"
                >
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-lg font-bold text-slate-900">
                            📊 Hiring Funnel
                        </h3>
                        <span
                            class="text-xs text-slate-400 bg-slate-100 px-3 py-1.5 rounded-lg"
                            >Total: {{ applications.length }} applicants</span
                        >
                    </div>
                    <div class="grid grid-cols-8 gap-2">
                        <div
                            v-for="stage in funnelStages"
                            :key="stage.name"
                            class="text-center group cursor-pointer"
                        >
                            <div
                                :class="[
                                    'rounded-xl p-3 transition-all duration-200 group-hover:shadow-lg group-hover:-translate-y-0.5',
                                    stage.color,
                                ]"
                            >
                                <div class="text-lg font-bold">
                                    {{ stage.count }}
                                </div>
                                <div
                                    class="text-[9px] font-semibold uppercase mt-1"
                                >
                                    {{ stage.name }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- APPLICATION CARDS GRID -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8"
                >
                    <div
                        v-for="app in filteredApplications"
                        :key="app.id"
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
                                            getStatusColor(app.status),
                                        ]"
                                    >
                                        {{ app.avatar }}
                                    </div>
                                    <div>
                                        <h3
                                            class="text-sm font-bold text-slate-900"
                                        >
                                            {{ app.name }}
                                        </h3>
                                        <span
                                            class="text-[10px] font-mono text-slate-400"
                                            >{{ app.applicant_id }}</span
                                        >
                                    </div>
                                </div>
                                <span
                                    :class="[
                                        'inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                                        getStatusBadge(app.status),
                                    ]"
                                    >{{ app.status }}</span
                                >
                            </div>
                            <p class="text-xs text-slate-500">
                                Applied for:
                                <strong class="text-slate-700">{{
                                    app.position
                                }}</strong>
                            </p>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="grid grid-cols-2 gap-2">
                                <div
                                    class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-xs shadow-sm"
                                >
                                    <span class="text-slate-400">Source</span>
                                    <p class="font-semibold text-slate-800">
                                        {{ app.source }}
                                    </p>
                                </div>
                                <div
                                    class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-xs shadow-sm"
                                >
                                    <span class="text-slate-400"
                                        >Expected Salary</span
                                    >
                                    <p class="font-semibold text-slate-800">
                                        {{ app.expected_salary }}
                                    </p>
                                </div>
                            </div>
                            <div class="space-y-1.5 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">📧</span
                                    ><span class="text-slate-700">{{
                                        app.email
                                    }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">📱</span
                                    ><span class="text-slate-700">{{
                                        app.phone
                                    }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">🎓</span
                                    ><span class="text-slate-700">{{
                                        app.education
                                    }}</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                <span
                                    v-for="skill in app.skills
                                        .split(',')
                                        .slice(0, 3)"
                                    :key="skill.trim()"
                                    class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 rounded-lg text-[9px] font-medium shadow-sm"
                                    >{{ skill.trim() }}</span
                                >
                            </div>
                        </div>

                        <div
                            class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2"
                        >
                            <button
                                @click="openModal('edit', app)"
                                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
                            >
                                👁️ View
                            </button>
                            <button
                                @click="advanceStage(app)"
                                class="flex-1 px-3 py-2 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 hover:to-emerald-600 text-white rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-emerald-500/25 text-center"
                            >
                                ➡️ Advance
                            </button>
                            <button
                                @click="rejectApplicant(app.id)"
                                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-rose-50 hover:to-rose-100 hover:text-rose-600 hover:border-rose-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                            >
                                ✕
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="filteredApplications.length === 0"
                        class="col-span-full"
                    >
                        <div
                            class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm"
                        >
                            <div
                                class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner"
                            >
                                <span class="text-4xl">👤</span>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">
                                No Applications Found
                            </h3>
                            <p class="text-sm text-slate-500 mb-6">
                                Start adding applicants to build your talent
                                pipeline.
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
                                Add Applicant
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
                                placeholder="Search applicants..."
                                class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                            />
                        </div>
                        <select
                            v-model="filterStatus"
                            class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                        >
                            <option value="">All Statuses</option>
                            <option>New</option>
                            <option>Screening</option>
                            <option>Shortlisted</option>
                            <option>Interview Scheduled</option>
                            <option>Interviewed</option>
                            <option>Offer Sent</option>
                            <option>Hired</option>
                            <option>Rejected</option>
                        </select>
                        <select
                            v-model="filterPosition"
                            class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                        >
                            <option value="">All Positions</option>
                            <option>Senior Software Engineer</option>
                            <option>Product Manager</option>
                            <option>Sales Manager</option>
                        </select>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500"
                                >
                                    <th class="py-3 px-5">Applicant</th>
                                    <th class="py-3 px-5">Position</th>
                                    <th class="py-3 px-5">Source</th>
                                    <th class="py-3 px-5">Experience</th>
                                    <th class="py-3 px-5 text-center">
                                        Status
                                    </th>
                                    <th class="py-3 px-5">Applied Date</th>
                                    <th class="py-3 px-5 text-right">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr
                                    v-for="app in filteredApplications"
                                    :key="app.id"
                                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                                >
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                :class="[
                                                    'w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-xs shadow-md',
                                                    getStatusColor(app.status),
                                                ]"
                                            >
                                                {{ app.avatar }}
                                            </div>
                                            <div>
                                                <div
                                                    class="text-xs font-bold text-slate-900"
                                                >
                                                    {{ app.name }}
                                                </div>
                                                <div
                                                    class="text-[10px] text-slate-400"
                                                >
                                                    {{ app.email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="text-xs text-slate-700">
                                            {{ app.position }}
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ app.department }}
                                        </div>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs text-slate-700">{{
                                            app.source
                                        }}</span>
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs text-slate-700">{{
                                            app.experience
                                        }}</span>
                                    </td>
                                    <td class="py-3 px-5 text-center">
                                        <span
                                            :class="[
                                                'inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                                                getStatusBadge(app.status),
                                            ]"
                                            >{{ app.status }}</span
                                        >
                                    </td>
                                    <td class="py-3 px-5">
                                        <span class="text-xs text-slate-500">{{
                                            app.applied_date
                                        }}</span>
                                    </td>
                                    <td class="py-3 px-5">
                                        <div class="flex justify-end gap-1">
                                            <button
                                                @click="openModal('edit', app)"
                                                class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all"
                                            >
                                                👁️
                                            </button>
                                            <button
                                                @click="advanceStage(app)"
                                                class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all"
                                            >
                                                ➡️
                                            </button>
                                            <button
                                                @click="rejectApplicant(app.id)"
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
                                            ? "Add Applicant"
                                            : "View Applicant"
                                    }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Manage applicant information and documents.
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
                                        >Full Name</label
                                    ><input
                                        v-model="form.name"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Email</label
                                    ><input
                                        v-model="form.email"
                                        type="email"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Phone</label
                                    ><input
                                        v-model="form.phone"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Source</label
                                    ><select
                                        v-model="form.source"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"
                                    >
                                        <option>LinkedIn</option>
                                        <option>Job Board</option>
                                        <option>Referral</option>
                                        <option>Direct</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Position Applied</label
                                    ><input
                                        v-model="form.position"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Expected Salary</label
                                    ><input
                                        v-model="form.expected_salary"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Experience</label
                                    ><input
                                        v-model="form.experience"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-slate-600 mb-1.5"
                                        >Education</label
                                    ><input
                                        v-model="form.education"
                                        type="text"
                                        class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                                    />
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-slate-600 mb-1.5"
                                    >Skills</label
                                ><input
                                    v-model="form.skills"
                                    type="text"
                                    placeholder="e.g., Python, AWS, Leadership"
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
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
>>>>>>> master
</template>

<script setup>
import { ref, computed } from "vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";

const activeModal = ref(null);
const searchQuery = ref("");
const filterStatus = ref("");
const filterPosition = ref("");

const applications = ref([
    {
        id: 1,
        applicant_id: "APP-2026-001",
        name: "John Smith",
        avatar: "JS",
        email: "john.smith@email.com",
        phone: "+1 555-0101",
        address: "New York, NY",
        position: "Senior Software Engineer",
        department: "Engineering",
        source: "LinkedIn",
        expected_salary: "$95,000",
        experience: "6 years",
        education: "BS Computer Science",
        skills: "Python, AWS, React, Docker",
        applied_date: "2026-07-01",
        status: "Shortlisted",
    },
    {
        id: 2,
        applicant_id: "APP-2026-002",
        name: "Maria Garcia",
        avatar: "MG",
        email: "maria.g@email.com",
        phone: "+1 555-0102",
        address: "San Francisco, CA",
        position: "Product Manager",
        department: "Engineering",
        source: "Referral",
        expected_salary: "$110,000",
        experience: "4 years",
        education: "MBA",
        skills: "Product Strategy, JIRA, Agile",
        applied_date: "2026-07-03",
        status: "Interview Scheduled",
    },
    {
        id: 3,
        applicant_id: "APP-2026-003",
        name: "Alex Chen",
        avatar: "AC",
        email: "alex.chen@email.com",
        phone: "+1 555-0103",
        address: "Austin, TX",
        position: "Senior Software Engineer",
        department: "Engineering",
        source: "Job Board",
        expected_salary: "$90,000",
        experience: "5 years",
        education: "MS Software Engineering",
        skills: "Java, Spring, Microservices",
        applied_date: "2026-07-05",
        status: "New",
    },
    {
        id: 4,
        applicant_id: "APP-2026-004",
        name: "Sarah Wilson",
        avatar: "SW",
        email: "sarah.w@email.com",
        phone: "+1 555-0104",
        address: "Chicago, IL",
        position: "Sales Manager",
        department: "Sales",
        source: "Direct",
        expected_salary: "$100,000",
        experience: "7 years",
        education: "BS Marketing",
        skills: "Salesforce, CRM, Leadership",
        applied_date: "2026-07-08",
        status: "Hired",
    },
]);

const form = ref({
    id: null,
    name: "",
    email: "",
    phone: "",
    position: "",
    department: "",
    source: "LinkedIn",
    expected_salary: "",
    experience: "",
    education: "",
    skills: "",
});

const metrics = computed(() => {
    const total = applications.value.length;
    const shortlisted = applications.value.filter(
        (a) => a.status === "Shortlisted",
    ).length;
    const hired = applications.value.filter((a) => a.status === "Hired").length;
    return [
        {
            label: "Total Applications",
            value: total,
            icon: "👥",
            subtext: "All candidates",
        },
        {
            label: "Shortlisted",
            value: shortlisted,
            icon: "⭐",
            subtext: "Top candidates",
        },
        {
            label: "Hired",
            value: hired,
            icon: "🎉",
            subtext: "Successful hires",
        },
        {
            label: "Conversion Rate",
            value: Math.round((hired / total) * 100) + "%",
            icon: "📈",
            subtext: "Application to hire",
        },
    ];
});

const funnelStages = computed(() => [
    {
        name: "New",
        count: applications.value.filter((a) => a.status === "New").length,
        color: "bg-gradient-to-br from-slate-100 to-slate-200 text-slate-700",
    },
    {
        name: "Screening",
        count: applications.value.filter((a) => a.status === "Screening")
            .length,
        color: "bg-gradient-to-br from-blue-50 to-blue-100 text-blue-700",
    },
    {
        name: "Shortlisted",
        count: applications.value.filter((a) => a.status === "Shortlisted")
            .length,
        color: "bg-gradient-to-br from-indigo-50 to-indigo-100 text-indigo-700",
    },
    {
        name: "Interview",
        count: applications.value.filter((a) =>
            ["Interview Scheduled", "Interviewed"].includes(a.status),
        ).length,
        color: "bg-gradient-to-br from-amber-50 to-amber-100 text-amber-700",
    },
    {
        name: "Offer",
        count: applications.value.filter((a) => a.status === "Offer Sent")
            .length,
        color: "bg-gradient-to-br from-purple-50 to-purple-100 text-purple-700",
    },
    {
        name: "Hired",
        count: applications.value.filter((a) => a.status === "Hired").length,
        color: "bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-700",
    },
    {
        name: "Rejected",
        count: applications.value.filter((a) => a.status === "Rejected").length,
        color: "bg-gradient-to-br from-rose-50 to-rose-100 text-rose-700",
    },
    {
        name: "Withdrawn",
        count: applications.value.filter((a) => a.status === "Withdrawn")
            .length,
        color: "bg-gradient-to-br from-slate-200 to-slate-300 text-slate-500",
    },
]);

const filteredApplications = computed(() => {
    return applications.value.filter((a) => {
        const matchesSearch =
            !searchQuery.value ||
            a.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            a.email.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus =
            !filterStatus.value || a.status === filterStatus.value;
        const matchesPosition =
            !filterPosition.value || a.position === filterPosition.value;
        return matchesSearch && matchesStatus && matchesPosition;
    });
});

const getStatusColor = (s) =>
    ({
        New: "bg-gradient-to-br from-slate-400 to-slate-500",
        Screening: "bg-gradient-to-br from-blue-400 to-blue-500",
        Shortlisted: "bg-gradient-to-br from-indigo-500 to-indigo-600",
        "Interview Scheduled": "bg-gradient-to-br from-amber-500 to-amber-600",
        Interviewed: "bg-gradient-to-br from-amber-600 to-amber-700",
        "Offer Sent": "bg-gradient-to-br from-purple-500 to-purple-600",
        Hired: "bg-gradient-to-br from-emerald-500 to-emerald-600",
        Rejected: "bg-gradient-to-br from-rose-400 to-rose-500",
        Withdrawn: "bg-gradient-to-br from-slate-300 to-slate-400",
    })[s] || "bg-gradient-to-br from-slate-400 to-slate-500";
const getStatusBadge = (s) =>
    ({
        New: "bg-slate-50 text-slate-700 border-slate-200",
        Screening: "bg-blue-50 text-blue-700 border-blue-200",
        Shortlisted: "bg-indigo-50 text-indigo-700 border-indigo-200",
        "Interview Scheduled": "bg-amber-50 text-amber-700 border-amber-200",
        Interviewed: "bg-amber-50 text-amber-700 border-amber-200",
        "Offer Sent": "bg-purple-50 text-purple-700 border-purple-200",
        Hired: "bg-emerald-50 text-emerald-700 border-emerald-200",
        Rejected: "bg-rose-50 text-rose-700 border-rose-200",
        Withdrawn: "bg-slate-50 text-slate-500 border-slate-200",
    })[s] || "";

const openModal = (type, data = null) => {
    activeModal.value = type;
    if (type === "edit" && data) form.value = { ...data };
    else if (type === "create")
        form.value = {
            id: null,
            name: "",
            email: "",
            phone: "",
            position: "",
            department: "",
            source: "LinkedIn",
            expected_salary: "",
            experience: "",
            education: "",
            skills: "",
        };
};
const closeModal = () => {
    activeModal.value = null;
};
const submitForm = () => {
    if (activeModal.value === "create") {
        applications.value.push({
            ...form.value,
            id: applications.value.length + 1,
            applicant_id: "APP-2026-00" + (applications.value.length + 1),
            avatar: form.value.name
                .split(" ")
                .map((n) => n[0])
                .join("")
                .toUpperCase(),
            status: "New",
            applied_date: new Date().toISOString().split("T")[0],
        });
    }
    closeModal();
};
const advanceStage = (app) => {
    const stages = [
        "New",
        "Screening",
        "Shortlisted",
        "Interview Scheduled",
        "Interviewed",
        "Offer Sent",
        "Hired",
    ];
    const idx = stages.indexOf(app.status);
    if (idx < stages.length - 1) app.status = stages[idx + 1];
};
const rejectApplicant = (id) => {
    const a = applications.value.find((a) => a.id === id);
    if (a) a.status = "Rejected";
};
const exportCSV = () => {
    alert("Exporting applications to CSV...");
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
<<<<<<< HEAD
</style>
=======
</style>
>>>>>>> master
