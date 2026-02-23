<script setup lang="ts">
definePageMeta({ layout: 'auth' })

const form = reactive({ email: '', password: '' })
const error = ref('')
const loading = ref(false)

async function handleLogin() {
  error.value = ''
  loading.value = true
  try {
    const data = await $fetch('/api/login_check', {
      baseURL: useRuntimeConfig().public.apiBase,
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: { email: form.email, password: form.password },
    })
    // store token and redirect
    localStorage.setItem('token', (data as any).token)
    await navigateTo('/dashboard')
  } catch (e: any) {
    error.value = e?.data?.message || 'Invalid credentials'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-icon">🔑</div>
      <h1>User Login</h1>
      <p>Sign in to your account</p>
    </div>

    <form @submit.prevent="handleLogin" class="auth-form">
      <div class="field">
        <label for="email">Email</label>
        <input id="email" v-model="form.email" type="email" placeholder="you@example.com" required />
      </div>

      <div class="field">
        <label for="password">Password</label>
        <input id="password" v-model="form.password" type="password" placeholder="••••••••" required />
      </div>

      <p v-if="error" class="error">{{ error }}</p>

      <button type="submit" :disabled="loading" class="btn-primary">
        <span v-if="loading">Signing in…</span>
        <span v-else>Sign In</span>
      </button>
    </form>

    <p class="auth-link">
      Don't have an account?
      <NuxtLink to="/user/register">Register here</NuxtLink>
    </p>
  </div>
</template>
