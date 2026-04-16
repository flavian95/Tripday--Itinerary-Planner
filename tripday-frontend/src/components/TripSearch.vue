<template>
  <div class="trip-search-bar">
    <input 
      type="text" 
      list="trip-locations" 
      v-model="currentSearch" 
      @change="updateUrl"
      :placeholder="$t('trips.choose-city')"
    />
    <datalist id="trip-locations">
      <option v-for="loc in locations" :key="loc.Id" :value="loc.Name" />
    </datalist>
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

onMounted(async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
});

const updateUrl = () => {
  router.push({ query: { ...route.query, location: currentSearch.value } });
};

watch(() => route.query.location, (newVal) => {
  currentSearch.value = newVal || '';
});
</script>

<style scoped>
.trip-search-bar {
  padding: 20px;
  display: flex;
  justify-content: center;
}
.trip-search-bar input {
  padding: 10px;
  width: 300px;
  border: 2px solid #18520C;
  border-radius: 5px;
}
</style>