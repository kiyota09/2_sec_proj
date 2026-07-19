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
              <h1 class="text-4xl font-bold tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">Security Policies</h1>
              <p class="text-sm text-slate-500 mt-1.5">Define authentication and access rules to protect the ERP from unauthorized access. Standardize security settings and enforce compliance.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
              <button @click="savePolicies" class="flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5">
                💾 Save Policies
              </button>
              <button @click="resetToDefaults" class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-medium transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5">
                🔄 Reset to Default
              </button>
            </div>
          </div>
        </header>

        <!-- POLICY STATUS OVERVIEW -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
          <div v-for="status in policyStatuses" :key="status.label" 
               class="group bg-white rounded-2xl border border-slate-200/60 p-5 transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 hover:border-blue-200/60 shadow-md backdrop-blur-sm">
            <div class="flex items-center justify-between mb-3">
              <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ status.label }}</span>
              <div :class="['w-10 h-10 rounded-xl flex items-center justify-center shadow-inner group-hover:scale-110 transition-all duration-300', status.bg]">
                <span class="text-xl">{{ status.icon }}</span>
              </div>
            </div>
            <div class="text-2xl font-bold" :class="status.color">{{ status.value }}</div>
            <div class="text-xs text-slate-400 mt-1">{{ status.subtext }}</div>
          </div>
        </div>

        <!-- MAIN CONTENT: TWO COLUMN LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
          
          <!-- LEFT COLUMN -->
          <div class="space-y-6">
            
            <!-- PASSWORD POLICIES -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shadow-inner">
                    <span class="text-sm">🔐</span>
                  </div>
                  <div>
                    <h3 class="text-lg font-bold text-slate-900">Password Policies</h3>
                    <p class="text-xs text-slate-500">Configure password strength and lifecycle rules</p>
                  </div>
                </div>
              </div>
              <div class="p-5 space-y-4">
                <!-- Minimum Password Length -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">📏</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Minimum Password Length</p>
                      <p class="text-[10px] text-slate-400">Minimum characters required for passwords</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2">
                    <button @click="decrementPolicy('minLength')" class="w-8 h-8 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors text-sm font-bold">−</button>
                    <input type="number" v-model="policies.password.minLength" class="w-16 text-center px-2 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 shadow-sm" min="6" max="32" />
                    <button @click="incrementPolicy('minLength')" class="w-8 h-8 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors text-sm font-bold">+</button>
                  </div>
                </div>

                <!-- Require Uppercase -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔠</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require Uppercase Letters</p>
                      <p class="text-[10px] text-slate-400">At least one uppercase character (A-Z)</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" v-model="policies.password.requireUppercase" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Require Numbers -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔢</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require Numbers</p>
                      <p class="text-[10px] text-slate-400">At least one numeric character (0-9)</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" v-model="policies.password.requireNumbers" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Require Special Characters -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔣</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require Special Characters</p>
                      <p class="text-[10px] text-slate-400">At least one special character (!@#$%^&*)</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" v-model="policies.password.requireSpecialChars" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Password Expiration -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">⏰</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Password Expiration (Days)</p>
                      <p class="text-[10px] text-slate-400">Force password change after specified days</p>
                    </div>
                  </div>
                  <select v-model="policies.password.expirationDays" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option :value="0">Never</option>
                    <option :value="30">30 days</option>
                    <option :value="60">60 days</option>
                    <option :value="90">90 days</option>
                    <option :value="180">180 days</option>
                    <option :value="365">365 days</option>
                  </select>
                </div>

                <!-- Password History -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">📜</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Password History</p>
                      <p class="text-[10px] text-slate-400">Remember previous passwords to prevent reuse</p>
                    </div>
                  </div>
                  <select v-model="policies.password.historyCount" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option :value="0">None</option>
                    <option :value="3">Last 3 passwords</option>
                    <option :value="5">Last 5 passwords</option>
                    <option :value="10">Last 10 passwords</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- LOGIN POLICIES -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center shadow-inner">
                    <span class="text-sm">🔑</span>
                  </div>
                  <div>
                    <h3 class="text-lg font-bold text-slate-900">Login Policies</h3>
                    <p class="text-xs text-slate-500">Configure login security and session controls</p>
                  </div>
                </div>
              </div>
              <div class="p-5 space-y-4">
                <!-- Max Login Attempts -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🚫</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Maximum Login Attempts</p>
                      <p class="text-[10px] text-slate-400">Failed attempts before account lockout</p>
                    </div>
                  </div>
                  <div class="flex items-center gap-2">
                    <button @click="decrementPolicy('maxAttempts')" class="w-8 h-8 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors text-sm font-bold">−</button>
                    <input type="number" v-model="policies.login.maxAttempts" class="w-16 text-center px-2 py-2 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-800 focus:ring-2 focus:ring-blue-500 shadow-sm" min="1" max="10" />
                    <button @click="incrementPolicy('maxAttempts')" class="w-8 h-8 bg-white border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 transition-colors text-sm font-bold">+</button>
                  </div>
                </div>

                <!-- Account Lockout Duration -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🔒</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Account Lockout Duration</p>
                      <p class="text-[10px] text-slate-400">Time before locked account is automatically unlocked</p>
                    </div>
                  </div>
                  <select v-model="policies.login.lockoutDuration" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option :value="15">15 minutes</option>
                    <option :value="30">30 minutes</option>
                    <option :value="60">1 hour</option>
                    <option :value="120">2 hours</option>
                    <option :value="0">Manual unlock only</option>
                  </select>
                </div>

                <!-- Session Timeout -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">⏱️</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Session Timeout (Minutes)</p>
                      <p class="text-[10px] text-slate-400">Auto logout after period of inactivity</p>
                    </div>
                  </div>
                  <select v-model="policies.login.sessionTimeout" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option :value="15">15 minutes</option>
                    <option :value="30">30 minutes</option>
                    <option :value="60">1 hour</option>
                    <option :value="120">2 hours</option>
                    <option :value="480">8 hours</option>
                    <option :value="0">Never</option>
                  </select>
                </div>

                <!-- Idle Timeout -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">💤</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Idle Timeout (Minutes)</p>
                      <p class="text-[10px] text-slate-400">Mark session as idle after inactivity</p>
                    </div>
                  </div>
                  <select v-model="policies.login.idleTimeout" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option :value="5">5 minutes</option>
                    <option :value="10">10 minutes</option>
                    <option :value="15">15 minutes</option>
                    <option :value="30">30 minutes</option>
                    <option :value="0">Disabled</option>
                  </select>
                </div>
              </div>
            </div>

          </div>

          <!-- RIGHT COLUMN -->
          <div class="space-y-6">
            
            <!-- MFA POLICIES -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center shadow-inner">
                    <span class="text-sm">🔐</span>
                  </div>
                  <div>
                    <h3 class="text-lg font-bold text-slate-900">Multi-Factor Authentication Policies</h3>
                    <p class="text-xs text-slate-500">Configure MFA requirements for different user groups</p>
                  </div>
                </div>
              </div>
              <div class="p-5 space-y-4">
                <!-- Require MFA for Administrators -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-amber-50 to-amber-100/50 border border-amber-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">👑</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Require MFA for Administrators</p>
                      <p class="text-[10px] text-amber-600">All admin accounts must use two-factor authentication</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" v-model="policies.mfa.requireForAdmins" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-amber-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-amber-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>

                <!-- Require MFA for Specific Roles -->
                <div class="p-4 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl space-y-3">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                      <span class="text-lg">🎭</span>
                      <span class="text-xs font-semibold text-slate-800">Require MFA for Specific Roles</span>
                    </div>
                  </div>
                  <div class="space-y-2">
                    <label v-for="role in mfaRoles" :key="role.name" class="flex items-center gap-3 p-2 hover:bg-white rounded-lg cursor-pointer transition-all duration-200">
                      <input type="checkbox" v-model="role.enabled" class="w-4 h-4 rounded-lg border-2 border-slate-300 text-amber-500 focus:ring-amber-500 cursor-pointer" />
                      <span class="text-xs text-slate-700">{{ role.name }}</span>
                      <span class="text-[10px] text-slate-400 ml-auto">{{ role.users }} users</span>
                    </label>
                  </div>
                </div>

                <!-- Trusted Devices -->
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">📱</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Trusted Devices</p>
                      <p class="text-[10px] text-slate-400">Allow users to remember trusted devices for</p>
                    </div>
                  </div>
                  <select v-model="policies.mfa.trustedDeviceDays" class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                    <option :value="0">Disabled</option>
                    <option :value="7">7 days</option>
                    <option :value="14">14 days</option>
                    <option :value="30">30 days</option>
                    <option :value="90">90 days</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- ACCESS POLICIES -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center shadow-inner">
                    <span class="text-sm">🌐</span>
                  </div>
                  <div>
                    <h3 class="text-lg font-bold text-slate-900">Access Policies</h3>
                    <p class="text-xs text-slate-500">Control network and location-based access restrictions</p>
                  </div>
                </div>
              </div>
              <div class="p-5 space-y-4">
                <!-- Allowed IP Addresses -->
                <div>
                  <label class="block text-xs font-semibold text-slate-600 mb-2">✅ Allowed IP Addresses</label>
                  <div class="space-y-1.5 mb-2">
                    <div v-for="(ip, index) in policies.access.allowedIPs" :key="'allowed-'+index" class="flex items-center gap-2">
                      <input type="text" v-model="policies.access.allowedIPs[index]" placeholder="e.g., 192.168.1.0/24" class="flex-1 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-emerald-500 shadow-sm" />
                      <button @click="removeIP('allowed', index)" class="p-1.5 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-600 transition-colors">✕</button>
                    </div>
                  </div>
                  <button @click="addIP('allowed')" class="text-[11px] text-emerald-600 hover:text-emerald-700 font-semibold flex items-center gap-1">➕ Add Allowed IP</button>
                </div>

                <!-- Blocked IP Addresses -->
                <div class="border-t border-slate-100 pt-4">
                  <label class="block text-xs font-semibold text-slate-600 mb-2">🚫 Blocked IP Addresses</label>
                  <div class="space-y-1.5 mb-2">
                    <div v-for="(ip, index) in policies.access.blockedIPs" :key="'blocked-'+index" class="flex items-center gap-2">
                      <input type="text" v-model="policies.access.blockedIPs[index]" placeholder="e.g., 203.0.113.0/24" class="flex-1 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-rose-500 shadow-sm" />
                      <button @click="removeIP('blocked', index)" class="p-1.5 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-600 transition-colors">✕</button>
                    </div>
                  </div>
                  <button @click="addIP('blocked')" class="text-[11px] text-rose-600 hover:text-rose-700 font-semibold flex items-center gap-1">➕ Add Blocked IP</button>
                </div>

                <!-- Allowed Countries -->
                <div class="border-t border-slate-100 pt-4">
                  <label class="block text-xs font-semibold text-slate-600 mb-2">🌍 Allowed Countries (Optional)</label>
                  <select v-model="policies.access.countryRestriction" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer mb-2">
                    <option value="none">No restriction</option>
                    <option value="allow">Allow only specified countries</option>
                    <option value="block">Block specified countries</option>
                  </select>
                  <div v-if="policies.access.countryRestriction !== 'none'" class="space-y-1.5">
                    <div v-for="(country, index) in policies.access.countries" :key="'country-'+index" class="flex items-center gap-2">
                      <select v-model="policies.access.countries[index]" class="flex-1 px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 focus:ring-2 focus:ring-blue-500 shadow-sm cursor-pointer">
                        <option value="">Select country</option>
                        <option>Philippines</option>
                        <option>United States</option>
                        <option>Singapore</option>
                        <option>Japan</option>
                        <option>Australia</option>
                      </select>
                      <button @click="removeCountry(index)" class="p-1.5 hover:bg-rose-50 rounded-lg text-slate-400 hover:text-rose-600 transition-colors">✕</button>
                    </div>
                    <button @click="addCountry" class="text-[11px] text-blue-600 hover:text-blue-700 font-semibold flex items-center gap-1">➕ Add Country</button>
                  </div>
                </div>

                <!-- Office Network Restrictions -->
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">🏢</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">Office Network Restrictions</p>
                      <p class="text-[10px] text-slate-400">Restrict access to office network only</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" v-model="policies.access.officeNetworkOnly" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>
              </div>
            </div>

            <!-- AUDIT POLICIES -->
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-lg backdrop-blur-sm overflow-hidden">
              <div class="p-5 border-b border-slate-100 bg-gradient-to-r from-slate-50/50 to-transparent">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shadow-inner">
                    <span class="text-sm">📋</span>
                  </div>
                  <div>
                    <h3 class="text-lg font-bold text-slate-900">Audit Policies</h3>
                    <p class="text-xs text-slate-500">Configure security event logging and monitoring</p>
                  </div>
                </div>
              </div>
              <div class="p-5 space-y-3">
                <div v-for="audit in auditPolicies" :key="audit.key" class="flex items-center justify-between p-3 bg-gradient-to-r from-slate-50 to-slate-100/50 border border-slate-100 rounded-xl">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">{{ audit.icon }}</span>
                    <div>
                      <p class="text-xs font-semibold text-slate-800">{{ audit.label }}</p>
                      <p class="text-[10px] text-slate-400">{{ audit.description }}</p>
                    </div>
                  </div>
                  <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" v-model="audit.enabled" class="sr-only peer" />
                    <div class="w-11 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-purple-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all shadow-inner"></div>
                  </label>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- BOTTOM ACTION BAR -->
        <div class="sticky bottom-0 bg-white border border-slate-200/60 rounded-2xl shadow-2xl p-4 flex items-center justify-between backdrop-blur-sm">
          <div class="flex items-center gap-2">
            <span :class="['w-2 h-2 rounded-full', hasUnsavedChanges ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500']"></span>
            <span class="text-xs text-slate-500">{{ hasUnsavedChanges ? 'Unsaved changes' : 'All changes saved' }}</span>
          </div>
          <div class="flex items-center gap-3">
            <button @click="resetToDefaults" class="px-5 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md">
              🔄 Reset to Default
            </button>
            <button @click="savePolicies" class="px-6 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-lg hover:shadow-xl hover:shadow-blue-500/25 hover:-translate-y-0.5">
              💾 Save All Policies
            </button>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// Policies State
const policies = reactive({
  password: {
    minLength: 12,
    requireUppercase: true,
    requireNumbers: true,
    requireSpecialChars: true,
    expirationDays: 90,
    historyCount: 5
  },
  login: {
    maxAttempts: 5,
    lockoutDuration: 30,
    sessionTimeout: 120,
    idleTimeout: 15
  },
  mfa: {
    requireForAdmins: true,
    trustedDeviceDays: 30
  },
  access: {
    allowedIPs: ['192.168.1.0/24', '10.0.0.0/8'],
    blockedIPs: ['203.0.113.0/24'],
    countryRestriction: 'none',
    countries: [],
    officeNetworkOnly: false
  }
});

// MFA Roles
const mfaRoles = ref([
  { name: 'Super Admin', users: 3, enabled: true },
  { name: 'HR Manager', users: 8, enabled: true },
  { name: 'Department Head', users: 24, enabled: false },
  { name: 'Finance Manager', users: 5, enabled: true }
]);

// Audit Policies
const auditPolicies = ref([
  { key: 'logLoginAttempts', icon: '🔑', label: 'Log Login Attempts', description: 'Record all successful and failed login attempts', enabled: true },
  { key: 'logPermissionChanges', icon: '🔐', label: 'Log Permission Changes', description: 'Track all permission assignments and removals', enabled: true },
  { key: 'logRoleChanges', icon: '🎭', label: 'Log Role Changes', description: 'Monitor role creation, modification, and deletion', enabled: true },
  { key: 'logSecurityEvents', icon: '🛡️', label: 'Log Security Events', description: 'Record all security-related system events', enabled: true }
]);

// Computed
const hasUnsavedChanges = ref(false);

const policyStatuses = computed(() => [
  { label: 'Password Policies', value: 'Active', icon: '🔐', color: 'text-blue-600', subtext: 'Enforced', bg: 'bg-blue-50' },
  { label: 'Login Policies', value: 'Active', icon: '🔑', color: 'text-indigo-600', subtext: 'Enforced', bg: 'bg-indigo-50' },
  { label: 'MFA Policies', value: 'Active', icon: '🔒', color: 'text-amber-600', subtext: 'Partially enforced', bg: 'bg-amber-50' },
  { label: 'Access Policies', value: 'Active', icon: '🌐', color: 'text-emerald-600', subtext: 'Custom rules', bg: 'bg-emerald-50' }
]);

// Functions
const incrementPolicy = (key) => {
  if (key === 'minLength') policies.password.minLength = Math.min(policies.password.minLength + 1, 32);
  if (key === 'maxAttempts') policies.login.maxAttempts = Math.min(policies.login.maxAttempts + 1, 10);
  hasUnsavedChanges.value = true;
};

const decrementPolicy = (key) => {
  if (key === 'minLength') policies.password.minLength = Math.max(policies.password.minLength - 1, 6);
  if (key === 'maxAttempts') policies.login.maxAttempts = Math.max(policies.login.maxAttempts - 1, 1);
  hasUnsavedChanges.value = true;
};

const addIP = (type) => {
  if (type === 'allowed') policies.access.allowedIPs.push('');
  else policies.access.blockedIPs.push('');
  hasUnsavedChanges.value = true;
};

const removeIP = (type, index) => {
  if (type === 'allowed') policies.access.allowedIPs.splice(index, 1);
  else policies.access.blockedIPs.splice(index, 1);
  hasUnsavedChanges.value = true;
};

const addCountry = () => {
  policies.access.countries.push('');
  hasUnsavedChanges.value = true;
};

const removeCountry = (index) => {
  policies.access.countries.splice(index, 1);
  hasUnsavedChanges.value = true;
};

const savePolicies = () => {
  hasUnsavedChanges.value = false;
  alert('Security policies saved successfully!');
};

const resetToDefaults = () => {
  if (confirm('Are you sure you want to reset all policies to default values?')) {
    policies.password = { minLength: 8, requireUppercase: true, requireNumbers: true, requireSpecialChars: false, expirationDays: 90, historyCount: 3 };
    policies.login = { maxAttempts: 5, lockoutDuration: 30, sessionTimeout: 120, idleTimeout: 15 };
    policies.mfa = { requireForAdmins: false, trustedDeviceDays: 30 };
    policies.access = { allowedIPs: [], blockedIPs: [], countryRestriction: 'none', countries: [], officeNetworkOnly: false };
    hasUnsavedChanges.value = false;
    alert('Policies reset to defaults.');
  }
};
</script>

<style scoped>
.bg-grid-slate-100 { background-image: radial-gradient(circle, #cbd5e1 1px, transparent 1px); background-size: 24px 24px; }
.bg-clip-text { -webkit-background-clip: text; background-clip: text; }
.backdrop-blur-sm { backdrop-filter: blur(8px); }
</style>