<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Acara lari komunitas. Dikelola admin lewat dashboard dan ditampilkan di landing page.
 *
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property Carbon $event_date
 * @property string $location
 * @property string $kategori_lari 5K | 10K | Half Marathon (21K) | Full Marathon (42K)
 * @property int $quota
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Event extends Model
{
    /** Kategori yang sama dengan form pendaftaran. */
    public const KATEGORI = ['5K', '10K', 'Half Marathon (21K)', 'Full Marathon (42K)'];

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'kategori_lari',
        'quota',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'quota' => 'integer',
        ];
    }

    /**
     * Acara yang belum lewat, paling dekat lebih dulu.
     *
     * @param  Builder<Event>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('event_date', '>=', now())->orderBy('event_date');
    }

    /** "Sabtu, 20 Desember 2026 • 06.00 WIB" */
    public function formattedDate(): string
    {
        return $this->event_date->copy()->settings(['locale' => 'id'])->translatedFormat('l, j F Y • H.i').' WIB';
    }
}
