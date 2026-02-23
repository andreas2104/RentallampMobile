<script setup lang="ts">
// index.vue is the root path /
// Middleware handles the redirect based on auth status
definePageMeta({
  middleware: 'auth'
})
</script>

<template>
  <div class="loading-state">
    <p>Redirecting…</p>
  </div>
</template>

<style scoped>
.loading-state {
  display: grid;
  place-items: center;
  min-height: 50vh;
  color: #8b8ba7;
}
</style>
