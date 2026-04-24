
<template>
  <div class="trip-search-bar">
    <div class="search-group">
      <input 
        type="text" 
        list="trip-locations" 
        v-model="currentSearch" 
        :placeholder="$t('trips.choose-city')"
      />
      <datalist id="trip-locations">
        <option v-for="loc in locations" :key="loc.Id" :value="loc.Name" />
      </datalist>
    </div>

    <div class="search-group slider-group">
      <label>{{ $t('trips.max-travel-time') }}: <strong>{{ maxHours }}h</strong></label>
      <input 
        type="range" 
        min="1" 
        max="6" 
        v-model="maxHours" 
      />
    </div>

    <div class="search-group search">
     <label>{{ $t('trips.dest-type') }}</label>
     <select v-model="environment">
       <option value="both">Indoor & Outdoor</option>
       <option value="indoor">Indoor only</option>
       <option value="outdoor">Outdoor only</option>
     </select>
    </div>

    <button class="search-btn" @click="applyFilters">
      🔍 {{ $t('trips.search') }}
    </button>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import api from '../services/api';

const route = useRoute();
const router = useRouter();

const locations = ref([]);
const currentSearch = ref(route.query.location || '');
const maxHours = ref(Number(route.query.hours) || 2); 

const environment = ref(route.query.env || 'both');

onMounted(async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
  
  // Optional: If you pass the user's PreferredLocationId from the backend, 
  // you could set currentSearch.value to that location's Name here if the URL is empty!
});

// Only update the URL when the button is clicked
const applyFilters = () => {
  if (!currentSearch.value) return; // Prevent searching without a city
  
  router.push({ 
    query: { 
      ...route.query, 
      location: currentSearch.value,
      hours: maxHours.value,
      env: environment.value
    } 
  });
};

watch(() => route.query.location, (newVal) => {
  if (newVal) currentSearch.value = newVal;
});
watch(() => route.query.hours, (newVal) => {
  if (newVal) maxHours.value = Number(newVal);
});
watch(() => route.query.env, (newVal) => {
  environment.value = newVal || '';
});
</script>

<style scoped>
.trip-search-bar {
  padding: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 30px;
  background: #f8f9fa;
  border-radius: 8px;
  margin-bottom: 30px;
}
.search-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.trip-search-bar input[type="text"] {
  padding: 10px;
  max-width: 300px;
  border: 2px solid #18520C;
  border-radius: 5px;
}

.slider-group label {
  font-size: 14px;
  color: #2c3e50;
}

.slider-group{
  max-width: 300px;
}

.search-btn {
  padding: 10px 24px;
  background-color: #18520C;
  color: white;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
  height: fit-content;
  align-self: flex-end;
  transition: background-color 0.2s;
}
.search-btn:hover {
  background-color: #113a08;
}

.trip-search-bar select {
  padding: 10px;
  border: 2px solid #18520C;
  border-radius: 5px;
}


@media (max-width: 800px){

.trip-search-bar{
  display: block;
  gap: 50px !important;
  }

.search {
  max-width: 300px;
}

.search-group {
  margin: 10px 0;
}

}
</style>