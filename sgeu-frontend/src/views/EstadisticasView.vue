<template>
  <div>
    <h1 class="text-h4 font-weight-bold mb-6">Estadísticas</h1>

    <!-- Cards de resumen -->
    <v-row class="mb-6">
      <v-col cols="12" sm="6" md="3">
        <v-card color="primary" variant="flat">
          <v-card-text class="text-center text-white">
            <v-icon size="48" class="mb-2">mdi-calendar</v-icon>
            <div class="text-h3 font-weight-bold">{{ estadisticas.total_eventos || 0 }}</div>
            <div class="text-subtitle-1">Total Eventos</div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" md="3">
        <v-card color="success" variant="flat">
          <v-card-text class="text-center text-white">
            <v-icon size="48" class="mb-2">mdi-calendar-check</v-icon>
            <div class="text-h3 font-weight-bold">{{ estadisticas.eventos_activos || 0 }}</div>
            <div class="text-subtitle-1">Eventos Activos</div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" md="3">
        <v-card color="info" variant="flat">
          <v-card-text class="text-center text-white">
            <v-icon size="48" class="mb-2">mdi-account-group</v-icon>
            <div class="text-h3 font-weight-bold">{{ estadisticas.total_registros || 0 }}</div>
            <div class="text-subtitle-1">Registros Totales</div>
          </v-card-text>
        </v-card>
      </v-col>

      <v-col cols="12" sm="6" md="3">
        <v-card color="secondary" variant="flat">
          <v-card-text class="text-center text-white">
            <v-icon size="48" class="mb-2">mdi-account</v-icon>
            <div class="text-h3 font-weight-bold">{{ estadisticas.total_usuarios || 0 }}</div>
            <div class="text-subtitle-1">Usuarios</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Eventos por categoría -->
    <v-row>
      <v-col cols="12" md="6">
        <v-card>
          <v-card-title class="d-flex align-center">
            <v-icon class="mr-2">mdi-chart-pie</v-icon>
            Eventos por Categoría
          </v-card-title>
          <v-card-text>
            <v-list>
              <v-list-item
                v-for="cat in estadisticas.eventos_por_categoria"
                :key="cat._id"
              >
                <template v-slot:prepend>
                  <v-avatar :color="getCategoriaColor(cat._id)">
                    <v-icon color="white">{{ getCategoriaIcon(cat._id) }}</v-icon>
                  </v-avatar>
                </template>

                <v-list-item-title class="font-weight-bold">
                  {{ cat._id || 'Sin categoría' }}
                </v-list-item-title>

                <template v-slot:append>
                  <v-chip :color="getCategoriaColor(cat._id)">
                    {{ cat.total }}
                  </v-chip>
                </template>
              </v-list-item>
            </v-list>
          </v-card-text>
        </v-card>
      </v-col>

      <!-- Eventos próximos -->
      <v-col cols="12" md="6">
        <v-card>
          <v-card-title class="d-flex align-center">
            <v-icon class="mr-2">mdi-calendar-clock</v-icon>
            Próximos Eventos
          </v-card-title>
          <v-card-text>
            <v-list v-if="estadisticas.eventos_proximos && estadisticas.eventos_proximos.length > 0">
              <v-list-item
                v-for="evento in estadisticas.eventos_proximos"
                :key="evento.id"
                :to="`/eventos/${evento.id}`"
              >
                <template v-slot:prepend>
                  <v-avatar color="primary">
                    <v-icon color="white">mdi-calendar</v-icon>
                  </v-avatar>
                </template>

                <v-list-item-title class="font-weight-bold">
                  {{ evento.titulo }}
                </v-list-item-title>
                <v-list-item-subtitle>
                  {{ formatFecha(evento.fecha_inicio) }}
                </v-list-item-subtitle>

                <template v-slot:append>
                  <v-chip size="small" color="success">
                    {{ evento.cupos_disponibles }} cupos
                  </v-chip>
                </template>
              </v-list-item>
            </v-list>

            <div v-else class="text-center text-grey pa-4">
              No hay eventos próximos
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <!-- Eventos populares -->
      <v-col cols="12">
        <v-card>
          <v-card-title class="d-flex align-center">
            <v-icon class="mr-2">mdi-trophy</v-icon>
            Eventos Más Populares
          </v-card-title>
          <v-card-text>
            <v-row>
              <v-col
                v-for="(evento, index) in estadisticas.eventos_populares"
                :key="evento.id"
                cols="12"
                md="4"
              >
                <v-card variant="outlined" hover @click="$router.push(`/eventos/${evento.id}`)">
                  <v-img
                    :src="getImagenEvento(evento)"
                    height="150"
                    cover
                  >
                    <div class="pa-3">
                      <v-chip color="warning" size="small">
                        <v-icon start size="small">mdi-star</v-icon>
                        #{{ index + 1 }}
                      </v-chip>
                    </div>
                  </v-img>

                  <v-card-text>
                    <h4 class="text-subtitle-1 font-weight-bold mb-2">
                      {{ evento.titulo }}
                    </h4>

                    <div class="d-flex align-center justify-space-between">
                      <div>
                        <v-icon size="small" color="primary">mdi-account-group</v-icon>
                        <span class="text-body-2 ml-1">{{ evento.registros_count }} registros</span>
                      </div>
                      <v-chip size="small" :color="getCategoriaColor(evento.categoria)">
                        {{ evento.categoria }}
                      </v-chip>
                    </div>
                  </v-card-text>
                </v-card>
              </v-col>
            </v-row>

            <div v-if="!estadisticas.eventos_populares || estadisticas.eventos_populares.length === 0"
                 class="text-center text-grey pa-4">
              No hay datos disponibles
            </div>
          </v-card-text>
        </v-card>
      </v-col>

      <!-- Eventos por mes (gráfico simulado) -->
      <v-col cols="12">
        <v-card>
          <v-card-title class="d-flex align-center">
            <v-icon class="mr-2">mdi-chart-bar</v-icon>
            Eventos por Mes ({{ new Date().getFullYear() }})
          </v-card-title>
          <v-card-text>
            <v-row>
              <v-col
                v-for="mes in estadisticas.eventos_por_mes"
                :key="mes.mes"
                cols="6"
                sm="4"
                md="2"
              >
                <v-card variant="tonal" color="primary">
                  <v-card-text class="text-center">
                    <div class="text-h4 font-weight-bold">{{ mes.total }}</div>
                    <div class="text-caption">{{ getMesNombre(mes.mes) }}</div>
                  </v-card-text>
                </v-card>
              </v-col>
            </v-row>

            <div v-if="!estadisticas.eventos_por_mes || estadisticas.eventos_por_mes.length === 0"
                 class="text-center text-grey pa-4">
              No hay datos para este año
            </div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" :timeout="3000">
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'
import { format } from 'date-fns'
import { es } from 'date-fns/locale'

const estadisticas = ref({})
const snackbar = ref({ show: false, text: '', color: 'success' })

const meses = [
  'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
  'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
]

const getCategoriaColor = (categoria) => {
  const colors = {
    academico: 'blue',
    cultural: 'purple',
    deportivo: 'green',
    social: 'orange'
  }
  return colors[categoria] || 'grey'
}

const getCategoriaIcon = (categoria) => {
  const icons = {
    academico: 'mdi-school',
    cultural: 'mdi-palette',
    deportivo: 'mdi-soccer',
    social: 'mdi-account-group'
  }
  return icons[categoria] || 'mdi-tag'
}

const getMesNombre = (mes) => {
  return meses[mes - 1] || 'Desconocido'
}

const getImagenEvento = (evento) => {
  if (evento.imagen_principal) {
    return `http://localhost:8000/storage/${evento.imagen_principal}`
  }
  return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400'
}

const formatFecha = (fecha) => {
  return format(new Date(fecha), "d 'de' MMMM, HH:mm", { locale: es })
}

const fetchEstadisticas = async () => {
  try {
    const response = await api.get('/estadisticas')
    estadisticas.value = response.data
  } catch (error) {
    console.error('Error al cargar estadísticas:', error)
    snackbar.value = {
      show: true,
      text: 'Error al cargar estadísticas',
      color: 'error'
    }
  }
}

onMounted(() => {
  fetchEstadisticas()
})
</script>
