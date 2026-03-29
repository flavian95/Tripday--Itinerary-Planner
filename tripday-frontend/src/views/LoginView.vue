
<template>
  <div class="login-container">
    <div class="login-box">
      <h2>Login</h2>

      <form @submit.prevent="handleLogin">
        <input v-model="form.email" type="email" placeholder="Email" required />
        <input v-model="form.password" type="password" placeholder="Password" required />

        <button type="submit">Login</button>
      </form>

      <p class="register-link">
        Don't have an account?
        <router-link to="/register">Register</router-link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api'

const router = useRouter()

const form = reactive({
  email: '',
  password: ''
})

const handleLogin = async () => {
  try {
    const res = await api.post('/login', form)

    // 🔥 STORE TOKEN HERE
    localStorage.setItem('token', res.data.token)

    // optional: store user
    localStorage.setItem('user', JSON.stringify(res.data.user))

    alert('Login successful')
    router.push('/')
  } catch (err) {
    alert(err.response?.data?.message || 'Login failed')
  }
}
</script>

<style scoped>
.login-container {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #f5f5f5;
}

.login-box {
  background: white;
  padding: 30px;
  width: 350px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.login-box h2 {
  text-align: center;
  margin-bottom: 20px;
}

.login-box input {
  width: 100%;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ddd;
  border-radius: 5px;
}

.login-box button {
  width: 100%;
  padding: 12px;
  background: #333;
  color: white;
  border: none;
  border-radius: 5px;
  transition: all 0.2s ease;
}

.login-box button:hover {
  background: #111;
}

.register-link {
  text-align: center;
  margin-top: 15px;
}
</style>