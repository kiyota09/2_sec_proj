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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Session Management</h1>
              <p class="text-sm text-slate-500 mt-1.5">Track and control active user sessions across all devices. Monitor login activity and manage session security.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button @click="refreshSessions" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🔄 Refresh
              </button>
              <button @click="showLogoutAllModal = true" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-rose-500/25 hover:-translate-y-0.5">
                🚫 Logout All Users
              </button>
            </div>
          </div>
        </header>

        <!-- KPI METRICS ROW -->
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

        <!-- MAIN CONTENT: TWO COLUMN LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
          
          <!-- LEFT COLUMN (2/3) -->
          <div class="lg:col-span-2 space-y-6">
            
            <!-- ACTIVE SESSIONS TABLE -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                    Active Sessions
                  </h3>
                  <p class="text-xs text-slate-500 mt-0.5">Currently logged-in users across all devices</p>
                </div>
                <div class="flex items-center gap-2">
                  <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                    <input v-model="searchQuery" type="text" placeholder="Search sessions..." class="w-48 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200" />
                  </div>
                  <select v-model="filterDevice" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm transition-all duration-200 cursor-pointer">
                    <option value="">All Devices</option>
                    <option>Desktop</option>
                    <option>Mobile</option>
                    <option>Tablet</option>
                  </select>
                </div>
              </div>

              <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                  <thead>
                    <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                      <th class="py-3 px-4">User</th>
                      <th class="py-3 px-4">Session ID</th>
                      <th class="py-3 px-4">Device</th>
                      <th class="py-3 px-4">Browser</th>
                      <th class="py-3 px-4">OS</th>
                      <th class="py-3 px-4">IP Address</th>
                      <th class="py-3 px-4">Login Time</th>
                      <th class="py-3 px-4">Last Activity</th>
                      <th class="py-3 px-4 text-center">Status</th>
                      <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100">
                    <tr v-for="session in filteredSessions" :key="session.id" 
                        :class="['hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs',
                                 session.suspicious ? 'bg-amber-50/30' : '']">
                      <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                          <div :class="['w-7 h-7 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow-md',
                                       session.suspicious ? 'bg-gradient-to-br from-amber-400 to-amber-500' : 'bg-gradient-to-br from-blue-500 to-blue-600']">
                            {{ session.avatar }}
                          </div>
                          <div>
                            <div class="font-semibold text-slate-800">{{ session.user }}</div>
                            <div class="text-[10px] text-slate-400">{{ session.email }}</div>
                          </div>
                        </div>
                      </td>
                      <td class="py-3 px-4 font-mono text-[10px] text-slate-500 max-w-[100px] truncate" :title="session.session_id">
                        {{ session.session_id.substring(0, 12) }}...
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex items-center gap-1.5">
                          <span :class="['text-sm', getDeviceIcon(session.device)]"></span>
                          <span class="text-slate-600">{{ session.device }}</span>
                        </div>
                      </td>
                      <td class="py-3 px-4 text-slate-600">{{ session.browser }}</td>
                      <td class="py-3 px-4 text-slate-600">{{ session.os }}</td>
                      <td class="py-3 px-4 font-mono text-[10px] text-slate-500">{{ session.ip }}</td>
                      <td class="py-3 px-4 text-slate-500">{{ session.login_time }}</td>
                      <td class="py-3 px-4 text-slate-500">{{ session.last_activity }}</td>
                      <td class="py-3 px-4 text-center">
                        <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                          session.status === 'Active' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                          session.status === 'Idle' ? 'bg-amber-50 text-amber-700 border border-amber-200' :
                          'bg-slate-50 text-slate-500 border border-slate-200']">
                          <span :class="['w-1.5 h-1.5 rounded-full',
                            session.status === 'Active' ? 'bg-emerald-500 animate-pulse shadow-lg shadow-emerald-500/30' :
                            session.status === 'Idle' ? 'bg-amber-500' : 'bg-slate-400']"></span>
                          {{ session.status }}
                        </span>
                      </td>
                      <td class="py-3 px-4">
                        <div class="flex justify-end gap-1">
                          <button @click="terminateSession(session)" class="p-1.5 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-600 transition-all" title="Terminate Session">
                            🚫
                          </button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="p-4 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs text-slate-500">Showing {{ filteredSessions.length }} of {{ sessions.length }} active sessions</span>
                <div class="flex items-center gap-1">
                  <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">← Previous</button>
                  <button class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-semibold">1</button>
                  <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">2</button>
                  <button class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">Next →</button>
                </div>
              </div>
            </div>

            <!-- SESSION TIMEOUT CONFIG -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-indigo-500 rounded-full"></span>
                  Session Timeout Configuration
                </h3>
              </div>
              <div class="p-5">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center">
                    <span class="text-lg">⏰</span>
                    <div class="text-2xl font-bold text-slate-900 mt-2">120</div>
                    <p class="text-xs text-slate-500 mt-1">Session Lifetime (minutes)</p>
                    <p class="text-[10px] text-slate-400">Auto logout after inactivity</p>
                  </div>
                  <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center">
                    <span class="text-lg">🔒</span>
                    <div class="text-2xl font-bold text-slate-900 mt-2">15</div>
                    <p class="text-xs text-slate-500 mt-1">Idle Timeout (minutes)</p>
                    <p class="text-[10px] text-slate-400">Mark as idle after inactivity</p>
                  </div>
                  <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center">
                    <span class="text-lg">📱</span>
                    <div class="text-2xl font-bold text-slate-900 mt-2">5</div>
                    <p class="text-xs text-slate-500 mt-1">Max Concurrent Sessions</p>
                    <p class="text-[10px] text-slate-400">Per user limit</p>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN (1/3) -->
          <div class="space-y-6">
            
            <!-- DEVICE DISTRIBUTION -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm p-5">
              <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-1.5 h-5 bg-purple-500 rounded-full"></span>
                Device Distribution
              </h3>
              <div class="space-y-3">
                <div v-for="device in deviceDistribution" :key="device.name" class="flex items-center gap-3">
                  <span class="text-lg w-8 text-center">{{ device.icon }}</span>
                  <div class="flex-1">
                    <div class="flex justify-between text-xs mb-1">
                      <span class="font-semibold text-slate-700">{{ device.name }}</span>
                      <span class="text-slate-500">{{ device.count }} ({{ device.percent }}%)</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden shadow-inner">
                      <div class="h-full rounded-full shadow-lg transition-all duration-500" :class="device.color" :style="{ width: device.percent + '%' }"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- OS DISTRIBUTION -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm p-5">
              <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                <span class="w-1.5 h-5 bg-teal-500 rounded-full"></span>
                Operating Systems
              </h3>
              <div class="space-y-3">
                <div v-for="os in osDistribution" :key="os.name" class="flex items-center gap-3">
                  <span class="text-lg w-8 text-center">{{ os.icon }}</span>
                  <div class="flex-1">
                    <div class="flex justify-between text-xs mb-1">
                      <span class="font-semibold text-slate-700">{{ os.name }}</span>
                      <span class="text-slate-500">{{ os.count }}</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden shadow-inner">
                      <div class="h-full rounded-full shadow-lg transition-all duration-500" :class="os.color" :style="{ width: os.percent + '%' }"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- SUSPICIOUS ACTIVITY -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-rose-500 rounded-full"></span>
                  Security Alerts
                </h3>
              </div>
              <div class="p-4 space-y-3">
                <!-- Multiple Logins -->
                <div class="flex items-start gap-3 p-3 bg-amber-50 border border-amber-100 rounded-xl">
                  <span class="text-lg flex-shrink-0">⚠️</span>
                  <div>
                    <p class="text-xs font-bold text-amber-800">Multiple Concurrent Logins</p>
                    <p class="text-[10px] text-amber-600">3 users logged in from 5+ devices simultaneously</p>
                    <div class="flex gap-1 mt-1">
                      <span class="text-[9px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">John Smith</span>
                      <span class="text-[9px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded">Maria Garcia</span>
                    </div>
                  </div>
                </div>

                <!-- Suspicious Devices -->
                <div class="flex items-start gap-3 p-3 bg-rose-50 border border-rose-100 rounded-xl">
                  <span class="text-lg flex-shrink-0">🚨</span>
                  <div>
                    <p class="text-xs font-bold text-rose-800">Suspicious Device Detected</p>
                    <p class="text-[10px] text-rose-600">Unknown device logged in from IP 203.0.113.45</p>
                    <p class="text-[9px] text-rose-500 mt-1">User: Alex Chen • 15 minutes ago</p>
                  </div>
                </div>

                <!-- Inactive Sessions -->
                <div class="flex items-start gap-3 p-3 bg-slate-50 border border-slate-100 rounded-xl">
                  <span class="text-lg flex-shrink-0">💤</span>
                  <div>
                    <p class="text-xs font-bold text-slate-800">Inactive Sessions</p>
                    <p class="text-[10px] text-slate-600">12 sessions idle for more than 30 minutes</p>
                    <button class="mt-1 text-[10px] text-blue-600 hover:text-blue-700 font-semibold">Terminate all idle sessions →</button>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- TERMINATE SESSION CONFIRMATION MODAL -->
        <div v-if="showTerminateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl">
            <div class="p-6 text-center">
              <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-3xl">🚫</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">Terminate Session</h3>
              <p class="text-sm text-slate-500 mb-1">Are you sure you want to terminate this session?</p>
              <div v-if="selectedSession" class="p-3 bg-slate-50 border border-slate-100 rounded-xl mt-3 text-left">
                <div class="flex items-center gap-2 mb-1">
                  <div class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-[8px] font-bold text-white">{{ selectedSession.avatar }}</div>
                  <span class="text-xs font-semibold text-slate-800">{{ selectedSession.user }}</span>
                </div>
                <p class="text-[10px] text-slate-500">{{ selectedSession.device }} • {{ selectedSession.browser }} • {{ selectedSession.ip }}</p>
              </div>
              <p class="text-xs text-rose-600 mt-3">The user will be immediately logged out from this device.</p>
              <div class="flex items-center justify-center gap-3 mt-6">
                <button @click="showTerminateModal = false" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm">Cancel</button>
                <button @click="confirmTerminate" class="px-5 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-rose-500/25">Terminate Session</button>
              </div>
            </div>
          </div>
        </div>

        <!-- LOGOUT ALL CONFIRMATION MODAL -->
        <div v-if="showLogoutAllModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-md overflow-hidden shadow-2xl">
            <div class="p-6 text-center">
              <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center mx-auto mb-4 shadow-inner">
                <span class="text-3xl">⚠️</span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 mb-2">Logout All Users</h3>
              <p class="text-sm text-slate-500 mb-1">This will terminate all active sessions across all devices.</p>
              <p class="text-xs text-amber-600 mt-2">87 users will be logged out immediately.</p>
              <div class="flex items-center justify-center gap-3 mt-6">
                <button @click="showLogoutAllModal = false" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm">Cancel</button>
                <button @click="confirmLogoutAll" class="px-5 py-2.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-500 hover:to-rose-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-rose-500/25">Logout All Users</button>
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
const searchQuery = ref('');
const filterDevice = ref('');
const showTerminateModal = ref(false);
const showLogoutAllModal = ref(false);
const selectedSession = ref(null);

const sessions = ref([
  { id: 1, avatar: 'JS', user: 'John Smith', email: 'john@nexus.com', session_id: 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6', device: 'Desktop', browser: 'Chrome 120', os: 'Windows 11', ip: '192.168.1.100', login_time: '2026-07-19 08:55 AM', last_activity: '2 mins ago', status: 'Active', suspicious: false },
  { id: 2, avatar: 'MG', user: 'Maria Garcia', email: 'maria@nexus.com', session_id: 'b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7', device: 'Mobile', browser: 'Safari 17', os: 'iOS 17', ip: '192.168.1.101', login_time: '2026-07-19 09:00 AM', last_activity: 'Just now', status: 'Active', suspicious: false },
  { id: 3, avatar: 'SC', user: 'Sarah Connor', email: 'sarah@nexus.com', session_id: 'c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8', device: 'Desktop', browser: 'Firefox 121', os: 'macOS 14', ip: '192.168.1.102', login_time: '2026-07-19 07:30 AM', last_activity: '5 mins ago', status: 'Active', suspicious: false },
  { id: 4, avatar: 'AC', user: 'Alex Chen', email: 'alex@nexus.com', session_id: 'd4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9', device: 'Mobile', browser: 'Chrome 120', os: 'Android 14', ip: '203.0.113.45', login_time: '2026-07-19 08:15 AM', last_activity: '15 mins ago', status: 'Active', suspicious: true },
  { id: 5, avatar: 'EP', user: 'Emily Parker', email: 'emily@nexus.com', session_id: 'e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0', device: 'Tablet', browser: 'Safari 17', os: 'iPadOS 17', ip: '192.168.1.103', login_time: '2026-07-18 02:00 PM', last_activity: '45 mins ago', status: 'Idle', suspicious: false },
  { id: 6, avatar: 'MR', user: 'Mark Rivera', email: 'mark@nexus.com', session_id: 'f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1', device: 'Desktop', browser: 'Edge 120', os: 'Windows 10', ip: '192.168.1.104', login_time: '2026-07-19 06:00 AM', last_activity: '1 hour ago', status: 'Idle', suspicious: false },
  { id: 7, avatar: 'JS', user: 'John Smith', email: 'john@nexus.com', session_id: 'g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2', device: 'Mobile', browser: 'Chrome 120', os: 'iOS 17', ip: '192.168.1.105', login_time: '2026-07-19 08:30 AM', last_activity: '10 mins ago', status: 'Active', suspicious: false },
  { id: 8, avatar: 'MG', user: 'Maria Garcia', email: 'maria@nexus.com', session_id: 'h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3', device: 'Desktop', browser: 'Chrome 120', os: 'Windows 11', ip: '192.168.1.106', login_time: '2026-07-19 09:15 AM', last_activity: 'Just now', status: 'Active', suspicious: false }
]);

// Computed
const metrics = computed(() => ({
  // Computed inline below
}));

const filteredSessions = computed(() => {
  return sessions.value.filter(s => {
    const matchesSearch = !searchQuery.value || s.user.toLowerCase().includes(searchQuery.value.toLowerCase()) || s.email.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesDevice = !filterDevice.value || s.device === filterDevice.value;
    return matchesSearch && matchesDevice;
  });
});

const deviceDistribution = computed(() => [
  { name: 'Desktop', icon: '🖥️', count: sessions.value.filter(s => s.device === 'Desktop').length, percent: Math.round((sessions.value.filter(s => s.device === 'Desktop').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-blue-500 to-blue-400 shadow-blue-500/20' },
  { name: 'Mobile', icon: '📱', count: sessions.value.filter(s => s.device === 'Mobile').length, percent: Math.round((sessions.value.filter(s => s.device === 'Mobile').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-emerald-500 to-emerald-400 shadow-emerald-500/20' },
  { name: 'Tablet', icon: '📋', count: sessions.value.filter(s => s.device === 'Tablet').length, percent: Math.round((sessions.value.filter(s => s.device === 'Tablet').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-purple-500 to-purple-400 shadow-purple-500/20' }
]);

const osDistribution = computed(() => [
  { name: 'Windows 11', icon: '🪟', count: sessions.value.filter(s => s.os === 'Windows 11').length, percent: Math.round((sessions.value.filter(s => s.os === 'Windows 11').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-blue-500 to-blue-400' },
  { name: 'Windows 10', icon: '🪟', count: sessions.value.filter(s => s.os === 'Windows 10').length, percent: Math.round((sessions.value.filter(s => s.os === 'Windows 10').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-slate-400 to-slate-300' },
  { name: 'iOS 17', icon: '🍎', count: sessions.value.filter(s => s.os === 'iOS 17').length, percent: Math.round((sessions.value.filter(s => s.os === 'iOS 17').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-slate-500 to-slate-400' },
  { name: 'macOS 14', icon: '🍎', count: sessions.value.filter(s => s.os === 'macOS 14').length, percent: Math.round((sessions.value.filter(s => s.os === 'macOS 14').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-slate-600 to-slate-500' },
  { name: 'Android 14', icon: '🤖', count: sessions.value.filter(s => s.os === 'Android 14').length, percent: Math.round((sessions.value.filter(s => s.os === 'Android 14').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-emerald-500 to-emerald-400' },
  { name: 'iPadOS 17', icon: '📋', count: sessions.value.filter(s => s.os === 'iPadOS 17').length, percent: Math.round((sessions.value.filter(s => s.os === 'iPadOS 17').length / sessions.value.length) * 100), color: 'bg-gradient-to-r from-purple-500 to-purple-400' }
]);

// Functions
const getDeviceIcon = (device) => ({ 'Desktop': '🖥️', 'Mobile': '📱', 'Tablet': '📋' }[device] || '💻');

const refreshSessions = () => alert('Sessions refreshed!');
const terminateSession = (session) => { selectedSession.value = session; showTerminateModal.value = true; };
const confirmTerminate = () => { 
  const idx = sessions.value.findIndex(s => s.id === selectedSession.value.id);
  if (idx !== -1) sessions.value.splice(idx, 1);
  showTerminateModal.value = false; 
  selectedSession.value = null;
};
const confirmLogoutAll = () => { 
  sessions.value = []; 
  showLogoutAllModal.value = false; 
  alert('All users have been logged out.');
};
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>