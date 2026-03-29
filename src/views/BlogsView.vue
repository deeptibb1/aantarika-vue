<template>

  <!-- ==================== Header ==================== -->
  <header class="pages-header bg-img valign parallaxie" :style="{
    backgroundImage: 'url(/assets/img/extra/SAN_9928b.jpg)',
    height: '100vh',
    backgroundSize: 'cover'
  }">

    <div class="container -fluid p-0">
      <div class="col-lg-12">
        <div class="cont text-center">
          <h2>OUR BEST INSIGHTS</h2>

          <div class="path">
            <router-link to="/">Home</router-link>
            <span>/</span>
            <router-link to="/blogs" class="active">Blogs</router-link>
          </div>

        </div>
      </div>
    </div>
  </header>

  <!-- ==================== Blog ==================== -->
  <section class="blog-pg section-padding">
    <div class="container">
      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="posts">

            <!-- DYNAMIC BLOGS -->
            <div class="item mb-40" v-for="blog in blogs" :key="blog.id">

              <!-- IMAGE -->
              <div class="img">
                <router-link :to="`/blog/${blog.id}`">
                  <img :src="`/blogImages/${blog.image}`" class="thumparallax" alt="blog image" />
                </router-link>

                <div class="info">
                  <div class="date">
                    <h5>
                      <span class="num custom-font">
                        {{ formatDate(blog.updated_at).day }}
                      </span>
                      <span>
                        {{ formatDate(blog.updated_at).month }}
                      </span>
                    </h5>
                  </div>
                </div>
              </div>

              <!-- CONTENT -->
              <div class="content">
                <h4>{{ blog.blogTitle }}</h4>
                <p>{{ blog.content?.[0]?.paragraph || '-' }}</p>

                <!-- ✅ MOVE HERE -->
                <router-link :to="`/blog/${blog.id}`" class="more">
                  Read More
                </router-link>
              </div>

            </div>

          </div> <!-- END item -->

        </div> <!-- posts -->
      </div> <!-- col -->
    </div> <!-- row -->

    <!-- 🔥 STATIC BLOG 1 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/why-aantarika-best-interior-companies-in-bangalore">
          <img src="https://aantarika.com/assets/img/blogs/cozy-lobby-with-bookshelf.jpg" class="thumparallax">
        </a>
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">10</span>
              <span>October</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="row">
        
          <div class="col-lg-10 mx-auto">
          <div class="content">
            <h4 class="title playfont">
              Why Aantarika Should Be On Your Shortlist of Best Interior Companies in Bangalore
            </h4>
            <p>
              In 2025, Bangalore has truly reached the peak of an urban lifestyle. From cozy apartments to premium home
              interiors in Bangalore, every corner of the city reflects the modern taste of its residents.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- 🔥 STATIC BLOG 2 
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/how-to-choose-an-interior-company-in-bangalore">
          <img src="https://aantarika.com/assets/img/blogs/modern-living-rooms-decorations-with-marble-walls.jpg"
            class="thumparallax">
        </a>
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">08</span>
              <span>October</span>
            </h5>
          </div>
        </div>
      </div>-->

    <!-- 🔥 STATIC BLOG 2 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/how-to-choose-an-interior-company-in-bangalore">
          <img src="https://aantarika.com/assets/img/blogs/modern-living-rooms-decorations-with-marble-walls.jpg"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">08</span>
              <span>October</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="content">

            <h4 class="title playfont">
              How to Choose an Interior Company in Bangalore: 10 Things to Check Before You Hire
            </h4>

            <p>
              Bangalore is redefining the way urban lifestyles used to be. From cozy apartments to the metro, every
              corner of the city echoes the modernity of its people.
            </p>

            <a href="https://aantarika.com/blogs/how-to-choose-an-interior-company-in-bangalore" class="more">
              Read More
            </a>

          </div>
        </div>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG 4 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/why-hiring-professional-interior-designer-makes-difference-marathahalli">
          <img
            src="https://aantarika.com/assets/img/blogs/why-hiring-professional-interior-designer-makes-difference-marathahalli.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">15</span>
              <span>September</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="content">

            <h4 class="title playfont">
              Why Hiring a Professional Interior Designer Makes a Difference in Marathahalli
            </h4>

            <p>
              Did you know that modern interior design projects often come with hidden challenges? According to recent
              surveys, nearly 80% of clients feel their projects don’t fully meet expectations—leading to wasted time,
              money, and energy.
            </p>

            <a href="https://aantarika.com/blogs/why-hiring-professional-interior-designer-makes-difference-marathahalli"
              class="more">
              Read More
            </a>

          </div>
        </div>
      </div>
    </div>

    <!-- 🔥 STATIC BLOG 5 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/why-minimalist-kitchens-in-sarjapur-road-homes-define-modern-luxury">
          <img
            src="https://aantarika.com/assets/img/blogs/portrait-beautiful-brunette-girl-chopping-vegetables-meal-making-salad-kitchen-eating.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">07</span>
              <span>August</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="content">

            <h4 class="title playfont">
              Less is More: Why Minimalist Kitchens in Sarjapur Road Homes Define Modern Luxury
            </h4>

            <p>
              In 2025, luxury in interiors is no longer about excess. It’s about simplicity, efficiency, and elegance.
              Today’s homeowners value clutter-free spaces that combine aesthetics with practicality.
            </p>

            <a href="https://aantarika.com/blogs/why-minimalist-kitchens-in-sarjapur-road-homes-define-modern-luxury"
              class="more">
              Read More
            </a>

          </div>
        </div>
      </div>
    </div>

    <!-- 🔥 STATIC BLOG 6 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/why-interior-designers-in-whitefield-are-in-high-demand">
          <img src="https://aantarika.com/assets/img/blogs/why-interior-designers-in-whitefield-are-in-high-demand.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">07</span>
              <span>August</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-10 offset-lg-1">
          <div class="content">
            <h4 class="title playfont">
              Why Interior Designers in Whitefield Are in High Demand
            </h4>

            <p>
              Whitefield has emerged as one of Bangalore’s most dynamic neighborhoods—a hub of tech parks, premium
              residential complexes, and aspirational living. As the area continues to grow, so does the demand for
              interior designers in Whitefield
            </p>

            <a href="https://aantarika.com/blogs/why-interior-designers-in-whitefield-are-in-high-demand" class="more">
              Read More
            </a>
          </div>
        </div>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG 7 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/8-design-secrets-only-interior-designers-in-jp-nagar-know">
          <img
            src="https://aantarika.com/assets/img/blogs/8-design-secrets-only-interior-designers-in-jp-nagar-know.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">05</span>
              <span>August</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          8 Design Secrets Only Interior Designers in JP Nagar Know
        </h4>

        <p>
          JP Nagar isn’t just another upscale residential neighbourhood in Bangalore—it’s a design-forward community
          where individuality, modern comforts, and rooted aesthetics blend seamlessly
        </p>

        <a href="https://aantarika.com/blogs/8-design-secrets-only-interior-designers-in-jp-nagar-know" class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG 8 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/why-modular-kitchens-are-perfect-for-bangalore-apartments">
          <img
            src="https://aantarika.com/assets/img/blogs/why-modular-kitchens-are-perfect-for-bangalore-apartments.jpg"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">09</span>
              <span>July</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Why Modular Kitchens are Perfect for Bangalore Apartments </h4>

        <p>
          Modern Bangalore apartments demand kitchens that are not only functional but also space-savvy, elegant, and
          adaptable to the city’s fast-paced lifestyle.
        </p>

        <a href="https://aantarika.com/blogs/why-modular-kitchens-are-perfect-for-bangalore-apartments" class="more">
          Read More
        </a>
      </div>
    </div>

    <!-- 🔥 STATIC BLOG 9 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/designing-outside-the-lines-why-innovation-matters-in-interiors">
          <img
            src="https://aantarika.com/assets/img/blogs/designing-outside-the-lines-why-innovation-matters-in-interiors.jpg"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">09</span>
              <span>July</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Designing Outside the Lines : Why Innovation Matters in Interiors
        </h4>

        <p>
          In today’s world of design, following the rules often leads to predictable, uninspired spaces. But what if you
          could create a space that surprises, adapts, and speaks to your soul?
        </p>

        <a href="https://aantarika.com/blogs/designing-outside-the-lines-why-innovation-matters-in-interiors"
          class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG 10 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/why-aantarika-is-among-the-top-interior-design-firms-in-bangalore">
          <img src="https://aantarika.com/assets/img/blogs/blog-new-1.png" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">16</span>
              <span>June</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Why Aantarika is Among the Top Interior Design Firms in Bangalore
        </h4>

        <p>
          There's a moment that happens in every well-designed space—a pause, a quiet recognition that something feels
          exactly right.
        </p>

        <a href="https://aantarika.com/blogs/why-aantarika-is-among-the-top-interior-design-firms-in-bangalore"
          class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG 11 -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/10-best-home-interior-design-ideas-for-bangalore-homes-in-2025">
          <img src="https://aantarika.com/assets/img/blogs/blog-new.png" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">16</span>
              <span>June</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          10 Best Home Interior Design Ideas for Bangalore Homes in 2025
        </h4>

        <p>
          There's something magical about walking into a home that just feels right. You know the feeling, when you step
          through the door and immediately exhale, your shoulders drop, and you think, "This is it.
        </p>

        <a href="https://aantarika.com/blogs/10-best-home-interior-design-ideas-for-bangalore-homes-in-2025"
          class="more">
          Read More
        </a>
      </div>
    </div>
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/wellness-architecture-designing-homes-for-health-and-well-being">
          <img src="https://aantarika.com/assets/img/blogs/Wellness_Architecture_Designing.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">08</span>
              <span>May</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Wellness Architecture: Designing Homes for Health and Well-being
        </h4>

        <p>
          In today's fast-paced urban lifestyle, Wellness Architecture has emerged as a key solution to the challenges
          of modern living. As city life becomes increasingly demanding, homeowners, particularly in metrocities like
          Bangalore, are embracing Architecture for Well-being and Health
        </p>

        <a href="https://aantarika.com/blogs/wellness-architecture-designing-homes-for-health-and-well-being"
          class="more">
          Read More
        </a>
      </div>
      <div class="item mb-80">
        <div class="img">
          <a href="https://aantarika.com/blogs/interior-design-for-3-bhk-flat-and-cost-in-bangalore">
            <img src="https://aantarika.com/assets/img/blogs/3-bhk-flat-and-cost-in-bangalore.jpg" class="thumparallax">
          </a>

          <div class="info">
            <div class="date">
              <h5>
                <span class="num custom-font">08</span>
                <span>May</span>
              </h5>
            </div>
          </div>
        </div>

        <div class="content">
          <h4 class="title playfont">
            A Complete Guide: Interior Design for 3 BHK Flat & Cost in Bangalore
          </h4>

          <p>
            With Bangalore's real estate thriving, 3 BHK flats have become the preferred choice for modern families. But
            owning a spacious home is just the beginning. The true transformation begins with a well-planned interior
            that reflects your personality and enhances everyday living.
          </p>

          <a href="https://aantarika.com/blogs/interior-design-for-3-bhk-flat-and-cost-in-bangalore" class="more">
            Read More
          </a>
        </div>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/artisanal-colours-and-textures-elevating-home-aesthetics">
          <img
            src="https://aantarika.com/assets/img/blogs/artisanal-colours-and-textures-elevating-home-aesthetics.avif"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">07</span>
              <span>April</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Artisanal Colours and Textures: Elevating Home Aesthetics
        </h4>

        <p>
          Have you ever walked into a space and felt instantly transported—like the colours and textures were telling a
          story of their own? Perhaps the deep green hues remind you of a forest trail, or the soft blue walls echo the
          calmness of ocean waves.
        </p>

        <a href="https://aantarika.com/blogs/artisanal-colours-and-textures-elevating-home-aesthetics" class="more">
          Read More
        </a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/wood-vs-metal-furniture-pros-and-cons-for-modern-homes">
          <img src="/assets/img/blogs/wood-vs-metal-furniture-pros-and-cons-for-modern-homes.avif" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">07</span>
              <span>April</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Wood vs. Metal Furniture: Pros and Cons for Modern Homes
        </h4>

        <p>
          Planning your new villa or apartment interiors and dreaming of a space that leaves a lasting impression on
          your guests? Finding the right Interior Designers in Bangalore can feel overwhelming—but at Aantarika Design
          Studio, we’re here to make that journey smooth and inspiring.
        </p>

        <a href="https://aantarika.com/blogs/wood-vs-metal-furniture-pros-and-cons-for-modern-homes" class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/lighting-trends-for-2025-illuminating-your-home-with-style">
          <img src="https://aantarika.com/assets/img/blogs/lighting-trends-for-2025.png" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">11</span>
              <span>March</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Lighting Trends for 2025: Illuminating Your Home with Style
        </h4>

        <p>
          The sound of laughter in the living room, the aroma of freshly brewed coffee in the kitchen, and the soft glow
          of a reading lamp beside your favourite chair—home is where warmth and comfort meet functionality.
        </p>

        <a href="https://aantarika.com/blogs/lighting-trends-for-2025-illuminating-your-home-with-style" class="more">
          Read More
        </a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/the-role-of-textures-in-interior-design-mixing-and-matching-materials">
          <img src="https://aantarika.com/assets/img/blogs/the-role-of-textures-in-interior-design.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">06</span>
              <span>March</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          The Role of Textures in Interior Design: Mixing and Matching Materials
        </h4>

        <p>
          Textures are the foundation of interior design, adding depth, warmth, and personality to any space. When
          thoughtfully combined, materials like wood, metal, fabric, and stone create interiors that are not just
          visually appealing but also evoke a sense of comfort and sophistication.
        </p>

        <a href="https://aantarika.com/blogs/the-role-of-textures-in-interior-design-mixing-and-matching-materials"
          class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/creating-functional-beauty-tips-for-designing-your-dream-space">
          <img
            src="https://aantarika.com/assets/img/blogs/blog25/creating-functional-beauty-tips-for-designing-your-dream-space.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">04</span>
              <span>February</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Creating Functional Beauty: Tips for Designing Your Dream Space
        </h4>

        <p>
          Good interior design combines looks with usefulness making spaces aesthetically pleasing and functional. Your
          home should reflect your style while also enhancing daily life. At Aantarika Design Studio, we create
          interiors that blend elegance, practicality, and timeless appeal whether it’s interiors to a 3 BHK flat, a
          luxury home, or a modern city apartment.
        </p>

        <a href="https://aantarika.com/blogs/creating-functional-beauty-tips-for-designing-your-dream-space"
          class="more">
          Read More
        </a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/top-interior-design-trends-for-2025-whats-in-and-whats-out">
          <img
            src="https://aantarika.com/assets/img/blogs/blog25/top-interior-design-trends-for-2025-whats-in-and-whats-out.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">04</span>
              <span>February</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Top Interior Design Trends for 2025: What’s In and What’s Out
        </h4>

        <p>
          Staying up to date with interior design trends has always been very important, especially in a city like
          Bangalore. As aesthetics and functionality continue to evolve, staying informed about emerging trends is
          essential for creating spaces that are both stylish and practical.
        </p>

        <a href="https://aantarika.com/blogs/top-interior-design-trends-for-2025-whats-in-and-whats-out" class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/how-to-choose-the-perfect-wall-colour-for-every-room-in-your-home">
          <img src="https://aantarika.com/assets/img/blogs/blog24/Aantarika_Cover_Photo.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">07</span>
              <span>January</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          How to Choose the Perfect Wall colour for Every Room in Your Home
        </h4>

        <p>
          Wall colours do more than act as a backdrop; they influence the mood, atmosphere, and overall harmony of a
          space. The right room colour combination can shape your feelings, boost productivity, and blend every design
          element into a cohesive whole.
        </p>

        <a href="https://aantarika.com/blogs/how-to-choose-the-perfect-wall-colour-for-every-room-in-your-home"
          class="more">
          Read More
        </a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/creative-bedroom-interior-designing-ideas-to-transform-your-space">
          <img src="https://aantarika.com/assets/img/blogs/bedroom-interior-designing/bedroom-img5.png"
            class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">02</span>
              <span>January</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Creative Bedroom Interior Designing Ideas to Transform Your Space
        </h4>

        <p>
          A well-designed bedroom is actually beyond just a resting space because it is the most private and intimate
          space inside the home. Careful planning of a bedroom can even improve your mood, sleep better, and feel good
          about yourself in general. A bedroom, when designed properly, becomes a haven to seek refuge from the troubles
          of daily life.
        </p>

        <a href="https://aantarika.com/blogs/creative-bedroom-interior-designing-ideas-to-transform-your-space"
          class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/constructionproject">
          <img src="/assets/img/blogs/blog22/3.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">22</span>
              <span>August</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Keep Your Construction Project On Budget with These Expert Tips!
        </h4>

        <p>
          Today, we're diving into an important topic for anyone involved in a construction or renovation
          project: managing industry price fluctuations and the importance of blocking materials.
          Understanding these aspects is crucial to keeping your project on budget and on schedule.
          Let’s get started!
        </p>

        <a href="/constructionproject" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">08</span>
              <span>August</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Mastering Circulation Spaces in Interior Design
        </h4>

        <p>
          Welcome Back to Interior Insider! <br>
          Hello, Design Enthusiasts! <br>
          Welcome back to Interior Insider, your weekly newsletter from Aantarika Design Studio.
          Our mission is to educate and inspire you with the latest interior design trends, tips,
          and updates on our exciting projects. Join our growing design community to stay at the
          forefront of the world of interiors! Today, we're excited to dive into an essential aspect
          of interior design: circulation spaces in floor plans.
        </p>

        <a href="/masteringcirculation" class="more">Read More</a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/invitingspace">
          <img src="/assets/img/blogs/blog20/Introduction.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">01</span>
              <span>August</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Create Your Dream Reading Nook: Tips for Designing a Cozy and Inviting Space
        </h4>

        <p>
          We believe that every home should have a space that fosters relaxation, creativity, and mindfulness.
                    One of the most delightful spaces you can create is a cozy reading nook—a perfect spot to unwind with
                    a good book, enjoy some quiet time, and escape the hustle and bustle of daily life. In this post, we
                    will guide you through designing your dream reading nook, complete with expert tips to make it
                    comfortable, functional, and uniquely yours.
        </p>

        <a href="/invitingspace" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/yearround">
          <img src="/assets/img/blogs/blog19/CoverImage.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">25</span>
              <span>July</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Year-Round Brilliance : Unleash Your Home's Potential with Seasonal Decor Mastery
        </h4>

        <p>
          Welcome to a world where your home becomes a canvas, ready to be painted with the vibrant colors
                    of every season. Seasonal decor isn't just about following trends; it's about infusing your space
                    with the essence of each season, creating a home that evolves with the changing landscape outside
                    your window.
        </p>

        <a href="/yearround" class="more">Read More</a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/homeoffice">
          <img src="/assets/img/blogs/blog18/Introduction1.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">18</span>
              <span>July</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Crafting the Perfect Home Office: Essential Tips for Functionality and Inspiration
        </h4>

        <p>
          Welcome to today's exploration of the essentials of creating a functional and inspiring
                    home office! Whether you're a remote worker, entrepreneur, or student, designing a workspace
                    that maximizes productivity and fosters creativity is crucial. In this blog post, we'll delve
                    into expert tips to help you transform your home office into a space that supports your goals
                    and enhances your well-being. Let's get started!
        </p>

        <a href="/homeoffice" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/circulationspaces">
          <img src="/assets/img/blogs/blog17/3.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">11</span>
              <span>July</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Mastering Circulation Spaces in Interior Design
        </h4>

        <p>
          Welcome Back to Interior Insider! Hello, Design Enthusiasts!...
        </p>

        <a href="/circulationspaces" class="more">Read More</a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG (NO IMAGE CASE) -->
    <div class="item mb-80">
      <div class="content">
        <h4 class="title playfont">
          Trendy Café Styles in Interior Design: Creating Inviting Spaces for Every Mood
        </h4>

        <p>
          The café culture has evolved into a sophisticated blend of exceptional coffee...
        </p>

        <a href="/invitingspaces" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/colorpsychology">
          <img src="/assets/img/blogs/blog15/Introduction.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">27</span>
              <span>June</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Harnessing the Power of Color Psychology: Transform Your Home with Expert Tips
        </h4>

        <p>
          Welcome to today's exploration of the fascinating world of color psychology...
        </p>

        <a href="/colorpsychology" class="more">Read More</a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/textilesandfabrics">
          <img src="/assets/img/blogs/blog14/Introduction1.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">20</span>
              <span>June</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Elevate Your Home Interiors: A Comprehensive Guide to Textiles and Fabrics
        </h4>

        <p>
          Welcome to today's exploration of the wonderful world of textiles and fabrics...
        </p>

        <a href="/textilesandfabrics" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/terracotta">
          <img src="/assets/img/blogs/blog13/Cover Image1.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">06</span>
              <span>June</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Unveiling the Timeless Beauty of Terracotta Tones in Interior Design
        </h4>

        <p>
          Dear Design Enthusiasts, Prepare to embark on a journey of discovery...
        </p>

        <a href="/terracotta" class="more">Read More</a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/yearroundbrilliance">
          <img src="/assets/img/blogs/blog12/Cover.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">30</span>
              <span>May</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Year-Round Brilliance : Unleash Your Home's Potential with Seasonal Decor Mastery
        </h4>
        <p>
          Welcome to a world where your home becomes a canvas...
        </p>
        <a href="/yearroundbrilliance" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/petfriendlyinteriors">
          <img src="/assets/img/blogs/blog11/Cover.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">23</span>
              <span>May</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Paw-sitively Perfect: Designing Pet-Friendly Interiors with Ease
        </h4>
        <p>
          Welcome to a world where style meets functionality...
        </p>
        <a href="/petfriendlyinteriors" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/indoorplants">
          <img src="/assets/img/blogs/blog10/cover.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">20</span>
              <span>April</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Elevate Your Interior Design: A Guide to Stylish Indoor Plants
        </h4>
        <p>
          Welcome to our comprehensive guide on incorporating indoor plants...
        </p>
        <a href="/indoorplants" class="more">Read More</a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/minimalistIDT">
          <img src="/assets/img/blogs/blog9/cover1.jpg" class="thumparallax">
        </a>
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">12</span>
              <span>April</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Maximising Small Spaces with Minimalist Interior Design Techniques
        </h4>
        <p>
          If you’re living in a small space, it can be difficult to make the most of your limited area...
        </p>
        <a href="/minimalistIDT" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/textureandspace">
          <img src="/assets/img/blogs/blog8/cover1.jpg" class="thumparallax">
        </a>
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">28</span>
              <span>March</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          How to Jazz Up Your Interiors with Colour, Texture and Space Planning
        </h4>
        <p>
          The majority of us want to improve our homes and make them Instagram-worthy...
        </p>
        <a href="/textureandspace" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/cozyhomehaven">
          <img src="/assets/img/blogs/blog7/cover2.jpg" class="thumparallax">
        </a>
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">21</span>
              <span>March</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Let Your Creativity Shine: DIY Interior Designing for a Cozy Home Haven!
        </h4>
        <p>
          Welcome to our cozy corner of the internet! If you're looking for DIY inspiration...
        </p>
        <a href="/cozyhomehaven" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/sustainability">
          <img src="/assets/img/blogs/blog6/coverImage.jpg" class="thumparallax">
        </a>
        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">14</span>
              <span>March</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Interior Designing Trends of 2024: From Sustainability to Colour Themes
        </h4>
        <p>
          The world of interior design is always evolving, and as we approach 2024...
        </p>
        <a href="/sustainability" class="more">Read More</a>
      </div>
    </div>
    <div class="item mb-80">
      <div class="img">
        <a href="/playingwithwarmneutraltones">
          <img src="/assets/img/blogs/blog5/main.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">07</span>
              <span>March</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Psychology of Colours: Playing with Warm & Neutral Tones (Part II)
        </h4>

        <p>
          Well well, look who’s back! Our previous blog discussed cool tones in interior designing...
        </p>

        <a href="/playingwithwarmneutraltones" class="more">
          Read More
        </a>
      </div>
    </div>
    <div class="item mb-80">
      <div class="img">
        <a href="/psychologyofcolours">
          <img src="/assets/img/blogs/blog4/main.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">29</span>
              <span>February</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Psychology of Colours: Playing with Cool Tones (Part I)
        </h4>

        <p>
          Remember how different rooms in kindergarten schools have different colours dedicated to each...
        </p>

        <a href="/psychologyofcolours" class="more">
          Read More
        </a>
      </div>
    </div>
    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/Theartofchoice">
          <img src="/assets/img/blogs/blog3/2.jpg" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">22</span>
              <span>February</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          The Art Of Choice: PLYWOOD VS HDHMR
        </h4>
        <p>
          Welcome, fellow design enthusiasts, to an exhilarating journey...
        </p>
        <a href="/Theartofchoice" class="more">Read More</a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="https://aantarika.com/blogs/the-basics-of-interior-designing-how-to-choose-the-right-interior-design">
          <img src="/assets/img/blogs/blog1/1.png" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">27</span>
              <span>December</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          The Basics Of Interior Designing: How To Choose The Right Interior Design Style
        </h4>
        <p>
          It might be difficult to choose the perfect interior design style for your home...
        </p>
        <a href="https://aantarika.com/blogs/the-basics-of-interior-designing-how-to-choose-the-right-interior-design"
          class="more">
          Read More
        </a>
      </div>
    </div>


    <!-- 🔥 STATIC BLOG -->
    <div class="item mb-80">
      <div class="img">
        <a href="/blogtwoDIYinteriordesigning">
          <img src="/assets/img/blogs/blog2/1.png" class="thumparallax">
        </a>

        <div class="info">
          <div class="date">
            <h5>
              <span class="num custom-font">27</span>
              <span>December</span>
            </h5>
          </div>
        </div>
      </div>

      <div class="content">
        <h4 class="title playfont">
          Let Your Creativity Shine: DIY Interior Designing For A Cozy Home Haven!
        </h4>
        <p>
          Welcome to our cozy corner on the internet! If you’re looking for DIY inspiration...
        </p>
        <a href="/blogtwoDIYinteriordesigning" class="more">Read More</a>
      </div>
    </div>
    

  </section>
</template>

<script>
export default {
  data() {
    return {
      blogs: []
    }
  },
  methods: {
    formatDate(date) {
      const d = new Date(date)
      return {
        day: d.getDate(),
        month: d.toLocaleString('default', { month: 'long' })
      }
    }
  }
}
</script>
<style>
.blog-pg .item {
  max-width: 100%;
  margin: auto;
}

.blog-pg .img img {
  width: 100%;
  height: auto;
  display: block;
  border-radius: 6px;

}
.blog-pg .posts {
  max-width: 900px;
  margin: 0 auto;
}
</style>