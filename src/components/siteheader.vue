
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
    <!-- FIXED HEADER WRAPPER -->
    <div class="fixed left-0 top-0 z-50 w-full">

        <!-- TOP CONTACT BAR -->
        <div class="bg-[#092c59] px-2 py-2 text-white sm:px-6">
            <div
                class="mx-auto grid max-w-[1450px] grid-cols-[auto_auto_minmax(0,1fr)] items-center gap-x-2 whitespace-nowrap text-[8px] font-medium min-[380px]:text-[9px] sm:flex sm:justify-between sm:gap-5 sm:text-xs"
            >
                <a
                    href="mailto:info@indobaltictrade.lv"
                    class="hover:text-[#ffb900]"
                >
                    info@indobaltictrade.lv
                </a>

                <a
                    href="tel:+37128830685"
                    class="hover:text-[#ffb900]"
                >
                    +371 28 830 685
                </a>

                <span class="truncate text-right sm:whitespace-normal">
                    Mazā Krasta iela 37A, Riga, Latvia
                </span>
            </div>
        </div>

        <!-- MAIN NAVIGATION HEADER -->
        <header class="border-b border-slate-100 bg-white shadow-sm">
            <div
                class="mx-auto flex max-w-[1450px] items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8"
            >

                <!-- LOGO -->
                <RouterLink
                    to="/"
                    class="flex min-w-0 items-center gap-2"
                    @click="menuOpen = false"
                >
                    <div class="flex h-10 w-12 shrink-0 items-center sm:h-12 sm:w-16">
                        <svg viewBox="0 0 100 65" class="w-full">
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
                    </div>

                    <div class="min-w-0">
                        <div
                            class="whitespace-nowrap text-xs font-black leading-5 tracking-tight min-[380px]:text-sm sm:text-lg lg:text-xl"
                        >
                            INDO-BALTIC TRADE
                        </div>

                        <div class="text-[0.625rem] font-bold tracking-[0.3rem]">
                            S I A
                        </div>
                    </div>
                </RouterLink>

                <!-- DESKTOP NAVIGATION -->
                <nav class="hidden items-center gap-5 lg:flex">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        class="border-b-2 border-transparent py-3 text-xs font-bold transition hover:border-[#ffb900] hover:text-[#e6a400]"
                        active-class="!border-[#ffb900] text-[#e6a400]"
                        exact-active-class="!border-[#ffb900] text-[#e6a400]"
                    >
                        {{ link.label }}
                    </RouterLink>
                </nav>

                <!-- DESKTOP CONTACT BUTTON -->
                <RouterLink
                    to="/contact"
                    class="hidden shrink-0 rounded-xl bg-[#ffb900] px-5 py-3 text-xs font-extrabold text-[#092c59] shadow-md transition hover:bg-[#092c59] hover:text-white lg:block"
                >
                    Get in Touch →
                </RouterLink>

                <!-- MOBILE MENU BUTTON -->
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-[#092c59] hover:bg-slate-100 lg:hidden"
                    :aria-expanded="menuOpen"
                    aria-label="Toggle navigation menu"
                >
                    <svg
                        v-if="!menuOpen"
                        viewBox="0 0 24 24"
                        class="h-7 w-7"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="M3 6h18 M3 12h18 M3 18h18" />
                    </svg>

                    <svg
                        v-else
                        viewBox="0 0 24 24"
                        class="h-7 w-7"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path d="m6 6 12 12 M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <!-- MOBILE DROPDOWN MENU -->
            <div
                v-if="menuOpen"
                class="border-t border-slate-100 bg-white px-5 py-5 shadow-lg lg:hidden"
            >
                <nav class="mx-auto flex max-w-[1450px] flex-col gap-4">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        @click="menuOpen = false"
                        class="text-sm font-bold text-[#092c59] hover:text-[#e6a400]"
                        active-class="text-[#e6a400]"
                    >
                        {{ link.label }}
                    </RouterLink>

                    <RouterLink
                        to="/contact"
                        @click="menuOpen = false"
                        class="mt-1 rounded-xl bg-[#ffb900] px-5 py-3 text-center text-sm font-extrabold text-[#092c59]"
                    >
                        Get in Touch →
                    </RouterLink>
                </nav>
            </div>
        </header>
    </div>

    <!-- SPACE RESERVED FOR FIXED HEADER -->
    <div class="h-[100px] sm:h-[104px]"></div>
</template>
