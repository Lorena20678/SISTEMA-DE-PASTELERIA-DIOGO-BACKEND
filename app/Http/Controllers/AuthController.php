<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Método para registrar usuarios con los nuevos campos
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:users',
            'email'      => 'required|string|email|max:255|unique:users',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors()
            ], 422);
        }

        // Combinamos first_name y last_name para el campo 'name' por compatibilidad
        $fullName = trim($request->first_name . ' ' . $request->last_name);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $fullName,
            'username'   => $request->username,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
        ]);

        // Generar token con Sanctum
        $token = method_exists($user, 'createToken') 
            ? $user->createToken('auth_token')->plainTextToken 
            : null;

        return response()->json([
            'message' => 'Usuario registrado con éxito',
            'user'    => $user,
            'token'   => $token
        ], 201);
    }

    // Método para iniciar sesión
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Credenciales inválidas.'
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Correo o contraseña incorrectos.'
            ], 401);
        }

        $token = method_exists($user, 'createToken') 
            ? $user->createToken('auth_token')->plainTextToken 
            : null;

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'user'    => $user,
            'token'   => $token
        ], 200);
    }

    // ==========================================
    // MÉTODOS DE PERFIL Y SESIÓN
    // ==========================================

    // Método para obtener los datos del usuario autenticado
    public function perfil(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }

    // Método para actualizar los datos personales, dirección y contraseña
    public function actualizarPerfil(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'     => 'sometimes|required|string|max:255',
            'phone'    => 'nullable|string|max:50',
            'address'  => 'nullable|string|max:500',
            'avatar'   => 'nullable|url',
            'current_password' => 'required_with:new_password|string',
            'new_password'     => 'nullable|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Si intenta cambiar la contraseña, verificamos la actual
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'message' => 'La contraseña actual es incorrecta.'
                ], 422);
            }
            $user->password = Hash::make($request->new_password);
        }

        // Actualizamos los campos permitidos
        $user->name = $request->input('name', $user->name);
        $user->phone = $request->input('phone', $user->phone);
        $user->address = $request->input('address', $user->address);
        $user->avatar = $request->input('avatar', $user->avatar);
        
        $user->save();

        return response()->json([
            'message' => 'Perfil actualizado con éxito',
            'user'    => $user
        ], 200);
    }

    // Método para cerrar sesión revocando el token actual de Sanctum
    public function logout(Request $request)
    {
        $token = $request->user()?->currentAccessToken();
        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Sesión cerrada correctamente.',
        ], 200);
    }
}