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
onMounted(loadContacts)
</script>
<template>
  <section>
  </section>
</template>
