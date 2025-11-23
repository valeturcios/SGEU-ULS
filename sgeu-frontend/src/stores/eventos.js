import { defineStore } from 'pinia'
import api from '@/services/api'

export const useEventosStore = defineStore('eventos', {
  state: () => ({
    eventos: [],
    eventoActual: null,
    misRegistros: [],
    misEventos: [],
    loading: false,
    filtros: {
      buscar: '',
      categoria: '',
      facultad: '',
      estado: 'activo'
    }
  }),

  getters: {
    eventosFiltrados: (state) => {
      let resultado = state.eventos

      if (state.filtros.categoria) {
        resultado = resultado.filter(e => e.categoria === state.filtros.categoria)
      }

      if (state.filtros.facultad) {
        resultado = resultado.filter(e => e.facultad === state.filtros.facultad)
      }

      if (state.filtros.buscar) {
        const buscar = state.filtros.buscar.toLowerCase()
        resultado = resultado.filter(e =>
          e.titulo?.toLowerCase().includes(buscar) ||
          e.descripcion?.toLowerCase().includes(buscar)
        )
      }

      return resultado
    }
  },

  actions: {
    async fetchEventos() {
      this.loading = true
      try {
        const params = {}

        if (this.filtros.categoria) params.categoria = this.filtros.categoria
        if (this.filtros.facultad) params.facultad = this.filtros.facultad
        if (this.filtros.estado) params.estado = this.filtros.estado
        if (this.filtros.buscar) params.buscar = this.filtros.buscar

        const response = await api.get('/eventos', { params })
        this.eventos = response.data
      } catch (error) {
        console.error('Error al cargar eventos:', error)
        throw error
      } finally {
        this.loading = false
      }
    },

    async fetchEvento(id) {
      this.loading = true
      try {
        const response = await api.get(`/eventos/${id}`)
        this.eventoActual = response.data
        return response.data
      } catch (error) {
        console.error('Error al cargar evento:', error)
        throw error
      } finally {
        this.loading = false
      }
    },
async crearEvento(eventoData) {
  const formData = new FormData()

  // Agregar todos los campos al FormData
  Object.keys(eventoData).forEach(key => {
    if (eventoData[key] !== null && eventoData[key] !== undefined) {
      if (key === 'imagen_principal' && eventoData[key]) {
        console.log('📸 Agregando imagen:', eventoData[key])
        console.log('📸 Tipo:', eventoData[key].constructor.name)
        console.log('📸 Tamaño:', eventoData[key].size)
        formData.append(key, eventoData[key])
      } else if (key !== 'imagen_principal') {
        formData.append(key, eventoData[key])
      }
    }
  })

  // 🔍 DEBUG: Ver qué hay en el FormData
  console.log('=== FormData a enviar ===')
  for (let pair of formData.entries()) {
    console.log(pair[0], pair[1])
  }

  try {
    const response = await api.post('/eventos', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    })

    // 🔍 DEBUG: Ver qué retorna el backend
    console.log('=== Respuesta del backend ===')
    console.log('Evento:', response.data.evento)
    console.log('imagen_principal:', response.data.evento.imagen_principal)
    console.log('imagen_url:', response.data.evento.imagen_url)
    console.log('Debug info:', response.data.debug)

    await this.fetchEventos()
    return response.data
  } catch (error) {
    console.error('❌ Error al crear evento:', error)
    console.error('❌ Response:', error.response?.data)
    throw error
  }
},

    async actualizarEvento(id, eventoData) {
      const formData = new FormData()

      Object.keys(eventoData).forEach(key => {
        if (eventoData[key] !== null && eventoData[key] !== undefined) {
          if (key === 'imagen_principal' && eventoData[key] instanceof File) {
            formData.append(key, eventoData[key])
          } else if (key !== 'imagen_principal') {
            formData.append(key, eventoData[key])
          }
        }
      })

      try {
        // Usar POST con _method para simular PUT (por FormData)
        formData.append('_method', 'PUT')
        const response = await api.post(`/eventos/${id}`, formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        })

        await this.fetchEventos()
        return response.data
      } catch (error) {
        console.error('Error al actualizar evento:', error)
        throw error
      }
    },

    async eliminarEvento(id) {
      try {
        await api.delete(`/eventos/${id}`)
        await this.fetchEventos()
        await this.fetchMisEventos()
      } catch (error) {
        console.error('Error al eliminar evento:', error)
        throw error
      }
    },

    async registrarEvento(eventoId) {
      try {
        const response = await api.post(`/eventos/${eventoId}/registrar`)
        await this.fetchMisRegistros()
        await this.fetchEvento(eventoId)
        return response.data
      } catch (error) {
        console.error('Error al registrarse:', error)
        throw error
      }
    },

    async cancelarRegistro(eventoId) {
      try {
        await api.delete(`/eventos/${eventoId}/cancelar-registro`)
        await this.fetchMisRegistros()
        await this.fetchEvento(eventoId)
      } catch (error) {
        console.error('Error al cancelar registro:', error)
        throw error
      }
    },

    async fetchMisRegistros() {
      try {
        const response = await api.get('/mis-registros')
        this.misRegistros = response.data
      } catch (error) {
        console.error('Error al cargar mis registros:', error)
        throw error
      }
    },

    async fetchMisEventos() {
      try {
        const response = await api.get('/mis-eventos')
        this.misEventos = response.data
      } catch (error) {
        console.error('Error al cargar mis eventos:', error)
        throw error
      }
    },

    setFiltro(nombre, valor) {
      this.filtros[nombre] = valor
    },

    limpiarFiltros() {
      this.filtros = {
        buscar: '',
        categoria: '',
        facultad: '',
        estado: 'activo'
      }
    }
  }
})
