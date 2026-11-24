<?php

namespace Database\Seeders;

use App\Models\Espacio;
use App\Models\Proveedor;
use App\Models\Reserva;
use App\Models\Sede;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Usuarios con roles
        $admin = User::create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@reservaspace.com',
            'email_verified_at' => now(),
            'telefono' => '938859291',
            'role' => 'admin',
            'estado' => 'activo',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('password123'),
        ]);

        $userProveedor = User::create([
            'name' => 'Proveedor Espacios',
            'email' => 'proveedor@reservaspace.com',
            'email_verified_at' => now(),
            'telefono' => '987654321',
            'role' => 'proveedor',
            'estado' => 'activo',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('password123'),
        ]);

        $cliente = User::create([
            'name' => 'Marco Antonio Acosta Falcón',
            'email' => 'cliente@reservaspace.com',
            'email_verified_at' => now(),
            'telefono' => '912345678',
            'role' => 'cliente',
            'estado' => 'activo',
            'email_verified_at' => Carbon::now(),
            'password' => Hash::make('password123'),
        ]);

        // 2. Perfil de Proveedor
        $proveedor = Proveedor::create([
            'user_id' => $userProveedor->id,
            'nombre_comercial' => 'Huánuco Work & Innovation S.A.C.',
            'ruc' => '20608974512',
            'telefono' => '987654321',
            'estado' => 'activo',
        ]);

        // 3. Sedes en Huánuco
        $sedeAmarilis = Sede::create([
            'proveedor_id' => $proveedor->id,
            'nombre' => 'Sede Amarilis',
            'direccion' => 'Av. Los Laureles 340, Amarilis',
            'ciudad' => 'Huánuco',
            'estado' => 'activa',
        ]);

        $sedeCentral = Sede::create([
            'proveedor_id' => $proveedor->id,
            'nombre' => 'Sede Central',
            'direccion' => 'Jr. Dos de Mayo 850',
            'ciudad' => 'Huánuco',
            'estado' => 'activa',
        ]);

        $sedePillco = Sede::create([
            'proveedor_id' => $proveedor->id,
            'nombre' => 'Sede Pillco Marca',
            'direccion' => 'Av. Universitaria 120, Cayhuayna',
            'ciudad' => 'Huánuco',
            'estado' => 'activa',
        ]);

        // 4. Espacios disponibles para alquiler
        $espacio1 = Espacio::create([
            'sede_id' => $sedeAmarilis->id,
            'nombre' => 'Cancha Sintética El Gol',
            'tipo' => 'Deportivo',
            'capacidad' => 14,
            'precio_por_hora' => 50.00,
            'descripcion' => 'Césped sintético FIFA con reflectores LED, camerinos y marcador electrónico.',
            'estado' => 'disponible',
        ]);

        $espacio2 = Espacio::create([
            'sede_id' => $sedeCentral->id,
            'nombre' => 'Sala de Conferencias Huánuco',
            'tipo' => 'Empresarial',
            'capacidad' => 40,
            'precio_por_hora' => 80.00,
            'descripcion' => 'Equipada con proyector 4K, audio inalámbrico, pizarra acrílica y aire acondicionado.',
            'estado' => 'disponible',
        ]);

        $espacio3 = Espacio::create([
            'sede_id' => $sedeAmarilis->id,
            'nombre' => 'Auditorio Los Incas',
            'tipo' => 'Eventos',
            'capacidad' => 120,
            'precio_por_hora' => 150.00,
            'descripcion' => 'Escenario para ponencias, graduaciones y eventos corporativos con acústica tratada.',
            'estado' => 'disponible',
        ]);

        $espacio4 = Espacio::create([
            'sede_id' => $sedePillco->id,
            'nombre' => 'Coworking Espacio Creativo',
            'tipo' => 'Coworking',
            'capacidad' => 10,
            'precio_por_hora' => 25.00,
            'descripcion' => 'Mesas compartidas con internet fibra óptica simétrica, tomas individuales y barra de café.',
            'estado' => 'disponible',
        ]);

        // 5. Reservas reales de demostración para el cliente
        Reserva::create([
            'user_id' => $cliente->id,
            'espacio_id' => $espacio1->id,
            'fecha_inicio' => Carbon::now()->addDays(1)->setTime(19, 0, 0),
            'fecha_fin' => Carbon::now()->addDays(1)->setTime(21, 0, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'comentarios' => 'Se requiere encendido de reflectores.',
            'estado' => 'confirmada',
        ]);

        Reserva::create([
            'user_id' => $cliente->id,
            'espacio_id' => $espacio4->id,
            'fecha_inicio' => Carbon::now()->addDays(3)->setTime(14, 0, 0),
            'fecha_fin' => Carbon::now()->addDays(3)->setTime(17, 0, 0),
            'horas' => 3,
            'total' => 75.00,
            'metodo_pago' => 'transferencia',
            'comentarios' => 'Mesa cerca a ventana para reunión.',
            'estado' => 'confirmada',
        ]);

        // 6. Reserva completada con calificación y reseña previa
        $reservaCompletada = Reserva::create([
            'user_id' => $cliente->id,
            'espacio_id' => $espacio1->id,
            'fecha_inicio' => Carbon::now()->subDays(2)->setTime(18, 0, 0),
            'fecha_fin' => Carbon::now()->subDays(2)->setTime(20, 0, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'comentarios' => 'Uso nocturno de la cancha sintética.',
            'estado' => 'completada',
        ]);

        \App\Models\Resena::create([
            'reserva_id' => $reservaCompletada->id,
            'user_id' => $cliente->id,
            'espacio_id' => $espacio1->id,
            'puntuacion' => 5,
            'comentario' => '¡Excelente cancha sintética! Muy buena iluminación LED y camerinos impecables.',
            'created_at' => Carbon::now()->subDay(),
        ]);
    }
}
