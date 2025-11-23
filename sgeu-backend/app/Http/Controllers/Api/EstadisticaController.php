<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\RegistroEvento;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstadisticaController extends Controller
{
    /**
     * Obtener estadísticas generales
     */
    public function index(Request $request)
    {
        $totalEventos = Evento::count();
        $eventosActivos = Evento::where('estado', 'activo')->count();
        $totalRegistros = RegistroEvento::count();
        $totalUsuarios = Usuario::count();

        // Eventos por categoría
        $eventosPorCategoria = Evento::select('categoria', DB::raw('COUNT(*) as total'))
            ->groupBy('categoria')
            ->get();

        // Eventos por mes (año actual)
        $eventosPorMes = Evento::select(
                DB::raw('MONTH(fecha_inicio) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('fecha_inicio', date('Y'))
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // Eventos más populares
        $eventosPopulares = Evento::withCount('registros')
            ->orderBy('registros_count', 'desc')
            ->limit(5)
            ->get();

        // Eventos próximos
        $eventosProximos = Evento::where('fecha_inicio', '>=', now())
            ->where('estado', 'activo')
            ->orderBy('fecha_inicio', 'asc')
            ->limit(5)
            ->get();

        return response()->json([
            'total_eventos' => $totalEventos,
            'eventos_activos' => $eventosActivos,
            'total_registros' => $totalRegistros,
            'total_usuarios' => $totalUsuarios,
            'eventos_por_categoria' => $eventosPorCategoria,
            'eventos_por_mes' => $eventosPorMes,
            'eventos_populares' => $eventosPopulares,
            'eventos_proximos' => $eventosProximos
        ]);
    }

    /**
     * Obtener estadísticas detalladas de un evento
     */
    public function eventoDetalle($id)
    {
        $evento = Evento::find($id);

        if (!$evento) {
            return response()->json(['error' => 'Evento no encontrado'], 404);
        }

        $totalRegistrados = RegistroEvento::where('id_evento', $id)->count();
        $totalConfirmados = RegistroEvento::where('id_evento', $id)
            ->where('confirmado', true)
            ->count();
        $totalAsistieron = RegistroEvento::where('id_evento', $id)
            ->where('asistio', true)
            ->count();

        $porcentajeOcupacion = ($totalRegistrados / $evento->capacidad_maxima) * 100;
        $porcentajeAsistencia = $totalRegistrados > 0
            ? ($totalAsistieron / $totalRegistrados) * 100
            : 0;

        // Registros por día
        $registrosPorDia = RegistroEvento::where('id_evento', $id)
            ->select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        return response()->json([
            'evento' => $evento,
            'total_registrados' => $totalRegistrados,
            'total_confirmados' => $totalConfirmados,
            'total_asistieron' => $totalAsistieron,
            'porcentaje_ocupacion' => round($porcentajeOcupacion, 2),
            'porcentaje_asistencia' => round($porcentajeAsistencia, 2),
            'registros_por_dia' => $registrosPorDia
        ]);
    }

    /**
     * Estadísticas del usuario autenticado
     */
    public function misEstadisticas(Request $request)
    {
        $usuario = $request->user();

        $eventosRegistrados = RegistroEvento::where('id_usuario', $usuario->id)->count();
        $eventosAsistidos = RegistroEvento::where('id_usuario', $usuario->id)
            ->where('asistio', true)
            ->count();

        $eventosOrganizados = 0;
        $totalParticipantes = 0;

        if ($usuario->tipo_usuario === 'organizador' || $usuario->tipo_usuario === 'administrador') {
            $eventosOrganizados = Evento::where('id_organizador', $usuario->id)->count();
            $totalParticipantes = RegistroEvento::whereHas('evento', function($query) use ($usuario) {
                $query->where('id_organizador', $usuario->id);
            })->count();
        }

        return response()->json([
            'eventos_registrados' => $eventosRegistrados,
            'eventos_asistidos' => $eventosAsistidos,
            'eventos_organizados' => $eventosOrganizados,
            'total_participantes' => $totalParticipantes
        ]);
    }
}
