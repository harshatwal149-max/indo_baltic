<script setup>
import { ref, onMounted } from 'vue'

const services = ref([])
const loading = ref(true)
const errorMessage = ref('')

async function loadServices() {
    loading.value = true
    errorMessage.value = ''

    try {
        const response = await fetch('/api/services', {
            headers: {
                Accept: 'application/json',
            },
        })

        if (!response.ok) {
            throw new Error(`Unable to load services (${response.status})`)
        }

        const result = await response.json()

        if (result.success === false) {
            throw new Error(result.message || 'Unable to load services')
        }

        const items = Array.isArray(result)
            ? result
            : (Array.isArray(result.data) ? result.data : [])

        services.value = items.map((service, index) => ({
            id: service.id ?? index,
            slug: service.slug,
            number: String(index + 1).padStart(2, '0'),
            title: service.title ?? service.name ?? 'Service',
            description: service.short_description ?? service.description ?? '',
            image: service.image
                ? `/storage/${String(service.image).replace(/^\/?storage\//, '')}`
                : null,
            icon: service.icon ?? null,
            gallery: Array.isArray(service.gallery_images)
                ? service.gallery_images.map(image =>
                    `/storage/${String(image).replace(/^\/?storage\//, '')}`
                )
                : [],
        }))
    } catch (error) {
        console.error('Services loading error:', error)
        errorMessage.value = 'Services are temporarily unavailable. Please try again later.'
    } finally {
        loading.value = false
    }
}

onMounted(loadServices)
</script>

<template>
    <div class="min-h-screen overflow-hidden bg-[#fffdf9] text-[#17233b]">

        <!-- PAGE HERO -->
        <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#8f1028] via-[#790d23] to-[#510b1b] px-5 py-16 text-white sm:py-20 lg:py-24">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#f7a51b] via-[#ffd15c] to-[#188044]"></div>
            <div class="pointer-events-none absolute -right-24 -top-28 h-96 w-96 rounded-full border-[50px] border-white/[0.04]"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-20 h-80 w-80 rounded-full bg-[#f7a51b]/10 blur-3xl"></div>

            <div class="relative mx-auto w-[92%]">
                <p class="mb-4 inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-[#ffd15c] sm:text-sm">
                    <span class="h-[3px] w-9 rounded-full bg-[#ffd15c]"></span>
                    What We Do
                </p>

                <h1 class="max-w-4xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Services That Connect
                    <span class="text-[#ffd15c]">Opportunities.</span>
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-7 text-white/85 sm:text-lg sm:leading-8">
                    Connecting Europe and Asia through business, trade, and
                    opportunities. Explore the services that help individuals
                    and businesses move forward.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3 text-sm font-medium text-white/75">
                    <RouterLink to="/" class="transition hover:text-[#ffd15c]">Home</RouterLink>
                    <span class="text-[#ffd15c]">/</span>
                    <span class="text-white">Services</span>
                </div>
            </div>
        </section>

        <!-- SERVICES LIST -->
        <section class="px-5 py-14 sm:py-16 lg:px-8 lg:py-20">
            <div class="mx-auto w-[92%]">
                <div class="mb-10 flex flex-col justify-between gap-5 border-b border-[#eadfd8] pb-7 md:mb-12 md:flex-row md:items-end">
                    <div class="max-w-2xl">
                        <p class="mb-3 text-xs font-extrabold uppercase tracking-[0.22em] text-[#a51630] sm:text-sm">
                            Our Expertise
                        </p>
                        <h2 class="text-3xl font-extrabold leading-tight tracking-tight text-[#10294b] sm:text-4xl lg:text-[2.75rem]">
                            Solutions That Create Opportunities
                        </h2>
                        <p class="mt-4 max-w-xl text-sm leading-7 text-slate-600 sm:text-base">
                            We bring together different services under one platform
                            to support your business goals and international journey.
                        </p>
                    </div>

                    <div class="hidden shrink-0 items-center gap-3 pb-1 md:flex">
                        <span class="h-1 w-12 rounded-full bg-[#f3a51b]"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-[#8f1028]">
                            Your growth. Our commitment.
                        </span>
                    </div>
                </div>

                <div v-if="loading" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="item in 3"
                        :key="item"
                        class="overflow-hidden rounded-2xl border border-[#eee5df] bg-white"
                    >
                        <div class="h-52 animate-pulse bg-slate-100"></div>
                        <div class="space-y-3 p-6">
                            <div class="h-5 w-2/3 animate-pulse rounded bg-slate-100"></div>
                            <div class="h-3 w-full animate-pulse rounded bg-slate-100"></div>
                            <div class="h-3 w-4/5 animate-pulse rounded bg-slate-100"></div>
                        </div>
                    </div>
                </div>

                <div
                    v-else-if="errorMessage"
                    class="rounded-2xl border border-red-200 bg-red-50 px-6 py-10 text-center"
                >
                    <p class="font-semibold text-red-800">{{ errorMessage }}</p>
                    <button
                        type="button"
                        class="mt-5 inline-flex items-center rounded-full bg-[#8f1028] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#680d20]"
                        @click="loadServices"
                    >
                        Try Again <span class="ml-2">→</span>
                    </button>
                </div>

                <div
                    v-else-if="services.length"
                    class="grid items-stretch gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-7"
                >
                    <article
                        v-for="service in services"
                        :key="service.id"
                        class="group flex min-w-0 flex-col overflow-hidden rounded-2xl border border-[#eee5df] bg-white shadow-[0_5px_22px_rgba(24,35,59,0.06)] transition duration-300 hover:-translate-y-1.5 hover:border-[#e9bd69] hover:shadow-[0_18px_38px_rgba(24,35,59,0.12)]"
                    >
                        <div class="relative h-52 w-full overflow-hidden bg-[#f5eee8] sm:h-56">
                            <img
                                v-if="service.image"
                                :src="service.image"
                                :alt="service.title"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            />

                            <!-- SERVICE IMAGE PLACEHOLDER SVG -->
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#fff4df] to-[#f7e5d9]"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.4"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="h-16 w-16 text-[#8f1028]"
                                    aria-hidden="true"
                                >
                                    <rect x="3" y="7" width="18" height="13" rx="2"/>
                                    <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    <path d="M3 12h18"/>
                                    <path d="M10 12v2h4v-2"/>
                                </svg>
                            </div>

                            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-[#071e3c]/55 to-transparent"></div>
                            <span class="absolute bottom-4 left-5 text-sm font-extrabold tracking-[0.18em] text-white drop-shadow">
                                {{ service.number }}
                            </span>
                            <span class="absolute right-4 top-4 rounded-full bg-white/95 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-[#8f1028] shadow-sm">
                                Our Service
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            <div class="mb-4 h-[3px] w-11 rounded-full bg-[#f3a51b] transition-all duration-300 group-hover:w-16"></div>

                            <h3 class="text-xl font-extrabold leading-snug text-[#10294b] sm:text-2xl">
                                {{ service.title }}
                            </h3>

                            <p class="mt-3 flex-1 text-sm leading-7 text-slate-600">
                                {{ service.description }}
                            </p>

                            <RouterLink
                                v-if="service.slug"
                                :to="{ name: 'service.detail', params: { slug: service.slug } }"
                                class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-extrabold text-[#8f1028] transition-colors hover:text-[#c17a00]"
                            >
                                Enquire Now
                                <span class="transition-transform group-hover:translate-x-1">→</span>
                            </RouterLink>

                            <span
                                v-else
                                class="mt-6 inline-flex w-fit items-center gap-2 text-sm font-extrabold text-slate-400"
                                title="Service URL is not available"
                            >
                                Enquire Now
                            </span>
                        </div>
                    </article>
                </div>

                <!-- NO SERVICES AVAILABLE -->
                <div
                    v-else
                    class="rounded-2xl border border-[#eee5df] bg-white px-6 py-14 text-center shadow-sm"
                >
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#fff3dc] text-[#8f1028]">

                        <!-- PROFESSIONAL SVG ICON -->
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="h-7 w-7"
                            aria-hidden="true"
                        >
                            <path d="M3 21h18"/>
                            <path d="M5 21V7l7-4 7 4v14"/>
                            <path d="M9 21v-5h6v5"/>
                            <path d="M9 9h.01"/>
                            <path d="M15 9h.01"/>
                            <path d="M9 12h.01"/>
                            <path d="M15 12h.01"/>
                        </svg>

                    </div>

                    <h3 class="text-xl font-extrabold text-[#10294b]">No services available</h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Please check back soon for our available services.
                    </p>
                </div>
            </div>
        </section>

        <!-- CALL TO ACTION -->
        <section class="px-5 pb-16 sm:px-8 lg:pb-20">
            <div class="relative mx-auto w-[92%] overflow-hidden rounded-3xl bg-gradient-to-r from-[#8f1028] via-[#790d23] to-[#510b1b] px-7 py-12 text-white shadow-[0_18px_45px_rgba(103,12,33,0.16)] sm:px-10 sm:py-14 lg:px-16">
                <div class="absolute inset-y-0 right-0 w-1/3 bg-gradient-to-l from-[#f3a51b]/15 to-transparent"></div>
                <div class="absolute right-10 top-1/2 hidden h-56 w-56 -translate-y-1/2 rounded-full border border-white/10 lg:block"></div>

                <div class="relative max-w-3xl">
                    <p class="mb-4 text-xs font-extrabold uppercase tracking-[0.22em] text-[#ffd15c] sm:text-sm">
                        Let's Work Together
                    </p>

                    <h2 class="text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">
                        Looking for the Right Opportunity?
                    </h2>

                    <p class="mt-5 max-w-2xl text-sm leading-7 text-white/85 sm:text-base">
                        Get in touch with our team and let us understand how we can
                        help you move forward.
                    </p>

                    <RouterLink
                        to="/contact"
                        class="mt-8 inline-flex items-center rounded-full bg-white px-7 py-3.5 text-sm font-extrabold text-[#8f1028] shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-[#ffd15c] hover:text-[#10294b]"
                    >
                        Contact Us <span class="ml-3">→</span>
                    </RouterLink>
                </div>
            </div>
        </section>

    </div>
</template>
