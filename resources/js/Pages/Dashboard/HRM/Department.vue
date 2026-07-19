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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Department Architecture</h1>
              <p class="text-sm text-slate-500 mt-1.5">Design and manage organizational units, reporting lines, budgets, and workforce distribution.</p>
            </div>

            <!-- Quick Actions -->
            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Department
              </button>
              <button @click="openModal('merge')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🔄 Merge Units
              </button>
              <button @click="openModal('split')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                ✂️ Split Unit
              </button>
              <button 
                @click="showArchived = !showArchived"
                class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
              >
                📦 {{ showArchived ? 'Active Units' : 'Archived (' + archivedCount + ')' }}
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

        <!-- MAIN CONTENT: DEPARTMENT CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
          
          <!-- Department Cards - Floating -->
          <div v-for="dept in filteredDepartments" :key="dept.id" 
               :class="[
                 'bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                 dept.archived_at ? 'border-amber-200/60 opacity-75 hover:opacity-90' : 'border-slate-200/60'
               ]">
            
            <!-- Card Header -->
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div :class="[
                    'w-12 h-12 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110',
                    dept.archived_at 
                      ? 'bg-gradient-to-br from-amber-100 to-amber-200 text-amber-600 shadow-amber-200/20' 
                      : 'bg-gradient-to-br from-blue-50 to-blue-100 text-blue-600 shadow-blue-200/20'
                  ]">
                    <span class="text-xl">🏢</span>
                  </div>
                  <div>
                    <h3 class="text-sm font-bold text-slate-900">{{ dept.name }}</h3>
                    <span class="text-[10px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">
                      {{ dept.code }}
                    </span>
                  </div>
                </div>
                <span :class="[
                  'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                  dept.archived_at 
                    ? 'bg-amber-50 text-amber-700 border-amber-200' 
                    : 'bg-emerald-50 text-emerald-700 border-emerald-200'
                ]">
                  <span :class="[
                    'w-1.5 h-1.5 rounded-full',
                    dept.archived_at ? 'bg-amber-500' : 'bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/30'
                  ]"></span>
                  {{ dept.archived_at ? 'Archived' : 'Active' }}
                </span>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ dept.description }}</p>
            </div>

            <!-- Card Stats -->
            <div class="p-5 space-y-4">
              <!-- Key Metrics Grid -->
              <div class="grid grid-cols-2 gap-3">
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[10px] text-slate-400 font-semibold uppercase block">Employees</span>
                  <span class="text-lg font-bold text-slate-900">{{ dept.employee_count }}</span>
                </div>
                <div class="p-3 bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[10px] text-emerald-500 font-semibold uppercase block">Open Positions</span>
                  <span class="text-lg font-bold text-emerald-600">{{ dept.open_positions }}</span>
                </div>
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[10px] text-slate-400 font-semibold uppercase block">Budget</span>
                  <span class="text-lg font-bold text-slate-900">${{ formatMoney(dept.budget) }}</span>
                </div>
                <div class="p-3 bg-gradient-to-br from-purple-50 to-purple-100/50 border border-purple-100 rounded-xl shadow-sm hover:shadow-md transition-all duration-200">
                  <span class="text-[10px] text-purple-500 font-semibold uppercase block">Projects</span>
                  <span class="text-lg font-bold text-purple-600">{{ dept.active_projects }}</span>
                </div>
              </div>

              <!-- Leadership & Organization -->
              <div class="space-y-2 pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between text-xs">
                  <span class="text-slate-500">Department Head</span>
                  <span class="font-semibold text-slate-800">{{ dept.head_name || 'Unassigned' }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                  <span class="text-slate-500">Assistant Head</span>
                  <span class="font-semibold text-slate-600">{{ dept.assistant_head_name || 'None' }}</span>
                </div>
                <div class="flex items-center justify-between text-xs">
                  <span class="text-slate-500">Cost Center</span>
                  <span class="font-mono font-semibold text-amber-600">{{ dept.cost_center }}</span>
                </div>
              </div>

              <!-- Organization Tags -->
              <div class="flex flex-wrap gap-1.5">
                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-medium">{{ dept.company }}</span>
                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-medium">{{ dept.branch }}</span>
                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-medium">{{ dept.business_unit }}</span>
              </div>

              <!-- Parent Department Reference -->
              <div v-if="dept.parent_id" class="flex items-center gap-2 text-xs text-slate-500">
                <span>↳</span>
                <span>Reports to <strong class="text-slate-700">{{ getDepartmentName(dept.parent_id) }}</strong></span>
              </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
              <button 
                @click="openModal('edit', dept)"
                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
              >
                ✏️ Edit Details
              </button>
              <button 
                @click="openReport(dept)"
                class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center"
              >
                📊 Reports
              </button>
              <button 
                v-if="!dept.archived_at"
                @click="archiveDepartment(dept.id)"
                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-amber-50 hover:to-amber-100 hover:text-amber-700 hover:border-amber-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                title="Archive Department"
              >
                📦
              </button>
              <button 
                v-else
                @click="restoreDepartment(dept.id)"
                class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md"
                title="Restore Department"
              >
                ↩️
              </button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredDepartments.length === 0" class="col-span-full">
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-4xl">🏢</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">No Departments Found</h3>
              <p class="text-sm text-slate-500 mb-6">
                {{ showArchived ? 'No archived departments available.' : 'Start building your organizational structure.' }}
              </p>
              <button 
                v-if="!showArchived"
                @click="openModal('create')"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create First Department
              </button>
            </div>
          </div>
        </div>

        <!-- TABLE VIEW SECTION -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
          
          <!-- Table Controls -->
          <div class="p-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input 
                  v-model="filters.search"
                  type="text" 
                  placeholder="Search departments..." 
                  class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200"
                />
              </div>
            </div>
            
            <div class="flex items-center gap-2">
              <select v-model="filters.branch" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Branches</option>
                <option value="HQ">Headquarters</option>
                <option value="Asia">Asia-Pacific</option>
                <option value="EU">Europe Operations</option>
              </select>
              <select v-model="filters.businessUnit" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Business Units</option>
                <option value="Core Systems">Core Systems</option>
                <option value="Logistics Division">Logistics Division</option>
              </select>
            </div>
          </div>

          <!-- Department Table -->
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">Department</th>
                  <th class="py-3 px-5">Organization</th>
                  <th class="py-3 px-5">Leadership</th>
                  <th class="py-3 px-5 text-center">Stats</th>
                  <th class="py-3 px-5 text-right">Budget</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr 
                  v-for="dept in filteredDepartments" 
                  :key="dept.id" 
                  class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group"
                >
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                        <span class="text-sm">🏢</span>
                      </div>
                      <div>
                        <div class="text-xs font-bold text-slate-900">{{ dept.name }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ dept.code }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-xs text-slate-700">{{ dept.branch }} · {{ dept.business_unit }}</div>
                    <div class="text-[10px] text-amber-600 font-mono font-semibold">{{ dept.cost_center }}</div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-xs font-semibold text-slate-800">{{ dept.head_name || '—' }}</div>
                    <div class="text-[10px] text-slate-400">{{ dept.assistant_head_name || '' }}</div>
                  </td>
                  <td class="py-3 px-5 text-center">
                    <div class="text-xs font-bold text-slate-800">{{ dept.employee_count }} emp.</div>
                    <div class="text-[10px] text-emerald-600 font-semibold">{{ dept.open_positions }} open</div>
                  </td>
                  <td class="py-3 px-5 text-right">
                    <span class="text-xs font-mono font-bold text-slate-800">${{ formatMoney(dept.budget) }}</span>
                  </td>
                  <td class="py-3 px-5 text-center">
                    <span :class="[
                      'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                      dept.archived_at 
                        ? 'bg-amber-50 text-amber-700 border border-amber-200' 
                        : 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                    ]">
                      {{ dept.archived_at ? 'Archived' : 'Active' }}
                    </span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex items-center justify-end gap-1">
                      <button @click="openModal('edit', dept)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all" title="Edit">
                        ✏️
                      </button>
                      <button @click="openReport(dept)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all" title="Reports">
                        📊
                      </button>
                      <button v-if="!dept.archived_at" @click="archiveDepartment(dept.id)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600 transition-all" title="Archive">
                        📦
                      </button>
                      <button v-else @click="restoreDepartment(dept.id)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all" title="Restore">
                        ↩️
                      </button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- MODALS (Create, Edit, Merge, Split) -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl overflow-hidden shadow-2xl">
            
            <!-- Modal Header -->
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

            <!-- Modal Body -->
            <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
              
              <!-- FORM: Create / Edit Department -->
              <div v-if="activeModal === 'create' || activeModal === 'edit'" class="space-y-5">
                
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Department Code</label>
                    <input v-model="form.code" type="text" placeholder="e.g., ENG-CORE" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Department Name</label>
                    <input v-model="form.name" type="text" placeholder="e.g., Platform Engineering" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                </div>

                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label>
                  <textarea v-model="form.description" rows="3" placeholder="Define the operational scope and primary responsibilities..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Company</label>
                    <input v-model="form.company" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Branch Location</label>
                    <input v-model="form.branch" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Business Unit</label>
                    <input v-model="form.business_unit" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Cost Center</label>
                    <input v-model="form.cost_center" type="text" placeholder="CC-XXX" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Parent Department</label>
                    <select v-model="form.parent_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                      <option :value="null">None (Root Level)</option>
                      <option v-for="d in activeDepartmentsOnly" :key="d.id" :value="d.id">{{ d.name }} ({{ d.code }})</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Annual Budget ($)</label>
                    <input v-model="form.budget" type="number" placeholder="0" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Department Head</label>
                    <input v-model="form.head_name" type="text" placeholder="Full Name" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Assistant Head</label>
                    <input v-model="form.assistant_head_name" type="text" placeholder="Full Name" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                </div>

              </div>

              <!-- FORM: Merge Departments -->
              <div v-else-if="activeModal === 'merge'" class="space-y-4">
                <div class="p-4 bg-gradient-to-r from-amber-50 to-amber-100/50 border border-amber-200 rounded-xl">
                  <p class="text-xs text-amber-800 leading-relaxed">
                    ⚠️ Merging transfers all workforce, projects, and dependencies from the <strong>Source</strong> into the <strong>Target</strong> department, then archives the source unit.
                  </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Source Department (to be archived)</label>
                    <select v-model="mergeForm.source_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                      <option v-for="d in activeDepartmentsOnly" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Target Department (receives assets)</label>
                    <select v-model="mergeForm.target_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                      <option v-for="d in activeDepartmentsOnly" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- FORM: Split Department -->
              <div v-else-if="activeModal === 'split'" class="space-y-4">
                <div class="p-4 bg-gradient-to-r from-emerald-50 to-emerald-100/50 border border-emerald-200 rounded-xl">
                  <p class="text-xs text-emerald-800 leading-relaxed">
                    ✨ Creates a new spinoff department from the parent unit, establishing dedicated configurations and dividing resources.
                  </p>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Parent Source Unit</label>
                  <select v-model="splitForm.source_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                    <option v-for="d in activeDepartmentsOnly" :key="d.id" :value="d.id">{{ d.name }}</option>
                  </select>
                </div>
                <div class="border-t border-slate-100 pt-4">
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">New Spinoff Code</label>
                      <input v-model="splitForm.new_code" type="text" placeholder="e.g., ENG-SPINOFF" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                    <div>
                      <label class="block text-xs font-semibold text-slate-600 mb-1.5">New Spinoff Name</label>
                      <input v-model="splitForm.new_name" type="text" placeholder="e.g., Engineering Spinoff Division" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                    </div>
                  </div>
                </div>
              </div>

            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
              <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
                Cancel
              </button>
              <button 
                @click="submitForm"
                class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5"
              >
                {{ activeModal === 'edit' ? 'Update Department' : 'Save Department' }}
              </button>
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

const filters = ref({
  search: '',
  branch: '',
  businessUnit: ''
});

// Sample Data
const departments = ref([
  {
    id: 1,
    code: 'ENG-PLAT',
    name: 'Platform Engineering',
    description: 'Responsible for global enterprise development frameworks and operational infrastructure pipelines.',
    parent_id: null,
    company: 'Nexus Corp',
    branch: 'HQ',
    business_unit: 'Core Systems',
    cost_center: 'CC-401',
    head_name: 'Sarah Connor',
    assistant_head_name: 'John Miller',
    employee_count: 32,
    open_positions: 4,
    budget: 2450000,
    active_projects: 8,
    archived_at: null
  },
  {
    id: 2,
    code: 'ENG-AI',
    name: 'Applied Analytics & ML',
    description: 'Specialized deep learning model implementations and business intelligence integrations.',
    parent_id: 1,
    company: 'Nexus Corp',
    branch: 'HQ',
    business_unit: 'Core Systems',
    cost_center: 'CC-402',
    head_name: 'Alan Turing',
    assistant_head_name: 'Grace Hopper',
    employee_count: 14,
    open_positions: 2,
    budget: 1890000,
    active_projects: 3,
    archived_at: null
  },
  {
    id: 3,
    code: 'OPS-LOG',
    name: 'Logistics Division',
    description: 'Direct fleet management, shipping coordination, and global routing networks.',
    parent_id: null,
    company: 'Nexus Logistics LLC',
    branch: 'Asia',
    business_unit: 'Logistics Division',
    cost_center: 'CC-910',
    head_name: 'Vikram Patel',
    assistant_head_name: null,
    employee_count: 85,
    open_positions: 12,
    budget: 4200000,
    active_projects: 11,
    archived_at: null
  },
  {
    id: 4,
    code: 'LEGACY-OPS',
    name: 'Legacy Operations',
    description: 'Maintenance and support for end-of-life product lines and legacy system operations.',
    parent_id: null,
    company: 'Nexus Corp',
    branch: 'HQ',
    business_unit: 'Core Systems',
    cost_center: 'CC-105',
    head_name: 'Robert Kim',
    assistant_head_name: null,
    employee_count: 8,
    open_positions: 0,
    budget: 450000,
    active_projects: 0,
    archived_at: '2025-06-15T00:00:00.000Z'
  }
]);

// Modal State
const activeModal = ref(null);

const form = ref({
  id: null,
  code: '',
  name: '',
  description: '',
  parent_id: null,
  company: 'Nexus Corp',
  branch: 'HQ',
  business_unit: '',
  cost_center: '',
  head_name: '',
  assistant_head_name: '',
  budget: 0
});

const mergeForm = ref({
  source_id: null,
  target_id: null
});

const splitForm = ref({
  source_id: null,
  new_code: '',
  new_name: ''
});

// Computed
const archivedCount = computed(() => departments.value.filter(d => d.archived_at).length);

const generalMetrics = computed(() => {
  const active = departments.value.filter(d => !d.archived_at);
  const totalBudget = active.reduce((acc, curr) => acc + curr.budget, 0);
  const totalEmployees = active.reduce((acc, curr) => acc + curr.employee_count, 0);
  const totalOpen = active.reduce((acc, curr) => acc + curr.open_positions, 0);
  const totalProjects = active.reduce((acc, curr) => acc + curr.active_projects, 0);

  return [
    { label: 'Active Departments', value: active.length, icon: '🏢', subtext: 'Operational units' },
    { label: 'Total Workforce', value: totalEmployees, icon: '👥', subtext: 'Active employees' },
    { label: 'Open Positions', value: totalOpen, icon: '🎯', subtext: 'Active recruitment' },
    { label: 'Total Budget', value: `$${(totalBudget / 1000000).toFixed(1)}M`, icon: '💰', subtext: `${totalProjects} active projects` }
  ];
});

const activeDepartmentsOnly = computed(() => {
  return departments.value.filter(d => !d.archived_at);
});

const filteredDepartments = computed(() => {
  return departments.value.filter(d => {
    const matchesArchived = showArchived.value ? !!d.archived_at : !d.archived_at;
    const matchesSearch = !filters.value.search || 
      d.name.toLowerCase().includes(filters.value.search.toLowerCase()) || 
      d.code.toLowerCase().includes(filters.value.search.toLowerCase());
    const matchesBranch = !filters.value.branch || d.branch === filters.value.branch;
    const matchesBU = !filters.value.businessUnit || d.business_unit === filters.value.businessUnit;
    return matchesArchived && matchesSearch && matchesBranch && matchesBU;
  });
});

const modalDetails = computed(() => {
  switch (activeModal.value) {
    case 'create': return { title: 'Create New Department', subtitle: 'Define a new organizational unit' };
    case 'edit': return { title: 'Edit Department', subtitle: 'Modify department properties and assignments' };
    case 'merge': return { title: 'Merge Departments', subtitle: 'Consolidate two departments into one' };
    case 'split': return { title: 'Split Department', subtitle: 'Create a spinoff division' };
    default: return { title: '', subtitle: '' };
  }
});

// Functions
const getDepartmentName = (id) => {
  const dept = departments.value.find(d => d.id === id);
  return dept ? dept.name : '';
};

const formatMoney = (val) => {
  return new Intl.NumberFormat('en-US').format(val);
};

const openModal = (type, data = null) => {
  activeModal.value = type;
  if (type === 'edit' && data) {
    form.value = { ...data };
  } else if (type === 'create') {
    form.value = {
      id: null, code: '', name: '', description: '', parent_id: null,
      company: 'Nexus Corp', branch: 'HQ', business_unit: '', cost_center: '',
      head_name: '', assistant_head_name: '', budget: 0
    };
  }
};

const closeModal = () => {
  activeModal.value = null;
};

const submitForm = () => {
  if (activeModal.value === 'create') {
    const newId = departments.value.length + 1;
    departments.value.push({
      ...form.value,
      id: newId,
      employee_count: 0,
      open_positions: 0,
      active_projects: 0,
      archived_at: null
    });
  } else if (activeModal.value === 'edit') {
    const idx = departments.value.findIndex(d => d.id === form.value.id);
    if (idx !== -1) departments.value[idx] = { ...form.value };
  } else if (activeModal.value === 'merge') {
    const sourceIdx = departments.value.findIndex(d => d.id === mergeForm.value.source_id);
    const targetIdx = departments.value.findIndex(d => d.id === mergeForm.value.target_id);
    if (sourceIdx !== -1 && targetIdx !== -1) {
      departments.value[targetIdx].employee_count += departments.value[sourceIdx].employee_count;
      departments.value[targetIdx].budget += departments.value[sourceIdx].budget;
      departments.value[sourceIdx].archived_at = new Date().toISOString();
    }
  } else if (activeModal.value === 'split') {
    const parentIdx = departments.value.findIndex(d => d.id === splitForm.value.source_id);
    if (parentIdx !== -1) {
      const parent = departments.value[parentIdx];
      const newId = departments.value.length + 1;
      departments.value.push({
        id: newId,
        code: splitForm.value.new_code,
        name: splitForm.value.new_name,
        description: `Spinoff from ${parent.name}`,
        parent_id: parent.id,
        company: parent.company,
        branch: parent.branch,
        business_unit: parent.business_unit,
        cost_center: parent.cost_center,
        head_name: null,
        assistant_head_name: null,
        employee_count: 0,
        open_positions: 0,
        budget: Math.floor(parent.budget / 2),
        active_projects: 0,
        archived_at: null
      });
      parent.budget = Math.floor(parent.budget / 2);
    }
  }
  closeModal();
};

const archiveDepartment = (id) => {
  const idx = departments.value.findIndex(d => d.id === id);
  if (idx !== -1) departments.value[idx].archived_at = new Date().toISOString();
};

const restoreDepartment = (id) => {
  const idx = departments.value.findIndex(d => d.id === id);
  if (idx !== -1) departments.value[idx].archived_at = null;
};

const openReport = (dept) => {
  alert(`Generating reports for ${dept.name} (Headcount, Budget, Turnover, Attendance)`);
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