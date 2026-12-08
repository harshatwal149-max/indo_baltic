<script setup>
import SiteHeader from './components/siteheader.vue'
import SiteFooter from './components/sitefooter.vue'
</script>

<template>
    <SiteHeader />

    <main>
        <RouterView />
    </main>

    <SiteFooter />
</template>
