<script setup lang="ts">
definePageMeta({ layout: 'auth' })

// Admin-only: create a new Customer record (name + contact)
// Requires a valid JWT token with ROLE_ADMIN
const form = reactive({ name: '', contact: '' })
const error = ref('')
const success = ref(false)
const loading = ref(false)

async function handleSubmit() {
  error.value = ''
  if (form.contact.length < 10) {
    error.value = 'Contact must be at least 10 characters'
    return
  }
  loading.value = true
  try {
    const token = localStorage.getItem('token')
    await $fetch('/api/customers', {
      baseURL: useRuntimeConfig().public.apiBase,
      method: 'POST',
      headers: {
        'Content-Type': 'application/ld+json',
        'Accept': 'application/ld+json',
        Authorization: `Bearer ${token}`,
      },
      body: { name: form.name, contact: form.contact },
    })
    success.value = true
    form.name = ''
    form.contact = ''
  } catch (e: any) {
    error.value = e?.data?.['hydra:description'] || e?.data?.message || 'Failed to create customer'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-icon">🏪</div>
      <h1>New Customer</h1>
      <p>Add a customer record <span class="badge-admin">Admin only</span></p>
    </div>

    <div v-if="success" class="success-message">
      ✅ Customer created successfully!
      <button class="btn-link" @click="success = false">Add another</button>
    </div>

    <form v-else @submit.prevent="handleSubmit" class="auth-form">
      <div class="field">
        <label for="name">Full Name</label>
        <input id="name" v-model="form.name" type="text" placeholder="John Doe" required />
      </div>

      <div class="field">
        <label for="contact">Contact <small>(min 10 chars)</small></label>
        <input id="contact" v-model="form.contact" type="text" placeholder="+1 555 000 0000" required />
      </div>

      <p v-if="error" class="error">{{ error }}</p>

      <button type="submit" :disabled="loading" class="btn-primary">
        <span v-if="loading">Creating…</span>
        <span v-else>Create Customer</span>
      </button>
    </form>

    <p class="auth-link">
      <NuxtLink to="/user/login">← Back to login</NuxtLink>
    </p>
  </div>
</template>

<style scoped>
.badge-admin {
  display: inline-block;
  font-size: .65rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .06em;
  background: rgba(251, 191, 36, 0.15);
  border: 1px solid rgba(251, 191, 36, 0.4);
  color: #fbbf24;
  padding: .15rem .45rem;
  border-radius: .4rem;
  margin-left: .4rem;
  vertical-align: middle;
}
.btn-link {
  background: none;
  border: none;
  color: #818cf8;
  cursor: pointer;
  font-weight: 600;
  font-size: .875rem;
  margin-left: .5rem;
  text-decoration: underline;
}
</style>
