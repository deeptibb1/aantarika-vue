<template>
  <nav class="navbar change navbar-expand-lg">
    <div class="container">
      <!-- Logo -->
      <router-link class="logo" to="/" style="width:220px;" @click="handleHomeClick">
        <img src="/assets/img/logo/logo3a.png" alt="logo">
      </router-link>

      <button class="navbar-toggler" type="button" @click="toggleMobileMenu" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="icon-bar"><i class="fas fa-bars"></i></span>
      </button>

      <!-- navbar links -->
      <div class="collapse navbar-collapse" id="navbarSupportedContent" ref="navbarCollapse">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <router-link class="nav-link" to="/" @click="handleHomeClick">Home</router-link>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/about">About</router-link>
          </li>
          
          <li class="nav-item dropdown" @mouseenter="openDropdown('services')" @mouseleave="closeDropdown('services')">
            <a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent="toggleDropdown('services')" aria-haspopup="true" :aria-expanded="activeDropdown === 'services'">Services</a>
            <div class="dropdown-menu" :class="{ show: activeDropdown === 'services' }">
              <router-link class="dropdown-item" to="/residential-interior-designers-in-bangalore" @click="activeDropdown = null">Full Home Interior Designing</router-link>
              <router-link class="dropdown-item" to="/modular-kitchen-designers-in-bangalore" @click="activeDropdown = null">Modular Kitchen Designing</router-link>
              <router-link class="dropdown-item" to="/commercial-interior-designers-in-bangalore" @click="activeDropdown = null">Commercial Interior Designing</router-link>
            </div>
          </li>

          <li class="nav-item dropdown" @mouseenter="openDropdown('portfolio')" @mouseleave="closeDropdown('portfolio')">
            <a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent="toggleDropdown('portfolio')" aria-haspopup="true" :aria-expanded="activeDropdown === 'portfolio'">Portfolio</a>
            <div class="dropdown-menu" :class="{ show: activeDropdown === 'portfolio' }">
              <router-link class="dropdown-item" to="/projects" @click="activeDropdown = null">Projects</router-link>
              <router-link class="dropdown-item" to="/testimonials" @click="activeDropdown = null">Testimonials</router-link>
            </div>
          </li>
          <li class="nav-item">
            <router-link class="nav-link" to="/blogs">Insights</router-link>
          </li>
          <li class="nav-item dropdown" @mouseenter="openDropdown('connect')" @mouseleave="closeDropdown('connect')">
            <a class="nav-link dropdown-toggle" href="#" role="button" @click.prevent="toggleDropdown('connect')" aria-haspopup="true" :aria-expanded="activeDropdown === 'connect'">Connect</a>
            <div class="dropdown-menu" :class="{ show: activeDropdown === 'connect' }">
              <router-link class="dropdown-item" to="/contact" @click="activeDropdown = null">Contact Us</router-link>
              <router-link class="dropdown-item" to="/careers" @click="activeDropdown = null">Careers</router-link>
            </div>
          </li>
        </ul>
        <div class="social-icon">
          <a href="https://www.instagram.com/aantarika_design?igsh=MTAyNHZucW8zMmRw" target="_blank"><i class="fab fa-instagram"></i></a>
          <a href="https://youtube.com/@aantarika3184?si=4Rb-AakfkbwEPBcA" target="_blank"><i class="fab fa-youtube"></i></a>
          <a href="https://wa.me/918861191099" target="_blank"><i class="fab fa-whatsapp"></i></a>
          <a href="https://www.facebook.com/profile.php?id=61550529658790" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="#0" target="_blank"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
    </div>
  </nav>
</template>

<script>
export default {
  name: 'AppHeader',
  data() {
    return {
      activeDropdown: null,
      mobileMenuOpen: false
    };
  },
  methods: {
    toggleDropdown(name) {
      if (this.activeDropdown === name) {
        this.activeDropdown = null;
      } else {
        this.activeDropdown = name;
      }
    },
    openDropdown(name) {
      // desktop hover effect
      if (window.innerWidth > 991) {
        this.activeDropdown = name;
      }
    },
    closeDropdown(name) {
      // desktop hover effect
      if (window.innerWidth > 991) {
        if (this.activeDropdown === name) {
          this.activeDropdown = null;
        }
      }
    },
    toggleMobileMenu() {
      // Optional: Logic if we wanted to manual control, but bootstrap handles the collapse.
      // We can just track state if needed, or do nothing.
      this.mobileMenuOpen = !this.mobileMenuOpen;
    },
    handleHomeClick() {
      if (this.$route.path === '/') {
        window.dispatchEvent(new CustomEvent('trigger-home-loading'));
      }
    }
  },
  watch: {
    '$route'() {
      this.activeDropdown = null;
      // Close mobile menu on route change if needed
      // If using bootstrap collapse, we might need jQuery to close it or let user do it.
      if (window.jQuery && window.jQuery('.navbar-collapse').hasClass('show')) {
        window.jQuery('.navbar-collapse').collapse('hide');
      }
    }
  }
}
</script>

<style scoped>
/* Scoped styles can go here, or rely on global style.css */
</style>
