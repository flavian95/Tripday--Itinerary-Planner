<template>
  <div class="hero">
    <div class="overlay">
      <h1 class="header">Explore day trip itineraries from your city</h1>

      <div class="search-box">
        <input class="hero-input" type="text" placeholder="Your City" />
        <button class="btn-hero">Search</button>
      </div>
    </div>
  </div>
</template>

<style>

.hero {
  height: 500px;
  background-image: url('@/assets/images/hero.jpg');
  background-size: cover;
  background-position: center;
  position: relative;
}

.overlay {
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  background: rgba(0, 0, 0, 0.5);
  color: white;
}

.header{
  font-size: 42px;
  margin-bottom: 20px;
}

.search-box {
  display: flex;
  gap: 5px;
}

.hero-input {
  padding: 12px;
  width: 300px;
  border: none;
  border-radius: 2px;
}

.btn-hero {
  padding: 12px 20px;
  background: gray;
  color: white;
  border: none;
  border-radius: 0 2px 2px 0;
  transition: background 0.3s ease;
}

.btn-hero:hover{
   background: #111;
}

@media (max-width: 768px) {
  .header{
    font-size: 28px;
    text-align: center;
  }

  .search-box {
    flex-direction: column;
  }

  .hero-input {
    width: 100%;
    margin-bottom: 5px;
  }
}
</style>