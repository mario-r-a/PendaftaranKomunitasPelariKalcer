<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class UpcomingEventsController extends Controller
{
    /**
     * Potongan HTML daftar event mendatang. Landing page memuat ulang bagian ini setiap kali
     * Supabase Realtime memberi tahu ada perubahan di tabel `events`.
     */
    public function __invoke(): View
    {
        return view('partials.upcoming-events', [
            'events' => Event::upcoming()->limit(6)->get(),
        ]);
    }
}
