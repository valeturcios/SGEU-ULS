<template>
  <v-container class="py-8">
    <!-- Header con título y botón de edición -->
    <div class="d-flex justify-space-between align-center mb-6">
      <h1 class="text-h4 font-weight-bold">Mi Perfil</h1>
    </div>

    <!-- Loading State -->
    <v-card v-if="loading" class="pa-6">
      <v-skeleton-loader type="avatar, article, article"></v-skeleton-loader>
    </v-card>

    <!-- Contenido del Perfil -->
    <template v-else-if="user">
      <!-- Tarjeta Principal con Avatar -->
      <v-card class="mb-4 overflow-visible">
        <v-card-text>
          <v-row>
            <!-- Avatar Section -->
            <v-col cols="12" md="3" class="text-center">
              <v-avatar size="120" color="primary" class="mb-4">
                <span class="text-h3 text-white">
                  {{ getInitials(user.nombre, user.apellido) }}
                </span>
              </v-avatar>
              <div class="text-h6 font-weight-bold">
                {{ user.nombre }} {{ user.apellido }}
              </div>
              <v-chip
                :color="getUserTypeColor(user.tipo_usuario)"
                size="small"
                class="mt-2"
              >
                {{ user.tipo_usuario }}
              </v-chip>
            </v-col>

            <!-- Información del Usuario -->
            <v-col cols="12" md="9">
              <v-form ref="form" v-model="valid">
                <v-row>
                  <!-- Nombre -->
                  <v-col cols="12" sm="6">
                    <v-text-field
                      v-model="formData.nombre"
                      label="Nombre"
                      prepend-inner-icon="mdi-account"
                      :readonly="!editMode"
                      :variant="editMode ? 'outlined' : 'plain'"
                      :rules="editMode ? [rules.required] : []"
                      density="comfortable"
                    ></v-text-field>
                  </v-col>

                  <!-- Apellido -->
                  <v-col cols="12" sm="6">
                    <v-text-field
                      v-model="formData.apellido"
                      label="Apellido"
                      prepend-inner-icon="mdi-account"
                      :readonly="!editMode"
                      :variant="editMode ? 'outlined' : 'plain'"
                      :rules="editMode ? [rules.required] : []"
                      density="comfortable"
                    ></v-text-field>
                  </v-col>

                  <!-- Correo -->
                  <v-col cols="12" sm="6">
                    <v-text-field
                      v-model="formData.correo"
                      label="Correo Electrónico"
                      prepend-inner-icon="mdi-email"
                      :readonly="!editMode"
                      :variant="editMode ? 'outlined' : 'plain'"
                      :rules="editMode ? [rules.required, rules.email] : []"
                      density="comfortable"
                    ></v-text-field>
                  </v-col>

                  <!-- Teléfono -->
                  <v-col cols="12" sm="6">
                    <v-text-field
                      v-model="formData.telefono"
                      label="Teléfono"
                      prepend-inner-icon="mdi-phone"
                      :readonly="!editMode"
                      :variant="editMode ? 'outlined' : 'plain'"
                      density="comfortable"
                    ></v-text-field>
                  </v-col>

                  <!-- Carnet -->
                  <v-col cols="12" sm="6">
                    <v-text-field
                      v-model="formData.carnet"
                      label="Carnet"
                      prepend-inner-icon="mdi-card-account-details"
                      :readonly="!editMode"
                      :variant="editMode ? 'outlined' : 'plain'"
                      density="comfortable"
                    ></v-text-field>
                  </v-col>

                  <!-- Tipo de Usuario (solo lectura) -->
                  <v-col cols="12" sm="6">
                    <v-text-field
                      v-model="formData.tipo_usuario"
                      label="Tipo de Usuario"
                      prepend-inner-icon="mdi-shield-account"
                      readonly
                      variant="plain"
                      density="comfortable"
                    ></v-text-field>
                  </v-col>
                </v-row>

                <!-- Botones de Acción (modo edición) -->
                <v-row v-if="editMode" class="mt-2">
                  <v-col cols="12">
                    <v-btn
                      color="primary"
                      @click="saveProfile"
                      :loading="saving"
                      :disabled="!valid"
                      class="mr-2"
                    >
                      <v-icon left>mdi-content-save</v-icon>
                      Guardar Cambios
                    </v-btn>
                    <v-btn
                      color="grey"
                      variant="outlined"
                      @click="cancelEdit"
                    >
                      <v-icon left>mdi-cancel</v-icon>
                      Cancelar
                    </v-btn>
                  </v-col>
                </v-row>
              </v-form>
            </v-col>
          </v-row>
        </v-card-text>
      </v-card>

      <!-- Tarjeta de Estadísticas (opcional) -->
      <v-row>
        <v-col cols="12" sm="4">
          <v-card color="blue-lighten-5">
            <v-card-text>
              <div class="d-flex align-center">
                <v-icon size="40" color="blue" class="mr-4">mdi-calendar-check</v-icon>
                <div>
                  <div class="text-caption text-grey-darken-1">Miembro desde</div>
                  <div class="text-h6 font-weight-bold">
                    {{ formatDate(user.created_at) }}
                  </div>
                </div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>

        <v-col cols="12" sm="4">
          <v-card color="green-lighten-5">
            <v-card-text>
              <div class="d-flex align-center">
                <v-icon size="40" color="green" class="mr-4">mdi-check-circle</v-icon>
                <div>
                  <div class="text-caption text-grey-darken-1">Estado</div>
                  <div class="text-h6 font-weight-bold">Activo</div>
                </div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>

        <v-col cols="12" sm="4">
          <v-card color="purple-lighten-5">
            <v-card-text>
              <div class="d-flex align-center">
                <v-icon size="40" color="purple" class="mr-4">mdi-shield-check</v-icon>
                <div>
                  <div class="text-caption text-grey-darken-1">Verificación</div>
                  <div class="text-h6 font-weight-bold">Verificado</div>
                </div>
              </div>
            </v-card-text>
          </v-card>
        </v-col>
      </v-row>
    </template>

    <!-- Error State -->
    <v-alert v-else type="error" class="mt-6" prominent>
      <v-row align="center">
        <v-col class="grow">
          No se pudo cargar la información del perfil. Por favor, intenta nuevamente.
        </v-col>
        <v-col class="shrink">
          <v-btn color="white" variant="outlined" @click="loadProfile">
            Reintentar
          </v-btn>
        </v-col>
      </v-row>
    </v-alert>

    <!-- Snackbar para notificaciones -->
    <v-snackbar
      v-model="snackbar.show"
      :color="snackbar.color"
      :timeout="3000"
      location="top"
    >
      {{ snackbar.message }}
      <template v-slot:actions>
        <v-btn variant="text" @click="snackbar.show = false">
          Cerrar
        </v-btn>
      </template>
    </v-snackbar>
  </v-container>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import axios from 'axios'

const user = ref(null)
const loading = ref(true)
const editMode = ref(false)
const saving = ref(false)
const valid = ref(false)
const form = ref(null)

const formData = reactive({
  nombre: '',
  apellido: '',
  correo: '',
  telefono: '',
  carnet: '',
  tipo_usuario: ''
})

const snackbar = reactive({
  show: false,
  message: '',
  color: 'success'
})

// Reglas de validación
const rules = {
  required: value => !!value || 'Este campo es requerido',
  email: value => {
    const pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    return pattern.test(value) || 'Correo electrónico inválido'
  }
}

// Obtener iniciales para el avatar
const getInitials = (nombre, apellido) => {
  return `${nombre?.charAt(0) || ''}${apellido?.charAt(0) || ''}`.toUpperCase()
}

// Color según tipo de usuario
const getUserTypeColor = (tipo) => {
  const colors = {
    'admin': 'red',
    'administrador': 'red',
    'profesor': 'blue',
    'estudiante': 'green',
    'usuario': 'grey'
  }
  return colors[tipo?.toLowerCase()] || 'grey'
}

// Formatear fecha
const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('es-ES', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

// Cargar perfil
const loadProfile = async () => {
  loading.value = true
  try {
    const token = localStorage.getItem('token')
    const res = await axios.get('http://localhost:8000/api/auth/user', {
      headers: {
        Authorization: `Bearer ${token}`
      }
    })
    user.value = res.data

    // Copiar datos al formulario
    Object.keys(formData).forEach(key => {
      formData[key] = res.data[key] || ''
    })
  } catch (error) {
    console.error('Error al obtener el perfil:', error)
    showSnackbar('Error al cargar el perfil', 'error')
  } finally {
    loading.value = false
  }
}

// Habilitar modo edición
const enableEditMode = () => {
  editMode.value = true
}

// Cancelar edición
const cancelEdit = () => {
  editMode.value = false
  // Restaurar valores originales
  Object.keys(formData).forEach(key => {
    formData[key] = user.value[key] || ''
  })
}

// Guardar perfil
const saveProfile = async () => {
  if (!valid.value) return

  saving.value = true
  try {
    const token = localStorage.getItem('token')
    const res = await axios.put(
      'http://localhost:8000/api/auth/user',
      formData,
      {
        headers: {
          Authorization: `Bearer ${token}`
        }
      }
    )

    user.value = res.data
    editMode.value = false
    showSnackbar('Perfil actualizado correctamente', 'success')
  } catch (error) {
    console.error('Error al actualizar el perfil:', error)
    showSnackbar('Error al actualizar el perfil', 'error')
  } finally {
    saving.value = false
  }
}

// Mostrar notificación
const showSnackbar = (message, color = 'success') => {
  snackbar.message = message
  snackbar.color = color
  snackbar.show = true
}

// Cargar perfil al montar
onMounted(() => {
  loadProfile()
})
</script>

<style scoped>
.v-text-field--plain {
  font-weight: 500;
}
</style>
