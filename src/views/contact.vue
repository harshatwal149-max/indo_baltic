<script setup>
import { ref } from 'vue'
import SiteHeader from '../components/siteheader.vue'
import SiteFooter from '../components/sitefooter.vue'

const form = ref({
    name: '',
    email: '',
    phone: '',
    subject: '',
    message: '',
})

const submitted = ref(false)

function submitForm() {
    submitted.value = true
}
</script>

<template>
    <div class="min-h-screen bg-white text-slate-800">
        <SiteHeader />

        <!-- Hero -->
        <section class="bg-[#092c59] px-5 py-16 text-white sm:py-20 lg:py-24">
            <div class="mx-auto max-w-7xl">
                <p class="mb-5 font-bold uppercase tracking-[4px] text-[#ffb900]">
                    Get In Touch
                </p>

                <h1 class="text-4xl font-extrabold md:text-6xl">
                    Contact Us
                </h1>

                <p class="mt-6 max-w-2xl text-lg leading-8 text-blue-100">
                    Have a question, business proposal, or need assistance?
                    Our team is ready to hear from you.
                </p>

                <div class="mt-8 flex gap-3 text-sm text-blue-100">
                    <RouterLink to="/" class="hover:text-[#ffb900]">Home</RouterLink>
                    <span>/</span>
                    <span class="text-[#ffb900]">Contact</span>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="px-4 py-12 sm:px-5 sm:py-16 lg:py-24">
            <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-5 lg:gap-6">

                <!-- Contact Details -->
                <div class="lg:col-span-2">
                    <p class="mb-3 font-bold uppercase tracking-[3px] text-[#d99c00]">
                        Contact Information
                    </p>

                    <h2 class="text-3xl font-extrabold leading-tight text-[#092c59] md:text-4xl">
                        Let's Start a Conversation
                    </h2>

                    <p class="mt-5 leading-7 text-slate-600">
                        Reach out to us for enquiries about our services,
                        partnerships, or business opportunities.
                    </p>

                    <div class="mt-10 space-y-7">

                        <!-- EMAIL -->
                        <div class="flex items-center gap-5">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#fff7df] transition-colors hover:bg-[#ffb900]">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#092c59"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="block h-7 w-7"
                                    aria-hidden="true"
                                >
                                    <rect x="3" y="5" width="18" height="14" rx="2"/>
                                    <path d="m3 7 9 6 9-6"/>
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold text-[#092c59]">
                                    Email Address
                                </h3>

                                <a
                                    href="mailto:info@indobaltictrade.lv"
                                    class="mt-1 block break-all text-slate-600 hover:text-[#d99c00]"
                                >
                                    info@indobaltictrade.lv
                                </a>
                            </div>
                        </div>

                        <!-- PHONE -->
                        <div class="flex items-center gap-5">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#fff7df] transition-colors hover:bg-[#ffb900]">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#092c59"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="block h-7 w-7"
                                    aria-hidden="true"
                                >
                                    <path d="M5 4h3l2 5-2.5 1.8a15 15 0 0 0 5.7 5.7L15 14l5 2v3a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-[#092c59]">
                                    Phone Number
                                </h3>

                                <a
                                    href="tel:+37128830685"
                                    class="mt-1 block text-slate-600 hover:text-[#d99c00]"
                                >
                                    +371 28 830 685
                                </a>
                            </div>
                        </div>

                        <!-- LOCATION -->
                        <div class="flex items-center gap-5">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#fff7df] transition-colors hover:bg-[#ffb900]">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="#092c59"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="block h-7 w-7"
                                    aria-hidden="true"
                                >
                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-bold text-[#092c59]">
                                    Our Location
                                </h3>

                                <p class="mt-1 leading-6 text-slate-600">
                                    Mazā Krasta iela 37A,<br />
                                    Riga, Latvia
                                </p>
                            </div>
                        </div>

                    </div>

                    <!-- BUSINESS ENQUIRIES -->
                    <div class="mt-10 rounded-xl bg-[#092c59] p-7 text-white">
                        <h3 class="text-xl font-bold">
                            Business Enquiries
                        </h3>

                        <p class="mt-3 leading-7 text-blue-100">
                            Interested in working with us? Send your enquiry
                            and our team will be happy to connect with you.
                        </p>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-lg sm:p-7 md:p-10 lg:col-span-3">
                    <h2 class="text-2xl font-extrabold text-[#092c59] md:text-3xl">
                        Send Us a Message
                    </h2>

                    <p class="mt-3 text-slate-600">
                        Fill in the details below and tell us how we can help.
                    </p>

                    <div
                        v-if="submitted"
                        class="mt-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700"
                    >
                        Form preview submitted successfully. Backend submission will be connected in the next step.
                    </div>

                    <form class="mt-8 space-y-6" @submit.prevent="submitForm">
                        <div class="grid gap-6 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Your Name *
                                </label>

                                <input
                                    v-model="form.name"
                                    type="text"
                                    required
                                    placeholder="Enter your name"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-[#092c59] focus:ring-2 focus:ring-[#092c59]/10"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Email Address *
                                </label>

                                <input
                                    v-model="form.email"
                                    type="email"
                                    required
                                    placeholder="Enter your email"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-[#092c59] focus:ring-2 focus:ring-[#092c59]/10"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Phone Number
                                </label>

                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    placeholder="Enter your phone number"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-[#092c59] focus:ring-2 focus:ring-[#092c59]/10"
                                />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Subject *
                                </label>

                                <input
                                    v-model="form.subject"
                                    type="text"
                                    required
                                    placeholder="Enter subject"
                                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-[#092c59] focus:ring-2 focus:ring-[#092c59]/10"
                                />
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Your Message *
                            </label>

                            <textarea
                                v-model="form.message"
                                required
                                rows="6"
                                placeholder="Write your message here..."
                                class="w-full resize-y rounded-lg border border-slate-300 px-4 py-3 outline-none transition focus:border-[#092c59] focus:ring-2 focus:ring-[#092c59]/10"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="rounded-lg bg-[#ffb900] px-8 py-4 font-bold text-[#092c59] transition hover:bg-[#092c59] hover:text-white"
                        >
                            Send Message →
                        </button>
                    </form>
                </div>

            </div>
        </section>

        <SiteFooter />
    </div>
</template>
