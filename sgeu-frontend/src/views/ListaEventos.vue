<template>
  <div>
    <div v-if="eventos.length === 0">No hay eventos para esta carrera.</div>
    <div class="grid gap-4" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
      <EventCard v-for="e in eventos" :key="e.id" :evento="e" />
    </div>
  </div>
</template>

<script setup>
import EventCard from '@/components/EventCard.vue'
const props = defineProps({ eventos: { type: Array, default: () => [] } })
</script>
