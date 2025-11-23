<template>
  <div class="mb-4">
    <label class="block mb-1">Selecciona carrera</label>
    <select v-model="valor" @change="emitir" class="border p-2 rounded w-full">
      <option v-for="c in carreras" :key="c.id" :value="c.id">{{ c.nombre }}</option>
    </select>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'
const props = defineProps({
  carreras: { type: Array, default: () => [] },
  modelValue: [String, Number]
})
const emit = defineEmits(['update:modelValue'])
const valor = ref(props.modelValue ?? null)

watch(() => props.modelValue, (v) => valor.value = v)

const emitir = () => emit('update:modelValue', valor.value)
</script>
