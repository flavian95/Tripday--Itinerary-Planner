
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
            🚗 Travel time: 
            <strong>
              {{ formatTravelTime(selectedDestination.calculatedTravelTime) }}
            </strong>
          </div>

          <div class="expanded-info">
  ⏱ Max allowed travel time: 
  <strong>
    {{ maxTravelTime ? maxTravelTime + 'h' : 'N/A' }}
  </strong>
</div>

          <div class="travel-config">
            <div class="config-group">
              <label>Start Date & Time:</label>
              <input type="datetime-local" v-model="startTime" class="time-picker" />
            </div>

            <div class="config-group">
              <label>Visit duration:</label>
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
              Travel here
            </button>

            <button
            class="secondary-btn"
            @click.stop="addToTrip">
              Choose multiple destinations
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

// const handleCardClick = (destination) => {
//   if (props.redirectOnSelect) {
//     router.push('/trip')
//     return
//   }
//   if (!hasSearched.value) {
//     return
//   }
//   if (selectedDestination.value?.Id === destination.Id) {
//     selectedDestination.value = null
//   } else {
//     selectedDestination.value = destination
//     startTime.value = getLocalDatetimeNow()
//     visitDuration.value = destination.MinVisitMinutes
//   }
// }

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

const getTripPayload = () => {
  return {
    destination: selectedDestination.value,
    visitDuration: visitDuration.value,
    startTime: startTime.value,
    maxTravelTime: selectedDestination.value.calculatedTravelTime
  };
};

const validateTravelTime = () => {
  if (!selectedDestination.value || !selectedDestination.value.calculatedTravelTime) {
    alert("Please run a filtering search before proceeding.");
    return false;
  }
  return true;
};

const travelHere = () => {
  if (!validateTravelTime()) return;
  const payload = getTripPayload();
  console.log('Single destination trip payload:', payload);
  // later → send payload to backend
}

const addToTrip = () => {
  if (!validateTravelTime()) return;
  const payload = getTripPayload();
  console.log('Add to multi-trip payload:', payload);
  // later → accumulate destinations with this payload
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

/* Expanded View */
.expanded-view {
  margin: 15px;
  padding: 20px;
  border: 2px solid #18520C;
  border-radius: 10px;
  background: #f8f9fa;
  cursor: default; /* Stops the card from feeling clickable inside */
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
  font-weight: bold;
}

.secondary-btn {
  background: #ddd;
  color: #333;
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





<!-- <template>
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
            🚗 Travel time: 
            <strong>
              {{ formatTravelTime(selectedDestination.calculatedTravelTime) }}
            </strong>
          </div>

          <div class="travel-config">
            <div class="config-group">
              <label>Start Date & Time:</label>
              <input type="datetime-local" v-model="startTime" class="time-picker" />
            </div>

            <div class="config-group">
              <label>Visit duration:</label>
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
            <button class="primary-btn" @click.stop="travelHere">
              Travel here
            </button>

            <button class="secondary-btn" @click.stop="addToTrip">
              Choose multiple destinations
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
import { ref, onMounted, watch} from 'vue'
import api from '../services/api' 

const { locale } = useI18n()
const router = useRouter()
const route = useRoute()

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
    // Toggle logic: click again to close, or click to open/switch
    if (selectedDestination.value?.Id === destination.Id) {
      selectedDestination.value = null;
    } else {
      selectedDestination.value = destination;
      // Reset the start time and duration when a new card is opened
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

const getTripPayload = () => {
  return {
    destination: selectedDestination.value,
    visitDuration: visitDuration.value,
    startTime: startTime.value,
    maxTravelTime: selectedDestination.value.calculatedTravelTime
  };
};

const travelHere = () => {
  const payload = getTripPayload();
  console.log('Single destination trip payload:', payload);
  // later → send payload to backend
}

const addToTrip = () => {
  const payload = getTripPayload();
  console.log('Add to multi-trip payload:', payload);
  // later → accumulate destinations with this payload
}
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

/* Expanded View */
.expanded-view {
  margin: 15px;
  padding: 20px;
  border: 2px solid #18520C;
  border-radius: 10px;
  background: #f8f9fa;
  cursor: default; /* Stops the card from feeling clickable inside */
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
  font-weight: bold;
}

.secondary-btn {
  background: #ddd;
  color: #333;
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
</style> -->
































<!-- 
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

         <div v-if="selectedDestination && selectedDestination.Id === dest.Id" class="expanded-view">
  <h2>
    {{ selectedDestination['Name_' + locale.charAt(0).toUpperCase() + locale.slice(1)] }}
  </h2>

  <img 
    :src="`/../assets/images/${selectedDestination.Image}`" 
    class="expanded-image"
  />

  <p class="expanded-desc">
    {{ selectedDestination['Description_' + locale.charAt(0).toUpperCase() + locale.slice(1)] }}
  </p>

  <div class="expanded-info">
    🚗 Travel time: 
    <strong>
      {{ formatTravelTime(selectedDestination.calculatedTravelTime) }}
    </strong>
  </div>

  <div class="visit-choice">
    <label>Visit duration:</label>
    <select v-model="visitDuration">
      <option :value="selectedDestination.MinVisitMinutes">
        {{ selectedDestination.MinVisitMinutes }} min
      </option>
      <option :value="selectedDestination.MaxVisitMinutes">
        {{ selectedDestination.MaxVisitMinutes }} min
      </option>
    </select>
  </div>

  <div class="actions">
    <button class="primary-btn" @click="travelHere">
      Travel here
    </button>

    <button class="secondary-btn" @click="addToTrip">
      Choose multiple destinations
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
import { ref, onMounted, watch } from 'vue'
import api from '../services/api'

const { locale } = useI18n()
const router = useRouter()
const route = useRoute()

const selectedDestination = ref(null)

const props = defineProps({
  limit: { type: Number, default: null },
  titleKey: { type: String, default: 'top-destinations.title' },
  showOpeningHours: { type: Boolean, default: false },
  redirectOnSelect: { type: Boolean, default: false }
})

const destinations = ref([])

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
    selectedDestination.value = destination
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

const visitDuration = ref(null)

const formatTravelTime = (hours) => {
  if (!hours) return 'N/A'

  const h = Math.floor(hours)
  const m = Math.round((hours - h) * 60)

  return `${h}h ${m}m`
}

const travelHere = () => {
  console.log('Single destination trip:', selectedDestination.value, visitDuration.value)
  // later → send to backend
}

const addToTrip = () => {
  console.log('Add to multi-trip:', selectedDestination.value, visitDuration.value)
  // later → accumulate destinations
}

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

.expanded-view {
  margin-top: 40px;
  padding: 25px;
  border: 2px solid #18520C;
  border-radius: 10px;
  background: #f8f9fa;
}

.expanded-image {
  width: 100%;
  max-height: 300px;
  object-fit: cover;
  border-radius: 8px;
  margin: 15px 0;
}

.expanded-info {
  margin: 10px 0;
  font-size: 16px;
}

.visit-choice {
  margin: 15px 0;
}

.actions {
  display: flex;
  gap: 15px;
  margin-top: 20px;
}

.primary-btn {
  background: #18520C;
  color: white;
  padding: 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.secondary-btn {
  background: #ddd;
  padding: 10px 20px;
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
</style> -->