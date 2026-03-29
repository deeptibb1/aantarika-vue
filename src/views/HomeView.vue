<template>
  <div class="home-page">
    <HeroSlider />
    
    <!-- Start About -->
    <section class="about section-padding">
      <div class="container">
        <div class="row">
          <div class="col-lg-5">
            <div class="exp-img wow fadeInUp" data-wow-delay=".3s">
              <div class="img bg-img wow imago" data-background="/assets/img/home/1.avif"
              aria-label="Beautifully designed modern interiors by interior designers in Bangalore" title="Aantarika – Best interior designers in Bangalore">
                <div class="since custom-font">
                  <span>Since</span>
                  <span>2016</span>
                </div>
                <div class="years custom-font">
                  <h2>{{ yearsExperience }}</h2>
                  <h5>Years Experience</h5>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-7 valign">
            <div class="exp-content wow fadeInUp" data-wow-delay=".3s">
              <h6 class="sub-title">About Us</h6>
              <h2 class="mb-20">Aantarika Design Studio</h2>
              <p>Established in 2016, Aantarika was born from a passionate pursuit: designing spaces that transcend the ordinary.
                From our modest inception as a small, zealous team, we've evolved into a powerhouse of seasoned interior designers,
                pioneering transformative, innovative interiors.
              </p>
              <div class="numbers mt-50">
                <div class="row">
                  <div class="col-md-4">
                    <div class="item">
                      <h3><span class="nbr custom-font">500+</span></h3>
                      <h6>Projects Completed</h6>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="item">
                      <h3><span class="nbr custom-font">10</span></h3>
                      <h6>Years Warranty <br> & Lifetime Support </h6>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="item">
                      <h3><span class="nbr custom-font">100%</span></h3>
                      <h6>Client Satisfaction</h6>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End About -->

    <!-- Start Services -->
    <section class="portfolio full-bg">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-4 col-md-6 cluom current" data-tab="tab-1">
            <div class="info">
              <router-link to="/projects">
                <h5 class="item">Commercial</h5>
                <h6 class="playfont" style="text-transform:none;">Interior Design</h6>
                <p class="d-none">As trusted Commercial interior designers in Bangalore, we design workspaces that reflect
                  your brand’s identity while enhancing efficiency and comfort.</p>
              </router-link>
            </div>
            <div class="more">
              <router-link class="view-projects" to="/projects">View Projects <i class="fas fa-chevron-right"></i></router-link>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 cluom" data-tab="tab-2">
            <div class="info">
              <router-link to="/projects">
                <h5 class="item">Residential</h5>
                <h6 class="playfont" style="text-transform:none;">Interior Design</h6>
                <p class="d-none">Our home interior designers in Bangalore create harmonious living spaces by blending
                  style, functionality, and your personal story.</p>
              </router-link>
            </div>
            <div class="more">
              <router-link class="view-projects" to="/projects">View Projects <i class="fas fa-chevron-right"></i></router-link>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 cluom" data-tab="tab-3">
            <div class="info">
              <router-link to="/projects">
                <h5 class="item">Architectural</h5>
                <h6 class="playfont" style="text-transform:none;">Construction</h6>
                <p class="d-none">We offer innovative architectural design solutions that seamlessly integrate spatial
                  planning with aesthetic expression.</p>
              </router-link>
            </div>
            <div class="more">
              <router-link class="view-projects" to="/projects">View Projects <i class="fas fa-chevron-right"></i></router-link>
            </div>
          </div>
        </div>
      </div>
      <div class="glry-img">
        <div id="tab-1" class="bg-img tab-img current" data-background="/assets/img/home/8-1.avif" 
        data-overlay-dark="2" aria-label="Contemporary home interior by home interior designers in Bangalore" title="Stylish interiors by Aantarika – Interior decorators in Bangalore"></div>
        <div id="tab-2" class="bg-img tab-img" data-background="/assets/img/home/3.avif" data-overlay-dark="2"></div>
        <div id="tab-3" class="bg-img tab-img" data-background="/assets/img/home/archicture.avif" data-overlay-dark="2"></div>
      </div>
    </section>
    <!-- End Services -->

    <!-- Start Skills Circle -->
    <section class="skills-circle section-padding bg-img" data-background="/assets/img/home/DSC_2368.avif" data-overlay-dark="7" style="background-color: rgb(246, 247, 248);">
      <div class="container">
        <div class="section-head text-center">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 col-sm-10">
              <h6 class="custom-font wow fadeInDown" data-wow-delay=".3s">Aantarika</h6>
              <h4 class="playfont wow flipInX" data-wow-delay=".5s">Our Process</h4>
            </div>
          </div>
        </div>
        <div class="row wow fadeInUp" data-wow-delay=".3s">
          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="item text-center">
              <div class="skill" data-value="1">
                <span class="custom-font"><img src="/assets/img/extra/icons/1b.png" alt="Budgeting" title="Budgeting" style="width:120px"></span>
                <h6>Budgeting</h6>
              </div>
              <p>Financial Optimization Strategies</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="item text-center">
              <div class="skill" data-value="1">
                <span class="custom-font"><img src="/assets/img/extra/icons/2d.png" alt="3D Visuals"  title="3D Visuals" style="width:130px"></span>
                <h6>3D Visuals</h6>
              </div>
              <p>High-Fidelity Visualizations</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="item text-center">
              <div class="skill" data-value="1">
                <span class="custom-font"><img src="/assets/img/extra/icons/3.png" alt="Execution"  title="Execution" style="width:120px"></span>
                <h6>Execution</h6>
              </div>
              <p>Impeccable Implementation</p>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6">
            <div class="item text-center">
              <div class="skill" data-value="1">
                <span class="custom-font"><img src="/assets/img/extra/icons/4b.png" alt="Home Décor"  title="Home Décor" style="width:120px"></span>
                <h6>Home Décor</h6>
              </div>
              <p>Curated Selections for Spaces</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End Skills Circle -->

    <!-- Interior Designers in Bangalore section -->
    <section class=" interior_designers_new wow fadeInUp" data-wow-delay=".3s">
      <div class="container">
        <div class="interior_designers_new_main">
          <div class="interior_designers_new_img">
            <img src="/assets/img/new-pages-home/interior-designers-in-bangalore.avif" alt="ring Your Vision to Life with best Interior Designers in Bangalore" title="ring Your Vision to Life with best Interior Designers in Bangalore">
          </div>
          <div class="interior_designers_new_conent">
            <h2>Bring Your Vision to Life with best Interior Designers in Bangalore</h2>
            <p>Your home is more than just a space – it’s a reflection of your aspirations, personality, and lifestyle. At
              Aantarika – Design Studio, we transform your home into an extraordinary living experience. Our expert home
              interior designers in Bangalore craft spaces that balance aesthetics with functionality, ensuring every
              detail is tailored to your needs. Whether you're envisioning a cozy haven or a modern, sophisticated look,
              we bring your dream space to life with elegance and precision.</p>
            <div class="fix-poopup-1 mt-30">
              <a @click.prevent="openModal" class="btn-curve btn-bord btn-lit">
                <span>Learn More</span></a>
            </div>
          </div>
        </div>
      </div>
    </section>
    
    <!-- Benefits of Hiring -->
    <section class="benefits_hiring_section wow fadeInUp" data-wow-delay=".3s">
      <div class="container">
        <div class="seoservice-main">
          <div class="service-title w-100 mb-30">
            <h2>What Are the Benefits of Hiring Professional Home Interior Designers in Bangalore?</h2>
            <p>Partnering with professional home interior designers in Bangalore ensures your vision is translated into a
              functional and beautifully designed space. Here’s how they add value:</p>
          </div>
        </div>
        <div class="benefits_hiring_section_div_main">
          <div class="benefits_hiring_section_sub-1">
            <img src="/assets/img/new-pages-home/thoughtful-space-optimisation.webp" alt="Thoughtful Space Optimisation" title="Thoughtful Space Optimisation">
            <h4>Thoughtful Space Optimisation</h4>
            <p> Designers know how to make the most of every inch, ensuring layouts are both practical and aesthetically
              pleasing—especially important in urban homes.</p>
          </div>
          <div class="benefits_hiring_section_sub-1">
            <img src="/assets/img/new-pages-home/expert-material-style-guidance.webp" alt="Expert Material & Style Guidance" title="Expert Material & Style Guidance">
            <h4>Expert Material & Style Guidance</h4>
            <p>With deep knowledge of finishes, textures, and trends, professionals help you choose materials that suit
              your lifestyle, theme, and long-term maintenance needs.</p>
          </div>
        </div>
        <div class="benefits_hiring_section_div_main">
          <div class="benefits_hiring_section_sub-1">
            <img src="/assets/img/new-pages-home/smarter-budget-management.webp" alt="Smarter Budget Management" title="Smarter Budget Management">
            <h4>Smarter Budget Management</h4>
            <p> Professional designers plan meticulously to avoid rework and overspending—helping you achieve a premium
              finish within a controlled budget.</p>
          </div>
          <div class="benefits_hiring_section_sub-1">
            <img src="/assets/img/new-pages-home/hassle-free-project-coordination.webp" alt="Hassle-Free Project Coordination" title="Hassle-Free Project Coordination">
            <h4>Hassle-Free Project Coordination</h4>
            <p>From planning to final touches, top interior designers in Bangalore manage timelines, vendors, and quality
              control so you enjoy a stress-free experience.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Why Aantarika -->
    <section class="reasons_choose wow fadeInUp" data-wow-delay=".3s">
      <div class="container">
        <div class="seoservice-main">
          <div class="service-title w-100 mb-30">
            <h2>Why Aantarika is the Best Choice for Interior Design in Bangalore ?</h2>
            <p>At Aantarika, we go beyond conventional interior designing. We focus on bringing a personalised touch,
              ensuring every space reflects your unique preferences. Here’s what sets us apart:</p>
          </div>
        </div>
        <div class="reasons_choose_main">
          <div class="reasons_choose_sub">
            <img src="/assets/img/new-pages-home/award.png" alt="Award-Winning Design Expertise" title="Award-Winning Design Expertise">
            <h4>Award-Winning Design Expertise</h4>
            <p>Our team of leading interior designers in Bangalore brings creativity and innovation to every project.</p>
          </div>
          <div class="reasons_choose_sub">
            <img src="/assets/img/new-pages-home/custom.png" alt="Custom & Personalised Approach" title="Custom & Personalised Approach">
            <h4>Custom & Personalised Approach</h4>
            <p>We tailor every design to suit your taste, preferences, and lifestyle.</p>
          </div>
          <div class="reasons_choose_sub">
            <img src="/assets/img/new-pages-home/premium.png" alt="Premium Quality & Craftsmanship" title="Premium Quality & Craftsmanship">
            <h4>Premium Quality & Craftsmanship </h4>
            <p>We source high-grade materials and deliver meticulous workmanship to ensure lasting durability and timeless
              appeal.</p>
          </div>
        </div>
        <div class="reasons_choose_main_1">
          <div class="reasons_choose_sub">
            <img src="/assets/img/new-pages-home/on-time.png" alt="On-Time Project Completion" title="On-Time Project Completion">
            <h4>On-Time Project Completion</h4>
            <p>Transparency and efficiency define our work ethic, ensuring projects are completed on schedule.</p>
          </div>
          <div class="reasons_choose_sub">
            <img src="/assets/img/new-pages-home/end-to-end.png" alt="End-to-End Execution" title="End-to-End Execution">
            <h4>End-to-End Execution </h4>
            <p>From conceptualisation to final execution, we handle everything seamlessly.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Conclusion -->
    <section class="conclusion-sec wow fadeInUp" data-wow-delay=".3s">
      <div class="container">
        <div class="service-title text-center w-100">
          <h2 class="pb-40">Ready to Transform Your Space?</h2>
        </div>
        <p>Looking for the best interiors in Bangalore? Whether you need a stylish home makeover or sophisticated
          commercial interiors, Aantarika is here to bring your vision to life. As a trusted Interior Design Studio in
          Bangalore, we ensure that every project is a masterpiece of creativity and functionality.</p>
        <br>
        <p>Our expertise spans across premium services, from custom modular kitchen designs to full-scale architectural
          solutions. Recognised as luxury interior designers in Bangalore, we bring excellence and innovation to every
          project.</p>
      </div>
    </section>

    <!-- FAQ -->
    <section class="faq-seomain wow fadeInUp section-padding" data-wow-delay=".3s">
  <div class="container">
    <div class="faq-section">
      <h2 class="sub-heading my-4">Frequently Asked Questions (FAQs)</h2>

      <div class="faqs-container" itemscope itemtype="https://schema.org/FAQPage">

        <!-- FAQ 1 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">1. Who are the best interior designers in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              Aantarika - Design Studio is widely recognised as one of the top choices for top interior designers in Bangalore. Our reputation is built on delivering innovative, detail-oriented, and client-focused design solutions. We combine creativity with practicality to craft interiors that are both stunning and suited to your lifestyle.
            </div>
          </div>
        </div>

        <!-- FAQ 2 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">2. What do home interior designers in Bangalore do?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              Professional home interior designers in Bangalore specialise in transforming residential spaces through thoughtful planning and creative design. Their work includes developing layout plans, selecting colour schemes, choosing furniture, lighting, and decor elements all tailored to enhance both the look and functionality of your home.
            </div>
          </div>
        </div>

        <!-- FAQ 3 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">3. Where does Aantarika Design Studio provide interior design services in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              Aantarika Design Studio offers professional interior design services across several prominent locations in Bangalore. Whether you're looking for expert interior designers in Whitefield, Sarjapur Road, HSR Layout, or surrounding areas, our team ensures customised design solutions tailored to your lifestyle and space.
            </div>
          </div>
        </div>

        <!-- FAQ 4 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">4. Where can I find top-rated interior designers in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              You can find the best interior designers in Bangalore by researching well-reviewed firms like Aantarika – Design Studio. Look for professionals with strong portfolios, positive client feedback, and experience handling projects similar to yours. Choosing professional home interior designers in Bangalore with a proven track record will ensure your vision is brought to life with precision and style.
            </div>
          </div>
        </div>

        <!-- FAQ 5 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">5. When should I hire an interior designer for my home in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              It's best to bring in Top interior designers in Bangalore at the initial stages of your construction or renovation project. Early involvement allows the designer to align the aesthetics and structural elements from the beginning, making the process more efficient and cohesive in terms of design execution and budget planning.
            </div>
          </div>
        </div>

        <!-- FAQ 6 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">6. Why should I choose Aantarika as my interior designer in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              Aantarika – Design Studio is one of the premium interior designers in Bangalore for a creative approach, transparent process, and commitment to excellence. We provide innovative yet practical designs tailored to your lifestyle and budget. With a strong focus on timely delivery and customer satisfaction, we ensure a seamless experience from concept to completion.
            </div>
          </div>
        </div>

        <!-- FAQ 7 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">7. How much does it cost to hire interior designers in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              The cost of hiring home interior designers in Bangalore varies based on project scope, design complexity, materials chosen, and customization needs. At Aantarika, we provide personalised quotes that align with your expectations and budget esuring quality without compromise.
            </div>
          </div>
        </div>

        <!-- FAQ 8 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">8. Will Aantarika handle both design and execution for home interiors?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              Absolutely. Aantarika offers comprehensive turnkey solutions, managing everything from initial design concepts and material selection to on-site execution and final handover. As trusted Interior decorators in Bangalore, we ensure a smooth and hassle-free transformation of your space.
            </div>
          </div>
        </div>

        <!-- FAQ 9 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">9. Which interior design firms in Bangalore specialise in luxury spaces?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              Luxury interior designers in Bangalore focus on crafting sophisticated spaces that reflect elegance, comfort, and opulence. Aantarika – Design Studio is among the top names in this space, known for blending premium materials, curated aesthetics, and refined detailing to deliver timeless luxury interiors.
            </div>
          </div>
        </div>

        <!-- FAQ 10 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">10. Why is Aantarika considered a trusted name in Bangalore’s home interior design scene?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              At Aantarika, we combine creativity, technical expertise, and a client-first mindset to bring your vision to life. As one of the most trusted interior Design Companies in Bangalore, we offer tailored solutions, end-to-end execution, and a seamless experience that aligns with your lifestyle and budget.
            </div>
          </div>
        </div>

        <!-- FAQ 11 -->
        <div class="faq-singular" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
          <h3 class="faq-question" itemprop="name">11. What is the usual timeline for completing a home interior project in Bangalore?</h3>
          <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
            <div itemprop="text">
              The duration of a home interior project depends on design complexity, customisation, and material choices. On average, our team at Aantarika completes home interiors in 8 to 16 weeks ensuring that every detail is thoughtfully executed without compromising on quality or timelines.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

    <!-- Testimonials -->


    <!-- Testimonials -->
    <Testimonials />
    
    <!-- Happy Customers -->
    <HappyCustomers />

  </div>
</template>

<script>
import HeroSlider from '@/components/HeroSlider.vue';
import HappyCustomers from '@/components/home/HappyCustomers.vue';
import { defineAsyncComponent } from 'vue';

export default {
  name: 'HomeView',
  components: {
    HeroSlider,
    HappyCustomers,
    Testimonials: defineAsyncComponent(() => import('@/components/home/Testimonials.vue'))
  },
  computed: {
    yearsExperience() {
      return new Date().getFullYear() - 2016;
    }
  },
  methods: {
      openModal() {
          if (window.openModal) window.openModal();
      }
  },
  mounted() {
      // Re-initialize plugins if necessary
      // scripts.js typically handles WOW.js and Carousel. 
      // If they don't fire on route change, we might need a mixin to re-init.
      // But since this is the first page loaded...
      if (window.jQuery && window.jQuery.fn.owlCarousel) {
          // Manually trigger owl if needed (scripts.js might have already done it on document ready)
      }
      
      // Update background images for new sections
      if (window.jQuery) {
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
/* Home specific styles */
</style>
