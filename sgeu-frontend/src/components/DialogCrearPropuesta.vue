<template>
  <v-dialog
    :model-value="modelValue"
    @update:model-value="$emit('update:modelValue', $event)"
    max-width="700"
    persistent
  >
    <v-card>
      <v-card-title class="text-h5 font-weight-bold bg-primary text-white pa-6">
        <v-icon class="mr-2" size="32">mdi-lightbulb-on</v-icon>
        Nueva Propuesta de Evento
      </v-card-title>

      <v-card-text class="pa-6">
        <v-form ref="formRef" v-model="valid">
          <!-- Título -->
          <v-text-field
            v-model="form.titulo"
            label="Título del Evento *"
            prepend-inner-icon="mdi-format-title"
            :rules="[rules.required, rules.minLength(5)]"
            counter="100"
            maxlength="100"
            variant="outlined"
            class="mb-4"
            hint="Sé claro y descriptivo"
          />

          <!-- Descripción -->
          <v-textarea
            v-model="form.descripcion"
            label="Descripción *"
            prepend-inner-icon="mdi-text"
            :rules="[rules.required, rules.minLength(20)]"
            counter="500"
            maxlength="500"
            rows="5"
            variant="outlined"
            class="mb-4"
            hint="Explica de qué trata el evento, objetivos y beneficios"
          />

          <!-- Categoría -->
          <v-select
            v-model="form.categoria"
            :items="categorias"
            item-title="nombre"
            item-value="valor"
            label="Categoría *"
            prepend-inner-icon="mdi-tag"
            :rules="[rules.required]"
            variant="outlined"
            class="mb-4"
          >
            <template v-slot:item="{ props, item }">
              <v-list-item v-bind="props">
                <template v-slot:prepend>
                  <v-icon :color="item.raw.color">{{ item.raw.icon }}</v-icon>
                </template>
              </v-list-item>
            </template>

            <template v-slot:selection="{ item }">
              <v-chip :color="item.raw.color" size="small">
                <v-icon start size="small">{{ item.raw.icon }}</v-icon>
                {{ item.raw.nombre }}
              </v-chip>
            </template>
          </v-select>

          <!-- Información importante -->
          <v-alert type="info" variant="tonal" class="mb-4" prominent>
            <v-alert-title>
              <v-icon start>mdi-information</v-icon>
              Importante
            </v-alert-title>
            <div class="text-body-2">
              <ul class="ml-4">
                <li>Tu propuesta será revisada por un organizador</li>
                <li>Recibirás una notificación con la respuesta</li>
                <li>Si es aprobada, podrás proceder a crear el evento completo</li>
                <li>Asegúrate de proporcionar información clara y detallada</li>
              </ul>
            </div>
          </v-alert>

          <!-- Preview -->
          <v-expansion-panels v-if="form.titulo || form.descripcion" class="mb-4">
            <v-expansion-panel>
              <v-expansion-panel-title>
                <v-icon start>mdi-eye</v-icon>
                Vista previa de la propuesta
              </v-expansion-panel-title>
              <v-expansion-panel-text>
                <v-card variant="outlined">
                  <v-card-text>
                    <div v-if="form.titulo" class="mb-3">
                      <div class="text-caption text-grey mb-1">Título:</div>
                      <div class="text-h6 font-weight-bold">{{ form.titulo }}</div>
                    </div>

                    <div v-if="form.descripcion" class="mb-3">
                      <div class="text-caption text-grey mb-1">Descripción:</div>
                      <div class="text-body-2">{{ form.descripcion }}</div>
                    </div>

                    <div v-if="form.categoria">
                      <div class="text-caption text-grey mb-1">Categoría:</div>
                      <v-chip
                        :color="categorias.find(c => c.valor === form.categoria)?.color"
                        size="small"
                      >
                        <v-icon start size="small">
                          {{ categorias.find(c => c.valor === form.categoria)?.icon }}
                        </v-icon>
                        {{ categorias.find(c => c.valor === form.categoria)?.nombre }}
                      </v-chip>
                    </div>
                  </v-card-text>
                </v-card>
              </v-expansion-panel-text>
            </v-expansion-panel>
          </v-expansion-panels>
        </v-form>
      </v-card-text>

      <v-divider />

      <v-card-actions class="pa-6">
        <v-btn
          color="grey"
          variant="text"
          size="large"
          @click="cerrar"
          :disabled="enviando"
          prepend-icon="mdi-close"
        >
          Cancelar
        </v-btn>
        <v-spacer />
        <v-btn
          color="primary"
          variant="elevated"
          size="large"
          @click="guardar"
          :loading="enviando"
          :disabled="!valid"
          prepend-icon="mdi-send"
        >
          Enviar Propuesta
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    default: false
  },
  enviando: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'guardar', 'cerrar'])

const formRef = ref(null)
const valid = ref(false)

const form = ref({
  titulo: '',
  descripcion: '',
  categoria: ''
})

const categorias = [
  { valor: 'academico', nombre: 'Académico', color: '#3B82F6', icon: 'mdi-school' },
  { valor: 'cultural', nombre: 'Cultural', color: '#A855F7', icon: 'mdi-palette' },
  { valor: 'deportivo', nombre: 'Deportivo', color: '#10B981', icon: 'mdi-soccer' },
  { valor: 'social', nombre: 'Social', color: '#F59E0B', icon: 'mdi-account-group' }
]

const rules = {
  required: v => !!v || 'Este campo es requerido',
  minLength: min => v => (v && v.length >= min) || `Mínimo ${min} caracteres`
}

const guardar = async () => {
  if (formRef.value) {
    const { valid: isValid } = await formRef.value.validate()
    if (isValid) {
      emit('guardar', { ...form.value })
    }
  }
}

const cerrar = () => {
  emit('cerrar')
  emit('update:modelValue', false)
}

// Resetear formulario cuando se cierra el dialog
watch(() => props.modelValue, (newVal) => {
  if (!newVal) {
    form.value = {
      titulo: '',
      descripcion: '',
      categoria: ''
    }
    if (formRef.value) {
      formRef.value.resetValidation()
    }
  }
})
</script>

<style scoped>
.v-card-title {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

ul li {
  margin-bottom: 4px;
}
</style>
