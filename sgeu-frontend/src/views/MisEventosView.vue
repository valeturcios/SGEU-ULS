<template>
  <div>
    <h1 class="text-h4 font-weight-bold mb-6">Mis Eventos</h1>

    <v-tabs v-model="tab" color="primary" class="mb-6">
      <v-tab value="registrados">
        <v-icon start>mdi-calendar-check</v-icon>
        Eventos Registrados
      </v-tab>
      <v-tab value="organizados" v-if="authStore.isOrganizador">
        <v-icon start>mdi-account-cog</v-icon>
        Eventos Organizados
      </v-tab>
    </v-tabs>

    <!-- AGREGAR AQUÍ EL V-WINDOW -->
    <v-window v-model="tab">
      <!-- Eventos Registrados -->
      <v-window-item value="registrados">
        <v-progress-circular v-if="loading" indeterminate class="d-block mx-auto" />

        <v-row v-else-if="eventosStore.misRegistros.length > 0">
          <v-col
            v-for="registro in eventosStore.misRegistros"
            :key="registro.id"
            cols="12"
            md="6"
            lg="4"
          >
            <v-card hover @click="$router.push(`/eventos/${registro.evento.id}`)">
              <v-img
                :src="getImagenEvento(registro.evento)"
                height="200"
                cover
              >
                <div class="pa-3">
                  <v-chip color="success" size="small">
                    <v-icon start size="small">mdi-check-circle</v-icon>
                    Registrado
                  </v-chip>
                </div>
              </v-img>

              <v-card-text>
                <h3 class="text-h6 font-weight-bold mb-2">{{ registro.evento.titulo }}</h3>

                <div class="d-flex flex-column gap-2">
                  <div class="d-flex align-center text-body-2">
                    <v-icon size="20" color="primary" class="mr-2">mdi-clock-outline</v-icon>
                    <span>{{ formatFecha(registro.evento.fecha_inicio) }}</span>
                  </div>

                  <div class="d-flex align-center text-body-2">
                    <v-icon size="20" color="primary" class="mr-2">mdi-map-marker</v-icon>
                    <span>{{ registro.evento.ubicacion }}</span>
                  </div>
                </div>
              </v-card-text>

              <v-card-actions>
                <v-btn color="primary" variant="text" :to="`/eventos/${registro.evento.id}`">
                  Ver Detalles
                </v-btn>
                <v-spacer />
                <v-btn color="error" variant="text" @click.stop="cancelarRegistro(registro.evento.id)">
                  Cancelar
                </v-btn>
              </v-card-actions>
            </v-card>
          </v-col>
        </v-row>

        <v-card v-else class="text-center py-12">
          <v-icon size="64" color="grey-lighten-1">mdi-calendar-remove</v-icon>
          <h3 class="text-h6 mt-4 text-grey-darken-1">No tienes eventos registrados</h3>
          <p class="text-grey mb-4">Explora los eventos disponibles y regístrate</p>
          <v-btn color="primary" to="/">Explorar Eventos</v-btn>
        </v-card>
      </v-window-item>

      <!-- Eventos Organizados agrupados por carrera -->
      <v-window-item value="organizados">
        <v-progress-circular v-if="loading" indeterminate class="d-block mx-auto" />

        <div v-else>
          <!-- Mostrar grupos de eventos por carrera -->
          <template v-if="Object.keys(eventosPorCarrera).length > 0">
            <div v-for="(eventos, carrera) in eventosPorCarrera" :key="carrera" class="mb-10">
              <h2 class="text-h5 font-weight-bold mb-4 text-primary">
                {{ carrera }}
              </h2>

              <v-row>
                <v-col
                  v-for="evento in eventos"
                  :key="evento.id"
                  cols="12"
                  md="6"
                  lg="4"
                >
                  <v-card hover>
                    <v-img
                      :src="getImagenEvento(evento)"
                      height="180"
                      cover
                    >
                      <v-chip
                        color="primary"
                        size="small"
                        class="ma-2"
                        variant="flat"
                      >
                        {{ evento.categoria }}
                      </v-chip>
                    </v-img>

                    <v-card-text>
                      <h3 class="text-h6 font-weight-bold mb-2">{{ evento.titulo }}</h3>

                      <p class="text-body-2 text-grey-darken-1 mb-2">{{ evento.descripcion }}</p>

                      <div class="d-flex align-center text-body-2 mb-1">
                        <v-icon size="18" color="primary" class="mr-2">mdi-clock-outline</v-icon>
                        {{ formatFecha(evento.fecha_inicio) }}
                      </div>
                      <div class="d-flex align-center text-body-2">
                        <v-icon size="18" color="primary" class="mr-2">mdi-map-marker</v-icon>
                        {{ evento.ubicacion }}
                      </div>
                    </v-card-text>

                    <v-card-actions>
                      <v-btn color="primary" variant="text" :to="`/eventos/${evento.id}`">
                        Ver
                      </v-btn>
                      <v-btn color="info" variant="text" :to="`/editar-evento/${evento.id}`">
                        Editar
                      </v-btn>
                      <v-spacer />
                      <v-btn color="error" variant="text" @click="eliminarEvento(evento.id)">
                        Eliminar
                      </v-btn>
                    </v-card-actions>
                  </v-card>
                </v-col>
              </v-row>
            </div>
          </template>

          <v-card v-else class="text-center py-12">
            <v-icon size="64" color="grey-lighten-1">mdi-calendar-remove</v-icon>
            <h3 class="text-h6 mt-4 text-grey-darken-1">No has organizado eventos</h3>
            <p class="text-grey mb-4">Crea tu primer evento y compártelo con la comunidad</p>
            <v-btn color="primary" to="/crear-evento">Crear Evento</v-btn>
          </v-card>
        </div>
      </v-window-item>
    </v-window>
    <!-- CERRAR AQUÍ EL V-WINDOW -->

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" :timeout="3000">
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useEventosStore } from '@/stores/eventos'
import { useAuthStore } from '@/stores/auth'
import { format } from 'date-fns'
import { es } from 'date-fns/locale'

const eventosStore = useEventosStore()
const authStore = useAuthStore()

const tab = ref('registrados') // Inicializar con un valor por defecto
const loading = ref(false)
const snackbar = ref({ show: false, text: '', color: 'success' })

const eventosHistorial = computed(() => {
  return eventosStore.misRegistros.filter(r => {
    const fechaEvento = new Date(r.evento.fecha_fin)
    return fechaEvento < new Date()
  })
})

// Agrupar eventos por carrera
const eventosPorCarrera = computed(() => {
  const grupos = {}

  eventosStore.misEventos.forEach(evento => {
    const carrera = evento.carrera || 'General'
    if (!grupos[carrera]) grupos[carrera] = []
    grupos[carrera].push(evento)
  })

  return grupos
})

const getImagenEvento = (evento) => {
  if (evento.imagen_principal) {
    return `http://localhost:8000/storage/${evento.imagen_principal}`
  }
  return 'https://img.freepik.com/foto-gratis/hileras-cultivos-agricolas-campo_181624-29934.jpg?semt=ais_hybrid&w=740&q=80'
}

const getCategoriaColor = (categoria) => {
  const colors = {
    academico: 'blue',
    cultural: 'purple',
    deportivo: 'green',
    social: 'orange'
  }
  return colors[categoria] || 'grey'
}

const getEstadoColor = (estado) => {
  const colors = {
    activo: 'success',
    cancelado: 'error',
    finalizado: 'grey'
  }
  return colors[estado] || 'grey'
}

const formatFecha = (fecha) => {
  try {
    if (!fecha) return 'Fecha no disponible'
    return format(new Date(fecha), "d 'de' MMMM, HH:mm", { locale: es })
  } catch (error) {
    console.error('Error al formatear fecha:', error)
    return 'Fecha inválida'
  }
}

const formatFechaCorta = (fecha) => {
  try {
    if (!fecha) return 'Fecha no disponible'
    return format(new Date(fecha), "d MMM yyyy", { locale: es })
  } catch (error) {
    console.error('Error al formatear fecha corta:', error)
    return 'Fecha inválida'
  }
}

const cancelarRegistro = async (eventoId) => {
  try {
    await eventosStore.cancelarRegistro(eventoId)
    snackbar.value = { show: true, text: 'Registro cancelado', color: 'success' }
    await cargarDatos()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al cancelar',
      color: 'error'
    }
  }
}

const eliminarEvento = async (eventoId) => {
  if (!confirm('¿Estás seguro de eliminar este evento?')) return

  try {
    await eventosStore.eliminarEvento(eventoId)
    snackbar.value = { show: true, text: 'Evento eliminado', color: 'success' }
    await cargarDatos()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al eliminar',
      color: 'error'
    }
  }
}

const cargarDatos = async () => {
  loading.value = true
  try {
    await eventosStore.fetchMisRegistros()
    if (authStore.isOrganizador) {
      await eventosStore.fetchMisEventos()
    }
  } catch (error) {
    console.error('Error al cargar datos:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  cargarDatos()
})
</script>

<style scoped>
.gap-2 {
  gap: 8px;
}
</style>
