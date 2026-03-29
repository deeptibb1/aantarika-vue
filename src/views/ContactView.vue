<template>
  <div class="contact-page">

    <!-- Header -->
    <header
      class="pages-header bg-img valign"
      :style="{ backgroundImage: `url('/assets/img/seo-page/interior-firm-design/transform-your-space.avif')` }"
    >
      <div class="container">
        <div class="row">
          <div class="col-lg-12">

            <div class="cont text-center">

              <h2>Contact Us</h2>

              <div class="path">
                <router-link to="/">Home</router-link>
                <span>/</span>
                <router-link to="/contact" class="active">
                  Contact
                </router-link>
              </div>

            </div>

          </div>
        </div>
      </div>
    </header>

  </div>
</template>

<script>
export default {
  name: "ContactView",

  mounted() {

    // Meta Title
    document.title =
      "Contact Aantarika Design Studio – Luxury Interiors Bangalore";

    // Meta Description
    const description = document.createElement("meta");
    description.name = "description";
    description.content =
      "Get in touch with Aantarika Design Studio in Bangalore for residential and commercial interior design, modular kitchens, and turnkey luxury solutions.";
    document.head.appendChild(description);

    // Canonical URL
    const canonical = document.createElement("link");
    canonical.rel = "canonical";
    canonical.href = "https://aantarika.com/contact";
    document.head.appendChild(canonical);
  }
};
</script>

<style scoped>

.pages-header{
  height:50vh;
  background-size:cover;
  background-position:center;
  display:flex;
  align-items:center;
  justify-content:center;
}

.pages-header h2{
  color:#fff;
}

.path{
  color:#fff;
}

</style>