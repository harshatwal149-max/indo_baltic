<script setup>
import { ref, onMounted } from 'vue'
import SiteHeader from '../components/siteheader.vue'
import SiteFooter from '../components/sitefooter.vue'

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
            number: String(index + 1).padStart(2, '0'),
            title: service.title ?? service.name ?? 'Service',
            description: service.short_description ?? service.description ?? '',
            image: service.image
                ? `/storage/${String(service.image).replace(/^\/?storage\//, '')}`
                : null,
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
    <div class="min-h-screen bg-white text-slate-800">
        <SiteHeader />

        <!-- Page Hero -->
        <section class="relative overflow-hidden bg-[#092c59] px-5 py-16 text-white sm:py-20 lg:py-24">
            <div class="absolute -right-20 -top-24 h-80 w-80 rounded-full bg-[#ffb900]/10 blur-3xl"></div>

            <div class="relative mx-auto max-w-7xl">
                <p class="mb-5 font-bold uppercase tracking-[4px] text-[#ffb900]">
                    What We Do
                </p>

                <h1 class="max-w-3xl text-4xl font-extrabold leading-tight md:text-6xl">
                    Our Services
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">
                    Connecting Europe and Asia through business, trade, and
                    opportunities. Explore the services that help individuals
                    and businesses move forward.
                </p>

                <div class="mt-8 flex flex-wrap gap-3 text-sm text-blue-100">
                    <RouterLink to="/" class="hover:text-[#ffb900]">Home</RouterLink>
                    <span>/</span>
                    <span class="text-[#ffb900]">Services</span>
                </div>
            </div>
        </section>

        <!-- Services -->
        <section class="px-4 py-12 sm:px-5 sm:py-16 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <div class="mx-auto mb-14 max-w-2xl text-center">
                    <p class="mb-3 font-bold uppercase tracking-[3px] text-[#d99c00]">
                        Our Expertise
                    </p>
                    <h2 class="text-3xl font-extrabold text-[#092c59] md:text-5xl">
                        Solutions That Create Opportunities
                    </h2>
                    <p class="mt-5 leading-7 text-slate-600">
                        We bring together different services under one platform
                        to support your business goals and international journey.
                    </p>
                </div>

                <div v-if="loading" class="py-12 text-center text-slate-500">
                    Loading services...
                </div>

                <div
                    v-else-if="errorMessage"
                    class="rounded-xl border border-red-200 bg-red-50 px-6 py-8 text-center text-red-700"
                >
                    {{ errorMessage }}
                    <button
                        type="button"
                        class="ml-2 font-bold underline"
                        @click="loadServices"
                    >
                        Try again
                    </button>
                </div>

                <div
                    v-else-if="services.length"
                    class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3"
                >
                    <article
                        v-for="service in services"
                        :key="service.id"
                        class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:border-[#ffb900] hover:shadow-xl"
                    >
                        <div class="relative h-48 w-full overflow-hidden bg-slate-100">
                            <img
                                v-if="service.image"
                                :src="service.image"
                                :alt="service.title"
                                loading="lazy"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-[#fff7df] text-5xl"
                            >
                                🌍
                            </div>

                            <span class="absolute right-5 top-4 text-4xl font-extrabold text-white drop-shadow-md">
                                {{ service.number }}
                            </span>
                        </div>

                        <div class="p-5 sm:p-7 lg:p-8">
                            <h3 class="mb-4 text-2xl font-bold text-[#092c59]">
                                {{ service.title }}
                            </h3>

                            <p class="leading-7 text-slate-600">
                                {{ service.description }}
                            </p>

                            <RouterLink
                                to="/contact"
                                class="mt-7 inline-flex items-center gap-2 font-bold text-[#092c59] transition group-hover:text-[#d99c00]"
                            >
                                Enquire Now <span>→</span>
                            </RouterLink>
                        </div>
                    </article>
                </div>

                <div
                    v-else
                    class="rounded-xl border border-slate-200 bg-slate-50 px-6 py-12 text-center"
                >
                    <h3 class="text-xl font-bold text-[#092c59]">No services available</h3>
                    <p class="mt-2 text-slate-600">
                        Please check back soon for our available services.
                    </p>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-[#f7f9fc] px-5 py-20">
            <div class="mx-auto max-w-5xl rounded-2xl bg-[#092c59] px-7 py-14 text-center text-white md:px-16">
                <p class="mb-4 font-bold uppercase tracking-[3px] text-[#ffb900]">
                    Let's Work Together
                </p>
                <h2 class="text-3xl font-extrabold md:text-4xl">
                    Looking for the Right Opportunity?
                </h2>
                <p class="mx-auto mt-5 max-w-2xl leading-7 text-blue-100">
                    Get in touch with our team and let us understand how we can
                    help you move forward.
                </p>
                <RouterLink
                    to="/contact"
                    class="mt-8 inline-block rounded bg-[#ffb900] px-8 py-4 font-bold text-[#092c59] transition hover:bg-white"
                >
                    Contact Us →
                </RouterLink>
            </div>
        </section>

        <SiteFooter />
    </div>
</template>
