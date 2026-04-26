
<template>
  <Navbar />
  <div class="overlay">
  <div class="trips-page">
    <div class="header-section">
      <h1>{{ $t('trips-history.travel-history') }}</h1>
      <p v-if="trips.length">{{ trips.length }} {{ $t('trips-history.trips-completed') }}</p>
    </div>
    
    <div class="trips-grid">
      <div v-if="trips.length === 0" class="empty-state">
        <p>{{ $t('trips-history.no-trips') }}</p>
      </div>

      <div v-else class="trip-card" v-for="trip in trips" :key="trip.Id">
        <div class="trip-header">
          <span class="date-badge">{{ formatDate(trip.CreatedAt) }}</span>
          <span class="status-dot"></span>
        </div>

        <div class="trip-route">
          <div class="route-point">
            <span class="icon">📍</span>
            <div class="point-info">
              <label>{{ $t('trips-history.from') }}</label>
              <p>{{ trip.start_location?.Name || 'Current Location' }}</p>
            </div>
          </div>
          
          <div class="route-line"></div>

          <div class="route-point">
            <span class="icon">🏁</span>
            <div class="point-info">
              <label>{{ $t('trips-history.to') }}</label>
              <p>{{ trip.destination?.Name_En || 'Destination' }}</p>
            </div>
          </div>
        </div>

        <div class="trip-stats">
          <div class="stat-item">
            <label>{{ $t('trips-history.visit-duration') }}</label>
            <p>{{ trip.TotalEstimatedMinutes }}m</p>
          </div>
          <div class="stat-item">
            <label>{{ $t('trips-history.travel-time') }}</label>
            <p>{{ trip.TotalTravelTime }}m</p>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
</template>

<script setup>
import Navbar from '../components/Nav-bar.vue'
import { ref, onMounted } from 'vue'
import api from '../services/api'

const trips = ref([])

const formatDate = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleString('en-GB', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    hour12: false
  });
};

onMounted(async () => {
  try {
    const res = await api.get('/my-trips', { withCredentials: true });
    trips.value = res.data;
  } catch (e) {
    console.error('Failed to fetch trips', e);
  }
});
</script>

<style scoped>
.trips-page {
  max-width: 1100px;
  margin: 40px auto;
  padding: 0 20px;
  font-family: 'Inter', system-ui, sans-serif;
  color: #2d3748;
}

.overlay{
  background-image: url(../assets/images/transalpina.jpg);
  background-repeat: no-repeat;
}

.header-section {
  margin-bottom: 30px;
  border-left: 5px solid #18520C;
  padding-left: 20px;
}

.header-section h1 {
  font-size: 2rem;
  margin: 0;
  color: #1a202c;
}

.trips-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 25px;
}

.trip-card {
  background: white;
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  border: 1px solid #edf2f7;
  transition: transform 0.2s ease;
}

.trip-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.trip-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.date-badge {
  background: #ebf8ff;
  color: #2b6cb0;
  font-size: 0.85rem;
  font-weight: 600;
  padding: 4px 12px;
  border-radius: 20px;
}

.status-dot {
  width: 10px;
  height: 10px;
  background: #48bb78;
  border-radius: 50%;
}

.trip-route {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-bottom: 25px;
}

.route-point {
  display: flex;
  align-items: center;
  gap: 12px;
}

.point-info label {
  display: block;
  font-size: 0.7rem;
  text-transform: uppercase;
  color: #a0aec0;
  letter-spacing: 0.05em;
}

.point-info p {
  margin: 0;
  font-weight: 600;
  font-size: 1rem;
}

.route-line {
  width: 2px;
  height: 20px;
  background: #e2e8f0;
  margin-left: 10px;
}

.trip-stats {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  padding-top: 20px;
  border-top: 1px solid #edf2f7;
  text-align: center;
}

.stat-item label {
  display: block;
  font-size: 0.65rem;
  color: #718096;
  margin-bottom: 4px;
}

.stat-item p {
  margin: 0;
  font-weight: 700;
  font-size: 0.9rem;
}

.text-danger { color: #e53e3e; }
.text-success { color: #38a169; }

@media (max-width: 480px) {
  .trips-grid {
    grid-template-columns: 1fr;
  }
}
</style>