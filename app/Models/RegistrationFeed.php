<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Jejak pendaftaran yang aman untuk publik, dibaca browser lewat Supabase Realtime.
 * Tidak pernah berisi email atau nomor telepon.
 *
 * @property int $id
 * @property int $registration_id
 * @property string $display_name Nama depan dan inisial belakang, misalnya "Budi S."
 * @property string $kategori_lari
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class RegistrationFeed extends Model
{
    protected $table = 'registration_feed';

    protected $fillable = [
        'registration_id',
        'display_name',
        'kategori_lari',
    ];

    /** "Budi Santoso" menjadi "Budi S.", sedangkan satu kata dipakai apa adanya. */
    public static function displayNameFor(string $fullName): string
    {
        $parts = preg_split('/\s+/', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) < 2) {
            return Str::limit($parts[0] ?? 'Pelari', 30, '');
        }

        return Str::limit($parts[0], 30, '').' '.mb_strtoupper(mb_substr($parts[array_key_last($parts)], 0, 1)).'.';
    }
}
