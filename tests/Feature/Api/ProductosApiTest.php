<?php

namespace Tests\Feature\Api;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductosApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_estado_api_devuelve_ok_y_fecha(): void
    {
        $this->getJson('/api/v1/estado')->assertOk()->assertJsonPath('ok', true)->assertJsonStructure(['ok', 'fecha']);
    }

    public function test_productos_requiere_token(): void
    {
        $this->getJson('/api/v1/productos')->assertUnauthorized();
    }

    public function test_usuario_autenticado_puede_listar_productos_con_paginacion(): void
    {
        $usuario = User::factory()->create();
        Sanctum::actingAs($usuario);
        Producto::create(['nombre' => 'Detergente', 'sku' => 'TEST-01', 'precio_cop' => 8500, 'stock' => 9, 'activo' => true]);

        $this->getJson('/api/v1/productos')->assertOk()->assertJsonStructure(['data' => [['id', 'nombre', 'sku', 'precio_cop', 'stock', 'activo']], 'links', 'meta']);
    }

    public function test_filtro_buscar_funciona(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Producto::create(['nombre' => 'Café molido', 'sku' => 'CAFE-1', 'precio_cop' => 18000, 'stock' => 20, 'activo' => true]);
        Producto::create(['nombre' => 'Jabón líquido', 'sku' => 'ASEO-1', 'precio_cop' => 7000, 'stock' => 10, 'activo' => true]);

        $this->getJson('/api/v1/productos?buscar=café')->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.sku', 'CAFE-1');
    }

    public function test_rutas_de_la_guia_sin_prefijo_v1_funcionan(): void
    {
        $this->getJson('/api/estado')->assertOk()->assertJsonPath('ok', true);
        $this->getJson('/api/productos')->assertUnauthorized();
    }

    public function test_sin_accept_json_la_api_responde_json_401_y_no_redirige(): void
    {
        $this->get('/api/productos')->assertStatus(401)->assertHeader('Content-Type', 'application/json');
    }

    public function test_login_entrega_token_y_crear_producto_devuelve_201(): void
    {
        $user = User::factory()->create(['email' => 'v@nicolysofia.local', 'password' => 'NicolSofia123!']);
        $token = $this->postJson('/api/login', ['email' => 'v@nicolysofia.local', 'password' => 'NicolSofia123!'])
            ->assertOk()->json('token');

        $this->withToken($token)->postJson('/api/productos', ['nombre' => 'Jabón', 'sku' => 'J-1', 'precio_cop' => 5000, 'stock' => 3])
            ->assertCreated();
        $this->withToken($token)->postJson('/api/productos', ['nombre' => ''])->assertUnprocessable();
    }

    public function test_stock_bajo_lista_solo_activos_por_agotarse_ordenados(): void
    {
        Sanctum::actingAs(User::factory()->create());
        Producto::create(['nombre' => 'Poco', 'sku' => 'P-1', 'precio_cop' => 1000, 'stock' => 3, 'activo' => true]);
        Producto::create(['nombre' => 'Agotado', 'sku' => 'P-2', 'precio_cop' => 1000, 'stock' => 0, 'activo' => true]);
        Producto::create(['nombre' => 'Mucho', 'sku' => 'P-3', 'precio_cop' => 1000, 'stock' => 50, 'activo' => true]);
        Producto::create(['nombre' => 'Inactivo', 'sku' => 'P-4', 'precio_cop' => 1000, 'stock' => 1, 'activo' => false]);

        $this->getJson('/api/v1/productos/stock-bajo')->assertOk()
            ->assertJsonCount(2, 'data')->assertJsonPath('data.0.sku', 'P-2')->assertJsonPath('data.1.sku', 'P-1')
            ->assertJsonPath('umbral', 10)->assertJsonPath('total', 2);

        $this->getJson('/api/v1/productos/stock-bajo?umbral=100')->assertOk()->assertJsonCount(3, 'data');
        $this->getJson('/api/v1/productos/stock-bajo?umbral=abc')->assertUnprocessable();
    }

    public function test_stock_bajo_requiere_token(): void
    {
        $this->getJson('/api/v1/productos/stock-bajo')->assertUnauthorized();
    }
}
