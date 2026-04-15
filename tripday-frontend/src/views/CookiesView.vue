
<template>
    <Navbar />

    <div class="page">
      <div class="container">
        <h1 class="page-title">{{ $t('cookies.title') }}</h1>
        <p class="last-updated">{{ $t('cookies.updated') }}</p>

        <p>{{ $t('cookies.intro_1') }}</p>
        <p>{{ $t('cookies.intro_2') }}</p>
        <p>{{ $t('cookies.intro_3') }}</p>

        <h2>{{ $t('cookies.h_inter') }}</h2>
        <p>{{ $t('cookies.inter_text') }}</p>

        <h3>{{ $t('cookies.h_def') }}</h3>
        <p>{{ $t('cookies.def_intro') }}</p>
        <ul>
          <li>{{ $t('cookies.def_company') }}</li>
          <li>{{ $t('cookies.def_you') }}</li>
          <li>{{ $t('cookies.def_cookies') }}</li>
          <li>{{ $t('cookies.def_website') }}</li>
        </ul>

        <h2>{{ $t('cookies.h_use') }}</h2>
        <h3>{{ $t('cookies.h_type') }}</h3>
        <p>{{ $t('cookies.type_intro') }}</p>
        <ul>
          <li>{{ $t('cookies.cookie_nec') }}</li>
          <li>{{ $t('cookies.cookie_func') }}</li>
          <li>{{ $t('cookies.cookie_track') }}</li>
          <li>{{ $t('cookies.cookie_social') }}</li>
        </ul>

        <h2>{{ $t('cookies.h_choices') }}</h2>
        <p>{{ $t('cookies.choices_1') }}</p>
        <p>{{ $t('cookies.choices_2') }}</p>
        <p>{{ $t('cookies.choices_3') }}</p>
        <ul>
          <li>{{ $t('cookies.link_chrome') }}</li>
          <li>{{ $t('cookies.link_ie') }}</li>
          <li>{{ $t('cookies.link_firefox') }}</li>
          <li>{{ $t('cookies.link_safari') }}</li>
        </ul>
        <p>{{ $t('cookies.choices_4') }}</p>

        <h2>{{ $t('cookies.h_more') }}</h2>
        <p>{{ $t('cookies.more_text') }}</p>

        <h2>{{ $t('cookies.h_contact') }}</h2>
        <p>{{ $t('cookies.contact_text') }}</p>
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