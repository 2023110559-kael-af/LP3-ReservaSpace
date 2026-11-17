<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Proveedor;
use App\Models\Reserva;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Panel principal de administración con resumen y métricas reales desde la BD
     */
    public function dashboard()
    {
        $stats = [
            'usuarios' => User::count(),
            'espacios' => Espacio::count(),
            'sedes' => Sede::count(),
            'reservas' => Reserva::count(),
        ];

        $ultimosUsuarios = User::latest('id')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'ultimosUsuarios'));
    }

    /**
     * Tabla de gestión de usuarios conectados a la base de datos
     */
    public function usuarios()
    {
        $usuarios = User::orderBy('id', 'asc')->get();

        return view('admin.usuarios', compact('usuarios'));
    }

    /**
     * Formulario de registro de nuevo usuario
     */
    public function crearUsuario()
    {
        return view('admin.crear-usuario');
    }

    /**
     * Acción para registrar y persistir un nuevo usuario en la base de datos
     */
    public function storeUsuario(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,proveedor,cliente',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'El nombre completo es obligatorio.',
            'email.required' => 'El correo electrónico es requerido.',
            'email.unique' => 'Este correo electrónico ya se encuentra registrado.',
            'role.required' => 'Debes seleccionar un rol para el usuario.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe contener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas ingresadas no coinciden.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'telefono' => $validated['telefono'] ?? null,
            'estado' => 'activo',
            'email_verified_at' => now(),
            'password' => Hash::make($validated['password']),
        ]);

        // Si se crea un usuario con rol proveedor, se inicializa su registro comercial
        if ($user->role === 'proveedor') {
            Proveedor::create([
                'user_id' => $user->id,
                'nombre_comercial' => $user->name . ' Espacios S.A.C.',
                'ruc' => '20' . str_pad((string)$user->id, 9, '7', STR_PAD_LEFT),
                'telefono' => $user->telefono ?? '987654321',
                'estado' => 'activo',
            ]);
        }

        return redirect()->route('admin.usuarios')->with(
            'status',
            "¡El usuario \"{$user->name}\" (#{$user->id}) fue registrado exitosamente con rol " . ucfirst($user->role) . "!"
        );
    }
}
