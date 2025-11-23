<template>
  <v-card hover class="event-card" @click="$emit('click')">
    <v-img
      :src="imagenUrl"
      height="250"
      cover
      gradient="to bottom, rgba(0,0,0,.1), rgba(0,0,0,.5)"
    >
      <div class="pa-3 d-flex justify-space-between">
        <v-chip
          :color="categoriaColor"
          size="small"
          class="font-weight-bold"
        >
          <v-icon start size="small">{{ categoriaIcon }}</v-icon>
          {{ evento.categoria }}
        </v-chip>

        <v-chip
          v-if="evento.cupos_disponibles <= 10 && evento.cupos_disponibles > 0"
          color="warning"
          size="small"
        >
          <v-icon start size="small">mdi-fire</v-icon>
          ¡Últimos cupos!
        </v-chip>

        <v-chip
          v-else-if="evento.cupos_disponibles === 0"
          color="error"
          size="small"
        >
          <v-icon start size="small">mdi-cancel</v-icon>
          Sin cupos
        </v-chip>
      </div>
    </v-img>

    <v-card-text class="pb-2">
      <h3 class="text-h6 font-weight-bold mb-2 text-truncate-2-lines">
        {{ evento.titulo }}
      </h3>

      <p class="text-body-2 text-grey-darken-1 mb-3 text-truncate-3-lines">
        {{ evento.descripcion }}
      </p>

      <div class="d-flex flex-column gap-2">
        <div class="d-flex align-center">
          <v-icon size="20" color="primary" class="mr-2">mdi-clock-outline</v-icon>
          <span class="text-body-2">{{ formatFecha(evento.fecha_inicio) }}</span>
        </div>

        <div class="d-flex align-center">
          <v-icon size="20" color="primary" class="mr-2">mdi-map-marker</v-icon>
          <span class="text-body-2">{{ evento.ubicacion }}</span>
        </div>

        <div class="d-flex align-center">
          <v-icon size="20" color="success" class="mr-2">mdi-account-group</v-icon>
          <span class="text-body-2 font-weight-bold">
            {{ evento.cupos_disponibles || 0 }} cupos disponibles
          </span>
        </div>
      </div>
    </v-card-text>

    <v-card-actions class="pt-0">
      <v-chip size="small" variant="outlined" color="primary">
        <v-icon start size="small">mdi-school</v-icon>
        {{ evento.facultad }}
      </v-chip>

      <v-spacer />

      <v-btn
        color="primary"
        variant="text"
        size="small"
        append-icon="mdi-arrow-right"
      >
        Ver más
      </v-btn>
    </v-card-actions>

    <!-- Progress bar de ocupación -->
    <v-progress-linear
      :model-value="porcentajeOcupacion"
      :color="colorOcupacion"
      height="4"
    />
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
  academico: { color: '#3B82F6', icon: 'mdi-school' },
  cultural: { color: '#A855F7', icon: 'mdi-palette' },
  deportivo: { color: '#10B981', icon: 'mdi-soccer' },
  social: { color: '#F59E0B', icon: 'mdi-account-group' }
}

const categoriaColor = computed(() => categorias[props.evento.categoria]?.color || '#9CA3AF')
const categoriaIcon = computed(() => categorias[props.evento.categoria]?.icon || 'mdi-tag')

const imagenUrl = computed(() => {
  // Prioridad 1: imagen_url del backend (ruta completa)
  if (props.evento?.imagen_url) {
    console.log('✅ Usando imagen_url:', props.evento.imagen_url)
    return props.evento.imagen_url
  }

  // Prioridad 2: imagen_principal (construir ruta)
  if (props.evento?.imagen_principal) {
    const url = `http://localhost:8000/storage/${props.evento.imagen_principal}`
    console.log('✅ Usando imagen_principal:', url)
    return url
  }

  // Fallback: imagen por defecto
  console.log('⚠️ Usando imagen por defecto para evento:', props.evento?.titulo)
  return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600'
})

const porcentajeOcupacion = computed(() => {
  if (!props.evento.capacidad_maxima) return 0
  const ocupados = props.evento.capacidad_maxima - (props.evento.cupos_disponibles || 0)
  return (ocupados / props.evento.capacidad_maxima) * 100
})

const colorOcupacion = computed(() => {
  const porcentaje = porcentajeOcupacion.value
  if (porcentaje >= 90) return 'error'
  if (porcentaje >= 70) return 'warning'
  return 'success'
})

const formatFecha = (fecha) => {
  try {
    if (!fecha) return 'Sin fecha'
    return format(new Date(fecha), "d 'de' MMM, HH:mm", { locale: es })
  } catch {
    return 'Fecha inválida'
  }
}
</script>

<style scoped>
.event-card {
  transition: all 0.3s ease;
  cursor: pointer;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.event-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
}

.text-truncate-2-lines {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.5em;
  max-height: 3em;
}

.text-truncate-3-lines {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
  line-height: 1.4em;
  max-height: 4.2em;
}

.gap-2 {
  gap: 8px;
}
</style>
