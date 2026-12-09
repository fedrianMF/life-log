<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_gets_the_dashboard_with_shared_user_data(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo user',
            'email' => 'demo@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('home'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page): Assert => $page
            ->component('Dashboard', false)
            ->where('auth.user.name', 'Demo user')
            ->where('auth.user.email', 'demo@example.com')
            ->where('app.userTimezone', 'America/La_Paz')
        );
    }

    public function test_guest_is_redirected_to_login_from_the_dashboard(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
    }

    public function test_guest_gets_the_login_page(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertInertia(fn (Assert $page): Assert => $page
            ->component('Auth/Login', false)
            ->where('auth.user', null)
        );
    }

    public function test_login_route_uses_the_auth_login_path(): void
    {
        $this->assertSame('/auth/login', parse_url(route('login'), PHP_URL_PATH));
    }

    public function test_old_login_path_is_not_found(): void
    {
        $this->get('/login')->assertNotFound();
    }

    public function test_authenticated_user_is_redirected_away_from_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('login'))->assertRedirect(route('home'));
    }
}
