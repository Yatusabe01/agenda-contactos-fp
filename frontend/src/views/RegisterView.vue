<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { validateRegisterForm } from '../config/validators'

const auth = useAuthStore()
const router = useRouter()

const form = reactive({
  nombre_de_usuario: '',
  password: '',
  foto: null
})
const errors = ref({})
const loading = ref(false)
const serverError = ref('')
const successMessage = ref('')

function onFileChange(event) {
  const [file] = event.target.files || []
  form.foto = file || null
}

async function onSubmit() {
  serverError.value = ''
  successMessage.value = ''
  errors.value = validateRegisterForm(form)
  if (Object.keys(errors.value).length) return

  const fd = new FormData()
  fd.append('nombre_de_usuario', form.nombre_de_usuario.trim())
  fd.append('password', form.password)
  if (form.foto) fd.append('foto', form.foto)

  loading.value = true
  try {
    const data = await auth.register(fd)
    successMessage.value = data?.message || 'Usuario registrado correctamente.'
    setTimeout(() => {
      router.push({ name: 'login' })
    }, 700)
  } catch (error) {
    serverError.value = error?.message || 'No se pudo registrar el usuario.'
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
            <h1 class="page-title">Crear cuenta</h1>
            <p class="page-subtitle">Regístrate para empezar a guardar contactos.</p>
          </div>
        </div>

        <div v-if="serverError" class="alert alert-error">{{ serverError }}</div>
        <div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>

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
                maxlength="50"
                autocomplete="username"
                placeholder="Ej. juanperez"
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
                autocomplete="new-password"
                placeholder="Mínimo 6 caracteres"
              />
              <span class="field-error">{{ errors.password || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="foto">Foto de perfil <span class="optional">(opcional)</span></label>
              <input
                id="foto"
                class="input"
                :class="{ error: errors.foto }"
                type="file"
                accept="image/jpeg,image/png,image/webp"
                @change="onFileChange"
              />
              <span class="field-hint">JPG, PNG o WEBP. Máximo 2 MB.</span>
              <span class="field-error">{{ errors.foto || ' ' }}</span>
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn-primary" type="submit" :disabled="loading" style="width: 100%;">
              {{ loading ? 'Creando cuenta...' : 'Registrarme' }}
            </button>
          </div>
        </form>

        <p class="auth-footer">
          ¿Ya tienes cuenta?
          <RouterLink to="/login">Inicia sesión</RouterLink>
        </p>
      </div>
    </div>
  </section>
</template>
