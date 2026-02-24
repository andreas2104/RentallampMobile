<script setup lang="ts">
// User Management & Profile
const config = useRuntimeConfig()
const users = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const currentUser = ref<any>(null)
const isAdmin = ref(false)

// Modal state
const isPasswordModalOpen = ref(false)
const selectedUserId = ref<number | null>(null)
const passwordForm = reactive({
  password: '',
  confirmPassword: ''
})
const modalError = ref('')
const modalSuccess = ref('')

async function fetchUsers() {
  loading.value = true
  try {
    const token = localStorage.getItem('token')
    
    // Get current user info from token
    if (token) {
      const payload = JSON.parse(atob(token.split('.')[1]))
      isAdmin.value = payload.roles?.includes('ROLE_ADMIN') || false
      
      // Fetch user(s)
      const data: any = await $fetch('/api/users', {
        baseURL: config.public.apiBase,
        headers: {
          'Accept': 'application/ld+json',
          Authorization: `Bearer ${token}`
        }
      })
      
      // API Platform GetCollection under ROLE_USER might already be filtered by backend if implemented,
      // but here we ensure the UI handles both cases.
      users.value = data['hydra:member'] || []
      
      // Find current user in the list or fetch separately if needed
      // For this demo, we assume the list contains what the user is allowed to see.
    }
  } catch (e: any) {
    error.value = 'Failed to load users'
  } finally {
    loading.value = false
  }
}

function openPasswordModal(user: any) {
  selectedUserId.value = user.id
  passwordForm.password = ''
  passwordForm.confirmPassword = ''
  modalError.value = ''
  modalSuccess.value = ''
  isPasswordModalOpen.value = true
}

async function changePassword() {
  modalError.value = ''
  modalSuccess.value = ''
  
  if (passwordForm.password !== passwordForm.confirmPassword) {
    modalError.value = 'Passwords do not match'
    return
  }
  
  if (passwordForm.password.length < 6) {
    modalError.value = 'Password must be at least 6 characters'
    return
  }

  try {
    const token = localStorage.getItem('token')
    await $fetch(`/api/users/${selectedUserId.value}`, {
      baseURL: config.public.apiBase,
      method: 'PATCH',
      headers: {
        'Content-Type': 'application/merge-patch+json',
        Authorization: `Bearer ${token}`
      },
      body: { password: passwordForm.password }
    })

    modalSuccess.value = 'Password updated successfully!'
    setTimeout(() => {
      isPasswordModalOpen.value = false
    }, 1500)
  } catch (e: any) {
    modalError.value = e?.data?.['hydra:description'] || 'Failed to update password'
  }
}

onMounted(fetchUsers)
</script>

<template>
  <div class="users-page">
    <div class="page-header">
      <div>
        <h1>User Management</h1>
        <p v-if="isAdmin">Manage system users and their credentials</p>
        <p v-else>Manage your account settings</p>
      </div>
    </div>

    <div v-if="loading" class="loading">Loading user data...</div>
    <div v-else-if="error" class="error-box">{{ error }}</div>

    <div v-else class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Roles</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id">
            <td>#{{ user.id }}</td>
            <td class="font-bold">{{ user.email }}</td>
            <td>
              <span v-for="role in user.roles" :key="role" class="role-badge" :class="role.toLowerCase().replace('role_', '')">
                {{ role.replace('ROLE_', '') }}
              </span>
            </td>
            <td class="actions">
              <button @click="openPasswordModal(user)" class="btn-action">
                <span>🔑</span> Change Password
              </button>
            </td>
          </tr>
          <tr v-if="users.length === 0">
            <td colspan="4" class="empty-state">No users found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Password Modal -->
    <div v-if="isPasswordModalOpen" class="modal-overlay" @click.self="isPasswordModalOpen = false">
      <div class="modal-card">
        <div class="modal-header">
          <h2>Change Password</h2>
          <button @click="isPasswordModalOpen = false" class="btn-close">×</button>
        </div>

        <form @submit.prevent="changePassword" class="modal-form">
          <div class="field">
            <label for="new-password">New Password</label>
            <input id="new-password" v-model="passwordForm.password" type="password" required />
          </div>

          <div class="field">
            <label for="confirm-password">Confirm Password</label>
            <input id="confirm-password" v-model="passwordForm.confirmPassword" type="password" required />
          </div>

          <p v-if="modalError" class="error-msg">{{ modalError }}</p>
          <p v-if="modalSuccess" class="success-msg">{{ modalSuccess }}</p>

          <div class="modal-actions">
            <button type="button" @click="isPasswordModalOpen = false" class="btn-secondary">Cancel</button>
            <button type="submit" class="btn-primary">Update Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.page-header {
  margin-bottom: 2rem;
}

.page-header h1 { font-size: 1.75rem; font-weight: 700; color: #f1f1f8; }
.page-header p { color: #8b8ba7; margin-top: 0.25rem; }

.table-container {
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 1rem;
  overflow: hidden;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
  text-align: left;
}

.data-table th {
  background: rgba(255, 255, 255, 0.02);
  padding: 1rem 1.5rem;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  color: #5f5f7a;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.data-table td {
  padding: 1rem 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
  color: #e1e1e8;
  font-size: 0.925rem;
}

.font-bold { font-weight: 600; color: #f1f1f8; }

.role-badge {
  display: inline-block;
  padding: 0.2rem 0.5rem;
  border-radius: 0.4rem;
  font-size: 0.7rem;
  font-weight: 700;
  margin-right: 0.4rem;
  text-transform: uppercase;
}

.role-badge.admin { background: rgba(251, 191, 36, 0.15); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
.role-badge.user { background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3); }

.btn-action {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: #e1e1e8;
  padding: 0.5rem 0.8rem;
  border-radius: 0.5rem;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.4rem;
  transition: all 0.2s;
}

.btn-action:hover {
  background: rgba(255, 255, 255, 0.1);
  border-color: rgba(255, 255, 255, 0.2);
}

/* Modal Styles */
.modal-overlay {
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.8);
  backdrop-filter: blur(4px);
  display: grid;
  place-items: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-card {
  background: #1a1a1e;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 1.25rem;
  width: 100%;
  max-width: 400px;
  padding: 2rem;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.modal-header h2 { font-size: 1.25rem; font-weight: 700; }

.btn-close {
  background: none; border: none; color: #8b8ba7;
  font-size: 1.5rem; cursor: pointer;
}

.modal-form { display: flex; flex-direction: column; gap: 1.25rem; }

.field { display: flex; flex-direction: column; gap: 0.5rem; }
.field label { font-size: 0.85rem; color: #8b8ba7; }
.field input {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 0.5rem;
  padding: 0.75rem;
  color: #fff;
  outline: none;
}

.error-msg { color: #f87171; font-size: 0.85rem; }
.success-msg { color: #4ade80; font-size: 0.85rem; }

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  margin-top: 1rem;
}

.btn-secondary {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  color: #e1e1e8;
  padding: 0.6rem 1.2rem;
  border-radius: 0.6rem;
  cursor: pointer;
}

.btn-primary {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  color: white; border: none;
  padding: 0.6rem 1.2rem;
  border-radius: 0.6rem;
  font-weight: 600;
  cursor: pointer;
}
</style>
