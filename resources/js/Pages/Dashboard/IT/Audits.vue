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
                <span class="hover:text-slate-700 cursor-pointer transition-colors">Security</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-800 font-semibold">Audit Logs</span>
              </nav>
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Audit Logs</h1>
              <p class="text-sm text-slate-500 mt-1.5">Track all system activities. Logs are automatically generated and cannot be modified.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <button @click="exportLogs('csv')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                📥 Export CSV
              </button>
              <button @click="exportLogs('excel')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                📊 Export Excel
              </button>
              <button @click="exportLogs('pdf')" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                📄 Export PDF
              </button>
              <button @click="printLogs" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🖨️ Print
              </button>
              <button @click="refreshData" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🔄 Refresh
              </button>
            </div>
          </div>
        </header>

        <!-- KPI METRICS ROW -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3 mb-6">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer"
               @click="applyQuickFilter(metric.filter)">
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
            <!-- Search -->
            <div class="relative flex-1 min-w-[200px]">
              <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
              <input v-model="searchQuery" type="text" placeholder="Search by user, module, record name, or log ID..." 
                     class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
            </div>
            <!-- Filters -->
            <select v-model="filterUser" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
              <option value="">All Users</option>
              <option>John Smith</option><option>Sarah Connor</option><option>Emily Parker</option><option>System</option>
            </select>
            <select v-model="filterModule" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
              <option value="">All Modules</option>
              <option>HR</option><option>Finance</option><option>IT Admin</option><option>Security</option><option>System</option>
            </select>
            <select v-model="filterAction" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
              <option value="">All Actions</option>
              <option value="create">Create</option><option value="update">Update</option><option value="delete">Delete</option>
              <option value="login">Login</option><option value="logout">Logout</option><option value="password_reset">Password Reset</option>
              <option value="permission_change">Permission Changed</option><option value="role_assigned">Role Assigned</option>
            </select>
            <select v-model="filterStatus" class="bg-white border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
              <option value="">All Statuses</option>
              <option value="success">Success</option><option value="failed">Failed</option><option value="warning">Warning</option>
            </select>
            <!-- Date Range -->
            <div class="flex items-center gap-2">
              <input type="date" v-model="filterDateFrom" class="px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer" />
              <span class="text-xs text-slate-400">to</span>
              <input type="date" v-model="filterDateTo" class="px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer" />
            </div>
            <!-- Clear Filters -->
            <button @click="clearFilters" class="px-3 py-2.5 text-xs text-blue-600 hover:text-blue-700 font-semibold hover:bg-blue-50 rounded-xl transition-colors">
              Clear Filters
            </button>
          </div>
        </div>

        <!-- DATA TABLE -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-4">Log ID</th>
                  <th class="py-3 px-4">Date & Time</th>
                  <th class="py-3 px-4">User</th>
                  <th class="py-3 px-4">Module</th>
                  <th class="py-3 px-4">Action</th>
                  <th class="py-3 px-4">Record</th>
                  <th class="py-3 px-4 text-center">Status</th>
                  <th class="py-3 px-4">IP Address</th>
                  <th class="py-3 px-4 text-right">Details</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="log in filteredLogs" :key="log.id" 
                    class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs cursor-pointer"
                    @click="openLogDetails(log)">
                  <!-- Log ID -->
                  <td class="py-3 px-4">
                    <span class="font-mono text-[10px] text-blue-600 font-semibold bg-blue-50 px-2 py-0.5 rounded">{{ log.logId }}</span>
                  </td>
                  <!-- Date & Time -->
                  <td class="py-3 px-4">
                    <div class="font-medium text-slate-700">{{ log.date }}</div>
                    <div class="text-[10px] text-slate-400">{{ log.time }}</div>
                  </td>
                  <!-- User -->
                  <td class="py-3 px-4">
                    <div class="flex items-center gap-2">
                      <div :class="['w-6 h-6 rounded-full flex items-center justify-center text-[8px] font-bold text-white shadow-sm',
                        log.user === 'System' ? 'bg-gradient-to-br from-slate-400 to-slate-500' : 'bg-gradient-to-br from-blue-400 to-blue-500']">
                        {{ log.userAvatar }}
                      </div>
                      <div>
                        <span class="font-semibold text-slate-800">{{ log.user }}</span>
                        <div class="text-[10px] text-slate-400">{{ log.role }}</div>
                      </div>
                    </div>
                  </td>
                  <!-- Module -->
                  <td class="py-3 px-4">
                    <span class="px-2 py-0.5 bg-indigo-50 text-indigo-700 rounded-lg text-[10px] font-medium">{{ log.module }}</span>
                  </td>
                  <!-- Action -->
                  <td class="py-3 px-4">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-lg text-[10px] font-semibold', getActionBadge(log.action)]">
                      {{ getActionIcon(log.action) }} {{ log.action }}
                    </span>
                  </td>
                  <!-- Record -->
                  <td class="py-3 px-4">
                    <span class="font-medium text-slate-700">{{ log.recordName }}</span>
                    <div class="text-[10px] text-slate-400">ID: {{ log.recordId }}</div>
                  </td>
                  <!-- Status -->
                  <td class="py-3 px-4 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold border shadow-sm',
                      log.status === 'Success' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                      log.status === 'Failed' ? 'bg-rose-50 text-rose-700 border-rose-200' :
                      'bg-amber-50 text-amber-700 border-amber-200']">
                      <span :class="['w-1.5 h-1.5 rounded-full',
                        log.status === 'Success' ? 'bg-emerald-500' :
                        log.status === 'Failed' ? 'bg-rose-500' : 'bg-amber-500']"></span>
                      {{ log.status }}
                    </span>
                  </td>
                  <!-- IP Address -->
                  <td class="py-3 px-4">
                    <span class="font-mono text-[10px] text-slate-500">{{ log.ipAddress }}</span>
                    <div class="text-[9px] text-slate-400">{{ log.browser }}</div>
                  </td>
                  <!-- Details Button -->
                  <td class="py-3 px-4 text-right">
                    <button @click.stop="openLogDetails(log)" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-[10px] font-semibold transition-all shadow-sm hover:shadow-md">
                      👁️ View
                    </button>
                  </td>
                </tr>
                <tr v-if="filteredLogs.length === 0">
                  <td colspan="9" class="py-16 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center mx-auto mb-4 shadow-inner">
                      <span class="text-3xl">📋</span>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700 mb-1">No Audit Logs Found</h3>
                    <p class="text-xs text-slate-400">Try adjusting your filters or date range.</p>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="p-4 border-t border-slate-100 flex items-center justify-between">
            <span class="text-xs text-slate-500">Showing {{ filteredLogs.length }} of {{ logs.length }} log entries</span>
            <div class="flex items-center gap-1">
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">← Previous</button>
              <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold">1</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">2</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">3</button>
              <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">Next →</button>
            </div>
          </div>
        </div>

        <!-- LOG DETAILS DRAWER -->
        <Transition name="drawer">
          <div v-if="selectedLog" class="fixed inset-0 z-50 flex justify-end">
            <!-- Overlay -->
            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="selectedLog = null"></div>
            
            <!-- Drawer -->
            <div class="relative w-full max-w-lg bg-white h-full overflow-y-auto shadow-2xl">
              
              <!-- Drawer Header -->
              <div class="sticky top-0 bg-white border-b border-slate-100 p-6 flex items-center justify-between z-10">
                <div>
                  <h3 class="text-sm font-bold text-slate-900">Audit Log Details</h3>
                  <p class="text-xs text-slate-500 mt-0.5">Log ID: {{ selectedLog.logId }}</p>
                </div>
                <button @click="selectedLog = null" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
              </div>

              <!-- Drawer Content -->
              <div class="p-6 space-y-6">
                
                <!-- General Information -->
                <div>
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span> General Information
                  </h4>
                  <div class="space-y-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl p-4">
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Log ID</span><span class="font-mono font-semibold text-slate-800">{{ selectedLog.logId }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Date & Time</span><span class="font-semibold text-slate-800">{{ selectedLog.date }} at {{ selectedLog.time }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">User</span><span class="font-semibold text-slate-800">{{ selectedLog.user }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Employee</span><span class="font-semibold text-slate-800">{{ selectedLog.employee || 'N/A' }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Role</span><span class="font-semibold text-slate-800">{{ selectedLog.role }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Status</span>
                      <span :class="['font-semibold',
                        selectedLog.status === 'Success' ? 'text-emerald-600' :
                        selectedLog.status === 'Failed' ? 'text-rose-600' : 'text-amber-600']">{{ selectedLog.status }}</span></div>
                  </div>
                </div>

                <!-- Activity Information -->
                <div>
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-purple-500 rounded-full"></span> Activity Information
                  </h4>
                  <div class="space-y-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl p-4">
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Module</span><span class="font-semibold text-slate-800">{{ selectedLog.module }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Action</span><span :class="getActionTextColor(selectedLog.action)">{{ selectedLog.action }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Description</span><span class="font-semibold text-slate-800 text-right max-w-[250px]">{{ selectedLog.description }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Record ID</span><span class="font-mono font-semibold text-slate-800">{{ selectedLog.recordId }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Record Name</span><span class="font-semibold text-slate-800">{{ selectedLog.recordName }}</span></div>
                  </div>
                </div>

                <!-- Changes (Before / After) -->
                <div v-if="selectedLog.beforeValue || selectedLog.afterValue">
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-amber-500 rounded-full"></span> Changes
                  </h4>
                  <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-rose-50 border border-rose-100 rounded-xl">
                      <span class="text-[10px] text-rose-500 font-semibold uppercase block mb-2">Before</span>
                      <pre class="text-xs text-slate-700 font-mono whitespace-pre-wrap">{{ selectedLog.beforeValue || 'N/A' }}</pre>
                    </div>
                    <div class="p-4 bg-emerald-50 border border-emerald-100 rounded-xl">
                      <span class="text-[10px] text-emerald-500 font-semibold uppercase block mb-2">After</span>
                      <pre class="text-xs text-slate-700 font-mono whitespace-pre-wrap">{{ selectedLog.afterValue || 'N/A' }}</pre>
                    </div>
                  </div>
                </div>

                <!-- Device Information -->
                <div>
                  <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-1 h-4 bg-teal-500 rounded-full"></span> Device Information
                  </h4>
                  <div class="space-y-2 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl p-4">
                    <div class="flex justify-between text-xs"><span class="text-slate-500">IP Address</span><span class="font-mono font-semibold text-slate-800">{{ selectedLog.ipAddress }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Browser</span><span class="font-semibold text-slate-800">{{ selectedLog.browser }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">OS</span><span class="font-semibold text-slate-800">{{ selectedLog.os }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Device</span><span class="font-semibold text-slate-800">{{ selectedLog.device }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">Country</span><span class="font-semibold text-slate-800">{{ selectedLog.country || 'N/A' }}</span></div>
                    <div class="flex justify-between text-xs"><span class="text-slate-500">City</span><span class="font-semibold text-slate-800">{{ selectedLog.city || 'N/A' }}</span></div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </Transition>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// State
const searchQuery = ref('');
const filterUser = ref('');
const filterModule = ref('');
const filterAction = ref('');
const filterStatus = ref('');
const filterDateFrom = ref('');
const filterDateTo = ref('');
const selectedLog = ref(null);

// Sample Audit Logs Data
const logs = ref([
    { id: 1, logId: 'LOG-2026-0001', date: 'Jul 20, 2026', time: '08:55:23 AM', user: 'John Smith', userAvatar: 'JS', employee: 'John Smith', role: 'HR Manager', module: 'HR', action: 'Update', recordName: 'Employee Record - Maria Garcia', recordId: 'EMP-048', status: 'Success', description: 'Updated contact information for Maria Garcia', beforeValue: 'Phone: +63 917 123 4567', afterValue: 'Phone: +63 917 987 6543', ipAddress: '192.168.1.100', browser: 'Chrome 120', os: 'Windows 11', device: 'Desktop', country: 'Philippines', city: 'Manila' },
    { id: 2, logId: 'LOG-2026-0002', date: 'Jul 20, 2026', time: '09:02:15 AM', user: 'Sarah Connor', userAvatar: 'SC', employee: 'Sarah Connor', role: 'System Administrator', module: 'IT Admin', action: 'Create', recordName: 'User Account - Alex Chen', recordId: 'USR-089', status: 'Success', description: 'Created new user account for Alex Chen', beforeValue: null, afterValue: 'Username: alex.chen | Role: Employee', ipAddress: '192.168.1.102', browser: 'Firefox 121', os: 'macOS 14', device: 'Desktop', country: 'Philippines', city: 'Makati' },
    { id: 3, logId: 'LOG-2026-0003', date: 'Jul 20, 2026', time: '09:15:42 AM', user: 'Emily Parker', userAvatar: 'EP', employee: 'Emily Parker', role: 'HR Manager', module: 'Finance', action: 'Delete', recordName: 'Expense Claim #456', recordId: 'EXP-456', status: 'Warning', description: 'Deleted expense claim - flagged for review', beforeValue: 'Amount: $5,000 | Status: Pending', afterValue: 'DELETED', ipAddress: '192.168.1.103', browser: 'Edge 120', os: 'Windows 11', device: 'Desktop', country: 'Philippines', city: 'Quezon City' },
    { id: 4, logId: 'LOG-2026-0004', date: 'Jul 20, 2026', time: '09:20:00 AM', user: 'System', userAvatar: 'SYS', employee: 'System', role: 'System', module: 'Security', action: 'Login', recordName: 'User Login - Mark Rivera', recordId: 'USR-045', status: 'Success', description: 'Successful login from new device', beforeValue: null, afterValue: 'IP: 192.168.1.200 | Device: Mobile', ipAddress: '192.168.1.200', browser: 'Safari 17', os: 'iOS 17', device: 'Mobile', country: 'Philippines', city: 'Cebu' },
    { id: 5, logId: 'LOG-2026-0005', date: 'Jul 20, 2026', time: '09:25:30 AM', user: 'Admin', userAvatar: 'AD', employee: 'System Administrator', role: 'Super Admin', module: 'IT Admin', action: 'Permission Change', recordName: 'Role: HR Manager', recordId: 'ROLE-003', status: 'Success', description: 'Updated permissions for HR Manager role', beforeValue: 'Permissions: 45', afterValue: 'Permissions: 52 (Added: Export Reports, Delete Records)', ipAddress: '192.168.1.1', browser: 'Chrome 120', os: 'Windows 11', device: 'Desktop', country: 'Philippines', city: 'Manila' },
    { id: 6, logId: 'LOG-2026-0006', date: 'Jul 20, 2026', time: '09:30:00 AM', user: 'Maria Garcia', userAvatar: 'MG', employee: 'Maria Garcia', role: 'Employee', module: 'HR', action: 'Login', recordName: 'User Login', recordId: 'USR-048', status: 'Failed', description: 'Failed login attempt - incorrect password', beforeValue: null, afterValue: 'Attempt #3 | Account locked', ipAddress: '203.0.113.45', browser: 'Chrome 120', os: 'Android 14', device: 'Mobile', country: 'Unknown', city: 'Unknown' },
    { id: 7, logId: 'LOG-2026-0007', date: 'Jul 20, 2026', time: '09:35:00 AM', user: 'Sarah Connor', userAvatar: 'SC', employee: 'Sarah Connor', role: 'System Administrator', module: 'Security', action: 'Password Reset', recordName: 'Password Reset - Maria Garcia', recordId: 'USR-048', status: 'Success', description: 'Password reset initiated by administrator', beforeValue: 'Account: Locked', afterValue: 'Account: Unlocked | Password: Reset', ipAddress: '192.168.1.102', browser: 'Firefox 121', os: 'macOS 14', device: 'Desktop', country: 'Philippines', city: 'Makati' },
    { id: 8, logId: 'LOG-2026-0008', date: 'Jul 20, 2026', time: '09:40:00 AM', user: 'John Smith', userAvatar: 'JS', employee: 'John Smith', role: 'HR Manager', module: 'HR', action: 'Role Assigned', recordName: 'Role Assignment - Alex Chen', recordId: 'USR-089', status: 'Success', description: 'Assigned Employee role to Alex Chen', beforeValue: 'Roles: None', afterValue: 'Roles: Employee', ipAddress: '192.168.1.100', browser: 'Chrome 120', os: 'Windows 11', device: 'Desktop', country: 'Philippines', city: 'Manila' },
    { id: 9, logId: 'LOG-2026-0009', date: 'Jul 20, 2026', time: '09:45:00 AM', user: 'Emily Parker', userAvatar: 'EP', employee: 'Emily Parker', role: 'HR Manager', module: 'HR', action: 'Logout', recordName: 'User Logout', recordId: 'USR-015', status: 'Success', description: 'User logged out', beforeValue: null, afterValue: 'Session ended', ipAddress: '192.168.1.103', browser: 'Edge 120', os: 'Windows 11', device: 'Desktop', country: 'Philippines', city: 'Quezon City' },
    { id: 10, logId: 'LOG-2026-0010', date: 'Jul 19, 2026', time: '05:30:00 PM', user: 'System', userAvatar: 'SYS', employee: 'System', role: 'System', module: 'System', action: 'Delete', recordName: 'Temporary Files', recordId: 'SYS-CLEAN', status: 'Success', description: 'Automatic system cleanup - removed temporary files', beforeValue: 'Temp files: 2.5 GB', afterValue: 'Temp files: 0 GB', ipAddress: '127.0.0.1', browser: 'System', os: 'Linux', device: 'Server', country: 'N/A', city: 'N/A' }
]);

// Computed
const metrics = computed(() => [
    { label: 'Total Logs', value: logs.value.length, icon: '📋', bg: 'bg-blue-50', color: 'text-blue-600', filter: null },
    { label: 'Today', value: logs.value.filter(l => l.date.includes('Jul 20')).length, icon: '📅', bg: 'bg-emerald-50', color: 'text-emerald-600', filter: { date: 'today' } },
    { label: 'Failed', value: logs.value.filter(l => l.status === 'Failed').length, icon: '❌', bg: 'bg-rose-50', color: 'text-rose-600', filter: { status: 'failed' } },
    { label: 'Warnings', value: logs.value.filter(l => l.status === 'Warning').length, icon: '⚠️', bg: 'bg-amber-50', color: 'text-amber-600', filter: { status: 'warning' } },
    { label: 'Logins', value: logs.value.filter(l => l.action === 'Login').length, icon: '🔑', bg: 'bg-indigo-50', color: 'text-indigo-600', filter: { action: 'login' } },
    { label: 'Changes', value: logs.value.filter(l => ['Create','Update','Delete'].includes(l.action)).length, icon: '✏️', bg: 'bg-purple-50', color: 'text-purple-600', filter: { action: 'changes' } },
    { label: 'System', value: logs.value.filter(l => l.user === 'System').length, icon: '🤖', bg: 'bg-slate-100', color: 'text-slate-600', filter: { user: 'system' } }
]);

const filteredLogs = computed(() => {
    return logs.value.filter(l => {
        const ms = !searchQuery.value || l.logId.toLowerCase().includes(searchQuery.value.toLowerCase()) || l.user.toLowerCase().includes(searchQuery.value.toLowerCase()) || l.module.toLowerCase().includes(searchQuery.value.toLowerCase()) || l.recordName.toLowerCase().includes(searchQuery.value.toLowerCase());
        const mu = !filterUser.value || l.user === filterUser.value;
        const mm = !filterModule.value || l.module === filterModule.value;
        const ma = !filterAction.value || l.action.toLowerCase().replace(' ', '_') === filterAction.value;
        const mst = !filterStatus.value || l.status.toLowerCase() === filterStatus.value;
        const mdf = !filterDateFrom.value || new Date(l.date) >= new Date(filterDateFrom.value);
        const mdt = !filterDateTo.value || new Date(l.date) <= new Date(filterDateTo.value);
        return ms && mu && mm && ma && mst && mdf && mdt;
    });
});

// Functions
const getActionBadge = (action) => {
    const badges = {
        'Create': 'bg-emerald-50 text-emerald-700',
        'Update': 'bg-blue-50 text-blue-700',
        'Delete': 'bg-rose-50 text-rose-700',
        'Login': 'bg-indigo-50 text-indigo-700',
        'Logout': 'bg-slate-100 text-slate-600',
        'Password Reset': 'bg-amber-50 text-amber-700',
        'Permission Change': 'bg-purple-50 text-purple-700',
        'Role Assigned': 'bg-teal-50 text-teal-700'
    };
    return badges[action] || 'bg-slate-50 text-slate-600';
};

const getActionIcon = (action) => {
    const icons = {
        'Create': '➕', 'Update': '✏️', 'Delete': '🗑️', 'Login': '🔑',
        'Logout': '🚪', 'Password Reset': '🔐', 'Permission Change': '🔒', 'Role Assigned': '🎭'
    };
    return icons[action] || '📋';
};

const getActionTextColor = (action) => {
    const colors = {
        'Create': 'text-emerald-600 font-semibold', 'Update': 'text-blue-600 font-semibold',
        'Delete': 'text-rose-600 font-semibold', 'Login': 'text-indigo-600 font-semibold',
        'Logout': 'text-slate-600 font-semibold', 'Password Reset': 'text-amber-600 font-semibold',
        'Permission Change': 'text-purple-600 font-semibold', 'Role Assigned': 'text-teal-600 font-semibold'
    };
    return colors[action] || 'text-slate-600 font-semibold';
};

const applyQuickFilter = (filter) => {
    if (!filter) return;
    if (filter.date === 'today') { filterDateFrom.value = '2026-07-20'; filterDateTo.value = '2026-07-20'; }
    if (filter.status === 'failed') filterStatus.value = 'failed';
    if (filter.status === 'warning') filterStatus.value = 'warning';
    if (filter.action === 'login') filterAction.value = 'login';
    if (filter.action === 'changes') { filterAction.value = ''; /* show all changes */ }
    if (filter.user === 'system') filterUser.value = 'System';
};

const clearFilters = () => {
    searchQuery.value = '';
    filterUser.value = '';
    filterModule.value = '';
    filterAction.value = '';
    filterStatus.value = '';
    filterDateFrom.value = '';
    filterDateTo.value = '';
};

const openLogDetails = (log) => { selectedLog.value = log; };
const exportLogs = (format) => { alert(`Exporting audit logs as ${format.toUpperCase()}...`); };
const printLogs = () => { window.print(); };
const refreshData = () => { alert('Data refreshed!'); };
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }

/* Drawer Transition */
.drawer-enter-active, .drawer-leave-active { transition: all 0.3s ease; }
.drawer-enter-from, .drawer-leave-to { opacity: 0; }
.drawer-enter-from .relative, .drawer-leave-to .relative { transform: translateX(100%); }
.drawer-enter-to .relative, .drawer-leave-from .relative { transform: translateX(0); }
</style>