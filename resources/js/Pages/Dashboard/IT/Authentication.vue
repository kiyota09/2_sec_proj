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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Authentication Settings</h1>
              <p class="text-sm text-slate-500 mt-1.5">Configure login methods, password policies, multi-factor authentication, and security controls.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5">
                💾 Save Settings
              </button>
              <button class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🔄 Reset Defaults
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

        <!-- MAIN CONTENT: TWO COLUMN LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
          
          <!-- LEFT COLUMN (2/3) -->
          <div class="lg:col-span-2 space-y-6">
            
            <!-- LOGIN METHODS -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-blue-500 rounded-full"></span>
                  Login Methods
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Configure how users can authenticate to the system.</p>
              </div>
              <div class="p-5 space-y-4">
                <!-- Email Login -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                      <span class="text-lg">📧</span>
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-slate-800">Email Login</p>
                      <p class="text-xs text-slate-500">Users can login using their email address</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Username Login -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center shadow-inner">
                      <span class="text-lg">👤</span>
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-slate-800">Username Login</p>
                      <p class="text-xs text-slate-500">Users can login using their username</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Employee ID Login -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shadow-inner">
                      <span class="text-lg">🪪</span>
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-slate-800">Employee ID Login</p>
                      <p class="text-xs text-slate-500">Users can login using their employee ID</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shadow-inner">
                      <span class="text-lg">💾</span>
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-slate-800">Remember Me</p>
                      <p class="text-xs text-slate-500">Allow users to stay logged in with persistent sessions</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>
              </div>
            </div>

            <!-- PASSWORD POLICIES -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-indigo-500 rounded-full"></span>
                  Password Policies
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Configure password requirements and reset options.</p>
              </div>
              <div class="p-5 space-y-4">
                <!-- Minimum Length -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">📏</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Minimum Password Length</p>
                    </div>
                  </div>
                  <select class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option>8 characters</option>
                    <option selected>12 characters</option>
                    <option>16 characters</option>
                  </select>
                </div>

                <!-- Require Uppercase -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔠</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require Uppercase Letters</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Require Numbers -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔢</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require Numbers</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Require Special Characters -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔣</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require Special Characters</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Password Expiry -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">⏰</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Password Expiry (Days)</p>
                    </div>
                  </div>
                  <select class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option>Never</option>
                    <option selected>90 days</option>
                    <option>180 days</option>
                    <option>365 days</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- ACCOUNT LOCKOUT -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-rose-500 rounded-full"></span>
                  Account Lockout & Failed Login Tracking
                </h3>
              </div>
              <div class="p-5 space-y-4">
                <div class="grid grid-cols-3 gap-4">
                  <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center">
                    <span class="text-[10px] text-slate-400 uppercase block font-semibold">Max Failed Attempts</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1">5</span>
                    <span class="text-[10px] text-slate-400">before lockout</span>
                  </div>
                  <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center">
                    <span class="text-[10px] text-slate-400 uppercase block font-semibold">Lockout Duration</span>
                    <span class="text-2xl font-bold text-slate-900 mt-1">30</span>
                    <span class="text-[10px] text-slate-400">minutes</span>
                  </div>
                  <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl text-center">
                    <span class="text-[10px] text-slate-400 uppercase block font-semibold">Failed Today</span>
                    <span class="text-2xl font-bold text-rose-600 mt-1">23</span>
                    <span class="text-[10px] text-slate-400">attempts</span>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN (1/3) -->
          <div class="space-y-6">
            
            <!-- MULTI-FACTOR AUTHENTICATION -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-amber-500 rounded-full"></span>
                  Multi-Factor Authentication
                </h3>
              </div>
              <div class="p-5 space-y-4">
                <!-- MFA Status -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-amber-50 to-amber-100/50 border border-amber-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-100 to-amber-200 flex items-center justify-center shadow-inner">
                      <span class="text-lg">🔐</span>
                    </div>
                    <div>
                      <p class="text-sm font-semibold text-amber-800">MFA Status</p>
                      <p class="text-xs text-amber-600">Currently <strong>Enabled</strong></p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-amber-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- MFA Methods -->
                <div class="space-y-2">
                  <label class="flex items-center gap-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-100 transition-all duration-200">
                    <input type="checkbox" checked class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <div>
                      <span class="text-xs font-semibold text-slate-800">📱 Authenticator App</span>
                      <p class="text-[10px] text-slate-500">Google Authenticator, Authy, Microsoft Authenticator</p>
                    </div>
                  </label>
                  <label class="flex items-center gap-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-100 transition-all duration-200">
                    <input type="checkbox" checked class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <div>
                      <span class="text-xs font-semibold text-slate-800">📧 Email Code</span>
                      <p class="text-[10px] text-slate-500">One-time code sent to registered email</p>
                    </div>
                  </label>
                  <label class="flex items-center gap-3 p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-100 transition-all duration-200">
                    <input type="checkbox" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-blue-600 focus:ring-blue-500" />
                    <div>
                      <span class="text-xs font-semibold text-slate-800">📱 SMS Code</span>
                      <p class="text-[10px] text-slate-500">One-time code sent via SMS</p>
                    </div>
                  </label>
                </div>

                <!-- Recovery Codes -->
                <div class="p-4 bg-gradient-to-r from-blue-50 to-blue-100/50 border border-blue-100 rounded-xl">
                  <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-semibold text-blue-800">🔑 Recovery Codes</span>
                    <button class="text-[10px] text-blue-600 hover:text-blue-700 font-semibold">Regenerate</button>
                  </div>
                  <div class="grid grid-cols-2 gap-1">
                    <code class="text-[10px] bg-white px-2 py-1 rounded text-slate-600 font-mono">A1B2-C3D4</code>
                    <code class="text-[10px] bg-white px-2 py-1 rounded text-slate-600 font-mono">E5F6-G7H8</code>
                    <code class="text-[10px] bg-white px-2 py-1 rounded text-slate-600 font-mono">I9J0-K1L2</code>
                    <code class="text-[10px] bg-white px-2 py-1 rounded text-slate-600 font-mono">M3N4-O5P6</code>
                  </div>
                </div>
              </div>
            </div>

            <!-- LOGIN SECURITY -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-emerald-500 rounded-full"></span>
                  Login Security
                </h3>
              </div>
              <div class="p-5 space-y-3">
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-2">
                    <span class="text-lg">🔔</span>
                    <span class="text-xs font-semibold text-slate-800">Login Notifications</span>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-2">
                    <span class="text-lg">📧</span>
                    <span class="text-xs font-semibold text-slate-800">Email on New Device Login</span>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-emerald-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>
              </div>
            </div>

            <!-- SECURITY ALERTS -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                  <span class="w-1.5 h-5 bg-rose-500 rounded-full"></span>
                  Security Alerts
                </h3>
              </div>
              <div class="p-4 space-y-2">
                <div class="flex items-start gap-3 p-3 bg-rose-50 border border-rose-100 rounded-xl">
                  <span class="text-lg flex-shrink-0">🚨</span>
                  <div>
                    <p class="text-xs font-bold text-rose-800">Multiple Failed Login Attempts</p>
                    <p class="text-[10px] text-rose-600">23 failed attempts detected today from various IPs</p>
                    <p class="text-[9px] text-rose-500 mt-1">Last: 2 minutes ago</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-3 bg-amber-50 border border-amber-100 rounded-xl">
                  <span class="text-lg flex-shrink-0">⚠️</span>
                  <div>
                    <p class="text-xs font-bold text-amber-800">Account Lockouts</p>
                    <p class="text-[10px] text-amber-600">12 accounts currently locked due to failed attempts</p>
                    <p class="text-[9px] text-amber-500 mt-1">Review required</p>
                  </div>
                </div>
                <div class="flex items-start gap-3 p-3 bg-blue-50 border border-blue-100 rounded-xl">
                  <span class="text-lg flex-shrink-0">ℹ️</span>
                  <div>
                    <p class="text-xs font-bold text-blue-800">Password Reset Requests</p>
                    <p class="text-[10px] text-blue-600">8 password resets requested this week</p>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- PASSWORD RESET & FORGOT PASSWORD CONFIG -->
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden mb-8">
          <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
              <span class="w-1.5 h-5 bg-purple-500 rounded-full"></span>
              Password Reset & Recovery
            </h3>
          </div>
          <div class="p-5">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                <span class="text-lg">📧</span>
                <h4 class="text-sm font-semibold text-slate-800 mt-2">Email Reset Link</h4>
                <p class="text-xs text-slate-500 mt-1">Send password reset link to user's registered email</p>
                <label class="relative inline-flex items-center cursor-pointer mt-2">
                  <input type="checkbox" checked class="sr-only peer" />
                  <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-purple-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                </label>
              </div>
              <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                <span class="text-lg">⏰</span>
                <h4 class="text-sm font-semibold text-slate-800 mt-2">Reset Link Expiry</h4>
                <p class="text-xs text-slate-500 mt-1">Time before reset link expires</p>
                <select class="mt-2 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 shadow-sm cursor-pointer">
                  <option>30 minutes</option>
                  <option selected>60 minutes</option>
                  <option>2 hours</option>
                  <option>24 hours</option>
                </select>
              </div>
              <div class="p-4 bg-gradient-to-br from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                <span class="text-lg">🔄</span>
                <h4 class="text-sm font-semibold text-slate-800 mt-2">Force Password Change</h4>
                <p class="text-xs text-slate-500 mt-1">Require users to change password on next login</p>
                <button class="mt-2 px-3 py-1.5 bg-purple-600 hover:bg-purple-500 text-white rounded-lg text-xs font-semibold transition-colors shadow-sm">Force All Users</button>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const metrics = computed(() => [
  { label: 'Active Sessions', value: '87', icon: '🟢', color: 'text-emerald-600', subtext: 'Currently logged in' },
  { label: 'Failed Logins Today', value: '23', icon: '❌', color: 'text-rose-600', subtext: 'Blocked attempts' },
  { label: 'Locked Accounts', value: '12', icon: '🔒', color: 'text-amber-600', subtext: 'Needs review' },
  { label: 'MFA Enabled Users', value: '68%', icon: '🔐', color: 'text-blue-600', subtext: 'Two-factor active' }
]);
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>