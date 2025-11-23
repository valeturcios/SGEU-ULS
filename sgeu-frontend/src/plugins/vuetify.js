import 'vuetify/styles'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import { aliases, mdi } from 'vuetify/iconsets/mdi'
import '@mdi/font/css/materialdesignicons.css'

const vuetify = createVuetify({
  components,
  directives,
  theme: {
    defaultTheme: 'ulsTheme',
    themes: {
      ulsTheme: {
        dark: false,
        colors: {
          // Colores principales de ULS (azul oscuro - NO morado)
          primary: '#1e3a8a',      // Azul oscuro ULS (navbar, botones principales)
          secondary: '#3b82f6',    // Azul intermedio
          accent: '#60a5fa',       // Azul claro para acentos
          background: '#f8fafc',   // Fondo claro gris muy suave
          surface: '#ffffff',      // Superficie de tarjetas

          // Colores de estado
          success: '#10b981',      // Verde
          warning: '#f59e0b',      // Naranja/Amarillo
          error: '#ef4444',        // Rojo
          info: '#3b82f6',         // Azul información

          // Colores ULS específicos
          'uls-navy': '#0f172a',   // Azul muy oscuro (casi negro)
          'uls-blue': '#1e3a8a',   // Azul principal
          'uls-blue-light': '#3b82f6', // Azul claro
          'uls-orange': '#f97316', // Naranja del logo
          'uls-yellow': '#fbbf24', // Amarillo del logo
        }
      }
    }
  },
  defaults: {
    VBtn: {
      style: 'text-transform: none;',
      rounded: 'lg',
    },
    VCard: {
      elevation: 2,
      rounded: 'lg',
    },
    VTextField: {
      variant: 'outlined',
      color: 'primary',
    },
    VAppBar: {
      elevation: 0,
    }
  }
})

export default vuetify
