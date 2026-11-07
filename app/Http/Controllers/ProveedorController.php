<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    // Panel principal para el proveedor de espacios
    public function dashboard()
    {
        $stats = [
            'sedes' => 2,
            'espacios' => 6,
            'reservas_mes' => 18,
            'ingresos' => '2,450.00',
        ];

        $ultimasReservas = [
            ['id' => 101, 'espacio' => 'Cancha Sintética El Gol', 'cliente' => 'Juan Pérez', 'fecha' => '10/11/2026 18:00', 'total' => '50.00', 'estado' => 'confirmada'],
            ['id' => 102, 'espacio' => 'Auditorio Los Incas', 'cliente' => 'Colegio San Luis', 'fecha' => '12/11/2026 09:00', 'total' => '300.00', 'estado' => 'pendiente'],
            ['id' => 103, 'espacio' => 'Coworking Espacio Creativo', 'cliente' => 'María Rojas', 'fecha' => '14/11/2026 15:00', 'total' => '75.00', 'estado' => 'confirmada'],
        ];

        return view('proveedor.dashboard', compact('stats', 'ultimasReservas'));
    }

    // Listado de los espacios del proveedor
    public function espacios()
    {
        $espacios = [
            ['id' => 1, 'nombre' => 'Cancha Sintética El Gol', 'sede' => 'Sede Amarilis', 'tipo' => 'Deportivo', 'capacidad' => 14, 'precio' => '50.00', 'estado' => 'disponible'],
            ['id' => 2, 'nombre' => 'Sala de Conferencias Huánuco', 'sede' => 'Sede Central', 'tipo' => 'Empresarial', 'capacidad' => 40, 'precio' => '80.00', 'estado' => 'disponible'],
            ['id' => 3, 'nombre' => 'Auditorio Los Incas', 'sede' => 'Sede Amarilis', 'tipo' => 'Eventos', 'capacidad' => 120, 'precio' => '150.00', 'estado' => 'mantenimiento'],
            ['id' => 4, 'nombre' => 'Coworking Espacio Creativo', 'sede' => 'Sede Pillco Marca', 'tipo' => 'Coworking', 'capacidad' => 10, 'precio' => '25.00', 'estado' => 'disponible'],
        ];

        return view('proveedor.espacios', compact('espacios'));
    }

    // Formulario para publicar un nuevo espacio
    public function crearEspacio()
    {
        $sedes = ['Sede Amarilis', 'Sede Central', 'Sede Pillco Marca'];
        $tipos = ['Deportivo', 'Empresarial', 'Eventos', 'Coworking'];

        return view('proveedor.crear-espacio', compact('sedes', 'tipos'));
    }

    // Guardado simulado de espacio
    public function storeEspacio(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'sede' => 'required|string',
            'tipo' => 'required|string',
            'capacidad' => 'required|integer|min:1',
            'precio_por_hora' => 'required|numeric|min:0',
        ]);

        return redirect()->route('proveedor.espacios')->with('status', 'Espacio publicado con exito (simulacion Hito 1).');
    }
}
