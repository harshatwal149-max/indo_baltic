
<script setup>
const navLinks = [
    { label: 'Home', to: '/' },
    { label: 'About Us', to: '/' },
    { label: 'Our Services', to: '/services' },
    { label: 'Contact Us', to: '/contact' },
]
</script>

<template>
    <footer class="bg-[#071e3c] px-5 pb-6 pt-14 text-white sm:px-8 lg:px-10 lg:pt-20">

        <!-- MAIN FOOTER -->
        <div class="mx-auto grid max-w-[1450px] grid-cols-1 gap-10 border-b border-white/20 pb-10 sm:grid-cols-2 lg:grid-cols-4 lg:gap-12">

            <!-- COLUMN 1: LOGO & ABOUT -->
            <div>
                <RouterLink to="/" class="mb-6 inline-flex items-center gap-3">
                    <div class="flex h-12 w-16 shrink-0 items-center">
                        <svg viewBox="0 0 100 65" class="w-full">
                            <path d="M5 43 Q35 -5 95 5 Q45 10 5 43Z" fill="#ffffff"/>
                            <path d="M5 49 Q43 8 95 14 Q45 22 5 49Z" fill="#ffb900"/>
                            <path d="M7 56 Q48 23 86 25 Q44 34 7 56Z" fill="#ffb900"/>
                        </svg>
                    </div>

                    <div>
                        <div class="whitespace-nowrap text-lg font-black tracking-tight sm:text-xl">
                            INDO-BALTIC TRADE
                        </div>
                        <div class="text-xs font-bold tracking-[0.45rem]">
                            S I A
                        </div>
                    </div>
                </RouterLink>

                <p class="max-w-sm text-sm leading-7 text-slate-300">
                    Connecting Europe and Asia through trade, accommodation,
                    digital commerce and practical cross-border services,
                    coordinated from Riga, Latvia.
                </p>

                <div class="mt-6 flex items-center gap-3">
                    <span class="h-1 w-16 bg-[#ffb900]"></span>
                    <span class="text-xs font-semibold tracking-wider text-[#ffb900]">
                        YOUR GROWTH. OUR COMMITMENT.
                    </span>
                </div>
            </div>

            <!-- COLUMN 2: USEFUL LINKS -->
            <div>
                <h3 class="mb-7 text-xl font-bold text-white">
                    Useful Links
                </h3>

                <nav class="flex flex-col gap-5">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.label"
                        :to="link.to"
                        class="flex items-center gap-3 text-sm text-slate-300 transition hover:translate-x-1 hover:text-[#ffb900]"
                    >
                        <span class="text-[#ffb900]">→</span>
                        {{ link.label }}
                    </RouterLink>
                </nav>
            </div>

            <!-- COLUMN 3: CONTACT US -->
            <div>
                <h3 class="mb-7 text-xl font-bold text-white">
                    Contact Us
                </h3>

                <div class="flex flex-col gap-6">

                    <a
                        href="tel:+37128830685"
                        class="flex items-start gap-3 text-sm leading-6 text-slate-300 transition hover:text-[#ffb900]"
                    >
                        <svg class="mt-1 h-5 w-5 shrink-0 text-[#ffb900]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 11.19 18a19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.09 3.18 2 2 0 0 1 4.08 1h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.8a2 2 0 0 1-.45 2.11L8.06 8.94a16 16 0 0 0 6 6l1.31-1.27a2 2 0 0 1 2.11-.45c.9.34 1.84.58 2.8.7a2 2 0 0 1 1.72 2Z"/>
                        </svg>
                        <span>+371 28 830 685</span>
                    </a>

                    <a
                        href="mailto:info@indobaltictrade.lv"
                        class="flex items-start gap-3 break-all text-sm leading-6 text-slate-300 transition hover:text-[#ffb900]"
                    >
                        <svg class="mt-1 h-5 w-5 shrink-0 text-[#ffb900]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-10 6L2 7"/>
                        </svg>
                        <span>info@indobaltictrade.lv</span>
                    </a>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Maz%C4%81+Krasta+iela+37A%2C+Riga%2C+Latvia"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-start gap-3 text-sm leading-6 text-slate-300 transition hover:text-[#ffb900]"
                    >
                        <svg class="mt-1 h-5 w-5 shrink-0 text-[#ffb900]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                        <span>Mazā Krasta iela 37A, Riga, Latvia</span>
                    </a>

                </div>
            </div>

            <!-- COLUMN 4: REACH US -->
            <div>
                <h3 class="mb-7 text-xl font-bold text-white">
                    Reach Us
                </h3>

                <h4 class="mb-3 text-base font-bold text-white">
                    Riga, Latvia
                </h4>

                <a
                    href="https://www.google.com/maps/search/?api=1&query=Maz%C4%81+Krasta+iela+37A%2C+Riga%2C+Latvia"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group block overflow-hidden rounded-lg border border-white/10"
                >
                    <iframe
                        title="Indo-Baltic Trade location in Riga"
                        src="https://maps.google.com/maps?q=Maz%C4%81%20Krasta%20iela%2037A%2C%20Riga%2C%20Latvia&t=&z=14&ie=UTF8&iwloc=&output=embed"
                        class="h-52 w-full border-0 grayscale-[20%] transition group-hover:grayscale-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </a>

                <a
                    href="https://www.google.com/maps/search/?api=1&query=Maz%C4%81+Krasta+iela+37A%2C+Riga%2C+Latvia"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-[#ffb900] transition hover:text-white"
                >
                    View on Google Maps →
                </a>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div class="mx-auto flex max-w-[1450px] flex-col items-center justify-between gap-4 pt-7 text-center text-xs text-slate-400 sm:flex-row sm:text-left">

            <p>
                © {{ new Date().getFullYear() }} Indo-Baltic Trade, SIA. All rights reserved.
            </p>

            <RouterLink
                to="/"
                class="font-semibold text-slate-300 transition hover:text-[#ffb900]"
            >
                Indo-Baltic Trade
            </RouterLink>

        </div>

    </footer>
</template>
