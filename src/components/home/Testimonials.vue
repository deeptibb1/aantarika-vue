<template>
  <section class="testimonials grid section-padding">
    <div class="container">
      <div class="section-head text-center">
        <div class="row justify-content-center">
          <div class="col-lg-6 col-md-8 col-sm-10">
            <h6 class="custom-font wow fadeInDown" data-wow-delay=".3s">Aantarika's Trusted Design</h6>
            <h4 class="playfont wow flipInX" data-wow-delay=".5s">What People Say?</h4>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="testim owl-carousel owl-theme" ref="testimonialsCarousel">
            <div 
              class="item wow fadeInUp" 
              data-wow-delay=".3s"
              v-for="(item, index) in testimonials" 
              :key="index"
            >
              <span class="quote-icon">
                <img src="/assets/img/clients/quote.svg" alt="quote" title="quote">
              </span>
              <div class="cont">
                <p class="playfont">"{{ item.content }}"</p>
              </div>
              <div class="info">
                <div class="author">
                  <img :src="item.image" :alt="item.name">
                </div>
                <h6>
                  {{ item.name }}
                  <span>{{ item.role }}</span>
                </h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: "HomeTestimonials",
  data() {
    return {
      testimonials: [
        {
          content: "We chose Aantarika after looking at 3-4 interior designers as their work was classy... Very happy to have chosen Aantarika.",
          image: "/assets/img/reviews/s.png",
          name: "S V",
          role: "Aantarika Customer"
        },
        {
          content: "Excellent execution and timely delivery. The team understood our requirements perfectly and delivered a home we love.",
          image: "/assets/img/reviews/s.png", // Using placeholder if specific img not available
          name: "Rahul K",
          role: "Happy Client"
        },
        {
          content: "Professionalism at its best. From design to handover, everything was smooth. Highly recommend Aantarika for home interiors.",
          image: "/assets/img/reviews/s.png",
          name: "Priya M",
          role: "Home Owner"
        }
      ]
    };
  },
  mounted() {
    this.initCarousel();
  },
  methods: {
    initCarousel() {
      // Check if jQuery and owlCarousel are available
      if (window.jQuery && window.jQuery.fn.owlCarousel) {
        window.jQuery(this.$refs.testimonialsCarousel).owlCarousel({
          loop: true,
          margin: 30,
          nav: false,
          dots: true,
          autoplay: true,
          autoplayTimeout: 4000,
          responsive: {
            0: {
              items: 1
            },
            768: {
              items: 2
            },
            1024: {
              items: 3 // Set to 3 for desktop to match typical testimonial layouts
            }
          }
        });
      } else {
        console.warn("OwlCarousel not loaded");
      }
    }
  }
};
</script>

<style scoped>
/* Scoped styles if needed to override global styles */
.testim .item {
  margin: 15px; /* Add some margin for the carousel items */
}
</style>
