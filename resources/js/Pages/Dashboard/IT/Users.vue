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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">User Management</h1>
              <p class="text-sm text-slate-500 mt-1.5">Manage all ERP user accounts. Create, assign roles, activate/deactivate access, and manage login credentials.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create User
              </button>
              <button @click="exportUsers" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                📤 Export Users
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
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-8">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer">
            <div class="flex items-center justify-between mb-2">
              <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner">
                <span class="text-sm">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-xl font-bold" :class="metric.color">{{ metric.value }}</div>
            <div v-if="metric.subtext" class="text-[9px] text-slate-400 mt-0.5">{{ metric.subtext }}</div>
          </div>
        </div>

        <!-- USER CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 mb-8">
          
          <div v-for="user in filteredUsers" :key="user.id" 
               :class="[
                 'bg-white rounded-2xl border shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 backdrop-blur-sm overflow-hidden group',
                 user.archived_at ? 'border-amber-200/60 opacity-75 hover:opacity-90' : user.status === 'Active' ? 'border-slate-200/60' : 'border-rose-200/60'
               ]">
            
            <!-- Card Header -->
            <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
              <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                  <div :class="[
                    'w-12 h-12 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg transition-all duration-300 group-hover:scale-110',
                    user.archived_at ? 'bg-gradient-to-br from-amber-400 to-amber-500' : 
                    user.status === 'Active' ? 'bg-gradient-to-br from-blue-500 to-blue-600 shadow-blue-500/20' : 
                    'bg-gradient-to-br from-rose-400 to-rose-500'
                  ]">
                    <img v-if="user.profile_picture" :src="user.profile_picture" class="w-full h-full rounded-full object-cover" />
                    <span v-else>{{ user.avatar }}</span>
                  </div>
                  <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-900 truncate">{{ user.username }}</h3>
                    <span class="text-[10px] text-slate-500">{{ user.employee_name }}</span>
                  </div>
                </div>
                <div class="flex items-center gap-1">
                  <span :class="['inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                    user.archived_at ? 'bg-amber-50 text-amber-700 border-amber-200' :
                    user.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                    user.status === 'Locked' ? 'bg-rose-50 text-rose-700 border-rose-200' :
                    'bg-slate-50 text-slate-500 border-slate-200'
                  ]">
                    <span :class="['w-1.5 h-1.5 rounded-full',
                      user.archived_at ? 'bg-amber-500' :
                      user.status === 'Active' ? 'bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/30' :
                      user.status === 'Locked' ? 'bg-rose-500' : 'bg-slate-400']"></span>
                    {{ user.archived_at ? 'Archived' : user.status }}
                  </span>
                  <div class="relative">
                    <button @click="toggleActionMenu(user.id)" class="p-1 hover:bg-slate-100 rounded-lg transition-colors">
                      <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                      </svg>
                    </button>
                    <!-- Action Dropdown -->
                    <div v-if="activeActionMenu === user.id" class="absolute right-0 top-8 w-48 bg-white border border-slate-200 rounded-xl shadow-2xl z-10 py-1">
                      <button @click="openModal('edit', user)" class="w-full text-left px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">✏️ Edit User</button>
                      <button @click="viewLoginHistory(user)" class="w-full text-left px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">📋 Login History</button>
                      <button @click="viewAuditHistory(user)" class="w-full text-left px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">🕒 Audit History</button>
                      <button @click="viewActiveSessions(user)" class="w-full text-left px-4 py-2 text-xs text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition-colors">🟢 Active Sessions</button>
                      <hr class="my-1 border-slate-100" />
                      <button v-if="!user.archived_at && user.status === 'Active'" @click="lockUser(user.id)" class="w-full text-left px-4 py-2 text-xs text-amber-600 hover:bg-amber-50 transition-colors">🔒 Lock Account</button>
                      <button v-if="!user.archived_at && user.status === 'Locked'" @click="unlockUser(user.id)" class="w-full text-left px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50 transition-colors">🔓 Unlock Account</button>
                      <button v-if="!user.archived_at" @click="resetPassword(user.id)" class="w-full text-left px-4 py-2 text-xs text-purple-600 hover:bg-purple-50 transition-colors">🔐 Reset Password</button>
                      <button v-if="!user.archived_at && user.status === 'Active'" @click="deactivateUser(user.id)" class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 transition-colors">🚫 Deactivate</button>
                      <button v-if="!user.archived_at && user.status !== 'Active'" @click="activateUser(user.id)" class="w-full text-left px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50 transition-colors">✅ Activate</button>
                      <button v-if="!user.archived_at" @click="archiveUser(user.id)" class="w-full text-left px-4 py-2 text-xs text-amber-600 hover:bg-amber-50 transition-colors">📦 Archive</button>
                      <button v-if="user.archived_at" @click="restoreUser(user.id)" class="w-full text-left px-4 py-2 text-xs text-emerald-600 hover:bg-emerald-50 transition-colors">↩️ Restore</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Card Details -->
            <div class="p-5 space-y-3">
              <div class="grid grid-cols-2 gap-2 text-xs">
                <div class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm">
                  <span class="text-slate-400 block">📧 Email</span>
                  <span class="font-semibold text-slate-800 truncate">{{ user.email }}</span>
                </div>
                <div class="p-2.5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm">
                  <span class="text-slate-400 block">📱 Phone</span>
                  <span class="font-semibold text-slate-800">{{ user.phone || '—' }}</span>
                </div>
              </div>

              <!-- Organization Info -->
              <div class="space-y-1.5 pt-2 border-t border-slate-100">
                <div class="flex justify-between text-xs"><span class="text-slate-500">Company</span><span class="font-semibold text-slate-800">{{ user.company }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-slate-500">Branch</span><span class="font-semibold text-slate-800">{{ user.branch }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-slate-500">Department</span><span class="font-semibold text-slate-800">{{ user.department }}</span></div>
                <div class="flex justify-between text-xs"><span class="text-slate-500">Position</span><span class="font-semibold text-slate-800">{{ user.position }}</span></div>
              </div>

              <!-- Roles -->
              <div class="pt-2 border-t border-slate-100">
                <span class="text-[10px] text-slate-400 block mb-1.5">Assigned Roles</span>
                <div class="flex flex-wrap gap-1">
                  <span v-for="role in user.roles" :key="role" class="px-2 py-0.5 bg-gradient-to-br from-purple-50 to-purple-100 text-purple-700 border border-purple-100 rounded-lg text-[9px] font-medium shadow-sm">{{ role }}</span>
                </div>
              </div>

              <!-- Last Login -->
              <div class="flex items-center gap-2 text-xs text-slate-500 pt-1">
                <span>🕐 Last Login:</span>
                <span class="font-semibold">{{ user.last_login || 'Never' }}</span>
              </div>
            </div>

            <!-- Card Actions Footer -->
            <div class="px-5 py-3 border-t border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center gap-2">
              <button @click="openModal('edit', user)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-blue-50 hover:to-blue-100 hover:text-blue-700 hover:border-blue-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">✏️ Edit</button>
              <button @click="openModal('roles', user)" class="flex-1 px-3 py-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-purple-50 hover:to-purple-100 hover:text-purple-700 hover:border-purple-200 text-slate-700 rounded-xl text-[11px] font-semibold transition-all duration-200 shadow-sm hover:shadow-md text-center">🎭 Roles</button>
              <button v-if="!user.archived_at" @click="archiveUser(user.id)" class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-amber-50 hover:to-amber-100 hover:text-amber-700 hover:border-amber-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">📦</button>
              <button v-else @click="restoreUser(user.id)" class="p-2 bg-white border border-slate-200 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-emerald-100 hover:text-emerald-700 hover:border-emerald-200 text-slate-600 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">↩️</button>
            </div>
          </div>

          <!-- Empty State -->
          <div v-if="filteredUsers.length === 0" class="col-span-full">
            <div class="text-center py-16 bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-4xl">👥</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">No Users Found</h3>
              <p class="text-sm text-slate-500 mb-6">{{ showArchived ? 'No archived users available.' : 'Create your first user account to get started.' }}</p>
              <button v-if="!showArchived" @click="openModal('create')" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create User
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
                <input v-model="searchQuery" type="text" placeholder="Search users..." class="w-64 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
              </div>
            </div>
            <div class="flex items-center gap-2">
              <select v-model="filterStatus" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Statuses</option>
                <option>Active</option>
                <option>Inactive</option>
                <option>Locked</option>
              </select>
              <select v-model="filterDepartment" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                <option value="">All Departments</option>
                <option>Engineering</option>
                <option>Sales</option>
                <option>HR</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">User</th>
                  <th class="py-3 px-5">Employee</th>
                  <th class="py-3 px-5">Organization</th>
                  <th class="py-3 px-5">Roles</th>
                  <th class="py-3 px-5">Last Login</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="user in filteredUsers" :key="user.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs">
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-3">
                      <div :class="['w-8 h-8 rounded-full flex items-center justify-center text-white font-bold text-[10px] shadow-md',
                        user.status === 'Active' ? 'bg-gradient-to-br from-blue-500 to-blue-600' : 'bg-gradient-to-br from-slate-400 to-slate-500']">
                        {{ user.avatar }}
                      </div>
                      <div>
                        <div class="font-bold text-slate-900">{{ user.username }}</div>
                        <div class="text-[10px] text-slate-400">{{ user.email }}</div>
                      </div>
                    </div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-slate-700 font-medium">{{ user.employee_name }}</div>
                    <div class="text-[10px] text-slate-400">{{ user.position }}</div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="text-slate-700">{{ user.department }}</div>
                    <div class="text-[10px] text-slate-400">{{ user.branch }}</div>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex flex-wrap gap-1">
                      <span v-for="role in user.roles.slice(0,2)" :key="role" class="px-2 py-0.5 bg-purple-50 text-purple-700 rounded-lg text-[9px] font-medium">{{ role }}</span>
                      <span v-if="user.roles.length > 2" class="text-[9px] text-slate-400">+{{ user.roles.length - 2 }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-5 text-slate-500">{{ user.last_login || 'Never' }}</td>
                  <td class="py-3 px-5 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                      user.archived_at ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                      user.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                      user.status === 'Locked' ? 'bg-rose-50 text-rose-700 border border-rose-200' :
                      'bg-slate-50 text-slate-500 border border-slate-200']">
                      {{ user.archived_at ? 'Archived' : user.status }}
                    </span>
                  </td>
                  <td class="py-3 px-5">
                    <div class="flex justify-end gap-1">
                      <button @click="openModal('edit', user)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all">✏️</button>
                      <button @click="openModal('roles', user)" class="p-1.5 hover:bg-purple-50 rounded-lg text-slate-400 hover:text-purple-600 transition-all">🎭</button>
                      <button v-if="!user.archived_at" @click="archiveUser(user.id)" class="p-1.5 hover:bg-amber-50 rounded-lg text-slate-400 hover:text-amber-600 transition-all">📦</button>
                      <button v-else @click="restoreUser(user.id)" class="p-1.5 hover:bg-emerald-50 rounded-lg text-slate-400 hover:text-emerald-600 transition-all">↩️</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">Showing {{ filteredUsers.length }} of {{ users.length }} users</span>
            <div class="flex items-center gap-1">
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">← Previous</button>
              <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold">1</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">2</button>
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
                  {{ activeModal === 'create' ? 'Create User' : activeModal === 'roles' ? 'Assign Roles' : 'Edit User' }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Configure user account and access settings.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <!-- Create/Edit Form -->
            <div v-if="activeModal === 'create' || activeModal === 'edit'" class="p-6 space-y-4">
              <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Username</label><input v-model="form.username" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Email</label><input v-model="form.email" type="email" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" /></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employee</label><select v-model="form.employee_id" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option value="">Select Employee</option><option>John Smith</option><option>Maria Garcia</option></select></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Phone</label><input v-model="form.phone" type="text" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                <div v-if="activeModal === 'create'"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Password</label><input v-model="form.password" type="password" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                <div v-if="activeModal === 'create'"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirm Password</label><input v-model="form.password_confirmation" type="password" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200" /></div>
                <div v-if="activeModal === 'edit'"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label><select v-model="form.status" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option>Active</option><option>Inactive</option><option>Locked</option></select></div>
                <div v-if="activeModal === 'edit'"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Force Password Reset</label><select class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer"><option :value="false">No</option><option :value="true">Yes</option></select></div>
              </div>
            </div>

            <!-- Roles Form -->
            <div v-if="activeModal === 'roles'" class="p-6 space-y-3">
              <p class="text-xs text-slate-500">Select roles to assign to this user. Permissions will be inherited from assigned roles.</p>
              <div class="space-y-2">
                <label v-for="role in availableRoles" :key="role" class="flex items-center gap-3 p-3 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent rounded-xl cursor-pointer transition-all duration-200 border border-transparent hover:border-blue-100">
                  <input type="checkbox" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer" />
                  <span class="text-xs text-slate-700 font-medium">{{ role }}</span>
                </label>
              </div>
              <div class="mt-4 p-3 bg-gradient-to-r from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl">
                <p class="text-xs font-semibold text-blue-700">📋 View Assigned Permissions</p>
                <p class="text-[10px] text-blue-600 mt-1">Click to see all permissions from assigned roles</p>
              </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
              <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">Cancel</button>
              <button @click="submitForm" class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5">
                {{ activeModal === 'create' ? 'Create User' : activeModal === 'roles' ? 'Save Roles' : 'Update User' }}
              </button>
            </div>
          </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl">
            <div class="p-6 text-center">
              <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-3xl">🗑️</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">Delete User</h3>
              <p class="text-sm text-slate-500 mb-6">Are you sure you want to delete this user? This action cannot be undone.</p>
              <div class="flex items-center justify-center gap-3">
                <button @click="showDeleteModal = false" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm">Cancel</button>
                <button @click="confirmDelete" class="px-5 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-rose-500/25">Delete User</button>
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
const showDeleteModal = ref(false);
const activeActionMenu = ref(null);
const searchQuery = ref('');
const filterStatus = ref('');
const filterDepartment = ref('');

const users = ref([
  { id: 1, username: 'john.smith', avatar: 'JS', employee_name: 'John Smith', email: 'john@nexus.com', phone: '+1 555-0101', profile_picture: null, company: 'Nexus Corp', branch: 'HQ', department: 'Engineering', position: 'Senior Software Engineer', status: 'Active', roles: ['Employee', 'Developer'], last_login: '2026-07-19 08:55 AM', archived_at: null },
  { id: 2, username: 'maria.garcia', avatar: 'MG', employee_name: 'Maria Garcia', email: 'maria@nexus.com', phone: '+1 555-0102', profile_picture: null, company: 'Nexus Corp', branch: 'HQ', department: 'Engineering', position: 'Product Manager', status: 'Active', roles: ['Employee', 'Manager'], last_login: '2026-07-19 09:00 AM', archived_at: null },
  { id: 3, username: 'sarah.connor', avatar: 'SC', employee_name: 'Sarah Connor', email: 'sarah@nexus.com', phone: '+1 555-0103', profile_picture: null, company: 'Nexus Corp', branch: 'HQ', department: 'Engineering', position: 'Director of Engineering', status: 'Active', roles: ['Department Head', 'Admin'], last_login: '2026-07-19 07:30 AM', archived_at: null },
  { id: 4, username: 'alex.chen', avatar: 'AC', employee_name: 'Alex Chen', email: 'alex@nexus.com', phone: '+1 555-0104', profile_picture: null, company: 'Nexus Corp', branch: 'Asia', department: 'Sales', position: 'Sales Manager', status: 'Locked', roles: ['Employee'], last_login: '2026-07-15 02:00 PM', archived_at: null },
  { id: 5, username: 'legacy.user', avatar: 'LU', employee_name: 'Robert Kim', email: 'robert@nexus.com', phone: null, profile_picture: null, company: 'Nexus Corp', branch: 'HQ', department: 'Operations', position: 'Legacy Specialist', status: 'Inactive', roles: ['Employee'], last_login: '2025-12-01', archived_at: '2026-06-15T00:00:00.000Z' }
]);

const form = ref({ username: '', email: '', employee_id: '', phone: '', password: '', password_confirmation: '', status: 'Active' });
const availableRoles = ['Super Admin', 'Admin', 'HR Manager', 'Department Head', 'Manager', 'Developer', 'Employee', 'Viewer', 'Auditor'];

// Computed
const archivedCount = computed(() => users.value.filter(u => u.archived_at).length);

const metrics = computed(() => {
  const active = users.value.filter(u => !u.archived_at && u.status === 'Active').length;
  const inactive = users.value.filter(u => !u.archived_at && u.status === 'Inactive').length;
  const locked = users.value.filter(u => !u.archived_at && u.status === 'Locked').length;
  return [
    { label: 'Total Users', value: users.value.filter(u => !u.archived_at).length, icon: '👥', color: 'text-slate-900', subtext: 'Active accounts' },
    { label: 'Active', value: active, icon: '✅', color: 'text-emerald-600', subtext: 'Currently active' },
    { label: 'Inactive', value: inactive, icon: '💤', color: 'text-slate-500', subtext: 'Deactivated' },
    { label: 'Locked', value: locked, icon: '🔒', color: 'text-rose-600', subtext: 'Security locked' },
    { label: 'Online Now', value: '87', icon: '🟢', color: 'text-teal-600', subtext: 'Live sessions' },
    { label: 'Roles', value: '24', icon: '🎭', color: 'text-purple-600', subtext: 'Active roles' },
    { label: 'Permissions', value: '156', icon: '🔑', color: 'text-amber-600', subtext: 'Granular' },
    { label: 'Archived', value: archivedCount.value, icon: '📦', color: 'text-amber-600', subtext: 'Stored records' }
  ];
});

const filteredUsers = computed(() => {
  return users.value.filter(u => {
    const matchesArchived = showArchived.value ? !!u.archived_at : !u.archived_at;
    const matchesSearch = !searchQuery.value || u.username.toLowerCase().includes(searchQuery.value.toLowerCase()) || u.email.toLowerCase().includes(searchQuery.value.toLowerCase()) || u.employee_name.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesStatus = !filterStatus.value || u.status === filterStatus.value;
    const matchesDept = !filterDepartment.value || u.department === filterDepartment.value;
    return matchesArchived && matchesSearch && matchesStatus && matchesDept;
  });
});

// Functions
const toggleActionMenu = (id) => { activeActionMenu.value = activeActionMenu.value === id ? null : id; };
const openModal = (type, data = null) => { activeModal.value = type; activeActionMenu.value = null; if (data) form.value = { ...data }; };
const closeModal = () => { activeModal.value = null; };
const submitForm = () => { closeModal(); };
const confirmDelete = () => { showDeleteModal.value = false; };

const archiveUser = (id) => { const u = users.value.find(u => u.id === id); if (u) u.archived_at = new Date().toISOString(); activeActionMenu.value = null; };
const restoreUser = (id) => { const u = users.value.find(u => u.id === id); if (u) u.archived_at = null; activeActionMenu.value = null; };
const lockUser = (id) => { const u = users.value.find(u => u.id === id); if (u) u.status = 'Locked'; activeActionMenu.value = null; };
const unlockUser = (id) => { const u = users.value.find(u => u.id === id); if (u) u.status = 'Active'; activeActionMenu.value = null; };
const activateUser = (id) => { const u = users.value.find(u => u.id === id); if (u) u.status = 'Active'; activeActionMenu.value = null; };
const deactivateUser = (id) => { const u = users.value.find(u => u.id === id); if (u) u.status = 'Inactive'; activeActionMenu.value = null; };
const resetPassword = (id) => { alert('Password reset link sent to user.'); activeActionMenu.value = null; };
const viewLoginHistory = (user) => { alert('Viewing login history for ' + user.username); activeActionMenu.value = null; };
const viewAuditHistory = (user) => { alert('Viewing audit history for ' + user.username); activeActionMenu.value = null; };
const viewActiveSessions = (user) => { alert('Viewing active sessions for ' + user.username); activeActionMenu.value = null; };
const exportUsers = () => { alert('Exporting users to CSV...'); };
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>