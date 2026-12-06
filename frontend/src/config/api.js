let cachedApiUrl = null

export async function getApiUrl() {
  if (cachedApiUrl) return cachedApiUrl
  const response = await fetch('./config.json')
  if (!response.ok) {
    throw new Error('No se pudo cargar la configuración de la API.')
  }
  const config = await response.json()
  if (!config || typeof config.API_URL !== 'string' || !config.API_URL.trim()) {
    throw new Error('La configuración API_URL no es válida.')
  }
  cachedApiUrl = config.API_URL.replace(/\/+$/, '')
  return cachedApiUrl
}

export function clearApiUrlCache() {
  cachedApiUrl = null
}

export function getStoredToken() {
  return localStorage.getItem('token') || ''
}

export function getStoredUser() {
  const raw = localStorage.getItem('user')
  if (!raw) return null
  try {
    return JSON.parse(raw)
  } catch {
    return null
  }
}

export function setSession(token, user) {
  localStorage.setItem('token', token || '')
  localStorage.setItem('user', JSON.stringify(user || null))
}

export function clearSession() {
  localStorage.removeItem('token')
  localStorage.removeItem('user')
}

function buildUrl(baseUrl, path) {
  const cleanPath = path.startsWith('/') ? path : `/${path}`
  return `${baseUrl}${cleanPath}`
}

export async function apiRequest(path, { method = 'GET', body, auth = false, isFormData = false } = {}) {
  const baseUrl = await getApiUrl()
  const headers = {}

  if (!isFormData) {
    headers['Accept'] = 'application/json'
  } else {
    headers['Accept'] = 'application/json'
  }

  if (body && !isFormData) {
    headers['Content-Type'] = 'application/json'
  }

  if (auth) {
    const token = getStoredToken()
    if (token) {
      headers['Authorization'] = `Bearer ${token}`
    }
  }

  let response
  try {
    response = await fetch(buildUrl(baseUrl, path), {
      method,
      headers,
      body: body ? (isFormData ? body : JSON.stringify(body)) : undefined
    })
  } catch {
    throw { status: 0, message: 'No se pudo conectar con el servidor.', data: null }
  }

  let data = null
  const contentType = response.headers.get('content-type') || ''
  if (contentType.includes('application/json')) {
    try {
      data = await response.json()
    } catch {
      data = null
    }
  } else {
    const text = await response.text()
    data = text ? { success: false, message: text } : null
  }

  if (!response.ok) {
    const message = (data && data.message) || 'Ocurrió un error en la solicitud.'
    const error = { status: response.status, message, data }
    throw error
  }

  return data
}
