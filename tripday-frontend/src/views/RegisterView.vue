
<template>
  <div class="register-container">
    <div class="register-box">
      <h2>Create Account</h2>

      <form @submit.prevent="handleRegister">
        <input v-model="form.firstName" type="text" placeholder="First Name" required />
        <input v-model="form.lastName" type="text" placeholder="Last Name" required />
        <input v-model="form.email" type="email" placeholder="Email" required />
        <input v-model="form.phone" type="text" placeholder="Phone (optional)" />
        <input v-model="form.password" type="password" placeholder="Password" required />

        <button type="submit">Register</button>
      </form>

      <p class="login-link">
        Already have an account?
        <router-link to="/">Login</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import axios from 'axios'

const form = reactive({
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  password: ''
})

const handleRegister = async () => {
  try {
    await axios.post('http://127.0.0.1:8000/api/auth/register', form)
    alert('User registered successfully!')
  } catch (error) {
    alert('Registration failed')
  }
}
</script>

<style scoped>
.register-container {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f5f5f5;
}

.register-box {
  background: white;
  padding: 30px;
  width: 350px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.register-box h2 {
  text-align: center;
  margin-bottom: 20px;
}

.register-box input {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.register-box button {
  width: 100%;
  padding: 12px;
  background: #333;
  color: white;
  border: none;
  border-radius: 5px;
  transition: all 0.2s ease;
}

.register-box button:hover {
  background: #111;
}

.login-link {
  text-align: center;
  margin-top: 15px;
}
</style>