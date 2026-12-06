import { defineStore } from 'pinia'
import { clearSession, getStoredToken, getStoredUser, setSession } from '../config/api'
import { getPerfil, login as loginApi, logout as logoutApi, register as registerApi, updatePerfil as updatePerfilApi } from '../services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    token: getStoredToken(),
    user: getStoredUser()
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.token)
  },
  actions: {
    persist() {
      setSession(this.token, this.user)
    },
    setSessionFromAuth(payload) {
      this.token = payload?.token || ''
      this.user = payload?.usuario || null
      this.persist()
    },
    clearSessionLocal() {
      this.token = ''
      this.user = null
      clearSession()
    },
    async login(credentials) {
      const data = await loginApi(credentials)
      this.setSessionFromAuth(data)
      return data
    },
    async register(formData) {
      return registerApi(formData)
    },
    async fetchProfile() {
      const data = await getPerfil()
      if (data && data.data) {
        this.user = data.data
        this.persist()
      }
      return data
    },
    async updateProfile(formData) {
      const data = await updatePerfilApi(formData)
      await this.fetchProfile()
      return data
    },
    async logout() {
      try {
        if (this.token) {
          await logoutApi()
        }
      } catch (error) {
        if (!error || error.status !== 401) {
          // Ignore network/logout errors and still clear local session.
        }
      } finally {
        this.clearSessionLocal()
      }
    },
    handleUnauthorized() {
      this.clearSessionLocal()
    }
  }
})
