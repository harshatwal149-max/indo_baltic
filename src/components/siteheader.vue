<script setup>
import { ref, onMounted, computed } from 'vue'

const menuOpen = ref(false)
const logoUrl = ref('')
const websiteName = ref('')
const websiteTagline = ref('')

const footerPhone = ref('')
const footerEmail = ref('')     
const footerAddress = ref('')
const footerMapUrl = ref('')
const footerSocialLinks = ref({})

const navLinks = [
    { label: 'Home', to: '/' },
    { label: 'About Us', to: '/about-us' },
    { label: 'Services', to: '/services' },
    { label: 'Contact', to: '/contact' },
]

const phoneLink = computed(() => {
    const phone = footerPhone.value || '+371 28 830 685'
    return `tel:${phone.replace(/[\s()-]/g, '')}`
})

const emailLink = computed(() => {
    return `mailto:${footerEmail.value || 'info@indobaltictrade.lv'}`
})

const mapLink = computed(() => {
    return footerMapUrl.value ||
        'https://www.google.com/maps/search/?api=1&query=Maz%C4%81+Krasta+iela+37A%2C+Riga%2C+Latvia'
})

const socialLinks = computed(() => {
    return Object.entries(footerSocialLinks.value || {})
        .filter(([, url]) => typeof url === 'string' && url.trim() !== '')
})

onMounted(async () => {
    try {
        const response = await fetch('/website-settings-data', {
            cache: 'no-store',
        })

        if (!response.ok) {
            throw new Error('Unable to load website settings')
        }

        const settings = await response.json()

        websiteName.value = settings.website_name || ''
        websiteTagline.value = settings.website_tagline || ''

        logoUrl.value = settings.logo || ''

        footerPhone.value = settings.footer_phone || ''
        footerEmail.value = settings.footer_email || ''
        footerAddress.value = settings.footer_address || ''
        footerMapUrl.value = settings.footer_map_url || ''

        footerSocialLinks.value =
            settings.footer_social_links &&
            typeof settings.footer_social_links === 'object'
                ? settings.footer_social_links
                : {}

    } catch (error) {
        console.error('Website settings loading error:', error)
    }
})
</script>

<template>
    <!-- FIXED HEADER -->
    <div class="fixed inset-x-0 top-0 z-[1000] w-full">

        <!-- TOP INFORMATION BAR -->
        <div class="bg-gradient-to-r from-[#f28b13] via-[#a51b27] to-[#790d20] text-white">
            <div class="mx-auto flex min-h-[40px] w-[94%] w-[92%] items-center justify-between gap-3 py-2">

                <!-- CONTACT DETAILS -->
                <div class="flex min-w-0 flex-1 flex-wrap items-center gap-x-5 gap-y-2 text-[10px] font-semibold sm:text-[11px] lg:gap-x-6">

                    <!-- EMAIL -->
                    <a
                        :href="emailLink"
                        class="flex min-w-0 items-center gap-1.5 transition hover:text-[#ffe3a1]"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                        <span class="truncate">
                            {{ footerEmail || 'info@indobaltictrade.lv' }}
                        </span>
                    </a>

                    <!-- PHONE -->
                    <a
                        :href="phoneLink"
                        class="flex shrink-0 items-center gap-1.5 transition hover:text-[#ffe3a1]"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.09 5.18 2 2 0 0 1 5.08 3h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.79a2 2 0 0 1-.45 2.11L9.05 10.9a16 16 0 0 0 4.05 4.05l1.28-1.27a2 2 0 0 1 2.11-.45c.89.34 1.83.57 2.79.69A2 2 0 0 1 22 16.92Z"/>
                        </svg>

                        <span>{{ footerPhone || '+371 28 830 685' }}</span>
                    </a>

                    <!-- LOCATION -->
                    <a
                        :href="mapLink"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hidden items-center gap-1.5 transition hover:text-[#ffe3a1] sm:flex"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>

                        <span>{{ footerAddress || 'Mazā Krasta iela 37A, Riga, Latvia' }}</span>
                    </a>

                </div>

                <!-- SOCIAL ICONS -->
                <div class="hidden shrink-0 items-center gap-3 sm:flex">

                    <a
                        v-for="[platform, url] in socialLinks"
                        :key="platform"
                        :href="url"
                        target="_blank"
                        rel="noopener noreferrer"
                        :aria-label="platform"
                        :title="platform"
                        class="flex h-5 w-5 items-center justify-center text-white transition hover:text-[#ffe3a1]"
                    >

                        <!-- FACEBOOK -->
                        <svg
                            v-if="platform.toLowerCase() === 'facebook'"
                            viewBox="0 0 24 24"
                            class="h-3.5 w-3.5"
                            fill="currentColor"
                        >
                            <path d="M13.5 21v-8.2h2.8l.4-3.2h-3.2v-2c0-.9.3-1.5 1.6-1.5h1.7V3.2c-.3 0-1.3-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.3v2.3H7.3v3.2h2.8V21h3.4Z"/>
                        </svg>

                        <!-- LINKEDIN -->
                        <svg
                            v-else-if="platform.toLowerCase() === 'linkedin'"
                            viewBox="0 0 24 24"
                            class="h-3.5 w-3.5"
                            fill="currentColor"
                        >
                            <path d="M5.2 3.5a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM3.5 9h3.4v11.5H3.5V9Zm5.5 0h3.3v1.6h.1a3.6 3.6 0 0 1 3.2-1.8c3.4 0 4 2.2 4 5.1v6.6h-3.4v-5.9c0-1.4 0-3.1-1.9-3.1s-2.1 1.5-2.1 3v6h-3.4V9Z"/>
                        </svg>

                        <!-- YOUTUBE -->
                        <svg
                            v-else-if="platform.toLowerCase() === 'youtube'"
                            viewBox="0 0 24 24"
                            class="h-4 w-4"
                            fill="currentColor"
                        >
                            <path d="M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.8 15.2V8.8l5.6 3.2-5.6 3.2Z"/>
                        </svg>

                        <!-- OTHER SOCIAL PLATFORMS -->
                        <span
                            v-else
                            class="text-[10px] font-bold uppercase"
                        >
                            {{ platform.slice(0, 2) }}
                        </span>

                    </a>

                </div>
            </div>
        </div>

        <!-- MAIN HEADER -->
        <header class="mt-4 border-b border-slate-200/80 bg-white shadow-[0_2px_12px_rgba(15,23,42,0.04)]">
            <div class="relative mx-auto flex min-h-[86px] w-[94%] w-[92%] items-center justify-between gap-4">

                <!-- LOGO LEFT -->
                <RouterLink
                    to="/"
                    class="relative z-10 flex min-w-0 shrink items-center gap-3"
                    @click="menuOpen = false"
                >
                    <img
                        v-if="logoUrl"
                        :key="logoUrl"
                        :src="logoUrl"
                        alt="Indo-Baltic Trade SIA"
                        class="h-auto max-h-12 w-auto object-contain sm:max-h-14 lg:max-h-[62px]"
                    />

                    <!-- WEBSITE NAME AND TAGLINE -->
                    <div
                        v-if="websiteName || websiteTagline"
                        class="flex min-w-0 flex-col"
                    >
                        <span
                            v-if="websiteName"
                            class="text-sm font-bold leading-tight text-slate-800 sm:text-base lg:text-lg"
                        >
                            {{ websiteName }}
                        </span>

                        <span
                            v-if="websiteTagline"
                            class="mt-1 text-[10px] leading-tight text-slate-500 sm:text-xs"
                        >
                            {{ websiteTagline }}
                        </span>
                    </div>
                </RouterLink>

                <!-- DESKTOP NAVIGATION EXACT CENTER -->
                <nav class="absolute left-1/2 hidden -translate-x-1/2 items-center justify-center gap-10 lg:flex xl:gap-12">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        class="relative whitespace-nowrap py-3 text-[15px] font-semibold text-slate-600 transition-colors duration-200 hover:text-[#94152a] after:absolute after:bottom-0 after:left-0 after:h-[3px] after:w-0 after:rounded-full after:bg-[#e6a323] after:transition-all after:duration-300 hover:after:w-full"
                        active-class="!text-[#94152a] after:!w-full"
                        exact-active-class="!text-[#94152a] after:!w-full"
                    >
                        {{ link.label }}
                    </RouterLink>
                </nav>

                <!-- RIGHT CTA -->
                <RouterLink
                    to="/contact"
                    class="relative z-10 hidden shrink-0 items-center gap-3 rounded-lg bg-[#94152a] px-6 py-3 text-sm font-bold text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#720d1c] hover:shadow-md lg:inline-flex"
                >
                    Get in Touch
                    <span class="text-lg leading-none text-[#f5c45b]">→</span>
                </RouterLink>

                <!-- MOBILE MENU BUTTON -->
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen"
                    aria-label="Toggle navigation menu"
                    class="relative z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-[#94152a] transition hover:border-[#94152a] hover:bg-red-50 lg:hidden"
                >
                    <svg
                        v-if="!menuOpen"
                        viewBox="0 0 24 24"
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M3 6h18M3 12h18M3 18h18"/>
                    </svg>

                    <svg
                        v-else
                        viewBox="0 0 24 24"
                        class="h-6 w-6"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            <!-- MOBILE NAVIGATION -->
            <div
                v-if="menuOpen"
                class="border-t border-slate-100 bg-white px-[3%] py-4 shadow-lg lg:hidden"
            >
                <nav class="mx-auto flex w-full w-[92%] flex-col gap-1">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        @click="menuOpen = false"
                        class="flex items-center justify-between rounded-lg px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-red-50 hover:text-[#94152a]"
                        active-class="bg-red-50 !text-[#94152a]"
                        exact-active-class="bg-red-50 !text-[#94152a]"
                    >
                        {{ link.label }}
                        <span class="text-[#e6a323]">→</span>
                    </RouterLink>

                    <RouterLink
                        to="/contact"
                        @click="menuOpen = false"
                        class="mt-3 flex items-center justify-center gap-2 rounded-lg bg-[#94152a] px-5 py-3 text-center text-sm font-bold text-white transition hover:bg-[#720d1c]"
                    >
                        Get in Touch
                        <span class="text-[#f5c45b]">→</span>
                    </RouterLink>
                </nav>
            </div>
        </header>
    </div>

    <!-- HEADER CONTENT SPACING -->
    <div class="h-[118px] w-full sm:h-[126px] lg:h-[142px]"></div>
</template>
