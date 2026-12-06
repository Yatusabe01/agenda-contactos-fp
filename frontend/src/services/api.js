import { apiRequest } from '../config/api'

export function login(credentials) {
  return apiRequest('/auth/login.php', {
    method: 'POST',
    body: credentials
  })
}

export function register(formData) {
  return apiRequest('/auth/registrar.php', {
    method: 'POST',
    body: formData,
    isFormData: true
  })
}

export function getPerfil() {
  return apiRequest('/auth/perfil.php', { auth: true })
}

export function updatePerfil(formData) {
  return apiRequest('/auth/editar.php', {
    method: 'POST',
    body: formData,
    auth: true,
    isFormData: true
  })
}

export function logout() {
  return apiRequest('/auth/logout.php', {
    method: 'POST',
    auth: true
  })
}

export function listContacts() {
  return apiRequest('/contactos/listar.php', { auth: true })
}

export function getContact(id) {
  return apiRequest(`/contactos/detalle.php?id=${encodeURIComponent(id)}`, { auth: true })
}

export function createContact(formData) {
  return apiRequest('/contactos/crear.php', {
    method: 'POST',
    body: formData,
    auth: true,
    isFormData: true
  })
}

export function updateContact(formData) {
  return apiRequest('/contactos/actualizar.php', {
    method: 'POST',
    body: formData,
    auth: true,
    isFormData: true
  })
}

export function deleteContact(id) {
  return apiRequest('/contactos/eliminar.php', {
    method: 'POST',
    body: { id },
    auth: true
  })
}
