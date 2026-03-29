<template>
  <footer style="background: #040406;">
    <div class="container-fluid footer-container">
      <div class="footer-map">
        <div class="mt-4">
          <a href="https://maps.app.goo.gl/TsDkrWC97MbUfGpK7">
            <img id="mapImage" src="https://aantarika.com/assets/img/extra/map3.jpg" alt="Map Image" usemap="#imageMap">
          </a>
          <map name="imageMap">
            <area id="clickableArea" shape="rect" coords="" href="https://maps.app.goo.gl/cy7txcZcfYwvo3dE6" alt="Clickable Area" target="_blank">
            <area id="clickableArea1" shape="rect" coords="" href="https://maps.app.goo.gl/iyAznbUHE7EM8AWQ7" alt="Clickable Area" target="_blank">
          </map>
        </div>
      </div>
      <div class="footer-content">
        <div class="footer-column about">
          <img src="/assets/img/logo/logo3a.png" alt="Aantarika Logo" class="logo">
          <p>We are Aantarika, the Leading Luxury Interior Designers in Bangalore.</p>
          <div class="footer-column services mt-3">
            <h3>Get in touch with us</h3>
            <p style="color: #fff;">Promising an unparalleled narrative of elegance, excellence, and enduring beauty.</p>
            
            <a v-if="!isLeadingLuxuryInfoPage" @click.prevent="openModal" class="btn-curve btn-bord btn-lit mt-10">
              <span>Send request</span>
            </a>
            
            <h3>Address</h3>
            <p style="color: #fff;">546, 9th Cross Rd, 3rd Phase, J. P. Nagar, Bengaluru, Karnataka 560078.</p>
            
            <div v-if="!isJayanagarPage" class="map_div_main">
              <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d486.11934659950725!2d77.59718881418274!3d12.910628425109708!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bae150bb893776b%3A0x3d8c02b09135fd26!2sAantarika%20-%20Interior%20Design%20Studio!5e0!3m2!1sen!2sin!4v1753767843766!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>

        <div class="footer-column links">
          <h3>Quick Links</h3>
          <ul>
            <li><router-link to="/">Home</router-link></li>
            <li><router-link to="/about">About Us</router-link></li>
            <li><router-link to="/projects">Projects</router-link></li>
            <li><router-link to="/testimonials">Testimonials</router-link></li>
            <li><router-link to="/blogs">Insights</router-link></li>
            <li><router-link to="/contact">Contact Us</router-link></li>
            <li><router-link to="/careers">Careers</router-link></li>
          </ul>
        </div>
        <div class="footer-column services">
          <h3>Our Services</h3>
          <ul>
            <li><router-link to="/residential-interior-designers-in-bangalore">Residential Interior Designers in Bangalore</router-link></li>
            <li><router-link to="/modular-kitchen-designers-in-bangalore">Custom Modular Kitchen in Bangalore</router-link></li>
            <li><router-link to="/3-bhk-interior-design-studio-in-bangalore">Interior Design for 3 BHK Flat</router-link></li>
            <li><router-link to="/interior-design-firms-in-bangalore">Interior Design Firms in Bangalore</router-link></li>
            <li><router-link to="/interior-designers-in-whitefield">Interior Designers In Whitefield</router-link></li>
            <li><router-link to="/commercial-interior-designers-in-bangalore">Commercial Interior Designers In Bangalore</router-link></li>
            <li><router-link to="/interior-designers-hsr-layout-bangalore">Interior Designers in HSR Layout</router-link></li>
            <li><router-link to="/interior-designers-in-sarjapur-road">Interior Designers In Sarjapur Road</router-link></li>
            <li><router-link to="/interior-designers-in-jayanagar">Interior Designers In Jayanagar</router-link></li>
            <li><router-link to="/interior-designers-in-electronic-city">Interior Designers In Electronic City</router-link></li>
            <li><router-link to="/interior-designers-in-jpnagar">Interior Designers In JP Nagar</router-link></li>
            <li><router-link to="/interior-designers-in-marathahalli">Interior Designers In Marathahalli</router-link></li>
            <li><router-link to="/best-interior-designers-company-in-bangalore">Best Interior Designers Company In Bangalore</router-link></li>
            <li><router-link to="/luxury-interior-designers-in-bangalore">Luxury Interior Designers In Bangalore</router-link></li>
            <li><router-link to="/interior-design-studio-bangalore">Interior Design Studio Bangalore</router-link></li>
          </ul>
        </div>
        <div class="footer-column contacts">
          <h3 class="mt-10">General Enquiries:</h3>
          <p><img src="/assets/img/footer/Email-icon.png" alt=""><a href="mailto:info@aantarika.com"> info@aantarika.com</a></p>
          <p><img src="/assets/img/footer/Phone-icon.png" alt=""><a href="tel:9686360414">+91 9686360414</a></p>
          <p><img src="/assets/img/footer/Phone-icon.png" alt=""><a href="tel:9606054606"> +91 9606054606</a></p>
          <h3>Services:</h3>
          <p><a href="mailto:service@aantarika.com">service@aantarika.com</a></p>
          <h3>Careers:</h3>
          <p><a href="mailto:careers@aantarika.com">careers@aantarika.com</a></p>
          <div class="social-icons">
            <a href="https://www.instagram.com/aantarika_design?igsh=MTAyNHZucW8zMmRw" target="_blank"><img src="/assets/img/footer/Instagram-icon.png" alt=""></a>
            <a href="https://youtube.com/@aantarika3184?si=4Rb-AakfkbwEPBcA" target="_blank"><img src="/assets/img/footer/youtube-icon.png" alt=""></a>
            <a href="https://wa.me/message/X2GF545W6EEOF1" target="_blank"><img src="/assets/img/footer/whatsapp.png" alt=""></a>
            <a href="https://www.facebook.com/profile.php?id=61550529658790" target="_blank"><img src="/assets/img/footer/facebook-icon.png" alt=""></a>
            <a href="#0" target="_blank"><img src="/assets/img/footer/linked-in-icon.png" alt=""></a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p>Our <router-link to="/privacy_policy">Privacy Policy</router-link></p>
        <p>COPYRIGHT 2025. ALL RIGHTS RESERVED</p>
      </div>
    </div>
    
    <div v-if="!isLeadingLuxuryInfoPage" class="fix-poopup">
      <a @click.prevent="openModal" class="btn-curve btn-bord btn-lit">
        <span>Send request</span>
      </a>
    </div>
  </footer>
</template>

<script>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

export default {
  name: 'AppFooter',
  setup() {
    const route = useRoute();

    const isLeadingLuxuryInfoPage = computed(() => {
      // Logic from blade: @unless(request()->is('leading-luxury-interior-designers'))
      return route.path === '/leading-luxury-interior-designers';
    });

    const isJayanagarPage = computed(() => {
      // Logic from blade: @unless(request()->is('interior-designers-in-jayanagar'))
      return route.path === '/interior-designers-in-jayanagar';
    });

    const openModal = () => {
      // Emit event or call global method if available
      // For now, we'll try to trigger the global openModal function if it exists globally from scripts.js
      if (window.openModal) {
        window.openModal();
      } else {
        console.log('Open modal requested (Global function not found)');
      }
    };

    return {
      isLeadingLuxuryInfoPage,
      isJayanagarPage,
      openModal
    };
  }
}
</script>

<style scoped>
/* Scoped styles */
.hidden {
  display: none;
}
.map_div_main {
  width: 320px;
  height: 180px;
}
</style>
