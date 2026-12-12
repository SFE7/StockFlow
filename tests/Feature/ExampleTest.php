<?php

namespace Tests\Feature;

use App\Http\Middleware\SetLocale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_renders_for_guests_in_default_tunisian_arabic(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('lang="ar-TN"', false)
            ->assertSee('dir="rtl"', false)
            ->assertSee('تسيير الستوك ما عادش يعطّلك. نظّم سلعتك وركّز على البيع.')
            ->assertSee('بيع أكثر، وما تتعبش برشا.')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
    }

    public function test_public_landing_page_renders_in_english_when_selected(): void
    {
        $response = $this->withCookie(SetLocale::COOKIE_NAME, 'en')->get('/');

        $response->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('dir="ltr"', false)
            ->assertSee("Your business is complicated enough. Your inventory shouldn't be.")
            ->assertSee('Less counting. More selling.');
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_receives_successful_dashboard_response(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
    }

    public function test_authenticated_user_sees_dashboard_ctas_on_landing_page(): void
    {
        $user = User::factory()->create(['locale' => 'en']);

        $this->actingAs($user)
            ->get(route('landing'))
            ->assertOk()
            ->assertSee('Go to Dashboard')
            ->assertSee('Open your dashboard');
    }
}
