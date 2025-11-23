<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Multimedia;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class MultimediaController extends Controller
{
    /**
     * Obtener multimedia de un evento
     */
    public function index($eventoId)
    {
        $multimedia = Multimedia::where('id_evento', $eventoId)->get();
        return response()->json($multimedia);
    }

    /**
     * Agregar multimedia a un evento
     */
    public function store(Request $request, $eventoId)
    {
        $evento = Evento::find($eventoId);

        if (!$evento) {
            return response()->json(['error' => 'Evento no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'tipo' => 'required|in:imagen,video',
            'archivo' => 'required_if:tipo,imagen|image|max:5120',
            'url' => 'required_if:tipo,video|url',
            'titulo' => 'nullable|string|max:150',
            'descripcion' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'errores' => $validator->errors()
            ], 422);
        }

        $url = $request->url;

        if ($request->tipo === 'imagen' && $request->hasFile('archivo')) {
            $url = $request->file('archivo')->store('multimedia', 'public');
        }

        $multimedia = Multimedia::create([
            'id_evento' => $eventoId,
            'tipo' => $request->tipo,
            'url' => $url,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion
        ]);

        return response()->json([
            'mensaje' => 'Multimedia agregada exitosamente',
            'multimedia' => $multimedia
        ], 201);
    }

    /**
     * Actualizar multimedia
     */
    public function update(Request $request, $id)
    {
        $multimedia = Multimedia::find($id);

        if (!$multimedia) {
            return response()->json(['error' => 'Multimedia no encontrada'], 404);
        }

        $validator = Validator::make($request->all(), [
            'titulo' => 'nullable|string|max:150',
            'descripcion' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Datos inválidos',
                'errores' => $validator->errors()
            ], 422);
        }

        $multimedia->update($request->only(['titulo', 'descripcion']));

        return response()->json([
            'mensaje' => 'Multimedia actualizada',
            'multimedia' => $multimedia
        ]);
    }

    /**
     * Eliminar multimedia
     */
    public function destroy($id)
    {
        $multimedia = Multimedia::find($id);

        if (!$multimedia) {
            return response()->json(['error' => 'Multimedia no encontrada'], 404);
        }

        if ($multimedia->tipo === 'imagen') {
            Storage::disk('public')->delete($multimedia->url);
        }

        $multimedia->delete();

        return response()->json(['mensaje' => 'Multimedia eliminada exitosamente']);
    }
}
