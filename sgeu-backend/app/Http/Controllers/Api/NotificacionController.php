<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notificacion;
use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    /**
     * Obtener todas las notificaciones del usuario
     */
    public function index(Request $request)
    {
        $notificaciones = Notificacion::with('evento:id,titulo')
            ->where('id_usuario', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($notificaciones);
    }

    /**
     * Obtener notificaciones no leídas
     */
    public function noLeidas(Request $request)
    {
        $notificaciones = Notificacion::with('evento:id,titulo')
            ->where('id_usuario', $request->user()->id)
            ->where('leida', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'cantidad' => $notificaciones->count(),
            'notificaciones' => $notificaciones
        ]);
    }

    /**
     * Marcar notificación como leída
     */
    public function marcarLeida($id)
    {
        $notificacion = Notificacion::find($id);

        if (!$notificacion) {
            return response()->json(['error' => 'Notificación no encontrada'], 404);
        }

        $notificacion->leida = true;
        $notificacion->save();

        return response()->json([
            'mensaje' => 'Notificación marcada como leída',
            'notificacion' => $notificacion
        ]);
    }

    /**
     * Marcar todas las notificaciones como leídas
     */
    public function marcarTodasLeidas(Request $request)
    {
        Notificacion::where('id_usuario', $request->user()->id)
            ->where('leida', false)
            ->update(['leida' => true]);

        return response()->json([
            'mensaje' => 'Todas las notificaciones fueron marcadas como leídas'
        ]);
    }

    /**
     * Eliminar notificación
     */
    public function destroy($id)
    {
        $notificacion = Notificacion::find($id);

        if (!$notificacion) {
            return response()->json(['error' => 'Notificación no encontrada'], 404);
        }

        $notificacion->delete();

        return response()->json([
            'mensaje' => 'Notificación eliminada exitosamente'
        ]);
    }
}
