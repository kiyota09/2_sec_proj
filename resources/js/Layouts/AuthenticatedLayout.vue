<!-- @/Layouts/AuthenticatedLayout.vue -->
<script setup>
<<<<<<< HEAD
import Sidebar1 from '@/Layouts/Sidebar1.vue' 
import MobileSidebar from './MobileSidebar.vue'
import { usePage } from '@inertiajs/vue3'
import { computed, onMounted, ref, watch } from 'vue'
import axios from 'axios'
import Swal from 'sweetalert2'

const page = usePage()
const user = computed(() => page.props.auth.user)
const isLocating = ref(true)
const locationReady = ref(false)

// Monitor for security flash messages from the backend
watch(() => page.props.flash?.geofence_error, (message) => {
    if (message) {
        Swal.fire({
            title: 'Security Violation',
            text: message,
            icon: 'error',
            confirmButtonText: 'Acknowledge',
            confirmButtonColor: '#2563eb',
            allowOutsideClick: false,
            customClass: { popup: 'rounded-[2rem]' }
        });
    }
}, { immediate: true })

onMounted(() => {
    if (navigator.geolocation) {
        const options = {
            enableHighAccuracy: false, 
            maximumAge: 0 
=======
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

// Import all sidebars
import Sidebar1 from '@/Layouts/Sidebar1.vue';      // Default (HRM, etc.)
import SidebarCRM from '@/Layouts/SidebarCRM.vue';  // CRM-specific
// Import mobile sidebar if needed
import MobileSidebar from './MobileSidebar.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const currentUrl = computed(() => page.url);

// GPS state
const isLocating = ref(true);
const locationReady = ref(false);

// Watch for geofence errors
watch(
    () => page.props.flash?.geofence_error,
    (message) => {
        if (message) {
            Swal.fire({
                title: 'Security Violation',
                text: message,
                icon: 'error',
                confirmButtonText: 'Acknowledge',
                confirmButtonColor: '#2563eb',
                allowOutsideClick: false,
                customClass: { popup: 'rounded-[2rem]' },
            });
        }
    },
    { immediate: true },
);

// GPS location capture
onMounted(() => {
    if (navigator.geolocation) {
        const options = {
            enableHighAccuracy: false,
            maximumAge: 0,
>>>>>>> master
        };

        const success = (pos) => {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;
            isLocating.value = false;
            locationReady.value = true;

            // Set global headers for every Axios request
            axios.defaults.headers.common['X-User-Lat'] = lat;
            axios.defaults.headers.common['X-User-Lng'] = lng;

            // Share location with all child components via Inertia props
            page.props.auth.location = { lat, lng };
            console.log(`📡 GPS Synced: ${lat}, ${lng}`);
        };

<<<<<<< HEAD
        const error = (err) => {
            isLocating.value = false;
            console.warn("GPS Warning: Retrying in standard mode...");
=======
        const error = () => {
            isLocating.value = false;
            console.warn('GPS Warning: Retrying in standard mode...');
>>>>>>> master
            navigator.geolocation.getCurrentPosition(success, null, { enableHighAccuracy: false });
        };

        navigator.geolocation.watchPosition(success, error, options);
    }
});
<<<<<<< HEAD
=======

// Determine which sidebar to render:
// - If user role is CRM (case-insensitive) OR current route starts with /crm, use CRM sidebar.
// - Otherwise fallback to default (HRM).
const sidebarComponent = computed(() => {
    const role = user.value?.role?.toUpperCase();
    const isCrmRoute = currentUrl.value.startsWith('/crm');
    
    if (role === 'CRM' || isCrmRoute) {
        return SidebarCRM;
    }
    return Sidebar1;
});
>>>>>>> master
</script>

<template>
    <!-- Fixed top level structure to prevent height clipping jumps -->
    <div class="min-h-screen bg-gray-50 dark:bg-zinc-950 flex overflow-hidden h-screen w-screen">
<<<<<<< HEAD
        <!-- Render your actual Sidebar1 component globally here -->
        <Sidebar1 />
=======
        <!-- Dynamically render the appropriate sidebar component -->
        <component :is="sidebarComponent" />
>>>>>>> master

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-50 dark:bg-zinc-950">
            <!-- This container holds the viewport scroll independently -->
            <main class="flex-1 overflow-y-auto py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- GPS Status Badge -->
                    <div class="mb-4 flex items-center gap-4">
<<<<<<< HEAD
                        <div v-if="locationReady" class="text-[10px] text-emerald-500 font-bold uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100 flex items-center gap-2">
                            <span class="size-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            Secure Zone Verified
                        </div>
                        <div v-else class="text-[10px] text-blue-500 font-bold uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full border border-blue-100 flex items-center gap-2">
=======
                        <div
                            v-if="locationReady"
                            class="text-[10px] text-emerald-500 font-bold uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-full border border-emerald-100 flex items-center gap-2"
                        >
                            <span class="size-2 bg-emerald-500 rounded-full animate-pulse"></span>
                            Secure Zone Verified
                        </div>
                        <div
                            v-else
                            class="text-[10px] text-blue-500 font-bold uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full border border-blue-100 flex items-center gap-2"
                        >
>>>>>>> master
                            <span class="size-2 bg-blue-500 rounded-full animate-pulse"></span>
                            Searching Perimeter...
                        </div>
                    </div>
<<<<<<< HEAD
                    
=======

>>>>>>> master
                    <!-- Page Contents -->
                    <slot />
                </div>
            </main>
        </div>
    </div>
<<<<<<< HEAD
</template>
=======
</template>

<style scoped>
/* Additional scoped styles if needed */
</style>
>>>>>>> master
