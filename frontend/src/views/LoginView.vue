<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { validateLoginForm } from '../config/validators'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()

const form = reactive({
  nombre_de_usuario: '',
  password: ''
})
const errors = ref({})
const loading = ref(false)
const serverError = ref('')

async function onSubmit() {
  serverError.value = ''
  errors.value = validateLoginForm(form)
  if (Object.keys(errors.value).length) return

  loading.value = true
  try {
    await auth.login({
      nombre_de_usuario: form.nombre_de_usuario.trim(),
      password: form.password
    })
    const redirect = typeof route.query.redirect === 'string' && route.query.redirect ? route.query.redirect : '/contactos'
    router.replace(redirect)
  } catch (error) {
    serverError.value = error?.message || 'No se pudo iniciar sesión.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section class="auth-layout">
    <div class="card auth-card">
      <div class="card-body">
        <div class="page-header" style="margin-bottom: 16px;">
          <div>
            <h1 class="page-title">Iniciar sesión</h1>
            <p class="page-subtitle">Accede para gestionar tus contactos.</p>
          </div>
        </div>

        <div v-if="serverError" class="alert alert-error">{{ serverError }}</div>

        <form @submit.prevent="onSubmit" novalidate>
          <div class="form-grid" style="grid-template-columns: 1fr;">
            <div class="form-group">
              <label class="label" for="nombre_de_usuario">Nombre de usuario</label>
              <input
                id="nombre_de_usuario"
                v-model="form.nombre_de_usuario"
                class="input"
                :class="{ error: errors.nombre_de_usuario }"
                type="text"
                name="nombre_de_usuario"
                autocomplete="username"
                maxlength="50"
                placeholder="Tu usuario"
              />
              <span class="field-error">{{ errors.nombre_de_usuario || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="password">Contraseña</label>
              <input
                id="password"
                v-model="form.password"
                class="input"
                :class="{ error: errors.password }"
                type="password"
                name="password"
                autocomplete="current-password"
                placeholder="Tu contraseña"
              />
              <span class="field-error">{{ errors.password || ' ' }}</span>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit" :disabled="loading" style="width: 100%;">
              {{ loading ? 'Ingresando...' : 'Ingresar' }}
            </button>
          </div>
        </form>

        <p class="auth-footer">
          ¿No tienes cuenta?
          <RouterLink to="/registro">Regístrate</RouterLink>
        </p>
      </div>
    </div>
  </section>
</template>
