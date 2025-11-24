# SGEU-ULS
# Sistema de Gestión de Eventos Universitarios

Sistema web para la administración y gestión de eventos universitarios, desarrollado con arquitectura cliente-servidor separando frontend y backend.

## 👥 Integrantes del Proyecto

- **Gabriela Virginia Velásquez Turcios**
- **Darold Abdiel Merino Retana**
- **Diego Alejandro Rajo Ramírez**
- **Carlos Armando Rivas Elías**

## 🚀 Tecnologías Utilizadas

### Frontend
- **Vue.js** - Framework progresivo de JavaScript
- **Vuetify** - Framework de componentes Material Design para Vue.js
- **Visual Studio Code** - Editor de código

### Backend
- **Laravel** - Framework PHP
- **MySQL** - Sistema de gestión de bases de datos

## 📁 Estructura del Proyecto

El proyecto está dividido en dos partes principales:

```
proyecto/
├── backend/     # API REST con Laravel
└── frontend/    # Aplicación Vue.js con Vuetify
```

## 📋 Requisitos Previos

### Frontend
- Node.js (v14 o superior)
- npm o yarn

### Backend
- PHP (v8.0 o superior)
- Composer
- MySQL (v8.0 o superior)
- Servidor web (Apache/Nginx)

## ⚙️ Instalación

### Backend (Laravel)

1. Navegar a la carpeta del backend:
```bash
cd backend
```

2. Instalar dependencias:
```bash
composer install
```

3. Copiar el archivo de configuración:
```bash
cp .env.example .env
```

4. Generar la clave de la aplicación:
```bash
php artisan key:generate
```

5. Configurar la base de datos en el archivo `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_base_datos
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

6. Ejecutar las migraciones:
```bash
php artisan migrate
```

7. Iniciar el servidor de desarrollo:
```bash
php artisan serve
```

### Frontend (Vue.js)

1. Navegar a la carpeta del frontend:
```bash
cd frontend
```

2. Instalar dependencias:
```bash
npm install
```

3. Configurar la URL del backend en el archivo de configuración correspondiente

4. Iniciar el servidor de desarrollo:
```bash
npm run dev
```

## 🎯 Funcionalidades Principales

- Gestión de eventos universitarios
- Registro y autenticación de usuarios
- Panel de administración
- Calendario de eventos
- Sistema de inscripciones
- Notificaciones

## 🔗 URLs de Desarrollo

- **Frontend**: `http://localhost:3000/` 
- **Backend**: `http://localhost:8000`

## 📝 Licencia

Este proyecto fue desarrollado con fines académicos.


*Desarrollado como proyecto universitario*
