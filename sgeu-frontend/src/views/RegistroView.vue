<template>
  <v-app>
    <v-main class="d-flex align-center justify-center gradient-uls-background">
      <v-card max-width="600" width="100%" class="pa-8 rounded-xl elevation-12">
        <!-- Header con logo -->
        <v-card-title class="text-center pa-0 mb-6">
          <div class="w-100 d-flex flex-column align-center">
            <v-img
              src="/src/assets/logo.png"
              alt="Logo ULS"
              width="100"
              contain
              class="mb-3"
            ></v-img>
            <h1 class="text-h4 font-weight-bold text-uls-blue mb-2">Registro</h1>
            <p class="text-subtitle-1 text-grey-darken-1">Sistema de Gestión de Eventos Universitarios</p>
            <p class="text-caption text-grey">Universidad Luterana Salvadoreña</p>
          </div>
        </v-card-title>

        <v-card-text class="pa-0">
          <v-form @submit.prevent="handleRegistro" ref="formRef">
            <v-row>
              <!-- Nombre -->
              <v-col cols="12" sm="6">
                <v-text-field
                  v-model="form.nombre"
                  label="Nombre"
                  prepend-inner-icon="mdi-account"
                  :rules="[rules.required]"
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Apellido -->
              <v-col cols="12" sm="6">
                <v-text-field
                  v-model="form.apellido"
                  label="Apellido"
                  prepend-inner-icon="mdi-account"
                  :rules="[rules.required]"
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Correo -->
              <v-col cols="12">
                <v-text-field
                  v-model="form.correo"
                  label="Correo Electrónico"
                  type="email"
                  prepend-inner-icon="mdi-email"
                  :rules="[rules.required, rules.email]"
                  hint="Usa tu correo institucional"
                  persistent-hint
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Carnet -->
              <v-col cols="12" sm="6">
                <v-text-field
                  v-model="form.carnet"
                  label="Carnet (opcional)"
                  prepend-inner-icon="mdi-card-account-details"
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Teléfono -->
              <v-col cols="12" sm="6">
                <v-text-field
                  v-model="form.telefono"
                  label="Teléfono (opcional)"
                  prepend-inner-icon="mdi-phone"
                  type="tel"
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Contraseña -->
              <v-col cols="12">
                <v-text-field
                  v-model="form.password"
                  label="Contraseña"
                  :type="showPassword ? 'text' : 'password'"
                  prepend-inner-icon="mdi-lock"
                  :append-inner-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
                  @click:append-inner="showPassword = !showPassword"
                  :rules="[rules.required, rules.minLength]"
                  hint="Mínimo 6 caracteres"
                  persistent-hint
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Confirmar Contraseña -->
              <v-col cols="12">
                <v-text-field
                  v-model="form.password_confirm"
                  label="Confirmar Contraseña"
                  :type="showPasswordConfirm ? 'text' : 'password'"
                  prepend-inner-icon="mdi-lock-check"
                  :append-inner-icon="showPasswordConfirm ? 'mdi-eye' : 'mdi-eye-off'"
                  @click:append-inner="showPasswordConfirm = !showPasswordConfirm"
                  :rules="[rules.required, rules.passwordMatch]"
                  color="primary"
                  variant="outlined"
                />
              </v-col>

              <!-- Tipo de Usuario -->
              <v-col cols="12">
                <v-select
                  v-model="form.tipo_usuario"
                  label="Tipo de Usuario"
                  :items="tiposUsuario"
                  item-title="nombre"
                  item-value="valor"
                  prepend-inner-icon="mdi-account-cog"
                  :rules="[rules.required]"
                  color="primary"
                  variant="outlined"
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

              <!-- Alerta de términos -->
              <v-col cols="12">
                <v-alert color="primary" variant="tonal" density="compact">
                  <template v-slot:prepend>
                    <v-icon>mdi-information</v-icon>
                  </template>
                  Al registrarte, aceptas los términos y condiciones del uso del sistema
                </v-alert>
              </v-col>

              <!-- Botón de registro -->
              <v-col cols="12">
                <v-btn
                  type="submit"
                  color="primary"
                  size="large"
                  block
                  :loading="loading"
                  class="text-white font-weight-bold"
                  elevation="2"
                >
                  <v-icon start>mdi-account-plus</v-icon>
                  Registrarse
                </v-btn>
              </v-col>

              <!-- Link a login -->
              <v-col cols="12">
                <v-divider class="my-2"></v-divider>
                <div class="text-center mt-4">
                  <span class="text-body-2 text-grey-darken-1">
                    ¿Ya tienes cuenta?
                    <router-link to="/login" class="text-primary text-decoration-none font-weight-bold">
                      Inicia sesión aquí
                    </router-link>
                  </span>
                </div>
              </v-col>
            </v-row>
          </v-form>
        </v-card-text>
      </v-card>

      <!-- Snackbar para notificaciones -->
      <v-snackbar
        v-model="snackbar.show"
        :color="snackbar.color"
        :timeout="3000"
        location="top"
      >
        <div class="d-flex align-center">
          <v-icon start>{{ snackbar.icon }}</v-icon>
          {{ snackbar.text }}
        </div>
        <template v-slot:actions>
          <v-btn variant="text" @click="snackbar.show = false">
            Cerrar
          </v-btn>
        </template>
      </v-snackbar>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const formRef = ref(null)
const form = ref({
  nombre: '',
  apellido: '',
  correo: '',
  carnet: '',
  telefono: '',
  password: '',
  password_confirm: '',
  tipo_usuario: 'estudiante',
})

const showPassword = ref(false)
const showPasswordConfirm = ref(false)
const loading = ref(false)

const snackbar = ref({
  show: false,
  text: '',
  color: 'success',
  icon: 'mdi-check-circle'
})

const tiposUsuario = [
  {
    valor: 'estudiante',
    nombre: 'Estudiante',
    icon: 'mdi-school',
    color: 'primary'
  },
  {
    valor: 'organizador',
    nombre: 'Organizador',
    icon: 'mdi-account-cog',
    color: 'secondary'
  },
]

const rules = {
  required: value => !!value || 'Campo requerido',
  email: value => /.+@.+\..+/.test(value) || 'Correo inválido',
  minLength: value => value.length >= 6 || 'Mínimo 6 caracteres',
  passwordMatch: value => value === form.value.password || 'Las contraseñas no coinciden',
}

const handleRegistro = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  loading.value = true
  try {
    const { password_confirm, ...userData } = form.value
    await authStore.registro(userData)

    snackbar.value = {
      show: true,
      text: '¡Registro exitoso! Bienvenido al Campus Virtual ULS',
      color: 'success',
      icon: 'mdi-check-circle'
    }

    setTimeout(() => {
      router.push('/')
    }, 1500)
  } catch (error) {
    snackbar.value = {
      show: true,
      text: error.response?.data?.error || 'Error al registrarse. Intenta nuevamente.',
      color: 'error',
      icon: 'mdi-alert-circle'
    }
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
/* Gradiente azul ULS para el fondo */
.gradient-uls-background {
  min-height: 100vh;
  background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Color de texto azul ULS */
.text-uls-blue {
  color: #1e3a8a !important;
}

/* Animación suave para el card */
.v-card {
  animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Estilo para los campos de texto en focus */
:deep(.v-field--focused) {
  border-color: #1e3a8a;
}

/* Estilo para los botones */
.v-btn.bg-primary {
  background-color: #1e3a8a !important;
}

.v-btn.bg-primary:hover {
  background-color: #1e40af !important;
  transform: translateY(-2px);
  box-shadow: 0 8px 16px rgba(30, 58, 138, 0.3);
}

/* Links con color azul ULS */
a.text-primary {
  color: #1e3a8a !important;
  transition: color 0.3s ease;
}

a.text-primary:hover {
  color: #3b82f6 !important;
  text-decoration: underline !important;
}
</style>
