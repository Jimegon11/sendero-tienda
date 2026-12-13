<?php

namespace Tests\Feature;

use App\Filament\Widgets\PurchaseFunnel;
use App\Models\Analytic;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_repeated_and_out_of_order_events_do_not_inflate_conversion(): void
    {
        $this->seed(DatabaseSeeder::class);
        [$first, $second] = Product::orderBy('id')->limit(2)->get();
        $visitor = (string) Str::uuid();

        foreach ([
            [$first, 'product_viewed'],
            [$first, 'product_impression'],
            [$first, 'product_impression'],
            [$second, 'product_impression'],
            [$second, 'product_viewed'],
            [$first, 'cart_added'],
        ] as [$product, $key]) {
            Analytic::create(['visitor_id' => $visitor, 'product_id' => $product->id, 'key' => $key]);
        }

        $chart = new class extends PurchaseFunnel
        {
            public function counts(): array
            {
                return $this->getData()['datasets'][0]['data'];
            }
        };
        $this->assertSame([2, 1, 0, 0, 0, 0], $chart->counts());
        $chart->filter = (string) $first->id;
        $this->assertSame([1, 0, 0, 0, 0, 0], $chart->counts());
    }

    public function test_dashboard_counts_units_and_amounts_for_a_multi_product_order(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (Product::where('category', 'Mochilas')->get() as $product) {
            $this->post(route('cart.store', $product), ['quantity' => 2])->assertSessionHasNoErrors();
        }
        $this->post(route('orders.store'))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('order_items', 2);
        $this->assertSame(2, Analytic::where('key', 'product_purchased')->count());
        $this->assertSame(1, Analytic::where('key', 'order_placed')->count());

        Livewire::withoutLazyLoading();
        $this->get('/admin')->assertOk()->assertSee('309,60 €')->assertSee('Pendientes de envío: 1');
    }
}
