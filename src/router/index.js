import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import AboutView from '../views/AboutView.vue';
//import ProjectsView from '../views/ProjectsView.vue';
import ProjectsView from "@/views/ProjectsView.vue"
import TestimonialsView from "@/views/TestimonialsView.vue"
import ContactView from '../views/ContactView.vue';
//import TestimonialsView from '../views/TestimonialsView.vue';
import BlogsView from '../views/BlogsView.vue';
import CareersView from '../views/CareersView.vue';
import ResidentialInteriorDesigners from "@/views/ResidentialInteriorDesigners.vue";
import ModularKitchenDesigners from "@/views/ModularKitchenDesigners.vue";
import CommercialInteriorDesigners from "@/views/CommercialInteriorDesigners.vue";

const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomeView
  },
  {
    path: '/about',
    name: 'About',
    component: AboutView
  },
  {
    path: '/projects/:type?',
    name: 'Projects',
    component: ProjectsView
  },
  {
    path: '/contact',
    name: 'Contact',
    component: ContactView
  },
  {
    path: "/residential-interior-designers-in-bangalore",
    name: 'residentialInteriorDesigner',
    component: ResidentialInteriorDesigners
  },
  {
    path: '/modular-kitchen-designers-in-bangalore',
    name: 'modularKitchenDesigners',
    component: ModularKitchenDesigners
  },
  {
    path: '/commercial-interior-designers-in-bangalore',
    name: 'commercialInteriorDesigners',
    component: CommercialInteriorDesigners
  },
  //{
  // path: '/residential-interior-designers-in-bangalore',
  //redirect: '/projects/Residential'
  //},
  //{
  //path: '/modular-kitchen-designers-in-bangalore',
  //redirect: '/projects/Residential'
  //},
  //{
    //path: '/commercial-interior-designers-in-bangalore',
    //redirect: '/projects/Commercial'
  //},
  {
    path: '/careers',
    name: 'Careers',
    component: CareersView
  },
  {
    path: '/blogs',
    name: 'Blogs',
    component: BlogsView
  },
  {
    path: '/testimonials',
    name: 'Testimonials',
    component: TestimonialsView
  }
];

const router = createRouter({
  history: createWebHistory(process.env.BASE_URL),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition;
    } else {
      return { top: 0 };
    }
  }
});

export default router;
