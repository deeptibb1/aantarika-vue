<template>
  <div class="main-layout">
    <AppPreloader />
    <AppHeader />
    <router-view />
    <ContactModal />
    <HappyCustomer />
    <AppFooter />
    
    <!-- Custom Cursor -->
    <div class="mouse-cursor cursor-outer"></div>
    <div class="mouse-cursor cursor-inner"></div>
  </div>
</template>

<script>
import AppHeader from '@/components/AppHeader.vue';
import AppFooter from '@/components/AppFooter.vue';
import AppPreloader from '@/components/AppPreloader.vue';
import ContactModal from '@/components/ContactModal.vue';


export default {
  name: 'MainLayout',
  components: {
    AppHeader,
    AppFooter,
    AppPreloader,
    ContactModal

  }
}
</script>

<style>

</style>
