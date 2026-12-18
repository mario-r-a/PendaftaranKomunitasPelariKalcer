<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.supabase.url' => 'https://example.supabase.co',
            'services.supabase.publishable_key' => 'sb_publishable_test',
        ]);
    }

    /** @param array<string, mixed> $metadata */
    private function fakeSupabaseUser(string $email = 'andi@example.com', array $metadata = []): void
    {
        Http::fake([
            'example.supabase.co/auth/v1/token*' => Http::response(['user' => [
                'email' => $email,
                'user_metadata' => $metadata + [
                    'provider_id' => 'google-123',
                    'full_name' => 'Andi Pelari',
                    'email_verified' => true,
                ],
            ]]),
        ]);
    }

    public function test_redirect_sends_the_visitor_to_supabase_with_a_pkce_challenge()
    {
        $response = $this->get(route('google.redirect'));

        $response->assertRedirectContains('https://example.supabase.co/auth/v1/authorize');
        $response->assertRedirectContains('provider=google');
        $response->assertRedirectContains('code_challenge_method=s256');
        $this->assertNotNull(session('supabase_pkce_verifier'));
    }

    public function test_callback_creates_a_regular_user_and_signs_in()
    {
        config(['kalcer.admin_emails' => []]);
        $this->fakeSupabaseUser();

        $this->withSession(['supabase_pkce_verifier' => 'verifier'])
            ->get(route('google.callback', ['code' => 'abc']))
            ->assertRedirect();

        $user = User::where('email', 'andi@example.com')->sole();
        $this->assertSame('google-123', $user->google_id);
        $this->assertAuthenticatedAs($user);
        $this->assertFalse($user->can('manage-registrations'));
    }

    public function test_callback_links_an_existing_user_by_email()
    {
        $existing = User::factory()->create(['email' => 'andi@example.com']);
        $this->fakeSupabaseUser();

        $this->withSession(['supabase_pkce_verifier' => 'verifier'])
            ->get(route('google.callback', ['code' => 'abc']));

        $this->assertSame('google-123', $existing->fresh()->google_id);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_callback_rejects_unverified_google_emails()
    {
        $this->fakeSupabaseUser(metadata: ['email_verified' => false]);

        $this->withSession(['supabase_pkce_verifier' => 'verifier'])
            ->get(route('google.callback', ['code' => 'abc']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }

    public function test_callback_without_a_session_verifier_is_rejected()
    {
        $this->get(route('google.callback', ['code' => 'abc']))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }
}
