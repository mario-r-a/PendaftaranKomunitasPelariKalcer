<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/akun')->assertRedirect('/login');
    }

    public function test_regular_users_see_their_account_page_instead_of_a_403(): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com']);

        $this->actingAs($user)->get('/akun')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('auth/Akun')->where('registration', null));
    }

    public function test_account_page_shows_the_registration_with_the_same_email(): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com']);
        Registration::create([
            'name' => 'Budi', 'email' => 'budi@example.com', 'phone' => '081234567890',
            'kategori_lari' => '10K', 'level_pengalaman' => 'Pemula',
        ]);

        $this->actingAs($user)->get('/akun')
            ->assertInertia(fn (Assert $page) => $page->where('registration.kategori_lari', '10K'));
    }

    public function test_admins_are_redirected_to_the_dashboard(): void
    {
        config(['kalcer.admin_emails' => ['admin@example.com']]);
        $admin = User::factory()->create(['email' => 'admin@example.com']);

        $this->actingAs($admin)->get('/akun')->assertRedirect(route('dashboard'));
    }

    public function test_regular_users_still_cannot_open_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertForbidden();
    }

    public function test_landing_navbar_shows_login_for_guests_and_account_for_users(): void
    {
        $this->get('/')->assertSee('data-test="nav-login"', false)->assertDontSee('data-test="nav-account"', false);

        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('data-test="nav-account"', false)
            ->assertDontSee('data-test="nav-login"', false);
    }
}
