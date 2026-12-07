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
    <div class="bg-[#092c59] text-white">
        <div class="mx-auto flex max-w-[1450px] flex-wrap items-center justify-between gap-3 px-5 py-2 text-[11px] font-medium md:px-8">
            <div class="flex flex-wrap items-center gap-x-7 gap-y-2">
                <a href="mailto:info@indobaltictrade.lv">
                    info@indobaltictrade.lv
                </a>
                <a href="tel:+37128830685">
                    +371 28 830 685
                </a>
                <span>Mazā Krasta iela 37A, Riga, Latvia</span>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white shadow-sm">
        <div class="mx-auto flex max-w-[1450px] items-center justify-between gap-5 px-5 py-3 md:px-8">
            <RouterLink to="/" class="flex shrink-0 items-center gap-2" @click="menuOpen = false">
                <div class="flex h-12 w-16 items-center">
                    <svg viewBox="0 0 100 65" class="w-full">
                        <path d="M5 43 Q35 -5 95 5 Q45 10 5 43Z" fill="#092c59"/>
                        <path d="M5 49 Q43 8 95 14 Q45 22 5 49Z" fill="#f8b914"/>
                        <path d="M7 56 Q48 23 86 25 Q44 34 7 56Z" fill="#f8b914"/>
                    </svg>
                </div>
                <div>
                    <div class="whitespace-nowrap text-lg font-black leading-5 tracking-tight md:text-xl">
                        INDO-BALTIC TRADE
                    </div>
                    <div class="text-[10px] font-bold tracking-[5px]">S I A</div>
                </div>
            </RouterLink>

            <nav class="hidden items-center gap-5 xl:flex">
                <RouterLink
                    v-for="link in navLinks"
                    :key="link.to"
                    :to="link.to"
                    class="border-b-2 border-transparent py-3 text-[12px] font-bold transition hover:border-[#ffb900] hover:text-[#e6a400]"
                    active-class="!border-[#ffb900] text-[#e6a400]"
                    exact-active-class="!border-[#ffb900] text-[#e6a400]"
                >
                    {{ link.label }}
                </RouterLink>
            </nav>

            <RouterLink
                to="/contact"
                class="hidden shrink-0 rounded-xl bg-[#ffb900] px-6 py-3 text-xs font-extrabold text-[#092c59] shadow-md transition hover:bg-[#092c59] hover:text-white xl:block"
            >
                Get in Touch →
            </RouterLink>

            <button
                @click="menuOpen = !menuOpen"
                class="xl:hidden"
                aria-label="Toggle menu"
            >
                <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 6h18 M3 12h18 M3 18h18"/>
                </svg>
            </button>
        </div>

        <div v-if="menuOpen" class="border-t bg-white px-6 py-5 xl:hidden">
            <nav class="flex flex-col gap-4">
                <RouterLink
                    v-for="link in navLinks"
                    :key="link.to"
                    :to="link.to"
                    @click="menuOpen = false"
                    class="text-sm font-bold"
                    active-class="text-[#e6a400]"
                >
                    {{ link.label }}
                </RouterLink>
            </nav>
        </div>
    </header>
</template>
