<template>
  <section class="hero-slider">
    <!-- SLIDES -->
    <div
      class="slides"
      :style="{ transform: `translateX(-${currentIndex * 100}%)` }"
    >
      <div
        v-for="(img, index) in images"
        :key="index"
        class="slide"
        :style="{ backgroundImage: `url(${img})` }"
      ></div>
    </div>

    <!-- DARK OVERLAY -->
    <div class="dark-overlay"></div>

    <!-- CONTENT -->
    <div class="hero-content">
      <p class="brand-text">AANTARIKA</p>

      <h1 class="hero-title">
        Creating interiors that mirror your essence
      </h1>

      <button class="hero-btn">GET QUOTE</button>
    </div>

    <!-- COUNT -->
    <div class="count">
      {{ currentIndex + 1 }}/{{ images.length }}
    </div>

    <!-- NAVIGATION -->
    <button class="nav-btn next" @click="nextSlide">&#10095;</button>
    <button class="nav-btn prev" @click="prevSlide">&#10094;</button>
  </section>
</template>

<script>
export default {
  name: "HeroSlider",
  data() {
    return {
      currentIndex: 0,
      interval: null,
      images: [
        "/assets/img/home/1.avif",
        "/assets/img/home/3.avif",
        "/assets/img/home/8-1.avif",
        "/assets/img/home/8.avif",
      ],
    };
  },
  mounted() {
    this.interval = setInterval(() => {
      this.nextSlide();
    }, 2500);
  },
  beforeUnmount() {
    clearInterval(this.interval);
  },
  methods: {
    nextSlide() {
      this.currentIndex = (this.currentIndex + 1) % this.images.length;
    },
    prevSlide() {
      this.currentIndex =
        (this.currentIndex - 1 + this.images.length) % this.images.length;
    },
  },
};
</script>

<style scoped>
.hero-slider {
  height: 100vh;
  width: 100%;
  overflow: hidden;
  position: relative;
}

.slides {
  display: flex;
  height: 100%;
  width: 100%;
  transition: transform 1s ease-in-out;
}

.slide {
  min-width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
}

/* DARK EFFECT LIKE ORIGINAL WEBSITE */
.dark-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.55);
  z-index: 2;
}

/* CONTENT */
.hero-content {
  position: absolute;
  top: 50%;
  left: 8%;
  transform: translateY(-50%);
  z-index: 3;
  color: white;
  max-width: 750px;
  text-align: left;
}

.brand-text {
  letter-spacing: 5px;
  opacity: 0.7;
  font-size: 14px;
  margin-bottom: 15px;
}

.hero-title {
  font-size: 52px;
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 25px;
}

.hero-btn {
  padding: 12px 28px;
  background: #bfbfbf;
  border: none;
  font-weight: 600;
  cursor: pointer;
  letter-spacing: 2px;
}

/* COUNT */
.count {
  position: absolute;
  top: 110px;
  right: 90px;
  z-index: 3;
  font-size: 28px;
  font-weight: 700;
  color: white;
}

/* NAV BUTTONS */
.nav-btn {
  position: absolute;
  right: 40px;
  z-index: 3;
  background: transparent;
  border: 1px solid rgba(255, 255, 255, 0.5);
  color: white;

  padding: 10px 15px;
  font-size: 20px;
  cursor: pointer;
}

.next {
  top: 60%;
}

.prev {
  top: 70%;
}

@media (max-width: 768px) {
  .hero-title {
    font-size: 32px;
  }

  .count {
    top: 80px;
    right: 30px;
    font-size: 20px;
  }
}
</style>
