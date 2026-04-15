
<template>

  <Navbar />

    <div class="page">
      <div class="container">
        <h1 class="page-title">{{ $t('privacy.title') }}</h1>
        <p class="last-updated"><strong>{{ $t('privacy.updated') }}</strong></p>

        <p>{{ $t('privacy.intro-1') }}</p>
        <p>{{ $t('privacy.intro-2') }}</p>

        <h2>{{ $t('privacy.h-inter-def') }}</h2>
        <p>{{ $t('privacy.inter-text') }}</p>

        <h2>{{ $t('privacy.h-def') }}</h2>
        <p>{{ $t('privacy.def-intro') }}</p>
        <ul>
          <li v-html="$t('privacy.def-you')"></li>
          <li v-html="$t('privacy.def-company')"></li>
          <li v-html="$t('privacy.def-affiliate')"></li>
          <li v-html="$t('privacy.def-website')"></li>
          <li v-html="$t('privacy.def-service')"></li>
          <li v-html="$t('privacy.def-country')"></li>
          <li v-html="$t('privacy.def-sp')"></li>
          <li v-html="$t('privacy.def-pd')"></li>
          <li v-html="$t('privacy.def-cookies')"></li>
          <li v-html="$t('privacy.def-device')"></li>
        </ul>

        <h1>{{ $t('privacy.h-collecting') }}</h1>
        <h2>{{ $t('privacy.h-types') }}</h2>
        <h3>{{ $t('privacy.h-pd-title') }}</h3>
        <p>{{ $t('privacy.pd-intro') }}</p>
        <ul>
          <li>{{ $t('privacy.pd-list-1') }}</li>
          <li>{{ $t('privacy.pd-list-2') }}</li>
          <li>{{ $t('privacy.pd-list-3') }}</li>
          <li>{{ $t('privacy.pd-list-4') }}</li>
        </ul>

        <h3>{{ $t('privacy.h-usage') }}</h3>
        <p>{{ $t('privacy.usage-1') }}</p>

        <h2>{{ $t('privacy.h-tracking') }}</h2>
        <p>{{ $t('privacy.tracking-1') }}</p>

        <h2>{{ $t('privacy.h-use-data') }}</h2>
        <p>{{ $t('privacy.use-pd-intro') }}</p>

        <h2>{{ $t('privacy.h-retention') }}</h2>
        <p>{{ $t('privacy.retention-text') }}</p>

        <h2>{{ $t('privacy.h-transfer') }}</h2>
        <p>{{ $t('privacy.transfer-text') }}</p>

        <h2>{{ $t('privacy.h-disclosure') }}</h2>
        <p>{{ $t('privacy.disclosure-text') }}</p>

        <h2>{{ $t('privacy.h-security') }}</h2>
        <p>{{ $t('privacy.security-text') }}</p>

        <h2>{{ $t('privacy.h-changes') }}</h2>
        <p>{{ $t('privacy.changes-text') }}</p>

        <h2>{{ $t('privacy.h-contact') }}</h2>
        <p>{{ $t('privacy.contact-text') }}</p>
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