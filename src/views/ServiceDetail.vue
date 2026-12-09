<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, RouterLink } from 'vue-router'

const route = useRoute()

const service = ref(null)
const loading = ref(true)
const loadError = ref('')
const selectedImage = ref('')

const submitted = ref(false)
const submitting = ref(false)
const submitError = ref('')

const form = ref({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
})

function imageUrl(path) {
    if (!path) return ''

    if (
        path.startsWith('http://') ||
        path.startsWith('https://') ||
        path.startsWith('data:')
    ) {
        return path
    }

    if (path.startsWith('/')) {
        return path
    }

    return `/storage/${path}`
}

const galleryImages = computed(() => {
    if (!service.value?.gallery_images) return []

    let images = service.value.gallery_images

    if (typeof images === 'string') {
        try {
            images = JSON.parse(images)
        } catch (error) {
            console.error('Unable to parse service gallery:', error)
            return []
        }
    }

    if (!Array.isArray(images)) return []

    return images
        .map(image => {
            const path = typeof image === 'string'
                ? image
                : image?.path || image?.image || ''

            return imageUrl(path)
        })
        .filter(Boolean)
})

const mainImage = computed(() => {
    return imageUrl(service.value?.image)
})

const displayedImage = computed(() => {
    return selectedImage.value || mainImage.value
})

async function loadService() {
    loading.value = true
    loadError.value = ''
    service.value = null
    selectedImage.value = ''

    try {
        const response = await fetch('/api/services', {
            headers: {
                Accept: 'application/json',
            },
            cache: 'no-store',
        })

        if (!response.ok) {
            throw new Error('Unable to load services. Please try again.')
        }

        const result = await response.json()
        const services = Array.isArray(result.data) ? result.data : []

        const foundService = services.find(
            item => item.slug === route.params.slug
        )

        if (!foundService) {
            throw new Error('The requested service could not be found.')
        }

        service.value = foundService
        selectedImage.value = imageUrl(foundService.image)

        // Automatically select the current service in the enquiry form.
        form.value.subject = `Enquiry about ${foundService.title}`

    } catch (error) {
        loadError.value = error.message || 'Something went wrong.'
    } finally {
        loading.value = false
    }
}

watch(
    () => route.params.slug,
    () => {
        loadService()
    }
)

onMounted(() => {
    loadService()
})

async function submitForm() {
    submitted.value = false
    submitError.value = ''
    submitting.value = true

    try {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content')

        if (!csrfToken) {
            throw new Error(
                'Security token not found. Please refresh the page and try again.'
            )
        }

        const response = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(form.value),
        })

        const data = await response.json().catch(() => ({}))

        if (!response.ok) {
            const validationErrors = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : data.message

            throw new Error(
                validationErrors || 'Unable to submit your enquiry. Please try again.'
            )
        }

        submitted.value = true

        form.value = {
            name: '',
            email: '',
            phone: '',
            subject: `Enquiry about ${service.value?.title || 'Service'}`,
            message: '',
        }

    } catch (error) {
        submitError.value = error.message || 'Something went wrong. Please try again.'
    } finally {
        submitting.value = false
    }
}
</script>

<template>
    <div class="min-h-screen overflow-hidden bg-[#fffdf9] text-[#17233b]">

        <!-- LOADING -->
        <section
            v-if="loading"
            class="flex min-h-[60vh] items-center justify-center"
        >
            <div class="text-center">
                <div class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-[#f3a51b]/30 border-t-[#8f1028]"></div>
                <p class="mt-4 text-sm font-semibold text-[#10294b]">
                    Loading service details...
                </p>
            </div>
        </section>

        <!-- ERROR -->
        <section
            v-else-if="loadError"
            class="flex min-h-[60vh] flex-col items-center justify-center px-6 text-center"
        >
            <div class="mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-3xl text-[#8f1028]">
                !
            </div>

            <h1 class="text-2xl font-extrabold text-[#10294b]">
                Service Not Found
            </h1>

            <p class="mt-3 max-w-lg text-sm leading-7 text-slate-600">
                {{ loadError }}
            </p>

            <RouterLink
                to="/services"
                class="mt-7 inline-flex items-center rounded-full bg-[#8f1028] px-7 py-3 text-sm font-extrabold text-white transition hover:bg-[#680d20]"
            >
                Back to Services
            </RouterLink>
        </section>

        <!-- SERVICE DETAIL -->
        <template v-else-if="service">

            <!-- HERO -->
            <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#8f1028] via-[#790d23] to-[#510b1b] py-16 text-white sm:py-20 lg:py-24">

                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#f7a51b] via-[#ffd15c] to-[#188044]"></div>

                <div class="pointer-events-none absolute -right-24 -top-28 h-96 w-96 rounded-full border-[50px] border-white/[0.04]"></div>

                <div class="pointer-events-none absolute -bottom-36 -left-20 h-80 w-80 rounded-full bg-[#f3a51b]/10 blur-3xl"></div>

                <div class="relative mx-auto w-[92%]">

                    <p class="mb-4 inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-[#ffd15c] sm:text-sm">
                        <span class="h-[3px] w-9 rounded-full bg-[#ffd15c]"></span>
                        Our Services
                    </p>

                    <h1 class="max-w-4xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                        {{ service.title }}
                    </h1>

                    <p
                        v-if="service.short_description"
                        class="mt-6 max-w-3xl text-base leading-8 text-white/85 sm:text-lg"
                    >
                        {{ service.short_description }}
                    </p>

                    <div class="mt-8 flex items-center gap-3 text-sm font-medium text-white/75">
                        <RouterLink to="/" class="transition hover:text-[#ffd15c]">
                            Home
                        </RouterLink>

                        <span class="text-[#ffd15c]">/</span>

                        <RouterLink to="/services" class="transition hover:text-[#ffd15c]">
                            Services
                        </RouterLink>

                        <span class="text-[#ffd15c]">/</span>

                        <span class="text-white">
                            {{ service.title }}
                        </span>
                    </div>

                </div>
            </section>

            <!-- SERVICE CONTENT -->
            <section class="py-14 sm:py-16 lg:py-20">

                <div class="mx-auto grid w-[92%] items-start gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:gap-14">

                    <!-- LEFT: IMAGES AND DESCRIPTION -->
                    <div class="min-w-0">

                        <!-- MAIN IMAGE -->
                        <div
                            v-if="displayedImage"
                            class="overflow-hidden rounded-3xl border border-[#eee5df] bg-white shadow-[0_12px_35px_rgba(24,35,59,0.08)]"
                        >
                            <img
                                :src="displayedImage"
                                :alt="service.title"
                                class="h-[280px] w-full object-cover sm:h-[380px] lg:h-[430px]"
                            />
                        </div>

                        <!-- GALLERY -->
                        <div
                            v-if="galleryImages.length"
                            class="mt-5"
                        >
                            <h2 class="mb-4 text-lg font-extrabold text-[#10294b]">
                                Service Gallery
                            </h2>

                            <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                                <button
                                    v-for="(image, index) in galleryImages"
                                    :key="index"
                                    type="button"
                                    @click="selectedImage = image"
                                    class="group overflow-hidden rounded-xl border-2 transition"
                                    :class="displayedImage === image
                                        ? 'border-[#8f1028]'
                                        : 'border-transparent hover:border-[#e8c477]'"
                                >
                                    <img
                                        :src="image"
                                        :alt="`${service.title} gallery image ${index + 1}`"
                                        class="h-24 w-full object-cover transition duration-300 group-hover:scale-105 sm:h-28"
                                        loading="lazy"
                                    />
                                </button>
                            </div>
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mt-10">

                            <p class="mb-3 text-xs font-extrabold uppercase tracking-[0.22em] text-[#a51630] sm:text-sm">
                                About This Service
                            </p>

                            <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-[#10294b] sm:text-4xl">
                                {{ service.title }}
                            </h2>

                            <div
                                v-if="service.description"
                                class="mt-6 whitespace-pre-line text-sm leading-8 text-slate-600 sm:text-base"
                            >
                                {{ service.description }}
                            </div>

                            <p
                                v-else
                                class="mt-6 text-sm leading-7 text-slate-500"
                            >
                                Please contact our team to learn more about this service.
                            </p>

                        </div>

                        <!-- BACK LINK -->
                        <RouterLink
                            to="/services"
                            class="mt-9 inline-flex items-center gap-2 text-sm font-extrabold text-[#8f1028] transition hover:text-[#c17a00]"
                        >
                            <span>←</span>
                            Back to All Services
                        </RouterLink>

                    </div>

                    <!-- RIGHT: ENQUIRY FORM -->
                    <div
                        id="service-enquiry"
                        class="min-w-0 rounded-3xl border border-[#eee5df] bg-white p-5 shadow-[0_12px_40px_rgba(24,35,59,0.07)] sm:p-8 lg:sticky lg:top-8"
                    >

                        <div class="mb-7 border-b border-[#eee5df] pb-6">

                            <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.2em] text-[#a51630]">
                                Get In Touch
                            </p>

                            <h2 class="text-2xl font-extrabold tracking-tight text-[#10294b] sm:text-3xl">
                                Enquire About This Service
                            </h2>

                            <p class="mt-3 text-sm leading-6 text-slate-600">
                                Interested in this service? Fill in the form and our team will get back to you.
                            </p>

                            <div class="mt-5 rounded-xl bg-[#fff7e8] p-4">
                                <p class="text-xs font-bold uppercase tracking-wider text-[#a51630]">
                                    Selected Service
                                </p>

                                <p class="mt-1 text-base font-extrabold text-[#10294b]">
                                    {{ service.title }}
                                </p>
                            </div>

                        </div>

                        <!-- SUCCESS -->
                        <div
                            v-if="submitted"
                            class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm leading-6 text-green-800"
                        >
                            Your enquiry has been submitted successfully. Our team will contact you soon.
                        </div>

                        <!-- ERROR -->
                        <div
                            v-if="submitError"
                            class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-700"
                        >
                            {{ submitError }}
                        </div>

                        <!-- FORM -->
                        <form
                            class="space-y-5"
                            @submit.prevent="submitForm"
                        >

                            <div>
                                <label
                                    for="service-name"
                                    class="mb-2 block text-sm font-bold text-[#10294b]"
                                >
                                    Your Name <span class="text-[#a51630]">*</span>
                                </label>

                                <input
                                    id="service-name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    autocomplete="name"
                                    placeholder="Enter your name"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>

                            <div>
                                <label
                                    for="service-email"
                                    class="mb-2 block text-sm font-bold text-[#10294b]"
                                >
                                    Email Address <span class="text-[#a51630]">*</span>
                                </label>

                                <input
                                    id="service-email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autocomplete="email"
                                    placeholder="Enter your email"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>

                            <div>
                                <label
                                    for="service-phone"
                                    class="mb-2 block text-sm font-bold text-[#10294b]"
                                >
                                    Phone Number
                                </label>

                                <input
                                    id="service-phone"
                                    v-model="form.phone"
                                    type="tel"
                                    autocomplete="tel"
                                    placeholder="Enter your phone number"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>

                            <div>
                                <label
                                    for="service-subject"
                                    class="mb-2 block text-sm font-bold text-[#10294b]"
                                >
                                    Subject
                                </label>

                                <input
                                    id="service-subject"
                                    v-model="form.subject"
                                    type="text"
                                    readonly
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-slate-50 px-4 py-3.5 text-sm text-[#17233b] outline-none"
                                />
                            </div>

                            <div>
                                <label
                                    for="service-message"
                                    class="mb-2 block text-sm font-bold text-[#10294b]"
                                >
                                    Your Message
                                </label>

                                <textarea
                                    id="service-message"
                                    v-model="form.message"
                                    rows="5"
                                    placeholder="Write your message here..."
                                    class="w-full resize-y rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm leading-6 text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                ></textarea>
                            </div>

                            <div class="border-t border-[#eee5df] pt-5">

                                <p class="mb-4 text-xs leading-5 text-slate-500">
                                    Fields marked <span class="font-bold text-[#a51630]">*</span> are required.
                                </p>

                                <button
                                    type="submit"
                                    :disabled="submitting"
                                    class="inline-flex w-full items-center justify-center rounded-full bg-[#8f1028] px-8 py-3.5 text-sm font-extrabold text-white shadow-md shadow-[#8f1028]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#680d20] disabled:cursor-not-allowed disabled:opacity-60"
                                >
                                    {{ submitting ? 'Sending...' : 'Send Enquiry' }}

                                    <span class="ml-3 text-[#ffd15c]">
                                        →
                                    </span>
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </section>

        </template>

    </div>
</template>
