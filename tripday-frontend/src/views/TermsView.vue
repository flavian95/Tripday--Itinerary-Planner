
<template>
  <Navbar />
  
  <div class="page">
    <div class="container">
      <h1 class="page-title">{{ $t('terms.title') }}</h1>
      <p class="last-updated">{{ $t('terms.updated') }}</p>

      <p>{{ $t('terms.read') }}</p>
      
      <h2>{{ $t('terms.interpretation-definitions') }}</h2>
      <h3>{{ $t('terms.interpretation') }}</h3>
      <p>{{ $t('terms.interpretation-text') }}</p>
      
      <h3>{{ $t('terms.definitions') }}</h3>
      <ul>
        <li>{{ $t('terms.affiliate') }}</li>
        <li>{{ $t('terms.company') }}</li>
        <li>{{ $t('terms.country') }}</li>
        <li>{{ $t('terms.device') }}</li>
        <li>{{ $t('terms.service') }}</li>
        <li>{{ $t('terms.website') }}</li>
        <li>{{ $t('terms.you') }}</li>
      </ul>

      <h2>{{ $t('terms.acknowledgement') }}</h2>
      <p>{{ $t('terms.acknowledgement-text') }}</p>

      <h2>{{ $t('terms.planning') }}</h2>
      <p>{{ $t('terms.planning-text') }}</p>

      <h2>{{ $t('terms.info') }}</h2>
      <p>{{ $t('terms.info-text') }}</p>

      <h2>{{ $t('terms.availability') }}</h2>
      <p>{{ $t('terms.availability-text') }}</p>

      <h2>{{ $t('terms.ip') }}</h2>
      <p>{{ $t('terms.ip-text') }}</p>

      <h2>{{ $t('terms.links') }}</h2>
      <p>{{ $t('terms.links-text') }}</p>

      <h2>{{ $t('terms.limitation') }}</h2>
      <p>{{ $t('terms.limitation-text') }}</p>

      <h2>{{ $t('terms.as-is') }}</h2>
      <p>{{ $t('terms.as-is-text') }}</p>

      <h2>{{ $t('terms.governing') }}</h2>
      <p>{{ $t('terms.governing-text') }}</p>

      <h2>{{ $t('terms.disputes') }}</h2>
      <p>{{ $t('terms.disputes-text') }}</p>

      <h2>{{ $t('terms.severability') }}</h2>
      <p>{{ $t('terms.severability-text') }}</p>

      <h2>{{ $t('terms.waiver') }}</h2>
      <p>{{ $t('terms.waiver-text') }}</p>

      <h2>{{ $t('terms.changes') }}</h2>
      <p>{{ $t('terms.changes-text') }}</p>

      <h2>{{ $t('terms.contact') }}</h2>
      <p>{{ $t('terms.contact-text') }}</p>
    </div>
  </div>

  <FooterSection />
</template>

<script setup>
import Navbar from '../components/Nav-bar.vue'
import FooterSection from '../components/FooterSection.vue'
</script>

<style scoped>

.page {
  background-color: #f8f9fa;
  min-height: 100vh;
  padding: 60px 20px;
}

.container {
  max-width: 900px;
  margin: 0 auto;
  background-color: #ffffff;
  padding: 50px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.page-title {
  text-align: center;
  margin-bottom: 25px;
  color: #2c3e50;
  font-size: 2.5rem;
}

.last-updated {
  text-align: center;
  color: #6c757d;
  margin-bottom: 40px;
}

h2 {
  margin-top: 40px;
  margin-bottom: 15px;
  color: #2c3e50;
  font-size: 1.75rem;
  border-bottom: 1px solid #eee;
  padding-bottom: 10px;
}

h3 {
  margin-top: 25px;
  margin-bottom: 10px;
  color: #34495e;
  font-size: 1.25rem;
}

p, li {
  line-height: 1.7;
  color: #555;
  margin-bottom: 15px;
}

ul {
  margin-bottom: 20px;
  padding-left: 20px;
}

@media (max-width: 768px) {
  .page {
    padding: 30px 15px;
  }
  
  .container {
    padding: 30px 20px;
  }

  .page-title {
    font-size: 2rem;
  }

  h3{
     font-size: 1.6rem;
  }

  h2{
     font-size: 1.5rem;
  }

  p, li{
     font-size: 1rem;
  }
}
</style>