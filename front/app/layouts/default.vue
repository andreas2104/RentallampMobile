<script setup lang="ts">
const token = ref<string | null>(null)
const userEmail = ref('')
const isAdmin = ref(false)

onMounted(() => {
  token.value = localStorage.getItem('token')
  if (token.value) {
    try {
      const payload = JSON.parse(atob(token.value.split('.')[1]))
      userEmail.value = payload.username
      isAdmin.value = payload.roles?.includes('ROLE_ADMIN') || false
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
  <div class="app-layout">
    <!-- Top Header Bar -->
    <header class="top-header">
      <div class="header-right">
        <div class="user-panel" v-if="userEmail">
          <span class="user-email">{{ userEmail }}</span>
          <button @click="logout" class="btn-logout-small">Logout</button>
        </div>
        <NuxtLink v-else to="/user/login" class="btn-login-small">Login</NuxtLink>
      </div>
    </header>

    <div class="layout-body">
      <!-- Left sidebar -->
      <aside class="sidebar">
        <div class="sidebar-top">
          <!-- Brand -->
          <NuxtLink to="/dashboard" class="brand-link">
            <span class="brand-icon">💡</span>
            <span class="brand-name">LampRental</span>
          </NuxtLink>

          <!-- Nav links -->
          <nav class="sidebar-nav">
            <NuxtLink to="/dashboard" class="nav-link" active-class="active">
              <span class="nav-icon">📊</span>
              <span>Dashboard</span>
            </NuxtLink>
            <NuxtLink to="/customers" class="nav-link" active-class="active">
              <span class="nav-icon">👥</span>
              <span>Customers</span>
            </NuxtLink>
            <NuxtLink to="/users" class="nav-link" active-class="active">
              <span class="nav-icon">👤</span>
              <span>Users</span>
            </NuxtLink>
          </nav>
        </div>

        <div class="sidebar-footer">
          <p class="copyright">&copy; 2026 LampRental</p>
        </div>
      </aside>

      <!-- Main content area -->
      <main class="main-content">
        <slot />
      </main>
    </div>
  </div>
</template>

<style scoped>
.app-layout {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* ───── Top Header ───── */
.top-header {
  height: 60px;
  background: rgba(15, 15, 17, 0.95);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  display: flex;
  align-items: center;
  justify-content: flex-end;
  padding: 0 2rem;
  position: sticky;
  top: 0;
  z-index: 101;
  backdrop-filter: blur(16px);
}

.header-right {
  display: flex;
  align-items: center;
  gap: 1.5rem;
}

.user-panel {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.user-email {
  color: #8b8ba7;
  font-size: 0.875rem;
  font-weight: 500;
}

.btn-logout-small, .btn-login-small {
  background: rgba(248, 113, 113, 0.1);
  border: 1px solid rgba(248, 113, 113, 0.2);
  color: #f87171;
  padding: 0.4rem 0.8rem;
  border-radius: 0.5rem;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  text-decoration: none;
}

.btn-login-small {
  background: rgba(99, 102, 241, 0.1);
  border-color: rgba(99, 102, 241, 0.2);
  color: #818cf8;
}

.btn-logout-small:hover {
  background: rgba(248, 113, 113, 0.2);
  border-color: rgba(248, 113, 113, 0.4);
}

.btn-login-small:hover {
  background: rgba(99, 102, 241, 0.2);
  border-color: rgba(99, 102, 241, 0.4);
}

/* ───── Layout Body (Sidebar + Content) ───── */
.layout-body {
  display: flex;
  flex: 1;
}

/* ───── Sidebar ───── */
.sidebar {
  width: 250px;
  background: rgba(15, 15, 17, 0.95);
  border-right: 1px solid rgba(255, 255, 255, 0.08);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 1.5rem 1rem;
  position: fixed;
  top: 60px; /* Below header */
  left: 0;
  bottom: 0;
  z-index: 100;
  backdrop-filter: blur(16px);
}

.sidebar-top {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

/* ───── Brand ───── */
.brand-link {
  display: flex;
  align-items: center;
  gap: 0.6rem;
  text-decoration: none;
  color: inherit;
  padding: 0.5rem 0.75rem;
}

.brand-icon {
  font-size: 1.5rem;
}

.brand-name {
  font-weight: 700;
  font-size: 1.3rem;
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* ───── Nav Links ───── */
.sidebar-nav {
  display: flex;
  flex-direction: column;
  gap: 0.35rem;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.7rem 0.85rem;
  border-radius: 0.65rem;
  color: #8b8ba7;
  text-decoration: none;
  font-size: 0.925rem;
  font-weight: 500;
  transition: all 0.2s ease;
}

.nav-link:hover {
  background: rgba(255, 255, 255, 0.05);
  color: #e1e1e8;
}

.nav-link.active {
  background: rgba(129, 140, 248, 0.12);
  color: #818cf8;
  font-weight: 600;
}

.nav-icon {
  font-size: 1.15rem;
  width: 24px;
  text-align: center;
}

.sidebar-footer {
  padding: 1rem 0.75rem;
}

.copyright {
  font-size: 0.75rem;
  color: #5f5f7a;
}

/* ───── Main Content ───── */
.main-content {
  flex: 1;
  margin-left: 250px;
  padding: 2.5rem;
  min-height: calc(100vh - 60px);
}

/* ───── Responsive ───── */
@media (max-width: 768px) {
  .sidebar {
    width: 68px;
    padding: 1rem 0.5rem;
  }

  .brand-name,
  .nav-link span:not(.nav-icon),
  .sidebar-footer {
    display: none;
  }

  .nav-link {
    justify-content: center;
    padding: 0.7rem;
  }

  .main-content {
    margin-left: 68px;
    padding: 1.5rem 1rem;
  }
}
</style>
