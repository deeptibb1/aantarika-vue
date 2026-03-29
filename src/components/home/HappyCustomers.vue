<template>
  <section class="testimonials-video-section section-padding">
    <div class="container">
      <div class="section-head text-center">
        <h2>Hear From Our Happy Customers</h2>
      </div>

      <div class="owl-carousel owl-theme happy-video-carousel" ref="videoCarousel">
        <div
          class="item"
          v-for="(video, index) in videos"
          :key="index"
        >
          <div class="video-box">
            <iframe
              :src="video.embed"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen
            ></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "HappyCustomers",
  data() {
    return {
      videos: [
        {
          embed: "https://www.youtube.com/embed/2cDvpB46iyY",
        },
        {
          embed: "https://www.youtube.com/embed/4aHQyhLCaJs",
        },
        {
          embed: "https://www.youtube.com/embed/Mn0eTS8KAAM",
        },
        {
          embed: "https://www.youtube.com/embed/SYgw6R1qGkY",
        },
        {
          embed: "https://www.youtube.com/embed/tgbNymZ7vqY", // Added 5th video (placeholder ID)
        },
      ],
    };
  },

  mounted() {
    this.initCarousel();
  },

  methods: {
    initCarousel() {
      if (window.jQuery && window.jQuery.fn.owlCarousel) {
        window.jQuery(this.$refs.videoCarousel).owlCarousel({
          loop: true,
          margin: 30,
          nav: false,
          dots: true,
          dotsEach: true, // Force a dot for each item
          autoplay: true,
          autoplayTimeout: 4000,
          slideBy: 1, // Slide one item at a time
          responsive: {
            0: { items: 1 },
            768: { items: 2 },
            1200: { items: 2 },
          },
        });
      } else {
        console.error("Owl Carousel not loaded properly!");
      }
    },
  },
};
</script>

<style scoped>
.testimonials-video-section h2 {
  font-size: 45px;
  font-weight: 700;
  margin-bottom: 50px;
}


.video-box iframe {
  width: 100%;
  aspect-ratio: 16 / 9;
  height: 100%;
  border-radius: 6px;
}


</style>
