<?php

namespace Tests\Feature;

use App\Mail\RegistrationEmail;
use App\Models\RegistrationFeed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class RegistrationFeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_stores_the_member_sends_the_email_and_writes_a_public_feed_row()
    {
        Mail::fake();

        $this->post(route('registration.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'kategori_lari' => '10K',
            'level_pengalaman' => 'Menengah',
        ])->assertRedirect(route('registration.success'));

        $this->assertDatabaseHas('registrations', ['email' => 'budi@example.com']);
        Mail::assertSent(RegistrationEmail::class);

        $feed = RegistrationFeed::sole();
        $this->assertSame('Budi S.', $feed->display_name);
        $this->assertSame('10K', $feed->kategori_lari);
        // Feed publik tidak boleh membawa data pribadi.
        $this->assertArrayNotHasKey('email', $feed->getAttributes());
        $this->assertArrayNotHasKey('phone', $feed->getAttributes());
    }

    public function test_registration_still_succeeds_when_the_mail_service_is_down()
    {
        Mail::shouldReceive('to')->once()->andThrow(new TransportException('SMTP down'));

        $this->post(route('registration.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'kategori_lari' => '5K',
            'level_pengalaman' => 'Pemula',
        ])->assertRedirect(route('registration.success'));

        $this->assertDatabaseHas('registrations', ['email' => 'budi@example.com']);
        $this->assertDatabaseHas('registration_feed', ['display_name' => 'Budi S.']);
    }

    public function test_the_landing_page_shows_the_member_count()
    {
        Mail::fake();

        $this->post(route('registration.store'), [
            'name' => 'Sari',
            'email' => 'sari@example.com',
            'phone' => '081198765432',
            'kategori_lari' => '5K',
            'level_pengalaman' => 'Pemula',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeInOrder(['id="member-count"', '>1<'], false);
    }

    public function test_display_name_hides_the_rest_of_the_name()
    {
        $this->assertSame('Budi S.', RegistrationFeed::displayNameFor('Budi Santoso'));
        $this->assertSame('Budi W.', RegistrationFeed::displayNameFor('  Budi  Adi   Wibowo '));
        $this->assertSame('Sari', RegistrationFeed::displayNameFor('Sari'));
    }
}
