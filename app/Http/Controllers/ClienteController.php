<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Panel de bienvenida y resumen del cliente
    public function dashboard()
    {
        $user = auth()->user();
        $reservas = $user->reservas()->with('espacio.sede')->latest('id')->get();

        $stats = [
            'reservas_activas' => $reservas->whereIn('estado', ['confirmada', 'pendiente'])->count(),
            'reservas_completadas' => $reservas->where('estado', 'completada')->count(),
            'horas_reservadas' => (int) $reservas->sum('horas'),
        ];

        $proximasReservas = $reservas->take(5);

        return view('cliente.dashboard', compact('stats', 'proximasReservas'));
    }

    // Catalogo de espacios disponibles para alquilar (Pendiente para conectar a BD en la universidad)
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
        $espacios = Espacio::with('sede')->where('estado', 'disponible')->orderBy('nombre')->get();
        $espacioSeleccionado = $request->query('espacio_id');

        return view('cliente.solicitar-reserva', compact('espacios', 'espacioSeleccionado'));
    }

    // Procesamiento y guardado real de la reserva en base de datos
    public function storeReserva(Request $request)
    {
        $validated = $request->validate([
            'espacio_id' => 'required|integer|exists:espacios,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora_inicio' => 'required',
            'horas' => 'required|integer|min:1|max:8',
            'metodo_pago' => 'required|string|in:yape,transferencia,efectivo',
            'comentarios' => 'nullable|string|max:500',
        ], [
            'espacio_id.required' => 'Debes seleccionar un espacio disponible.',
            'espacio_id.exists' => 'El espacio seleccionado no existe en el sistema.',
            'fecha.required' => 'La fecha de uso es obligatoria.',
            'fecha.after_or_equal' => 'La fecha no puede ser anterior al día de hoy.',
            'hora_inicio.required' => 'Debes indicar una hora de inicio.',
            'horas.required' => 'La duración es requerida.',
            'horas.min' => 'La duración mínima es de 1 hora.',
            'horas.max' => 'La duración máxima permitida es de 8 horas.',
            'metodo_pago.required' => 'Selecciona un método de pago.',
        ]);

        $espacio = Espacio::findOrFail($validated['espacio_id']);

        $fechaInicio = Carbon::parse($validated['fecha'] . ' ' . $validated['hora_inicio']);
        $fechaFin = (clone $fechaInicio)->addHours((int) $validated['horas']);
        $total = $espacio->precio_por_hora * (int) $validated['horas'];

        $reserva = Reserva::create([
            'user_id' => auth()->id(),
            'espacio_id' => $espacio->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'horas' => (int) $validated['horas'],
            'total' => $total,
            'metodo_pago' => $validated['metodo_pago'],
            'comentarios' => $validated['comentarios'] ?? null,
            'estado' => 'confirmada',
        ]);

        return redirect()->route('cliente.reservas')->with(
            'status',
            "¡Tu reserva #{$reserva->id} para \"{$espacio->nombre}\" fue registrada exitosamente por un total de S/ " . number_format($total, 2) . "!"
        );
    }

    // Tabla con el historial de reservas del cliente (conectado a BD)
    public function reservas()
    {
        $reservas = auth()->user()->reservas()->with('espacio.sede')->latest('id')->get();

        return view('cliente.reservas', compact('reservas'));
    }
}
