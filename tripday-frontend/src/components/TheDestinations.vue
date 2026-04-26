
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
            {{ $t('trips.cost-lvl') }} {{ dest.AverageCostLevel }}/10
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

        <div v-if="selectedDestination && selectedDestination.Id === dest.Id" class="expanded-view" @click.stop>
          <h2>
            {{ selectedDestination['Name_' + locale.charAt(0).toUpperCase() + locale.slice(1)] }}
          </h2>

          <div class="expanded-badges">
            <div class="score-badge">★ {{ selectedDestination.PopularityScore }}</div>

            <div class="cost-badge">
              {{ $t('trips.cost-lvl') }} {{ selectedDestination.AverageCostLevel }}/10
            </div>

            <div v-if="showOpeningHours" class="hours-badge">
              <span v-if="['City', 'Nature', 'Park'].includes(selectedDestination.DestinationType)" class="open-always">
                🕒 {{ $t('trips.open-24/7') }}
              </span>
              <span v-else-if="selectedDestination.opening_hours && selectedDestination.opening_hours.length > 0">
                🕒 {{ formatTime(selectedDestination.opening_hours[0].OpenTime) }} - {{ formatTime(selectedDestination.opening_hours[0].CloseTime) }}
                   <span v-if="isOpenNow(dest)" class="open-now">
                    Open now
                   </span>
              </span>
              <span v-else class="closed">
                🕒 {{ $t('trips.closed-today') }}
              </span>
            </div>
          </div>

          <img 
            :src="`/../assets/images/${selectedDestination.Image}`" 
            class="expanded-image"
          />

          <p class="expanded-desc">
            {{ selectedDestination['Description_' + locale.charAt(0).toUpperCase() + locale.slice(1)] }}
          </p>

          <div class="expanded-info">
            🚗  {{ $t('trips.travel-time') }}
            <strong>
              {{ formatTravelTime(selectedDestination.calculatedTravelTime) }}
            </strong>
          </div>

          <div class="expanded-info">
            ⏱ {{ $t('trips.max-travel-time') }}
            <strong>
             {{ maxTravelTime ? maxTravelTime + 'h' : 'N/A' }}
            </strong>
          </div>

          <div class="travel-config">
            <div class="config-group">
              <label>{{ $t('trips.start-date') }}</label>
              <input type="datetime-local" v-model="startTime" class="time-picker" />
            </div>

            <div class="config-group">
              <label>{{ $t('trips.visit-duration') }}</label>
              <select v-model="visitDuration">
                <option :value="selectedDestination.MinVisitMinutes">
                  {{ selectedDestination.MinVisitMinutes }} min
                </option>
                <option :value="selectedDestination.MaxVisitMinutes">
                  {{ selectedDestination.MaxVisitMinutes }} min
                </option>
              </select>
            </div>
          </div>

          <div class="actions">
            <button
            class="primary-btn"
            @click.stop="travelHere">
              {{ $t('trips.travel-here') }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import { useRouter, useRoute } from 'vue-router'
import { ref, onMounted, watch, computed} from 'vue'
import api from '../services/api' 

const { locale } = useI18n()
const router = useRouter()
const route = useRoute()
const locations = ref([]);

const props = defineProps({
  limit: { type: Number, default: null },
  titleKey: { type: String, default: 'top-destinations.title' },
  showOpeningHours: { type: Boolean, default: false },
  redirectOnSelect: { type: Boolean, default: false }
})

const destinations = ref([])
const selectedDestination = ref(null)
const visitDuration = ref(null)

// Function to get current local time formatted for datetime-local input (YYYY-MM-DDTHH:mm)
const getLocalDatetimeNow = () => {
  const now = new Date();
  now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
  return now.toISOString().slice(0, 16);
};

const startTime = ref(getLocalDatetimeNow())

const fetchDestinations = async () => {
  try {
    const params = new URLSearchParams();
    if (props.limit) params.append('limit', props.limit);

    Object.keys(route.query).forEach(key => {
      params.append(key, route.query[key]);
    });

    const queryString = params.toString();
    const url = queryString ? `/destinations?${queryString}` : '/destinations';
    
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
    if (selectedDestination.value?.Id === destination.Id) {
      selectedDestination.value = null;
    } else {
      selectedDestination.value = destination;
      startTime.value = getLocalDatetimeNow();
      visitDuration.value = destination.MinVisitMinutes;
    }
  }
}

watch(
  () => route.query, 
  () => { fetchDestinations(); }, 
  { deep: true }
)

onMounted(() => {
  fetchDestinations()
})

const formatTravelTime = (hours) => {
  if (!hours) return 'N/A'
  const h = Math.floor(hours)
  const m = Math.round((hours - h) * 60)
  return `${h}h ${m}m`
}

onMounted(async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
});

const startLocationId = computed(() => {
  const name = route.query.location;

  if (!name || !locations.value.length) return null;

  const match = locations.value.find(
    loc => loc.Name === name
  );

  return match ? match.Id : null;
});

const getTripPayload = () => {
  const formattedDate = startTime.value.replace('T', ' ') + ':00';

  return {
    CreatedAt: formattedDate,
    StartLocationId: startLocationId.value,
    TotalEstimatedMinutes: parseInt(visitDuration.value),
    TotalTravelTime: Math.round(selectedDestination.value.calculatedTravelTime * 60),
    DestinationId: selectedDestination.value.Id
  };
};

const isTripValid = () => {
  const dest = selectedDestination.value;
  if (!dest) return false;

  // ✅ 1. 24/7 → always valid
  if (['City', 'Nature', 'Park'].includes(dest.DestinationType)) {
    return true;
  }

  // ❌ 2. no schedule
  if (!dest.opening_hours || dest.opening_hours.length === 0) {
    return false;
  }

  const openTime = dest.opening_hours[0].OpenTime;   // "07:00:00"
  const closeTime = dest.opening_hours[0].CloseTime; // "18:00:00"

  // 🧠 Base time (user selected start)
  const start = new Date(startTime.value);

  // 🚗 Travel time (already in minutes)
  const travelMinutes = Math.round(dest.calculatedTravelTime * 60);

  // ⏱ Visit duration
  const visitMinutes = parseInt(visitDuration.value);

  // 🟢 Arrival time
  const arrival = new Date(start.getTime() + travelMinutes * 60000);

  // 🔴 Leaving time
  const leaving = new Date(arrival.getTime() + visitMinutes * 60000);

  // 🕒 Build opening/closing Date objects (same day as start)
  const [openH, openM, openS] = openTime.split(':').map(Number);
  const [closeH, closeM, closeS] = closeTime.split(':').map(Number);

  const openDate = new Date(start);
  openDate.setHours(openH, openM, openS);

  const closeDate = new Date(start);
  closeDate.setHours(closeH, closeM, closeS);

  // ⚠️ Handle overnight schedule (e.g. 22:00 → 04:00)
  if (closeDate <= openDate) {
    closeDate.setDate(closeDate.getDate() + 1);
  }

  // ✅ FINAL CHECK
  return arrival >= openDate && leaving <= closeDate;
};

const isOpenNow = (dest) => {
  if (!dest) return false;

  // ✅ 24/7
  if (['City', 'Nature', 'Park'].includes(dest.DestinationType)) {
    return true;
  }

  // ❌ no schedule
  if (!dest.opening_hours || dest.opening_hours.length === 0) {
    return false;
  }

  const openTime = dest.opening_hours[0].OpenTime;
  const closeTime = dest.opening_hours[0].CloseTime;

  const now = new Date();

  const [openH, openM, openS] = openTime.split(':').map(Number);
  const [closeH, closeM, closeS] = closeTime.split(':').map(Number);

  const openDate = new Date(now);
  openDate.setHours(openH, openM, openS);

  const closeDate = new Date(now);
  closeDate.setHours(closeH, closeM, closeS);

  // ⚠️ overnight case (22:00 → 04:00)
  if (closeDate <= openDate) {
    closeDate.setDate(closeDate.getDate() + 1);

    // if now is after midnight but before close
    if (now < openDate) {
      openDate.setDate(openDate.getDate() - 1);
    }
  }

  return now >= openDate && now <= closeDate;
};

const validateTravelTime = () => {
  if (!selectedDestination.value || !selectedDestination.value.calculatedTravelTime) {
    alert("Please run a filtering search before proceeding.");
    return false;
  }

  if (!isTripValid()) {
    alert("Trip does not fit within opening hours.");
    return false;
  }

  return true;
};



const travelHere = async () => {
  if (!validateTravelTime()) return;
  const payload = getTripPayload();
  console.log('Trip added:', payload);
  
  try {
    // Assuming your internal api.js wrapper resolves to your Laravel backend URL
    const response = await api.post('/trips', payload,
     {
      withCredentials: true
    }
  );
    console.log('Trip added successfully:', response.data);
    
    alert('Trip created successfully!');
    // Optional: router.push('/my-trips');
    
  } catch (error) {
    console.error('Failed to save the trip:', error);
    alert('There was an error saving your trip. Please try again.');
  }
}

const maxTravelTime = computed(() => {
  return Number(route.query.hours) || null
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
  align-items: start; /* Prevents cards from stretching out of proportion when one expands */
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
  z-index: 2; 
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

/* Badge Shared Styles */
.hours-badge, .cost-badge {
  font-size: 13px;
  padding: 4px 8px;
  border-radius: 4px;
  display: inline-block;
  margin-bottom: 10px;
  margin-right: 8px;
  font-weight: 500;
}

.hours-badge {
  color: #2c3e50;
  background-color: #f8f9fa;
  border: 1px solid #e9ecef;
}

.hours-badge .closed { color: red; }
.hours-badge .open-always { color: #27ae60; font-weight: 600; }

.cost-badge {
  color: #2c3e50;
  background-color: #fff3cd;
  border: 1px solid #ffeeba;
}

.score-badge {
  font-size: 13px;
  background-color: #fff8e1;
  color: #f39c12;
  padding: 4px 8px;
  border-radius: 4px;
  display: inline-block;
  margin-bottom: 10px;
  margin-right: 8px;
  font-weight: bold;
  border: 1px solid #ffecb3;
}

.expanded-view {
  margin: 15px;
  padding: 20px;
  border: 2px solid #18520C;
  border-radius: 10px;
  background: #f8f9fa;
  cursor: default;
}

.expanded-badges {
  display: flex;
  flex-wrap: wrap;
  margin-top: 10px;
}

.expanded-image {
  width: 100%;
  max-height: 200px;
  object-fit: cover;
  border-radius: 8px;
  margin: 15px 0;
}

.expanded-info {
  margin: 10px 0;
  font-size: 16px;
}

.travel-config {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin: 15px 0;
  background: white;
  padding: 15px;
  border-radius: 8px;
  border: 1px solid #ddd;
}

.config-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.config-group label {
  font-size: 14px;
  font-weight: bold;
  color: #333;
}

.time-picker, select {
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 14px;
  font-family: inherit;
}

.actions {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin-top: 15px;
}

.primary-btn {
  background: #18520C;
  color: white;
  padding: 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

@media (max-width: 1024px) {
  .destinations-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 600px) {
  .destinations-grid { grid-template-columns: 1fr; }
}
</style>
