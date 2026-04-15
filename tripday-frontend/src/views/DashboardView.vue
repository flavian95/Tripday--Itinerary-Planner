<template>
  <Navbar />

  <div class="dashboard">
    <div class="box">
      <h2 class="my-text">{{ $t('dashboard.myProfile') }}</h2>

      <form @submit.prevent="updateProfile">
        <input v-model="profileForm.firstName" :placeholder="$t('dashboard.first-name')" />
        <input v-model="profileForm.lastName" :placeholder="$t('dashboard.last-name')" />
        <input v-model="profileForm.email" :placeholder="$t('dashboard.email')" />
        <input v-model="profileForm.phone" :placeholder="$t('dashboard.phone')" />

        <input 
          :type="showPassword ? 'text' : 'password'" 
          v-model="profileForm.currentPassword" 
          :placeholder="$t('dashboard.confirm-pass')"
        />

        <button type="button" @click="togglePassword">
          {{ showPassword ? $t('dashboard.hide-pass') : $t('dashboard.show-pass') }}
        </button>

        <button type="submit">{{ $t('dashboard.update-profile') }}</button>
      </form>

      <hr />

      <h3 class="my-text">{{ $t('dashboard.changePassword') }}</h3>

      <form @submit.prevent="changePassword">
        <input 
          :type="showPassword ? 'text' : 'password'" 
          v-model="passwordForm.currentPassword" 
          :placeholder="$t('dashboard.current-pass')"
        />

        <input 
          :type="showPassword ? 'text' : 'password'" 
          v-model="passwordForm.newPassword" 
          :placeholder="$t('dashboard.new-pass')"
        />

        <button type="button" @click="togglePassword">
          {{ showPassword ? $t('dashboard.hide-pass') : $t('dashboard.show-pass') }}
        </button>

        <button type="submit">{{ $t('dashboard.changePassword') }}</button>
      </form>

      <div class="preferences-section">
        <h3 class="my-text">{{ $t('dashboard.travelPrefs') }}</h3>
        
        <form @submit.prevent="updatePreferences" class="preferences-form">
          
          <div class="form-group">
            <label>{{ $t('dashboard.prefCategory') }}</label>
            <select v-model="preferencesForm.categoryId" required>
              <option value="" disabled>{{ $t('dashboard.select-cat') }}</option>
              <option v-for="cat in categories" :key="cat.Id" :value="cat.Id">
                {{ $t(`categories.${cat.Name}`) }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>{{ $t('dashboard.prefLocation') }}</label>
            <select v-model="preferencesForm.locationId">
              <option value="" disabled>{{ $t('dashboard.select-loc') }}</option>
              <option v-for="loc in locations" :key="loc.Id" :value="loc.Id">
                {{ loc.Name }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label> {{ $t('dashboard.catImportance') }}: <strong>{{ preferencesForm.weight }}</strong></label>
            <input 
              type="range" 
              v-model="preferencesForm.weight" 
              min="1" 
              max="10" 
              step="1" 
              class="slider"
            >
            <div class="slider-labels">
              <span>{{ $t('dashboard.not-important') }}</span>
              <span>{{ $t('dashboard.important') }}</span>
            </div>
          </div>

          <button type="submit" class="save-btn">{{ $t('dashboard.savePreferences') }}</button>
        </form>
      </div>

    </div>
  </div>
</template>


<script setup>
import Navbar from '../components/Nav-bar.vue'

import { reactive, ref, onMounted } from 'vue'
import api from '../services/api'

const storedUser = localStorage.getItem('user')
const user = storedUser ? JSON.parse(storedUser) : {}

const showPassword = ref(false)

// 1. Profile Data
const profileForm = reactive({
  firstName: user.FirstName || '',
  lastName: user.LastName || '',
  email: user.Email || '',
  phone: user.Phone || '',
  currentPassword: ''
})

// 2. Password Data
const passwordForm = reactive({
  currentPassword: '',
  newPassword: ''
})

// 3. Preferences Data
const categories = ref([])
const locations = ref([])
const preferencesForm = ref({
  categoryId: '',
  locationId: '',
  weight: 5
})

const togglePassword = () => {
  showPassword.value = !showPassword.value
}

const updateProfile = async () => {
  try {
    const res = await api.post('/update-profile', profileForm)
    localStorage.setItem('user', JSON.stringify(res.data.user))
    alert('Profile updated')
  } catch (err) {
    alert(err.response?.data?.message || 'Error updating profile')
  }
}

const changePassword = async () => {
  try {
    await api.post('/change-password', passwordForm)
    alert('Password changed')
  } catch (err) {
    alert(err.response?.data?.message || 'Error changing password')
  }
}

const fetchPreferencesData = async () => {
  try {
    const token = localStorage.getItem('token')
    const response = await api.get('/preferences', {
      headers: { Authorization: `Bearer ${token}` }
    })
    
    categories.value = response.data.categories
    locations.value = response.data.locations

    if (response.data.preference) {
      preferencesForm.value.categoryId = response.data.preference.PreferredCategoryId
      preferencesForm.value.locationId = response.data.preference.PreferredLocationId || ''
    }
    
    if (response.data.uiWeight) {
      preferencesForm.value.weight = response.data.uiWeight
    }

  } catch (error) {
    console.error('Failed to load preferences data:', error.response?.data || error.message)
  }
}

const updatePreferences = async () => {
  try {
    const token = localStorage.getItem('token')
    await api.post('/preferences', preferencesForm.value, {
      headers: { Authorization: `Bearer ${token}` }
    })
    alert('Preferences saved successfully!')
  } catch (error) {
    console.error('Failed to update preferences:', error.response?.data || error.message)
    alert('Error saving preferences.')
  }
}

onMounted(() => {
  fetchPreferencesData()
})
</script>

<style scoped>
.dashboard {
  display: flex;
  justify-content: center;
  padding: 50px 0 50px 0;
  background-image: url(../assets/images/transalpina.jpg);
  background-repeat: no-repeat;
}

.box {
  width: 400px;
  background: rgba(255,255,255,0.8);
  padding: 25px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.my-text {
  margin: 30px 0 20px 0;
  color: #2c3e50;
}

button {
  margin: 5px 0 5px 0;
  padding: 10px;
  width: 100%;
  background: #18520C;
  color: white;
  border: none;
  border-radius: 4px;
  transition: all 0.2s ease;
  cursor: pointer;
}

button:hover {
  background: #042708;
}

hr {
  margin: 30px 0;
  border: 0;
  border-top: 1px solid #eee;
}

.preferences-section {
  margin-top: 50px;
}

.form-group {
  margin-bottom: 20px;
  display: flex;
  flex-direction: column;
}

.form-group label {
  font-weight: bold;
  margin-bottom: 8px;
  color: #333;
}

select {
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
}

.slider {
  -webkit-appearance: none;
  width: 100%;
  height: 8px;
  border-radius: 5px;  
  background: #ddd;
  outline: none;
  margin-top: 10px;
}

.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 20px;
  height: 20px;
  border-radius: 50%; 
  background: #18520C;
  cursor: pointer;
}

.slider-labels {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  color: #777;
  margin-top: 5px;
}
</style>