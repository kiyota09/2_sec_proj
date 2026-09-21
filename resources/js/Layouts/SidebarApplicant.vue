<!-- ============================================
FILE LOCATION: resources/js/Layouts/SidebarApplicant.vue
PURPOSE: Applicant Sidebar Navigation - Connected to applicant.php routes
============================================ -->

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import {
    HomeIcon,
    UserIcon,
    BriefcaseIcon,
    DocumentTextIcon,
    CalendarIcon,
    BellIcon,
    Cog6ToothIcon,
    ArrowRightOnRectangleIcon,
    Bars3Icon,
    XMarkIcon,
    ClipboardDocumentCheckIcon,
} from '@heroicons/vue/24/outline';

const page = usePage();
const applicant = computed(() => page.props.auth?.applicant);

// State
const isMobileOpen = ref(false);
const activeMenu = ref('dashboard');
const notificationCount = ref(0);

// ============================================
// ✅ LOGOUT MODAL STATE
// ============================================
const showLogoutModal = ref(false);
const isLoggingOut = ref(false);

// ✅ Menu items with CORRECT route names from applicant.php
const menuItems = [
    { id: 'dashboard', label: 'Dashboard', icon: HomeIcon, path: '/applicant/dashboard', route: 'applicant.dashboard' },
    { id: 'profile', label: 'My Profile', icon: UserIcon, path: '/applicant/profile', route: 'applicant.profile.index' },
    { id: 'jobs', label: 'Job Opportunities', icon: BriefcaseIcon, path: '/applicant/jobs', route: 'applicant.jobs.index' },
    { id: 'applications', label: 'My Applications', icon: DocumentTextIcon, path: '/applicant/applications', route: 'applicant.applications.index' },
    { id: 'onboarding', label: 'My Onboarding', icon: ClipboardDocumentCheckIcon, path: '/applicant/onboarding', route: 'applicant.onboarding.index' },
    { id: 'interviews', label: 'Interviews', icon: CalendarIcon, path: '/applicant/interviews', route: 'applicant.interviews.index' },
    { id: 'notifications', label: 'Notifications', icon: BellIcon, path: '/applicant/notifications', route: 'applicant.notifications.index' },
];

const accountItems = [
    { id: 'account', label: 'Account', icon: Cog6ToothIcon, path: '/applicant/account', route: 'applicant.account.index' },
];

// ============================================
// ✅ FETCH NOTIFICATION COUNT
// ============================================
const fetchNotificationCount = async () => {
    try {
        const response = await fetch('/applicant/notifications/count');
        const data = await response.json();
        notificationCount.value = data.count || 0;
    } catch (error) {
        console.error('Failed to fetch notification count:', error);
        notificationCount.value = 0;
    }
};

// Toggle mobile sidebar
const toggleMobile = () => {
    isMobileOpen.value = !isMobileOpen.value;
};

const closeMobile = () => {
    isMobileOpen.value = false;
};

// ✅ Set active menu and close mobile
const setActiveMenu = (menuId) => {
    activeMenu.value = menuId;
    closeMobile();
};

// ============================================
// ✅ LOGOUT WITH CONFIRMATION MODAL
// ============================================
const openLogoutModal = () => {
    showLogoutModal.value = true;
    closeMobile();
};

const closeLogoutModal = () => {
    showLogoutModal.value = false;
    isLoggingOut.value = false;
};

const confirmLogout = () => {
    isLoggingOut.value = true;
    router.post('/applicant/logout', {}, {
        onSuccess: () => {
            isLoggingOut.value = false;
            closeLogoutModal();
        },
        onError: () => {
            isLoggingOut.value = false;
            alert('Failed to logout. Please try again.');
        }
    });
};

// ✅ Get current path
const currentPath = computed(() => {
    return window.location.pathname;
});

// ✅ Update active menu based on current path
const updateActiveMenu = (path) => {
    if (!path) return;
    
    // Check main menu items by path
    for (const item of menuItems) {
        if (path === item.path || path.startsWith(item.path + '/')) {
            activeMenu.value = item.id;
            return;
        }
    }
    
    // Check account items by path
    for (const item of accountItems) {
        if (path === item.path || path.startsWith(item.path + '/')) {
            activeMenu.value = item.id;
            return;
        }
    }
    
    // If no match, check if it's a sub-page of dashboard
    if (path.startsWith('/applicant/')) {
        for (const item of menuItems) {
            if (path.includes(item.id)) {
                activeMenu.value = item.id;
                return;
            }
        }
    }
};

// ✅ Watch for path changes
watch(currentPath, (newPath) => {
    updateActiveMenu(newPath);
}, { immediate: true });

// ✅ Also watch for Inertia page changes
watch(() => page.url, (newUrl) => {
    if (newUrl) {
        updateActiveMenu(newUrl);
    }
});

// ✅ Set active on mount
onMounted(() => {
    updateActiveMenu(window.location.pathname);
    fetchNotificationCount();
});

// ✅ Get route URL safely
const getRouteUrl = (path) => {
    return path;
};
</script>

<template>
    <!-- Mobile Overlay -->
    <div 
        v-if="isMobileOpen"
        class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden"
        @click="closeMobile"
    ></div>

    <!-- Sidebar -->
    <aside
        class="fixed lg:sticky top-0 left-0 z-50 w-64 h-screen bg-[#090F1E] border-r border-[#1E294B] flex flex-col justify-between text-[#E2E8F0] font-sans antialiased shrink-0 select-none transition-transform duration-300 ease-in-out"
        :class="isMobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
        <!-- Sidebar Header -->
        <div class="p-5 border-b border-[#1E294B] flex items-center gap-3">
            <Link href="/" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                <div class="w-10 h-10 rounded-lg bg-white p-1.5 flex items-center justify-center overflow-hidden shadow-sm">
                    <img src="/images/applogo.png" alt="Logo" class="h-full w-full object-contain" />
                </div>
                <div>
                    <h2 class="text-sm font-bold tracking-wide text-white">MONTI</h2>
                    <p class="text-[10px] text-blue-400 font-bold uppercase tracking-widest">Applicant Portal</p>
                </div>
            </Link>
            <!-- Mobile Close Button -->
            <button 
                @click="closeMobile"
                class="ml-auto lg:hidden p-1 text-slate-400 hover:text-white transition-colors"
            >
                <XMarkIcon class="w-6 h-6" />
            </button>
        </div>

        <!-- ✅ User Info with Email -->
        <div class="p-4 border-b border-[#1E294B] bg-[#0A1120]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-500 to-emerald-400 p-0.5 flex-shrink-0">
                    <div class="w-full h-full bg-[#090F1E] rounded-full flex items-center justify-center font-bold text-sm text-white uppercase">
                        {{ applicant?.email ? applicant.email.charAt(0).toUpperCase() : 'A' }}
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">
                        {{ applicant?.email?.split('@')[0] || 'Applicant' }}
                    </p>
                    <p class="text-[10px] text-[#94A3B8] truncate">
                        {{ applicant?.email || 'applicant@monti.com' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 scrollbar-thin">
            <!-- Menu Items -->
            <Link
                v-for="item in menuItems"
                :key="item.id"
                :href="item.path"
                @click="setActiveMenu(item.id)"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs font-semibold tracking-wide transition-all duration-200 group text-left"
                :class="activeMenu === item.id 
                    ? 'bg-[#1E294B]/80 text-blue-400 border-l-2 border-blue-500 pl-2.5' 
                    : 'text-[#94A3B8] hover:text-white hover:bg-[#131A30]'"
            >
                <div class="flex items-center gap-3">
                    <component 
                        :is="item.icon" 
                        class="w-4 h-4 transition-colors duration-200 flex-shrink-0"
                        :class="activeMenu === item.id ? 'text-blue-400' : 'text-[#475569] group-hover:text-[#94A3B8]'"
                    />
                    <span>{{ item.label }}</span>
                </div>
                <span
                    v-if="activeMenu === item.id"
                    class="w-1.5 h-1.5 rounded-full bg-blue-400 flex-shrink-0"
                ></span>
                <!-- ✅ Notification Badge -->
                <span 
                    v-if="item.id === 'notifications' && notificationCount > 0"
                    class="px-2 py-0.5 bg-red-500/20 text-red-400 rounded-full text-[10px] font-bold flex-shrink-0 ml-2"
                >
                    {{ notificationCount }}
                </span>
            </Link>

            <div class="border-t border-[#1E294B] my-3"></div>

            <!-- Account Items -->
            <Link
                v-for="item in accountItems"
                :key="item.id"
                :href="item.path"
                @click="setActiveMenu(item.id)"
                class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs font-semibold tracking-wide transition-all duration-200 group text-left"
                :class="activeMenu === item.id 
                    ? 'bg-[#1E294B]/80 text-blue-400 border-l-2 border-blue-500 pl-2.5' 
                    : 'text-[#94A3B8] hover:text-white hover:bg-[#131A30]'"
            >
                <div class="flex items-center gap-3">
                    <component 
                        :is="item.icon" 
                        class="w-4 h-4 transition-colors duration-200 flex-shrink-0"
                        :class="activeMenu === item.id ? 'text-blue-400' : 'text-[#475569] group-hover:text-[#94A3B8]'"
                    />
                    <span>{{ item.label }}</span>
                </div>
                <span
                    v-if="activeMenu === item.id"
                    class="w-1.5 h-1.5 rounded-full bg-blue-400 flex-shrink-0"
                ></span>
            </Link>
        </nav>

        <!-- ✅ Logout Button at Bottom -->
        <div class="p-4 border-t border-[#1E294B] bg-[#070B16]">
            <button
                @click="openLogoutModal"
                class="w-full flex items-center justify-center gap-3 px-3 py-3 rounded-lg text-sm font-semibold tracking-wide transition-all duration-200 text-red-400 hover:text-red-300 hover:bg-red-500/10"
            >
                <ArrowRightOnRectangleIcon class="w-5 h-5 text-red-400 group-hover:text-red-300 transition-colors flex-shrink-0" />
                <span>Logout</span>
            </button>
            <p class="text-[8px] text-slate-500 text-center mt-3">
                © 2026 Monti Textile Manufacturing Corp.
            </p>
        </div>
    </aside>

    <!-- Mobile Toggle Button -->
    <button
        @click="toggleMobile"
        class="fixed bottom-4 left-4 z-40 p-3 bg-blue-600 hover:bg-blue-500 text-white rounded-full shadow-lg shadow-blue-600/30 transition-all lg:hidden"
    >
        <Bars3Icon class="w-6 h-6" />
    </button>

    <!-- ============================================ -->
    <!-- ✅ LOGOUT CONFIRMATION MODAL                  -->
    <!-- ============================================ -->
    <div 
        v-if="showLogoutModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
        @click.self="closeLogoutModal"
    >
        <div class="bg-white rounded-2xl border border-[#E7E2D3] max-w-md w-full overflow-hidden shadow-2xl animate-modalIn">
            <!-- Modal Header -->
            <div class="p-6 border-b border-[#EFEBE0] bg-[#FBEAE8]">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-[#F0CAC4] flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-[#9C3B2E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-[#9C3B2E]">Confirm Logout</h3>
                        <p class="text-xs text-[#9C3B2E]/80 mt-0.5">Are you sure you want to sign out?</p>
                    </div>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <p class="text-sm text-[#4B4739] leading-relaxed">
                    You are about to log out of your applicant account. You will need to sign in again to access your applications and profile.
                </p>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-[#FAF8F2] border-t border-[#EFEBE0] flex items-center justify-end gap-3">
                <button 
                    @click="closeLogoutModal"
                    class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200"
                    :disabled="isLoggingOut"
                >
                    Cancel
                </button>
                <button 
                    @click="confirmLogout"
                    class="px-5 py-2.5 bg-[#9C3B2E] hover:bg-[#7A2E22] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                    :disabled="isLoggingOut"
                >
                    <span v-if="isLoggingOut" class="flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Logging Out...
                    </span>
                    <span v-else>Yes, Logout</span>
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.font-display {
    font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
}

.scrollbar-thin::-webkit-scrollbar {
    width: 4px;
}
.scrollbar-thin::-webkit-scrollbar-track {
    background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
    background: #1e294b;
    border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
    background: #3b82f6;
}

.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

.transition-transform {
    transition-property: transform;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 300ms;
}

a,
a:link,
a:visited,
a:hover,
a:active {
    text-decoration: none;
}

/* Prevent text selection */
.select-none {
    user-select: none;
}

/* Modal Animation */
.animate-modalIn {
    animation: modalIn 0.25s ease-out;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(15px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

/* Spinner Animation */
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
.animate-spin {
    animation: spin 1s linear infinite;
}

.backdrop-blur-sm {
    backdrop-filter: blur(8px);
}
</style>