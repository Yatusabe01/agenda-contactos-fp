<script setup>
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { deleteContact, getContact } from '../services/api'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const contactId = route.params.id
const contact = ref(null)
const loading = ref(true)
const errorMessage = ref('')
const deleting = ref(false)

function fullName(c) {
  return [c?.nombre, c?.apellido].filter(Boolean).join(' ').trim() || 'Sin nombre'
}
function initials(c) {
  const a = (c?.nombre || '').trim().charAt(0)
  const b = (c?.apellido || '').trim().charAt(0)
  return (a + b || a || 'C').toUpperCase()
}

async function loadContact() {
  loading.value = true
  errorMessage.value = ''
  try {
    const data = await getContact(contactId)
    contact.value = data?.data || null
    if (!contact.value) errorMessage.value = 'Contacto no encontrado.'
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    errorMessage.value = error?.message || 'No se pudo cargar el contacto.'
  } finally {
    loading.value = false
  }
}

async function onDelete() {
  if (!contact.value) return
  const ok = window.confirm(`¿Seguro que deseas eliminar el contacto "${fullName(contact.value)}"? Esta acción no se puede deshacer.`)
  if (!ok) return
  deleting.value = true
  try {
    await deleteContact(contact.value.id)
    router.push({ name: 'contacts' })
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    errorMessage.value = error?.message || 'No se pudo eliminar el contacto.'
  } finally {
    deleting.value = false
  }
}

onMounted(loadContact)
</script>

<template>
  <section>
    <div class="page-header">
      <div>
        <h1 class="page-title">Detalle del contacto</h1>
        <p class="page-subtitle">Información completa del contacto seleccionado.</p>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <RouterLink class="btn btn-secondary" to="/contactos">Volver</RouterLink>
        <RouterLink v-if="contact" class="btn btn-primary" :to="`/contactos/${contact.id}/editar`">Editar</RouterLink>
      </div>
    </div>

    <div v-if="errorMessage" class="alert alert-error">{{ errorMessage }}</div>

    <div class="card">
      <div v-if="loading" class="loading">Cargando contacto...</div>

      <div v-else-if="contact" class="detail-layout">
        <div class="detail-photo-wrap">
          <img v-if="contact.foto" :src="contact.foto" :alt="`Foto de ${fullName(contact)}`" class="detail-photo" />
          <div v-else class="detail-photo placeholder" aria-hidden="true">{{ initials(contact) }}</div>
          <button class="btn btn-danger btn-small" type="button" :disabled="deleting" @click="onDelete" style="width:100%; max-width:220px;">
            {{ deleting ? 'Eliminando...' : 'Eliminar contacto' }}
          </button>
        </div>

        <div class="detail-main">
          <h2 class="detail-name">{{ fullName(contact) }}</h2>
          <p class="muted" style="margin:0;">Contacto guardado en tu agenda</p>

          <div class="detail-list">
            <div class="detail-item">
              <span class="detail-label">Teléfono</span>
              <span class="detail-value">{{ contact.telefono || '-' }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Correo electrónico</span>
              <span class="detail-value">{{ contact.email || '-' }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Dirección</span>
              <span class="detail-value">{{ contact.direccion || '-' }}</span>
            </div>
            <div class="detail-item">
              <span class="detail-label">Notas</span>
              <span class="detail-value">{{ contact.notas || '-' }}</span>
            </div>
          </div>
        </div>
      </div>

      <div v-else class="empty-state">
        <p class="empty-title">Contacto no disponible</p>
        <p>El contacto solicitado no existe o no se pudo cargar.</p>
      </div>
    </div>
  </section>
</template>
