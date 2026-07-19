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
                <span class="text-slate-800 font-semibold">Organization Configuration</span>
              </nav>
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Employment Types</h1>
              <p class="text-sm text-slate-500 mt-1.5">Define and manage employment classifications, payroll rules, attendance policies, and HR configurations.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Employment Type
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

        <!-- MAIN CONTENT: EMPLOYMENT TYPE CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
          
          <div v-for="type in filteredEmploymentTypes" :key="type.id" 
               :class="[
                 'bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                 type.archived_at ? 'border-amber-200/60 opacity-75 hover:opacity-90' : 'border-slate-200/60'
               ]">
            
            <!-- Card Header -->
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div :class="[
                    'w-12 h-12 rounded-xl flex items-center justify-center shadow-lg transition-all duration-300 group-hover:scale-110 text-2xl',
                    type.archived_at 
                      ? 'bg-gradient-to-br from-amber-100 to-amber-200 shadow-amber-200/20' 
                      : getTypeColorClass(type.code) + ' shadow-blue-200/20'
                  ]">
                    {{ getTypeIcon(type.code) }}
                  </div>
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ type.name }}</h3>
                    <div class="flex items-center gap-2 mt-0.5">
                      <span class="text-[10px] font-mono font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded">{{ type.code }}</span>
                      <span class="text-[10px] text-slate-400">{{ type.employee_count }} employees</span>
                    </div>
                  </div>
                </div>
                <span :class="[
                  'inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm flex-shrink-0',
                  type.archived_at 
                    ? 'bg-amber-50 text-amber-700 border-amber-200' 
                    : 'bg-emerald-50 text-emerald-700 border-emerald-200'
                ]">
                  <span :class="['w-1.5 h-1.5 rounded-full', type.archived_at ? 'bg-amber-500' : 'bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/30']"></span>
                  {{ type.archived_at ? 'Archived' : 'Active' }}
                </span>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ type.description }}</p>
            </div>

            <!-- Card Details -->
            <div class="p-5 space-y-4">
              <!-- Payroll Rules -->
              <div>
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Payroll Configuration</h4>
                <div class="grid grid-cols-2 gap-2">
                  <div class="flex items-center justify-between p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-xs shadow-sm">
                    <span class="text-slate-500">Salary Type</span>
                    <span class="font-semibold text-slate-800">{{ type.salary_type }}</span>
                  </div>
                  <div class="flex items-center justify-between p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-xs shadow-sm">
                    <span class="text-slate-500">Overtime</span>
                    <span :class="type.overtime_eligible ? 'text-emerald-600' : 'text-slate-400'" class="font-semibold">{{ type.overtime_eligible ? 'Eligible' : 'No' }}</span>
                  </div>
                  <div class="flex items-center justify-between p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-xs shadow-sm">
                    <span class="text-slate-500">Leave</span>
                    <span :class="type.leave_eligible ? 'text-emerald-600' : 'text-slate-400'" class="font-semibold">{{ type.leave_eligible ? 'Eligible' : 'No' }}</span>
                  </div>
                  <div class="flex items-center justify-between p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-xs shadow-sm">
                    <span class="text-slate-500">Benefits</span>
                    <span :class="type.benefits_eligible ? 'text-emerald-600' : 'text-slate-400'" class="font-semibold">{{ type.benefits_eligible ? 'Eligible' : 'No' }}</span>
                  </div>
                </div>
              </div>

              <!-- Additional Payroll Rules -->
              <div class="flex flex-wrap gap-2">
                <span v-if="type.holiday_pay" class="px-2 py-1 bg-blue-50 text-blue-700 border border-blue-100 rounded-lg text-[9px] font-medium shadow-sm">🎄 Holiday Pay</span>
                <span v-if="type.night_differential" class="px-2 py-1 bg-purple-50 text-purple-700 border border-purple-100 rounded-lg text-[9px] font-medium shadow-sm">🌙 Night Differential</span>
              </div>

              <!-- Attendance Rules -->
              <div class="border-t border-slate-100 pt-3">
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Attendance Rules</h4>
                <div class="space-y-2">
                  <div class="flex items-center justify-between text-xs"><span class="text-slate-500">Default Shift</span><span class="font-semibold text-slate-800">{{ type.default_shift }}</span></div>
                  <div class="flex items-center justify-between text-xs"><span class="text-slate-500">Work Schedule</span><span class="font-semibold text-slate-800">{{ type.work_schedule }}</span></div>
                  <div class="flex items-center justify-between text-xs"><span class="text-slate-500">Break Time</span><span class="font-semibold text-slate-800">{{ type.break_time }}</span></div>
                </div>
              </div>

              <!-- HR Rules -->
              <div class="border-t border-slate-100 pt-3">
                <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">HR Rules</h4>
                <div class="space-y-2">
                  <div class="flex items-center justify-between text-xs"><span class="text-slate-500">Probation</span><span class="font-semibold text-slate-800">{{ type.probation_duration }}</span></div>
                  <div class="flex items-center justify-between text-xs"><span class="text-slate-500">Notice Period</span><span class="font-semibold text-slate-800">{{ type.notice_period }}</span></div>
                  <div v-if="type.contract_duration" class="flex items-center justify-between text-xs"><span class="text-slate-500">Contract</span><span class="font-semibold text-slate-800">{{ type.contract_duration }}</span></div>
                </div>
              </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
              <button @click="openModal('edit', type)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">✏️ Edit</button>
              <button @click="viewReport(type)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">📊 Reports</button>
              <button v-if="!type.archived_at" @click="archiveType(type.id)" class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-amber-50 hover:to-amber-100 hover:text-amber-700 hover:border-amber-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md" title="Archive">📦</button>
              <button v-else @click="restoreType(type.id)" class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md" title="Restore">↩️</button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredEmploymentTypes.length === 0" class="col-span-full">
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-4xl">💼</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">No Employment Types Found</h3>
              <p class="text-sm text-slate-500 mb-6">{{ showArchived ? 'No archived employment types available.' : 'Start defining employment classifications.' }}</p>
              <button v-if="!showArchived" @click="openModal('create')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create First Employment Type
              </button>
            </div>
          </div>
        </div>

        <!-- TABLE VIEW -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
          <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div class="relative">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
              <input v-model="searchQuery" type="text" placeholder="Search employment types..." class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
            </div>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">Employment Type</th>
                  <th class="py-3 px-5">Payroll Rules</th>
                  <th class="py-3 px-5">Attendance</th>
                  <th class="py-3 px-5">HR Rules</th>
                  <th class="py-3 px-5 text-center">Employees</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="type in filteredEmploymentTypes" :key="type.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 group">
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-3">
                      <div :class="['w-8 h-8 rounded-lg flex items-center justify-center shadow-inner', getTypeColorClass(type.code)]">
                        <span class="text-sm">{{ getTypeIcon(type.code) }}</span>
                      </div>
                      <div>
                        <div class="text-xs font-bold text-slate-900">{{ type.name }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ type.code }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-xs text-slate-700">{{ type.salary_type }}</div>
                    <div class="flex gap-1 mt-1">
                      <span v-if="type.overtime_eligible" class="text-[9px] text-emerald-600">OT</span>
                      <span v-if="type.leave_eligible" class="text-[9px] text-blue-600">Leave</span>
                      <span v-if="type.benefits_eligible" class="text-[9px] text-purple-600">Benefits</span>
                    </div>
                  </td>
                  <td class="py-3 px-5"><div class="text-xs text-slate-700">{{ type.default_shift }}</div><div class="text-[10px] text-slate-400">{{ type.work_schedule }}</div></td>
                  <td class="py-3 px-5"><div class="text-xs text-slate-700">Probation: {{ type.probation_duration }}</div><div class="text-[10px] text-slate-400">Notice: {{ type.notice_period }}</div></td>
                  <td class="py-3 px-5 text-center"><span class="text-xs font-bold text-slate-800">{{ type.employee_count }}</span></td>
                  <td class="py-3 px-5 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm', type.archived_at ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200']">{{ type.archived_at ? 'Archived' : 'Active' }}</span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex items-center justify-end gap-1">
                      <button @click="openModal('edit', type)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all">✏️</button>
                      <button @click="viewReport(type)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">📊</button>
                      <button v-if="!type.archived_at" @click="archiveType(type.id)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600 transition-all">📦</button>
                      <button v-else @click="restoreType(type.id)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">↩️</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- MODAL -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl overflow-hidden shadow-2xl">
            
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent">
              <div>
                <h3 class="text-sm font-bold text-slate-900">{{ activeModal === 'create' ? 'Create Employment Type' : 'Edit Employment Type' }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Configure employment classification, payroll, attendance, and HR rules.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
              <!-- Basic Configuration -->
              <div>
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"><span class="w-1 h-4 bg-blue-500 rounded-full"></span>Basic Configuration</h4>
                <div class="grid grid-cols-2 gap-4">
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employment Code</label><input v-model="form.code" type="text" placeholder="e.g., EMP-REG" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employment Name</label><input v-model="form.name" type="text" placeholder="e.g., Regular" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                </div>
                <div class="mt-3"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label><textarea v-model="form.description" rows="2" placeholder="Describe this employment classification..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea></div>
              </div>

              <!-- Payroll Rules -->
              <div class="border-t border-slate-100 pt-5">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"><span class="w-1 h-4 bg-blue-500 rounded-full"></span>Payroll Rules</h4>
                <div class="grid grid-cols-2 gap-4">
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Salary Type</label><select v-model="form.salary_type" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option>Monthly</option><option>Daily</option><option>Hourly</option><option>Project-Based</option></select></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Overtime Eligible</label><select v-model="form.overtime_eligible" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option :value="true">Yes</option><option :value="false">No</option></select></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Leave Eligible</label><select v-model="form.leave_eligible" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option :value="true">Yes</option><option :value="false">No</option></select></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Holiday Pay</label><select v-model="form.holiday_pay" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option :value="true">Yes</option><option :value="false">No</option></select></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Night Differential</label><select v-model="form.night_differential" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option :value="true">Yes</option><option :value="false">No</option></select></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Benefits Eligible</label><select v-model="form.benefits_eligible" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option :value="true">Yes</option><option :value="false">No</option></select></div>
                </div>
              </div>

              <!-- Attendance Rules -->
              <div class="border-t border-slate-100 pt-5">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"><span class="w-1 h-4 bg-blue-500 rounded-full"></span>Attendance Rules</h4>
                <div class="grid grid-cols-3 gap-4">
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Default Shift</label><input v-model="form.default_shift" type="text" placeholder="e.g., Day Shift" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Schedule</label><input v-model="form.work_schedule" type="text" placeholder="e.g., Mon-Fri" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Break Time</label><input v-model="form.break_time" type="text" placeholder="e.g., 1 Hour" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                </div>
              </div>

              <!-- HR Rules -->
              <div class="border-t border-slate-100 pt-5">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2"><span class="w-1 h-4 bg-blue-500 rounded-full"></span>HR Rules</h4>
                <div class="grid grid-cols-3 gap-4">
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Probation Duration</label><input v-model="form.probation_duration" type="text" placeholder="e.g., 6 Months" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Notice Period</label><input v-model="form.notice_period" type="text" placeholder="e.g., 30 Days" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                  <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Contract Duration</label><input v-model="form.contract_duration" type="text" placeholder="e.g., 1 Year" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                </div>
              </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
              <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">Cancel</button>
              <button @click="submitForm" class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5">{{ activeModal === 'edit' ? 'Update Type' : 'Create Type' }}</button>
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

// State
const showArchived = ref(false);
const activeModal = ref(null);
const searchQuery = ref("");

const employmentTypes = ref([
    {
        id: 1,
        code: "EMP-REG",
        name: "Regular",
        description:
            "Permanent full-time employees with complete benefits and job security.",
        salary_type: "Monthly",
        overtime_eligible: false,
        leave_eligible: true,
        holiday_pay: true,
        night_differential: true,
        benefits_eligible: true,
        default_shift: "Day Shift",
        work_schedule: "Monday - Friday",
        break_time: "1 Hour",
        probation_duration: "6 Months",
        notice_period: "30 Days",
        contract_duration: null,
        employee_count: 78,
        archived_at: null,
    },
    {
        id: 2,
        code: "EMP-PRO",
        name: "Probationary",
        description:
            "New employees under evaluation period before regularization.",
        salary_type: "Monthly",
        overtime_eligible: true,
        leave_eligible: false,
        holiday_pay: true,
        night_differential: true,
        benefits_eligible: false,
        default_shift: "Day Shift",
        work_schedule: "Monday - Friday",
        break_time: "1 Hour",
        probation_duration: "6 Months",
        notice_period: "15 Days",
        contract_duration: null,
        employee_count: 14,
        archived_at: null,
    },
    {
        id: 3,
        code: "EMP-CON",
        name: "Contractual",
        description:
            "Fixed-term employees with contract-based engagement and specific project assignments.",
        salary_type: "Monthly",
        overtime_eligible: true,
        leave_eligible: true,
        holiday_pay: false,
        night_differential: false,
        benefits_eligible: false,
        default_shift: "Flexible",
        work_schedule: "Monday - Saturday",
        break_time: "30 Minutes",
        probation_duration: "None",
        notice_period: "7 Days",
        contract_duration: "1 Year",
        employee_count: 8,
        archived_at: null,
    },
    {
        id: 4,
        code: "EMP-PROJ",
        name: "Project-Based",
        description:
            "Engaged for specific projects with defined start and end dates.",
        salary_type: "Project-Based",
        overtime_eligible: true,
        leave_eligible: false,
        holiday_pay: false,
        night_differential: false,
        benefits_eligible: false,
        default_shift: "Flexible",
        work_schedule: "Project Dependent",
        break_time: "30 Minutes",
        probation_duration: "None",
        notice_period: "7 Days",
        contract_duration: "Project Duration",
        employee_count: 12,
        archived_at: null,
    },
    {
        id: 5,
        code: "EMP-PT",
        name: "Part-Time",
        description:
            "Employees working reduced hours with partial benefits eligibility.",
        salary_type: "Hourly",
        overtime_eligible: true,
        leave_eligible: false,
        holiday_pay: false,
        night_differential: false,
        benefits_eligible: false,
        default_shift: "Variable",
        work_schedule: "Flexible Hours",
        break_time: "15 Minutes",
        probation_duration: "3 Months",
        notice_period: "7 Days",
        contract_duration: null,
        employee_count: 15,
        archived_at: null,
    },
    {
        id: 6,
        code: "EMP-INT",
        name: "Intern",
        description:
            "Students or graduates gaining work experience through structured programs.",
        salary_type: "Stipend",
        overtime_eligible: false,
        leave_eligible: false,
        holiday_pay: false,
        night_differential: false,
        benefits_eligible: false,
        default_shift: "Day Shift",
        work_schedule: "Monday - Friday",
        break_time: "1 Hour",
        probation_duration: "None",
        notice_period: "7 Days",
        contract_duration: "3-6 Months",
        employee_count: 8,
        archived_at: null,
    },
    {
        id: 7,
        code: "EMP-CONS",
        name: "Consultant",
        description:
            "External experts providing specialized advisory services on retainer.",
        salary_type: "Professional Fee",
        overtime_eligible: false,
        leave_eligible: false,
        holiday_pay: false,
        night_differential: false,
        benefits_eligible: false,
        default_shift: "Flexible",
        work_schedule: "As Needed",
        break_time: "N/A",
        probation_duration: "None",
        notice_period: "15 Days",
        contract_duration: "6 Months",
        employee_count: 5,
        archived_at: null,
    },
    {
        id: 8,
        code: "EMP-SEA",
        name: "Seasonal",
        description:
            "Temporary workers engaged during peak business seasons or specific periods.",
        salary_type: "Daily",
        overtime_eligible: true,
        leave_eligible: false,
        holiday_pay: false,
        night_differential: false,
        benefits_eligible: false,
        default_shift: "Rotating",
        work_schedule: "Variable",
        break_time: "30 Minutes",
        probation_duration: "None",
        notice_period: "3 Days",
        contract_duration: "3 Months",
        employee_count: 3,
        archived_at: "2025-09-01T00:00:00.000Z",
    },
]);

const form = ref({
    id: null,
    code: "",
    name: "",
    description: "",
    salary_type: "Monthly",
    overtime_eligible: false,
    leave_eligible: true,
    holiday_pay: true,
    night_differential: false,
    benefits_eligible: true,
    default_shift: "Day Shift",
    work_schedule: "Monday - Friday",
    break_time: "1 Hour",
    probation_duration: "6 Months",
    notice_period: "30 Days",
    contract_duration: "",
});

// Computed
const archivedCount = computed(
    () => employmentTypes.value.filter((t) => t.archived_at).length,
);

const generalMetrics = computed(() => {
    const active = employmentTypes.value.filter((t) => !t.archived_at);
    const totalEmployees = active.reduce(
        (acc, curr) => acc + curr.employee_count,
        0,
    );
    const benefitsEligible = active.filter((t) => t.benefits_eligible).length;
    const overtimeEligible = active.filter((t) => t.overtime_eligible).length;

    return [
        {
            label: "Active Types",
            value: active.length,
            icon: "📋",
            subtext: "Employment classifications",
        },
        {
            label: "Total Employees",
            value: totalEmployees,
            icon: "👥",
            subtext: "Across all types",
        },
        {
            label: "With Benefits",
            value: benefitsEligible,
            icon: "🎁",
            subtext: "Benefits eligible types",
        },
        {
            label: "OT Eligible",
            value: overtimeEligible,
            icon: "⏰",
            subtext: "Overtime eligible types",
        },
    ];
});

const filteredEmploymentTypes = computed(() => {
    return employmentTypes.value.filter((t) => {
        const matchesArchived = showArchived.value
            ? !!t.archived_at
            : !t.archived_at;
        const matchesSearch =
            !searchQuery.value ||
            t.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            t.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        return matchesArchived && matchesSearch;
    });
});

// Helper functions
const getTypeIcon = (code) => {
    const icons = {
        "EMP-REG": "👔",
        "EMP-PRO": "🌱",
        "EMP-CON": "📄",
        "EMP-PROJ": "🎯",
        "EMP-PT": "🕐",
        "EMP-INT": "🎓",
        "EMP-CONS": "💡",
        "EMP-SEA": "🌊",
        "EMP-FT": "💼",
        "EMP-TEMP": "⏳",
        "EMP-FREE": "🦅",
    };
    return icons[code] || "💼";
};

const getTypeColorClass = (code) => {
    const colors = {
        "EMP-REG": "bg-indigo-50 text-indigo-600",
        "EMP-PRO": "bg-amber-50 text-amber-600",
        "EMP-CON": "bg-blue-50 text-blue-600",
        "EMP-PROJ": "bg-purple-50 text-purple-600",
        "EMP-PT": "bg-teal-50 text-teal-600",
        "EMP-INT": "bg-emerald-50 text-emerald-600",
        "EMP-CONS": "bg-rose-50 text-rose-600",
        "EMP-SEA": "bg-cyan-50 text-cyan-600",
    };
    return colors[code] || "bg-zinc-50 text-zinc-600";
};

// Modal functions
const openModal = (type, data = null) => {
    activeModal.value = type;
    if (type === "edit" && data) {
        form.value = { ...data };
    } else if (type === "create") {
        form.value = {
            id: null,
            code: "",
            name: "",
            description: "",
            salary_type: "Monthly",
            overtime_eligible: false,
            leave_eligible: true,
            holiday_pay: true,
            night_differential: false,
            benefits_eligible: true,
            default_shift: "Day Shift",
            work_schedule: "Monday - Friday",
            break_time: "1 Hour",
            probation_duration: "6 Months",
            notice_period: "30 Days",
            contract_duration: "",
        };
    }
};

const closeModal = () => {
    activeModal.value = null;
};

const submitForm = () => {
    if (activeModal.value === "create") {
        const newId = employmentTypes.value.length + 1;
        employmentTypes.value.push({
            ...form.value,
            id: newId,
            employee_count: 0,
            archived_at: null,
        });
    } else if (activeModal.value === "edit") {
        const idx = employmentTypes.value.findIndex(
            (t) => t.id === form.value.id,
        );
        if (idx !== -1)
            employmentTypes.value[idx] = {
                ...employmentTypes.value[idx],
                ...form.value,
            };
    }
    closeModal();
};

const archiveType = (id) => {
    const idx = employmentTypes.value.findIndex((t) => t.id === id);
    if (idx !== -1)
        employmentTypes.value[idx].archived_at = new Date().toISOString();
};

const restoreType = (id) => {
    const idx = employmentTypes.value.findIndex((t) => t.id === id);
    if (idx !== -1) employmentTypes.value[idx].archived_at = null;
};

const viewReport = (type) => {
    alert(`Generating reports for ${type.name} employment type...`);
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