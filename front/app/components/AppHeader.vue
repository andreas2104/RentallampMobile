<script setup lang="ts">
const token = ref<string | null>(null)
const userEmail = ref('')

onMounted(() => {
  token.value = localStorage.getItem('token')
  if (token.value) {
    try {
      const payload = JSON.parse(atob(token.value.split('.')[1]))
      userEmail.value = payload.username // LexikJWT uses 'username' for the email
    } catch (e) {
      console.error('Failed to parse token', e)
    }
  }
})

function logout() {
  localStorage.removeItem('token')
  navigateTo('/user/login')
}
</script>

<template>
  <header class="app-header">
    <div class="header-container">
      <div class="brand">
        <NuxtLink to="/dashboard" class="brand-link">
          <span class="icon">💡</span>
          <span class="name">LampRental</span>
        </NuxtLink>
      </div>

      <nav class="nav">
        <NuxtLink to="/dashboard" class="nav-link" active-class="active">Dashboard</NuxtLink>
        <NuxtLink to="/customers" class="nav-link" active-class="active">Customers</NuxtLink>
      </nav>

      <div class="user-actions">
        <span class="user-email" v-if="userEmail">{{ userEmail }}</span>
        <button @click="logout" class="btn-logout">Logout</button>
      </div>
    </div>
  </header>
</template>

<style scoped>
.app-header {
  background: rgba(15, 15, 17, 0.8);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  position: sticky;
  top: 0;
  z-index: 100;
  padding: 0.75rem 0;
}

.header-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.brand-link {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  text-decoration: none;
  color: inherit;
}

.name {
  font-weight: 700;
  font-size: 1.25rem;
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.nav {
  display: flex;
  gap: 1.5rem;
}

.nav-link {
  color: #8b8ba7;
  text-decoration: none;
  font-size: 0.925rem;
  font-weight: 500;
  transition: color 0.2s;
}

.nav-link:hover, .nav-link.active {
  color: #f1f1f8;
}

.user-actions {
  display: flex;
  align-items: center;
  gap: 1.25rem;
}

.user-email {
  color: #8b8ba7;
  font-size: 0.875rem;
}

.btn-logout {
  background: rgba(248, 113, 113, 0.1);
  border: 1px solid rgba(248, 113, 113, 0.2);
  color: #f87171;
  padding: 0.4rem 0.8rem;
  border-radius: 0.5rem;
  font-size: 0.875rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-logout:hover {
  background: rgba(248, 113, 113, 0.2);
  border-color: rgba(248, 113, 113, 0.4);
}
</style>
