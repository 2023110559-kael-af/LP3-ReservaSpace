<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Resena;
use App\Models\Reserva;
use App\Models\Sede;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Panel de bienvenida y resumen del cliente
    public function dashboard()
    {
        /** @var \App\Models\User $user */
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

    // Catalogo de espacios disponibles para alquilar (conectado a BD con filtros y calificaciones)
    public function catalogo(Request $request)
    {
        $query = Espacio::with('sede', 'resenas.user')
            ->withAvg('resenas', 'puntuacion')
            ->withCount('resenas')
            ->where('estado', 'disponible');

        if ($request->filled('tipo') && $request->tipo !== 'todos') {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('sede_id') && $request->sede_id !== 'todas') {
            $query->where('sede_id', $request->sede_id);
        }

        if ($request->filled('q')) {
            $search = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', $search)
                  ->orWhere('descripcion', 'like', $search)
                  ->orWhereHas('sede', function ($sq) use ($search) {
                      $sq->where('nombre', 'like', $search)
                        ->orWhere('ciudad', 'like', $search);
                  });
            });
        }

        $espacios = $query->orderBy('nombre')->get();
        $sedes = Sede::where('estado', 'activa')->orderBy('nombre')->get();
        $tipos = ['Deportivo', 'Empresarial', 'Eventos', 'Coworking'];

        return view('cliente.catalogo', compact('espacios', 'sedes', 'tipos'));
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

    // Tabla con el historial de reservas del cliente (conectado a BD con resenas)
    public function reservas()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $reservas = $user->reservas()->with('espacio.sede', 'resena')->latest('id')->get();

        return view('cliente.reservas', compact('reservas'));
    }

    // Registrar o actualizar calificacion y resena de una reserva
    public function calificarReserva(Request $request, Reserva $reserva)
    {
        abort_unless($reserva->user_id === auth()->id(), 403, 'No tienes permiso para calificar esta reserva.');

        if ($reserva->resena) {
            return redirect()->route('cliente.reservas')->with('error', 'Esta reserva ya ha sido calificada.');
        }

        $validated = $request->validate([
            'puntuacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:500',
        ], [
            'puntuacion.required' => 'Debes asignar una puntuación de 1 a 5 estrellas.',
            'puntuacion.min' => 'La puntuación mínima es de 1 estrella.',
            'puntuacion.max' => 'La puntuación máxima es de 5 estrellas.',
        ]);

        Resena::create([
            'reserva_id' => $reserva->id,
            'user_id' => auth()->id(),
            'espacio_id' => $reserva->espacio_id,
            'puntuacion' => (int) $validated['puntuacion'],
            'comentario' => $validated['comentario'] ?? null,
            'created_at' => now(),
        ]);

        return redirect()->route('cliente.reservas')->with(
            'status',
            "¡Muchas gracias! Tu calificación de {$validated['puntuacion']} estrellas para \"{$reserva->espacio->nombre}\" fue registrada exitosamente."
        );
    }

    // Cancelar una reserva si pertenece al usuario y esta activa
    public function cancelarReserva(Reserva $reserva)
    {
        abort_unless($reserva->user_id === auth()->id(), 403, 'No tienes permiso para cancelar esta reserva.');

        if ($reserva->estado === 'cancelada') {
            return redirect()->route('cliente.reservas')->with('error', 'Esta reserva ya se encuentra cancelada.');
        }

        $reserva->update([
            'estado' => 'cancelada',
        ]);

        return redirect()->route('cliente.reservas')->with(
            'status',
            "La reserva #RS-" . str_pad($reserva->id, 4, '0', STR_PAD_LEFT) . " ha sido cancelada exitosamente."
        );
    }

    // Visualizar el comprobante / ticket de la reserva
    public function ticketReserva(Reserva $reserva)
    {
        abort_unless($reserva->user_id === auth()->id(), 403, 'No tienes permiso para consultar este comprobante.');

        $reserva->load('espacio.sede', 'user', 'resena');

        return view('cliente.ticket', compact('reserva'));
    }
}
