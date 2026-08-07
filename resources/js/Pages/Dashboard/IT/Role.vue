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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Role Management</h1>
              <p class="text-sm text-slate-500 mt-1.5">Define collections of permissions assigned to users based on job responsibilities. Simplify access control with role-based management.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Role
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
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center group-hover:from-purple-100 group-hover:to-purple-200 transition-all duration-300 shadow-inner">
                <span class="text-xl">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-2xl font-bold" :class="metric.color">{{ metric.value }}</div>
            <div v-if="metric.subtext" class="text-xs text-slate-400 mt-1">{{ metric.subtext }}</div>
          </div>
        </div>

        <!-- ROLE CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
          
          <div v-for="role in filteredRoles" :key="role.id" 
               :class="[
                 'bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                 role.archived_at ? 'border-amber-200/60 opacity-75 hover:opacity-90' : role.status === 'Active' ? 'border-slate-200/60' : 'border-slate-300/60'
               ]">
            
            <!-- Card Header -->
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div :class="[
                    'w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg transition-all duration-300 group-hover:scale-110',
                    role.archived_at ? 'bg-gradient-to-br from-amber-400 to-amber-500' :
                    getRoleColor(role.name)
                  ]">
                    🎭
                  </div>
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ role.name }}</h3>
                    <span class="text-[10px] text-slate-500">Priority: {{ role.priority }}</span>
                  </div>
                </div>
                <span :class="['inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm flex-shrink-0',
                  role.archived_at ? 'bg-amber-50 text-amber-700 border-amber-200' :
                  role.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                  'bg-slate-50 text-slate-500 border-slate-200'
                ]">
                  <span :class="['w-1.5 h-1.5 rounded-full',
                    role.archived_at ? 'bg-amber-500' :
                    role.status === 'Active' ? 'bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/30' : 'bg-slate-400']"></span>
                  {{ role.archived_at ? 'Archived' : role.status }}
                </span>
              </div>
              <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ role.description }}</p>
            </div>

            <!-- Card Details -->
            <div class="p-5 space-y-4">
              <!-- Stats -->
              <div class="grid grid-cols-3 gap-2">
                <div class="p-2.5 bg-gradient-to-br from-purple-50 to-purple-100/50 border border-purple-100 rounded-xl text-center shadow-sm">
                  <span class="text-[9px] text-purple-500 font-semibold uppercase block">Users</span>
                  <span class="text-lg font-bold text-purple-700">{{ role.users_count }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl text-center shadow-sm">
                  <span class="text-[9px] text-blue-500 font-semibold uppercase block">Permissions</span>
                  <span class="text-lg font-bold text-blue-700">{{ role.permissions_count }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-emerald-50 to-emerald-100/50 border border-emerald-100 rounded-xl text-center shadow-sm">
                  <span class="text-[9px] text-emerald-500 font-semibold uppercase block">Modules</span>
                  <span class="text-lg font-bold text-emerald-700">{{ role.modules_count }}</span>
                </div>
              </div>

              <!-- Default Landing Page -->
              <div class="p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                <span class="text-[10px] text-slate-400 uppercase block">Default Landing Page</span>
                <span class="text-xs font-semibold text-slate-800">{{ role.landing_page }}</span>
              </div>

              <!-- Module Access Tags -->
              <div>
                <span class="text-[10px] text-slate-400 block mb-1.5">Module Access</span>
                <div class="flex flex-wrap gap-1">
                  <span v-for="mod in role.modules.slice(0,4)" :key="mod" class="px-2 py-0.5 bg-indigo-50 text-indigo-700 border border-indigo-100 rounded-lg text-[9px] font-medium shadow-sm">{{ mod }}</span>
                  <span v-if="role.modules.length > 4" class="text-[9px] text-slate-400">+{{ role.modules.length - 4 }} more</span>
                </div>
              </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
              <button @click="openModal('edit', role)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">✏️ Edit</button>
              <button @click="openModal('permissions', role)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-purple-50 hover:to-purple-100 hover:text-purple-700 hover:border-purple-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">🔑 Permissions</button>
              <button @click="openModal('users', role)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">👥 Users</button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredRoles.length === 0" class="col-span-full">
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-4xl">🎭</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">No Roles Found</h3>
              <p class="text-sm text-slate-500 mb-6">{{ showArchived ? 'No archived roles available.' : 'Create your first role to manage permissions.' }}</p>
              <button v-if="!showArchived" @click="openModal('create')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Role
              </button>
            </div>
          </div>
        </div>

        <!-- TABLE VIEW -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
          
          <div class="p-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input v-model="searchQuery" type="text" placeholder="Search roles..." class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
              </div>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">Role</th>
                  <th class="py-3 px-5">Description</th>
                  <th class="py-3 px-5 text-center">Users</th>
                  <th class="py-3 px-5 text-center">Permissions</th>
                  <th class="py-3 px-5">Default Page</th>
                  <th class="py-3 px-5 text-center">Priority</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="role in filteredRoles" :key="role.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs">
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-3">
                      <div :class="['w-8 h-8 rounded-lg flex items-center justify-center shadow-inner', getRoleBgColor(role.name)]">
                        <span class="text-sm">🎭</span>
                      </div>
                      <span class="font-bold text-slate-900">{{ role.name }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-5 text-slate-500 max-w-xs truncate">{{ role.description }}</td>
                  <td class="py-3 px-5 text-center font-semibold text-slate-800">{{ role.users_count }}</td>
                  <td class="py-3 px-5 text-center font-semibold text-blue-600">{{ role.permissions_count }}</td>
                  <td class="py-3 px-5 text-slate-600">{{ role.landing_page }}</td>
                  <td class="py-3 px-5 text-center">
                    <span :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold',
                      role.priority <= 10 ? 'bg-rose-50 text-rose-700' :
                      role.priority <= 50 ? 'bg-amber-50 text-amber-700' :
                      'bg-slate-50 text-slate-600']">{{ role.priority }}</span>
                  </td>
                  <td class="py-3 px-5 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                      role.archived_at ? 'bg-amber-50 text-amber-700 border-amber-200' :
                      'bg-emerald-50 text-emerald-700 border-emerald-200']">
                      {{ role.archived_at ? 'Archived' : 'Active' }}
                    </span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex justify-end gap-1">
                      <button @click="openModal('edit', role)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all">✏️</button>
                      <button @click="openModal('permissions', role)" class="p-1.5 hover:bg-purple-50 rounded-lg text-slate-400 hover:text-purple-600 transition-all">🔑</button>
                      <button @click="openModal('users', role)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">👥</button>
                      <button v-if="!role.archived_at" @click="archiveRole(role.id)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600 transition-all">📦</button>
                      <button v-else @click="restoreRole(role.id)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">↩️</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">Showing {{ filteredRoles.length }} of {{ roles.length }} roles</span>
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
                  {{ activeModal === 'create' ? 'Create Role' : activeModal === 'permissions' ? 'Assign Permissions' : activeModal === 'users' ? 'Assigned Users' : 'Edit Role' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Configure role settings and access permissions.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <!-- Create/Edit Form -->
            <div v-if="activeModal === 'create' || activeModal === 'edit'" class="p-6 space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Role Name</label><input v-model="form.name" type="text" placeholder="e.g., HR Manager" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Priority</label><input v-model="form.priority" type="number" placeholder="1-100" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
              </div>
              <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label><textarea v-model="form.description" rows="2" placeholder="Describe the role responsibilities..." class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 resize-none"></textarea></div>
              <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Default Landing Page</label><select v-model="form.landing_page" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option>Dashboard</option><option>Workforce</option><option>Recruitment</option><option>IT Dashboard</option></select></div>
                <div v-if="activeModal === 'edit'"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label><select v-model="form.status" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option>Active</option><option>Inactive</option></select></div>
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Module Access</label>
                <div class="flex flex-wrap gap-2">
                  <label v-for="mod in availableModules" :key="mod" class="flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs cursor-pointer hover:bg-blue-50 hover:border-blue-200 transition-all duration-200">
                    <input type="checkbox" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span class="text-slate-700">{{ mod }}</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Permissions Form -->
            <div v-if="activeModal === 'permissions'" class="p-6">
              <div class="relative mb-4">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input type="text" placeholder="Search permissions..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" />
              </div>
              <p class="text-xs text-slate-500 mb-3">Select permissions to assign to this role.</p>
              <div class="max-h-[400px] overflow-y-auto space-y-1">
                <div v-for="group in permissionGroups" :key="group.name" class="mb-3">
                  <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2 px-1">{{ group.name }}</h4>
                  <label v-for="perm in group.permissions" :key="perm" class="flex items-center gap-3 p-2.5 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent rounded-xl cursor-pointer transition-all duration-200 border border-transparent hover:border-blue-100">
                    <input type="checkbox" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer" />
                    <span class="text-xs text-slate-700">{{ perm }}</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Users Form -->
            <div v-if="activeModal === 'users'" class="p-6">
              <div class="relative mb-4">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input type="text" placeholder="Search users..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" />
              </div>
              <p class="text-xs text-slate-500 mb-3">Current users assigned to this role: <strong>{{ selectedRole?.users_count || 0 }}</strong></p>
              <div class="space-y-2">
                <label v-for="user in assignedUsers" :key="user" class="flex items-center gap-3 p-3 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent rounded-xl cursor-pointer transition-all duration-200 border border-transparent hover:border-blue-100">
                  <input type="checkbox" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer" checked />
                  <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-[10px] font-bold text-blue-600 shadow-inner">{{ user.split(' ').map(n=>n[0]).join('') }}</div>
                  <span class="text-xs text-slate-700 font-medium">{{ user }}</span>
                </label>
              </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
              <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">Cancel</button>
              <button @click="submitForm" class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5">
                {{ activeModal === 'create' ? 'Create Role' : activeModal === 'permissions' ? 'Save Permissions' : activeModal === 'users' ? 'Save Users' : 'Update Role' }}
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

const roles = ref([
  { id: 1, name: 'Super Admin', description: 'Full system access with all permissions across all modules.', status: 'Active', priority: 1, landing_page: 'Dashboard', users_count: 3, permissions_count: 156, modules_count: 18, modules: ['All Modules'], archived_at: null },
  { id: 2, name: 'HR Manager', description: 'Manage all HR operations including workforce, recruitment, payroll, and performance.', status: 'Active', priority: 10, landing_page: 'Workforce', users_count: 8, permissions_count: 89, modules_count: 12, modules: ['Workforce', 'Recruitment', 'Onboarding', 'Attendance', 'Leave', 'Payroll', 'Performance', 'Training', 'Analytics', 'Archive'], archived_at: null },
  { id: 3, name: 'Department Head', description: 'Oversee department operations, approve requests, and manage team members.', status: 'Active', priority: 25, landing_page: 'Workforce', users_count: 24, permissions_count: 45, modules_count: 8, modules: ['Workforce', 'Recruitment', 'Attendance', 'Leave', 'Performance', 'Training', 'Analytics'], archived_at: null },
  { id: 4, name: 'Employee', description: 'Standard employee access for personal information, attendance, leave, and training.', status: 'Active', priority: 75, landing_page: 'Dashboard', users_count: 98, permissions_count: 22, modules_count: 5, modules: ['Dashboard', 'Attendance', 'Leave', 'Performance', 'Training'], archived_at: null },
  { id: 5, name: 'Viewer', description: 'Read-only access to view information without modification capabilities.', status: 'Active', priority: 90, landing_page: 'Dashboard', users_count: 12, permissions_count: 10, modules_count: 3, modules: ['Dashboard', 'Analytics', 'Reports'], archived_at: null },
  { id: 6, name: 'Legacy Manager', description: 'Old manager role - replaced by Department Head.', status: 'Inactive', priority: 30, landing_page: 'Workforce', users_count: 0, permissions_count: 35, modules_count: 6, modules: ['Workforce', 'Recruitment', 'Payroll'], archived_at: '2025-12-01T00:00:00.000Z' }
]);

const form = ref({ name: '', description: '', priority: 50, landing_page: 'Dashboard', status: 'Active' });
const selectedRole = ref(null);
const assignedUsers = ['John Smith', 'Maria Garcia', 'Sarah Connor', 'Emily Parker', 'Mark Rivera'];
const availableModules = ['Dashboard', 'Workforce', 'Recruitment', 'Onboarding', 'Attendance', 'Leave Management', 'Payroll', 'Performance', 'Training', 'Analytics', 'Archive', 'IT Admin'];
const permissionGroups = [
  { name: 'User Management', permissions: ['View Users', 'Create Users', 'Edit Users', 'Delete Users', 'Archive Users'] },
  { name: 'Role Management', permissions: ['View Roles', 'Create Roles', 'Edit Roles', 'Delete Roles', 'Assign Roles'] },
  { name: 'Workforce', permissions: ['View Employees', 'Create Employees', 'Edit Employees', 'Delete Employees'] },
  { name: 'Recruitment', permissions: ['View Requisitions', 'Create Requisitions', 'Approve Requisitions', 'Manage Applications'] },
  { name: 'Payroll', permissions: ['View Payroll', 'Process Payroll', 'Approve Payroll', 'Export Payslips'] },
  { name: 'System', permissions: ['View Settings', 'Edit Settings', 'Manage Modules', 'View Logs', 'Export Data'] }
];

// Computed
const archivedCount = computed(() => roles.value.filter(r => r.archived_at).length);

const metrics = computed(() => {
  const active = roles.value.filter(r => !r.archived_at && r.status === 'Active');
  const totalUsers = active.reduce((a, r) => a + r.users_count, 0);
  const totalPermissions = active.reduce((a, r) => a + r.permissions_count, 0);
  return [
    { label: 'Active Roles', value: active.length, icon: '🎭', color: 'text-purple-600', subtext: 'Available roles' },
    { label: 'Total Assigned', value: totalUsers, icon: '👥', color: 'text-slate-900', subtext: 'User assignments' },
    { label: 'Total Permissions', value: totalPermissions, icon: '🔑', color: 'text-blue-600', subtext: 'Across all roles' },
    { label: 'Avg Priority', value: Math.round(active.reduce((a, r) => a + r.priority, 0) / active.length), icon: '📊', color: 'text-amber-600', subtext: 'Priority score' }
  ];
});

const filteredRoles = computed(() => {
  return roles.value.filter(r => {
    const matchesArchived = showArchived.value ? !!r.archived_at : !r.archived_at;
    const matchesSearch = !searchQuery.value || r.name.toLowerCase().includes(searchQuery.value.toLowerCase());
    return matchesArchived && matchesSearch;
  });
});

// Functions
const getRoleColor = (name) => {
  const colors = {
    'Super Admin': 'bg-gradient-to-br from-rose-500 to-rose-600 shadow-rose-500/20',
    'HR Manager': 'bg-gradient-to-br from-blue-500 to-blue-600 shadow-blue-500/20',
    'Department Head': 'bg-gradient-to-br from-indigo-500 to-indigo-600 shadow-indigo-500/20',
    'Employee': 'bg-gradient-to-br from-emerald-500 to-emerald-600 shadow-emerald-500/20',
    'Viewer': 'bg-gradient-to-br from-slate-400 to-slate-500'
  };
  return colors[name] || 'bg-gradient-to-br from-purple-500 to-purple-600';
};

const getRoleBgColor = (name) => {
  const colors = {
    'Super Admin': 'bg-rose-50 text-rose-600',
    'HR Manager': 'bg-blue-50 text-blue-600',
    'Department Head': 'bg-indigo-50 text-indigo-600',
    'Employee': 'bg-emerald-50 text-emerald-600',
    'Viewer': 'bg-slate-50 text-slate-500'
  };
  return colors[name] || 'bg-purple-50 text-purple-600';
};

const openModal = (type, data = null) => { 
  activeModal.value = type; 
  if (data) { selectedRole.value = data; form.value = { ...data }; }
  else { form.value = { name: '', description: '', priority: 50, landing_page: 'Dashboard', status: 'Active' }; }
};
const closeModal = () => { activeModal.value = null; selectedRole.value = null; };
const submitForm = () => { closeModal(); };
const archiveRole = (id) => { const r = roles.value.find(r => r.id === id); if (r) r.archived_at = new Date().toISOString(); };
const restoreRole = (id) => { const r = roles.value.find(r => r.id === id); if (r) r.archived_at = null; };
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
.line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
</style>