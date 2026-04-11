<template>
  <section class="promo-section">
    <div class="promo-container">
      <div class="promo-row">
        
        <div class="promo-image-wrapper">
          <div class="image-item">
            <div class="overlay"></div>
            <img src="../assets/images/bucharest.jpeg" alt="Bucharest" class="promo-img">
          </div>

          <div class="image-item">
            <div class="overlay"></div>
            <img src="../assets/images/transalpina.jpg" alt="Transalpina" class="promo-img">
          </div>

          <div class="image-item promo-item-bottom">
            <div class="overlay"></div>
            <img src="../assets/images/cluj.jpg" alt="Cluj" class="promo-img">
          </div>
        </div>

        <div class="promo-text-wrapper">
          <h2 class="promo-title">{{ $t('promo.promoTitle') }}</h2>
          <p class="promo-desc">{{ $t('promo.promoDesc') }}</p>
        </div>

      </div>
    </div>
  </section>
</template>

<style scoped>
.promo-section {
  padding: 80px 0;
  background-color: #fff;
}

.promo-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.promo-row {
  display: grid;
  grid-template-columns: 2fr 1fr;
  align-items: center;
  gap: 50px;
}

/* --- Image Grid Logic --- */
.promo-image-wrapper {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
}

.image-item {
  position: relative; /* Anchor for the overlay */
  overflow: hidden;   /* Keeps overlay from bleeding out */
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.promo-item-bottom {
  grid-column: span 2;
}

/* --- The Overlay --- */
.overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.1); /* Adjust 0.4 for more/less gray */
  z-index: 1;
  pointer-events: none;
}

.promo-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  aspect-ratio: 4 / 3;
}

.promo-item-bottom .promo-img {
  aspect-ratio: 21 / 9;
}

/* --- Text Styles --- */
.promo-title {
  font-size: 2.5rem;
  font-weight: bold;
  margin-bottom: 20px;
  color: #2c3e50;
  line-height: 1.2;
}

.promo-desc {
  font-size: 1.1rem;
  line-height: 1.7;
  color: #555;
}

/* --- Responsive --- */
@media (max-width: 992px) {
  .promo-row {
    grid-template-columns: 1fr;
    gap: 40px;
  }
}

@media (max-width: 576px) {
  .promo-image-wrapper { gap: 10px; }
  .promo-title { font-size: 2rem; }
}
</style>