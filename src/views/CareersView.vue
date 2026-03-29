<template>

<div class="careers-page">

<!-- ================= Header ================= -->

<header
class="pages-header bg-img valign parallaxie"
:style="{ backgroundImage: `url('/assets/img/careers/Careers.jpg')`, height:'100vh' }"
>

<div class="container">
<div class="row">
<div class="col-lg-12">

<div class="cont text-center">

<h2 style="color:black">Careers</h2>

<div class="path">
<router-link to="/" style="color:black">Home</router-link>
<span style="color:black">/</span>
<router-link to="/careers" class="active" style="color:black">
Careers
</router-link>
</div>

</div>

</div>
</div>
</div>

</header>

<!-- ================= Careers Section ================= -->

<section class="skills-circle section-padding bg-img parallaxie">

<div class="container" style="margin-top:-40px">

<div class="row wow fadeInUp">

<!-- Site Supervisor -->

<div class="col-lg-4 col-md-6">

<div class="item text-center space">

<router-link to="/siteSupervisor">

<h5 class="mt-3">Site Supervisor</h5>

<div class="mt-2">

<router-link
to="/siteSupervisor"
class="btn-curvee btn-bord btn-lite"
>
<span>Know More</span>
</router-link>

</div>

</router-link>

</div>

</div>

<!-- Interior Designer -->

<div class="col-lg-4 col-md-6">

<div class="item text-center space">

<router-link to="/interiorDesigner">

<h5 class="mt-3">Senior Interior Designer</h5>

<div class="mt-2">

<router-link
to="/interiorDesigner"
class="btn-curvee btn-bord btn-lite"
>
<span>Know More</span>
</router-link>

</div>

</router-link>

</div>

</div>

<!-- Sales Executive -->

<div class="col-lg-4 col-md-6">

<div class="item text-center space">

<router-link to="/salesExecutive">

<h5 class="mt-3">Sales Executive</h5>

<div class="mt-2">

<router-link
to="/salesExecutive"
class="btn-curvee btn-bord btn-lite"
>
<span>Know More</span>
</router-link>

</div>

</router-link>

</div>

</div>

</div>

</div>

</section>

</div>

</template>



<script>

export default{

name:"CareersView",

mounted(){

document.title="Careers at Aantarika Design Studio | Join Our Creative Team"

}

}

</script>



<style scoped>

.pages-header{
background-size:cover;
background-position:center;
display:flex;
align-items:center;
justify-content:center;
text-align:center;
}

.item{
padding:30px;
}

.space{
margin-top:20px;
}

</style>