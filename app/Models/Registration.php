<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $kategori_lari 5K | 10K | Half Marathon (21K) | Full Marathon (42K)
 * @property string $level_pengalaman Pemula | Menengah | Berpengalaman
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Registration extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'kategori_lari',
        'level_pengalaman',
    ];

    protected static function booted(): void
    {
        // Setiap pendaftaran baru dicatat ke feed publik (tanpa data pribadi) untuk Supabase Realtime.
        static::created(function (self $registration): void {
            RegistrationFeed::create([
                'registration_id' => $registration->id,
                'display_name' => RegistrationFeed::displayNameFor($registration->name),
                'kategori_lari' => $registration->kategori_lari,
            ]);
        });
    }
}
