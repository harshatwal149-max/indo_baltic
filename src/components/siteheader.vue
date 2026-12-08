
<script setup>
import { ref } from 'vue'

const menuOpen = ref(false)

const navLinks = [
    { label: 'Home', to: '/' },
    { label: 'Services', to: '/services' },
    { label: 'Contact', to: '/contact' },
]
</script>

<template>
    <div class="fixed inset-x-0 top-0 z-50 w-full">

        <!-- TOP CONTACT BAR -->
        <div class="bg-[#092c59] px-3 py-2 text-white sm:px-6">
            <div class="mx-auto flex max-w-[1450px] items-center justify-between gap-2 text-[10px] font-semibold sm:text-xs">

                <a
                    href="mailto:info@indobaltictrade.lv"
                    class="min-w-0 truncate hover:text-[#ffb900]"
                >
                    info@indobaltictrade.lv
                </a>

                <a
                    href="tel:+37128830685"
                    class="shrink-0 whitespace-nowrap hover:text-[#ffb900]"
                >
                    +371 28 830 685
                </a>

                <span class="hidden shrink-0 whitespace-nowrap lg:block">
                    Mazā Krasta iela 37A, Riga, Latvia
                </span>
            </div>
        </div>

        <!-- MAIN HEADER -->
        <header class="border-b border-slate-200 bg-white shadow-sm">
            <div class="mx-auto flex min-h-[64px] max-w-[1450px] items-center justify-between gap-2 px-3 py-2 sm:min-h-[76px] sm:px-6 lg:px-8">

                <!-- LOGO -->
                <RouterLink
                    to="/"
                    class="flex min-w-0 items-center gap-2"
                    @click="menuOpen = false"
                >
                    <div class="h-9 w-11 shrink-0 sm:h-12 sm:w-16">
                        <svg
                            viewBox="0 0 100 65"
                            class="h-full w-full"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path d="M5 43 Q35 -5 95 5 Q45 10 5 43Z" fill="#092c59"/>
                            <path d="M5 49 Q43 8 95 14 Q45 22 5 49Z" fill="#f8b914"/>
                            <path d="M7 56 Q48 23 86 25 Q44 34 7 56Z" fill="#f8b914"/>
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <div class="whitespace-nowrap text-[clamp(11px,2vw,20px)] font-black leading-tight tracking-tight text-[#092c59]">
                            INDO-BALTIC TRADE
                        </div>
                        <div class="mt-0.5 text-[9px] font-bold tracking-[0.3rem] text-[#092c59] sm:text-[10px]">
                            S I A
                        </div>
                    </div>
                </RouterLink>

                <!-- DESKTOP NAV -->
                <nav class="hidden items-center gap-2 xl:flex">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        class="rounded-lg px-4 py-3 text-[15px] font-bold text-[#092c59] transition hover:bg-[#fff7df] hover:text-[#d99c00]"
                        active-class="!bg-[#fff7df] !text-[#d99c00]"
                        exact-active-class="!bg-[#fff7df] !text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>
                </nav>

                <!-- DESKTOP BUTTON -->
                <RouterLink
                    to="/contact"
                    class="hidden shrink-0 rounded-xl bg-[#ffb900] px-5 py-3 text-sm font-extrabold text-[#092c59] shadow-md transition hover:bg-[#092c59] hover:text-white xl:block"
                >
                    Get in Touch →
                </RouterLink>

                <!-- MOBILE MENU BUTTON -->
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#092c59] hover:bg-slate-100 xl:hidden"
                    :aria-expanded="menuOpen"
                    aria-label="Toggle navigation menu"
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
                        <path d="M3 6h18 M3 12h18 M3 18h18"/>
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
                        <path d="m6 6 12 12 M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            <!-- MOBILE MENU -->
            <div
                v-if="menuOpen"
                class="border-t border-slate-200 bg-white px-4 py-4 shadow-lg xl:hidden"
            >
                <nav class="mx-auto flex max-w-[1450px] flex-col gap-2">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        @click="menuOpen = false"
                        class="rounded-lg px-4 py-3 text-base font-bold text-[#092c59] hover:bg-[#fff7df] hover:text-[#d99c00]"
                        active-class="!bg-[#fff7df] !text-[#d99c00]"
                        exact-active-class="!bg-[#fff7df] !text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>

                    <RouterLink
                        to="/contact"
                        @click="menuOpen = false"
                        class="mt-2 rounded-xl bg-[#ffb900] px-5 py-3 text-center text-sm font-extrabold text-[#092c59]"
                    >
                        Get in Touch →
                    </RouterLink>
                </nav>
            </div>
        </header>
    </div>

    <!-- FIXED HEADER SPACING -->
    <div class="h-[104px] sm:h-[112px]"></div>
</template>
