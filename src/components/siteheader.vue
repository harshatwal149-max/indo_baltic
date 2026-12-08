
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
    <div class="relative z-50 w-full">

        <!-- TOP CONTACT BAR -->
        <div class="w-full bg-[#092c59] text-white">
            <div
                class="mx-auto grid w-[92%] max-w-[1450px] grid-cols-2 items-center gap-2 py-2 text-[9px] font-semibold min-[400px]:text-[10px] md:grid-cols-3 md:gap-4 md:text-xs lg:text-sm"
            >
                <!-- EMAIL -->
                <a
                    href="mailto:info@indobaltictrade.lv"
                    class="min-w-0 truncate text-left transition hover:text-[#ffb900]"
                >
                    info@indobaltictrade.lv
                </a>

                <!-- PHONE -->
                <a
                    href="tel:+37128830685"
                    class="whitespace-nowrap text-right transition hover:text-[#ffb900] md:text-center"
                >
                    +371 28 830 685
                </a>

                <!-- LOCATION: TABLET AND ABOVE -->
                <span class="hidden whitespace-nowrap text-right md:block">
                    Mazā Krasta iela 37A, Riga, Latvia
                </span>
            </div>
        </div>

        <!-- MAIN HEADER -->
        <header class="w-full border-b border-slate-100 bg-white shadow-sm">
            <div
                class="mx-auto flex min-h-[68px] w-[92%] max-w-[1450px] items-center justify-between gap-3 py-3 sm:min-h-[76px] sm:gap-5"
            >

                <!-- LOGO -->
                <RouterLink
                    to="/"
                    class="flex min-w-0 shrink items-center gap-2 sm:gap-3"
                    @click="menuOpen = false"
                >
                    <svg
                        viewBox="0 0 100 65"
                        class="h-9 w-12 shrink-0 sm:h-11 sm:w-16 lg:h-12 lg:w-[70px]"
                        fill="none"
                    >
                        <path
                            d="M5 43 Q35 -5 95 5 Q45 10 5 43Z"
                            fill="#092c59"
                        />
                        <path
                            d="M5 49 Q43 8 95 14 Q45 22 5 49Z"
                            fill="#f8b914"
                        />
                        <path
                            d="M7 56 Q48 23 86 25 Q44 34 7 56Z"
                            fill="#f8b914"
                        />
                    </svg>

                    <div class="min-w-0">
                        <div
                            class="whitespace-nowrap text-[11px] font-black leading-tight tracking-tight text-[#092c59] min-[380px]:text-xs sm:text-base md:text-lg lg:text-xl"
                        >
                            INDO-BALTIC TRADE
                        </div>

                        <div
                            class="mt-1 text-[8px] font-bold tracking-[0.3rem] text-[#092c59] sm:text-[10px]"
                        >
                            S I A
                        </div>
                    </div>
                </RouterLink>

                <!-- DESKTOP NAVIGATION -->
                <nav class="hidden items-center gap-4 lg:flex xl:gap-7">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        class="border-b-2 border-transparent px-1 py-3 text-sm font-extrabold text-[#092c59] transition hover:border-[#ffb900] hover:text-[#d99c00] xl:text-base"
                        active-class="!border-[#ffb900] !text-[#d99c00]"
                        exact-active-class="!border-[#ffb900] !text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>
                </nav>

                <!-- DESKTOP CONTACT BUTTON -->
                <RouterLink
                    to="/contact"
                    class="hidden shrink-0 rounded-xl bg-[#ffb900] px-4 py-3 text-xs font-extrabold text-[#092c59] shadow-md transition hover:bg-[#092c59] hover:text-white xl:block xl:px-6 xl:text-sm"
                >
                    Get in Touch →
                </RouterLink>

                <!-- MOBILE / TABLET MENU BUTTON -->
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    :aria-expanded="menuOpen"
                    aria-label="Toggle navigation menu"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#092c59] transition hover:bg-slate-100 sm:h-10 sm:w-10 lg:hidden"
                >
                    <svg
                        v-if="!menuOpen"
                        viewBox="0 0 24 24"
                        class="h-6 w-6 sm:h-7 sm:w-7"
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
                        class="h-6 w-6 sm:h-7 sm:w-7"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="m6 6 12 12 M18 6 6 18"/>
                    </svg>
                </button>
            </div>

            <!-- MOBILE / TABLET DROPDOWN -->
            <div
                v-if="menuOpen"
                class="border-t border-slate-100 bg-white px-4 py-5 shadow-lg lg:hidden"
            >
                <nav
                    class="mx-auto flex w-[92%] max-w-[1450px] flex-col gap-4"
                >
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        @click="menuOpen = false"
                        class="w-fit border-b-2 border-transparent py-1 text-sm font-bold text-[#092c59] transition hover:text-[#d99c00] sm:text-base"
                        active-class="!border-[#ffb900] !text-[#d99c00]"
                        exact-active-class="!border-[#ffb900] !text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>

                    <RouterLink
                        to="/contact"
                        @click="menuOpen = false"
                        class="mt-2 rounded-xl bg-[#ffb900] px-5 py-3 text-center text-sm font-extrabold text-[#092c59] transition hover:bg-[#092c59] hover:text-white"
                    >
                        Get in Touch →
                    </RouterLink>
                </nav>
            </div>
        </header>
    </div>
</template>
