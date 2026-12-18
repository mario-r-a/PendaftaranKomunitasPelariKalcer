<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Ringkasan dan daftar pendaftar terbaru. Halaman ini dimuat ulang otomatis saat Supabase
     * Realtime memberi tahu ada pendaftar baru atau pendaftar yang dihapus.
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'total' => Registration::count(),
            'stats' => [
                'today' => Registration::where('created_at', '>=', now()->startOfDay())->count(),
                'upcoming_events' => Event::upcoming()->count(),
                'by_kategori' => Registration::query()
                    ->selectRaw('kategori_lari, count(*) as total')
                    ->groupBy('kategori_lari')
                    ->orderByDesc('total')
                    ->pluck('total', 'kategori_lari'),
            ],
            'registrations' => Registration::query()
                ->latest()
                ->limit(100)
                ->get(['id', 'name', 'email', 'phone', 'kategori_lari', 'level_pengalaman', 'created_at']),
        ]);
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Pendaftar berhasil dihapus.']);

        return back();
    }
}
