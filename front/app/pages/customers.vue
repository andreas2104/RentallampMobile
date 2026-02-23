<script setup lang="ts">
// Customer CRUD Management
const config = useRuntimeConfig()
const customers = ref<any[]>([])
const loading = ref(true)
const error = ref('')

// Modal state
const isModalOpen = ref(false)
const modalMode = ref<'create' | 'edit'>('create')
const editingId = ref<number | null>(null)
const form = reactive({
  name: '',
  contact: ''
})

async function fetchCustomers() {
  loading.value = true
  try {
    const token = localStorage.getItem('token')
    const data: any = await $fetch('/api/customers', {
      baseURL: config.public.apiBase,
      headers: {
        'Accept': 'application/ld+json',
        Authorization: `Bearer ${token}`
      }
    })
    customers.value = data['hydra:member'] || []
  } catch (e: any) {
    error.value = 'Failed to load customers'
  } finally {
    loading.value = false
  }
}

function openCreateModal() {
  modalMode.value = 'create'
  form.name = ''
  form.contact = ''
  isModalOpen.value = true
}

function openEditModal(customer: any) {
  modalMode.value = 'edit'
  editingId.value = customer.id
  form.name = customer.name
  form.contact = customer.contact
  isModalOpen.value = true
}

async function saveCustomer() {
  error.value = ''
  try {
    const token = localStorage.getItem('token')
    const method = modalMode.value === 'create' ? 'POST' : 'PUT'
    const url = modalMode.value === 'create' ? '/api/customers' : `/api/customers/${editingId.value}`

    await $fetch(url, {
      baseURL: config.public.apiBase,
      method,
      headers: {
        'Content-Type': 'application/ld+json',
        'Accept': 'application/ld+json',
        Authorization: `Bearer ${token}`
      },
      body: { name: form.name, contact: form.contact }
    })

    isModalOpen.value = false
    await fetchCustomers()
  } catch (e: any) {
    error.value = e?.data?.['hydra:description'] || 'Save failed'
  }
}

async function deleteCustomer(id: number) {
  if (!confirm('Are you sure you want to delete this customer?')) return
  try {
    const token = localStorage.getItem('token')
    await $fetch(`/api/customers/${id}`, {
      baseURL: config.public.apiBase,
      method: 'DELETE',
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
    await fetchCustomers()
  } catch (e) {
    error.value = 'Delete failed'
  }
}

onMounted(fetchCustomers)
</script>

<template>
  <div class="customers-page">
    <div class="page-header">
      <div>
        <h1>Customer Management</h1>
        <p>View and manage your lamp rental clients</p>
      </div>
      <button @click="openCreateModal" class="btn-primary">
        <span>+ New Customer</span>
      </button>
    </div>

    <div v-if="loading" class="loading">Loading customers...</div>
    <div v-else-if="error" class="error-box">{{ error }}</div>

    <div v-else class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Contact</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="customer in customers" :key="customer.id">
            <td>#{{ customer.id }}</td>
            <td class="font-bold">{{ customer.name }}</td>
            <td>{{ customer.contact }}</td>
            <td class="actions">
              <button @click="openEditModal(customer)" class="btn-icon" title="Edit">✏️</button>
              <button @click="deleteCustomer(customer.id)" class="btn-icon btn-delete" title="Delete">🗑️</button>
            </td>
          </tr>
          <tr v-if="customers.length === 0">
            <td colspan="4" class="empty-state">No customers found.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal CRUD -->
    <div v-if="isModalOpen" class="modal-overlay" @click.self="isModalOpen = false">
      <div class="modal-card">
        <div class="modal-header">
          <h2>{{ modalMode === 'create' ? 'Add New Customer' : 'Edit Customer' }}</h2>
          <button @click="isModalOpen = false" class="btn-close">×</button>
        </div>

        <form @submit.prevent="saveCustomer" class="modal-form">
          <div class="field">
            <label for="name">Full Name</label>
            <input id="name" v-model="form.name" type="text" placeholder="John Doe" required />
          </div>

          <div class="field">
            <label for="contact">Contact Information</label>
            <input id="contact" v-model="form.contact" type="text" placeholder="+1 555 000 0000" required />
          </div>

          <p v-if="error" class="error">{{ error }}</p>

          <div class="modal-actions">
            <button type="button" @click="isModalOpen = false" class="btn-secondary">Cancel</button>
            <button type="submit" class="btn-primary">
              {{ modalMode === 'create' ? 'Create Customer' : 'Save Changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<style scoped>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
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

.actions { display: flex; gap: 0.75rem; }

.btn-icon {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 0.5rem;
  width: 32px;
  height: 32px;
  display: grid;
  place-items: center;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-icon:hover {
  background: rgba(129, 140, 248, 0.15);
  border-color: rgba(129, 140, 248, 0.3);
}

.btn-delete:hover {
  background: rgba(248, 113, 113, 0.15);
  border-color: rgba(248, 113, 113, 0.3);
}

.empty-state { text-align: center; color: #5f5f7a; padding: 3rem !important; }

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
  max-width: 480px;
  padding: 2rem;
  box-shadow: 0 32px 64px rgba(0,0,0,0.5);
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
  font-weight: 600;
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

.error-box {
  background: rgba(248, 113, 113, 0.1);
  border: 1px solid rgba(248, 113, 113, 0.2);
  color: #f87171;
  padding: 1rem;
  border-radius: 0.75rem;
}
</style>
