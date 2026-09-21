<!-- @/Pages/Dashboard/IT/Dashboard.vue -->
<template>
    <AuthenticatedLayout>
        <div class="relative">
            <!-- Header -->
            <header class="mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div>
                        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 mb-3">
                            <span class="hover:text-slate-700 cursor-pointer transition-colors">Dashboard</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                            <span class="text-slate-800 font-semibold">IT Administration</span>
                        </nav>
                        <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">System Dashboard</h1>
                        <p class="text-sm text-slate-500 mt-1.5">Overview of system metrics, user activity, security events, and administrative controls.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button @click="refreshDashboard" class="flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                            <RefreshCw class="w-4 h-4" /> Refresh
                        </button>
                        <button @click="exportDashboard" class="flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                            <Upload class="w-4 h-4" /> Export
                        </button>
                        <button @click="viewLogs" class="flex items-center gap-1.5 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                            <ClipboardList class="w-4 h-4" /> View Logs
                        </button>
                        <button @click="viewReports" class="flex items-center gap-1.5 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5">
                            <BarChart3 class="w-4 h-4" /> View Reports
                        </button>
                    </div>
                </div>
            </header>

            <!-- KPI Summary Cards -->
            <div class="mb-8">
                <h2 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <span class="w-1 h-4 bg-blue-500 rounded-full"></span>
                    KPI Summary
                </h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3">
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Total Users</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-blue-100 group-hover:to-blue-200 transition-all duration-300 shadow-inner">
                                <Users class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-slate-900">1,245</div>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="text-[10px] text-emerald-600 font-semibold">↑ 12%</span>
                            <span class="text-[9px] text-slate-400">vs last month</span>
                        </div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-emerald-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Active</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shadow-inner">
                                <CheckCircle2 class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-emerald-600">1,198</div>
                        <div class="text-[9px] text-slate-400 mt-1">96.2% of total</div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Inactive</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center shadow-inner">
                                <Moon class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-slate-500">35</div>
                        <div class="text-[9px] text-slate-400 mt-1">2.8% of total</div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-rose-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Locked</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center shadow-inner">
                                <Lock class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-rose-600">12</div>
                        <div class="text-[10px] text-rose-600 font-semibold mt-1"><AlertTriangle class="w-3.5 h-3.5 inline" /> Action needed</div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-purple-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Roles</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shadow-inner">
                                <Clapperboard class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-purple-600">24</div>
                        <div class="text-[9px] text-slate-400 mt-1">Active roles</div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-amber-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Permissions</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center shadow-inner">
                                <KeyRound class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-amber-600">156</div>
                        <div class="text-[9px] text-slate-400 mt-1">Granular permissions</div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Modules</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                                <Archive class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-blue-600">18</div>
                        <div class="text-[9px] text-slate-400 mt-1">Active modules</div>
                    </div>
                    <div class="group bg-white rounded-2xl border border-slate-200/60 p-4 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-teal-200/60 shadow-md backdrop-blur-sm cursor-pointer">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Online</span>
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center shadow-inner">
                                <Circle class="w-4 h-4" />
                            </div>
                        </div>
                        <div class="text-xl font-bold text-teal-600">87</div>
                        <div class="text-[10px] text-teal-600 font-semibold mt-1">● Live now</div>
                    </div>
                </div>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column (2/3) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- User Activity -->
                    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg hover:shadow-2xl transition-all duration-300 backdrop-blur-sm overflow-hidden">
                        <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent flex items-center justify-between">
                            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                                User Activity
                            </h3>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-2.5"><Search class="w-4 h-4" /></span>
                                <input type="text" placeholder="Search activity..." class="w-48 pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-lg text-[11px] focus:ring-2 focus:ring-blue-500 shadow-sm" />
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gradient-to-r from-slate-50 to-transparent border-b border-slate-200 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        <th class="py-3 px-4">User</th>
                                        <th class="py-3 px-4">Action</th>
                                        <th class="py-3 px-4">IP Address</th>
                                        <th class="py-3 px-4">Timestamp</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <tr v-for="activity in userActivities" :key="activity.id" class="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-all duration-200 text-xs">
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-[10px] font-bold text-blue-600 shadow-inner">{{ activity.avatar }}</div>
                                                <div>
                                                    <div class="font-semibold text-slate-800">{{ activity.user }}</div>
                                                    <div class="text-[10px] text-slate-400">{{ activity.email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span :class="['inline-flex px-2 py-0.5 rounded-lg text-[10px] font-semibold shadow-sm', getActionBadge(activity.action)]">
                                                {{ activity.action }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-slate-500 font-mono text-[11px]">{{ activity.ip }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ activity.timestamp }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <span :class="['inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold shadow-sm', activity.status === 'Success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200']">
                                                <span :class="['w-1.5 h-1.5 rounded-full', activity.status === 'Success' ? 'bg-emerald-500' : 'bg-rose-500']"></span>
                                                {{ activity.status }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Reports & Statistics -->
                    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg p-6 backdrop-blur-sm">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                                Reports & Statistics
                            </h3>
                            <button class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl text-xs font-semibold text-slate-600 transition-all duration-200 shadow-sm hover:shadow-md"><Upload class="w-4 h-4" /> Export</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="p-5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm">
                                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4"><TrendingUp class="w-3.5 h-3.5 inline" /> User Growth</h4>
                                <div class="flex items-end gap-2 h-32">
                                    <div v-for="(bar, i) in userGrowth" :key="i" class="flex-1 flex flex-col items-center gap-1">
                                        <div class="w-full bg-gradient-to-t from-blue-500 to-blue-400 rounded-t-lg hover:from-blue-600 hover:to-blue-500 transition-colors cursor-pointer shadow-lg shadow-blue-500/10" :style="{ height: (bar.value / 100) * 100 + '%' }" :title="bar.month + ': ' + bar.value"></div>
                                        <span class="text-[9px] text-slate-400">{{ bar.month }}</span>
                                    </div>
                                </div>
                                <div class="flex justify-between mt-3 text-[10px] text-slate-500">
                                    <span>Jan</span>
                                    <span class="text-blue-600 font-semibold">+156 this year</span>
                                    <span>Jun</span>
                                </div>
                            </div>
                            <div class="p-5 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl shadow-sm">
                                <h4 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4"><Clapperboard class="w-3.5 h-3.5 inline" /> Role Distribution</h4>
                                <div class="space-y-3">
                                    <div v-for="role in roleDistribution" :key="role.name" class="flex items-center gap-2 text-xs">
                                        <span class="w-20 text-slate-600 truncate">{{ role.name }}</span>
                                        <div class="flex-1 h-5 bg-white rounded-full overflow-hidden border border-slate-200 shadow-inner">
                                            <div class="h-full rounded-full shadow-lg transition-all duration-500" :class="role.color" :style="{ width: role.percent + '%' }"></div>
                                        </div>
                                        <span class="w-10 text-right font-semibold text-slate-700">{{ role.count }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (1/3) -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg p-5 backdrop-blur-sm">
                        <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                            Quick Actions
                        </h3>
                        <div class="grid grid-cols-2 gap-2">
                            <button @click="quickAction('create-user')" class="p-3 bg-gradient-to-br from-blue-50 to-blue-100/50 hover:from-blue-100 hover:to-blue-200 border border-blue-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group">
                                <User class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-blue-700 mt-1">Create User</p>
                            </button>
                            <button @click="quickAction('create-role')" class="p-3 bg-gradient-to-br from-purple-50 to-purple-100/50 hover:from-purple-100 hover:to-purple-200 border border-purple-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group">
                                <Clapperboard class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-purple-700 mt-1">Create Role</p>
                            </button>
                            <button @click="quickAction('assign-permissions')" class="p-3 bg-gradient-to-br from-amber-50 to-amber-100/50 hover:from-amber-100 hover:to-amber-200 border border-amber-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group">
                                <KeyRound class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-amber-700 mt-1">Assign Permissions</p>
                            </button>
                            <button @click="quickAction('reset-password')" class="p-3 bg-gradient-to-br from-rose-50 to-rose-100/50 hover:from-rose-100 hover:to-rose-200 border border-rose-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group">
                                <LockKeyhole class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-rose-700 mt-1">Reset Password</p>
                            </button>
                            <button @click="quickAction('unlock-account')" class="p-3 bg-gradient-to-br from-emerald-50 to-emerald-100/50 hover:from-emerald-100 hover:to-emerald-200 border border-emerald-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group">
                                <LockOpen class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-emerald-700 mt-1">Unlock Account</p>
                            </button>
                            <button @click="quickAction('manage-modules')" class="p-3 bg-gradient-to-br from-blue-50 to-blue-100/50 hover:from-blue-100 hover:to-blue-200 border border-blue-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group">
                                <Archive class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-blue-700 mt-1">Manage Modules</p>
                            </button>
                            <button @click="quickAction('system-settings')" class="p-3 bg-gradient-to-br from-teal-50 to-teal-100/50 hover:from-teal-100 hover:to-teal-200 border border-teal-100 rounded-xl text-left transition-all duration-200 hover:shadow-md hover:-translate-y-0.5 group col-span-2">
                                <Settings class="w-5 h-5" />
                                <p class="text-[11px] font-semibold text-teal-700 mt-1">Open System Settings</p>
                            </button>
                        </div>
                    </div>

                    <!-- Security Overview -->
                    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg overflow-hidden backdrop-blur-sm">
                        <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-rose-500 rounded-full"></span>
                                Security Overview
                            </h3>
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-rose-50 to-rose-100/50 border border-rose-100 rounded-xl hover:shadow-md transition-all duration-200">
                                <div class="flex items-center gap-2">
                                    <Ban class="w-5 h-5" />
                                    <div>
                                        <p class="text-xs font-bold text-rose-800">Failed Login Attempts</p>
                                        <p class="text-[10px] text-rose-600">23 attempts today</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-rose-700 bg-rose-100 px-2 py-0.5 rounded-lg"><AlertTriangle class="w-3.5 h-3.5 inline" /> High</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-amber-50 to-amber-100/50 border border-amber-100 rounded-xl hover:shadow-md transition-all duration-200">
                                <div class="flex items-center gap-2">
                                    <Lock class="w-5 h-5" />
                                    <div>
                                        <p class="text-xs font-bold text-amber-800">Locked Accounts</p>
                                        <p class="text-[10px] text-amber-600">12 accounts locked</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-lg">Review</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl hover:shadow-md transition-all duration-200">
                                <div class="flex items-center gap-2">
                                    <LockKeyhole class="w-5 h-5" />
                                    <div>
                                        <p class="text-xs font-bold text-blue-800">Recent Password Resets</p>
                                        <p class="text-[10px] text-blue-600">8 resets this week</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-blue-700 bg-blue-100 px-2 py-0.5 rounded-lg">Normal</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-purple-50 to-purple-100/50 border border-purple-100 rounded-xl hover:shadow-md transition-all duration-200">
                                <div class="flex items-center gap-2">
                                    <KeyRound class="w-5 h-5" />
                                    <div>
                                        <p class="text-xs font-bold text-purple-800">Permission Changes</p>
                                        <p class="text-[10px] text-purple-600">5 changes today</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded-lg">Monitor</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gradient-to-r from-indigo-50 to-indigo-100/50 border border-indigo-100 rounded-xl hover:shadow-md transition-all duration-200">
                                <div class="flex items-center gap-2">
                                    <Clapperboard class="w-5 h-5" />
                                    <div>
                                        <p class="text-xs font-bold text-indigo-800">Role Changes</p>
                                        <p class="text-[10px] text-indigo-600">3 changes today</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-lg">Normal</span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity Timeline -->
                    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg p-5 backdrop-blur-sm">
                        <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                            Recent Activity
                        </h3>
                        <div class="space-y-4">
                            <div v-for="(act, index) in recentActivities" :key="index" class="flex gap-3 group cursor-pointer hover:bg-slate-50/80 p-2 rounded-xl transition-all duration-200">
                                <div class="flex flex-col items-center">
                                    <div :class="['w-2.5 h-2.5 rounded-full mt-1.5 shadow-lg', act.color]"></div>
                                    <div v-if="index < recentActivities.length - 1" class="w-px h-full bg-gradient-to-b from-slate-200 to-transparent"></div>
                                </div>
                                <div class="flex-1 pb-4">
                                    <div class="flex items-center gap-2 mb-0.5">
                                        <span class="text-xs font-semibold text-slate-800">{{ act.user }}</span>
                                        <span class="text-[10px] text-slate-400">{{ act.time }}</span>
                                    </div>
                                    <p class="text-xs text-slate-600">{{ act.action }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- System Information -->
                    <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg overflow-hidden backdrop-blur-sm">
                        <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                <span class="w-1.5 h-5 bg-teal-500 rounded-full"></span>
                                System Information
                            </h3>
                        </div>
                        <div class="p-4 space-y-1">
                            <div v-for="info in systemInfo" :key="info.label" class="flex items-center justify-between py-2 px-2 border-b border-slate-50 last:border-0 hover:bg-slate-50 rounded-lg transition-colors">
                                <span class="text-[11px] text-slate-500">{{ info.label }}</span>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[11px] font-semibold text-slate-800">{{ info.value }}</span>
                                    <button @click="copyToClipboard(info.value)" class="p-1 hover:bg-slate-100 rounded-lg text-slate-400 hover:text-blue-600 transition-colors" title="Copy"><ClipboardList class="w-4 h-4" /></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { RefreshCw, Upload, ClipboardList, BarChart3, Users, CheckCircle2, Moon, Lock, AlertTriangle, Clapperboard, KeyRound, Archive, Circle, Search, TrendingUp, User, LockKeyhole, LockOpen, Settings, Ban } from 'lucide-vue-next';

const userActivities = ref([
    { id: 1, avatar: 'JD', user: 'John Dela Cruz', email: 'john@monti.com', action: 'Login', ip: '192.168.1.100', timestamp: '2 mins ago', status: 'Success' },
    { id: 2, avatar: 'MS', user: 'Maria Santos', email: 'maria@monti.com', action: 'Logout', ip: '192.168.1.101', timestamp: '15 mins ago', status: 'Success' },
    { id: 3, avatar: 'AC', user: 'Alex Chen', email: 'alex@monti.com', action: 'Login Failed', ip: '10.0.0.55', timestamp: '32 mins ago', status: 'Failed' },
    { id: 4, avatar: 'EP', user: 'Emily Parker', email: 'emily@monti.com', action: 'User Created', ip: '192.168.1.102', timestamp: '1 hour ago', status: 'Success' },
    { id: 5, avatar: 'SC', user: 'Sarah Connor', email: 'sarah@monti.com', action: 'User Updated', ip: '192.168.1.103', timestamp: '2 hours ago', status: 'Success' }
]);

const userGrowth = ref([
    { month: 'Jan', value: 35 }, { month: 'Feb', value: 45 }, { month: 'Mar', value: 55 },
    { month: 'Apr', value: 65 }, { month: 'May', value: 80 }, { month: 'Jun', value: 100 }
]);

const roleDistribution = ref([
    { name: 'Administrator', count: 5, percent: 3, color: 'bg-gradient-to-r from-indigo-500 to-indigo-400 shadow-indigo-500/20' },
    { name: 'HR Manager', count: 12, percent: 8, color: 'bg-gradient-to-r from-emerald-500 to-emerald-400 shadow-emerald-500/20' },
    { name: 'Department Head', count: 24, percent: 16, color: 'bg-gradient-to-r from-blue-500 to-blue-400 shadow-blue-500/20' },
    { name: 'Employee', count: 98, percent: 65, color: 'bg-gradient-to-r from-slate-400 to-slate-300 shadow-slate-400/20' },
    { name: 'Viewer', count: 12, percent: 8, color: 'bg-gradient-to-r from-amber-500 to-amber-400 shadow-amber-500/20' }
]);

const recentActivities = ref([
    { user: 'Admin', action: 'Created new user "John Smith"', time: '2 mins ago', color: 'bg-gradient-to-r from-indigo-500 to-indigo-400 shadow-indigo-500/30' },
    { user: 'Admin', action: 'Updated role "HR Manager" permissions', time: '15 mins ago', color: 'bg-gradient-to-r from-purple-500 to-purple-400 shadow-purple-500/30' },
    { user: 'System', action: 'Module "Payroll" was enabled', time: '1 hour ago', color: 'bg-gradient-to-r from-emerald-500 to-emerald-400 shadow-emerald-500/30' },
    { user: 'Admin', action: 'Deleted user "Legacy Account"', time: '3 hours ago', color: 'bg-gradient-to-r from-rose-500 to-rose-400 shadow-rose-500/30' },
    { user: 'System', action: 'Login event from IP 192.168.1.105', time: '4 hours ago', color: 'bg-gradient-to-r from-amber-500 to-amber-400 shadow-amber-500/30' }
]);

const systemInfo = ref([
    { label: 'ERP Version', value: 'v3.2.1' }, { label: 'Laravel Version', value: 'v10.48.0' },
    { label: 'PHP Version', value: 'v8.2.12' }, { label: 'Database Version', value: 'MySQL 8.0.35' },
    { label: 'Queue Driver', value: 'Redis' }, { label: 'Cache Driver', value: 'Redis' },
    { label: 'Session Driver', value: 'Database' }, { label: 'Environment', value: 'Production' },
    { label: 'Timezone', value: 'Asia/Manila' }, { label: 'Application URL', value: 'https://nexus-erp.com' }
]);

const getActionBadge = (action) => {
    if (action.includes('Login') && !action.includes('Failed')) return 'bg-emerald-50 text-emerald-700 border border-emerald-100';
    if (action.includes('Failed')) return 'bg-rose-50 text-rose-700 border border-rose-100';
    if (action.includes('Created')) return 'bg-blue-50 text-blue-700 border border-blue-100';
    if (action.includes('Updated')) return 'bg-amber-50 text-amber-700 border border-amber-100';
    if (action.includes('Logout')) return 'bg-slate-100 text-slate-600 border border-slate-200';
    return 'bg-slate-50 text-slate-600 border border-slate-100';
};

const refreshDashboard = () => alert('Dashboard refreshed!');
const exportDashboard = () => alert('Exporting dashboard data...');
const viewLogs = () => alert('Opening system logs...');
const viewReports = () => alert('Opening reports page...');

const quickAction = (action) => {
    const actions = {
        'create-user': 'Opening Create User form...',
        'create-role': 'Opening Create Role form...',
        'assign-permissions': 'Opening Permissions assignment...',
        'reset-password': 'Opening Password Reset...',
        'unlock-account': 'Opening Unlock Account...',
        'manage-modules': 'Opening Module Management...',
        'system-settings': 'Opening System Settings...'
    };
    alert(actions[action] || 'Action triggered: ' + action);
};

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text).then(() => alert('Copied: ' + text));
};
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>