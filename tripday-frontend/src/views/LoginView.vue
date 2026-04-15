
<template>
  <div class="login-container">
    <div class="login-box">
      <h2>{{ $t('login.login') }}</h2>

      <form @submit.prevent="handleLogin">
        <input v-model="form.email" type="email" :placeholder="$t('login.email')" required />
        <input v-model="form.password" type="password" :placeholder="$t('login.pass')" required />

        <button type="submit">{{ $t('login.login') }}</button>
      </form>

      <p class="link">
        {{ $t('login.no-account') }}
        <router-link class="router-link" to="/register">{{ $t('login.register') }}</router-link>
      </p>
      <p class="link">
        {{ $t('login.return') }}
        <router-link class="router-link" to="/">{{ $t('login.home') }}</router-link>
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
  background-image: url(../assets/images/transalpina.jpg);
  background-repeat: no-repeat;
}

.login-box {
  background: rgba(255,255,255,0.8);
  padding: 30px;
  width: 350px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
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
  background: #18520C;
  color: white;
  border: none;
  border-radius: 5px;
  transition: all 0.2s ease;
}

.login-box button:hover {
  background: #042708;
}

.link {
  text-align: center;
  margin-top: 15px;
}

.router-link{
   text-decoration: underline;
}
</style>