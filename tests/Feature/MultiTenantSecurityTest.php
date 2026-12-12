<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenantSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $userA;

    private User $userB;

    private Category $categoryA;

    private Category $categoryB;

    private Product $productA;

    private Product $productB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userA = User::factory()->create(['email' => 'alice@example.com']);
        $this->userB = User::factory()->create(['email' => 'bob@example.com']);

        $this->categoryA = Category::create(['user_id' => $this->userA->id, 'name' => 'Alpha Category']);
        $this->categoryB = Category::create(['user_id' => $this->userB->id, 'name' => 'Beta Category']);

        $this->productA = Product::create([
            'user_id' => $this->userA->id,
            'category_id' => $this->categoryA->id,
            'name' => 'Alpha Widget',
            'sku' => 'SHARED-SKU-01',
            'price' => '10.00',
            'min_stock' => 5,
        ]);

        $this->productB = Product::create([
            'user_id' => $this->userB->id,
            'category_id' => $this->categoryB->id,
            'name' => 'Beta Gadget',
            'sku' => 'SHARED-SKU-01',
            'price' => '99.00',
            'min_stock' => 5,
        ]);
    }

    public function test_guests_cannot_access_private_routes(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('products.index'))->assertRedirect(route('login'));
        $this->get(route('categories.index'))->assertRedirect(route('login'));
        $this->get(route('movements.index'))->assertRedirect(route('login'));
        $this->get(route('reports.index'))->assertRedirect(route('login'));
        $this->get(route('reports.export.inventory'))->assertRedirect(route('login'));
        $this->get(route('settings.index'))->assertRedirect(route('login'));
        $this->get(route('subscription.index'))->assertRedirect(route('login'));
        $this->post(route('notifications.read-all'))->assertRedirect(route('login'));
        $this->getJson(route('products.search', ['q' => 'Alpha']))->assertUnauthorized();
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_login_logout_and_generic_error_messages(): void
    {
        $this->post(route('login.attempt'), [
            'email' => 'alice@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors(['email' => __('app.auth.invalid_credentials', [], 'ar_TN')]);

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'alice@example.com',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($this->userA);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_product_isolation_and_composite_sku_uniqueness(): void
    {
        // User A only sees Alpha Widget, never Beta Gadget
        $this->actingAs($this->userA)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Alpha Widget')
            ->assertDontSee('Beta Gadget');

        // User A cannot edit, update, or delete User B's product
        $this->actingAs($this->userA)
            ->get(route('products.edit', $this->productB))
            ->assertNotFound();

        $this->actingAs($this->userA)
            ->put(route('products.update', $this->productB), [
                'name' => 'Hacked',
                'sku' => 'HACK-01',
                'category' => 'Alpha Category',
                'price' => '1.00',
                'min_stock' => 1,
            ])->assertNotFound();

        $this->actingAs($this->userA)
            ->delete(route('products.destroy', $this->productB))
            ->assertNotFound();

        $this->assertDatabaseHas('products', ['id' => $this->productB->id, 'name' => 'Beta Gadget']);

        // Duplicate SKU within same user account is rejected
        $this->actingAs($this->userA)
            ->post(route('products.store'), [
                'name' => 'Duplicate Alpha',
                'sku' => 'SHARED-SKU-01',
                'category' => 'Alpha Category',
                'price' => '15.00',
                'min_stock' => 2,
            ])->assertSessionHasErrors('sku');

        // Same SKU already exists across different users (created in setUp)
        $this->assertSame($this->productA->sku, $this->productB->sku);
        $this->assertNotSame($this->productA->user_id, $this->productB->user_id);
    }

    public function test_category_isolation(): void
    {
        $this->actingAs($this->userA)
            ->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Alpha Category')
            ->assertDontSee('Beta Category');

        $this->actingAs($this->userA)
            ->put(route('categories.update', $this->categoryB), ['name' => 'Stolen Category'])
            ->assertNotFound();

        $this->actingAs($this->userA)
            ->delete(route('categories.destroy', $this->categoryB))
            ->assertNotFound();

        $this->assertDatabaseHas('categories', ['id' => $this->categoryB->id, 'name' => 'Beta Category']);
    }

    public function test_stock_movement_isolation(): void
    {
        // User A cannot view or record movements for User B's product
        $this->actingAs($this->userA)
            ->get(route('products.movements.index', $this->productB))
            ->assertNotFound();

        $this->actingAs($this->userA)
            ->post(route('products.movements.store', $this->productB), [
                'type' => 'entry',
                'quantity' => 50,
            ])->assertNotFound();

        $this->actingAs($this->userA)
            ->post(route('movements.store'), [
                'product_id' => $this->productB->id,
                'type' => 'entry',
                'quantity' => 50,
            ])->assertSessionHasErrors('product_id');

        $this->assertSame(0, $this->productB->fresh()->quantity);
        $this->assertSame(0, StockMovement::where('product_id', $this->productB->id)->count());

        // User A can record valid movement for own product
        $this->actingAs($this->userA)
            ->post(route('products.movements.store', $this->productA), [
                'type' => 'entry',
                'quantity' => 8,
            ])->assertRedirect(route('products.movements.index', $this->productA));

        $this->assertSame(8, $this->productA->fresh()->quantity);
    }

    public function test_notification_isolation(): void
    {
        $notifB = SystemNotification::create([
            'user_id' => $this->userB->id,
            'type' => 'movement',
            'title' => 'Bob Private Alert',
            'message' => 'Confidential movement for Bob.',
            'severity' => 'info',
            'product_id' => $this->productB->id,
        ]);

        // User A cannot see or mark User B's notification as read
        $this->actingAs($this->userA)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Bob Private Alert');

        $this->actingAs($this->userA)
            ->post(route('notifications.read', $notifB))
            ->assertNotFound();

        $this->actingAs($this->userA)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertNull($notifB->fresh()->read_at);
    }

    public function test_dashboard_reports_csv_and_search_isolation(): void
    {
        // Give User B stock so their numbers differ from User A
        $this->actingAs($this->userB)->post(route('products.movements.store', $this->productB), [
            'type' => 'entry',
            'quantity' => 10,
        ]);

        // User A dashboard sees only their 1 product and 0 units
        $this->actingAs($this->userA)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Alpha Widget')
            ->assertDontSee('Beta Gadget')
            ->assertViewHas('totals', fn ($totals) => (int) $totals->total_products === 1 && (int) $totals->total_stock_units === 0);

        // Search returns only User A's product
        $this->actingAs($this->userA)
            ->getJson(route('products.search', ['q' => 'SHARED']))
            ->assertOk()
            ->assertJsonCount(1, 'items')
            ->assertJsonFragment(['name' => 'Alpha Widget'])
            ->assertJsonMissing(['name' => 'Beta Gadget']);

        // CSV export contains only User A's product
        $csv = $this->actingAs($this->userA)
            ->get(route('reports.export.inventory'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Alpha Widget', $csv);
        $this->assertStringNotContainsString('Beta Gadget', $csv);
    }

    public function test_new_user_receives_user_role_and_cannot_self_promote(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('dashboard'));

        $attacker = User::where('email', 'attacker@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_USER, $attacker->role);
        $this->assertFalse($attacker->isAdmin());

        $this->actingAs($attacker)->put(route('settings.profile.update'), [
            'name' => 'Attacker Renamed',
            'email' => 'attacker@example.com',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('settings.index'));

        $this->assertSame(User::ROLE_USER, $attacker->fresh()->role);
    }
}
