<template>
  <v-card
    class="evento-card"
    hover
    @click="$emit('click')"
    elevation="4"
  >
    <!-- Imagen con overlay gradiente -->
    <v-img
      :src="imagenUrl"
      height="220"
      cover
      class="evento-imagen"
      gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)"
    >
      <div class="d-flex flex-column justify-space-between pa-4" style="height: 100%;">
        <!-- Badges superiores -->
        <div class="d-flex justify-space-between">
          <v-chip
            :color="categoriaColor"
            size="small"
            class="font-weight-bold"
            style="backdrop-filter: blur(10px);"
          >
            <v-icon start size="small">{{ categoriaIcon }}</v-icon>
            {{ categoriaNombre }}
          </v-chip>
          <v-chip
            v-if="evento.cupos_disponibles < 10"
            color="error"
            size="small"
            class="pulse-animation"
          >
            <v-icon start size="small">mdi-alert</v-icon>
            ¡Últimos cupos!
          </v-chip>
        </div>

        <!-- Título en la parte inferior con sombra -->
        <div>
          <h3 class="text-h6 font-weight-bold text-white text-shadow mb-1">
            {{ evento.titulo }}
          </h3>
          <v-chip size="x-small" variant="flat" class="bg-white bg-opacity-30 text-white">
            <v-icon start size="x-small">mdi-map-marker</v-icon>
            {{ evento.facultad }}
          </v-chip>
        </div>
      </div>
    </v-img>

    <!-- Contenido con colores vibrantes -->
    <v-card-text class="pa-4">
      <p class="text-body-2 text-grey-darken-1 mb-4" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 40px;">
        {{ evento.descripcion }}
      </p>

      <!-- Información con iconos coloridos -->
      <div class="d-flex flex-column gap-3 mb-4">
        <div class="info-item">
          <v-avatar size="32" color="primary" class="mr-2">
            <v-icon size="18" color="white">mdi-clock-outline</v-icon>
          </v-avatar>
          <div class="flex-grow-1">
            <div class="text-caption text-grey">Fecha</div>
            <div class="text-body-2 font-weight-bold">{{ formatFecha(evento.fecha_inicio) }}</div>
          </div>
        </div>

        <div class="info-item">
          <v-avatar size="32" color="success" class="mr-2">
            <v-icon size="18" color="white">mdi-map-marker</v-icon>
          </v-avatar>
          <div class="flex-grow-1">
            <div class="text-caption text-grey">Ubicación</div>
            <div class="text-body-2 font-weight-bold">{{ evento.ubicacion }}</div>
          </div>
        </div>

        <div class="info-item">
          <v-avatar size="32" color="info" class="mr-2">
            <v-icon size="18" color="white">mdi-account-group</v-icon>
          </v-avatar>
          <div class="flex-grow-1">
            <div class="text-caption text-grey">Disponibles</div>
            <div class="text-body-2 font-weight-bold">{{ evento.cupos_disponibles }} de {{ evento.capacidad_maxima }}</div>
          </div>
        </div>
      </div>

      <!-- Progress Bar con animación -->
      <div class="mb-4">
        <div class="d-flex justify-space-between align-center mb-2">
          <span class="text-caption font-weight-bold">Ocupación</span>
          <span class="text-caption font-weight-bold" :class="cuposClass">
            {{ Math.round(porcentajeOcupacion) }}%
          </span>
        </div>
        <v-progress-linear
          :model-value="porcentajeOcupacion"
          :color="colorProgreso"
          height="10"
          rounded
          striped
          class="progress-animated"
        >
          <template v-slot:default="{ value }">
            <strong class="text-white text-caption">{{ Math.ceil(value) }}%</strong>
          </template>
        </v-progress-linear>
      </div>

      <!-- Indicadores visuales -->
      <div class="d-flex gap-2 mb-3">
        <v-chip
          size="small"
          :color="evento.cupos_disponibles > 20 ? 'success' : evento.cupos_disponibles > 10 ? 'warning' : 'error'"
          variant="flat"
        >
          <v-icon start size="small">
            {{ evento.cupos_disponibles > 20 ? 'mdi-check-circle' : evento.cupos_disponibles > 10 ? 'mdi-alert' : 'mdi-clock-alert' }}
          </v-icon>
          {{ evento.cupos_disponibles > 20 ? 'Muchos cupos' : evento.cupos_disponibles > 10 ? 'Cupos limitados' : '¡Últimos cupos!' }}
        </v-chip>
      </div>
    </v-card-text>

    <!-- Botón de acción con gradiente -->
    <v-card-actions class="pa-4 pt-0">
      <v-btn
        block
        size="large"
        class="text-white font-weight-bold"
        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);"
        append-icon="mdi-arrow-right"
      >
        Ver Detalles
      </v-btn>
    </v-card-actions>

    <!-- Badge flotante de popularidad -->
    <v-badge
      v-if="esPopular"
      content="Popular"
      color="warning"
      location="top right"
      offset-x="-10"
      offset-y="10"
      class="badge-popular"
    >
      <v-icon color="warning">mdi-star</v-icon>
    </v-badge>
  </v-card>
</template>

<script setup>
import { computed } from 'vue'
import { format } from 'date-fns'
import { es } from 'date-fns/locale'

const props = defineProps({
  evento: {
    type: Object,
    required: true
  }
})

defineEmits(['click'])

const categorias = {
  academico: { nombre: 'Académico', color: '#3B82F6', icon: 'mdi-school' },
  cultural: { nombre: 'Cultural', color: '#A855F7', icon: 'mdi-palette' },
  deportivo: { nombre: 'Deportivo', color: '#10B981', icon: 'mdi-soccer' },
  social: { nombre: 'Social', color: '#F59E0B', icon: 'mdi-account-group' },
}

const categoriaNombre = computed(() => categorias[props.evento.categoria]?.nombre || props.evento.categoria)
const categoriaColor = computed(() => categorias[props.evento.categoria]?.color || 'grey')
const categoriaIcon = computed(() => categorias[props.evento.categoria]?.icon || 'mdi-tag')

const imagenUrl = computed(() => {
  if (props.evento.imagen_principal) {
    return `http://localhost:8000/storage/${props.evento.imagen_principal}`
  }
  const imagenes = {
    academico: 'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?w=800',
    cultural: 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800',
    deportivo: 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=800',
    social: 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800',
  }
  return imagenes[props.evento.categoria] || 'https://img.freepik.com/foto-gratis/hileras-cultivos-agricolas-campo_181624-29934.jpg?semt=ais_hybrid&w=740&q=80'
})

const porcentajeOcupacion = computed(() => {
  return ((props.evento.capacidad_maxima - props.evento.cupos_disponibles) / props.evento.capacidad_maxima) * 100
})

const colorProgreso = computed(() => {
  if (porcentajeOcupacion.value >= 90) return 'error'
  if (porcentajeOcupacion.value >= 70) return 'warning'
  return 'success'
})

const cuposClass = computed(() => {
  if (props.evento.cupos_disponibles === 0) return 'text-error'
  if (props.evento.cupos_disponibles < 10) return 'text-warning'
  return 'text-success'
})

const esPopular = computed(() => {
  return porcentajeOcupacion.value >= 70
})

const formatFecha = (fecha) => {
  return format(new Date(fecha), "d MMM, HH:mm", { locale: es })
}
</script>

<style scoped>
.evento-card {
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}

.evento-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
  opacity: 0;
  transition: opacity 0.3s;
  pointer-events: none;
  z-index: 1;
}

.evento-card:hover::before {
  opacity: 1;
}

.evento-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
}

.evento-imagen {
  position: relative;
  transition: transform 0.3s ease;
}

.evento-card:hover .evento-imagen {
  transform: scale(1.05);
}

.info-item {
  display: flex;
  align-items: center;
  padding: 8px;
  border-radius: 12px;
  background: rgba(0, 0, 0, 0.02);
  transition: all 0.2s;
}

.info-item:hover {
  background: rgba(0, 0, 0, 0.04);
  transform: translateX(4px);
}

.text-shadow {
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.progress-animated {
  animation: shimmer 2s infinite;
  background-size: 200% 100%;
}

@keyframes shimmer {
  0% {
    background-position: -100% 0;
  }
  100% {
    background-position: 100% 0;
  }
}

.pulse-animation {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.7;
  }
}

.badge-popular {
  position: absolute;
  top: 10px;
  right: 10px;
  z-index: 2;
}

.bg-opacity-30 {
  background-color: rgba(255, 255, 255, 0.3) !important;
  backdrop-filter: blur(10px);
}
</style>
