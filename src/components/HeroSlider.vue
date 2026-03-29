<template>
  <header class="slider">
    <div class="swiper-container parallax-slider">
      <div class="swiper-wrapper">
        <div class="swiper-slide">
          <div class="bg-img valign" data-background="/assets/img/home/SAN_6646a.avif" data-overlay-dark="6"
            aria-label="Modern living room design by top interior designers in Bangalore"
            title="Stylish home interior by Aantarika – Leading interior designers in Bangalore">
            <div class="container">
              <div class="row">
                <div class="col-lg-10 offset-lg-1">
                  <div class="caption hmone">
                    <h5 class="thin custom-font animated" data-splitting>Aantarika</h5>
                    <h1>Best Interior Designers in Bangalore</h1>
                    <h2 data-splitting><a href="#0">Where elegance meets innovation</a>
                    </h2>
                    <a @click.prevent="openModal" class="btn-curve btn-bord btn-lit mt-30">
                      <span>Book Us</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="bg-img valign" data-background="/assets/img/home/143A1429a.avif" data-overlay-dark="5"
            aria-label="Contemporary bedroom interiors by best interior designers in Bangalore"
            title="Elegant bedroom interior by Aantarika – Home interior designers in Bangalore">
            <div class="container">
              <div class="row">
                <div class="col-lg-10 offset-lg-1">
                  <div class="caption hmone">
                    <h5 class="thin custom-font animated" data-splitting>Aantarika</h5>
                    <h2 data-splitting><a href="#0">
                        Creating interiors that mirror your essence
                      </a></h2>
                    <a @click.prevent="openModal" class="btn-curve btn-bord btn-lit mt-30">
                      <span>Get quote</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="bg-img valign" data-background="/assets/img/home/SAN_9924a.avif" data-overlay-dark="6"
            aria-label="Luxury home interiors crafted by interior decorators in Bangalore"
            title="Premium living space by Aantarika – Interior designers in Bangalore">
            <div class="container">
              <div class="row">
                <div class="col-lg-10 offset-lg-1">
                  <div class="caption hmone">
                    <h5 class="thin custom-font animated" data-splitting>Aantarika</h5>
                    <h2 data-splitting><a href="#0">
                        Crafting dreams into vibrant realities, one design at a time
                      </a>
                    </h2>
                    <a @click.prevent="openModal" class="btn-curve btn-bord btn-lit mt-30">
                      <span>Learn more</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-slide">
          <div class="bg-img valign" data-background="/assets/img/home/8.avif" data-overlay-dark="5"
            aria-label="Creative home interior ideas by leading interior designers in Bangalore"
            title="Innovative home décor by Aantarika – Top interior designers in Bangalore">
            <div class="container">
              <div class="row">
                <div class="col-lg-10 offset-lg-1">
                  <div class="caption hmone">
                    <h5 class="thin custom-font animated" data-splitting>Aantarika</h5>
                    <h2 data-splitting><a href="#0">
                        Designs that resonate, spaces that captivate, experiences that delight
                      </a></h2>
                    <a @click.prevent="openModal" class="btn-curve btn-bord btn-lit mt-30">
                      <span>Discover</span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- slider setting -->
      <div class="setone">
        <div class="swiper-button-next swiper-nav-ctrl next-ctrl">
          <i class="fas fa-chevron-right"></i>
        </div>
        <div class="swiper-button-prev swiper-nav-ctrl prev-ctrl">
          <i class="fas fa-chevron-left"></i>
        </div>
      </div>
      <div class="swiper-pagination top custom-font"></div>
    </div>
  </header>
</template>

<script>
export default {
  name: 'HeroSlider',
  methods: {
    openModal() {
      if (window.openModal) window.openModal();
    }
  },
  mounted() {
    // Re-trigger global scripts if needed to initialize swiper
    // scripts.js typically initializes Swiper on load.
    // Since this component might be mounted after load, we might need to manually trigger it.
    // However, looking at scripts.js (assumed), it might be using window.onload.
    // We'll rely on global scripts for now, but if the slider doesn't work, we'll need to extract the initialization code.
    // Typically `var swiper = new Swiper('.swiper-container', ...)`

    // Also data-background Images need to be set
    if (window.jQuery) {
      const pageSection = window.jQuery(".bg-img, section");

      pageSection.each(function () {
        if (window.jQuery(this).attr("data-background")) {
          window.jQuery(this).css(
            "background-image",
            "url(" + window.jQuery(this).data("background") + ")"
          );
        }
      });
    }

    // Initialize splitting animation
    if (window.Splitting) {
      window.Splitting();
    }
  }
}
</script>

<style scoped>
/* styles handled by global css */
</style>
