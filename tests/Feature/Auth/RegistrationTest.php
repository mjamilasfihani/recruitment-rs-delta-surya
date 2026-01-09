<?php

namespace Tests\Feature\Auth;

use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->markTestSkipped(); // @phpstan-ignore-line

        $response = $this->get('/auth/register');

        $response->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $this->markTestSkipped(); // @phpstan-ignore-line

        $data = ['name' => 'Test User', 'email' => 'test@example.com', 'password' => 'password'];

        $response = $this->post('/auth/register', $data);

        $this->assertAuthenticated();

        $response->assertRedirect(RouteServiceProvider::HOME);
    }
}
