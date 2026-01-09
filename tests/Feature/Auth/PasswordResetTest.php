<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/auth/forgot-password');

        $response->assertOk();
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->createOne();

        $data = ['email' => $user->email];

        $this->post('/auth/forgot-password', $data);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->createOne();

        $data = ['email' => $user->email];

        $this->post('/auth/forgot-password', $data);

        Notification::assertSentTo($user, ResetPassword::class,

            function (ResetPassword $notification) {

                $response = $this->get('/auth/reset-password/'.$notification->token);

                $response->assertOk();

                return true;
            }

        );
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->createOne();

        $this->post('/auth/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class,

            function (ResetPassword $notification) use ($user) {

                $data = ['token' => $notification->token, 'email' => $user->email, 'password' => 'password', 'password_confirmation' => 'password'];

                $response = $this->post('/auth/reset-password', $data);

                $response->assertSessionHasNoErrors();

                $response->assertRedirect('/auth/login');

                return true;

            }

        );
    }
}
