<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Obtener información del usuario autenticado
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Actualizar perfil del usuario autenticado
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        // Validación de datos
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'correo' => [
                'required',
                'email',
                'max:255',
                // El correo debe ser único excepto para el usuario actual
                Rule::unique('users', 'correo')->ignore($user->id)
            ],
            'telefono' => 'nullable|string|max:20',
            'carnet' => 'nullable|string|max:50',
            // tipo_usuario NO se permite actualizar por seguridad
        ]);

        // Si la validación falla, retornar errores
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Actualizar solo los campos permitidos
            $user->nombre = $request->nombre;
            $user->apellido = $request->apellido;
            $user->correo = $request->correo;
            $user->telefono = $request->telefono;
            $user->carnet = $request->carnet;
            // tipo_usuario NO se actualiza por seguridad

            $user->save();

            return response()->json([
                'message' => 'Perfil actualizado correctamente',
                'user' => $user
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el perfil',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Registro de nuevo usuario
     */
    public function registro(Request $request)
{
    $validator = Validator::make($request->all(), [
        'nombre' => 'required|string|max:100',
        'apellido' => 'required|string|max:100',
        'correo' => 'required|string|email|max:150|unique:usuarios,correo',
        'password' => 'required|string|min:6',
        'tipo_usuario' => 'in:estudiante,organizador,administrador',
        'carnet' => 'nullable|string|max:20',
        'telefono' => 'nullable|string|max:20'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'error' => 'Datos inválidos',
            'errores' => $validator->errors()
        ], 422);
    }

    // 👉 Crear el usuario
    $usuario = Usuario::create([
        'nombre' => $request->nombre,
        'apellido' => $request->apellido,
        'correo' => $request->correo,
        'password' => Hash::make($request->password),
        'tipo_usuario' => $request->tipo_usuario ?? 'estudiante',
        'carnet' => $request->carnet,
        'telefono' => $request->telefono,
        'activo' => true
    ]);

    // 👉 Crear token
    $token = $usuario->createToken('auth_token')->plainTextToken;

    return response()->json([
        'mensaje' => 'Usuario registrado exitosamente',
        'token' => $token,
        'usuario' => [
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'apellido' => $usuario->apellido,
            'correo' => $usuario->correo,
            'tipo_usuario' => $usuario->tipo_usuario,
            'carnet' => $usuario->carnet
        ]
    ], 201);
}

    /**
     * Login de usuario
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'correo' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Credenciales inválidas',
                'errores' => $validator->errors()
            ], 422);
        }

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return response()->json([
                'error' => 'Credenciales inválidas'
            ], 401);
        }

        if (!$usuario->activo) {
            return response()->json([
                'error' => 'Usuario inactivo'
            ], 403);
        }

        // Revocar tokens anteriores
        $usuario->tokens()->delete();

        $token = $usuario->createToken('auth_token')->plainTextToken;

        return response()->json([
            'mensaje' => 'Login exitoso',
            'token' => $token,
            'usuario' => [
                'id' => $usuario->id,
                'nombre' => $usuario->nombre,
                'apellido' => $usuario->apellido,
                'correo' => $usuario->correo,
                'tipo_usuario' => $usuario->tipo_usuario,
                'carnet' => $usuario->carnet,
                'telefono' => $usuario->telefono
            ]
        ]);
    }

    /**
     * Logout de usuario
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'mensaje' => 'Logout exitoso'
        ]);
    }

    /**
     * Obtener usuario autenticado
     */
    public function me(Request $request)
    {
        $usuario = $request->user();

        return response()->json([
            'usuario' => [
                'id' => $usuario->id,
                'nombre' => $usuario->nombre,
                'apellido' => $usuario->apellido,
                'correo' => $usuario->correo,
                'tipo_usuario' => $usuario->tipo_usuario,
                'carnet' => $usuario->carnet,
                'telefono' => $usuario->telefono
            ]
        ]);
    }

}
