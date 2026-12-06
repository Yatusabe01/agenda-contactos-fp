export function isValidEmail(value) {
  if (!value) return true
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
}

export function isAllowedImageFile(file) {
  if (!file) return false
  const allowed = ['image/jpeg', 'image/png', 'image/webp']
  return allowed.includes(file.type)
}

export function validateContactForm(form, { requirePhoto = false } = {}) {
  const errors = {}
  const nombre = (form.nombre || '').trim()
  const telefono = (form.telefono || '').trim()
  const email = (form.email || '').trim()

  if (!nombre) errors.nombre = 'El nombre es obligatorio.'
  if (!telefono) errors.telefono = 'El teléfono es obligatorio.'
  if (email && !isValidEmail(email)) errors.email = 'El correo no es válido.'
  if (requirePhoto && !form.foto) errors.foto = 'La foto es obligatoria.'
  if (form.foto && !isAllowedImageFile(form.foto)) errors.foto = 'La foto debe ser JPG, PNG o WEBP.'

  return errors
}

export function validateRegisterForm(form) {
  const errors = {}
  const nombre = (form.nombre_de_usuario || '').trim()
  const password = form.password || ''
  if (!nombre) errors.nombre_de_usuario = 'El nombre de usuario es obligatorio.'
  if (nombre.length > 50) errors.nombre_de_usuario = 'El nombre de usuario no puede superar 50 caracteres.'
  if (!password) errors.password = 'La contraseña es obligatoria.'
  if (password && password.length < 6) errors.password = 'La contraseña debe tener al menos 6 caracteres.'
  if (form.foto && !isAllowedImageFile(form.foto)) errors.foto = 'La foto debe ser JPG, PNG o WEBP.'
  return errors
}

export function validateLoginForm(form) {
  const errors = {}
  if (!(form.nombre_de_usuario || '').trim()) errors.nombre_de_usuario = 'El nombre de usuario es obligatorio.'
  if (!(form.password || '')) errors.password = 'La contraseña es obligatoria.'
  return errors
}

export function validateProfileForm(form) {
  const errors = {}
  const nombre = (form.nombre_de_usuario || '').trim()
  const password = form.password || ''
  if (!nombre) errors.nombre_de_usuario = 'El nombre de usuario es obligatorio.'
  if (nombre.length > 50) errors.nombre_de_usuario = 'El nombre de usuario no puede superar 50 caracteres.'
  if (password && password.length < 6) errors.password = 'La contraseña debe tener al menos 6 caracteres.'
  if (form.foto && !isAllowedImageFile(form.foto)) errors.foto = 'La foto debe ser JPG, PNG o WEBP.'
  return errors
}
