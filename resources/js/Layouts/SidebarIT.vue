<!-- @/Components/SidebarIt.vue -->
<template>
    <aside
        class="w-64 h-screen bg-[#090F1E] border-r border-[#1E294B] flex flex-col justify-between text-[#E2E8F0] font-sans antialiased shrink-0 select-none sticky top-0"
    >
        <!-- BRAND / SYSTEM HEADER -->
        <div class="p-5 border-b border-[#1E294B] flex items-center gap-3">
            <Link
                :href="route('it.dashboard')"
                class="flex items-center gap-3 hover:opacity-80 transition-opacity"
            >
                <div
                    class="w-10 h-10 rounded-lg bg-white p-1.5 flex items-center justify-center overflow-hidden shadow-sm"
                >
                    <img
                        src="/images/applogo.png"
                        alt="Logo"
                        class="h-full w-full object-contain"
                    />
                </div>
                <div>
                    <h2 class="text-sm font-bold tracking-wide text-white">
                        MONTI
                    </h2>
                    <p
                        class="text-[10px] text-cyan-400 font-bold uppercase tracking-widest"
                    >
                        IT Module
                    </p>
                </div>
            </Link>
        </div>

        <!-- MAIN NAVIGATION LINKS -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 scrollbar-thin">
            <div v-for="item in menuStructure" :key="item.name">
                <!-- Standard Single Link -->
                <Link
                    v-if="!item.children"
                    :href="getRoute(item)"
                    :class="[
                        'w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs font-semibold tracking-wide transition-all duration-200 group text-left no-underline',
                        isRouteActive(item)
                            ? 'bg-[#1E294B]/80 text-cyan-400 border-l-2 border-cyan-500 pl-2.5'
                            : 'text-[#94A3B8] hover:text-white hover:bg-[#131A30]',
                    ]"
                >
                    <div class="flex items-center gap-3">
                        <component
                            :is="item.icon"
                            class="w-4 h-4 transition-colors duration-200 flex-shrink-0"
                            :class="
                                isRouteActive(item)
                                    ? 'text-cyan-400'
                                    : 'text-[#475569] group-hover:text-[#94A3B8]'
                            "
                        />
                        <span>{{ item.name }}</span>
                    </div>
                    <span
                        v-if="isRouteActive(item)"
                        class="w-1.5 h-1.5 rounded-full bg-cyan-400 flex-shrink-0"
                    ></span>
                </Link>

                <!-- Nested Dropdown Group -->
                <div v-else>
                    <button
                        @click="toggleSubmenu(item.name)"
                        type="button"
                        :class="[
                            'w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-xs font-semibold tracking-wide transition-all duration-200 group text-left',
                            isSubmenuOpen(item.name) || isAnyChildActive(item)
                                ? 'text-white bg-[#131A30]/50'
                                : 'text-[#94A3B8] hover:text-white hover:bg-[#131A30]',
                        ]"
                    >
                        <div class="flex items-center gap-3">
                            <component
                                :is="item.icon"
                                class="w-4 h-4 transition-colors duration-200 flex-shrink-0"
                                :class="
                                    isAnyChildActive(item)
                                        ? 'text-cyan-400'
                                        : 'text-[#475569] group-hover:text-[#94A3B8]'
                                "
                            />
                            <span>{{ item.name }}</span>
                        </div>
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="w-3.5 h-3.5 transition-transform duration-200 flex-shrink-0"
                            :class="[
                                isSubmenuOpen(item.name)
                                    ? 'rotate-90 text-cyan-400'
                                    : 'text-[#475569] group-hover:text-[#94A3B8]',
                            ]"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </button>

                    <div
                        v-show="isSubmenuOpen(item.name)"
                        class="mt-1 ml-4 pl-3 border-l border-[#1E294B] space-y-1 overflow-hidden"
                    >
                        <Link
                            v-for="child in item.children"
                            :key="child.name"
                            :href="getRoute(child)"
                            :class="[
                                'w-full flex items-center py-2 px-3 rounded-md text-[11px] font-semibold transition-all duration-200 text-left no-underline',
                                isChildActive(child)
                                    ? 'text-cyan-400 bg-[#1E294B]/40'
                                    : 'text-[#94A3B8] hover:text-white hover:bg-[#131A30]/50',
                            ]"
                        >
                            <span
                                class="w-1.5 h-1.5 rounded-full mr-2.5 flex-shrink-0 transition-colors duration-200"
                                :class="
                                    isChildActive(child)
                                        ? 'bg-cyan-500 shadow-[0_0_6px_rgba(34,211,238,0.5)]'
                                        : 'bg-[#334155]'
                                "
                            ></span>
                            <span>{{ child.name }}</span>
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <!-- FOOTER PROFILE -->
        <div
            class="p-4 border-t border-[#1E294B] bg-[#070B16] flex items-center gap-3"
        >
            <div class="relative flex-shrink-0">
                <div
                    class="w-9 h-9 rounded-full bg-gradient-to-tr from-cyan-500 to-indigo-400 p-0.5"
                >
                    <div
                        class="w-full h-full bg-[#090F1E] rounded-full flex items-center justify-center font-bold text-xs text-white uppercase"
                    >
                        {{ userInitials }}
                    </div>
                </div>
                <span
                    class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-[#070B16] rounded-full"
                ></span>
            </div>
            <div class="flex-1 min-w-0">
                <h4 class="text-xs font-bold text-white truncate">
                    {{ userName }}
                </h4>
                <p class="text-[10px] text-[#94A3B8] truncate">
                    {{ userEmail }}
                </p>
            </div>
            <button
                @click="handleLogout"
                class="flex-shrink-0 p-1.5 hover:bg-[#1E294B] rounded-lg transition-colors group"
                title="Logout"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-3.5 h-3.5 text-[#475569] group-hover:text-red-400 transition-colors"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
            </button>
        </div>
    </aside>
</template>

<script setup>
import { ref, computed, markRaw } from "vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    LayoutDashboard,
    Users,
    UserCog,
    UserPlus,
    Shield,
    Key,
    FolderLock,
    Headset,
    Ticket,
    BookOpen,
    Monitor,
    Mail,
    FileText,
    Activity,
    ListChecks,
    UserCheck,
} from "lucide-vue-next";

const page = usePage();

// User info
const userInitials = computed(() => {
    const name = page.props.auth?.user?.name || "Admin";
    return name
        .split(" ")
        .map((n) => n[0])
        .join("")
        .toUpperCase()
        .substring(0, 2);
});

const userName = computed(() => page.props.auth?.user?.name || "Administrator");
const userEmail = computed(
    () => page.props.auth?.user?.email || "admin@monti.com",
);

// Submenu state
const openSubmenus = ref({});

// Logout
const handleLogout = () => {
    router.post(route("logout"));
};

// ============================================
// IT MENU STRUCTURE - WITH CORRECT CONTROLLER NAMES
// ============================================
const menuStructure = [
    {
        name: "Dashboard",
        icon: markRaw(LayoutDashboard),
        route: "it.dashboard",
        path: "/it/dashboards",
    },
    {
        name: "User & Account Management",
        icon: markRaw(Users),
        children: [
            {
                name: "Users",
                route: "it.users.index",
                path: "/it/users",
            },
            {
                name: "Employee Accounts",
                route: "it.employees.index",
                path: "/it/employees",
            },
            {
                name: "Account Requests",
                route: "it.account-requests.index",
                path: "/it/account-requests",
            },
        ],
    },
    {
        name: "Access Control",
        icon: markRaw(Shield),
        children: [
            {
                name: "Roles",
                route: "it.roles.index",
                path: "/it/roles",
            },
            {
                name: "Permissions",
                route: "it.permissions.index",
                path: "/it/permissions",
            },
            {
                name: "Module Access",
                route: "it.module-access.index",
                path: "/it/module-access",
            },
        ],
    },
    {
        name: "IT Support",
        icon: markRaw(Headset),
        children: [
            {
                name: "Support Tickets",
                route: "it.tickets.index",
                path: "/it/tickets",
            },
            {
                name: "My Tickets",
                route: "it.my-tickets.index",
                path: "/it/my-tickets",
            },
            {
                name: "Knowledge Base",
                route: "it.knowledge-base.index",
                path: "/it/knowledge-base",
            },
            {
                name: "IT Assets",
                route: "it.assets.index",
                path: "/it/assets",
            },
        ],
    },
    {
        name: "Email & Communication",
        icon: markRaw(Mail),
        children: [
            {
                name: "Email Accounts",
                route: "it.email-accounts.index",
                path: "/it/email-accounts",
            },
        ],
    },
    {
        name: "Security & Audit",
        icon: markRaw(Activity),
        children: [
            {
                name: "Authentication Logs",
                route: "it.auth-logs.index",
                path: "/it/auth-logs",
            },
            {
                name: "Audit Logs",
                route: "it.audit-logs.index",
                path: "/it/audit-logs",
            },
        ],
    },
];

// ============================================
// MENU FUNCTIONS
// ============================================

const getRoute = (item) => {
    try {
        if (item.route) {
            return route(item.route);
        }
    } catch (e) {
        console.warn("Route not found:", item.route);
    }
    return item.path || "#";
};

const toggleSubmenu = (menuName) => {
    openSubmenus.value[menuName] = !openSubmenus.value[menuName];
};

const isSubmenuOpen = (menuName) => !!openSubmenus.value[menuName];

const isRouteActive = (item) => {
    try {
        if (item.route && typeof route === "function") {
            return route().current(item.route);
        }
    } catch (e) {
        console.warn("Route check error:", e);
    }
    return window.location.pathname === item.path;
};

const isChildActive = (child) => {
    try {
        if (child.route && typeof route === "function") {
            return route().current(child.route);
        }
    } catch (e) {
        console.warn("Child route check error:", e);
    }
    return window.location.pathname === child.path;
};

const isAnyChildActive = (item) => {
    if (!item.children) return false;
    return item.children.some((child) => isChildActive(child));
};

// Auto-expand submenus on load
menuStructure.forEach((item) => {
    if (item.children && isAnyChildActive(item)) {
        openSubmenus.value[item.name] = true;
    }
});
</script>

<style scoped>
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
    background: #22d3ee;
}
a,
a:link,
a:visited,
a:hover,
a:active {
    text-decoration: none;
}
</style>