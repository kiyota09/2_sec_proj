<template>
  <AuthenticatedLayout>
    <div class="flex min-h-screen bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50">
      
      <Hrsidebar />

      <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative">
        
        <!-- Subtle Background Pattern -->
        <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"></div>
        
        <!-- Professional Header -->
        <header class="mb-6 relative">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
              <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="hover:text-slate-700 cursor-pointer transition-colors">Recruitment</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-800 font-semibold">Job Postings</span>
              </nav>
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Job Postings</h1>
              <p class="text-sm text-slate-500 mt-1.5">Create, publish, and manage job advertisements. Connect positions with recruitment to attract qualified applicants.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <button @click="openModal('create')" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Job Posting
              </button>
              <button @click="exportReport" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium shadow-sm hover:shadow-md transition-all">
                📤 Export Report
              </button>
            </div>
          </div>
        </header>

        <!-- KPI METRICS ROW -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3 mb-6">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer"
               @click="quickFilter(metric.filter)">
            <div class="flex items-center justify-between mb-2">
              <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div :class="['w-8 h-8 rounded-lg flex items-center justify-center shadow-inner', metric.bg]">
                <span class="text-sm">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-xl font-bold" :class="metric.color">{{ metric.value }}</div>
          </div>
        </div>

        <!-- SEARCH & FILTERS -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm p-4 mb-6">
          <div class="flex flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px]">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
              <input v-model="searchQuery" type="text" placeholder="Search by title, position, department..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm" />
            </div>
            <select v-model="filterStatus" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 shadow-sm cursor-pointer">
              <option value="">All Statuses</option>
              <option>Draft</option><option>Published</option><option>Closed</option><option>Filled</option><option>Cancelled</option><option>Archived</option>
            </select>
            <select v-model="filterDepartment" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 shadow-sm cursor-pointer">
              <option value="">All Departments</option>
              <option>Engineering</option><option>Sales</option><option>HR</option><option>Finance</option>
            </select>
            <select v-model="filterPosition" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 shadow-sm cursor-pointer">
              <option value="">All Positions</option>
              <option>Senior Software Engineer</option><option>Product Manager</option><option>Sales Manager</option>
            </select>
            <select v-model="filterRecruiter" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 shadow-sm cursor-pointer">
              <option value="">All Recruiters</option>
              <option>Emily Parker</option><option>Sarah Connor</option>
            </select>
          </div>
        </div>

        <!-- JOB POSTING CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">
          
          <div v-for="posting in filteredPostings" :key="posting.id" 
               :class="['bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                 getStatusBorderClass(posting.status)]">
            
            <!-- Card Header -->
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div :class="['w-12 h-12 rounded-xl flex items-center justify-center shadow-lg text-xl', getStatusBgClass(posting.status)]">
                    📋
                  </div>
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ posting.title }}</h3>
                    <div class="flex items-center gap-2 mt-0.5">
                      <span class="text-[10px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ posting.posting_id }}</span>
                      <span class="text-[10px] text-slate-400">{{ posting.position }}</span>
                    </div>
                  </div>
                </div>
                <span :class="['inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm flex-shrink-0', getStatusBadgeClass(posting.status)]">
                  <span :class="['w-1.5 h-1.5 rounded-full', getStatusDotClass(posting.status)]"></span>
                  {{ posting.status }}
                </span>
              </div>
            </div>

            <!-- Card Details -->
            <div class="p-5 space-y-4">
              <!-- Stats Grid -->
              <div class="grid grid-cols-3 gap-2">
                <div class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center shadow-sm">
                  <span class="text-[9px] text-slate-400 uppercase block">Vacancies</span>
                  <span class="text-sm font-bold text-slate-800">{{ posting.filled_vacancies }}/{{ posting.vacancies }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl text-center shadow-sm">
                  <span class="text-[9px] text-blue-400 uppercase block">Applicants</span>
                  <span class="text-sm font-bold text-blue-700">{{ posting.total_applications }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-100 rounded-xl text-center shadow-sm">
                  <span class="text-[9px] text-emerald-400 uppercase block">Hired</span>
                  <span class="text-sm font-bold text-emerald-700">{{ posting.hired_count }}</span>
                </div>
              </div>

              <!-- Application Funnel -->
              <div class="pt-2 border-t border-slate-100">
                <div class="flex items-center gap-1">
                  <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden flex">
                    <div class="h-full bg-blue-400" :style="{ width: getFunnelPercent(posting, 'shortlisted') }"></div>
                    <div class="h-full bg-amber-400" :style="{ width: getFunnelPercent(posting, 'interviewed') }"></div>
                    <div class="h-full bg-purple-400" :style="{ width: getFunnelPercent(posting, 'offered') }"></div>
                    <div class="h-full bg-emerald-400" :style="{ width: getFunnelPercent(posting, 'hired') }"></div>
                  </div>
                </div>
                <div class="flex justify-between text-[9px] text-slate-400 mt-1">
                  <span>Applied: {{ posting.total_applications }}</span>
                  <span>Hired: {{ posting.hired_count }}</span>
                </div>
              </div>

              <!-- Key Info -->
              <div class="space-y-1.5 text-xs">
                <div class="flex justify-between"><span class="text-slate-500">Department</span><span class="font-semibold text-slate-800">{{ posting.department }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Employment</span><span class="font-semibold text-slate-800">{{ posting.employment_type }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Recruiter</span><span class="font-semibold text-slate-800">{{ posting.recruiter }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Work Mode</span><span class="font-semibold text-slate-800">{{ posting.work_mode }}</span></div>
              </div>

              <!-- Tags -->
              <div class="flex flex-wrap gap-1.5">
                <span v-if="posting.hiring_priority" :class="['px-2 py-0.5 rounded-lg text-[9px] font-semibold',
                  posting.hiring_priority === 'Urgent' ? 'bg-rose-50 text-rose-700 border border-rose-200' :
                  posting.hiring_priority === 'High' ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                  'bg-slate-50 text-slate-600 border border-slate-200']">
                  {{ posting.hiring_priority }}
                </span>
                <span class="px-2 py-0.5 bg-slate-50 text-slate-600 border border-slate-200 rounded-lg text-[9px]">{{ posting.work_location }}</span>
              </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
              <button @click="openModal('edit', posting)" class="flex-1 px-3 py-2 bg-white border hover:bg-blue-50 hover:text-blue-700 rounded-xl text-[11px] font-semibold shadow-sm text-center">✏️ Edit</button>
              <button @click="openModal('view', posting)" class="flex-1 px-3 py-2 bg-white border hover:bg-emerald-50 hover:text-emerald-700 rounded-xl text-[11px] font-semibold shadow-sm text-center">👁️ View</button>
              <button @click="togglePostingMenu(posting.id)" class="p-2 bg-white border rounded-xl text-slate-400 hover:text-slate-600 shadow-sm relative">
                ⋮
                <div v-if="activeMenu === posting.id" class="absolute right-0 bottom-10 w-44 bg-white border border-slate-200 rounded-xl shadow-2xl z-20 py-1">
                  <button v-if="posting.status === 'Draft'" @click="publishPosting(posting.id)" class="w-full text-left px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50">✅ Publish</button>
                  <button v-if="posting.status === 'Published'" @click="closePosting(posting.id)" class="w-full text-left px-4 py-2 text-xs text-amber-600 hover:bg-amber-50">🔒 Close</button>
                  <button @click="duplicatePosting(posting)" class="w-full text-left px-4 py-2 text-xs text-blue-600 hover:bg-blue-50">📋 Duplicate</button>
                  <button @click="previewPosting(posting)" class="w-full text-left px-4 py-2 text-xs text-purple-600 hover:bg-purple-50">👁️ Preview</button>
                  <button @click="sharePosting(posting)" class="w-full text-left px-4 py-2 text-xs text-indigo-600 hover:bg-indigo-50">🔗 Share Link</button>
                  <hr class="my-1 border-slate-100" />
                  <button @click="archivePosting(posting.id)" class="w-full text-left px-4 py-2 text-xs text-slate-500 hover:bg-slate-50">📦 Archive</button>
                  <button @click="deletePosting(posting.id)" class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50">🗑️ Delete</button>
                </div>
              </button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredPostings.length === 0" class="col-span-full">
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-4xl">📋</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">No Job Postings Found</h3>
              <p class="text-sm text-slate-500 mb-6">Create your first job posting to start advertising open positions.</p>
              <button @click="openModal('create')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl text-sm font-bold shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Job Posting
              </button>
            </div>
          </div>
        </div>

        <!-- TABLE VIEW -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-4">Posting</th>
                  <th class="py-3 px-4">Position</th>
                  <th class="py-3 px-4">Department</th>
                  <th class="py-3 px-4 text-center">Vacancies</th>
                  <th class="py-3 px-4 text-center">Applications</th>
                  <th class="py-3 px-4 text-center">Status</th>
                  <th class="py-3 px-4">Recruiter</th>
                  <th class="py-3 px-4">Published</th>
                  <th class="py-3 px-4">Closing</th>
                  <th class="py-3 px-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="posting in filteredPostings" :key="posting.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs">
                  <td class="py-3 px-4">
                    <div class="flex items-center gap-2">
                      <span class="text-lg">📋</span>
                      <div>
                        <div class="font-bold text-slate-900">{{ posting.title }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ posting.posting_id }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-4 text-slate-700">{{ posting.position }}</td>
                  <td class="py-3 px-4 text-slate-600">{{ posting.department }}</td>
                  <td class="py-3 px-4 text-center font-semibold">{{ posting.filled_vacancies }}/{{ posting.vacancies }}</td>
                  <td class="py-3 px-4 text-center font-semibold text-blue-600">{{ posting.total_applications }}</td>
                  <td class="py-3 px-4 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm', getStatusBadgeClass(posting.status)]">
                      {{ posting.status }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-slate-600">{{ posting.recruiter }}</td>
                  <td class="py-3 px-4 text-slate-500">{{ posting.published_date || '—' }}</td>
                  <td class="py-3 px-4 text-slate-500">{{ posting.closing_date || '—' }}</td>
                  <td class="py-3 px-4">
                    <div class="flex justify-end gap-1">
                      <button @click="openModal('view', posting)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600">👁️</button>
                      <button @click="openModal('edit', posting)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600">✏️</button>
                      <button @click="togglePostingMenu(posting.id)" class="p-1.5 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-600 relative">
                        ⋮
                        <div v-if="activeMenu === posting.id" class="absolute right-0 top-8 w-40 bg-white border border-slate-200 rounded-xl shadow-2xl z-20 py-1">
                          <button v-if="posting.status === 'Draft'" @click="publishPosting(posting.id)" class="w-full text-left px-3 py-1.5 text-[11px] text-emerald-600 hover:bg-emerald-50">✅ Publish</button>
                          <button @click="duplicatePosting(posting)" class="w-full text-left px-3 py-1.5 text-[11px] text-blue-600 hover:bg-blue-50">📋 Duplicate</button>
                          <button @click="archivePosting(posting.id)" class="w-full text-left px-3 py-1.5 text-[11px] text-slate-500 hover:bg-slate-50">📦 Archive</button>
                        </div>
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">{{ filteredPostings.length }} postings</span>
            <div class="flex gap-1">
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">← Prev</button>
              <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold">1</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">Next →</button>
            </div>
          </div>
        </div>

        <!-- CREATE/EDIT MODAL -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent shrink-0">
              <div>
                <h3 class="text-sm font-bold text-slate-900">
                  {{ modalType === 'create' ? 'Create Job Posting' : modalType === 'view' ? 'View Job Posting' : 'Edit Job Posting' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Advertise open positions and manage recruitment campaigns.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <!-- Modal Body -->
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
              
              <!-- Section 1: Position Selection -->
              <div class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <div class="flex items-center gap-2 mb-4">
                  <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                  </div>
                  <h4 class="text-sm font-bold text-slate-800">Position Selection</h4>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Position <span class="text-rose-500">*</span></label>
                  <select v-model="form.position_id" :disabled="modalType === 'view'" @change="onPositionChange" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                    <option value="">Select Position</option>
                    <option value="1">Senior Software Engineer</option>
                    <option value="2">Product Manager</option>
                    <option value="3">Sales Manager</option>
                    <option value="4">QA Engineer</option>
                  </select>
                </div>
                <!-- Auto-filled Position Details -->
                <div v-if="form.position_id" class="mt-4 p-4 bg-white border border-slate-200 rounded-xl">
                  <h5 class="text-xs font-bold text-slate-700 mb-2">Position Details (Auto-filled)</h5>
                  <div class="grid grid-cols-2 gap-2 text-xs">
                    <div><span class="text-slate-500">Department:</span> <span class="font-semibold">{{ form.department }}</span></div>
                    <div><span class="text-slate-500">Reports To:</span> <span class="font-semibold">{{ form.reports_to }}</span></div>
                    <div><span class="text-slate-500">Salary Grade:</span> <span class="font-semibold">{{ form.salary_grade }}</span></div>
                    <div><span class="text-slate-500">Employment Type:</span> <span class="font-semibold">{{ form.employment_type }}</span></div>
                  </div>
                </div>
              </div>

              <!-- Section 2: Posting Information -->
              <div class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <div class="flex items-center gap-2 mb-4">
                  <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                  </div>
                  <h4 class="text-sm font-bold text-slate-800">Posting Information</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div class="col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Posting Title <span class="text-rose-500">*</span></label>
                    <input v-model="form.title" type="text" placeholder="e.g., Senior Software Engineer - Platform Team" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hiring Manager</label>
                    <select v-model="form.hiring_manager" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option value="">Select</option><option>Sarah Connor</option><option>Mark Rivera</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Recruiter</label>
                    <select v-model="form.recruiter" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option value="">Select</option><option>Emily Parker</option><option>John Smith</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Section 3: Recruitment Details -->
              <div class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <div class="flex items-center gap-2 mb-4">
                  <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                  </div>
                  <h4 class="text-sm font-bold text-slate-800">Recruitment Details</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Number of Vacancies</label>
                    <input v-model="form.vacancies" type="number" min="1" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hiring Priority</label>
                    <select v-model="form.hiring_priority" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option>Normal</option><option>High</option><option>Urgent</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Application Deadline</label>
                    <input v-model="form.closing_date" type="date" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Expected Start Date</label>
                    <input v-model="form.expected_start_date" type="date" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                </div>
              </div>

              <!-- Section 4: Job Information -->
              <div class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <div class="flex items-center gap-2 mb-4">
                  <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                  </div>
                  <h4 class="text-sm font-bold text-slate-800">Job Information</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Location</label>
                    <input v-model="form.work_location" type="text" placeholder="e.g., Makati HQ" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Mode</label>
                    <select v-model="form.work_mode" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option>On-site</option><option>Remote</option><option>Hybrid</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Schedule</label>
                    <input v-model="form.work_schedule" type="text" placeholder="e.g., Mon-Fri, 9AM-6PM" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Salary Visibility</label>
                    <select v-model="form.salary_visibility" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option>Show Range</option><option>Hide</option><option>Show on Application</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Section 5: Notes -->
              <div class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <div class="flex items-center gap-2 mb-4">
                  <div class="w-8 h-8 rounded-lg bg-slate-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                  </div>
                  <h4 class="text-sm font-bold text-slate-800">Additional Notes</h4>
                </div>
                <div class="space-y-3">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Recruitment Notes</label>
                    <textarea v-model="form.recruitment_notes" rows="2" placeholder="Notes visible to recruitment team..." :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs shadow-sm resize-none disabled:bg-slate-50 disabled:text-slate-400"></textarea>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Internal Notes</label>
                    <textarea v-model="form.internal_notes" rows="2" placeholder="Internal notes (not visible to applicants)..." :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs shadow-sm resize-none disabled:bg-slate-50 disabled:text-slate-400"></textarea>
                  </div>
                </div>
              </div>

              <!-- Applicant Statistics (View Mode Only) -->
              <div v-if="modalType === 'view' && form.applicant_stats" class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <h4 class="text-sm font-bold text-slate-800 mb-3">Applicant Statistics</h4>
                <div class="grid grid-cols-3 gap-3">
                  <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl text-center"><span class="text-lg font-bold text-blue-700">{{ form.applicant_stats?.total || 0 }}</span><p class="text-[10px] text-blue-500">Total</p></div>
                  <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl text-center"><span class="text-lg font-bold text-amber-700">{{ form.applicant_stats?.shortlisted || 0 }}</span><p class="text-[10px] text-amber-500">Shortlisted</p></div>
                  <div class="p-3 bg-purple-50 border border-purple-100 rounded-xl text-center"><span class="text-lg font-bold text-purple-700">{{ form.applicant_stats?.interviewed || 0 }}</span><p class="text-[10px] text-purple-500">Interviewed</p></div>
                  <div class="p-3 bg-indigo-50 border border-indigo-100 rounded-xl text-center"><span class="text-lg font-bold text-indigo-700">{{ form.applicant_stats?.offered || 0 }}</span><p class="text-[10px] text-indigo-500">Offered</p></div>
                  <div class="p-3 bg-emerald-50 border border-emerald-100 rounded-xl text-center"><span class="text-lg font-bold text-emerald-700">{{ form.applicant_stats?.hired || 0 }}</span><p class="text-[10px] text-emerald-500">Hired</p></div>
                  <div class="p-3 bg-rose-50 border border-rose-100 rounded-xl text-center"><span class="text-lg font-bold text-rose-700">{{ form.applicant_stats?.rejected || 0 }}</span><p class="text-[10px] text-rose-500">Rejected</p></div>
                </div>
              </div>

            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-between shrink-0">
              <div class="flex gap-2">
                <button v-if="modalType === 'edit'" @click="deletePosting(form.id)" class="px-4 py-2.5 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-xl text-sm font-semibold shadow-sm">🗑️ Delete</button>
              </div>
              <div class="flex items-center gap-3 ml-auto">
                <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-sm">Cancel</button>
                <button v-if="modalType !== 'view'" @click="saveAsDraft" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-sm font-bold shadow-lg">💾 Save Draft</button>
                <button v-if="modalType !== 'view'" @click="publishForm" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 text-white rounded-xl text-sm font-bold shadow-lg">✅ Publish</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed, reactive } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// State
const searchQuery = ref('');
const filterStatus = ref('');
const filterDepartment = ref('');
const filterPosition = ref('');
const filterRecruiter = ref('');
const activeModal = ref(null);
const modalType = ref('create');
const activeMenu = ref(null);

// Sample Data
const postings = ref([
  { id: 1, posting_id: 'JOB-2026-001', title: 'Senior Software Engineer - Platform Team', position: 'Senior Software Engineer', position_id: 1, department: 'Engineering', employment_type: 'Regular', reports_to: 'Director of Engineering', salary_grade: 'SG-06', vacancies: 3, filled_vacancies: 1, total_applications: 45, shortlisted: 12, interviewed: 8, offered: 3, hired_count: 1, rejected: 20, hiring_priority: 'Urgent', status: 'Published', recruiter: 'Emily Parker', hiring_manager: 'Sarah Connor', work_location: 'Makati HQ', work_mode: 'Hybrid', work_schedule: 'Mon-Fri, 9AM-6PM', salary_visibility: 'Show Range', recruitment_notes: '', internal_notes: '', closing_date: '2026-08-30', expected_start_date: '2026-09-15', published_date: '2026-07-15', updated_at: 'Jul 20, 2026' },
  { id: 2, posting_id: 'JOB-2026-002', title: 'Product Manager - Core Systems', position: 'Product Manager', position_id: 2, department: 'Engineering', employment_type: 'Regular', reports_to: 'Director of Engineering', salary_grade: 'SG-07', vacancies: 1, filled_vacancies: 0, total_applications: 28, shortlisted: 8, interviewed: 5, offered: 1, hired_count: 0, rejected: 14, hiring_priority: 'High', status: 'Published', recruiter: 'Emily Parker', hiring_manager: 'Mark Rivera', work_location: 'Makati HQ', work_mode: 'On-site', work_schedule: 'Mon-Fri, 8AM-5PM', salary_visibility: 'Show on Application', recruitment_notes: '', internal_notes: '', closing_date: '2026-08-15', expected_start_date: '2026-09-01', published_date: '2026-07-10', updated_at: 'Jul 18, 2026' },
  { id: 3, posting_id: 'JOB-2026-003', title: 'Sales Manager - Asia Pacific', position: 'Sales Manager', position_id: 3, department: 'Sales', employment_type: 'Regular', reports_to: 'VP of Sales', salary_grade: 'SG-07', vacancies: 1, filled_vacancies: 0, total_applications: 15, shortlisted: 4, interviewed: 2, offered: 0, hired_count: 0, rejected: 9, hiring_priority: 'Normal', status: 'Draft', recruiter: 'John Smith', hiring_manager: 'Vikram Patel', work_location: 'Asia HQ', work_mode: 'Remote', work_schedule: 'Flexible', salary_visibility: 'Hide', recruitment_notes: 'Need bilingual candidate', internal_notes: '', closing_date: null, expected_start_date: null, published_date: null, updated_at: 'Jul 19, 2026' },
  { id: 4, posting_id: 'JOB-2026-004', title: 'QA Engineer - Automation', position: 'QA Engineer', position_id: 4, department: 'Engineering', employment_type: 'Regular', reports_to: 'QA Lead', salary_grade: 'SG-05', vacancies: 2, filled_vacancies: 2, total_applications: 52, shortlisted: 15, interviewed: 10, offered: 3, hired_count: 2, rejected: 37, hiring_priority: 'High', status: 'Filled', recruiter: 'Emily Parker', hiring_manager: 'Alan Turing', work_location: 'Makati HQ', work_mode: 'Hybrid', work_schedule: 'Mon-Fri, 9AM-6PM', salary_visibility: 'Show Range', recruitment_notes: '', internal_notes: '', closing_date: '2026-07-01', expected_start_date: '2026-07-15', published_date: '2026-06-01', updated_at: 'Jul 15, 2026' },
  { id: 5, posting_id: 'JOB-2026-005', title: 'Frontend Developer', position: 'Frontend Developer', position_id: 5, department: 'Engineering', employment_type: 'Contractual', reports_to: 'Tech Lead', salary_grade: 'SG-04', vacancies: 1, filled_vacancies: 0, total_applications: 0, shortlisted: 0, interviewed: 0, offered: 0, hired_count: 0, rejected: 0, hiring_priority: 'Normal', status: 'Closed', recruiter: 'John Smith', hiring_manager: 'Sarah Connor', work_location: 'Makati HQ', work_mode: 'On-site', work_schedule: 'Mon-Fri, 9AM-6PM', salary_visibility: 'Show Range', recruitment_notes: 'Position closed - budget', internal_notes: '', closing_date: '2026-06-30', expected_start_date: null, published_date: '2026-06-01', updated_at: 'Jul 01, 2026' }
]);

// Form
const form = reactive({
  id: null, title: '', position_id: '', position: '', department: '', employment_type: '', reports_to: '', salary_grade: '',
  vacancies: 1, hiring_priority: 'Normal', hiring_manager: '', recruiter: '',
  work_location: '', work_mode: 'On-site', work_schedule: '', salary_visibility: 'Show Range',
  recruitment_notes: '', internal_notes: '',
  closing_date: '', expected_start_date: '', published_date: '', status: 'Draft',
  applicant_stats: null
});

// Computed
const metrics = computed(() => [
  { label: 'Active Postings', value: postings.value.filter(p => p.status === 'Published').length, icon: '📋', bg: 'bg-blue-50', color: 'text-blue-600', filter: null },
  { label: 'Drafts', value: postings.value.filter(p => p.status === 'Draft').length, icon: '📝', bg: 'bg-amber-50', color: 'text-amber-600', filter: 'Draft' },
  { label: 'Total Applicants', value: postings.value.reduce((a, p) => a + p.total_applications, 0), icon: '👥', bg: 'bg-indigo-50', color: 'text-indigo-600', filter: null },
  { label: 'Hired', value: postings.value.reduce((a, p) => a + p.hired_count, 0), icon: '✅', bg: 'bg-emerald-50', color: 'text-emerald-600', filter: null },
  { label: 'Urgent', value: postings.value.filter(p => p.hiring_priority === 'Urgent' && p.status === 'Published').length, icon: '🚨', bg: 'bg-rose-50', color: 'text-rose-600', filter: null },
  { label: 'Vacancies', value: postings.value.filter(p => p.status === 'Published').reduce((a, p) => a + (p.vacancies - p.filled_vacancies), 0), icon: '🎯', bg: 'bg-purple-50', color: 'text-purple-600', filter: null },
  { label: 'Closed', value: postings.value.filter(p => p.status === 'Closed' || p.status === 'Filled').length, icon: '🔒', bg: 'bg-slate-100', color: 'text-slate-500', filter: null }
]);

const filteredPostings = computed(() => {
  return postings.value.filter(p => {
    const ms = !searchQuery.value || p.title.toLowerCase().includes(searchQuery.value.toLowerCase()) || p.position.toLowerCase().includes(searchQuery.value.toLowerCase());
    const mst = !filterStatus.value || p.status === filterStatus.value;
    const md = !filterDepartment.value || p.department === filterDepartment.value;
    const mp = !filterPosition.value || p.position === filterPosition.value;
    const mr = !filterRecruiter.value || p.recruiter === filterRecruiter.value;
    return ms && mst && md && mp && mr;
  });
});

// Status helpers
const getStatusBorderClass = (s) => ({ 'Draft':'border-amber-200/60','Published':'border-emerald-200/60','Closed':'border-slate-300/60','Filled':'border-blue-200/60','Cancelled':'border-rose-200/60','Archived':'border-slate-300/60' }[s]||'border-slate-200/60');
const getStatusBgClass = (s) => ({ 'Draft':'bg-amber-50 text-amber-600','Published':'bg-emerald-50 text-emerald-600','Closed':'bg-slate-100 text-slate-500','Filled':'bg-blue-50 text-blue-600','Cancelled':'bg-rose-50 text-rose-600' }[s]||'bg-slate-50');
const getStatusBadgeClass = (s) => ({ 'Draft':'bg-amber-50 text-amber-700 border-amber-200','Published':'bg-emerald-50 text-emerald-700 border-emerald-200','Closed':'bg-slate-50 text-slate-500 border-slate-200','Filled':'bg-blue-50 text-blue-700 border-blue-200','Cancelled':'bg-rose-50 text-rose-700 border-rose-200','Archived':'bg-slate-50 text-slate-400 border-slate-200' }[s]||'');
const getStatusDotClass = (s) => ({ 'Draft':'bg-amber-500','Published':'bg-emerald-500 animate-pulse','Closed':'bg-slate-400','Filled':'bg-blue-500','Cancelled':'bg-rose-500' }[s]||'bg-slate-400');

const getFunnelPercent = (posting, stage) => {
  const total = posting.total_applications || 1;
  const counts = { shortlisted: posting.shortlisted, interviewed: posting.interviewed, offered: posting.offered, hired: posting.hired_count };
  return ((counts[stage] || 0) / total * 100).toFixed(1) + '%';
};

// Functions
const quickFilter = (status) => { if (status) filterStatus.value = status; };
const togglePostingMenu = (id) => { activeMenu.value = activeMenu.value === id ? null : id; };

const openModal = (type, data = null) => {
  activeModal.value = true; modalType.value = type; activeMenu.value = null;
  if (data) {
    Object.assign(form, { ...data, position_id: data.position_id || '' });
    if (type === 'view') form.applicant_stats = { total: data.total_applications, shortlisted: data.shortlisted, interviewed: data.interviewed, offered: data.offered, hired: data.hired_count, rejected: data.rejected };
  } else {
    Object.assign(form, { id: null, title: '', position_id: '', position: '', department: '', employment_type: '', reports_to: '', salary_grade: '', vacancies: 1, hiring_priority: 'Normal', hiring_manager: '', recruiter: '', work_location: '', work_mode: 'On-site', work_schedule: '', salary_visibility: 'Show Range', recruitment_notes: '', internal_notes: '', closing_date: '', expected_start_date: '', published_date: '', status: 'Draft', applicant_stats: null });
  }
};

const closeModal = () => { activeModal.value = null; };
const onPositionChange = () => {
  const posData = { '1': { dept: 'Engineering', reports: 'Director of Engineering', salary: 'SG-06', type: 'Regular' }, '2': { dept: 'Engineering', reports: 'Director of Engineering', salary: 'SG-07', type: 'Regular' }, '3': { dept: 'Sales', reports: 'VP of Sales', salary: 'SG-07', type: 'Regular' } };
  const data = posData[form.position_id];
  if (data) { form.department = data.dept; form.reports_to = data.reports; form.salary_grade = data.salary; form.employment_type = data.type; }
};

const saveAsDraft = () => { form.status = 'Draft'; alert('Saved as draft!'); closeModal(); };
const publishForm = () => { form.status = 'Published'; form.published_date = new Date().toISOString().split('T')[0]; alert('Published!'); closeModal(); };
const publishPosting = (id) => { const p = postings.value.find(p => p.id === id); if (p) { p.status = 'Published'; p.published_date = new Date().toISOString().split('T')[0]; } activeMenu.value = null; };
const closePosting = (id) => { const p = postings.value.find(p => p.id === id); if (p) p.status = 'Closed'; activeMenu.value = null; };
const duplicatePosting = (posting) => { alert('Duplicated: ' + posting.title); activeMenu.value = null; };
const previewPosting = (posting) => { alert('Preview: ' + posting.title); activeMenu.value = null; };
const sharePosting = (posting) => { navigator.clipboard.writeText('https://careers.nexus.com/jobs/' + posting.posting_id); alert('Link copied!'); activeMenu.value = null; };
const archivePosting = (id) => { const p = postings.value.find(p => p.id === id); if (p) p.status = 'Archived'; activeMenu.value = null; };
const deletePosting = (id) => { if (confirm('Delete this posting?')) { const idx = postings.value.findIndex(p => p.id === id); if (idx !== -1) postings.value.splice(idx, 1); } activeMenu.value = null; };
const exportReport = () => { alert('Exporting job posting report...'); };
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>