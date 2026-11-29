<?php

namespace Tests\Feature;

use App\Models\Espacio;
use App\Models\Proveedor;
use App\Models\Sede;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProveedorModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $proveedorUser;
    private Proveedor $proveedor;
    private Sede $sede;

    protected function setUp(): void
    {
        parent::setUp();

        $this->proveedorUser = User::factory()->create([
            'name' => 'Carlos Mendoza',
            'email' => 'carlos@proveedor.com',
            'role' => 'proveedor',
            'estado' => 'activo',
        ]);

        $this->proveedor = Proveedor::create([
            'user_id' => $this->proveedorUser->id,
            'nombre_comercial' => 'Mendoza Sports Huánuco',
            'ruc' => '20123456789',
            'telefono' => '987654321',
            'estado' => 'activo',
        ]);

        $this->sede = Sede::create([
            'proveedor_id' => $this->proveedor->id,
            'nombre' => 'Sede Amarilis',
            'direccion' => 'Av. Los Laureles 340',
            'ciudad' => 'Huánuco',
            'estado' => 'activa',
        ]);
    }

    public function test_invitados_no_pueden_entrar_a_rutas_de_proveedor(): void
    {
        $response = $this->get(route('proveedor.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_cliente_no_puede_entrar_a_rutas_de_proveedor(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);
        $this->actingAs($cliente);

        $response = $this->get(route('proveedor.dashboard'));
        $response->assertStatus(403);
    }

    public function test_proveedor_puede_ver_su_dashboard_con_metricas_reales(): void
    {
        $this->actingAs($this->proveedorUser);

        $response = $this->get(route('proveedor.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Panel del Proveedor');
        $response->assertSee('Mis Sedes');
        $response->assertSee('Espacios Habilitados');
    }

    public function test_proveedor_puede_listar_sus_espacios_desde_la_base_de_datos(): void
    {
        $espacio = Espacio::create([
            'sede_id' => $this->sede->id,
            'nombre' => 'Cancha Sintética Champions',
            'tipo' => 'Deportivo',
            'capacidad' => 14,
            'precio_por_hora' => 60.00,
            'descripcion' => 'Cancha con césped sintético y reflectores.',
            'estado' => 'disponible',
        ]);

        $this->actingAs($this->proveedorUser);

        $response = $this->get(route('proveedor.espacios'));

        $response->assertStatus(200);
        $response->assertSee('Cancha Sintética Champions');
        $response->assertSee('S/ 60.00');
    }

    public function test_proveedor_puede_publicar_un_nuevo_espacio_en_la_base_de_datos(): void
    {
        $this->actingAs($this->proveedorUser);

        $payload = [
            'nombre' => 'Auditorio Empresarial Huánuco',
            'sede_id' => $this->sede->id,
            'tipo' => 'Empresarial',
            'capacidad' => 50,
            'precio_por_hora' => 90.00,
            'descripcion' => 'Sala climatizada con proyector 4K.',
        ];

        $response = $this->post(route('proveedor.espacios.store'), $payload);

        $response->assertRedirect(route('proveedor.espacios'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('espacios', [
            'nombre' => 'Auditorio Empresarial Huánuco',
            'sede_id' => $this->sede->id,
            'tipo' => 'Empresarial',
            'precio_por_hora' => 90.00,
            'estado' => 'disponible',
        ]);
    }

    public function test_validacion_al_crear_espacio_sin_campos_obligatorios(): void
    {
        $this->actingAs($this->proveedorUser);

        $response = $this->post(route('proveedor.espacios.store'), [
            'nombre' => '',
            'sede_id' => '',
            'tipo' => '',
            'capacidad' => '',
            'precio_por_hora' => '',
        ]);

        $response->assertSessionHasErrors(['nombre', 'sede_id', 'tipo', 'capacidad', 'precio_por_hora']);
    }

    public function test_proveedor_puede_alternar_estado_de_disponibilidad_del_espacio(): void
    {
        $espacio = Espacio::create([
            'sede_id' => $this->sede->id,
            'nombre' => 'Sala Acústica',
            'tipo' => 'Eventos',
            'capacidad' => 30,
            'precio_por_hora' => 70.00,
            'estado' => 'disponible',
        ]);

        $this->actingAs($this->proveedorUser);

        $response = $this->post(route('proveedor.espacios.toggle', $espacio));

        $response->assertRedirect(route('proveedor.espacios'));
        $this->assertDatabaseHas('espacios', [
            'id' => $espacio->id,
            'estado' => 'mantenimiento',
        ]);
    }

    public function test_proveedor_puede_registrar_una_nueva_sede(): void
    {
        $this->actingAs($this->proveedorUser);

        $payload = [
            'nombre' => 'Complejo Deportivo Paucarbamba',
            'direccion' => 'Jr. Huallaga 550',
            'ciudad' => 'Huánuco',
        ];

        $response = $this->post(route('proveedor.sedes.store'), $payload);

        $response->assertRedirect(route('proveedor.sedes'));
        $this->assertDatabaseHas('sedes', [
            'proveedor_id' => $this->proveedor->id,
            'nombre' => 'Complejo Deportivo Paucarbamba',
            'ciudad' => 'Huánuco',
        ]);
    }

    public function test_proveedor_puede_editar_un_espacio_existente(): void
    {
        $espacio = Espacio::create([
            'sede_id' => $this->sede->id,
            'nombre' => 'Cancha Vieja',
            'tipo' => 'Deportivo',
            'capacidad' => 10,
            'precio_por_hora' => 40.00,
            'estado' => 'disponible',
        ]);

        $this->actingAs($this->proveedorUser);

        $response = $this->put(route('proveedor.espacios.update', $espacio), [
            'nombre' => 'Cancha Renovada Champions',
            'sede_id' => $this->sede->id,
            'tipo' => 'Deportivo',
            'capacidad' => 16,
            'precio_por_hora' => 65.00,
            'descripcion' => 'Recientemente renovada con reflectores LED.',
        ]);

        $response->assertRedirect(route('proveedor.espacios'));
        $this->assertDatabaseHas('espacios', [
            'id' => $espacio->id,
            'nombre' => 'Cancha Renovada Champions',
            'precio_por_hora' => 65.00,
        ]);
    }

    public function test_proveedor_puede_eliminar_espacio_sin_reservas_activas(): void
    {
        $espacio = Espacio::create([
            'sede_id' => $this->sede->id,
            'nombre' => 'Espacio a Eliminar',
            'tipo' => 'Coworking',
            'capacidad' => 5,
            'precio_por_hora' => 20.00,
            'estado' => 'disponible',
        ]);

        $this->actingAs($this->proveedorUser);

        $response = $this->delete(route('proveedor.espacios.eliminar', $espacio));

        $response->assertRedirect(route('proveedor.espacios'));
        $this->assertDatabaseMissing('espacios', [
            'id' => $espacio->id,
        ]);
    }
}
