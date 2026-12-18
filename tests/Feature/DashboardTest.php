<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        config(['kalcer.admin_emails' => ['admin@example.com']]);

        return User::factory()->create(['email' => 'Admin@Example.com']);
    }

    private function registration(string $email = 'budi@example.com'): Registration
    {
        return Registration::create([
            'name' => 'Budi Santoso',
            'email' => $email,
            'phone' => '08123456789',
            'kategori_lari' => '5K',
            'level_pengalaman' => 'Pemula',
        ]);
    }

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_visit_the_dashboard()
    {
        config(['kalcer.admin_emails' => ['admin@example.com']]);
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))->assertForbidden();
    }

    public function test_admins_see_the_registrations()
    {
        $this->registration();
        $this->actingAs($this->admin());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Dashboard')
                ->where('total', 1)
                ->where('registrations.0.email', 'budi@example.com'));
    }

    public function test_admins_can_delete_a_registration()
    {
        $registration = $this->registration();
        $this->actingAs($this->admin());

        $this->delete(route('dashboard.registrations.destroy', $registration))->assertRedirect();

        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
        $this->assertDatabaseMissing('registration_feed', ['registration_id' => $registration->id]);
    }

    public function test_regular_users_cannot_delete_a_registration()
    {
        $registration = $this->registration();
        config(['kalcer.admin_emails' => ['admin@example.com']]);
        $this->actingAs(User::factory()->create());

        $this->delete(route('dashboard.registrations.destroy', $registration))->assertForbidden();

        $this->assertDatabaseHas('registrations', ['id' => $registration->id]);
    }
}
