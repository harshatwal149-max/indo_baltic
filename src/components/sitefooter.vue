<script setup>
import { ref, onMounted, computed } from 'vue'

const logoUrl = ref('')
const copyrightText = ref('')
const footerDescription = ref('')
const footerTagline = ref('')
const footerLinks = ref([])
const footerPhone = ref('')
const footerEmail = ref('')
const footerAddress = ref('')
const footerMapUrl = ref('')
const footerSocialLinks = ref({})

const defaultDescription =
    'Connecting Europe and Asia through trade, accommodation, digital commerce and practical cross-border services, coordinated from Riga, Latvia.'

const defaultTagline = 'YOUR GROWTH. OUR COMMITMENT.'

const defaultLinks = [
    { label: 'Home', url: '/' },
    { label: 'About Us', url: '/about-us' },
    { label: 'Our Services', url: '/services' },
    { label: 'Contact Us', url: '/contact' },
]

const internalPath = (url) => {
    const value = String(url || '/').trim()
    if (/^\/(?!\/)/.test(value)) return value.replace(/^\/about\/?$/, '/about-us')
    return null
}

const phoneLink = computed(() => {
    return footerPhone.value
        ? `tel:${footerPhone.value.replace(/[\s()-]/g, '')}`
        : ''
})

const emailLink = computed(() => {
    return footerEmail.value
        ? `mailto:${footerEmail.value}`
        : ''
})

const mapLink = computed(() => {
    return footerMapUrl.value || ''
})

const mapEmbedUrl = computed(() => {
    const url = footerMapUrl.value

    if (!url) {
        return ''
    }

    // Use Google Maps embed URL directly.
    if (url.includes('output=embed') || url.includes('/embed')) {
        return url
    }

    // Convert Google Maps search URLs into embed URLs.
    try {
        const parsedUrl = new URL(url)

        const query = parsedUrl.searchParams.get('query')
            || parsedUrl.searchParams.get('q')

        if (query) {
            return `https://maps.google.com/maps?q=${encodeURIComponent(query)}&output=embed`
        }
    } catch (error) {
        console.error('Invalid Google Maps URL:', error)
    }

    return url
})

const socialLinks = computed(() => {
    return Object.entries(footerSocialLinks.value || {})
        .filter(([, url]) => typeof url === 'string' && url.trim() !== '')
})

const hasContactInformation = computed(() => {
    return Boolean(
        footerPhone.value ||
        footerEmail.value ||
        footerAddress.value
    )
})

onMounted(async () => {
    try {
        const response = await fetch('/website-settings-data', {
            cache: 'no-store'
        })

        if (!response.ok) {
            throw new Error('Unable to load website settings')
        }

        const settings = await response.json()

        logoUrl.value = settings.logo || ''
        copyrightText.value = settings.copyright_text || ''

        footerDescription.value = settings.footer_description || ''
        footerTagline.value = settings.footer_tagline || ''

        footerLinks.value = Array.isArray(settings.footer_links)
            ? settings.footer_links
            : []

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
    <footer class="relative overflow-hidden bg-gradient-to-br from-[#8f1028] via-[#790d23] to-[#520b1b] px-5 pb-3 pt-7 text-white sm:px-8 lg:px-10 lg:pt-7">

        <!-- Brand accent -->
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#f7a51b] via-[#ffd15c] to-[#188044]"></div>

        <!-- MAIN FOOTER -->
        <div
            class="mx-auto grid w-full w-[92%] grid-cols-1 items-start gap-x-6 gap-y-6 border-b border-white/20 pb-5 sm:grid-cols-2 lg:grid-cols-[1.1fr_0.85fr_1.1fr_1fr] lg:gap-x-3 lg:gap-y-5 xl:gap-x-6"
        >

            <!-- COLUMN 1: LOGO & ABOUT -->
            <div class="min-w-0">

                <RouterLink to="/" class="mb-4 inline-flex items-center rounded-sm bg-white px-3 py-2">
                    <img
                        v-if="logoUrl"
                        :src="logoUrl"
                        alt="Indo-Baltic Trade"
                        class="h-auto max-h-10 w-auto max-w-[220px] object-contain"
                    />
                </RouterLink>

                <p class="max-w-sm text-sm leading-6 text-white/85">
                    {{ footerDescription || defaultDescription }}
                </p>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span class="h-1 w-12 shrink-0 rounded-full bg-[#ffbf2f]"></span>

                    <span class="text-[11px] font-bold tracking-[0.12em] text-[#ffd15c]">
                        {{ footerTagline || defaultTagline }}
                    </span>
                </div>

                <!-- Social Media Links -->
                <div v-if="socialLinks.length" class="mt-4 flex flex-wrap items-center gap-4">
                    <a
                        v-for="[platform, url] in socialLinks"
                        :key="platform"
                        :href="url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-sm font-semibold capitalize text-white/85 transition-colors hover:text-[#ffd15c]"
                    >
                        {{ platform }}
                    </a>
                </div>

            </div>

            <!-- COLUMN 2: USEFUL LINKS -->
            <div class="min-w-0">

                <h3 class="mb-3 text-lg font-extrabold text-white">
                    Useful Links
                </h3>

                <nav class="flex flex-col gap-2.5">

                    <template v-for="(link, index) in (footerLinks.length ? footerLinks : defaultLinks)" :key="index">
                        <RouterLink v-if="internalPath(link.url)" :to="internalPath(link.url)" class="group flex items-center gap-2.5 text-sm text-white/85 hover:text-[#ffd15c]">
                            <span class="text-[#ffc12e]">→</span>{{ link.label }}
                        </RouterLink>
                        <a v-else :href="link.url" class="group flex items-center gap-2.5 text-sm text-white/85 hover:text-[#ffd15c]">
                            <span class="text-[#ffc12e]">→</span>{{ link.label }}
                        </a>
                    </template>

                </nav>

            </div>

            <!-- COLUMN 3: CONTACT US -->
            <div v-if="hasContactInformation" class="min-w-0">

                <h3 class="mb-3 text-lg font-extrabold text-white">
                    Contact Us
                </h3>

                <div class="flex flex-col gap-3">

                    <!-- Phone -->
                    <a
                        v-if="footerPhone"
                        :href="phoneLink"
                        class="group flex items-start gap-3 text-sm leading-6 text-white/85 transition-colors hover:text-[#ffd15c]"
                    >
                        <svg class="mt-1 h-5 w-5 shrink-0 text-[#ffc12e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.09 3.18 2 2 0 0 1 4.08 1h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.06 8.94a16 16 0 0 0 6 6l1.31-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.58 2.8.7a2 2 0 0 1 1.72 2Z"/>
                        </svg>

                        <span>{{ footerPhone }}</span>
                    </a>

                    <!-- Email -->
                    <a
                        v-if="footerEmail"
                        :href="emailLink"
                        class="flex items-start gap-3 break-all text-sm leading-6 text-white/85 transition-colors hover:text-[#ffd15c]"
                    >
                        <svg class="mt-1 h-5 w-5 shrink-0 text-[#ffc12e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-10 6L2 7"/>
                        </svg>

                        <span>{{ footerEmail }}</span>
                    </a>

                    <!-- Address -->
                    <a
                        v-if="footerAddress"
                        :href="mapLink || undefined"
                        :target="mapLink ? '_blank' : undefined"
                        :rel="mapLink ? 'noopener noreferrer' : undefined"
                        class="flex items-start gap-3 text-sm leading-6 text-white/85 transition-colors hover:text-[#ffd15c]"
                    >
                        <svg class="mt-1 h-5 w-5 shrink-0 text-[#ffc12e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>

                        <span>{{ footerAddress }}</span>
                    </a>

                </div>

            </div>

            <!-- COLUMN 4: REACH US -->
            <div v-if="footerMapUrl" class="min-w-0">

                <h3 class="mb-3 text-lg font-extrabold text-white">
                    Reach Us
                </h3>

                <h4
                    v-if="footerAddress"
                    class="mb-2 text-sm font-bold text-white"
                >
                    {{ footerAddress.split(',').slice(-2).join(',').trim() }}
                </h4>

                <div class="footer-map-frame">
                    <iframe
                        title="Indo-Baltic Trade location"
                        :src="mapEmbedUrl"
                        class="footer-map-iframe"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>

                <a
                    :href="mapLink"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-2 inline-flex items-center gap-2 text-sm font-bold text-[#ffd15c] transition-colors hover:text-white"
                >
                    View on Google Maps <span aria-hidden="true">→</span>
                </a>

            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="mx-auto flex w-full w-[92%] flex-col items-center justify-between gap-2 pt-3 text-center text-xs text-white/70 sm:flex-row sm:text-left">

            <p>
                © {{ new Date().getFullYear() }}
                {{ copyrightText || 'Indo-Baltic Trade, SIA. All rights reserved.' }}
            </p>

            <RouterLink
                to="/"
                class="font-semibold text-white/85 transition-colors hover:text-[#ffd15c]"
            >
                Indo-Baltic Trade
            </RouterLink>

        </div>

        <!-- Subtle Latvian green finishing accent -->
        <div class="pointer-events-none absolute bottom-0 right-0 h-1 w-1/3 bg-gradient-to-l from-[#188044]/90 to-transparent"></div>

    </footer>
</template>

<style scoped>
.footer-map-frame {
    position: relative;
    width: 100%;
    height: 160px;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 8px;
    box-sizing: border-box;
}
.footer-map-frame > .footer-map-iframe {
    position: absolute;
    inset: 0;
    display: block;
    width: 100% !important;
    height: 100% !important;
    max-width: none;
    max-height: none;
    border: 0;
    margin: 0;
    padding: 0;
}
@media (min-width: 1024px) {
    .footer-map-frame { height: 180px; }
}
</style>
