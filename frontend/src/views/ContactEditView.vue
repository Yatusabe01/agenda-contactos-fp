<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { getContact, updateContact } from '../services/api'
import { validateContactForm } from '../config/validators'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const contactId = route.params.id
const form = reactive({
  nombre: '',
  apellido: '',
  telefono: '',
  email: '',
  direccion: '',
  notas: '',
  foto: null
})
const currentPhoto = ref('')
const loading = ref(true)
const saving = ref(false)
const errors = ref({})
const serverError = ref('')
const successMessage = ref('')

function onFileChange(event) {
  const [file] = event.target.files || []
  form.foto = file || null
}

async function loadContact() {
  loading.value = true
  serverError.value = ''
  try {
    const data = await getContact(contactId)
    const c = data?.data
    if (!c) throw { message: 'Contacto no encontrado.', status: 404 }
    form.nombre = c.nombre || ''
    form.apellido = c.apellido || ''
    form.telefono = c.telefono || ''
    form.email = c.email || ''
    form.direccion = c.direccion || ''
    form.notas = c.notas || ''
    currentPhoto.value = c.foto || ''
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    serverError.value = error?.message || 'No se pudo cargar el contacto.'
  } finally {
    loading.value = false
  }
}

async function onSubmit() {
  serverError.value = ''
  successMessage.value = ''
  errors.value = validateContactForm(form, { requirePhoto: false })
  if (Object.keys(errors.value).length) return

  const fd = new FormData()
  fd.append('id', String(contactId))
  fd.append('nombre', form.nombre.trim())
  fd.append('apellido', form.apellido.trim())
  fd.append('telefono', form.telefono.trim())
  fd.append('email', form.email.trim())
  fd.append('direccion', form.direccion.trim())
  fd.append('notas', form.notas.trim())
  if (form.foto) fd.append('foto', form.foto)

  saving.value = true
  try {
    const data = await updateContact(fd)
    successMessage.value = data?.message || 'Contacto actualizado correctamente.'
    setTimeout(() => router.push({ name: 'contact-detail', params: { id: contactId } }), 500)
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    serverError.value = error?.message || 'No se pudo actualizar el contacto.'
  } finally {
    saving.value = false
  }
}

onMounted(loadContact)
</script>

<template>
  <section>
    <div class="page-header">
      <div>
        <h1 class="page-title">Editar contacto</h1>
        <p class="page-subtitle">Actualiza los datos del contacto.</p>
      </div>
      <RouterLink class="btn btn-secondary" :to="`/contactos/${contactId}`">Volver</RouterLink>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="serverError" class="alert alert-error">{{ serverError }}</div>
        <div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>
        <div v-if="loading" class="loading">Cargando contacto...</div>

        <form v-else @submit.prevent="onSubmit" novalidate>
          <div class="form-grid">
            <div class="form-group">
              <label class="label" for="nombre">Nombre *</label>
              <input id="nombre" v-model="form.nombre" class="input" :class="{ error: errors.nombre }" type="text" maxlength="100" />
              <span class="field-error">{{ errors.nombre || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="apellido">Apellido <span class="optional">(opcional)</span></label>
              <input id="apellido" v-model="form.apellido" class="input" :class="{ error: errors.apellido }" type="text" maxlength="100" />
              <span class="field-error">{{ errors.apellido || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="telefono">Teléfono *</label>
              <input id="telefono" v-model="form.telefono" class="input" :class="{ error: errors.telefono }" type="tel" inputmode="tel" pattern="[0-9+\-() ]*" title="Solo números y los símbolos +, espacios, - o ()." maxlength="20" />
              <span class="field-error">{{ errors.telefono || ' ' }}</span>
            </div>

            <div class="form-group">
              <label class="label" for="email">Correo electrónico <span class="optional">(opcional)</span></label>
              <input id="email" v-model="form.email" class="input" :class="{ error: errors.email }" type="email" maxlength="120" />
              <span class="field-error">{{ errors.email || ' ' }}</span>
            </div>

            <div class="form-group full">
              <label class="label" for="direccion">Dirección <span class="optional">(opcional)</span></label>
              <input id="direccion" v-model="form.direccion" class="input" type="text" maxlength="255" />
              <span class="field-error"> </span>
            </div>

            <div class="form-group full">
              <label class="label" for="notas">Notas <span class="optional">(opcional)</span></label>
              <textarea id="notas" v-model="form.notas" class="textarea"></textarea>
              <span class="field-error"> </span>
            </div>

            <div class="form-group full">
              <label class="label" for="foto">Foto <span class="optional">(opcional, reemplaza la actual)</span></label>
              <input id="foto" class="input" :class="{ error: errors.foto }" type="file" accept="image/jpeg,image/png,image/webp" @change="onFileChange" />
              <span class="field-hint">Si no seleccionas una imagen, se mantiene la foto actual. JPG, PNG o WEBP. Máximo 2 MB.</span>
              <span class="field-error">{{ errors.foto || ' ' }}</span>
              <div v-if="currentPhoto" style="margin-top: 10px; display: flex; align-items: center; gap: 12px;">
                <img :src="currentPhoto" alt="Foto actual del contacto" style="width: 72px; height: 72px; object-fit: cover; border-radius: 10px; border: 1px solid #dbe3ee;" />
                <span class="muted">Foto actual</span>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <RouterLink class="btn btn-secondary" :to="`/contactos/${contactId}`">Cancelar</RouterLink>
            <button class="btn btn-primary" type="submit" :disabled="saving">
              {{ saving ? 'Guardando...' : 'Guardar cambios' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </section>
</template>
