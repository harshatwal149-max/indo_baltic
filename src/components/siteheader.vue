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
    <div class="fixed inset-x-0 top-0 z-50 w-full">

        <!-- TOP CONTACT BAR -->
        <div class="bg-[#092c59] py-2.5 text-white">
            <div
                class="mx-auto grid w-[92%] grid-cols-2 items-center gap-x-3 gap-y-2 text-[11px] font-semibold sm:flex sm:justify-between sm:gap-5 sm:text-xs"
            >
                <!-- EMAIL -->
                <a
                    href="mailto:info@indobaltictrade.lv"
                    class="whitespace-nowrap hover:text-[#ffb900]"
                >
                    info@indobaltictrade.lv
                </a>

                <!-- PHONE -->
                <a
                    href="tel:+37128830685"
                    class="whitespace-nowrap text-right hover:text-[#ffb900] sm:text-center"
                >
                    +371 28 830 685
                </a>

                <!-- ADDRESS -->
                <span
                    class="col-span-2 text-center text-[10px] font-medium sm:col-span-1 sm:text-xs"
                >
                    Mazā Krasta iela 37A, Riga, Latvia
                </span>
            </div>
        </div>

        <!-- MAIN NAVIGATION HEADER -->
        <header class="border-b border-slate-100 bg-white shadow-sm">
            <div
                class="mx-auto flex w-[92%] items-center justify-between gap-3 py-3"
            >
                <!-- LOGO -->
                <RouterLink
                    to="/"
                    class="flex min-w-0 items-center gap-2"
                    @click="menuOpen = false"
                >
                    <div
                        class="flex h-10 w-12 shrink-0 items-center sm:h-12 sm:w-16"
                    >
                        <svg
                            viewBox="0 0 100 65"
                            class="w-full"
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
                    </div>

                    <div class="min-w-0">
                        <div
                            class="whitespace-nowrap text-xs font-black leading-5 tracking-tight min-[380px]:text-sm sm:text-lg lg:text-xl"
                        >
                            INDO-BALTIC TRADE
                        </div>

                        <div
                            class="text-[10px] font-bold tracking-[0.3rem]"
                        >
                            S I A
                        </div>
                    </div>
                </RouterLink>

                <!-- DESKTOP NAVIGATION -->
                <nav class="hidden items-center gap-7 lg:flex">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        class="border-b-2 border-transparent px-1 py-3 text-sm font-extrabold transition hover:border-[#ffb900] hover:text-[#d99c00] xl:text-base"
                        active-class="!border-[#ffb900] !text-[#d99c00]"
                        exact-active-class="!border-[#ffb900] !text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>
                </nav>

                <!-- DESKTOP CONTACT BUTTON -->
                <RouterLink
                    to="/contact"
                    class="hidden shrink-0 rounded-xl bg-[#ffb900] px-5 py-3 text-sm font-extrabold text-[#092c59] shadow-md transition hover:bg-[#092c59] hover:text-white lg:block"
                >
                    Get in Touch →
                </RouterLink>

                <!-- MOBILE MENU BUTTON -->
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-[#092c59] transition hover:bg-slate-100 lg:hidden"
                    :aria-expanded="menuOpen"
                    aria-label="Toggle navigation menu"
                >
                    <!-- MENU ICON -->
                    <svg
                        v-if="!menuOpen"
                        viewBox="0 0 24 24"
                        class="h-7 w-7"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                    >
                        <path d="M3 6h18 M3 12h18 M3 18h18" />
                    </svg>

                    <!-- CLOSE ICON -->
                    <svg
                        v-else
                        viewBox="0 0 24 24"
                        class="h-7 w-7"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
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
                <nav
                    class="mx-auto flex w-[92%] flex-col gap-4"
                >
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        @click="menuOpen = false"
                        class="text-sm font-bold text-[#092c59] transition hover:text-[#d99c00]"
                        active-class="!text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>

                    <RouterLink
                        to="/contact"
                        @click="menuOpen = false"
                        class="mt-1 rounded-xl bg-[#ffb900] px-5 py-3 text-center text-sm font-extrabold text-[#092c59] transition hover:bg-[#092c59] hover:text-white"
                    >
                        Get in Touch →
                    </RouterLink>
                </nav>
            </div>
        </header>
    </div>

    <!-- SPACE RESERVED FOR FIXED HEADER -->
    <div class="h-[116px] sm:h-[104px]"></div>
</template>
