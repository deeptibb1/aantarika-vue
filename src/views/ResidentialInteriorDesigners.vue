<template>

    <section class="seo-banner">

        <img class="seo-banner-img-dest"
            src="/assets/img/seo-page/residential-interior-designers-in-bangalore/banner-img.avif"
            alt="Premium residential interior designers in Bangalore">

        <img class="se0-banner-mob"
            src="/assets/img/seo-page/residential-interior-designers-in-bangalore/banner-img-mobile-banner.avif">

        <div class="seo-maintitle">

            <div class="seo-title">

                <h5 class="thin custom-font">Aantarika</h5>

                <h1>Residential Interior Designers in Bangalore</h1>

                <p>
                    Looking for top-notch interior designers in Bangalore for apartments or homes?
                    Our team of residential interior designers in Bangalore brings your dream home
                    to life with custom designs.
                </p>

                <a class="btn-curve btn-bord btn-lit" @click="openModal">
                    <span>Get Quote</span>
                </a>

            </div>

        </div>

    </section>


    <section class="bread-crm">

        <div class="container">

            <ul>

                <li>
                    <a href="/">Home</a>
                </li>

                <li>
                    Residential Interior Designers in Bangalore
                </li>

            </ul>

        </div>

    </section>


    <section class="transform-studio">

        <div class="container">

            <div class="transform-designmain row">

                <h2 class="mb-50 text-center">
                    Transform Your Home with Aantarika Design Studio
                </h2>

                <div class="transform-img col-lg-5">

                    <img src="/assets/img/seo-page/residential-interior-designers-in-bangalore/transform-img.avif">

                </div>

                <div class="transform-content col-lg-7">

                    <h3>
                        The Leading Residential Interior Designers in Bangalore
                    </h3>

                    <p>
                        At Aantarika Design Studio, we are your trusted partner for transforming
                        houses into homes in Bangalore.
                    </p>

                    <div class="mt-3">

                        <router-link to="/contact">Get in Touch</router-link>

                    </div>

                </div>

            </div>

        </div>

    </section>



    <section class="service-offersec">

        <div class="container">

            <div class="seoservice-main">

                <h2>Services Offered by Aantarika</h2>

                <p>Being the premium interior designers in Bangalore.</p>

                <router-link to="/contact" class="btn-curve btn-bord btn-lit">
                    <span>Call Us Today</span>
                </router-link>

            </div>

            <div class="offerd-services">

                <div class="offers-design">

                    <h3>Space Planning</h3>

                    <p>We plan and optimise layouts to ensure functionality.</p>

                </div>

                <div class="offers-design">

                    <h3>Decor and Styling</h3>

                    <p>We handpick every decor element.</p>

                </div>

                <div class="offers-design">

                    <h3>Lighting Design</h3>

                    <p>Lighting plays a pivotal role in shaping atmosphere.</p>

                </div>

                <div class="offers-design">

                    <h3>Turnkey Interior Design</h3>

                    <p>We handle everything from concept to execution.</p>

                </div>

            </div>

        </div>

    </section>


    <!-- Portfolio Example -->

    <section class="portfolio-seo">

        <h2>Portfolio</h2>

        <div class="portfolio-main">

            <div class="portfolio-inner">

                <router-link to="/paladianpanacheone">

                    <img src="/assets/img/seo-page/interior-firm-design/6.webp">

                    <h3>PALADIAN PANACHE</h3>

                </router-link>

            </div>

        </div>

    </section>


    <!-- FAQ -->

    <section class="faq-seomain">

        <div class="container">

            <h2>FAQs</h2>

            <div class="faq">

                <h3>Who are the Best Residential Interior Designers in Bangalore?</h3>

                <p>
                    Aantarika Design Studio is recognised as one of the best residential
                    interior designers in Bangalore.
                </p>

            </div>

        </div>

    </section>
    <RecentBlog />
    <CustomerReview />

</template>

<script>

export default {

    name: "ResidentialInteriorDesigners",

    methods: {

        openModal() {

            alert("Open Quote Modal")
        }
    }
}

</script>


<style scoped>
.service-offersec .offers-design {

    width: 100%;
    height: 200px;

}

img.se0-banner-mob {

    display: none;

}

img.seo-banner-img-dest {

    display: block;

}

.seo-maintitle p {

    color: #fff;
    font-size: 16px;

}

@media screen and (max-width:990px) {

    img.seo-banner-img-dest {

        display: none;

    }

    img.se0-banner-mob {
        display: block;
    }
}
</style>

