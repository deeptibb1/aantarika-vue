<template>
  <MainLayout />
</template>

<script>
import MainLayout from './layouts/MainLayout.vue';

export default {
  name: "App",
  components: {
    MainLayout
  }
};
</script>

<style>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  color: #2c3e50;
}

/* Reset and Global Styles from Blade if not covered by style.css */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
</style>

