<?php

namespace Tests\Feature;

use App\Http\Middleware\SetLocale;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_time_visitor_defaults_to_tunisian_arabic_even_with_browser_header(): void
    {
        $response = $this->withHeaders(['Accept-Language' => 'fr-FR,fr;q=0.9,en;q=0.8'])
            ->get(route('landing'));

        $response->assertOk()
            ->assertSee('lang="ar-TN"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('تسيير الستوك ما عادش يعطّلك. نظّم سلعتك وركّز على البيع.')
            ->assertSee('بيع أكثر، وما تتعبش برشا.')
            ->assertSee('ابدا توّا')
            ->assertSee('كيفاش يخدم')
            ->assertSee('ادخل')
            ->assertSee('اعمل كونت');

        // Verify language selector displays all 4 languages in exact order
        $content = $response->getContent();
        $posTn = mb_strpos($content, 'تونسي');
        $posAr = mb_strpos($content, 'العربية');
        $posFr = mb_strpos($content, 'Français');
        $posEn = mb_strpos($content, 'English');

        $this->assertNotFalse($posTn);
        $this->assertNotFalse($posAr);
        $this->assertNotFalse($posFr);
        $this->assertNotFalse($posEn);
        $this->assertTrue($posTn < $posAr && $posAr < $posFr && $posFr < $posEn);
    }

    public function test_guest_can_switch_all_four_languages_and_persist_via_cookie(): void
    {
        // French
        $this->from(route('landing'))
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertRedirect(route('landing'))
            ->assertCookie(SetLocale::COOKIE_NAME, 'fr');

        $this->withCookie(SetLocale::COOKIE_NAME, 'fr')
            ->get(route('landing'))
            ->assertOk()
            ->assertSee('lang="fr"', false)
            ->assertSee('dir="ltr"', false)
            ->assertSee("Votre commerce est déjà assez compliqué. Votre stock ne devrait pas l'être.")
            ->assertSee('Moins compter. Plus vendre.');

        // Standard Arabic (RTL)
        $this->withCookie(SetLocale::COOKIE_NAME, 'ar')
            ->get(route('landing'))
            ->assertOk()
            ->assertSee('lang="ar"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('تجارتك معقّدة بما يكفي، فلا تجعل مخزونك كذلك.')
            ->assertSee('عدّ أقل، وبِع أكثر.');

        // Tunisian Arabic on Login & Register
        $this->withCookie(SetLocale::COOKIE_NAME, 'ar_TN')
            ->get(route('login'))
            ->assertOk()
            ->assertSee('lang="ar-TN"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('مرحبا بيك');

        $this->withCookie(SetLocale::COOKIE_NAME, 'ar_TN')
            ->get(route('register'))
            ->assertOk()
            ->assertSee('lang="ar-TN"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('اعمل كونت بلاش');
    }

    public function test_authenticated_user_persists_locale_and_renders_all_pages_in_tunisian(): void
    {
        $user = User::factory()->create();
        $this->assertSame('ar_TN', $user->fresh()->locale);

        $category = Category::create(['user_id' => $user->id, 'name' => 'Electronics']);
        $product = Product::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'name' => 'USB Hub',
            'sku' => 'HUB-01',
            'price' => '25.00',
            'min_stock' => 5,
        ]);

        // Every app page renders in Tunisian Arabic RTL by default
        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('lang="ar-TN"', false)->assertSee('dir="rtl"', false)->assertSee('لوحة تحكم الستوك');
        $this->actingAs($user)->get(route('products.index'))->assertOk()->assertSee('تسيير السلعة')->assertSee('USB Hub');
        $this->actingAs($user)->get(route('categories.index'))->assertOk()->assertSee('أصناف السلعة');
        $this->actingAs($user)->get(route('movements.index'))->assertOk()->assertSee('حركات الستوك');
        $this->actingAs($user)->get(route('products.movements.index', $product))->assertOk()->assertSee('سجل ستوك السلعة');
        $this->actingAs($user)->get(route('reports.index'))->assertOk()->assertSee('تقارير الستوك');
        $this->actingAs($user)->get(route('settings.index'))->assertOk()->assertSee('إعدادات الكونت والمظهر');
        $this->actingAs($user)->get(route('subscription.index'))->assertOk()->assertSee('اشتراك StockFlow');

        // CSV export in Tunisian Arabic includes UTF-8 BOM and Tunisian headers
        $csv = $this->actingAs($user)
            ->get(route('reports.export.inventory'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('اسم السلعة', $csv);
        $this->assertStringContainsString('USB Hub', $csv);

        // User can switch to Standard Arabic and persist
        $this->actingAs($user)
            ->from(route('dashboard'))
            ->post(route('locale.update'), ['locale' => 'ar'])
            ->assertRedirect(route('dashboard'));

        $this->assertSame('ar', $user->fresh()->locale);
    }

    public function test_missing_tunisian_key_falls_back_to_standard_arabic(): void
    {
        app()->setLocale('ar_TN');
        app()->setFallbackLocale('ar');

        \Illuminate\Support\Facades\Lang::addLines(['app._fallback_probe' => 'نص عربي قياسي'], 'ar');

        $this->assertSame('ar', app()->getFallbackLocale());
        $this->assertSame('نص عربي قياسي', __('app._fallback_probe'));
    }

    public function test_tunisian_and_arabic_plural_forms_work_properly(): void
    {
        app()->setLocale('ar_TN');

        $this->assertSame('ما فماش سلعة', trans_choice('app.common.products_count', 0, ['count' => 0]));
        $this->assertSame('سلعة وحدة', trans_choice('app.common.products_count', 1, ['count' => 1]));
        $this->assertSame('زوز سلع', trans_choice('app.common.products_count', 2, ['count' => 2]));
        $this->assertSame('5 سلع', trans_choice('app.common.products_count', 5, ['count' => 5]));
        $this->assertSame('15 سلعة', trans_choice('app.common.products_count', 15, ['count' => 15]));
    }
}
