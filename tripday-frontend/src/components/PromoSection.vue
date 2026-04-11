
<template>
  <section class="promo-section">
    <div class="promo-container">
      <div class="promo-row">
        
        <div class="promo-image-wrapper">
          <div class="overlay"></div>
          <img 
            src="../assets/images/promoSection.jpg" 
            alt="Promo Image" 
            class="promo-img"
          >
        </div>

        <div class="promo-text-wrapper">
          <h2 class="promo-title">
            {{ $t('promo.promoTitle') }}
          </h2>
          <p class="promo-desc">
            {{ $t('promo.promoDesc') }}
          </p>
        </div>

      </div>
    </div>
  </section>
</template>

<script setup>
// No complex JS needed here! 
// $t is globally available in the template because of your i18n setup.
</script>

<style scoped>
.promo-section {
  padding: 60px 0;
  background-color: #fff;
}

.promo-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

/* Flexbox replaces Bootstrap's 'row' and 'align-items-center' */
.promo-row {
  display: flex;
  align-items: center;
  gap: 40px;
}

/* 1. Make the wrapper RELATIVE so the absolute overlay stays inside it */
.promo-image-wrapper {
  flex: 1;
  position: relative; 
}

.promo-text-wrapper {
  flex: 1;
}

/* 2. Position the overlay absolutely to cover the wrapper */
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.1);
  border-radius: 8px; /* Match the image border-radius so it doesn't spill over the corners */
  pointer-events: none; /* Allows clicks to pass through to the image if needed */
}

.promo-img {
  width: 100%;
  height: auto;
  border-radius: 8px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  display: block;
}

.promo-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 20px;
  color: #2c3e50;
}

.promo-desc {
  font-size: 1.1rem;
  line-height: 1.7;
  color: #777;
}

/* Mobile Responsiveness: Stack them on smaller screens */
@media (max-width: 768px) {
  .promo-row {
    flex-direction: column;
    text-align: center;
  }

  .promo-title {
    font-size: 2rem;
  }
}
</style>