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
    <div v-if="successMessage" class="alert alert-success">{{ successMessage }}</div>
    <div v-if="errorMessage" class="alert alert-error">{{ errorMessage }}</div>
  </section>
</template>
