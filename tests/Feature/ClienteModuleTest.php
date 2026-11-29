<?php

namespace Tests\Feature;

use App\Models\Espacio;
use App\Models\Proveedor;
use App\Models\Reserva;
use App\Models\Sede;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClienteModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;
    private Espacio $espacio;

    protected function setUp(): void
    {
        parent::setUp();

        $proveedorUser = User::factory()->create([
            'role' => 'proveedor',
            'estado' => 'activo',
        ]);

        $proveedor = Proveedor::create([
            'user_id' => $proveedorUser->id,
            'nombre_comercial' => 'Test Cowork Huánuco',
            'ruc' => '20123456789',
            'telefono' => '987654321',
            'estado' => 'activo',
        ]);

        $sede = Sede::create([
            'proveedor_id' => $proveedor->id,
            'nombre' => 'Sede Amarilis',
            'direccion' => 'Jr. Huallaga 123',
            'ciudad' => 'Huánuco',
            'estado' => 'activa',
        ]);

        $this->espacio = Espacio::create([
            'sede_id' => $sede->id,
            'nombre' => 'Cancha Sintética El Gol',
            'tipo' => 'Deportivo',
            'capacidad' => 14,
            'precio_por_hora' => 50.00,
            'descripcion' => 'Césped sintético con reflectores.',
            'estado' => 'disponible',
        ]);

        $this->cliente = User::factory()->create([
            'name' => 'Marco Acosta',
            'email' => 'marco@cliente.com',
            'role' => 'cliente',
            'estado' => 'activo',
        ]);
    }

    public function test_invitados_no_pueden_acceder_al_catalogo_del_cliente(): void
    {
        $response = $this->get(route('cliente.catalogo'));
        $response->assertRedirect(route('login'));
    }

    public function test_proveedor_no_puede_entrar_a_rutas_de_cliente(): void
    {
        $proveedor = User::factory()->create(['role' => 'proveedor']);
        $this->actingAs($proveedor);

        $response = $this->get(route('cliente.catalogo'));
        $response->assertStatus(403);
    }

    public function test_cliente_puede_ver_catalogo_de_espacios(): void
    {
        $this->actingAs($this->cliente);

        $response = $this->get(route('cliente.catalogo'));

        $response->assertStatus(200);
        $response->assertSee('Catálogo de Espacios Disponibles');
    }

    public function test_cliente_puede_ver_formulario_de_solicitud_de_reserva(): void
    {
        $this->actingAs($this->cliente);

        $response = $this->get(route('cliente.reservas.solicitar', ['espacio_id' => $this->espacio->id]));

        $response->assertStatus(200);
        $response->assertSee('Solicitar Reserva de Espacio');
        $response->assertSee('Cancha Sintética El Gol');
    }

    public function test_cliente_puede_registrar_reserva_real_en_base_de_datos(): void
    {
        $this->actingAs($this->cliente);

        $payload = [
            'espacio_id' => $this->espacio->id,
            'fecha' => Carbon::now()->addDays(2)->format('Y-m-d'),
            'hora_inicio' => '18:00',
            'horas' => 2,
            'metodo_pago' => 'yape',
            'comentarios' => 'Requerimos chalecos para el partido.',
        ];

        $response = $this->post(route('cliente.reservas.store'), $payload);

        $response->assertRedirect(route('cliente.reservas'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('reservas', [
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'confirmada',
        ]);
    }

    public function test_validacion_falla_cuando_faltan_campos_obligatorios(): void
    {
        $this->actingAs($this->cliente);

        $response = $this->post(route('cliente.reservas.store'), [
            'espacio_id' => '',
            'fecha' => '',
            'hora_inicio' => '',
            'horas' => '',
            'metodo_pago' => '',
        ]);

        $response->assertSessionHasErrors(['espacio_id', 'fecha', 'hora_inicio', 'horas', 'metodo_pago']);
        $this->assertDatabaseCount('reservas', 0);
    }

    public function test_cliente_puede_listar_sus_reservas_desde_la_base_de_datos(): void
    {
        $this->actingAs($this->cliente);

        Reserva::create([
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->addDay()->setTime(19, 0),
            'fecha_fin' => Carbon::now()->addDay()->setTime(21, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'confirmada',
        ]);

        $response = $this->get(route('cliente.reservas'));

        $response->assertStatus(200);
        $response->assertSee('Cancha Sintética El Gol');
        $response->assertSee('S/ 100.00');
        $response->assertSee('Confirmada');
    }

    public function test_cliente_puede_filtrar_catalogo_por_tipo(): void
    {
        $this->actingAs($this->cliente);

        $otroEspacio = Espacio::create([
            'sede_id' => $this->espacio->sede_id,
            'nombre' => 'Sala Ejecutiva VIP',
            'tipo' => 'Empresarial',
            'capacidad' => 15,
            'precio_por_hora' => 70.00,
            'estado' => 'disponible',
        ]);

        $response = $this->get(route('cliente.catalogo', ['tipo' => 'Empresarial']));

        $response->assertStatus(200);
        $response->assertSee('Sala Ejecutiva VIP');
        $response->assertDontSee('Cancha Sintética El Gol');
    }

    public function test_cliente_puede_cancelar_su_propia_reserva(): void
    {
        $this->actingAs($this->cliente);

        $reserva = Reserva::create([
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->addDays(2)->setTime(10, 0),
            'fecha_fin' => Carbon::now()->addDays(2)->setTime(12, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'confirmada',
        ]);

        $response = $this->post(route('cliente.reservas.cancelar', $reserva));

        $response->assertRedirect(route('cliente.reservas'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('reservas', [
            'id' => $reserva->id,
            'estado' => 'cancelada',
        ]);
    }

    public function test_cliente_no_puede_cancelar_reserva_de_otro_usuario(): void
    {
        $otroUsuario = User::factory()->create(['role' => 'cliente']);

        $reservaOtro = Reserva::create([
            'user_id' => $otroUsuario->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->addDays(2)->setTime(10, 0),
            'fecha_fin' => Carbon::now()->addDays(2)->setTime(12, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'confirmada',
        ]);

        $this->actingAs($this->cliente);

        $response = $this->post(route('cliente.reservas.cancelar', $reservaOtro));

        $response->assertStatus(403);
        $this->assertDatabaseHas('reservas', [
            'id' => $reservaOtro->id,
            'estado' => 'confirmada',
        ]);
    }

    public function test_cliente_puede_ver_comprobante_de_su_reserva(): void
    {
        $this->actingAs($this->cliente);

        $reserva = Reserva::create([
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->addDays(2)->setTime(10, 0),
            'fecha_fin' => Carbon::now()->addDays(2)->setTime(12, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'confirmada',
        ]);

        $response = $this->get(route('cliente.reservas.ticket', $reserva));

        $response->assertStatus(200);
        $response->assertSee('Comprobante');
        $response->assertSee('Cancha Sintética El Gol');
        $response->assertSee('S/ 100.00');
    }

    public function test_cliente_no_puede_ver_comprobante_de_otro_usuario(): void
    {
        $otroUsuario = User::factory()->create(['role' => 'cliente']);

        $reservaOtro = Reserva::create([
            'user_id' => $otroUsuario->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->addDays(2)->setTime(10, 0),
            'fecha_fin' => Carbon::now()->addDays(2)->setTime(12, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'confirmada',
        ]);

        $this->actingAs($this->cliente);

        $response = $this->get(route('cliente.reservas.ticket', $reservaOtro));

        $response->assertStatus(403);
    }

    public function test_cliente_puede_calificar_una_reserva_con_estrellas_y_comentario(): void
    {
        $reserva = Reserva::create([
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->subDays(1)->setTime(10, 0),
            'fecha_fin' => Carbon::now()->subDays(1)->setTime(12, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'completada',
        ]);

        $this->actingAs($this->cliente);

        $response = $this->post(route('cliente.reservas.calificar', $reserva), [
            'puntuacion' => 5,
            'comentario' => 'Excelente cancha e instalaciones de primera en Amarilis.',
        ]);

        $response->assertRedirect(route('cliente.reservas'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('resenas', [
            'reserva_id' => $reserva->id,
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'puntuacion' => 5,
            'comentario' => 'Excelente cancha e instalaciones de primera en Amarilis.',
        ]);
    }

    public function test_cliente_no_puede_calificar_dos_veces_la_misma_reserva(): void
    {
        $reserva = Reserva::create([
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'fecha_inicio' => Carbon::now()->subDays(1)->setTime(10, 0),
            'fecha_fin' => Carbon::now()->subDays(1)->setTime(12, 0),
            'horas' => 2,
            'total' => 100.00,
            'metodo_pago' => 'yape',
            'estado' => 'completada',
        ]);

        \App\Models\Resena::create([
            'reserva_id' => $reserva->id,
            'user_id' => $this->cliente->id,
            'espacio_id' => $this->espacio->id,
            'puntuacion' => 4,
            'comentario' => 'Primera calificación.',
        ]);

        $this->actingAs($this->cliente);

        $response = $this->post(route('cliente.reservas.calificar', $reserva), [
            'puntuacion' => 5,
            'comentario' => 'Intento de segunda calificación.',
        ]);

        $response->assertSessionHas('error');
    }
}

