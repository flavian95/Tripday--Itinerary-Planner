
<template>
  <nav class="navbar">
    <div class="navbar-content">
      <router-link to="/" class="logo">
        <img src="../assets/images/logo.png" alt="Tripday Logo" class="logo-img">
      </router-link>

      <div class="links">
        <div class="dropdown">
          <button class="dropbtn">{{ selectedLanguage }}</button>
          <div class="dropdown-content">
            <a @click="setLanguage('English')">English</a>
            <a @click="setLanguage('Română')">Română</a>
          </div>
        </div>

        <a href="#">{{ $t('navbar.myTrips') }}</a>
        
        <template v-if="!isAuthenticated">
          <router-link to="/login">{{ $t('navbar.login') }}</router-link>
          <router-link to="/register">{{ $t('navbar.register') }}</router-link>
        </template>

        <template v-else>
          <router-link to="/dashboard">{{ $t('navbar.profile') }}</router-link>
          <a href="#" @click.prevent="handleLogout">{{ $t('navbar.logout') }}</a>
        </template>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'
import { useI18n } from 'vue-i18n'

const router = useRouter()
const selectedLanguage = ref('English')
const { locale } = useI18n()
const isAuthenticated = ref(false)

const setLanguage = (lang) => {
  if (lang === 'English') {
    locale.value = 'en'
    selectedLanguage.value = 'English'
  } else {
    locale.value = 'ro'
    selectedLanguage.value = 'Română'
  }
  localStorage.setItem('lang', locale.value)
}

const handleLogout = async () => {
  try {
    const token = localStorage.getItem('token')
    if (token) {
      await api.post('/logout', {}, {
        headers: { Authorization: `Bearer ${token}` }
      })
    }
  } catch (error) {
    console.error('Backend logout failed:', error)
  } finally {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    isAuthenticated.value = false
    alert('Logged out!')
    router.push('/')
  }
}

onMounted(() => {
  const savedLang = localStorage.getItem('lang')
  if (savedLang === 'ro') {
    selectedLanguage.value = 'Română'
    locale.value = 'ro'
  } else {
    selectedLanguage.value = 'English'
    locale.value = 'en'
  }

  if (localStorage.getItem('token')) {
    isAuthenticated.value = true
  }
})
</script>

<style scoped>
.navbar {
  width: 100%;
  background: white;
  border-bottom: 1px solid #eee;
  position: sticky;
  top: 0;
  z-index: 1000;
}

.navbar-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 15px 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-img {
  max-width: 100px;
}

.links {
  display: flex;
  align-items: center;
}

.links a {
  margin-left: 20px;
  text-decoration: none;
  color: #555;
  cursor: pointer;
  font-weight: 500;
}

.links a:hover {
  color: #000;
}

.dropdown {
  position: relative;
  margin-left: 20px;
}

.dropbtn {
  background: none;
  border: none;
  cursor: pointer;
  color: #555;
  font-size: 14px;
  font-weight: 500;
}

.dropdown-content {
  display: none;
  position: absolute;
  background: white;
  min-width: 120px;
  border: 1px solid #ddd;
  box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
  z-index: 1;
}

.dropdown-content a {
  display: block;
  padding: 10px;
  color: #333;
  margin-left: 0; /* Reset margin for dropdown items */
}

.dropdown-content a:hover {
  background: #f5f5f5;
}

.dropdown:hover .dropdown-content {
  display: block;
}

@media (max-width: 768px) {
  /* Reduce vertical padding from 15px to 8px */
  .navbar-content {
    flex-direction: column;
    gap: 8px; 
    padding: 8px 15px; 
  }

  /* Slightly shrink logo to save more vertical space */
  .logo-img {
    max-width: 80px;
  }

  /* Keep links horizontal even on mobile to save height */
  /* Or if you want them stacked, keep flex-direction: column but reduce gap */
  .links {
    flex-direction: row; 
    gap: 15px;
    justify-content: center;
    width: 100%;
  }

  /* Tighten spacing between individual links */
  .links a, .dropdown {
    margin-left: 0;
    font-size: 13px;
  }

/* @media (max-width: 768px) {
  .navbar-content {
    flex-direction: column;
    gap: 15px;
    padding: 8px 15px;
  }

  .logo-img {
    max-width: 80px;
  }

  .links {
    flex-direction: column;
    gap: 10px;
  }

  .links a, .dropdown {
    margin-left: 0;
  }

} */
}
</style>