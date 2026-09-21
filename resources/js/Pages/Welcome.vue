<!-- resources/js/Pages/Welcome.vue -->
<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { BarChart3, Banknote, Briefcase, Building2, Calendar, ClipboardList, Clock, Cloud, Eye, FileText, Flame, Gem, Globe, GraduationCap, Handshake, Home, Hourglass, Lightbulb, LockKeyhole, Mail, MapPin, MessageSquare, Microscope, Monitor, Phone, RefreshCw, Smartphone, Sprout, Star, Target, Trophy } from 'lucide-vue-next';

const page = usePage();

// ✅ FIX: Check if user is authenticated (applicant or user) with proper type casting
const isAuthenticated = computed(() => {
    const auth = page.props.auth as any;
    return !!(auth?.user || auth?.applicant);
});

const props = defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
    laravelVersion: string;
    phpVersion: string;
    careerJobs?: Array<{
        id: number;
        posting_id: string;
        title: string;
        position_name: string;
        position_code: string;
        department: string;
        work_location: string;
        work_mode: string;
        work_schedule: string;
        salary_visibility: string;
        salary_min: number | null;
        salary_max: number | null;
        salary_range: string;
        closing_date: string | null;
        closing_date_raw: string | null;
        published_date: string | null;
        published_date_raw: string | null;
        posted: string;
        posted_timestamp: number | null;
        created_at: string | null;
        job_description: string;
        responsibilities: string | null;
        qualifications: string | null;
        required_skills: string | null;
        employment_type: string;
        reports_to: string | null;
        management_level: string | null;
        vacancies: number;
        filled_vacancies: number;
        available_vacancies: number;
        status: string;
        hiring_priority: string;
        is_urgent: boolean;
    }>;
}>();

const hasRoute = (routeName: string): boolean => {
    try {
        return typeof route === 'function' && route().has(routeName);
    } catch (e) {
        return false;
    }
};

const getSafeRoute = (routeName: string, fallbackPath: string): string => {
    return hasRoute(routeName) ? route(routeName) : fallbackPath;
};

const activePage = ref('home');
const searchQuery = ref('');
const filterType = ref('');
const selectedJob = ref<any>(null);
const showJobDetail = ref(false);

const jobs = ref(props.careerJobs || []);
const currentTime = ref(new Date());

let timeInterval: number | null = null;

onMounted(() => {
    if (props.careerJobs) {
        jobs.value = props.careerJobs;
    }
    
    timeInterval = window.setInterval(() => {
        currentTime.value = new Date();
    }, 60000);
});

onUnmounted(() => {
    if (timeInterval) {
        clearInterval(timeInterval);
    }
});

watch(() => props.careerJobs, (newVal) => {
    if (newVal) {
        jobs.value = newVal;
    }
}, { deep: true });

const employmentTypes = computed(() => {
    const types = new Set<string>();
    jobs.value.forEach(job => {
        if (job.employment_type) {
            types.add(job.employment_type);
        }
    });
    return Array.from(types);
});

const getRelativeTime = (dateString: string | null): string => {
    if (!dateString) return 'Recently';
    
    try {
        const date = new Date(dateString);
        const now = new Date();
        const diffMs = now.getTime() - date.getTime();
        
        if (diffMs < 0) return 'Just now';
        
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMs / 3600000);
        const diffDays = Math.floor(diffMs / 86400000);
        const diffMonths = Math.floor(diffDays / 30);
        const diffYears = Math.floor(diffDays / 365);
        
        if (diffMins < 1) return 'Just now';
        if (diffMins < 60) return diffMins + 'm ago';
        if (diffHours < 24) return diffHours + 'h ago';
        if (diffDays < 7) return diffDays + 'd ago';
        if (diffDays < 30) return Math.floor(diffDays / 7) + 'w ago';
        if (diffMonths < 12) return diffMonths + 'mo ago';
        return diffYears + 'y ago';
    } catch (e) {
        return 'Recently';
    }
};

const getPostedDisplay = (job: any): string => {
    if (job.published_date_raw) {
        return getRelativeTime(job.published_date_raw);
    }
    if (job.created_at) {
        return getRelativeTime(job.created_at);
    }
    return job.posted || 'Recently';
};

const filteredJobs = computed(() => {
    let result = jobs.value;
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(job =>
            job.title.toLowerCase().includes(query) ||
            job.department.toLowerCase().includes(query) ||
            job.position_name.toLowerCase().includes(query) ||
            (job.required_skills && job.required_skills.toLowerCase().includes(query)) ||
            (job.job_description && job.job_description.toLowerCase().includes(query)) ||
            (job.employment_type && job.employment_type.toLowerCase().includes(query))
        );
    }
    if (filterType.value) {
        result = result.filter(job => job.employment_type === filterType.value);
    }
    return result;
});

const viewJobDetail = (job: any) => {
    selectedJob.value = job;
    showJobDetail.value = true;
    document.body.style.overflow = 'hidden';
};

const applyForJob = (job: any) => {
    if (!isAuthenticated.value) {
        router.visit('/applicant/register', {
            data: {
                job_id: job.id,
                job_title: job.title,
                from: 'apply'
            }
        });
        return;
    }
    
    const postingTitle = encodeURIComponent(job.title);
    router.visit('/apply?posting=' + postingTitle + '&job_id=' + job.id);
};

const closeJobDetail = () => {
    showJobDetail.value = false;
    selectedJob.value = null;
    document.body.style.overflow = '';
};

const switchPage = (page: string) => {
    activePage.value = page;
    window.scrollTo({ top: 0, behavior: 'smooth' });
    if (page === 'careers') {
        showJobDetail.value = false;
        selectedJob.value = null;
    }
};

const formatSalary = (min: number | null, max: number | null, visibility: string): string => {
    if (visibility === 'Hide') return 'Confidential';
    if (visibility === 'Show on Application') return 'Disclosed upon application';
    if (min && max) return `₱${Number(min).toLocaleString()} - ₱${Number(max).toLocaleString()}`;
    if (min) return `From ₱${Number(min).toLocaleString()}`;
    if (max) return `Up to ₱${Number(max).toLocaleString()}`;
    return 'Negotiable';
};

const getEmploymentTypeBadge = (type: string): string => {
    const map: Record<string, string> = {
        'Full-time': 'bg-emerald-500/20 text-emerald-400 border-emerald-400/30',
        'Part-time': 'bg-blue-500/20 text-blue-400 border-blue-400/30',
        'Contract': 'bg-amber-500/20 text-amber-400 border-amber-400/30',
        'Temporary': 'bg-purple-500/20 text-purple-400 border-purple-400/30',
        'Internship': 'bg-rose-500/20 text-rose-400 border-rose-400/30',
        'Freelance': 'bg-indigo-500/20 text-indigo-400 border-indigo-400/30',
    };
    return map[type] || 'bg-slate-500/20 text-slate-400 border-slate-400/30';
};

const getEmploymentTypeIcon = (type: string): any => {
    const map: Record<string, any> = {
        'Full-time': Briefcase,
        'Part-time': Clock,
        'Contract': FileText,
        'Temporary': Calendar,
        'Internship': GraduationCap,
        'Freelance': Monitor,
    };
    return map[type] || ClipboardList;
};

const getWorkModeIcon = (mode: string): any => {
    const map: Record<string, any> = {
        'On-site': Building2,
        'Remote': Home,
        'Hybrid': RefreshCw,
    };
    return map[mode] || MapPin;
};

const services = [
    {
        icon: Monitor,
        title: 'Software Development',
        description: 'Custom enterprise software solutions tailored to your business needs.',
        features: ['ERP Systems', 'Manufacturing Software', 'Custom Applications']
    },
    {
        icon: Globe,
        title: 'Web Development',
        description: 'Modern, responsive web applications with cutting-edge technology stacks.',
        features: ['React/Vue.js', 'Laravel/PHP', 'Responsive Design']
    },
    {
        icon: Smartphone,
        title: 'Mobile Apps',
        description: 'Native and cross-platform mobile applications for iOS and Android.',
        features: ['React Native', 'Flutter', 'iOS/Android']
    },
    {
        icon: Cloud,
        title: 'Cloud Solutions',
        description: 'Scalable cloud infrastructure and migration services.',
        features: ['AWS/Azure/GCP', 'Cloud Migration', 'DevOps']
    },
    {
        icon: BarChart3,
        title: 'IT Consulting',
        description: 'Strategic technology consulting to drive digital transformation.',
        features: ['Strategy', 'Digital Transformation', 'IT Advisory']
    }
];

const leadership = [
    {
        name: 'Maria Santos',
        role: 'CEO & Founder',
        bio: '20+ years in textile manufacturing and technology.',
        avatar: 'MS'
    },
    {
        name: 'John Reyes',
        role: 'CTO',
        bio: 'Expert in enterprise software architecture.',
        avatar: 'JR'
    },
    {
        name: 'Anna Tan',
        role: 'Head of Operations',
        bio: 'Manufacturing excellence and supply chain expert.',
        avatar: 'AT'
    }
];

const coreValues = [
    { title: 'Innovation', icon: Lightbulb, description: 'Pushing boundaries in textile manufacturing technology.' },
    { title: 'Quality', icon: Star, description: 'Uncompromising commitment to excellence.' },
    { title: 'Integrity', icon: Handshake, description: 'Honest and transparent partnerships.' },
    { title: 'Sustainability', icon: Sprout, description: 'Eco-friendly manufacturing practices.' }
];
</script>

<template>
    <Head title="Monti ERP | Industrial Textile Management" />

    <div class="relative min-h-screen w-full flex flex-col font-sans overflow-y-auto"
        style="background-image: url('/images/landingTheme.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed; background-color: #2a2a3e;">

        <div class="absolute inset-0 bg-black/30 backdrop-blur-[1px]"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/10 pointer-events-none"></div>

        <!-- HEADER -->
        <header class="w-full border-b border-white/10 shrink-0 sticky top-0 bg-black/20 backdrop-blur-md z-20">
            <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4 py-3">
                <!-- Left side: Logo -->
                <div class="flex items-center gap-3 group cursor-pointer" @click="switchPage('home')">
                    <div class="p-1.5 bg-white/10 backdrop-blur-md rounded-lg border border-white/20 shadow-lg group-hover:scale-105 transition-transform duration-300">
                        <img src="/images/applogo.png" alt="Logo" class="h-7 w-7 sm:h-8 sm:w-8 object-contain" />
                    </div>
                    <div class="flex flex-col">
                        <span class="text-base sm:text-lg font-black tracking-tight leading-none text-white uppercase drop-shadow-md">
                            MONTI<span class="text-blue-400">TEXTILE</span>
                        </span>
                        <span class="text-[7px] sm:text-[8px] font-bold uppercase tracking-[0.2em] text-slate-300 mt-0.5">
                            Manufacturing ERP
                        </span>
                    </div>
                </div>

                <!-- Right side: Navigation + Applicant Login/Register -->
                <nav class="flex flex-wrap items-center gap-1.5 sm:gap-3">
                    <button @click="switchPage('home')" class="text-[9px] sm:text-xs font-semibold px-2 py-1 rounded-lg transition-all" :class="activePage === 'home' ? 'text-white bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'">
                        Home
                    </button>
                    <button @click="switchPage('about')" class="text-[9px] sm:text-xs font-semibold px-2 py-1 rounded-lg transition-all" :class="activePage === 'about' ? 'text-white bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'">
                        About
                    </button>
                    <button @click="switchPage('services')" class="text-[9px] sm:text-xs font-semibold px-2 py-1 rounded-lg transition-all" :class="activePage === 'services' ? 'text-white bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'">
                        Services
                    </button>
                    <button @click="switchPage('careers')" class="text-[9px] sm:text-xs font-semibold px-2 py-1 rounded-lg transition-all" :class="activePage === 'careers' ? 'text-white bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'">
                        Careers
                    </button>
                    <button @click="switchPage('contact')" class="text-[9px] sm:text-xs font-semibold px-2 py-1 rounded-lg transition-all" :class="activePage === 'contact' ? 'text-white bg-white/10' : 'text-slate-300 hover:text-white hover:bg-white/5'">
                        Contact
                    </button>

                    <span class="w-px h-5 bg-white/20 hidden sm:block"></span>
                    
                    <!-- ✅ APPLICANT LOGIN & REGISTER BUTTONS (Next to Contact) -->
                    <Link :href="getSafeRoute('applicant.login', '/applicant/login')"
                        class="text-[9px] sm:text-xs font-bold bg-blue-600 hover:bg-blue-500 text-white px-3 py-1.5 rounded-lg transition-all shadow-lg shadow-blue-600/30 active:scale-95">
                        Applicant Login
                    </Link>
                    <Link :href="getSafeRoute('applicant.register', '/applicant/register')"
                        class="text-[9px] sm:text-xs font-bold bg-white/10 hover:bg-white/20 text-white px-3 py-1.5 rounded-lg transition-all border border-white/20 backdrop-blur-sm active:scale-95">
                        Register
                    </Link>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col min-h-screen">

            <!-- HOME PAGE -->
            <div v-if="activePage === 'home'" class="flex-1 flex flex-col py-4">
                <section class="text-center max-w-3xl mx-auto mb-8 shrink-0">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/15 backdrop-blur-md border border-blue-400/20 text-blue-300 text-[8px] sm:text-[9px] font-bold uppercase tracking-widest mb-4 shadow-lg">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-blue-400"></span>
                        </span>
                        Enterprise Resource Planning
                    </div>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-black tracking-tight text-white leading-[1.1] mb-3 drop-shadow-2xl">
                        Let's <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">Weave</span><br />
                        The Future.
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 max-w-2xl mx-auto leading-relaxed drop-shadow-md">
                        Precision management for Monti Textile's manufacturing lifecycle. From raw weaving to global
                        distribution, keep every thread accounted for.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3 mt-5">
                        <button @click="switchPage('about')" class="px-5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-bold transition-all shadow-lg shadow-blue-600/30 active:scale-95">
                            Learn More
                        </button>
                        <button @click="switchPage('contact')" class="px-5 py-2 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-lg text-xs font-bold hover:bg-white/20 transition-all">
                            Contact Us
                        </button>
                    </div>
                </section>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 max-w-3xl mx-auto w-full mb-8 shrink-0">
                    <div class="text-center border border-white/15 rounded-xl p-3.5 bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 hover:border-blue-400/30">
                        <div class="text-xl font-bold text-white">10K+</div>
                        <div class="text-[8px] text-slate-400 uppercase tracking-wider mt-0.5">Products</div>
                    </div>
                    <div class="text-center border border-white/15 rounded-xl p-3.5 bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 hover:border-blue-400/30">
                        <div class="text-xl font-bold text-white">500+</div>
                        <div class="text-[8px] text-slate-400 uppercase tracking-wider mt-0.5">Partners</div>
                    </div>
                    <div class="text-center border border-white/15 rounded-xl p-3.5 bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 hover:border-blue-400/30">
                        <div class="text-xl font-bold text-white">98%</div>
                        <div class="text-[8px] text-slate-400 uppercase tracking-wider mt-0.5">Satisfaction</div>
                    </div>
                    <div class="text-center border border-white/15 rounded-xl p-3.5 bg-white/5 backdrop-blur-sm hover:bg-white/10 transition-all duration-300 hover:border-blue-400/30">
                        <div class="text-xl font-bold text-white">25+</div>
                        <div class="text-[8px] text-slate-400 uppercase tracking-wider mt-0.5">Years</div>
                    </div>
                </div>

                <section class="max-w-4xl mx-auto w-full mb-10 shrink-0">
                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 md:p-8">
                        <div class="grid md:grid-cols-2 gap-8 items-center">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">About Monti Textile</span>
                                <h2 class="text-2xl font-bold text-white mt-2 mb-3">Leading the Textile Industry</h2>
                                <p class="text-sm text-slate-300 leading-relaxed">
                                    Monti Textile is a premier manufacturer of high-quality textile products, serving
                                    global markets with innovative solutions.
                                </p>
                                <ul class="mt-4 space-y-2">
                                    <li class="flex items-center text-sm text-slate-300">
                                        <svg class="w-4 h-4 text-blue-400 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        ISO 9001:2015 Certified
                                    </li>
                                    <li class="flex items-center text-sm text-slate-300">
                                        <svg class="w-4 h-4 text-blue-400 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Sustainable Manufacturing Practices
                                    </li>
                                    <li class="flex items-center text-sm text-slate-300">
                                        <svg class="w-4 h-4 text-blue-400 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Global Distribution Network
                                    </li>
                                </ul>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="bg-white/5 border border-white/10 rounded-xl p-4 text-center">
                                    <div class="text-2xl font-bold text-blue-400">100+</div>
                                    <div class="text-[10px] text-slate-400 uppercase tracking-wider mt-1">Employees</div>
                                </div>
                                <div class="bg-white/5 border border-white/10 rounded-xl p-4 text-center">
                                    <div class="text-2xl font-bold text-blue-400">50+</div>
                                    <div class="text-[10px] text-slate-400 uppercase tracking-wider mt-1">Countries</div>
                                </div>
                                <div class="bg-white/5 border border-white/10 rounded-xl p-4 text-center">
                                    <div class="text-2xl font-bold text-blue-400">1M+</div>
                                    <div class="text-[10px] text-slate-400 uppercase tracking-wider mt-1">Units Produced</div>
                                </div>
                                <div class="bg-white/5 border border-white/10 rounded-xl p-4 text-center">
                                    <div class="text-2xl font-bold text-blue-400">98%</div>
                                    <div class="text-[10px] text-slate-400 uppercase tracking-wider mt-1">Client Retention</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="max-w-4xl mx-auto w-full mb-10 shrink-0">
                    <div class="text-center mb-6">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Why Choose Us</span>
                        <h2 class="text-2xl font-bold text-white mt-1">Excellence in Every Thread</h2>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center hover:bg-white/10 transition-all hover:border-blue-400/30">
                            <div class="text-3xl mb-3"><Trophy class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Quality First</h4>
                            <p class="text-xs text-slate-400 mt-1">Uncompromising quality standards</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center hover:bg-white/10 transition-all hover:border-blue-400/30">
                            <div class="text-3xl mb-3"><Microscope class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Innovation</h4>
                            <p class="text-xs text-slate-400 mt-1">Cutting-edge technology</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center hover:bg-white/10 transition-all hover:border-blue-400/30">
                            <div class="text-3xl mb-3"><Sprout class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Sustainability</h4>
                            <p class="text-xs text-slate-400 mt-1">Eco-friendly practices</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center hover:bg-white/10 transition-all hover:border-blue-400/30">
                            <div class="text-3xl mb-3"><Handshake class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Partnership</h4>
                            <p class="text-xs text-slate-400 mt-1">Long-term relationships</p>
                        </div>
                    </div>
                </section>

                <section class="max-w-4xl mx-auto w-full mb-10 shrink-0">
                    <div class="text-center mb-6">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Our Services</span>
                        <h2 class="text-2xl font-bold text-white mt-1">What We Offer</h2>
                    </div>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div v-for="service in services.slice(0, 3)" :key="service.title" class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 hover:bg-white/10 transition-all hover:border-blue-400/30">
                            <div class="text-2xl mb-2"><component :is="service.icon" class="w-6 h-6" /></div>
                            <h4 class="text-sm font-bold text-white">{{ service.title }}</h4>
                            <p class="text-xs text-slate-400 mt-1">{{ service.description }}</p>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button @click="switchPage('services')" class="text-xs text-blue-400 hover:text-blue-300 font-semibold transition-colors">
                            View All Services →
                        </button>
                    </div>
                </section>

                <section class="max-w-4xl mx-auto w-full mb-8 shrink-0">
                    <div class="text-center mb-6">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Careers</span>
                        <h2 class="text-2xl font-bold text-white mt-1">Join Our Team</h2>
                    </div>
                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 divide-y divide-white/10">
                        <div v-for="job in jobs.slice(0, 3)" :key="job.id" class="py-4 first:pt-0 last:pb-0 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-bold text-white">{{ job.title }}</h4>
                                <div class="flex flex-wrap gap-3 text-xs text-slate-400 mt-1">
                                    <span>{{ job.department }}</span>
                                    <span>•</span>
                                    <span>{{ job.work_location || 'On-site' }}</span>
                                    <span>•</span>
                                    <span :class="getEmploymentTypeBadge(job.employment_type)" class="px-2 py-0.5 rounded-full border inline-flex items-center gap-1">
                                        <component :is="getEmploymentTypeIcon(job.employment_type)" class="w-3.5 h-3.5" /> {{ job.employment_type }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-[10px] text-slate-400">{{ getPostedDisplay(job) }}</span>
                                <button @click="viewJobDetail(job)" class="text-xs font-semibold text-blue-400 hover:text-blue-300 transition-colors">
                                    View Details →
                                </button>
                            </div>
                        </div>
                        <div v-if="jobs.length === 0" class="py-8 text-center">
                            <p class="text-sm text-slate-400">No active job openings at the moment.</p>
                            <p class="text-xs text-slate-500 mt-1">Please check back later.</p>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <button @click="switchPage('careers')" class="text-xs text-blue-400 hover:text-blue-300 font-semibold transition-colors">
                            View All Openings →
                        </button>
                    </div>
                </section>

                <!-- ============================================ -->
                <!-- ✅ FOOTER WITH EMPLOYEE LOGIN INSIDE           -->
                <!-- ============================================ -->
                <footer class="border-t border-white/10 py-6 mt-4 shrink-0">
                    <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 mb-6">
                        <div>
                            <h5 class="text-sm font-bold text-white mb-3">Monti Textile</h5>
                            <p class="text-xs text-slate-400 leading-relaxed">Precision management for the textile manufacturing lifecycle.</p>
                            <!-- ✅ EMPLOYEE LOGIN LINK - Using route('login') which points to /employee/login -->
                            <div class="mt-3">
                                <Link :href="route('login')"
                                    class="text-[9px] sm:text-xs text-slate-500 hover:text-blue-400 transition-colors inline-flex items-center gap-1">
                                    <LockKeyhole class="w-3.5 h-3.5" /> Employee Login
                                </Link>
                            </div>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white mb-3">Quick Links</h5>
                            <ul class="space-y-1.5 text-xs">
                                <li><button @click="switchPage('about')" class="text-slate-400 hover:text-white transition-colors">About Us</button></li>
                                <li><button @click="switchPage('services')" class="text-slate-400 hover:text-white transition-colors">Services</button></li>
                                <li><button @click="switchPage('careers')" class="text-slate-400 hover:text-white transition-colors">Careers</button></li>
                                <li><button @click="switchPage('contact')" class="text-slate-400 hover:text-white transition-colors">Contact</button></li>
                            </ul>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white mb-3">Services</h5>
                            <ul class="space-y-1.5 text-xs">
                                <li class="text-slate-400">Software Development</li>
                                <li class="text-slate-400">Web Development</li>
                                <li class="text-slate-400">Cloud Solutions</li>
                            </ul>
                        </div>
                        <div>
                            <h5 class="text-sm font-bold text-white mb-3">Contact</h5>
                            <ul class="space-y-1.5 text-xs text-slate-400">
                                <li class="flex items-center gap-1.5"><MapPin class="w-3.5 h-3.5 flex-shrink-0" /> Makati, Philippines</li>
                                <li class="flex items-center gap-1.5"><Phone class="w-3.5 h-3.5 flex-shrink-0" /> +63 2 8888 7777</li>
                                <li class="flex items-center gap-1.5"><Mail class="w-3.5 h-3.5 flex-shrink-0" /> info@montitextile.com</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="border-t border-white/10 pt-4 text-center">
                        <p class="text-[8px] text-slate-500">© 2026 Monti Textile Manufacturing. All rights reserved.</p>
                    </div>
                </footer>
            </div>

            <!-- ABOUT PAGE -->
            <div v-if="activePage === 'about'" class="flex-1 flex flex-col py-4">
                <div class="max-w-4xl mx-auto w-full">
                    <div class="text-center mb-8">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">About Us</span>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2 mb-3">Our Story</h1>
                        <p class="text-sm text-slate-300 max-w-2xl mx-auto">Driving innovation in textile manufacturing since 2000.</p>
                    </div>

                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 md:p-8 mb-6">
                        <h2 class="text-xl font-bold text-white mb-3">Company Story</h2>
                        <p class="text-sm text-slate-300 leading-relaxed mb-4">
                            Founded in 2000, Monti Textile has grown from a small weaving operation to a global leader
                            in textile manufacturing. Our journey is defined by innovation, quality, and a commitment to
                            sustainable practices.
                        </p>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            Today, we serve clients across 50+ countries, producing over 1 million units annually.
                            Our state-of-the-art facilities and dedicated team ensure we deliver excellence in every product.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center">
                            <div class="text-3xl mb-2"><Target class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Mission</h4>
                            <p class="text-xs text-slate-400 mt-1">To deliver innovative textile solutions that exceed expectations.</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center">
                            <div class="text-3xl mb-2"><Eye class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Vision</h4>
                            <p class="text-xs text-slate-400 mt-1">To be the global leader in sustainable textile manufacturing.</p>
                        </div>
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 text-center">
                            <div class="text-3xl mb-2"><Gem class="w-7 h-7 inline-block" /></div>
                            <h4 class="text-sm font-bold text-white">Core Values</h4>
                            <p class="text-xs text-slate-400 mt-1">Innovation, Quality, Integrity, Sustainability.</p>
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 mb-6">
                        <div v-for="value in coreValues" :key="value.title" class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-5 hover:bg-white/10 transition-all">
                            <div class="text-2xl mb-2"><component :is="value.icon" class="w-6 h-6" /></div>
                            <h4 class="text-sm font-bold text-white">{{ value.title }}</h4>
                            <p class="text-xs text-slate-400 mt-1">{{ value.description }}</p>
                        </div>
                    </div>

                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6">
                        <h2 class="text-xl font-bold text-white mb-4">Leadership Team</h2>
                        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <div v-for="leader in leadership" :key="leader.name" class="bg-white/5 border border-white/10 rounded-xl p-4 text-center">
                                <div class="w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-blue-500 to-indigo-500 flex items-center justify-center text-white font-bold text-lg mb-3">
                                    {{ leader.avatar }}
                                </div>
                                <h4 class="text-sm font-bold text-white">{{ leader.name }}</h4>
                                <p class="text-xs text-blue-400">{{ leader.role }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ leader.bio }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <button @click="switchPage('home')" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                            ← Back to Home
                        </button>
                    </div>
                </div>
            </div>

            <!-- SERVICES PAGE -->
            <div v-if="activePage === 'services'" class="flex-1 flex flex-col py-4">
                <div class="max-w-4xl mx-auto w-full">
                    <div class="text-center mb-8">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Our Services</span>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2 mb-3">What We Offer</h1>
                        <p class="text-sm text-slate-300 max-w-2xl mx-auto">Comprehensive solutions for modern textile manufacturing.</p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4 mb-6">
                        <div v-for="service in services" :key="service.title" class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6 hover:bg-white/10 transition-all hover:border-blue-400/30">
                            <div class="text-3xl mb-3"><component :is="service.icon" class="w-6 h-6" /></div>
                            <h4 class="text-base font-bold text-white">{{ service.title }}</h4>
                            <p class="text-sm text-slate-400 mt-2">{{ service.description }}</p>
                            <ul class="mt-3 space-y-1">
                                <li v-for="feature in service.features" :key="feature" class="text-xs text-slate-400 flex items-center gap-2">
                                    <span class="text-blue-400">•</span>
                                    {{ feature }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6">
                        <h2 class="text-xl font-bold text-white mb-3">Why Choose Monti Textile?</h2>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            We combine decades of textile manufacturing experience with cutting-edge technology
                            to deliver solutions that drive efficiency, quality, and sustainability.
                        </p>
                    </div>

                    <div class="text-center mt-8">
                        <button @click="switchPage('home')" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                            ← Back to Home
                        </button>
                    </div>
                </div>
            </div>

            <!-- CAREERS PAGE -->
            <div v-if="activePage === 'careers'" class="flex-1 flex flex-col py-4">
                <div class="max-w-4xl mx-auto w-full">
                    <div class="text-center mb-8">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Careers</span>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2 mb-3">Join Our Team</h1>
                        <p class="text-sm text-slate-300 max-w-2xl mx-auto">Build your career with Monti Textile.</p>
                    </div>

                    <!-- Search & Filter -->
                    <div class="flex flex-wrap gap-3 mb-6">
                        <input v-model="searchQuery" type="text" placeholder="Search jobs..." 
                            class="flex-1 min-w-[200px] px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder:text-slate-500 text-sm focus:outline-none focus:border-blue-400" />
                        <select v-model="filterType" 
                            class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white text-sm focus:outline-none focus:border-blue-400">
                            <option value="">All Types</option>
                            <option v-for="type in employmentTypes" :key="type" :value="type">{{ type }}</option>
                        </select>
                    </div>

                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 divide-y divide-white/10">
                        <div v-for="job in filteredJobs" :key="job.id" class="py-4 first:pt-0 last:pb-0">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-white">{{ job.title }}</h4>
                                    <div class="flex flex-wrap gap-3 text-xs text-slate-400 mt-1">
                                        <span class="inline-flex items-center gap-1"><Building2 class="w-3.5 h-3.5" /> {{ job.department }}</span>
                                        <span class="inline-flex items-center gap-1"><MapPin class="w-3.5 h-3.5" /> {{ job.work_location || 'On-site' }}</span>
                                        <span :class="getEmploymentTypeBadge(job.employment_type)" class="px-2 py-0.5 rounded-full border inline-flex items-center gap-1">
                                            <component :is="getEmploymentTypeIcon(job.employment_type)" class="w-3.5 h-3.5" /> {{ job.employment_type }}
                                        </span>
                                        <span v-if="job.work_mode" class="inline-flex items-center gap-1"><RefreshCw class="w-3.5 h-3.5" /> {{ job.work_mode }}</span>
                                    </div>
                                    <div class="flex flex-wrap gap-3 text-xs text-slate-400 mt-1">
                                        <span class="inline-flex items-center gap-1"><Banknote class="w-3.5 h-3.5" /> {{ formatSalary(job.salary_min, job.salary_max, job.salary_visibility) }}</span>
                                        <span class="inline-flex items-center gap-1"><Calendar class="w-3.5 h-3.5" /> Posted: {{ getPostedDisplay(job) }}</span>
                                        <span v-if="job.closing_date" class="inline-flex items-center gap-1"><Hourglass class="w-3.5 h-3.5" /> Closes: {{ new Date(job.closing_date).toLocaleDateString() }}</span>
                                    </div>
                                </div>
                                <div class="flex flex-col sm:flex-row items-end sm:items-center gap-2">
                                    <span v-if="job.is_urgent" class="text-[10px] font-bold text-red-400 px-2 py-0.5 bg-red-500/20 rounded-full border border-red-400/30">Urgent</span>
                                    <button @click="viewJobDetail(job)" class="text-xs font-semibold text-blue-400 hover:text-blue-300 transition-colors">
                                        View Details →
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div v-if="filteredJobs.length === 0" class="py-8 text-center">
                            <p class="text-sm text-slate-400">No jobs match your search.</p>
                        </div>
                    </div>

                    <div class="text-center mt-8">
                        <button @click="switchPage('home')" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                            ← Back to Home
                        </button>
                    </div>
                </div>
            </div>

            <!-- CONTACT PAGE -->
            <div v-if="activePage === 'contact'" class="flex-1 flex flex-col py-4">
                <div class="max-w-4xl mx-auto w-full">
                    <div class="text-center mb-8">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">Contact</span>
                        <h1 class="text-3xl sm:text-4xl font-bold text-white mt-2 mb-3">Get in Touch</h1>
                        <p class="text-sm text-slate-300 max-w-2xl mx-auto">We'd love to hear from you.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-6 mb-8">
                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="text-2xl"><MapPin class="w-6 h-6 inline-block" /></div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Visit Us</h4>
                                    <p class="text-xs text-slate-400">Makati City, Philippines</p>
                                </div>
                            </div>
                            <p class="text-sm text-slate-300">123 Innovation Drive,<br />Makati, Metro Manila, Philippines</p>
                        </div>

                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="text-2xl"><Phone class="w-6 h-6 inline-block" /></div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Call Us</h4>
                                    <p class="text-xs text-slate-400">Mon-Fri 8AM-6PM</p>
                                </div>
                            </div>
                            <p class="text-sm text-slate-300">+63 2 8888 7777<br />+63 2 8888 7778</p>
                        </div>

                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="text-2xl"><Mail class="w-6 h-6 inline-block" /></div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Email Us</h4>
                                    <p class="text-xs text-slate-400">We respond within 24 hours</p>
                                </div>
                            </div>
                            <p class="text-sm text-slate-300">info@montitextile.com<br />support@montitextile.com</p>
                        </div>

                        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="text-2xl"><MessageSquare class="w-6 h-6 inline-block" /></div>
                                <div>
                                    <h4 class="text-sm font-bold text-white">Social Media</h4>
                                    <p class="text-xs text-slate-400">Follow us</p>
                                </div>
                            </div>
                            <div class="flex gap-3 text-sm text-slate-300">
                                <span>Facebook</span>
                                <span>LinkedIn</span>
                                <span>Instagram</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6">
                        <h2 class="text-xl font-bold text-white mb-3">Send Us a Message</h2>
                        <form class="space-y-4">
                            <div class="grid sm:grid-cols-2 gap-4">
                                <input type="text" placeholder="Your Name" 
                                    class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder:text-slate-500 text-sm focus:outline-none focus:border-blue-400" />
                                <input type="email" placeholder="Your Email" 
                                    class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder:text-slate-500 text-sm focus:outline-none focus:border-blue-400" />
                            </div>
                            <input type="text" placeholder="Subject" 
                                class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder:text-slate-500 text-sm focus:outline-none focus:border-blue-400" />
                            <textarea rows="4" placeholder="Your Message" 
                                class="w-full px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white placeholder:text-slate-500 text-sm focus:outline-none focus:border-blue-400"></textarea>
                            <button type="submit" 
                                class="px-6 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-bold transition-all shadow-lg shadow-blue-600/30 active:scale-95">
                                Send Message
                            </button>
                        </form>
                    </div>

                    <div class="text-center mt-8">
                        <button @click="switchPage('home')" class="text-xs text-blue-400 hover:text-blue-300 transition-colors">
                            ← Back to Home
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Job Detail Modal -->
    <div v-if="showJobDetail && selectedJob" 
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
        @click.self="closeJobDetail">
        <div class="bg-[#1a1a2e] border border-white/20 rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
            <div class="p-6">
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">{{ selectedJob.department }}</span>
                        <h2 class="text-2xl font-bold text-white">{{ selectedJob.title }}</h2>
                    </div>
                    <button @click="closeJobDetail" class="text-slate-400 hover:text-white transition-colors p-1">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-wrap gap-2 mb-4">
                    <span class="px-2 py-0.5 rounded-full border text-xs inline-flex items-center gap-1" :class="getEmploymentTypeBadge(selectedJob.employment_type)">
                        <component :is="getEmploymentTypeIcon(selectedJob.employment_type)" class="w-3.5 h-3.5" /> {{ selectedJob.employment_type }}
                    </span>
                    <span class="px-2 py-0.5 rounded-full border border-white/20 text-xs text-slate-400 inline-flex items-center gap-1">
                        <MapPin class="w-3.5 h-3.5" /> {{ selectedJob.work_location || 'On-site' }}
                    </span>
                    <span v-if="selectedJob.work_mode" class="px-2 py-0.5 rounded-full border border-white/20 text-xs text-slate-400 inline-flex items-center gap-1">
                        <component :is="getWorkModeIcon(selectedJob.work_mode)" class="w-3.5 h-3.5" /> {{ selectedJob.work_mode }}
                    </span>
                    <span v-if="selectedJob.is_urgent" class="px-2 py-0.5 rounded-full border border-red-400/30 text-xs font-bold text-red-400 bg-red-500/20 inline-flex items-center gap-1">
                        <Flame class="w-3.5 h-3.5" /> Urgent
                    </span>
                </div>

                <div class="text-sm text-slate-300 mb-4">
                    <p><strong class="inline-flex items-center gap-1"><Banknote class="w-3.5 h-3.5" /> Salary:</strong> {{ formatSalary(selectedJob.salary_min, selectedJob.salary_max, selectedJob.salary_visibility) }}</p>
                    <p><strong class="inline-flex items-center gap-1"><Calendar class="w-3.5 h-3.5" /> Posted:</strong> {{ getPostedDisplay(selectedJob) }}</p>
                    <p v-if="selectedJob.closing_date"><strong class="inline-flex items-center gap-1"><Hourglass class="w-3.5 h-3.5" /> Closes:</strong> {{ new Date(selectedJob.closing_date).toLocaleDateString() }}</p>
                    <p><strong class="inline-flex items-center gap-1"><ClipboardList class="w-3.5 h-3.5" /> Vacancies:</strong> {{ selectedJob.available_vacancies }} / {{ selectedJob.vacancies }}</p>
                </div>

                <div v-if="selectedJob.job_description" class="mb-4">
                    <h4 class="text-sm font-bold text-white mb-1">Description</h4>
                    <p class="text-sm text-slate-300 whitespace-pre-wrap">{{ selectedJob.job_description }}</p>
                </div>

                <div v-if="selectedJob.responsibilities" class="mb-4">
                    <h4 class="text-sm font-bold text-white mb-1">Responsibilities</h4>
                    <p class="text-sm text-slate-300 whitespace-pre-wrap">{{ selectedJob.responsibilities }}</p>
                </div>

                <div v-if="selectedJob.qualifications" class="mb-4">
                    <h4 class="text-sm font-bold text-white mb-1">Qualifications</h4>
                    <p class="text-sm text-slate-300 whitespace-pre-wrap">{{ selectedJob.qualifications }}</p>
                </div>

                <div v-if="selectedJob.required_skills" class="mb-4">
                    <h4 class="text-sm font-bold text-white mb-1">Required Skills</h4>
                    <p class="text-sm text-slate-300 whitespace-pre-wrap">{{ selectedJob.required_skills }}</p>
                </div>

                <button @click="applyForJob(selectedJob)" 
                    class="w-full py-2.5 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-sm font-bold transition-all shadow-lg shadow-blue-600/30 active:scale-95">
                    Apply Now
                </button>

                <button @click="closeJobDetail" class="w-full mt-2 py-2 text-sm text-slate-400 hover:text-white transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Any custom styles */
</style>