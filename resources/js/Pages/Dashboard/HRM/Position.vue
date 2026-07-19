<template>
  <AuthenticatedLayout>
    <div class="flex min-h-screen bg-gradient-to-br from-slate-100 via-slate-50 to-blue-50">
      
      <Hrsidebar />

      <div class="flex-1 p-8 text-slate-900 font-sans min-w-0 relative">
        
        <!-- Subtle Background Pattern -->
        <div class="absolute inset-0 bg-grid-slate-100 [mask-image:linear-gradient(0deg,transparent,black,transparent)] pointer-events-none"></div>
        
        <!-- Professional Header -->
        <header class="mb-8 relative">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
              <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3">
                <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-slate-800 font-semibold">Organization Structure</span>
              </nav>
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Position Architecture</h1>
              <p class="text-sm text-slate-500 mt-1.5">Define job titles, reporting structures, compensation frameworks, and workforce planning parameters.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Position
              </button>
              <button @click="openModal('duplicate')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                📋 Duplicate
              </button>
              <button 
                @click="showArchived = !showArchived"
                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
              >
                📦 {{ showArchived ? 'Show Active' : 'Archived (' + archivedCount + ')' }}
              </button>
            </div>
          </div>
        </header>

        <!-- KPI METRICS ROW - Floating Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
          <div v-for="metric in generalMetrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner">
                <span class="text-xl">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-2xl font-bold text-slate-900">{{ metric.value }}</div>
            <div v-if="metric.subtext" class="text-xs text-slate-400 mt-1">{{ metric.subtext }}</div>
          </div>
        </div>

        <!-- MAIN CONTENT: POSITION CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
          
          <div v-for="position in filteredPositions" :key="position.id" 
               :class="[
                 'bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                 position.archived_at ? 'border-amber-200/60 opacity-75 hover:opacity-90' : 'border-slate-200/60'
               ]">
            
            <!-- Card Header -->
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div :class="[
                    'w-12 h-12 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110',
                    position.archived_at 
                      ? 'bg-gradient-to-br from-amber-100 to-amber-200 text-amber-600 shadow-amber-200/20' 
                      : 'bg-gradient-to-br from-blue-50 to-blue-100 text-blue-600 shadow-blue-200/20'
                  ]">
                    <span class="text-xl">💼</span>
                  </div>
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ position.name }}</h3>
                    <div class="flex items-center gap-2 mt-0.5">
                      <span class="text-[10px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                        {{ position.code }}
                      </span>
                      <span class="text-[10px] text-slate-400">{{ position.department_name }}</span>
                    </div>
                  </div>
                </div>
                <span :class="[
                  'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm flex-shrink-0',
                  position.archived_at 
                    ? 'bg-amber-50 text-amber-700 border-amber-200' 
                    : 'bg-emerald-50 text-emerald-700 border-emerald-200'
                ]">
                  <span :class="[
                    'w-1.5 h-1.5 rounded-full',
                    position.archived_at ? 'bg-amber-500' : 'bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/30'
                  ]"></span>
                  {{ position.archived_at ? 'Archived' : 'Active' }}
                </span>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ position.description }}</p>
            </div>

            <!-- Card Details -->
            <div class="p-5 space-y-4">
              <!-- Workforce Stats -->
              <div class="grid grid-cols-3 gap-2">
                <div class="p-2.5 bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-100 rounded-xl text-center shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[9px] text-emerald-500 font-semibold uppercase block">Approved</span>
                  <span class="text-lg font-bold text-emerald-700">{{ position.approved_headcount }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl text-center shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[9px] text-blue-500 font-semibold uppercase block">Filled</span>
                  <span class="text-lg font-bold text-blue-700">{{ position.filled_positions }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-amber-50 to-amber-100/50 border border-amber-100 rounded-xl text-center shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[9px] text-amber-500 font-semibold uppercase block">Vacant</span>
                  <span class="text-lg font-bold text-amber-700">{{ position.vacant_positions }}</span>
                </div>
              </div>

              <!-- Hierarchy & Organization -->
              <div class="space-y-2 pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between text-xs">
                  <span class="text-slate-500">Reports To</span>
                  <span class="font-semibold text-slate-800 truncate ml-2">{{ position.reports_to_name || 'Top Level' }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                  <span class="text-slate-500">Supervises</span>
                  <span class="font-semibold text-slate-800">{{ position.supervises_count || 0 }} positions</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                  <span class="text-slate-500">Management Level</span>
                  <span class="font-semibold text-blue-600">{{ position.management_level }}</span>
                </div>
              </div>

              <!-- Compensation -->
              <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm">
                <div class="text-xs">
                  <span class="text-slate-500">Salary Grade</span>
                  <span class="font-bold text-slate-800 ml-2">{{ position.salary_grade }}</span>
                </div>
                <div class="text-xs">
                  <span class="text-slate-500">OT Eligible</span>
                  <span :class="position.overtime_eligible ? 'text-emerald-600' : 'text-slate-400'" class="font-bold ml-2">
                    {{ position.overtime_eligible ? 'Yes' : 'No' }}
                  </span>
                </div>
              </div>

              <!-- Organization Tags -->
              <div class="flex flex-wrap gap-1.5">
                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-medium">{{ position.branch }}</span>
                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-medium">{{ position.business_unit }}</span>
                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-medium">Level {{ position.organization_level }}</span>
              </div>

              <!-- Required Skills Preview -->
              <div v-if="position.required_skills" class="flex flex-wrap gap-1">
                <span 
                  v-for="skill in position.required_skills.split(',').slice(0, 3)" 
                  :key="skill.trim()"
                  class="px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-100 rounded-lg text-[9px] font-medium shadow-sm"
                >
                  {{ skill.trim() }}
                </span>
                <span v-if="position.required_skills.split(',').length > 3" class="text-[9px] text-slate-400">
                  +{{ position.required_skills.split(',').length - 3 }} more
                </span>
              </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
              <button 
                @click="openModal('edit', position)"
                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
              >
                ✏️ Edit
              </button>
              <button 
                @click="viewEmployees(position)"
                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
              >
                👥 {{ position.filled_positions }} Staff
              </button>
              <button 
                v-if="!position.archived_at"
                @click="archivePosition(position.id)"
                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-amber-50 hover:to-amber-100 hover:text-amber-700 hover:border-amber-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                title="Archive Position"
              >
                📦
              </button>
              <button 
                v-else
                @click="reactivatePosition(position.id)"
                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                title="Reactivate Position"
              >
                ↩️
              </button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredPositions.length === 0" class="col-span-full">
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-4xl">💼</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">No Positions Found</h3>
              <p class="text-sm text-slate-500 mb-6">
                {{ showArchived ? 'No archived positions available.' : 'Start defining job titles and position structures.' }}
              </p>
              <button 
                v-if="!showArchived"
                @click="openModal('create')"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create First Position
              </button>
            </div>
          </div>
        </div>

        <!-- POSITION TABLE VIEW -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
          
          <div class="p-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input 
                  v-model="filters.search"
                  type="text" 
                  placeholder="Search positions..." 
                  class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                />
              </div>
            </div>
            <div class="flex items-center gap-2">
              <select v-model="filters.department" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Departments</option>
                <option value="Engineering">Engineering</option>
                <option value="Sales">Sales & Marketing</option>
                <option value="HR">Human Resources</option>
              </select>
              <select v-model="filters.managementLevel" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Levels</option>
                <option value="Executive">Executive</option>
                <option value="Senior Management">Senior Management</option>
                <option value="Middle Management">Middle Management</option>
                <option value="Supervisory">Supervisory</option>
                <option value="Individual Contributor">Individual Contributor</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">Position</th>
                  <th class="py-3 px-5">Department</th>
                  <th class="py-3 px-5">Hierarchy</th>
                  <th class="py-3 px-5 text-center">Headcount</th>
                  <th class="py-3 px-5">Compensation</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr 
                  v-for="position in filteredPositions" 
                  :key="position.id" 
                  class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                >
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                        <span class="text-sm">💼</span>
                      </div>
                      <div>
                        <div class="text-xs font-bold text-slate-900">{{ position.name }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ position.code }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-xs text-slate-700">{{ position.department_name }}</div>
                    <div class="text-[10px] text-slate-400">{{ position.branch }} · {{ position.business_unit }}</div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-xs text-slate-700">Reports to: <span class="font-semibold">{{ position.reports_to_name || '—' }}</span></div>
                    <div class="text-[10px] text-blue-600 font-semibold">{{ position.management_level }}</div>
                  </td>
                  <td class="py-3 px-5 text-center">
                    <div class="flex items-center justify-center gap-3">
                      <div class="text-center">
                        <div class="text-xs font-bold text-emerald-600">{{ position.filled_positions }}</div>
                        <div class="text-[9px] text-slate-400">Filled</div>
                      </div>
                      <div class="text-slate-300">/</div>
                      <div class="text-center">
                        <div class="text-xs font-bold text-slate-800">{{ position.approved_headcount }}</div>
                        <div class="text-[9px] text-slate-400">Approved</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-xs font-bold text-slate-800">{{ position.salary_grade }}</div>
                    <div class="text-[10px]" :class="position.overtime_eligible ? 'text-emerald-600' : 'text-slate-400'">
                      {{ position.overtime_eligible ? 'OT Eligible' : 'No OT' }}
                    </div>
                  </td>
                  <td class="py-3 px-5 text-center">
                    <span :class="[
                      'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                      position.archived_at 
                        ? 'bg-amber-50 text-amber-700 border border-amber-200' 
                        : 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                    ]">
                      {{ position.archived_at ? 'Archived' : 'Active' }}
                    </span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex items-center justify-end gap-1">
                      <button @click="openModal('edit', position)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all">✏️</button>
                      <button @click="viewEmployees(position)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">👥</button>
                      <button @click="openModal('duplicate', position)" class="p-1.5 hover:bg-purple-50 rounded-lg text-slate-400 hover:text-purple-600 transition-all">📋</button>
                      <button v-if="!position.archived_at" @click="archivePosition(position.id)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600 transition-all">📦</button>
                      <button v-else @click="reactivatePosition(position.id)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">↩️</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- REPORTS & QUICK LINKS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
          <button @click="generateReport('employees')" class="p-5 bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm text-left group">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner group-hover:from-blue-100 group-hover:to-blue-200 transition-all">
                <span class="text-xl">👥</span>
              </div>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </div>
            <h4 class="text-sm font-bold text-slate-900">Employees Assigned Report</h4>
            <p class="text-xs text-slate-500 mt-1">View all employees per position</p>
          </button>
          
          <button @click="generateReport('vacancy')" class="p-5 bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm text-left group">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shadow-inner group-hover:from-emerald-100 group-hover:to-emerald-200 transition-all">
                <span class="text-xl">📊</span>
              </div>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </div>
            <h4 class="text-sm font-bold text-slate-900">Vacancy Analysis</h4>
            <p class="text-xs text-slate-500 mt-1">Open positions and fulfillment metrics</p>
          </button>
          
          <button @click="generateReport('history')" class="p-5 bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm text-left group">
            <div class="flex items-center justify-between mb-3">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shadow-inner group-hover:from-purple-100 group-hover:to-purple-200 transition-all">
                <span class="text-xl">🕒</span>
              </div>
              <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-500 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
              </svg>
            </div>
            <h4 class="text-sm font-bold text-slate-900">Position History Log</h4>
            <p class="text-xs text-slate-500 mt-1">Chronological changes and audit trail</p>
          </button>
        </div>

        <!-- MODAL -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-3xl overflow-hidden shadow-2xl">
            
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent">
              <div>
                <h3 class="text-sm font-bold text-slate-900">{{ modalDetails.title }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ modalDetails.subtitle }}</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
              </button>
            </div>

            <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
              <div v-if="activeModal === 'create' || activeModal === 'edit' || activeModal === 'duplicate'" class="space-y-5">
                
                <!-- Section: Position Information -->
                <div>
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    Position Information
                  </h4>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Position Code</label>
                      <input v-model="form.code" type="text" placeholder="e.g., POS-SE-001" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Position Name</label>
                      <input v-model="form.name" type="text" placeholder="e.g., Senior Software Engineer" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Department</label>
                      <select v-model="form.department_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 cursor-pointer">
                        <option value="">Select Department</option>
                        <option value="1">Engineering</option>
                        <option value="2">Sales & Marketing</option>
                        <option value="3">Human Resources</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Branch</label>
                      <input v-model="form.branch" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Business Unit</label>
                      <input v-model="form.business_unit" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                  </div>
                </div>

                <!-- Section: Hierarchy -->
                <div class="border-t border-slate-100 pt-5">
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    Reporting Hierarchy
                  </h4>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Reports To</label>
                      <select v-model="form.reports_to_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 cursor-pointer">
                        <option :value="null">None (Top Level)</option>
                        <option value="1">Director of Engineering</option>
                        <option value="2">VP of Sales</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Management Level</label>
                      <select v-model="form.management_level" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 cursor-pointer">
                        <option>Executive</option>
                        <option>Senior Management</option>
                        <option>Middle Management</option>
                        <option>Supervisory</option>
                        <option>Individual Contributor</option>
                      </select>
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Organization Level</label>
                      <input v-model="form.organization_level" type="number" placeholder="e.g., 3" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                  </div>
                </div>

                <!-- Section: Job Description -->
                <div class="border-t border-slate-100 pt-5">
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    Job Information
                  </h4>
                  <div class="space-y-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Job Description</label>
                      <textarea v-model="form.description" rows="3" placeholder="Detailed job description and purpose..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea>
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Key Responsibilities</label>
                      <textarea v-model="form.responsibilities" rows="3" placeholder="List key responsibilities and duties..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea>
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Qualifications</label>
                      <textarea v-model="form.qualifications" rows="2" placeholder="Required education, experience, and certifications..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea>
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Required Skills (comma separated)</label>
                      <input v-model="form.required_skills" type="text" placeholder="e.g., Python, AWS, Leadership, Agile" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                  </div>
                </div>

                <!-- Section: Compensation -->
                <div class="border-t border-slate-100 pt-5">
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    Compensation
                  </h4>
                  <div class="grid grid-cols-3 gap-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Salary Grade</label>
                      <input v-model="form.salary_grade" type="text" placeholder="e.g., SG-05" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pay Scale Range</label>
                      <input v-model="form.pay_scale" type="text" placeholder="e.g., $60k - $85k" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Overtime Eligibility</label>
                      <select v-model="form.overtime_eligible" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 cursor-pointer">
                        <option :value="true">Yes</option>
                        <option :value="false">No</option>
                      </select>
                    </div>
                  </div>
                </div>

                <!-- Section: Workforce Planning -->
                <div class="border-t border-slate-100 pt-5">
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    Workforce Planning
                  </h4>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Approved Headcount</label>
                      <input v-model="form.approved_headcount" type="number" placeholder="0" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                  </div>
                </div>

                <!-- Section: Requirements -->
                <div class="border-t border-slate-100 pt-5">
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    Position Requirements
                  </h4>
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Required Training</label>
                      <input v-model="form.required_training" type="text" placeholder="e.g., Safety, Compliance" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Required Certifications</label>
                      <input v-model="form.required_certifications" type="text" placeholder="e.g., PMP, AWS, Six Sigma" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">Required Equipment</label>
                      <input v-model="form.required_equipment" type="text" placeholder="e.g., Laptop, Phone, Vehicle" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-between">
              <div v-if="activeModal === 'edit'" class="flex items-center gap-2">
                <button @click="deletePosition" class="px-3 py-2 bg-white border border-rose-200 hover:bg-rose-50 text-rose-600 rounded-xl text-xs font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                  🗑️ Delete Position
                </button>
              </div>
              <div class="flex items-center gap-3 ml-auto">
                <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                  Cancel
                </button>
                <button 
                  @click="submitForm"
                  class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5"
                >
                  {{ activeModal === 'edit' ? 'Update Position' : activeModal === 'duplicate' ? 'Duplicate Position' : 'Create Position' }}
                </button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// State
const showArchived = ref(false);
const activeModal = ref(null);
const selectedPosition = ref(null);

const filters = ref({
  search: '',
  department: '',
  managementLevel: ''
});

// Sample Data
const positions = ref([
  {
    id: 1,
    code: 'POS-SE-001',
    name: 'Senior Software Engineer',
    description: 'Design, develop, and maintain complex software systems and applications.',
    department_id: 1,
    department_name: 'Engineering',
    branch: 'HQ',
    business_unit: 'Core Systems',
    reports_to_id: 4,
    reports_to_name: 'Director of Engineering',
    supervises_count: 3,
    management_level: 'Individual Contributor',
    organization_level: 3,
    responsibilities: 'Lead technical design, mentor junior developers, code review, system architecture.',
    qualifications: 'BS/MS in Computer Science, 5+ years experience in software development.',
    required_skills: 'Python, JavaScript, AWS, System Design, Agile, Docker, Kubernetes',
    salary_grade: 'SG-06',
    pay_scale: '$85,000 - $120,000',
    overtime_eligible: false,
    approved_headcount: 5,
    filled_positions: 4,
    vacant_positions: 1,
    required_training: 'Security Awareness, Agile Methodology',
    required_certifications: 'AWS Solutions Architect',
    required_equipment: 'MacBook Pro, Monitor, Headset',
    archived_at: null
  },
  {
    id: 2,
    code: 'POS-PM-002',
    name: 'Product Manager',
    description: 'Drive product vision, strategy, and execution across cross-functional teams.',
    department_id: 1,
    department_name: 'Engineering',
    branch: 'HQ',
    business_unit: 'Core Systems',
    reports_to_id: 4,
    reports_to_name: 'Director of Engineering',
    supervises_count: 2,
    management_level: 'Middle Management',
    organization_level: 4,
    responsibilities: 'Product roadmap, stakeholder management, user research, sprint planning.',
    qualifications: 'MBA preferred, 3+ years product management experience.',
    required_skills: 'Product Strategy, Data Analysis, UX Research, JIRA, SQL',
    salary_grade: 'SG-07',
    pay_scale: '$95,000 - $135,000',
    overtime_eligible: false,
    approved_headcount: 3,
    filled_positions: 2,
    vacant_positions: 1,
    required_training: 'Product Leadership, Design Thinking',
    required_certifications: 'PMP, Scrum Master',
    required_equipment: 'MacBook Pro, iPad',
    archived_at: null
  },
  {
    id: 3,
    code: 'POS-MGR-003',
    name: 'Sales Manager',
    description: 'Lead and develop the sales team to achieve revenue targets.',
    department_id: 2,
    department_name: 'Sales & Marketing',
    branch: 'Asia',
    business_unit: 'Commercial',
    reports_to_id: 5,
    reports_to_name: 'VP of Sales',
    supervises_count: 8,
    management_level: 'Middle Management',
    organization_level: 4,
    responsibilities: 'Sales strategy, team management, pipeline oversight, client relationships.',
    qualifications: 'Bachelors degree, 5+ years B2B sales experience.',
    required_skills: 'Salesforce, Negotiation, CRM, Team Leadership, Pipeline Management',
    salary_grade: 'SG-07',
    pay_scale: '$90,000 - $130,000',
    overtime_eligible: true,
    approved_headcount: 1,
    filled_positions: 1,
    vacant_positions: 0,
    required_training: 'Sales Leadership, Compliance',
    required_certifications: 'Certified Sales Professional',
    required_equipment: 'Laptop, Phone, Company Car',
    archived_at: null
  },
  {
    id: 4,
    code: 'POS-DIR-004',
    name: 'Director of Engineering',
    description: 'Provide technical leadership and strategic direction for engineering organization.',
    department_id: 1,
    department_name: 'Engineering',
    branch: 'HQ',
    business_unit: 'Core Systems',
    reports_to_id: null,
    reports_to_name: null,
    supervises_count: 15,
    management_level: 'Senior Management',
    organization_level: 2,
    responsibilities: 'Engineering strategy, budget management, hiring, technical vision.',
    qualifications: 'MS/PhD in CS, 10+ years engineering leadership.',
    required_skills: 'Technical Leadership, Strategic Planning, Budgeting, Architecture',
    salary_grade: 'SG-09',
    pay_scale: '$150,000 - $200,000',
    overtime_eligible: false,
    approved_headcount: 1,
    filled_positions: 1,
    vacant_positions: 0,
    required_training: 'Executive Leadership',
    required_certifications: 'CTO Program Certificate',
    required_equipment: 'MacBook Pro, Executive Office Setup',
    archived_at: null
  },
  {
    id: 5,
    code: 'POS-LEG-005',
    name: 'Legacy System Specialist',
    description: 'Maintain and support legacy enterprise systems.',
    department_id: 1,
    department_name: 'Engineering',
    branch: 'HQ',
    business_unit: 'Core Systems',
    reports_to_id: 1,
    reports_to_name: 'Senior Software Engineer',
    supervises_count: 0,
    management_level: 'Individual Contributor',
    organization_level: 5,
    responsibilities: 'Legacy system maintenance, bug fixes, documentation.',
    qualifications: 'BS in CS, 2+ years COBOL/Mainframe experience.',
    required_skills: 'COBOL, JCL, DB2, Mainframe',
    salary_grade: 'SG-04',
    pay_scale: '$55,000 - $75,000',
    overtime_eligible: true,
    approved_headcount: 2,
    filled_positions: 0,
    vacant_positions: 2,
    required_training: 'Mainframe Security',
    required_certifications: 'IBM Mainframe Certification',
    required_equipment: 'Desktop, Terminal Emulator',
    archived_at: '2025-12-01T00:00:00.000Z'
  }
]);

// Form State
const form = ref({
  id: null,
  code: '',
  name: '',
  description: '',
  department_id: '',
  branch: 'HQ',
  business_unit: '',
  reports_to_id: null,
  management_level: 'Individual Contributor',
  organization_level: 3,
  responsibilities: '',
  qualifications: '',
  required_skills: '',
  salary_grade: '',
  pay_scale: '',
  overtime_eligible: false,
  approved_headcount: 1,
  required_training: '',
  required_certifications: '',
  required_equipment: ''
});

// Computed
const archivedCount = computed(() => positions.value.filter(p => p.archived_at).length);

const generalMetrics = computed(() => {
  const active = positions.value.filter(p => !p.archived_at);
  const totalApproved = active.reduce((acc, curr) => acc + curr.approved_headcount, 0);
  const totalFilled = active.reduce((acc, curr) => acc + curr.filled_positions, 0);
  const totalVacant = active.reduce((acc, curr) => acc + curr.vacant_positions, 0);

  return [
    { label: 'Active Positions', value: active.length, icon: '💼', subtext: 'Defined job titles' },
    { label: 'Total Headcount', value: totalApproved, icon: '👥', subtext: 'Approved positions' },
    { label: 'Filled Positions', value: totalFilled, icon: '✅', subtext: `${Math.round((totalFilled/totalApproved)*100)}% fulfillment` },
    { label: 'Vacant Positions', value: totalVacant, icon: '🎯', subtext: 'Open for recruitment' }
  ];
});

const filteredPositions = computed(() => {
  return positions.value.filter(p => {
    const matchesArchived = showArchived.value ? !!p.archived_at : !p.archived_at;
    const matchesSearch = !filters.value.search || 
      p.name.toLowerCase().includes(filters.value.search.toLowerCase()) || 
      p.code.toLowerCase().includes(filters.value.search.toLowerCase());
    const matchesDept = !filters.value.department || p.department_name === filters.value.department;
    const matchesLevel = !filters.value.managementLevel || p.management_level === filters.value.managementLevel;
    return matchesArchived && matchesSearch && matchesDept && matchesLevel;
  });
});

const modalDetails = computed(() => {
  switch (activeModal.value) {
    case 'create': return { title: 'Create New Position', subtitle: 'Define a new job title and its parameters' };
    case 'edit': return { title: 'Edit Position', subtitle: 'Modify position details and requirements' };
    case 'duplicate': return { title: 'Duplicate Position', subtitle: 'Create a copy of an existing position' };
    default: return { title: '', subtitle: '' };
  }
});

// Functions
const openModal = (type, data = null) => {
  activeModal.value = type;
  if ((type === 'edit' || type === 'duplicate') && data) {
    selectedPosition.value = data;
    form.value = { ...data };
    if (type === 'duplicate') {
      form.value.id = null;
      form.value.code = '';
      form.value.name = `${data.name} (Copy)`;
    }
  } else if (type === 'create') {
    form.value = {
      id: null, code: '', name: '', description: '', department_id: '',
      branch: 'HQ', business_unit: '', reports_to_id: null,
      management_level: 'Individual Contributor', organization_level: 3,
      responsibilities: '', qualifications: '', required_skills: '',
      salary_grade: '', pay_scale: '', overtime_eligible: false,
      approved_headcount: 1, required_training: '', required_certifications: '',
      required_equipment: ''
    };
  }
};

const closeModal = () => {
  activeModal.value = null;
  selectedPosition.value = null;
};

const submitForm = () => {
  if (activeModal.value === 'create' || activeModal.value === 'duplicate') {
    const newId = positions.value.length + 1;
    positions.value.push({
      ...form.value,
      id: newId,
      department_name: 'Engineering',
      reports_to_name: 'Director of Engineering',
      supervises_count: 0,
      filled_positions: 0,
      vacant_positions: form.value.approved_headcount,
      archived_at: null
    });
  } else if (activeModal.value === 'edit') {
    const idx = positions.value.findIndex(p => p.id === form.value.id);
    if (idx !== -1) {
      positions.value[idx] = { 
        ...positions.value[idx],
        ...form.value,
        vacant_positions: form.value.approved_headcount - positions.value[idx].filled_positions
      };
    }
  }
  closeModal();
};

const deletePosition = () => {
  if (confirm('Are you sure you want to delete this position?')) {
    const idx = positions.value.findIndex(p => p.id === form.value.id);
    if (idx !== -1) positions.value.splice(idx, 1);
    closeModal();
  }
};

const archivePosition = (id) => {
  const idx = positions.value.findIndex(p => p.id === id);
  if (idx !== -1) positions.value[idx].archived_at = new Date().toISOString();
};

const reactivatePosition = (id) => {
  const idx = positions.value.findIndex(p => p.id === id);
  if (idx !== -1) positions.value[idx].archived_at = null;
};

const viewEmployees = (position) => {
  alert(`Viewing ${position.filled_positions} employees assigned to ${position.name}`);
};

const generateReport = (type) => {
  const reportNames = {
    employees: 'Employees Assigned Report',
    vacancy: 'Vacancy Analysis Report',
    history: 'Position History Log'
  };
  alert(`Generating ${reportNames[type]}...`);
};
</script>

<style scoped>
/* Background Grid Pattern */
.bg-grid-slate-100 {
  background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px);
  background-size: 24px 24px;
}

/* Gradient Text */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Glass Morphism Effect */
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>