<template>

  <div>

    <!-- ==================== Header ==================== -->

    <header class="pages-header bg-img valign parallaxie"
      style="background-image:url('/assets/img/testimonials/1.jpg'); height:100vh;">

      <div class="container">
        <div class="row">
          <div class="col-lg-12">

            <div class="cont text-center">

              <h2>WHAT THEY SAY...</h2>

              <div class="path">
                <router-link to="/">Home</router-link>
                <span>/</span>
                <router-link to="/testimonials" class="active">Testimonials</router-link>
              </div>

            </div>

          </div>
        </div>
      </div>

    </header>

    <!-- ==================== Video Section ==================== -->

    <section>

      <div class="row">

        <div class="col-md-1"></div>

        <!-- VIDEO 1 -->

        <div class="col-md-5 mt-30">

          <div class="container-fluid">

            <div class="video-wrapper-testinomial section-padding bg-img valign"
              style="background-image:url('/assets/img/testimonials/3.jpg');">

              <div class="full-width text-center">

                <a class="vid" href="https://www.youtube.com/watch?v=2cDvpB46iyY" target="_blank">

                  <div class="vid-butn">

                    <span class="icon">
                      <i class="fas fa-play"></i>
                    </span>

                  </div>

                </a>

              </div>

            </div>

          </div>

          <div class="text-center mt-2">
            <h5 class="playfont">Mr. Sagar & Mrs. Arathi</h5>
            <p>Sobha Forest Edge</p>
          </div>

        </div>

        <!-- VIDEO 2 -->

        <div class="col-md-5 mt-30">

          <div class="container-fluid">

            <div class="video-wrapper-testinomial section-padding bg-img valign"
              style="background-image:url('/assets/img/testimonials/4b.jpg');">

              <div class="full-width text-center">

                <a class="vid" href="https://www.youtube.com/watch?v=4aHQyhLCaJs" target="_blank">

                  <div class="vid-butn">

                    <span class="icon">
                      <i class="fas fa-play"></i>
                    </span>

                  </div>

                </a>

              </div>

            </div>

          </div>

          <div class="text-center mt-2">
            <h5 class="playfont">Mr. Sevanth & Mrs. Yashaswini</h5>
            <p>Sobha Forest Edge</p>
          </div>

        </div>

        <div class="col-md-1"></div>

        <!-- VIDEO 3 -->

        <div class="col-md-1"></div>

        <div class="col-md-5 mt-30">

          <div class="container-fluid">

            <div class="video-wrapper-testinomial section-padding bg-img valign"
              style="background-image:url('/assets/img/testimonials/6.jpg');">

              <div class="full-width text-center">

                <a class="vid" href="https://www.youtube.com/watch?v=Mn0eTS8KAAM" target="_blank">

                  <div class="vid-butn">

                    <span class="icon">
                      <i class="fas fa-play"></i>
                    </span>

                  </div>

                </a>

              </div>

            </div>

          </div>

          <div class="text-center mt-2">
            <h5 class="playfont">Mr. Belli Prakash</h5>
            <p>TATA Promont</p>
          </div>

        </div>

        <!-- VIDEO 4 -->

        <div class="col-md-5 mt-30">

          <div class="container-fluid">

            <div class="video-wrapper-testinomial section-padding bg-img valign"
              style="background-image:url('/assets/img/testimonials/5a.jpg');">

              <div class="full-width text-center">

                <a class="vid" href="https://www.youtube.com/watch?v=SYgw6R1qGkY" target="_blank">

                  <div class="vid-butn">

                    <span class="icon">
                      <i class="fas fa-play"></i>
                    </span>

                  </div>

                </a>

              </div>

            </div>

          </div>

          <div class="text-center mt-2">
            <h5 class="playfont">Mr. Hari & Mrs. Sowjanya</h5>
            <p>Sobha Forest View</p>
          </div>

        </div>

      </div>

    </section>

  </div>

</template>



<script>

export default {

  name: "TestimonialsView",

  mounted() {

    document.title = "Client Testimonials | Aantarika Interior Design Bangalore"

  }

}

</script>



<style scoped>
.video-wrapper-testinomial {
  background-size: cover;
  background-position: center;
  height: 350px;
}

.pages-header {
  background-size: cover;
  background-position: center;
  display: flex;
  align-items: center;
  justify-content: center;
}

.pages-header .cont .path {
    color: #fff;
    font-size: 17px;
}

.pages-header .cont h2 {
  color: #ffffff !important;
}

.pages-header{
height:100vh;
background-size:cover;
background-position:center;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
}

.pages-header .path,
.pages-header .path a,
.pages-header .path span {
  color: #ffffff !important;
}

/* Title */
.pages-header .cont h2{
color:#ffffff !important;
}

/* Home link */
.pages-header .path a:first-child{
color:#ffffff !important;
}

/* Testimonials link keep grey */
.pages-header .path a.active{
color:#888888 !important;
}

/* Slash color */
.pages-header .path span{
color:#ffffff !important;
}

:deep(.pages-header .cont h2){
color:#fff;
}
</style>
