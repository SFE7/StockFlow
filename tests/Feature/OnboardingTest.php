<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_account_receives_onboarding_on_first_dashboard_visit(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Amine Shop',
            'email' => 'amine@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'amine@example.com')->firstOrFail();
        $this->assertSame(User::ONBOARDING_INTRO, $user->onboarding_stage);
        $this->assertSame(0, $user->onboarding_step);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('sf-onboarding-root')
            ->assertSee('زيد سلعتك')
            ->assertSee('سجّل الدخول والخروج')
            ->assertSee('ما عادش تتفاجأ')
            ->assertSee('ابدا توّا');
    }

    public function test_existing_users_do_not_receive_onboarding(): void
    {
        $existing = User::factory()->create();
        $this->assertSame(User::ONBOARDING_COMPLETED, $existing->fresh()->onboarding_stage);

        $this->actingAs($existing)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('sf-onboarding-root');
    }

    public function test_onboarding_progress_resumes_on_refresh_and_can_finish_or_skip(): void
    {
        $user = User::factory()->create([
            'onboarding_stage' => User::ONBOARDING_INTRO,
            'onboarding_step' => 0,
        ]);

        // Advance intro to step 2
        $this->actingAs($user)
            ->postJson(route('onboarding.progress'), [
                'stage' => User::ONBOARDING_INTRO,
                'step' => 2,
            ])
            ->assertOk()
            ->assertJson(['stage' => 'intro', 'step' => 2]);

        $this->assertSame(2, $user->fresh()->onboarding_step);

        // Refresh midway -> still in intro at step 2
        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('sf-onboarding-root');

        // Transition to tour step 3
        $this->actingAs($user)
            ->postJson(route('onboarding.progress'), [
                'stage' => User::ONBOARDING_TOUR,
                'step' => 3,
            ])
            ->assertOk()
            ->assertJson(['stage' => 'tour', 'step' => 3]);

        // Finish / skip tour -> completed, never repeats
        $this->actingAs($user)
            ->postJson(route('onboarding.progress'), [
                'stage' => User::ONBOARDING_COMPLETED,
                'step' => 0,
            ])
            ->assertOk()
            ->assertJson(['stage' => 'completed', 'step' => 0]);

        $this->actingAs($user->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('sf-onboarding-root');
    }

    public function test_user_can_replay_guide_from_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings.index'))
            ->assertOk()
            ->assertSee(route('onboarding.replay'));

        $this->actingAs($user)
            ->post(route('onboarding.replay'))
            ->assertRedirect(route('dashboard'));

        $user->refresh();
        $this->assertSame(User::ONBOARDING_INTRO, $user->onboarding_stage);
        $this->assertSame(0, $user->onboarding_step);
    }

    public function test_onboarding_endpoints_require_auth_and_validate_input(): void
    {
        $this->postJson(route('onboarding.progress'), ['stage' => 'intro', 'step' => 0])
            ->assertUnauthorized();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('onboarding.progress'), ['stage' => 'invalid', 'step' => 0])
            ->assertUnprocessable();
    }
}
