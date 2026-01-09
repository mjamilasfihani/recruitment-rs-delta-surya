<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->createOne();

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->createOne();

        $data = ['name' => 'Test User', 'email' => 'test@example.com'];

        $response = $this->actingAs($user)->patch('/profile', $data);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect('/profile');

        $user = $user->refresh();

        $this->assertSame('Test User', $user->name);

        $this->assertSame('test@example.com', $user->email);

        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->createOne();

        $data = ['name' => 'Test User', 'email' => $user->email];

        $response = $this->actingAs($user)->patch('/profile', $data);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect('/profile');

        $user = $user->refresh();

        $this->assertNotNull($user->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->createOne();

        $data = ['password' => 'password'];

        $response = $this->actingAs($user)->delete('/profile', $data);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect('/');

        $this->assertGuest();

        $this->assertSoftDeleted($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->createOne();

        $data = ['password' => 'wrong-password'];

        $response = $this->actingAs($user)->from('/profile')->delete('/profile', $data);

        $response->assertSessionHasErrorsIn('userDeletion', 'password');

        $response->assertRedirect('/profile');

        $this->assertNotSoftDeleted($user->fresh());
    }
}
