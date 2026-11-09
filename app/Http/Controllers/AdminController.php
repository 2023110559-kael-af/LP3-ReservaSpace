<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Panel principal de administracion con resumen
    public function dashboard()
    {
        $stats = [
            'usuarios' => 24,
            'espacios' => 12,
            'sedes' => 5,
            'reservas' => 48,
        ];

        $ultimosUsuarios = [
            ['id' => 1, 'name' => 'Administrador Sistema', 'email' => 'admin@reservaspace.com', 'role' => 'admin', 'estado' => 'activo'],
            ['id' => 2, 'name' => 'Carlos Mendoza', 'email' => 'proveedor@reservaspace.com', 'role' => 'proveedor', 'estado' => 'activo'],
            ['id' => 3, 'name' => 'Ana Torres', 'email' => 'cliente@reservaspace.com', 'role' => 'cliente', 'estado' => 'activo'],
            ['id' => 4, 'name' => 'Roberto Gómez', 'email' => 'roberto@gmail.com', 'role' => 'cliente', 'estado' => 'suspendido'],
        ];

        return view('admin.dashboard', compact('stats', 'ultimosUsuarios'));
    }

    // Tabla de gestion de usuarios con datos estaticos
    public function usuarios()
    {
        $usuarios = [
            ['id' => 1, 'name' => 'Administrador Sistema', 'email' => 'admin@reservaspace.com', 'role' => 'admin', 'telefono' => '938859291', 'estado' => 'activo'],
            ['id' => 2, 'name' => 'Carlos Mendoza', 'email' => 'proveedor@reservaspace.com', 'role' => 'proveedor', 'telefono' => '987654321', 'estado' => 'activo'],
            ['id' => 3, 'name' => 'Ana Torres', 'email' => 'cliente@reservaspace.com', 'role' => 'cliente', 'telefono' => '912345678', 'estado' => 'activo'],
            ['id' => 4, 'name' => 'Roberto Gómez', 'email' => 'roberto@gmail.com', 'role' => 'cliente', 'telefono' => '944556677', 'estado' => 'suspendido'],
            ['id' => 5, 'name' => 'Lucía Fernández', 'email' => 'lucia@gmail.com', 'role' => 'proveedor', 'telefono' => '955112233', 'estado' => 'activo'],
        ];

        return view('admin.usuarios', compact('usuarios'));
    }

    // Formulario de registro de nuevo usuario
    public function crearUsuario()
    {
        return view('admin.crear-usuario');
    }

    // Accion para simular guardado de usuario
    public function storeUsuario(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|in:admin,proveedor,cliente',
            'telefono' => 'nullable|string|max:20',
        ]);

        return redirect()->route('admin.usuarios')->with('status', 'Usuario registrado con exito (simulacion Hito 1).');
    }
}
