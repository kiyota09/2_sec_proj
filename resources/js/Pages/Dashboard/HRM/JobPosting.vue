<template>
  <AuthenticatedLayout>
    <div class="flex min-h-screen bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50">
<<<<<<< HEAD

      <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative flex flex-col">
=======
      
      <Hrsidebar />

      <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative">
>>>>>>> master
        
        <!-- Subtle Background Pattern -->
        <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"></div>
        
        <!-- Professional Header -->
<<<<<<< HEAD
        <header class="mb-6 relative shrink-0">
=======
        <header class="mb-6 relative">
>>>>>>> master
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
              <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-2">
                <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
<<<<<<< HEAD
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-slate-800 font-semibold">Recruitment</span>
              </nav>
              <h1 class="text-3xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Job Postings</h1>
              <p class="text-sm text-slate-500 mt-0.5">Create, publish, and manage job advertisements. Connect positions with recruitment to attract qualified applicants.</p>
            </div>

            <!-- Quick Actions - Right Aligned -->
            <div class="flex flex-wrap items-center justify-end gap-2">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Job Posting
              </button>
              
              <button 
                @click="toggleArchived()"
                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
              >
                <span v-if="showArchived">📋</span>
                <span v-else>📦</span>
                {{ showArchived ? 'Show Active' : 'Archived (' + archivedCount + ')' }}
              </button>
              
              <button 
                @click="exportReport"
                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
              >
=======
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
>>>>>>> master
                📤 Export Report
              </button>
            </div>
          </div>
        </header>

<<<<<<< HEAD
        <!-- KPI METRICS ROW - All 7 Metrics -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-2 mb-4 shrink-0">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-xl border border-slate-200/60 p-3 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer"
               @click="quickFilter(metric.filter)">
            <div class="flex items-center justify-between mb-1">
              <span class="text-[9px] font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div :class="['w-7 h-7 rounded-lg flex items-center justify-center shadow-inner', metric.bg]">
                <span class="text-xs">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-lg font-bold" :class="metric.color">{{ metric.value }}</div>
          </div>
        </div>

        <!-- SEARCH BAR -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-md backdrop-blur-sm p-3 mb-4 shrink-0">
          <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="flex-1 relative">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
              <input 
                v-model="filters.search"
                type="text" 
                placeholder="Search job postings..." 
                @input="debouncedSearch"
                class="w-full pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
              />
            </div>
            
            <div class="flex flex-wrap items-center gap-2">
              <select v-model="filters.status" @change="loadPostings" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Statuses</option>
                <option v-for="status in filterOptions.statuses" :key="status" :value="status">{{ status }}</option>
              </select>
              <select v-model="filters.department" @change="loadPostings" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Departments</option>
                <option v-for="dept in filterOptions.departments" :key="dept" :value="dept">{{ dept }}</option>
              </select>
=======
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
>>>>>>> master
            </div>
          </div>
        </div>

<<<<<<< HEAD
        <!-- TABLE VIEW SECTION - FULL HEIGHT -->
        <div class="bg-white rounded-xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden flex-1 flex flex-col min-h-0">
          
          <!-- Job Postings Table - Scrollable -->
          <div class="flex-1 overflow-auto">
            <table class="w-full text-left border-collapse">
              <thead class="sticky top-0 z-10">
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-2.5 px-4">Posting</th>
                  <th class="py-2.5 px-4">Position</th>
                  <th class="py-2.5 px-4">Department</th>
                  <th class="py-2.5 px-4 text-center">Employment Type</th>
                  <th class="py-2.5 px-4 text-center">Vacancies</th>
                  <th class="py-2.5 px-4 text-center">Applications</th>
                  <th class="py-2.5 px-4 text-center">Status</th>
                  <th class="py-2.5 px-4">Hiring Manager</th>
                  <th class="py-2.5 px-4">Published</th>
                  <th class="py-2.5 px-4 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr 
                  v-for="posting in filteredPostings" 
                  :key="posting.id" 
                  class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                >
                  <td class="py-2.5 px-4">
                    <div class="flex items-center gap-2">
                      <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner shrink-0">
                        <span class="text-xs">📋</span>
                      </div>
                      <div class="min-w-0">
                        <div class="text-xs font-bold text-slate-900 truncate">{{ posting.title }}</div>
                        <div class="text-[9px] text-slate-400 font-mono">{{ posting.posting_id }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="text-xs text-slate-700 truncate max-w-[120px]">{{ posting.position }}</div>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="text-xs text-slate-700 truncate max-w-[100px]">{{ posting.department }}</div>
                  </td>
                  <td class="py-2.5 px-4 text-center">
                    <span :class="getEmploymentBadgeClass(posting.employment_type)" class="inline-flex px-2 py-0.5 rounded-full text-[9px] font-semibold whitespace-nowrap">
                      {{ posting.employment_type || 'Full-time' }}
                    </span>
                  </td>
                  <td class="py-2.5 px-4 text-center">
                    <div class="text-xs font-bold text-slate-800">{{ posting.filled_vacancies }}/{{ posting.vacancies }}</div>
                  </td>
                  <td class="py-2.5 px-4 text-center">
                    <div class="text-xs font-bold text-blue-600">{{ posting.total_applications }}</div>
                  </td>
                  <td class="py-2.5 px-4 text-center">
                    <span :class="[
                      'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-semibold shadow-sm whitespace-nowrap',
                      getStatusBadgeClass(posting.status)
                    ]">
                      {{ posting.status }}
                    </span>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="text-xs text-slate-700 truncate max-w-[100px]">{{ posting.hiring_manager || '—' }}</div>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="text-xs text-slate-600">{{ posting.published_date || '—' }}</div>
                  </td>
                  <td class="py-2.5 px-4">
                    <div class="flex items-center justify-end gap-1">
                      <button 
                        v-if="!posting.archived_at"
                        @click="openModal('edit', posting)" 
                        class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all" 
                        title="Edit"
                      >
                        ✏️
                      </button>
                      <button 
                        v-else
                        class="p-1.5 text-slate-300 cursor-not-allowed" 
                        title="Cannot edit archived"
                      >
                        🔒
                      </button>
                      <button @click="viewPosting(posting)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all" title="View">👁️</button>
                      <!-- Dropdown Menu -->
                      <div class="relative">
                        <button 
                          @click.stop="togglePostingMenu(posting.id)" 
                          class="p-1.5 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-slate-600 transition-all"
                          title="More"
                        >
                          ⋮
                        </button>
                        <!-- Dropdown -->
                        <div 
                          v-if="activeMenu === posting.id" 
                          class="absolute right-0 top-full mt-1 w-52 bg-white border border-slate-200 rounded-xl shadow-2xl z-50 py-1 min-w-[180px]"
                          @click.stop
                        >
                          <button 
                            v-if="posting.status === 'Draft' && !posting.archived_at" 
                            @click="publishPosting(posting.id)" 
                            class="w-full text-left px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50 flex items-center gap-2 transition-colors"
                          >
                            <span>✅</span> Publish
                          </button>
                          <button 
                            v-if="posting.status === 'Published' && !posting.archived_at" 
                            @click="closePosting(posting.id)" 
                            class="w-full text-left px-4 py-2 text-xs text-amber-600 hover:bg-amber-50 flex items-center gap-2 transition-colors"
                          >
                            <span>🔒</span> Close
                          </button>
                          <button 
                            v-if="posting.status === 'Closed' && !posting.archived_at" 
                            @click="reopenPosting(posting.id)" 
                            class="w-full text-left px-4 py-2 text-xs text-blue-600 hover:bg-blue-50 flex items-center gap-2 transition-colors"
                          >
                            <span>🔓</span> Reopen
                          </button>
                          <button 
                            @click="duplicatePosting(posting)" 
                            class="w-full text-left px-4 py-2 text-xs text-purple-600 hover:bg-purple-50 flex items-center gap-2 transition-colors"
                          >
                            <span>📋</span> Duplicate
                          </button>
                          <hr class="my-1 border-slate-100" />
                          <button 
                            v-if="!posting.archived_at" 
                            @click="archivePosting(posting.id)" 
                            class="w-full text-left px-4 py-2 text-xs text-slate-500 hover:bg-slate-50 flex items-center gap-2 transition-colors"
                          >
                            <span>📦</span> Archive
                          </button>
                          <button 
                            v-else 
                            @click="reactivatePosting(posting.id)" 
                            class="w-full text-left px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50 flex items-center gap-2 transition-colors"
                          >
                            <span>↩️</span> Restore
                          </button>
                          <hr class="my-1 border-slate-100" />
                          <button 
                            @click="deletePosting(posting.id)" 
                            class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 flex items-center gap-2 transition-colors"
                          >
                            <span>🗑️</span> Delete
                          </button>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
                <!-- Empty State -->
                <tr v-if="filteredPostings.length === 0">
                  <td colspan="10" class="py-12 text-center">
                    <div class="flex flex-col items-center justify-center">
                      <span class="text-5xl mb-3">📭</span>
                      <p class="text-sm text-slate-500">No job postings found</p>
                      <p class="text-xs text-slate-400 mt-1">Try adjusting your search or filters</p>
=======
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
>>>>>>> master
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
<<<<<<< HEAD
        </div>

        <!-- Footer with record count -->
        <div class="mt-3 text-xs text-slate-400 shrink-0">
          Showing {{ filteredPostings.length }} {{ filteredPostings.length === 1 ? 'record' : 'records' }}
        </div>

        <!-- VALIDATION ERROR MODAL -->
        <div v-if="showValidationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-rose-50 to-transparent">
              <div>
                <h3 class="text-sm font-bold text-rose-600">Validation Error</h3>
                <p class="text-xs text-slate-500 mt-0.5">Please check the following:</p>
              </div>
              <button @click="closeValidationModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            <div class="p-6">
              <div class="flex items-start gap-4 mb-4">
                <div class="w-10 h-10 rounded-xl bg-rose-50 flex items-center justify-center flex-shrink-0">
                  <span class="text-xl">⚠️</span>
                </div>
                <div>
                  <p class="text-sm text-slate-700">{{ validationMessage }}</p>
                </div>
              </div>
              <div class="flex justify-end">
                <button @click="closeValidationModal" class="px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5">
                  Got it
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- CUSTOM CONFIRMATION MODAL -->
        <div v-if="showConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent">
              <div>
                <h3 class="text-sm font-bold text-slate-900">{{ confirmModal.title }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ confirmModal.subtitle }}</p>
              </div>
              <button @click="closeConfirmModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>
            <div class="p-6">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" :class="confirmModal.type === 'danger' ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600'">
                  <span class="text-2xl">{{ confirmModal.type === 'danger' ? '⚠️' : '📦' }}</span>
                </div>
                <div>
                  <p class="text-sm text-slate-700">{{ confirmModal.message }}</p>
                </div>
              </div>
              <div class="flex justify-end gap-3">
                <button @click="closeConfirmModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                  Cancel
                </button>
                <button 
                  @click="executeConfirmAction" 
                  :class="confirmModal.type === 'danger' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-amber-600 hover:bg-amber-700'"
                  class="px-5 py-2.5 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5"
                >
                  {{ confirmModal.confirmText }}
                </button>
              </div>
=======
          <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">{{ filteredPostings.length }} postings</span>
            <div class="flex gap-1">
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">← Prev</button>
              <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold">1</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50">Next →</button>
>>>>>>> master
            </div>
          </div>
        </div>

        <!-- CREATE/EDIT MODAL -->
<<<<<<< HEAD
        <div v-if="activeModal" class="fixed inset-0 z-40 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-3xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
=======
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-3xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl">
>>>>>>> master
            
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
<<<<<<< HEAD
                  <select v-model="form.position_id" :disabled="modalType === 'view'" @change="onPositionChange" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400" :class="{ 'border-rose-500 ring-2 ring-rose-200': validationErrors.position_id }">
                    <option value="">Select Position</option>
                    <option v-for="pos in positions" :key="pos.id" :value="pos.id">{{ pos.name }} ({{ pos.code }})</option>
                  </select>
                  <p v-if="validationErrors.position_id" class="text-[10px] text-rose-500 mt-1">{{ validationErrors.position_id }}</p>
=======
                  <select v-model="form.position_id" :disabled="modalType === 'view'" @change="onPositionChange" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                    <option value="">Select Position</option>
                    <option value="1">Senior Software Engineer</option>
                    <option value="2">Product Manager</option>
                    <option value="3">Sales Manager</option>
                    <option value="4">QA Engineer</option>
                  </select>
>>>>>>> master
                </div>
                <!-- Auto-filled Position Details -->
                <div v-if="form.position_id" class="mt-4 p-4 bg-white border border-slate-200 rounded-xl">
                  <h5 class="text-xs font-bold text-slate-700 mb-2">Position Details (Auto-filled)</h5>
                  <div class="grid grid-cols-2 gap-2 text-xs">
<<<<<<< HEAD
                    <div><span class="text-slate-500">Department:</span> <span class="font-semibold">{{ form.department || '—' }}</span></div>
                    <div><span class="text-slate-500">Reports To:</span> <span class="font-semibold">{{ form.reports_to || '—' }}</span></div>
                    <div><span class="text-slate-500">Min Salary:</span> <span class="font-semibold">{{ formatCurrency(form.salary_min) }}</span></div>
                    <div><span class="text-slate-500">Max Salary:</span> <span class="font-semibold">{{ formatCurrency(form.salary_max) }}</span></div>
                    <div><span class="text-slate-500">Available Vacancies:</span> <span class="font-semibold">{{ getAvailableVacancies() }}</span></div>
=======
                    <div><span class="text-slate-500">Department:</span> <span class="font-semibold">{{ form.department }}</span></div>
                    <div><span class="text-slate-500">Reports To:</span> <span class="font-semibold">{{ form.reports_to }}</span></div>
                    <div><span class="text-slate-500">Salary Grade:</span> <span class="font-semibold">{{ form.salary_grade }}</span></div>
                    <div><span class="text-slate-500">Employment Type:</span> <span class="font-semibold">{{ form.employment_type }}</span></div>
>>>>>>> master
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
<<<<<<< HEAD
                    <input v-model="form.title" type="text" placeholder="e.g., Senior Software Engineer - Platform Team" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" :class="{ 'border-rose-500 ring-2 ring-rose-200': validationErrors.title }" />
                    <p v-if="validationErrors.title" class="text-[10px] text-rose-500 mt-1">{{ validationErrors.title }}</p>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Employment Type <span class="text-rose-500">*</span></label>
                    <select v-model="form.employment_type" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option value="Full-time">Full-time</option>
                      <option value="Part-time">Part-time</option>
                      <option value="Contract">Contract</option>
                      <option value="Temporary">Temporary</option>
                      <option value="Internship">Internship</option>
                      <option value="Freelance">Freelance</option>
=======
                    <input v-model="form.title" type="text" placeholder="e.g., Senior Software Engineer - Platform Team" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hiring Manager</label>
                    <select v-model="form.hiring_manager" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option value="">Select</option><option>Sarah Connor</option><option>Mark Rivera</option>
>>>>>>> master
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Recruiter</label>
                    <select v-model="form.recruiter" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
<<<<<<< HEAD
                      <option value="">Select</option>
                      <option>Emily Parker</option>
                      <option>John Smith</option>
                      <option>Maria Santos</option>
                    </select>
                  </div>
                  <div class="col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hiring Manager <span class="text-rose-500">*</span></label>
                    <select v-model="form.hiring_manager" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option value="">Select Hiring Manager</option>
                      <option v-for="pos in filteredHighRankPositions" :key="pos.id" :value="pos.name">
                        {{ pos.name }} ({{ pos.code }}) - Rank {{ pos.rank }}
                      </option>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">
                      {{ filteredHighRankPositions.length > 0 ? 'High rank positions (Rank 1-5) from ' + form.department : 'Select a position first to see available hiring managers' }}
                    </p>
                  </div>
=======
                      <option value="">Select</option><option>Emily Parker</option><option>John Smith</option>
                    </select>
                  </div>
>>>>>>> master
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
<<<<<<< HEAD
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Number of Vacancies <span class="text-rose-500">*</span></label>
                    <input v-model.number="form.vacancies" type="number" min="1" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                    <p v-if="form.position_id" class="text-[10px] text-slate-400 mt-1">
                      {{ getPositionVacancyInfo() }}
                    </p>
=======
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Number of Vacancies</label>
                    <input v-model="form.vacancies" type="number" min="1" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
>>>>>>> master
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hiring Priority</label>
                    <select v-model="form.hiring_priority" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
<<<<<<< HEAD
                      <option>Normal</option>
                      <option>High</option>
                      <option>Urgent</option>
=======
                      <option>Normal</option><option>High</option><option>Urgent</option>
>>>>>>> master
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
<<<<<<< HEAD
                    <div class="w-full px-3 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs text-slate-600 cursor-not-allowed opacity-75 flex items-center gap-2">
                      <span class="text-emerald-600">📍</span>
                      <span>{{ workLocation || 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite' }}</span>
                    </div>
                    <p class="text-[10px] text-slate-400 mt-1">Fixed company location</p>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Mode</label>
                    <select v-model="form.work_mode" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option>On-site</option>
                      <option>Remote</option>
                      <option>Hybrid</option>
=======
                    <input v-model="form.work_location" type="text" placeholder="e.g., Makati HQ" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Mode</label>
                    <select v-model="form.work_mode" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
                      <option>On-site</option><option>Remote</option><option>Hybrid</option>
>>>>>>> master
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Schedule</label>
                    <input v-model="form.work_schedule" type="text" placeholder="e.g., Mon-Fri, 9AM-6PM" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Salary Visibility</label>
                    <select v-model="form.salary_visibility" :disabled="modalType === 'view'" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer disabled:bg-slate-50 disabled:text-slate-400">
<<<<<<< HEAD
                      <option>Show Range</option>
                      <option>Hide</option>
                      <option>Show on Application</option>
=======
                      <option>Show Range</option><option>Hide</option><option>Show on Application</option>
>>>>>>> master
                    </select>
                  </div>
                </div>
              </div>

<<<<<<< HEAD
              <!-- Section 5: Salary Range -->
              <div class="bg-slate-50/50 border border-slate-200 rounded-xl p-5">
                <div class="flex items-center gap-2 mb-4">
                  <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                  </div>
                  <h4 class="text-sm font-bold text-slate-800">Salary Range</h4>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Minimum Salary</label>
                    <div class="relative">
                      <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs">₱</span>
                      <input v-model.number="form.salary_min" type="number" min="0" step="1000" placeholder="e.g., 50000" :disabled="modalType === 'view'" class="w-full pl-8 pr-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                    </div>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Maximum Salary</label>
                    <div class="relative">
                      <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs">₱</span>
                      <input v-model.number="form.salary_max" type="number" min="0" step="1000" placeholder="e.g., 120000" :disabled="modalType === 'view'" class="w-full pl-8 pr-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm disabled:bg-slate-50 disabled:text-slate-400" />
                    </div>
                  </div>
                </div>
                <p class="text-[10px] text-slate-400 mt-2">Set the salary range for this position</p>
              </div>

              <!-- Section 6: Notes -->
=======
              <!-- Section 5: Notes -->
>>>>>>> master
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
<<<<<<< HEAD
              <div v-if="modalType === 'edit'" class="flex items-center gap-2">
                <button @click="confirmDelete" class="px-4 py-2.5 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                  🗑️ Delete
                </button>
              </div>
              <div class="flex items-center gap-3 ml-auto">
                <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                  Cancel
                </button>
                <button 
                  v-if="modalType !== 'view'"
                  @click="validateAndConfirm"
                  :disabled="saving"
                  class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5 disabled:opacity-50 disabled:hover:translate-y-0"
                >
                  {{ saving ? 'Saving...' : (modalType === 'edit' ? 'Update Posting' : 'Create Posting') }}
                </button>
=======
              <div class="flex gap-2">
                <button v-if="modalType === 'edit'" @click="deletePosting(form.id)" class="px-4 py-2.5 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-xl text-sm font-semibold shadow-sm">🗑️ Delete</button>
              </div>
              <div class="flex items-center gap-3 ml-auto">
                <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold shadow-sm">Cancel</button>
                <button v-if="modalType !== 'view'" @click="saveAsDraft" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-500 text-white rounded-xl text-sm font-bold shadow-lg">💾 Save Draft</button>
                <button v-if="modalType !== 'view'" @click="publishForm" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-500 text-white rounded-xl text-sm font-bold shadow-lg">✅ Publish</button>
>>>>>>> master
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
<<<<<<< HEAD
import { ref, computed, reactive, watch, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    postingsData: { type: Object, default: () => ({ data: [] }) },
    filters: { type: Object, default: () => ({}) },
    filterOptions: { type: Object, default: () => ({ departments: [], statuses: [] }) },
    metrics: { type: Object, default: () => ({ active: 0, drafts: 0, total_applicants: 0, hired: 0, urgent: 0, vacancies: 0, closed: 0, archived: 0 }) },
    positions: { type: Array, default: () => [] },
    highRankPositionsByDepartment: { type: Object, default: () => ({}) },
    workLocation: { type: String, default: 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite' },
    employmentTypes: { type: Array, default: () => ['Full-time', 'Part-time', 'Contract', 'Temporary', 'Internship', 'Freelance'] },
});

// State
const showArchived = ref(false);
const activeModal = ref(null);
const modalType = ref('create');
const activeMenu = ref(null);
const saving = ref(false);
const showConfirmModal = ref(false);
const showValidationModal = ref(false);
const validationMessage = ref('');
const confirmAction = ref(null);

const validationErrors = reactive({
    title: '',
    position_id: '',
});

// Confirm Modal State
const confirmModal = ref({
    title: '',
    subtitle: '',
    message: '',
    confirmText: 'Confirm',
    type: 'warning',
});

// Postings from server - ALL ACTIVE POSTINGS
const allPostings = ref([]);

// Filters
const filters = reactive({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
    department: props.filters?.department || '',
});

// Form
const form = reactive({
    id: null,
    title: '',
    position_id: '',
    department: '',
    reports_to: '',
    salary_min: null,
    salary_max: null,
    vacancies: 1,
    hiring_priority: 'Normal',
    status: 'Draft',
    recruiter: '',
    hiring_manager: '',
    work_location: props.workLocation || 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite',
    employment_type: 'Full-time',
    work_mode: 'On-site',
    work_schedule: '',
    salary_visibility: 'Show Range',
    recruitment_notes: '',
    internal_notes: '',
    closing_date: '',
    expected_start_date: '',
    published_date: '',
    applicant_stats: null,
});

// Computed
const archivedCount = computed(() => props.metrics?.archived || 0);

const metrics = computed(() => {
    const m = props.metrics || {};
    return [
        { label: 'Active Postings', value: m.active || 0, icon: '📋', bg: 'bg-blue-50', color: 'text-blue-600', filter: 'Published' },
        { label: 'Drafts', value: m.drafts || 0, icon: '📝', bg: 'bg-amber-50', color: 'text-amber-600', filter: 'Draft' },
        { label: 'Total Applicants', value: m.total_applicants || 0, icon: '👥', bg: 'bg-indigo-50', color: 'text-indigo-600', filter: null },
        { label: 'Hired', value: m.hired || 0, icon: '✅', bg: 'bg-emerald-50', color: 'text-emerald-600', filter: null },
        { label: 'Urgent', value: m.urgent || 0, icon: '🚨', bg: 'bg-rose-50', color: 'text-rose-600', filter: null },
        { label: 'Vacancies', value: m.vacancies || 0, icon: '🎯', bg: 'bg-purple-50', color: 'text-purple-600', filter: null },
        { label: 'Closed', value: m.closed || 0, icon: '🔒', bg: 'bg-slate-100', color: 'text-slate-500', filter: null },
    ];
});

// Show ALL active postings (not archived)
const filteredPostings = computed(() => {
    return allPostings.value.filter(p => {
        const matchesArchived = showArchived.value ? !!p.archived_at : !p.archived_at;
        const matchesSearch = !filters.search || 
            p.title.toLowerCase().includes(filters.search.toLowerCase()) || 
            p.posting_id.toLowerCase().includes(filters.search.toLowerCase());
        const matchesStatus = !filters.status || p.status === filters.status;
        const matchesDept = !filters.department || p.department === filters.department;
        return matchesArchived && matchesSearch && matchesStatus && matchesDept;
    });
});

const filteredHighRankPositions = computed(() => {
    const selectedPosition = props.positions.find(p => p.id === form.position_id);
    if (!selectedPosition) return [];
    
    const departmentId = selectedPosition.department_id;
    const positions = props.highRankPositionsByDepartment[departmentId] || [];
    
    return [...positions].sort((a, b) => a.rank - b.rank);
});

const formatCurrency = (val) => {
    if (val === null || val === undefined || val === '') return '—';
    return '₱' + Number(val).toLocaleString('en-PH');
};

// Get employment badge class
const getEmploymentBadgeClass = (type) => {
    const map = {
        'Full-time': 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'Part-time': 'bg-blue-50 text-blue-700 border-blue-200',
        'Contract': 'bg-amber-50 text-amber-700 border-amber-200',
        'Temporary': 'bg-purple-50 text-purple-700 border-purple-200',
        'Internship': 'bg-rose-50 text-rose-700 border-rose-200',
        'Freelance': 'bg-indigo-50 text-indigo-700 border-indigo-200',
    };
    return map[type] || 'bg-slate-50 text-slate-700 border-slate-200';
};

// Get available vacancies from selected position
const getAvailableVacancies = () => {
    if (!form.position_id) return '—';
    const selectedPosition = props.positions.find(p => p.id === form.position_id);
    if (!selectedPosition) return '—';
    
    const approved = selectedPosition.approved_headcount || 0;
    const filled = selectedPosition.filled_positions || 0;
    const available = approved - filled;
    return available > 0 ? available : 0;
};

// Get position vacancy info for display
const getPositionVacancyInfo = () => {
    if (!form.position_id) return '';
    const selectedPosition = props.positions.find(p => p.id === form.position_id);
    if (!selectedPosition) return '';
    
    const approved = selectedPosition.approved_headcount || 0;
    const filled = selectedPosition.filled_positions || 0;
    const available = approved - filled;
    
    return `Approved: ${approved}, Filled: ${filled}, Available: ${available}`;
};

const getStatusBadgeClass = (s) => ({ 
  'Draft':'bg-amber-50 text-amber-700 border-amber-200',
  'Published':'bg-emerald-50 text-emerald-700 border-emerald-200',
  'Closed':'bg-slate-50 text-slate-500 border-slate-200',
  'Filled':'bg-blue-50 text-blue-700 border-blue-200',
  'Cancelled':'bg-rose-50 text-rose-700 border-rose-200',
  'Archived':'bg-slate-50 text-slate-400 border-slate-200' 
}[s]||'');

// Initialize postings from props
onMounted(() => {
    if (props.postingsData?.data) {
        allPostings.value = props.postingsData.data;
    }
});

// Watch for prop changes
watch(() => props.postingsData, (newVal) => {
    if (newVal?.data) allPostings.value = newVal.data;
}, { deep: true });

// Debounced search
let searchTimeout;
const debouncedSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => loadPostings(), 300);
};

// Toggle archived view
const toggleArchived = () => {
    showArchived.value = !showArchived.value;
    loadPostings();
};

// Load postings
const loadPostings = () => {
    router.get(route('hrm.recruitment.job-postings.index'), {
        search: filters.search,
        status: filters.status,
        department: filters.department,
        showArchived: showArchived.value ? 'true' : 'false',
    }, { preserveState: true, replace: true });
};

// Watch filters
watch([() => filters.status, () => filters.department], () => loadPostings());

// Quick filter
const quickFilter = (status) => { 
    if (status) {
        filters.status = status;
        loadPostings();
    }
};

// ============================================
// CONFIRMATION MODAL FUNCTIONS
// ============================================

const showConfirmation = (config) => {
    confirmModal.value = {
        title: config.title || 'Confirm Action',
        subtitle: config.subtitle || '',
        message: config.message || 'Are you sure you want to proceed?',
        confirmText: config.confirmText || 'Confirm',
        type: config.type || 'warning',
    };
    confirmAction.value = config.action;
    showConfirmModal.value = true;
};

const closeConfirmModal = () => {
    showConfirmModal.value = false;
    confirmAction.value = null;
};

const executeConfirmAction = () => {
    if (confirmAction.value) {
        confirmAction.value();
    }
    closeConfirmModal();
};

// ============================================
// VALIDATION FUNCTIONS
// ============================================

const validateForm = () => {
    let isValid = true;
    validationErrors.title = '';
    validationErrors.position_id = '';

    if (!form.title || form.title.trim() === '') {
        validationErrors.title = 'Posting Title is required.';
        isValid = false;
    } else if (form.title.length < 3) {
        validationErrors.title = 'Posting Title must be at least 3 characters.';
        isValid = false;
    }

    if (!form.position_id) {
        validationErrors.position_id = 'Please select a position.';
        isValid = false;
    }

    if (form.salary_min && form.salary_max && form.salary_min > form.salary_max) {
        showValidationError('Minimum salary cannot be greater than maximum salary.');
        return false;
    }

    return isValid;
};

const showValidationError = (message) => {
    validationMessage.value = message;
    showValidationModal.value = true;
};

const closeValidationModal = () => {
    showValidationModal.value = false;
    validationMessage.value = '';
};

// ============================================
// VALIDATE AND CONFIRM
// ============================================

const validateAndConfirm = () => {
    validationErrors.title = '';
    validationErrors.position_id = '';
    
    if (!validateForm()) {
        showValidationError('Please fix the highlighted fields before proceeding.');
        return;
    }
    
    const isEdit = modalType.value === 'edit';
    const titleText = isEdit ? 'Update Job Posting' : 'Create Job Posting';
    const subtitleText = isEdit ? 'Confirm changes to this posting' : 'Confirm new posting creation';
    const messageText = isEdit 
        ? `Are you sure you want to update "${form.title}"?` 
        : `Are you sure you want to create a new job posting "${form.title}"?`;
    const confirmText = isEdit ? 'Update' : 'Create';
    const type = isEdit ? 'warning' : 'success';
    
    showConfirmation({
        title: titleText,
        subtitle: subtitleText,
        message: messageText,
        confirmText: confirmText,
        type: type,
        action: () => submitForm()
    });
};

// ============================================
// CONFIRM WRAPPERS FOR ACTIONS
// ============================================

const confirmDelete = () => {
    showConfirmation({
        title: 'Delete Job Posting',
        subtitle: 'This action cannot be undone',
        message: `Are you sure you want to delete "${form.title}"? This will permanently remove the posting.`,
        confirmText: 'Delete Permanently',
        type: 'danger',
        action: () => deletePosting(form.id)
    });
};

// ============================================
// POSITION CHANGE - AUTO-FILL FROM DATABASE
// ============================================

const onPositionChange = () => {
    const selectedPosition = props.positions.find(p => p.id === form.position_id);
    
    if (selectedPosition) {
        form.department = selectedPosition.department_name || '';
        form.reports_to = selectedPosition.reports_to_name || '';
        form.salary_min = selectedPosition.salary_min || null;
        form.salary_max = selectedPosition.salary_max || null;
        
        // Auto-fill vacancies from position's available vacancies
        const approved = selectedPosition.approved_headcount || 0;
        const filled = selectedPosition.filled_positions || 0;
        const available = approved - filled;
        
        if (available > 0) {
            form.vacancies = available;
        } else if (approved > 0) {
            form.vacancies = approved;
        } else {
            form.vacancies = 1;
        }
        
        form.hiring_manager = '';
    } else {
        form.department = '';
        form.reports_to = '';
        form.salary_min = null;
        form.salary_max = null;
        form.vacancies = 1;
        form.hiring_manager = '';
    }
};

// ============================================
// TOGGLE MENU
// ============================================

const togglePostingMenu = (id) => {
    if (activeMenu.value === id) {
        activeMenu.value = null;
    } else {
        activeMenu.value = id;
    }
};

// ============================================
// CRUD FUNCTIONS
// ============================================

const openModal = (type, data = null) => {
    activeModal.value = true;
    modalType.value = type;
    activeMenu.value = null;
    validationErrors.title = '';
    validationErrors.position_id = '';
    validationMessage.value = '';
    
    if (data) {
        Object.assign(form, {
            id: data.id,
            title: data.title || '',
            position_id: data.position_id || '',
            department: data.department || '',
            reports_to: data.reports_to || '',
            salary_min: data.salary_min || null,
            salary_max: data.salary_max || null,
            vacancies: data.vacancies || 1,
            hiring_priority: data.hiring_priority || 'Normal',
            status: data.status || 'Draft',
            recruiter: data.recruiter || '',
            hiring_manager: data.hiring_manager || '',
            work_location: data.work_location || props.workLocation || 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite',
            employment_type: data.employment_type || 'Full-time',
            work_mode: data.work_mode || 'On-site',
            work_schedule: data.work_schedule || '',
            salary_visibility: data.salary_visibility || 'Show Range',
            recruitment_notes: data.recruitment_notes || '',
            internal_notes: data.internal_notes || '',
            closing_date: data.closing_date || '',
            expected_start_date: data.expected_start_date || '',
            published_date: data.published_date || '',
            applicant_stats: {
                total: data.total_applications || 0,
                shortlisted: data.shortlisted || 0,
                interviewed: data.interviewed || 0,
                offered: data.offered || 0,
                hired: data.hired_count || 0,
                rejected: data.rejected || 0,
            }
        });
    } else {
        Object.assign(form, {
            id: null,
            title: '',
            position_id: '',
            department: '',
            reports_to: '',
            salary_min: null,
            salary_max: null,
            vacancies: 1,
            hiring_priority: 'Normal',
            status: 'Draft',
            recruiter: '',
            hiring_manager: '',
            work_location: props.workLocation || 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite',
            employment_type: 'Full-time',
            work_mode: 'On-site',
            work_schedule: '',
            salary_visibility: 'Show Range',
            recruitment_notes: '',
            internal_notes: '',
            closing_date: '',
            expected_start_date: '',
            published_date: '',
            applicant_stats: null,
        });
    }
};

const closeModal = () => {
    activeModal.value = null;
    validationErrors.title = '';
    validationErrors.position_id = '';
    validationMessage.value = '';
};

const submitForm = async () => {
    saving.value = true;
    try {
        if (modalType.value === 'edit') {
            await router.put(route('hrm.recruitment.job-postings.update', { job_posting: form.id }), form, {
                onSuccess: () => {
                    closeModal();
                    loadPostings();
                },
                onFinish: () => { saving.value = false; }
            });
        } else {
            await router.post(route('hrm.recruitment.job-postings.store'), form, {
                onSuccess: () => {
                    closeModal();
                    loadPostings();
                },
                onFinish: () => { saving.value = false; }
            });
        }
    } catch (e) {
        saving.value = false;
        console.error('Error submitting form:', e);
    }
};

const deletePosting = async (id) => {
    try {
        await router.delete(route('hrm.recruitment.job-postings.destroy', { job_posting: id }), {
            onSuccess: () => {
                closeModal();
                loadPostings();
            }
        });
    } catch (e) {
        console.error('Error deleting posting:', e);
    }
};

const publishPosting = async (id) => {
    activeMenu.value = null;
    showConfirmation({
        title: 'Publish Job Posting',
        subtitle: 'Make this posting live',
        message: 'Are you sure you want to publish this job posting? It will become visible to applicants.',
        confirmText: 'Publish',
        type: 'success',
        action: async () => {
            try {
                await router.post(route('hrm.recruitment.job-postings.publish', { job_posting: id }), {}, {
                    onSuccess: () => loadPostings()
                });
            } catch (e) {
                console.error('Error publishing posting:', e);
            }
        }
    });
};

const closePosting = async (id) => {
    activeMenu.value = null;
    showConfirmation({
        title: 'Close Job Posting',
        subtitle: 'Stop accepting applications',
        message: 'Are you sure you want to close this job posting? It will no longer accept applications.',
        confirmText: 'Close',
        type: 'warning',
        action: async () => {
            try {
                await router.post(route('hrm.recruitment.job-postings.close', { job_posting: id }), {}, {
                    onSuccess: () => loadPostings()
                });
            } catch (e) {
                console.error('Error closing posting:', e);
            }
        }
    });
};

const reopenPosting = async (id) => {
    activeMenu.value = null;
    showConfirmation({
        title: 'Reopen Job Posting',
        subtitle: 'Reactivate closed posting',
        message: 'Are you sure you want to reopen this job posting? It will start accepting applications again.',
        confirmText: 'Reopen',
        type: 'warning',
        action: async () => {
            try {
                await router.post(route('hrm.recruitment.job-postings.reopen', { job_posting: id }), {}, {
                    onSuccess: () => loadPostings()
                });
            } catch (e) {
                console.error('Error reopening posting:', e);
            }
        }
    });
};

const duplicatePosting = async (posting) => {
    activeMenu.value = null;
    showConfirmation({
        title: 'Duplicate Job Posting',
        subtitle: 'Create a copy',
        message: `Are you sure you want to duplicate "${posting.title}"? A new draft posting will be created.`,
        confirmText: 'Duplicate',
        type: 'warning',
        action: async () => {
            try {
                await router.post(route('hrm.recruitment.job-postings.duplicate', { job_posting: posting.id }), {}, {
                    onSuccess: () => loadPostings()
                });
            } catch (e) {
                console.error('Error duplicating posting:', e);
            }
        }
    });
};

const archivePosting = async (id) => {
    activeMenu.value = null;
    showConfirmation({
        title: 'Archive Job Posting',
        subtitle: 'Hide from active list',
        message: 'Are you sure you want to archive this job posting? It will be hidden from active views but can be restored later.',
        confirmText: 'Archive',
        type: 'warning',
        action: async () => {
            try {
                await router.post(route('hrm.recruitment.job-postings.archive', { job_posting: id }), {}, {
                    onSuccess: () => loadPostings()
                });
            } catch (e) {
                console.error('Error archiving posting:', e);
            }
        }
    });
};

const reactivatePosting = async (id) => {
    activeMenu.value = null;
    showConfirmation({
        title: 'Restore Job Posting',
        subtitle: 'Reactivate archived posting',
        message: 'Are you sure you want to restore this job posting? It will become active again.',
        confirmText: 'Restore',
        type: 'warning',
        action: async () => {
            try {
                await router.post(route('hrm.recruitment.job-postings.reactivate', { job_posting: id }), {}, {
                    onSuccess: () => loadPostings()
                });
            } catch (e) {
                console.error('Error reactivating posting:', e);
            }
        }
    });
};

const viewPosting = (posting) => {
    activeMenu.value = null;
    openModal('view', posting);
};

const exportReport = () => {
    showConfirmation({
        title: 'Export Report',
        subtitle: 'Job Postings Report',
        message: 'Are you sure you want to export the job postings report?',
        confirmText: 'Export',
        type: 'warning',
        action: () => {
            window.location.href = route('hrm.recruitment.job-postings.export', {
                status: filters.status,
                department: filters.department,
                showArchived: showArchived.value ? 'true' : 'false',
            });
        }
    });
};
=======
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
>>>>>>> master
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>