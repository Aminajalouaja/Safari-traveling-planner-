<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        \Illuminate\Support\Facades\Mail::fake();

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        // Assert welcome email was sent
        \Illuminate\Support\Facades\Mail::assertSent(\App\Mail\WelcomeUserMail::class, function ($mail) {
            return $mail->user->email === 'test@example.com';
        });

        // Assert database notification was created
        $user = \App\Models\User::where('email', 'test@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(1, $user->notifications_custom()->count());
        $this->assertStringContainsString('Bienvenue sur Safari', $user->notifications_custom()->first()->message);
    }
}
