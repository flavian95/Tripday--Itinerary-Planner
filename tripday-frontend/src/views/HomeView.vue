
<template>
  <div>
    <Navbar />

    <HeroSection />

    <FeaturesSection />

    <PromoSection />
    
    <TheDestinations :limit="15" :redirect-on-select="true"/>

    <CategoriesPromoSection/>

    <FooterSection />
  </div>
</template>

<script setup>

import Navbar from '../components/Nav-bar.vue'
import HeroSection from '../components/HeroSection.vue'
import FeaturesSection from '../components/FeaturesSection.vue'
import TheDestinations from '../components/TheDestinations.vue'
import PromoSection from '../components/PromoSection.vue'
import CategoriesPromoSection from '../components/CategoriesPromoSection.vue'
import FooterSection from '../components/FooterSection.vue'

</script>