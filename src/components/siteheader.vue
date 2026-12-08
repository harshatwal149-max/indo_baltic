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
    <div
        class="fixed inset-x-0 top-0 z-50 w-full"
        style="-webkit-text-size-adjust: 100%; text-size-adjust: 100%;"
    >

        <!-- TOP CONTACT BAR -->
        <div class="h-9 bg-[#092c59] px-3 text-white sm:px-6">
            <div
                class="mx-auto flex h-full max-w-[1450px] items-center justify-between gap-3 whitespace-nowrap text-[10px] font-semibold sm:text-xs"
            >
                <a
                    href="mailto:info@indobaltictrade.lv"
                    class="min-w-0 truncate transition hover:text-[#ffb900]"
                >
                    info@indobaltictrade.lv
                </a>

                <a
                    href="tel:+37128830685"
                    class="shrink-0 transition hover:text-[#ffb900]"
                >
                    +371 28 830 685
                </a>

                <!-- Address: desktop/tablet only -->
                <span class="hidden shrink-0 text-right md:block">
                    Mazā Krasta iela 37A, Riga, Latvia
                </span>
            </div>
        </div>

        <!-- MAIN NAVIGATION -->
        <header class="border-b border-slate-200 bg-white shadow-md">
            <div
                class="mx-auto flex h-[68px] max-w-[1450px] items-center justify-between gap-3 px-3 sm:h-[76px] sm:px-6 lg:px-8"
            >

                <!-- LOGO -->
                <RouterLink
                    to="/"
                    class="flex min-w-0 shrink items-center gap-2"
                    @click="menuOpen = false"
                >
                    <div class="h-9 w-10 shrink-0 sm:h-12 sm:w-16">
                        <svg
                            viewBox="0 0 100 65"
                            class="h-full w-full"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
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
                            class="whitespace-nowrap text-[11px] font-black leading-tight tracking-tight text-[#092c59] min-[380px]:text-sm sm:text-lg lg:text-xl"
                        >
                            INDO-BALTIC TRADE
                        </div>

                        <div class="mt-1 text-[8px] font-bold tracking-[0.3rem] text-[#092c59] sm:text-[10px]">
                            S I A
                        </div>
                    </div>
                </RouterLink>

                <!-- DESKTOP NAVIGATION -->
                <nav class="hidden items-center gap-2 lg:flex">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        class="rounded-lg px-4 py-3 text-[15px] font-bold text-[#092c59] transition duration-200 hover:bg-[#fff7df] hover:text-[#d99c00]"
                        active-class="!bg-[#fff7df] !text-[#d99c00]"
                        exact-active-class="!bg-[#fff7df] !text-[#d99c00]"
                    >
                        {{ link.label }}
                    </RouterLink>
                </nav>

                <!-- DESKTOP CONTACT BUTTON -->
                <RouterLink
                    to="/contact"
                    class="hidden shrink-0 rounded-xl bg-[#ffb900] px-5 py-3 text-sm font-extrabold text-[#092c59] shadow-md transition duration-200 hover:bg-[#092c59] hover:text-white lg:block"
                >
                    Get in Touch →
                </RouterLink>

                <!-- MOBILE / TABLET MENU BUTTON -->
                <button
                    type="button"
                    @click="menuOpen = !menuOpen"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-[#092c59] transition hover:bg-slate-100 lg:hidden"
                    :aria-expanded="menuOpen"
                    aria-label="Toggle navigation menu"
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
                        <path d="M3 6h18 M3 12h18 M3 18h18" />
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
                        <path d="m6 6 12 12 M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <!-- MOBILE DROPDOWN -->
            <div
                v-if="menuOpen"
                class="border-t border-slate-200 bg-white px-4 py-4 shadow-lg lg:hidden"
            >
                <nav class="mx-auto flex max-w-[1450px] flex-col gap-2">
                    <RouterLink
                        v-for="link in navLinks"
                        :key="link.to"
                        :to="link.to"
                        @click="menuOpen = false"
                        class="rounded-lg px-4 py-3 text-base font-bold text-[#092c59] transition hover:bg-[#fff7df] hover:text-[#d99c00]"
                        active-class="!bg-[#fff7df] !text-[#d99c00]"
                        exact-active-class="!bg-[#fff7df] !text-[#d99c00]"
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

    <!-- SPACE RESERVED FOR FIXED HEADER -->
    <div class="h-[104px] sm:h-[112px]"></div>
</template>
