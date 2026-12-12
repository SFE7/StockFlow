<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_products_can_be_created_searched_filtered_updated_and_deleted(): void
    {
        $this->post(route('products.store'), [
            'name' => 'Desk Lamp',
            'sku' => 'LAMP-01',
            'category' => 'Lighting',
            'price' => '24.50',
            'min_stock' => 5,
            'description' => 'Adjustable desk lamp',
        ])->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'LAMP-01')->firstOrFail();
        $this->assertSame(0, $product->quantity);
        $this->assertSame($this->user->id, $product->user_id);
        $this->assertDatabaseHas('products', [
            'sku' => 'LAMP-01',
            'user_id' => $this->user->id,
            'category_id' => $product->category_id,
        ]);

        Product::create([
            'user_id' => $this->user->id,
            'name' => 'Cable',
            'sku' => 'CABLE-01',
            'category_id' => Category::firstOrCreate([
                'user_id' => $this->user->id,
                'name' => 'Accessories',
            ])->id,
            'price' => 3.25,
        ]);

        $this->get(route('products.index', ['search' => 'lamp', 'category' => 'Lighting']))
            ->assertOk()
            ->assertSee('Desk Lamp')
            ->assertDontSee('CABLE-01');

        $this->put(route('products.update', $product), [
            'name' => 'Desk Lamp Pro',
            'sku' => 'LAMP-01',
            'category' => 'Lighting',
            'price' => '29.95',
            'min_stock' => 8,
            'description' => '',
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Desk Lamp Pro']);
        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_stock_entries_and_exits_are_recorded_and_stock_cannot_go_negative(): void
    {
        $product = $this->createProduct();
        $movementUrl = route('products.movements.store', $product);
        $historyUrl = route('products.movements.index', $product);

        $this->from($historyUrl)->post($movementUrl, [
            'type' => 'entry',
            'quantity' => 10,
            'description' => 'Delivery received',
        ])->assertRedirect($historyUrl);

        $this->from($historyUrl)->post($movementUrl, [
            'type' => 'exit',
            'quantity' => 4,
            'description' => 'Customer order',
        ])->assertRedirect($historyUrl);

        $this->assertSame(6, $product->fresh()->quantity);
        $this->assertDatabaseCount('stock_movements', 2);
        $this->assertDatabaseHas('stock_movements', [
            'user_id' => $this->user->id,
            'product_id' => $product->id,
            'type' => StockMovement::TYPE_ENTRY,
            'quantity' => 10,
            'quantity_before' => 0,
            'quantity_after' => 10,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'user_id' => $this->user->id,
            'product_id' => $product->id,
            'type' => StockMovement::TYPE_EXIT,
            'quantity' => 4,
            'quantity_before' => 10,
            'quantity_after' => 6,
        ]);

        $this->from($historyUrl)->post($movementUrl, ['type' => 'exit', 'quantity' => 7])
            ->assertRedirect($historyUrl)
            ->assertSessionHasErrors('quantity');
        $this->from($historyUrl)->post($movementUrl, ['type' => 'entry', 'quantity' => 0])
            ->assertRedirect($historyUrl)
            ->assertSessionHasErrors('quantity');
        $this->from($historyUrl)->post($movementUrl, ['type' => 'entry', 'quantity' => -1])
            ->assertRedirect($historyUrl)
            ->assertSessionHasErrors('quantity');

        $this->assertSame(6, $product->fresh()->quantity);
        $this->assertSame(2, StockMovement::count());
    }

    public function test_products_with_stock_movement_history_cannot_be_deleted(): void
    {
        $product = $this->createProduct();

        $this->post(route('products.movements.store', $product), [
            'type' => 'entry',
            'quantity' => 1,
        ])->assertRedirect(route('products.movements.index', $product));

        $this->from(route('products.index'))->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'))
            ->assertSessionHasErrors('product');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_dashboard_calculates_inventory_statistics_and_low_stock_products(): void
    {
        $lowStockProduct = $this->createProduct([
            'sku' => 'LOW-01',
            'price' => '2.50',
            'min_stock' => 5,
        ]);
        $regularProduct = $this->createProduct([
            'sku' => 'REG-01',
            'price' => '3.00',
            'min_stock' => 5,
        ]);

        $this->post(route('products.movements.store', $lowStockProduct), ['type' => 'entry', 'quantity' => 4]);
        $this->post(route('products.movements.store', $regularProduct), ['type' => 'entry', 'quantity' => 20]);

        $response = $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('LOW-01')
            ->assertDontSee('REG-01');

        $response->assertViewHas('totals', fn ($totals) => (int) $totals->total_products === 2
            && (int) $totals->total_stock_units === 24
            && (float) $totals->inventory_value === 70.0);
        $response->assertViewHas('lowStockCount', 1);
    }

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate([
            'user_id' => $this->user->id,
            'name' => 'General',
        ]);

        return Product::create(array_merge([
            'user_id' => $this->user->id,
            'name' => 'Inventory Item',
            'sku' => 'ITEM-'.uniqid(),
            'category_id' => $category->id,
            'price' => '10.00',
            'min_stock' => 10,
        ], $overrides));
    }
}
