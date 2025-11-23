import { defineStore } from 'pinia'
import api from '@/services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user') || 'null'),
    token: localStorage.getItem('token') || null,
    loading: false
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isOrganizador: (state) => state.user?.tipo_usuario === 'organizador',
    isEstudiante: (state) => state.user?.tipo_usuario === 'estudiante',
    isAdministrador: (state) => state.user?.tipo_usuario === 'administrador'
  },

  actions: {
    async login(credentials) {
      this.loading = true
      try {
        const response = await api.post('/auth/login', credentials)

        this.token = response.data.token
        this.user = response.data.usuario

        localStorage.setItem('token', this.token)
        localStorage.setItem('user', JSON.stringify(this.user))

        return response.data
      } catch (error) {
        this.logout()
        throw error
      } finally {
        this.loading = false
      }
    },

    async registro(userData) {
      this.loading = true
      try {
        const response = await api.post('/auth/registro', userData)

        this.token = response.data.token
        this.user = response.data.usuario

        localStorage.setItem('token', this.token)
        localStorage.setItem('user', JSON.stringify(this.user))

        return response.data
      } catch (error) {
        throw error
      } finally {
        this.loading = false
      }
    },

    async logout() {
      try {
        if (this.token) {
          await api.post('/auth/logout')
        }
      } catch (error) {
        console.error('Error al cerrar sesión:', error)
      } finally {
        this.user = null
        this.token = null
        localStorage.removeItem('token')
        localStorage.removeItem('user')
      }
    },

    async checkAuth() {
      if (!this.token) return false

      try {
        const response = await api.get('/auth/me')
        this.user = response.data.usuario
        localStorage.setItem('user', JSON.stringify(this.user))
        return true
      } catch (error) {
        this.logout()
        return false
      }
    }
  }
})
