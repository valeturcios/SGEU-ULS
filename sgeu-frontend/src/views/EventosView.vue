<template>
  <div>
    <!-- Header con degradado azul -->
    <v-card
      class="mb-6 pa-8 text-white"
      style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);"
      elevation="4"
    >
      <v-row align="center">
        <v-col cols="12" md="8">
          <h1 class="text-h3 font-weight-bold mb-2">
            <v-icon size="40" class="mr-3">mdi-calendar-star</v-icon>
            Eventos Universitarios
          </h1>
          <p class="text-h6 opacity-90">Descubre y participa en las mejores actividades de la ULS</p>
        </v-col>
        <v-col cols="12" md="4" class="text-center">
          <v-img
            src="/src/assets/logo.png"
            alt="Logo ULS"
            width="120"
            contain
            class="mb-3 mx-auto"
          ></v-img>
          <p class="text-subtitle-1">{{ eventosFiltrados.length }} eventos disponibles</p>
        </v-col>
      </v-row>
    </v-card>

    <!-- Toggle Vista: Calendario o Grid -->
    <v-card class="mb-6 pa-4" elevation="2">
      <v-row align="center">
        <v-col cols="12" md="6">
          <v-btn-toggle v-model="vistaActual" mandatory color="primary" rounded="xl" density="comfortable">
            <v-btn value="grid" prepend-icon="mdi-view-grid">
              Vista Grid
            </v-btn>
            <v-btn value="calendario" prepend-icon="mdi-calendar">
              Calendario
            </v-btn>
            <v-btn value="lista" prepend-icon="mdi-format-list-bulleted">
              Lista
            </v-btn>
          </v-btn-toggle>
        </v-col>
        <v-col cols="12" md="6" class="text-right">
          <v-chip-group v-model="vista" color="primary">
            <v-chip>{{ eventosStore.eventos.length }} eventos</v-chip>
            <v-chip color="success">{{ eventosActivos }} activos</v-chip>
          </v-chip-group>
        </v-col>
      </v-row>
    </v-card>

    <!-- Filtros Mejorados -->
    <v-card class="mb-6 pa-6" elevation="3">
      <v-row>
        <v-col cols="12" md="6">
          <v-text-field
            v-model="eventosStore.filtros.buscar"
            prepend-inner-icon="mdi-magnify"
            label="Buscar eventos..."
            variant="solo"
            density="compact"
            hide-details
            clearable
            @input="buscarEventos"
            bg-color="grey-lighten-4"
          >
            <template v-slot:append-inner>
              <v-fade-transition>
                <v-progress-circular
                  v-if="eventosStore.loading"
                  size="24"
                  color="primary"
                  indeterminate
                />
              </v-fade-transition>
            </template>
          </v-text-field>
        </v-col>

        <v-col cols="12" md="6">
          <v-select
            v-model="eventosStore.filtros.facultad"
            :items="facultades"
            label="Facultad"
            variant="solo"
            density="compact"
            hide-details
            clearable
            prepend-inner-icon="mdi-school"
            @update:model-value="eventosStore.fetchEventos()"
            bg-color="grey-lighten-4"
          />
        </v-col>

        <v-col cols="12">
          <div class="d-flex align-center mb-2">
            <v-icon class="mr-2" color="primary">mdi-filter-variant</v-icon>
            <span class="text-subtitle-1 font-weight-bold">Filtrar por categoría:</span>
          </div>
          <v-chip-group
            v-model="categoriaSeleccionada"
            selected-class="text-blue"
            @update:model-value="filtrarPorCategoria"
          >
            <v-chip
              v-for="cat in categorias"
              :key="cat.valor"
              :color="cat.color"
              :value="cat.valor"
              filter
              size="large"
              class="px-6"
            >
              <v-icon start>{{ cat.icon }}</v-icon>
              {{ cat.nombre }}
              <v-avatar end color="white" size="24">
                <span class="text-caption" :style="`color: ${cat.color}`">{{ contarPorCategoria(cat.valor) }}</span>
              </v-avatar>
            </v-chip>
          </v-chip-group>
        </v-col>
      </v-row>
    </v-card>

    <!-- Vista Calendario -->
    <v-card v-if="vistaActual === 'calendario'" class="mb-6" elevation="3">
      <v-card-title class="text-h5 font-weight-bold bg-gradient-primary text-white">
        <v-icon class="mr-2">mdi-calendar-month</v-icon>
        Calendario de Eventos
      </v-card-title>
      <v-card-text class="pa-6">
        <v-row>
          <!-- Navegación del calendario -->
          <v-col cols="12" class="d-flex justify-space-between align-center mb-4">
            <v-btn
              icon="mdi-chevron-left"
              @click="mesAnterior"
              color="primary"
              variant="tonal"
            />
            <h3 class="text-h5 font-weight-bold">{{ mesActualTexto }}</h3>
            <v-btn
              icon="mdi-chevron-right"
              @click="mesSiguiente"
              color="primary"
              variant="tonal"
            />
          </v-col>

          <!-- Días de la semana -->
          <v-col cols="12">
            <v-row>
              <v-col v-for="dia in diasSemana" :key="dia" cols class="text-center">
                <div class="text-subtitle-2 font-weight-bold text-grey-darken-1">{{ dia }}</div>
              </v-col>
            </v-row>
          </v-col>

          <!-- Días del mes -->
          <v-col cols="12">
            <v-row>
              <v-col
                v-for="(dia, index) in diasDelMes"
                :key="index"
                cols
                class="pa-1"
              >
                <v-card
                  :color="dia.eventos.length > 0 ? 'primary' : 'grey-lighten-4'"
                  :variant="dia.esHoy ? 'elevated' : 'flat'"
                  :elevation="dia.esHoy ? 8 : 0"
                  :disabled="!dia.esMesActual"
                  hover
                  @click="verEventosDia(dia)"
                  class="dia-calendario"
                  :class="{ 'dia-con-eventos': dia.eventos.length > 0 }"
                  height="100"
                >
                  <v-card-text class="pa-2 text-center">
                    <div
                      class="text-subtitle-1 font-weight-bold mb-1"
                      :class="dia.eventos.length > 0 ? 'text-white' : 'text-grey'"
                    >
                      {{ dia.dia }}
                    </div>
                    <v-badge
                      v-if="dia.eventos.length > 0"
                      :content="dia.eventos.length"
                      color="warning"
                      inline
                    >
                      <v-icon size="small" color="white">mdi-calendar-star</v-icon>
                    </v-badge>
                    <div v-if="dia.esHoy" class="text-caption text-white font-weight-bold mt-1">Hoy</div>
                  </v-card-text>
                </v-card>
              </v-col>
            </v-row>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>

    <!-- Vista Grid -->
    <div v-if="vistaActual === 'grid'">
      <v-progress-circular v-if="eventosStore.loading" indeterminate class="d-block mx-auto" size="64" />

      <v-row v-else-if="eventosFiltrados.length > 0">
        <v-col
          v-for="evento in eventosFiltrados"
          :key="evento.id"
          cols="12"
          md="6"
          lg="4"
        >
          <EventoCard :evento="evento" @click="verDetalle(evento.id)" class="animate-card" />
        </v-col>
      </v-row>

      <v-card v-else class="text-center py-12" elevation="0">
        <v-icon size="80" color="grey-lighten-1">mdi-calendar-remove</v-icon>
        <h3 class="text-h5 mt-4 text-grey-darken-1">No se encontraron eventos</h3>
        <p class="text-grey mb-4">Intenta con otros filtros o explora todas las categorías</p>
        <v-btn color="primary" size="large" @click="limpiarFiltros" prepend-icon="mdi-refresh">
          Limpiar Filtros
        </v-btn>
      </v-card>
    </div>

    <!-- Vista Lista -->
    <v-card v-if="vistaActual === 'lista'" elevation="3">
      <v-list>
        <template v-for="(evento, idx) in eventosFiltrados" :key="evento.id">
          <v-list-item
            @click="verDetalle(evento.id)"
            class="py-3"
          >
            <template v-slot:prepend>
              <v-avatar size="80" rounded="lg">
                <v-img :src="getImagenEvento(evento)" cover />
              </v-avatar>
            </template>

            <v-list-item-title class="text-h6 font-weight-bold mb-1">
              {{ evento.titulo }}
            </v-list-item-title>
            <v-list-item-subtitle class="mb-2">
              {{ evento.descripcion?.substring(0, 100) || '' }}...
            </v-list-item-subtitle>

            <div class="d-flex gap-2 flex-wrap">
              <v-chip :color="getCategoriaColor(evento.categoria)" size="small">
                <v-icon start size="small">{{ getCategoriaIcon(evento.categoria) }}</v-icon>
                {{ evento.categoria }}
              </v-chip>
              <v-chip size="small">
                <v-icon start size="small">mdi-clock</v-icon>
                {{ formatFechaCorta(evento.fecha_inicio) }}
              </v-chip>
              <v-chip size="small" color="success">
                <v-icon start size="small">mdi-account-group</v-icon>
                {{ evento.cupos_disponibles || 0 }} cupos
              </v-chip>
            </div>

            <template v-slot:append>
              <v-btn icon="mdi-chevron-right" variant="text" />
            </template>
          </v-list-item>
          <v-divider v-if="idx < eventosFiltrados.length - 1" />
        </template>
      </v-list>
    </v-card>

    <!-- Dialog: Eventos del día -->
    <v-dialog v-model="dialogEventosDia" max-width="800">
      <v-card v-if="diaSeleccionado">
        <v-card-title class="text-h5 font-weight-bold bg-primary text-white">
          <v-icon class="mr-2">mdi-calendar-today</v-icon>
          Eventos - {{ diaSeleccionado.fecha }}
        </v-card-title>
        <v-card-text class="pa-6">
          <v-row>
            <v-col
              v-for="evento in diaSeleccionado.eventos"
              :key="evento.id"
              cols="12"
            >
              <v-card hover @click="verDetalle(evento.id)" class="mb-3">
                <v-row no-gutters>
                  <v-col cols="4">
                    <v-img :src="getImagenEvento(evento)" height="150" cover />
                  </v-col>
                  <v-col cols="8">
                    <v-card-text>
                      <h4 class="text-h6 font-weight-bold mb-2">{{ evento.titulo }}</h4>
                      <p class="text-body-2 mb-2">{{ evento.descripcion?.substring(0, 80) || '' }}...</p>
                      <div class="d-flex gap-2">
                        <v-chip :color="getCategoriaColor(evento.categoria)" size="small">
                          {{ evento.categoria }}
                        </v-chip>
                        <v-chip size="small">
                          <v-icon start size="small">mdi-clock</v-icon>
                          {{ formatHora(evento.fecha_inicio) }}
                        </v-chip>
                      </div>
                    </v-card-text>
                  </v-col>
                </v-row>
              </v-card>
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn color="primary" @click="dialogEventosDia = false">Cerrar</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useEventosStore } from '@/stores/eventos'
import EventoCard from '@/components/EventoCard.vue'
import { format, startOfMonth, endOfMonth, eachDayOfInterval, isSameDay, addMonths, subMonths } from 'date-fns'
import { es } from 'date-fns/locale'

const router = useRouter()
const eventosStore = useEventosStore()

const categoriaSeleccionada = ref(null)
const vistaActual = ref('grid')
const vista = ref(0)
const mesActual = ref(new Date())
const dialogEventosDia = ref(false)
const diaSeleccionado = ref(null)

const categorias = [
  { valor: 'academico', nombre: 'Académico', color: '#3B82F6', icon: 'mdi-school' },
  { valor: 'cultural', nombre: 'Cultural', color: '#A855F7', icon: 'mdi-palette' },
  { valor: 'deportivo', nombre: 'Deportivo', color: '#10B981', icon: 'mdi-soccer' },
  { valor: 'social', nombre: 'Social', color: '#F59E0B', icon: 'mdi-account-group' },
]

const facultades = [
  'licenciatura en ciencias juridica',
  'Ciencias de la Computación',
  'Ingeniería',
  'Ciencias Sociales',
  'Administración',
  'Derecho',
  'Todas'
]

const diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb']

const eventosFiltrados = computed(() => eventosStore.eventosFiltrados)

const eventosActivos = computed(() => {
  return eventosStore.eventos.filter(e => e.estado === 'activo').length
})

const mesActualTexto = computed(() => {
  return format(mesActual.value, "MMMM 'de' yyyy", { locale: es })
})

const diasDelMes = computed(() => {
  const inicio = startOfMonth(mesActual.value)
  const fin = endOfMonth(mesActual.value)
  const dias = eachDayOfInterval({ start: inicio, end: fin })

  const primerDia = inicio.getDay()
  const diasAnteriores = Array(primerDia).fill(null)

  return [
    ...diasAnteriores.map(() => ({ dia: '', esMesActual: false, eventos: [] })),
    ...dias.map(dia => {
      const eventosDelDia = eventosStore.eventos.filter(evento => {
        if (!evento.fecha_inicio) return false
        return isSameDay(new Date(evento.fecha_inicio), dia)
      })

      return {
        dia: dia.getDate(),
        fecha: format(dia, "d 'de' MMMM", { locale: es }),
        esMesActual: true,
        esHoy: isSameDay(dia, new Date()),
        eventos: eventosDelDia
      }
    })
  ]
})

const getCategoriaColor = (categoria) => {
  const cat = categorias.find(c => c.valor === categoria)
  return cat?.color || '#9CA3AF'
}

const getCategoriaIcon = (categoria) => {
  const cat = categorias.find(c => c.valor === categoria)
  return cat?.icon || 'mdi-tag'
}

const contarPorCategoria = (categoria) => {
  return eventosStore.eventos.filter(e => e.categoria === categoria).length
}

const getImagenEvento = (evento) => {
  console.log('🔍 getImagenEvento llamado para:', evento?.titulo)
  console.log('   - imagen_url:', evento?.imagen_url)
  console.log('   - imagen_principal:', evento?.imagen_principal)

  if (evento?.imagen_url) {
    console.log('✅ Retornando imagen_url')
    return evento.imagen_url
  }

  if (evento?.imagen_principal) {
    const url = `http://localhost:8000/storage/${evento.imagen_principal}`
    console.log('✅ Retornando imagen_principal construida:', url)
    return url
  }

  console.log('⚠️ Retornando imagen por defecto')
  return 'https://img.freepik.com/foto-gratis/hileras-cultivos-agricolas-campo_181624-29934.jpg?semt=ais_hybrid&w=740&q=80'
}

const formatFechaCorta = (fecha) => {
  if (!fecha) return 'Sin fecha'
  return format(new Date(fecha), "d MMM, HH:mm", { locale: es })
}

const formatHora = (fecha) => {
  if (!fecha) return 'Sin hora'
  return format(new Date(fecha), "HH:mm", { locale: es })
}

const filtrarPorCategoria = (categoria) => {
  eventosStore.setFiltro('categoria', categoria || '')
  eventosStore.fetchEventos()
}

const buscarEventos = () => {
  eventosStore.fetchEventos()
}

const limpiarFiltros = () => {
  categoriaSeleccionada.value = null
  eventosStore.limpiarFiltros()
  eventosStore.fetchEventos()
}

const verDetalle = (id) => {
  router.push(`/eventos/${id}`)
}

const mesAnterior = () => {
  mesActual.value = subMonths(mesActual.value, 1)
}

const mesSiguiente = () => {
  mesActual.value = addMonths(mesActual.value, 1)
}

const verEventosDia = (dia) => {
  if (dia.eventos.length > 0) {
    diaSeleccionado.value = dia
    dialogEventosDia.value = true
  }
}

onMounted(() => {
  eventosStore.fetchEventos()
})
</script>

<style scoped>
.animate-card {
  animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.dia-calendario {
  cursor: pointer;
  transition: all 0.3s ease;
}

.dia-con-eventos:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.bg-gradient-primary {
  background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
}
</style>
