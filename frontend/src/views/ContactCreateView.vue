<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { createContact } from '../services/api'
import { validateContactForm } from '../config/validators'

const router = useRouter()
const auth = useAuthStore()

const form = reactive({
  nombre: '',
  apellido: '',
  telefono: '',
  email: '',
  direccion: '',
  notas: '',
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
  errors.value = validateContactForm(form, { requirePhoto: true })
  if (Object.keys(errors.value).length) return

  const fd = new FormData()
  fd.append('nombre', form.nombre.trim())
  fd.append('apellido', form.apellido.trim())
  fd.append('telefono', form.telefono.trim())
  fd.append('email', form.email.trim())
  fd.append('direccion', form.direccion.trim())
  fd.append('notas', form.notas.trim())
  fd.append('foto', form.foto)

  loading.value = true
  try {
    const data = await createContact(fd)
    successMessage.value = data?.message || 'Contacto creado correctamente.'
    setTimeout(() => router.push({ name: 'contacts' }), 500)
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    serverError.value = error?.message || 'No se pudo crear el contacto.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <section>
    <div class="page-header">
      <div>
        <h1 class="page-title">Nuevo contacto</h1>
        <p class="page-subtitle">Completa la información para guardar un contacto.</p>
      </div>
      <RouterLink class="btn btn-secondary" to="/contactos">Volver</RouterLink>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="serverError" class="alert alert-error">{{ serverError }}</div>
        <div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>

        <form @submit.prevent="onSubmit" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label class="label" for="nombre">Nombre *</label>
              <input id="nombre" v-model="form.nombre" class="input" :class="{ error: errors.nombre }" type="text" maxlength="100" placeholder="Nombre" />
              <span class="field-error">{{ errors.nombre || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="apellido">Apellido <span class="optional">(opcional)</span></label>
              <input id="apellido" v-model="form.apellido" class="input" :class="{ error: errors.apellido }" type="text" maxlength="100" placeholder="Apellido" />
              <span class="field-error">{{ errors.apellido || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="telefono">Teléfono *</label>
              <input id="telefono" v-model="form.telefono" class="input" :class="{ error: errors.telefono }" type="tel" inputmode="tel" pattern="[0-9+\-() ]*" title="Solo números y los símbolos +, espacios, - o ()." maxlength="20" placeholder="Ej. 809-555-1234" />
              <span class="field-error">{{ errors.telefono || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="email">Correo electrónico <span class="optional">(opcional)</span></label>
              <input id="email" v-model="form.email" class="input" :class="{ error: errors.email }" type="email" maxlength="120" placeholder="correo@ejemplo.com" />
              <span class="field-error">{{ errors.email || ' ' }}</span>
            </div>

            <div class="form-group full">
              <label class="label" for="direccion">Dirección <span class="optional">(opcional)</span></label>
              <input id="direccion" v-model="form.direccion" class="input" type="text" maxlength="255" placeholder="Dirección" />
              <span class="field-error"> </span>
            </div>

            <div class="form-group full">
              <label class="label" for="notas">Notas <span class="optional">(opcional)</span></label>
              <textarea id="notas" v-model="form.notas" class="textarea" placeholder="Notas adicionales"></textarea>
              <span class="field-error"> </span>
            </div>

            <div class="form-group full">
              <label class="label" for="foto">Foto * </label>
              <input id="foto" class="input" :class="{ error: errors.foto }" type="file" accept="image/jpeg,image/png,image/webp" @change="onFileChange" />
              <span class="field-hint">Obligatoria. JPG, PNG o WEBP. Máximo 2 MB.</span>
              <span class="field-error">{{ errors.foto || ' ' }}</span>
            </div>
          </div>

          <div class="form-actions">
            <RouterLink class="btn btn-secondary" to="/contactos">Cancelar</RouterLink>
            <button class="btn btn-primary" type="submit" :disabled="loading">
              {{ loading ? 'Guardando...' : 'Guardar contacto' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>
