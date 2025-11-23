/* eslint-disable no-useless-catch */
import { defineStore } from 'pinia'
import api from '@/services/api'

export const useNotificacionesStore = defineStore('notificaciones', {
  state: () => ({
    notificaciones: [],
    noLeidas: 0,
  }),

  actions: {
    async fetchNotificaciones() {
      try {
        const response = await api.get('/notificaciones')
        this.notificaciones = response.data
        return response.data
      } catch (error) {
        throw error
      }
    },

    async fetchNoLeidas() {
      try {
        const response = await api.get('/notificaciones/no-leidas')
        this.noLeidas = response.data.no_leidas
        return response.data
      } catch (error) {
        throw error
      }
    },

    async marcarLeida(id) {
      try {
        const response = await api.put(`/notificaciones/${id}/leer`)
        await this.fetchNotificaciones()
        await this.fetchNoLeidas()
        return response.data
      } catch (error) {
        throw error
      }
    },

    async marcarTodasLeidas() {
      try {
        const response = await api.put('/notificaciones/leer-todas')
        await this.fetchNotificaciones()
        await this.fetchNoLeidas()
        return response.data
      } catch (error) {
        throw error
      }
    },

    async eliminarNotificacion(id) {
      try {
        const response = await api.delete(`/notificaciones/${id}`)
        await this.fetchNotificaciones()
        await this.fetchNoLeidas()
        return response.data
      } catch (error) {
        throw error
      }
    },
  },
})
