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
                <span class="text-slate-800 font-semibold">Identity & Access</span>
              </nav>
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Permission Management</h1>
              <p class="text-sm text-slate-500 mt-1.5">Define individual actions that users are allowed to perform. Provide fine-grained access control across all modules.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Permission
              </button>
              <button @click="openModal('assign')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🔑 Assign to Role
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
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center group-hover:from-amber-100 group-hover:to-amber-200 transition-all duration-300 shadow-inner">
                <span class="text-xl">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-2xl font-bold" :class="metric.color">{{ metric.value }}</div>
            <div v-if="metric.subtext" class="text-xs text-slate-400 mt-1">{{ metric.subtext }}</div>
          </div>
        </div>

        <!-- PERMISSION CATEGORY SUMMARY -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-8">
          <div v-for="cat in permissionCategories" :key="cat.name"
               class="group bg-white rounded-2xl border border-slate-200/60 p-4 text-center transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer">
            <div :class="['w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-2 shadow-inner group-hover:scale-110 transition-all duration-300', cat.bg]">
              <span class="text-lg">{{ cat.icon }}</span>
            </div>
            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">{{ cat.name }}</span>
            <div class="text-lg font-bold" :class="cat.color">{{ cat.count }}</div>
          </div>
        </div>

        <!-- MAIN CONTENT: TWO COLUMN LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
          
          <!-- LEFT COLUMN: PERMISSION TREE (2/3) -->
          <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center justify-between">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-amber-500 rounded-full"></span>
                  Permission Tree
                </h3>
                <div class="flex items-center gap-2">
                  <button @click="expandAll" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-[11px] font-semibold text-slate-600 transition-all shadow-sm">📂 Expand All</button>
                  <button @click="collapseAll" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-[11px] font-semibold text-slate-600 transition-all shadow-sm">📁 Collapse All</button>
                </div>
              </div>
              
              <!-- Permission Tree -->
              <div class="p-5 space-y-2 max-h-[600px] overflow-y-auto">
                <div v-for="module in permissionTree" :key="module.name" class="space-y-1">
                  <!-- Module Header -->
                  <button @click="toggleModule(module.name)" 
                          class="w-full flex items-center gap-3 p-3 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent rounded-xl transition-all duration-200 group">
                    <svg :class="['w-4 h-4 text-slate-400 transition-transform duration-200', expandedModules[module.name] ? 'rotate-90' : '']" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <div :class="['w-8 h-8 rounded-lg flex items-center justify-center shadow-inner', module.bg]">
                      <span class="text-sm">{{ module.icon }}</span>
                    </div>
                    <div class="flex-1 text-left">
                      <span class="text-xs font-bold text-slate-800">{{ module.name }}</span>
                    </div>
                    <span class="text-[10px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full">{{ module.children.length }} permissions</span>
                  </button>

                  <!-- Module Children (Categories) -->
                  <div v-show="expandedModules[module.name]" class="ml-6 pl-4 border-l-2 border-slate-100 space-y-1">
                    <div v-for="category in module.children" :key="category.name">
                      <button @click="toggleCategory(module.name + '-' + category.name)"
                              class="w-full flex items-center gap-2 p-2 hover:bg-gradient-to-r hover:from-amber-50 hover:to-transparent rounded-lg transition-all duration-200 text-left">
                        <svg :class="['w-3 h-3 text-slate-400 transition-transform duration-200', expandedCategories[module.name + '-' + category.name] ? 'rotate-90' : '']"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold', category.bg, category.color]">{{ category.name }}</span>
                        <span class="text-[10px] text-slate-400 ml-auto">{{ category.permissions.length }} items</span>
                      </button>

                      <!-- Individual Permissions -->
                      <div v-show="expandedCategories[module.name + '-' + category.name]" class="ml-4 space-y-0.5">
                        <div v-for="perm in category.permissions" :key="perm.name"
                             class="flex items-center justify-between p-2 hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent rounded-lg transition-all duration-200 group text-xs">
                          <div class="flex items-center gap-2">
                            <span :class="['w-1.5 h-1.5 rounded-full', perm.archived ? 'bg-amber-400' : 'bg-emerald-400']"></span>
                            <span :class="perm.archived ? 'text-slate-400' : 'text-slate-700'">{{ perm.name }}</span>
                            <span class="text-[9px] text-slate-400 font-mono">{{ perm.code }}</span>
                          </div>
                          <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button @click="openModal('edit', perm)" class="p-1 hover:bg-blue-50 rounded text-slate-400 hover:text-blue-600 transition-colors">✏️</button>
                            <button v-if="!perm.archived" @click="archivePermission(perm)" class="p-1 hover:bg-amber-50 rounded text-slate-400 hover:text-amber-600 transition-colors">📦</button>
                            <button v-else @click="restorePermission(perm)" class="p-1 hover:bg-emerald-50 rounded text-slate-400 hover:text-emerald-600 transition-colors">↩️</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT COLUMN: PERMISSION DETAILS & ASSIGNMENT (1/3) -->
          <div class="space-y-6">
            
            <!-- Quick Info Card -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg p-5 backdrop-blur-sm">
              <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                Permission Details
              </h3>
              <div v-if="selectedPermission" class="space-y-3">
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <span class="text-[10px] text-slate-400 uppercase block">Permission Name</span>
                  <span class="text-sm font-bold text-slate-900">{{ selectedPermission.name }}</span>
                </div>
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <span class="text-[10px] text-slate-400 uppercase block">Code</span>
                  <span class="text-xs font-mono font-bold text-blue-600">{{ selectedPermission.code }}</span>
                </div>
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <span class="text-[10px] text-slate-400 uppercase block">Category</span>
                  <span class="text-xs font-semibold text-slate-800">{{ selectedPermission.category }}</span>
                </div>
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <span class="text-[10px] text-slate-400 uppercase block">Description</span>
                  <p class="text-xs text-slate-600 mt-1">{{ selectedPermission.description }}</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <span class="text-[10px] text-slate-400 uppercase block">Assigned Roles</span>
                  <div class="flex flex-wrap gap-1 mt-1">
                    <span v-for="role in selectedPermission.roles" :key="role" class="px-2 py-0.5 bg-purple-50 text-purple-700 border border-purple-100 rounded-lg text-[9px] font-medium">{{ role }}</span>
                  </div>
                </div>
              </div>
              <div v-else class="text-center py-8">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-3 shadow-inner">
                  <span class="text-xl">🔑</span>
                </div>
                <p class="text-xs text-slate-500">Select a permission from the tree to view details</p>
              </div>
            </div>

            <!-- Assign Permission to Role -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg p-5 backdrop-blur-sm">
              <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-1.5 h-5 bg-purple-500 rounded-full"></span>
                Assign to Role
              </h3>
              <div class="space-y-3">
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Select Permission</label>
                  <select class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                    <option value="">Choose permission...</option>
                    <option v-for="cat in permissionCategories" :key="cat.name" disabled class="font-bold text-slate-400">— {{ cat.name }} —</option>
                    <option>View Employees</option>
                    <option>Create Employees</option>
                    <option>Edit Employees</option>
                    <option>Delete Employees</option>
                  </select>
                </div>
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-1.5">Select Role</label>
                  <select class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                    <option value="">Choose role...</option>
                    <option>Super Admin</option>
                    <option>HR Manager</option>
                    <option>Department Head</option>
                    <option>Employee</option>
                    <option>Viewer</option>
                  </select>
                </div>
                <button class="w-full px-4 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 hover:from-purple-500 hover:to-purple-600 text-white rounded-xl text-xs font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-purple-500/25">
                  🔗 Assign Permission
                </button>
              </div>
            </div>

          </div>
        </div>

        <!-- PERMISSION TABLE VIEW -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
          
          <div class="p-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input v-model="searchQuery" type="text" placeholder="Search permissions..." class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
              </div>
            </div>
            <div class="flex items-center gap-2">
              <select v-model="filterModule" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Modules</option>
                <option>Workforce</option>
                <option>Recruitment</option>
                <option>Payroll</option>
                <option>System</option>
              </select>
              <select v-model="filterCategory" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Categories</option>
                <option>View</option>
                <option>Create</option>
                <option>Update</option>
                <option>Delete</option>
                <option>Approve</option>
                <option>Export</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">Permission</th>
                  <th class="py-3 px-5">Code</th>
                  <th class="py-3 px-5">Module</th>
                  <th class="py-3 px-5">Category</th>
                  <th class="py-3 px-5">Assigned Roles</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="perm in allPermissions" :key="perm.code" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs">
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-2">
                      <span :class="['w-1.5 h-1.5 rounded-full', perm.archived ? 'bg-amber-400' : 'bg-emerald-400']"></span>
                      <span class="font-semibold text-slate-800">{{ perm.name }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-5 font-mono text-[10px] text-blue-600 font-semibold">{{ perm.code }}</td>
                  <td class="py-3 px-5 text-slate-600">{{ perm.module }}</td>
                  <td class="py-3 px-5">
                    <span :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold', getCategoryBadge(perm.category)]">{{ perm.category }}</span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex flex-wrap gap-1">
                      <span v-for="role in perm.roles.slice(0,2)" :key="role" class="px-2 py-0.5 bg-purple-50 text-purple-700 rounded-lg text-[9px] font-medium">{{ role }}</span>
                      <span v-if="perm.roles.length > 2" class="text-[9px] text-slate-400">+{{ perm.roles.length - 2 }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-5 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                      perm.archived ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200']">
                      {{ perm.archived ? 'Archived' : 'Active' }}
                    </span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex justify-end gap-1">
                      <button @click="openModal('edit', perm)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all">✏️</button>
                      <button v-if="!perm.archived" @click="archivePermission(perm)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600 transition-all">📦</button>
                      <button v-else @click="restorePermission(perm)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">↩️</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">Showing {{ allPermissions.length }} permissions</span>
            <div class="flex items-center gap-1">
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">← Previous</button>
              <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold">1</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">Next →</button>
            </div>
          </div>
        </div>

        <!-- MODAL -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-2xl overflow-hidden shadow-2xl">
            
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent">
              <div>
                <h3 class="text-sm font-bold text-slate-900">
                  {{ activeModal === 'create' ? 'Create Permission' : activeModal === 'assign' ? 'Assign Permission to Role' : 'Edit Permission' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Define permission details and access control settings.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <!-- Create/Edit Form -->
            <div v-if="activeModal === 'create' || activeModal === 'edit'" class="p-6 space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Permission Name</label><input v-model="form.name" type="text" placeholder="e.g., View Employees" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Permission Code</label><input v-model="form.code" type="text" placeholder="e.g., employees.view" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Module</label><select v-model="form.module" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option>Workforce</option><option>Recruitment</option><option>Payroll</option><option>System</option></select></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Category</label><select v-model="form.category" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option>View</option><option>Create</option><option>Update</option><option>Delete</option><option>Approve</option><option>Reject</option><option>Import</option><option>Export</option><option>Print</option><option>Restore</option><option>Archive</option></select></div>
              </div>
              <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label><textarea v-model="form.description" rows="2" placeholder="Describe what this permission allows..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea></div>
            </div>

            <!-- Assign Form -->
            <div v-if="activeModal === 'assign'" class="p-6 space-y-4">
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Select Permissions</label>
                <div class="max-h-[300px] overflow-y-auto space-y-1 border border-slate-200 rounded-xl p-3">
                  <label v-for="perm in allPermissions.filter(p => !p.archived)" :key="perm.code" class="flex items-center gap-3 p-2 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent rounded-lg cursor-pointer transition-all duration-200">
                    <input type="checkbox" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer" />
                    <div>
                      <span class="text-xs text-slate-700 font-medium">{{ perm.name }}</span>
                      <span class="text-[9px] text-slate-400 ml-2 font-mono">{{ perm.code }}</span>
                    </div>
                  </label>
                </div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Select Role</label>
                <select class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                  <option value="">Choose role...</option>
                  <option>Super Admin</option>
                  <option>HR Manager</option>
                  <option>Department Head</option>
                  <option>Employee</option>
                  <option>Viewer</option>
                </select>
              </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
              <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">Cancel</button>
              <button @click="submitForm" class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5">
                {{ activeModal === 'create' ? 'Create Permission' : activeModal === 'assign' ? 'Assign Permissions' : 'Update Permission' }}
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
const activeModal = ref(null);
const searchQuery = ref('');
const filterModule = ref('');
const filterCategory = ref('');
const selectedPermission = ref(null);
const expandedModules = ref({});
const expandedCategories = ref({});

const form = ref({ name: '', code: '', module: 'Workforce', category: 'View', description: '' });

// Permission Tree Data
const permissionTree = ref([
  {
    name: 'Workforce', icon: '👥', bg: 'bg-blue-50 text-blue-600',
    children: [
      { name: 'View', bg: 'bg-emerald-50', color: 'text-emerald-700', permissions: [
        { name: 'View Employees', code: 'employees.view', category: 'View', module: 'Workforce', description: 'View employee records and profiles', roles: ['Super Admin', 'HR Manager', 'Department Head'], archived: false },
        { name: 'View Departments', code: 'departments.view', category: 'View', module: 'Workforce', description: 'View department structure', roles: ['Super Admin', 'HR Manager'], archived: false }
      ]},
      { name: 'Create', bg: 'bg-blue-50', color: 'text-blue-700', permissions: [
        { name: 'Create Employees', code: 'employees.create', category: 'Create', module: 'Workforce', description: 'Create new employee records', roles: ['Super Admin', 'HR Manager'], archived: false }
      ]},
      { name: 'Update', bg: 'bg-amber-50', color: 'text-amber-700', permissions: [
        { name: 'Edit Employees', code: 'employees.edit', category: 'Update', module: 'Workforce', description: 'Edit employee information', roles: ['Super Admin', 'HR Manager'], archived: false }
      ]},
      { name: 'Delete', bg: 'bg-rose-50', color: 'text-rose-700', permissions: [
        { name: 'Delete Employees', code: 'employees.delete', category: 'Delete', module: 'Workforce', description: 'Delete employee records', roles: ['Super Admin'], archived: false }
      ]}
    ]
  },
  {
    name: 'Recruitment', icon: '📋', bg: 'bg-indigo-50 text-indigo-600',
    children: [
      { name: 'View', bg: 'bg-emerald-50', color: 'text-emerald-700', permissions: [
        { name: 'View Requisitions', code: 'requisitions.view', category: 'View', module: 'Recruitment', description: 'View job requisitions', roles: ['Super Admin', 'HR Manager'], archived: false }
      ]},
      { name: 'Approve', bg: 'bg-purple-50', color: 'text-purple-700', permissions: [
        { name: 'Approve Requisitions', code: 'requisitions.approve', category: 'Approve', module: 'Recruitment', description: 'Approve hiring requests', roles: ['Super Admin', 'HR Manager', 'Department Head'], archived: false }
      ]}
    ]
  },
  {
    name: 'Payroll', icon: '💰', bg: 'bg-emerald-50 text-emerald-600',
    children: [
      { name: 'View', bg: 'bg-emerald-50', color: 'text-emerald-700', permissions: [
        { name: 'View Payroll', code: 'payroll.view', category: 'View', module: 'Payroll', description: 'View payroll data', roles: ['Super Admin', 'HR Manager'], archived: false }
      ]},
      { name: 'Export', bg: 'bg-teal-50', color: 'text-teal-700', permissions: [
        { name: 'Export Payslips', code: 'payslips.export', category: 'Export', module: 'Payroll', description: 'Export payslip data', roles: ['Super Admin', 'HR Manager'], archived: false }
      ]}
    ]
  },
  {
    name: 'System', icon: '⚙️', bg: 'bg-slate-100 text-slate-600',
    children: [
      { name: 'View', bg: 'bg-emerald-50', color: 'text-emerald-700', permissions: [
        { name: 'View Logs', code: 'logs.view', category: 'View', module: 'System', description: 'View system logs', roles: ['Super Admin'], archived: false }
      ]},
      { name: 'Archive', bg: 'bg-amber-50', color: 'text-amber-700', permissions: [
        { name: 'Archive Records', code: 'records.archive', category: 'Archive', module: 'System', description: 'Archive system records', roles: ['Super Admin'], archived: true }
      ]}
    ]
  }
]);

// Flatten all permissions for table view
const allPermissions = computed(() => {
  const perms = [];
  permissionTree.value.forEach(module => {
    module.children.forEach(category => {
      category.permissions.forEach(perm => {
        perms.push(perm);
      });
    });
  });
  return perms;
});

// Computed
const archivedCount = computed(() => allPermissions.value.filter(p => p.archived).length);

const permissionCategories = computed(() => [
  { name: 'View', icon: '👁️', count: allPermissions.value.filter(p => p.category === 'View' && !p.archived).length, bg: 'bg-emerald-50', color: 'text-emerald-600' },
  { name: 'Create', icon: '➕', count: allPermissions.value.filter(p => p.category === 'Create' && !p.archived).length, bg: 'bg-blue-50', color: 'text-blue-600' },
  { name: 'Update', icon: '✏️', count: allPermissions.value.filter(p => p.category === 'Update' && !p.archived).length, bg: 'bg-amber-50', color: 'text-amber-600' },
  { name: 'Delete', icon: '🗑️', count: allPermissions.value.filter(p => p.category === 'Delete' && !p.archived).length, bg: 'bg-rose-50', color: 'text-rose-600' },
  { name: 'Approve', icon: '✅', count: allPermissions.value.filter(p => p.category === 'Approve' && !p.archived).length, bg: 'bg-purple-50', color: 'text-purple-600' },
  { name: 'Export', icon: '📤', count: allPermissions.value.filter(p => p.category === 'Export' && !p.archived).length, bg: 'bg-teal-50', color: 'text-teal-600' }
]);

const metrics = computed(() => {
  const active = allPermissions.value.filter(p => !p.archived);
  return [
    { label: 'Total Permissions', value: active.length, icon: '🔑', color: 'text-amber-600', subtext: 'Active permissions' },
    { label: 'Categories', value: permissionCategories.value.length, icon: '📂', color: 'text-slate-900', subtext: 'Permission types' },
    { label: 'Modules Covered', value: permissionTree.value.length, icon: '📦', color: 'text-blue-600', subtext: 'System modules' },
    { label: 'Archived', value: archivedCount.value, icon: '📦', color: 'text-amber-600', subtext: 'Inactive permissions' }
  ];
});

// Functions
const toggleModule = (name) => { expandedModules.value[name] = !expandedModules.value[name]; };
const toggleCategory = (key) => { expandedCategories.value[key] = !expandedCategories.value[key]; };
const expandAll = () => { permissionTree.value.forEach(m => { expandedModules.value[m.name] = true; m.children.forEach(c => { expandedCategories.value[m.name + '-' + c.name] = true; }); }); };
const collapseAll = () => { expandedModules.value = {}; expandedCategories.value = {}; };

const getCategoryBadge = (cat) => {
  const badges = { 'View': 'bg-emerald-50 text-emerald-700', 'Create': 'bg-blue-50 text-blue-700', 'Update': 'bg-amber-50 text-amber-700', 'Delete': 'bg-rose-50 text-rose-700', 'Approve': 'bg-purple-50 text-purple-700', 'Export': 'bg-teal-50 text-teal-700', 'Archive': 'bg-amber-50 text-amber-700' };
  return badges[cat] || 'bg-slate-50 text-slate-600';
};

const openModal = (type, data = null) => { 
  activeModal.value = type; 
  if (data) { selectedPermission.value = data; form.value = { ...data }; }
  else { form.value = { name: '', code: '', module: 'Workforce', category: 'View', description: '' }; }
};
const closeModal = () => { activeModal.value = null; };
const submitForm = () => { closeModal(); };
const archivePermission = (perm) => { perm.archived = true; };
const restorePermission = (perm) => { perm.archived = false; };
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>