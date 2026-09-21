<script setup>
// ============================================
// FILE LOCATION: resources/js/Pages/Dashboard/APPLICANTS/Profile/index.vue
// PURPOSE: Applicant profile management with multiple resume uploads - FIXED
// ============================================

import { computed, ref, onBeforeUnmount } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { AlertTriangle } from 'lucide-vue-next'

const props = defineProps({
    applicant: {
        type: Object,
        default: () => ({
            id: null,
            applicant_account_id: null,
            first_name: '',
            middle_name: '',
            last_name: '',
            suffix: '',
            birth_date: '',
            gender: '',
            civil_status: '',
            email: '',
            phone: '',
            street: '',
            barangay: '',
            city: '',
            province: '',
            zip_code: '',
            highest_education: '',
            school: '',
            course: '',
            graduation_year: '',
            skills: [],
            work_experience: [],
            resumes: [],
            resume_path: null,
            profile_photo_path: null,
            elementary_school: '',
            elementary_year: '',
            high_school: '',
            high_year: '',
            college: '',
            college_year: '',
            vocational: '',
            vocational_year: '',
            special_skills: '',
            emergency_contact: {
                name: '',
                relationship: '',
                phone: '',
                address: '',
            },
        }),
    },
})

// ============================================
// ✅ EDIT MODE STATE
// ============================================
const isEditMode = ref(false)

// ============================================
// ✅ SECTION STATE
// ============================================
const activeSection = ref('personal')

// ✅ Get the correct profile photo URL
const getPhotoUrl = (path) => {
    if (!path) return null
    if (path.startsWith('http://') || path.startsWith('https://')) {
        return path
    }
    if (path.startsWith('/storage/')) {
        return path
    }
    return `/storage/${path}`
}

// ✅ Profile photo preview
const photoPreview = ref(getPhotoUrl(props.applicant?.profile_photo_path))

// ✅ Get resume file name from path
const getResumeFileName = (path) => {
    if (!path) return ''
    return path.split('/').pop()
}

// ✅ Get resume URL
const getResumeUrl = (path) => {
    if (!path) return ''
    if (path.startsWith('http://') || path.startsWith('https://')) {
        return path
    }
    if (path.startsWith('/storage/')) {
        return path
    }
    return `/storage/${path}`
}

// ✅ IMPORTANT: Create form with proper data structure
const form = useForm({
    first_name: props.applicant?.first_name || '',
    middle_name: props.applicant?.middle_name || '',
    last_name: props.applicant?.last_name || '',
    suffix: props.applicant?.suffix || '',
    birth_date: props.applicant?.birth_date || '',
    gender: props.applicant?.gender || '',
    civil_status: props.applicant?.civil_status || '',
    email: props.applicant?.email || '',
    phone: props.applicant?.phone || '',
    street: props.applicant?.street || '',
    barangay: props.applicant?.barangay || '',
    city: props.applicant?.city || '',
    province: props.applicant?.province || '',
    zip_code: props.applicant?.zip_code || '',
    highest_education: props.applicant?.highest_education || '',
    school: props.applicant?.school || '',
    course: props.applicant?.course || '',
    graduation_year: props.applicant?.graduation_year || '',
    skills: props.applicant?.skills || [],
    work_experience: props.applicant?.work_experience || [],
    profile_photo: null,
    // ✅ IMPORTANT: resumes should be an array to hold File objects
    resumes: [],
    resume_to_delete: [],
    elementary_school: props.applicant?.elementary_school || '',
    elementary_year: props.applicant?.elementary_year || '',
    high_school: props.applicant?.high_school || '',
    high_year: props.applicant?.high_year || '',
    college: props.applicant?.college || '',
    college_year: props.applicant?.college_year || '',
    vocational: props.applicant?.vocational || '',
    vocational_year: props.applicant?.vocational_year || '',
    special_skills: props.applicant?.special_skills || '',
    emergency_contact: {
        name: props.applicant?.emergency_contact?.name || '',
        relationship: props.applicant?.emergency_contact?.relationship || '',
        phone: props.applicant?.emergency_contact?.phone || '',
        address: props.applicant?.emergency_contact?.address || '',
    },
})

const sections = [
    { id: 'personal', label: 'Personal Information', description: 'Basic personal information' },
    { id: 'contact', label: 'Contact Information', description: 'Email and phone number' },
    { id: 'emergency', label: 'Emergency Contact', description: 'Person to contact in an emergency (optional)' },
    { id: 'address', label: 'Address', description: 'Current residential address' },
    { id: 'education', label: 'Education', description: 'Educational background' },
    { id: 'skills', label: 'Skills', description: 'Professional and technical skills' },
    { id: 'experience', label: 'Work Experience', description: 'Previous employment' },
    { id: 'resume', label: 'Resumes', description: 'Upload and manage your resumes' },
]

const fullName = computed(() => {
    return [form.first_name, form.middle_name, form.last_name, form.suffix]
        .filter(Boolean)
        .join(' ')
})

const profileCompletion = computed(() => {
    const fields = [
        form.first_name, form.last_name, form.birth_date, form.gender, form.civil_status,
        form.email, form.phone, form.street, form.barangay, form.city,
        form.province, form.highest_education, form.school, form.course,
    ]
    const completed = fields.filter(value => value !== null && value !== '').length
    return Math.round((completed / fields.length) * 100)
})

function selectSection(section) {
    activeSection.value = section
}

// ============================================
// ✅ MODAL STATES
// ============================================
const modal = ref({
    isOpen: false,
    type: '',
    title: '',
    message: '',
    confirmText: 'Confirm',
    cancelText: 'Cancel',
    onConfirm: null,
})

// ============================================
// ✅ MODAL FUNCTIONS
// ============================================

function showModal(options) {
    modal.value = {
        isOpen: true,
        type: options.type || 'confirm',
        title: options.title || 'Are you sure?',
        message: options.message || '',
        confirmText: options.confirmText || 'Confirm',
        cancelText: options.cancelText || 'Cancel',
        onConfirm: options.onConfirm || null,
    }
}

function closeModal() {
    modal.value.isOpen = false
}

function handleConfirm() {
    if (modal.value.onConfirm) {
        modal.value.onConfirm()
    }
    closeModal()
}

// ============================================
// ✅ EDIT MODE FUNCTIONS
// ============================================

function enableEditMode() {
    showModal({
        type: 'confirm',
        title: 'Enable Edit Mode?',
        message: 'You are about to edit your profile information. Click "Yes" to continue.',
        confirmText: 'Yes, Edit Profile',
        cancelText: 'Cancel',
        onConfirm: () => {
            isEditMode.value = true
            showModal({
                type: 'success',
                title: 'Edit Mode Enabled!',
                message: 'You can now edit your profile information. Don\'t forget to save your changes.',
                confirmText: 'Got it!',
                cancelText: '',
            })
        }
    })
}

function cancelEditMode() {
    showModal({
        type: 'warning',
        title: 'Cancel Editing?',
        message: 'Are you sure you want to cancel editing? Your changes will be lost.',
        confirmText: 'Yes, Cancel',
        cancelText: 'Continue Editing',
        onConfirm: () => {
            // Reset all form fields
            form.first_name = props.applicant?.first_name || ''
            form.middle_name = props.applicant?.middle_name || ''
            form.last_name = props.applicant?.last_name || ''
            form.suffix = props.applicant?.suffix || ''
            form.birth_date = props.applicant?.birth_date || ''
            form.gender = props.applicant?.gender || ''
            form.civil_status = props.applicant?.civil_status || ''
            form.email = props.applicant?.email || ''
            form.phone = props.applicant?.phone || ''
            form.street = props.applicant?.street || ''
            form.barangay = props.applicant?.barangay || ''
            form.city = props.applicant?.city || ''
            form.province = props.applicant?.province || ''
            form.zip_code = props.applicant?.zip_code || ''
            form.highest_education = props.applicant?.highest_education || ''
            form.school = props.applicant?.school || ''
            form.course = props.applicant?.course || ''
            form.graduation_year = props.applicant?.graduation_year || ''
            form.skills = props.applicant?.skills || []
            form.work_experience = props.applicant?.work_experience || []
            form.elementary_school = props.applicant?.elementary_school || ''
            form.elementary_year = props.applicant?.elementary_year || ''
            form.high_school = props.applicant?.high_school || ''
            form.high_year = props.applicant?.high_year || ''
            form.college = props.applicant?.college || ''
            form.college_year = props.applicant?.college_year || ''
            form.vocational = props.applicant?.vocational || ''
            form.vocational_year = props.applicant?.vocational_year || ''
            form.special_skills = props.applicant?.special_skills || ''
            form.emergency_contact = {
                name: props.applicant?.emergency_contact?.name || '',
                relationship: props.applicant?.emergency_contact?.relationship || '',
                phone: props.applicant?.emergency_contact?.phone || '',
                address: props.applicant?.emergency_contact?.address || '',
            }
            // Reset file uploads
            form.resumes = []
            form.resume_to_delete = []
            form.profile_photo = null
            
            isEditMode.value = false
            showModal({
                type: 'success',
                title: 'Changes Cancelled',
                message: 'Your profile changes have been cancelled.',
                confirmText: 'OK',
                cancelText: '',
            })
        }
    })
}

// ============================================
// ✅ CONFIRMATION FUNCTIONS
// ============================================

function confirmSave() {
    showModal({
        type: 'confirm',
        title: 'Save Profile Changes?',
        message: 'Are you sure you want to save your profile changes?',
        confirmText: 'Yes, Save Changes',
        cancelText: 'Cancel',
        onConfirm: saveProfile
    })
}

function confirmPhotoUpload(file) {
    if (!isEditMode.value) {
        showModal({
            type: 'warning',
            title: 'Edit Mode Disabled',
            message: 'Please click "Edit Profile" first to make changes.',
            confirmText: 'OK',
            cancelText: '',
        })
        return
    }
    
    showModal({
        type: 'confirm',
        title: 'Change Profile Photo?',
        message: 'Are you sure you want to change your profile photo?',
        confirmText: 'Yes, Change Photo',
        cancelText: 'Cancel',
        onConfirm: () => {
            form.profile_photo = file
            photoPreview.value = URL.createObjectURL(file)
            showModal({
                type: 'success',
                title: 'Photo Selected!',
                message: 'Click "Save Changes" to update your profile photo.',
                confirmText: 'OK',
                cancelText: '',
            })
        }
    })
}

// ✅ FIXED: Resume upload handler - properly handles multiple files
function handleResumeUpload(event) {
    const files = event.target.files
    if (!files || files.length === 0) {
        return
    }
    
    if (!isEditMode.value) {
        showModal({
            type: 'warning',
            title: 'Edit Mode Disabled',
            message: 'Please click "Edit Profile" first to make changes.',
            confirmText: 'OK',
            cancelText: '',
        })
        event.target.value = ''
        return
    }
    
    // Show confirmation before adding files
    const fileNames = Array.from(files).map(f => f.name).join(', ')
    showModal({
        type: 'confirm',
        title: 'Upload Resumes?',
        message: `Are you sure you want to upload ${files.length} file(s): ${fileNames}?`,
        confirmText: 'Yes, Upload',
        cancelText: 'Cancel',
        onConfirm: () => {
            // ✅ Add files to form.resumes array
            for (const file of files) {
                form.resumes.push(file)
            }
            // Reset input
            event.target.value = ''
            showModal({
                type: 'success',
                title: 'Resumes Added!',
                message: `${files.length} resume(s) will be uploaded when you save your profile.`,
                confirmText: 'OK',
                cancelText: '',
            })
        },
        onCancel: () => {
            event.target.value = ''
        }
    })
}

// ✅ FIXED: Remove pending resume from upload queue
function removePendingResume(index) {
    const fileName = form.resumes[index]?.name || 'file'
    showModal({
        type: 'warning',
        title: 'Remove File?',
        message: `Are you sure you want to remove "${fileName}" from the upload queue?`,
        confirmText: 'Yes, Remove',
        cancelText: 'Cancel',
        onConfirm: () => {
            form.resumes.splice(index, 1)
        }
    })
}

// ✅ FIXED: Delete existing resume
function deleteExistingResume(index) {
    const resumeName = getResumeFileName(props.applicant.resumes[index])
    showModal({
        type: 'warning',
        title: 'Delete Resume?',
        message: `Are you sure you want to delete "${resumeName}"?`,
        confirmText: 'Yes, Delete',
        cancelText: 'Cancel',
        onConfirm: () => {
            const path = props.applicant.resumes[index]
            // Add to delete list
            if (!form.resume_to_delete) {
                form.resume_to_delete = []
            }
            form.resume_to_delete.push(path)
            // Remove from displayed list
            props.applicant.resumes.splice(index, 1)
            showModal({
                type: 'success',
                title: 'Resume Deleted!',
                message: 'The resume will be removed when you save your profile.',
                confirmText: 'OK',
                cancelText: '',
            })
        }
    })
}

function confirmAddSkill() {
    if (!isEditMode.value) {
        showModal({
            type: 'warning',
            title: 'Edit Mode Disabled',
            message: 'Please click "Edit Profile" first to make changes.',
            confirmText: 'OK',
            cancelText: '',
        })
        return
    }
    
    showModal({
        type: 'confirm',
        title: 'Add Skill?',
        message: 'Are you sure you want to add a new skill?',
        confirmText: 'Yes, Add Skill',
        cancelText: 'Cancel',
        onConfirm: () => {
            form.skills.push('')
        }
    })
}

function confirmRemoveSkill(index) {
    if (!isEditMode.value) {
        showModal({
            type: 'warning',
            title: 'Edit Mode Disabled',
            message: 'Please click "Edit Profile" first to make changes.',
            confirmText: 'OK',
            cancelText: '',
        })
        return
    }
    
    const skillName = form.skills[index] || 'skill'
    showModal({
        type: 'warning',
        title: 'Remove Skill?',
        message: `Are you sure you want to remove "${skillName}"?`,
        confirmText: 'Yes, Remove',
        cancelText: 'Cancel',
        onConfirm: () => {
            form.skills.splice(index, 1)
            showModal({
                type: 'success',
                title: 'Skill Removed!',
                message: 'The skill has been removed.',
                confirmText: 'OK',
                cancelText: '',
            })
        }
    })
}

function confirmAddExperience() {
    if (!isEditMode.value) {
        showModal({
            type: 'warning',
            title: 'Edit Mode Disabled',
            message: 'Please click "Edit Profile" first to make changes.',
            confirmText: 'OK',
            cancelText: '',
        })
        return
    }
    
    showModal({
        type: 'confirm',
        title: 'Add Work Experience?',
        message: 'Are you sure you want to add new work experience?',
        confirmText: 'Yes, Add Experience',
        cancelText: 'Cancel',
        onConfirm: () => {
            form.work_experience.push({
                company: '',
                position: '',
                start_date: '',
                end_date: '',
                responsibilities: '',
            })
        }
    })
}

function confirmRemoveExperience(index) {
    if (!isEditMode.value) {
        showModal({
            type: 'warning',
            title: 'Edit Mode Disabled',
            message: 'Please click "Edit Profile" first to make changes.',
            confirmText: 'OK',
            cancelText: '',
        })
        return
    }
    
    const exp = form.work_experience[index] || {}
    const company = exp.company || 'this experience'
    showModal({
        type: 'warning',
        title: 'Remove Work Experience?',
        message: `Are you sure you want to remove "${company}"?`,
        confirmText: 'Yes, Remove',
        cancelText: 'Cancel',
        onConfirm: () => {
            form.work_experience.splice(index, 1)
            showModal({
                type: 'success',
                title: 'Experience Removed!',
                message: 'The work experience has been removed.',
                confirmText: 'OK',
                cancelText: '',
            })
        }
    })
}

function handlePhotoUpload(event) {
    const file = event.target.files[0]
    if (!file) return
    confirmPhotoUpload(file)
    event.target.value = ''
}

function addSkill() {
    confirmAddSkill()
}

function removeSkill(index) {
    confirmRemoveSkill(index)
}

function addExperience() {
    confirmAddExperience()
}

function removeExperience(index) {
    confirmRemoveExperience(index)
}

// ✅ FIXED: Save profile with proper file handling
function saveProfile() {
    // Ensure resume_to_delete is an array
    if (!form.resume_to_delete) {
        form.resume_to_delete = []
    }
    
    // Log what's being sent
    console.log('Saving profile with:', {
        resumes: form.resumes.length + ' files',
        resume_to_delete: form.resume_to_delete.length + ' files',
        has_profile_photo: !!form.profile_photo
    })
    
    // ✅ IMPORTANT: Use forceFormData: true to handle file uploads properly
    form.post(route('applicant.profile.update'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: (response) => {
            if (response.props?.applicant?.profile_photo_path) {
                photoPreview.value = getPhotoUrl(response.props.applicant.profile_photo_path)
            }
            isEditMode.value = false
            form.resumes = []
            form.resume_to_delete = []
            showModal({
                type: 'success',
                title: 'Profile Updated!',
                message: 'Your profile has been saved successfully.',
                confirmText: 'OK',
                cancelText: '',
            })
        },
        onError: (errors) => {
            console.error('Save errors:', errors)
            const errorMsg = Object.values(errors)[0] || 'Failed to update profile. Please try again.'
            showModal({
                type: 'error',
                title: 'Update Failed!',
                message: errorMsg,
                confirmText: 'OK',
                cancelText: '',
            })
        },
    })
}

// ✅ Clean up object URLs on component unmount
onBeforeUnmount(() => {
    if (photoPreview.value && photoPreview.value.startsWith('blob:')) {
        URL.revokeObjectURL(photoPreview.value)
    }
})

// ============================================
// ✅ HELPER: Check if field is disabled
// ============================================
const isDisabled = computed(() => !isEditMode.value)
</script>

<template>
    <Head title="My Profile - Monti ERP" />

    <AuthenticatedLayout>
        <div class="h-full flex flex-col bg-[#F6F3ED] overflow-hidden -mx-4 -mt-4 px-4 pt-4 font-body">
            <div class="flex-1 text-[#1C2126] relative flex flex-col overflow-hidden">

                <!-- Faint canvas texture -->
                <div class="absolute inset-0 weave-faint pointer-events-none"></div>

                <!-- HEADER -->
                <header class="mb-4 relative shrink-0 rounded-2xl overflow-hidden shadow-lg">
                    <div class="relative bg-gradient-to-br from-[#0F233B] via-[#14304D] to-[#1C4066] px-5 py-4">
                        <div class="absolute inset-0 weave-pattern pointer-events-none"></div>
                        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                            <div>
                                <nav class="flex items-center gap-2 text-[11px] font-medium text-[#9FB3CB] mb-1.5">
                                    <span class="hover:text-[#E7C878] cursor-pointer transition-colors">Applicant Portal</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                    <span class="text-[#F3E7C9] font-semibold">My Profile</span>
                                </nav>
                                <h1 class="font-display text-2xl font-bold tracking-tight text-white">
                                    My Profile
                                    <span class="block w-10 h-[3px] mt-1.5 rounded-full bg-[#C89A3D]"></span>
                                </h1>
                                <p class="text-xs text-[#B9C8DB] mt-2">Manage your personal information and professional profile.</p>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 shrink-0">
                                <span 
                                    v-if="isEditMode"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#EAF4EE] text-[#2F6B45] text-xs font-semibold rounded-full border border-[#BFE0CB]"
                                >
                                    <span class="w-2 h-2 bg-[#2F6B45] rounded-full animate-pulse"></span>
                                    Editing Mode
                                </span>
                                <span 
                                    v-else
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#F1EFEA] text-[#6B6559] text-xs font-semibold rounded-full border border-[#E1DCCF]"
                                >
                                    View Mode
                                </span>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Main Content Grid -->
                <div class="grid lg:grid-cols-4 gap-4 flex-1 min-h-0">
                    
                    <!-- LEFT SIDEBAR -->
                    <aside class="lg:col-span-1">
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm p-5">
                            <div class="text-center">
                                <div class="relative mx-auto h-28 w-28">
                                    <img
                                        v-if="photoPreview"
                                        :src="photoPreview"
                                        alt="Profile photo"
                                        class="swatch-avatar h-28 w-28 object-cover ring-4 ring-[#F6F3ED]"
                                        @error="photoPreview = null"
                                    />
                                    <div
                                        v-else
                                        class="swatch-avatar h-28 w-28 bg-[#F1EFEA] border-2 border-dashed border-[#E1DCCF] flex items-center justify-center text-3xl font-bold text-[#A8A296]"
                                    >
                                        {{ form.first_name?.charAt(0)?.toUpperCase() || '?' }}
                                    </div>
                                    <label
                                        class="absolute bottom-0 right-0 flex h-9 w-9 cursor-pointer items-center justify-center rounded-full text-white shadow-md transition"
                                        :class="isEditMode ? 'bg-[#14304D] hover:bg-[#0F233B]' : 'bg-[#C8C2B4] cursor-not-allowed'"
                                        :title="isEditMode ? 'Change profile photo' : 'Enable edit mode first'"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            class="hidden"
                                            :disabled="!isEditMode"
                                            @change="handlePhotoUpload"
                                        />
                                    </label>
                                </div>
                                <h2 class="font-display text-lg font-bold text-[#1C2126] mt-3">
                                    {{ fullName || 'Your Name' }}
                                </h2>
                                <p class="text-xs text-[#7A7568]">Applicant</p>
                                <span 
                                    v-if="isEditMode"
                                    class="mt-2 inline-block px-3 py-1 bg-[#EAF1F8] text-[#1F4E79] text-[10px] font-semibold rounded-full border border-[#C6DAEC]"
                                >
                                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    Editing Enabled
                                </span>
                            </div>

                            <div class="mt-6">
                                <div class="mb-2 flex items-center justify-between">
                                    <span class="text-xs font-medium text-[#7A7568]">Profile Completion</span>
                                    <span class="text-xs font-semibold text-[#C89A3D]">{{ profileCompletion }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-[#EFEBE0]">
                                    <div
                                        class="h-full rounded-full bg-[#14304D] transition-all"
                                        :style="{ width: profileCompletion + '%' }"
                                    ></div>
                                </div>
                                <p class="mt-2 text-[10px] text-[#A8A296]">
                                    Complete your profile to improve your application.
                                </p>
                            </div>

                            <nav class="mt-6 space-y-0.5">
                                <button
                                    v-for="section in sections"
                                    :key="section.id"
                                    type="button"
                                    @click="selectSection(section.id)"
                                    class="w-full rounded-lg px-4 py-2.5 text-left transition-all duration-200 text-xs flex items-center gap-3"
                                    :class="
                                        activeSection === section.id
                                            ? 'bg-[#EAF1F8] text-[#1F4E79] border-l-2 border-[#14304D]'
                                            : 'text-[#6B6559] hover:bg-[#FAF8F2] hover:text-[#1C2126]'
                                    "
                                >
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" :class="activeSection === section.id ? 'text-[#1F4E79]' : 'text-[#A8A296]'">
                                        <path v-if="section.id === 'personal'" stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        <path v-if="section.id === 'contact'" stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        <path v-if="section.id === 'emergency'" stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                        <path v-if="section.id === 'address'" stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path v-if="section.id === 'education'" stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                                        <path v-if="section.id === 'skills'" stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                        <path v-if="section.id === 'experience'" stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        <path v-if="section.id === 'resume'" stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                    <div>
                                        <div class="font-semibold">{{ section.label }}</div>
                                        <div class="text-[10px]" :class="activeSection === section.id ? 'text-[#1F4E79]/70' : 'text-[#A8A296]'">
                                            {{ section.description }}
                                        </div>
                                    </div>
                                </button>
                            </nav>
                        </div>
                    </aside>

                    <!-- RIGHT CONTENT -->
                    <section class="lg:col-span-3">
                        <div class="bg-white rounded-xl border border-[#E7E2D3] shadow-sm">
                            <!-- Edit Mode Notice Banner -->
                            <div 
                                v-if="isEditMode"
                                class="mx-5 mt-5 rounded-lg bg-[#EAF1F8] border border-[#C6DAEC] p-4 flex flex-wrap items-center justify-between gap-3"
                            >
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-[#1F4E79]">Edit Mode Enabled</p>
                                        <p class="text-xs text-[#1F4E79]/80">You can now edit all fields. Don't forget to save your changes.</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button
                                        @click="cancelEditMode"
                                        class="px-4 py-2 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-lg text-xs font-semibold transition-all duration-200"
                                    >
                                        Cancel
                                    </button>
                                    <button
                                        @click="confirmSave"
                                        :disabled="form.processing"
                                        class="px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm disabled:opacity-50"
                                    >
                                        {{ form.processing ? 'Saving...' : 'Save Now' }}
                                    </button>
                                </div>
                            </div>
                            
                            <div 
                                v-else
                                class="mx-5 mt-5 rounded-lg bg-[#FAF8F2] border border-[#EFEBE0] p-4 flex flex-wrap items-center justify-between gap-3"
                            >
                                <div class="flex items-center gap-3">
                                    <svg class="w-6 h-6 text-[#6B6559]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm font-semibold text-[#4B4739]">View Mode</p>
                                        <p class="text-xs text-[#7A7568]">Click the button below to make changes to your information.</p>
                                    </div>
                                </div>
                                <button
                                    @click="enableEditMode"
                                    class="px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                >
                                    Edit Profile
                                </button>
                            </div>

                            <form @submit.prevent="confirmSave" class="p-5">
                                <!-- PERSONAL INFORMATION -->
                                <div v-if="activeSection === 'personal'">
                                    <div class="border-b border-[#EFEBE0] pb-4 flex items-center gap-3">
                                        <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <div>
                                            <h2 class="font-display text-lg font-bold text-[#1C2126]">Personal Information</h2>
                                            <p class="text-xs text-[#7A7568] mt-0.5">Provide your basic personal information.</p>
                                        </div>
                                    </div>
                                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="form-label">First Name</label>
                                            <input 
                                                v-model="form.first_name" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                            <p v-if="form.errors.first_name" class="form-error">
                                                {{ form.errors.first_name }}
                                            </p>
                                        </div>
                                        <div>
                                            <label class="form-label">Middle Name</label>
                                            <input 
                                                v-model="form.middle_name" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Last Name</label>
                                            <input 
                                                v-model="form.last_name" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                            <p v-if="form.errors.last_name" class="form-error">
                                                {{ form.errors.last_name }}
                                            </p>
                                        </div>
                                        <div>
                                            <label class="form-label">Suffix</label>
                                            <select 
                                                v-model="form.suffix" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            >
                                                <option value="">None</option>
                                                <option value="Jr.">Jr.</option>
                                                <option value="Sr.">Sr.</option>
                                                <option value="II">II</option>
                                                <option value="III">III</option>
                                                <option value="IV">IV</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">Date of Birth</label>
                                            <input 
                                                v-model="form.birth_date" 
                                                type="date" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Gender</label>
                                            <select 
                                                v-model="form.gender" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            >
                                                <option value="">Select gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">Civil Status</label>
                                            <select 
                                                v-model="form.civil_status" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            >
                                                <option value="">Select civil status</option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Widowed">Widowed</option>
                                                <option value="Separated">Separated</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONTACT -->
                                <div v-if="activeSection === 'contact'">
                                    <div class="border-b border-[#EFEBE0] pb-4 flex items-center gap-3">
                                        <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        <div>
                                            <h2 class="font-display text-lg font-bold text-[#1C2126]">Contact Information</h2>
                                            <p class="text-xs text-[#7A7568] mt-0.5">Keep your contact information updated.</p>
                                        </div>
                                    </div>
                                    <div class="mt-5 space-y-4">
                                        <div>
                                            <label class="form-label">Email Address</label>
                                            <input
                                                v-model="form.email"
                                                type="email"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                                placeholder="your-email@example.com"
                                            />
                                            <p class="mt-1 text-[10px] text-[#1F4E79]">
                                                Email is synced with your account
                                            </p>
                                            <p v-if="form.errors.email" class="form-error">
                                                {{ form.errors.email }}
                                            </p>
                                        </div>
                                        <div>
                                            <label class="form-label">Phone Number</label>
                                            <input
                                                v-model="form.phone"
                                                type="tel"
                                                placeholder="+63 9XX XXX XXXX"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- EMERGENCY CONTACT -->
                                <div v-if="activeSection === 'emergency'">
                                    <div class="border-b border-[#EFEBE0] pb-4 flex items-center gap-3">
                                        <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                        </svg>
                                        <div>
                                            <h2 class="font-display text-lg font-bold text-[#1C2126]">Emergency Contact</h2>
                                            <p class="text-xs text-[#7A7568] mt-0.5">Person to contact in case of an emergency.</p>
                                        </div>
                                    </div>
                                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div>
                                            <label class="form-label">Name</label>
                                            <input
                                                v-model="form.emergency_contact.name"
                                                type="text"
                                                placeholder="Emergency contact name"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                            <p v-if="form.errors['emergency_contact.name']" class="form-error">
                                                {{ form.errors['emergency_contact.name'] }}
                                            </p>
                                        </div>
                                        <div>
                                            <label class="form-label">Relationship</label>
                                            <input
                                                v-model="form.emergency_contact.relationship"
                                                type="text"
                                                placeholder="e.g., Spouse, Parent, Sibling"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Phone Number</label>
                                            <input
                                                v-model="form.emergency_contact.phone"
                                                type="tel"
                                                placeholder="+63 9XX XXX XXXX"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Address</label>
                                            <input
                                                v-model="form.emergency_contact.address"
                                                type="text"
                                                placeholder="Emergency contact address"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                    </div>
                                    <p class="mt-3 text-[11px] text-[#A8A296]">
                                        Optional: you can leave these fields blank and still save your profile and apply for jobs.
                                    </p>
                                </div>

                                <!-- ADDRESS -->
                                <div v-if="activeSection === 'address'">
                                    <div class="border-b border-[#EFEBE0] pb-4 flex items-center gap-3">
                                        <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <div>
                                            <h2 class="font-display text-lg font-bold text-[#1C2126]">Address</h2>
                                            <p class="text-xs text-[#7A7568] mt-0.5">Provide your current residential address.</p>
                                        </div>
                                    </div>
                                    <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                                        <div class="md:col-span-2">
                                            <label class="form-label">Street / House Number</label>
                                            <input 
                                                v-model="form.street" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Barangay</label>
                                            <input 
                                                v-model="form.barangay" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">City / Municipality</label>
                                            <input 
                                                v-model="form.city" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Province</label>
                                            <input 
                                                v-model="form.province" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">ZIP Code</label>
                                            <input 
                                                v-model="form.zip_code" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- EDUCATION -->
                                <div v-if="activeSection === 'education'">
                                    <div class="border-b border-[#EFEBE0] pb-4 flex items-center gap-3">
                                        <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                                        </svg>
                                        <div>
                                            <h2 class="font-display text-lg font-bold text-[#1C2126]">Education</h2>
                                            <p class="text-xs text-[#7A7568] mt-0.5">Add your complete educational background.</p>
                                        </div>
                                    </div>
                                    <div class="mt-5 space-y-4">
                                        <div>
                                            <label class="form-label">Highest Educational Attainment</label>
                                            <select 
                                                v-model="form.highest_education" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            >
                                                <option value="">Select education level</option>
                                                <option value="High School">High School</option>
                                                <option value="Vocational">Vocational</option>
                                                <option value="Associate Degree">Associate Degree</option>
                                                <option value="Bachelor's Degree">Bachelor's Degree</option>
                                                <option value="Master's Degree">Master's Degree</option>
                                                <option value="Doctorate">Doctorate</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label">School / University</label>
                                            <input 
                                                v-model="form.school" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                                placeholder="Name of school or university"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Course / Program</label>
                                            <input 
                                                v-model="form.course" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                                placeholder="Course or program name"
                                            />
                                        </div>
                                        <div>
                                            <label class="form-label">Graduation Year</label>
                                            <input
                                                v-model="form.graduation_year"
                                                type="number"
                                                min="1950"
                                                :max="new Date().getFullYear() + 10"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                                placeholder="YYYY"
                                            />
                                        </div>
                                        <div class="border-t border-[#EFEBE0] my-4"></div>

                                        <!-- Elementary -->
                                        <div>
                                            <h3 class="text-sm font-semibold text-[#1C2126] mb-2">Elementary</h3>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="form-label">School</label>
                                                    <input 
                                                        v-model="form.elementary_school" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="Elementary school name"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">Year Graduated</label>
                                                    <input 
                                                        v-model="form.elementary_year" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="YYYY"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- High School -->
                                        <div>
                                            <h3 class="text-sm font-semibold text-[#1C2126] mb-2">High School</h3>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="form-label">School</label>
                                                    <input 
                                                        v-model="form.high_school" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="High school name"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">Year Graduated</label>
                                                    <input 
                                                        v-model="form.high_year" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="YYYY"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- College -->
                                        <div>
                                            <h3 class="text-sm font-semibold text-[#1C2126] mb-2">College</h3>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="form-label">Course & School</label>
                                                    <input 
                                                        v-model="form.college" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="Course & School name"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">Year Graduated</label>
                                                    <input 
                                                        v-model="form.college_year" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="YYYY"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Vocational -->
                                        <div>
                                            <h3 class="text-sm font-semibold text-[#1C2126] mb-2">Vocational</h3>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="form-label">Course & School</label>
                                                    <input 
                                                        v-model="form.vocational" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="Course & School name"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">Year Graduated</label>
                                                    <input 
                                                        v-model="form.vocational_year" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="YYYY"
                                                    />
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Special Skills -->
                                        <div>
                                            <label class="form-label">Special Skills</label>
                                            <input 
                                                v-model="form.special_skills" 
                                                type="text" 
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                                placeholder="e.g., Microsoft Office, Sewing, Programming"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <!-- SKILLS -->
                                <div v-if="activeSection === 'skills'">
                                    <div class="flex items-center justify-between border-b border-[#EFEBE0] pb-4">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                            </svg>
                                            <div>
                                                <h2 class="font-display text-lg font-bold text-[#1C2126]">Skills</h2>
                                                <p class="text-xs text-[#7A7568] mt-0.5">Add skills that represent your qualifications.</p>
                                            </div>
                                        </div>
                                        <button
                                            v-if="isEditMode"
                                            type="button"
                                            @click="addSkill"
                                            class="px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                        >
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Add Skill
                                        </button>
                                    </div>
                                    <div class="mt-5 space-y-3">
                                        <div
                                            v-for="(skill, index) in form.skills"
                                            :key="index"
                                            class="flex gap-3"
                                        >
                                            <input
                                                v-model="form.skills[index]"
                                                type="text"
                                                placeholder="e.g. Laravel"
                                                class="form-input"
                                                :class="!isEditMode ? 'bg-[#FAF8F2] cursor-not-allowed' : ''"
                                                :disabled="!isEditMode"
                                            />
                                            <button
                                                v-if="isEditMode"
                                                type="button"
                                                @click="removeSkill(index)"
                                                class="px-4 py-2 border border-[#E7E2D3] hover:bg-[#FBEAE8] text-[#9C3B2E] rounded-lg text-xs font-semibold transition-all duration-200"
                                            >
                                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Remove
                                            </button>
                                        </div>
                                        <div
                                            v-if="form.skills.length === 0"
                                            class="rounded-lg border border-dashed border-[#E7E2D3] p-8 text-center"
                                        >
                                            <p class="text-sm text-[#A8A296]">No skills added yet.</p>
                                            <button
                                                v-if="isEditMode"
                                                type="button"
                                                @click="addSkill"
                                                class="mt-3 text-sm font-semibold text-[#1F4E79] hover:text-[#14304D] transition-colors"
                                            >
                                                Add your first skill
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- WORK EXPERIENCE -->
                                <div v-if="activeSection === 'experience'">
                                    <div class="flex items-center justify-between border-b border-[#EFEBE0] pb-4">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                            </svg>
                                            <div>
                                                <h2 class="font-display text-lg font-bold text-[#1C2126]">Work Experience</h2>
                                                <p class="text-xs text-[#7A7568] mt-0.5">Add your previous employment experience.</p>
                                            </div>
                                        </div>
                                        <button
                                            v-if="isEditMode"
                                            type="button"
                                            @click="addExperience"
                                            class="px-4 py-2 bg-[#14304D] hover:bg-[#0F233B] text-white rounded-lg text-xs font-bold transition-all duration-200 shadow-sm"
                                        >
                                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Add Experience
                                        </button>
                                    </div>
                                    <div class="mt-5 space-y-5">
                                        <div
                                            v-for="(experience, index) in form.work_experience"
                                            :key="index"
                                            class="rounded-xl border border-[#EFEBE0] p-5 bg-[#FAF8F2]"
                                        >
                                            <div class="mb-4 flex items-center justify-between">
                                                <h3 class="font-display text-sm font-semibold text-[#1C2126]">Experience {{ index + 1 }}</h3>
                                                <button
                                                    v-if="isEditMode"
                                                    type="button"
                                                    @click="removeExperience(index)"
                                                    class="text-sm font-medium text-[#9C3B2E] hover:text-[#7A2E22] transition-colors flex items-center gap-1"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                    Remove
                                                </button>
                                            </div>
                                            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="form-label">Company</label>
                                                    <input 
                                                        v-model="experience.company" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-white cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">Position</label>
                                                    <input 
                                                        v-model="experience.position" 
                                                        type="text" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-white cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">Start Date</label>
                                                    <input 
                                                        v-model="experience.start_date" 
                                                        type="date" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-white cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                    />
                                                </div>
                                                <div>
                                                    <label class="form-label">End Date</label>
                                                    <input 
                                                        v-model="experience.end_date" 
                                                        type="date" 
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-white cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                    />
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="form-label">Responsibilities</label>
                                                    <textarea
                                                        v-model="experience.responsibilities"
                                                        rows="3"
                                                        class="form-input"
                                                        :class="!isEditMode ? 'bg-white cursor-not-allowed' : ''"
                                                        :disabled="!isEditMode"
                                                        placeholder="Describe your main responsibilities..."
                                                    ></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div
                                            v-if="form.work_experience.length === 0"
                                            class="rounded-lg border border-dashed border-[#E7E2D3] p-8 text-center"
                                        >
                                            <p class="text-sm text-[#A8A296]">No work experience added.</p>
                                            <button
                                                v-if="isEditMode"
                                                type="button"
                                                @click="addExperience"
                                                class="mt-3 text-sm font-semibold text-[#1F4E79] hover:text-[#14304D] transition-colors"
                                            >
                                                Add work experience
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- RESUMES - FIXED MULTIPLE UPLOAD -->
                                <div v-if="activeSection === 'resume'">
                                    <div class="border-b border-[#EFEBE0] pb-4 flex items-center gap-3">
                                        <svg class="w-5 h-5 text-[#1F4E79]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                        </svg>
                                        <div>
                                            <h2 class="font-display text-lg font-bold text-[#1C2126]">Resumes</h2>
                                            <p class="text-xs text-[#7A7568] mt-0.5">Upload multiple resumes (PDF, DOC, DOCX).</p>
                                        </div>
                                    </div>
                                    <div class="mt-5">
                                        <!-- ✅ FIXED: Upload Area with proper multiple attribute -->
                                        <label
                                            class="block cursor-pointer rounded-xl border-2 border-dashed border-[#E7E2D3] p-8 text-center transition-all duration-200"
                                            :class="isEditMode ? 'hover:border-[#14304D] hover:bg-[#EAF1F8]' : 'opacity-50'"
                                        >
                                            <svg class="w-12 h-12 mx-auto text-[#A8A296] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            <p class="text-sm font-semibold text-[#1C2126]">
                                                {{ isEditMode ? 'Upload your resumes' : 'Enable edit mode to upload' }}
                                            </p>
                                            <p class="mt-1 text-xs text-[#A8A296]">PDF, DOC, or DOCX (Max 5MB each)</p>
                                            <p class="text-xs text-[#A8A296] mt-1">You can upload multiple files</p>
                                            <input
                                                type="file"
                                                accept=".pdf,.doc,.docx"
                                                class="hidden"
                                                :disabled="!isEditMode"
                                                multiple
                                                @change="handleResumeUpload"
                                            />
                                        </label>

                                        <!-- ✅ Current Resumes -->
                                        <div v-if="props.applicant.resumes && props.applicant.resumes.length > 0" class="mt-4">
                                            <h4 class="text-xs font-semibold text-[#4B4739] mb-2">Current Resumes ({{ props.applicant.resumes.length }})</h4>
                                            <div
                                                v-for="(resume, index) in props.applicant.resumes"
                                                :key="'existing-' + index"
                                                class="flex items-center justify-between rounded-xl border border-[#EFEBE0] bg-[#FAF8F2] p-3 mb-2"
                                            >
                                                <div class="flex items-center gap-3">
                                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#FBEAE8] text-[#9C3B2E] font-bold text-sm border border-[#F0CAC4]">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-semibold text-[#1C2126]">{{ getResumeFileName(resume) }}</p>
                                                        <a
                                                            :href="getResumeUrl(resume)"
                                                            target="_blank"
                                                            class="text-xs text-[#1F4E79] hover:text-[#14304D] transition-colors"
                                                        >
                                                            View Resume →
                                                        </a>
                                                    </div>
                                                </div>
                                                <button
                                                    v-if="isEditMode"
                                                    type="button"
                                                    @click="deleteExistingResume(index)"
                                                    class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                    title="Delete this resume"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- ✅ Pending Uploads -->
                                        <div v-if="form.resumes && form.resumes.length > 0" class="mt-4">
                                            <h4 class="text-xs font-semibold text-[#4B4739] mb-2">Pending Uploads ({{ form.resumes.length }})</h4>
                                            <div
                                                v-for="(file, index) in form.resumes"
                                                :key="'new-' + index"
                                                class="flex items-center justify-between rounded-xl border border-[#EFD9AA] bg-[#FBF3E3] p-3 mb-2"
                                            >
                                                <div class="flex items-center gap-3">
                                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F3E2B8] text-[#8A6116] font-bold text-sm border border-[#EFD9AA]">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-semibold text-[#1C2126]">{{ file.name }}</p>
                                                        <p class="text-xs text-[#A8A296]">{{ (file.size / 1024).toFixed(0) }} KB - Pending upload</p>
                                                    </div>
                                                </div>
                                                <button
                                                    v-if="isEditMode"
                                                    type="button"
                                                    @click="removePendingResume(index)"
                                                    class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                                    title="Remove from upload queue"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                            <p class="text-xs text-[#8A6116] mt-2 flex items-center gap-1">
                                                <AlertTriangle class="h-3.5 w-3.5 flex-shrink-0" />
                                                <span>These files will be uploaded when you click "Save Now"</span>
                                            </p>
                                        </div>

                                        <!-- No Resumes -->
                                        <div v-if="(!props.applicant.resumes || props.applicant.resumes.length === 0) && (!form.resumes || form.resumes.length === 0)" class="text-center py-8">
                                            <p class="text-sm text-[#A8A296]">No resumes uploaded yet.</p>
                                            <p v-if="isEditMode" class="text-xs text-[#7A7568] mt-1">Upload your resumes using the button above.</p>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </section>
                </div>

                <!-- Footer -->
                <div class="mt-2 text-xs text-[#A8A296] shrink-0">
                    © 2026 Monti Textile Manufacturing Corp. All rights reserved.
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div
            v-if="modal.isOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0F233B]/60 backdrop-blur-sm"
            @click.self="closeModal"
        >
            <div class="bg-white rounded-2xl border border-[#E7E2D3] max-w-md w-full overflow-hidden shadow-2xl animate-modalIn">
                <div class="p-6 border-b border-[#EFEBE0]" :class="{
                    'bg-[#EAF1F8]': modal.type === 'confirm',
                    'bg-[#EAF4EE]': modal.type === 'success',
                    'bg-[#FBEAE8]': modal.type === 'error',
                    'bg-[#FBF3E3]': modal.type === 'warning',
                }">
                    <div class="flex items-center gap-3">
                        <div
                            v-if="modal.type === 'confirm'"
                            class="w-10 h-10 rounded-full bg-[#D3E3F3] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#1F4E79]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div
                            v-if="modal.type === 'success'"
                            class="w-10 h-10 rounded-full bg-[#CFE9D9] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#2F6B45]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div
                            v-if="modal.type === 'error'"
                            class="w-10 h-10 rounded-full bg-[#F0CAC4] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#9C3B2E]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div
                            v-if="modal.type === 'warning'"
                            class="w-10 h-10 rounded-full bg-[#F3E2B8] flex items-center justify-center flex-shrink-0"
                        >
                            <svg class="w-5 h-5 text-[#8A6116]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>

                        <h3 class="font-display text-lg font-bold" :class="{
                            'text-[#1F4E79]': modal.type === 'confirm',
                            'text-[#2F6B45]': modal.type === 'success',
                            'text-[#9C3B2E]': modal.type === 'error',
                            'text-[#8A6116]': modal.type === 'warning',
                        }">{{ modal.title }}</h3>
                    </div>
                </div>

                <div class="p-6">
                    <p class="text-sm text-[#4B4739] leading-relaxed">{{ modal.message }}</p>
                </div>

                <div class="px-6 py-4 bg-[#FAF8F2] border-t border-[#EFEBE0] flex justify-end gap-3">
                    <button
                        v-if="modal.cancelText"
                        @click="closeModal"
                        class="px-4 py-2 bg-white border border-[#E7E2D3] hover:bg-[#F1EEE4] text-[#4B4739] rounded-lg text-sm font-semibold transition-all duration-200"
                    >
                        {{ modal.cancelText }}
                    </button>
                    <button
                        @click="handleConfirm"
                        class="px-4 py-2 text-white rounded-lg text-sm font-bold transition-all duration-200 shadow-sm hover:-translate-y-0.5"
                        :class="{
                            'bg-[#14304D] hover:bg-[#0F233B]': modal.type === 'confirm',
                            'bg-[#2F6B45] hover:bg-[#265837]': modal.type === 'success',
                            'bg-[#9C3B2E] hover:bg-[#7A2E22]': modal.type === 'error',
                            'bg-[#8A6116] hover:bg-[#75500F]': modal.type === 'warning',
                        }"
                    >
                        {{ modal.confirmText }}
                    </button>
                </div>
            </div>
        </div>

        <!-- SAVING OVERLAY: simple blur while profile save is in progress -->
        <div
            v-if="form.processing"
            class="fixed inset-0 z-[60] flex items-center justify-center bg-[#F7F5EF]/40 backdrop-blur-md"
            aria-live="polite"
        >
            <div class="flex flex-col items-center gap-3">
                <div class="w-10 h-10 rounded-full border-4 border-[#D9D2BE] border-t-[#8A6116] animate-spin"></div>
                <p class="text-sm font-semibold text-[#4B4739]">Saving changes...</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Sora:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap');

.font-display {
    font-family: 'Sora', ui-sans-serif, system-ui, sans-serif;
}
.font-body {
    font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
}

.weave-pattern {
    background-image:
        repeating-linear-gradient(45deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 9px),
        repeating-linear-gradient(-45deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 9px);
}
.weave-faint {
    background-image:
        repeating-linear-gradient(45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px),
        repeating-linear-gradient(-45deg, rgba(28,48,77,0.035) 0px, rgba(28,48,77,0.035) 1px, transparent 1px, transparent 12px);
    -webkit-mask-image: linear-gradient(0deg, transparent, black, transparent);
    mask-image: linear-gradient(0deg, transparent, black, transparent);
}

.swatch-avatar {
    border-radius: 18px 18px 18px 6px;
}

.form-label {
    display: block;
    margin-bottom: 0.4rem;
    font-size: 0.75rem;
    font-weight: 600;
    color: #4B4739;
}

.form-input {
    width: 100%;
    border-radius: 0.5rem;
    border: 1px solid #E7E2D3;
    background-color: white;
    padding: 0.6rem 0.75rem;
    font-size: 0.875rem;
    color: #1C2126;
    outline: none;
    transition: all 0.15s ease;
}

.form-input:focus {
    border-color: #C89A3D;
    box-shadow: 0 0 0 3px rgba(200, 154, 61, 0.2);
}

.form-input::placeholder {
    color: #A8A296;
}

.form-error {
    margin-top: 0.25rem;
    font-size: 0.75rem;
    color: #9C3B2E;
}

.animate-modalIn {
    animation: modalIn 0.2s ease-out;
}

@keyframes modalIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(10px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}
</style>