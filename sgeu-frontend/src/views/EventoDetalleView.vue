<template>
  <div>
    <v-btn
      prepend-icon="mdi-arrow-left"
      variant="tonal"
      color="primary"
      class="mb-4"
      size="large"
      @click="$router.back()"
    >
      Volver
    </v-btn>

    <v-progress-circular v-if="loading" indeterminate class="d-block mx-auto" size="64" color="primary" />

    <div v-else-if="evento">
      <v-card elevation="8" class="overflow-hidden">
        <!-- Carrusel mejorado con transiciones -->
        <v-carousel
          v-if="todasLasImagenes.length > 0"
          height="600"
          show-arrows="hover"
          hide-delimiters
          cycle
          interval="5000"
          class="carousel-moderno"
        >
          <template v-slot:prev="{ props }">
            <v-btn
              v-bind="props"
              icon="mdi-chevron-left"
              size="x-large"
              color="white"
              variant="elevated"
              class="carousel-button"
            />
          </template>

          <template v-slot:next="{ props }">
            <v-btn
              v-bind="props"
              icon="mdi-chevron-right"
              size="x-large"
              color="white"
              variant="elevated"
              class="carousel-button"
            />
          </template>

          <v-carousel-item
            v-for="(imagen, i) in todasLasImagenes"
            :key="i"
            :src="imagen.url"
            cover
            class="carousel-item-custom"
          >
            <!-- Overlay con degradado -->
            <div class="carousel-overlay">
              <v-container class="h-100 d-flex flex-column justify-end">
                <v-row>
                  <v-col cols="12" md="8">
                    <v-fade-transition>
                      <div class="text-white">
                        <v-chip
                          v-if="i === 0"
                          color="warning"
                          class="mb-3"
                          size="large"
                        >
                          <v-icon start>mdi-star</v-icon>
                          Imagen Principal
                        </v-chip>
                        <h2 v-if="imagen.titulo" class="text-h3 font-weight-bold mb-3 text-shadow-lg">
                          {{ imagen.titulo }}
                        </h2>
                        <p v-if="imagen.descripcion" class="text-h6 text-shadow-lg opacity-90">
                          {{ imagen.descripcion }}
                        </p>
                      </div>
                    </v-fade-transition>
                  </v-col>
                </v-row>
              </v-container>
            </div>

            <!-- Indicador de posición -->
            <div class="position-absolute top-0 right-0 ma-4">
              <v-chip color="black" class="bg-opacity-70">
                <v-icon start>mdi-image</v-icon>
                {{ i + 1 }} / {{ todasLasImagenes.length }}
              </v-chip>
            </div>
          </v-carousel-item>
        </v-carousel>

        <!-- Imagen única si no hay carrusel -->
        <v-img
          v-else
          :src="imagenPrincipal"
          height="600"
          cover
          gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.6)"
        >
          <div class="h-100 d-flex align-end pa-8">
            <div>
              <v-chip color="warning" size="large" class="mb-3">
                <v-icon start>mdi-image</v-icon>
                Sin galería
              </v-chip>
            </div>
          </div>
        </v-img>

        <!-- Contenido del evento -->
        <v-card-text class="pa-8">
          <!-- Badges superiores con animación -->
          <div class="d-flex flex-wrap align-center gap-3 mb-6">
            <v-chip
              :color="categoriaColor"
              size="large"
              class="font-weight-bold px-6 chip-animated"
            >
              <v-icon start>{{ categoriaIcon }}</v-icon>
              {{ categoriaNombre }}
            </v-chip>
            <v-chip size="large" variant="outlined" color="primary" class="px-6">
              <v-icon start>mdi-school</v-icon>
              {{ evento.facultad }}
            </v-chip>
            <v-chip
              :color="estadoColor"
              size="large"
              variant="flat"
              class="px-6"
            >
              <v-icon start>
                {{ evento.estado === 'activo' ? 'mdi-check-circle' : evento.estado === 'cancelado' ? 'mdi-close-circle' : 'mdi-flag-checkered' }}
              </v-icon>
              {{ evento.estado }}
            </v-chip>
            <v-spacer />
            <v-chip
              v-if="porcentajeOcupacion >= 80"
              color="error"
              size="large"
              class="pulse-chip"
            >
              <v-icon start>mdi-fire</v-icon>
              ¡Evento Popular!
            </v-chip>
          </div>

          <!-- Título y descripción -->
          <h1 class="text-h2 font-weight-bold mb-4 gradient-text">
            {{ evento.titulo }}
          </h1>
          <p class="text-h6 text-grey-darken-1 mb-8 line-height-relaxed">
            {{ evento.descripcion }}
          </p>

          <v-divider class="my-8" />

          <!-- Grid de información -->
          <v-row class="mb-8">
            <v-col cols="12" md="6">
              <v-card variant="tonal" color="primary" class="pa-6" elevation="0">
                <div class="d-flex align-center mb-4">
                  <v-avatar color="primary" size="56" class="mr-4">
                    <v-icon size="32" color="white">mdi-clock-outline</v-icon>
                  </v-avatar>
                  <div>
                    <div class="text-caption text-grey-darken-1 mb-1">Fecha y Hora</div>
                    <div class="text-h6 font-weight-bold">{{ formatFechaCompleta(evento.fecha_inicio) }}</div>
                    <div class="text-body-2 text-grey-darken-1">Hasta: {{ formatHora(evento.fecha_fin) }}</div>
                  </div>
                </div>
              </v-card>

              <v-card variant="tonal" color="success" class="pa-6 mt-4" elevation="0">
                <div class="d-flex align-center mb-4">
                  <v-avatar color="success" size="56" class="mr-4">
                    <v-icon size="32" color="white">mdi-map-marker</v-icon>
                  </v-avatar>
                  <div>
                    <div class="text-caption text-grey-darken-1 mb-1">Ubicación</div>
                    <div class="text-h6 font-weight-bold">{{ evento.ubicacion }}</div>
                  </div>
                </div>
              </v-card>

              <v-card variant="tonal" color="info" class="pa-6 mt-4" elevation="0">
                <div class="d-flex align-center mb-4">
                  <v-avatar color="info" size="56" class="mr-4">
                    <v-icon size="32" color="white">mdi-account</v-icon>
                  </v-avatar>
                  <div>
                    <div class="text-caption text-grey-darken-1 mb-1">Organizador</div>
                    <div class="text-h6 font-weight-bold">
                      {{ evento.organizador?.nombre }} {{ evento.organizador?.apellido }}
                    </div>
                    <div class="text-body-2 text-grey-darken-1">{{ evento.organizador?.correo }}</div>
                  </div>
                </div>
              </v-card>
            </v-col>

            <v-col cols="12" md="6">
              <!-- Card de cupos con animación -->
              <v-card
                class="pa-8 text-center elevation-8"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"
              >
                <v-icon size="64" color="white" class="mb-4 icon-float">mdi-account-group</v-icon>
                <h2 class="text-h1 font-weight-bold text-white mb-3">{{ evento.cupos_disponibles }}</h2>
                <p class="text-h5 text-white mb-4">Cupos disponibles</p>
                <p class="text-white text-h6 mb-4">de {{ evento.capacidad_maxima }} totales</p>

                <v-progress-circular
                  :model-value="porcentajeOcupacion"
                  :size="120"
                  :width="15"
                  color="white"
                  class="mb-4"
                >
                  <template v-slot:default>
                    <span class="text-h4 font-weight-bold text-white">{{ Math.round(porcentajeOcupacion) }}%</span>
                  </template>
                </v-progress-circular>

                <v-divider class="my-4 border-opacity-25" color="white" />

                <v-chip
                  v-if="evento.total_participantes"
                  color="white"
                  size="large"
                  class="font-weight-bold"
                >
                  <v-icon start color="primary">mdi-account-check</v-icon>
                  {{ evento.total_participantes }} Registrados
                </v-chip>
              </v-card>
            </v-col>
          </v-row>

          <v-divider class="my-8" />

          <!-- Botones de acción con efectos -->
          <v-row class="mb-8">
            <v-col cols="12" md="8">
              <v-btn
                v-if="!yaRegistrado && evento.estado === 'activo' && evento.cupos_disponibles > 0"
                size="x-large"
                block
                class="text-white font-weight-bold btn-gradient"
                prepend-icon="mdi-check-circle"
                @click="registrarse"
                :loading="registrando"
              >
                Registrarme al Evento
              </v-btn>

              <v-btn
                v-else-if="yaRegistrado"
                color="error"
                size="x-large"
                block
                prepend-icon="mdi-close-circle"
                @click="cancelarRegistro"
                :loading="cancelando"
                variant="outlined"
              >
                Cancelar Mi Registro
              </v-btn>

              <v-btn
                v-else-if="evento.cupos_disponibles === 0"
                color="grey"
                size="x-large"
                block
                disabled
                prepend-icon="mdi-cancel"
              >
                Sin Cupos Disponibles
              </v-btn>
            </v-col>

            <v-col cols="12" md="4">
              <v-row>
                <v-col cols="6" md="12" class="pb-2">
                  <v-btn
                    size="large"
                    block
                    variant="outlined"
                    color="primary"
                    prepend-icon="mdi-share-variant"
                    @click="compartir"
                  >
                    Compartir
                  </v-btn>
                </v-col>
                <v-col cols="6" md="12" class="pb-2">
                  <v-btn
                    v-if="puedeEditar"
                    size="large"
                    block
                    variant="tonal"
                    color="primary"
                    prepend-icon="mdi-pencil"
                    :to="`/editar-evento/${evento.id}`"
                  >
                    Editar
                  </v-btn>
                </v-col>
              </v-row>
            </v-col>
          </v-row>

          <!-- Galería de miniaturas -->
          <div v-if="imagenesGaleria.length > 0" class="mb-8">
            <h3 class="text-h5 font-weight-bold mb-4">
              <v-icon class="mr-2" color="primary">mdi-image-multiple</v-icon>
              Galería del Evento
            </h3>
            <v-row>
              <v-col
                v-for="(img, index) in imagenesGaleria"
                :key="index"
                cols="6"
                sm="4"
                md="3"
              >
                <v-card hover @click="abrirGaleria(index)" class="thumbnail-card">
                  <v-img
                    :src="img.url"
                    aspect-ratio="1"
                    cover
                    class="thumbnail-img"
                  >
                    <div class="thumbnail-overlay">
                      <v-icon size="48" color="white">mdi-magnify-plus</v-icon>
                    </div>
                  </v-img>
                </v-card>
              </v-col>
            </v-row>
          </div>

          <!-- Videos -->
          <div v-if="videos.length > 0">
            <h3 class="text-h5 font-weight-bold mb-4">
              <v-icon class="mr-2" color="error">mdi-video</v-icon>
              Videos del Evento
            </h3>
            <v-row>
              <v-col v-for="video in videos" :key="video.id" cols="12" md="6">
                <v-card elevation="4">
                  <div class="video-container">
                    <iframe
                      :src="video.url"
                      width="100%"
                      height="315"
                      frameborder="0"
                      allowfullscreen
                    ></iframe>
                  </div>
                  <v-card-text v-if="video.titulo">
                    <h4 class="font-weight-bold">{{ video.titulo }}</h4>
                    <p class="text-caption text-grey-darken-1">{{ video.descripcion }}</p>
                  </v-card-text>
                </v-card>
              </v-col>
            </v-row>
          </div>
        </v-card-text>
      </v-card>
    </div>

    <!-- Dialog visor de galería -->
    <v-dialog v-model="dialogGaleria" fullscreen transition="dialog-bottom-transition">
      <v-card color="black">
        <v-toolbar color="black" class="text-white">
          <v-toolbar-title>
            {{ imagenesGaleria[galeriaIndex]?.titulo || 'Galería' }}
          </v-toolbar-title>
          <v-spacer />
          <v-btn icon="mdi-close" @click="dialogGaleria = false" />
        </v-toolbar>

        <v-card-text class="d-flex align-center justify-center pa-0" style="height: calc(100vh - 64px); position: relative;">
          <v-btn
            icon="mdi-chevron-left"
            size="x-large"
            color="white"
            @click="anteriorImagen"
            :disabled="galeriaIndex === 0"
            class="position-absolute carousel-nav-btn"
            style="left: 20px; z-index: 10;"
          />

          <v-img
            :src="imagenesGaleria[galeriaIndex]?.url"
            max-height="90vh"
            max-width="90vw"
            contain
            class="gallery-fullscreen-img"
          />

          <v-btn
            icon="mdi-chevron-right"
            size="x-large"
            color="white"
            @click="siguienteImagen"
            :disabled="galeriaIndex === imagenesGaleria.length - 1"
            class="position-absolute carousel-nav-btn"
            style="right: 20px; z-index: 10;"
          />

          <div class="position-absolute bottom-0 w-100 text-center pb-6">
            <v-chip color="white" size="large">
              <v-icon start>mdi-image</v-icon>
              {{ galeriaIndex + 1 }} / {{ imagenesGaleria.length }}
            </v-chip>
          </div>
        </v-card-text>
      </v-card>
    </v-dialog>

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" :timeout="3000">
      <v-icon start>{{ snackbar.icon }}</v-icon>
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { useEventosStore } from '@/stores/eventos'
import { useAuthStore } from '@/stores/auth'
import { format } from 'date-fns'
import { es } from 'date-fns/locale'

const route = useRoute()
const eventosStore = useEventosStore()
const authStore = useAuthStore()

const loading = ref(false)
const registrando = ref(false)
const cancelando = ref(false)
const dialogGaleria = ref(false)
const galeriaIndex = ref(0)
const snackbar = ref({ show: false, text: '', color: 'success', icon: 'mdi-check' })

const evento = computed(() => eventosStore.eventoActual)

const categorias = {
  academico: { nombre: 'Académico', color: '#3B82F6', icon: 'mdi-school' },
  cultural: { nombre: 'Cultural', color: '#A855F7', icon: 'mdi-palette' },
  deportivo: { nombre: 'Deportivo', color: '#10B981', icon: 'mdi-soccer' },
  social: { nombre: 'Social', color: '#F59E0B', icon: 'mdi-account-group' },
}

const categoriaNombre = computed(() => categorias[evento.value?.categoria]?.nombre)
const categoriaColor = computed(() => categorias[evento.value?.categoria]?.color)
const categoriaIcon = computed(() => categorias[evento.value?.categoria]?.icon)

const estadoColor = computed(() => {
  const colors = { activo: 'success', cancelado: 'error', finalizado: 'grey' }
  return colors[evento.value?.estado] || 'grey'
})

const imagenPrincipal = computed(() => {
  console.log('🔍 imagenPrincipal computed para evento:', evento.value?.titulo)
  console.log('   - imagen_url:', evento.value?.imagen_url)
  console.log('   - imagen_principal:', evento.value?.imagen_principal)

  if (evento.value?.imagen_url) {
    console.log('✅ Usando imagen_url')
    return evento.value.imagen_url
  }

  if (evento.value?.imagen_principal) {
    const url = `http://localhost:8000/storage/${evento.value.imagen_principal}`
    console.log('✅ Usando imagen_principal:', url)
    return url
  }

  console.log('⚠️ Usando imagen por defecto')
  return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200'
})

const imagenesGaleria = computed(() => {
  return evento.value?.multimedia?.filter(m => m.tipo === 'imagen') || []
})

const todasLasImagenes = computed(() => {
  const imagenes = []

  if (evento.value?.imagen_principal) {
    imagenes.push({
      url: `http://localhost:8000/storage/${evento.value.imagen_principal}`,
      titulo: evento.value.titulo,
      descripcion: evento.value.descripcion
    })
  }

  imagenesGaleria.value.forEach(img => {
    imagenes.push({
      url: `http://localhost:8000/storage/${img.url}`,
      titulo: img.titulo,
      descripcion: img.descripcion
    })
  })

  return imagenes
})

const videos = computed(() => {
  return evento.value?.multimedia?.filter(m => m.tipo === 'video') || []
})

const porcentajeOcupacion = computed(() => {
  if (!evento.value) return 0
  return ((evento.value.capacidad_maxima - evento.value.cupos_disponibles) / evento.value.capacidad_maxima) * 100
})

const yaRegistrado = computed(() => {
  return eventosStore.misRegistros.some(r => r.id_evento === evento.value?.id)
})

const puedeEditar = computed(() => {
  return authStore.isOrganizador && evento.value?.id_organizador === authStore.user?.id
})

const formatFechaCompleta = (fecha) => {
  return format(new Date(fecha), "EEEE, d 'de' MMMM 'de' yyyy 'a las' HH:mm", { locale: es })
}

const formatHora = (fecha) => {
  return format(new Date(fecha), "HH:mm", { locale: es })
}

const registrarse = async () => {
  registrando.value = true
  try {
    await eventosStore.registrarEvento(evento.value.id)
    snackbar.value = { show: true, text: '¡Registro exitoso!', color: 'success', icon: 'mdi-check-circle' }
    await cargarEvento()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al registrarse',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  } finally {
    registrando.value = false
  }
}

const cancelarRegistro = async () => {
  cancelando.value = true
  try {
    await eventosStore.cancelarRegistro(evento.value.id)
    snackbar.value = { show: true, text: 'Registro cancelado', color: 'info', icon: 'mdi-information' }
    await cargarEvento()
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al cancelar',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  } finally {
    cancelando.value = false
  }
}

const compartir = () => {
  if (navigator.share) {
    navigator.share({
      title: evento.value.titulo,
      text: evento.value.descripcion,
      url: window.location.href
    })
  } else {
    navigator.clipboard.writeText(window.location.href)
    snackbar.value = { show: true, text: 'Link copiado al portapapeles', color: 'success', icon: 'mdi-content-copy' }
  }
}

const abrirGaleria = (index) => {
  galeriaIndex.value = index
  dialogGaleria.value = true
}

const anteriorImagen = () => {
  if (galeriaIndex.value > 0) galeriaIndex.value--
}

const siguienteImagen = () => {
  if (galeriaIndex.value < imagenesGaleria.value.length - 1) galeriaIndex.value++
}

const cargarEvento = async () => {
  loading.value = true
  try {
    await eventosStore.fetchEvento(route.params.id)
    await eventosStore.fetchMisRegistros()
  } catch (error) {
    console.error('Error al cargar evento:', error)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  cargarEvento()
})
</script>

<style scoped>
.carousel-moderno {
  position: relative;
}

.carousel-button {
  margin: 16px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
}

.carousel-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 60%;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.9), transparent);
  padding: 32px;
  display: flex;
  align-items: flex-end;
}

.text-shadow-lg {
  text-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
}

.line-height-relaxed {
  line-height: 1.8;
}

.chip-animated {
  animation: chipPulse 2s ease-in-out infinite;
}

@keyframes chipPulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.05);
  }
}

.pulse-chip {
  animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.05);
  }
}

.icon-float {
  animation: float 3s ease-in-out infinite;
}

@keyframes float {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

.btn-gradient {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  transition: all 0.3s ease;
}

.btn-gradient:hover {
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

.thumbnail-card {
  cursor: pointer;
  transition: all 0.3s ease;
  overflow: hidden;
}

.thumbnail-card:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.thumbnail-img {
  transition: all 0.3s ease;
}

.thumbnail-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.thumbnail-card:hover .thumbnail-overlay {
  opacity: 1;
}

.video-container {
  position: relative;
  padding-bottom: 56.25%;
  height: 0;
  overflow: hidden;
}

.video-container iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
}

.carousel-nav-btn {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

.gallery-fullscreen-img {
  animation: zoomIn 0.3s ease;
}

@keyframes zoomIn {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.bg-opacity-70 {
  background-color: rgba(0, 0, 0, 0.7) !important;
}

.gradient-text {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  background-size: 200% auto;
  color: transparent;
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: textShine 3s ease-in-out infinite;
  display: inline-block;
  text-shadow: 0 0 20px rgba(102, 126, 234, 0.1);
}

@keyframes textShine {
  0% {
    background-position: 0% center;
  }
  50% {
    background-position: 100% center;
  }
  100% {
    background-position: 0% center;
  }
}
</style>
