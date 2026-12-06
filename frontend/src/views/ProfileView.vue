<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { validateProfileForm } from '../config/validators'

const auth = useAuthStore()
const router = useRouter()

const form = reactive({
  nombre_de_usuario: '',
  password: '',
  foto: null
})
const errors = ref({})
const loading = ref(true)
const saving = ref(false)
const serverError = ref('')
const successMessage = ref('')

function syncForm() {
  form.nombre_de_usuario = auth.user?.nombre_de_usuario || ''
  form.password = ''
  form.foto = null
}

function onFileChange(event) {
  const [file] = event.target.files || []
  form.foto = file || null
}

async function loadProfile() {
  loading.value = true
  serverError.value = ''
  try {
    await auth.fetchProfile()
    syncForm()
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    serverError.value = error?.message || 'No se pudo cargar el perfil.'
  } finally {
    loading.value = false
  }
}

async function onSubmit() {
  serverError.value = ''
  successMessage.value = ''
  errors.value = validateProfileForm(form)
  if (Object.keys(errors.value).length) return

  const fd = new FormData()
  fd.append('nombre_de_usuario', form.nombre_de_usuario.trim())
  if (form.password) fd.append('password', form.password)
  if (form.foto) fd.append('foto', form.foto)

  saving.value = true
  try {
    const data = await auth.updateProfile(fd)
    successMessage.value = data?.message || 'Perfil actualizado correctamente.'
    syncForm()
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    serverError.value = error?.message || 'No se pudo actualizar el perfil.'
  } finally {
    saving.value = false
  }
}

onMounted(loadProfile)
</script>

<template>
  <section>
    <div class="page-header">
      <div>
        <h1 class="page-title">Mi perfil</h1>
        <p class="page-subtitle">Consulta y actualiza la información de tu cuenta.</p>
      </div>
    </div>

    <div v-if="serverError" class="alert alert-error">{{ serverError }}</div>
    <div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>

    <div class="card">
      <div v-if="loading" class="loading">Cargando perfil...</div>

      <div v-else class="profile-layout">
        <aside class="profile-side">
          <img v-if="auth.user?.foto" :src="auth.user.foto" alt="Foto de perfil" class="profile-photo" />
          <div v-else class="profile-photo placeholder" aria-hidden="true">
            {{ (auth.user?.nombre_de_usuario || 'U').charAt(0).toUpperCase() }}
          </div>
          <h2>{{ auth.user?.nombre_de_usuario || 'Usuario' }}</h2>
          <p>Cuenta activa</p>
        </aside>

        <div class="profile-main">
          <h3 class="card-section-title">Editar perfil</h3>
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
                />
                <span class="field-error">{{ errors.nombre_de_usuario || ' ' }}</span>
              </div>

              <div class="form-group">
                <label class="label" for="password">Nueva contraseña <span class="optional">(opcional)</span></label>
                <input
                  id="password"
                  v-model="form.password"
                  class="input"
                  :class="{ error: errors.password }"
                  type="password"
                  autocomplete="new-password"
                  placeholder="Déjala vacía para no cambiarla"
                />
                <span class="field-hint">Mínimo 6 caracteres si decides cambiarla.</span>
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
                <span class="field-hint">JPG, PNG o WEBP. Máximo 2 MB. Si no seleccionas una, se mantiene la actual.</span>
                <span class="field-error">{{ errors.foto || ' ' }}</span>
              </div>
            </div>

            <div class="form-actions">
              <button class="btn btn-primary" type="submit" :disabled="saving">
                {{ saving ? 'Guardando...' : 'Guardar cambios' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</template>
