import { createRouter, createWebHistory } from 'vue-router'

import Home from '../views/home.vue'
import AboutUs from '../views/AboutUs.vue'
import Services from '../views/services.vue'
import ServiceDetail from '../views/ServiceDetail.vue'
import Contact from '../views/contact.vue'

const routes = [
    {
        path: '/',
        name: 'home',
        component: Home,
    },
    {
        path: '/about-us',
        name: 'about',
        component: AboutUs,
    },
    {
        path: '/services',
        name: 'services',
        component: Services,
    },
    {
        path: '/services/:slug',
        name: 'service.detail',
        component: ServiceDetail,
        props: true,
    },
    {
        path: '/contact',
        name: 'contact',
        component: Contact,
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 }
    },
})

export default router