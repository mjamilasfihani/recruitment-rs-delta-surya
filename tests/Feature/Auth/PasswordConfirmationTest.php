<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasswordConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirm_password_screen_can_be_rendered(): void
    {
        $user = User::factory()->createOne();

        $response = $this->actingAs($user)->get('/auth/confirm-password');

        $response->assertOk();
    }

    public function test_password_can_be_confirmed(): void
    {
        $user = User::factory()->createOne();

        $data = ['password' => 'password'];

        $response = $this->actingAs($user)->post('/auth/confirm-password', $data);

        $response->assertRedirect();

        $response->assertSessionHasNoErrors();
    }

    public function test_password_is_not_confirmed_with_invalid_password(): void
    {
        $user = User::factory()->createOne();

        $data = ['password' => 'wrong-password'];

        $response = $this->actingAs($user)->post('/auth/confirm-password', $data);

        $response->assertSessionHasErrors();
    }
}
