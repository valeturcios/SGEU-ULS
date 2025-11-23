import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/LoginView.vue'),
      meta: { requiresGuest: true }
    },
    {
      path: '/registro',
      name: 'registro',
      component: () => import('@/views/RegistroView.vue'),
      meta: { requiresGuest: true }
    },
    {
      path: '/',
      component: () => import('@/layouts/MainLayout.vue'),
      meta: { requiresAuth: true },
      children: [
        {
          path: '',
          name: 'home',
          component: () => import('@/views/EventosView.vue'),
        },
        {
          path: '/eventos/:id',
          name: 'evento-detalle',
          component: () => import('@/views/EventoDetalleView.vue'),
        },
        {
          path: '/crear-evento',
          name: 'crear-evento',
          component: () => import('@/views/CrearEventoView.vue'),
          meta: { requiresOrganizador: true }
        },
        {
        path: '/editar-evento/:id',
         name: 'EditarEvento',
          component: () => import('@/views/EditarEventosView.vue')
        },
        {
          path: '/mis-eventos',
          name: 'mis-eventos',
          component: () => import('@/views/MisEventosView.vue'),
        },
         {
            path: '/perfil',
            name: 'Perfil',
            component: () => import('@/views/Perfilview.vue'),
         },
        {
          path: '/propuestas',
          name: 'propuestas',
          component: () => import('@/views/PropuestasView.vue'),
        },
        {
          path: '/estadisticas',
          name: 'estadisticas',
          component: () => import('@/views/EstadisticasView.vue'),
          meta: { requiresOrganizador: true }
        },
      ],
    },
  ],
})

// Guard de navegación
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.meta.requiresAuth && !authStore.isAuthenticated) {
    next('/login')
  } else if (to.meta.requiresGuest && authStore.isAuthenticated) {
    next('/')
  } else if (to.meta.requiresOrganizador && !authStore.isOrganizador) {
    next('/')
  } else {
    next()
  }
})

export default router
