<template>
  <header class="header">
    <!-- LEFT -->
    <div class="left">
      <div class="logo">
        <img src="/assets/img/logo/logo3.png" alt="Aantarika Logo" />
        <!--<span class="brand-name">Aantarika</span>-->
      </div>
    </div>

    <!-- CENTER -->
    <div class="center">
      <nav class="nav-links">
        <a href="#">Home</a>
        <a href="#">About</a>

        <!-- SERVICES DROPDOWN -->
        <div class="dropdown">
          <a href="#" class="drop-link">
            Services <span class="arrow">▼</span>
          </a>

          <div class="dropdown-menu">
            <a href="#">Full Home Interior Designing</a>
            <a href="#">Modular Kitchen Designing</a>
            <a href="#">Commercial Interior Designing</a>
          </div>
        </div>

        <!-- PORTFOLIO DROPDOWN -->
        <div class="dropdown">
          <a href="#" class="drop-link">
            Portfolio <span class="arrow">▼</span>
          </a>

          <div class="dropdown-menu">
            <a href="#">Projects</a>
            <a href="#">Testimonials</a>
          </div>
        </div>

        <a href="#">Insights</a>

        <!-- CONNECT DROPDOWN -->
        <div class="dropdown">
          <a href="#" class="drop-link">
            Connect <span class="arrow">▼</span>
          </a>

          <div class="dropdown-menu">
            <a href="#">Contact Us</a>
            <a href="#">Careers</a>
          </div>
        </div>
      </nav>
    </div>

    <!-- RIGHT -->
    <div class="right">
      <!-- You can add social icons later -->
    </div>
  </header>
</template>

<script>
export default {
  name: "AppHeader",
};
</script>

<style scoped>
.header {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 70px;

  display: grid;
  grid-template-columns: 1fr 2fr 1fr;
  align-items: center;

  padding: 0 80px;

  z-index: 9999;
  background: rgba(0, 0, 0, 0.2);
  /*backdrop-filter: blur(5px);*/

  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

/* LEFT */
.left {
  display: flex;
  align-items: center;
}

.logo {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo img {
  height: 45px;
}

.brand-name {
  font-size: 26px;
  font-weight: 600;
  color: white;
  font-family: cursive;
}

/* CENTER */
.center {
  display: flex;
  justify-content: center;
}

.nav-links {
  display: flex;
  gap: 35px;
  align-items: center;
}

.nav-links a {
  color: white;
  text-decoration: none;
  font-size: 15px;
  font-weight: 500;
}

.nav-links a:hover {
  opacity: 0.7;
}

/* RIGHT */
.right {
  display: flex;
  justify-content: flex-end;
}

/* DROPDOWN */
.dropdown {
  position: relative;
}

.drop-link {
  display: flex;
  align-items: center;
  gap: 5px;
}

.arrow {
  font-size: 10px;
  opacity: 0.7;
}

/* dropdown menu hidden */
.dropdown-menu {
  position: absolute;
  top: 40px;
  left: 0;

  min-width: 200px;
  background: white;

  border: 1px solid rgba(90, 49, 49, 0.15);
  padding: 12px 0;
  display: none;
  flex-direction: column;

  z-index: 99999;
}

/* dropdown items */
.dropdown-menu a {
  padding: 10px 18px;
  display: block;
  color: rgba(0, 0, 0, 0.85);
  font-size: 14px;
  text-decoration: none;
  font-weight: 400;
}

.dropdown-menu a:hover {
  background: rgba(255, 255, 255, 0.1);
}

/* show dropdown on hover */
.dropdown:hover .dropdown-menu {
  display: flex;
}
</style>


