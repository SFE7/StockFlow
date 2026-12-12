<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_landing_page_renders_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee("Your business is complicated enough. Your inventory shouldn't be.", false)
            ->assertSee('Less counting. More selling.')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);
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
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('landing'))
            ->assertOk()
            ->assertSee('Go to Dashboard')
            ->assertSee('Open your dashboard');
    }
}
