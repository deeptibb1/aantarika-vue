
@extends('layouts.main')


@section('content')


<meta name="author" content="" />
<title> Best Interior Designers in Bangalore | Aantarika Design Studio</title>
<meta name="description" content="Discover the best interior design studio in Bangalore for stylish, functional spaces. Trusted home interior designers in Bangalore.Contact Aantarika today!">
<link rel="canonical" href="https://aantarika.com/" />


<!-- ==================== Start Slider ==================== -->

<header class="slider">
    <div class="swiper-container parallax-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="bg-img valign" data-background="/assets/img/Carousel/SAN_6646a.jpg" data-overlay-dark="6">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 offset-lg-1">
                                <div class="caption hmone">
                                    <h5 class="thin custom-font">Aantarika</h5>
                                    <h1>Best Interior Designers in Bangalore</h1>
                                    <h2 data-splitting><a href="#0">Where elegance meets innovation</a>
                                    </h2>
                                    <!-- <p class="mt-10">Right design and right ideas matter a lot of in interior design
                                        business. <br> a style that makes a statement.</p> -->
                                    <a onclick="openModal()" class="btn-curve btn-bord btn-lit mt-30">
                                        <span>Book Us</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="bg-img valign" data-background="/assets/img/Carousel/143A1429a.jpg" data-overlay-dark="5">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 offset-lg-1">
                                <div class="caption hmone">
                                    <h5 class="thin custom-font">Aantarika</h5>
                                    <h2 data-splitting><a href="#0">
                                            Creating interiors that mirror your essence
                                        </a></h2>
                                    <!-- <p class="mt-10">Right design and right ideas matter a lot of in interior design
                                        business. <br> a style that makes a statement.</p> -->
                                    <a onclick="openModal()" class="btn-curve btn-bord btn-lit mt-30">
                                        <span>Get quote</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="bg-img valign" data-background="/assets/img/Carousel/SAN_9924a.jpg" data-overlay-dark="6">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 offset-lg-1">
                                <div class="caption hmone">
                                    <h5 class="thin custom-font">Aantarika</h5>
                                    <h2 data-splitting><a href="#0">
                                            Crafting dreams into vibrant realities, one design at a time
                                        </a>
                                    </h2>
                                    <!-- <p class="mt-10">Right design and right ideas matter a lot of in interior design
                                        business. <br> a style that makes a statement.</p> -->
                                    <a onclick="openModal()" class="btn-curve btn-bord btn-lit mt-30">
                                        <span>Learn more</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="bg-img valign" data-background="/assets/img/Carousel/8.jpg" data-overlay-dark="5">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-10 offset-lg-1">
                                <div class="caption hmone">
                                    <h5 class="thin custom-font">Aantarika</h5>
                                    <h2 data-splitting><a href="#0">
                                            Designs that resonate, spaces that captivate, experiences that delight
                                        </a></h2>
                                    <!-- <p class="mt-10">Right design and right ideas matter a lot of in interior design
                                        business. <br> a style that makes a statement.</p> -->
                                    <a onclick="openModal()" class="btn-curve btn-bord btn-lit mt-30">
                                        <span>Discover</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- slider setting -->
        <div class="setone">
            <div class="swiper-button-next swiper-nav-ctrl next-ctrl">
                <i class="fas fa-chevron-right"></i>
            </div>
            <div class="swiper-button-prev swiper-nav-ctrl prev-ctrl">
                <i class="fas fa-chevron-left"></i>
            </div>
        </div>
        <div class="swiper-pagination top custom-font"></div>
    </div>
</header>

<!-- ==================== End Slider ==================== -->



<!-- ==================== Start about ==================== -->

<section class="about section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="exp-img wow fadeInUp" data-wow-delay=".3s">
                    <div class="img bg-img wow imago" data-background="/assets/img/extra/1.jpg">
                        <div class="since custom-font">
                            <span>Since</span>
                            <span>2016</span>
                        </div>
                        <div class="years custom-font">
                            <h2>{{ $yearsExperience }}</h2>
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

<!-- ==================== End about ==================== -->



<!-- ==================== Start Services ==================== -->

<section class="portfolio full-bg">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4 col-md-6 cluom current" data-tab="tab-1">
                <div class="info">
                    <a href="/projects/Commercial">
                        <h5 class="item">Commercial</h5>
                        <h6 class="playfont" style="text-transform:none;">Interior Design</h6>
                    </a>
                </div>
                <div class="more">
                    <a class="view-projects" href="/projects/Commercial" >View Projects <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 cluom" data-tab="tab-2">
                <div class="info">
                    <a href="/projects/Residential">
                        <h5 class="item">Residential</h5>
                        <h6 class="playfont" style="text-transform:none;">Interior Design</h6>
                    </a>
                </div>
                <div class="more">
                    <a  class="view-projects" href="/projects/Residential" >View Projects <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 cluom" data-tab="tab-3">
                <div class="info">
                    <a href="/projects/Architectural">
                        <h5 class="item">Archictural</h5>
                        <h6 class="playfont" style="text-transform:none;">Construction</h6>
                    </a>
                </div>
                <div class="more">
                    <a  class="view-projects" href="/projects/Architectural" >View Projects <i class="fas fa-chevron-right"></i></a>
                </div>
            </div>
            <!-- <div class="col-lg-3 col-md-6 cluom" data-tab="tab-4">
                <div class="info">
                    <a href="/refinedmodernityfour">
                        <h6 class="item">TATA Promont</h6>
                        <h5 class="playfont" style="text-transform:none;">Refined Modernity</h5>
                    </a>
                </div>
                <div class="more">
                    <a href="/refinedmodernityfour">View Project <i class="fas fa-chevron-right"></i></a>
                </div>
            </div> -->
        </div>
    </div>
    <div class="glry-img">
        <div id="tab-1" class="bg-img tab-img current" data-background="/assets/img/projects/project11/8.jpg" data-overlay-dark="2"></div>
        <div id="tab-2" class="bg-img tab-img" data-background="/assets/img/projects/3.jpg" data-overlay-dark="2"></div>
        <div id="tab-3" class="bg-img tab-img" data-background="/assets/img/projects/archicture.jpg" data-overlay-dark="2"></div>
        <!-- <div id="tab-4" class="bg-img tab-img" data-background="/assets/img/projects/a-13.jpg" data-overlay-dark="2"></div> -->
    </div>
</section>

<!-- ==================== End Services ==================== -->



<!-- ==================== Start Skills Circle ==================== -->

<section class="skills-circle section-padding bg-img" data-background="/assets/img/projects/project1/DSC_2368.jpg" data-overlay-dark="7" style="background-color: rgb(246, 247, 248);">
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
                        <span class="custom-font"><img src="/assets/img/extra/icons/1b.png" alt="" style="width:120px"></span>
                        <h6>Budgeting</h6>
                    </div>
                    <p>Financial Optimization Strategies</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="item text-center">
                    <div class="skill" data-value="1">
                        <span class="custom-font"><img src="/assets/img/extra/icons/2d.png" alt="" style="width:130px"></span>
                        <h6>3D Visuals</h6>
                    </div>
                    <p>High-Fidelity Visualizations</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="item text-center">
                    <div class="skill" data-value="1">
                        <span class="custom-font"><img src="/assets/img/extra/icons/3.png" alt="" style="width:120px"></span>
                        <h6>Execution</h6>
                    </div>
                    <p>Impeccable Implementation</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="item text-center">
                    <div class="skill" data-value="1">
                        <span class="custom-font"><img src="/assets/img/extra/icons/4b.png" alt="" style="width:120px"></span>
                        <h6>Home Décor</h6>
                    </div>
                    <p>Curated Selections for Spaces</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== End Skills Circle ==================== -->



<!-- ==================== Start Testimonials ==================== -->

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
                <div class="testim">
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We chose Aantarika after looking at 3-4 interior designers as their work was classy. They have proved that we made the right choice. They took our suggestions and carried out the work with minimum supervision. A very responsive team, very practical in approach, very well networked in the contractor ecosystem and believes in world class quality. This makes it a very strong word of mouth marketing for them. Very happy to have chosen Aantarika."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/s.png" alt="">
                            </div>
                            <h6>S V<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Our experience with Aantarika Interior Studio was nothing short of outstanding. They dedicated a thorough four-hour session to understanding our requirements, establishing a strong foundation for the entire process. The presentation of a 3D design, coupled with two rounds of meticulous refinement, demonstrated their commitment to ensuring our complete satisfaction. The subsequent material selection and careful crafting of the final 3D and 2D designs showcased their exceptional attention to detail. Vaishnavi, our dedicated interior designer, played a pivotal role, addressing our needs with precision. The outcome is truly excellent, and our house now stands as a testament to their expertise. Heartfelt thanks to Aantarika and a special appreciation for Vaishnavi for transforming our space into something extraordinary."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/d.png" alt="">
                            </div>
                            <h6>Dhanushri Srinivasan<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Our experience with Aantarika Interior Studio was exceptional from the outset. Spending a dedicated four hours to understand our necessities, they meticulously crafted a design that resonated with our vision. The iterative process, starting with a 3D soft copy and progressing through two rounds of refinement, showcased their commitment to perfection. Material selection followed, adding another layer of personalization. The final 3D and 2D designs were seamlessly executed, with careful rectifications ensuring our needs took precedence. Vaishnavi, our interior designer, played a pivotal role throughout, demonstrating unwavering dedication. The outcome is nothing short of excellent, and our satisfaction with the transformed space is beyond measure. Kudos to Aantarika and a heartfelt thanks to Vaishnavi for making our house truly remarkable."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/srinivasan.png" alt="">
                            </div>
                            <h6>Srinivasan Thiyagarajan
                                <span>Aantarika Customer</span>
                            </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We are extremely pleased with exceptional interior design work done by Aantarika Design Studio. We had a wonderful journey with you right from design to handover. Before commencement of the project, visits to other ongoing and completed projects was impactful and helped us to visualise better. Your attention to details, flexibility to accommodate changes and ability to understand and incorporate our preferences into the design was remarkable. You were always attentive, patient and responsive. The most important aspect you never got tired of what ever suggestions or changes we asked and you accepted with smile, both Shreyas, Venkat are very courteous and gave their 100% in making it beautiful. We truly appreciate your professionalism and ownership throughout the entire process.
                                Thanks to Aantarika for making our house a home and bringing smiles on our face. Post completion maintenance resolution of any issues what so ever, response is amazing being part of after sales. A big thank you to Aantarika team, keep up the good work!!!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/Satish.png" alt="">
                            </div>
                            <h6>Satish Vadrahalli<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont"> "We used Aantarika for designing our parent's new apartment in Bangalore. Aantarika and team did a great job and
                                delivered excellent quality. Special shout-out to Parinita Thakar, their lead designer. She has a great eye for detail
                                and does not compromise on quality. She was very patient and willing to work with our family (even across time zones
                                since we live in the US) until everyone was satisfied with her proposed designs. The end result was stunning and
                                certainly better than we had expected."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/review1.png" alt="">
                            </div>
                            <h6>Renuka Khokale <span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Right from the day 1 of my interaction with the team, they have been highly professional in
                                their approach. Th try
                                completed my project as per committed timelines inspite of accommodating some last minute changes in the
                                design from my
                                side. They are highly responsive and understand our requirements and give valuable insights to save costs. I
                                reached out
                                to them after a year of completion of the project and they went out of their way to help me . Thank you
                                Aantarika team
                                for a superb customer experience"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/review3.png" alt="">
                            </div>
                            <h6>Shanky Rulz <span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We were looking to renovate your house in very unique and one particular style. We tried getting this initial designs
                                made from lot of other companies. But nothing was as satisfactory as Aantarika. And when our house renovation was
                                complete we were extremely happy with the outcome we got. These people’s quality of work is very nice and on time. They
                                are very professional also. The team made sure they gave us the exact interior we were looking for. Small details were
                                kept in mind and they have a beautiful new home.Thank you aantarika for making us feel home we wished for again."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/review2.png" alt="">
                            </div>
                            <h6>Adithi Ananth <span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Since our kitchen drawers were old, it was high time for a revamp. When we approached them with our problem statement,
                                they were very helpful in understanding our requirements and suggested innovative solution which also included space
                                saving techniques. Their no compromise policy on quality is really appreciated.. Waiting for the revamp of the living
                                area and rooms as well."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/review4.png" alt="">
                            </div>
                            <h6>Vishal Rao<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->

                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Our experience with Aantarika for our dental clinic was good. They skillfully merged functionality with aesthetics, creating a welcoming and professional environment. The color palette and layout were thoughtfully chosen, reflecting a modern yet calming atmosphere. Overall, the interior designer elevated our clinic's ambiance, leaving a lasting positive impression on both staff and patients. We recommend their services for anyone seeking a tailored and impactful interior design for healthcare spaces."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/s.png" alt="">
                            </div>
                            <h6>Star Dentistry<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>

                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We had a great experience with Antarika studio. Particularly liked their unique styling, quality of work and great designing techniques. Definitely we would recommend Antarika to people who are looking to design their dream home in a trendy way. They have one of the best team to work with."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/a.png" alt="">
                            </div>
                            <h6>Asha Sonu<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We finalized Aantarika for our home interiors after meeting multiple other Interior Designers and we are very happy with our decision. They were very professional and listened to our requirements with patience. They gave us very good design options and their execution was impeccable. Very happy to have taken their services."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/review4.png" alt="">
                            </div>
                            <h6>nayana cn<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->

                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We approached Aantarika to do the interiors of our home as we heard from others that they were really good and will provide an excellent end to end solution. They did a great job while being very professional and focusing on details. We are very satisfied with their work and would highly recommend to others."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/s.png" alt="">
                            </div>
                            <h6>Srinivasa Srikantaiah<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Aantarika did an incredible job with the interior design project of my home. They were professional, understood the vision and requirements and gave good attention to detail. I would highly recommend them to anyone."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/divyashree.png" alt="">
                            </div>
                            <h6>Divyashree Sudhir<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We had constructed an independent house in bannerghatta road, we were looking for interior designers around our place and that is when we got to know about aantarika.We had contacted few other interior companies also, but after seeing aantarika's completed project, we decided to go with them. They did a neat job from designing to execution. The best part is the entire team is very obliging. We are very happy with the product and the service."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="" alt="">
                            </div>
                            <h6>swathi sandeep<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Exceptional talent, impeccable communication, and attention to detail. Mr Shreyas transformed my vision into a breathtaking reality. With their professionalism and passion, they created a space that exceeded all expectations.
                                Highly recommended for their outstanding work! Five stars!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/NirIkShith.png" alt="">
                            </div>
                            <h6>Nirikshith A N<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Aantarika team is brilliant, they will transform your house to home with their innovative creative designs . Our house has very different theme and interiors has come out so well . Thanks for giving life to our ideas and it's like a dream come true .
                                Thanks team ."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/NeerajaNataraja.png" alt="">
                            </div>
                            <h6>Neeraja Nataraja<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Shreyas and the team delivered one of the best jobs at my apartment in Sobha silicon Oasis. So pleased with the finish that I recommended them to few others. They are the masters when it comes to the interiors. Very unique and a touch of class !! .. cut above the rest. Highly recommended !"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/GKamath.png" alt="">
                            </div>
                            <h6>G Kamath<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Very happy with the outcome, quality of work and durability is exceptional !
                                We wanted vineer look on most of the wood work, the selection, polishing and finish was very good..
                                We are very happy with post project customer service also!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/a.png" alt="">
                            </div>
                            <h6>Archana Prabhu<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We had very good experience with Aantarika team for our home interiors. They understood breif well & end result was as we wanted. Finishing of the work was superb and happy with the way whole execution was handled. Designers, carpenters, plumbers, electricians whole team was good & had good knowledge of work. Highly recommended for home interiors!!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/n.png" alt="">
                            </div>
                            <h6>Nimisha Garg<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"It was a great experience with Aantarika designs. Nice interior designs and quality works were delivered. Thanks to the team for their efforts and quick response to the queries."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/a.png" alt="">
                            </div>
                            <h6>Amulya Dinesh<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We had a very good experience with Aantarika and they are very professional. They understood our requirements perfectly and completed the project on time. Quality of the product used are very good. Last most importantly they are cooperative. I would strongly recommend them."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/c.png" alt="">
                            </div>
                            <h6>CA Venukumar HJ<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Aantarika was the best decision we made while redoing our kitchen which is almost 25 years old. Building something new from scratch is a lot easier than re-doing an old setup with a lot of limitations. Hiring an interior designer was completely out of the question for me and that sort of investment just didn't make sense to me. My initial thought was to get paired with a carpenter next door.
                                And then Aantarika happened unlike traditional designers, Aantarika allowed us to communicate and collaborate all online. They were continuously checking on the progress on priority and was in constant touch. One of my biggest worries was the timelines, the whole kitchen wardrobes were brought down, redone and cleaned in less than 3 days, the team was beyond patient with us and came up with such great ideas for us that we never would've come up with (and hadn't after living here for so long). The outcome was in eclectic style I had envisioned. I would definitely recommend Aantarika to my friends and family."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="" alt="">
                            </div>
                            <h6>Abhijith Sudhakar<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"We had a very good experience with Aantarika’s interior design team. They understood our requirements perfectly and completed the project in time. It’s been 3 years since we moved in and we are very happy with the quality of products used. I would highly recommend them."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/SowjanyaAthreya.png" alt="">
                            </div>
                            <h6>Sowjanya Athreya<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Highly Recommended. Mr. Shreyas is very receptive, patient with suggestions and queries. His extensive knowledge and experience result in good quality workmanship."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="" alt="">
                            </div>
                            <h6>Suhas K.J<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"One of the best interior designers in Bangalore.They are a top notch professional company and have exhibited it throughout the process right from enquiry,designing, execution and installation absolutely loved the work.I would definitely recommend Aantarika designs to anyone.They are very professional and made the entire experience amazing.The best part is that they clearly understood our requirements,budget and provided the best possible home."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/suhasbk.png" alt="">
                            </div>
                            <h6>suhas bk<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Aantarika design team is detail-oriented with excellent problem solving and organisational skills. Their work led to a very aesthetically pleasing interiors. I especially would like to mention their patience while listening to our requirements and changes, to give us the exact outcome we expected. Thankyou Team Aantarika and all the best for your future"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/kartiSunil.png" alt="">
                            </div>
                            <h6>Karti Sunil<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Love the attention to detail in finish which is also very clean. Good quality products used. Happy customer"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/CynandaNoronha.png" alt="">
                            </div>
                            <h6>Cynanda Noronha<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"One of my friend suggested Aantarika while i was looking for my residence Interiors we are very happy that we met them & could take this project forwad in the best way possible. Thanks to the entire team for making it up-to my expections ."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/NaveenPoojary.png" alt="">
                            </div>
                            <h6>Naveen Poojary<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Have been fortunate to be a part of some of Aantarika’s projects. Their eye to detail, neat finishes and functional designs are top notch!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/shreyalShah.png" alt="">
                            </div>
                            <h6>shreyal shah<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Got interior work done for my house and it turned out more beautiful than I expected. Credits to Shreyas for implementing our vision so efficiently!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/a.png" alt="">
                            </div>
                            <h6>Amitha Jagadish<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Excellent interior work, professional in their execution and warm customer service."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/UdayanathanVettikkat.png" alt="">
                            </div>
                            <h6>Udayanathan Vettikkat<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Terrific work from beginning to end -- amazing project handling --- professionals without a doubt!!"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/PrajwalVenkatesh.png" alt="">
                            </div>
                            <h6>Prajwal Venkatesh<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <!-- <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"Good design. Cost wise could be slightly competitive."
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="" alt="">
                            </div>
                            <h6>vijayan Rao<span>Aantarika Customer</span> </h6>
                        </div>
                    </div> -->
                    <div class="item wow fadeInUp" data-wow-delay=".3s">
                        <span class="quote-icon"><img src="/assets/img/clients/quote.svg" alt=""></span>
                        <div class="cont">
                            <p class="playfont">"It was very good , everything was done well"
                            </p>
                        </div>
                        <div class="info">
                            <div class="author">
                                <img src="/assets/img/reviews/a.png" alt="">
                            </div>
                            <h6>Anand Chokhani<span>Aantarika Customer</span> </h6>
                        </div>
                    </div>

                </div>
                <div class="navs mt-30">
                    <span class="prev">
                        <i class="fas fa-long-arrow-alt-left"></i>
                    </span>
                    <span class="next">
                        <i class="fas fa-long-arrow-alt-right"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== End Testimonials ==================== -->
@endsection
