<?php

namespace Tests\Feature;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class StoreAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private function createCategoryAndProducts(): array
    {
        $electronics = Category::create([
            'name' => 'Electrónica',
            'slug' => 'electronica',
        ]);

        $audio = Category::create([
            'name' => 'Audio',
            'slug' => 'audio',
        ]);

        $laptop = Product::create([
            'category_id' => $electronics->id,
            'name' => 'Portátil UltraBook',
            'slug' => 'portatil-ultrabook',
            'sku' => 'LAP-001',
            'description' => 'Portátil ligero de alto rendimiento.',
            'price' => 1000.00,
            'stock' => 5,
            'is_active' => true,
            'featured' => true,
        ]);

        $headphones = Product::create([
            'category_id' => $audio->id,
            'name' => 'Auriculares ANC',
            'slug' => 'auriculares-anc',
            'sku' => 'AUD-001',
            'description' => 'Auriculares con cancelación de ruido.',
            'price' => 200.00,
            'stock' => 10,
            'is_active' => true,
            'featured' => false,
        ]);

        return [$electronics, $audio, $laptop, $headphones];
    }

    public function test_user_account_lifecycle_and_analytics(): void
    {
        // Registro
        $response = $this->post('/registro', [
            'name' => 'Laura Test',
            'email' => 'laura@example.com',
            'phone' => '600111222',
            'address' => 'Calle Sol 10',
            'city' => 'Madrid',
            'postal_code' => '28001',
            'password' => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertAuthenticated();
        $user = User::where('email', 'laura@example.com')->firstOrFail();

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_USER_REGISTERED,
            'user_id' => $user->id,
        ]);

        // Logout y Login
        $this->post('/logout')->assertRedirect(route('products.index'));
        $this->assertGuest();

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_USER_LOGOUT,
            'user_id' => $user->id,
        ]);

        $this->post('/login', [
            'email' => 'laura@example.com',
            'password' => 'Secret123!',
        ])->assertRedirect(route('products.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_USER_LOGIN,
            'user_id' => $user->id,
        ]);

        // Actualizar perfil
        $this->put('/perfil', [
            'name' => 'Laura Actualizada',
            'email' => 'laura@example.com',
            'phone' => '699888777',
            'address' => 'Gran Vía 25',
            'city' => 'Barcelona',
            'postal_code' => '08001',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Laura Actualizada',
            'city' => 'Barcelona',
        ]);
        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_USER_UPDATED,
            'user_id' => $user->id,
        ]);

        // Borrar cuenta
        $this->delete('/perfil', [
            'current_password' => 'Secret123!',
        ])->assertRedirect(route('products.index'));

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_USER_DELETED,
        ]);
    }

    public function test_product_search_filters_and_full_purchase_funnel_analytics(): void
    {
        [, , $laptop, $headphones] = $this->createCategoryAndProducts();
        $user = User::factory()->create([
            'address' => 'Calle Mayor 5',
            'city' => 'Sevilla',
            'postal_code' => '41001',
        ]);

        // Paso 1: Buscador general con filtros
        $searchResponse = $this->actingAs($user)->get('/?q=UltraBook&category=electronica&min_price=500&in_stock=1');
        $searchResponse->assertOk();
        $searchResponse->assertSee('Portátil UltraBook');
        $searchResponse->assertDontSee('Auriculares ANC');

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_CATALOG_SEARCH,
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_PRODUCT_IMPRESSION,
            'product_id' => $laptop->id,
        ]);

        // Paso 2: Vista individual de producto
        $this->actingAs($user)
            ->get(route('products.show', $laptop))
            ->assertOk()
            ->assertSee('Portátil UltraBook')
            ->assertSee('LAP-001');

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_PRODUCT_VIEW,
            'product_id' => $laptop->id,
            'user_id' => $user->id,
        ]);

        // Paso 3: Añadir al carrito y actualizar cantidad
        $this->actingAs($user)
            ->post(route('cart.add', $laptop), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($user)
            ->post(route('cart.add', $headphones), ['quantity' => 1])
            ->assertRedirect(route('cart.index'));

        $cart = $user->cart()->with('items')->firstOrFail();
        $laptopItem = $cart->items->firstWhere('product_id', $laptop->id);
        $headphonesItem = $cart->items->firstWhere('product_id', $headphones->id);

        $this->actingAs($user)
            ->patch(route('cart.update', $laptopItem), ['quantity' => 2])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($user)
            ->delete(route('cart.remove', $headphonesItem))
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_CART_ADD,
            'product_id' => $laptop->id,
        ]);
        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_CART_UPDATE,
            'product_id' => $laptop->id,
        ]);
        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_CART_REMOVE,
            'product_id' => $headphones->id,
        ]);

        // Paso 4: Inicio de checkout
        $this->actingAs($user)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Portátil UltraBook');

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_CHECKOUT_START,
            'product_id' => $laptop->id,
            'user_id' => $user->id,
        ]);

        // Paso 5: Confirmar compra -> Order + OrderItem + stock decrement + product_purchased + order_completed
        $orderResponse = $this->actingAs($user)->post(route('orders.store'), [
            'shipping_name' => $user->name,
            'shipping_email' => $user->email,
            'shipping_phone' => '600123456',
            'shipping_address' => 'Calle Mayor 5',
            'shipping_city' => 'Sevilla',
            'shipping_postal_code' => '41001',
        ]);

        $order = Order::firstOrFail();
        $orderResponse->assertRedirect(route('orders.show', $order));

        $this->assertEquals(Order::STATUS_PENDING, $order->shipping_status);
        $this->assertEquals(2000.00, (float) $order->total);
        $this->assertEquals(3, $laptop->fresh()->stock);
        $this->assertCount(0, $cart->fresh()->items);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $laptop->id,
            'quantity' => 2,
            'subtotal' => 2000.00,
        ]);

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_ORDER_COMPLETED,
            'order_id' => $order->id,
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_PRODUCT_PURCHASED,
            'product_id' => $laptop->id,
            'order_id' => $order->id,
            'user_id' => $user->id,
        ]);

        // Ver pedido y cancelarlo
        $this->actingAs($user)->get(route('orders.index'))->assertOk()->assertSee($order->order_number);
        $this->actingAs($user)->get(route('orders.show', $order))->assertOk()->assertSee('Pendiente');

        $this->actingAs($user)->post(route('orders.cancel', $order))->assertRedirect(route('orders.show', $order));
        $this->assertEquals(Order::STATUS_CANCELLED, $order->fresh()->shipping_status);
        $this->assertEquals(5, $laptop->fresh()->stock);
    }

    public function test_exception_model_records_application_errors(): void
    {
        report(new RuntimeException('Fallo simulado de pasarela de pago'));

        $this->assertDatabaseHas('exceptions', [
            'exception_class' => RuntimeException::class,
            'message' => 'Fallo simulado de pasarela de pago',
            'resolved' => false,
        ]);

        $this->assertDatabaseHas('analytics', [
            'key' => Analytic::KEY_ERROR_OCCURRED,
        ]);

        $record = ExceptionRecord::firstOrFail();
        $this->assertNotEmpty($record->trace);
    }

    public function test_filament_admin_panel_access_and_analytics_pages(): void
    {
        $this->createCategoryAndProducts();

        $customer = User::factory()->create(['is_admin' => false]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/analytics')->assertOk();
        $this->actingAs($admin)->get('/admin/exceptions')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }
}
