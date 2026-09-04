<!-- ============================================
FILE LOCATION: resources/js/Layouts/AuthenticatedLayout.vue
PURPOSE: Main authenticated layout with dynamic sidebar selection
============================================ -->

<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

// Import all sidebars
import SidebarHrm from '@/Layouts/SidebarHRM.vue';      // HRM Sidebar
import SidebarIt from '@/Layouts/SidebarIT.vue';        // IT Sidebar
import SidebarCRM from '@/Layouts/SidebarCRM.vue';      // CRM-specific
import SidebarApplicant from '@/Layouts/SidebarApplicant.vue'; // ✅ Applicant Sidebar
import MobileSidebar from './MobileSidebar.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const applicant = computed(() => page.props.auth.applicant);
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

        const error = () => {
            isLocating.value = false;
            console.warn('GPS Warning: Retrying in standard mode...');
            navigator.geolocation.getCurrentPosition(success, null, { enableHighAccuracy: false });
        };

        navigator.geolocation.watchPosition(success, error, options);
    }
});

// Determine which sidebar to render based on user role or applicant
const sidebarComponent = computed(() => {
    // ✅ Check if it's an applicant route first
    const isApplicantRoute = currentUrl.value.startsWith('/applicant');
    
    // If it's an applicant route, use SidebarApplicant
    if (isApplicantRoute || applicant.value) {
        return SidebarApplicant;
    }
    
    const role = user.value?.role?.toUpperCase();
    const isCrmRoute = currentUrl.value.startsWith('/crm');
    const isItRoute = currentUrl.value.startsWith('/it');
    
    // Check for IT role or IT route
    if (role === 'IT' || isItRoute) {
        return SidebarIt;
    }
    
    // Check for CRM role or CRM route
    if (role === 'CRM' || isCrmRoute) {
        return SidebarCRM;
    }
    
    // Default to HRM sidebar
    return SidebarHrm;
});
</script>

<template>
    <!-- Fixed top level structure to prevent height clipping jumps -->
    <div class="min-h-screen bg-gray-50 dark:bg-zinc-950 flex overflow-hidden h-screen w-screen">
        <!-- Dynamically render the appropriate sidebar component -->
        <component :is="sidebarComponent" />

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-gray-50 dark:bg-zinc-950">
            <!-- This container holds the viewport scroll independently -->
            <main class="flex-1 overflow-y-auto py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- GPS Status Badge - Hide for applicant -->
                    <div v-if="!applicant" class="mb-4 flex items-center gap-4">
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
                            <span class="size-2 bg-blue-500 rounded-full animate-pulse"></span>
                            Searching Perimeter...
                        </div>
                    </div>
                    <!-- Page Contents -->
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>

<style scoped>
/* Additional scoped styles if needed */
</style>