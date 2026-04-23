
<template>
  <div>
    <p>hello </p>
  </div>
  <!-- <div class="my-trips">
  <h2>My Trips</h2>

  <div v-if="trips.length === 0">
    No trips yet.
  </div>

  <div v-for="trip in trips" :key="trip.Id" class="trip-card">
    
    <img 
      :src="`/../assets/images/${trip.destination.Image}`" 
      class="trip-image"
    />

    <div class="trip-info">
      <h3>{{ trip.destination.Name_En }}</h3>

      <p>
        📍 Start: 
        {{ trip.start_location?.Name || 'Unknown' }}
      </p>

      <p>
        🕒 Date: {{ trip.CreatedAt }}
      </p>

      <p>
        🚗 Travel: {{ formatMinutes(trip.TotalTravelTime) }}
      </p>

      <p>
        ⏱ Visit: {{ formatMinutes(trip.TotalEstimatedMinutes) }}
      </p>

    </div>
  </div>
</div> -->
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../services/api'

const trips = ref([])

onMounted(async () => {
  try {
    const res = await api.get('/my-trips', {
      withCredentials: true
    });

    console.log('RAW TRIPS:', res.data);
    trips.value = res.data;

    //trips.value = res.data;
    //console.log('TRIPS RESPONSE:', res.data);
  } catch (e) {
    console.error('Failed to fetch trips', e);
  }
});

// const formatMinutes = (minutes) => {
//   if (!minutes) return 'N/A';
//   const h = Math.floor(minutes / 60);
//   const m = minutes % 60;

//   if (h === 0) return `${m} min`;
//   if (m === 0) return `${h} h`;
//   return `${h} h ${m} min`;
// };
</script>

<style scoped>

.trip-card {
  display: flex;
  gap: 16px;
  padding: 16px;
  border-radius: 12px;
  background: #1e1e1e;
  margin-bottom: 12px;
}

.trip-image {
  width: 120px;
  height: 80px;
  object-fit: cover;
  border-radius: 8px;
}

.trip-info h3 {
  margin: 0;
}
</style>