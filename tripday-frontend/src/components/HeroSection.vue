<template>
  <div class="hero">
    <div class="overlay">
      <div class="hero-container">
        <h1 class="header">{{ $t('hero.explore') }}</h1>

        <div class="search-box">
          <input 
            class="hero-input" 
            list="location-list" 
            v-model="selectedLocation" 
            :placeholder="$t('hero.cityPlaceholder')" 
          />
          <datalist id="location-list">
            <option v-for="loc in locations" :key="loc.Id" :value="loc.Name" />
          </datalist>
          
          <button class="btn-hero" @click="handleSearch">{{ $t('hero.search') }}</button>
        </div>
      </div>
    </div>
  </div>
</template>


<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import api from '../services/api';

const router = useRouter();
const locations = ref([]);
const selectedLocation = ref('');

onMounted(async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
});

const handleSearch = () => {
  if (selectedLocation.value) {
    router.push({ name: 'Trips', query: { location: selectedLocation.value } });
  }
};
</script>

<style>

.hero {
  height: 500px;
  background-image: url('@/assets/images/hero.jpg');
  background-size: cover;
  background-position: center;
  position: relative;
}

.overlay {
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: rgba(0, 0, 0, 0.5);
  color: white;
}

.hero-container {
  max-width: 1200px;
  margin: 0 auto;
  width: 100%;
  padding: 0 20px;
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.header{
  font-size: 42px;
  margin-bottom: 20px;
}

.search-box {
  display: flex;
  gap: 5px;
}

.hero-input {
  padding: 12px;
  width: 300px;
  border: none;
  border-radius: 2px;
}

.btn-hero {
  padding: 12px 20px;
  background: #18520C;
  color: white;
  border: none;
  border-radius: 0 2px 2px 0;
  transition: background 0.3s ease;
}

.btn-hero:hover{
   background: #042708;
}

@media (max-width: 768px) {
  .header{
    font-size: 28px;
    text-align: center;
  }

  .search-box {
    flex-direction: column;
  }

  .hero-input {
    width: 100%;
    margin-bottom: 5px;
  }
}
</style>