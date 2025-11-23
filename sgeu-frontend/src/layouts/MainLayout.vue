<template>
  <v-app>
    <!-- App Bar -->
    <v-app-bar style="background: linear-gradient(#1e3a8a 100%)"  elevation="1" height="70">
      <v-app-bar-nav-icon @click="drawer = !drawer" class="d-lg-none" />

      <v-toolbar-title class="font-weight-bold text-h5 text-white">
        SGEU
      </v-toolbar-title>

      <v-spacer />

      <!-- Notificaciones -->
      <v-menu offset-y max-width="400">
        <template v-slot:activator="{ props }">
          <v-btn icon v-bind="props" class="mr-2">
            <v-badge :content="notificacionesStore.noLeidas" color="error" v-if="notificacionesStore.noLeidas > 0">
              <v-icon >mdi-bell</v-icon>
            </v-badge>
            <v-icon v-else color="white">mdi-bell-outline</v-icon>
          </v-btn>
        </template>

        <v-card>
          <v-card-title class="d-flex justify-space-between align-center">
            <span>Notificaciones</span>
            <v-btn
              v-if="notificacionesStore.notificaciones.length > 0"
              size="small"
              variant="text"
              @click="notificacionesStore.marcarTodasLeidas()"
            >
              Leer todas
            </v-btn>
          </v-card-title>

          <v-divider />

          <v-list v-if="notificacionesStore.notificaciones.length > 0" max-height="400">
            <v-list-item
              v-for="notif in notificacionesStore.notificaciones.slice(0, 5)"
              :key="notif.id"
              @click="notificacionesStore.marcarLeida(notif.id)"
              :class="{ 'bg-blue-50': !notif.leida }"
            >
              <v-list-item-title class="font-weight-bold">{{ notif.titulo }}</v-list-item-title>
              <v-list-item-subtitle>{{ notif.mensaje }}</v-list-item-subtitle>
              <template v-slot:prepend>
                <v-icon :color="getIconColor(notif.tipo)">{{ getIcon(notif.tipo) }}</v-icon>
              </template>
            </v-list-item>
          </v-list>

          <v-card-text v-else class="text-center text-grey">
            No tienes notificaciones
          </v-card-text>
        </v-card>
      </v-menu>

      <!-- Usuario -->
      <v-menu offset-y>
        <template v-slot:activator="{ props }">
          <v-btn v-bind="props" class="text-none">
            <v-avatar color="secondary" size="35" class="mr-2">
              <span class="text-white">{{ authStore.user?.nombre?.charAt(0) }}</span>
            </v-avatar>
            <div class="d-none d-sm-flex flex-column align-start mr-2">
              <span class="text-body-2 font-weight-bold">{{ authStore.user?.nombre }} {{ authStore.user?.apellido }}</span>
              <span class="text-caption text-grey">{{ authStore.user?.tipo_usuario }}</span>
            </div>
            <v-icon>mdi-chevron-down</v-icon>
          </v-btn>
        </template>

        <v-list>
          <v-list-item @click="$router.push('/perfil')">
            <template v-slot:prepend>
              <v-icon>mdi-account</v-icon>
            </template>
            <v-list-item-title>Mi Perfil</v-list-item-title>
          </v-list-item>

          <v-divider />

          <v-list-item @click="handleLogout">
            <template v-slot:prepend>
              <v-icon color="error">mdi-logout</v-icon>
            </template>
            <v-list-item-title class="text-error">Cerrar Sesión</v-list-item-title>
          </v-list-item>
        </v-list>
      </v-menu>
    </v-app-bar>

    <!-- Navigation Drawer -->
    <v-navigation-drawer v-model="drawer" :permanent="$vuetify.display.lgAndUp" width="260">
      <v-list nav>
        <v-list-item
          v-for="item in menuItems"
          :key="item.to"
          :to="item.to"
          :prepend-icon="item.icon"
          :title="item.title"
          rounded="lg"
          class="mb-1"
          color="primary"
        />
      </v-list>
    </v-navigation-drawer>

    <!-- Main Content -->
    <v-main style="background-color: #F9FAFB;">
      <v-container fluid class="pa-6">
        <router-view />
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { useNotificacionesStore } from '@/stores/notificaciones'

const router = useRouter()
const authStore = useAuthStore()
const notificacionesStore = useNotificacionesStore()

const drawer = ref(true)

const menuItems = computed(() => {
  const items = [
    { title: 'Eventos', icon: 'mdi-calendar', to: '/' },
    { title: 'Mis Eventos', icon: 'mdi-account-check', to: '/mis-eventos' },
  ]

  if (authStore.isOrganizador) {
    items.push({ title: 'Crear Evento', icon: 'mdi-plus-circle', to: '/crear-evento' })
    items.push({ title: 'Estadísticas', icon: 'mdi-chart-line', to: '/estadisticas' })
  }

  items.push({ title: 'Propuestas', icon: 'mdi-file-document', to: '/propuestas' })

  return items
})

const getIcon = (tipo) => {
  const icons = {
    recordatorio: 'mdi-clock-alert',
    confirmacion: 'mdi-check-circle',
    actualizacion: 'mdi-information',
    cancelacion: 'mdi-close-circle'
  }
  return icons[tipo] || 'mdi-bell'
}

const getIconColor = (tipo) => {
  const colors = {
    recordatorio: 'warning',
    confirmacion: 'success',
    actualizacion: 'info',
    cancelacion: 'error'
  }
  return colors[tipo] || 'grey'
}

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}

onMounted(() => {
  notificacionesStore.fetchNotificaciones()
  notificacionesStore.fetchNoLeidas()
})
</script>
