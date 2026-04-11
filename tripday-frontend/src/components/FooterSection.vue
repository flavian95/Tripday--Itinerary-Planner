<template>
  <footer class="footer">
    <div class="footer-container">
      <h4 class="footer-title">{{ $t('footer.brand') }}</h4>
      
      <hr class="divider">

      <!-- <div class="footer-links">
        <router-link to="/trip">{{ $t('footer.trip') }}</router-link>
        <router-link to="/terms">{{ $t('footer.terms') }}</router-link>
        <router-link to="/privacy">{{ $t('footer.privacy') }}</router-link>
        <router-link to="/cookies">{{ $t('footer.cookies') }}</router-link>
      </div> -->

      <div class="footer-links">
        <router-link 
          v-for="link in filteredLinks" 
          :key="link.path" 
          :to="link.path"
        >
          {{ $t(link.label) }}
        </router-link>
      </div>

      <div class="footer-copyright">
        &copy; {{ new Date().getFullYear() }} TripDay. {{ $t('footer.rights') }}
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const allLinks = [
  { path: '/', label: 'footer.home' },
  { path: '/trip', label: 'footer.trip' },
  { path: '/terms', label: 'footer.terms' },
  { path: '/privacy', label: 'footer.privacy' },
  { path: '/cookies', label: 'footer.cookies' }
]

const filteredLinks = computed(() => {
  return allLinks.filter(link => link.path !== route.path)
})
</script>

<style scoped>
.footer {
  width: 100%;
  margin-top: 60px;
  padding-top: 40px; 
  padding-bottom: 40px;
  background-color: white;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.footer-title {
  font-size: 1.25rem;
  font-weight: 400;
  margin-bottom: 20px;
  color: #333;
}

.divider {
  border: 0;
  border-top: 1px solid #eee;
  margin-bottom: 25px;
}

.footer-links {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-bottom: 20px;
}

.footer-links a {
  color: #212529;
  text-decoration: underline;
  font-size: 0.95rem;
  transition: opacity 0.2s;
}

.footer-links a:hover {
  opacity: 0.7;
}

.footer-copyright {
  font-size: 0.85rem;
  color: #888;
  margin-top: 10px;
}

@media (max-width: 576px) {
  .footer-links {
    flex-direction: column;
    gap: 10px;
  }
}
</style>