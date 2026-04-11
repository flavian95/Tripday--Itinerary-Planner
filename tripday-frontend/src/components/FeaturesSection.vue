<template>
<div class="features-container">
  <div class="features">
    <div class="feature">
      <h3>{{ $t('features.destinations') }}</h3>
      <p>{{ $t('features.attractions') }}</p>
    </div>

    <div class="feature">
      <h3>{{ $t('features.guide') }}</h3>
      <p>{{ $t('features.accessible') }}</p>
    </div>
  </div>
</div>
</template>

<style>
.features-container {
    max-width: 1200px;
    margin: 40px auto; /* Centered and adds some space from the section above */
    padding: 0 20px;
}

.features {
    display: flex;
    justify-content: space-around;
    padding: 40px;
    background: #f9f9f9; /* Slightly lighter gray */
    border-radius: 15px; /* Matches the "card" look of your other components */
}

.feature {
    flex: 1;           /* Makes all features take up equal space */
    text-align: center;
    padding: 0 20px;
}

.feature h3 {
    font-size: 1.5rem;
    color: #333;
    margin-bottom: 15px;
}

.feature p {
    color: #666;
    line-height: 1.6;
}

/* Responsive: Stack columns on mobile */
@media (max-width: 768px) {
    .features {
        flex-direction: column;
        gap: 30px; /* Modern way to add space between flex items */
        padding: 30px 20px;
    }

    .feature {
        padding: 0;
    }
}
</style>