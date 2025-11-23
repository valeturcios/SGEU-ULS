<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EventoController;
use App\Http\Controllers\Api\NotificacionController;
use App\Http\Controllers\Api\PropuestaEventoController;
use App\Http\Controllers\Api\MultimediaController;
use App\Http\Controllers\Api\EstadisticaController;

/*
|--------------------------------------------------------------------------
| API Routes - Sistema de Gestión de Eventos Universitarios (SGEU)
|--------------------------------------------------------------------------
| Aquí se definen todas las rutas de la API REST del sistema.
| Las rutas públicas no requieren autenticación.
| Las rutas protegidas requieren token de autenticación (Sanctum).
*/

// ============================================
// RUTAS PÚBLICAS (No requieren autenticación)
// ============================================

// Ruta de verificación de API
Route::get('/', function () {
    return response()->json([
        'mensaje' => '🎓 API del Sistema de Gestión de Eventos Universitarios (SGEU)',
        'version' => '1.0.0',
        'universidad' => 'Universidad Luterana Salvadoreña',
        'estado' => 'activo',
        'documentacion' => 'https://api-sgeu.uls.edu.sv/docs'
    ]);
});

// Autenticación
Route::prefix('auth')->group(function () {
    Route::post('/registro', [AuthController::class, 'registro']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Eventos públicos (solo lectura)
Route::get('/eventos', [EventoController::class, 'index']);
Route::get('/eventos/{id}', [EventoController::class, 'show']);

// Multimedia pública
Route::get('/eventos/{id}/multimedia', [MultimediaController::class, 'index']);

// Estadísticas públicas
Route::get('/estadisticas/publicas', [EstadisticaController::class, 'index']);

// ============================================
// RUTAS PROTEGIDAS (Requieren autenticación)
// ============================================

Route::middleware('auth:sanctum')->group(function () {

   // ========== AUTENTICACIÓN PROTEGIDA ==========
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::get('auth/user', function (Request $request) {
        return $request->user();
    Route::put('/auth/user', [AuthController::class, 'updateProfile']);
 });

    // ========== EVENTOS ==========
    Route::prefix('eventos')->group(function () {
        // CRUD de eventos
        Route::post('/', [EventoController::class, 'store']);
        Route::put('/{id}', [EventoController::class, 'update']);
        Route::post('/{id}', [EventoController::class, 'update']); // Para FormData con imágenes
        Route::delete('/{id}', [EventoController::class, 'destroy']);

        // Registro a eventos
        Route::post('/{id}/registrar', [EventoController::class, 'registrar']);
        Route::delete('/{id}/cancelar-registro', [EventoController::class, 'cancelarRegistro']);

        // Multimedia de eventos
        Route::post('/{id}/multimedia', [MultimediaController::class, 'store']);
    });

    // Mis eventos
    Route::get('/mis-registros', [EventoController::class, 'misRegistros']);
    Route::get('/mis-eventos', [EventoController::class, 'misEventos']);

    // ========== NOTIFICACIONES ==========
    Route::prefix('notificaciones')->group(function () {
        Route::get('/', [NotificacionController::class, 'index']);
        Route::get('/no-leidas', [NotificacionController::class, 'noLeidas']);
        Route::put('/{id}/leer', [NotificacionController::class, 'marcarLeida']);
        Route::put('/leer-todas', [NotificacionController::class, 'marcarTodasLeidas']);
        Route::delete('/{id}', [NotificacionController::class, 'destroy']);
    });

    // ========== PROPUESTAS DE EVENTOS ==========
    Route::prefix('propuestas')->group(function () {
        Route::get('/', [PropuestaEventoController::class, 'index']);
        Route::post('/', [PropuestaEventoController::class, 'store']);
        Route::get('/estadisticas', [PropuestaEventoController::class, 'estadisticas']);
        Route::get('/{id}', [PropuestaEventoController::class, 'show']);
        Route::put('/{id}', [PropuestaEventoController::class, 'update']);
        Route::delete('/{id}', [PropuestaEventoController::class, 'destroy']);
        Route::put('/propuestas/{id}/aprobar', [PropuestaEventoController::class, 'aprobar']);
        Route::put('/propuestas/{id}/rechazar', [PropuestaEventoController::class, 'rechazar']);
    });

    // ========== MULTIMEDIA ==========
    Route::prefix('multimedia')->group(function () {
        Route::put('/{id}', [MultimediaController::class, 'update']);
        Route::delete('/{id}', [MultimediaController::class, 'destroy']);
    });

    // ========== ESTADÍSTICAS ==========
    Route::prefix('estadisticas')->group(function () {
        Route::get('/', [EstadisticaController::class, 'index']);
        Route::get('/evento/{id}', [EstadisticaController::class, 'eventoDetalle']);
        Route::get('/mis-estadisticas', [EstadisticaController::class, 'misEstadisticas']);
    });
});

// ============================================
// MANEJO DE RUTAS NO ENCONTRADAS
// ============================================
Route::fallback(function () {
    return response()->json([
        'error' => 'Ruta no encontrada',
        'mensaje' => 'La ruta solicitada no existe en la API'
    ], 404);
});
