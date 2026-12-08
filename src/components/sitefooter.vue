<script setup>
const navLinks = [
    { label: 'Home', to: '/' },
    { label: 'Services', to: '/services' },
    { label: 'Contact', to: '/contact' },
]
</script>

<template>
    <footer class="bg-[#071e3c] px-5 py-7 text-white">
        <div class="mx-auto grid max-w-[1400px] gap-7 border-b border-white/20 pb-7 md:grid-cols-[240px_1fr] md:items-center">
            <RouterLink to="/" class="flex items-center gap-3">
                <svg viewBox="0 0 24 24" class="h-9 w-9 text-[#ffb900]" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M2 12h20 M12 2a15 15 0 0 1 0 20 M12 2a15 15 0 0 0 0 20"/>
                </svg>
                <div>
                    <div class="text-sm font-black">INDO-BALTIC TRADE</div>
                    <div class="text-[10px] font-bold tracking-[4px]">S I A</div>
                </div>
            </RouterLink>

            <nav class="flex flex-wrap items-center gap-x-5 gap-y-3 text-xs text-slate-200 sm:gap-x-6">
                <RouterLink
                    v-for="link in navLinks"
                    :key="link.to"
                    :to="link.to"
                    class="transition hover:text-[#ffb900]"
                >
                    {{ link.label }}
                </RouterLink>
            </nav>
        </div>

        <div class="mx-auto flex max-w-[1400px] flex-col items-start gap-3 pt-6 text-xs text-slate-300 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
            <span>Mazā Krasta iela 37A, Riga, Latvia</span>
            <a href="mailto:info@indobaltictrade.lv">
                info@indobaltictrade.lv
            </a>
            <a href="tel:+37128830685">
                +371 28 830 685
            </a>
            <span>© {{ new Date().getFullYear() }} Indo-Baltic Trade, SIA. All rights reserved.</span>
        </div>
    </footer>
</template>
