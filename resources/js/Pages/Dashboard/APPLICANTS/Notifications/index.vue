<template>
    <AuthenticatedLayout>
        <div class="min-h-screen bg-[#F6F3ED] p-6">
            <div class="max-w-7xl mx-auto">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-[#1C2126]">Notifications</h1>
                        <p class="text-sm text-[#7A7568] mt-1">Stay updated with your application status and important updates</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button 
                            v-if="unreadCount > 0"
                            @click="confirmMarkAllAsRead"
                            class="px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-sm font-medium transition-all duration-200"
                        >
                            Mark All as Read
                        </button>
                        <button 
                            v-if="notifications && notifications.length > 0"
                            @click="confirmDeleteAll"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-all duration-200"
                        >
                            Delete All
                        </button>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="flex flex-wrap gap-2 mb-6 bg-white rounded-xl border border-[#E7E2D3] p-1">
                    <button
                        v-for="tab in tabs"
                        :key="tab.id"
                        @click="activeTab = tab.id; fetchNotifications(tab.id)"
                        class="px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-200"
                        :class="activeTab === tab.id 
                            ? 'bg-[#14304D] text-white shadow-sm' 
                            : 'text-[#6B6559] hover:bg-[#FAF8F2]'"
                    >
                        {{ tab.label }}
                        <span v-if="tab.id === 'unread' && unreadCount > 0" 
                              class="ml-2 px-2 py-0.5 bg-red-500 text-white rounded-full text-xs">
                            {{ unreadCount }}
                        </span>
                    </button>
                </div>

                <!-- Loading State -->
                <div v-if="loading" class="flex items-center justify-center py-12">
                    <svg class="animate-spin h-8 w-8 text-[#14304D]" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="ml-3 text-sm text-[#4B4739]">Loading notifications...</span>
                </div>

                <!-- Notifications List -->
                <div v-else-if="notifications && notifications.length > 0" class="space-y-3">
                    <div
                        v-for="notification in notifications"
                        :key="notification.id"
                        @click="openNotificationModal(notification)"
                        class="bg-white rounded-xl border border-[#E7E2D3] p-4 hover:shadow-md transition-all duration-200 cursor-pointer"
                        :class="{
                            'border-l-4 border-l-[#14304D] bg-[#FAF8F2]': !notification.read_at,
                            'border-l-4 border-l-red-500 bg-red-50': notification.type === 'rejection' || notification.data?.type === 'rejection',
                            'border-l-4 border-l-purple-500 bg-purple-50': notification.data?.type === 'interview',
                            'border-l-4 border-l-green-500 bg-green-50': notification.data?.type === 'onboarding'
                        }"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-3">
                                    <div 
                                        class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                                        :class="getNotificationIconClass(notification.type || notification.data?.type)"
                                    >
                                        <component :is="getNotificationIcon(notification.type || notification.data?.type)" class="w-5 h-5" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div>
                                            <h3 class="text-sm font-semibold text-[#1C2126]">
                                                {{ notification.data?.title || notification.title || 'Notification' }}
                                            </h3>
                                            <p class="text-xs text-[#7A7568] mt-0.5 line-clamp-2">
                                                {{ notification.data?.message || notification.message || 'No message provided' }}
                                            </p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-[10px] text-[#A8A296]">
                                                    {{ formatDate(notification.created_at) }}
                                                </span>
                                                <span v-if="!notification.read_at" 
                                                      class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full text-[10px] font-medium">
                                                    Unread
                                                </span>
                                                <span class="text-[10px] text-blue-500 flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                    Click to view details
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <button
                                    v-if="!notification.read_at"
                                    @click.stop="confirmMarkAsRead(notification.id)"
                                    class="p-2 text-[#14304D] hover:bg-[#EAF1F8] rounded-lg transition-colors"
                                    title="Mark as read"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                                <button
                                    @click.stop="confirmDeleteNotification(notification.id)"
                                    class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
                                    title="Delete"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="pagination && pagination.last_page > 1" class="flex items-center justify-center gap-2 mt-6">
                        <button
                            v-for="page in pagination.last_page"
                            :key="page"
                            @click="goToPage(page)"
                            class="px-3 py-1 rounded-lg text-sm font-medium transition-all duration-200"
                            :class="pagination.current_page === page 
                                ? 'bg-[#14304D] text-white' 
                                : 'bg-white border border-[#E7E2D3] text-[#4B4739] hover:bg-[#FAF8F2]'"
                        >
                            {{ page }}
                        </button>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="bg-white rounded-xl border border-[#E7E2D3] p-12 text-center">
                    <div class="w-20 h-20 rounded-full bg-[#FAF8F2] flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-[#A8A296]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#1C2126] mb-2">No Notifications</h3>
                    <p class="text-sm text-[#7A7568]">
                        {{ activeTab === 'unread' ? 'You have no unread notifications' : 'You have no notifications' }}
                    </p>
                </div>

                <!-- ============================================ -->
                <!-- ✅ NOTIFICATION DETAIL MODAL                   -->
                <!-- ============================================ -->
                <div
                    v-if="showNotificationModal"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                    @click.self="closeNotificationModal"
                >
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-3xl max-h-[90vh] overflow-hidden shadow-2xl flex flex-col animate-modalIn">
                        <!-- Modal Header -->
                        <div class="p-6 border-b border-[#E7E2D3] flex items-center justify-between bg-gradient-to-r from-slate-50 to-transparent shrink-0">
                            <div class="flex items-center gap-3">
                                <div 
                                    class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                                    :class="getNotificationIconClass(selectedNotification?.type || selectedNotification?.data?.type)"
                                >
                                    <component :is="getNotificationIcon(selectedNotification?.type || selectedNotification?.data?.type)" class="w-5 h-5" />
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#1C2126]">Notification Details</h3>
                                    <p class="text-xs text-[#7A7568] mt-0.5">{{ formatDate(selectedNotification?.created_at) }}</p>
                                </div>
                            </div>
                            <button @click="closeNotificationModal" class="p-2 hover:bg-slate-100 rounded-xl text-[#A8A296] hover:text-[#1C2126] transition-all duration-200 hover:rotate-90 transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Body - Scrollable -->
                        <div class="flex-1 overflow-y-auto p-6 space-y-4">
                            <div v-if="selectedNotification">
                                <!-- REJECTION NOTIFICATION DETAILS - SIMPLIFIED -->
                                <div v-if="selectedNotification.type === 'rejection' || selectedNotification.data?.type === 'rejection'">
                                    <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                                        <div class="mb-4 flex justify-center"><XCircle class="w-16 h-16 text-red-500" /></div>
                                        <h4 class="text-xl font-bold text-red-700">Application Rejected</h4>
                                        <p class="text-sm text-gray-700 mt-2">
                                            {{ selectedNotification.data?.message || 'Your application has been rejected.' }}
                                        </p>
                                        <div class="mt-4 pt-4 border-t border-red-200">
                                            <p class="text-sm text-amber-800 flex items-center justify-center gap-2">
                                                <Lightbulb class="w-4 h-4 flex-shrink-0 text-amber-500" /> We appreciate your interest in joining our team. We encourage you to apply for other positions that match your skills and experience.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- INTERVIEW NOTIFICATION DETAILS -->
                                <div v-else-if="selectedNotification.data?.type === 'interview'">
                                    <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 mb-4">
                                        <h4 class="text-lg font-bold text-purple-700 flex items-center gap-2">
                                            <Calendar class="w-5 h-5" /> Interview Scheduled
                                        </h4>
                                        <p class="text-sm text-gray-700 mt-2">
                                            {{ selectedNotification.data?.message || 'Your interview has been scheduled.' }}
                                        </p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Position</span>
                                            <span class="font-semibold text-slate-900">{{ selectedNotification.data?.position || 'N/A' }}</span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Interview Type</span>
                                            <span class="font-semibold text-slate-900">{{ selectedNotification.data?.interview_type || 'N/A' }}</span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Date</span>
                                            <span class="font-semibold text-slate-900">{{ selectedNotification.data?.date ? formatDate(selectedNotification.data.date) : 'N/A' }}</span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Time</span>
                                            <span class="font-semibold text-slate-900">
                                                {{ selectedNotification.data?.start_time ? formatTime(selectedNotification.data.start_time) : 'N/A' }} 
                                                - 
                                                {{ selectedNotification.data?.end_time ? formatTime(selectedNotification.data.end_time) : 'N/A' }}
                                            </span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3 col-span-2">
                                            <span class="text-[10px] text-slate-400 block">Location</span>
                                            <span class="font-semibold text-slate-900">{{ selectedNotification.data?.location || 'N/A' }}</span>
                                        </div>
                                        <div v-if="selectedNotification.data?.meeting_link" class="bg-slate-50 rounded-lg p-3 col-span-2">
                                            <span class="text-[10px] text-slate-400 block">Meeting Link</span>
                                            <a :href="selectedNotification.data.meeting_link" target="_blank" class="font-semibold text-blue-600 hover:underline">{{ selectedNotification.data.meeting_link }}</a>
                                        </div>
                                        <div v-if="selectedNotification.data?.notes" class="bg-slate-50 rounded-lg p-3 col-span-2">
                                            <span class="text-[10px] text-slate-400 block">Notes</span>
                                            <span class="font-semibold text-slate-900">{{ selectedNotification.data.notes }}</span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3 col-span-2">
                                            <span class="text-[10px] text-slate-400 block">Status</span>
                                            <span class="font-semibold text-emerald-600">{{ selectedNotification.data?.status || 'Scheduled' }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mt-4">
                                        <p class="text-sm text-blue-800 flex items-center gap-2">
                                            <ClipboardList class="w-4 h-4 flex-shrink-0 text-blue-600" /> Please come prepared and on time. Bring any required documents or materials.
                                        </p>
                                    </div>
                                </div>

                                <!-- ONBOARDING NOTIFICATION DETAILS -->
                                <div v-else-if="selectedNotification.data?.type === 'onboarding'">
                                    <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center">
                                        <div class="mb-4 flex justify-center"><PartyPopper class="w-16 h-16 text-green-600" /></div>
                                        <h4 class="text-xl font-bold text-green-700">Application Approved for Onboarding</h4>
                                        <p class="text-sm text-gray-700 mt-2">
                                            {{ selectedNotification.data?.message || 'Your application has been approved to move on to the onboarding / training stage.' }}
                                        </p>
                                        <div class="mt-4 pt-4 border-t border-green-200">
                                            <p class="text-sm text-green-800 flex items-center justify-center gap-2">
                                                <ClipboardList class="w-4 h-4 flex-shrink-0 text-green-600" /> Congratulations! Our HR team will reach out with the onboarding details and next steps.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm mt-4">
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Position</span>
                                            <span class="font-semibold text-slate-900">{{ selectedNotification.data?.position || 'N/A' }}</span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Application Status</span>
                                            <span class="font-semibold text-emerald-600">{{ selectedNotification.data?.status || 'Onboarding' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- REGULAR NOTIFICATION DETAILS -->
                                <div v-else>
                                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-4">
                                        <h4 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                            <component :is="getNotificationIcon(selectedNotification.type || selectedNotification.data?.type)" class="w-5 h-5" />
                                            {{ selectedNotification.data?.title || selectedNotification.title || 'Notification' }}
                                        </h4>
                                        <p class="text-sm text-gray-700 mt-2">
                                            {{ selectedNotification.data?.message || selectedNotification.message || 'No message provided' }}
                                        </p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 text-sm">
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Date</span>
                                            <span class="font-semibold text-slate-900">{{ formatDate(selectedNotification.created_at) }}</span>
                                        </div>
                                        <div class="bg-slate-50 rounded-lg p-3">
                                            <span class="text-[10px] text-slate-400 block">Status</span>
                                            <span v-if="!selectedNotification.read_at" class="font-semibold text-blue-600">Unread</span>
                                            <span v-else class="font-semibold text-green-600">Read</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Mark as Read Button (if unread) -->
                                <div v-if="!selectedNotification.read_at" class="mt-4 pt-4 border-t border-[#E7E2D3]">
                                    <button
                                        @click="confirmMarkAsRead(selectedNotification.id)"
                                        class="w-full px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-sm font-semibold transition-all duration-200"
                                    >
                                        Mark as Read
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="p-4 border-t border-[#E7E2D3] bg-gradient-to-r from-slate-50 to-transparent flex items-center justify-end gap-3 shrink-0">
                            <button
                                @click="closeNotificationModal"
                                class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200 shadow-sm hover:shadow-md"
                            >
                                Close
                            </button>
                            <button
                                v-if="selectedNotification && !selectedNotification.read_at"
                                @click="confirmMarkAsRead(selectedNotification.id)"
                                class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:shadow-md hover:-translate-y-0.5"
                            >
                                Mark as Read
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- ✅ CONFIRMATION MODAL                         -->
                <!-- ============================================ -->
                <div
                    v-if="showConfirmationModal"
                    class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                    @click.self="closeConfirmationModal"
                >
                    <div class="bg-white rounded-2xl border border-[#E7E2D3] w-full max-w-md max-h-[90vh] overflow-hidden shadow-2xl animate-modalIn flex flex-col">
                        <div class="p-6 border-b border-[#EFEBE0] flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div 
                                    class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0"
                                    :class="confirmationData.iconClass || 'bg-amber-100'"
                                >
                                    <component :is="confirmationData.icon || AlertTriangle" class="w-6 h-6" />
                                </div>
                                <div>
                                    <h3 class="font-display text-lg font-bold text-[#1C2126]">{{ confirmationData.title }}</h3>
                                    <p class="text-xs text-[#7A7568] mt-0.5">{{ confirmationData.message }}</p>
                                </div>
                            </div>
                            <button @click="closeConfirmationModal" class="p-2 hover:bg-[#F1EEE4] rounded-xl text-[#A8A296] hover:text-[#1C2126] transition-all duration-200 hover:rotate-90 transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        <div class="flex-1 overflow-y-auto p-6 space-y-4">
                            <p class="text-sm text-[#4B4739]">{{ confirmationData.detail }}</p>
                        </div>
                        <div class="p-4 border-t border-[#EFEBE0] bg-[#FAF8F2] flex items-center justify-end gap-3 shrink-0">
                            <button @click="closeConfirmationModal" class="px-5 py-2.5 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-xl text-sm font-semibold transition-all duration-200">Cancel</button>
                            <button @click="confirmAction" class="px-5 py-2.5 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-xl text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5">Confirm</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { FileText, Calendar, PartyPopper, RefreshCw, MessageSquare, XCircle, Bell, Lightbulb, ClipboardList, AlertTriangle, Trash2, BookOpen } from 'lucide-vue-next';

// Props from controller
const props = defineProps({
    notifications: {
        type: Array,
        default: () => []
    },
    pagination: {
        type: Object,
        default: () => ({})
    },
    unreadCount: {
        type: Number,
        default: 0
    }
});

// State
const loading = ref(false);
const activeTab = ref('all');
const notifications = ref(props.notifications || []);
const pagination = ref(props.pagination || {});
const unreadCount = ref(props.unreadCount || 0);
const showNotificationModal = ref(false);
const showConfirmationModal = ref(false);
const selectedNotification = ref(null);
const pendingAction = ref(null);
const pendingData = ref(null);
const confirmationData = ref({
    title: '',
    message: '',
    detail: '',
    icon: AlertTriangle,
    iconClass: 'bg-amber-100'
});

const tabs = [
    { id: 'all', label: 'All' },
    { id: 'unread', label: 'Unread' },
    { id: 'read', label: 'Read' },
];

// Fetch notifications
const fetchNotifications = async (tab) => {
    loading.value = true;
    try {
        const response = await fetch(`/applicant/notifications/${tab}`);
        const data = await response.json();
        notifications.value = data.data || [];
        pagination.value = data.pagination || {};
        if (tab === 'unread') {
            unreadCount.value = notifications.value.length;
        }
    } catch (error) {
        console.error('Failed to fetch notifications:', error);
    } finally {
        loading.value = false;
    }
};

// Go to page
const goToPage = async (page) => {
    loading.value = true;
    try {
        const response = await fetch(`/applicant/notifications/${activeTab.value}?page=${page}`);
        const data = await response.json();
        notifications.value = data.data || [];
        pagination.value = data.pagination || {};
    } catch (error) {
        console.error('Failed to fetch page:', error);
    } finally {
        loading.value = false;
    }
};

// Open notification modal
const openNotificationModal = (notification) => {
    selectedNotification.value = notification;
    showNotificationModal.value = true;
    document.body.style.overflow = 'hidden';
    
    // Auto mark as read when opened
    if (!notification.read_at) {
        markAsRead(notification.id);
    }
};

// Close notification modal
const closeNotificationModal = () => {
    showNotificationModal.value = false;
    selectedNotification.value = null;
    document.body.style.overflow = '';
};

// Mark as read
const markAsRead = async (id) => {
    try {
        const response = await fetch(`/applicant/notifications/${id}/mark-read`, { 
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        if (response.ok) {
            const notification = notifications.value.find(n => n.id === id);
            if (notification) {
                notification.read_at = new Date().toISOString();
            }
            if (selectedNotification.value && selectedNotification.value.id === id) {
                selectedNotification.value.read_at = new Date().toISOString();
            }
            unreadCount.value = Math.max(0, unreadCount.value - 1);
            if (activeTab.value === 'unread') {
                await fetchNotifications(activeTab.value);
            }
        }
    } catch (error) {
        console.error('Failed to mark as read:', error);
    }
};

// Mark all as read
const markAllAsRead = async () => {
    try {
        const response = await fetch('/applicant/notifications/mark-all-read', { 
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        if (response.ok) {
            notifications.value.forEach(n => n.read_at = new Date().toISOString());
            unreadCount.value = 0;
            if (activeTab.value === 'unread') {
                await fetchNotifications(activeTab.value);
            }
            closeConfirmationModal();
        }
    } catch (error) {
        console.error('Failed to mark all as read:', error);
    }
};

// Delete notification
const deleteNotification = async (id) => {
    try {
        const response = await fetch(`/applicant/notifications/${id}`, { 
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        if (response.ok) {
            notifications.value = notifications.value.filter(n => n.id !== id);
            if (selectedNotification.value && selectedNotification.value.id === id) {
                closeNotificationModal();
            }
            if (activeTab.value === 'unread' || activeTab.value === 'read') {
                await fetchNotifications(activeTab.value);
            }
            closeConfirmationModal();
        }
    } catch (error) {
        console.error('Failed to delete notification:', error);
    }
};

// Delete all notifications
const deleteAll = async () => {
    try {
        const response = await fetch('/applicant/notifications/delete-all', { 
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        if (response.ok) {
            notifications.value = [];
            unreadCount.value = 0;
            closeNotificationModal();
            await fetchNotifications(activeTab.value);
            closeConfirmationModal();
        }
    } catch (error) {
        console.error('Failed to delete all notifications:', error);
    }
};

// Confirmation Dialog Functions
const showConfirmDialog = (title, message, detail, icon, iconClass, action, data) => {
    confirmationData.value = {
        title: title,
        message: message,
        detail: detail,
        icon: icon || AlertTriangle,
        iconClass: iconClass || 'bg-amber-100'
    };
    pendingAction.value = action;
    pendingData.value = data;
    showConfirmationModal.value = true;
    document.body.style.overflow = 'hidden';
};

const closeConfirmationModal = () => {
    showConfirmationModal.value = false;
    pendingAction.value = null;
    pendingData.value = null;
    document.body.style.overflow = '';
};

const confirmAction = () => {
    if (pendingAction.value) {
        pendingAction.value(pendingData.value);
    }
};

// Confirmation Wrappers
const confirmMarkAsRead = (id) => {
    showConfirmDialog(
        'Mark as Read',
        'Are you sure?',
        'This notification will be marked as read.',
        BookOpen,
        'bg-blue-100',
        () => markAsRead(id),
        id
    );
};

const confirmMarkAllAsRead = () => {
    showConfirmDialog(
        'Mark All as Read',
        'Are you sure?',
        'All notifications will be marked as read. This action cannot be undone.',
        BookOpen,
        'bg-blue-100',
        markAllAsRead,
        null
    );
};

const confirmDeleteNotification = (id) => {
    showConfirmDialog(
        'Delete Notification',
        'Are you sure?',
        'This notification will be permanently deleted. This action cannot be undone.',
        Trash2,
        'bg-red-100',
        () => deleteNotification(id),
        id
    );
};

const confirmDeleteAll = () => {
    showConfirmDialog(
        'Delete All Notifications',
        'Are you sure?',
        'All notifications will be permanently deleted. This action cannot be undone.',
        Trash2,
        'bg-red-100',
        deleteAll,
        null
    );
};

// Format date
const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

// Format time
const formatTime = (time) => {
    if (!time) return 'N/A';
    const [hours, minutes] = time.split(':');
    const h = parseInt(hours);
    const ampm = h >= 12 ? 'PM' : 'AM';
    const h12 = h % 12 || 12;
    return `${h12}:${minutes} ${ampm}`;
};

// Get notification icon based on type
const getNotificationIcon = (type) => {
    const icons = {
        'application': FileText,
        'interview': Calendar,
        'interview_scheduled': Calendar,
        'offer': PartyPopper,
        'status': RefreshCw,
        'message': MessageSquare,
        'rejection': XCircle,
        'onboarding': PartyPopper,
        'default': Bell
    };
    return icons[type] || icons.default;
};

// Get icon class
const getNotificationIconClass = (type) => {
    const classes = {
        'application': 'bg-blue-100',
        'interview': 'bg-purple-100',
        'interview_scheduled': 'bg-purple-100',
        'offer': 'bg-green-100',
        'status': 'bg-yellow-100',
        'message': 'bg-pink-100',
        'rejection': 'bg-red-100',
        'onboarding': 'bg-green-100',
        'default': 'bg-gray-100'
    };
    return classes[type] || classes.default;
};
</script>

<style scoped>
/* Modal animation */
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

/* Line clamp for preview */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Custom scrollbar for modal */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}
.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>