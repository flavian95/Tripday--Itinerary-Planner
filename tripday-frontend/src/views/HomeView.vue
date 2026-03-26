
<template>
  <div>
    <Navbar />

    <HeroSection />

    <FeaturesSection />

    <div class="content">
      <h2>Popular Activities & Things To Do in Romania</h2>
    </div>
  </div>
</template>

<script setup>

import Navbar from '../components/Nav-bar.vue'
import HeroSection from '../components/HeroSection.vue'
import FeaturesSection from '../components/FeaturesSection.vue'

</script>

<style>
.content {
  text-align: center;
  padding: 40px 20px;
}

.content h2 {
  font-size: 28px;
  color: #444;
}
</style>