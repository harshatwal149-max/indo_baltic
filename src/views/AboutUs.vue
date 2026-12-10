<script setup>
import { computed, onMounted, ref } from 'vue'

const page = ref(null)
const loading = ref(true)
const errorMessage = ref('')

const hasIntroduction = computed(() => {
    return Boolean(
        page.value?.intro_subtitle ||
        page.value?.intro_heading ||
        page.value?.intro ||
        page.value?.intro_image_url
    )
})

const sections = computed(() => {
    const items = page.value?.sections

    if (!Array.isArray(items)) {
        return []
    }

    return items.filter(section =>
        section.subtitle ||
        section.heading ||
        section.body ||
        section.image_url
    )
})

onMounted(async () => {
    try {
        const response = await fetch('/about-us-data', {
            headers: {
                Accept: 'application/json',
            },
            cache: 'no-store',
        })

        if (response.status === 404) {
            errorMessage.value =
                'This page is currently unavailable.'
            return
        }

        if (!response.ok) {
            throw new Error('Unable to load About Us.')
        }

        page.value = await response.json()

    } catch {
        errorMessage.value =
            'Unable to load About Us. Please refresh and try again.'

    } finally {
        loading.value = false
    }
})
</script>

<template>

    <div class="about-page">

        <!-- LOADING STATE -->

        <div
            v-if="loading"
            class="about-state"
            role="status"
        >
            <div class="about-spinner"></div>

            <p>Loading About Us…</p>
        </div>

        <!-- ERROR STATE -->

        <div
            v-else-if="errorMessage"
            class="about-state"
            role="alert"
        >
            <h2>About Us</h2>

            <p>{{ errorMessage }}</p>

            <RouterLink
                to="/"
                class="about-home-button"
            >
                Back to Home
            </RouterLink>
        </div>

        <!-- ABOUT US PAGE -->

        <article v-else-if="page">

            <!-- PAGE HERO BANNER -->

            <section
                class="about-hero"
                :class="{
                    'about-hero-with-image': page.banner_url
                }"
            >

                <img
                    v-if="page.banner_url"
                    :src="page.banner_url"
                    :alt="page.banner_alt || ''"
                    class="about-hero-image"
                    fetchpriority="high"
                >

                <div class="about-hero-overlay"></div>

                <div class="about-container about-hero-content">

                    <h1>
                        {{ page.banner_heading || page.title || 'About Us' }}
                    </h1>

                    <p
                        v-if="page.banner_subtitle"
                        class="about-hero-description"
                    >
                        {{ page.banner_subtitle }}
                    </p>

                    <!-- BREADCRUMB -->

                    <nav
                        class="about-breadcrumb"
                        aria-label="Breadcrumb"
                    >
                        <RouterLink to="/">
                            Home
                        </RouterLink>

                        <span aria-hidden="true">/</span>

                        <span aria-current="page">
                            {{ page.title || 'About Us' }}
                        </span>
                    </nav>

                </div>

            </section>

            <!-- COMPANY INTRODUCTION -->

            <section
                v-if="hasIntroduction"
                class="about-section about-introduction"
            >

                <div class="about-container">

                    <div
                        class="about-content-grid"
                        :class="{
                            'about-full-width': !page.intro_image_url,
                            'about-image-only': !(
                                page.intro_subtitle ||
                                page.intro_heading ||
                                page.intro
                            )
                        }"
                    >

                        <!-- LEFT SIDE CONTENT -->

                        <div
                            v-if="
                                page.intro_subtitle ||
                                page.intro_heading ||
                                page.intro
                            "
                            class="about-text-content"
                        >

                            <div
                                v-if="page.intro_subtitle"
                                class="about-eyebrow"
                            >
                                <span class="about-accent-line"></span>

                                {{ page.intro_subtitle }}
                            </div>

                            <h2
                                v-if="page.intro_heading"
                                class="about-section-heading"
                            >
                                {{ page.intro_heading }}
                            </h2>

                            <div
                                v-if="page.intro"
                                class="about-description"
                            >
                                {{ page.intro }}
                            </div>

                        </div>

                        <!-- RIGHT SIDE IMAGE -->

                        <div
                            v-if="page.intro_image_url"
                            class="about-image-wrapper"
                        >

                            <div class="about-image-frame">

                                <img
                                    :src="page.intro_image_url"
                                    :alt="page.intro_image_alt || ''"
                                    class="about-content-image"
                                    decoding="async"
                                >

                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <!-- DYNAMIC PAGE SECTIONS -->

            <section
                v-for="(section, index) in sections"
                :key="section.id || index"
                class="about-section about-dynamic-section"
                :class="{
                    'about-section-alt':
                        (index + (hasIntroduction ? 1 : 0)) % 2 === 1
                }"
            >

                <div class="about-container">

                    <div
                        class="about-content-grid"
                        :class="{
                            'about-image-left':
                                section.image_url &&
                                section.image_position === 'left',

                            'about-full-width':
                                !section.image_url,

                            'about-image-only': !(
                                section.subtitle ||
                                section.heading ||
                                section.body
                            )
                        }"
                    >

                        <!-- SECTION CONTENT -->

                        <div
                            v-if="
                                section.subtitle ||
                                section.heading ||
                                section.body
                            "
                            class="about-text-content"
                        >

                            <div
                                v-if="section.subtitle"
                                class="about-eyebrow"
                            >

                                <span class="about-accent-line"></span>

                                {{ section.subtitle }}

                            </div>

                            <h2
                                v-if="section.heading"
                                class="about-section-heading"
                            >
                                {{ section.heading }}
                            </h2>

                            <div
                                v-if="section.body"
                                class="about-description"
                            >
                                {{ section.body }}
                            </div>

                        </div>

                        <!-- SECTION IMAGE -->

                        <div
                            v-if="section.image_url"
                            class="about-image-wrapper"
                        >

                            <div class="about-image-frame">

                                <img
                                    :src="section.image_url"
                                    :alt="section.image_alt || ''"
                                    class="about-content-image"
                                    loading="lazy"
                                    decoding="async"
                                >

                            </div>

                        </div>

                    </div>

                </div>

            </section>

        </article>

    </div>

</template>

<style scoped>

/* ========================================
   GLOBAL ABOUT PAGE
======================================== */

.about-page {
    --about-primary: #092c59;
    --about-accent: #791027;
    --about-text: #475569;
    --about-light: #f5f7fa;

    width: 100%;
    background: #ffffff;
    color: var(--about-primary);
}

.about-container {
    width: 92%;
    max-width: 1320px;
    margin-left: auto;
    margin-right: auto;
}

/* ========================================
   HERO BANNER
======================================== */

.about-hero {
    position: relative;
    isolation: isolate;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 290px;
    padding: 65px 0;
    overflow: hidden;
    background: linear-gradient(
        120deg,
        #071d38 0%,
        #092c59 60%,
        #17436c 100%
    );
}

.about-hero-with-image {
    min-height: 360px;
}

.about-hero-image {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    z-index: -2;
}

.about-hero-overlay {
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(
        90deg,
        rgba(5, 22, 43, 0.82),
        rgba(9, 44, 89, 0.55)
    );
}

.about-hero-content {
    position: relative;
    text-align: center;
    color: #ffffff;
}

.about-hero h1 {
    margin: 0;
    font-size: clamp(34px, 5vw, 58px);
    font-weight: 750;
    line-height: 1.2;
    letter-spacing: -1.5px;
    overflow-wrap: anywhere;
}

.about-hero-description {
    max-width: 760px;
    margin: 18px auto 0;
    color: #e2e8f0;
    font-size: clamp(15px, 1.5vw, 19px);
    line-height: 1.8;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* ========================================
   BREADCRUMB
======================================== */

.about-breadcrumb {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 24px;
    font-size: 14px;
    color: #dbe5f1;
}

.about-breadcrumb a {
    color: #ffffff;
    text-decoration: none;
    transition: color 0.2s ease;
}

.about-breadcrumb a:hover {
    color: #d9b8be;
}

.about-breadcrumb span[aria-current="page"] {
    color: #ffffff;
    font-weight: 600;
}

/* ========================================
   CONTENT SECTIONS
======================================== */

.about-section {
    padding: clamp(45px, 6vw, 90px) 0;
}

.about-section-alt {
    background: var(--about-light);
}

.about-content-grid {
    display: grid;
    grid-template-columns:
        minmax(0, 1.15fr)
        minmax(0, 1fr);

    align-items: center;
    gap: clamp(30px, 5vw, 75px);
}

.about-text-content {
    min-width: 0;
}

.about-full-width {
    grid-template-columns: minmax(0, 1fr);
}

.about-image-only {
    grid-template-columns: minmax(0, 1fr);
}

.about-image-only .about-image-wrapper {
    width: 100%;
    max-width: 1000px;
    margin: 0 auto;
}

/* ========================================
   SECTION SUBTITLE
======================================== */

.about-eyebrow {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    color: var(--about-accent);
    font-size: 13px;
    font-weight: 750;
    letter-spacing: 2px;
    text-transform: uppercase;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.about-accent-line {
    width: 32px;
    height: 3px;
    background: var(--about-accent);
    border-radius: 2px;
    flex-shrink: 0;
}

/* ========================================
   SECTION HEADING
======================================== */

.about-section-heading {
    margin: 0 0 24px;
    color: var(--about-primary);
    font-size: clamp(28px, 3vw, 43px);
    font-weight: 750;
    line-height: 1.25;
    letter-spacing: -0.8px;
    overflow-wrap: anywhere;
}

/* ========================================
   SECTION DESCRIPTION
======================================== */

.about-description {
    color: var(--about-text);
    font-size: clamp(15px, 1.3vw, 17px);
    line-height: 1.95;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

/* ========================================
   SECTION IMAGE
======================================== */

.about-image-wrapper {
    position: relative;
    min-width: 0;
    padding: 0 12px 12px 0;
}

.about-image-frame {
    position: relative;
    isolation: isolate;
}

.about-image-frame::before {
    content: '';
    position: absolute;
    inset: 14px -12px -12px 14px;
    border: 2px solid rgba(121, 16, 39, 0.20);
    border-radius: 12px;
    z-index: -1;
}

.about-content-image {
    display: block;
    width: 100%;
    height: auto;
    border-radius: 10px;
    box-shadow: 0 12px 35px rgba(9, 44, 89, 0.10);
}

/* ========================================
   LEFT SIDE IMAGE LAYOUT
======================================== */

.about-image-left {
    grid-template-columns:
        minmax(0, 1fr)
        minmax(0, 1.15fr);
}

.about-image-left .about-image-wrapper {
    grid-column: 1;
    grid-row: 1;
}

.about-image-left .about-text-content {
    grid-column: 2;
    grid-row: 1;
}

.about-image-left.about-image-only {
    grid-template-columns: minmax(0, 1fr);
}

/* ========================================
   LOADING AND ERROR STATES
======================================== */

.about-state {
    min-height: 350px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    gap: 18px;
    padding: 50px 20px;
}

.about-state h2 {
    font-size: 30px;
    font-weight: 700;
    color: var(--about-primary);
}

.about-state p {
    color: var(--about-text);
    font-size: 16px;
}

.about-spinner {
    width: 38px;
    height: 38px;
    border: 3px solid #e2e8f0;
    border-top-color: var(--about-accent);
    border-radius: 50%;
    animation: about-spin 0.8s linear infinite;
}

@keyframes about-spin {
    to {
        transform: rotate(360deg);
    }
}

.about-home-button {
    display: inline-block;
    padding: 12px 24px;
    background: var(--about-primary);
    color: #ffffff;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s ease;
}

.about-home-button:hover {
    background: var(--about-accent);
}

/* ========================================
   TABLET RESPONSIVE
======================================== */

@media (max-width: 1024px) {

    .about-container {
        width: 90%;
    }

    .about-content-grid {
        gap: 35px;
    }

    .about-hero {
        min-height: 260px;
    }

    .about-hero-with-image {
        min-height: 310px;
    }

    .about-section-heading {
        font-size: clamp(27px, 3.5vw, 36px);
    }

}

/* ========================================
   MOBILE RESPONSIVE
======================================== */

@media (max-width: 767px) {

    .about-container {
        width: 91%;
    }

    .about-hero {
        min-height: 220px;
        padding: 45px 0;
    }

    .about-hero-with-image {
        min-height: 260px;
    }

    .about-hero h1 {
        font-size: 34px;
        letter-spacing: -0.5px;
    }

    .about-hero-description {
        font-size: 15px;
        margin-top: 12px;
    }

    .about-breadcrumb {
        margin-top: 18px;
        font-size: 12px;
    }

    .about-section {
        padding: 42px 0;
    }

    .about-content-grid,
    .about-image-left {
        grid-template-columns: minmax(0, 1fr);
        gap: 28px;
    }

    .about-image-left .about-text-content,
    .about-image-left .about-image-wrapper {
        grid-column: auto;
        grid-row: auto;
    }

    .about-eyebrow {
        font-size: 11px;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    .about-section-heading {
        font-size: 28px;
        margin-bottom: 18px;
    }

    .about-description {
        font-size: 15px;
        line-height: 1.85;
    }

    .about-image-wrapper {
        padding-right: 8px;
        padding-bottom: 8px;
    }

    .about-image-frame::before {
        inset: 10px -8px -8px 10px;
    }

}

@media (prefers-reduced-motion: reduce) {
    .about-spinner {
        animation: none;
    }
}

</style>
