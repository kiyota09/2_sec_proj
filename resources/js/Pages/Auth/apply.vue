<script setup>
import { onMounted, ref, watch, nextTick } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import {
    FileCheck, Upload, Trash2, ShieldCheck, Save, CheckCircle2, Plus, X,
    ChevronLeft, ChevronRight, Briefcase, Info
} from 'lucide-vue-next';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';

const isLoaded = ref(false);
const showSuccessModal = ref(false);
const currentPage = ref(1);
const totalPages = 3;

// Dynamic arrays for children and employment records
const children = ref([]);
const employmentRecords = ref([]);
const showEmploymentSection = ref(false);

// Helper to add child row
const addChild = () => {
    children.value.push({ name: '', dob: '' });
};
const removeChild = (index) => {
    children.value.splice(index, 1);
};

// Helper to add employment record row
const addEmployment = () => {
    employmentRecords.value.push({ company: '', years: '', salary: '', position: '', reason: '' });
};
const removeEmployment = (index) => {
    employmentRecords.value.splice(index, 1);
};

// Get posting title from URL parameter (supports both 'posting' and 'position' for backward compatibility)
const getPostingFromUrl = () => {
    const params = new URLSearchParams(window.location.search);
    // Try 'posting' first, then fallback to 'position'
    return params.get('posting') || params.get('position') || '';
};

// Get job ID from URL parameter
const getJobIdFromUrl = () => {
    const params = new URLSearchParams(window.location.search);
    return params.get('job_id') || null;
};

const form = useForm({
    // Page 1: Personal & Contact
    first_name: '',
    middle_name: '',
    last_name: '',
    email: '',
    phone_country: '+63',
    phone_raw: '',
    phone_number: '',
    street_address: '',
    city: '',
    state_province: '',
    postal_zip_code: '',
    job_posting_id: getJobIdFromUrl(),
    applying_for: getPostingFromUrl(),
    notice_period: 'Immediate',
    image: null,
    date_of_birth: '',
    place_of_birth: '',
    citizenship: '',
    weight: '',
    height: '',
    civil_status: '',
    sex: '',
    religion: '',
    
    // Page 2: Family, Education, Government IDs
    sss_number: '',
    philhealth_number: '',
    pagibig_number: '',
    sss_file: null,
    philhealth_file: null,
    pagibig_file: null,
    spouse_name: '',
    spouse_occupation: '',
    spouse_address: '',
    number_of_children: 0,
    mother_name: '',
    mother_address: '',
    father_name: '',
    father_address: '',
    languages: '',
    children: [],
    emergency_name: '',
    emergency_relationship: '',
    emergency_phone: '',
    emergency_address: '',
    elementary_school: '',
    elementary_year: '',
    high_school: '',
    high_year: '',
    college: '',
    college_year: '',
    vocational: '',
    vocational_year: '',
    special_skills: '',
    
    // Page 3: Employment & Additional
    has_employment_record: false,
    employment_records: [],
    machine_operation: '',
    referred_by: '',
    referred_by_address: '',
    previous_employment_company: '',
    previous_employment_when: '',
    previous_employment_position: '',
    previous_employment_department: '',
    related_employees: '',
    status: 'pending',
});

// Watch for toggle of employment section
watch(showEmploymentSection, (val) => {
    form.has_employment_record = val;
});

// Helper: sanitize but never empty a non‑empty field
const sanitizeWithFallback = (original, pattern, field) => {
    const filtered = original.replace(pattern, '');
    if (filtered === '' && original !== '') {
        triggerWarning(field, 'Invalid characters detected – please use only allowed characters.');
        return original;
    }
    return filtered;
};

// Page navigation
const nextPage = () => {
    if (currentPage.value < totalPages) {
        if (currentPage.value === 1 && !validatePage1()) {
            return;
        }
        if (currentPage.value === 2 && !validatePage2()) {
            return;
        }
        currentPage.value++;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
};

const prevPage = () => {
    if (currentPage.value > 1) {
        currentPage.value--;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
};

// Page 1 Validation
const validatePage1 = () => {
    if (!/^[a-zA-Z\sñÑ-]+$/.test(form.first_name) || !/^[a-zA-Z\sñÑ-]+$/.test(form.last_name)) {
        toast.error('First Name and Last Name must only contain letters.');
        return false;
    }

    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(form.email)) {
        toast.error('Please enter a valid email address.');
        return false;
    }

    if (form.phone_raw.length < 10 || !/^\d{10,12}$/.test(form.phone_raw)) {
        toast.error('Phone number must be valid (10-12 digits). e.g. 09123456789');
        return false;
    }

    if (!form.job_posting_id) {
        toast.error('No job selected. Please go back and select a job to apply for.');
        return false;
    }

    if (form.weight !== '' && form.weight !== null && parseFloat(form.weight) <= 0) {
        toast.error('Weight must be greater than 0.');
        return false;
    }
    if (form.height !== '' && form.height !== null && parseFloat(form.height) <= 0) {
        toast.error('Height must be greater than 0.');
        return false;
    }

    const street = form.street_address?.trim() || '';
    const city = form.city?.trim() || '';
    const state = form.state_province?.trim() || '';
    if (!street || !city || !state) {
        let missing = [];
        if (!street) missing.push('Street Address');
        if (!city) missing.push('City');
        if (!state) missing.push('State/Province');
        toast.error(`Complete residential details are required. Missing: ${missing.join(', ')}`);
        return false;
    }

    if (form.postal_zip_code.length !== 4) {
        toast.error('Postal/Zip code must be exactly 4 digits.');
        return false;
    }

    return true;
};

// Page 2 Validation
const validatePage2 = () => {
    return true;
};

// Prepare data before submit
const submitForm = () => {
    if (!validatePage1()) {
        currentPage.value = 1;
        return;
    }

    form.phone_number = `${form.phone_country}${form.phone_raw}`;
    form.children = children.value;
    form.employment_records = employmentRecords.value;
    form.number_of_children = children.value.length;

    if (form.weight) form.weight = parseFloat(form.weight);
    if (form.height) form.height = parseFloat(form.height);

    form.post(route('applicants.public.store'), {
        forceFormData: true,
        preserveState: false,
        onSuccess: () => {
            showSuccessModal.value = true;
            document.body.style.overflow = '';
            setTimeout(() => {
                router.visit('/');
            }, 3000);
        },
        onError: (errors) => {
            const errorMsg = Object.values(errors)[0] || 'Application submission failed. Please check your inputs.';
            toast.error(errorMsg);
        }
    });
};

// Image upload handler
const handleImageUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
    }
};

const handleFileUpload = (e, type) => {
    const file = e.target.files[0];
    if (file) {
        form[type + '_file'] = file;
    }
};

const removeFile = (type) => {
    form[type + '_file'] = null;
};

// Input sanitization
const inputWarnings = ref({});
let warningTimeouts = {};

const triggerWarning = (field, message) => {
    inputWarnings.value[field] = message;
    if (warningTimeouts[field]) clearTimeout(warningTimeouts[field]);
    warningTimeouts[field] = setTimeout(() => {
        inputWarnings.value[field] = '';
    }, 3000);
};

const blockNumbersAndSpecial = (e, field) => {
    if (e.key.length === 1 && !/^[a-zA-Z\sñÑ-]$/.test(e.key)) {
        e.preventDefault();
        triggerWarning(field, 'Numbers and special characters are not allowed.');
    }
};

const blockNonNumeric = (e, field) => {
    if (e.key.length === 1 && !/^\d$/.test(e.key)) {
        e.preventDefault();
        triggerWarning(field, 'Letters and special characters are not allowed.');
    }
};

const blockSpecialForAddress = (e) => {
    if (e.key.length === 1 && !/^[a-zA-Z0-9\sñÑ.,#-]$/.test(e.key)) {
        e.preventDefault();
        triggerWarning('street_address', 'Invalid character. Use alphanumeric and basic punctuation.');
    }
};

const blockSpecialForEmail = (e) => {
    if (e.key.length === 1 && !/^[a-zA-Z0-9@.\-]$/.test(e.key)) {
        e.preventDefault();
        triggerWarning('email', 'Invalid character. Only letters, numbers, @, ., and - are allowed.');
    }
};

const blockNegative = (e) => {
    if (e.key === '-' || e.key === '+' || e.key === 'e' || e.key === 'E') {
        e.preventDefault();
    }
};

const sanitizeName = (val, field) => {
    const filtered = sanitizeWithFallback(val, /[^a-zA-Z\sñÑ-]/g, field);
    if (val !== filtered) {
        form[field] = filtered;
        triggerWarning(field, 'Invalid characters removed.');
    }
};

watch(() => form.first_name, (val) => sanitizeName(val, 'first_name'));
watch(() => form.middle_name, (val) => sanitizeName(val, 'middle_name'));
watch(() => form.last_name, (val) => sanitizeName(val, 'last_name'));
watch(() => form.city, (val) => sanitizeName(val, 'city'));
watch(() => form.state_province, (val) => sanitizeName(val, 'state_province'));

watch(() => form.street_address, (val) => {
    const filtered = sanitizeWithFallback(val, /[^a-zA-Z0-9\sñÑ.,#-]/g, 'street_address');
    if (val !== filtered) form.street_address = filtered;
});

watch(() => form.email, (val) => {
    const filtered = val.replace(/[^a-zA-Z0-9@.\-]/g, '');
    if (val !== filtered) {
        form.email = filtered;
        triggerWarning('email', 'Invalid characters removed.');
    }
});

watch(() => form.phone_raw, (val) => {
    const filtered = val.replace(/\D/g, '').substring(0, 12);
    if (val !== filtered) {
        form.phone_raw = filtered;
        triggerWarning('phone_raw', 'Numbers only.');
    }
});

watch(() => form.postal_zip_code, (val) => {
    const filtered = val.replace(/\D/g, '').substring(0, 4);
    if (val !== filtered) {
        form.postal_zip_code = filtered;
        triggerWarning('postal_zip_code', 'Only digits allowed.');
    }
});

const enforceNumbersOnly = (event) => {
    const cleanedValue = event.target.value.replace(/[^0-9]/g, '');
    event.target.value = cleanedValue;
    form.phone_raw = cleanedValue;
};

const blockNonNumbers = (event) => {
    if (!/[0-9]/.test(event.key)) {
        event.preventDefault();
    }
};

onMounted(async () => {
    isLoaded.value = true;
    
    // Auto-fill posting title from URL (for display only)
    const postingFromUrl = getPostingFromUrl();
    if (postingFromUrl) {
        form.applying_for = postingFromUrl;
    }
    
    // Capture job posting ID from URL (this is what gets stored)
    const jobId = getJobIdFromUrl();
    if (jobId) {
        form.job_posting_id = jobId;
    }
    
    // Debug: Log the values to check if they're being set correctly
    console.log('Posting from URL:', postingFromUrl);
    console.log('Job ID from URL:', jobId);
    
    document.body.style.overflow = '';
    await nextTick();
    window.scrollTo(0, 0);
});
</script>

<template>
    <Head title="Join Our Team | Monti Corp Careers" />

    <div class="relative min-h-screen flex flex-col bg-fixed bg-cover bg-center bg-no-repeat overflow-y-auto"
        style="background-image: url('/images/landingtheme.jpg');">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-[1px]"></div>

        <!-- Success Modal -->
        <Transition enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100" leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
            <div v-if="showSuccessModal"
                class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/60 backdrop-blur-sm"
                @click.self="showSuccessModal = false">
                <div class="bg-white/90 backdrop-blur-md rounded-2xl p-8 max-w-sm w-full shadow-2xl text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 mb-4">
                        <CheckCircle2 class="w-8 h-8 text-emerald-600" />
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Application Received</h3>
                    <p class="text-slate-600 mb-6 text-sm">Your application has been submitted successfully. Redirecting...</p>
                    <Link href="/"
                        class="inline-flex items-center justify-center w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors text-sm">
                        Return Home
                    </Link>
                </div>
            </div>
        </Transition>

        <!-- Header -->
        <nav class="relative z-30 px-6 py-4 bg-white/5 backdrop-blur-md border-b border-white/10">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <Link href="/" class="flex items-center gap-2 group">
                    <div class="size-9 p-1.5 bg-white/80 backdrop-blur-sm rounded-lg shadow-md">
                        <img src="/images/applogo.png" alt="Logo" class="h-full w-full object-contain" />
                    </div>
                    <span class="font-bold text-xl text-white drop-shadow-lg">Monti<span class="text-blue-300">Textile</span></span>
                </Link>
                <Link href="/" class="text-sm text-white/80 hover:text-white transition-colors">
                    &larr; Back
                </Link>
            </div>
        </nav>

        <!-- Form Content -->
        <div class="relative z-10 flex-grow flex items-start justify-center px-4 py-8">
            <div class="w-full max-w-4xl"
                :class="{ 'opacity-0 translate-y-8': !isLoaded, 'opacity-100 translate-y-0': isLoaded }"
                style="transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1) 0.1s;">
                
                <!-- Transparent Form Card -->
                <div class="bg-white/10 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden border border-white/20">
                    <div class="p-6 md:p-8">
                        <!-- Header with Progress -->
                        <div class="text-center mb-6">
                            <h1 class="text-2xl font-bold text-white drop-shadow-lg">Career Application</h1>
                            <p class="mt-1 text-sm text-white/70">Step {{ currentPage }} of {{ totalPages }}</p>
                            
                            <!-- Applying For Badge - Shows the POSTING TITLE (what the applicant sees) -->
                            <div class="mt-3 inline-flex items-center gap-3 px-5 py-2 bg-blue-500/20 border border-blue-400/30 rounded-full">
                                <Briefcase class="h-4 w-4 text-blue-300" />
                                <span class="text-xs text-white/60">Applying for:</span>
                                <span class="text-sm font-semibold text-white">{{ form.applying_for || 'Not specified' }}</span>
                                <span v-if="form.job_posting_id" class="text-[10px] text-white/40 ml-1">(Job ID: {{ form.job_posting_id }})</span>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="mt-4 flex items-center gap-3 justify-center">
                                <div class="flex items-center gap-2">
                                    <div v-for="i in totalPages" :key="i"
                                        class="flex items-center gap-2">
                                        <div 
                                            class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold transition-all duration-300"
                                            :class="i === currentPage ? 'bg-blue-500 text-white' : i < currentPage ? 'bg-emerald-500 text-white' : 'bg-white/20 text-white/50'">
                                            {{ i }}
                                        </div>
                                        <div v-if="i < totalPages" 
                                            class="w-12 h-0.5 rounded-full"
                                            :class="i < currentPage ? 'bg-emerald-500' : 'bg-white/20'">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Step Labels -->
                            <div class="flex justify-center gap-8 mt-2 text-xs text-white/60">
                                <span :class="currentPage === 1 ? 'text-white font-semibold' : ''">Personal Info</span>
                                <span :class="currentPage === 2 ? 'text-white font-semibold' : ''">Family & Education</span>
                                <span :class="currentPage === 3 ? 'text-white font-semibold' : ''">Employment</span>
                            </div>
                        </div>

                        <form @submit.prevent="submitForm" class="space-y-6">
                            <!-- ============================================ -->
                            <!-- PAGE 1: Personal & Contact Information -->
                            <!-- ============================================ -->
                            <div v-show="currentPage === 1">
                                <!-- Personal Identity -->
                                <div>
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Personal Identity
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <InputLabel for="image" value="Photo" class="text-white/80 text-sm" />
                                            <div class="relative h-20 rounded-lg border-2 border-dashed border-white/30 bg-white/5 hover:border-blue-400/50 transition-all group overflow-hidden">
                                                <template v-if="!form.image">
                                                    <Upload class="h-4 w-4 text-white/40 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" />
                                                    <input type="file" @change="handleImageUpload" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*" />
                                                </template>
                                                <template v-else>
                                                    <div class="flex flex-col items-center justify-center h-full">
                                                        <FileCheck class="h-4 w-4 text-emerald-400 mb-1" />
                                                        <p class="text-[10px] text-white/70 truncate w-20">{{ form.image.name }}</p>
                                                        <button @click="form.image = null" type="button" class="mt-1 p-1 bg-red-500/20 text-red-400 rounded hover:bg-red-500/30">
                                                            <Trash2 class="h-3 w-3" />
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>
                                            <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.image" />
                                        </div>
                                        <div>
                                            <InputLabel for="first_name" value="First Name *" class="text-white/80 text-sm" />
                                            <TextInput id="first_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.first_name" required placeholder="Juan"
                                                @keypress="blockNumbersAndSpecial($event, 'first_name')" />
                                            <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.first_name" />
                                        </div>
                                        <div>
                                            <InputLabel for="middle_name" value="Middle Name (Optional)" class="text-white/80 text-sm" />
                                            <TextInput id="middle_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.middle_name" placeholder="Santos"
                                                @keypress="blockNumbersAndSpecial($event, 'middle_name')" />
                                        </div>
                                        <div>
                                            <InputLabel for="last_name" value="Last Name *" class="text-white/80 text-sm" />
                                            <TextInput id="last_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.last_name" required placeholder="Dela Cruz"
                                                @keypress="blockNumbersAndSpecial($event, 'last_name')" />
                                            <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.last_name" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Details -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Contact Details
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <InputLabel for="email" value="Email Address *" class="text-white/80 text-sm" />
                                            <TextInput id="email" type="email"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.email" required placeholder="juan@example.com"
                                                @keypress="blockSpecialForEmail($event)" />
                                            <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.email" />
                                        </div>
                                        <div>
                                            <InputLabel for="phone_raw" value="Phone Number *" class="text-white/80 text-sm" />
                                            <div class="flex gap-2 mt-1">
                                                <select v-model="form.phone_country"
                                                    class="w-[30%] py-2 px-2 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                                    <option value="+63" class="bg-slate-800">+63</option>
                                                    <option value="+1" class="bg-slate-800">+1</option>
                                                </select>
                                                <TextInput id="phone_raw" type="tel" maxlength="12"
                                                    class="block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="form.phone_raw" @input="enforceNumbersOnly" @keypress="blockNonNumbers"
                                                    required placeholder="09123456789" />
                                            </div>
                                            <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.phone_number" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Address -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Address
                                    </h3>
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <InputLabel for="street_address" value="Street Address *" class="text-white/80 text-sm" />
                                            <TextInput id="street_address" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.street_address" required placeholder="123 Main St"
                                                @keypress="blockSpecialForAddress($event)" />
                                            <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.street_address" />
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            <div>
                                                <InputLabel for="city" value="City *" class="text-white/80 text-sm" />
                                                <TextInput id="city" type="text"
                                                    class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="form.city" required placeholder="General Trias" />
                                                <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.city" />
                                            </div>
                                            <div>
                                                <InputLabel for="state_province" value="Province *" class="text-white/80 text-sm" />
                                                <TextInput id="state_province" type="text"
                                                    class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="form.state_province" required placeholder="Cavite" />
                                                <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.state_province" />
                                            </div>
                                            <div>
                                                <InputLabel for="postal_zip_code" value="Postal Code *" class="text-white/80 text-sm" />
                                                <TextInput id="postal_zip_code" type="text"
                                                    class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="form.postal_zip_code" required placeholder="4107" />
                                                <InputError class="mt-1 text-red-400 text-xs" :message="form.errors.postal_zip_code" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Job Details - READ ONLY (shows posting title) -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Job Details
                                    </h3>
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <InputLabel for="applying_for" value="Applying For *" class="text-white/80 text-sm" />
                                            <div class="mt-1 block w-full py-2 px-3 bg-white/5 border border-white/20 rounded-lg text-sm text-white/70 cursor-not-allowed flex items-center gap-2">
                                                <Briefcase class="h-4 w-4 text-blue-300" />
                                                <span>{{ form.applying_for || 'Not specified' }}</span>
                                            </div>
                                            <p class="text-xs text-blue-400/70 mt-1 flex items-center gap-1">
                                                <Info class="h-3 w-3" />
                                                <span>Position auto-filled from job posting</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Notice Period -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Notice Period
                                    </h3>
                                    <div>
                                        <select id="notice_period" v-model="form.notice_period" required
                                            class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                            <option value="Immediate" class="bg-slate-800">Immediate</option>
                                            <option value="15_Days" class="bg-slate-800">15 Days</option>
                                            <option value="30_Days" class="bg-slate-800">30 Days</option>
                                            <option value="60_Days" class="bg-slate-800">60 Days</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Personal Details -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Personal Details
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <InputLabel for="date_of_birth" value="Date of Birth" class="text-white/80 text-sm" />
                                            <TextInput id="date_of_birth" type="date"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.date_of_birth" />
                                        </div>
                                        <div>
                                            <InputLabel for="place_of_birth" value="Place of Birth" class="text-white/80 text-sm" />
                                            <TextInput id="place_of_birth" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.place_of_birth" placeholder="City, Province" />
                                        </div>
                                        <div>
                                            <InputLabel for="citizenship" value="Citizenship" class="text-white/80 text-sm" />
                                            <TextInput id="citizenship" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.citizenship" placeholder="Filipino" />
                                        </div>
                                        <div>
                                            <InputLabel for="civil_status" value="Civil Status" class="text-white/80 text-sm" />
                                            <select id="civil_status" v-model="form.civil_status"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                                <option value="" class="bg-slate-800">Select</option>
                                                <option value="Single" class="bg-slate-800">Single</option>
                                                <option value="Married" class="bg-slate-800">Married</option>
                                                <option value="Divorced" class="bg-slate-800">Divorced</option>
                                                <option value="Widowed" class="bg-slate-800">Widowed</option>
                                            </select>
                                        </div>
                                        <div>
                                            <InputLabel for="sex" value="Sex" class="text-white/80 text-sm" />
                                            <select id="sex" v-model="form.sex"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                                <option value="" class="bg-slate-800">Select</option>
                                                <option value="Male" class="bg-slate-800">Male</option>
                                                <option value="Female" class="bg-slate-800">Female</option>
                                            </select>
                                        </div>
                                        <div>
                                            <InputLabel for="religion" value="Religion" class="text-white/80 text-sm" />
                                            <TextInput id="religion" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.religion" placeholder="Roman Catholic" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ============================================ -->
                            <!-- PAGE 2: Family, Education & Government IDs -->
                            <!-- ============================================ -->
                            <div v-show="currentPage === 2">
                                <!-- Government IDs -->
                                <div>
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Government IDs
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div>
                                            <InputLabel for="sss_number" value="SSS Number" class="text-white/80 text-sm" />
                                            <TextInput id="sss_number" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.sss_number" placeholder="XX-XXXXXXX-X" />
                                        </div>
                                        <div>
                                            <InputLabel for="philhealth_number" value="PhilHealth" class="text-white/80 text-sm" />
                                            <TextInput id="philhealth_number" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.philhealth_number" placeholder="XX-XXXXXXXXX-X" />
                                        </div>
                                        <div>
                                            <InputLabel for="pagibig_number" value="Pag-IBIG" class="text-white/80 text-sm" />
                                            <TextInput id="pagibig_number" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.pagibig_number" placeholder="XXXX-XXXX-XXXX" />
                                        </div>
                                    </div>
                                </div>

                                <!-- ID Uploads -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        ID Uploads
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        <div v-for="type in ['sss', 'philhealth', 'pagibig']" :key="type" class="space-y-1">
                                            <p class="text-xs font-medium text-white/60 uppercase">{{ type.toUpperCase() }} ID</p>
                                            <div :class="form[type + '_file'] ? 'border-emerald-400/50 bg-emerald-500/10' : 'border-white/20 bg-white/5 hover:border-blue-400/50'"
                                                class="relative h-20 rounded-lg border-2 border-dashed flex flex-col items-center justify-center transition-all group overflow-hidden">
                                                <template v-if="!form[type + '_file']">
                                                    <Upload class="h-4 w-4 text-white/40 group-hover:text-blue-300 transition-colors mb-1" />
                                                    <p class="text-[10px] text-white/50">Upload</p>
                                                    <input type="file" @change="(e) => handleFileUpload(e, type)"
                                                        class="absolute inset-0 opacity-0 cursor-pointer"
                                                        accept=".jpg,.jpeg,.png,.pdf">
                                                </template>
                                                <template v-else>
                                                    <div class="flex flex-col items-center text-center">
                                                        <FileCheck class="h-4 w-4 text-emerald-400 mb-1" />
                                                        <p class="text-[10px] text-white/70 truncate w-20">{{ form[type + '_file'].name }}</p>
                                                        <button @click="removeFile(type)" type="button"
                                                            class="mt-1 p-1 bg-red-500/20 text-red-400 rounded hover:bg-red-500/30">
                                                            <Trash2 class="h-3 w-3" />
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Family Information -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Family Information
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <InputLabel for="spouse_name" value="Spouse Name" class="text-white/80 text-sm" />
                                            <TextInput id="spouse_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.spouse_name" placeholder="Full name" />
                                        </div>
                                        <div>
                                            <InputLabel for="spouse_occupation" value="Spouse Occupation" class="text-white/80 text-sm" />
                                            <TextInput id="spouse_occupation" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.spouse_occupation" placeholder="Occupation" />
                                        </div>
                                        <div class="md:col-span-2">
                                            <InputLabel for="spouse_address" value="Spouse Address" class="text-white/80 text-sm" />
                                            <TextInput id="spouse_address" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.spouse_address" placeholder="Complete address" />
                                        </div>
                                    </div>

                                    <!-- Children -->
                                    <div class="mt-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="text-sm font-medium text-white/70">Children</h4>
                                            <button type="button" @click="addChild"
                                                class="inline-flex items-center gap-1 px-3 py-1 text-sm bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition-colors">
                                                <Plus class="h-3 w-3" /> Add Child
                                            </button>
                                        </div>
                                        <div v-for="(child, idx) in children" :key="idx"
                                            class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-white/5 rounded-lg relative mb-2">
                                            <button type="button" @click="removeChild(idx)"
                                                class="absolute top-1 right-1 p-1 text-red-400 hover:text-red-500">
                                                <X class="h-3 w-3" />
                                            </button>
                                            <div>
                                                <InputLabel :for="`child_name_${idx}`" value="Name" class="text-white/60 text-xs" />
                                                <TextInput :id="`child_name_${idx}`" type="text"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="child.name" placeholder="Full name" />
                                            </div>
                                            <div>
                                                <InputLabel :for="`child_dob_${idx}`" value="Date of Birth" class="text-white/60 text-xs" />
                                                <TextInput :id="`child_dob_${idx}`" type="date"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="child.dob" />
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Parents -->
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                        <div>
                                            <InputLabel for="mother_name" value="Mother's Name" class="text-white/80 text-sm" />
                                            <TextInput id="mother_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.mother_name" placeholder="Full name" />
                                        </div>
                                        <div>
                                            <InputLabel for="mother_address" value="Mother's Address" class="text-white/80 text-sm" />
                                            <TextInput id="mother_address" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.mother_address" placeholder="Address" />
                                        </div>
                                        <div>
                                            <InputLabel for="father_name" value="Father's Name" class="text-white/80 text-sm" />
                                            <TextInput id="father_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.father_name" placeholder="Full name" />
                                        </div>
                                        <div>
                                            <InputLabel for="father_address" value="Father's Address" class="text-white/80 text-sm" />
                                            <TextInput id="father_address" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.father_address" placeholder="Address" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Emergency Contact -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Emergency Contact
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <InputLabel for="emergency_name" value="Name" class="text-white/80 text-sm" />
                                            <TextInput id="emergency_name" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.emergency_name" placeholder="Full name" />
                                        </div>
                                        <div>
                                            <InputLabel for="emergency_relationship" value="Relationship" class="text-white/80 text-sm" />
                                            <TextInput id="emergency_relationship" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.emergency_relationship" placeholder="Spouse, Parent" />
                                        </div>
                                        <div>
                                            <InputLabel for="emergency_phone" value="Phone" class="text-white/80 text-sm" />
                                            <TextInput id="emergency_phone" type="tel"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.emergency_phone" placeholder="09123456789" />
                                        </div>
                                        <div class="md:col-span-2">
                                            <InputLabel for="emergency_address" value="Address" class="text-white/80 text-sm" />
                                            <TextInput id="emergency_address" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.emergency_address" placeholder="Complete address" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Education -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Education
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <InputLabel for="elementary_school" value="Elementary" class="text-white/80 text-sm" />
                                            <TextInput id="elementary_school" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.elementary_school" placeholder="School name" />
                                        </div>
                                        <div>
                                            <InputLabel for="elementary_year" value="Year" class="text-white/80 text-sm" />
                                            <TextInput id="elementary_year" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.elementary_year" placeholder="YYYY" />
                                        </div>
                                        <div>
                                            <InputLabel for="high_school" value="High School" class="text-white/80 text-sm" />
                                            <TextInput id="high_school" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.high_school" placeholder="School name" />
                                        </div>
                                        <div>
                                            <InputLabel for="high_year" value="Year" class="text-white/80 text-sm" />
                                            <TextInput id="high_year" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.high_year" placeholder="YYYY" />
                                        </div>
                                        <div>
                                            <InputLabel for="college" value="College" class="text-white/80 text-sm" />
                                            <TextInput id="college" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.college" placeholder="Course & School" />
                                        </div>
                                        <div>
                                            <InputLabel for="college_year" value="Year" class="text-white/80 text-sm" />
                                            <TextInput id="college_year" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.college_year" placeholder="YYYY" />
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <InputLabel for="special_skills" value="Special Skills" class="text-white/80 text-sm" />
                                        <TextInput id="special_skills" type="text"
                                            class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            v-model="form.special_skills" placeholder="e.g., Microsoft Office, Sewing" />
                                    </div>
                                </div>

                                <!-- Languages -->
                                <div class="mt-6">
                                    <InputLabel for="languages" value="Languages Spoken" class="text-white/80 text-sm" />
                                    <TextInput id="languages" type="text"
                                        class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        v-model="form.languages" placeholder="Tagalog, English, etc." />
                                </div>
                            </div>

                            <!-- ============================================ -->
                            <!-- PAGE 3: Employment & Additional Information -->
                            <!-- ============================================ -->
                            <div v-show="currentPage === 3">
                                <!-- Employment History -->
                                <div>
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Employment History
                                    </h3>
                                    <div class="flex items-center gap-2 mb-4">
                                        <input type="checkbox" id="has_employment_record" v-model="showEmploymentSection"
                                            class="rounded border-white/30 bg-white/5 text-blue-600 focus:ring-blue-500" />
                                        <label for="has_employment_record" class="text-sm text-white/70">I have previous employment record(s)</label>
                                    </div>
                                    <div v-if="showEmploymentSection">
                                        <div class="flex justify-between items-center mb-2">
                                            <h4 class="text-sm font-medium text-white/70">Employment Records</h4>
                                            <button type="button" @click="addEmployment"
                                                class="inline-flex items-center gap-1 px-3 py-1 text-sm bg-blue-500/20 text-blue-300 rounded-lg hover:bg-blue-500/30 transition-colors">
                                                <Plus class="h-3 w-3" /> Add Record
                                            </button>
                                        </div>
                                        <div v-for="(rec, idx) in employmentRecords" :key="idx"
                                            class="grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-white/5 rounded-lg relative mb-2">
                                            <button type="button" @click="removeEmployment(idx)"
                                                class="absolute top-1 right-1 p-1 text-red-400 hover:text-red-500">
                                                <X class="h-3 w-3" />
                                            </button>
                                            <div>
                                                <InputLabel :for="`emp_company_${idx}`" value="Company" class="text-white/60 text-xs" />
                                                <TextInput :id="`emp_company_${idx}`" type="text"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="rec.company" placeholder="Company name" />
                                            </div>
                                            <div>
                                                <InputLabel :for="`emp_years_${idx}`" value="Years" class="text-white/60 text-xs" />
                                                <TextInput :id="`emp_years_${idx}`" type="text"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="rec.years" placeholder="e.g., 2 years" />
                                            </div>
                                            <div>
                                                <InputLabel :for="`emp_salary_${idx}`" value="Salary" class="text-white/60 text-xs" />
                                                <TextInput :id="`emp_salary_${idx}`" type="text"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="rec.salary" placeholder="Monthly" />
                                            </div>
                                            <div>
                                                <InputLabel :for="`emp_position_${idx}`" value="Position" class="text-white/60 text-xs" />
                                                <TextInput :id="`emp_position_${idx}`" type="text"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="rec.position" placeholder="Job title" />
                                            </div>
                                            <div class="md:col-span-2">
                                                <InputLabel :for="`emp_reason_${idx}`" value="Reason for Leaving" class="text-white/60 text-xs" />
                                                <TextInput :id="`emp_reason_${idx}`" type="text"
                                                    class="mt-0.5 block w-full py-1.5 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                    v-model="rec.reason" placeholder="Reason" />
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Additional Questions -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Additional Information
                                    </h3>
                                    <div class="grid grid-cols-1 gap-4">
                                        <div>
                                            <InputLabel for="machine_operation" value="Machines you can operate" class="text-white/80 text-sm" />
                                            <TextInput id="machine_operation" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.machine_operation" placeholder="e.g., Sewing machine, Forklift" />
                                        </div>
                                        <div>
                                            <InputLabel for="referred_by" value="Who referred you?" class="text-white/80 text-sm" />
                                            <TextInput id="referred_by" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.referred_by" placeholder="Name" />
                                        </div>
                                        <div>
                                            <InputLabel for="referred_by_address" value="Referrer's Address" class="text-white/80 text-sm" />
                                            <TextInput id="referred_by_address" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.referred_by_address" placeholder="Address" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Previous Employment with Monti -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Previous Employment with Monti Textile?
                                    </h3>
                                    <div>
                                        <select id="previous_employment_company" v-model="form.previous_employment_company"
                                            class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none">
                                            <option value="" class="bg-slate-800">Have you ever been employed in this company?</option>
                                            <option value="yes" class="bg-slate-800">Yes</option>
                                            <option value="no" class="bg-slate-800">No</option>
                                        </select>
                                    </div>
                                    <div v-if="form.previous_employment_company === 'yes'" class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                                        <div>
                                            <InputLabel for="previous_employment_when" value="When?" class="text-white/80 text-sm" />
                                            <TextInput id="previous_employment_when" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.previous_employment_when" placeholder="e.g., 2020-2021" />
                                        </div>
                                        <div>
                                            <InputLabel for="previous_employment_position" value="Position" class="text-white/80 text-sm" />
                                            <TextInput id="previous_employment_position" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.previous_employment_position" placeholder="Position held" />
                                        </div>
                                        <div>
                                            <InputLabel for="previous_employment_department" value="Department" class="text-white/80 text-sm" />
                                            <TextInput id="previous_employment_department" type="text"
                                                class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                v-model="form.previous_employment_department" placeholder="Department" />
                                        </div>
                                    </div>
                                </div>

                                <!-- Related Employees -->
                                <div class="mt-6">
                                    <h3 class="text-sm font-semibold text-white/90 border-b border-white/10 pb-2 mb-4">
                                        Related Employees
                                    </h3>
                                    <p class="text-xs text-white/60 mb-2">Are you at present or in the past related (by consanguinity or affinity) with any employee/worker of Monti Textile?</p>
                                    <InputLabel for="related_employees" value="Name — Relationship" class="text-white/80 text-sm" />
                                    <TextInput id="related_employees" type="text"
                                        class="mt-1 block w-full py-2 px-3 bg-white/10 border border-white/20 text-white placeholder:text-white/40 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        v-model="form.related_employees" placeholder="e.g., Juan Dela Cruz - Cousin" />
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-white/10 mt-6">
                                <div class="flex items-center gap-2 text-xs text-white/50">
                                    <ShieldCheck class="h-4 w-4 text-blue-400" />
                                    <span>Secure & Encrypted</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <!-- Previous Button -->
                                    <button v-if="currentPage > 1" type="button"
                                        @click="prevPage"
                                        class="flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg transition-colors text-sm font-medium backdrop-blur-sm">
                                        <ChevronLeft class="h-4 w-4" />
                                        Previous
                                    </button>
                                    
                                    <!-- Next Button -->
                                    <button v-if="currentPage < totalPages" type="button"
                                        @click="nextPage"
                                        class="flex items-center gap-2 px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors text-sm font-medium">
                                        Next
                                        <ChevronRight class="h-4 w-4" />
                                    </button>
                                    
                                    <!-- Submit Button -->
                                    <PrimaryButton v-if="currentPage === totalPages"
                                        class="px-8 py-2.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow-lg shadow-blue-500/30 transition-colors text-sm"
                                        :class="{ 'opacity-60 cursor-not-allowed': form.processing }" :disabled="form.processing">
                                        <span v-if="form.processing">Processing...</span>
                                        <span v-else class="flex items-center gap-2">
                                            <Save class="h-4 w-4" /> Submit Application
                                        </span>
                                    </PrimaryButton>
                                </div>
                            </div>
                            <div class="text-center pt-4 border-t border-white/10">
                                <Link href="/" class="text-sm text-white/50 hover:text-white/80 transition-colors">
                                    &larr; Return to Home
                                </Link>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px rgba(255, 255, 255, 0.1) inset !important;
    -webkit-text-fill-color: white !important;
}

input, select, textarea {
    @apply transition-all duration-200;
}

select option {
    color: white;
    background-color: #1e293b;
}

.overflow-y-auto {
    overflow-y: auto !important;
}

.fixed {
    position: fixed !important;
}

::-webkit-scrollbar {
    width: 8px;
}
::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 4px;
}
::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.4);
    border-radius: 4px;
}
::-webkit-scrollbar-thumb:hover {
    background: rgba(59, 130, 246, 0.6);
}

input[type="text"],
input[type="email"],
input[type="tel"],
input[type="number"],
input[type="date"],
select {
    background: rgba(255, 255, 255, 0.08) !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
    color: white !important;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus,
input[type="number"]:focus,
input[type="date"]:focus,
select:focus {
    background: rgba(255, 255, 255, 0.15) !important;
    border-color: rgba(59, 130, 246, 0.5) !important;
}

input::placeholder {
    color: rgba(255, 255, 255, 0.3) !important;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
    cursor: pointer;
}

input[type="checkbox"] {
    accent-color: #3b82f6;
}
</style>