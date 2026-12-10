<script setup>
import SiteHeader from './components/siteheader.vue'
import SiteFooter from './components/sitefooter.vue'
</script>

<template>
    <div class="flex min-h-screen flex-col">

        <!-- WEBSITE HEADER -->
        <SiteHeader />

        <!-- MAIN PAGE CONTENT -->
        <main class="w-full flex-1">
            <RouterView />
        </main>

        <!-- WEBSITE FOOTER -->
        <SiteFooter />

    </div>
</template>