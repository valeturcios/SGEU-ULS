<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\RegistroEvento;
use App\Models\Notificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class EventoController extends Controller
{
    /**
     * Obtener todos los eventos con filtros
     */
    public function index(Request $request)
    {
        $query = Evento::with('organizador:id,nombre,apellido,correo');

        // Filtros
        if ($request->has('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        if ($request->has('facultad')) {
            $query->where('facultad', $request->facultad);
        }

        if ($request->has('carrera')) {
            $query->where('carrera', $request->carrera);
        }

        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        } else {
            $query->where('estado', 'activo');
        }

        if ($request->has('desde')) {
            $query->where('fecha_inicio', '>=', $request->desde);
        }

        if ($request->has('hasta')) {
            $query->where('fecha_inicio', '<=', $request->hasta);
        }

        if ($request->has('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('titulo', 'LIKE', "%{$buscar}%")
                  ->orWhere('descripcion', 'LIKE', "%{$buscar}%");
            });
        }

        $eventos = $query->orderBy('fecha_inicio', 'asc')->get();

        // ✅ Asegurar que cada evento tenga la URL completa de la imagen
        $eventos->each(function($evento) {
            if ($evento->imagen_principal) {
                $evento->imagen_url = url('storage/' . $evento->imagen_principal);
            }
        });

        return response()->json($eventos);
    }

    /**
     * Obtener un evento específico
     */
    public function show($id)
    {
        $evento = Evento::with([
            'organizador:id,nombre,apellido,correo,telefono',
            'multimedia',
            'registros'
        ])->find($id);

        if (!$evento) {
            return response()->json(['error' => 'Evento no encontrado'], 404);
        }

        // Contar participantes
        $evento->total_participantes = $evento->registros()->where('confirmado', true)->count();

        // ✅ Asegurar que tenga la URL de la imagen
        if ($evento->imagen_principal) {
            $evento->imagen_url = url('storage/' . $evento->imagen_principal);
        }

        return response()->json($evento);
    }

    /**
     * Crear nuevo evento
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'ubicacion' => 'required|string|max:200',
            'categoria' => 'required|in:academico,cultural,deportivo,social',
            'facultad' => 'nullable|string|max:100',
            'carrera' => 'nullable|string|max:100',
            'capacidad_maxima' => 'required|integer|min:1',
            'imagen_principal' => 'nullable|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'errores' => $validator->errors()
            ], 422);
        }

       $imagenUrl = null;
    if ($request->hasFile('imagen_principal')) {
        $imagenUrl = $request->file('imagen_principal')->store('eventos', 'public');

        // 🔍 DEBUG: Verificar qué se guardó
        Log::info('=== DEBUG IMAGEN ===');
        Log::info('Path guardado: ' . $imagenUrl);
        Log::info('URL completa: ' . url('storage/' . $imagenUrl));
        Log::info('Archivo existe: ' . (Storage::disk('public')->exists($imagenUrl) ? 'SI' : 'NO'));
    } else {
        Log::info('=== NO SE RECIBIÓ IMAGEN ===');
        Log::info('Files recibidos: ' . json_encode($request->allFiles()));
    }

    $evento = Evento::create([
        'titulo' => $request->titulo,
        'descripcion' => $request->descripcion,
        'fecha_inicio' => $request->fecha_inicio,
        'fecha_fin' => $request->fecha_fin,
        'ubicacion' => $request->ubicacion,
        'categoria' => $request->categoria,
        'facultad' => $request->facultad,
        'carrera' => $request->carrera,
        'capacidad_maxima' => $request->capacidad_maxima,
        'cupos_disponibles' => $request->capacidad_maxima,
        'imagen_principal' => $imagenUrl,
        'id_organizador' => $request->user()->id,
        'estado' => 'activo'
    ]);

    // ✅ Agregar la URL completa
    if ($evento->imagen_principal) {
        $evento->imagen_url = url('storage/' . $evento->imagen_principal);
    }

    // 🔍 DEBUG: Ver qué se está retornando
    Log::info('=== EVENTO CREADO ===');
    Log::info('imagen_principal en DB: ' . $evento->imagen_principal);
    Log::info('imagen_url generada: ' . $evento->imagen_url);

    return response()->json([
        'mensaje' => 'Evento creado exitosamente',
        'evento' => $evento,
        // 🔍 DEBUG temporal en la respuesta
        'debug' => [
            'imagen_principal' => $evento->imagen_principal,
            'imagen_url' => $evento->imagen_url,
            'tiene_imagen' => $evento->imagen_principal ? 'SI' : 'NO'
        ]
    ], 201);
    }

    /**
     * Actualizar evento
     */
    public function update(Request $request, $id)
    {
        $evento = Evento::find($id);

        if (!$evento) {
            return response()->json(['error' => 'Evento no encontrado'], 404);
        }

        $usuario = $request->user();

        // Verificar permisos
        if ($evento->id_organizador !== $usuario->id && $usuario->tipo_usuario !== 'administrador') {
            return response()->json(['error' => 'No tienes permisos para editar este evento'], 403);
        }

        $validator = Validator::make($request->all(), [
            'titulo' => 'string|max:200',
            'descripcion' => 'string',
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date|after:fecha_inicio',
            'ubicacion' => 'string|max:200',
            'categoria' => 'in:academico,cultural,deportivo,social',
            'facultad' => 'nullable|string|max:100',
            'carrera' => 'nullable|string|max:100',
            'capacidad_maxima' => 'integer|min:1',
            'estado' => 'in:activo,cancelado,finalizado',
            'imagen_principal' => 'nullable|image|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'errores' => $validator->errors()
            ], 422);
        }

        // Actualizar imagen si se proporciona
        if ($request->hasFile('imagen_principal')) {
            if ($evento->imagen_principal) {
                Storage::disk('public')->delete($evento->imagen_principal);
            }
            $evento->imagen_principal = $request->file('imagen_principal')->store('eventos', 'public');
        }

        // Actualizar campos
        $evento->fill($request->except(['imagen_principal', '_method']));
        $evento->save();

        // ✅ Agregar la URL completa después de actualizar
        if ($evento->imagen_principal) {
            $evento->imagen_url = url('storage/' . $evento->imagen_principal);
        }

        // Si el evento fue cancelado, notificar a los participantes
        if ($request->estado === 'cancelado') {
            $registros = RegistroEvento::where('id_evento', $evento->id)->get();
            foreach ($registros as $registro) {
                Notificacion::create([
                    'id_usuario' => $registro->id_usuario,
                    'id_evento' => $evento->id,
                    'titulo' => 'Evento Cancelado',
                    'mensaje' => "El evento '{$evento->titulo}' ha sido cancelado.",
                    'tipo' => 'cancelacion'
                ]);
            }
        }

        return response()->json([
            'mensaje' => 'Evento actualizado exitosamente',
            'evento' => $evento
        ]);
    }

    /**
     * Eliminar evento
     */
    public function destroy(Request $request, $id)
    {
        $evento = Evento::find($id);

        if (!$evento) {
            return response()->json(['error' => 'Evento no encontrado'], 404);
        }

        $usuario = $request->user();

        if ($evento->id_organizador !== $usuario->id && $usuario->tipo_usuario !== 'administrador') {
            return response()->json(['error' => 'No tienes permisos para eliminar este evento'], 403);
        }

        // Eliminar imagen si existe
        if ($evento->imagen_principal) {
            Storage::disk('public')->delete($evento->imagen_principal);
        }

        $evento->delete();

        return response()->json(['mensaje' => 'Evento eliminado exitosamente']);
    }

    /**
     * Registrarse a un evento
     */
    public function registrar(Request $request, $id)
    {
        $evento = Evento::find($id);

        if (!$evento) {
            return response()->json(['error' => 'Evento no encontrado'], 404);
        }

        if ($evento->estado !== 'activo') {
            return response()->json(['error' => 'El evento no está disponible'], 400);
        }

        if ($evento->cupos_disponibles <= 0) {
            return response()->json(['error' => 'No hay cupos disponibles'], 400);
        }

        $usuario = $request->user();

        // Verificar si ya está registrado
        $registroExistente = RegistroEvento::where('id_evento', $id)
            ->where('id_usuario', $usuario->id)
            ->first();

        if ($registroExistente) {
            return response()->json(['error' => 'Ya estás registrado en este evento'], 400);
        }

        // Crear registro
        $registro = RegistroEvento::create([
            'id_evento' => $id,
            'id_usuario' => $usuario->id,
            'confirmado' => true
        ]);

        // Disminuir cupos disponibles
        $evento->cupos_disponibles--;
        $evento->save();

        // Crear notificación
        Notificacion::create([
            'id_usuario' => $usuario->id,
            'id_evento' => $id,
            'titulo' => 'Registro Confirmado',
            'mensaje' => "Te has registrado exitosamente al evento: {$evento->titulo}",
            'tipo' => 'confirmacion'
        ]);

        return response()->json([
            'mensaje' => 'Registro exitoso',
            'registro' => $registro
        ], 201);
    }

    /**
     * Cancelar registro a un evento
     */
    public function cancelarRegistro(Request $request, $id)
    {
        $usuario = $request->user();

        $registro = RegistroEvento::where('id_evento', $id)
            ->where('id_usuario', $usuario->id)
            ->first();

        if (!$registro) {
            return response()->json(['error' => 'No estás registrado en este evento'], 404);
        }

        $evento = Evento::find($id);

        // Aumentar cupos disponibles
        $evento->cupos_disponibles++;
        $evento->save();

        $registro->delete();

        return response()->json(['mensaje' => 'Registro cancelado exitosamente']);
    }

    /**
     * Obtener registros del usuario autenticado
     */
    public function misRegistros(Request $request)
    {
        $registros = RegistroEvento::with('evento.organizador')
            ->where('id_usuario', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // ✅ Asegurar URLs de imágenes en los eventos
        $registros->each(function($registro) {
            if ($registro->evento && $registro->evento->imagen_principal) {
                $registro->evento->imagen_url = url('storage/' . $registro->evento->imagen_principal);
            }
        });

        return response()->json($registros);
    }

    /**
     * Obtener eventos organizados por el usuario
     */
    public function misEventos(Request $request)
    {
        $eventos = Evento::where('id_organizador', $request->user()->id)
            ->withCount('registros')
            ->orderBy('fecha_inicio', 'desc')
            ->get();

        // ✅ Asegurar URLs de imágenes
        $eventos->each(function($evento) {
            if ($evento->imagen_principal) {
                $evento->imagen_url = url('storage/' . $evento->imagen_principal);
            }
        });

        return response()->json($eventos);
    }
}
