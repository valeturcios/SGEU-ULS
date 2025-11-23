<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PropuestaEvento;
use App\Models\Notificacion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PropuestaEventoController extends Controller
{
    /**
     * Listar todas las propuestas.
     * - Los organizadores ven todas.
     * - Los demás solo las suyas.
     */
    public function index(Request $request)
    {
        $usuario = $request->user();
        $query = PropuestaEvento::with('proponente:id,nombre,apellido,correo');

        if ($usuario->tipo_usuario !== 'organizador') {
            $query->where('id_proponente', $usuario->id);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $propuestas = $query->orderByDesc('created_at')->get();

        return response()->json($propuestas);
    }

    /**
     * Crear una nueva propuesta.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'categoria' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'errores' => $validator->errors()
            ], 422);
        }

        $propuesta = PropuestaEvento::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'categoria' => $request->categoria,
            'id_proponente' => $request->user()->id,
            'estado' => 'pendiente'
        ]);

        $this->notificarOrganizadores($propuesta);

        return response()->json([
            'mensaje' => 'Propuesta enviada exitosamente',
            'propuesta' => $propuesta->load('proponente')
        ], 201);
    }

    /**
     * Mostrar una propuesta específica.
     */
    public function show($id)
    {
        $propuesta = PropuestaEvento::with('proponente')->find($id);

        if (!$propuesta) {
            return response()->json(['error' => 'Propuesta no encontrada'], 404);
        }

        return response()->json($propuesta);
    }

    /**
     * Actualizar una propuesta.
     * - El organizador puede cambiar estado o comentarios.
     * - El usuario solo puede editar si está pendiente.
     */
    public function update(Request $request, $id)
    {
        $propuesta = PropuestaEvento::find($id);
        $usuario = $request->user();

        if (!$propuesta) {
            return response()->json(['error' => 'Propuesta no encontrada'], 404);
        }

        if ($usuario->tipo_usuario === 'organizador') {
            // Validación de cambios de estado
            $validator = Validator::make($request->all(), [
                'estado' => 'in:pendiente,aprobada,rechazada',
                'comentarios_admin' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => 'Datos inválidos',
                    'errores' => $validator->errors()
                ], 422);
            }

            $propuesta->update($request->only(['estado', 'comentarios_admin']));

            // Notificación al creador
            Notificacion::create([
                'id_usuario' => $propuesta->id_proponente,
                'titulo' => 'Propuesta ' . ucfirst($propuesta->estado),
                'mensaje' => "Tu propuesta '{$propuesta->titulo}' ha sido {$propuesta->estado}."
                    . ($propuesta->comentarios_admin ? " Comentario: {$propuesta->comentarios_admin}" : ''),
                'tipo' => 'actualizacion'
            ]);
        } else {
            // Solo el proponente puede editar si está pendiente
            if ($propuesta->id_proponente !== $usuario->id) {
                return response()->json(['error' => 'No tienes permisos para editar esta propuesta'], 403);
            }

            if ($propuesta->estado !== 'pendiente') {
                return response()->json(['error' => 'No puedes editar una propuesta ya revisada'], 403);
            }

            $validator = Validator::make($request->all(), [
                'titulo' => 'string|max:200',
                'descripcion' => 'string',
                'categoria' => 'string|max:50'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'error' => 'Datos inválidos',
                    'errores' => $validator->errors()
                ], 422);
            }

            $propuesta->update($request->only(['titulo', 'descripcion', 'categoria']));
        }

        return response()->json([
            'mensaje' => 'Propuesta actualizada exitosamente',
            'propuesta' => $propuesta->load('proponente')
        ]);
    }

    /**
     * Eliminar propuesta.
     */
    public function destroy(Request $request, $id)
    {
        $propuesta = PropuestaEvento::find($id);
        $usuario = $request->user();

        if (!$propuesta) {
            return response()->json(['error' => 'Propuesta no encontrada'], 404);
        }

        if ($propuesta->id_proponente !== $usuario->id && $usuario->tipo_usuario !== 'organizador') {
            return response()->json(['error' => 'No tienes permisos para eliminar esta propuesta'], 403);
        }

        $propuesta->delete();

        return response()->json(['mensaje' => 'Propuesta eliminada exitosamente']);
    }

    /**
     * Estadísticas solo para organizadores.
     */
    public function estadisticas(Request $request)
    {
        if ($request->user()->tipo_usuario !== 'organizador') {
            return response()->json(['error' => 'No autorizado'], 403);
        }

        $stats = [
            'total' => PropuestaEvento::count(),
            'pendientes' => PropuestaEvento::where('estado', 'pendiente')->count(),
            'aprobadas' => PropuestaEvento::where('estado', 'aprobada')->count(),
            'rechazadas' => PropuestaEvento::where('estado', 'rechazada')->count()
        ];

        return response()->json($stats);
    }

    /**
     * Notificar a los organizadores sobre una nueva propuesta.
     */
    private function notificarOrganizadores($propuesta)
    {
        $organizadores = Usuario::where('tipo_usuario', 'organizador')->get();

        foreach ($organizadores as $org) {
            Notificacion::create([
                'id_usuario' => $org->id,
                'titulo' => 'Nueva Propuesta de Evento',
                'mensaje' => "Nueva propuesta: '{$propuesta->titulo}' por {$propuesta->proponente->nombre} {$propuesta->proponente->apellido}",
                'tipo' => 'actualizacion'
            ]);
        }
    }
}
