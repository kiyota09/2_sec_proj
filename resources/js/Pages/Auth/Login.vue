<script setup>
// ============================================
// FILE LOCATION: resources/js/Pages/Auth/Login.vue
// PURPOSE: Login page for both Employees and Applicants
// ============================================

import { onMounted, ref, computed } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { User, ArrowRight } from 'lucide-vue-next';
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';

const page = usePage();

// Determine if we're on the applicant login page
const isApplicantLogin = computed(() => {
    const path = window.location.pathname;
    return path.includes('/applicant/login');
});

// Determine which route to use for login
const loginRoute = computed(() => {
    return isApplicantLogin.value ? 'applicant.login.store' : 'login.store';
});

// Determine which register route to use
const registerRoute = computed(() => {
    return isApplicantLogin.value ? 'applicant.register' : 'register';
});

// Determine login type label
const loginType = computed(() => {
    return isApplicantLogin.value ? 'Applicant' : 'Employee';
});

// Determine the switch link text
const switchLinkText = computed(() => {
    return isApplicantLogin.value 
        ? 'Switch to Employee Login →' 
        : 'Switch to Applicant Login →';
});

// Determine the switch link href
const switchLinkHref = computed(() => {
    return isApplicantLogin.value ? route('login') : route('applicant.login');
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const isLoaded = ref(false);
const showPassword = ref(false);

onMounted(() => {
    isLoaded.value = true;
    console.log('Login page loaded:', {
        path: window.location.pathname,
        isApplicantLogin: isApplicantLogin.value,
        loginRoute: loginRoute.value
    });
});

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};

const submit = () => {
    // Validate email format
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(form.email)) {
        toast.error('Please enter a valid email address.');
        return;
    }

    if (form.password.length < 8) {
        toast.error('Password must be at least 8 characters long.');
        return;
    }

    console.log('Submitting login:', {
        route: loginRoute.value,
        email: form.email,
        isApplicant: isApplicantLogin.value
    });

    form.post(route(loginRoute.value), {
        onError: (errors) => {
            console.error('Login error:', errors);
            const errorMsg = Object.values(errors)[0] || 'Login failed. Please check your credentials.';
            toast.error(errorMsg);
            form.reset('password');
        },
        onSuccess: (response) => {
            console.log('Login success:', response);
            toast.success('Login successful! Welcome back.');
        },
    });
};
</script>

<template>
    <Head :title="isApplicantLogin ? 'Applicant Login | Monti Corp' : 'Employee Login | Monti Corp'" />

    <div class="relative min-h-screen flex flex-col bg-fixed bg-cover bg-center bg-no-repeat"
        style="background-image: url('/images/threads.jpg');">
        <div class="absolute inset-0 bg-black/35"></div>

        <!-- Navigation -->
        <nav class="relative z-30 px-6 py-4 flex items-center">
            <Link href="/" class="flex items-center gap-2 group">
                <div class="size-8 sm:size-9 p-2 bg-white/90 backdrop-blur-sm rounded-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                    <img src="/images/applogo.png" alt="Monti Textile Logo" class="h-full w-full object-contain" />
                </div>
                <span class="font-bold text-lg tracking-tight text-white drop-shadow-md">
                    Monti<span class="text-blue-300">Textile</span>
                </span>
            </Link>
        </nav>

        <div class="relative z-10 flex-grow flex items-center justify-center px-4 pb-10 pt-2">
            <div class="w-full max-w-sm">
                <div class="backdrop-blur-lg bg-white/15 border border-white/20 rounded-2xl shadow-2xl shadow-black/30 overflow-hidden">
                    <div class="px-6 pt-8 pb-8 sm:px-8 sm:pt-8 sm:pb-8">

                        <div class="text-center mb-6">
                            <!-- Show which login type -->
                            <div class="inline-flex items-center gap-2 bg-blue-500/20 px-3 py-1 rounded-full mb-3">
                                <span class="text-xs font-bold text-blue-300 uppercase tracking-wider">
                                    {{ loginType }} Login
                                </span>
                            </div>
                            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight drop-shadow-lg">
                                {{ isApplicantLogin ? 'Applicant Sign In' : 'Employee Sign In' }}
                            </h1>
                            <p class="mt-2 text-slate-300 text-sm">
                                {{ isApplicantLogin ? 'Access your applicant account.' : 'Access your Monti ERP employee account.' }}
                            </p>
                        </div>

                        <form @submit.prevent="submit" class="space-y-4">

                            <!-- Email Field -->
                            <div>
                                <InputLabel for="email" value="Email Address" class="text-white/80 text-sm font-medium" />
                                <TextInput id="email" type="email"
                                    class="mt-1 block w-full py-2.5 px-4 bg-white/15 border-white/30 text-white placeholder:text-slate-400 rounded-lg focus:border-blue-400 focus:ring-blue-400/40 text-sm"
                                    v-model="form.email" required autofocus autocomplete="username"
                                    :placeholder="isApplicantLogin ? 'applicant@example.com' : 'employee@monticorp.com'" />
                                <InputError class="mt-1 text-red-300 text-xs" :message="form.errors.email" />
                            </div>

                            <!-- Password Field -->
                            <div>
                                <InputLabel for="password" value="Password" class="text-white/80 text-sm font-medium" />
                                <div class="relative">
                                    <TextInput id="password" :type="showPassword ? 'text' : 'password'"
                                        class="mt-1 pr-10 block w-full py-2.5 px-4 bg-white/15 border-white/30 text-white placeholder:text-slate-400 rounded-lg focus:border-blue-400 focus:ring-blue-400/40 text-sm"
                                        v-model="form.password" required autocomplete="current-password"
                                        placeholder="••••••••" />
                                    <button type="button" @click="togglePassword"
                                        class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-white transition-colors">
                                        <svg v-if="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <InputError class="mt-1 text-red-300 text-xs" :message="form.errors.password" />
                            </div>

                            <!-- Remember Me & Forgot Password -->
                            <div class="flex items-center justify-between">
                                <label class="flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
                                    <input type="checkbox" v-model="form.remember"
                                        class="rounded border-white/30 bg-white/10 text-blue-600 focus:ring-blue-500" />
                                    Remember me
                                </label>
                                <Link :href="isApplicantLogin ? '#' : route('password.request')" 
                                    class="text-sm text-blue-400 hover:text-blue-300 transition-colors">
                                    {{ isApplicantLogin ? 'Contact support' : 'Forgot password?' }}
                                </Link>
                            </div>

                            <!-- Submit Button -->
                            <PrimaryButton
                                class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-700/30 transition-all duration-200 text-sm font-bold"
                                :class="{ 'opacity-60 cursor-wait': form.processing }" :disabled="form.processing">
                                <span v-if="form.processing">Processing...</span>
                                <span v-else>Sign In</span>
                            </PrimaryButton>

                            <!-- Register Link -->
                            <div class="text-center pt-4 border-t border-white/10">
                                <span class="text-sm text-slate-400">Don't have an account?</span>
                                <Link :href="route(registerRoute)" 
                                    class="ml-2 text-sm font-medium text-blue-400 hover:text-blue-300 transition-colors">
                                    Sign up
                                </Link>
                            </div>

                            <!-- Switch Login Type - In the footer area -->
                            <div class="mt-6 pt-4 border-t border-white/10">
                                <p class="text-center text-xs text-slate-500 mb-3">Need to use a different login?</p>
                                <div class="flex justify-center">
                                    <Link :href="switchLinkHref" 
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-sm font-medium transition-all duration-200 border border-white/20 hover:border-white/40">
                                        <span class="text-blue-400"><User class="w-5 h-5" /></span>
                                        {{ switchLinkText }}
                                        <span class="text-xs text-slate-400"><ArrowRight class="w-3 h-3" /></span>
                                    </Link>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap');

.font-mono {
    font-family: 'JetBrains Mono', monospace;
}

input:-webkit-autofill,
input:-webkit-autofill:hover,
input:-webkit-autofill:focus,
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px rgba(255, 255, 255, 0.08) inset !important;
    -webkit-text-fill-color: white !important;
}

.transition-all {
    transition-property: all;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}
</style>