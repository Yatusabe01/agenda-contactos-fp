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

      </div>
    </div>
  </section>
</template>
