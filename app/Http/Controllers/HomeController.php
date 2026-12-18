<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Landing page. Jumlah pendaftar dan daftar event dihitung di server; setelah itu browser
     * memperbaruinya lewat Supabase Realtime tanpa refresh.
     */
    public function __invoke(): View
    {
        return view('home', [
            'memberCount' => Registration::count(),
            'events' => Event::upcoming()->limit(6)->get(),
            'supabaseUrl' => config('services.supabase.url'),
            'supabaseKey' => config('services.supabase.publishable_key'),
        ]);
    }
}
