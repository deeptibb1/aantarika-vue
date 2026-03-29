<template>
  <div>
    <AppHeader />
    <HeroSlider />
  </div>
</template>

<script>
import AppHeader from "@/components/common/AppHeader.vue";
import HeroSlider from "@/components/home/HeroSlider.vue"; //<--import com.app.HeroSlider-->

export default {  //<!--public class HomePage {Sop()}-->
  name: "HomePage",
  components: {
    AppHeader,
    HeroSlider
  },
};
</script>

