<script setup>
import { ref, onMounted, computed } from 'vue'

const form = ref({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
})

const submitted = ref(false)
const submitting = ref(false)
const submitError = ref('')

const footerEmail = ref('')
const footerPhone = ref('')
const footerAddress = ref('')
const footerMapUrl = ref('')

const defaultEmail = 'info@indobaltictrade.lv'
const defaultPhone = '+371 28 830 685'
const defaultAddress = 'Mazā Krasta iela 37A, Riga, Latvia'

const emailValue = computed(() => footerEmail.value || defaultEmail)
const phoneValue = computed(() => footerPhone.value || defaultPhone)
const addressValue = computed(() => footerAddress.value || defaultAddress)

const phoneLink = computed(() => {
    return `tel:${phoneValue.value.replace(/[\s()-]/g, '')}`
})

const emailLink = computed(() => `mailto:${emailValue.value}`)

const defaultMapUrl =
    'https://www.google.com/maps/search/?api=1&query=Maz%C4%81+Krasta+iela+37A%2C+Riga%2C+Latvia'

const mapLink = computed(() => footerMapUrl.value || defaultMapUrl)

const mapEmbedUrl = computed(() => {
    const url = footerMapUrl.value

    if (!url) {
        return 'https://maps.google.com/maps?q=Maz%C4%81%20Krasta%20iela%2037A%2C%20Riga%2C%20Latvia&t=&z=14&ie=UTF8&iwloc=&output=embed'
    }

    // Google Maps embed URL can be used directly.
    if (url.includes('output=embed') || url.includes('/embed')) {
        return url
    }

    // Convert a Google Maps search URL into an embed URL.
    try {
        const parsedUrl = new URL(url)
        const query = parsedUrl.searchParams.get('query')
            || parsedUrl.searchParams.get('q')

        if (query) {
            return `https://maps.google.com/maps?q=${encodeURIComponent(query)}&output=embed`
        }
    } catch (error) {
        console.error('Invalid Google Maps URL:', error)
    }

    // Other URLs are returned as provided.
    return url
})

onMounted(async () => {
    try {
        const response = await fetch('/website-settings-data', {
            cache: 'no-store',
            headers: {
                Accept: 'application/json',
            },
        })

        if (!response.ok) {
            throw new Error('Unable to load website settings')
        }

        const settings = await response.json()

        footerEmail.value = settings.footer_email || ''
        footerPhone.value = settings.footer_phone || ''
        footerAddress.value = settings.footer_address || ''
        footerMapUrl.value = settings.footer_map_url || ''

    } catch (error) {
        console.error('Contact page settings loading error:', error)
    }
})

async function submitForm() {
    submitted.value = false
    submitError.value = ''
    submitting.value = true

    try {
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content')

        if (!csrfToken) {
            throw new Error('Security token not found. Please refresh the page and try again.')
        }

        const response = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(form.value),
        })

        const data = await response.json().catch(() => ({}))

        if (!response.ok) {
            const validationErrors = data.errors
                ? Object.values(data.errors).flat().join(' ')
                : data.message

            throw new Error(validationErrors || 'Unable to submit your enquiry. Please try again.')
        }

        submitted.value = true
        form.value = {
            name: '',
            email: '',
            phone: '',
            subject: '',
            message: '',
        }
    } catch (error) {
        submitError.value = error.message || 'Something went wrong. Please try again.'
    } finally {
        submitting.value = false
    }
}
</script>

<template>
    <div class="min-h-screen overflow-hidden bg-[#fffdf9] text-[#17233b]">

        <!-- PAGE HERO -->
        <section class="relative isolate overflow-hidden bg-gradient-to-br from-[#8f1028] via-[#790d23] to-[#510b1b] py-16 text-white sm:py-20 lg:py-24">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#f7a51b] via-[#ffd15c] to-[#188044]"></div>
            <div class="pointer-events-none absolute -right-24 -top-28 h-96 w-96 rounded-full border-[50px] border-white/[0.04]"></div>
            <div class="pointer-events-none absolute -bottom-36 -left-20 h-80 w-80 rounded-full bg-[#f3a51b]/10 blur-3xl"></div>

            <div class="relative mx-auto w-[92%]">
                <p class="mb-4 inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-[#ffd15c] sm:text-sm">
                    <span class="h-[3px] w-9 rounded-full bg-[#ffd15c]"></span>
                    Get In Touch
                </p>

                <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                    Let's Start a
                    <span class="text-[#ffd15c]">Conversation.</span>
                </h1>

                <p class="mt-6 max-w-2xl text-base leading-7 text-white/85 sm:text-lg sm:leading-8">
                    Have a question, business proposal, or need assistance?
                    Our team is ready to hear from you.
                </p>

                <div class="mt-8 flex items-center gap-3 text-sm font-medium text-white/75">
                    <RouterLink to="/" class="transition hover:text-[#ffd15c]">Home</RouterLink>
                    <span class="text-[#ffd15c]">/</span>
                    <span class="text-white">Contact</span>
                </div>
            </div>
        </section>

        <!-- CONTACT CONTENT -->
        <section class="py-14 sm:py-16 lg:py-20">
            <div class="mx-auto grid w-[92%] items-start gap-8 lg:grid-cols-[0.82fr_1.18fr] lg:gap-10 xl:gap-14">

                <!-- CONTACT DETAILS -->
                <div class="min-w-0">
                    <p class="mb-3 text-xs font-extrabold uppercase tracking-[0.22em] text-[#a51630] sm:text-sm">
                        Contact Information
                    </p>

                    <h2 class="max-w-lg text-3xl font-extrabold leading-tight tracking-tight text-[#10294b] sm:text-4xl">
                        We'd Love to Hear From You
                    </h2>

                    <p class="mt-4 max-w-lg text-sm leading-7 text-slate-600 sm:text-base">
                        Reach out to us for enquiries about our services,
                        partnerships, or business opportunities.
                    </p>

                    <div class="mt-8 space-y-4">

                        <!-- EMAIL -->
                        <a
                            :href="emailLink"
                            class="group flex items-center gap-4 rounded-2xl border border-[#eee5df] bg-white p-4 shadow-[0_4px_18px_rgba(24,35,59,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#e8c477] hover:shadow-md sm:p-5"
                        >
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#fff3dc] text-[#8f1028] transition group-hover:bg-[#8f1028] group-hover:text-white">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block text-xs font-bold uppercase tracking-wider text-[#a51630]">Email Address</span>
                                <span class="mt-1 block break-all text-sm font-semibold text-[#10294b] sm:text-base">
                                    {{ emailValue }}
                                </span>
                            </span>

                            <span class="ml-auto text-lg text-[#c18a20] transition group-hover:translate-x-1">→</span>
                        </a>

                        <!-- PHONE -->
                        <a
                            :href="phoneLink"
                            class="group flex items-center gap-4 rounded-2xl border border-[#eee5df] bg-white p-4 shadow-[0_4px_18px_rgba(24,35,59,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#e8c477] hover:shadow-md sm:p-5"
                        >
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#fff3dc] text-[#8f1028] transition group-hover:bg-[#8f1028] group-hover:text-white">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 4h3l2 5-2.5 1.8a15 15 0 0 0 5.7 5.7L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block text-xs font-bold uppercase tracking-wider text-[#a51630]">Phone Number</span>
                                <span class="mt-1 block text-sm font-semibold text-[#10294b] sm:text-base">
                                    {{ phoneValue }}
                                </span>
                            </span>

                            <span class="ml-auto text-lg text-[#c18a20] transition group-hover:translate-x-1">→</span>
                        </a>

                        <!-- LOCATION -->
                        <a
                            :href="mapLink"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-center gap-4 rounded-2xl border border-[#eee5df] bg-white p-4 shadow-[0_4px_18px_rgba(24,35,59,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#e8c477] hover:shadow-md sm:p-5"
                        >
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#fff3dc] text-[#8f1028] transition group-hover:bg-[#8f1028] group-hover:text-white">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                            </span>

                            <span class="min-w-0">
                                <span class="block text-xs font-bold uppercase tracking-wider text-[#a51630]">Our Location</span>
                                <span class="mt-1 block text-sm font-semibold leading-6 text-[#10294b] sm:text-base">
                                    {{ addressValue }}
                                </span>
                            </span>

                            <span class="ml-auto text-lg text-[#c18a20] transition group-hover:translate-x-1">→</span>
                        </a>
                    </div>

                    <!-- BUSINESS ENQUIRIES -->
                    <div class="relative mt-6 overflow-hidden rounded-2xl bg-gradient-to-br from-[#10294b] to-[#071e3c] p-6 text-white sm:p-7">
                        <div class="absolute -right-10 -top-10 h-36 w-36 rounded-full border-[22px] border-white/[0.05]"></div>
                        <div class="relative">
                            <p class="mb-2 text-[11px] font-extrabold uppercase tracking-[0.2em] text-[#ffd15c]">
                                Let's Collaborate
                            </p>
                            <h3 class="text-xl font-extrabold">Business Enquiries</h3>
                            <p class="mt-3 text-sm leading-7 text-white/80">
                                Interested in working with us? Send your enquiry
                                and our team will be happy to connect with you.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- CONTACT FORM -->
                <div class="min-w-0 rounded-3xl border border-[#eee5df] bg-white p-5 shadow-[0_12px_40px_rgba(24,35,59,0.07)] sm:p-8 lg:p-9">
                    <div class="mb-7 border-b border-[#eee5df] pb-6">
                        <p class="mb-2 text-xs font-extrabold uppercase tracking-[0.2em] text-[#a51630]">
                            Send an Enquiry
                        </p>
                        <h2 class="text-2xl font-extrabold tracking-tight text-[#10294b] sm:text-3xl">
                            Send Us a Message
                        </h2>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Fill in the details below and tell us how we can help.
                        </p>
                    </div>

                    <div
                        v-if="submitted"
                        class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm leading-6 text-green-800"
                    >
                        Your enquiry has been submitted successfully. Our team will contact you soon.
                    </div>

                    <div
                        v-if="submitError"
                        class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm leading-6 text-red-700"
                    >
                        {{ submitError }}
                    </div>

                    <form class="space-y-5" @submit.prevent="submitForm">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="contact-name" class="mb-2 block text-sm font-bold text-[#10294b]">
                                    Your Name <span class="text-[#a51630]">*</span>
                                </label>
                                <input
                                    id="contact-name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    autocomplete="name"
                                    placeholder="Enter your name"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>

                            <div>
                                <label for="contact-email" class="mb-2 block text-sm font-bold text-[#10294b]">
                                    Email Address <span class="text-[#a51630]">*</span>
                                </label>
                                <input
                                    id="contact-email"
                                    v-model="form.email"
                                    type="email"
                                    required
                                    autocomplete="email"
                                    placeholder="Enter your email"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>

                            <div>
                                <label for="contact-phone" class="mb-2 block text-sm font-bold text-[#10294b]">
                                    Phone Number
                                </label>
                                <input
                                    id="contact-phone"
                                    v-model="form.phone"
                                    type="tel"
                                    autocomplete="tel"
                                    placeholder="Enter your phone number"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>

                            <div>
                                <label for="contact-subject" class="mb-2 block text-sm font-bold text-[#10294b]">
                                    Subject
                                </label>
                                <input
                                    id="contact-subject"
                                    v-model="form.subject"
                                    type="text"
                                    placeholder="Enter subject (optional)"
                                    class="w-full rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                                />
                            </div>
                        </div>

                        <div>
                            <label for="contact-message" class="mb-2 block text-sm font-bold text-[#10294b]">
                                Your Message
                            </label>
                            <textarea
                                id="contact-message"
                                v-model="form.message"
                                rows="6"
                                placeholder="Write your message here... (optional)"
                                class="w-full resize-y rounded-xl border border-[#e4e1dd] bg-[#fffdf9] px-4 py-3.5 text-sm leading-6 text-[#17233b] outline-none transition placeholder:text-slate-400 focus:border-[#a51630] focus:bg-white focus:ring-4 focus:ring-[#a51630]/10"
                            ></textarea>
                        </div>

                        <div class="flex flex-col items-start justify-between gap-4 border-t border-[#eee5df] pt-5 sm:flex-row sm:items-center">
                            <p class="text-xs leading-5 text-slate-500">
                                Fields marked <span class="font-bold text-[#a51630]">*</span> are required.
                            </p>
                            <button
                                type="submit"
                                :disabled="submitting"
                                class="inline-flex w-full items-center justify-center rounded-full bg-[#8f1028] px-8 py-3.5 text-sm font-extrabold text-white shadow-md shadow-[#8f1028]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#680d20] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                            >
                                {{ submitting ? 'Sending...' : 'Send Message' }} <span class="ml-3 text-[#ffd15c]">→</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- LOCATION MAP -->
        <section class="pb-14 lg:pb-20">
            <div class="mx-auto w-[92%] overflow-hidden rounded-3xl border border-[#eee5df] bg-white shadow-[0_8px_28px_rgba(24,35,59,0.06)]">

                <div class="flex flex-col gap-3 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#a51630]">Find Us</p>
                        <h2 class="mt-1 text-xl font-extrabold text-[#10294b] sm:text-2xl">
                            Visit Us in {{ addressValue }}
                        </h2>
                    </div>

                    <a
                        :href="mapLink"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 text-sm font-extrabold text-[#8f1028] transition hover:text-[#c17a00]"
                    >
                        Open in Google Maps <span>↗</span>
                    </a>
                </div>

                <iframe
                    title="Indo-Baltic Trade location"
                    :src="mapEmbedUrl"
                    class="h-64 w-full border-0 sm:h-80 lg:h-[390px]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </section>
    </div>
</template>
