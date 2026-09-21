<script setup>
// ============================================
// FILE LOCATION: resources/js/Pages/Auth/Register.vue
// PURPOSE: Applicant registration page
// ============================================

import { ref } from 'vue';
import { Head, Link, useForm, router, usePage } from '@inertiajs/vue3';
import { toast } from 'vue3-toastify';
import 'vue3-toastify/dist/index.css';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Lock, Mail } from 'lucide-vue-next';

const page = usePage();
const form = useForm({
    email: '',
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);
const showConfirmPassword = ref(false);
const isSubmitting = ref(false);
const lockoutMessage = ref('');
const isLocked = ref(false);
const lockoutSeconds = ref(0);
let lockoutInterval = null;

const togglePassword = () => {
    showPassword.value = !showPassword.value;
};

const toggleConfirmPassword = () => {
    showConfirmPassword.value = !showConfirmPassword.value;
};

const formatTime = (seconds) => {
    if (seconds <= 0) return '0s';
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    if (mins > 0) {
        return `${mins}m ${secs}s`;
    }
    return `${secs}s`;
};

const submit = () => {
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(form.email)) {
        toast.error('Please enter a valid email address.');
        return;
    }

    if (form.password.length < 8) {
        toast.error('Password must be at least 8 characters long.');
        return;
    }

    if (form.password !== form.password_confirmation) {
        toast.error('Passwords do not match.');
        return;
    }

    isSubmitting.value = true;

    form.post(route('applicant.register'), {
        preserveScroll: true,
        onSuccess: (response) => {
            if (response && response.props && response.props.flash && response.props.flash.info) {
                toast.info(response.props.flash.info);
            } else {
                toast.success('Registration successful! Check your email for verification code.');
            }
            isSubmitting.value = false;
            form.reset('password', 'password_confirmation');
            isLocked.value = false;
            lockoutMessage.value = '';
        },
        onError: (errors) => {
            const errorMsg = Object.values(errors)[0] || 'Registration failed. Please try again.';
            
            // Check if lockout message
            if (errorMsg.includes('locked') || errorMsg.includes('temporarily locked')) {
                isLocked.value = true;
                lockoutMessage.value = errorMsg;
                
                // Try to get lockout seconds from flash
                if (page.props.flash && page.props.flash.lockout_seconds) {
                    lockoutSeconds.value = page.props.flash.lockout_seconds;
                    startLockoutCountdown();
                }
                
                toast.error(errorMsg);
            } else if (errorMsg.includes('already registered and verified')) {
                toast.error(errorMsg);
                setTimeout(() => {
                    router.visit(route('applicant.login'));
                }, 2000);
            } else {
                toast.error(errorMsg);
            }
            
            isSubmitting.value = false;
        },
        onFinish: () => {
            isSubmitting.value = false;
        },
    });
};

const startLockoutCountdown = () => {
    if (lockoutInterval) clearInterval(lockoutInterval);
    lockoutInterval = setInterval(() => {
        lockoutSeconds.value--;
        if (lockoutSeconds.value <= 0) {
            clearInterval(lockoutInterval);
            lockoutInterval = null;
            isLocked.value = false;
            lockoutMessage.value = '';
            toast.info('Lockout expired! You can now try registering again.');
        }
    }, 1000);
};
</script>

<template>
    <Head title="Register - Monti ERP" />

    <div class="relative min-h-screen flex flex-col bg-fixed bg-cover bg-center bg-no-repeat"
        style="background-image: url('/images/threads.jpg');">
        <div class="absolute inset-0 bg-black/35"></div>

        <nav class="relative z-30 px-6 py-4 flex items-center">
            <Link href="/" class="flex items-center gap-2 group">
                <div
                    class="size-8 sm:size-9 p-2 bg-white/90 backdrop-blur-sm rounded-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                    <img src="/images/applogo.png" alt="Monti ERP Logo" class="h-full w-full object-contain" />
                </div>
                <span class="font-bold text-lg tracking-tight text-white drop-shadow-md">
                    Monti<span class="text-blue-300">ERP</span>
                </span>
            </Link>
        </nav>

        <div class="relative z-10 flex-grow flex items-center justify-center px-4 pb-10 pt-2">
            <div class="w-full max-w-sm">
                <div
                    class="backdrop-blur-lg bg-white/15 border border-white/20 rounded-2xl shadow-2xl shadow-black/30 overflow-hidden">
                    <div class="px-6 pt-8 pb-8 sm:px-8 sm:pt-8 sm:pb-8">

                        <div class="text-center mb-6">
                            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight drop-shadow-lg">
                                Create Account
                            </h1>
                            <p class="mt-2 text-slate-300 text-sm">
                                Register to apply for positions and track your applications.
                            </p>
                        </div>

                        <!-- Lockout Warning -->
                        <div v-if="isLocked" 
                            class="mb-4 bg-red-500/20 border border-red-500/30 rounded-xl p-4 text-center">
                            <div class="mb-1 flex justify-center"><Lock class="w-6 h-6 text-red-400" /></div>
                            <p class="text-sm font-medium text-red-400">
                                Account is temporarily locked
                            </p>
                            <p class="text-xs text-red-300/80 mt-1">
                                {{ lockoutMessage }}
                            </p>
                            <div class="mt-3 h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                                <div class="h-full bg-red-400 rounded-full transition-all duration-1000"
                                    :style="{ width: `${((60*10 - lockoutSeconds) / (60*10)) * 100}%` }">
                                </div>
                            </div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-4">
                            <div>
                                <InputLabel for="email" value="Email Address" class="text-white/80 text-sm font-medium" />
                                <TextInput id="email" type="email"
                                    class="mt-1 block w-full py-2.5 px-4 bg-white/15 border-white/30 text-white placeholder:text-slate-400 rounded-lg focus:border-blue-400 focus:ring-blue-400/40 text-sm"
                                    v-model="form.email" required autofocus placeholder="applicant@example.com" />
                                <InputError class="mt-1 text-red-300 text-xs" :message="form.errors.email" />
                            </div>

                            <div>
                                <InputLabel for="password" value="Password" class="text-white/80 text-sm font-medium" />
                                <div class="relative">
                                    <TextInput id="password" :type="showPassword ? 'text' : 'password'"
                                        class="mt-1 pr-10 block w-full py-2.5 px-4 bg-white/15 border-white/30 text-white placeholder:text-slate-400 rounded-lg focus:border-blue-400 focus:ring-blue-400/40 text-sm"
                                        v-model="form.password" required placeholder="••••••••" />
                                    <button type="button" @click="togglePassword"
                                        class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-white transition-colors">
                                        <svg v-if="!showPassword" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <InputError class="mt-1 text-red-300 text-xs" :message="form.errors.password" />
                            </div>

                            <div>
                                <InputLabel for="password_confirmation" value="Confirm Password"
                                    class="text-white/80 text-sm font-medium" />
                                <div class="relative">
                                    <TextInput id="password_confirmation"
                                        :type="showConfirmPassword ? 'text' : 'password'"
                                        class="mt-1 pr-10 block w-full py-2.5 px-4 bg-white/15 border-white/30 text-white placeholder:text-slate-400 rounded-lg focus:border-blue-400 focus:ring-blue-400/40 text-sm"
                                        v-model="form.password_confirmation" required placeholder="••••••••" />
                                    <button type="button" @click="toggleConfirmPassword"
                                        class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-white transition-colors">
                                        <svg v-if="!showConfirmPassword" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg v-else class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                                <InputError class="mt-1 text-red-300 text-xs"
                                    :message="form.errors.password_confirmation" />
                            </div>

                            <div class="bg-blue-900/20 p-3 rounded-lg border border-blue-400/20 backdrop-blur-sm">
                                <p class="text-[11px] text-blue-200/80 font-medium">
                                    <span class="font-bold uppercase tracking-wider block mb-0.5 text-blue-300 flex items-center gap-1"><Mail class="w-4 h-4" /> Email Verification Required</span>
                                    You will receive a verification code to confirm your email address.
                                </p>
                            </div>

                            <div
                                class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-white/10">
                                <Link :href="route('applicant.login')"
                                    class="group text-xs font-medium text-slate-300 hover:text-white transition-colors flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1.5 transform group-hover:-translate-x-1 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M15 19l-7-7 7-7" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                    Already have an account?
                                </Link>

                                <PrimaryButton
                                    class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl shadow-lg shadow-blue-700/30 transition-all duration-200 tracking-wider font-mono uppercase text-sm font-bold"
                                    :class="{ 'opacity-60 cursor-wait': form.processing || isLocked }" 
                                    :disabled="form.processing || isLocked">
                                    <span v-if="isLocked" class="inline-flex items-center gap-1"><Lock class="w-4 h-4" /> Locked</span>
                                    <span v-else-if="form.processing">Processing...</span>
                                    <span v-else>Sign Up</span>
                                </PrimaryButton>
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
    -webkit-box-shadow: 0 0 0 30px rgba(255, 255, 255, 0.08) inset !important;
    -webkit-text-fill-color: white !important;
}

input {
    transition: all 0.3s ease-in-out;
}

.transition-all {
    transition: width 1s linear;
}
</style>