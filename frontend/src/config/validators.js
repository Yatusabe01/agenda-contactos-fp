export function isValidEmail(value) {
  if (!value) return true
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
}

export function isAllowedImageFile(file) {
  if (!file) return false
  const allowed = ['image/jpeg', 'image/png', 'image/webp']
  return allowed.includes(file.type)
}

export function isValidPhone(value) {
  const raw = (value || '').trim()
  if (!raw) return false
  if (!/^[0-9+\-() ]+$/.test(raw)) return false
  const digits = raw.replace(/[^0-9]/g, '')
  return digits.length >= 7 && digits.length <= 15
}

export function isValidUsername(value) {
  const raw = (value || '').trim()
  if (raw.length < 3 || raw.length > 50) return false
  return /^[\p{L}\p{N}._\-]+$/u.test(raw)
}

export function isValidPersonName(value) {
  const raw = (value || '').trim()
  if (!raw) return false
  return /^[\p{L}\p{M} '.\-]+$/u.test(raw)
}

export function validateContactForm(form, { requirePhoto = false } = {}) {
  const errors = {}
  const nombre = (form.nombre || '').trim()
  const apellido = (form.apellido || '').trim()
  const telefono = (form.telefono || '').trim()
  const email = (form.email || '').trim()

  if (!nombre) {
    errors.nombre = 'El nombre es obligatorio.'
  } else if (nombre.length > 100) {
    errors.nombre = 'El nombre no puede superar los 100 caracteres.'
  } else if (!isValidPersonName(nombre)) {
    errors.nombre = 'El nombre solo debe contener letras.'
  }

  if (apellido) {
    if (apellido.length > 100) {
      errors.apellido = 'El apellido no puede superar los 100 caracteres.'
    } else if (!isValidPersonName(apellido)) {
      errors.apellido = 'El apellido solo debe contener letras.'
    }
  }

  if (!telefono) {
    errors.telefono = 'El teléfono es obligatorio.'
  } else if (!isValidPhone(telefono)) {
    if (/[^0-9+\-() ]/.test(telefono)) {
      errors.telefono = 'El teléfono solo debe contener números y puede incluir +, espacios, - o ().'
    } else {
      errors.telefono = 'El teléfono debe tener entre 7 y 15 dígitos.'
    }
  }

  if (email && !isValidEmail(email)) errors.email = 'El correo no es válido.'
  if (requirePhoto && !form.foto) errors.foto = 'La foto es obligatoria.'
  if (form.foto && !isAllowedImageFile(form.foto)) errors.foto = 'La foto debe ser JPG, PNG o WEBP.'

  return errors
}

export function validateRegisterForm(form) {
  const errors = {}
  const nombre = (form.nombre_de_usuario || '').trim()
  const password = form.password || ''

  if (!nombre) {
    errors.nombre_de_usuario = 'El nombre de usuario es obligatorio.'
  } else if (nombre.length < 3) {
    errors.nombre_de_usuario = 'El nombre de usuario debe tener al menos 3 caracteres.'
  } else if (nombre.length > 50) {
    errors.nombre_de_usuario = 'El nombre de usuario no puede superar 50 caracteres.'
  } else if (!isValidUsername(nombre)) {
    errors.nombre_de_usuario = 'El usuario solo puede contener letras, números, punto, guion y guion bajo (sin espacios).'
  }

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

  if (!nombre) {
    errors.nombre_de_usuario = 'El nombre de usuario es obligatorio.'
  } else if (nombre.length < 3) {
    errors.nombre_de_usuario = 'El nombre de usuario debe tener al menos 3 caracteres.'
  } else if (nombre.length > 50) {
    errors.nombre_de_usuario = 'El nombre de usuario no puede superar 50 caracteres.'
  } else if (!isValidUsername(nombre)) {
    errors.nombre_de_usuario = 'El usuario solo puede contener letras, números, punto, guion y guion bajo (sin espacios).'
  }

  if (password && password.length < 6) errors.password = 'La contraseña debe tener al menos 6 caracteres.'
  if (form.foto && !isAllowedImageFile(form.foto)) errors.foto = 'La foto debe ser JPG, PNG o WEBP.'
  return errors
}
