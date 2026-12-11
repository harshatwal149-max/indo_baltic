<script setup>
import { ref, onMounted } from 'vue'

const iconPaths = {
    ship: 'M3 17l2-5h14l2 5-9 4-9-4z M5 12V5h8v7 M13 8h4l2 4 M8 17v.01 M12 18v.01 M16 17v.01',
    bed: 'M3 18V6 M3 14h18v4 M7 14V9h5a3 3 0 0 1 3 3v2 M3 18v2 M21 18v2 M21 14V9',
    cart: 'M3 3h2l2.5 12h11l3-9H6 M9 20h.01 M18 20h.01',
    globe: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M2 12h20 M12 2a15 15 0 0 1 0 20 M12 2a15 15 0 0 0 0 20',
    briefcase: 'M3 7h18v14H3z M8 7V4h8v3 M3 12h18 M10 12v2h4v-2',
    shield: 'M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z M9 12l2 2 4-4',
    headphones: 'M3 14v-3a9 9 0 0 1 18 0v3 M3 14h4v7H5a2 2 0 0 1-2-2v-5z M21 14h-4v7h2a2 2 0 0 0 2-2v-5z',
    chart: 'M3 3v18h18 M7 14l4-4 4 3 6-7 M16 6h5v5',
    handshake: 'M7 11l3-3 4 1 3-1 4 4-7 7-4-3-3 1-5-5 4-4 4 2 M10 8l-3-3-4 4 M17 8l3-3 3 4',
    pin: 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z M12 10a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
    mail: 'M3 5h18v14H3z M3 6l9 7 9-7',
    phone: 'M5 3h4l2 5-3 2a15 15 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z',
    arrow: 'M5 12h14 M13 6l6 6-6 6',
    globeNetwork: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M2 12h20 M12 2a15 15 0 0 1 0 20 M12 2a15 15 0 0 0 0 20',
    facebook: 'M14 8h3V4h-3a5 5 0 0 0-5 5v3H6v4h3v6h4v-6h3l1-4h-4V9a1 1 0 0 1 1-1z',
    linkedin: 'M5 9v11 M5 5v.01 M9 20v-6a4 4 0 0 1 8 0v6 M9 9v11',
    youtube: 'M22 12s0-4-1-5-9-1-9-1-8 0-9 1-1 5-1 5 0 4 1 5 9 1 9 1 8 0 9-1 1-5 1-5z M10 9l5 3-5 3z',
}

const services = ref([])
const servicesLoading = ref(true)
const servicesError = ref(false)

async function loadServices() {
    servicesLoading.value = true
    servicesError.value = false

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
            title: service.title ?? service.name ?? 'Service',
            description: service.short_description ?? service.description ?? '',
            image: service.image
                ? `/storage/${String(service.image).replace(/^\/?storage\//, '')}`
                : null,
            icon: service.icon && iconPaths[service.icon]
                ? service.icon
                : 'briefcase',
        }))
    } catch (error) {
        console.error('Homepage services loading error:', error)
        servicesError.value = true
        services.value = []
    } finally {
        servicesLoading.value = false
    }
}

onMounted(loadServices)

const benefits = [
    { icon: 'globeNetwork', title: 'Global Network', sub: '& Local Expertise' },
    { icon: 'shield', title: 'Transparent', sub: '& Trustworthy' },
    { icon: 'headphones', title: 'Dedicated', sub: 'Support' },
    { icon: 'chart', title: 'Growing', sub: 'Together' },
]

const aboutPoints = [
    { icon: 'handshake', title: 'International', sub: 'Business Bridge' },
    { icon: 'shield', title: 'Professional &', sub: 'Reliable Services' },
    { icon: 'headphones', title: 'Client-Centric', sub: 'Approach' },
    { icon: 'pin', title: 'Based in Riga,', sub: 'Latvia' },
]

const news = [
    {
        title: 'SPS Nuremberg 2026',
        description: 'Meet us at SPS Nuremberg (24–26 Nov 2026).',
        image: 'photo-1497366754035-f200968a6e72',
    },
    {
        title: 'ITCS Frankfurt 2026',
        description: 'Join us at ITCS Frankfurt (27 Nov 2026).',
        image: 'photo-1486406146926-c627a92ad1ab',
    },
    {
        title: 'Baltic Connect 2026',
        description: 'Let’s connect at Vilnius (8 Dec 2026).',
        image: 'photo-1519671482749-fd09be7ccebf',
    },
]

const photo = (id, width = 900) =>
    `https://images.unsplash.com/${id}?auto=format&fit=crop&w=${width}&q=85`


// Homepage Hero Banner — editable from admin
const defaultHero = {
    subtitle: 'Your trusted partner in Europe',
    heading: 'Connecting\nEurope & Asia.',
    highlight: 'Creating Opportunities.',
    description: 'Trade, accommodation, digital commerce and practical cross-border services — coordinated from Latvia.',
    image: photo('photo-1514890547357-a9ee288728e0', 2000),
}

const hero = ref({ ...defaultHero })
const heroLoading = ref(true)

async function loadHeroBanner() {
    try {
        const response = await fetch('/website-settings-data', {
            headers: { Accept: 'application/json' },
            cache: 'no-store',
        })

        if (!response.ok) {
            throw new Error(`Unable to load hero banner (${response.status})`)
        }

        const result = await response.json()
        const settings = result.data ?? result
        const configured = typeof settings.hero_heading === 'string'
            && settings.hero_heading.trim().length > 0

        hero.value = {
            subtitle: configured ? (settings.hero_subtitle ?? '') : defaultHero.subtitle,
            heading: configured ? settings.hero_heading : defaultHero.heading,
            highlight: configured ? (settings.hero_highlight ?? '') : defaultHero.highlight,
            description: configured ? (settings.hero_description ?? '') : defaultHero.description,
            image: settings.hero_image || defaultHero.image,
        }
    } catch (error) {
        console.error('Homepage hero banner loading error:', error)
    } finally {
        heroLoading.value = false
    }
}

function handleHeroImageError() {
    if (hero.value.image !== defaultHero.image) {
        hero.value.image = defaultHero.image
    }
}

onMounted(loadHeroBanner)

</script>

<template>
    <div class="min-h-screen overflow-hidden bg-[#fffdf9] text-[#10294f]">

        <!-- HERO -->
        <section :aria-busy="heroLoading" class="hero-typography relative isolate flex min-h-[500px] items-center overflow-hidden bg-[#fffaf3] sm:min-h-[560px] lg:min-h-[590px]">
            <img
                v-if="!heroLoading"
                :src="hero.image"
                @error="handleHeroImageError"
                alt=""
                class="absolute inset-0 -z-20 h-full w-full object-cover object-top"
            />

            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#fffaf3]/90 via-[#fffaf3]/75 to-[#fffaf3]/55 md:from-[#fffaf3]/75 md:via-[#fffaf3]/30 md:to-transparent"></div>

            <!-- HERO CONTAINER ALIGNED WITH HEADER -->
            <div v-if="!heroLoading" class="mx-auto flex w-[92%] items-center py-20">
                <div class="w-full min-w-0 max-w-[1100px]">

                    <p v-if="hero.subtitle" class="mb-5 text-[13px] font-extrabold uppercase tracking-[0.22em] text-[#94152a] md:text-[15px]">
                        {{ hero.subtitle }}
                    </p>

                    <h1 class="break-words whitespace-pre-line text-[36px] font-bold [font-synthesis:weight] leading-[1.12] tracking-tight text-[#10294f] md:text-[52px] lg:text-[76px]">
                        {{ hero.heading }}
                        <span v-if="hero.highlight" class="mt-1 block font-bold text-[#94152a]">{{ hero.highlight }}</span>
                    </h1>

                    <p v-if="hero.description" class="mt-6 max-w-[720px] whitespace-pre-line break-words text-base font-semibold leading-7 text-[#10294f] md:text-[#26364c] md:text-lg md:leading-8 lg:text-[22px]">
                        {{ hero.description }}
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        <RouterLink
                            to="/services"
                            class="inline-flex items-center gap-3 rounded-full bg-[#94152a] px-7 py-3.5 text-sm font-bold text-white shadow-md transition duration-300 hover:-translate-y-1 hover:bg-[#720d1c] hover:shadow-lg"
                        >
                            Explore Our Services
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path :d="iconPaths.arrow" />
                            </svg>
                        </RouterLink>

                        <RouterLink
                            to="/contact"
                            class="inline-flex items-center rounded-full border-2 border-[#10294f] bg-[#10294f] px-7 py-3.5 text-sm font-bold text-white md:bg-[#10294f]/10 md:text-[#10294f] md:backdrop-blur-sm transition duration-300 hover:bg-[#10294f] hover:text-white"
                        >
                            Contact Us
                        </RouterLink>
                    </div>
                </div>
            </div>
        </section>

        <!-- SERVICES -->
        <section id="services" class="mx-auto max-w-[1550px] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
            <div class="mb-12 flex items-center justify-center gap-5 text-center">
                <div class="hidden h-px flex-1 bg-gradient-to-r from-transparent to-[#e9a126] sm:block"></div>
                <div>
                    <h2 class="text-3xl font-black tracking-tight text-[#10294f] sm:text-4xl">Our Services</h2>
                    <p class="mt-3 text-sm font-medium text-slate-600 sm:text-base">
                        Comprehensive solutions under one roof
                    </p>
                </div>
                <div class="hidden h-px flex-1 bg-gradient-to-l from-transparent to-[#e9a126] sm:block"></div>
            </div>

            <!-- SERVICES LOADING -->
            <div
                v-if="servicesLoading"
                class="grid grid-cols-1 gap-6 min-[480px]:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 lg:gap-6"
            >
                <div
                    v-for="item in 5"
                    :key="item"
                    class="overflow-hidden rounded-2xl border border-[#eee8df] bg-white"
                >
                    <div class="h-48 animate-pulse bg-slate-100 sm:h-52 lg:h-56"></div>
                    <div class="space-y-4 p-6">
                        <div class="mx-auto h-5 w-2/3 animate-pulse rounded bg-slate-100"></div>
                        <div class="h-3 w-full animate-pulse rounded bg-slate-100"></div>
                        <div class="h-3 w-4/5 animate-pulse rounded bg-slate-100"></div>
                    </div>
                </div>
            </div>

            <!-- SERVICES ERROR -->
            <div
                v-else-if="servicesError"
                class="rounded-2xl border border-red-200 bg-red-50 px-6 py-10 text-center"
            >
                <p class="font-semibold text-red-800">
                    Services are temporarily unavailable. Please try again later.
                </p>
                <button
                    type="button"
                    class="mt-5 inline-flex items-center rounded-full bg-[#94152a] px-6 py-3 text-sm font-bold text-white transition hover:bg-[#720d1c]"
                    @click="loadServices"
                >
                    Try Again <span class="ml-2">→</span>
                </button>
            </div>

            <!-- DYNAMIC SERVICES FROM DATABASE -->
            <div
                v-else-if="services.length"
                class="grid grid-cols-1 gap-6 min-[480px]:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 lg:gap-6"
            >
                <article
                    v-for="service in services"
                    :key="service.id"
                    class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#eee8df] bg-white text-center shadow-[0_5px_20px_rgba(16,41,79,0.07)] transition duration-300 hover:-translate-y-2 hover:shadow-[0_15px_35px_rgba(16,41,79,0.13)]"
                >
                    <div class="relative h-48 overflow-hidden bg-[#f5eee8] sm:h-52 lg:h-56">
                        <img
                            v-if="service.image"
                            :src="service.image"
                            :alt="service.title"
                            class="h-full w-full object-cover transition duration-700 group-hover:scale-110"
                            loading="lazy"
                        />

                        <div
                            v-else
                            class="flex h-full w-full items-center justify-center bg-gradient-to-br from-[#fff4df] to-[#f7e5d9]"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                class="h-16 w-16 text-[#94152a]"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path :d="iconPaths[service.icon]" />
                            </svg>
                        </div>
                    </div>

                    <div class="relative flex flex-1 flex-col items-center px-5 pb-7 pt-10 sm:px-5 sm:pb-8">
                        <div class="absolute -top-7 left-1/2 flex h-14 w-14 -translate-x-1/2 items-center justify-center rounded-full border-4 border-white bg-[#94152a] text-white shadow-md">
                            <svg
                                viewBox="0 0 24 24"
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path :d="iconPaths[service.icon]" />
                            </svg>
                        </div>

                        <h3 class="text-lg font-extrabold text-[#10294f]">
                            {{ service.title }}
                        </h3>

                        <p class="mt-3 min-h-[4.5rem] text-sm leading-7 text-slate-600">
                            {{ service.description }}
                        </p>

                        <RouterLink
                            to="/services"
                            class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-extrabold text-[#94152a] transition hover:text-[#e09a19]"
                        >
                            Learn More
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path :d="iconPaths.arrow" />
                            </svg>
                        </RouterLink>
                    </div>
                </article>
            </div>

            <!-- NO SERVICES -->
            <div
                v-else
                class="rounded-2xl border border-[#eee8df] bg-white px-6 py-12 text-center shadow-sm"
            >
                <h3 class="text-xl font-extrabold text-[#10294f]">
                    No services available
                </h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Please check back soon for our available services.
                </p>
            </div>
        </section>

        <!-- ABOUT -->
        <section id="about" class="bg-[#f7f4ef] px-4 py-5 sm:px-6 sm:py-7 lg:px-8 lg:py-9">
            <div class="mx-auto grid w-[92%] grid-cols-1 items-center gap-7 lg:grid-cols-2 lg:gap-10">
                <div class="relative min-h-[300px] overflow-hidden rounded-2xl shadow-[0_12px_35px_rgba(16,41,79,0.12)] sm:min-h-[400px] lg:min-h-[480px]">
                    <img
                        :src="photo('photo-1514890547357-a9ee288728e0', 1200)"
                        alt="Riga historic city waterfront"
                        class="absolute inset-0 h-full w-full object-cover object-center"
                        loading="lazy"
                    />
                </div>

                <div class="flex items-center px-6 py-14 sm:px-10 lg:px-12 xl:px-16">
                    <div class="w-full max-w-2xl">
                        <p class="flex items-center gap-2 text-sm font-extrabold text-[#94152a]">
                            <span class="h-1 w-8 rounded-full bg-[#e9a126]"></span>
                            About Indo-Baltic Trade, SIA
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight tracking-tight text-[#10294f] sm:text-4xl lg:text-[44px]">
                            Your Trusted Partner<br class="hidden sm:block" /> in Europe
                        </h2>

                        <p class="mt-5 text-sm leading-7 text-slate-700 sm:text-base sm:leading-8">
                            We are a Latvia-based company, providing reliable and professional services
                            in international trade, hospitality, e-commerce, immigration and employment.
                            Our goal is to bridge opportunities between Europe and Asia with integrity,
                            expertise and customer focus.
                        </p>

                        <RouterLink
                            to="/contact"
                            class="mt-7 inline-flex items-center gap-2 rounded-full bg-[#94152a] px-6 py-3.5 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-[#720d1c]"
                        >
                            Know More About Us
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path :d="iconPaths.arrow" />
                            </svg>
                        </RouterLink>
                    </div>
                </div>
            </div>
        </section>

        <!-- WHY CHOOSE US -->
        <section class="bg-gradient-to-r from-[#7d1021] via-[#94152a] to-[#7d1021] px-5 py-8 text-white sm:py-9">
            <div class="mx-auto grid w-[92%] grid-cols-2 items-center gap-y-7 md:grid-cols-5 md:gap-0">
                <div class="col-span-2 text-center md:col-span-1 md:pr-6 md:text-left">
                    <h2 class="text-2xl font-black sm:text-3xl">Why Choose Us?</h2>
                    <p class="mt-2 text-sm font-semibold text-white/90">Your Growth. Our Commitment.</p>
                    <div class="mx-auto mt-3 h-1 w-16 rounded-full bg-[#f3b32c] md:mx-0"></div>
                </div>

                <div
                    v-for="benefit in benefits"
                    :key="benefit.title"
                    class="flex min-h-[90px] flex-col items-center justify-center border-white/30 px-3 text-center even:border-l md:border-l md:py-2"
                >
                    <svg viewBox="0 0 24 24" class="h-9 w-9 text-[#ffd15a] sm:h-10 sm:w-10" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path :d="iconPaths[benefit.icon]" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="mt-2 text-sm font-extrabold">{{ benefit.title }}</p>
                    <p class="text-xs font-semibold text-white/90">{{ benefit.sub }}</p>
                </div>
            </div>
        </section>

        <!-- BUSINESS ACROSS BORDERS -->
        <section class="bg-[#f7f4ef] px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">
            <div class="mx-auto grid w-[92%] grid-cols-1 items-center gap-7 lg:grid-cols-2 lg:gap-10">

                <!-- CONTENT LEFT -->
                <div class="flex items-center px-2 py-5 sm:px-5 lg:px-8 xl:px-12">
                    <div class="max-w-2xl">
                        <p class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-[#94152a]">
                            <span class="h-1 w-8 rounded-full bg-[#e9a126]"></span>
                            Connecting markets
                        </p>

                        <h2 class="mt-4 text-3xl font-black leading-tight tracking-tight text-[#10294f] sm:text-4xl lg:text-[42px]">
                            Grow Your Business Across Borders
                        </h2>

                        <p class="mt-5 text-sm leading-7 text-slate-600 sm:text-base sm:leading-8">
                            From international trade to digital solutions, we help you explore new
                            markets and unlock opportunities in Europe and beyond.
                        </p>

                        <RouterLink
                            to="/contact"
                            class="mt-7 inline-flex items-center gap-2 rounded-full bg-[#94152a] px-7 py-3.5 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-[#720d1c]"
                        >
                            Contact Our Team
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path :d="iconPaths.arrow" />
                            </svg>
                        </RouterLink>
                    </div>
                </div>

                <!-- IMAGE RIGHT -->
                <div class="relative min-h-[280px] overflow-hidden rounded-2xl shadow-[0_12px_35px_rgba(16,41,79,0.12)] sm:min-h-[360px] lg:min-h-[430px]">
                    <img
                        :src="photo('photo-1578575437130-527eed3abbec', 1200)"
                        alt="International cargo ship travelling across borders"
                        class="absolute inset-0 h-full w-full object-cover object-center"
                        loading="lazy"
                    />
                </div>

            </div>
        </section>

        <!-- ABOUT HIGHLIGHTS -->
        <section class="border-y border-[#e9e1d7] bg-[#fffdf9] px-5 py-8 sm:px-8 lg:px-12">
            <div class="mx-auto grid max-w-[1250px] grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 lg:gap-4">
                <div
                    v-for="(point, index) in aboutPoints"
                    :key="point.title"
                    class="flex items-center justify-center gap-4 px-3 py-2 text-center sm:justify-start sm:text-left lg:border-l lg:border-[#dfd5c9] lg:first:border-l-0 lg:first:pl-0"
                >
                    <svg viewBox="0 0 24 24" class="h-9 w-9 shrink-0 text-[#94152a]" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path :d="iconPaths[point.icon]" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <p class="text-sm font-semibold leading-5 text-[#10294f] sm:text-base">
                        {{ point.title }}<br />
                        {{ point.sub }}
                    </p>
                </div>
            </div>
        </section>

        <!-- LATEST NEWS & EVENTS -->
        <section id="news" class="mx-auto max-w-[1550px] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
            <div class="mb-10 flex items-center justify-center gap-4">
                <div class="h-px flex-1 bg-gradient-to-r from-transparent to-[#e9a126]"></div>
                <h2 class="text-center text-2xl font-black tracking-tight text-[#10294f] sm:text-3xl">
                    Latest News &amp; Events
                </h2>
                <div class="h-px flex-1 bg-gradient-to-l from-transparent to-[#e9a126]"></div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                <article
                    v-for="item in news"
                    :key="item.title"
                    class="group flex min-h-[190px] overflow-hidden rounded-2xl border border-[#eee8df] bg-white shadow-[0_5px_20px_rgba(16,41,79,0.06)] transition duration-300 hover:-translate-y-1 hover:shadow-lg sm:min-h-[205px] lg:min-h-[215px]"
                >
                    <img
                        :src="photo(item.image, 650)"
                        :alt="item.title"
                        class="w-[40%] shrink-0 object-cover transition duration-500 group-hover:scale-[1.03] sm:w-[42%]"
                        loading="lazy"
                    />

                    <div class="flex min-w-0 flex-1 flex-col items-start justify-center p-5 sm:p-6">
                        <h3 class="text-base font-extrabold leading-snug text-[#10294f] sm:text-lg">
                            {{ item.title }}
                        </h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base sm:leading-7">
                            {{ item.description }}
                        </p>
                        <RouterLink
                            to="/contact"
                            class="mt-4 inline-flex items-center gap-2 text-sm font-extrabold text-[#94152a] transition hover:text-[#e09a19]"
                        >
                            Read More
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                                <path :d="iconPaths.arrow" />
                            </svg>
                        </RouterLink>
                    </div>
                </article>
            </div>
        </section>

    </div>
</template>

<style scoped>
.hero-typography {
    font-family: inherit;
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
    font-synthesis: weight;
}
.hero-typography h1,
.hero-typography h1 span {
    font-family: inherit;
    font-weight: 700;
}
</style>
