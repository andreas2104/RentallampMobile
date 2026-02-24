export default defineNuxtRouteMiddleware((to, from) => {
  // skip middleware on client-side during SSR for specific logic if needed
  if (import.meta.server) return

  const token = localStorage.getItem('token')

  // List of public routes that don't need auth
  const publicRoutes = ['/user/login', '/user/register']

  if (!token && !publicRoutes.includes(to.path)) {
    return navigateTo('/user/login')
  }

  if (token && publicRoutes.includes(to.path)) {
    return navigateTo('/dashboard')
  }
})
