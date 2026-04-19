
<template>
  <section class="destinations">
    <div class="section-title">
      <h2>{{ $t(titleKey) }}</h2>
    </div>

    <div class="destinations-grid">
      <div 
        v-for="dest in destinations" 
        :key="dest.Id" 
        class="destination-card"
        @click="handleCardClick(dest)"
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

          <div class="cost-badge">
            {{ $t('trips.cost-lvl') }}
             {{ dest.AverageCostLevel }}/10
          </div>

          <div v-if="showOpeningHours" class="hours-badge">
            
            <span v-if="['City', 'Nature', 'Park'].includes(dest.DestinationType)" class="open-always">
              🕒 {{ $t('trips.open-24/7') }}
            </span>

            <span v-else-if="dest.opening_hours && dest.opening_hours.length > 0">
              🕒 {{ formatTime(dest.opening_hours[0].OpenTime) }} - {{ formatTime(dest.opening_hours[0].CloseTime) }}
            </span>

            <span v-else class="closed">
              🕒 {{ $t('trips.closed-today') }}
            </span>

          </div>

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
import { useRouter, useRoute } from 'vue-router'
import { ref, onMounted, watch } from 'vue'
import api from '../services/api' // Using your internal API service

const { locale } = useI18n()
const router = useRouter()
const route = useRoute()
const emit = defineEmits(['select'])

const props = defineProps({
  limit: { type: Number, default: null },
  titleKey: { type: String, default: 'top-destinations.title' },
  showOpeningHours: { type: Boolean, default: false },
  redirectOnSelect: { type: Boolean, default: false }
})

const destinations = ref([])

/**
 * Fetches destinations from the backend.
 * The backend now handles OSRM travel time filtering and 
 * User Preference weighting.
 */
const fetchDestinations = async () => {
  try {
    // 1. Prepare base parameters
    const params = new URLSearchParams();
    
    if (props.limit) {
      params.append('limit', props.limit);
    }

    // 2. Append route query params (location, hours) if they exist
    // This sends the search state to the Laravel backend
    Object.keys(route.query).forEach(key => {
      params.append(key, route.query[key]);
    });

    // 3. Construct the final URL string
    const queryString = params.toString();
    const url = queryString ? `/destinations?${queryString}` : '/destinations';
    
    // 4. Use your internal API wrapper
    const response = await api.get(url);
    destinations.value = response.data;
    
  } catch (error) {
    console.error('Failed to fetch destinations:', error);
  }
}

const formatTime = (timeString) => {
  if (!timeString) return '';
  return timeString.substring(0, 5); 
}

const handleCardClick = (destination) => {
  if (props.redirectOnSelect) {
    router.push('/trip') 
  } else {
    emit('select', destination)
  }
}

/**
 * WATCHER:
 * When the user clicks the "Search" button in TripSearch, 
 * the URL query changes. This watch detects that change and 
 * re-fetches the list from the server.
 */
watch(
  () => route.query, 
  () => {
    fetchDestinations();
  }, 
  { deep: true }
)

onMounted(() => {
  fetchDestinations()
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
  margin-bottom: 60px;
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
  background: rgba(0, 0, 0, 0.1);
  z-index: 1; 
  pointer-events: none;
}

.card-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  position: relative;
  z-index: 0;
}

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
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.hours-badge {
  font-size: 13px;
  color: #2c3e50;
  background-color: #f8f9fa;
  padding: 4px 8px;
  border-radius: 4px;
  display: inline-block;
  margin-bottom: 10px;
  font-weight: 500;
  border: 1px solid #e9ecef;
}

.hours-badge .closed {
  color: red;
}

.hours-badge .open-always {
  color: #27ae60;
  font-weight: 600;
}

.cost-badge {
  font-size: 13px;
  color: #2c3e50;
  background-color: #fff3cd;
  padding: 4px 8px;
  border-radius: 4px;
  display: inline-block;
  margin-bottom: 8px;
  font-weight: 500;
  border: 1px solid #ffeeba;
}

@media (max-width: 1024px) {
  .destinations-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 600px) {
  .destinations-grid { grid-template-columns: 1fr; }
}
</style>