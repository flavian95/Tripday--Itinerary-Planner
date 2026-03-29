
<template>
  <div class="dashboard">
    <div class="box">
      <h2>My Profile</h2>

      <form @submit.prevent="updateProfile">
        <input v-model="form.firstName" placeholder="First Name" />
        <input v-model="form.lastName" placeholder="Last Name" />
        <input v-model="form.email" placeholder="Email" />
        <input v-model="form.phone" placeholder="Phone" />

        <input 
          :type="showPassword ? 'text' : 'password'" 
          v-model="form.currentPassword" 
          placeholder="Confirm Password"
        />

        <button type="button" @click="togglePassword">
          {{ showPassword ? 'Hide' : 'Show' }}
        </button>

        <button type="submit">Update Profile</button>
      </form>

      <hr />

      <h3>Change Password</h3>

      <form @submit.prevent="changePassword">
        <input 
          :type="showPassword ? 'text' : 'password'" 
          v-model="passwordForm.currentPassword" 
          placeholder="Current Password"
        />

        <input 
          :type="showPassword ? 'text' : 'password'" 
          v-model="passwordForm.newPassword" 
          placeholder="New Password"
        />

        <button type="button" @click="togglePassword">
          {{ showPassword ? 'Hide' : 'Show' }}
        </button>

        <button type="submit">Change Password</button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import api from '../services/api'

const user = JSON.parse(localStorage.getItem('user'))

const showPassword = ref(false)

const form = reactive({
  firstName: user.FirstName,
  lastName: user.LastName,
  email: user.Email,
  phone: user.Phone,
  currentPassword: ''
})

const passwordForm = reactive({
  currentPassword: '',
  newPassword: ''
})

const togglePassword = () => {
  showPassword.value = !showPassword.value
}

const updateProfile = async () => {
  try {
    const res = await api.post('/update-profile', form)

    localStorage.setItem('user', JSON.stringify(res.data.user))
    alert('Profile updated')
  } catch (err) {
    alert(err.response?.data?.message || 'Error')
  }
}

const changePassword = async () => {
  try {
    await api.post('/change-password', passwordForm)

    alert('Password changed')
  } catch (err) {
    alert(err.response?.data?.message || 'Error')
  }
}
</script>

<style scoped>
.dashboard {
  display: flex;
  justify-content: center;
  margin-top: 50px;
}

.box {
  width: 400px;
  background: white;
  padding: 25px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

input {
  width: 100%;
  padding: 10px;
  margin-bottom: 10px;
}

button {
  margin-top: 5px;
  padding: 10px;
  width: 100%;
  background: #333;
  color: white;
  border: none;
}

button:hover {
  background: #111;
}
</style>