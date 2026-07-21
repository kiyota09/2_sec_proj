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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Access Management</h1>
              <p class="text-sm text-slate-500 mt-1.5">Control organizational data scope, module access, and data restrictions. Extend RBAC with fine-grained access limits.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button 
                @click="openModal('create')"
                class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Create Access Rule
              </button>
              <button @click="exportRules" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                📤 Export
              </button>
            </div>
          </div>
        </header>

        <!-- KPI METRICS ROW -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
          <div v-for="metric in metrics" :key="metric.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ metric.label }}</span>
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner">
                <span class="text-xl">{{ metric.icon }}</span>
              </div>
            </div>
            <div class="text-2xl font-bold" :class="metric.color">{{ metric.value }}</div>
            <div v-if="metric.subtext" class="text-xs text-slate-400 mt-1">{{ metric.subtext }}</div>
          </div>
        </div>

        <!-- ACCESS RULES TABLE -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden mb-8">
          <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
              <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
              Access Rules
            </h3>
            <div class="flex items-center gap-3">
              <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3">🔍</span>
                <input v-model="searchQuery" type="text" placeholder="Search by user or role..." class="w-56 pl-9 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm" />
              </div>
              <select v-model="filterType" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                <option value="">All Types</option>
                <option value="user">User</option>
                <option value="role">Role</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead>
                <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                  <th class="py-3 px-5">Subject</th>
                  <th class="py-3 px-5">Type</th>
                  <th class="py-3 px-5">Scope</th>
                  <th class="py-3 px-5">Data Access</th>
                  <th class="py-3 px-5">Modules</th>
                  <th class="py-3 px-5">Access Level</th>
                  <th class="py-3 px-5">Expiration</th>
                  <th class="py-3 px-5 text-center">Status</th>
                  <th class="py-3 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <tr v-for="rule in filteredRules" :key="rule.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs">
                  <td class="py-3 px-5">
                    <div class="flex items-center gap-2">
                      <div :class="['w-7 h-7 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow-md', rule.type === 'role' ? 'bg-gradient-to-br from-purple-500 to-purple-600' : 'bg-gradient-to-br from-blue-500 to-blue-600']">
                        {{ rule.type === 'role' ? '🎭' : '👤' }}
                      </div>
                      <span class="font-semibold text-slate-800">{{ rule.subjectName }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    <span :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold', rule.type === 'role' ? 'bg-purple-50 text-purple-700' : 'bg-blue-50 text-blue-700']">
                      {{ rule.type === 'role' ? 'Role' : 'User' }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-slate-600">
                    {{ rule.scopeSummary }}
                  </td>
                  <td class="py-3 px-4">
                    <span :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold', 
                      rule.dataScope === 'own' ? 'bg-slate-100 text-slate-600' :
                      rule.dataScope === 'team' ? 'bg-blue-50 text-blue-700' :
                      rule.dataScope === 'department' ? 'bg-indigo-50 text-indigo-700' :
                      rule.dataScope === 'branch' ? 'bg-purple-50 text-purple-700' :
                      'bg-emerald-50 text-emerald-700']">
                      {{ dataScopeLabels[rule.dataScope] }}
                    </span>
                  </td>
                  <td class="py-3 px-4">
                    <div class="flex flex-wrap gap-1">
                      <span v-for="mod in rule.modules.slice(0,2)" :key="mod" class="px-1.5 py-0.5 bg-slate-100 text-slate-600 rounded text-[9px] font-medium">{{ mod }}</span>
                      <span v-if="rule.modules.length > 2" class="text-[9px] text-slate-400">+{{ rule.modules.length - 2 }}</span>
                    </div>
                  </td>
                  <td class="py-3 px-4">
                    <span :class="['px-2 py-0.5 rounded-lg text-[10px] font-semibold',
                      rule.accessLevel === 'full' ? 'bg-emerald-50 text-emerald-700' :
                      rule.accessLevel === 'readwrite' ? 'bg-amber-50 text-amber-700' :
                      'bg-slate-100 text-slate-600']">
                      {{ rule.accessLevel === 'full' ? 'Full Control' : rule.accessLevel === 'readwrite' ? 'Read & Write' : 'Read Only' }}
                    </span>
                  </td>
                  <td class="py-3 px-4 text-slate-500">
                    {{ rule.expirationDate ? rule.expirationDate : 'Permanent' }}
                  </td>
                  <td class="py-3 px-4 text-center">
                    <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm',
                      rule.isActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-50 text-slate-500 border-slate-200']">
                      <span :class="['w-1.5 h-1.5 rounded-full', rule.isActive ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400']"></span>
                      {{ rule.isActive ? 'Active' : 'Inactive' }}
                    </span>
                  </td>
                  <td class="py-3 px-4">
                    <div class="flex justify-end gap-1">
                      <button @click="openModal('edit', rule)" class="p-1.5 hover:bg-blue-50 rounded-lg text-slate-400 hover:text-blue-600 transition-all" title="Edit">✏️</button>
                      <button @click="revokeRule(rule.id)" class="p-1.5 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-600 transition-all" title="Revoke">🗑️</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- MODAL FOR CREATE/EDIT -->
        <div v-if="activeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
          <div class="bg-white rounded-2xl border border-slate-200/60 w-full max-w-4xl overflow-hidden shadow-2xl max-h-[90vh] flex flex-col">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent">
              <div>
                <h3 class="text-sm font-bold text-slate-900">{{ activeModal === 'create' ? 'Create Access Rule' : 'Edit Access Rule' }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Define organizational scope, data access, and module restrictions.</p>
              </div>
              <button @click="closeModal" class="p-2 hover:bg-slate-100 rounded-xl text-slate-400 hover:text-slate-600 transition-all duration-200 hover:rotate-90 transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <!-- Modal Body with Tabs -->
            <div class="flex-1 overflow-y-auto p-6">
              <!-- Assignment Type Selection -->
              <div class="mb-6">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Assign To</label>
                <div class="flex gap-4">
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" v-model="form.type" value="user" class="text-blue-600 focus:ring-blue-500" />
                    <span class="text-sm text-slate-700">User</span>
                  </label>
                  <label class="flex items-center gap-2 cursor-pointer">
                    <input type="radio" v-model="form.type" value="role" class="text-blue-600 focus:ring-blue-500" />
                    <span class="text-sm text-slate-700">Role</span>
                  </label>
                </div>
                <div class="mt-3">
                  <select v-if="form.type === 'user'" v-model="form.subjectId" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                    <option value="">Select User</option>
                    <option v-for="user in users" :key="user.id" :value="user.id">{{ user.name }}</option>
                  </select>
                  <select v-else v-model="form.subjectId" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                    <option value="">Select Role</option>
                    <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                  </select>
                </div>
              </div>

              <!-- Tabs: Scope, Data, Modules, Settings -->
              <div class="flex border-b border-slate-200 mb-6">
                <button v-for="tab in modalTabs" :key="tab.key" @click="activeModalTab = tab.key"
                        :class="['px-4 py-2 text-xs font-semibold transition-colors border-b-2', activeModalTab === tab.key ? 'text-blue-600 border-blue-600' : 'text-slate-500 border-transparent hover:text-slate-700']">
                  {{ tab.label }}
                </button>
              </div>

              <!-- Access Scope Tab -->
              <div v-show="activeModalTab === 'scope'" class="space-y-4">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Organizational Access Scope</h4>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Company</label>
                    <select v-model="form.scope.company" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                      <option value="all">All Companies</option>
                      <option value="nexus">Nexus Corp</option>
                      <option value="logistics">Nexus Logistics</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Branch</label>
                    <select v-model="form.scope.branch" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                      <option value="all">All Branches</option>
                      <option value="hq">Headquarters</option>
                      <option value="asia">Asia-Pacific</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Business Unit</label>
                    <select v-model="form.scope.businessUnit" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                      <option value="all">All Units</option>
                      <option value="core">Core Systems</option>
                      <option value="commercial">Commercial</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Department</label>
                    <select v-model="form.scope.department" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                      <option value="all">All Departments</option>
                      <option value="engineering">Engineering</option>
                      <option value="sales">Sales & Marketing</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Warehouse</label>
                    <select v-model="form.scope.warehouse" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                      <option value="all">All Warehouses</option>
                      <option value="wh1">Warehouse 1</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Project</label>
                    <select v-model="form.scope.project" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm">
                      <option value="all">All Projects</option>
                      <option value="proj1">Project Alpha</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Data Scope Tab -->
              <div v-show="activeModalTab === 'data'" class="space-y-4">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Data Scope</h4>
                <div class="space-y-2">
                  <label v-for="option in dataScopeOptions" :key="option.value" class="flex items-center gap-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-100 transition-all">
                    <input type="radio" v-model="form.dataScope" :value="option.value" class="text-blue-600 focus:ring-blue-500" />
                    <div>
                      <span class="text-xs font-semibold text-slate-800">{{ option.label }}</span>
                      <p class="text-[10px] text-slate-400">{{ option.description }}</p>
                    </div>
                  </label>
                </div>
              </div>

              <!-- Module Access Tab -->
              <div v-show="activeModalTab === 'modules'" class="space-y-4">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Module Access</h4>
                <div class="grid grid-cols-2 gap-2">
                  <label v-for="mod in availableModules" :key="mod.value" class="flex items-center gap-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-100 transition-all">
                    <input type="checkbox" :value="mod.value" v-model="form.modules" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span class="text-xs text-slate-700">{{ mod.label }}</span>
                  </label>
                </div>
              </div>

              <!-- Access Rules & Settings Tab -->
              <div v-show="activeModalTab === 'settings'" class="space-y-4">
                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Access Level</h4>
                <div class="space-y-2">
                  <label v-for="level in accessLevels" :key="level.value" class="flex items-center gap-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-100 transition-all">
                    <input type="radio" v-model="form.accessLevel" :value="level.value" class="text-blue-600 focus:ring-blue-500" />
                    <div>
                      <span class="text-xs font-semibold text-slate-800">{{ level.label }}</span>
                      <p class="text-[10px] text-slate-400">{{ level.description }}</p>
                    </div>
                  </label>
                </div>

                <div class="border-t border-slate-100 pt-4">
                  <label class="flex items-center gap-3">
                    <input type="checkbox" v-model="form.temporary" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <span class="text-xs font-semibold text-slate-700">Temporary Access</span>
                  </label>
                  <div v-if="form.temporary" class="mt-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Expiration Date</label>
                    <input type="date" v-model="form.expirationDate" class="w-64 px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-blue-500 shadow-sm" />
                  </div>
                </div>
              </div>

            </div>

            <!-- Modal Footer -->
            <div class="p-4 border-t border-slate-100 bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3">
              <button @click="closeModal" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm">Cancel</button>
              <button @click="submitForm" class="px-5 py-2.5 bg-gradient-to-r from-slate-800 to-slate-900 hover:from-slate-700 hover:to-slate-800 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-slate-500/25 hover:-translate-y-0.5">
                {{ activeModal === 'create' ? 'Create Rule' : 'Update Rule' }}
              </button>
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
const filterType = ref('');
const activeModal = ref(null);
const activeModalTab = ref('scope');
const editingRuleId = ref(null);

// Dummy data for users/roles
const users = [
  { id: 1, name: 'John Smith' },
  { id: 2, name: 'Maria Garcia' },
  { id: 3, name: 'Alex Chen' }
];
const roles = [
  { id: 1, name: 'HR Manager' },
  { id: 2, name: 'Department Head' },
  { id: 3, name: 'Employee' }
];

// Access rules list
const rules = ref([
  {
    id: 1,
    type: 'user',
    subjectId: 1,
    subjectName: 'John Smith',
    scope: { company: 'nexus', branch: 'hq', businessUnit: 'core', department: 'engineering', warehouse: 'all', project: 'all' },
    scopeSummary: 'HQ / Engineering',
    dataScope: 'department',
    modules: ['Workforce', 'Attendance', 'Leave'],
    accessLevel: 'readwrite',
    expirationDate: null,
    isActive: true
  },
  {
    id: 2,
    type: 'role',
    subjectId: 1,
    subjectName: 'HR Manager',
    scope: { company: 'all', branch: 'all', businessUnit: 'all', department: 'all', warehouse: 'all', project: 'all' },
    scopeSummary: 'All',
    dataScope: 'branch',
    modules: ['All Modules'],
    accessLevel: 'full',
    expirationDate: '2026-12-31',
    isActive: true
  }
]);

// Form data
const form = reactive({
  type: 'user',
  subjectId: '',
  scope: {
    company: 'all',
    branch: 'all',
    businessUnit: 'all',
    department: 'all',
    warehouse: 'all',
    project: 'all'
  },
  dataScope: 'own',
  modules: [],
  accessLevel: 'readonly',
  temporary: false,
  expirationDate: ''
});

// Options
const dataScopeOptions = [
  { value: 'own', label: 'Own Records Only', description: 'User can only see their own data' },
  { value: 'team', label: 'Team Records', description: 'Can view records of their immediate team' },
  { value: 'department', label: 'Department Records', description: 'Can view all records within their department' },
  { value: 'branch', label: 'Branch Records', description: 'Can view all records in their branch' },
  { value: 'company', label: 'Company-wide Records', description: 'Full company-wide visibility' }
];
const dataScopeLabels = {
  own: 'Own Records',
  team: 'Team',
  department: 'Department',
  branch: 'Branch',
  company: 'Company-wide'
};
const accessLevels = [
  { value: 'readonly', label: 'Read Only', description: 'View access only, no modifications' },
  { value: 'readwrite', label: 'Read & Write', description: 'View and edit records' },
  { value: 'full', label: 'Full Control', description: 'View, edit, delete, and manage records' }
];
const availableModules = [
  { value: 'Workforce', label: 'Workforce' },
  { value: 'Recruitment', label: 'Recruitment' },
  { value: 'Onboarding', label: 'Onboarding' },
  { value: 'Attendance', label: 'Attendance' },
  { value: 'Leave', label: 'Leave Management' },
  { value: 'Payroll', label: 'Payroll' },
  { value: 'Performance', label: 'Performance' },
  { value: 'Training', label: 'Training' },
  { value: 'Analytics', label: 'Analytics' }
];
const modalTabs = [
  { key: 'scope', label: 'Access Scope' },
  { key: 'data', label: 'Data Scope' },
  { key: 'modules', label: 'Module Access' },
  { key: 'settings', label: 'Settings' }
];

// Computed
const metrics = computed(() => [
  { label: 'Active Rules', value: rules.value.filter(r => r.isActive).length, icon: '✅', color: 'text-emerald-600', subtext: 'Currently enforced' },
  { label: 'User Rules', value: rules.value.filter(r => r.type === 'user').length, icon: '👤', color: 'text-blue-600', subtext: 'Individual assignments' },
  { label: 'Role Rules', value: rules.value.filter(r => r.type === 'role').length, icon: '🎭', color: 'text-purple-600', subtext: 'Role-based' },
  { label: 'Temporary', value: rules.value.filter(r => r.expirationDate).length, icon: '⏳', color: 'text-amber-600', subtext: 'With expiration' }
]);

const filteredRules = computed(() => {
  return rules.value.filter(r => {
    const matchesSearch = !searchQuery.value || r.subjectName.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesType = !filterType.value || r.type === filterType.value;
    return matchesSearch && matchesType;
  });
});

// Functions
const openModal = (mode, rule = null) => {
  activeModal.value = mode;
  activeModalTab.value = 'scope';
  if (mode === 'edit' && rule) {
    editingRuleId.value = rule.id;
    form.type = rule.type;
    form.subjectId = rule.subjectId;
    form.scope = { ...rule.scope };
    form.dataScope = rule.dataScope;
    form.modules = [...rule.modules];
    form.accessLevel = rule.accessLevel;
    form.temporary = !!rule.expirationDate;
    form.expirationDate = rule.expirationDate || '';
  } else {
    editingRuleId.value = null;
    form.type = 'user';
    form.subjectId = '';
    form.scope = { company: 'all', branch: 'all', businessUnit: 'all', department: 'all', warehouse: 'all', project: 'all' };
    form.dataScope = 'own';
    form.modules = [];
    form.accessLevel = 'readonly';
    form.temporary = false;
    form.expirationDate = '';
  }
};

const closeModal = () => {
  activeModal.value = null;
};

const submitForm = () => {
  const subjectName = form.type === 'user' 
    ? users.find(u => u.id == form.subjectId)?.name || 'Unknown'
    : roles.find(r => r.id == form.subjectId)?.name || 'Unknown';
  
  const scopeSummary = form.scope.company === 'all' ? 'All' : `${form.scope.branch === 'all' ? 'All Branches' : form.scope.branch} / ${form.scope.department === 'all' ? 'All Depts' : form.scope.department}`;

  if (activeModal.value === 'create') {
    const newId = Math.max(...rules.value.map(r => r.id), 0) + 1;
    rules.value.push({
      id: newId,
      type: form.type,
      subjectId: form.subjectId,
      subjectName,
      scope: { ...form.scope },
      scopeSummary,
      dataScope: form.dataScope,
      modules: [...form.modules],
      accessLevel: form.accessLevel,
      expirationDate: form.temporary ? form.expirationDate : null,
      isActive: true
    });
  } else {
    const rule = rules.value.find(r => r.id === editingRuleId.value);
    if (rule) {
      rule.type = form.type;
      rule.subjectId = form.subjectId;
      rule.subjectName = subjectName;
      rule.scope = { ...form.scope };
      rule.scopeSummary = scopeSummary;
      rule.dataScope = form.dataScope;
      rule.modules = [...form.modules];
      rule.accessLevel = form.accessLevel;
      rule.expirationDate = form.temporary ? form.expirationDate : null;
    }
  }
  closeModal();
};

const revokeRule = (id) => {
  if (confirm('Revoke this access rule?')) {
    const idx = rules.value.findIndex(r => r.id === id);
    if (idx !== -1) rules.value[idx].isActive = false;
  }
};

const exportRules = () => {
  alert('Exporting access rules...');
};
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>