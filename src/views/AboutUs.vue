<script setup>
import { onMounted, ref } from 'vue'

const page = ref(null)
const loading = ref(true)
const errorMessage = ref('')

onMounted(async () => {
    try {
        const response = await fetch('/about-us-data', {
            headers: { Accept: 'application/json' },
            cache: 'no-store',
        })

        if (response.status === 404) {
            errorMessage.value = 'This page is currently unavailable.'
            return
        }

        if (!response.ok) {
            throw new Error('Unable to load About Us.')
        }

        page.value = await response.json()
    } catch {
        errorMessage.value = 'Unable to load About Us. Please refresh and try again.'
    } finally {
        loading.value = false
    }
})
</script>

<template>
    <div class="mx-auto w-[92%] max-w-6xl py-10 sm:py-14">
        <p v-if="loading" role="status" class="text-slate-600">
            Loading About Us…
        </p>

        <p v-else-if="errorMessage" role="alert" class="text-slate-700">
            {{ errorMessage }}
        </p>

        <article v-else-if="page">
            <h1 class="text-4xl font-bold text-[#791027] sm:text-5xl">
                {{ page.title }}
            </h1>

            <img
                v-if="page.banner_url"
                :src="page.banner_url"
                :alt="page.banner_alt || ''"
                class="mt-7 h-auto w-full rounded-xl"
            >

            <p
                v-if="page.intro"
                class="mt-7 max-w-3xl whitespace-pre-line text-lg leading-8 text-slate-700"
            >
                {{ page.intro }}
            </p>
        </article>
    </div>
</template>