<script setup lang="ts">
definePageMeta({ layout: 'auth' })

const form = reactive({ email: '', password: '', confirmPassword: '' })
const error = ref('')
const success = ref(false)
const loading = ref(false)

async function handleRegister() {
  error.value = ''
  if (form.password !== form.confirmPassword) {
    error.value = 'Passwords do not match'
    return
  }
  loading.value = true
  try {
    await $fetch('/api/users', {
      baseURL: useRuntimeConfig().public.apiBase,
      method: 'POST',
      headers: {
        'Content-Type': 'application/ld+json',
        'Accept': 'application/ld+json',
      },
      body: { email: form.email, password: form.password },
    })
    success.value = true
    setTimeout(() => navigateTo('/user/login'), 2000)
  } catch (e: any) {
    error.value = e?.data?.['hydra:description'] || e?.data?.message || 'Registration failed'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-icon">🧑‍💻</div>
      <h1>Create Account</h1>
      <p>Register as a new user</p>
    </div>

    <div v-if="success" class="success-message">
      ✅ Registration successful! Redirecting to login…
    </div>

    <form v-else @submit.prevent="handleRegister" class="auth-form">
      <div class="field">
        <label for="email">Email</label>
        <input id="email" v-model="form.email" type="email" placeholder="you@example.com" required />
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" v-model="form.password" type="password" placeholder="••••••••" required />
      </div>

      <div class="field">
        <label for="confirm">Confirm Password</label>
        <input id="confirm" v-model="form.confirmPassword" type="password" placeholder="••••••••" required />
      </div>

      <p v-if="error" class="error">{{ error }}</p>

      <button type="submit" :disabled="loading" class="btn-primary">
        <span v-if="loading">Creating account…</span>
        <span v-else>Register</span>
      </button>
    </form>

    <p class="auth-link">
      Already have an account?
      <NuxtLink to="/user/login">Sign in</NuxtLink>
    </p>
  </div>
</template>
