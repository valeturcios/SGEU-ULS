<template>
  <v-app>
    <!-- Contenido Principal -->
    <v-main style="background-color: #f8fafc;">
      <router-view></router-view>
    </v-main>
  </v-app>
</template>

<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useNotificacionesStore } from '@/stores/notificaciones'

const authStore = useAuthStore()
const notificacionesStore = useNotificacionesStore()

onMounted(() => {
  if (authStore.isAuthenticated) {
    notificacionesStore.fetchNoLeidas()

    // Actualizar notificaciones cada 30 segundos
    setInterval(() => {
      notificacionesStore.fetchNoLeidas()
    }, 30000)
  }
})
</script>

<style>
/* Gradiente azul ULS (sin morado) */
.gradient-uls {
  background: linear-gradient(135deg, #ffffff 0%, #edf4ff 100%);
}

.gradient-uls-dark {
  background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
}

/* Texto con gradiente azul */
.text-gradient-blue {
  background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}
</style>
