<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SaasFrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_crud_and_deletion_protection(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('categories.store'), ['name' => 'Hardware'])
            ->assertRedirect(route('categories.index'));

        $category = Category::where('name', 'Hardware')->where('user_id', $user->id)->firstOrFail();

        $this->put(route('categories.update', $category), ['name' => 'IT Hardware'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'user_id' => $user->id, 'name' => 'IT Hardware']);

        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'Router',
            'sku' => 'RTR-01',
            'category_id' => $category->id,
            'price' => '75.00',
            'min_stock' => 3,
        ]);

        $this->from(route('categories.index'))
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors('category');

        $product->delete();

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_global_stock_movements_and_notifications(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $category = Category::create(['user_id' => $user->id, 'name' => 'Peripherals']);
        $product = Product::create([
            'user_id' => $user->id,
            'name' => 'Mechanical Keyboard',
            'sku' => 'KB-01',
            'category_id' => $category->id,
            'price' => '120.00',
            'min_stock' => 5,
        ]);

        $this->post(route('movements.store'), [
            'product_id' => $product->id,
            'type' => 'entry',
            'quantity' => 10,
            'description' => 'Initial batch',
        ])->assertRedirect(route('movements.index'));

        $this->assertSame(10, $product->fresh()->quantity);
        $this->assertDatabaseHas('stock_movements', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'type' => StockMovement::TYPE_ENTRY,
            'quantity' => 10,
        ]);

        $this->assertTrue(SystemNotification::where('user_id', $user->id)->where('product_id', $product->id)->exists());

        $this->get(route('movements.index', ['type' => 'IN', 'search' => 'KB-01']))
            ->assertOk()
            ->assertSee('Mechanical Keyboard');

        $notification = SystemNotification::where('user_id', $user->id)->firstOrFail();
        $this->post(route('notifications.read', $notification))
            ->assertRedirect();

        $this->assertNotNull($notification->fresh()->read_at);

        $this->post(route('notifications.read-all'))
            ->assertRedirect();
    }

    public function test_reports_settings_subscription_and_product_search(): void
    {
        $user = User::factory()->create(['locale' => 'en']);
        $this->actingAs($user);

        $category = Category::create(['user_id' => $user->id, 'name' => 'Cables']);
        Product::create([
            'user_id' => $user->id,
            'name' => 'USB-C Cable',
            'sku' => 'USB-C-01',
            'category_id' => $category->id,
            'price' => '12.50',
            'min_stock' => 5,
        ]);

        $this->get(route('reports.index'))->assertOk()->assertSee('Cables');
        $this->get(route('reports.export.inventory'))->assertOk();
        $this->get(route('settings.index'))->assertOk()->assertSee('Appearance');
        $this->get(route('subscription.index'))->assertOk()->assertSee('FREE PLAN')->assertSee('Coming Soon');

        $this->getJson(route('products.search', ['q' => 'USB']))
            ->assertOk()
            ->assertJsonFragment(['sku' => 'USB-C-01']);
    }

    public function test_user_can_register_and_upload_avatar(): void
    {
        Storage::fake('public');

        $this->post(route('register.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'jane@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(User::ROLE_USER, $user->role);

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        $this->put(route('settings.profile.update'), [
            'name' => 'Jane Updated',
            'email' => 'jane@example.com',
            'avatar' => UploadedFile::fake()->createWithContent('avatar.png', $pngBytes),
        ])->assertRedirect(route('settings.index'));

        $user->refresh();
        $this->assertSame('Jane Updated', $user->name);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
    }
}
