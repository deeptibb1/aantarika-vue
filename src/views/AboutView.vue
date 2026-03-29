<template>
  <div class="about-page">
    <!-- Header -->
    <header class="pages-header bg-img valign" data-background="/assets/img/about/1.jpg" data-overlay-dark="0" style="width: 100%; height:50vh; min-height:400px; display:flex; align-items:center;">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="cont text-center">
              <div class="path">
                <router-link to="/">Home</router-link><span>/</span><router-link to="/about" class="active">About Us</router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- About Section -->
    <section class="about section-padding">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <div class="numbers">
              <div class="row">
                <div class="col-sm-6">
                  <div class="item mb-50">
                    <h3><span class="nbr custom-font">500+</span></h3>
                    <h6>Projects Completed</h6>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="item mb-50">
                    <h3><span class="nbr custom-font">10</span></h3>
                    <h6>Years Warranty <br> & Lifetime Support</h6>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="item">
                    <h3><span class="nbr custom-font">60-120</span></h3>
                    <h6>Working days <br> Completion Time</h6>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="item">
                    <h3><span class="nbr custom-font">100%</span></h3>
                    <h6>Client Satisfaction </h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="txt-cont">
              <p class="mb-20 playfont">
                <b style="color: #000;">Our Promise: Timeless Design, Enduring Relevance</b> <br>
                Beyond completion, we promise enduring relevance.
                Our dedication to employing premium resources reflects in the longevity and timelessness of every design,
                ensuring it remains eternally relevant.
              </p>
              <p class="playfont">
                <b style="color: #000;">Our Legacy: Transformative Innovation </b><br>
                We've redefined the landscape of interior design, placing innovation and transformation at our core.
                Aantarika isn't just a design studio; it's an embodiment of visionary, transformative design.
                we invite you to embark on a journey where your dreams meet design innovation, promising an unparalleled narrative of elegance,
                excellence, and enduring beauty."
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Video Section -->
    <section class="services halfbg">
      <div class="container-fluid">
        <div class="video-wrapper section-padding bg-img valign" data-background="/assets/img/projects/project2/header.jpg" data-overlay-dark="4">
          <div class="full-width text-center">
            <a class="vid" href="https://www.youtube.com/watch?v=d0ACH53HOi4" target="_blank">
              <div class="vid-butn">
                <span class="icon">
                  <i class="fas fa-play"></i>
                </span>
              </div>
            </a>
          </div>
        </div>
      </div>
      <div class="container ontop">
        <div class="row">
          <div class="col-lg-3 col-md-6 item-bx">
            <h2 class="custom-font numb">01</h2>
            <h6 class="mb-20">Custom Design Solutions</h6>
            <p>At Aantarika, we specialize in crafting custom-designed interiors. Our top-rated team meticulously crafts every detail...</p>
          </div>
          <div class="col-lg-3 col-md-6 item-bx">
            <h2 class="custom-font numb">02</h2>
            <h6 class="mb-20">Turn-key Projects</h6>
            <p>Our turn-key approach ensures a seamless experience from start to finish. From design ideation to the final execution...</p>
          </div>
          <div class="col-lg-3 col-md-6 item-bx">
            <h2 class="custom-font numb">03</h2>
            <h6 class="mb-20">Premium Quality</h6>
            <p>Aantarika is renowned for our commitment to premium quality in every aspect of interior design...</p>
          </div>
          <div class="col-lg-3 col-md-6 item-bx">
            <h2 class="custom-font numb">04</h2>
            <h6 class="mb-20">Material diversity</h6>
            <p>Embracing a diverse array of materials, Our innovative designs and high-quality finishes set us apart...</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Skills Section -->
    <div class="skills-sec section-padding pt-80">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 valign">
            <div class="skills-box full-width">
              <div class="skill-item">
                <h6>High-end craftsmanship</h6>
                <div class="skill-progress">
                  <div class="progres custom-font" data-value="100%" style="width: 100%;"></div>
                </div>
              </div>
              <div class="skill-item">
                <h6>Luxe’ Designs</h6>
                <div class="skill-progress">
                  <div class="progres custom-font" data-value="100%" style="width: 100%;"></div>
                </div>
              </div>
              <div class="skill-item">
                <h6>End-to-end Solutions</h6>
                <div class="skill-progress">
                  <div class="progres custom-font" data-value="100%" style="width: 100%;"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="content">
              <h4 class="playfont line-height-50 mb-20">Providing Customized Design Solutions for every space</h4>
              <p class="mb-10">
                Renowned for our high-end craftsmanship and personalized touch, we're among the top names in interior design...
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Team Section migrated from about.blade.php -->
    <section class="team tmgrid section-padding" style="margin-top: -100px;">
        <div class="container">
            <div class="section-head text-center">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-8 col-sm-10">
                        <h6 class="custom-font">SAY HELLO TO.</h6>
                        <h4 class="playfont">MEET THE FOUNDERS</h4>
                    </div>
                </div>
            </div>
            <div class="row">
                 <div class="item image-height col-lg-4 col-md-6">
                    <div class="img">
                        <img src="/assets/img/team/shreyas_p.png" alt="Shreyas Puttappa">
                    </div>
                    <div class="info">
                        <h5>Shreyas Puttappa</h5>
                        <span>CEO, Co-Founder</span>
                    </div>
                </div>
                <div class="item col-lg-4 col-md-6">
                    <div class="img">
                        <img src="/assets/img/team/venkat.jpg" alt="Venkatasubramanya K V">
                    </div>
                    <div class="info">
                        <h5>Venkatasubramanya K V</h5>
                        <span>COO, Co-Founder</span>
                    </div>
                </div>
                <div class="item col-lg-4 col-md-6">
                    <div class="img">
                        <img src="/assets/img/team/shreyas_r.jpg" alt="Shreyas Ramamurthy">
                    </div>
                    <div class="info">
                        <h5>Shreyas Ramamurthy</h5>
                        <span>CSO, Co-Founder</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
  </div>
</template>

<script>
export default {
  name: 'AboutView',
  mounted() {
    if (window.jQuery) {
      // Re-trigger background image setting
      var pageSection = window.jQuery(".bg-img, section");
      pageSection.each(function() {
        if (window.jQuery(this).attr("data-background")) {
          window.jQuery(this).css(
            "background-image",
            "url(" + window.jQuery(this).data("background") + ")"
          );
        }
      });
    }
  }
}
</script>

<style scoped>
/* Scoped css */
</style>
