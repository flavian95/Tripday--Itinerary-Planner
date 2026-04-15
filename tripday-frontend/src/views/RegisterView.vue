
<template>
  <div class="register-container">
    <div class="register-box">
      <h2>{{ $t('register.create-account') }}</h2>

      <form @submit.prevent="handleRegister">
        <input v-model="form.firstName" type="text" :placeholder="$t('register.first-name')" required />
        <input v-model="form.lastName" type="text" :placeholder="$t('register.last-name')" required />
        <input v-model="form.email" type="email" :placeholder="$t('register.email')" required />
        <input v-model="form.phone" type="text" :placeholder="$t('register.phone')" />
        <input v-model="form.password" type="password" :placeholder="$t('register.pass')" required />

        <button type="submit">{{ $t('register.register') }}</button>
      </form>

      <p class="link">
        {{ $t('register.already-have-account') }}
        <router-link class="router-link" to="/login">{{ $t('register.login') }}</router-link>
      </p>

      <p class="link">
        {{ $t('register.return') }}
        <router-link class="router-link" to="/">{{ $t('register.home') }}</router-link>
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
  firstName: '',
  lastName: '',
  email: '',
  phone: '',
  password: ''
})

const handleRegister = async () => {
  try {
    const res = await api.post('/register', form)

    // 🔥 STORE TOKEN
    localStorage.setItem('token', res.data.token)
    localStorage.setItem('user', JSON.stringify(res.data.user))

    alert('Registered!')
    router.push('/')
  } catch (err) {
    alert(err.response?.data?.message || 'Error')
  }
}
</script>

<style scoped>
.register-container {
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  background-image: url(../assets/images/transalpina.jpg);
  background-repeat: no-repeat;
}

.register-box {
  background: rgba(255,255,255,0.8);
  padding: 30px;
  width: 350px;
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.2);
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
  background: #18520C;
  color: white;
  border: none;
  border-radius: 5px;
  transition: all 0.2s ease;
}

.register-box button:hover {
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