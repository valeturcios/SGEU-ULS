
<template>
  <v-app>
    <v-main class="d-flex align-center justify-center fill-height gradient-uls">
      <v-card max-width="450" width="100%" class="pa-8 rounded-xl elevation-12">
        <v-card-title class="text-center pa-0 mb-6">
          <div class="w-100 d-flex flex-column align-center">
            <v-img
              src="/src/assets/logo.png"
              alt="Logo ULS"
              width="120"
              contain
              class="mb-3"
            ></v-img>
            <p class="text-body-2 text-grey-darken-1 mb-0">
              Sistema de Gestión de Eventos Universitarios
            </p>
            <p class="text-caption text-grey">
              Universidad Luterana Salvadoreña
            </p>
          </div>
        </v-card-title>

        <v-card-text class="pa-0">
          <v-form @submit.prevent="handleLogin" ref="formRef">
            <v-text-field
              v-model="form.correo"
              label="Correo Electrónico"
              type="email"
              prepend-inner-icon="mdi-email"
              :rules="[rules.required, rules.email]"
              color="primary"
              class="mb-3"
            />

            <v-text-field
              v-model="form.password"
              label="Contraseña"
              :type="showPassword ? 'text' : 'password'"
              prepend-inner-icon="mdi-lock"
              :append-inner-icon="showPassword ? 'mdi-eye' : 'mdi-eye-off'"
              @click:append-inner="showPassword = !showPassword"
              :rules="[rules.required]"
              color="primary"
              class="mb-4"
            />

            <v-btn
              type="submit"
              color="primary"
              size="large"
              block
              :loading="loading"
              class="mb-4 text-white"
              elevation="2"
            >
              Iniciar Sesión
            </v-btn>

            <div class="text-center">
              <span class="text-caption text-grey-darken-1">
                ¿No tienes cuenta?
                <router-link to="/registro" class="text-primary text-decoration-none font-weight-bold">
                  Regístrate
                </router-link>
              </span>
            </div>
          </v-form>
        </v-card-text>
      </v-card>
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
const form = ref({ correo: '', password: '' })
const showPassword = ref(false)
const loading = ref(false)

const rules = {
  required: value => !!value || 'Campo requerido',
  email: value => /.+@.+\..+/.test(value) || 'Correo inválido',
}

const handleLogin = async () => {
  const { valid } = await formRef.value.validate()
  if (!valid) return

  loading.value = true
  try {
    await authStore.login(form.value)
    router.push('/')
  } catch (error) {
    console.error('Error login:', error)
  } finally {
    loading.value = false
  }
}
</script>

<style scoped>
.gradient-uls {
  background: linear-gradient(135deg, #ffffff 0%, #f3f7ff 100%);
}
</style>
