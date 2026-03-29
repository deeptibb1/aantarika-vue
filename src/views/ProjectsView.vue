<template>
  <div class="projects-page">
    <!-- Header -->
    <header class="pages-header work-header bg-img valign" data-background="/assets/img/projects/extra/7.jpg" data-overlay-light="0" style="height: 100vh; min-height:400px; display:flex; align-items:center;">
      <div class="container">
        <div class="section-head text-center mb-0">
          <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9 col-sm-11">
              <h2>Our Portfolio</h2>
              <div class="path">
                <router-link to="/">Home</router-link><span>/</span><router-link to="/projects" class="active">Projects</router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>


<section class="portfolio section-padding" style="margin-top:-100px">

<div class="container">

<div class="row">

<!-- FILTER -->

<div class="filtering text-center col-12">

<div class="filter box">

<span
:class="{active:filter==='All'}"
@click="filter='All'"
>All</span>

<span
:class="{active:filter==='Residential'}"
@click="filter='Residential'"
>Residential</span>

<span
:class="{active:filter==='Commercial'}"
@click="filter='Commercial'"
>Commercial</span>

<span
:class="{active:filter==='Architectural'}"
@click="filter='Architectural'"
>Architectural Construction</span>

</div>

</div>


<!-- PROJECT GRID -->

<div class="gallery full-width">

<div
v-for="project in filteredProjects"
:key="project.title"
class="items three-column mt-50"
>

<div
class="item-img bg-img"
:style="{backgroundImage:`url(${project.image})`}"
>

<a :href="project.link">
<div class="item-img-overlay"></div>
</a>

</div>

<div class="info mt-10">

<a :href="project.link">
<h5>{{project.title}}</h5>
<span>{{project.location}}</span>
</a>

</div>

</div>

</div>

</div>

</div>

</section>
  </div>
</template>



<script>

export default{

name:"ProjectsView",

data(){

return{

filter:"All",

projects:[

{
title:"PALADIAN PANACHE",
location:"Sobha Forest Edge",
type:"Residential",
image:"/assets/img/projects/project1/1.jpg",
link:"https://aantarika.com/project/paladian-panache"
},

{
title:"WARM REFLECTIONS",
location:"Sobha Forest Edge",
type:"Residential",
image:"/assets/img/projects/project5/c.jpg",
link:"https://aantarika.com/project/warm-reflection"
},

{
title:"SERENITY IN TEAL & TIMBER",
location:"Sobha Forest Edge",
type:"Residential",
image:"/assets/img/projects/project6/3.jpg",
link:"https://aantarika.com/project/serenity-in-teal-and-timber"
},

{
title:"REFINED MODERNITY",
location:"TATA Promont",
type:"Residential",
image:"/assets/img/projects/project4/1.jpg",
link:"https://aantarika.com/project/refined-modernity"
},

{
title:"ART DECO REVIVAL",
location:"SNN Clermont",
type:"Residential",
image:"/assets/img/projects/project8/4.jpg",
link:"https://aantarika.com/project/art-deco-revival"
},

{
title:"LINEAR HARMONY",
location:"Sobha Forest Edge",
type:"Residential",
image:"/assets/img/projects/project9/6.jpg",
link:"https://aantarika.com/project/linear-harmony"
},

{
title:"VELVET AFFAIR",
location:"The Leela Residency",
type:"Residential",
image:"/assets/img/projects/project2/2.jpg",
link:"https://aantarika.com/project/velvet-affair"
},

{
title:"SERENADE OF NATURE",
location:"Meadows in the Sun",
type:"Residential",
image:"/assets/img/projects/project3/1.jpg",
link:"https://aantarika.com/project/serenade-of-nature"
},

{
title:"Glamour in Grey",
location:"G-Corp",
type:"Residential",
image:"/assets/img/projects/project7/cover.jpg",
link:"https://aantarika.com/project/glamour-in-grey"
},

{
title:"GRACEFUL HARMONY",
location:"Sobha Forest View",
type:"Residential",
image:"/assets/img/projects/project10/main2.jpg",
link:"https://aantarika.com/project/graceful-harmony"
},

{
title:"THE GILDED HEAVEN",
location:"Wow Gym",
type:"Commercial",
image:"/assets/img/projects/project11/8.jpg",
link:"https://aantarika.com/project/gym"
},

{
title:"STAR DENTISTRY",
location:"Star Dental Clinic",
type:"Commercial",
image:"/assets/img/projects/project13/5.jpg",
link:"#"
},

{
title:"STAY TUNED",
location:"",
type:"Architectural",
image:"/assets/img/projects/Coming_Soon_Template.jpg",
link:"#"
}

]

}

},

computed:{

filteredProjects(){

if(this.filter==="All"){
return this.projects
}

return this.projects.filter(p=>p.type===this.filter)

}

}

}

</script>



<!--<style scoped>

.filter span{
margin:10px;
cursor:pointer;
}

.filter span.active{
font-weight:bold;
border-bottom:2px solid #000;
}

.item-img{
height:300px;
background-size:cover;
background-position:center;
}

</style>-->
<style scoped>
/* Helper for gallery layout if bootstrap grid isn't enough */
.items {
    display: inline-block; /* Ensure masonry-like behavior if not using isotope */
    width: 32%;
    margin-right: 1%;
    vertical-align: top;
}
@media(max-width:768px) {
    .items { width: 100%; margin-right: 0; }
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

.pages-header:before{
display:none !important;
}
.pages-header h2{
color:#000 !important;
font-weight:700;
}

.pages-header .path{
color:#000 !important;
}

.pages-header .path a{
color:#000 !important;
}

.pages-header .path span{
color:#000 !important;
}

</style>
