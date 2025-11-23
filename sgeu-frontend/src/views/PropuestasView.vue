<template>
  <div>
    <div class="d-flex justify-space-between align-center mb-6">
      <div>
        <h1 class="text-h4 font-weight-bold">Propuestas de Eventos</h1>
        <p class="text-subtitle-1 text-grey-darken-1">
          {{ authStore.isOrganizador
            ? 'Gestiona y aprueba las propuestas enviadas por los estudiantes'
            : 'Propón nuevos eventos para enriquecer la comunidad universitaria' }}
        </p>
      </div>
      <v-btn
        v-if="!authStore.isOrganizador"
        color="primary"
        prepend-icon="mdi-plus"
        size="large"
        @click="dialogCrear = true"
      >
        Nueva Propuesta
      </v-btn>
    </div>

    <!-- Estadísticas solo para organizador -->
    <v-row v-if="authStore.isOrganizador" class="mb-6">
      <v-col cols="6" sm="3" v-for="(valor, key) in estadisticas" :key="key">
        <v-card :color="getStatColor(key)" variant="flat">
          <v-card-text class="text-center text-white">
            <div class="text-h3 font-weight-bold">{{ valor || 0 }}</div>
            <div class="text-subtitle-2 text-capitalize">{{ key }}</div>
          </v-card-text>
        </v-card>
      </v-col>
    </v-row>

    <!-- Filtros -->
    <v-card class="mb-6 pa-4" elevation="2">
      <v-chip-group v-model="filtroEstado" selected-class="text-white" mandatory @update:model-value="cargarPropuestas">
        <v-chip value="todas" color="grey">
          Todas
          <v-avatar end color="white" size="20">
            <span class="text-caption text-grey">{{ propuestas.length }}</span>
          </v-avatar>
        </v-chip>
        <v-chip v-for="estado in ['pendiente', 'aprobada', 'rechazada']" :key="estado" :value="estado" :color="getEstadoColor(estado)">
          <v-icon start size="small">{{ getEstadoIcon(estado) }}</v-icon>
          {{ estado.charAt(0).toUpperCase() + estado.slice(1) }}
          <v-avatar end color="white" size="20">
            <span class="text-caption" :class="`text-${getEstadoColor(estado)}`">{{ contarPorEstado(estado) }}</span>
          </v-avatar>
        </v-chip>
      </v-chip-group>
    </v-card>

    <!-- Loading -->
    <v-progress-circular v-if="loading" indeterminate class="d-block mx-auto" size="64" color="primary" />

    <!-- Lista de Propuestas -->
    <v-row v-else-if="propuestasFiltradas.length > 0">
      <v-col v-for="propuesta in propuestasFiltradas" :key="propuesta.id" cols="12">
        <v-card elevation="3" class="hover-lift">
          <v-card-text>
            <div class="d-flex justify-space-between align-start mb-3">
              <div class="flex-grow-1">
                <div class="d-flex align-center gap-2 mb-3">
                  <h3 class="text-h6 font-weight-bold">{{ propuesta.titulo }}</h3>
                  <v-chip :color="getEstadoColor(propuesta.estado)" size="small">
                    <v-icon start size="small">{{ getEstadoIcon(propuesta.estado) }}</v-icon>
                    {{ propuesta.estado }}
                  </v-chip>
                  <v-chip
                    :color="getCategoriaColor(propuesta.categoria)"
                    size="small"
                    variant="outlined"
                  >
                    <v-icon start size="small">{{ getCategoriaIcon(propuesta.categoria) }}</v-icon>
                    {{ propuesta.categoria }}
                  </v-chip>
                </div>

                <p class="text-body-1 text-grey-darken-1 mb-3">
                  {{ propuesta.descripcion }}
                </p>

                <div class="d-flex align-center gap-4 text-caption text-grey flex-wrap">
                  <div class="d-flex align-center">
                    <v-icon size="16" class="mr-1">mdi-account</v-icon>
                    <span>{{ propuesta.proponente?.nombre }} {{ propuesta.proponente?.apellido }}</span>
                  </div>
                  <div class="d-flex align-center">
                    <v-icon size="16" class="mr-1">mdi-clock</v-icon>
                    <span>{{ formatFecha(propuesta.created_at) }}</span>
                  </div>
                  <div class="d-flex align-center">
                    <v-icon size="16" class="mr-1">mdi-email</v-icon>
                    <span>{{ propuesta.proponente?.correo }}</span>
                  </div>
                </div>

                <!-- Comentarios del organizador -->
                <v-alert
                  v-if="propuesta.comentarios_admin"
                  :type="propuesta.estado === 'aprobada' ? 'success' : 'error'"
                  variant="tonal"
                  class="mt-4"
                >
                  <v-alert-title>
                    <v-icon start>{{ propuesta.estado === 'aprobada' ? 'mdi-check-circle' : 'mdi-information' }}</v-icon>
                    Respuesta del Organizador
                  </v-alert-title>
                  {{ propuesta.comentarios_admin }}
                </v-alert>
              </div>
            </div>
          </v-card-text>

          <v-card-actions
            v-if="authStore.isOrganizador && propuesta.estado === 'pendiente'"
            class="pa-4 pt-0"
          >
            <v-btn
              color="success"
              variant="elevated"
              prepend-icon="mdi-check"
              @click="abrirDialogoRespuesta(propuesta, 'aprobada')"
            >
              Aprobar
            </v-btn>
            <v-btn
              color="error"
              variant="elevated"
              prepend-icon="mdi-close"
              @click="abrirDialogoRespuesta(propuesta, 'rechazada')"
            >
              Rechazar
            </v-btn>
            <v-spacer />
            <v-btn
              color="grey"
              variant="text"
              icon="mdi-delete"
              @click="eliminarPropuesta(propuesta.id)"
            />
          </v-card-actions>
        </v-card>
      </v-col>
    </v-row>

    <!-- Sin propuestas -->
    <v-card v-else class="text-center py-12" elevation="0">
      <v-icon size="80" color="grey-lighten-1">mdi-file-document-outline</v-icon>
      <h3 class="text-h5 mt-4 text-grey-darken-1">No hay propuestas</h3>
      <p class="text-grey mb-4">
        {{ filtroEstado === 'todas' ? 'Sé el primero en proponer un evento' : `No hay propuestas ${filtroEstado}s` }}
      </p>
      <v-btn
        v-if="!authStore.isOrganizador"
        color="primary"
        size="large"
        @click="dialogCrear = true"
        prepend-icon="mdi-plus"
      >
        Nueva Propuesta
      </v-btn>
    </v-card>

    <!-- Dialogs -->
    <DialogCrearPropuesta
      v-model="dialogCrear"
      :enviando="enviando"
      @guardar="crearPropuesta"
      @cerrar="cerrarDialogoCrear"
    />
    <DialogResponderPropuesta
      v-model="dialogRespuesta"
      :form="respuestaForm"
      :enviando="enviando"
      @confirmar="responderPropuesta"
    />

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" :timeout="3000">
      <v-icon start>{{ snackbar.icon }}</v-icon>
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import api from '@/services/api'
import { format } from 'date-fns'
import { es } from 'date-fns/locale'
import DialogCrearPropuesta from '@/components/DialogCrearPropuesta.vue'
import DialogResponderPropuesta from '@/components/DialogResponderPropuesta.vue'

const authStore = useAuthStore()

const propuestas = ref([])
const estadisticas = ref({})
const loading = ref(false)
const enviando = ref(false)
const dialogCrear = ref(false)
const dialogRespuesta = ref(false)
const filtroEstado = ref('todas')
const snackbar = ref({ show: false, text: '', color: 'success', icon: 'mdi-check' })

const respuestaForm = ref({
  propuestaId: null,
  estado: '',
  comentarios: ''
})

// Computed
const propuestasFiltradas = computed(() => {
  if (filtroEstado.value === 'todas') return propuestas.value
  return propuestas.value.filter(p => p.estado === filtroEstado.value)
})

// Funciones de UI
const getStatColor = (key) => ({
  total: 'info',
  pendientes: 'warning',
  aprobadas: 'success',
  rechazadas: 'error'
}[key] || 'grey')

const getEstadoColor = (estado) => ({
  pendiente: 'warning',
  aprobada: 'success',
  rechazada: 'error'
}[estado])

const getEstadoIcon = (estado) => ({
  pendiente: 'mdi-clock-alert',
  aprobada: 'mdi-check-circle',
  rechazada: 'mdi-close-circle'
}[estado])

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

const contarPorEstado = (estado) => {
  return propuestas.value.filter(p => p.estado === estado).length
}

const formatFecha = (fecha) => {
  try {
    return format(new Date(fecha), "d 'de' MMMM, yyyy", { locale: es })
  } catch {
    return 'Fecha inválida'
  }
}

// Cargar datos
const cargarPropuestas = async () => {
  loading.value = true
  try {
    const res = await api.get('/propuestas')
    propuestas.value = res.data
  } catch (error) {
    snackbar.value = {
      show: true,
      text: 'Error al cargar propuestas',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  } finally {
    loading.value = false
  }
}

const cargarEstadisticas = async () => {
  if (!authStore.isOrganizador) return
  try {
    const res = await api.get('/propuestas/estadisticas')
    estadisticas.value = res.data
  } catch (error) {
    console.error('Error al cargar estadísticas:', error)
  }
}

// CRUD
const crearPropuesta = async (datos) => {
  enviando.value = true
  try {
    await api.post('/propuestas', datos)
    snackbar.value = {
      show: true,
      text: '¡Propuesta enviada exitosamente!',
      color: 'success',
      icon: 'mdi-check-circle'
    }
    dialogCrear.value = false
    await cargarPropuestas()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al crear propuesta',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  } finally {
    enviando.value = false
  }
}

const abrirDialogoRespuesta = (propuesta, estado) => {
  respuestaForm.value = {
    propuestaId: propuesta.id,
    estado: estado,
    comentarios: ''
  }
  dialogRespuesta.value = true
}

const responderPropuesta = async () => {
  enviando.value = true
  try {
    await api.put(`/propuestas/${respuestaForm.value.propuestaId}`, {
      estado: respuestaForm.value.estado,
      comentarios_admin: respuestaForm.value.comentarios
    })

    snackbar.value = {
      show: true,
      text: `Propuesta ${respuestaForm.value.estado} exitosamente`,
      color: 'success',
      icon: 'mdi-check-circle'
    }

    dialogRespuesta.value = false
    await cargarPropuestas()
    await cargarEstadisticas()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al responder propuesta',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  } finally {
    enviando.value = false
  }
}

const eliminarPropuesta = async (id) => {
  if (!confirm('¿Estás seguro de eliminar esta propuesta?')) return

  try {
    await api.delete(`/propuestas/${id}`)
    snackbar.value = {
      show: true,
      text: 'Propuesta eliminada',
      color: 'success',
      icon: 'mdi-check'
    }
    await cargarPropuestas()
    await cargarEstadisticas()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: 'Error al eliminar propuesta',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  }
}

const cerrarDialogoCrear = () => {
  dialogCrear.value = false
}

onMounted(() => {
  cargarPropuestas()
  cargarEstadisticas()
})
</script>

<style scoped>
.hover-lift {
  transition: all 0.3s ease;
}

.hover-lift:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.gap-2 {
  gap: 8px;
}
</style>
