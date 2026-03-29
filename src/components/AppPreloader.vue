<template>
  <div id="preloader-overlay" :class="{ 'is-hidden': isDone }" :key="preloaderKey">
    <div class="preloader-content">
      <!-- Sequential Letters -->
      <div class="letter-sequence">
        <span v-for="(char, index) in characters" :key="index" 
              :style="{ '--delay': (index * 0.4) + 's' }">
          {{ char }}
        </span>
      </div>
      <!-- Final Logo -->
      <div class="loading-logo-final" :style="{ '--delay': (characters.length * 0.4) + 's' }">
        <img src="/assets/img/logo/OnlyLogo.png" alt="Logo">
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AppPreloader',
  data() {
    return {
      preloaderKey: 0,
      isDone: false,
      characters: ['A', 'A', 'N', 'T', 'A', 'R', 'I', 'K', 'A']
    };
  },
  mounted() {
    window.addEventListener('trigger-home-loading', this.runPreloader);
    this.startSequence();
  },
  beforeUnmount() {
    window.removeEventListener('trigger-home-loading', this.runPreloader);
  },
  methods: {
    runPreloader() {
      this.preloaderKey++;
      this.$nextTick(() => {
          this.startSequence();
      });
    },
    startSequence() {
      this.isDone = false;
      // Total sequence time: (9 chars * 0.4s) + 1s logo + buffer
      const totalTime = (this.characters.length * 400) + 1500;
      setTimeout(() => {
        this.isDone = true;
      }, totalTime);
    }
  },
  watch: {
    '$route'(to) {
      if (to.path === '/') {
        this.runPreloader();
      }
    }
  }
}
</script>

<style scoped>
#preloader-overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: #000;
  z-index: 10000;
  display: flex;
  align-items: center;
  justify-content: center;
}
#preloader-overlay.is-hidden {
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.6s ease, visibility 0.6s ease;
}
.preloader-content {
  position: relative;
  width: 100%;
  height: 1px; /* The line height */
  background: rgba(255, 255, 255, 0.1); /* Subtle line */
  display: flex;
  align-items: center;
  justify-content: center;
}
.letter-sequence span {
  position: absolute;
  bottom: 20px; /* Above the line */
  left: 50%;
  transform: translateX(-50%);
  font-family: 'Teko', sans-serif;
  font-size: 80px;
  color: #9a9191;
  text-transform: uppercase;
  opacity: 0;
  pointer-events: none;
  animation: fadeInOut 0.5s ease-in-out forwards;
  animation-delay: var(--delay);
}
.loading-logo-final {
  position: absolute;
  bottom: 20px; /* Above the line */
  left: 50%;
  transform: translateX(-50%);
  opacity: 0;
  animation: fadeInLogo 1s ease-in-out forwards;
  animation-delay: var(--delay);
}
.loading-logo-final img {
  width: 80px;
  height: auto;
}
@keyframes fadeInOut {
  0% { opacity: 0; transform: translate(-50%, 0); }
  50% { opacity: 1; transform: translate(-50%, -10px); }
  100% { opacity: 0; transform: translate(-50%, -20px); }
}
@keyframes fadeInLogo {
  from { opacity: 0; transform: translate(-50%, 0); }
  to { opacity: 1; transform: translate(-50%, -10px); }
}
</style>
