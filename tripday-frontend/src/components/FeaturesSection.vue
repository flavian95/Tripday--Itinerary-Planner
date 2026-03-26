<template>
  <div class="features">
    <div class="feature">
      <h3>20+ Destinations</h3>
      <p>Explore many attractions</p>
    </div>

    <div class="feature">
      <h3>Your Personal Guide</h3>
      <p>Accessible anytime</p>
    </div>
  </div>
</template>

<style>
.features {
  display: flex;
  justify-content: space-around;
  padding: 30px;
  background: #f5f5f5;
}

.feature {
  text-align: center;
}

@media (max-width: 768px) {
  .features {
    flex-direction: column;
    align-items: center;
  }

  .feature {
    margin-bottom: 20px;
  }
}
</style>