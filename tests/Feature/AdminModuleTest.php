<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModuleTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@reservaspace.com',
            'role' => 'admin',
            'estado' => 'activo',
        ]);
    }

    public function test_cliente_no_puede_entrar_al_panel_de_administrador(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente']);
        $this->actingAs($cliente);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_administrador_puede_ver_dashboard_con_metricas(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Panel de Control - Administrador');
        $response->assertSee('Total Usuarios');
        $response->assertSee('Espacios Publicados');
    }

    public function test_administrador_puede_listar_usuarios_de_la_base_de_datos(): void
    {
        User::factory()->create([
            'name' => 'Lucía Fernández',
            'email' => 'lucia@test.com',
            'role' => 'proveedor',
        ]);

        $this->actingAs($this->admin);

        $response = $this->get(route('admin.usuarios'));

        $response->assertStatus(200);
        $response->assertSee('Gestión de Usuarios');
        $response->assertSee('Lucía Fernández');
        $response->assertSee('lucia@test.com');
    }

    public function test_administrador_puede_registrar_un_nuevo_usuario_en_la_base_de_datos(): void
    {
        $this->actingAs($this->admin);

        $payload = [
            'name' => 'Nuevo Proveedor Huánuco',
            'email' => 'nuevoproveedor@gmail.com',
            'role' => 'proveedor',
            'telefono' => '955443322',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->post(route('admin.usuarios.store'), $payload);

        $response->assertRedirect(route('admin.usuarios'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'email' => 'nuevoproveedor@gmail.com',
            'role' => 'proveedor',
        ]);

        $this->assertDatabaseHas('proveedores', [
            'nombre_comercial' => 'Nuevo Proveedor Huánuco Espacios S.A.C.',
        ]);
    }

    public function test_administrador_no_puede_registrar_usuario_con_correo_duplicado(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.usuarios.store'), [
            'name' => 'Duplicado',
            'email' => 'admin@reservaspace.com',
            'role' => 'cliente',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_administrador_puede_filtrar_usuarios_por_rol(): void
    {
        User::factory()->create([
            'name' => 'Cliente Filtro',
            'email' => 'cliente_filtro@test.com',
            'role' => 'cliente',
        ]);

        User::factory()->create([
            'name' => 'Proveedor Filtro',
            'email' => 'proveedor_filtro@test.com',
            'role' => 'proveedor',
        ]);

        $this->actingAs($this->admin);

        $response = $this->get(route('admin.usuarios', ['role' => 'proveedor']));

        $response->assertStatus(200);
        $response->assertSee('Proveedor Filtro');
        $response->assertDontSee('Cliente Filtro');
    }

    public function test_administrador_puede_alternar_estado_del_usuario(): void
    {
        $usuario = User::factory()->create([
            'name' => 'Usuario Para Suspender',
            'estado' => 'activo',
        ]);

        $this->actingAs($this->admin);

        $response = $this->post(route('admin.usuarios.toggle', $usuario));

        $response->assertRedirect(route('admin.usuarios'));
        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'estado' => 'suspendido',
        ]);
    }

    public function test_administrador_no_puede_suspender_su_propia_cuenta(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.usuarios.toggle', $this->admin));

        $response->assertStatus(403);
        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'estado' => 'activo',
        ]);
    }

    public function test_administrador_puede_editar_datos_de_un_usuario(): void
    {
        $usuario = User::factory()->create([
            'name' => 'Nombre Antiguo',
            'email' => 'antiguo@test.com',
            'role' => 'cliente',
        ]);

        $this->actingAs($this->admin);

        $response = $this->put(route('admin.usuarios.update', $usuario), [
            'name' => 'Nombre Actualizado',
            'email' => 'actualizado@test.com',
            'role' => 'proveedor',
            'telefono' => '998877665',
        ]);

        $response->assertRedirect(route('admin.usuarios'));
        $this->assertDatabaseHas('users', [
            'id' => $usuario->id,
            'name' => 'Nombre Actualizado',
            'role' => 'proveedor',
        ]);
    }

    public function test_administrador_puede_ver_pantalla_de_reportes(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.reportes'));

        $response->assertStatus(200);
        $response->assertSee('Reportes y Analíticas');
        $response->assertSee('Ingresos Totales');
    }
}
