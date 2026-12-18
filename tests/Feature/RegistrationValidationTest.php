<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationValidationTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function payload(string $phone): array
    {
        return [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => $phone,
            'kategori_lari' => '5K',
            'level_pengalaman' => 'Pemula',
        ];
    }

    public function test_phone_with_letters_is_rejected(): void
    {
        $this->post('/daftar', $this->payload('08abc123456'))->assertSessionHasErrors('phone');
    }

    public function test_too_short_phone_is_rejected(): void
    {
        $this->post('/daftar', $this->payload('0812'))->assertSessionHasErrors('phone');
    }

    public function test_phone_with_spaces_and_dashes_is_accepted(): void
    {
        $this->post('/daftar', $this->payload('0812-3456 7890'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('registrations', ['email' => 'budi@example.com', 'phone' => '081234567890']);
    }
}
