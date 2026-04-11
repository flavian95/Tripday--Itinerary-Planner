
<template>
  <section class="destinations">
    <div class="section-title">
      <h2>{{ $t('top-destinations.title') }}</h2>
    </div>

    <div class="destinations-grid">
      <div 
        v-for="dest in destinations" 
        :key="dest.Id" 
        class="destination-card"
      >
        <div class="card-image">
          <div class="image-overlay"></div>
          
          <img :src="`/../assets/images/${dest.Image}`" :alt="dest.Name">
          <div class="score-tag">★ {{ dest.PopularityScore }}</div>
        </div>
        
        <div class="card-content">
          <h3 class="card-name">
            {{ dest['Name_' + locale.charAt(0).toUpperCase() + locale.slice(1)] }}
          </h3>
          <p class="card-desc">
            {{ dest['Description_' + locale.charAt(0).toUpperCase() + locale.slice(1)] }}
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
const { locale } = useI18n()
import { ref, onMounted } from 'vue'
import api from '../services/api'

const destinations = ref([])

const fetchTopDestinations = async () => {
  try {
    const response = await api.get('/the-destinations')
    destinations.value = response.data
  } catch (error) {
    console.error('Failed to fetch destinations:', error)
  }
}

// const handleCardClick = (id) => {
//   // Redirects nowhere for now, as requested
//   console.log(`Clicked destination ID: ${id}`)
// }

onMounted(() => {
  fetchTopDestinations()
})
</script>

<style scoped>
.destinations {
  max-width: 1200px;
  margin: 60px auto;
  padding: 0 20px;
}

.section-title {
  text-align: center;
  margin-bottom: 40px;
}

.section-title h2 {
  font-size: 32px;
  color: #2c3e50;
  margin-bottom: 10px;
}

.destinations-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 20px;
}

.destination-card {
  background: white;
  border-radius: 12px;
  border: 1px solid #eee;
  overflow: hidden;
  cursor: pointer;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  display: flex;
  flex-direction: column;
}

.destination-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.card-image {
  position: relative;
  height: 160px;
}

.image-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.1); /* Adjust 0.4 to make it darker or lighter */
  z-index: 1; /* Sits above the image */
  pointer-events: none;
}

/* 2. Ensure the image stays at the bottom layer */
.card-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  position: relative;
  z-index: 0;
}

/* 3. Push the score tag to the top layer so the gray doesn't dull the yellow star */
.score-tag {
  position: absolute;
  top: 10px;
  right: 10px;
  background: rgba(255, 255, 255, 0.9);
  padding: 4px 8px;
  border-radius: 6px;
  font-weight: bold;
  font-size: 12px;
  color: #f39c12;
  z-index: 2; /* Sits above the overlay */
}

.card-content {
  padding: 15px;
  flex-grow: 1;
}

.card-name {
  font-size: 18px;
  margin-bottom: 8px;
  color: #333;
}

.card-desc {
  font-size: 14px;
  color: #777;
  line-height: 1.5;
  /* Line clamp to keep all cards the same height */
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

@media (max-width: 1024px) {
  .destinations-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 600px) {
  .destinations-grid { grid-template-columns: 1fr; }
}
</style>