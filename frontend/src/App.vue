<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const isAuth = computed(() => auth.isAuthenticated)
const userName = computed(() => auth.user?.nombre_de_usuario || 'Usuario')
const userPhoto = computed(() => auth.user?.foto || '')

async function handleLogout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="app-shell">
    <header class="topbar">
      <div class="topbar-inner container">
        <RouterLink class="brand" :to="isAuth ? '/contactos' : '/login'">
          <span class="brand-mark">A</span>
          <span class="brand-text">Agenda de Contactos</span>
        </RouterLink>

        <nav class="nav">
          <template v-if="isAuth">
            <RouterLink class="nav-link" to="/contactos" :class="{ active: route.path.startsWith('/contactos') }">Contactos</RouterLink>
            <RouterLink class="nav-link" to="/contactos/nuevo" :class="{ active: route.path === '/contactos/nuevo' }">Nuevo</RouterLink>
            <RouterLink class="nav-link" to="/perfil" :class="{ active: route.path === '/perfil' }">Perfil</RouterLink>
            <div class="user-chip" :title="userName">
              <img v-if="userPhoto" :src="userPhoto" alt="Foto de perfil" class="avatar-sm" />
              <span v-else class="avatar-sm avatar-fallback">{{ userName.charAt(0).toUpperCase() }}</span>
              <span class="user-name">{{ userName }}</span>
            </div>
            <button class="btn btn-ghost" type="button" @click="handleLogout">Salir</button>
          </template>
          <template v-else>
            <RouterLink class="nav-link" to="/login" :class="{ active: route.path === '/login' }">Iniciar sesión</RouterLink>
            <RouterLink class="btn btn-primary btn-small" to="/registro">Crear cuenta</RouterLink>
          </template>
        </nav>
      </div>
    </header>

    <main class="page-main">
      <div class="container">
        <RouterView />
      </div>
    </main>

    <footer class="footer">
      <div class="container footer-inner">
        <span>Agenda de Contactos</span>
        <span class="muted">Proyecto PW</span>
      </div>
    </footer>
  </div>
</template>
