<script setup lang="ts">
const userEmail = ref('')

onMounted(() => {
  const token = localStorage.getItem('token')
  if (token) {
    try {
      const payload = JSON.parse(atob(token.split('.')[1]))
      userEmail.value = payload.username
    } catch (e) {}
  }
})
</script>

<template>
  <div class="dashboard">
    <section class="welcome-section">
      <h1>Welcome back, <span class="highlight">{{ userEmail }}</span></h1>
      <p>Here's what's happening with your lamp rentals today.</p>
    </section>

    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-icon">🏠</span>
        <div class="stat-info">
          <h3>Active Rentals</h3>
          <p class="stat-value">12</p>
        </div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">👥</span>
        <div class="stat-info">
          <h3>Total Customers</h3>
          <p class="stat-value">48</p>
        </div>
      </div>
      <div class="stat-card">
        <span class="stat-icon">💰</span>
        <div class="stat-info">
          <h3>Revenue (MTD)</h3>
          <p class="stat-value">$1,240</p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.dashboard {
  display: flex;
  flex-direction: column;
  gap: 2.5rem;
}

.welcome-section h1 {
  font-size: 2rem;
  font-weight: 700;
  color: #f1f1f8;
}

.highlight {
  color: #818cf8;
}

.welcome-section p {
  color: #8b8ba7;
  margin-top: 0.5rem;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 1.5rem;
}

.stat-card {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 1rem;
  padding: 1.5rem;
  display: flex;
  align-items: center;
  gap: 1.25rem;
  transition: transform 0.2s, background 0.2s;
}

.stat-card:hover {
  transform: translateY(-4px);
  background: rgba(255, 255, 255, 0.05);
}

.stat-icon {
  font-size: 2.5rem;
  background: rgba(129, 140, 248, 0.1);
  width: 64px;
  height: 64px;
  display: grid;
  place-items: center;
  border-radius: 0.75rem;
}

.stat-info h3 {
  font-size: 0.875rem;
  color: #8b8ba7;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 0.25rem;
}

.stat-value {
  font-size: 1.75rem;
  font-weight: 700;
  color: #f1f1f8;
}
</style>
