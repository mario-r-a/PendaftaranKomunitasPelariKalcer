<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<string, mixed> */
    private array $payload = [
        'title' => 'Fun Run Akhir Tahun',
        'description' => 'Lari santai keliling kota.',
        'event_date' => '2030-12-20 06:00',
        'location' => 'Taman Bungkul, Surabaya',
        'kategori_lari' => '5K',
        'quota' => 150,
    ];

    private function admin(): User
    {
        config(['kalcer.admin_emails' => ['admin@example.com']]);

        return User::factory()->create(['email' => 'admin@example.com']);
    }

    private function event(string $date = '2030-12-20 06:00'): Event
    {
        return Event::create([...$this->payload, 'event_date' => $date]);
    }

    public function test_guests_cannot_manage_events()
    {
        $this->get(route('events.index'))->assertRedirect(route('login'));
        $this->post(route('events.store'), $this->payload)->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_manage_events()
    {
        config(['kalcer.admin_emails' => ['admin@example.com']]);
        $this->actingAs(User::factory()->create());

        $this->get(route('events.index'))->assertForbidden();
        $this->post(route('events.store'), $this->payload)->assertForbidden();
        $this->assertDatabaseCount('events', 0);
    }

    public function test_admin_sees_the_events_page()
    {
        $this->event();
        $this->actingAs($this->admin());

        $this->get(route('events.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('events/Index')
                ->has('events', 1)
                ->where('events.0.title', 'Fun Run Akhir Tahun')
                ->where('events.0.event_date_input', '2030-12-20T06:00')
                ->has('kategori', 4));
    }

    public function test_admin_can_create_an_event()
    {
        $this->actingAs($this->admin());

        $this->post(route('events.store'), $this->payload)->assertRedirect();

        $this->assertDatabaseHas('events', ['title' => 'Fun Run Akhir Tahun', 'quota' => 150]);
    }

    public function test_admin_can_update_an_event()
    {
        $event = $this->event();
        $this->actingAs($this->admin());

        $this->put(route('events.update', $event), [...$this->payload, 'title' => 'Judul Baru', 'quota' => 200])
            ->assertRedirect();

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Judul Baru', 'quota' => 200]);
    }

    public function test_admin_can_delete_an_event()
    {
        $event = $this->event();
        $this->actingAs($this->admin());

        $this->delete(route('events.destroy', $event))->assertRedirect();

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_event_validation_rejects_bad_input()
    {
        $this->actingAs($this->admin());

        $this->post(route('events.store'), [...$this->payload, 'title' => '', 'kategori_lari' => '3K', 'quota' => 0])
            ->assertSessionHasErrors(['title', 'kategori_lari', 'quota']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_landing_page_and_partial_only_show_upcoming_events()
    {
        $this->event('2030-12-20 06:00');
        Event::create([...$this->payload, 'title' => 'Acara Lama', 'event_date' => '2020-01-01 06:00']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Fun Run Akhir Tahun')
            ->assertDontSee('Acara Lama');

        $this->get(route('events.upcoming'))
            ->assertOk()
            ->assertSee('Fun Run Akhir Tahun')
            ->assertSee('Taman Bungkul, Surabaya')
            ->assertDontSee('Acara Lama');
    }

    public function test_the_partial_shows_an_empty_state_without_events()
    {
        $this->get(route('events.upcoming'))->assertOk()->assertSee('Belum ada event');
    }
}
