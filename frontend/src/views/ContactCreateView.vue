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
      </div>
    </div>
  </section>
</template>
