<template>
  <div>
    <v-btn
      prepend-icon="mdi-arrow-left"
      variant="text"
      class="mb-4"
      @click="$router.back()"
    >
      Volver
    </v-btn>

    <v-card class="pa-6">
      <v-card-title class="text-h4 font-weight-bold mb-6 pa-0">
        Crear Nuevo Evento
      </v-card-title>

      <v-form ref="formRef" @submit.prevent="handleSubmit">
        <v-row>
          <!-- Título -->
          <v-col cols="12">
            <v-text-field
              v-model="form.titulo"
              label="Título del Evento"
              prepend-inner-icon="mdi-format-title"
              :rules="[rules.required]"
              counter="200"
              maxlength="200"
            />
          </v-col>

          <!-- Descripción -->
          <v-col cols="12">
            <v-textarea
              v-model="form.descripcion"
              label="Descripción"
              prepend-inner-icon="mdi-text"
              :rules="[rules.required]"
              rows="4"
              counter="1000"
              maxlength="1000"
            />
          </v-col>

          <!-- Categoría -->
          <v-col cols="12" md="6">
            <v-select
              v-model="form.categoria"
              label="Categoría"
              :items="categorias"
              item-title="nombre"
              item-value="valor"
              prepend-inner-icon="mdi-tag"
              :rules="[rules.required]"
            >
              <template v-slot:item="{ props, item }">
                <v-list-item v-bind="props">
                  <template v-slot:prepend>
                    <v-icon :color="item.raw.color">{{ item.raw.icon }}</v-icon>
                  </template>
                </v-list-item>
              </template>
            </v-select>
          </v-col>

          <!-- Facultad -->
          <v-col cols="12" md="6">
            <v-select
              v-model="form.facultad"
              label="Facultad"
              :items="facultades"
              prepend-inner-icon="mdi-school"
              :rules="[rules.required]"
            />
          </v-col>

          <!-- Fecha de Inicio -->
          <v-col cols="12" md="6">
            <v-text-field
              v-model="form.fecha_inicio"
              label="Fecha de Inicio"
              type="datetime-local"
              prepend-inner-icon="mdi-calendar-start"
              :rules="[rules.required]"
            />
          </v-col>

          <!-- Fecha de Fin -->
          <v-col cols="12" md="6">
            <v-text-field
              v-model="form.fecha_fin"
              label="Fecha de Fin"
              type="datetime-local"
              prepend-inner-icon="mdi-calendar-end"
              :rules="[rules.required, rules.fechaFin]"
            />
          </v-col>

          <!-- Ubicación -->
          <v-col cols="12" md="8">
            <v-text-field
              v-model="form.ubicacion"
              label="Ubicación"
              prepend-inner-icon="mdi-map-marker"
              :rules="[rules.required]"
              placeholder="Ej: Auditorio Principal"
            />
          </v-col>

          <!-- Capacidad -->
          <v-col cols="12" md="4">
            <v-text-field
              v-model.number="form.capacidad_maxima"
              label="Capacidad Máxima"
              type="number"
              prepend-inner-icon="mdi-account-group"
              :rules="[rules.required, rules.minCapacidad]"
              min="1"
            />
          </v-col>

          <!-- Imagen Principal con v-file-input -->
          <v-col cols="12">
            <v-file-input
              v-model="imagenArchivo"
              label="Imagen Principal (Opcional)"
              prepend-icon="mdi-camera"
              accept="image/*"
              show-size
              :rules="[rules.fileSize]"
              @change="previewImagen"
              hint="Tamaño máximo: 2MB. Formatos: JPG, PNG, WEBP"
              persistent-hint
            >
              <template v-slot:selection="{ fileNames }">
                <v-chip color="primary" label>
                  {{ fileNames[0] }}
                </v-chip>
              </template>
            </v-file-input>
          </v-col>

          <!-- Preview de la imagen -->
          <v-col cols="12" v-if="imagePreview">
            <v-card>
              <v-img :src="imagePreview" height="300" cover />
              <v-card-actions>
                <v-btn color="error" variant="text" @click="removeImagen">
                  Eliminar imagen
                </v-btn>
              </v-card-actions>
            </v-card>
          </v-col>

          <!-- Información adicional -->
          <v-col cols="12">
            <v-alert type="info" variant="tonal" class="mb-0">
              <v-alert-title>Información Importante</v-alert-title>
              <ul class="mt-2">
                <li>La imagen debe ser menor a 2MB</li>
                <li>Formatos aceptados: JPG, PNG, WEBP</li>
                <li>Una vez creado, los participantes podrán registrarse inmediatamente</li>
              </ul>
            </v-alert>
          </v-col>

          <!-- Botones -->
          <v-col cols="12">
            <div class="d-flex gap-3">
              <v-btn
                type="submit"
                color="primary"
                size="large"
                :loading="loading"
                prepend-icon="mdi-check"
                class="flex-grow-1"
              >
                Crear Evento
              </v-btn>

              <v-btn
                color="grey"
                size="large"
                variant="outlined"
                @click="$router.back()"
              >
                Cancelar
              </v-btn>
            </div>
          </v-col>
        </v-row>
      </v-form>
    </v-card>

    <!-- Snackbar -->
    <v-snackbar v-model="snackbar.show" :color="snackbar.color" :timeout="3000">
      {{ snackbar.text }}
    </v-snackbar>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useEventosStore } from '@/stores/eventos'

const router = useRouter()
const eventosStore = useEventosStore()

const formRef = ref(null)
const loading = ref(false)
const imagePreview = ref(null)
const imagenArchivo = ref(null) // Archivo único
const snackbar = ref({ show: false, text: '', color: 'success' })

const form = ref({
  titulo: '',
  descripcion: '',
  fecha_inicio: '',
  fecha_fin: '',
  ubicacion: '',
  categoria: '',
  facultad: '',
  capacidad_maxima: 50,
})

const categorias = [
  { valor: 'academico', nombre: 'Académico', color: 'blue', icon: 'mdi-school' },
  { valor: 'cultural', nombre: 'Cultural', color: 'purple', icon: 'mdi-palette' },
  { valor: 'deportivo', nombre: 'Deportivo', color: 'green', icon: 'mdi-soccer' },
  { valor: 'social', nombre: 'Social', color: 'orange', icon: 'mdi-account-group' },
]

const facultades = [
  'licenciatura en Ciencias de la Computación',
  'Ingeniería agroecologia',
  'licenciatura en trabajo social',
  'Administración de empresas',
  'licenciatura en teologia',
  'licenciatura en psicologia',
  'licenciatura en ciencias juridica',
  'Todas'
]

const rules = {
  required: value => !!value || 'Campo requerido',
  minCapacidad: value => value >= 1 || 'La capacidad debe ser al menos 1',
  fechaFin: value => {
    if (!form.value.fecha_inicio || !value) return true
    return new Date(value) > new Date(form.value.fecha_inicio) ||
           'La fecha de fin debe ser posterior a la fecha de inicio'
  },
 fileSize: value => {
  if (!value) return true   // Cuando no hay archivo

  return value.size < 2097152 || 'La imagen debe ser menor a 2MB'
}

}

const previewImagen = (event) => {
  const files = event.target.files
  if (files && files.length > 0) {
    const file = files[0]
    imagenArchivo.value = file // Guardar el archivo directamente

    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const removeImagen = () => {
  imagenArchivo.value = null
  imagePreview.value = null
}

const handleSubmit = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  loading.value = true
  try {
    // Preparar datos del formulario
    const formData = {
  ...form.value,
  imagen_principal: imagenArchivo.value || null
}

    await eventosStore.crearEvento(formData)

    snackbar.value = {
      show: true,
      text: '¡Evento creado exitosamente!',
      color: 'success'
    }

    setTimeout(() => {
      router.push('/')
    }, 1500)
  } catch (error) {
    console.error('Error completo:', error)
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al crear evento',
      color: 'error'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.gap-3 {
  gap: 12px;
}
</style>
