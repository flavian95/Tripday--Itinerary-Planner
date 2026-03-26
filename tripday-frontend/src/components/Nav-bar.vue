
<template>
  <nav class="navbar">
    <div class="logo">
      <img src="../assets/images/logo.png" alt="Tripday Logo" class="logo-img">
    </div>

    <div class="links">

      <div class="dropdown">
        <button class="dropbtn">{{ selectedLanguage }}</button>
        <div class="dropdown-content">
          <a @click="setLanguage('English')">English</a>
          <a @click="setLanguage('Română')">Română</a>
        </div>
      </div>

      <div class="dropdown">
        <button class="dropbtn">{{ selectedCurrency }}</button>
        <div class="dropdown-content">
          <a @click="setCurrency('RON (lei)')">RON (lei)</a>
          <a @click="setCurrency('EUR (€)')">EUR (€)</a>
          <a @click="setCurrency('USD ($)')">USD ($)</a>
          <a @click="setCurrency('GBP (£)')">GBP (£)</a>
          <a @click="setCurrency('CHF (Fr)')">CHF (Fr)</a>
        </div>
      </div>

      <a href="#">My Trips</a>
      <a href="#">Login</a>
      <router-link to="/register">Register</router-link>
    </div>
  </nav>
</template>

<script setup>
import { ref } from 'vue'

const selectedLanguage = ref('English')
const selectedCurrency = ref('RON (lei)')

const setLanguage = (lang) => {
  selectedLanguage.value = lang
}

const setCurrency = (currency) => {
  selectedCurrency.value = currency
}
</script>

<style>
.navbar {
  display: flex;
  justify-content: space-between;
  padding: 15px 40px;
  background: white;
  border-bottom: 1px solid #eee;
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
}

.dropdown-content a:hover {
  background: #f5f5f5;
}

.dropdown:hover .dropdown-content {
  display: block;
}

@media (max-width: 768px) {
  .navbar {
    flex-direction: column;
    align-items: center;
  }

  .links {
    flex-direction: column;
    gap: 10px;
  }
}
</style>