<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->createOne();

        $data = ['current_password' => 'password', 'password' => 'new-password', 'password_confirmation' => 'new-password'];

        $response = $this->actingAs($user)->from('/profile')->put('/auth/password', $data);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect('/profile');

        $user = $user->refresh();

        $this->assertTrue(Hash::check('new-password', $user->password));
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->createOne();

        $data = ['current_password' => 'wrong-password', 'password' => 'new-password', 'password_confirmation' => 'new-password'];

        $response = $this->actingAs($user)->from('/profile')->put('/auth/password', $data);

        $response->assertSessionHasErrorsIn('updatePassword', 'current_password');

        $response->assertRedirect('/profile');
    }
}
