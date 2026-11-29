<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Proveedor;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    /**
     * Obtener o asociar el perfil de proveedor para el usuario autenticado
     */
    protected function getProveedor(): Proveedor
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        return $user->proveedor ?? Proveedor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nombre_comercial' => $user->name . ' Espacios S.A.C.',
                'ruc' => '20' . str_pad((string) $user->id, 9, '5', STR_PAD_LEFT),
                'telefono' => $user->telefono ?? '987654321',
                'estado' => 'activo',
            ]
        );
    }

    /**
     * Panel principal para el proveedor de espacios con métricas reales
     */
    public function dashboard()
    {
        $proveedor = $this->getProveedor();
        $sedes = $proveedor->sedes()->with('espacios.reservas.user')->get();
        $espacios = $sedes->flatMap->espacios;
        $reservas = $espacios->flatMap->reservas->sortByDesc('id');

        $stats = [
            'sedes' => $sedes->count(),
            'espacios' => $espacios->count(),
            'reservas_mes' => $reservas->whereIn('estado', ['confirmada', 'completada'])->count(),
            'ingresos' => number_format($reservas->whereIn('estado', ['confirmada', 'completada'])->sum('total'), 2),
        ];

        $ultimasReservas = $reservas->take(5);

        return view('proveedor.dashboard', compact('stats', 'ultimasReservas'));
    }

    /**
     * Listado de los espacios del proveedor desde la BD
     */
    public function espacios()
    {
        $proveedor = $this->getProveedor();
        $sedesIds = $proveedor->sedes()->pluck('id');
        $espacios = Espacio::with('sede')->whereIn('sede_id', $sedesIds)->orderBy('id', 'desc')->get();

        return view('proveedor.espacios', compact('espacios'));
    }

    /**
     * Formulario para publicar un nuevo espacio
     */
    public function crearEspacio()
    {
        $proveedor = $this->getProveedor();
        $sedes = $proveedor->sedes()->where('estado', 'activa')->get();

        // Si no cuenta con sedes registradas, se asocia una sede inicial en Huánuco
        if ($sedes->isEmpty()) {
            $sedeInicial = Sede::create([
                'proveedor_id' => $proveedor->id,
                'nombre' => 'Sede Central Huánuco',
                'direccion' => 'Jr. Dos de Mayo 450',
                'ciudad' => 'Huánuco',
                'estado' => 'activa',
            ]);
            $sedes = collect([$sedeInicial]);
        }

        $tipos = ['Deportivo', 'Empresarial', 'Eventos', 'Coworking'];

        return view('proveedor.crear-espacio', compact('sedes', 'tipos'));
    }

    /**
     * Guardado real del nuevo espacio en la base de datos
     */
    public function storeEspacio(Request $request)
    {
        $proveedor = $this->getProveedor();
        $sedesValidas = $proveedor->sedes()->pluck('id')->toArray();

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'sede_id' => 'required|integer|in:' . implode(',', $sedesValidas),
            'tipo' => 'required|string|in:Deportivo,Empresarial,Eventos,Coworking',
            'capacidad' => 'required|integer|min:1|max:500',
            'precio_por_hora' => 'required|numeric|min:5|max:1000',
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre del espacio es obligatorio.',
            'sede_id.required' => 'Debes seleccionar una sede asignada.',
            'sede_id.in' => 'La sede seleccionada no pertenece a tu perfil.',
            'tipo.required' => 'El tipo de espacio es obligatorio.',
            'capacidad.required' => 'Indica la capacidad máxima.',
            'capacidad.min' => 'La capacidad mínima es de 1 persona.',
            'precio_por_hora.required' => 'La tarifa por hora es obligatoria.',
            'precio_por_hora.min' => 'La tarifa mínima es de S/ 5.00 por hora.',
        ]);

        $espacio = Espacio::create([
            'sede_id' => $validated['sede_id'],
            'nombre' => $validated['nombre'],
            'tipo' => $validated['tipo'],
            'capacidad' => $validated['capacidad'],
            'precio_por_hora' => $validated['precio_por_hora'],
            'descripcion' => $validated['descripcion'] ?? 'Espacio completamente acondicionado y disponible para alquiler en Huánuco.',
            'estado' => 'disponible',
        ]);

        return redirect()->route('proveedor.espacios')->with(
            'status',
            "¡El espacio \"{$espacio->nombre}\" ha sido publicado exitosamente en el sistema!"
        );
    }

    /**
     * Alternar el estado de disponibilidad del espacio (disponible <-> mantenimiento)
     */
    public function toggleEstado(Espacio $espacio)
    {
        $proveedor = $this->getProveedor();
        $sedesValidas = $proveedor->sedes()->pluck('id')->toArray();

        abort_unless(in_array($espacio->sede_id, $sedesValidas), 403, 'No tienes autorización para gestionar este espacio.');

        $nuevoEstado = $espacio->estado === 'disponible' ? 'mantenimiento' : 'disponible';
        $espacio->update(['estado' => $nuevoEstado]);

        return redirect()->route('proveedor.espacios')->with(
            'status',
            "El estado del espacio \"{$espacio->nombre}\" ahora es: " . ucfirst($nuevoEstado) . "."
        );
    }

    /**
     * Listado de las sedes registradas por el proveedor
     */
    public function sedes()
    {
        $proveedor = $this->getProveedor();
        $sedes = $proveedor->sedes()->withCount('espacios')->get();

        return view('proveedor.sedes', compact('sedes'));
    }

    /**
     * Registro de una nueva sede comercial en Huánuco
     */
    public function storeSede(Request $request)
    {
        $proveedor = $this->getProveedor();

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'nullable|string|max:100',
        ], [
            'nombre.required' => 'El nombre de la sede es obligatorio.',
            'direccion.required' => 'La dirección física de la sede es requerida.',
        ]);

        $sede = Sede::create([
            'proveedor_id' => $proveedor->id,
            'nombre' => $validated['nombre'],
            'direccion' => $validated['direccion'],
            'ciudad' => $validated['ciudad'] ?? 'Huánuco',
            'estado' => 'activa',
        ]);

        return redirect()->route('proveedor.sedes')->with(
            'status',
            "¡La sede \"{$sede->nombre}\" fue registrada exitosamente!"
        );
    }

    /**
     * Formulario para editar un espacio existente
     */
    public function editarEspacio(Espacio $espacio)
    {
        $proveedor = $this->getProveedor();
        $sedesValidas = $proveedor->sedes()->pluck('id')->toArray();

        abort_unless(in_array($espacio->sede_id, $sedesValidas), 403, 'No tienes autorización para editar este espacio.');

        $sedes = $proveedor->sedes()->where('estado', 'activa')->get();
        $tipos = ['Deportivo', 'Empresarial', 'Eventos', 'Coworking'];

        return view('proveedor.editar-espacio', compact('espacio', 'sedes', 'tipos'));
    }

    /**
     * Actualizar los datos del espacio en la base de datos
     */
    public function updateEspacio(Request $request, Espacio $espacio)
    {
        $proveedor = $this->getProveedor();
        $sedesValidas = $proveedor->sedes()->pluck('id')->toArray();

        abort_unless(in_array($espacio->sede_id, $sedesValidas), 403, 'No tienes autorización para editar este espacio.');

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'sede_id' => 'required|integer|in:' . implode(',', $sedesValidas),
            'tipo' => 'required|string|in:Deportivo,Empresarial,Eventos,Coworking',
            'capacidad' => 'required|integer|min:1|max:500',
            'precio_por_hora' => 'required|numeric|min:5|max:1000',
            'descripcion' => 'nullable|string|max:500',
        ], [
            'nombre.required' => 'El nombre del espacio es obligatorio.',
            'sede_id.required' => 'Debes seleccionar una sede asignada.',
            'sede_id.in' => 'La sede seleccionada no pertenece a tu perfil.',
            'tipo.required' => 'El tipo de espacio es obligatorio.',
            'capacidad.required' => 'Indica la capacidad máxima.',
            'precio_por_hora.required' => 'La tarifa por hora es requerida.',
        ]);

        $espacio->update($validated);

        return redirect()->route('proveedor.espacios')->with(
            'status',
            "¡El espacio \"{$espacio->nombre}\" fue actualizado correctamente!"
        );
    }

    /**
     * Eliminar un espacio si no cuenta con reservas activas
     */
    public function eliminarEspacio(Espacio $espacio)
    {
        $proveedor = $this->getProveedor();
        $sedesValidas = $proveedor->sedes()->pluck('id')->toArray();

        abort_unless(in_array($espacio->sede_id, $sedesValidas), 403, 'No tienes autorización para eliminar este espacio.');

        $tieneReservasActivas = $espacio->reservas()->whereIn('estado', ['confirmada', 'pendiente'])->exists();

        if ($tieneReservasActivas) {
            return redirect()->route('proveedor.espacios')->with(
                'error',
                "No es posible eliminar \"{$espacio->nombre}\" porque tiene reservas activas programadas. Puedes cambiar su estado a Mantenimiento."
            );
        }

        $nombre = $espacio->nombre;
        $espacio->delete();

        return redirect()->route('proveedor.espacios')->with(
            'status',
            "El espacio \"{$nombre}\" ha sido eliminado exitosamente del catálogo."
        );
    }

    /**
     * Actualizar los datos de una sede
     */
    public function updateSede(Request $request, Sede $sede)
    {
        $proveedor = $this->getProveedor();
        abort_unless($sede->proveedor_id === $proveedor->id, 403, 'No tienes autorización para editar esta sede.');

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
            'ciudad' => 'nullable|string|max:100',
        ]);

        $sede->update([
            'nombre' => $validated['nombre'],
            'direccion' => $validated['direccion'],
            'ciudad' => $validated['ciudad'] ?? 'Huánuco',
        ]);

        return redirect()->route('proveedor.sedes')->with(
            'status',
            "La sede \"{$sede->nombre}\" fue actualizada exitosamente."
        );
    }
}
