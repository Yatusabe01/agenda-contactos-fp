<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { deleteContact, listContacts } from '../services/api'

const router = useRouter()
const auth = useAuthStore()

const contacts = ref([])
const loading = ref(true)
const errorMessage = ref('')
const successMessage = ref('')
const deletingId = ref(null)

async function loadContacts() {
  loading.value = true
  errorMessage.value = ''
  try {
    const data = await listContacts()
    contacts.value = Array.isArray(data?.data) ? data.data : []
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    errorMessage.value = error?.message || 'No se pudieron cargar los contactos.'
  } finally {
    loading.value = false
  }
}

function contactName(contact) {
  const full = [contact?.nombre, contact?.apellido].filter(Boolean).join(' ').trim()
  return full || 'Sin nombre'
}

function initials(contact) {
  const name = contact?.nombre?.trim() || ''
  const last = contact?.apellido?.trim() || ''
  const letters = `${name.charAt(0)}${last.charAt(0)}`.trim()
  return (letters || name.charAt(0) || 'C').toUpperCase()
}

async function onDelete(contact) {
  const name = contactName(contact)
  const confirmed = window.confirm(`¿Seguro que deseas eliminar el contacto "${name}"? Esta acción no se puede deshacer.`)
  if (!confirmed) return

  deletingId.value = contact.id
  errorMessage.value = ''
  successMessage.value = ''
  try {
    const data = await deleteContact(contact.id)
    contacts.value = contacts.value.filter((item) => item.id !== contact.id)
    successMessage.value = data?.message || 'Contacto eliminado correctamente.'
  } catch (error) {
    if (error?.status === 401) {
      auth.handleUnauthorized()
      router.replace({ name: 'login' })
      return
    }
    errorMessage.value = error?.message || 'No se pudo eliminar el contacto.'
  } finally {
    deletingId.value = null
  }
}

onMounted(loadContacts)
</script>

<template>
  <section>
    <div class="page-header">
      <div>
        <h1 class="page-title">Mis contactos</h1>
        <p class="page-subtitle">Administra tus contactos guardados en la agenda.</p>
      </div>
      <RouterLink class="btn btn-primary" to="/contactos/nuevo">Nuevo contacto</RouterLink>
    </div>

    <div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>
    <div v-if="errorMessage" class="alert alert-error">{{ errorMessage }}</div>

    <div v-if="loading" class="card">
      <div class="loading">Cargando contactos...</div>
    </div>

    <div v-else-if="contacts.length === 0" class="card">
      <div class="empty-state">
        <p class="empty-title">No tienes contactos todavía</p>
        <p>Crea tu primer contacto para comenzar a organizar tu agenda.</p>
        <div style="margin-top: 16px;">
          <RouterLink class="btn btn-primary" to="/contactos/nuevo">Crear contacto</RouterLink>
        </div>
      </div>
    </div>

    <div v-else class="contacts-grid">
      <article v-for="contact in contacts" :key="contact.id" class="contact-card">
        <div class="contact-top">
          <img v-if="contact.foto" :src="contact.foto" :alt="`Foto de ${contactName(contact)}`" class="contact-photo" />
          <div v-else class="contact-photo placeholder" aria-hidden="true">{{ initials(contact) }}</div>
          <div style="min-width: 0;">
            <h2 class="contact-name">{{ contactName(contact) }}</h2>
            <p class="contact-phone">{{ contact.telefono || 'Sin teléfono' }}</p>
          </div>
        </div>

        <div class="contact-actions">
          <RouterLink class="btn btn-secondary btn-small" :to="`/contactos/${contact.id}`">Ver</RouterLink>
          <RouterLink class="btn btn-secondary btn-small" :to="`/contactos/${contact.id}/editar`">Editar</RouterLink>
          <button
            class="btn btn-danger btn-small"
            type="button"
            :disabled="deletingId === contact.id"
            @click="onDelete(contact)"
          >
            {{ deletingId === contact.id ? 'Eliminando...' : 'Eliminar' }}
          </button>
        </div>
      </article>
    </div>
  </section>
</template>
