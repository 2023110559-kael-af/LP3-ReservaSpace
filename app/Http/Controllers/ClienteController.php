<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Panel de bienvenida y resumen del cliente
    public function dashboard()
    {
        $stats = [
            'reservas_activas' => 2,
            'reservas_completadas' => 7,
            'horas_reservadas' => 14,
        ];

        $proximasReservas = [
            ['id' => 201, 'espacio' => 'Cancha Sintética El Gol', 'sede' => 'Sede Amarilis', 'fecha' => '10/11/2026 19:00 - 21:00', 'total' => '100.00', 'estado' => 'confirmada'],
            ['id' => 202, 'espacio' => 'Coworking Espacio Creativo', 'sede' => 'Sede Pillco Marca', 'fecha' => '13/11/2026 14:00 - 17:00', 'total' => '75.00', 'estado' => 'confirmada'],
        ];

        return view('cliente.dashboard', compact('stats', 'proximasReservas'));
    }

    // Catalogo de espacios disponibles para alquilar
    public function catalogo()
    {
        $espacios = [
            ['id' => 1, 'nombre' => 'Cancha Sintética El Gol', 'sede' => 'Sede Amarilis', 'tipo' => 'Deportivo', 'capacidad' => 14, 'precio' => '50.00', 'descripcion' => 'Césped sintético FIFA con reflectores LED y camerinos.'],
            ['id' => 2, 'nombre' => 'Sala de Conferencias Huánuco', 'sede' => 'Sede Central', 'tipo' => 'Empresarial', 'capacidad' => 40, 'precio' => '80.00', 'descripcion' => 'Equipada con proyector 4K, audio inalámbrico y aire acondicionado.'],
            ['id' => 3, 'nombre' => 'Auditorio Los Incas', 'sede' => 'Sede Amarilis', 'tipo' => 'Eventos', 'capacidad' => 120, 'precio' => '150.00', 'descripcion' => 'Escenario para ponencias, graduaciones y eventos corporativos.'],
            ['id' => 4, 'nombre' => 'Coworking Espacio Creativo', 'sede' => 'Sede Pillco Marca', 'tipo' => 'Coworking', 'capacidad' => 10, 'precio' => '25.00', 'descripcion' => 'Mesas compartidas con internet fibra óptica y barra de café.'],
        ];

        return view('cliente.catalogo', compact('espacios'));
    }

    // Formulario para solicitar una reserva
    public function solicitarReserva(Request $request)
    {
        $espacios = [
            1 => 'Cancha Sintética El Gol (S/ 50.00/h)',
            2 => 'Sala de Conferencias Huánuco (S/ 80.00/h)',
            3 => 'Auditorio Los Incas (S/ 150.00/h)',
            4 => 'Coworking Espacio Creativo (S/ 25.00/h)',
        ];

        $espacioSeleccionado = $request->query('espacio_id');

        return view('cliente.solicitar-reserva', compact('espacios', 'espacioSeleccionado'));
    }

    // Procesamiento simulado de la reserva
    public function storeReserva(Request $request)
    {
        $request->validate([
            'espacio_id' => 'required|integer',
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'horas' => 'required|integer|min:1|max:8',
            'metodo_pago' => 'required|string',
        ]);

        return redirect()->route('cliente.reservas')->with('status', 'Tu reserva ha sido solicitada con exito (simulacion Hito 1).');
    }

    // Tabla con el historial de reservas del cliente
    public function reservas()
    {
        $reservas = [
            ['id' => 201, 'espacio' => 'Cancha Sintética El Gol', 'sede' => 'Sede Amarilis', 'fecha' => '10/11/2026 19:00', 'horas' => 2, 'total' => '100.00', 'estado' => 'confirmada'],
            ['id' => 202, 'espacio' => 'Coworking Espacio Creativo', 'sede' => 'Sede Pillco Marca', 'fecha' => '13/11/2026 14:00', 'horas' => 3, 'total' => '75.00', 'estado' => 'confirmada'],
            ['id' => 203, 'espacio' => 'Sala de Conferencias Huánuco', 'sede' => 'Sede Central', 'fecha' => '02/11/2026 10:00', 'horas' => 2, 'total' => '160.00', 'estado' => 'completada'],
            ['id' => 204, 'espacio' => 'Auditorio Los Incas', 'sede' => 'Sede Amarilis', 'fecha' => '20/11/2026 09:00', 'horas' => 4, 'total' => '600.00', 'estado' => 'pendiente'],
        ];

        return view('cliente.reservas', compact('reservas'));
    }
}
