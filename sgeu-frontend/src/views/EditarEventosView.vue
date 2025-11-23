<template>
  <v-container fluid class="pa-6">
    <v-row justify="center">
      <v-col cols="12" lg="10">
        <!-- Header -->
        <v-card class="mb-6 pa-6" elevation="2">
          <div class="d-flex align-center">
            <v-btn icon="mdi-arrow-left" @click="$router.back()" class="mr-4" />
            <div>
              <h1 class="text-h4 font-weight-bold">
                <v-icon size="32" class="mr-2" color="primary">mdi-calendar-edit</v-icon>
                Editar Evento
              </h1>
              <p class="text-subtitle-1 text-grey mt-2">
                Actualiza la información del evento
              </p>
            </div>
          </div>
        </v-card>

        <!-- Loading -->
        <v-card v-if="cargando" class="pa-8 text-center">
          <v-progress-circular indeterminate color="primary" size="64" />
          <p class="mt-4 text-h6">Cargando evento...</p>
        </v-card>

        <!-- Formulario -->
        <v-form v-else ref="formRef" v-model="formValid" @submit.prevent="actualizarEvento">
          <v-card elevation="3">
            <v-card-text class="pa-8">
              <v-row>
                <!-- Información Básica -->
                <v-col cols="12">
                  <h2 class="text-h5 font-weight-bold mb-4">
                    <v-icon class="mr-2">mdi-information</v-icon>
                    Información Básica
                  </h2>
                  <v-divider class="mb-6" />
                </v-col>

                <v-col cols="12" md="8">
                  <v-text-field
                    v-model="evento.titulo"
                    label="Título del Evento *"
                    :rules="[rules.required, rules.minLength(5)]"
                    variant="outlined"
                    prepend-inner-icon="mdi-format-title"
                    counter="100"
                    maxlength="100"
                  />
                </v-col>

                <v-col cols="12" md="4">
                  <v-select
                    v-model="evento.categoria"
                    :items="categorias"
                    item-title="nombre"
                    item-value="valor"
                    label="Categoría *"
                    :rules="[rules.required]"
                    variant="outlined"
                    prepend-inner-icon="mdi-tag"
                  >
                    <template v-slot:item="{ props, item }">
                      <v-list-item v-bind="props">
                        <template v-slot:prepend>
                          <v-icon :icon="item.raw.icon" :color="item.raw.color" />
                        </template>
                      </v-list-item>
                    </template>
                  </v-select>
                </v-col>

                <v-col cols="12">
                  <v-textarea
                    v-model="evento.descripcion"
                    label="Descripción del Evento *"
                    :rules="[rules.required, rules.minLength(20)]"
                    variant="outlined"
                    rows="4"
                    counter="500"
                    maxlength="500"
                    prepend-inner-icon="mdi-text"
                  />
                </v-col>

                <!-- Ubicación y Carrera -->
                <v-col cols="12">
                  <h2 class="text-h5 font-weight-bold mb-4 mt-4">
                    <v-icon class="mr-2">mdi-map-marker</v-icon>
                    Ubicación y Destinatarios
                  </h2>
                  <v-divider class="mb-6" />
                </v-col>

                <v-col cols="12" md="6">
                  <v-select
                    v-model="evento.facultad"
                    :items="facultades"
                    label="Facultad *"
                    :rules="[rules.required]"
                    variant="outlined"
                    prepend-inner-icon="mdi-school"
                  />
                </v-col>

                <v-col cols="12" md="6">
                  <v-select
                    v-model="evento.carrera"
                    :items="carreras"
                    label="Carrera / Programa *"
                    :rules="[rules.required]"
                    variant="outlined"
                    prepend-inner-icon="mdi-book-education"
                  />
                </v-col>

                <v-col cols="12">
                  <v-text-field
                    v-model="evento.ubicacion"
                    label="Ubicación del Evento *"
                    :rules="[rules.required]"
                    variant="outlined"
                    prepend-inner-icon="mdi-map-marker"
                    placeholder="Ej: Auditorio Principal, Sala 301, Campo Deportivo"
                  />
                </v-col>

                <!-- Fechas y Horarios -->
                <v-col cols="12">
                  <h2 class="text-h5 font-weight-bold mb-4 mt-4">
                    <v-icon class="mr-2">mdi-calendar-clock</v-icon>
                    Fecha y Horario
                  </h2>
                  <v-divider class="mb-6" />
                </v-col>

                <v-col cols="12" md="6">
                  <v-text-field
                    v-model="evento.fecha_inicio"
                    label="Fecha y Hora de Inicio *"
                    type="datetime-local"
                    :rules="[rules.required]"
                    variant="outlined"
                    prepend-inner-icon="mdi-calendar-start"
                  />
                </v-col>

                <v-col cols="12" md="6">
                  <v-text-field
                    v-model="evento.fecha_fin"
                    label="Fecha y Hora de Fin *"
                    type="datetime-local"
                    :rules="[rules.required, rules.fechaFin]"
                    variant="outlined"
                    prepend-inner-icon="mdi-calendar-end"
                  />
                </v-col>

                <!-- Cupos -->
                <v-col cols="12">
                  <h2 class="text-h5 font-weight-bold mb-4 mt-4">
                    <v-icon class="mr-2">mdi-account-group</v-icon>
                    Capacidad
                  </h2>
                  <v-divider class="mb-6" />
                </v-col>

                <v-col cols="12" md="6">
                  <v-text-field
                    v-model.number="evento.cupos_totales"
                    label="Cupos Totales *"
                    type="number"
                    :rules="[rules.required, rules.minCupos]"
                    variant="outlined"
                    prepend-inner-icon="mdi-account-multiple"
                    min="1"
                  />
                </v-col>

                <v-col cols="12" md="6">
                  <v-select
                    v-model="evento.estado"
                    :items="estados"
                    label="Estado del Evento *"
                    :rules="[rules.required]"
                    variant="outlined"
                    prepend-inner-icon="mdi-flag"
                  />
                </v-col>

                <!-- Imagen -->
                <v-col cols="12">
                  <h2 class="text-h5 font-weight-bold mb-4 mt-4">
                    <v-icon class="mr-2">mdi-image</v-icon>
                    Imagen del Evento
                  </h2>
                  <v-divider class="mb-6" />
                </v-col>

                <!-- Imagen Actual -->
                <v-col cols="12" v-if="imagenActual && !imagenPreview">
                  <v-card elevation="2">
                    <v-card-subtitle class="pa-3">
                      <v-icon small class="mr-2">mdi-image-outline</v-icon>
                      Imagen actual
                    </v-card-subtitle>
                    <v-img :src="imagenActual" height="300" cover />
                  </v-card>
                </v-col>

                <v-col cols="12">
                  <v-file-input
                    v-model="nuevaImagen"
                    label="Cambiar imagen (opcional)"
                    accept="image/*"
                    prepend-icon="mdi-camera"
                    variant="outlined"
                    show-size
                    clearable
                    @change="previsualizarImagen"
                    @click:clear="limpiarImagen"
                  >
                    <template v-slot:append>
                      <v-tooltip text="Selecciona una nueva imagen para reemplazar la actual">
                        <template v-slot:activator="{ props }">
                          <v-icon v-bind="props">mdi-help-circle-outline</v-icon>
                        </template>
                      </v-tooltip>
                    </template>
                  </v-file-input>

                  <!-- Preview de nueva imagen -->
                  <v-card v-if="imagenPreview" class="mt-4" elevation="2">
                    <v-card-subtitle class="pa-3 bg-primary">
                      <v-icon small class="mr-2">mdi-image-plus</v-icon>
                      Nueva imagen (vista previa)
                    </v-card-subtitle>
                    <v-img :src="imagenPreview" height="300" cover />
                  </v-card>
                </v-col>
              </v-row>
            </v-card-text>

            <v-divider />

            <v-card-actions class="pa-6">
              <v-btn
                size="large"
                variant="outlined"
                @click="$router.back()"
              >
                <v-icon start>mdi-close</v-icon>
                Cancelar
              </v-btn>
              <v-spacer />
              <v-btn
                size="large"
                color="primary"
                type="submit"
                :loading="loading"
                :disabled="!formValid"
              >
                <v-icon start>mdi-content-save</v-icon>
                Guardar Cambios
              </v-btn>
            </v-card-actions>
          </v-card>
        </v-form>
      </v-col>
    </v-row>

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" :timeout="3000">
      {{ snackbar.text }}
      <template v-slot:actions>
        <v-btn variant="text" @click="snackbar.show = false">Cerrar</v-btn>
      </template>
    </v-snackbar>
  </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useEventosStore } from '@/stores/eventos'

const router = useRouter()
const route = useRoute()
const eventosStore = useEventosStore()

const formRef = ref(null)
const formValid = ref(false)
const loading = ref(false)
const cargando = ref(true)
const nuevaImagen = ref(null)
const imagenPreview = ref(null)
const imagenActual = ref(null)

const snackbar = ref({
  show: false,
  text: '',
  color: 'success'
})

const evento = ref({
  titulo: '',
  descripcion: '',
  categoria: '',
  facultad: '',
  carrera: '',
  ubicacion: '',
  fecha_inicio: '',
  fecha_fin: '',
  capacidad_maxima: 50,
  estado: 'activo'
})

const categorias = [
  { valor: 'academico', nombre: 'Académico', color: '#3B82F6', icon: 'mdi-school' },
  { valor: 'cultural', nombre: 'Cultural', color: '#A855F7', icon: 'mdi-palette' },
  { valor: 'deportivo', nombre: 'Deportivo', color: '#10B981', icon: 'mdi-soccer' },
  { valor: 'social', nombre: 'Social', color: '#F59E0B', icon: 'mdi-account-group' }
]

const facultades = [
  'licenciatura en Ciencias de la Computación',
  'Ingeniería agroecologia',
  'licenciatura en trabajo social',
  'Administración de empresas',
  'licenciatura en teologia',
  'licenciatura en psicologia',
  'licenciatura en ciencias juridica',
  'Todas las carreras '
]

const carreras = [
  'Ingeniería en Sistemas',
  'Psicología',
  'Derecho',
  'Administración de Empresas',
  'Todas las carreras'
]

const estados = [
  { title: 'Activo', value: 'activo' },
  { title: 'Borrador', value: 'borrador' },
  { title: 'Cancelado', value: 'cancelado' }
]

const rules = {
  required: v => !!v || 'Este campo es requerido',
  minLength: min => v => (v && v.length >= min) || `Mínimo ${min} caracteres`,
  minCupos: v => v > 0 || 'Debe haber al menos 1 cupo',
  fechaFin: v => {
    if (!v || !evento.value.fecha_inicio) return true
    return new Date(v) > new Date(evento.value.fecha_inicio) ||
      'La fecha de fin debe ser posterior al inicio'
  }
}

const previsualizarImagen = (e) => {
  const file = e.target.files?.[0]
  if (file) {
    const reader = new FileReader()
    reader.onload = (e) => {
      imagenPreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const limpiarImagen = () => {
  nuevaImagen.value = null
  imagenPreview.value = null
}

const formatearFechaParaInput = (fecha) => {
  if (!fecha) return ''
  const date = new Date(fecha)
  const year = date.getFullYear()
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  const hours = String(date.getHours()).padStart(2, '0')
  const minutes = String(date.getMinutes()).padStart(2, '0')
  return `${year}-${month}-${day}T${hours}:${minutes}`
}

const cargarEvento = async () => {
  try {
    cargando.value = true
    const eventoId = route.params.id

    console.log('Cargando evento con ID:', eventoId) // Debug

    // Validar que el ID existe
    if (!eventoId) {
      throw new Error('ID de evento no válido')
    }

    // Obtener el evento del store
    const eventoData = await eventosStore.fetchEvento(eventoId)

    console.log('Datos del evento:', eventoData) // Debug

    if (!eventoData) {
      throw new Error('Evento no encontrado')
    }

    // Llenar el formulario con los datos del evento
    evento.value = {
      titulo: eventoData.titulo || '',
      descripcion: eventoData.descripcion || '',
      categoria: eventoData.categoria || '',
      facultad: eventoData.facultad || '',
      carrera: eventoData.carrera || '',
      ubicacion: eventoData.ubicacion || '',
      fecha_inicio: formatearFechaParaInput(eventoData.fecha_inicio),
      fecha_fin: formatearFechaParaInput(eventoData.fecha_fin),
      capacidad_maxima: evento.capacidad_maxima || 50,
      capacidad_maxima: eventoData.capacidad_maxima || 50,

      estado: eventoData.estado || 'activo'
    }

    // Guardar la URL de la imagen actual
    if (eventoData.imagen_url) {
      imagenActual.value = eventoData.imagen_url
    } else if (eventoData.imagen_principal) {
      imagenActual.value = `http://localhost:8000/storage/${eventoData.imagen_principal}`
    }

    console.log('Evento cargado correctamente') // Debug
  } catch (error) {
    console.error('Error al cargar evento:', error) // Debug detallado

    const mensajeError = error.response?.data?.error
      || error.response?.data?.message
      || error.message
      || 'Error al cargar el evento'

    snackbar.value = {
      show: true,
      text: mensajeError,
      color: 'error'
    }

    setTimeout(() => router.push('/mis-eventos'), 2000)
  } finally {
    cargando.value = false
  }
}

const actualizarEvento = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  loading.value = true
  try {
    const eventoId = route.params.id

    // Si hay nueva imagen, usar FormData
    if (nuevaImagen.value) {
      const formData = {
        ...evento.value,
        imagen_principal: nuevaImagen.value
      }
      await eventosStore.actualizarEvento(eventoId, formData)
    } else {
      // Si no hay nueva imagen, solo enviar los datos del evento
      await eventosStore.actualizarEvento(eventoId, evento.value)
    }

    snackbar.value = {
      show: true,
      text: '¡Evento actualizado exitosamente!',
      color: 'success'
    }

    setTimeout(() => {
      router.push('/mis-eventos')
    }, 1500)
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al actualizar el evento',
      color: 'error'
    }
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  cargarEvento()
})
</script>

<style scoped>
.v-card {
  transition: all 0.3s ease;
}

.bg-primary {
  background-color: rgba(var(--v-theme-primary), 0.1);
}
</style>
