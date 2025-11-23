<template>
  <v-dialog
    :model-value="modelValue"
    @update:model-value="$emit('update:modelValue', $event)"
    max-width="600"
    persistent
  >
    <v-card>
      <v-card-title
        class="text-h5 font-weight-bold text-white pa-6"
        :class="form.estado === 'aprobada' ? 'bg-success' : 'bg-error'"
      >
        <v-icon class="mr-2" size="32">
          {{ form.estado === 'aprobada' ? 'mdi-check-circle' : 'mdi-close-circle' }}
        </v-icon>
        {{ form.estado === 'aprobada' ? 'Aprobar' : 'Rechazar' }} Propuesta
      </v-card-title>

      <v-card-text class="pa-6">
        <v-alert
          :type="form.estado === 'aprobada' ? 'success' : 'warning'"
          variant="tonal"
          class="mb-6"
          prominent
        >
          <v-alert-title class="text-h6 mb-2">
            <v-icon start>mdi-information</v-icon>
            {{ form.estado === 'aprobada'
              ? '¿Estás seguro de aprobar esta propuesta?'
              : '¿Estás seguro de rechazar esta propuesta?'
            }}
          </v-alert-title>
          <div class="text-body-2">
            {{ form.estado === 'aprobada'
              ? 'El estudiante será notificado y podrá proceder con la organización del evento.'
              : 'El estudiante será notificado sobre el rechazo. Proporciona una razón clara y constructiva.'
            }}
          </div>
        </v-alert>

        <v-form ref="formRef" v-model="valid">
          <v-textarea
            v-model="form.comentarios"
            :label="form.estado === 'aprobada'
              ? 'Comentarios (opcional)'
              : 'Motivo del rechazo *'"
            prepend-inner-icon="mdi-message-text"
            :rules="form.estado === 'rechazada' ? [rules.required] : []"
            rows="5"
            variant="outlined"
            counter="300"
            maxlength="300"
            :placeholder="form.estado === 'aprobada'
              ? '¡Felicitaciones! Tu propuesta ha sido aprobada...'
              : 'Explica de manera clara por qué se rechaza la propuesta...'"
            class="mb-4"
          >
            <template v-slot:prepend-inner>
              <v-icon color="primary">mdi-message-text</v-icon>
            </template>
          </v-textarea>

          <v-divider class="my-4" />

          <!-- Vista previa del mensaje -->
          <div class="preview-section pa-4 rounded" :class="form.estado === 'aprobada' ? 'bg-success-lighten' : 'bg-error-lighten'">
            <div class="text-caption text-grey-darken-1 mb-2">
              <v-icon size="small" class="mr-1">mdi-eye</v-icon>
              Vista previa del mensaje al estudiante:
            </div>
            <div class="text-body-2">
              <strong>Estado:</strong> {{ form.estado === 'aprobada' ? 'Aprobada' : 'Rechazada' }}
            </div>
            <div class="text-body-2 mt-2" v-if="form.comentarios">
              <strong>Comentario:</strong> {{ form.comentarios || '(Sin comentarios)' }}
            </div>
            <div class="text-caption text-grey mt-2" v-else>
              <em>{{ form.estado === 'aprobada'
                ? 'No se enviará comentario adicional'
                : 'Se requiere un comentario para el rechazo' }}</em>
            </div>
          </div>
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
          :color="form.estado === 'aprobada' ? 'success' : 'error'"
          variant="elevated"
          size="large"
          @click="confirmar"
          :loading="enviando"
          :disabled="!valid"
          :prepend-icon="form.estado === 'aprobada' ? 'mdi-check-bold' : 'mdi-close-thick'"
        >
          {{ form.estado === 'aprobada' ? 'Aprobar Propuesta' : 'Rechazar Propuesta' }}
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
  form: {
    type: Object,
    default: () => ({
      propuestaId: null,
      estado: '',
      comentarios: ''
    })
  },
  enviando: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue', 'confirmar'])

const formRef = ref(null)
const valid = ref(false)

const rules = {
  required: v => !!v || 'Este campo es requerido'
}

const confirmar = async () => {
  if (formRef.value) {
    const { valid: isValid } = await formRef.value.validate()
    if (isValid) {
      emit('confirmar')
    }
  }
}

const cerrar = () => {
  emit('update:modelValue', false)
}

// Resetear formulario cuando se cierra el dialog
watch(() => props.modelValue, (newVal) => {
  if (!newVal && formRef.value) {
    formRef.value.resetValidation()
  }
})
</script>

<style scoped>
.bg-success-lighten {
  background-color: rgba(76, 175, 80, 0.1);
  border-left: 4px solid #4CAF50;
}

.bg-error-lighten {
  background-color: rgba(244, 67, 54, 0.1);
  border-left: 4px solid #F44336;
}

.preview-section {
  transition: all 0.3s ease;
}

.v-card-title {
  transition: background-color 0.3s ease;
}
</style>
