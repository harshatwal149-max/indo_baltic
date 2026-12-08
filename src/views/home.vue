<script setup>
import SiteHeader from '../components/siteheader.vue'
import SiteFooter from '../components/sitefooter.vue'

const iconPaths = {
  ship: 'M3 17l2-5h14l2 5-9 4-9-4z M5 12V5h8v7 M13 8h4l2 4 M8 17v.01 M12 18v.01 M16 17v.01',
  bed: 'M3 18V6 M3 14h18v4 M7 14V9h5a3 3 0 0 1 3 3v2 M3 18v2 M21 18v2 M21 14V9',
  cart: 'M3 3h2l2.5 12h11l3-9H6 M9 20h.01 M18 20h.01',
  globe: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M2 12h20 M12 2a15 15 0 0 1 0 20 M12 2a15 15 0 0 0 0 20',
  briefcase: 'M3 7h18v14H3z M8 7V4h8v3 M3 12h18 M10 12v2h4v-2',
  shield: 'M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z M9 12l2 2 4-4',
  headphones: 'M3 14v-3a9 9 0 0 1 18 0v3 M3 14h4v7H5a2 2 0 0 1-2-2v-5z M21 14h-4v7h2a2 2 0 0 0 2-2v-5z',
  chart: 'M3 3v18h18 M7 14l4-4 4 3 6-7 M16 6h5v5',
  handshake: 'M7 11l3-3 4 1 3-1 4 4-7 7-4-3-3 1-5-5 4-4 4 2 M10 8l-3-3-4 4 M17 8l3-3 3 4',
  pin: 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0z M12 10a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
  mail: 'M3 5h18v14H3z M3 6l9 7 9-7',
  phone: 'M5 3h4l2 5-3 2a15 15 0 0 0 6 6l2-3 5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z',
  arrow: 'M5 12h14 M13 6l6 6-6 6',
  globeNetwork: 'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z M2 12h20 M12 2a15 15 0 0 1 0 20 M12 2a15 15 0 0 0 0 20',
  menu: 'M3 6h18 M3 12h18 M3 18h18',
  play: 'M8 5v14l11-7z',
  facebook: 'M14 8h3V4h-3a5 5 0 0 0-5 5v3H6v4h3v6h4v-6h3l1-4h-4V9a1 1 0 0 1 1-1z',
  linkedin: 'M5 9v11 M5 5v.01 M9 20v-6a4 4 0 0 1 8 0v6 M9 9v11',
  youtube: 'M22 12s0-4-1-5-9-1-9-1-8 0-9 1-1 5-1 5 0 4 1 5 9 1 9 1 8 0 9-1 1-5 1-5z M10 9l5 3-5 3z',
  check: 'M20 6L9 17l-5-5'
}

const services = [
  {
    title: 'Import & Export',
    description: 'Global sourcing, supplier coordination and trade support.',
    image: 'photo-1578575437130-527eed3abbec',
    icon: 'ship'
  },
  {
    title: 'Hostel',
    description: 'Comfortable stays in Riga for travellers and students.',
    image: 'photo-1611892440504-42a792e24d32',
    icon: 'bed'
  },
  {
    title: 'E-commerce',
    description: 'Online retail and product distribution.',
    image: 'photo-1556742049-0cfed4f6a45d',
    icon: 'cart'
  },
  {
    title: 'Immigration',
    description: 'Relocation guidance and documentation support.',
    image: 'photo-1554224155-6726b3ff858f',
    icon: 'globe'
  },
  {
    title: 'Jobs',
    description: 'Employment opportunities and recruitment services.',
    image: 'photo-1521737711867-e3b97375f902',
    icon: 'briefcase'
  }
]

const benefits = [
  { icon: 'globeNetwork', title: 'Global Network', sub: '& Local Expertise' },
  { icon: 'shield', title: 'Transparent', sub: '& Trustworthy' },
  { icon: 'headphones', title: 'Dedicated', sub: 'Support' },
  { icon: 'chart', title: 'Growing', sub: 'Together' }
]

const aboutPoints = [
  { icon: 'globe', text: 'International Business Bridge' },
  { icon: 'shield', text: 'Professional & Reliable Services' },
  { icon: 'handshake', text: 'Client-Centric Approach' },
  { icon: 'pin', text: 'Based in Riga, Latvia' }
]

const news = [
  {
    title: 'SPS Nuremberg 2026',
    description: 'Meet us at SPS Nuremberg (24–26 Nov 2026).',
    image: 'photo-1497366754035-f200968a6e72'
  },
  {
    title: 'ITCS Frankfurt 2026',
    description: 'Join us at ITCS Frankfurt (27 Nov 2026).',
    image: 'photo-1486406146926-c627a92ad1ab'
  },
  {
    title: 'Baltic Connect 2026',
    description: 'Let’s connect at Vilnius (8 Dec 2026).',
    image: 'photo-1519671482749-fd09be7ccebf'
  }
]

const photo = (id, width = 900) =>
  `https://images.unsplash.com/${id}?auto=format&fit=crop&w=${width}&q=85`
</script>

<template>
  <div class="min-h-screen overflow-hidden bg-white text-[#092c59]">

    <SiteHeader />

    <!-- HERO -->
    <section class="relative flex min-h-[34rem] items-center overflow-hidden bg-[#092c59] sm:min-h-[32rem] lg:min-h-[30rem]">
      <img
        :src="photo('photo-1514890547357-a9ee288728e0', 2000)"
        alt="Riga Latvia historic waterfront"
        class="absolute inset-0 h-full w-full object-cover object-center"
      />

      <div class="absolute inset-0 bg-gradient-to-r from-[#06264b] via-[#06264b]/90 to-[#06264b]/5"></div>

      <div class="relative mx-auto w-full max-w-[1450px] px-5 py-16 sm:px-6 sm:py-20 md:px-12">
        <div class="max-w-[620px]">
          <h1 class="text-4xl font-black leading-[1.08] tracking-tight text-white sm:text-5xl md:text-6xl">
            Connecting<br />
            Europe & Asia.
            <span class="block text-[#ffba08]">Creating Opportunities.</span>
          </h1>

          <p class="mt-5 max-w-xl text-sm font-medium leading-6 text-white md:text-base">
            Trade, accommodation, digital commerce and practical cross-border services —
            coordinated from Latvia.
          </p>

          <div class="mt-7 flex flex-col gap-3 min-[420px]:flex-row min-[420px]:flex-wrap">
            <RouterLink
              to="/services"
              class="rounded-2xl bg-[#ffb900] px-6 py-3 text-center text-xs font-extrabold text-[#092c59] shadow-lg hover:bg-white"
            >
              Explore Our Services
              <svg viewBox="0 0 24 24" class="ml-1 inline h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                <path :d="iconPaths.arrow" />
              </svg>
            </RouterLink>

            <a
              href="#about"
              class="rounded-2xl border-2 border-[#ffb900] px-6 py-3 text-center text-xs font-bold text-white hover:bg-[#ffb900] hover:text-[#092c59]"
            >
              <svg viewBox="0 0 24 24" class="mr-1 inline h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                <path :d="iconPaths.play" />
              </svg>
              Watch Our Story
            </a>
          </div>
        </div>
      </div>

      <div class="absolute -bottom-8 left-[-5%] h-14 w-[110%] rounded-[50%] border-t-[7px] border-[#ffb900] bg-white"></div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="mx-auto max-w-[1450px] px-4 pb-8 pt-5 sm:px-5 md:px-8">
      <div class="mb-5 flex items-center justify-center gap-5 text-center">
        <div class="hidden h-px flex-1 bg-[#ffb900] sm:block"></div>
        <div>
          <h2 class="text-3xl font-black tracking-tight md:text-4xl">Our Services</h2>
          <p class="mt-1 text-sm font-semibold sm:text-base">Comprehensive solutions under one roof</p>
        </div>
        <div class="hidden h-px flex-1 bg-[#ffb900] sm:block"></div>
      </div>

      <div class="grid grid-cols-1 gap-4 min-[420px]:grid-cols-2 sm:grid-cols-3 lg:grid-cols-5">
        <article
          v-for="service in services"
          :key="service.title"
          class="group overflow-hidden rounded-xl border border-slate-200 bg-white text-center shadow-md transition hover:-translate-y-1 hover:shadow-xl"
        >
          <div class="h-32 overflow-hidden sm:h-32">
            <img
              :src="photo(service.image, 500)"
              :alt="service.title"
              class="h-full w-full object-cover transition duration-500 group-hover:scale-110"
            />
          </div>

          <div class="relative px-3 pb-4 pt-8">
            <div class="absolute -top-5 left-1/2 flex h-10 w-10 -translate-x-1/2 items-center justify-center rounded-full border-4 border-white bg-[#092c59] text-white">
              <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8">
                <path :d="iconPaths[service.icon]" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </div>

            <h3 class="text-sm font-black md:text-base">{{ service.title }}</h3>

            <p class="mt-2 min-h-0 text-xs leading-5 text-slate-600 sm:min-h-[2.625rem] sm:text-sm">
              {{ service.description }}
            </p>

            <RouterLink
              to="/services"
              class="mt-3 inline-block text-xs font-extrabold text-blue-700 hover:text-[#e6a400] sm:text-sm"
            >
              Learn More
              <svg viewBox="0 0 24 24" class="ml-1 inline h-3 w-3" fill="none" stroke="currentColor" stroke-width="2">
                <path :d="iconPaths.arrow" />
              </svg>
            </RouterLink>
          </div>
        </article>
      </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section id="why-choose-us" class="bg-[#092c59] px-4 py-10 text-white sm:px-5 sm:py-12">
      <div class="mx-auto grid max-w-[1450px] grid-cols-1 items-center gap-7 md:grid-cols-5 md:gap-5">

        <!-- Heading: full width on mobile, first column on desktop -->
        <div class="md:col-span-1">
          <h2 class="text-2xl font-black sm:text-3xl lg:text-4xl">
            Why Choose Us?
          </h2>

          <p class="mt-2 text-sm font-medium sm:text-base">
            Your Growth. Our Commitment.
          </p>

          <div class="mt-3 h-1 w-20 bg-[#ffb900]"></div>
        </div>

        <!-- Benefits: 2 columns on mobile, 4 on tablet and desktop -->
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 md:col-span-4 md:gap-5">
          <div
            v-for="benefit in benefits"
            :key="benefit.title"
            class="flex min-h-32 flex-col items-center justify-center border-l-2 border-[#ffb900] px-2 py-5 text-center sm:min-h-36 sm:px-3"
          >
            <svg
              viewBox="0 0 24 24"
              class="h-10 w-10 shrink-0 text-[#ffb900] sm:h-12 sm:w-12"
              fill="none"
              stroke="currentColor"
              stroke-width="1.7"
            >
              <path
                :d="iconPaths[benefit.icon]"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>

            <p class="mt-3 text-sm font-extrabold leading-5 sm:text-base">
              {{ benefit.title }}
            </p>

            <p class="text-xs font-bold leading-5 sm:text-sm">
              {{ benefit.sub }}
            </p>
          </div>
        </div>

      </div>
    </section>

    <!-- PROMOTIONAL BANNER -->
    <section class="overflow-hidden bg-[#edf3fa]">
      <div class="grid grid-cols-1 lg:grid-cols-[35%_65%]">
        <!-- Image on the left -->
        <div class="relative min-h-[240px] overflow-hidden sm:min-h-[300px] lg:min-h-[360px]">
          <img
            :src="photo('photo-1578575437130-527eed3abbec', 1200)"
            alt="International cargo shipping"
            class="absolute inset-0 h-full w-full object-cover object-center"
            loading="lazy"
          />
        </div>

        <!-- Content on the right -->
        <div class="flex items-center justify-between gap-6 px-6 py-10 sm:px-10 lg:px-12 xl:px-16">
          <div class="max-w-2xl">
            <h2 class="text-2xl font-black leading-tight text-[#092c59] sm:text-3xl">
              Grow Your Business Across Borders
            </h2>

            <p class="mt-4 text-sm leading-7 text-slate-700 sm:text-base">
              From international trade to digital solutions, we help you explore new
              markets and unlock opportunities in Europe and beyond.
            </p>

            <RouterLink
              to="/contact"
              class="mt-6 inline-flex items-center rounded-xl bg-[#ffb900] px-7 py-3.5 text-sm font-extrabold text-[#092c59] transition hover:bg-[#092c59] hover:text-white"
            >
              Contact Our Team
              <svg viewBox="0 0 24 24" class="ml-2 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                <path :d="iconPaths.arrow" />
              </svg>
            </RouterLink>
          </div>

          <svg
            viewBox="0 0 24 24"
            class="hidden h-20 w-20 shrink-0 text-[#a8c4e2] xl:block"
            fill="none"
            stroke="currentColor"
            stroke-width="1.2"
          >
            <path :d="iconPaths.globe" />
          </svg>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="grid items-stretch gap-0 bg-white lg:grid-cols-[60%_40%]">
      <!-- Content on the left -->
      <div class="order-2 grid items-center gap-8 px-5 py-10 sm:px-7 md:grid-cols-[1fr_220px] md:px-10 lg:order-1 lg:px-12 xl:px-16">
        <div>
          <p class="flex items-center gap-2 text-sm font-extrabold">
            <span class="h-3 w-3 shrink-0 rounded-full bg-[#ffb900]"></span>
            About Indo-Baltic Trade, SIA
          </p>

          <h2 class="mt-3 text-3xl font-black leading-tight sm:text-4xl lg:text-4xl xl:text-5xl">
            Your Trusted Partner<br />in Europe
          </h2>

          <p class="mt-4 max-w-2xl text-sm leading-7 text-slate-700 sm:text-base">
            We are a Latvia-based company, providing reliable and professional services
            in international trade, hospitality, e-commerce, immigration and employment.
            Our goal is to bridge opportunities between Europe and Asia with integrity,
            expertise and customer focus.
          </p>

          <RouterLink
            to="/contact"
            class="mt-6 inline-flex items-center rounded-xl bg-[#ffb900] px-5 py-3 text-sm font-extrabold text-[#092c59] shadow transition hover:bg-[#092c59] hover:text-white"
          >
            Know More About Us
            <svg viewBox="0 0 24 24" class="ml-2 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
              <path :d="iconPaths.arrow" />
            </svg>
          </RouterLink>
        </div>

        <div class="grid grid-cols-1 gap-4 border-l border-slate-200 pl-5 sm:grid-cols-2 md:grid-cols-1">
          <div
            v-for="item in aboutPoints"
            :key="item.text"
            class="flex items-center gap-3 text-sm font-semibold leading-5"
          >
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-slate-200 bg-white shadow-sm">
              <svg viewBox="0 0 24 24" class="h-5 w-5 text-[#092c59]" fill="none" stroke="currentColor" stroke-width="1.8">
                <path :d="iconPaths[item.icon]" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </span>
            <span>{{ item.text }}</span>
          </div>
        </div>
      </div>

      <!-- Image on the right -->
      <div class="relative order-1 min-h-[260px] overflow-hidden sm:min-h-[340px] lg:order-2 lg:min-h-[460px]">
        <img
          src="https://images.pexels.com/photos/33830451/pexels-photo-33830451.jpeg?auto=compress&cs=tinysrgb&w=1400"
          alt="Riga Latvia historic city architecture"
          class="absolute inset-0 h-full w-full object-cover object-center"
          loading="lazy"
        />
        <div class="absolute inset-y-0 left-0 w-5 -skew-x-12 bg-[#ffb900] sm:w-7"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#092c59]/10 via-transparent to-transparent"></div>
      </div>
    </section>

    <!-- NEWS -->
    <section id="news" class="mx-auto max-w-[1450px] px-4 py-7 sm:px-5 md:px-8">
      <div class="mb-5 flex items-center justify-center gap-3 sm:gap-4">
        <div class="h-px flex-1 bg-[#ffb900]"></div>
        <h2 class="text-center text-xl font-black md:text-2xl">Latest News & Events</h2>
        <div class="h-px flex-1 bg-[#ffb900]"></div>
      </div>

      <div class="grid gap-4 md:grid-cols-3">
        <article
          v-for="item in news"
          :key="item.title"
          class="flex overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:shadow-lg"
        >
          <img
            :src="photo(item.image, 400)"
            :alt="item.title"
            class="h-28 w-2/5 shrink-0 object-cover"
          />

          <div class="min-w-0 p-3">
            <h3 class="text-sm font-black">{{ item.title }}</h3>

            <p class="mt-2 text-xs leading-5 text-slate-600">
              {{ item.description }}
            </p>

            <RouterLink
              to="/contact"
              class="mt-2 inline-flex items-center text-xs font-extrabold text-blue-700"
            >
              Read More
              <svg viewBox="0 0 24 24" class="ml-1 h-3 w-3" fill="none" stroke="currentColor" stroke-width="2">
                <path :d="iconPaths.arrow" />
              </svg>
            </RouterLink>
          </div>
        </article>
      </div>
    </section>

    <SiteFooter />

  </div>
</template>
