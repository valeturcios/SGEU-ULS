<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Eventos por Carrera</h1>

    <CarreraSelector :carreras="carreras" v-model="carreraSeleccionada" />

    <div v-if="loading" class="mt-4">Cargando eventos...</div>

    <div v-else class="mt-6">
      <ListaEventos :eventos="eventos" />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'
import CarreraSelector from '@/components/CarreraSelector.vue'
import ListaEventos from '@/components/ListaEventos.vue'

axios.defaults.baseURL = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000/api'

const carreras = ref([])
const carreraSeleccionada = ref(null)
const eventos = ref([])
const loading = ref(false)

const cargarCarreras = async () => {
  try {
    const res = await axios.get('/carreras')
    carreras.value = res.data
    if (carreras.value.length) carreraSeleccionada.value = carreras.value[0].id
  } catch (err) {
    console.error('Error cargando carreras', err)
  }
}

const cargarEventos = async (id) => {
  if (!id) { eventos.value = []; return; }
  loading.value = true
  try {
    const res = await axios.get(`/carreras/${id}/eventos`)
    eventos.value = res.data
  } catch (err) {
    console.error('Error cargando eventos', err)
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  await cargarCarreras()
})

watch(carreraSeleccionada, (newId) => {
  cargarEventos(newId)
})
</script>
