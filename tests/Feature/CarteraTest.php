<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Poliza;
use App\Models\Vendedor;
use Database\Seeders\CarteraSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarteraTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_and_all_pages_render_successfully(): void
    {
        $this->seed(CarteraSeeder::class);

        $this->assertEquals(8, Vendedor::count());
        $this->assertEquals(80, Cliente::count());
        $this->assertEquals(87, Poliza::count());

        $routes = [
            '/',
            '/polizas',
            '/polizas/create',
            '/clientes',
            '/clientes/create',
            '/vendedores',
            '/vendedores/create',
            '/auditoria',
            '/recordatorios',
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertStatus(200);
        }

        $cliente = Cliente::first();
        $poliza = Poliza::first();
        $vendedor = Vendedor::first();

        $this->get("/clientes/{$cliente->id}")->assertStatus(200);
        $this->get("/clientes/{$cliente->id}/edit")->assertStatus(200);
        $this->get("/polizas/{$poliza->id}/edit")->assertStatus(200);
        $this->get("/vendedores/{$vendedor->id}/edit")->assertStatus(200);
    }

    public function test_crud_flow_for_vendedor_cliente_poliza_and_recordatorio(): void
    {
        $this->post('/vendedores', [
            'nick' => 'TESTER',
            'nombre_completo' => 'Juan Tester',
            'porcentaje_comision' => 15.5,
            'estado' => 'Activo',
        ])->assertRedirect('/vendedores');

        $vendedor = Vendedor::where('nick', 'TESTER')->firstOrFail();

        $this->post('/clientes', [
            'apellido' => 'PEREZ',
            'nombre' => 'CARLOS',
            'telefono_principal' => '3875001122',
            'email' => 'carlos@example.com',
            'vendedor_habitual_id' => $vendedor->id,
            'whatsapp_opt_in' => '1',
        ])->assertRedirect();

        $cliente = Cliente::where('apellido', 'PEREZ')->firstOrFail();

        $this->post('/polizas', [
            'cliente_id' => $cliente->id,
            'vendedor_id' => $vendedor->id,
            'ramo' => 'Automotores',
            'nro_poliza' => '999001',
            'fecha_emision' => now()->toDateString(),
            'vigencia_desde' => now()->toDateString(),
            'vigencia_hasta' => now()->addYear()->toDateString(),
            'saldo' => 125000.50,
            'estado_origen' => 'Vigente',
            'patente_vehiculo' => 'AF123BC',
            'compania_aseguradora' => 'Federación Patronal',
        ])->assertRedirect('/polizas');

        $this->assertDatabaseHas('polizas', [
            'nro_poliza' => '999001',
            'patente_vehiculo' => 'AF123BC',
        ]);

        $this->post('/recordatorios', [
            'cliente_id' => $cliente->id,
            'tipo' => 'renovacion',
            'canal' => 'whatsapp',
            'mensaje' => 'Recordatorio de prueba',
        ])->assertRedirect('/recordatorios');

        $this->assertDatabaseHas('recordatorios', [
            'cliente_id' => $cliente->id,
            'estado' => 'pendiente',
        ]);
    }
}
