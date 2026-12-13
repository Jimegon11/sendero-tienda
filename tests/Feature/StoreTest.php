<?php

namespace Tests\Feature;

use App\Enums\ShippingStatus;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Widgets\PurchaseFunnel;
use App\Models\Analytic;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_filter_and_buy_a_product_and_the_funnel_keeps_their_journey(): void
    {
        $product = $this->product();
        $this->product('Farol', 2300, 0);

        $this->get(route('products.index', ['q' => 'mochila', 'category' => 'Equipo', 'max_price' => 15, 'in_stock' => 1]))
            ->assertOk()->assertSee($product->name)->assertDontSee('Farol');
        $this->get(route('products.show', $product))->assertOk();
        $visitor = Analytic::where('key', 'product_viewed')->firstOrFail()->visitor_id;

        $this->post(route('register'), [
            'name' => 'Ana',
            'email' => 'ANA@example.com',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
            'is_admin' => true,
        ])->assertRedirect(route('products.index'));
        $user = User::where('email', 'ana@example.com')->firstOrFail();
        $this->assertFalse($user->is_admin);

        $this->post(route('cart.store', $product), ['quantity' => 1])->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);
        $this->patch(route('cart.update', $product), ['quantity' => 2])->assertSessionHasNoErrors();
        $this->get(route('orders.checkout'))->assertOk()->assertSee('Confirmar pedido');
        $this->post(route('orders.store'))->assertSessionHasNoErrors();

        $order = $user->orders()->sole();
        $this->assertSame(2500, $order->total_cents);
        $this->assertSame(ShippingStatus::Pending, $order->status);
        $this->assertSame(2, $order->items()->sole()->quantity);
        $this->assertSame(3, $product->refresh()->stock);
        $this->assertDatabaseCount('cart_items', 0);
        $this->get(route('orders.index'))->assertOk()->assertSee('Pedido #'.$order->id);
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Pendiente');
        $this->post(route('orders.store'))->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 1);

        $this->assertDatabaseHas('analytics', ['key' => 'catalog_filtered', 'visitor_id' => $visitor]);
        $this->assertSame(array_keys(Analytic::FUNNEL), Analytic::where('visitor_id', $visitor)
            ->where('product_id', $product->id)->whereIn('key', array_keys(Analytic::FUNNEL))
            ->orderBy('id')->pluck('key')->all());
        $this->assertDatabaseHas('analytics', [
            'key' => 'product_purchased', 'user_id' => $user->id, 'order_id' => $order->id,
        ]);
        $this->assertSame([1, 1, 1, 1, 1, 1], (new class extends PurchaseFunnel
        {
            public function counts(): array
            {
                return $this->getData()['datasets'][0]['data'];
            }
        })->counts());

        $this->actingAs(User::factory()->create())->get(route('orders.show', $order))->assertNotFound();
    }

    public function test_checkout_rolls_back_stock_and_purchase_events_when_one_product_sells_out(): void
    {
        $first = $this->product();
        $second = $this->product('Cantimplora');
        $this->actingAs(User::factory()->create());

        foreach ([$first, $second] as $product) {
            $this->post(route('cart.store', $product), ['quantity' => 1])->assertSessionHasNoErrors();
        }

        $second->update(['stock' => 0]);
        $this->from(route('orders.checkout'))->post(route('orders.store'))->assertSessionHasErrors('cart');
        $this->assertSame(5, $first->refresh()->stock);
        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseMissing('analytics', ['key' => 'product_purchased']);
        $this->assertDatabaseCount('cart_items', 2);
        $this->delete(route('cart.destroy', $second))->assertRedirect();
        $this->assertDatabaseHas('analytics', ['key' => 'cart_removed', 'product_id' => $second->id]);
    }

    public function test_account_updates_login_and_deletion(): void
    {
        $user = User::factory()->create();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])->assertRedirect();
        $this->get(route('account.edit'))->assertOk();

        $this->patch(route('account.update'), [
            'name' => 'Nombre actualizado', 'email' => 'new@example.com', 'current_password' => 'password',
            'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'))->assertRedirect();
        $this->assertGuest();
        $this->post(route('login'), ['email' => 'new@example.com', 'password' => 'new-password'])->assertRedirect();
        $this->assertAuthenticatedAs($user);

        $order = $user->orders()->create(['total_cents' => 1250, 'status' => ShippingStatus::Pending]);
        $this->delete(route('account.destroy'), ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->delete(route('account.destroy'), ['current_password' => 'new-password'])->assertRedirect(route('products.index'));
        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertNull($order->refresh()->user_id);
    }

    public function test_filament_restricts_access_and_can_update_shipping(): void
    {
        $customer = User::factory()->create();
        $order = $customer->orders()->create(['total_cents' => 1250, 'status' => ShippingStatus::Pending]);
        $this->get('/admin/login')->assertOk();
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        Livewire::withoutLazyLoading();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Embudo de compra');
        $this->get(route('filament.admin.resources.analytics.index'))->assertOk();
        $this->get(route('filament.admin.resources.exceptions.index'))->assertOk();
        $this->get(route('filament.admin.resources.orders.index'))->assertOk();

        Livewire::test(ListOrders::class)
            ->call('updateTableColumnState', 'status', (string) $order->id, ShippingStatus::Shipped->value)
            ->assertHasNoErrors();

        $this->assertSame(ShippingStatus::Shipped, Order::find($order->id)->status);
    }

    public function test_server_errors_are_recorded(): void
    {
        Route::get('/test-server-error', fn () => abort(503))->name('test.server-error');
        $this->get('/test-server-error')->assertStatus(503);

        $this->assertDatabaseHas('exceptions', ['route' => 'test.server-error', 'status' => 503, 'method' => 'GET']);
    }

    public function test_the_admin_command_creates_a_privileged_account(): void
    {
        $this->artisan('shop:admin')
            ->expectsQuestion('Nombre', 'Operaciones')
            ->expectsQuestion('Correo electrónico', 'OPERACIONES@example.com')
            ->expectsQuestion('Contraseña', 'long-test-password')
            ->assertSuccessful();

        $this->assertDatabaseHas('users', ['email' => 'operaciones@example.com', 'is_admin' => true]);
    }

    private function product(string $name = 'Mochila', int $price = 1250, int $stock = 5): Product
    {
        return Product::create([
            'name' => $name, 'slug' => str($name)->slug(), 'description' => 'Producto de prueba',
            'category' => 'Equipo', 'price_cents' => $price, 'stock' => $stock,
        ]);
    }
}
