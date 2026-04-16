
<template>
  <div>
    <Navbar />

    <TripSearch />

    <TheDestinations titleKey="trips.all-destinations" :showOpeningHours="true" @select="handleSelection"/>
    
    <FooterSection />
  </div>
</template>

<script setup>

import Navbar from '../components/Nav-bar.vue'
import TheDestinations from '../components/TheDestinations.vue'
import TripSearch from '../components/TripSearch.vue'
import FooterSection from '../components/FooterSection.vue'

const handleSelection = (destination) => {
  alert(`You selected ${destination.Name_En}. Now we can add it to a trip!`)
}

</script>