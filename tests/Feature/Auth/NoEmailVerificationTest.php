<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NoEmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_sends_no_verification_email_and_logs_the_user_in(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'password' => 'password-yang-kuat-123',
            'password_confirmation' => 'password-yang-kuat-123',
        ])->assertRedirect();

        Notification::assertNothingSent();
        Notification::assertNotSentTo(User::where('email', 'budi@example.com')->firstOrFail(), VerifyEmail::class);
        $this->assertAuthenticated();
    }

    public function test_admin_without_verified_email_can_log_in_and_open_the_dashboard(): void
    {
        config(['kalcer.admin_emails' => ['dosen@example.com']]);
        $user = User::factory()->unverified()->create([
            'email' => 'dosen@example.com',
            'password' => 'rahasia-demo-123',
        ]);

        $this->post('/login', ['email' => $user->email, 'password' => 'rahasia-demo-123']);

        $this->assertAuthenticated();
        $this->get('/dashboard')->assertOk();
    }
}
